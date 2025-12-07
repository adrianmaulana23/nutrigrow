<?php
// Pastikan path ini sesuai
require_once 'auth.php';
require_once '../config/database.php';

// 1. AMBIL DATA DARI URL (Dikirim dari confirmationFood.php)
// Kita pakai id_distribusi yang asli dari database temanmu
$id_distribusi = $_GET['id_distribusi'] ?? null;
$supplier_name = $_GET['supplier'] ?? '-';
$total_porsi   = $_GET['total'] ?? 0;
$menu_display  = $_GET['menu'] ?? '-';

// Cek Validitas ID (Jika kosong, kembalikan ke dashboard)
if (!$id_distribusi) {
    header("Location: confirmationFood.php");
    exit;
}

$message = '';

// 2. PROSES SUBMIT FORM (POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        // Mulai Transaksi (Agar Insert & Update terjadi bersamaan)
        $pdo->beginTransaction();

        // A. Ambil Input Form
        $jumlah = $_POST['jumlahPorsi'];
        $waktu = $_POST['waktuPenerimaan'];
        $kondisi_mkn = $_POST['kondisiMakanan'];
        $suhu = $_POST['suhuMakanan'];
        $kemasan = $_POST['kondisiKemasan'];
        $penerima = $_POST['diterimaOleh'];
        $catatan = $_POST['catatanTambahan'];
        
        $kondisi_full = "Makanan: $kondisi_mkn, Suhu: $suhu, Kemasan: $kemasan";
        
        // B. Upload Foto Bukti
        $nama_foto = null;
        if (isset($_FILES['fotoBukti']) && $_FILES['fotoBukti']['error'] == 0) {
            // Folder upload di root/uploads/bukti/ (naik satu level dari sekolah)
            $target_dir = "../uploads/bukti/"; 
            if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
            
            $ext = pathinfo($_FILES["fotoBukti"]["name"], PATHINFO_EXTENSION);
            $nama_foto = "BUKTI_" . uniqid() . "." . $ext;
            move_uploaded_file($_FILES["fotoBukti"]["tmp_name"], $target_dir . $nama_foto);
        }

        // C. INSERT ke Tabel Sekolah (tabel_konfirmasi)
        $sql_insert = "INSERT INTO tabel_konfirmasi 
                       (id_sekolah, id_distribusi, tanggal_terima, waktu_terima, menu_diterima, jumlah_diterima, kondisi_makanan, catatan, foto_bukti) 
                       VALUES (:sekolah, :dist, CURDATE(), :waktu, :menu, :jumlah, :kondisi, :catatan, :foto)";
        
        $stmt = $pdo->prepare($sql_insert);
        $stmt->execute([
            ':sekolah' => $logged_in_user_id,
            ':dist' => $id_distribusi,
            ':waktu' => $waktu,
            ':menu' => $menu_display,
            ':jumlah' => $jumlah,
            ':kondisi' => $kondisi_full,
            ':catatan' => $catatan . " (Penerima: $penerima)",
            ':foto' => $nama_foto
        ]);

        // D. UPDATE Tabel Supplier (distribusi) 
        // Ubah status jadi 'diterima' dan isi jam_terima
        $sql_update = "UPDATE distribusi 
               SET status = 'diterima', jam_terima = :waktu 
               WHERE id_distribusi = :id_distribusi";
        $stmt_up = $pdo->prepare($sql_update);
        $stmt_up->execute([':waktu' => $waktu, ':id_distribusi' => $id_distribusi]);

        // Jika semua sukses, simpan perubahan
        $pdo->commit(); 
        
        header("Location: confirmationHistory.php?success=1");
        exit;

    } catch (Exception $e) {
        // Jika ada error, batalkan semua perubahan
        $pdo->rollBack(); 
        $message = "Gagal menyimpan: " . $e->getMessage();
    }
}

// Konfigurasi Header
$pageTitle = "Form Konfirmasi Penerimaan";
$activePage = "confirmation";
include 'header.php'; 
?>

