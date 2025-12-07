<?php
// 1. Mulai Session
session_start();

// 2. Keamanan: Cek apakah data dari langkah 2 ada di session
if (!isset($_SESSION['registrasi']['alamat_lengkap'])) {
    header("Location: schoolRegister2.php");
    exit;
}

// 3. Inisialisasi variabel dari session (jika user klik "Back" from step 4)
$namaKepalaSekolah = $_SESSION['registrasi']['nama_kepala_sekolah'] ?? '';
$namaPIC = $_SESSION['registrasi']['nama_pic'] ?? '';
$jabatanPIC = $_SESSION['registrasi']['jabatan_pic'] ?? '';
$emailPIC = $_SESSION['registrasi']['email_pic'] ?? '';
// Password tidak kita isi ulang untuk keamanan
$telpPIC = $_SESSION['registrasi']['telepon_pic'] ?? '';
$telpKantor = $_SESSION['registrasi']['telepon_kantor'] ?? '';
$emailSekolah = $_SESSION['registrasi']['email_sekolah'] ?? '';
$errors = [];

// 4. Logika saat form di-submit (Method POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Ambil data
    $namaKepalaSekolah = trim($_POST['namaKepalaSekolah']);
    $namaPIC = trim($_POST['namaPIC']);
    $jabatanPIC = trim($_POST['jabatanPIC']);
    $emailPIC = trim($_POST['emailPIC']);
    $password = $_POST['password']; // Ambil password
    $konfirmasiPassword = $_POST['konfirmasiPassword']; // Ambil konfirmasi
    $telpPIC = trim($_POST['telpPIC']);
    $telpKantor = trim($_POST['telpKantor']);
    $emailSekolah = trim($_POST['emailSekolah']);

    // (Opsional) Validasi Sederhana di Server
    if (empty($namaKepalaSekolah)) $errors['namaKepalaSekolah'] = 'Nama kepala sekolah wajib diisi.';
    if (empty($namaPIC)) $errors['namaPIC'] = 'Nama PIC wajib diisi.';
    if (empty($jabatanPIC)) $errors['jabatanPIC'] = 'Jabatan PIC wajib diisi.';
    if (empty($emailPIC) || !filter_var($emailPIC, FILTER_VALIDATE_EMAIL)) {
        $errors['emailPIC'] = 'Email PIC harus valid dan wajib diisi.';
    }
    if (empty($telpPIC)) $errors['telpPIC'] = 'Nomor telepon PIC wajib diisi.';
    
    // Validasi Password
    if (empty($password)) {
        $errors['password'] = 'Password wajib diisi.';
    } elseif (strlen($password) < 8) {
        $errors['password'] = 'Password minimal 8 karakter.';
    }
    if ($password !== $konfirmasiPassword) {
        $errors['konfirmasiPassword'] = 'Konfirmasi password tidak cocok.';
    }
    
    // (Email sekolah & Telp kantor tidak wajib, jadi tidak divalidasi 'empty')

    // 5. Jika valid, GABUNGKAN (merge) ke Session dan lanjut
    if (count($errors) == 0) {
        
        $_SESSION['registrasi'] = array_merge($_SESSION['registrasi'], [
            'nama_kepala_sekolah' => $namaKepalaSekolah,
            'nama_pic' => $namaPIC,
            'jabatan_pic' => $jabatanPIC,
            'email_pic' => $emailPIC,
            'password' => $password, // Simpan password (belum di-hash) ke session
            'telepon_pic' => $telpPIC,
            'telepon_kantor' => $telpKantor,
            'email_sekolah' => $emailSekolah
        ]);

        // 6. Arahkan ke langkah 4
        header("Location: schoolRegister4.php");
        exit;
    }
}


?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Sekolah - Langkah 3</title>
    <link rel="stylesheet" href="../asset/css/style2.css">
    <style>
        .error-msg { display: none; color: red; font-size: 0.9em; }
        .error-msg.show { display: block; }
    </style>
