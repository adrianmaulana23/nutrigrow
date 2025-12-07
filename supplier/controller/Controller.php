<?php
require_once __DIR__ . '/../model/Supplier.php';
require_once __DIR__ . '/../model/Distribusi.php';

class Controller {
    private $model;
    private $modelSupplier;

    // FUNGSI KONSTRUKSI
    public function __construct($dbWrapper) {
    // Ambil koneksi PDO asli dari wrapper
    $pdo = $dbWrapper->getConnection();

    $this->model = new Distribusi($pdo);
    $this->modelSupplier = new Supplier($pdo);
}
    //FUNGSI INDEX
    public function index() {
        // if (!isset($_SESSION['is_login'])) { header("Location: index.php?m=login"); exit; }

        $id_user = $_SESSION['user_id']; 

        // Tangkap Filter
        $keyword = $_GET['q'] ?? null;          // Input cari
        $status  = $_GET['status'] ?? null;     // Dropdown kondisi
        $bulan   = $_GET['bulan'] ?? null;      // Dropdown periode

        // Kirim $id_user ke Model
        $data = $this->model->getAllDistribusi($id_user, $keyword, $status, $bulan);
        
        $listSekolah = $this->model->getListSekolah(); 
        $stats = $this->model->getStatistik($id_user); // filter Statistik per user

        include 'view/rencana-distribusi.php';
    }

    // FUNGSI TAMBAH DATA
    public function tambah() {
        // if (!isset($_SESSION['is_login'])) { header("Location: index.php?m=login"); exit; }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'id_supplier' => $_SESSION['user_id'],
                'tanggal' => $_POST['tanggal'],
                'jam' => $_POST['jam'],
                'id_sekolah' => $_POST['id_sekolah'],
                'jumlah_porsi' => $_POST['jumlah_porsi'],
                'karbohidrat' => $_POST['karbohidrat'],
                'protein' => $_POST['protein'],
                'buah' => $_POST['buah'],
                'sayur' => $_POST['sayur']
            ];

            $inserted = $this->model->tambahDistribusi($data);

