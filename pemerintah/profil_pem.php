<?php
session_start();

if (!isset($_SESSION['is_login']) || $_SESSION['role'] !== 'pemerintah') {
    header("Location: ../login.php");
    exit();
}

// 1. Hubungkan ke database
require_once '../config/database.php'; // ini menghasilkan $conn (PDO)

// ID user pemerintah
$id_pem_session = $_SESSION['user_id'];

// 2. Ambil data pengguna
$sql_user = "SELECT 
                u.email,
                p.nama_instansi,
                p.alamat_lengkap,
                p.kode_satker,
                p.nomor_kontak,
                p.nama_pic
            FROM users u
            LEFT JOIN profil_pemerintah p ON u.id_user = p.id_user
            WHERE u.id_user = ?";

$stmt_user = $conn->prepare($sql_user);
$stmt_user->execute([$id_pem_session]);
$user_data = $stmt_user->fetch(PDO::FETCH_ASSOC);

// Jika nama instansi tidak ada → kasih default
$nama_instansi = $user_data['nama_instansi'] ?? 'Belum ada nama';
$initial = strtoupper(substr($nama_instansi, 0, 1));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Profil</title>
    <link rel="stylesheet" href="../asset/css/style-dashboard.css">
    <link rel="stylesheet" href="../asset/css/style-fitur.css">
</head>
<body>

    <nav class="navbar">
        <div class="navbar-left">
            <div class="navbar-brand"><span>N</span>NutriGrow</div>
            <div class="navbar-links">
                <a href="dashboard_pem.php">Dashboard</a>
                <a href="alokasi_dana.php">Alokasi Dana</a>
                <a href="monitoring_distribusi.php">Monitoring Distribusi</a>
            </div>
        </div>
        <div class="navbar-user">
            <span class="navbar-user-name"><?php echo htmlspecialchars($nama_instansi); ?></span>
            <div class="navbar-user-avatar"><?php echo htmlspecialchars($initial); ?></div>
            <a href="logout.php" style="margin-left: 16px; color: #EF4444; font-weight: 600; text-decoration: none;">Logout</a>
        </div>
    </nav>

    <div class="container">
        
        <h1 class="page-title">Manajemen Profil</h1>
        <p class="page-subtitle">Kelola informasi profil dan pengaturan akun Instansi Anda.</p>

        <div class="profile-layout">
            
            <aside class="profile-sidebar">
                <div class="profile-avatar-wrapper">
                    <div class="profile-avatar"><?php echo htmlspecialchars($initial); ?></div>
                    <h3><?php echo htmlspecialchars($user_data['nama_instansi']); ?></h3>
                    <p>Akun Terverifikasi</p>
                    <p><span class="status-dot"></span>Aktif</p>
                </div>
                <ul class="profile-nav">
                    <li>
                        <a href="profil_pem.php" class="active">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A1.875 1.875 0 0118 22.5H6.75a1.875 1.875 0 01-1.499-2.382z" /></svg>
                            Profil Instansi
                        </a>
                    </li>
                    <li>
                        <a href="keamanan_pem.php">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 00-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" /></svg>
                            Keamanan
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" /></svg>
                            Notifikasi
                        </a>
                    </li>
                </ul>
            </aside>

            <main class="profile-main-content">
                <div class="profile-header">
                    <h2>Informasi Profil Instansi</h2>
                    <a href="edit_profil_pem.php" class="btn btn-primary">Edit Profil</a>
                </div>
                
                <div class="profile-body">
                    <div class="info-grid">
                        
                        <div class="info-box">
                            <label>Nama Instansi</label>
                            <p><?php echo htmlspecialchars($user_data['nama_instansi']); ?></p>
                        </div>
                        <div class="info-box">
                            <label>Alamat Lengkap</label>
                            <p><?php echo htmlspecialchars($user_data['alamat_lengkap']); ?></p>
                        </div>
                        <div class="info-box">
                            <label>Email Login (Resmi Instansi)</label>
                            <p><?php echo htmlspecialchars($user_data['email']); ?></p>
                        </div>
                        <div class="info-box">
                            <label>Kode Satker</label>
                            <p><?php echo htmlspecialchars($user_data['kode_satker']); ?></p>
                        </div>
                        <div class="info-box">
                            <label>Nomor Kontak Instansi</label>
                            <p><?php echo htmlspecialchars($user_data['nomor_kontak']); ?></p>
                        </div>
                        <div class="info-box">
                            <label>Nama PIC (Person in Charge)</label>
                            <p><?php echo htmlspecialchars($user_data['nama_pic']); ?></p>
                        </div>
                         
                        
                    </div>
                </div>
            </main>

        </div>
        
    </div>
    
</body>
</html>