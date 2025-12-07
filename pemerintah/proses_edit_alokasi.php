<?php
// Selalu mulai session di awal
session_start();

// 1. Hubungkan ke database
require_once '../config/database.php';

// 2. Cek apakah pengguna sudah login & role-nya 'pem'
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true || $_SESSION['role'] !== 'pem') {
    $_SESSION['error_message'] = "Akses ditolak. Silakan login.";
    header("location: login.php");
    exit();
}

// 3. Ambil ID pengguna PEM dari session
$id_pem_session = $_SESSION['user_id'];

// 4. Cek apakah data dikirim via metode POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 5. Ambil semua data dari form
    $id_transaksi = (int)$_POST['id_transaksi']; // Ambil ID dari hidden input
    $supplier_nama = $koneksi->real_escape_string($_POST['supplier_nama']);
    $jumlah_dana = $koneksi->real_escape_string($_POST['jumlah_dana']);
    $tujuan = $koneksi->real_escape_string($_POST['tujuan']);
    $status_transaksi = $koneksi->real_escape_string($_POST['status_transaksi']);

    // 6. Validasi Sederhana
    if (empty($supplier_nama) || empty($jumlah_dana) || empty($tujuan) || empty($status_transaksi)) {
        $_SESSION['error_message_form'] = "Semua field wajib diisi.";
        header("location: edit_alokasi.php?id=" . $id_transaksi); // Kembali ke form edit
        exit();
    }
    if (!is_numeric($jumlah_dana) || $jumlah_dana <= 0) {
        $_SESSION['error_message_form'] = "Jumlah dana harus berupa angka positif.";
        header("location: edit_alokasi.php?id=" . $id_transaksi);
        exit();
    }
    // Pastikan status yang diinput valid
    if (!in_array($status_transaksi, ['Pending', 'Approved', 'Rejected'])) {
         $_SESSION['error_message_form'] = "Status tidak valid.";
        header("location: edit_alokasi.php?id=" . $id_transaksi);
        exit();
    }


    // 7. Siapkan query UPDATE (Prepared Statement)
    // Kita tambahkan 'id_pem = ?' untuk memastikan pengguna HANYA bisa
    // meng-update data milik mereka sendiri.
    $sql_update = "UPDATE transaksi_alokasi SET 
                   supplier_nama = ?, 
                   jumlah_dana = ?, 
                   tujuan = ?, 
                   status_transaksi = ? 
                   WHERE id = ? AND id_pem = ?";
    
    $stmt_update = $koneksi->prepare($sql_update);
    
    // 'sds' = string, double, string
    // 's' = string (status)
    // 'i' = integer (id_transaksi)
    // 'i' = integer (id_pem_session)
    $stmt_update->bind_param("sdssii", $supplier_nama, $jumlah_dana, $tujuan, $status_transaksi, $id_transaksi, $id_pem_session);

    // 8. Eksekusi query
    if ($stmt_update->execute()) {
        // Berhasil!
        // Cek apakah ada baris yang benar-benar berubah
        if ($stmt_update->affected_rows > 0) {
            $_SESSION['success_message'] = "Data transaksi #" . $id_transaksi . " berhasil diperbarui.";
        } else {
            // Tidak ada error, tapi tidak ada data yang berubah
            // (mungkin karena ID-nya salah atau datanya sama persis)
            $_SESSION['error_message_form'] = "Tidak ada perubahan disimpan, atau data tidak ditemukan.";
        }
    } else {
        // Gagal
        $_SESSION['error_message_form'] = "Gagal memperbarui data: " . $stmt_update->error;
    }

    // Tutup statement dan koneksi
    $stmt_update->close();
    $koneksi->close();

    // Arahkan pengguna kembali ke halaman DETAIL (bukan edit)
    header("location: detail_alokasi.php?id=" . $id_transaksi);
    exit();

} else {
    // Jika file diakses langsung (bukan via POST)
    header("location: monitoring_distribusi.php");
    exit();
}
?>