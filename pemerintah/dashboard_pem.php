<?php
session_start();

// 1. Hubungkan ke Database Pusat
require_once '../config/database.php';

// 2. Cek Login & Role
if (!isset($_SESSION['is_login']) || $_SESSION['role'] !== 'pemerintah') {
    header("Location: ../login.php");
    exit();
}

// 3. Ambil Data Profil Pemerintah
$id_user = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT * FROM profil_pemerintah WHERE id_user = :id");
$stmt->execute(['id' => $id_user]);
$profil = $stmt->fetch();

// Fallback jika profil belum lengkap
$nama_instansi = $profil['nama_instansi'] ?? $_SESSION['nama'];
$initial = strtoupper(substr($nama_instansi, 0, 1));
$id_pemerintah = $profil['id_pemerintah'] ?? 0;

// 4. Hitung Statistik (Dari tabel 'alokasi_dana' yang baru)
$stats = [
    'total_dana' => 0,
    'total_transaksi' => 0,
    'total_penerima' => 0
];

if ($id_pemerintah > 0) {
    // Total Dana & Transaksi
    $query = "SELECT 
                SUM(jumlah_dana) as total_dana, 
                COUNT(id_alokasi) as total_transaksi,
                COUNT(DISTINCT id_supplier) as total_penerima
              FROM alokasi_dana 
              WHERE id_pemerintah = :id";
    
    $stmtStats = $conn->prepare($query);
    $stmtStats->execute(['id' => $id_pemerintah]);
    $resultStats = $stmtStats->fetch();
    
    $stats['total_dana'] = $resultStats['total_dana'] ?? 0;
    $stats['total_transaksi'] = $resultStats['total_transaksi'] ?? 0;
    $stats['total_penerima'] = $resultStats['total_penerima'] ?? 0;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pemerintah</title>
    <link rel="stylesheet" href="../asset/css/style-dashboard.css">
    <link rel="stylesheet" href="../asset/css/style-fitur.css"> 
</head>
<body>

    <nav class="navbar">
        <div class="navbar-left">
            <div class="navbar-brand"><span>N</span>NutriGrow</div>
            <div class="navbar-links">
                <a href="dashboard_pem.php" class="active">Dashboard</a>
                <a href="alokasi_dana.php">Alokasi Dana</a>
                <a href="monitoring_distribusi.php">Monitoring Distribusi</a>
            </div>
        </div>
        <div class="navbar-user">
            <a href="profil_pem.php" style="display: flex; align-items: center; gap: 12px; text-decoration: none;">
                <span class="navbar-user-name"><?php echo htmlspecialchars($nama_instansi); ?></span>
                <div class="navbar-user-avatar"><?php echo htmlspecialchars($initial); ?></div>
            </a>
            <a href="../logout.php" style="margin-left: 16px; color:red;">Logout</a>
        </div>
    </nav>

    <div class="container">
        <h2 class="section-title">Ringkasan Aktivitas</h2>
        <div class="stat-grid">
            <div class="stat-card">
                <div class="stat-content">
                    <span class="stat-value">Rp <?php echo number_format($stats['total_dana'], 0, ',', '.'); ?></span>
                    <span class="stat-label">Total Dana Tersalurkan</span>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-content">
                    <span class="stat-value"><?php echo $stats['total_transaksi']; ?> Transaksi</span>
                    <span class="stat-label">Total Transaksi</span>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-content">
                    <span class="stat-value"><?php echo $stats['total_penerima']; ?> Penerima</span>
                    <span class="stat-label">Total Supplier Penerima</span>
                </div>
            </div>
        </div>
        
        <div class="card" style="margin-top: 32px;">
            <div class="card-body">
                <h1>Selamat Datang, <?php echo htmlspecialchars($nama_instansi); ?>!</h1>
                <p>Data Anda kini terintegrasi dengan sistem pusat.</p>
            </div>
        </div>
    </div>
</body>
</html>