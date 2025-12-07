<?php
require_once 'auth.php';
require_once '../config/database.php';

// 1. Ambil Nama Sekolah
try {
    $stmt = $pdo->prepare("SELECT nama_sekolah FROM sekolah WHERE id_sekolah = :id");
    $stmt->execute([':id' => $logged_in_user_id]);
    $nama_sekolah = $stmt->fetchColumn();
} catch (PDOException $e) { $nama_sekolah = 'Sekolah'; }

// 2. HITUNG STATISTIK (Sama seperti di feedbackPage.php)
try {
    $sql_stats = "SELECT 
                    COUNT(*) as total_fb,
                    AVG((rating_rasa + rating_porsi + rating_suhu + rating_kemasan + rating_kebersihan) / 5) as avg_total,
                    AVG(rating_rasa) as avg_rasa,
                    AVG(rating_suhu) as avg_suhu
                  FROM tabel_feedback 
                  WHERE id_sekolah = :id";
    
    $stmt_stats = $pdo->prepare($sql_stats);
    $stmt_stats->execute([':id' => $logged_in_user_id]);
    $stats = $stmt_stats->fetch();

    $total_feedback = $stats['total_fb'] ?? 0;
    $rating_overall = number_format($stats['avg_total'] ?? 0, 1);
    $rating_rasa    = number_format($stats['avg_rasa'] ?? 0, 1);
    $rating_suhu    = number_format($stats['avg_suhu'] ?? 0, 1);

} catch (PDOException $e) {
    $total_feedback = 0; $rating_overall = 0; $rating_rasa = 0; $rating_suhu = 0;
}

// 3. AMBIL RIWAYAT FEEDBACK (REVISI: JOIN SUPPLIER)
try {
    // Kita join tabel_feedback -> tabel_konfirmasi -> distribusi -> supplier
    // Agar bisa dapat Nama Supplier yang asli
    $sql_hist = "SELECT f.*, 
                        k.menu_diterima, 
                        k.tanggal_terima, 
                        k.jumlah_diterima,
                        s.nama_perusahaan,
                        (f.rating_rasa + f.rating_porsi + f.rating_suhu + f.rating_kemasan + f.rating_kebersihan) / 5 as skor_akhir
                 FROM tabel_feedback f
                 JOIN tabel_konfirmasi k ON f.id_konfirmasi = k.id_konfirmasi
                 JOIN distribusi d ON k.id_distribusi = d.id
                 JOIN supplier s ON d.id_supplier = s.id
                 WHERE f.id_sekolah = :id
                 ORDER BY f.created_at DESC";
    
    $stmt_hist = $pdo->prepare($sql_hist);
    $stmt_hist->execute([':id' => $logged_in_user_id]);
    $riwayat = $stmt_hist->fetchAll();

} catch (PDOException $e) {
    $riwayat = [];
}

// Helper Function: Render Bintang HTML
function renderStars($score) {
    $score = round($score);
    $output = '';
    for ($i = 1; $i <= 5; $i++) {
        if ($i <= $score) {
            $output .= '<span class="star" aria-hidden="true">★</span>';
        } else {
            $output .= '<span class="star empty" aria-hidden="true">☆</span>';
        }
    }
    return $output;
}

// --- KONFIGURASI HEADER ---
$pageTitle = "Riwayat Feedback - NutriGrow";
$activePage = "feedback";

// PANGGIL HEADER
include 'header.php';
?>

