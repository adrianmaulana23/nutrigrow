<?php
// Selalu mulai session di awal
session_start();

// Cek apakah pengguna sudah login dan rolenya 'pem'
if (!isset($_SESSION['is_login']) || $_SESSION['role'] !== 'pemerintah') {
    header("Location: ../login.php");
    exit();
}


// Ambil data dari session untuk ditampilkan
$nama_instansi = $user_data['nama_instansi'] ?? 'Belum ada nama';
$initial = strtoupper(substr($nama_instansi, 0, 1));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alokasi Dana</title>
    
    <link rel="stylesheet" href="../asset/css/style-dashboard.css">
    <link rel="stylesheet" href="../asset/css/style-fitur.css">

</head>
<body>

    <nav class="navbar">
        <div class="navbar-left">
            <div class="navbar-brand"><span>N</span>NutriGrow</div>
            <div class="navbar-links">
                <a href="dashboard_pem.php">Dashboard</a>
                <a href="alokasi_dana.php" class="active">Alokasi Dana</a>
                <a href="monitoring_distribusi.php">Monitoring Distribusi</a>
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
                <h1>Formulir Input Transaksi</h1>
                <p>Masukkan detail alokasi dana baru untuk supplier.</p>
            </div>
            <div class="card-body">

                <?php
                // Tampilkan pesan sukses jika ada
                if (isset($_SESSION['success_message'])) {
                    echo '<div style="background-color: #D1FAE5; color: #065F46; padding: 12px; border-radius: 6px; margin-bottom: 20px;">' . $_SESSION['success_message'] . '</div>';
                    unset($_SESSION['success_message']);
                }
                // Tampilkan pesan error jika ada
                if (isset($_SESSION['error_message_form'])) {
                    echo '<div style="background-color: #FEE2E2; color: #991B1B; padding: 12px; border-radius: 6px; margin-bottom: 20px;">' . $_SESSION['error_message_form'] . '</div>';
                    unset($_SESSION['error_message_form']);
                }
                ?>

                <form action="proses_alokasi.php" method="POST">
                    
                    <div class="form-grid-2col">
                        <div class="form-group">
                            <label for="supplier_nama">Nama Supplier <span>*</span></label>
                            <input type="text" class="form-control" id="supplier_nama" name="supplier_nama" placeholder="Misal: PT Makanan Sehat" required>
                        </div>

                        <div class="form-group">
                            <label for="jumlah_dana">Jumlah Dana (Rp) <span>*</span></label>
                            <input type="number" class="form-control" id="jumlah_dana" name="jumlah_dana" placeholder="Contoh: 5000000" required min="1">
                        </div>
                    </div> <div class="form-group">
                        <label for="tujuan">Tujuan Alokasi <span>*</span></label>
                        <textarea class="form-control" id="tujuan" name="tujuan" rows="4" placeholder="Jelaskan tujuan pengiriman dana ini..." required></textarea>
                    </div>

                    <div class="form-footer">
                        <button type="reset" class="btn btn-secondary">Reset Form</button>
                        <button type="submit" class="btn btn-primary">Simpan & Kirim Alokasi</button>
                    </div>

                </form>
            </div>
        </div>
        
    </div>
    
</body>
</html>