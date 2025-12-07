<?php
// 1. Mulai Session
session_start();

// 2. Keamanan: Cek apakah data dari langkah 1 ada di session
// Jika tidak ada (user lompat/akses langsung), lempar kembali ke langkah 1
if (!isset($_SESSION['registrasi']['nama_sekolah'])) {
    header("Location: schoolRegister1.php");
    exit;
}

// 3. Inisialisasi variabel dari session (jika user klik "Back" from step 3)
$alamatLengkap = $_SESSION['registrasi']['alamat_lengkap'] ?? '';
$provinsi = $_SESSION['registrasi']['provinsi'] ?? '';
$kota = $_SESSION['registrasi']['kota_kabupaten'] ?? ''; // Nama di DB
$kecamatan = $_SESSION['registrasi']['kecamatan'] ?? '';
$kelurahan = $_SESSION['registrasi']['kelurahan_desa'] ?? ''; // Nama di DB
$kodepos = $_SESSION['registrasi']['kode_pos'] ?? ''; // Nama di DB
$errors = [];

// 4. Logika saat form di-submit (Method POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Ambil data
    $alamatLengkap = trim($_POST['alamatLengkap']);
    $provinsi = $_POST['provinsi'] ?? '';
    $kota = $_POST['kota'] ?? '';
    $kecamatan = $_POST['kecamatan'] ?? '';
    $kelurahan = $_POST['kelurahan'] ?? '';
    $kodepos = trim($_POST['kodepos']);

    // (Opsional) Validasi Sederhana di Server
    if (empty($alamatLengkap)) $errors['alamatLengkap'] = 'Alamat wajib diisi.';
    if (empty($provinsi)) $errors['provinsi'] = 'Provinsi wajib dipilih.';
    if (empty($kota)) $errors['kota'] = 'Kota wajib dipilih.';
    if (empty($kecamatan)) $errors['kecamatan'] = 'Kecamatan wajib dipilih.';
    if (empty($kelurahan)) $errors['kelurahan'] = 'Kelurahan wajib dipilih.';
    if (!preg_match("/^[0-9]{5}$/", $kodepos)) $errors['kodepos'] = 'Kode pos harus 5 digit angka.';

    // 5. Jika valid, GABUNGKAN (merge) ke Session dan lanjut
    if (count($errors) == 0) {
        
        // Kita gabungkan data baru ini dengan data lama di session
        $_SESSION['registrasi'] = array_merge($_SESSION['registrasi'], [
            'alamat_lengkap' => $alamatLengkap,
            'provinsi' => $provinsi,
            'kota_kabupaten' => $kota,
            'kecamatan' => $kecamatan,
            'kelurahan_desa' => $kelurahan,
            'kode_pos' => $kodepos
        ]);

        // 6. Arahkan ke langkah 3
        header("Location: schoolRegister3.php");
        exit;
    }
}
// Jika GET, script akan lanjut dan menampilkan HTML di bawah
// dengan variabel yang sudah diisi dari session (poin 3)


?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Sekolah - Langkah 2</title>
    <link rel="stylesheet" href="../asset/css/style2.css">
    <style>
        .error-msg { display: none; color: red; font-size: 0.9em; }
        .error-msg.show { display: block; }
    </style>