<main>
  <h1>Form Konfirmasi Penerimaan</h1>
  <p class="form-subtitle" style="color:#6b7280; margin-bottom:24px;">
      ID Pengiriman: <strong>DIST-<?php echo htmlspecialchars($id_distribusi); ?></strong> - <?php echo htmlspecialchars($supplier_name); ?>
  </p>
  
  <?php if($message): ?>
      <div style="background:#fee2e2; color:#991b1b; padding:10px; border-radius:5px; margin-bottom:15px;"><?php echo $message; ?></div>
  <?php endif; ?>

  <div class="tabs" role="tablist" aria-label="Navigasi halaman konfirmasi">
    <button type="button" class="tab-btn" onclick="window.location.href = 'confirmationFood.php';">
      Menunggu Konfirmasi
    </button>
    <button type="button" class="tab-btn active" disabled>
      Form Konfirmasi
    </button>
  </div>

  <div class="form-card">
    <form id="confirmationForm" method="POST" enctype="multipart/form-data" novalidate>
      
      <label for="jumlahPorsi">Jumlah Porsi Diterima *</label>
      <input type="number" id="jumlahPorsi" name="jumlahPorsi" value="<?php echo $total_porsi; ?>" required />

      <label for="waktuPenerimaan">Waktu Penerimaan *</label>
      <input type="time" id="waktuPenerimaan" name="waktuPenerimaan" value="<?php echo date('H:i'); ?>" required />

      <label for="fotoBukti">Foto Bukti Makanan (Wajib)</label>
      <input type="file" id="fotoBukti" name="fotoBukti" accept="image/*" required style="margin-bottom: 20px;" />

      <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 10px;">
          <div>
              <label>Kondisi Makanan</label>
              <select name="kondisiMakanan">
                <option value="Baik">Baik</option>
                <option value="Rusak">Rusak</option>
                <option value="Sebagian Rusak">Sebagian Rusak</option>
              </select>
          </div>
          <div>
              <label>Suhu</label>
              <select name="suhuMakanan">
                <option value="Hangat">Hangat</option>
                <option value="Dingin">Dingin</option>
                <option value="Panas">Panas</option>
              </select>
          </div>
          <div>
              <label>Kemasan</label>
              <select name="kondisiKemasan">
                <option value="Baik">Baik</option>
                <option value="Rusak">Rusak</option>
                <option value="Robek">Robek</option>
              </select>
          </div>
      </div>

      <label for="diterimaOleh" style="margin-top:15px;">Diterima Oleh *</label>
      <input type="text" id="diterimaOleh" name="diterimaOleh" placeholder="Nama petugas penerima" required />

      <label for="catatanTambahan">Catatan Tambahan</label>
      <textarea id="catatanTambahan" name="catatanTambahan" placeholder="Catatan tambahan (opsional)..."></textarea>

      <div class="summary-box" aria-label="Ringkasan pengiriman">
        <div class="summary-item"><span class="summary-label">ID:</span><span class="summary-value">DIST-<?php echo htmlspecialchars($id_distribusi); ?></span></div>
        <div class="summary-item"><span class="summary-label">Supplier:</span><span class="summary-value"><?php echo htmlspecialchars($supplier_name); ?></span></div>
        <div class="summary-item"><span class="summary-label">Menu:</span><span class="summary-value"><?php echo htmlspecialchars($menu_display); ?></span></div>
        <div class="summary-item"><span class="summary-label">Jadwal Porsi:</span><span class="summary-value"><?php echo htmlspecialchars($total_porsi); ?></span></div>
        <div class="summary-item"><span class="summary-label">Tanggal:</span><span class="summary-value"><?php echo date('d M Y'); ?></span></div>
      </div>

      <div class="btn-group">
        <button type="button" class="cancel-btn" onclick="window.location.href='confirmationFood.php'">Batal</button>
        <button type="submit" class="submit-btn">Simpan & Terima</button>
      </div>
    </form>
  </div>
</main>

<?php include 'footer.php'; ?>

<script>
  // Validasi Sederhana di Client Side
  const form = document.getElementById('confirmationForm');
  form.addEventListener('submit', e => {
    const jumlah = form.jumlahPorsi.value;
    const penerima = form.diterimaOleh.value;
    
    if (!jumlah || jumlah <= 0) {
        alert("Jumlah porsi harus valid!");
        e.preventDefault();
        return;
    }
    if (!penerima.trim()) {
        alert("Nama penerima wajib diisi!");
        e.preventDefault();
        return;
    }
  });
</script>

</body>
</html>