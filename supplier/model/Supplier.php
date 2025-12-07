<?php
class Supplier {
    private $conn;
    private $table_name = "supplier";

    //FUNGSI KONSTRUKSI
    public function __construct($db) {
        $this->conn = $db;
    }

    // FUNGSI AMBIL DATA SUPPLIER (Simulasi ID = 1 dulu karena belum login)
    public function getProfil($id = 1) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    //FUNGSI UPDATE PROFIL
    public function updateProfil($id, $data) {
        $query = "UPDATE " . $this->table_name . " SET 
                    /* Data PJ */
                    nama_pj = :nama_pj,
                    nik_pj = :nik_pj,
                    alamat_pj = :alamat_pj,
                    email_pj = :email_pj,
                    no_telp_pj = :telp_pj,
                    
                    /* Data Perusahaan */
                    nama_perusahaan = :nama_pt,
                    no_telp_perusahaan = :telp_pt,
                    bentuk_perusahaan = :bentuk,
                    npwp = :npwp,
                    siup = :siup,
                    
                    /* DATA BARU (LEGALITAS) */
                    tdp_nib = :tdp,
                    akta_perusahaan = :akta,
                    skdp = :skdp,

                    /* DATA BARU (BANK) */
                    nama_bank = :bank,
                    no_rekening = :rek,
                    pemilik_rekening = :pemilik

                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        
        // Gabungkan ID ke array data
        $data['id'] = $id;
        
        // Eksekusi (Bind parameter otomatis dilakukan oleh PDO execute dengan array asosiatif)
        return $stmt->execute($data);
    }

    // FUNGSI REGISTRASI (INSERT DATA BARU)
    public function registrasi($data) {
        $query = "INSERT INTO " . $this->table_name . " 
                (
                    email_perusahaan, password, no_telp_perusahaan,
                    nama_pj, nik_pj, no_telp_pj, email_pj, alamat_pj,
                    nama_perusahaan, bentuk_perusahaan, npwp, siup, tdp_nib, akta_perusahaan, skdp,
                    nama_bank, no_rekening, pemilik_rekening
                ) 
                VALUES 
                (
                    :email, :pass, :telp_pt,
                    :nama_pj, :nik_pj, :telp_pj, :email_pj, :alamat_pj,
                    :nama_pt, :bentuk, :npwp, :siup, :tdp, :akta, :skdp,
                    :bank, :rek, :pemilik
                )";

        $stmt = $this->conn->prepare($query);

        // Bind semua data
        $stmt->bindParam(':email', $data['emailPerusahaan']);
        $stmt->bindParam(':pass', $data['passwordPerusahaan']); // Ideal dihash
        $stmt->bindParam(':telp_pt', $data['noTelpPerusahaan']);
        
        $stmt->bindParam(':nama_pj', $data['namaPenanggungJawab']);
        $stmt->bindParam(':nik_pj', $data['NIKPenanggungJawab']);
        $stmt->bindParam(':telp_pj', $data['noTelpPenanggungJawab']);
        $stmt->bindParam(':email_pj', $data['emailPenanggungJawab']);
        $stmt->bindParam(':alamat_pj', $data['alamatPenanggungJawab']);
        
        $stmt->bindParam(':nama_pt', $data['namaPerusahaan']);
        $stmt->bindParam(':bentuk', $data['bentukPerusahaan']);
        $stmt->bindParam(':npwp', $data['NPWPPerusahaan']);
        $stmt->bindParam(':siup', $data['SIUPPerusahaan']);
        $stmt->bindParam(':tdp', $data['TDPNIBPerusahaan']);
        $stmt->bindParam(':akta', $data['aktaPerusahaan']);
        $stmt->bindParam(':skdp', $data['SKDPPerusahaan']);
        
        $stmt->bindParam(':bank', $data['namaBankPerusahaan']);
        $stmt->bindParam(':rek', $data['nomorRekeningPerusahaan']);
        $stmt->bindParam(':pemilik', $data['namaPemilikRekeningPerusahaan']);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
    
    // FUNGSI BANTUAN: AMBIL USER TERAKHIR (Agar setelah daftar langsung muncul datanya)
    public function getLatestUser() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY id DESC LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // FUNGSI CEK LOGIN
    public function cekLogin($email, $passwordInput) {
        // 1. Cari user berdasarkan email
        $query = "SELECT * FROM " . $this->table_name . " WHERE email_perusahaan = :email LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // 2. Jika user ditemukan
        if ($user) {
            // Cek Password, dibandingkan langsung karena belum dihash
            if ($passwordInput === $user['password']) {
                return $user; // Login Sukses, kembalikan data user
            }
        }
        
        return false; // Login Gagal (Email tidak ada atau Password salah)
    }
}
?>