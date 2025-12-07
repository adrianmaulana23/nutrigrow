<?php
// 1. Panggil "Penjaga" (Auth Guard) dan Koneksi
require_once 'auth.php';       // Ini sudah memanggil session_start()
require_once '../config/database.php'; // Panggil koneksi database

// Inisialisasi variabel
$message = '';
$message_type = ''; // 'success' or 'error'

// 2. LOGIKA GANTI PASSWORD (SAAT FORM DI-SUBMIT)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Ambil data dari form
    $currentPassword = $_POST['currentPassword'];
    $newPassword = $_POST['newPassword'];
    $confirmPassword = $_POST['confirmPassword'];

    // 3. Validasi dasar
    if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
        $message = 'Semua field password harus diisi.';
        $message_type = 'error';
    } elseif ($newPassword !== $confirmPassword) {
        $message = 'Password baru dan konfirmasi password tidak cocok.';
        $message_type = 'error';
    } elseif (strlen($newPassword) < 8) {
        $message = 'Password baru minimal 8 karakter.';
        $message_type = 'error';
    } else {
        
        // 4. Lanjutkan jika validasi lolos
        try {
            // 5. Ambil hash password saat ini dari DB
            $sql_fetch = "SELECT password_hash FROM tabel_sekolah WHERE id_sekolah = :id_sekolah";
            $stmt_fetch = $conn->prepare($sql_fetch);
            $stmt_fetch->bindParam(':id_sekolah', $logged_in_user_id);
            $stmt_fetch->execute();
            $user = $stmt_fetch->fetch();

            // 6. Verifikasi password saat ini
            if ($user && password_verify($currentPassword, $user['password_hash'])) {
                
                // 7. Password saat ini BENAR. Buat hash untuk password baru.
                $new_password_hash = password_hash($newPassword, PASSWORD_DEFAULT);
                
                // 8. Update password baru ke database
                $sql_update = "UPDATE tabel_sekolah SET password_hash = :new_password_hash WHERE id_sekolah = :id_sekolah";
                $stmt_update = $conn->prepare($sql_update);
                $stmt_update->bindParam(':new_password_hash', $new_password_hash);
                $stmt_update->bindParam(':id_sekolah', $logged_in_user_id);
                $stmt_update->execute();
                
                $message = 'Password berhasil diperbarui!';
                $message_type = 'success';

            } else {
                // 9. Password saat ini SALAH
                $message = 'Password saat ini yang Anda masukkan salah.';
                $message_type = 'error';
            }
            
        } catch (PDOException $e) {
            $message = 'Terjadi kesalahan database: ' . $e->getMessage();
            $message_type = 'error';
        }
    }
}

// 10. Ambil nama sekolah untuk ditampilkan di sidebar/nav
// (Ini opsional, tapi bagus untuk konsistensi)
try {
    $sql_nama = "SELECT nama_sekolah FROM tabel_sekolah WHERE id_sekolah = :id_sekolah";
    $stmt_nama = $conn->prepare($sql_nama);
    $stmt_nama->bindParam(':id_sekolah', $logged_in_user_id);
    $stmt_nama->execute();
    $nama_sekolah = $stmt_nama->fetchColumn(); // Ambil 1 kolom saja
} catch (PDOException $e) {
    $nama_sekolah = 'Sekolah'; // Fallback
}

// Ambil data sekolah untuk navbar
try {
    $stmt = $conn->prepare("SELECT nama_sekolah FROM tabel_sekolah WHERE id_sekolah = :id");
    $stmt->execute([':id' => $logged_in_user_id]);
    $user = $stmt->fetch();
    $nama_sekolah = $user['nama_sekolah'];
} catch (PDOException $e) {
    $nama_sekolah = 'Sekolah';
}

// --- KONFIGURASI HEADER ---
$pageTitle = "Konfirmasi Penerimaan Makanan - NutriGrow";
$activePage = ""; // Ini akan membuat menu 'Konfirmasi Makanan' jadi tebal/aktif
// --------------------------

// PANGGIL HEADER DI SINI (Gantikan semua HTML dari <!DOCTYPE> sampai </nav>)
include 'header.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Manajemen Profil - Keamanan | NutriGrow</title>
<link rel="stylesheet" href="../asset/css/style2.css"> <style>
    /* Untuk pesan sukses/error update */
    .message-box {
        padding: 10px 15px;
        margin-bottom: 20px;
        border-radius: 5px;
        font-size: 14px;
        grid-column: 1 / -1; /* Agar span penuh */
    }
    .message-box.success {
        color: #155724;
        background-color: #d4edda;
        border: 1px solid #c3e6cb;
    }
    .message-box.error {
        color: #721c24;
        background-color: #f8d7da;
        border: 1px solid #f5c6cb;
    }
</style>
</head>
<body>

