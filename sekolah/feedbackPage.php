<?php
require_once 'auth.php';
require_once '../config/database.php';

// 1. Ambil Nama Sekolah
try {
    $stmt = $pdo->prepare("SELECT nama_sekolah FROM sekolah WHERE id_sekolah = :id");
    $stmt->execute([':id' => $logged_in_user_id]);
    $nama_sekolah = $stmt->fetchColumn();
} catch (PDOException $e) { $nama_sekolah = 'Sekolah'; }

// 2. HITUNG STATISTIK (Rata-rata Rating)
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

// 3. AMBIL DAFTAR "PENDING FEEDBACK"
// Logic: 
// - Ambil dari tabel_konfirmasi (k)
// - Join ke distribusi (d) -> supplier (s) untuk dapat nama PT
// - Left Join ke tabel_feedback (f) untuk cek apakah sudah dinilai
// - WHERE f.id_feedback IS NULL (artinya belum ada di tabel feedback)
try {
    $sql_pending = "SELECT 
                    k.*, 
                    s.nama_perusahaan
                FROM tabel_konfirmasi k
                JOIN distribusi d 
                    ON k.id_distribusi = d.id_distribusi
                JOIN profil_supplier s 
                    ON d.id_supplier = s.id_supplier
                LEFT JOIN tabel_feedback f 
                    ON k.id_konfirmasi = f.id_konfirmasi
                WHERE k.id_sekolah = :id
                AND f.id_feedback IS NULL
                ORDER BY k.tanggal_terima DESC, k.waktu_terima DESC";
    
    $stmt_pending = $pdo->prepare($sql_pending);
    $stmt_pending->execute([':id' => $logged_in_user_id]);
    $stmt_pending->debugDumpParams();
    $pending_list = $stmt_pending->fetchAll();

} catch (PDOException $e) {
    $pending_list = [];
}

// --- KONFIGURASI HEADER ---
$pageTitle = "Feedback Kualitas - NutriGrow";
$activePage = "feedback";

// PANGGIL HEADER
include 'header.php';
?>

<main>
  <h1>Feedback Kualitas Makanan</h1>
  <p>Berikan penilaian dan masukan terhadap kualitas makanan yang diterima dari supplier</p>

  <div class="summary-cards" role="region" aria-label="Summary rating kualitas makanan">
    <div class="summary-card" role="group" aria-label="Rating Keseluruhan">
      <div class="icon-box" aria-hidden="true">⭐</div>
      <div class="summary-text"><?php echo $rating_overall; ?></div>
    </div>
    <div class="summary-card" role="group" aria-label="Rating Rasa">
      <div class="icon-box" style="background-color:#fff7ed; color:#92400e;" aria-hidden="true">🍽️</div>
      <div class="summary-text"><?php echo $rating_rasa; ?></div>
    </div>
    <div class="summary-card" role="group" aria-label="Rating Suhu">
      <div class="icon-box" style="background-color:#fee2e2; color:#dc2626;" aria-hidden="true">🌡️</div>
      <div class="summary-text"><?php echo $rating_suhu; ?></div>
    </div>
    <div class="summary-card" role="group" aria-label="Total Feedback">
      <div class="icon-box" style="background-color:#dbf4ff; color:#0284c7;" aria-hidden="true">📊</div>
      <div class="summary-text"><?php echo $total_feedback; ?></div>
    </div>
  </div>

  <div class="tabs" role="tablist" aria-label="Navigasi halaman feedback">
    <button type="button" class="tab-btn active">Berikan Feedback</button>
    <button type="button" class="tab-btn" onclick="window.location.href='feedbackHistory.php'">Riwayat Feedback</button>
  </div>

  <section id="tab-feedback" role="tabpanel">
    <div aria-live="polite" aria-atomic="true">
      
      <?php if (count($pending_list) > 0): ?>
          <?php foreach ($pending_list as $item): ?>
              <?php 
                  $tgl = date('d F Y', strtotime($item['tanggal_terima']));
                  $displayID = "CONF-" . str_pad($item['id_konfirmasi'], 3, '0', STR_PAD_LEFT);
              ?>
              
              <div class="pending-item" style="margin-bottom:24px; background:#fff; border-radius:10px; padding:16px 24px; box-shadow: 0 3px 12px rgb(0 0 0 / 0.06);">
                <div style="display:flex; justify-content: space-between; flex-wrap: wrap; gap:12px;">
                  <div>
                    <strong>ID: <?php echo $displayID; ?></strong><br />
                    <span style="color:#475569; font-size:14px;">Supplier: <?php echo htmlspecialchars($item['nama_perusahaan']); ?></span>
                    
                    <div style="margin-top:12px; font-size:14px; color:#64748b;">
                      <span style="background:#f3f4f6; border-radius:9999px; padding:4px 12px; margin-right:8px; user-select: text;">
                        <?php echo htmlspecialchars($item['menu_diterima']); ?>
                      </span>
                    </div>
                    <div style="margin-top:12px; font-weight:700; font-size:14px; color:#475569; user-select: text;">
                      Diterima: <?php echo $item['jumlah_diterima']; ?> porsi
                    </div>
                  </div>
                  
                  <div style="text-align:right; min-width:160px;">
                    <div style="font-size:14px; color:#64748b; margin-bottom:12px; user-select:none;">
                      Tanggal Diterima<br />
                      <strong style="color:#374151;"><?php echo $tgl; ?></strong>
                    </div>
                    
                    <button class="btn-feedback" aria-label="Berikan Feedback untuk <?php echo $displayID; ?>"
                      onclick="window.location.href='feedbackForm.php?id_konfirmasi=<?php echo $item['id_konfirmasi']; ?>'">
                      Berikan Feedback
                    </button>
                  </div>
                </div>
              </div>
          <?php endforeach; ?>
      <?php else: ?>
          <div style="text-align: center; padding: 40px; color: #6b7280; background: #f9fafb; border-radius: 10px;">
              <p>Semua makanan yang diterima sudah diberi feedback. Kerja bagus!</p>
          </div>
      <?php endif; ?>

    </div>
  </section>

</main>

<?php include 'footer.php'; ?>