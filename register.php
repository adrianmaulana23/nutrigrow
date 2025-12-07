<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Daftar - NutriGrow</title>
  <link rel="stylesheet" href="asset/css/style2.css">
</head>
<body>
  <header>
    <div class="logo-square" aria-hidden="true">N</div>
    <div 
  class="logo-text" 
  style="cursor: pointer;" 
  onclick="window.location.href='index.html'"
>
  NutriGrow
</div>
  </header>

  <main>
    <section class="card" role="main" aria-label="Form pendaftaran">
      <div class="card-header" id="header-title">
        Mau Daftar Sebagai Siapa?<br />
        <span class="card-subtitle">Pilih Peranmu Untuk Indonesia Lebih Cerdas</span>
      </div>

      <div class="card-body">
        <a href="index.html" class="back-link" id="backLink">&lt; Kembali</a>

        <!-- Pilihan Peran Registrasi - Contoh tombol radio dengan style sederhana -->
        <div role="radiogroup" aria-labelledby="header-title" style="margin-top:12px; margin-bottom: 48px;">
          <label style="display:block; margin-bottom:16px; font-weight:600; cursor:pointer;">
            <input type="radio" name="role" value="pemerintah" style="margin-right:10px; cursor:pointer;" /> Pemerintah
          </label>
          <!-- <label style="display:block; margin-bottom:16px; font-weight:600; cursor:pointer;">
            <input type="radio" name="role" value="admin" style="margin-right:10px; cursor:pointer;" /> Admin
          </label> -->
          <label style="display:block; margin-bottom:16px; font-weight:600; cursor:pointer;">
            <input type="radio" name="role" value="supplier" style="margin-right:10px; cursor:pointer;" /> Supplier
          </label>
          <label style="display:block; margin-bottom:16px; font-weight:600; cursor:pointer;">
            <input type="radio" name="role" value="sekolah" style="margin-right:10px; cursor:pointer;" /> Sekolah
          </label>
          <label style="display:block; margin-bottom:16px; font-weight:600; cursor:pointer;">
            <input type="radio" name="role" value="admin" style="margin-right:10px; cursor:pointer;" /> Admin
          </label>
        </div>

        <div class="footer-container">
          <a href="login.html" class="footer-link" id="loginLink">Sudah Memiliki akun? Login</a>
          <button type="button" class="next-btn" id="nextBtn">Selanjutnya</button>
        </div>
      </div>
    </section>
  </main>

  <script>
  // Tombol kembali ke halaman sebelumnya
  document.getElementById('backLink').addEventListener('click', function(e) {
    e.preventDefault();
    window.history.back();
  });

  // Tombol login redirect
  document.getElementById('loginLink').addEventListener('click', function(e) {
    e.preventDefault();
    window.location.href = 'Login.html';
  });

  // Tombol next selanjutnya validasi radio role terpilih
  document.getElementById('nextBtn').addEventListener('click', function() {
    const roles = document.querySelectorAll('input[name="role"]');
    let selectedRole = null;
    roles.forEach(r => {
      if (r.checked) selectedRole = r.value;
    });

    if (!selectedRole) {
      alert('Silakan pilih peran terlebih dahulu.');
      return;
    }

    // Redirect sesuai peran yang dipilih
    switch (selectedRole) {
      case 'pemerintah':
        window.location.href = 'pemerintah/register.php';
        break;
      case 'admin':
       window.location.href = 'admin/register.php';
       break;
      case 'supplier':
        window.location.href = 'supplier/view/registrasi.php';
        break;
      case 'sekolah':
        window.location.href = 'sekolah/schoolRegister1.php';
        break;
      default:
        alert('Peran tidak dikenali.');
    }
  });
</script>
</body>
</html>
