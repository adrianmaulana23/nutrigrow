<?php
// 1. Mulai Session dan panggil file koneksi
session_start();
require_once '../config/koneksi.php'; // Panggil file koneksi database

// 2. Keamanan: Cek apakah data dari langkah 3 ada
if (!isset($_SESSION['registrasi']['email_pic'])) {
    header("Location: schoolRegister3.php");
    exit;
}

// 3. Inisialisasi variabel dari session
$totalSiswa = $_SESSION['registrasi']['total_siswa'] ?? '';
$jumlahPenerimaBantuan = $_SESSION['registrasi']['jumlah_penerima_bantuan'] ?? '';
$ketersediaanKulkas = $_SESSION['registrasi']['ketersediaan_kulkas'] ?? '';
$aksesKendaraan = $_SESSION['registrasi']['akses_kendaraan'] ?? '';
$catatanSupplier = $_SESSION['registrasi']['catatan_supplier'] ?? '';

$errors = [];
$global_error = ''; // Untuk error database

// 4. Logika saat form terakhir di-submit (Method POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Ambil data dari form ke-4
    $totalSiswa = trim($_POST['totalSiswa']);
    $jumlahPenerimaBantuan = trim($_POST['jumlahPenerimaBantuan']);
    $ketersediaanKulkas = $_POST['ketersediaanKulkas'] ?? '';
    $aksesKendaraan = $_POST['aksesKendaraan'] ?? '';
    $catatanSupplier = trim($_POST['catatanSupplier']);

    // 5. Validasi Sederhana di Server untuk form 4
    if (empty($totalSiswa) || !is_numeric($totalSiswa) || $totalSiswa <= 0) {
        $errors['totalSiswa'] = 'Jumlah total siswa wajib diisi dan harus lebih dari 0.';
    }
    if ($jumlahPenerimaBantuan === '' || !is_numeric($jumlahPenerimaBantuan) || $jumlahPenerimaBantuan < 0) {
        $errors['penerimaBantuan'] = 'Jumlah siswa penerima bantuan wajib diisi.';
    }
    if (empty($ketersediaanKulkas)) $errors['kulkas'] = 'Ketersediaan kulkas wajib dipilih.';
    if (empty($aksesKendaraan)) $errors['aksesKendaraan'] = 'Akses kendaraan wajib dipilih.';
    if (empty($catatanSupplier)) $errors['catatanSupplier'] = 'Catatan tambahan wajib diisi.';

    // 6. JIKA SEMUA VALID: Proses ke Database
    if (count($errors) == 0) {
        
        try {
            // 7. Kumpulkan SEMUA data dari session dan form
            $data = $_SESSION['registrasi'];
            
            // 8. HASH PASSWORD (SANGAT PENTING!)
            $password_hash = password_hash($data['password'], PASSWORD_DEFAULT);

            // 9. Siapkan SQL Statement
            $sql = "INSERT INTO sekolah (
                        email_pic, password_hash, nama_sekolah, npsn, jenis_sekolah, 
                        jenjang_pendidikan, alamat_lengkap, provinsi, kota_kabupaten, 
                        kecamatan, kelurahan_desa, kode_pos, nama_kepala_sekolah, 
                        nama_pic, jabatan_pic, telepon_pic, telepon_kantor, email_sekolah, 
                        total_siswa, jumlah_penerima_bantuan, ketersediaan_kulkas, 
                        akses_kendaraan, catatan_supplier
                    ) VALUES (
                        :email_pic, :password_hash, :nama_sekolah, :npsn, :jenis_sekolah, 
                        :jenjang_pendidikan, :alamat_lengkap, :provinsi, :kota_kabupaten, 
                        :kecamatan, :kelurahan_desa, :kode_pos, :nama_kepala_sekolah, 
                        :nama_pic, :jabatan_pic, :telepon_pic, :telepon_kantor, :email_sekolah, 
                        :total_siswa, :jumlah_penerima_bantuan, :ketersediaan_kulkas, 
                        :akses_kendaraan, :catatan_supplier
                    )";
            
            // 10. Prepare statement
            $stmt = $pdo->prepare($sql);

            // 11. Bind semua parameter
            $stmt->bindParam(':email_pic', $data['email_pic']);
            $stmt->bindParam(':password_hash', $password_hash);
            $stmt->bindParam(':nama_sekolah', $data['nama_sekolah']);
            $stmt->bindParam(':npsn', $data['npsn']);
            $stmt->bindParam(':jenis_sekolah', $data['jenis_sekolah']);
            $stmt->bindParam(':jenjang_pendidikan', $data['jenjang_pendidikan']);
            $stmt->bindParam(':alamat_lengkap', $data['alamat_lengkap']);
            $stmt->bindParam(':provinsi', $data['provinsi']);
            $stmt->bindParam(':kota_kabupaten', $data['kota_kabupaten']);
            $stmt->bindParam(':kecamatan', $data['kecamatan']);
            $stmt->bindParam(':kelurahan_desa', $data['kelurahan_desa']);
            $stmt->bindParam(':kode_pos', $data['kode_pos']);
            $stmt->bindParam(':nama_kepala_sekolah', $data['nama_kepala_sekolah']);
            $stmt->bindParam(':nama_pic', $data['nama_pic']);
            $stmt->bindParam(':jabatan_pic', $data['jabatan_pic']);
            $stmt->bindParam(':telepon_pic', $data['telepon_pic']);
            $stmt->bindParam(':telepon_kantor', $data['telepon_kantor']);
            $stmt->bindParam(':email_sekolah', $data['email_sekolah']);
            
            // Data dari form ke-4
            $stmt->bindParam(':total_siswa', $totalSiswa);
            $stmt->bindParam(':jumlah_penerima_bantuan', $jumlahPenerimaBantuan);
            $stmt->bindParam(':ketersediaan_kulkas', $ketersediaanKulkas);
            $stmt->bindParam(':akses_kendaraan', $aksesKendaraan);
            $stmt->bindParam(':catatan_supplier', $catatanSupplier);

            // 12. Eksekusi
            $stmt->execute();

            // 13. BERHASIL: Hapus session dan redirect
            session_unset();  // Hapus semua variabel session
            session_destroy(); // Hancurkan session
            
            header("Location: registSuccess.php");
            exit;

        } catch (PDOException $e) {
            // 14. GAGAL: Tangani error
            // Cek jika error-nya adalah "Duplicate entry" (kode 1062)
            if ($e->errorInfo[1] == 1062) {
                $global_error = "Pendaftaran gagal: Email PIC atau NPSN sudah terdaftar. Silakan periksa kembali data Anda.";
            } else {
                $global_error = "Terjadi kesalahan pada database: " . $e->getMessage();
            }
        }
    }
}


