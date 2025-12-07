<?php
session_start();
require_once 'config/database.php';

$error = "";

// Jika form login disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "Email dan Password wajib diisi!";
    } else {
        try {
            // Cek user
            $stmt = $conn->prepare("SELECT * FROM users WHERE email = :email");
            $stmt->execute(['email' => $email]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {

                if ($user['status_akun'] !== 'aktif') {
                    $error = "Akun Anda statusnya " . $user['status_akun'] . ". Hubungi Admin.";
                } else {
                    // Set session
                    $_SESSION['is_login'] = true;
                    $_SESSION['user_id'] = $user['id_user'];
                    $_SESSION['nama'] = $user['nama_lengkap'];
                    $_SESSION['role'] = $user['role'];

                    // Routing berdasarkan role
                    switch ($user['role']) {
                        case 'admin':
                            header("Location: admin/profile.php");
                            break;
                        case 'pemerintah':
                            header("Location: pemerintah/dashboard_pem.php");
                            break;
                        case 'supplier':
                            header("Location: supplier/index.php");
                            break;
                        case 'sekolah':
                            header("Location: sekolah/schoolProfile.php");
                            break;
                        default:
                            $error = "Role user tidak dikenali!";
                    }
                    exit;
                }
            } else {
                $error = "Email atau Password salah!";
            }
        } catch (PDOException $e) {
            $error = "Database Error: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Terpadu - NutriGrow</title>
    <link rel="stylesheet" href="asset/css/style-register.css"> 
</head>
<body>

<div class="container">

    <div class="register-card">

        <!-- HEADER -->
        <div class="form-header">
            <h1>Masuk ke NutriGrow</h1>
            <p>Portal akun terintegrasi untuk Admin, Pemerintah, Supplier, dan Sekolah</p>
        </div>

        <!-- FORM -->
        <div class="form-content">

            <?php if ($error): ?>
                <div class="alert-error" style="
                    background: #fde2e1; 
                    border: 1px solid #f5c2c0;
                    padding: 12px; 
                    color: #b42318;
                    border-radius: 6px;
                    margin-bottom: 20px;
                    text-align: center;
                ">
                    <?= $error ?>
                </div>
            <?php endif; ?>

            <form method="POST">

                <div class="form-group">
                    <label>Email <span>*</span></label>
                    <input type="email" name="email" class="form-control" placeholder="email@example.com" required>
                </div>

                <div class="form-group">
                    <label>Password <span>*</span></label>
                    <input type="password" name="password" class="form-control" placeholder="********" required>
                </div>

                <div class="form-buttons" style="justify-content: center; margin-top: 20px;">
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Masuk</button>
                </div>

            </form>

            <div style="text-align:center; margin-top:20px; font-size:14px;">
                Belum punya akun? 
                <a href="register.php" style="color:#6366f1; font-weight:600; text-decoration:none;">
                    Daftar disini
                </a>
            </div>

        </div>
    </div>
</div>

</body>
</html>