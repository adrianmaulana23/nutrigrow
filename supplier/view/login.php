<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - NutriGrow</title>
    <link rel="stylesheet" href="../../asset/css/style-login.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="login-card">
        <div class="logo"><span>N</span> NutriGrow Login</div>
        <br>
        <form action="index.php?m=login_proses" method="POST">
            <input type="email" name="email" placeholder="Email Perusahaan" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" class="btn-submit">Masuk</button>
        </form>

        <div class="links">
            Belum punya akun? <a href="index.php?m=registrasi">Daftar di sini</a> <br><br>
            <a href="landing-page-dummy.php">← Kembali ke Beranda</a>
        </div>
    </div>
</body>
</html>
