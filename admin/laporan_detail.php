<?php
session_start();
require_once '../config/database.php';

// Cek Login
if (!isset($_SESSION['is_login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$message = '';
$detail_laporan = null;

if (isset($_GET['id'])) {
    $id_laporan = $_GET['id'];

    // --- 1. PROSES UPDATE (Validasi/Tolak) ---
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $aksi = $_POST['aksi'] ?? '';
        $catatan_admin = $_POST['catatan_admin'] ?? '';
        
        $new_status = '';
        if ($aksi == 'validasi') $new_status = 'valid';
        elseif ($aksi == 'tolak') $new_status = 'invalid';

        if ($new_status) {
            try {
                $sql = "UPDATE penerimaan SET status_validasi_admin = :status, catatan_admin = :catatan WHERE id_penerimaan = :id";
                $stmt = $conn->prepare($sql);
                $stmt->execute([
                    ':status' => $new_status,
                    ':catatan' => $catatan_admin,
                    ':id' => $id_laporan
                ]);
                $message = '<div class="alert success">Laporan berhasil diperbarui menjadi <b>' . strtoupper($new_status) . '</b>.</div>';
            } catch (PDOException $e) {
                $message = '<div class="alert error">Gagal: ' . $e->getMessage() . '</div>';
            }
        }
    }

    // --- 2. PROSES READ DETAIL ---
    $query = "SELECT 
                p.*, 
                d.menu_makanan,
                s.nama_sekolah as pengirim,
                s.npsn
              FROM penerimaan p
              JOIN distribusi d ON p.id_distribusi = d.id_distribusi
              JOIN profil_sekolah s ON d.id_sekolah = s.id_sekolah
              WHERE p.id_penerimaan = :id";
    
    $stmt = $conn->prepare($query);
    $stmt->execute([':id' => $id_laporan]);
    $detail_laporan = $stmt->fetch();
}

if (!$detail_laporan && !isset($_POST['aksi'])) {
    $message = '<div class="alert error">Laporan tidak ditemukan.</div>';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Laporan - NutriGrow</title>
    <link rel="stylesheet" href="../asset/css/style.css"> 
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="navbar">
        <div class="logo">NutriGrow Admin</div>
        <div class="profile-nav-area">
            <span class="username-nav"><?php echo $_SESSION['nama']; ?></span>
        </div>
    </div>

    <div class="register-header-banner management-banner validation-banner">
        <h1>Detail Validasi</h1>
    </div>

    <div class="container user-management-page validation-page">
        <?php echo $message; ?>

        <?php if ($detail_laporan): ?>
        <div class="card validation-card detail-report-card">
            <h2>Detail Laporan Penerimaan</h2>
            
            <form method="POST" class="report-detail-form">
                <div class="form-group">
                    <label>Pengirim (Sekolah)</label>
                    <input type="text" value="<?php echo htmlspecialchars($detail_laporan['pengirim']); ?>" disabled>
                </div>
                
                <div class="form-group">
                    <label>Tanggal Terima</label>
                    <input type="text" value="<?php echo date('d F Y H:i', strtotime($detail_laporan['tgl_terima'])); ?>" disabled>
                </div>

                <div class="form-group">
                    <label>Menu Diterima</label>
                    <input type="text" value="<?php echo htmlspecialchars($detail_laporan['menu_makanan']); ?>" disabled>
                </div>
                
                <div class="form-group">
                    <label>Bukti Foto</label>
                    <div class="image-placeholder">
                        <?php if($detail_laporan['bukti_foto_sekolah']): ?>
                            <img src="../uploads/bukti_distribusi/<?php echo $detail_laporan['bukti_foto_sekolah']; ?>" alt="Bukti" style="max-width:100%; border-radius:8px;">
                        <?php else: ?>
                            <p>Tidak ada foto bukti</p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="form-group">
                    <label>Catatan Sekolah</label>
                    <textarea disabled><?php echo htmlspecialchars($detail_laporan['catatan_sekolah']); ?></textarea>
                </div>

                <hr style="margin: 30px 0;">
                
                <div class="form-group">
                    <label>Status Validasi Saat Ini</label>
                    <input type="text" value="<?php echo strtoupper($detail_laporan['status_validasi_admin']); ?>" disabled 
                           style="font-weight:bold; color: <?php echo ($detail_laporan['status_validasi_admin']=='valid')?'green':'orange'; ?>">
                </div>

                <div class="form-group">
                    <label>Catatan Admin</label>
                    <textarea name="catatan_admin" placeholder="Tuliskan alasan validasi/penolakan..."><?php echo htmlspecialchars($detail_laporan['catatan_admin'] ?? ''); ?></textarea>
                </div>
                
                <div class="form-actions center action-buttons-detail">
                    <button type="submit" name="aksi" value="validasi" class="btn btn-success">Validasi</button>
                    <button type="submit" name="aksi" value="tolak" class="btn btn-danger">Tolak</button>
                    <a href="laporan_validasi.php" class="btn btn-secondary">Kembali</a>
                </div>
            </form>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>