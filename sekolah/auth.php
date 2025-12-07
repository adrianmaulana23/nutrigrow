<?php
session_start();

// 1. Cek apakah user sudah login di sistem utama
if (!isset($_SESSION['is_login']) || $_SESSION['is_login'] !== true) {
    header("Location: ../login.php");
    exit;
}

// 2. Cek apakah role-nya benar 'sekolah'
if ($_SESSION['role'] !== 'sekolah') {
    // Jika user supplier coba akses folder sekolah, tendang balik
    header("Location: ../login.php"); 
    exit;
}

// 3. Set variabel global untuk ID USER (dari tabel users)
$logged_in_user_id = $_SESSION['user_id'];
?>