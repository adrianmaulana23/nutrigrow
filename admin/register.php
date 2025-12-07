<?php
$success_message = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = trim($_POST['nama'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $konfirmasi_password = $_POST['konfirmasi_password'] ?? '';
    $setuju = isset($_POST['setuju']);

    if (empty($nama) || empty($username) || empty($email) || empty($password) || empty($konfirmasi_password) || !$setuju) {
        $success_message = '<div class="alert error">Mohon lengkapi semua bidang dan setujui persyaratan.</div>';
    } else if ($password !== $konfirmasi_password) {
        $success_message = '<div class="alert error">Kata Sandi dan Konfirmasi Kata Sandi tidak cocok.</div>';
    } else {
        $success_message = '<div class="alert success">Pendaftaran Admin berhasil untuk ' . htmlspecialchars($username) . '.</div>';
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Admin - NutriGrow</title>
    <link rel="stylesheet" href="../asset/css/style.css"> 
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="navbar">
        <div class="logo">NutriGrow</div>
        <div class="hamburger-menu">
            <div class="bar"></div>
            <div class="bar"></div>
            <div class="bar"></div>
        </div>
    </div>

    <div class="register-header-banner">
        <h1>Pendaftaran Admin</h1>
    </div>

    <div class="container">
        <?php echo $success_message; ?>
        
        <div class="card register-card">
            <p class="intro-text">Silakan isi formulir di bawah ini untuk membuat akun Admin baru.</p>
            
            <form action="register.php" method="POST" class="register-form">
                
                <div class="form-group">
                    <label for="nama">Nama Admin *</label>
                    <input type="text" id="nama" name="nama" placeholder="Masukkan nama admin" required>
                </div>
                
                <div class="form-group">
                    <label for="username">Username *</label>
                    <input type="text" id="username" name="username" placeholder="Masukkan username" required>
                </div>

                <div class="form-group">
                    <label for="email">Email Admin *</label>
                    <input type="email" id="email" name="email" placeholder="Masukkan email admin" required>
                </div>

                <div class="form-group">
                    <label for="password">Kata Sandi</label>
                    <input type="password" id="password" name="password" >
                </div>

                <div class="form-group">
                    <label for="konfirmasi_password">Konfirmasi Kata Sandi</label>
                    <input type="password" id="konfirmasi_password" name="konfirmasi_password" >
                </div>

                <label class="checkbox-container">
                    <input type="checkbox" name="setuju" value="1" required>
                    <span class="checkmark"></span>
                    Saya menyetujui syarat dan ketentuan yang berlaku
                </label>

                <div class="form-actions">
                    <button type="button" class="btn btn-secondary">Kembali</button>
                    <button type="submit" class="btn btn-primary">Daftarkan Akun</button>
                </div>

            </form>
        </div>
    </div>
</body>
</html>