<?php
$user_data = [
    'nama_lengkap' => 'Siti Nurlaela',
    'status_akun' => 'Aktif',
    'email' => 'adminsiti@gmail.com',
    'tgl_registrasi' => '08-11-2025',
];

if (isset($_GET['action']) && $_GET['action'] == 'edit') {
    header('Location: edit_profile.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Profil - NutriGrow</title>
    <link rel="stylesheet" href="../asset/css/style.css"> 
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="navbar">
        <div class="logo">NutriGrow</div>
        <div class="profile-nav-area">
            <div class="avatar-sm">S</div>
            <span class="username-nav">Siti Nurlaela</span>
        </div>
    </div>

    <div class="container profile-page">
        
        <h1>Manajemen Profil</h1>
        <p class="intro-text">Kelola informasi profil dan pengaturan akun Admin Anda</p>
        
        <div class="step-indicator">
    <a href="user_management.php" class="step">Manajemen User</a>
    <a href="laporan_detail.php" class="step">Validasi Laporan</a>
</div>

        <div class="profile-content-wrapper">
            
            <div class="profile-summary-card card">
                <div class="avatar-lg">S</div>
                <h3 class="username"><?php echo htmlspecialchars($user_data['nama_lengkap']); ?></h3>
                <p class="role-text">Admin Terverifikasi</p>
                <div class="status-badge active-status">Aktif</div>
                <button class="btn btn-profile-action">Profil</button>
            </div>
            
            <div class="profile-detail-card card">
                <div class="card-header">
                    <h2>Informasi Profil</h2>
                    <a href="profile.php?action=edit" class="btn btn-edit-profile">
                        <i class="icon-pencil"></i> Edit Profil
                    </a>
                </div>
                
                <div class="profile-details-grid">
                    
                    <div class="detail-group">
                        <label>Nama Lengkap</label>
                        <input type="text" readonly value="<?php echo htmlspecialchars($user_data['nama_lengkap']); ?>">
                    </div>

                    <div class="detail-group">
                        <label>Status Akun</label>
                        <input type="text" readonly value="<?php echo htmlspecialchars($user_data['status_akun']); ?>">
                    </div>

                    <div class="detail-group">
                        <label>Email</label>
                        <input type="email" readonly value="<?php echo htmlspecialchars($user_data['email']); ?>">
                    </div>

                    <div class="detail-group">
                        <label>Tanggal Registrasi</label>
                        <input type="text" readonly value="<?php echo htmlspecialchars($user_data['tgl_registrasi']); ?>">
                    </div>

                </div>
            </div>
        </div>
    </div>
</body>
</html>