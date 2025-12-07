<?php
// Pastikan path ini sesuai
require_once 'auth.php';
require_once '../config/database.php';

// 1. Ambil ID Konfirmasi dari URL
if (!isset($_GET['id_konfirmasi'])) {
    header("Location: feedbackPage.php");
    exit;
}
$id_konfirmasi = $_GET['id_konfirmasi'];

// 2. AMBIL DATA KONFIRMASI (Info Pengiriman & Supplier)
try {
    // Kita join ke tabel distribusi & supplier untuk dapat info lengkap
    $sql = "SELECT k.*, d.karbohidrat, d.protein, d.sayur, d.buah, s.nama_perusahaan 
            FROM tabel_konfirmasi k
            JOIN distribusi d ON k.id_distribusi = d.id
            JOIN supplier s ON d.id_supplier = s.id
            WHERE k.id_konfirmasi = :id AND k.id_sekolah = :user_id";
            
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id_konfirmasi, ':user_id' => $logged_in_user_id]);
    $data = $stmt->fetch();

    if (!$data) die("Data konfirmasi tidak ditemukan atau Anda tidak berhak mengakses halaman ini.");

    // Format Data untuk Tampilan
    $tgl = date('d F Y', strtotime($data['tanggal_terima']));
    $jam = date('H:i', strtotime($data['waktu_terima']));
    $displayID = "CONF-" . str_pad($data['id_konfirmasi'], 3, '0', STR_PAD_LEFT);
    $supplierName = $data['nama_perusahaan'];
    
    // Gabungkan Menu
    $menu_parts = [];
    if(!empty($data['karbohidrat'])) $menu_parts[] = $data['karbohidrat'];
    if(!empty($data['protein']))     $menu_parts[] = $data['protein'];
    if(!empty($data['sayur']))       $menu_parts[] = $data['sayur'];
    if(!empty($data['buah']))        $menu_parts[] = $data['buah'];
    $menu_display = implode(', ', $menu_parts);

    // Ambil nama penerima dari catatan (Parsing manual sederhana)
    $penerima = "Sekolah";
    if (preg_match('/\(Penerima: (.*?)\)/', $data['catatan'], $matches)) {
        $penerima = $matches[1];
    }

} catch (PDOException $e) {
    die("Error Database: " . $e->getMessage());
}

// 3. PROSES SUBMIT FEEDBACK (POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        // A. Ambil Rating (1-5)
        $r_rasa       = $_POST['rating_rasa'];
        $r_porsi      = $_POST['rating_porsi'];
        $r_suhu       = $_POST['rating_suhu'];
        $r_kemasan    = $_POST['rating_kemasan'];
        $r_kebersihan = $_POST['rating_kebersihan']; 
        
        // B. Ambil Komentar Detail
        $c_rasa       = $_POST['commentRasa'] ?? '-';
        $c_presentasi = $_POST['commentPresentasi'] ?? '-';
        $c_porsi      = $_POST['commentPorsi'] ?? '-';
        $c_suhu       = $_POST['commentSuhu'] ?? '-';
        $c_kemasan    = $_POST['commentKemasan'] ?? '-';
        
        // C. Gabungkan Komentar jadi satu string
        // Format: [Kategori]: Isi komentar.
        $komentar_full = "Rasa: $c_rasa | Presentasi: $c_presentasi | Porsi: $c_porsi | Suhu: $c_suhu | Kemasan: $c_kemasan";
        
        // D. Insert ke Database
        $sql_insert = "INSERT INTO tabel_feedback 
            (id_sekolah, id_konfirmasi, rating_rasa, rating_porsi, rating_suhu, rating_kemasan, rating_kebersihan, komentar) 
            VALUES 
            (:sekolah, :konfirmasi, :rasa, :porsi, :suhu, :kemasan, :kebersihan, :komentar)";
        
        $stmt_ins = $pdo->prepare($sql_insert);
        $stmt_ins->execute([
            ':sekolah'    => $logged_in_user_id,
            ':konfirmasi' => $id_konfirmasi,
            ':rasa'       => $r_rasa,
            ':porsi'      => $r_porsi,
            ':suhu'       => $r_suhu,
            ':kemasan'    => $r_kemasan,
            ':kebersihan' => $r_kebersihan,
            ':komentar'   => $komentar_full
        ]);

        header("Location: feedbackHistory.php?success=1"); 
        exit;

    } catch (PDOException $e) {
        echo "Error Simpan: " . $e->getMessage();
    }
}

// Konfigurasi Header
$pageTitle = "Form Feedback";
$activePage = "feedback";
include 'header.php';
?>

