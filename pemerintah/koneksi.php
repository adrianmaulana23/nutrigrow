<?php
/*
|--------------------------------------------------------------------------
| File Koneksi Database (Proyek RSI)
|--------------------------------------------------------------------------
|
| File ini berisi konfigurasi untuk terhubung ke database MySQL
| yang berjalan di Laragon.
|
*/

$servername = "127.0.0.1"; // Gunakan 127.0.0.1 (lebih stabil)
$username_db = "root";     // Username default Laragon (atau username Anda)
$password_db = "Aisuuuuu2626";  // <-- GANTI INI!
$database = "db_rsi";      // Nama database yang kita buat

// Membuat koneksi
$koneksi = new mysqli($servername, $username_db, $password_db, $database);

// Cek koneksi
if ($koneksi->connect_error) {
    die("Koneksi ke database GAGAL: " . $koneksi->connect_error);
}

// Jika file ini diakses langsung, tidak akan menampilkan apa-apa
// Ini bagus untuk keamanan.

?>