<?php
class Distribusi {
    private $conn;
    private $table_name = "distribusi";

    //FUNGSI CONSTRUCT
    public function __construct($db) {
        $this->conn = $db;
    }

    //FUNGSI READ
    function read() {
        // Query untuk mengambil semua data, diurutkan dari yang terbaru
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY tanggal DESC, jam DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt;
    }

    // FUNGSI INSERT DISTRIBUSI
    public function tambahDistribusi($data) {
        $sql = "INSERT INTO distribusi 
                (id_supplier, tanggal, jam, id_sekolah, jumlah_porsi, karbohidrat, protein, buah, sayur) 
                VALUES 
                (:id_user, :tanggal, :jam, :id_sekolah, :jumlah_porsi, :karbohidrat, :protein, :buah, :sayur)";
        
        $stmt = $this->conn->prepare($sql);
        
        return $stmt->execute([
            ':id_user'     => $data['id_supplier'],
            ':tanggal'     => $data['tanggal'],
            ':jam'         => $data['jam'],
            ':id_sekolah'  => $data['id_sekolah'],
            ':jumlah_porsi'=> $data['jumlah_porsi'],
            ':karbohidrat' => $data['karbohidrat'],
            ':protein'     => $data['protein'],
            ':buah'        => $data['buah'],
            ':sayur'       => $data['sayur']
        ]);
    }

    // FUNGSI UPDATE
    public function updateDistribusi($id, $data) {
    $sql = "UPDATE distribusi SET 
            tanggal = :tanggal, 
            jam = :jam, 
            id_sekolah = :id_sekolah, 
            jumlah_porsi = :jumlah_porsi, 
            karbohidrat = :karbohidrat, 
            protein = :protein, 
            buah = :buah, 
            sayur = :sayur,
            status = :status 
            WHERE id = :id";
    
    $stmt = $this->conn->prepare($sql);
    
    $data['id'] = $id; 
    
    return $stmt->execute($data);
    }

    // FUNGSI DELETE
    public function deleteDistribusi($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        return $stmt->execute();
    }