<main class="container">
  <div class="breadcrumb" onclick="window.location.href='feedbackPage.php'">&lt; Kembali</div>
  <h1>Berikan Feedback Kualitas</h1>
  <p>Berikan penilaian detail terhadap kualitas makanan yang diterima</p>

  <section class="section">
    <div>
      <div class="label">Informasi Pengiriman</div>
      <div class="value">ID: <b><?php echo $displayID; ?></b></div>
      <div class="value">Supplier: <b><?php echo htmlspecialchars($supplierName); ?></b></div>
      <div class="value">Tanggal Terima: <b><?php echo $tgl; ?></b></div>
      <div class="value">Waktu: <b><?php echo $jam; ?></b></div>
    </div>
    <div>
      <div class="label">Makanan yang Dikirim</div>
      <div class="value"><?php echo htmlspecialchars($menu_display); ?></div>
      <div class="value"><b>Total: <?php echo $data['jumlah_diterima']; ?> porsi</b></div>
    </div>
    <div>
      <div class="label">Informasi Penerimaan</div>
      <div class="value">Diterima oleh: <b><?php echo htmlspecialchars($penerima); ?></b></div>
      <div class="value">Waktu terima: <b><?php echo $tgl . ' ' . $jam; ?></b></div>
    </div>
  </section>

  <form id="feedbackForm" method="POST">
    
    <div class="step-buttons" aria-label="Step navigasi">
      <button type="button" class="step-button active" id="tab-step-1">1</button>
      <button type="button" class="step-button" id="tab-step-2" disabled>2</button>
    </div>

    <div class="progress-bar" aria-hidden="true">
      <div class="progress-bar-fill" id="progress-fill" style="width:50%;"></div>
    </div>
    <div style="margin-bottom: 20px;"><small id="step-desc">(1 dari 2) Penilaian Rating</small></div>

    <div id="step-1" class="step-content active">
        
        <input type="hidden" name="rating_rasa" id="input_rasa" required>
        <input type="hidden" name="rating_porsi" id="input_porsi" required>
        <input type="hidden" name="rating_suhu" id="input_suhu" required>
        <input type="hidden" name="rating_kemasan" id="input_kemasan" required>
        <input type="hidden" name="rating_kebersihan" id="input_kebersihan" required>

        <div class="rating-overall" style="margin-bottom:20px;">
          <label class="rating-title">Rating Keseluruhan</label>
          <div style="display:flex; gap:4px; font-size:30px; margin-top:6px;">
            <span class="rating-star overall-star" data-value="1">&#9733;</span>
            <span class="rating-star overall-star" data-value="2">&#9733;</span>
            <span class="rating-star overall-star" data-value="3">&#9733;</span>
            <span class="rating-star overall-star" data-value="4">&#9733;</span>
            <span class="rating-star overall-star" data-value="5">&#9733;</span>
          </div>
          <small>Rating ini otomatis dihitung dari rata-rata di bawah</small>
        </div>

        <div class="category-ratings">
          <div class="rating-box">
            <div class="rating-title">Rating Rasa <span style="color:red">*</span></div>
            <div role="radiogroup" class="ratings" data-target="input_rasa">
              <span data-value="1" class="rating-star">&#9733;</span><span data-value="2" class="rating-star">&#9733;</span><span data-value="3" class="rating-star">&#9733;</span><span data-value="4" class="rating-star">&#9733;</span><span data-value="5" class="rating-star">&#9733;</span>
            </div>
            <div class="rating-desc">Cita rasa makanan</div>
          </div>

          <div class="rating-box">
            <div class="rating-title">Rating Porsi <span style="color:red">*</span></div>
            <div role="radiogroup" class="ratings" data-target="input_porsi">
              <span data-value="1" class="rating-star">&#9733;</span><span data-value="2" class="rating-star">&#9733;</span><span data-value="3" class="rating-star">&#9733;</span><span data-value="4" class="rating-star">&#9733;</span><span data-value="5" class="rating-star">&#9733;</span>
            </div>
            <div class="rating-desc">Ukuran porsi makanan</div>
          </div>

          <div class="rating-box">
            <div class="rating-title">Rating Suhu <span style="color:red">*</span></div>
            <div role="radiogroup" class="ratings" data-target="input_suhu">
              <span data-value="1" class="rating-star">&#9733;</span><span data-value="2" class="rating-star">&#9733;</span><span data-value="3" class="rating-star">&#9733;</span><span data-value="4" class="rating-star">&#9733;</span><span data-value="5" class="rating-star">&#9733;</span>
            </div>
            <div class="rating-desc">Suhu saat diterima</div>
          </div>

          <div class="rating-box">
            <div class="rating-title">Rating Kemasan <span style="color:red">*</span></div>
            <div role="radiogroup" class="ratings" data-target="input_kemasan">
              <span data-value="1" class="rating-star">&#9733;</span><span data-value="2" class="rating-star">&#9733;</span><span data-value="3" class="rating-star">&#9733;</span><span data-value="4" class="rating-star">&#9733;</span><span data-value="5" class="rating-star">&#9733;</span>
            </div>
            <div class="rating-desc">Kualitas kemasan</div>
          </div>

          <div class="rating-box">
            <div class="rating-title">Rating Kebersihan <span style="color:red">*</span></div>
            <div role="radiogroup" class="ratings" data-target="input_kebersihan">
              <span data-value="1" class="rating-star">&#9733;</span><span data-value="2" class="rating-star">&#9733;</span><span data-value="3" class="rating-star">&#9733;</span><span data-value="4" class="rating-star">&#9733;</span><span data-value="5" class="rating-star">&#9733;</span>
            </div>
            <div class="rating-desc">Kebersihan makanan</div>
          </div>
        </div>

        <div class="action-btn">
          <button type="button" class="next-btn" onclick="goToStep(2)">Selanjutnya</button>
        </div>
    </div>

    <div id="step-2" class="step-content">
        
        <div class="question-block">
          <label class="question-title">Komentar Rating Rasa</label>
          <div class="question-subtitle">Pendapat terkait cita rasa makanan.</div>
          <textarea name="commentRasa" class="textarea-comment" placeholder="Tulis komentar..."></textarea>
        </div>

        <div class="question-block">
          <label class="question-title">Komentar Rating Presentasi</label>
          <div class="question-subtitle">Pendapat terkait tampilan makanan.</div>
          <textarea name="commentPresentasi" class="textarea-comment" placeholder="Tulis komentar..."></textarea>
        </div>

        <div class="question-block">
          <label class="question-title">Komentar Rating Porsi</label>
          <div class="question-subtitle">Pendapat terkait ukuran porsi.</div>
          <textarea name="commentPorsi" class="textarea-comment" placeholder="Tulis komentar..."></textarea>
        </div>
        
        <div class="question-block">
          <label class="question-title">Komentar Rating Suhu</label>
          <div class="question-subtitle">Pendapat terkait suhu makanan.</div>
          <textarea name="commentSuhu" class="textarea-comment" placeholder="Tulis komentar..."></textarea>
        </div>
        
        <div class="question-block">
          <label class="question-title">Komentar Rating Kemasan</label>
          <div class="question-subtitle">Pendapat terkait kualitas kemasan.</div>
          <textarea name="commentKemasan" class="textarea-comment" placeholder="Tulis komentar..."></textarea>
        </div>

        <div class="action-btn" style="display:flex; gap:10px;">
          <button type="button" class="cancel-btn" onclick="goToStep(1)" style="flex:1;">Kembali</button>
          <button type="submit" class="submit-btn" style="flex:2;">Kirim Feedback</button>
        </div>
    </div>

  </form>
