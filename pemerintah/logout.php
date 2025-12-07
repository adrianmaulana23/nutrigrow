<?php
// Selalu mulai session
session_start();

// 1. Hapus semua variabel session
$_SESSION = array();

// 2. Hancurkan session
session_destroy();

// 3. Arahkan kembali ke halaman login
header("location: login.php");
exit();
?>