<main role="main" aria-labelledby="main-title" aria-describedby="main-desc">
  <aside class="sidebar" aria-label="Sidebar profil">
    <div class="avatar" aria-hidden="true">🏫</div>
    <div class="school-name"><?php echo htmlspecialchars($nama_sekolah); ?></div>
    <div class="school-verified-text">Sekolah Terverifikasi</div>
    <div class="school-status">Aktif</div>
    
    <nav class="sidebar-nav" aria-label="Navigasi profil">
      <button type="button" aria-label="Profil Sekolah" 
              onclick="window.location.href='schoolProfile.php'">
        Profil Sekolah
      </button>
      <button type="button" aria-label="Pengaturan Keamanan" class="active"
              onclick="window.location.href='schoolProfileSecurity.php'">
        Keamanan
      </button>
      <button type="button" aria-label="Notifikasi" 
              onclick="window.location.href='schoolProfileNotifications.php'">
        Notifikasi
      </button>
      <button type="button" aria-label="Logout" class="logout-btn" 
              onclick="window.location.href='../logout.php'" style="color: red; margin-top: 20px;">
        Logout
      </button>
    </nav>
  </aside>

  <section class="content" aria-label="Pengaturan Keamanan">
    <h2>Pengaturan Keamanan</h2>

    <form id="passwordForm" method="POST" action="schoolProfileSecurity.php" aria-label="Form ubah password" novalidate>
    
      <?php if (!empty($message)): ?>
        <div class="message-box <?php echo $message_type; ?>">
            <?php echo $message; ?>
        </div>
      <?php endif; ?>

      <div class="input-wrapper">
        <label for="currentPassword">Password Saat Ini</label>
        <input id="currentPassword" name="currentPassword" type="password" placeholder="Masukkan password saat ini" required aria-required="true" />
        <button type="button" aria-label="Tampilkan password saat ini" class="toggle-password" aria-pressed="false" aria-controls="currentPassword">
            </svg>
        </button>
      </div>

      <div class="input-wrapper">
        <label for="newPassword">Password Baru</label>
        <input id="newPassword" name="newPassword" type="password" placeholder="Masukkan password baru" required aria-required="true" />
        <button type="button" aria-label="Tampilkan password baru" class="toggle-password" aria-pressed="false" aria-controls="newPassword">
            </svg>
        </button>
      </div>

      <div class="input-wrapper" style="grid-column: 1 / -1;">
        <label for="confirmPassword">Konfirmasi Password Baru</label>
        <input id="confirmPassword" name="confirmPassword" type="password" placeholder="Konfirmasi password baru" required aria-required="true" />
        <button type="button" aria-label="Tampilkan konfirmasi password baru" class="toggle-password" aria-pressed="false" aria-controls="confirmPassword">
            </svg>
        </button>
      </div>

      <button id="updatePasswordBtn" type="submit" aria-label="Perbarui Password">
        Perbarui Password
      </button>
    </form>

    <ul class="rules" role="list" aria-label="Petunjuk password">
      <li>Password minimal 8 karakter</li>
      <li>Gunakan kombinasi huruf besar, huruf kecil, angka, dan simbol</li>
      <li>Jangan gunakan informasi pribadi yang mudah ditebak</li>
    </ul>
  </section>

</main>

<?php include 'footer.php'; ?>

<script>
  // Toggle password visibility (JS kamu sudah bagus, tidak perlu diubah)
  document.querySelectorAll('.toggle-password').forEach(button => {
    button.addEventListener('click', () => {
      const inputId = button.getAttribute('aria-controls');
      const input = document.getElementById(inputId);
      const isPressed = button.getAttribute('aria-pressed') === 'true';

      if (isPressed) {
        input.type = 'password';
        button.setAttribute('aria-pressed', 'false');
      } else {
        input.type = 'text';
        button.setAttribute('aria-pressed', 'true');
      }
    });
  });

  // Password form submit validation
  const form = document.getElementById('passwordForm');
  
  // Sembunyikan error PHP jika user mulai mengetik
  form.addEventListener('input', () => {
      const phpMsg = document.querySelector('.message-box');
      if (phpMsg) phpMsg.style.display = 'none';
  });

  form.addEventListener('submit', e => {
    // Validasi SISI KLIEN (JS)
    const currentPass = form.currentPassword.value.trim();
    const newPass = form.newPassword.value.trim();
    const confirmPass = form.confirmPassword.value.trim();

    if (!currentPass || !newPass || !confirmPass) {
      alert('Semua field password harus diisi.');
      e.preventDefault(); // Hentikan submit
      return;
    }
    if (newPass.length < 8) {
      alert('Password minimal 8 karakter.');
      e.preventDefault(); // Hentikan submit
      return;
    }
    if (newPass !== confirmPass) {
      alert('Password baru dan konfirmasi password tidak cocok.');
      e.preventDefault(); // Hentikan submit
      return;
    }

    // Jika validasi JS lolos, biarkan form di-submit ke PHP
    // (Tidak perlu e.preventDefault() di sini)
  });

</script>

</body>
</html>