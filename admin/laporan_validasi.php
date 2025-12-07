<?php
session_start();
// 1. Hubungkan ke Database Pusat (PDO)
require_once '../config/database.php';

// Cek Login Admin
if (!isset($_SESSION['is_login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// 2. Query Data Laporan (Menggunakan tabel baru: penerimaan & distribusi)
// Kita JOIN tabel penerimaan -> distribusi -> profil_sekolah
$query = "SELECT 
            p.id_penerimaan,
            p.tgl_terima,
            p.status_validasi_admin,
            d.menu_makanan,
            s.nama_sekolah as pengirim
          FROM penerimaan p
          JOIN distribusi d ON p.id_distribusi = d.id_distribusi
          JOIN profil_sekolah s ON d.id_sekolah = s.id_sekolah
          ORDER BY p.tgl_terima DESC";

$stmt = $conn->prepare($query);
$stmt->execute();
$laporan_data = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validasi Laporan - NutriGrow</title>
    <link rel="stylesheet" href="../asset/css/style.css"> 
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="navbar">
        <div class="logo">NutriGrow Admin</div>
        <div class="profile-nav-area">
            <span class="username-nav"><?php echo $_SESSION['nama']; ?></span>
            <a href="../logout.php" style="color: white; margin-left: 10px;">Logout</a>
        </div>
    </div>

    <div class="register-header-banner management-banner validation-banner">
        <h1>Validasi Laporan</h1>
        <p>Tinjau laporan penerimaan dari sekolah.</p>
    </div>

    <div class="container user-management-page validation-page">
        
        <div class="step-indicator user-mgmt-step">
            <a href="user_management.php" class="step">Manajemen User</a>
            <span class="step active">Validasi Laporan</span>
        </div>

        <div class="card validation-card">
            <div class="table-responsive">
                <table class="data-table report-table">
                    <thead>
                        <tr>
                            <th>Sekolah Pengirim</th>
                            <th>Tanggal Terima</th>
                            <th>Menu</th>
                            <th>Status Admin</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($laporan_data) > 0): ?>
                            <?php foreach ($laporan_data as $laporan): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($laporan['pengirim']); ?></td>
                                <td><?php echo date('d M Y', strtotime($laporan['tgl_terima'])); ?></td>
                                <td><?php echo htmlspecialchars($laporan['menu_makanan']); ?></td>
                                <td>
                                    <?php 
                                        $statusClass = 'status-pending'; // Default (kuning)
                                        if($laporan['status_validasi_admin'] == 'valid') $statusClass = 'status-valid'; // Hijau
                                        if($laporan['status_validasi_admin'] == 'invalid') $statusClass = 'status-ditolak'; // Merah
                                    ?>
                                    <span class="status-cell <?php echo $statusClass; ?>">
                                        <?php echo ucfirst($laporan['status_validasi_admin']); ?>
                                    </span>
                                </td>
                                <td class="action-cell">
                                    <a href="laporan_detail.php?id=<?php echo $laporan['id_penerimaan']; ?>" class="btn btn-action btn-primary">Lihat</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                             <tr><td colspan="5" class="text-center">Tidak ada laporan yang tersedia.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>