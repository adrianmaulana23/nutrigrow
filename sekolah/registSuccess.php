<?php
// Halaman ini tidak butuh koneksi database atau session user
// karena user baru saja selesai mendaftar (posisi logout).

$pageTitle = "Pendaftaran Berhasil - NutriGrow";
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?php echo $pageTitle; ?></title>
  
  <link rel="stylesheet" href="../asset/css/style2.css">
  
  <style>
    /* Style khusus agar tampilan rapi di tengah layar */
    body {
        background-color: #f8fafc;
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 100vh;
        margin: 0;
        font-family: sans-serif;
    }
    .card-success {
        background: white;
        padding: 40px;
        border-radius: 12px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        text-align: center;
        max-width: 450px;
        width: 100%;
    }
    .icon-success {
        width: 60px;
        height: 60px;
        background-color: #dcfce7;
        color: #166534;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 30px;
        margin: 0 auto 20px;
    }
    .btn-login {
        display: inline-block;
        background-color: #2563eb;
        color: white;
        padding: 10px 20px;
        border-radius: 6px;
        text-decoration: none;
        margin-top: 20px;
        font-weight: bold;
    }
    .btn-login:hover {
        background-color: #1d4ed8;
    }
  </style>
</head>
<body>

  <main role="main">
    <div class="card-success">
      <div class="icon-success" aria-hidden="true">&#10003;</div>
      
      <h2 style="color: #1e293b; margin-bottom: 10px;">Pendaftaran Berhasil!</h2>
      
      <p style="color: #64748b; line-height: 1.6;">
        Data sekolah Anda telah berhasil disimpan. <br>
        Silakan masuk menggunakan Email PIC dan Password yang telah Anda buat.
      </p>
      
      <a href="../login.php" class="btn-login" role="button">Masuk ke Akun</a>
    </div>
  </main>

</body>
</html>