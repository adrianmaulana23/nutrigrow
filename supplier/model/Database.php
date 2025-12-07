<?php
class Database {
    private $host = "localhost";
    private $db_name = "nutrigrow";
    private $username = "root";
    private $password = "";
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name,
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $exception) {
            echo "Koneksi gagal: " . $exception->getMessage();
        }
        return $this->conn;
    }
}

// SELECT 
//     d.id AS id_pengiriman,
//     d.tanggal,
//     d.jam,
//     d.id_sekolah,
//     s.nama_sekolah,

//     CONCAT(
//         COALESCE(d.karbohidrat, ''), ', ',
//         COALESCE(d.protein, ''), ', ',
//         COALESCE(d.buah, ''), ', ',
//         COALESCE(d.sayur, '')
//     ) AS menu,

//     d.jumlah_porsi,
//     d.status,

//     v.rating,
//     v.pemeriksa

// FROM distribusi d
// LEFT JOIN sekolah s 
//     ON d.id_sekolah = s.id_sekolah
// LEFT JOIN verifikasi_distribusi v 
//     ON d.id = v.id_distribusi

// ORDER BY d.tanggal DESC, d.jam DESC;