</head>
<body>

  <nav role="banner" aria-label="Utama Navigation">
    <div class="nav-left">
      <div class="logo-box" aria-hidden="true">N</div>
      <div class="logo-text" style="cursor: pointer;" onclick="window.location.href='index.html'">
        NutriGrow
      </div>
    </div>
    </nav>

  <main role="main" aria-labelledby="page-title" aria-describedby="page-desc">

    <header class="page-header">
      <h1 id="page-title">Pendaftaran Sekolah</h1>
      <p id="page-desc">
        Bergabunglah dengan program makan bergizi gratis untuk meningkatkan nutrisi siswa di sekolah Anda
      </p>
    </header>

    <section class="progress-bar" aria-label="Progres Pendaftaran">
      <div class="step" aria-current="false"> <div class="circle" aria-hidden="true">1</div>
        Informasi Dasar
      </div>
      <div class="step active" aria-current="step"> <div class="circle" aria-hidden="true">2</div>
        Alamat Sekolah
      </div>
      <div class="step" aria-current="false">
        <div class="circle" aria-hidden="true">3</div>
        Kontak Sekolah
      </div>
      </section>

    <form id="address-form" method="POST" action="schoolRegister2.php" novalidate aria-label="Form alamat sekolah">

      <h2>Alamat Sekolah</h2>

      <label for="alamatLengkap">Alamat Lengkap <span class="required">*</span></label>
      <input
        type="text"
        id="alamatLengkap"
        name="alamatLengkap"
        placeholder="Masukkan alamat lengkap"
        required
        aria-describedby="alamatLengkap-error"
        autocomplete="address-line1"
        value="<?php echo htmlspecialchars($alamatLengkap); ?>" />
      <div id="alamatLengkap-error" class="error-msg">Alamat lengkap wajib diisi.</div>

      <label for="provinsi">Provinsi <span class="required">*</span></label>
      <select id="provinsi" name="provinsi" required aria-describedby="provinsi-error" aria-required="true">
        <option value="" disabled <?php if(empty($provinsi)) echo 'selected'; ?>>Pilih provinsi</option>
        <option value="Jawa Barat" <?php if($provinsi == 'Jawa Barat') echo 'selected'; ?>>Jawa Barat</option>
        <option value="Jawa Tengah" <?php if($provinsi == 'Jawa Tengah') echo 'selected'; ?>>Jawa Tengah</option>
        <option value="Jawa Timur" <?php if($provinsi == 'Jawa Timur') echo 'selected'; ?>>Jawa Timur</option>
        <option value="DKI Jakarta" <?php if($provinsi == 'DKI Jakarta') echo 'selected'; ?>>DKI Jakarta</option>
        <option value="Bali" <?php if($provinsi == 'Bali') echo 'selected'; ?>>Bali</option>
      </select>
      <div id="provinsi-error" class="error-msg">Provinsi wajib dipilih.</div>

      <label for="kota">Kota / Kabupaten <span class="required">*</span></label>
      <select id="kota" name="kota" required aria-describedby="kota-error" aria-required="true" disabled>
        <option value="" disabled selected>Pilih kota / kabupaten</option>
        </select>
      <div id="kota-error" class="error-msg">Kota / kabupaten wajib dipilih.</div>

      <label for="kecamatan">Kecamatan <span class="required">*</span></label>
      <select id="kecamatan" name="kecamatan" required aria-describedby="kecamatan-error" aria-required="true" disabled>
        <option value="" disabled selected>Pilih kecamatan</option>
        </select>
      <div id="kecamatan-error" class="error-msg">Kecamatan wajib dipilih.</div>

      <label for="kelurahan">Kelurahan / Desa <span class="required">*</span></label>
      <select id="kelurahan" name="kelurahan" required aria-describedby="kelurahan-error" aria-required="true" disabled>
        <option value="" disabled selected>Pilih kelurahan / desa</option>
        </select>
      <div id="kelurahan-error" class="error-msg">Kelurahan / desa wajib dipilih.</div>

      <label for="kodepos">Kode Pos <span class="required">*</span></label>
      <input
        type="text"
        id="kodepos"
        name="kodepos"
        placeholder="Masukkan kode pos"
        required
        pattern="^[0-9]{5}$"
        aria-describedby="kodepos-error"
        autocomplete="postal-code"
        value="<?php echo htmlspecialchars($kodepos); ?>" />
      <div id="kodepos-error" class="error-msg">Kode pos wajib berisi 5 digit angka.</div>

      <button type="submit" aria-label="Selanjutnya">Selanjutnya</button>
    </form>
  </main>

  <?php include 'footer.php'; ?>

  <script>
    (function(){
      const provinsiSelect = document.getElementById('provinsi');
      const kotaSelect = document.getElementById('kota');
      const kecamatanSelect = document.getElementById('kecamatan');
      const kelurahanSelect = document.getElementById('kelurahan');
      const form = document.getElementById('address-form');
      
      // --- PHP-to-JS Bridge ---
      // Ambil nilai dari PHP (untuk mengisi form jika user klik "Back")
      const selectedKota = "<?php echo $kota; ?>";
      const selectedKec = "<?php echo $kecamatan; ?>";
      const selectedKel = "<?php echo $kelurahan; ?>";

      // Contoh data hirarki (sama seperti milikmu)
      const dataDaerah = {
        "Jawa Barat": {
          "Bandung": { "Lengkong": ["Pasir Kaliki", "Cipedes"], "Coblong": ["Dago", "Lebakgede"] },
          "Bekasi": { "Bekasi Selatan": ["Kayuringin Jaya", "Margahayu"], "Bekasi Timur": ["Jatiwarna", "Jatibening"] }
        },
        "DKI Jakarta": {
          "Jakarta Selatan": { "Kebayoran Baru": ["Gandaria Selatan", "Pulo"], "Setiabudi": ["Karet", "Kuningan"] },
          "Jakarta Timur": { "Makasar": ["Bumiayu", "Rawa Badak"], "Matraman": ["Pal Meriam", "Pisangan Baru"] }
        }
      };

      // FUNGSI UBAHAN: Terima 'selectedValue' untuk auto-select
      function isiOpsi(selectElement, options, selectedValue) {
        let currentLabel = selectElement.previousElementSibling.textContent.replace('*','').trim().toLowerCase();
        selectElement.innerHTML = `<option value="" disabled ${selectedValue ? '' : 'selected'}>Pilih ${currentLabel}</option>`;
        
        options.forEach(opt => {
          const optionEL = document.createElement('option');
          optionEL.value = opt;
          optionEL.textContent = opt;
          if (opt === selectedValue) { // Cek jika value ini yang harus dipilih
            optionEL.selected = true;
          }
          selectElement.appendChild(optionEL);
        });
        selectElement.disabled = false;
      }

      // Saat pilih provinsi
      provinsiSelect.addEventListener('change', () => {
        const prov = provinsiSelect.value;
        if (prov && dataDaerah[prov]) {
          // Kirim 'selectedKota' agar terisi jika ada
          isiOpsi(kotaSelect, Object.keys(dataDaerah[prov]), selectedKota);
          kecamatanSelect.innerHTML = '<option value="" disabled selected>Pilih kecamatan</option>';
          kecamatanSelect.disabled = true;
          kelurahanSelect.innerHTML = '<option value="" disabled selected>Pilih kelurahan / desa</option>';
          kelurahanSelect.disabled = true;
        } else {
          // ... reset sisanya ...
        }
      });

      // Saat pilih kota
      kotaSelect.addEventListener('change', () => {
        const prov = provinsiSelect.value;
        const kota = kotaSelect.value;
        if (prov && kota && dataDaerah[prov][kota]) {
          // Kirim 'selectedKec'
          isiOpsi(kecamatanSelect, Object.keys(dataDaerah[prov][kota]), selectedKec);
          kelurahanSelect.innerHTML = '<option value="" disabled selected>Pilih kelurahan / desa</option>';
          kelurahanSelect.disabled = true;
        } else {
          // ... reset sisanya ...
        }
      });

      // Saat pilih kecamatan
      kecamatanSelect.addEventListener('change', () => {
        const prov = provinsiSelect.value;
        const kota = kotaSelect.value;
        const kec = kecamatanSelect.value;
        if (prov && kota && kec && dataDaerah[prov][kota][kec]) {
          // Kirim 'selectedKel'
          isiOpsi(kelurahanSelect, dataDaerah[prov][kota][kec], selectedKel);
        } else {
          // ... reset sisanya ...
        }
      });
      
      // --- PENTING: Trigger Pilihan Saat Halaman Load ---
      // Jika user klik "Back" dari step 3, $provinsi akan terisi oleh PHP.
      // Kita perlu trigger 'change' event-nya agar JS mengisi dropdown 'kota'.
      if (provinsiSelect.value) {
          provinsiSelect.dispatchEvent(new Event('change'));
      }
      // Kita perlu delay sedikit untuk 'kota' dan 'kecamatan'
      // agar DOM-nya sempat ter-update oleh event sebelumnya.
      setTimeout(() => {
          if (kotaSelect.value) {
              kotaSelect.dispatchEvent(new Event('change'));
          }
      }, 100); // 100ms delay
      setTimeout(() => {
          if (kecamatanSelect.value) {
              kecamatanSelect.dispatchEvent(new Event('change'));
          }
      }, 200); // 200ms delay


      // --- FUNGSI SUBMIT (DIUBAH) ---
      form.addEventListener('submit', (e) => {
        let valid = true;
        
        // Sembunyikan semua error dulu
        document.querySelectorAll('.error-msg').forEach(el => el.style.display = 'none');

        // Fungsi cek dan tampilkan error
        function cekField(input, errorId, kondisi, pesan) {
          const errorEl = document.getElementById(errorId);
          if (!kondisi) {
            errorEl.textContent = pesan;
            errorEl.style.display = 'block';
            valid = false;
          }
        }
        
        // Lakukan validasi...
        cekField(form.alamatLengkap, 'alamatLengkap-error', form.alamatLengkap.value.trim().length > 0, 'Alamat lengkap wajib diisi.');
        cekField(form.provinsi, 'provinsi-error', form.provinsi.value !== '', 'Provinsi wajib dipilih.');
        cekField(form.kota, 'kota-error', form.kota.value !== '', 'Kota / kabupaten wajib dipilih.');
        cekField(form.kecamatan, 'kecamatan-error', form.kecamatan.value !== '', 'Kecamatan wajib dipilih.');
        cekField(form.kelurahan, 'kelurahan-error', form.kelurahan.value !== '', 'Kelurahan / desa wajib dipilih.');
        const kodeposVal = form.kodepos.value.trim();
        const kodePosIsValid = /^[0-9]{5}$/.test(kodeposVal);
        cekField(form.kodepos, 'kodepos-error', kodePosIsValid, 'Kode pos wajib berisi 5 digit angka.');

        if (!valid) {
          e.preventDefault(); // <-- HENTIKAN SUBMIT HANYA JIKA TIDAK VALID
        }
        // Jika valid, biarkan form di-submit ke PHP
      });
    })();
  </script>
</body>
</html>