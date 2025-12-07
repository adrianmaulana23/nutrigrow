<?php
// 1. Guard & Koneksi
require_once 'auth.php';              // memanggil session_start dan cek login
require_once '../config/database.php';   // koneksi = $conn (PDO)

// Variabel pesan update
$update_message = '';

/* -----------------------------------------------------------
   2. LOGIKA UPDATE PROFIL (JIKA FORM SUBMIT)
----------------------------------------------------------- */
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    try {
        $namaSekolah = trim($_POST['namaSekolah']);
        $alamatSekolah = trim($_POST['alamatSekolah']);
        $emailSekolah = trim($_POST['emailSekolah']);
        $npsn = trim($_POST['npsn']);
        $nomorSekolah = trim($_POST['nomorSekolah']);
        $namaPIC = trim($_POST['namaPIC']);
        $namaKepalaSekolah = trim($_POST['namaKepalaSekolah']);

        // Query UPDATE berdasarkan id_user
        $sql_update = "UPDATE profil_sekolah SET
                        nama_sekolah = :nama,
                        alamat_lengkap = :alamat,
                        email_sekolah = :email,
                        npsn = :npsn,
                        telepon_kantor = :telp,
                        nama_pic = :pic,
                        nama_kepala_sekolah = :kepsek
                    WHERE id_user = :id";

        $stmt = $conn->prepare($sql_update);
        $stmt->execute([
            ':nama' => $namaSekolah,
            ':alamat' => $alamatSekolah,
            ':email' => $emailSekolah,
            ':npsn' => $npsn,
            ':telp' => $nomorSekolah,
            ':pic' => $namaPIC,
            ':kepsek' => $namaKepalaSekolah,
            ':id' => $logged_in_user_id
        ]);

        $update_message = "Profil berhasil diperbarui!";
    } catch (PDOException $e) {
        $update_message = "Gagal memperbarui profil: " . $e->getMessage();
    }
}

/* -----------------------------------------------------------
   3. AMBIL DATA PROFIL SEKOLAH
----------------------------------------------------------- */
try {
    $sql = "SELECT * FROM profil_sekolah WHERE id_user = :id LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->execute([':id' => $logged_in_user_id]);
    $sekolah = $stmt->fetch();
    function safe($arr, $key, $default = "masukkan data") {
    return isset($arr[$key]) && trim($arr[$key]) !== "" ? htmlspecialchars($arr[$key]) : $default;
}

    if (!$sekolah) {
        die("Data sekolah tidak ditemukan. Hubungi admin.");
    }

} catch (PDOException $e) {
    die("Gagal mengambil data sekolah: " . $e->getMessage());
}

// Variabel untuk header
$pageTitle = "Manajemen Profil - NutriGrow";
$nama_sekolah = $sekolah['nama_sekolah'];

include 'header.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title><?= $pageTitle ?></title>
<link rel="stylesheet" href="../asset/css/style2.css">
<style>
.update-message {
    padding: 12px; margin-bottom:15px; border-radius:6px;
    background:#d4edda; color:#155724; border:1px solid #c3e6cb;
}
.update-message.error {
    background:#f8d7da; color:#721c24; border:1px solid #f5c6cb;
}
.editable { background:#f0f9ff; border:1px solid #0284c7; }
</style>
</head>
<body>

<main role="main">

<!-- SIDEBAR -->
<aside class="sidebar">
    <div class="avatar">🏫</div>
    <div class="school-name"><?= htmlspecialchars($sekolah['nama_sekolah']) ?></div>

    <div class="school-status">
        Status: <?= safe($sekolah, 'status_akun') ?>
    </div>

    <nav class="sidebar-nav">
        <button class="active" onclick="location.href='schoolProfile.php'">Profil Sekolah</button>
        <button onclick="location.href='schoolProfileSecurity.php'">Keamanan</button>
        <button onclick="location.href='schoolProfileNotifications.php'">Notifikasi</button>
        <button onclick="location.href='../logout.php'" style="color:red;margin-top:20px;">Logout</button>
    </nav>
</aside>

<!-- KONTEN PROFIL -->
<section class="profile-content">
    <header>
        <h2>Informasi Profil Sekolah</h2>

        <button type="button" class="edit-btn" id="editBtn" aria-pressed="false">
            ✏️ Edit Profil
        </button>
    </header>

    <form id="profileForm" method="POST" action="schoolProfile.php">
        
        <?php if ($update_message): ?>
        <div class="update-message <?= strpos($update_message, 'Gagal') !== false ? 'error' : '' ?>">
            <?= $update_message ?>
        </div>
        <?php endif; ?>

        <div class="profile-info">
            <label>Nama Sekolah</label>
            <input type="text" name="namaSekolah" readonly 
                value="<?= safe($sekolah, 'nama_sekolah') ?>">

            <label>Alamat Sekolah</label>
            <input type="text" name="alamatSekolah" readonly 
                value="<?= safe($sekolah, 'alamat_lengkap') ?>">

            <label>Email Sekolah</label>
            <input type="email" name="emailSekolah" readonly 
                value="<?= safe($sekolah, 'email_sekolah') ?>">

            <label>NPSN</label>
            <input type="text" name="npsn" readonly 
                value="<?= safe($sekolah, 'npsn') ?>">

            <label>Nomor Sekolah</label>
            <input type="text" name="nomorSekolah" readonly 
                value="<?= safe($sekolah, 'telepon_kantor') ?>">

            <label>Nama PIC</label>
            <input type="text" name="namaPIC" readonly 
                value="<?= safe($sekolah, 'nama_pic') ?>">

            <label>Nama Kepala Sekolah</label>
            <input type="text" name="namaKepalaSekolah" readonly 
                value="<?= safe($sekolah, 'nama_kepala_sekolah') ?>">
        </div>

    </form>

    <!-- Statistik dummy -->
    <div class="statistics-box">
        <div><span class="number">127</span><div>Porsi Diterima</div></div>
        <div><span class="number">45,230</span><div>Total Pengiriman</div></div>
        <div><span class="number">98.5%</span><div>Feedback Diberikan</div></div>
    </div>

</section>

</main>

<?php include 'footer.php'; ?>

<script>
const editBtn = document.getElementById('editBtn');
const form = document.getElementById('profileForm');
const inputs = form.querySelectorAll('input');

editBtn.addEventListener('click', () => {
    const editing = editBtn.getAttribute('aria-pressed') === 'true';
    const newState = !editing;
    editBtn.setAttribute('aria-pressed', newState);

    if (newState) {
        editBtn.textContent = "💾 Simpan Profil";
        inputs.forEach(i => { i.readOnly = false; i.classList.add('editable'); });
    } else {
        form.submit(); // Save
    }
});
</script>

</body>
</html>
