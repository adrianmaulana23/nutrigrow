<?php
session_start();

// 1. Panggil Koneksi Global
require_once '../config/database.php'; // Naik satu folder ke config utama

// 2. Panggil Controller & Model Supplier
// (Pastikan file-file ini ada di folder supplier/controller dan supplier/model)
require_once 'controller/Controller.php';

// 3. Inisialisasi Controller dengan Database Global ($conn dari database.php)
// Kita bungkus $conn ke dalam class sederhana agar kompatibel dengan kode lama kamu
class DatabaseWrapper {
    public $conn;
    public function __construct($pdo) { $this->conn = $pdo; }
    public function getConnection() { return $this->conn; }
}
$dbWrapper = new DatabaseWrapper($conn);

$controller = new Controller($dbWrapper);

// 4. Routing
$method = $_GET['m'] ?? 'index';

// Cek apakah user punya hak akses (Role Supplier)
if (!isset($_SESSION['is_login']) || $_SESSION['role'] !== 'supplier') {
    // Jika belum login, lempar ke login utama
    header("Location: ../login.php");
    exit;
}

if (method_exists($controller, $method)) {
    $controller->$method();
} else {
    echo "Halaman tidak ditemukan!";
}
?>