?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Sekolah - Langkah 4</title>
    <link rel="stylesheet" href="../asset/css/style2.css">
    <style>
        .error-msg { display: none; color: red; font-size: 0.9em; }
        .error-msg.show { display: block; } /* Untuk JS & error global */
    </style>
</head>
<body>

  <nav role="banner" aria-label="Main navigation">
    </nav>

  <main role="main" aria-labelledby="page-title" aria-describedby="page-desc">
    <header class="page-header">
      <h1 id="page-title">Pendaftaran Sekolah</h1>
      <p id="page-desc">Bergabunglah dengan program makan bergizi gratis untuk meningkatkan nutrisi siswa di sekolah Anda</p>
    </header>

    <section class="progress-bar" aria-label="Progress registration steps">
      <div class="step" aria-current="false">
        <div class="circle" aria-hidden="true">1</div>
        Informasi Dasar
      </div>
      <div class="step" aria-current="false">
        <div class="circle" aria-hidden="true">2</div>
        Alamat Sekolah
      </div>
      <div class="step" aria-current="false">
        <div class="circle" aria-hidden="true">3</div>
        Kontak Sekolah
      </div>
      <div class="step active" aria-current="step">
        <div class="circle" aria-hidden="true">4</div>
        Data &amp; Fasilitas
      </div>
    </section>

    <form id="data-fasilitas-form" method="POST" action="schoolRegister4.php" novalidate aria-label="Data dan fasilitas form">

      <h2>Data dan Fasilitas</h2>

      <?php if (!empty($global_error)): ?>
        <div class="error-msg show" style="background-color: #ffebee; padding: 10px; border-radius: 5px;"><?php echo $global_error; ?></div>
      <?php endif; ?>

      <label for="totalSiswa">Jumlah Total Siswa <span class="required">*</span></label>
      <input
        id="totalSiswa"
        name="totalSiswa"
        type="number"
        min="1"
        placeholder="Masukkan jumlah total siswa"
        required
        aria-describedby="errorTotalSiswa"
        value="<?php echo htmlspecialchars($totalSiswa); ?>"
      />
      <div id="errorTotalSiswa" class="error-msg"><?php echo $errors['totalSiswa'] ?? 'Jumlah total siswa wajib diisi dan harus lebih dari 0.'; ?></div>

      <label for="jumlahPenerimaBantuan">Jumlah Siswa Penerima Bantuan <span class="required">*</span></label>
      <input
        id="jumlahPenerimaBantuan"
        name="jumlahPenerimaBantuan"
        type="number"
        min="0"
        placeholder="Masukkan Jumlah Siswa Penerima Bantuan"
        required
        aria-describedby="errorJumlahPenerimaBantuan"
        value="<?php echo htmlspecialchars($jumlahPenerimaBantuan); ?>"
      />
      <div id="errorJumlahPenerimaBantuan" class="error-msg"><?php echo $errors['penerimaBantuan'] ?? 'Jumlah siswa penerima bantuan wajib diisi dan tidak boleh negatif.'; ?></div>

      <label for="ketersediaanKulkas">Ketersediaan Kulkas / Pendingin <span class="required">*</span></label>
      <select id="ketersediaanKulkas" name="ketersediaanKulkas" required aria-describedby="errorKetersediaanKulkas">
        <option value="" disabled <?php if(empty($ketersediaanKulkas)) echo 'selected'; ?>>Pilih Ketersediaan Kulkas / Pendingin</option>
        <option value="ada" <?php if($ketersediaanKulkas == 'ada') echo 'selected'; ?>>Ada</option>
        <option value="tidak-ada" <?php if($ketersediaanKulkas == 'tidak-ada') echo 'selected'; ?>>Tidak Ada</option>
        <option value="sedang-diperbaiki" <?php if($ketersediaanKulkas == 'sedang-diperbaiki') echo 'selected'; ?>>Sedang Diperbaiki</option>
      </select>
      <div id="errorKetersediaanKulkas" class="error-msg"><?php echo $errors['kulkas'] ?? 'Ketersediaan kulkas / pendingin wajib dipilih.'; ?></div>

      <label for="aksesKendaraan">Akses Kendaraan ke Lokasi <span class="required">*</span></label>
      <select id="aksesKendaraan" name="aksesKendaraan" required aria-describedby="errorAksesKendaraan">
        <option value="" disabled <?php if(empty($aksesKendaraan)) echo 'selected'; ?>>Pilih Akses Kendaraan ke Lokasi</option>
        <option value="mudah" <?php if($aksesKendaraan == 'mudah') echo 'selected'; ?>>Mudah</option>
        <option value="sulit" <?php if($aksesKendaraan == 'sulit') echo 'selected'; ?>>Sulit</option>
        <option value="tidak-ada-akses" <?php if($aksesKendaraan == 'tidak-ada-akses') echo 'selected'; ?>>Tidak Ada Akses</option>
      </select>
      <div id="errorAksesKendaraan" class="error-msg"><?php echo $errors['aksesKendaraan'] ?? 'Akses kendaraan ke lokasi wajib dipilih.'; ?></div>

      <label for="catatanSupplier">Catatan Tambahan untuk Supplier <span class="required">*</span></label>
      <input
        id="catatanSupplier"
        name="catatanSupplier"
        type="text"
        placeholder="Masukkan Catatan Tambahan untuk Supplier"
        required
        aria-describedby="errorCatatanSupplier"
        value="<?php echo htmlspecialchars($catatanSupplier); ?>"
      />
      <div id="errorCatatanSupplier" class="error-msg"><?php echo $errors['catatanSupplier'] ?? 'Catatan tambahan wajib diisi.'; ?></div>

      <button type="submit" aria-label="Kirim">Kirim</button>
    </form>
  </main>

  <?php include 'footer.php'; ?>