</head>
<body>
  <nav role="banner" aria-label="Utama navigation">
    <div class="logo" aria-label="Logo NutriGrow">
      <div class="logo-box" aria-hidden="true">N</div>
      <div class="logo-text" style="cursor: pointer;" onclick="window.location.href='index.html'">
        NutriGrow
      </div>
    </div>
    </nav>

  <main role="main" aria-labelledby="main-title" aria-describedby="main-desc">
    <header class="page-header">
      <h1 id="main-title">Pendaftaran Sekolah</h1>
      <p id="main-desc">Bergabunglah dengan program makan bergizi gratis untuk meningkatkan nutrisi siswa di sekolah Anda</p>
    </header>

    <section class="progress-bar" aria-label="Progres pendaftaran sekolah">
      <div class="step" aria-current="false">
        <div class="circle" aria-hidden="true">1</div>
        Informasi Dasar
      </div>
      <div class="step" aria-current="false">
        <div class="circle" aria-hidden="true">2</div>
        Alamat Sekolah
      </div>
      <div class="step active" aria-current="step">
        <div class="circle" aria-hidden="true">3</div>
        Kontak Sekolah
      </div>
      <div class="step" aria-current="false">
        <div class="circle" aria-hidden="true">4</div>
        Data &amp; Fasilitas
      </div>
    </section>

    <form id="contact-form" method="POST" action="schoolRegister3.php" novalidate aria-label="Form Kontak Sekolah">
      <h2>Kontak Sekolah</h2>

      <label for="namaKepalaSekolah">Nama Kepala Sekolah <span class="required">*</span></label>
      <input
        id="namaKepalaSekolah"
        name="namaKepalaSekolah"
        type="text"
        placeholder="Masukkan nama kepala sekolah"
        required
        aria-describedby="errorNamaKepala"
        autocomplete="name"
        value="<?php echo htmlspecialchars($namaKepalaSekolah); ?>"
      />
      <div class="error-msg" id="errorNamaKepala">Nama kepala sekolah wajib diisi.</div>

      <label for="namaPIC">Nama PIC (Person In Charge) <span class="required">*</span></label>
      <input
        id="namaPIC"
        name="namaPIC"
        type="text"
        placeholder="Masukkan nama PIC sekolah"
        required
        aria-describedby="errorNamaPIC"
        autocomplete="name"
        value="<?php echo htmlspecialchars($namaPIC); ?>"
      />
      <div class="error-msg" id="errorNamaPIC">Nama PIC wajib diisi.</div>

      <label for="jabatanPIC">Jabatan PIC <span class="required">*</span></label>
      <input
        id="jabatanPIC"
        name="jabatanPIC"
        type="text"
        placeholder="Masukkan jabatan PIC"
        required
        aria-describedby="errorJabatanPIC"
        autocomplete="organization-title"
        value="<?php echo htmlspecialchars($jabatanPIC); ?>"
      />
      <div class="error-msg" id="errorJabatanPIC">Jabatan PIC wajib diisi.</div>

      <label for="emailPIC">Email PIC (Untuk Login) <span class="required">*</span></label>
      <input
        id="emailPIC"
        name="emailPIC"
        type="email"
        placeholder="Masukkan email PIC"
        required
        aria-describedby="errorEmailPIC"
        autocomplete="email"
        value="<?php echo htmlspecialchars($emailPIC); ?>"
      />
      <div class="error-msg" id="errorEmailPIC">Email PIC harus valid dan wajib diisi.</div>

      <label for="password">Password <span class="required">*</span></label>
      <input
        id="password"
        name="password"
        type="password"
        placeholder="Buat password minimal 8 karakter"
        required
        aria-describedby="errorPassword"
      />
      <div class="error-msg" id="errorPassword">Password wajib diisi (minimal 8 karakter).</div>

      <label for="konfirmasiPassword">Konfirmasi Password <span class="required">*</span></label>
      <input
        id="konfirmasiPassword"
        name="konfirmasiPassword"
        type="password"
        placeholder="Ulangi password Anda"
        required
        aria-describedby="errorKonfirmasiPassword"
      />
      <div class="error-msg" id="errorKonfirmasiPassword">Konfirmasi password tidak cocok.</div>
      <label for="telpPIC">Nomor Telepon PIC (WhatsApp Aktif) <span class="required">*</span></label>
      <input
        id="telpPIC"
        name="telpPIC"
        type="tel"
        placeholder="Masukkan nomor telepon PIC"
        required
        aria-describedby="errorTelpPIC"
        autocomplete="tel"
        pattern="^\+?[\d\s\-]{7,15}$"
        value="<?php echo htmlspecialchars($telpPIC); ?>"
      />
      <div class="error-msg" id="errorTelpPIC">Nomor telepon PIC wajib diisi dan valid.</div>

      <label for="telpKantor">Nomor Telepon Kantor Sekolah</label>
      <input
        id="telpKantor"
        name="telpKantor"
        type="tel"
        placeholder="Masukkan nomor telepon kantor sekolah"
        autocomplete="tel"
        pattern="^\+?[\d\s\-]{7,15}$"
        value="<?php echo htmlspecialchars($telpKantor); ?>"
      />

      <label for="emailSekolah">Email Sekolah</label>
      <input
        id="emailSekolah"
        name="emailSekolah"
        type="email"
        placeholder="Masukkan email sekolah"
        autocomplete="email"
        value="<?php echo htmlspecialchars($emailSekolah); ?>"
      />

      <button type="submit" id="submitBtn" aria-label="Selanjutnya">Selanjutnya</button>
    </form>
  </main>

  <?php include 'footer.php'; ?>

  <script>
    (function(){
      const form = document.getElementById('contact-form');

      // Input fields
      const fields = {
        namaKepala: form.namaKepalaSekolah,
        namaPIC: form.namaPIC,
        jabatanPIC: form.jabatanPIC,
        emailPIC: form.emailPIC,
        password: form.password, // Tambah password
        konfirmasiPassword: form.konfirmasiPassword, // Tambah konfirmasi
        telpPIC: form.telpPIC,
        telpKantor: form.telpKantor,
        emailSekolah: form.emailSekolah,
      };

      // Error messages containers
      const errors = {
        namaKepala: document.getElementById('errorNamaKepala'),
        namaPIC: document.getElementById('errorNamaPIC'),
        jabatanPIC: document.getElementById('errorJabatanPIC'),
        emailPIC: document.getElementById('errorEmailPIC'),
        password: document.getElementById('errorPassword'), // Tambah error password
        konfirmasiPassword: document.getElementById('errorKonfirmasiPassword'), // Tambah error konfirmasi
        telpPIC: document.getElementById('errorTelpPIC')
      };

      // Validasi email sederhana
      function validEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
      }

      // Validasi nomor telepon sederhana
      function validPhone(phone) {
        const re = /^\+?[\d\s\-]{7,15}$/;
        return re.test(phone);
      }

      form.addEventListener('submit', function(e){
        let valid = true;

        // Reset semua error
        Object.values(errors).forEach(err => { if(err) err.style.display = 'none'; });

        // Validasi wajib
        if (!fields.namaKepala.value.trim()) {
          errors.namaKepala.style.display = 'block';
          valid = false;
        }
        if (!fields.namaPIC.value.trim()) {
          errors.namaPIC.style.display = 'block';
          valid = false;
        }
        if (!fields.jabatanPIC.value.trim()) {
          errors.jabatanPIC.style.display = 'block';
          valid = false;
        }
        if (!fields.emailPIC.value.trim() || !validEmail(fields.emailPIC.value.trim())) {
          errors.emailPIC.style.display = 'block';
          valid = false;
        }
        if (!fields.telpPIC.value.trim() || !validPhone(fields.telpPIC.value.trim())) {
          errors.telpPIC.style.display = 'block';
          valid = false;
        }
        
        // --- Validasi Password di JS ---
        if (fields.password.value.length < 8) {
            errors.password.textContent = 'Password minimal 8 karakter.';
            errors.password.style.display = 'block';
            valid = false;
        }
        if (fields.password.value !== fields.konfirmasiPassword.value) {
            errors.konfirmasiPassword.style.display = 'block';
            valid = false;
        }
        // ================================

        if(!valid){
          e.preventDefault(); // Hentikan submit HANYA JIKA TIDAK VALID
        }
        // Jika valid, biarkan form di-submit ke PHP
      });
    })();
  </script>
</body>
</html>