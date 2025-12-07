<?php
// Pastikan session sudah mulai
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// --- Pastikan koneksi database tersedia ---
// Jika variabel koneksi belum ada, coba include file konfigurasi.
// Gunakan path yang sesuai dengan struktur project-mu.
if (!isset($pdo) && !isset($conn)) {
    // relatif ke lokasi header.php; sesuaikan jika perlu
    require_once __DIR__ . '/../config/database.php';
}

// Jika config membuat $conn tapi kode ini memakai $pdo, sambungkan keduanya
if (!isset($pdo) && isset($conn)) {
    $pdo = $conn;
}

// Jika config membuat $pdo tapi kamu memakai $conn di tempat lain, sambungkan keduanya
if (!isset($conn) && isset($pdo)) {
    $conn = $pdo;
}

// Jika tetap tidak ada koneksi, hentikan supaya error lebih jelas (daripada fatal error later)
if (!isset($pdo) || $pdo === null) {
    // opsi: die() agar developer tahu masalah koneksi
    die("Database connection not found. Pastikan file 'config/database.php' meng-set \$pdo or \$conn.");
}

// Default Judul & Menu
$page_title = isset($pageTitle) ? $pageTitle : 'NutriGrow';
$active_menu = isset($activePage) ? $activePage : '';

// LOGIKA BARU: Ambil Nama Sekolah langsung dari Database
$display_nama = 'Sekolah'; // Default jika gagal ambil data

if (isset($_SESSION['user_id'])) {
    try {
        // pastikan kolom id cocok: session user_id harus berhubungan dengan id_sekolah
        // kalau session menyimpan id_user (dari tabel users), mungkin kamu harus join ke tabel_sekolah
        // contoh sederhana: mencari record di tabel_sekolah memakai id_sekolah = user_id (jika memang begitu)
        $stmt_header = $pdo->prepare("SELECT nama_sekolah FROM tabel_sekolah WHERE id_sekolah = :id LIMIT 1");
        $stmt_header->execute([':id' => $_SESSION['user_id']]);
        $hasil_sekolah = $stmt_header->fetchColumn();
        
        if ($hasil_sekolah) {
            $display_nama = $hasil_sekolah;
        }
    } catch (PDOException $e) {
        // Untuk debugging, kamu bisa uncomment baris ini sementara:
        // error_log("Header DB Error: " . $e->getMessage());
        // tetap biarkan tampil default 'Sekolah' untuk user
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?php echo htmlspecialchars($page_title); ?></title>
    <link rel="stylesheet" href="../asset/css/style2.css">
    <style>
        /* CSS Tambahan agar Header konsisten */
        .nav-link { text-decoration: none; color: inherit; padding: 0 10px; }
        .nav-link.active { font-weight: bold; color: #2563eb; border-bottom: 2px solid #2563eb; }
    </style>
</head>
<body>

<nav class="navbar" role="navigation" aria-label="Navigasi utama">
  <div class="nav-left">
    <div class="logo" role="button" onclick="window.location.href='../index.html'" style="cursor: pointer;">
        <div class="logo-box" aria-hidden="true">N</div>
        NutriGrow
    </div>
    
    <div class="nav-menu" role="navigation" aria-label="Menu fitur">
        <a href="confirmationFood.php" 
           class="nav-link <?php echo ($active_menu == 'confirmation') ? 'active' : ''; ?>">
           Konfirmasi Makanan
        </a>

        <a href="feedbackPage.php" 
           class="nav-link <?php echo ($active_menu == 'feedback') ? 'active' : ''; ?>">
           Feedback Kualitas
        </a>
    </div>
  </div>

  <div class="nav-right" aria-label="Profil pengguna" onclick="window.location.href='schoolProfile.php'" style="cursor: pointer;">
    <?php echo htmlspecialchars($display_nama); ?>
    <div class="profile-circle" aria-hidden="true">S</div>
  </div>
</nav>