    // FUNGSI MENGAMBIL SEMUA DISTRIBUSI
    public function getAllDistribusi($id_user, $keyword = null, $status = null, $bulan = null) {
        // JOIN ke tabel profil_sekolah (bukan sekolah)
        // JOIN ke tabel profil_supplier (untuk memastikan data milik supplier ini)
        $sql = "SELECT 
            d.*, 
            s.nama_sekolah,
            p.rating_mutu AS rating,
            p.catatan_admin AS pemeriksa
        FROM distribusi d
        INNER JOIN profil_sekolah s 
            ON d.id_sekolah = s.id_sekolah
        INNER JOIN profil_supplier su 
            ON d.id_supplier = su.id_supplier
        LEFT JOIN penerimaan p 
            ON d.id_distribusi = p.id_distribusi
        WHERE su.id_user = :id_user";
        // Filter berdasarkan ID User Login

        // ... sisa logic filter keyword/status/bulan tetapkan sama ...
        // Pastikan binding parameter ':id_user' menggunakan $id_user dari session
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id_user', $id_user);
        // ... bind param lainnya ...
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // FUNGSI AMBIL DAFTAR SEKOLAH UNTUK DROPDOWN
    public function getListSekolah() {
        // Ambil dari tabel profil_sekolah
        $sql = "SELECT id_sekolah, nama_sekolah FROM profil_sekolah ORDER BY nama_sekolah ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // FUNGSI UPDATE HANYA KOLOM STATUS
    public function updateStatusOnly($id, $status) {
        $sql = "UPDATE distribusi SET status = :status WHERE id = :id";
        
        $stmt = $this->conn->prepare($sql);
        
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':id', $id);
        
        return $stmt->execute();
    }

    // FUNGSI UPLOAD BUKTI DISTRIBUSI
    public function uploadBukti($id, $nama_file, $jam_terima) {
        // Saat upload bukti, status otomatis jadi 'selesai'
        $sql = "UPDATE distribusi SET 
                bukti_foto = :foto, 
                jam_terima = :jam,
                waktu_upload = NOW(),
                status = 'selesai' 
                WHERE id = :id";
        
        $stmt = $this->conn->prepare($sql);
        
        $stmt->bindParam(':foto', $nama_file);
        $stmt->bindParam(':jam', $jam_terima);
        $stmt->bindParam(':id', $id);
        
        return $stmt->execute();
    }

    // FUNGSI BANTUAN: Ambil 1 data spesifik (untuk cari nama file sebelum dihapus)
    public function getDistribusiById($id) {
        $sql = "SELECT * FROM distribusi WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // FUNGSI HAPUS BUKTI (Reset kolom foto jadi NULL)
    public function hapusBukti($id) {
        // Set bukti_foto dan jam_terima jadi NULL, status kembalikan ke 'diterima' (opsional)
        $sql = "UPDATE distribusi SET 
                bukti_foto = NULL, 
                jam_terima = NULL,
                waktu_upload = NULL,
                status = 'diterima' 
                WHERE id = :id";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    // FUNGSI HITUNG STATISTIK PER USER
    public function getStatistik($id_user) {
        // Hitung Sekolah & Porsi (hanya distribusi milik supplier ini)
        $sql1 = "SELECT 
                    COUNT(DISTINCT d.id_sekolah) AS total_sekolah, 
                    SUM(d.jumlah_porsi) AS total_porsi
                FROM distribusi d
                INNER JOIN profil_supplier s ON d.id_supplier = s.id_supplier
                WHERE s.id_user = :id_user";

        $stmt1 = $this->conn->prepare($sql1);
        $stmt1->bindParam(':id_user', $id_user);
        $stmt1->execute();
        $res1 = $stmt1->fetch(PDO::FETCH_ASSOC);

        
        // Hitung Rata-rata Rating dari tabel penerimaan
        $sql2 = "SELECT AVG(p.rating_mutu) AS avg_rating
                FROM penerimaan p
                INNER JOIN distribusi d ON p.id_distribusi = d.id_distribusi
                INNER JOIN profil_supplier s ON d.id_supplier = s.id_supplier
                WHERE s.id_user = :id_user";

        $stmt2 = $this->conn->prepare($sql2);
        $stmt2->bindParam(':id_user', $id_user);
        $stmt2->execute();
        $res2 = $stmt2->fetch(PDO::FETCH_ASSOC);


        // Hitung On-Time Delivery — sementara: gunakan status_pengiriman == 'selesai'
        // Karena tabel baru TIDAK memiliki kolom jam/jam_terima
        $sql3 = "SELECT 
                    COUNT(*) AS total_selesai,
                    SUM(CASE WHEN d.status = 'selesai' THEN 1 ELSE 0 END) AS tepat_waktu
                FROM distribusi d
                INNER JOIN profil_supplier s ON d.id_supplier = s.id_supplier
                WHERE s.id_user = :id_user";

        $stmt3 = $this->conn->prepare($sql3);
        $stmt3->bindParam(':id_user', $id_user);
        $stmt3->execute();
        $res3 = $stmt3->fetch(PDO::FETCH_ASSOC);


        // --- PERHITUNGAN ---
        $totalSekolah = $res1['total_sekolah'] ?? 0;
        $totalPorsi   = $res1['total_porsi'] ?? 0;

        $avgRatingRaw = $res2['avg_rating'] ?? 0;
        $persenRating = ($avgRatingRaw > 0) ? ($avgRatingRaw / 5) * 100 : 0;

        $totalSelesai = $res3['total_selesai'] ?? 0;
        $tepatWaktu   = $res3['tepat_waktu'] ?? 0;

        $persenOnTime = ($totalSelesai > 0) ? ($tepatWaktu / $totalSelesai) * 100 : 0;


        return [
            'sekolah' => $totalSekolah,
            'porsi'   => $totalPorsi,
            'rating'  => number_format($persenRating, 1),
            'ontime'  => number_format($persenOnTime, 1)
        ];
    }

}