<?php
// 1. Panggil Auth & Koneksi
require_once 'auth.php';
require_once '../config/database.php';

// Ambil Nama Sekolah untuk Navbar
try {
    $stmt = $pdo->prepare("SELECT nama_sekolah FROM sekolah WHERE id_sekolah = :id");
    $stmt->execute([':id' => $logged_in_user_id]);
    $nama_sekolah = $stmt->fetchColumn();
} catch (PDOException $e) { $nama_sekolah = 'Sekolah'; }

// 2. LOGIKA PENCARIAN & PENGAMBILAN DATA
$search = $_GET['q'] ?? ''; // Ambil kata kunci pencarian dari URL
$riwayat = [];

try {
    // JOIN 3 Tabel: Konfirmasi (Sekolah) -> Distribusi (Bridge) -> Supplier (Temanmu)
    $sql = "SELECT 
            k.*, 
            d.id_distribusi AS id_asli_distribusi, 
            s.nama_perusahaan 
        FROM tabel_konfirmasi k
        JOIN distribusi d 
            ON k.id_distribusi = d.id_distribusi
        JOIN profil_supplier s 
            ON d.id_supplier = s.id_supplier
        WHERE k.id_sekolah = :id";


    // Jika ada pencarian, tambahkan filter LIKE
    if (!empty($search)) {
        $sql .= " AND (k.menu_diterima LIKE :search 
           OR k.catatan LIKE :search 
           OR s.nama_perusahaan LIKE :search)";

    }

    // Urutkan dari yang terbaru (tanggal terima DESC, waktu terima DESC)
    $sql .= " ORDER BY k.tanggal_terima DESC, k.waktu_terima DESC";

    $stmt = $pdo->prepare($sql);
    $params = [':id' => $logged_in_user_id];
    
    if (!empty($search)) {
        $params[':search'] = "%$search%";
    }

    $stmt->execute($params);
    $riwayat = $stmt->fetchAll();

} catch (PDOException $e) {
    die("Error mengambil data: " . $e->getMessage());
}

// Helper function untuk menentukan class CSS status
function getStatusClass($kondisiString) {
    if (stripos($kondisiString, 'Rusak') !== false && stripos($kondisiString, 'Sebagian') === false) {
        return 'rusak'; // Merah
    } elseif (stripos($kondisiString, 'Sebagian Rusak') !== false) {
        return 'sebagian-rusak'; // Kuning/Orange
    } else {
        return 'baik'; // Hijau
    }
}

// --- KONFIGURASI HEADER ---
$pageTitle = "Riwayat Konfirmasi Penerimaan - NutriGrow";
$activePage = "confirmation"; 

// PANGGIL HEADER
include 'header.php';
?>

<main>
  <h1>Riwayat Konfirmasi Penerimaan</h1>
  <p class="desc">Lihat dan kelola riwayat konfirmasi penerimaan makanan dari supplier</p>
  
  <?php if(isset($_GET['success'])): ?>
      <div style="background:#dcfce7; color:#166534; padding:15px; border-radius:8px; margin-bottom:20px; border:1px solid #bbf7d0;">
          Data konfirmasi berhasil disimpan!
      </div>
  <?php endif; ?>

  <div class="tabs" role="tablist" aria-label="Navigasi halaman konfirmasi penerimaan">
    <button type="button" class="tab-btn" onclick="window.location.href='confirmationFood.php'">Menunggu Konfirmasi</button>
    <button type="button" class="tab-btn active">Riwayat Konfirmasi</button>
  </div>

  <section id="tab-riwayat" role="tabpanel">
    
    <form method="GET" action="confirmationHistory.php" class="search-box">
      <label for="searchInput">Cari Pengiriman</label>
      <input id="searchInput" name="q" type="search" 
             placeholder="Cari berdasarkan menu atau supplier..." 
             value="<?php echo htmlspecialchars($search); ?>"
             aria-label="Cari pengiriman"/>
      <div class="search-info" aria-live="polite" aria-atomic="true">
          Menampilkan <strong><?php echo count($riwayat); ?></strong> data
      </div>
    </form>

    <?php if (count($riwayat) > 0): ?>
    <table>
      <thead>
        <tr>
          <th class="sortable sorted-desc" scope="col">Tanggal</th>
          <th scope="col">ID & Menu</th> 
          <th scope="col">Jumlah</th>
          <th scope="col">Info Kondisi</th>
          <th scope="col">Catatan & Penerima</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($riwayat as $row): ?>
            <?php 
                // Format Tanggal
                $dateObj = new DateTime($row['tanggal_terima']);
                $tanggalIndo = $dateObj->format('d M Y');
                $jam = date('H:i', strtotime($row['waktu_terima']));
                
                // Tampilkan ID Asli dari tabel Distribusi (DIST-123)
                $displayID = "DIST-" . str_pad($row['id_asli_distribusi'], 3, '0', STR_PAD_LEFT);
                
                // Tentukan warna status
                $statusClass = getStatusClass($row['kondisi_makanan']);
                $statusLabel = 'Baik';
                if ($statusClass == 'rusak') $statusLabel = 'Rusak';
                if ($statusClass == 'sebagian-rusak') $statusLabel = 'Sebagian Rusak';
            ?>
            <tr>
              <td>
                  <time datetime="<?php echo $row['tanggal_terima']; ?>">
                      <?php echo $tanggalIndo; ?> <br>
                      <small><?php echo $jam; ?></small>
                  </time>
              </td>
              <td>
                  <strong><?php echo $displayID; ?></strong><br>
                  <?php echo htmlspecialchars($row['menu_diterima'] ?? '-'); ?><br>
                  <small style="color:#666;">Supplier: <?php echo htmlspecialchars($row['nama_perusahaan']); ?></small>
              </td>
              <td>
                  <?php echo $row['jumlah_diterima']; ?> porsi
              </td>
              <td>
                  <span class="status <?php echo $statusClass; ?>">
                      <?php echo $statusLabel; ?>
                  </span>
                  <br><small style="color:#666; font-size:11px;">
                      <?php 
                        echo (strlen($row['kondisi_makanan']) > 20) ? substr($row['kondisi_makanan'], 0, 20).'...' : $row['kondisi_makanan']; 
                      ?>
                  </small>
              </td>
              <td>
                  <div style="font-size: 13px; color: #374151;">
                    <?php echo nl2br(htmlspecialchars($row['catatan'])); ?>
                  </div>
              </td>
            </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <?php else: ?>
        <div class="empty-state">
            <p>Belum ada riwayat konfirmasi penerimaan makanan.</p>
            <?php if(!empty($search)): ?>
                <p>Coba gunakan kata kunci pencarian yang lain.</p>
            <?php endif; ?>
        </div>
    <?php endif; ?>

  </section>
</main>

<?php include 'footer.php'; ?>