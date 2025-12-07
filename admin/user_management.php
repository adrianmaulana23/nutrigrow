<?php
session_start();
require_once '../config/database.php';

// Cek Login Admin
if (!isset($_SESSION['is_login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$active_tab = $_GET['tab'] ?? 'daftar'; 
$message = '';

// --- FUNGSI CREATE (Tambah Akun) ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && $active_tab == 'tambah') {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $role = $_POST['role']; // name='peran' di HTML harus diganti jadi name='role'
    $status = $_POST['status'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    try {
        $sql = "INSERT INTO users (nama_lengkap, email, password, role, status_akun) VALUES (:nama, :email, :pass, :role, :status)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([':nama'=>$nama, ':email'=>$email, ':pass'=>$password, ':role'=>$role, ':status'=>$status]);
        $message = '<div class="alert success">User berhasil ditambahkan.</div>';
    } catch (PDOException $e) {
        $message = '<div class="alert error">Gagal: ' . $e->getMessage() . '</div>';
    }
}

// --- FUNGSI DELETE ---
if ($active_tab == 'hapus_konfirmasi' && isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("DELETE FROM users WHERE id_user = :id");
    if ($stmt->execute([':id'=>$id])) {
        $message = '<div class="alert success">User berhasil dihapus.</div>';
        $active_tab = 'daftar';
    }
}

// --- FUNGSI READ (Daftar Akun) ---
$stmt = $conn->query("SELECT * FROM users ORDER BY created_at DESC");
$users = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen User - NutriGrow</title>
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

    <div class="register-header-banner management-banner">
        <h1>Manajemen User</h1>
    </div>

    <div class="container user-management-page">
        <div class="step-indicator user-mgmt-step">
            <span class="step active">Manajemen User</span>
            <a href="laporan_validasi.php" class="step">Validasi Laporan</a>
        </div>

        <div class="tab-navigation">
            <a href="?tab=daftar" class="tab-item <?php echo $active_tab == 'daftar' ? 'active' : ''; ?>">Daftar Akun</a>
            <a href="?tab=tambah" class="tab-item <?php echo $active_tab == 'tambah' ? 'active' : ''; ?>">Tambah Akun</a>
        </div>
        
        <div class="tab-content card">
            <?php echo $message; ?>

            <?php if ($active_tab == 'tambah'): ?>
                <h2>Tambah Akun Baru</h2>
                <form method="POST" action="?tab=tambah">
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label>Peran (Role)</label>
                        <select name="role" required>
                            <option value="admin">Admin</option>
                            <option value="pemerintah">Pemerintah</option>
                            <option value="supplier">Supplier</option>
                            <option value="sekolah">Sekolah</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Status Akun</label>
                        <select name="status">
                            <option value="aktif">Aktif</option>
                            <option value="pending">Pending</option>
                            <option value="ditolak">Ditolak</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </form>

            <?php elseif ($active_tab == 'daftar'): ?>
                <h2>Daftar Semua User</h2>
                <div class="table-responsive">
                    <table class="user-table">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $u): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($u['nama_lengkap']); ?></td>
                                <td><?php echo htmlspecialchars($u['email']); ?></td>
                                <td><?php echo ucfirst($u['role']); ?></td>
                                <td><?php echo ucfirst($u['status_akun']); ?></td>
                                <td class="action-cell">
                                    <a href="?tab=hapus_konfirmasi&id=<?php echo $u['id_user']; ?>" class="btn btn-delete" onclick="return confirm('Hapus user ini?')">Hapus</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>