<?php
// Selalu mulai session di awal
session_start();

// Cek apakah pengguna sudah login dan rolenya 'pem'
if (!isset($_SESSION['is_login']) || $_SESSION['role'] !== 'pemerintah') {
    header("Location: ../login.php");
    exit();
}

// 1. Hubungkan ke database
require_once '../config/database.php';

// Ambil data dari session untuk ditampilkan
$nama_instansi = $_SESSION['nama_instansi'];
$initial = strtoupper(substr($nama_instansi, 0, 1));
$id_pem_session = $_SESSION['user_id']; // ID pengguna PEM yang sedang login

// 2. Cek apakah 'id' ada di URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['error_message_form'] = "Error: ID Transaksi tidak ditemukan.";
    header("location: monitoring_distribusi.php");
    exit();
}

// 3. Ambil ID dari URL dan amankan
$id_transaksi = (int)$_GET['id'];

// 4. Ambil data transaksi SPESIFIK dari database
// PENTING: Kita tambahkan 'id_pem = ?' untuk keamanan,
// agar pengguna tidak bisa melihat data milik instansi lain
$sql_select = "SELECT * FROM transaksi_alokasi WHERE id = ? AND id_pem = ?";
$stmt_select = $koneksi->prepare($sql_select);
$stmt_select->bind_param("ii", $id_transaksi, $id_pem_session);
$stmt_select->execute();
$result = $stmt_select->get_result();

if ($result->num_rows == 1) {
    // Data ditemukan
    $transaksi = $result->fetch_assoc();
} else {
    // Data tidak ditemukan (mungkin ID-nya salah atau bukan miliknya)
    $_SESSION['error_message_form'] = "Error: Data transaksi tidak ditemukan atau Anda tidak memiliki akses.";
    header("location: monitoring_distribusi.php");
    exit();
}

$stmt_select->close();
$koneksi->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Alokasi #<?php echo $transaksi['id']; ?></title>
    <link rel="stylesheet" href="../asset/css/style-dashboard.css">
    <link rel="stylesheet" href="../asset/css/style-fitur.css">
</head>
<body>

    <nav class="navbar">
        <div class="navbar-left">
            <div class="navbar-brand"><span>N</span>NutriGrow</div>
            <div class="navbar-links">
                <a href="dashboard_pem.php">Dashboard</a>
                <a href="alokasi_dana.php">Alokasi Dana</a>
                <a href="monitoring_distribusi.php" class="active">Monitoring Distribusi</a>
            </div>
        </div>
        <div class="navbar-user">
            <a href="profil_pem.php" style="display: flex; align-items: center; gap: 12px; text-decoration: none;">
                <span class="navbar-user-name"><?php echo htmlspecialchars($nama_instansi); ?></span>
                <div class="navbar-user-avatar"><?php echo htmlspecialchars($initial); ?></div>
            </a>
            <a href="logout.php" style="margin-left: 16px; ...">Logout</a>
        </div>
    </nav>

    <div class="container">
        
        <div class="card">
            <div class="card-header">
                <h1>Detail Transaksi Alokasi #<?php echo htmlspecialchars($transaksi['id']); ?></h1>
                <p>Menampilkan data lengkap untuk alokasi dana.</p>
            </div>
            <div class="card-body">

                <form>
                    
                    <div class="form-grid-2col">
                        <div class="form-group">
                            <label for="supplier_nama">Nama Supplier</label>
                            <input type="text" class="form-control" id="supplier_nama" value="<?php echo htmlspecialchars($transaksi['supplier_nama']); ?>" disabled>
                        </div>

                        <div class="form-group">
                            <label for="jumlah_dana">Jumlah Dana (Rp)</label>
                            <input type="text" class="form-control" id="jumlah_dana" value="Rp <?php echo number_format($transaksi['jumlah_dana'], 0, ',', '.'); ?>" disabled>
                        </div>
                    </div> <div class="form-group">
                        <label for="tujuan">Tujuan Alokasi</label>
                        <textarea class="form-control" id="tujuan" rows="4" disabled><?php echo htmlspecialchars($transaksi['tujuan']); ?></textarea>
                    </div>

                    <div class="form-grid-2col">
                        <div class="form-group">
                            <label for="status_transaksi">Status</label>
                            <input type="text" class="form-control" id="status_transaksi" value="<?php echo htmlspecialchars($transaksi['status_transaksi']); ?>" disabled>
                        </div>
                        <div class="form-group">
                            <label for="tanggal_alokasi">Tanggal Dibuat</label>
                            <input type="text" class="form-control" id="tanggal_alokasi" value="<?php echo date('d F Y H:i:s', strtotime($transaksi['tanggal_alokasi'])); ?>" disabled>
                        </div>
                    </div>


                    <div class="form-footer">
                        <a href="monitoring_distribusi.php" class="btn btn-secondary">Kembali</a>
                        <a href="edit_alokasi.php?id=<?php echo $transaksi['id']; ?>" class="btn btn-primary">Edit Transaksi Ini</a>
                    </div>

                </form>
            </div>
        </div>
        
    </div>
    
</body>
</html>