<main class="container" role="main">
  <h1>Feedback Kualitas Makanan</h1>
  <p class="page-desc">Berikan penilaian dan masukan terhadap kualitas makanan yang diterima dari supplier</p>

  <section class="rating-cards" aria-label="Ringkasan rating kualitas makanan">
    <div class="card" aria-label="Rating keseluruhan <?php echo $rating_overall; ?>">
      <div class="icon star" aria-hidden="true">★</div>
      <div>
        <div class="rating-info"><?php echo $rating_overall; ?></div>
        <div class="rating-label">Rating Keseluruhan</div>
      </div>
    </div>
    <div class="card" aria-label="Rating rasa <?php echo $rating_rasa; ?>">
      <div class="icon taste" aria-hidden="true">🍽️</div>
      <div>
        <div class="rating-info"><?php echo $rating_rasa; ?></div>
        <div class="rating-label">Rating Rasa</div>
      </div>
    </div>
    <div class="card" aria-label="Rating suhu <?php echo $rating_suhu; ?>">
      <div class="icon thermometer" aria-hidden="true">🌡️</div>
      <div>
        <div class="rating-info"><?php echo $rating_suhu; ?></div>
        <div class="rating-label">Rating Suhu</div>
      </div>
    </div>
    <div class="card" aria-label="Total feedback <?php echo $total_feedback; ?>">
      <div class="icon feedback-total" aria-hidden="true"><?php echo $total_feedback; ?></div>
      <div>
        <div class="rating-info"><?php echo $total_feedback; ?></div>
        <div class="rating-label">Total Feedback</div>
      </div>
    </div>
  </section>

  <section aria-label="Tab menu feedback">
    <div class="tabs" role="tablist">
      <button
        class="tab"
        type="button"
        role="tab"
        onclick="window.location.href='feedbackPage.php'"
      >
        Berikan Feedback
      </button>
      <button
        class="tab active"
        type="button"
        role="tab"
        aria-selected="true"
        onclick="window.location.href='feedbackHistory.php'"
      >
        Riwayat Feedback
      </button>
    </div>
  </section>

  <section class="riwayat-list" aria-label="Daftar riwayat feedback yang telah diberikan">
    
    <?php if (count($riwayat) > 0): ?>
        <?php foreach ($riwayat as $item): ?>
            <?php 
                // Setup Data
                $displayID = "CONF-" . str_pad($item['id_konfirmasi'], 3, '0', STR_PAD_LEFT);
                $tgl_kirim = date('d F Y', strtotime($item['tanggal_terima']));
                $tgl_feedback = date('d F Y, H:i', strtotime($item['created_at']));
                $menu = $item['menu_diterima'];
                $total_porsi = $item['jumlah_diterima'];
                $supplierName = $item['nama_perusahaan']; // Sekarang dinamis!
                
                // Skor untuk ditampilkan
                $skor_akhir = round($item['skor_akhir']);
                $skor_rasa = $item['rating_rasa'];
                $skor_suhu = $item['rating_suhu'];
            ?>
            
            <article class="riwayat-item" tabindex="0">
              <div class="riwayat-header">
                <div class="info-left">
                  <div><strong>ID: <?php echo $displayID; ?></strong></div>
                  <div class="info-sub">Supplier: <?php echo htmlspecialchars($supplierName); ?></div>
                </div>
                <div class="info-right" aria-label="Tanggal pengiriman"><?php echo $tgl_kirim; ?></div>
              </div>
              
              <div class="makanan-list" aria-label="Makanan yang dikirim">
                <span class="makanan-tag"><?php echo htmlspecialchars($menu); ?></span>
              </div>
              
              <div class="total-porsi">Total: <?php echo $total_porsi; ?> porsi</div>
              <div class="feedback-date">Feedback diberikan pada: <?php echo $tgl_feedback; ?></div>

              <div class="star-rating" aria-label="Rating kualitas makanan">
                <span class="star-rating-label">Keseluruhan <?php echo $skor_akhir; ?></span>
                <?php echo renderStars($skor_akhir); ?>

                <span class="star-rating-label" style="margin-left:12px;">Rasa <?php echo $skor_rasa; ?></span>
                <?php echo renderStars($skor_rasa); ?>

                <span class="star-rating-label" style="margin-left:12px;">Suhu <?php echo $skor_suhu; ?></span>
                <?php echo renderStars($skor_suhu); ?>
              </div>
            </article>

        <?php endforeach; ?>
    <?php else: ?>
        <div class="empty-state">
            <p>Belum ada riwayat feedback.</p>
            <p><a href="feedbackPage.php" style="color:#2563eb; text-decoration:none;">Berikan feedback</a> untuk makanan yang baru diterima.</p>
        </div>
    <?php endif; ?>

  </section>
</main>

<?php include 'footer.php'; ?>

</body>
</html>