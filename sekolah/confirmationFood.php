<?php
// Pastikan path ini sesuai dengan struktur folder kamu
require_once 'auth.php';   // Naik 1 folder untuk cari auth.php
require_once '../config/database.php'; // Naik 1 folder, masuk config, cari koneksi.php (sesuaikan jika beda)

$query = $pdo->prepare("SELECT id_sekolah FROM profil_sekolah WHERE id_user = :id_user");
$query->execute([':id_user' => $logged_in_user_id]);
$school = $query->fetch();

$id_sekolah = $school['id_sekolah'];

// --- KONFIGURASI HEADER ---
$pageTitle = "Konfirmasi Penerimaan Makanan - NutriGrow";
$activePage = "confirmation";

// PANGGIL HEADER
include 'header.php'; 

// --- LOGIKA UTAMA: AMBIL DATA DARI DATABASE ---
// Kita ambil data dari tabel 'distribusi' (milik temanmu)
// Gabung dengan tabel 'supplier' untuk dapat nama PT
try {
    $sql_kirim = "SELECT d.*, s.nama_perusahaan 
                  FROM distribusi d
                  JOIN profil_supplier s ON d.id_supplier = s.id_supplier
                  WHERE d.id_sekolah = :id_sekolah 
                  AND (d.status = 'belum_dikirim' OR d.status = 'dalam_perjalanan')
                  ORDER BY d.tanggal ASC, d.jam ASC";
                  
    $stmt_kirim = $pdo->prepare($sql_kirim);
    $stmt_kirim->execute([':id_sekolah' => $id_sekolah]);
    $list_pengiriman = $stmt_kirim->fetchAll();

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
    $list_pengiriman = [];
}
var_dump($logged_in_user_id);
?>

<main>
  <h1>Konfirmasi Penerimaan Makanan</h1>
  <p class="desc">Kelola konfirmasi penerimaan makanan dari supplier untuk program makan bergizi gratis</p>

  <div class="tabs" role="tablist" aria-label="Navigasi halaman konfirmasi">
    <button type="button" class="active" role="tab" aria-selected="true" aria-controls="tab-menunggu" id="tab-btn-menunggu">Menunggu Konfirmasi</button>
    <button type="button" role="tab" aria-selected="false" aria-controls="tab-riwayat" id="tab-btn-riwayat" onclick="window.location.href='confirmationHistory.php'">Riwayat Konfirmasi</button>
  </div>

  <section id="tab-menunggu" role="tabpanel" aria-labelledby="tab-btn-menunggu">
    <div class="confirmation-list">

    <?php if(count($list_pengiriman) > 0): ?>
        
        <?php foreach($list_pengiriman as $item): ?>
            <?php 
                // Format Tampilan Data
                $tgl = date('d F Y', strtotime($item['tanggal']));
                $jam = date('H:i', strtotime($item['jam']));
                
                // Gabungkan kolom menu temanmu menjadi satu string
                $menu_parts = [];
                if(!empty($item['karbohidrat'])) $menu_parts[] = $item['karbohidrat'];
                if(!empty($item['protein']))     $menu_parts[] = $item['protein'];
                if(!empty($item['sayur']))       $menu_parts[] = $item['sayur'];
                if(!empty($item['buah']))        $menu_parts[] = $item['buah'];
                
                $menu_display = implode(', ', $menu_parts); 
            ?>

            <article class="confirmation-card">
                <div class="confirmation-info">
                    <div class="info-section">
                        <strong>ID: DIST-<?php echo $item['id_distribusi']; ?></strong>
                        <small>Supplier: <?php echo htmlspecialchars($item['nama_perusahaan']); ?></small>
                    </div>
                    <div class="info-section">
                        <strong>Menu Makanan</strong>
                        <div>
                            <?php echo htmlspecialchars($menu_display); ?>
                            <br>
                            <span>(<?php echo $item['jumlah_porsi']; ?> porsi)</span>
                        </div>
                    </div>
                    <div class="info-section">
                        <strong>Jadwal Pengiriman</strong>
                        <div>Tanggal: <?php echo $tgl; ?></div>
                        <div>Waktu: <?php echo $jam; ?></div>
                    </div>
                    <div class="info-section">
                        <strong>Status</strong>
                        <div>
                            <?php if($item['status'] == 'belum_dikirim'): ?>
                                <span style="color:orange;">Menunggu Pengiriman</span>
                            <?php else: ?>
                                <span style="color:blue;">Sedang Dikirim</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <div style="display: flex; flex-direction: column; gap: 12px; align-items: flex-end;">
                    
                    <a href="confirmationForm.php?id_distribusi=<?php echo $item['id_distribusi']; ?>&supplier=<?php echo urlencode($item['nama_perusahaan']); ?>&total=<?php echo $item['jumlah_porsi']; ?>&menu=<?php echo urlencode($menu_display); ?>" 
                       class="btn-confirm" 
                       style="text-decoration: none; text-align: center;">
                        Konfirmasi Penerimaan
                    </a>

                </div>
            </article>
        <?php endforeach; ?>

    <?php else: ?>
        <div style="text-align: center; padding: 40px; background: #f9fafb; border-radius: 8px; color: #666;">
            <p>Tidak ada pengiriman yang menunggu konfirmasi saat ini.</p>
        </div>
    <?php endif; ?>

    </div>
  </section>

</main>

<?php include 'footer.php'; ?>