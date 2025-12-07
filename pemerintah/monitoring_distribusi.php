<?php
// Selalu mulai session di awal
session_start();

// Cek apakah pengguna sudah login dan rolenya 'pem'
if (!isset($_SESSION['is_login']) || $_SESSION['role'] !== 'pemerintah') {
    header("Location: ../login.php");
    exit();
}

// 1. Hubungkan ke database
require_once '../config/database.php';

// Ambil data dari session untuk ditampilkan
$nama_instansi = $user_data['nama_instansi'] ?? 'Belum ada nama';
$initial = strtoupper(substr($nama_instansi, 0, 1));
$id_pem_session = $_SESSION['user_id'];

// ===========================================
// == 2. AMBIL DATA UNTUK GRAFIK (QUERY BARU) ==
// ===========================================
// Kita akan group berdasarkan nama supplier dan jumlahkan total dananya

$sql_chart = "SELECT supplier_nama, SUM(jumlah_dana) AS total_dana
              FROM transaksi_alokasi 
              WHERE id_pem = ? 
              GROUP BY supplier_nama
              ORDER BY total_dana DESC";

$stmt_chart = $koneksi->prepare($sql_chart);
$stmt_chart->execute([$id_pem_session]);
$result_chart = $stmt_chart->fetchAll(PDO::FETCH_ASSOC);

$chart_labels = []; // Untuk nama supplier (Sumbu X)
$chart_data = [];   // Untuk total dana (Sumbu Y)

if (!empty($result_chart)) {
    foreach ($result_chart as $row) {
        $chart_labels[] = $row['supplier_nama'];
        $chart_data[] = (float)$row['total_dana'];
    }
}


// ==========================================
// == 3. AMBIL DATA UNTUK TABEL (QUERY LAMA) ==
// ==========================================
$sql_table = "SELECT * FROM transaksi_alokasi WHERE id_pem = ? ORDER BY tanggal_alokasi DESC";
$stmt_table = $koneksi->prepare($sql_table);
$stmt_table->execute([$id_pem_session]);
$result_transaksi = $stmt_table->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitoring Distribusi</title>
    <link rel="stylesheet" href="../asset/css/style-dashboard.css">
    <link rel="stylesheet" href="../asset/css/style-fitur.css">
</head>
<body>

    <nav class="navbar">
        <div class="navbar-left">
            <div class="navbar-brand"><span>N</span>NutriGrow</div>
            <div class="navbar-links">
                <a href="dashboard_pem.php">Dashboard</a>
                <a href="alokasi_dana.php">Alokasi Dana</a>
                <a href="monitoring_distribusi.php" class="active">Monitoring Distribusi</a>
            </div>
        </div>
        <div class="navbar-user">
            <a href="profil_pem.php" style="display: flex; align-items: center; gap: 12px; text-decoration: none;">
                <span class="navbar-user-name"><?php echo htmlspecialchars($nama_instansi); ?></span>
                <div class="navbar-user-avatar"><?php echo htmlspecialchars($initial); ?></div>
            </a>
            <a href="logout.php" style="margin-left: 16px; ...">Logout</a>
        </div>
    </nav>

    <div class="container">
        
        <div class="card" style="margin-bottom: 32px;">
            <div class="card-header">
                <h1>Grafik Alokasi</h1>
                <p>Total alokasi dana per supplier (Data real-time).</p>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="myBarChart"></canvas>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h1>Riwayat Alokasi Dana</h1>
                <p>Lihat dan kelola semua riwayat transaksi alokasi dana.</p>
            </div>
            <div class="card-body">
                
                <div class="filter-bar">
                    <div class="search-wrapper">
                        <svg class="search-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" /></svg>
                        <input type="text" class="search-input" placeholder="Cari berdasarkan ID, supplier...">
                    </div>
                </div>

                <div class="table-wrapper">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>ID & Supplier</th>
                                <th>Jumlah Dana</th>
                                <th>Tujuan</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        if (!empty($result_transaksi)) {
                            foreach ($result_transaksi as $row) {

                                // Tentukan warna status
                                $status_class = 'status-yellow';
                                if ($row['status_transaksi'] == 'Approved') $status_class = 'status-green';
                                if ($row['status_transaksi'] == 'Rejected') $status_class = 'status-red';

                                echo "<tr>";
                                echo "<td>" . date('d M Y H:i', strtotime($row['tanggal_alokasi'])) . "</td>";

                                echo "<td>
                                        <strong>" . htmlspecialchars($row['id']) . "</strong>
                                        <span class='sub-text'>" . htmlspecialchars($row['supplier_nama'] ?: 'Tidak ada supplier') . "</span>
                                    </td>";

                                echo "<td>Rp " . number_format($row['jumlah_dana'], 0, ',', '.') . "</td>";

                                echo "<td>" . htmlspecialchars(substr($row['tujuan'] ?: 'Tidak ada tujuan', 0, 50)) . "...</td>";

                                echo "<td><span class='status-tag $status_class'>" .
                                        htmlspecialchars($row['status_transaksi'] ?: 'Unknown') .
                                    "</span></td>";

                                echo "<td><a href='detail_alokasi.php?id=" . $row['id'] . "'>Lihat Detail</a></td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr>
                                    <td colspan='6' style='text-align:center; color:#6B7280; padding:24px;'>
                                        Belum ada data alokasi yang dibuat.
                                    </td>
                                </tr>";
                        }
                        ?>
                        </tbody>

                    </table>
                </div>

            </div>
        </div>
        
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        // 3. "Suntikkan" data dari PHP ke JavaScript
        const chartLabels = <?php echo json_encode($chart_labels); ?>;
        const chartData = <?php echo json_encode($chart_data); ?>;

        // 4. Ambil elemen canvas
        const ctx = document.getElementById('myBarChart').getContext('2d');

        // 5. Buat Chart-nya
        const myBarChart = new Chart(ctx, {
            type: 'bar', // Tipe chart: Bar (batang)
            data: {
                labels: chartLabels, // Label X-axis (Nama Supplier)
                datasets: [{
                    label: 'Total Dana (Rp)',
                    data: chartData, // Data Y-axis (Jumlah Dana)
                    backgroundColor: 'rgba(99, 102, 241, 0.7)', // Warna ungu (dari CSS .btn-primary)
                    borderColor: 'rgba(99, 102, 241, 1)',
                    borderWidth: 1,
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false, // Penting agar tinggi chart bisa diatur
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            // Format angka sebagai mata uang (Rp)
                            callback: function(value, index, values) {
                                return 'Rp ' + value.toLocaleString('id-ID');
                            }
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false // Sembunyikan legenda 'Total Dana (Rp)'
                    },
                    tooltip: {
                        // Kustomisasi tooltip saat di-hover
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                if (context.parsed.y !== null) {
                                    label += 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                                }
                                return label;
                            }
                        }
                    }
                }
            }
        });
    </script>
    
</body>
</html>