            if ($inserted) {
                header('Location: index.php'); // kembali ke halaman utama
                exit;
            } else {
                echo "Gagal menambahkan data!";
            }
        }
    }

    // FUNGSI UPDATE DATA
    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            $data = [
                'tanggal' => $_POST['tanggal'],
                'jam' => $_POST['jam'],
                'id_sekolah' => $_POST['id_sekolah'],
                'jumlah_porsi' => $_POST['jumlah_porsi'],
                'karbohidrat' => $_POST['karbohidrat'],
                'protein' => $_POST['protein'],
                'buah' => $_POST['buah'],
                'sayur' => $_POST['sayur'],
                'status' => $_POST['status']
            ];

            if ($this->model->updateDistribusi($id, $data)) {
                header('Location: index.php');
            } else {
                echo "Gagal mengupdate data!";
            }
        }
    }

    // FUNGSI HAPUS DATA
    public function hapus() {
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            if ($this->model->deleteDistribusi($id)) {
                header('Location: index.php');
            } else {
                echo "Gagal menghapus data!";
            }
        }
    }

    // FUNGSI UPDATE STATUS LANGSUNG DARI TABEL
    public function update_status() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            $status_baru = $_POST['status'];

            // Panggil model untuk update khusus status
            if ($this->model->updateStatusOnly($id, $status_baru)) {
                // Berhasil? Kembali ke halaman utama
                header('Location: index.php');
            } else {
                echo "Gagal update status.";
            }
        }
    }

    // FUNGSI MENAMPILKAN HALAMAN BUKTI DISTRIBUSI
    public function halaman_bukti() {
        // if (!isset($_SESSION['is_login'])) { header("Location: index.php?m=login"); exit; }

        $id_user = $_SESSION['user_id'];    // Ambil ID
        $keyword = $_GET['q'] ?? null;      // Input cari
        $status  = $_GET['status'] ?? null; // Dropdown kondisi
        $bulan   = $_GET['bulan'] ?? null;  // Dropdown periode
        
        //Kirim ke model
        $data = $this->model->getAllDistribusi($id_user, $keyword, $status, $bulan);

        include 'view/bukti-distribusi.php';
    }

    // PROSES UPLOAD FILE
    public function proses_upload() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            $jam_terima = $_POST['jam_terima'];

            // Cek apakah ada file yang diupload
            if (isset($_FILES['bukti_foto']) && $_FILES['bukti_foto']['error'] === UPLOAD_ERR_OK) {
                
                $fileTmpPath = $_FILES['bukti_foto']['tmp_name'];
                $fileName = $_FILES['bukti_foto']['name'];
                $fileNameCmps = explode(".", $fileName);
                $fileExtension = strtolower(end($fileNameCmps));

                // Mengganti nama file agar unik (misal: bukti_123_timestamp.jpg)
                $newFileName = 'bukti_' . $id . '_' . time() . '.' . $fileExtension;

                // Folder tujuan upload (Pastikan folder 'uploads' sudah dibuat di root project)
                $uploadFileDir = './uploads/';
                $dest_path = $uploadFileDir . $newFileName;

                // Pindahkan file
                if(move_uploaded_file($fileTmpPath, $dest_path)) {
                    // Simpan ke database
                    if ($this->model->uploadBukti($id, $newFileName, $jam_terima)) {
                        header('Location: index.php?m=halaman_bukti');
                    } else {
                        echo "Gagal update database.";
                    }
                } else {
                    echo "Gagal memindahkan file. Pastikan folder 'uploads' ada.";
                }
            } else {
                echo "Tidak ada file yang diupload atau terjadi error.";
            }
        }
    }

    // FUNGSI HAPUS BUKTI FOTO
    public function hapus_bukti() {
        if (isset($_GET['id'])) {
            $id = $_GET['id'];

            // 1. Ambil data untuk mengetahui nama filenya
            $data = $this->model->getDistribusiById($id);

            if ($data && !empty($data['bukti_foto'])) {
                // 2. Hapus file fisik di folder uploads
                $filePath = './uploads/' . $data['bukti_foto'];
                
                if (file_exists($filePath)) {
                    unlink($filePath); // Hapus file
                }

                // 3. Update database (kosongkan kolom)
                if ($this->model->hapusBukti($id)) {
                    // Berhasil
                    header('Location: index.php?m=halaman_bukti');
                } else {
                    echo "Gagal menghapus data di database.";
                }
            } else {
                echo "Data bukti tidak ditemukan.";
            }
        }
    }

    // FUNGSI PROFIL
    public function profil() {
        // if (!isset($_SESSION['is_login'])) { header("Location: index.php?m=login"); exit; }

        // Cek apakah user sudah login?
        if (!isset($_SESSION['is_login'])) {
            // Jika belum login, alihkan ke halaman login
            header("Location: index.php?m=login");
            exit;
        }

        // Ambil ID dari Session
        $id_user_login = $_SESSION['user_id'];

        // Ambil data spesifik user tersebut
        $data = $this->modelSupplier->getProfil($id_user_login); 
        
        // Ambil statistik (Logic statistik tetap sama)
        $stats = $this->model->getStatistik($id_user_login);

        include 'view/profil.php';
    }

    //FUNGSI UPDATE PROFIL
    public function update_profil() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            // if (!isset($_SESSION['is_login'])) { header("Location: index.php?m=login"); exit; }

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            $id = $_SESSION['user_id'];
            
            $updateData = [
                'nama_pj'   => $_POST['nama_pj'],
                'nik_pj'    => $_POST['nik_pj'],
                'alamat_pj' => $_POST['alamat_pj'],
                'email_pj'  => $_POST['email_pj'],
                'telp_pj'   => $_POST['telp_pj'],
                'nama_pt'   => $_POST['nama_pt'],
                'telp_pt'   => $_POST['telp_pt'],
                'bentuk'    => $_POST['bentuk_usaha'],
                'npwp'      => $_POST['npwp'],
                'siup'      => $_POST['siup'],
                'tdp'       => $_POST['tdp'],
                'akta'      => $_POST['akta'],
                'skdp'      => $_POST['skdp'],
                'bank'      => $_POST['nama_bank'],
                'rek'       => $_POST['no_rekening'],
                'pemilik'   => $_POST['pemilik_rekening']
            ];

            if ($this->modelSupplier->updateProfil($id, $updateData)) {
                echo "<script>alert('Profil Lengkap Berhasil Diperbarui!'); window.location.href='index.php?m=profil';</script>";
            } else {
                echo "Gagal update profil.";
            }

            }
        }
    }

    // FUNGSI PROSES REGISTRASI
    // public function proses_registrasi() {
    //     if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    //         // VALIDASI BACKEND: Cek apakah ada data kosong
    //         foreach ($_POST as $key => $value) {
    //             if (empty($value)) {
    //                 echo "<script>
    //                     alert('Gagal! Semua data wajib diisi.');
    //                     window.history.back();
    //                 </script>";
    //                 return; // Stop proses
    //             }
    //         }

    //         // Ambil semua data $_POST dan masukkan ke array
    //         // Kunci array harus sama dengan 'name' di form HTML
    //         $data = $_POST; 
            
    //         // Panggil Model untuk Insert
    //         if ($this->modelSupplier->registrasi($data)) {
    //             // Jika berhasil, alihkan ke halaman profil
    //             echo "<script>
    //                 alert('Registrasi Berhasil! Selamat datang.');
    //                 window.location.href = 'index.php?m=profil';
    //             </script>";
    //         } else {
    //             echo "<script>alert('Registrasi Gagal!'); window.history.back();</script>";
    //         }
    //     }
    // }

    //FUNGSI HALAMAN REGISTRASI
    // public function registrasi() {
    //     include 'view/registrasi.php';
    // }

    // HALAMAN LOGIN FORM
    // public function login() {
    //     include 'view/login.php';
    // }

    // FUNGSI HITUNG STATISTIK DASHBOARD
    public function getStatistik() {
        // 1. Hitung Sekolah & Porsi
        $sql1 = "SELECT 
                    COUNT(DISTINCT id_sekolah) as total_sekolah, 
                    SUM(jumlah_porsi) as total_porsi 
                 FROM distribusi";
        $stmt1 = $this->conn->query($sql1);
        $res1 = $stmt1->fetch(PDO::FETCH_ASSOC);

        // 2. Hitung Rata-rata Rating (Skala 5)
        $sql2 = "SELECT AVG(rating) as avg_rating FROM verifikasi_distribusi";
        $stmt2 = $this->conn->query($sql2);
        $res2 = $stmt2->fetch(PDO::FETCH_ASSOC);

        // 3. Hitung On-Time Delivery (Tepat Waktu)
        // Logika: Dihitung tepat waktu jika jam_terima <= jam (rencana)
        // Hanya menghitung data yang sudah ada jam_terimanya
        $sql3 = "SELECT 
                    COUNT(*) as total_selesai,
                    SUM(CASE WHEN jam_terima <= jam THEN 1 ELSE 0 END) as tepat_waktu
                 FROM distribusi 
                 WHERE jam_terima IS NOT NULL";
        $stmt3 = $this->conn->query($sql3);
        $res3 = $stmt3->fetch(PDO::FETCH_ASSOC);

        // Hitung Persentase On-Time
        $persenOnTime = 0;
        if ($res3['total_selesai'] > 0) {
            $persenOnTime = ($res3['tepat_waktu'] / $res3['total_selesai']) * 100;
        }

        // Hitung Persentase Rating (Misal 4.5 dari 5 = 90%)
        $persenRating = ($res2['avg_rating'] / 5) * 100;

        // Gabungkan semua data jadi satu array
        return [
            'sekolah' => $res1['total_sekolah'] ?? 0,
            'porsi'   => $res1['total_porsi'] ?? 0,
            'rating'  => number_format($persenRating, 1), // 1 angka di belakang koma
            'ontime'  => number_format($persenOnTime, 1)
        ];
    }

    // FUNGSI EXPORT DATA KE CSV
    public function export_csv() {
        // 1. Tangkap Filter dari URL (Sama seperti index)
        // Agar data yang didownload sesuai dengan yang sedang dicari user
        $keyword = $_GET['q'] ?? null;
        $status  = $_GET['status'] ?? null;
        $bulan   = $_GET['bulan'] ?? null;

        // 2. Ambil data dari Model (Reuse fungsi yang sudah ada)
        $data = $this->model->getAllDistribusi($keyword, $status, $bulan);

        // 3. Set Header HTTP agar browser menganggap ini file download
        $filename = "Data_Distribusi_" . date('Y-m-d_H-i') . ".csv";
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        // 4. Buka Output Stream PHP
        $output = fopen('php://output', 'w');

        // 5. Tulis Baris Judul (Header Kolom Excel)
        fputcsv($output, [
            'ID Pengiriman', 
            'Tanggal', 
            'Jam Rencana', 
            'ID Sekolah', 
            'Nama Sekolah', 
            'Jumlah Porsi', 
            'Menu Karbo', 
            'Menu Protein', 
            'Menu Buah', 
            'Menu Sayur', 
            'Status', 
            'Rating', 
            'Pemeriksa',
            'Waktu Dibuat'
        ]);

        // 6. Looping Data Database dan Tulis ke CSV
        foreach ($data as $row) {
            fputcsv($output, [
                $row['id'],
                $row['tanggal'],
                $row['jam'],
                $row['id_sekolah'],
                $row['nama_sekolah'],
                $row['jumlah_porsi'],
                $row['karbohidrat'], // Pastikan urutan sama dengan header di atas
                $row['protein'],
                $row['buah'],
                $row['sayur'],
                ucfirst(str_replace('_', ' ', $row['status'])), // Format text status
                $row['rating'] ? $row['rating'] : 'Belum',
                $row['pemeriksa'],
                $row['created_at']
            ]);
        }

        // 7. Tutup Stream dan Matikan Script
        fclose($output);
        exit(); // Stop loop agar tidak ada HTML lain yang ikut masuk
    }

    // PROSES LOGIN DARI DATABASE
    // public function login_proses() {
    //     if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    //         $email = $_POST['email'];
    //         $password = $_POST['password'];

    //         // Panggil Model
    //         $user = $this->modelSupplier->cekLogin($email, $password);

    //         if ($user) {
    //             // LOGIN BERHASIL!
    //             // Simpan ID user ke dalam SESSION agar browser ingat
    //             $_SESSION['user_id'] = $user['id'];
    //             $_SESSION['user_nama'] = $user['nama_perusahaan'];
    //             $_SESSION['is_login'] = true;

    //             echo "<script>
    //                 alert('Login Berhasil! Selamat datang, " . $user['nama_perusahaan'] . "');
    //                 window.location.href = 'index.php?m=profil';
    //             </script>";
    //         } else {
    //             // LOGIN GAGAL
    //             echo "<script>
    //                 alert('Email atau Password Salah!');
    //                 window.history.back();
    //             </script>";
    //         }
    //     }
    // }

    // FUNGSI LOGOUT
    // public function logout() {
    //     session_destroy(); // Hapus semua sesi
    //     header("Location: landing-page-dummy.php"); // Kembali ke landing page
    //     exit;
    // }
}
