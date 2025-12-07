<?php
// Selalu mulai session di awal
session_start();

// 1. Hubungkan ke database
require_once '../config/database.php';

// 2. Cek apakah data dikirim via metode POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 3. Ambil data dari form
    $email = $koneksi->real_escape_string($_POST['email']);
    $password = $koneksi->real_escape_string($_POST['password']);

    // 4. Validasi dasar
    if (empty($email) || empty($password)) {
        $_SESSION['error_message'] = "Email dan Password harus diisi.";
        header("location: login.php");
        exit();
    }

    // 5. Cari pengguna berdasarkan email (Gunakan Prepared Statement)
    $sql_check = "SELECT * FROM users WHERE email = ?";
    $stmt_check = $koneksi->prepare($sql_check);
    $stmt_check->bind_param("s", $email);
    $stmt_check->execute();
    $result = $stmt_check->get_result();

    // 6. Cek apakah email ditemukan
    if ($result->num_rows == 1) {
        // Email ditemukan, ambil datanya
        $user = $result->fetch_assoc();

        // 7. Verifikasi Password
        // Kita bandingkan password yang diinput ($password) 
        // dengan password ter-enkripsi di database ($user['password'])
        
        if (password_verify($password, $user['password'])) {
            // Password Cocok!
            
            // 8. Cek Status Akun (PENTING!)
            if ($user['status_akun'] == 'approved') {
                // Akun disetujui -> Login Berhasil
                
                // Simpan data penting ke session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['nama_instansi'] = $user['nama_instansi'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['logged_in'] = true;

                // Tutup koneksi
                $stmt_check->close();
                $koneksi->close();
                
                // Arahkan ke halaman dashboard (yang akan kita buat nanti)
                // Kita akan bedakan dashboard berdasarkan role
                if ($user['role'] == 'pem') {
                    header("location: dashboard_pem.php");
                } else if ($user['role'] == 'adm') {
                    header("location: dashboard_adm.php");
                } else {
                    header("location: dashboard_sekolah.php");
                }
                exit();

            } else if ($user['status_akun'] == 'pending') {
                // Akun masih pending
                $_SESSION['error_message'] = "Login gagal: Akun Anda masih menunggu persetujuan dari Admin (2x24 jam).";
                header("location: login.php");
                exit();
            } else {
                // Akun ditolak (rejected)
                $_SESSION['error_message'] = "Login gagal: Pengajuan akun Anda ditolak. Silakan hubungi Admin.";
                header("location: login.php");
                exit();
            }

        } else {
            // Password Salah
            $_SESSION['error_message'] = "Login gagal: Email atau Password salah.";
            header("location: login.php");
            exit();
        }

    } else {
        // Email Tidak Ditemukan
        $_SESSION['error_message'] = "Login gagal: Email atau Password salah.";
        header("location: login.php");
        exit();
    }

} else {
    // Jika file diakses langsung, tendang ke login
    header("location: login.php");
    exit();
}
?>