<?php
// Selalu mulai session di awal
session_start();

// 1. Hubungkan ke database
require_once '../config/database.php';

// 2. Cek apakah pengguna sudah login & role-nya 'pem'
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true || $_SESSION['role'] !== 'pem') {
    // Jika tidak, kirim pesan error ke halaman login
    $_SESSION['error_message'] = "Akses ditolak. Silakan login.";
    header("location: login.php");
    exit();
}

// 3. Ambil ID pengguna PEM dari session
$id_pem = $_SESSION['user_id'];

// 4. Cek apakah data dikirim via metode POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 5. Ambil data dari form
    $supplier_nama = $koneksi->real_escape_string($_POST['supplier_nama']);
    $jumlah_dana = $koneksi->real_escape_string($_POST['jumlah_dana']);
    $tujuan = $koneksi->real_escape_string($_POST['tujuan']);

    // 6. Validasi Sederhana
    if (empty($supplier_nama) || empty($jumlah_dana) || empty($tujuan)) {
        $_SESSION['error_message_form'] = "Semua field wajib diisi.";
        header("location: alokasi_dana.php");
        exit();
    }
    if (!is_numeric($jumlah_dana) || $jumlah_dana <= 0) {
        $_SESSION['error_message_form'] = "Jumlah dana harus berupa angka positif.";
        header("location: alokasi_dana.php");
        exit();
    }

    // 7. Siapkan query untuk INSERT ke database (Prepared Statement)
    $sql_insert = "INSERT INTO transaksi_alokasi 
                   (id_pem, supplier_nama, jumlah_dana, tujuan, status_transaksi) 
                   VALUES (?, ?, ?, ?, 'Pending')";
    
    $stmt_insert = $koneksi->prepare($sql_insert);
    
    // =========================================================
    // == BAGIAN YANG DIPERBAIKI ADA DI BARIS DI BAWAH INI ==
    // =HA=======================================================
    
    // Tipe: 'i' (id_pem), 's' (supplier_nama), 'd' (jumlah_dana), 's' (tujuan)
    // Urutan variabelnya sudah dibetulkan
    $stmt_insert->bind_param("isds", $id_pem, $supplier_nama, $jumlah_dana, $tujuan);

    // 8. Eksekusi query (Ini adalah baris 53 yang error tadi)
    if ($stmt_insert->execute()) {
        // Berhasil!
        $_SESSION['success_message'] = "Alokasi dana baru berhasil disimpan (status: Pending).";
    } else {
        // Gagal
        $_SESSION['error_message_form'] = "Gagal menyimpan data: " . $stmt_insert->error;
    }

    // Tutup statement dan koneksi
    $stmt_insert->close();
    $koneksi->close();

    // Arahkan pengguna kembali ke halaman form
    header("location: alokasi_dana.php");
    exit();

} else {
    // Jika file diakses langsung (bukan via POST)
    header("location: alokasi_dana.php");
    exit();
}
?>