</main>

<?php include 'footer.php'; ?>

<script>
  // STEP LOGIC
  function goToStep(step) {
    if (step === 2) {
        if (!validateStep1()) {
            alert("Mohon isi semua rating di Step 1!");
            return;
        }
    }

    document.querySelectorAll('.step-content').forEach(el => el.classList.remove('active'));
    document.getElementById('step-' + step).classList.add('active');

    if (step === 1) {
        document.getElementById('progress-fill').style.width = '50%';
        document.getElementById('step-desc').textContent = '(1 dari 2) Penilaian Rating';
        document.getElementById('tab-step-1').classList.add('active');
        document.getElementById('tab-step-2').classList.remove('active');
    } else {
        document.getElementById('progress-fill').style.width = '100%';
        document.getElementById('step-desc').textContent = '(2 dari 2) Komentar Detail';
        document.getElementById('tab-step-1').classList.remove('active');
        document.getElementById('tab-step-2').classList.add('active');
    }
    window.scrollTo(0,0);
  }

  // VALIDASI STEP 1
  function validateStep1() {
    const ids = ['input_rasa', 'input_porsi', 'input_suhu', 'input_kemasan', 'input_kebersihan'];
    for (let id of ids) {
        if (!document.getElementById(id).value) return false;
    }
    return true;
  }

  // RATING LOGIC
  document.querySelectorAll('.ratings').forEach(group => {
    const targetInput = document.getElementById(group.dataset.target);
    const stars = group.querySelectorAll('.rating-star');

    stars.forEach(star => {
      star.addEventListener('click', () => {
        const value = star.dataset.value;
        targetInput.value = value;
        stars.forEach(s => s.classList.toggle('selected', s.dataset.value <= value));
        updateOverall();
      });
    });
  });

  function updateOverall() {
      const vals = [
          document.getElementById('input_rasa').value,
          document.getElementById('input_porsi').value,
          document.getElementById('input_suhu').value,
          document.getElementById('input_kemasan').value,
          document.getElementById('input_kebersihan').value
      ].map(Number).filter(v => v > 0);
      
      if (vals.length > 0) {
          const avg = Math.round(vals.reduce((a, b) => a + b, 0) / vals.length);
          document.querySelectorAll('.overall-star').forEach(s => {
              s.classList.toggle('selected', s.dataset.value <= avg);
          });
      }
  }
</script>

</body>
</html>