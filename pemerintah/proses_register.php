<?php
// Selalu mulai session di awal
session_start();

// 1. Hubungkan ke database
require_once '../config/database.php'; 

// 2. Cek apakah data dikirim via metode POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // --- 3. Ambil & Bersihkan Data Teks ---
    // (Gunakan real_escape_string untuk mencegah SQL Injection dasar)
    // $koneksi berasal dari file 'koneksi.php'

    // Step 1
    $nama_instansi = $koneksi->real_escape_string($_POST['nama_instansi']);
    $kode_satker = $koneksi->real_escape_string($_POST['kode_satker']);
    $tingkat_instansi = $koneksi->real_escape_string($_POST['tingkat_instansi']);
    $jenis_instansi = $koneksi->real_escape_string($_POST['jenis_instansi']);

    // Step 2
    $alamat_lengkap = $koneksi->real_escape_string($_POST['alamat_lengkap']);
    $provinsi = $koneksi->real_escape_string($_POST['provinsi']);
    $kota_kabupaten = $koneksi->real_escape_string($_POST['kota_kabupaten']);
    $kecamatan = $koneksi->real_escape_string($_POST['kecamatan']);
    $kelurahan_desa = $koneksi->real_escape_string($_POST['kelurahan_desa']);
    $kode_pos = $koneksi->real_escape_string($_POST['kode_pos']);

    // Step 3
    $nama_kepala_instansi = $koneksi->real_escape_string($_POST['nama_kepala_instansi']);
    $nama_pic = $koneksi->real_escape_string($_POST['nama_pic']);
    $jabatan_pic = $koneksi->real_escape_string($_POST['jabatan_pic']);
    $email_pic = $koneksi->real_escape_string($_POST['email_pic']);
    $nomor_kontak = $koneksi->real_escape_string($_POST['nomor_kontak']);
    $email = $koneksi->real_escape_string($_POST['email']); // Email login
    $password = $koneksi->real_escape_string($_POST['password']);
    
    // Step 4
    $nomor_sk_pic = $koneksi->real_escape_string($_POST['nomor_sk_pic']);
    $npwp_instansi = $koneksi->real_escape_string($_POST['npwp_instansi']);
    $nama_bank = $koneksi->real_escape_string($_POST['nama_bank']);
    $nomor_rekening = $koneksi->real_escape_string($_POST['nomor_rekening']);
    
    // Hidden
    $role = $koneksi->real_escape_string($_POST['role']);


    // --- 4. Validasi Sederhana (Contoh) ---
    // (Anda bisa tambahkan validasi yang lebih ketat nanti)
    if (empty($email) || empty($password) || empty($nama_instansi) || empty($kode_satker)) {
        // Jika data penting kosong, buat pesan error dan kembalikan ke register.php
        $_SESSION['error_message'] = "Data wajib (Email, Password, Nama Instansi, Kode Satker) tidak boleh kosong.";
        header("location: register.php");
        exit(); // Hentikan eksekusi script
    }
    
    // Cek duplikasi email atau Kode Satker (PENTING!)
    // Kita gunakan prepared statement untuk keamanan
    $sql_check = "SELECT id FROM users WHERE email = ? OR kode_satker = ?";
    $stmt_check = $koneksi->prepare($sql_check);
    $stmt_check->bind_param("ss", $email, $kode_satker);
    $stmt_check->execute();
    $result_check = $stmt_check->get_result();
    
    if ($result_check->num_rows > 0) {
        $_SESSION['error_message'] = "Email atau Kode Satker ini sudah terdaftar. Silakan gunakan yang lain.";
        $stmt_check->close();
        header("location: register.php");
        exit();
    }
    $stmt_check->close();

    // Enkripsi Password (SANGAT PENTING!)
    // Jangan pernah simpan password sebagai plain text
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);


    // --- 5. Proses Upload File (SK PIC) ---
    $file_sk_path = NULL; // Default jika gagal
    
    // Cek apakah file 'file_sk_pic' ada dan tidak ada error
    if (isset($_FILES['file_sk_pic']) && $_FILES['file_sk_pic']['error'] == 0) {
        $target_dir = "uploads/sk_pic/"; // Folder yang kita buat tadi
        $file_type = strtolower(pathinfo($_FILES['file_sk_pic']['name'], PATHINFO_EXTENSION));
        
        // Buat nama file unik (misal: satker-123456789.pdf)
        $nama_file_baru = $kode_satker . "_" . time() . "." . $file_type;
        $target_file = $target_dir . $nama_file_baru;

        // Validasi file (hanya PDF, ukuran maks 5MB)
        if ($file_type != "pdf") {
            $_SESSION['error_message'] = "File SK harus berformat .pdf";
            header("location: register.php");
            exit();
        }
        if ($_FILES['file_sk_pic']['size'] > 5000000) { // 5MB
             $_SESSION['error_message'] = "Ukuran file SK tidak boleh lebih dari 5MB.";
            header("location: register.php");
            exit();
        }

        // Pindahkan file dari temp ke folder permanen
        if (move_uploaded_file($_FILES['file_sk_pic']['tmp_name'], $target_file)) {
            $file_sk_path = $target_file; // Simpan path ini ke database
        } else {
            $_SESSION['error_message'] = "Gagal meng-upload file SK. Cek izin folder.";
            header("location: register.php");
            exit();
        }
    } else {
        // Jika file tidak diupload atau ada error
        $_SESSION['error_message'] = "File SK Wajib di-upload.";
        header("location: register.php");
        exit();
    }


    // --- 6. Simpan ke Database (Prepared Statement) ---
    // 'status_akun' diatur ke 'pending' sesuai keputusan kita
    $sql_insert = "INSERT INTO users (
        nama_instansi, email, password, role, kode_satker, tingkat_instansi, jenis_instansi, 
        nama_pic, nomor_kontak, alamat_lengkap, provinsi, kota_kabupaten, kecamatan, 
        kelurahan_desa, kode_pos, nama_kepala_instansi, jabatan_pic, email_pic, 
        nomor_sk_pic, file_sk_pic, npwp_instansi, nama_bank, nomor_rekening, 
        status_akun 
        ) VALUES (
        ?, ?, ?, ?, ?, ?, ?, 
        ?, ?, ?, ?, ?, ?,
        ?, ?, ?, ?, ?,
        ?, ?, ?, ?, ?,
        'pending'
        )";
    
    $stmt_insert = $koneksi->prepare($sql_insert);
    // 's' = string. Total ada 23 's' untuk 23 tanda tanya '?'
    $stmt_insert->bind_param("sssssssssssssssssssssss", 
        $nama_instansi, $email, $hashed_password, $role, $kode_satker, $tingkat_instansi, $jenis_instansi,
        $nama_pic, $nomor_kontak, $alamat_lengkap, $provinsi, $kota_kabupaten, $kecamatan,
        $kelurahan_desa, $kode_pos, $nama_kepala_instansi, $jabatan_pic, $email_pic,
        $nomor_sk_pic, $file_sk_path, $npwp_instansi, $nama_bank, $nomor_rekening
    );
    
    // Eksekusi query
    if ($stmt_insert->execute()) {
        // Berhasil! Arahkan ke halaman sukses
        $stmt_insert->close();
        $koneksi->close();
        header("location: register_sukses.php"); // Kita akan buat file ini selanjutnya
        exit();
    } else {
        // Gagal
        $_SESSION['error_message'] = "Terjadi kesalahan saat menyimpan ke database: " . $stmt_insert->error;
        $stmt_insert->close();
        $koneksi->close();
        header("location: register.php");
        exit();
    }

} else {
    // Jika file ini diakses langsung (bukan via POST), tendang kembali
    header("location: register.php");
    exit();
}
?>