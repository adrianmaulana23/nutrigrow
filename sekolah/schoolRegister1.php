<?php
// 1. Mulai Session di baris PALING ATAS
session_start();

// 2. Inisialisasi variabel untuk menampung data
$nama_sekolah = '';
$npsn = '';
$jenis_sekolah = '';
$jenjang_pendidikan = '';
$errors = [];

// 3. Logika saat form di-submit (Method POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Ambil data dan bersihkan
    $nama_sekolah = trim($_POST['schoolName']);
    $npsn = trim($_POST['NPSN']);
    $jenis_sekolah = $_POST['schoolType'] ?? '';
    $jenjang_pendidikan = $_POST['educationLevel'] ?? '';

    // (Opsional) Validasi Sederhana di Server
    if (empty($nama_sekolah)) {
        $errors['schoolName'] = 'Nama Sekolah harus diisi.';
    }
    if (empty($npsn)) {
        $errors['NPSN'] = 'NPSN harus diisi.';
    }
    // ... bisa tambahkan validasi lain ...

    // 4. Jika tidak ada error, simpan ke Session dan lanjut
    if (count($errors) == 0) {
        // Buat "folder" di dalam session
        $_SESSION['registrasi'] = [
            'nama_sekolah' => $nama_sekolah,
            'npsn' => $npsn,
            'jenis_sekolah' => $jenis_sekolah,
            'jenjang_pendidikan' => $jenjang_pendidikan
        ];

        // 5. Arahkan ke langkah 2
        header("Location: schoolRegister2.php");
        exit; // Pastikan script berhenti setelah redirect
    }

} else {
    // 6. Logika saat halaman di-load (Method GET)
    // Jika user menekan "Kembali" dari step 2, isi form dengan data lama
    if (isset($_SESSION['registrasi'])) {
        $nama_sekolah = $_SESSION['registrasi']['nama_sekolah'] ?? '';
        $npsn = $_SESSION['registrasi']['npsn'] ?? '';
        $jenis_sekolah = $_SESSION['registrasi']['jenis_sekolah'] ?? '';
        $jenjang_pendidikan = $_SESSION['registrasi']['jenjang_pendidikan'] ?? '';
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Sekolah - Langkah 1</title>
    <link rel="stylesheet" href="../asset/css/style2.css">
    <style>
        .error-msg { display: none; color: red; font-size: 0.9em; }
        .error-msg.show { display: block; } /* Untuk JS */
        .server-error { color: red; font-size: 0.9em; display: block; } /* Untuk PHP */
    </style>
</head>
<body>
  <nav role="banner" aria-label="Main navigation">
    <div class="logo-icon" aria-hidden="true">N</div>
    <div class="logo-text" style="cursor: pointer;" onclick="window.location.href='index.html'">
      NutriGrow
    </div>
  </nav>

  <main role="main" aria-labelledby="page-title" aria-describedby="page-desc">
    <header class="page-header">
      <h1 id="page-title">Pendaftaran Sekolah</h1>
      <p id="page-desc">Bergabunglah dengan program makan bergizi gratis untuk meningkatkan nutrisi siswa di sekolah Anda</p>
    </header>

    <section class="progress-bar" aria-label="Progres pendaftaran Sekolah">
      <div class="step active" aria-current="step">
        <div class="circle" aria-hidden="true">1</div>
        Informasi Dasar
      </div>
      <div class="step">
        <div class="circle" aria-hidden="true">2</div>
        Alamat Sekolah
      </div>
      </section>

    <form id="school-registration-form" method="POST" action="schoolRegister1.php" novalidate>
      <h2>Informasi Dasar Sekolah</h2>

      <label for="schoolName">Nama Sekolah <span class="required">*</span></label>
      <input
        id="schoolName"
        name="schoolName" type="text"
        placeholder="Masukkan nama lengkap sekolah"
        required
        aria-describedby="schoolNameError"
        value="<?php echo htmlspecialchars($nama_sekolah); ?>" />
      <div class="error-msg" id="schoolNameError"><?php echo $errors['schoolName'] ?? 'Nama Sekolah harus diisi.'; ?></div>

      <label for="NPSN">NPSN (Nomor Pokok Sekolah Nasional) <span class="required">*</span></label>
      <input
        id="NPSN"
        name="NPSN" type="number"
        placeholder="Masukkan NPSN sekolah"
        required
        aria-describedby="NPSNError"
        value="<?php echo htmlspecialchars($npsn); ?>" />
      <div class="error-msg" id="NPSNError"><?php echo $errors['NPSN'] ?? 'NPSN harus diisi dan berupa angka.'; ?></div>

      <label for="schoolType">Jenis Sekolah <span class="required">*</span></label>
      <select id="schoolType" name="schoolType" required aria-describedby="schoolTypeError"> <option value="" disabled <?php if(empty($jenis_sekolah)) echo 'selected'; ?>>Pilih jenis sekolah</option>
        <option value="negeri" <?php if($jenis_sekolah == 'negeri') echo 'selected'; ?>>Negeri</option>
        <option value="swasta" <?php if($jenis_sekolah == 'swasta') echo 'selected'; ?>>Swasta</option>
        <option value="lainnya" <?php if($jenis_sekolah == 'lainnya') echo 'selected'; ?>>Lainnya</option>
      </select>
      <div class="error-msg" id="schoolTypeError">Jenis sekolah harus dipilih.</div>

      <label for="educationLevel">Jenjang Pendidikan <span class="required">*</span></label>
      <select id="educationLevel" name="educationLevel" required aria-describedby="educationLevelError"> <option value="" disabled <?php if(empty($jenjang_pendidikan)) echo 'selected'; ?>>Pilih jenjang pendidikan</option>
        <option value="sd" <?php if($jenjang_pendidikan == 'sd') echo 'selected'; ?>>SD</option>
        <option value="smp" <?php if($jenjang_pendidikan == 'smp') echo 'selected'; ?>>SMP</option>
        <option value="sma" <?php if($jenjang_pendidikan == 'sma') echo 'selected'; ?>>SMA</option>
        <option value="smk" <?php if($jenjang_pendidikan == 'smk') echo 'selected'; ?>>SMK</option>
      </select>
      <div class="error-msg" id="educationLevelError">Jenjang pendidikan harus dipilih.</div>

      <button type="submit">Selanjutnya</button>
    </form>
  </main>

  <?php include 'footer.php'; ?>

  <script>
    (function(){
      const form = document.getElementById('school-registration-form');

      const schoolName = form.schoolName;
      const NPSN = form.NPSN;
      const schoolType = form.schoolType;
      const educationLevel = form.educationLevel;

      const errors = {
        schoolName: document.getElementById('schoolNameError'),
        NPSN: document.getElementById('NPSNError'),
        schoolType: document.getElementById('schoolTypeError'),
        educationLevel: document.getElementById('educationLevelError'),
      };
      
      // Sembunyikan semua error message bawaan (agar JS yang mengontrol)
      Object.values(errors).forEach(err => err.style.display = 'none');

      function validate() {
        let valid = true;
        // Reset error messages
        Object.values(errors).forEach(err => err.style.display = 'none');

        // Nama Sekolah
        if(!schoolName.value.trim()){
          errors.schoolName.style.display = 'block';
          valid = false;
        }

        // NPSN validasi: harus angka dan tidak kosong
        if(!NPSN.value.trim() || isNaN(NPSN.value) || Number(NPSN.value) <= 0) {
          errors.NPSN.style.display = 'block';
          valid = false;
        }

        // Jenis Sekolah
        if(!schoolType.value){
          errors.schoolType.style.display = 'block';
          valid = false;
        }

        // Jenjang Pendidikan
        if(!educationLevel.value){
          errors.educationLevel.style.display = 'block';
          valid = false;
        }

        return valid;
      }

      form.addEventListener('submit', function(event){
        // UBAH LOGIKA DI SINI
        if(!validate()){
          // Jika validasi GAGAL, cegah form dikirim
          event.preventDefault();
        }
        // Jika validasi LULUS, JANGAN cegah form.
        // Biarkan form terkirim (submit) secara normal.
        // PHP akan menangkapnya dan me-redirect.
      });
    })();
  </script>
</body>
</html>