<script>
  (function(){
    // Ini bagian "sisa JS kamu" (deklarasi variabel)
    const form = document.getElementById('data-fasilitas-form');

    const totalSiswa = form.totalSiswa;
    const penerimaBantuan = form.jumlahPenerimaBantuan;
    const kulkas = form.ketersediaanKulkas;
    const aksesKendaraan = form.aksesKendaraan;
    const catatanSupplier = form.catatanSupplier;

    const errors = {
      totalSiswa: document.getElementById('errorTotalSiswa'),
      penerimaBantuan: document.getElementById('errorJumlahPenerimaBantuan'),
      kulkas: document.getElementById('errorKetersediaanKulkas'),
      aksesKendaraan: document.getElementById('errorAksesKendaraan'),
      catatanSupplier: document.getElementById('errorCatatanSupplier')
    };

    // Ini adalah event listener yang sudah dimodifikasi
    form.addEventListener('submit', function(e){
      // 1. Selalu cegah submit default dulu
      e.preventDefault(); 
      let valid = true;

      // Reset all error messages
      Object.values(errors).forEach(err => err.style.display = 'none');
      
      // Sembunyikan error global (dari PHP) jika ada
      let globalError = document.querySelector('.error-msg.show');
      if(globalError && !globalError.id) globalError.style.display = 'none';


      // Ini bagian "sisa JS kamu" (logika validasi)
      // vvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvv
      
      // Validasi Jumlah Total Siswa - wajib dan >0
      if(!totalSiswa.value || isNaN(totalSiswa.value) || Number(totalSiswa.value) <= 0) {
        errors.totalSiswa.style.display = 'block';
        valid = false;
      }
      
      // Jumlah Siswa Penerima Bantuan - wajib, >=0
      // Saya perbaiki sedikit logikanya agar lebih akurat
      const totalSiswaNum = Number(totalSiswa.value);
      const penerimaBantuanNum = Number(penerimaBantuan.value);
      
      if(penerimaBantuan.value === '' || isNaN(penerimaBantuanNum) || penerimaBantuanNum < 0) {
        errors.penerimaBantuan.textContent = 'Jumlah siswa penerima bantuan wajib diisi.';
        errors.penerimaBantuan.style.display = 'block';
        valid = false;
      } else if (penerimaBantuanNum > totalSiswaNum) {
        // Cek agar tidak lebih besar dari total siswa
        errors.penerimaBantuan.textContent = 'Jumlah penerima bantuan tidak boleh lebih dari total siswa.';
        errors.penerimaBantuan.style.display = 'block';
        valid = false;
      }
      
      // Ketersediaan Kulkas wajib dipilih
      if(!kulkas.value) {
        errors.kulkas.style.display = 'block';
        valid = false;
      }
      
      // Akses Kendaraan wajib dipilih
      if(!aksesKendaraan.value) {
        errors.aksesKendaraan.style.display = 'block';
        valid = false;
      }
      
      // Catatan Supplier wajib diisi
      if(!catatanSupplier.value.trim()) {
        errors.catatanSupplier.style.display = 'block';
        valid = false;
      }
      // ^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^
      // Akhir dari "sisa JS kamu" (logika validasi)


      // 2. Logika submit baru
      if(valid){
        // Jika validasi JS LULUS, kirimkan form
        // PHP akan menangkapnya
        e.target.submit(); 
      }
      // Jika tidak valid, 'e.preventDefault()' di atas sudah
      // mencegah form terkirim, dan error JS akan tampil.
    });
  })();
</script>
</body>
</html>