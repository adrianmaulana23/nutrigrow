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
$sql_select = "SELECT * FROM transaksi_alokasi WHERE id = ? AND id_pem = ?";
$stmt_select = $koneksi->prepare($sql_select);
$stmt_select->bind_param("ii", $id_transaksi, $id_pem_session);
$stmt_select->execute();
$result = $stmt_select->get_result();

if ($result->num_rows == 1) {
    // Data ditemukan
    $transaksi = $result->fetch_assoc();
} else {
    // Data tidak ditemukan
    $_SESSION['error_message_form'] = "Error: Data transaksi tidak ditemukan atau Anda tidak memiliki akses.";
    header("location: monitoring_distribusi.php");
    exit();
}

$stmt_select->close();
// JANGAN tutup koneksi dulu, kita akan pakai untuk form
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Alokasi #<?php echo $transaksi['id']; ?></title>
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
                <h1>Edit Transaksi Alokasi #<?php echo htmlspecialchars($transaksi['id']); ?></h1>
                <p>Perbarui data alokasi dana di bawah ini.</p>
            </div>
            <div class="card-body">

                <?php
                // Tampilkan pesan error jika validasi gagal
                if (isset($_SESSION['error_message_form'])) {
                    echo '<div style="background-color: #FEE2E2; color: #991B1B; padding: 12px; border-radius: 6px; margin-bottom: 20px;">' . $_SESSION['error_message_form'] . '</div>';
                    unset($_SESSION['error_message_form']);
                }
                ?>

                <form action="proses_edit_alokasi.php" method="POST">
                    
                    <input type="hidden" name="id_transaksi" value="<?php echo $transaksi['id']; ?>">

                    <div class="form-grid-2col">
                        <div class="form-group">
                            <label for="supplier_nama">Nama Supplier</label>
                            <input type="text" class="form-control" id="supplier_nama" name="supplier_nama" value="<?php echo htmlspecialchars($transaksi['supplier_nama']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="jumlah_dana">Jumlah Dana (Rp)</label>
                            <input type="number" class="form-control" id="jumlah_dana" name="jumlah_dana" value="<?php echo htmlspecialchars($transaksi['jumlah_dana']); ?>" required>
                        </div>
                    </div> <div class="form-group">
                        <label for="tujuan">Tujuan Alokasi</label>
                        <textarea class="form-control" id="tujuan" name="tujuan" rows="4" required><?php echo htmlspecialchars($transaksi['tujuan']); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="status_transaksi">Status</label>
                        <select class="form-control" id="status_transaksi" name="status_transaksi" required>
                            <option value="Pending" <?php if($transaksi['status_transaksi'] == 'Pending') echo 'selected'; ?>>Pending</option>
                            <option value="Approved" <?php if($transaksi['status_transaksi'] == 'Approved') echo 'selected'; ?>>Approved</option>
                            <option value="Rejected" <?php if($transaksi['status_transaksi'] == 'Rejected') echo 'selected'; ?>>Rejected</option>
                        </select>
                    </div>

                    <div class="form-footer">
                        <a href="detail_alokasi.php?id=<?php echo $transaksi['id']; ?>" class="btn btn-secondary">Batal</a>
                        
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>

                </form>
            </div>
        </div>
        
    </div>
    
</body>
</html>