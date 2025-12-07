<?php
// --- Dummy data (nanti bisa diganti query database) ---
$user_data = [
    'nama_lengkap' => 'Siti Nurlaela',
    'status_akun'  => 'Aktif',
    'email'        => 'adminsiti@gmail.com',
    'tgl_registrasi' => '08-11-2025',
];

// Jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Ambil data form
    $nama_lengkap = $_POST['nama_lengkap'] ?? '';
    $email = $_POST['email'] ?? '';
    $status_akun = $_POST['status_akun'] ?? '';

    // TODO: Proses update ke database nanti
    // Redirect kembali ke profile setelah sukses
    header("Location: profile.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil - NutriGrow</title>
    <link rel="stylesheet" href="../asset/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>

    <div class="navbar">
        <div class="logo">NutriGrow</div>
        <div class="profile-nav-area">
            <div class="avatar-sm">S</div>
            <span class="username-nav"><?php echo htmlspecialchars($user_data['nama_lengkap']); ?></span>
        </div>
    </div>

    <div class="container profile-page">
        
        <h1>Edit Profil</h1>
        <p class="intro-text">Ubah informasi profil Admin Anda</p>

        <div class="profile-content-wrapper">

            <div class="profile-detail-card card" style="width:100%">
                
                <div class="card-header">
                    <h2>Form Edit Profil</h2>
                    <a href="profile.php" class="btn btn-edit-profile" style="background:#999">
                        Batal
                    </a>
                </div>

                <form method="POST" class="profile-details-grid">

                    <div class="detail-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" 
                            value="<?php echo htmlspecialchars($user_data['nama_lengkap']); ?>" required>
                    </div>

                    <div class="detail-group">
                        <label>Email</label>
                        <input type="email" name="email"
                            value="<?php echo htmlspecialchars($user_data['email']); ?>" required>
                    </div>

                    <div class="detail-group">
                        <label>Status Akun</label>
                        <select name="status_akun" required>
                            <option value="Aktif" <?php echo $user_data['status_akun'] == 'Aktif' ? 'selected' : ''; ?>>
                                Aktif
                            </option>
                            <option value="Pending" <?php echo $user_data['status_akun'] == 'Pending' ? 'selected' : ''; ?>>
                                Pending
                            </option>
                            <option value="Ditolak" <?php echo $user_data['status_akun'] == 'Ditolak' ? 'selected' : ''; ?>>
                                Ditolak
                            </option>
                        </select>
                    </div>

                    <div class="detail-group">
                        <label>Tanggal Registrasi</label>
                        <input type="text" readonly 
                            value="<?php echo htmlspecialchars($user_data['tgl_registrasi']); ?>">
                    </div>

                    <div style="grid-column: span 2; text-align:right; margin-top:10px;">
                        <button type="submit" class="btn btn-profile-action">
                            Simpan Perubahan
                        </button>
                    </div>

                </form>

            </div>

        </div>
    </div>

</body>
</html>
