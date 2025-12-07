<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perencanaan Distribusi - NutriGrow</title>
    <link rel="stylesheet" href="../../asset/css/style-rencana-distribusi.css">
    <link rel="stylesheet" href="../../asset/css/style-modal.css">
    <link rel="stylesheet" href="../../asset/css/style-header.css">
    <!--Kalau mau css tetap terbaca index.php yang ada di root harus lengkap pathnya-->
    <script src="script-rencana-distribusi.js" defer></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>

    <div class="app-container">

        <!-- HEADER -->
        <header class="top-header">
            <div class="logo">
                <span class="logo-icon">N</span>
                NutriGrow
            </div>
            <!-- NAVIGASI -->
            <nav>
                <ul>
                    <li class="active">
                        <a href="index.php?">Perencanaan Distribusi</a>
                    </li>
                    <li>
                        <a href="index.php?m=halaman_bukti">Upload Bukti Distribusi</a>
                    </li>
                    <li>
                        <a href="index.php?m=profil">Management Profil</a>
                    </li>
                </ul>
            </nav>
            <div class="profile" id="profileTrigger">
                <span class="profile-icon"></span>
                <span class="profile-name">PT Sumber Nutrisi</span>
                <i class="fas fa-chevron-down" style="font-size: 0.8rem; margin-left: 8px;"></i> <div class="dropdown-menu" id="profileDropdown">
                    <a href="../../logout.php" class="dropdown-item logout-link">Log Out</a>
                </div>
            </div>
        </header>

        <!-- BODY -->
        <main class="content-wrapper">
            <div class="page-banner">
                <h2>Perencanaan Distribusi</h2>
                <p>Buat dan kelola riwayat dan perencanaan menu harian</p>
            </div>

            <!-- AREA FILTER -->
            <div class="filter-area">
                    <p class="filter-title">Cari Riwayat Distribusi atau Perencanaan Menu Harian</p>
                    <p class="filter-desc">Cari berdasarkan ID, menu, atau nama sekolah...</p>
                    
                    <form action="index.php" method="GET" style="width: 100%;">
                        <div class="filter-controls">
                            
                            <input type="text" name="q" placeholder="Cari ID, Menu, Sekolah..." 
                                value="<?= isset($_GET['q']) ? htmlspecialchars($_GET['q']) : '' ?>">
                            
                            <div class="select-group">
                                <label for="kondisi">Kondisi</label>
                                <select id="kondisi" name="status" onchange="this.form.submit()">
                                    <option value="">Semua Kondisi</option>
                                    <?php 
                                        $opsiStatus = ['belum_dikirim', 'dalam_perjalanan', 'diterima', 'selesai'];
                                        foreach($opsiStatus as $st) {
                                            $selected = (isset($_GET['status']) && $_GET['status'] == $st) ? 'selected' : '';
                                            // Ubah format "belum_dikirim" jadi "Belum Dikirim"
                                            $label = ucwords(str_replace('_', ' ', $st));
                                            echo "<option value='$st' $selected>$label</option>";
                                        }
                                    ?>
                                </select>
                            </div>
                            
                            <div class="select-group">
                                <label for="periode">Periode</label>
                                <select id="periode" name="bulan" onchange="this.form.submit()">
                                    <option value="">Semua Periode</option>
                                    <?php
                                        // Generate 12 bulan ke belakang
                                        for ($i = 0; $i < 12; $i++) {
                                            $time = strtotime("-$i months"); // Mundur i bulan
                                            $val  = date('Y-m', $time);      // Value: 2024-01
                                            $show = date('F Y', $time);      // Tampil: January 2024
                                            
                                            $selected = (isset($_GET['bulan']) && $_GET['bulan'] == $val) ? 'selected' : '';
                                            echo "<option value='$val' $selected>$show</option>";
                                        }
                                    ?>
                                </select>
                            </div>

                            <button type="submit" class="btn-filter-secondary" style="background:#4c3d8a; color:white; border:none;">
                                <i class="fas fa-search"></i> Cari
                            </button>

                            <a href="index.php" class="btn-filter-secondary" style="text-decoration:none; display:inline-block; text-align:center;">
                                Reset
                            </a>

                            <button type="submit" 
                                    name="m" 
                                    value="export_csv" 
                                    class="btn-export">
                                <i class="fas fa-file-csv"></i> Export CSV
                            </button>
                        </div>
                    </form>
                </div>

            <div class="data-view">
                <p class="data-info">Menampilkan konfirmasi</p>
                
                <!-- TABEL UTAMA -->
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Waktu Pengiriman</th>
                                <th>Dibuat Pada</th>
                                <th>ID Pengiriman</th>
                                <th>ID Sekolah</th>
                                <th>Nama Sekolah</th>
                                <th>Menu</th>
                                <th>Jumlah Porsi</th>
                                <th>Status Pengiriman</th>
                                <th>Rating</th>
                                <th>Pemeriksa</th>
                                <th>Aksi</th>
                                <th>Hapus</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($data)): ?>
                                <?php foreach ($data as $row): 
                                    // Format Waktu
                                    $tgl_indo = date('d F Y', strtotime($row['tanggal']));
                                    $jam_short = date('H:i', strtotime($row['jam']));

                                    // Format Waktu Dibuat (Kapan admin menginput data)
                                    $dibuat_pada = date('d M Y, H:i', strtotime($row['created_at']));
                                    
                                    // Logika Warna Status (Opsional, biar cantik)
                                    $statusClass = 'status-pending'; // Default style
                                    if($row['status'] == 'diterima') $statusClass = 'status-diterima';
                                    if($row['status'] == 'selesai') $statusClass = 'status-selesai';
                                    if($row['status'] == 'dalam_perjalanan') $statusClass = 'status-warning';

                                    // Logika Rating (Jika null/belum dinilai, tampilkan strip)
                                    $ratingDisplay = $row['rating'] ? $row['rating'] . '/5' : '-';
                                    $pemeriksaDisplay = $row['pemeriksa'] ? $row['pemeriksa'] : 'Belum Diverifikasi';
                                ?>
                                <tr>
                                    <td><?= $tgl_indo ?><br><small><?= $jam_short ?></small></td>

                                    <td>
                                        <span style="font-size: 13px; color: #666;">
                                            <?= $dibuat_pada ?>
                                        </span>
                                    </td>
                                    
                                    <td>#<?= $row['id'] ?></td>
                                    
                                    <td><?= $row['id_sekolah'] ?></td>
                                    
                                    <td><?= htmlspecialchars($row['nama_sekolah']) ?></td>
                                    
                                    <td>
                                        <button class="btn-detail"
                                            data-id="<?= $row['id'] ?>"
                                            data-tanggal="<?= $tgl_indo ?>"
                                            data-jam="<?= $jam_short ?>"
                                            data-sekolah="<?= htmlspecialchars($row['nama_sekolah']) ?>"
                                            data-karbo="<?= htmlspecialchars($row['karbohidrat']) ?>"
                                            data-pro="<?= htmlspecialchars($row['protein']) ?>"
                                            data-buah="<?= htmlspecialchars($row['buah']) ?>"
                                            data-sayur="<?= htmlspecialchars($row['sayur']) ?>">
                                            Lihat Menu
                                        </button>
                                    </td>

                                    <td><?= $row['jumlah_porsi'] ?> porsi</td>

                                    <td>
                                        <form action="index.php?m=update_status" method="POST">
                                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                            
                                            <?php
                                                $bg_color = '#e2e3e5'; // Default abu-abu
                                                if($row['status'] == 'dalam_perjalanan') $bg_color = '#fff3cd'; // Kuning
                                                if($row['status'] == 'diterima') $bg_color = '#d4edda'; // Hijau muda
                                                if($row['status'] == 'selesai') $bg_color = '#c3e6cb'; // Hijau tua
                                            ?>

                                            <select name="status" onchange="this.form.submit()" 
                                                    style="width: 100%; padding: 5px; border-radius: 5px; border: 1px solid #ccc; background-color: <?= $bg_color ?>; font-weight: bold; cursor: pointer;">
                                                
                                                <option value="belum_dikirim" <?= $row['status'] == 'belum_dikirim' ? 'selected' : '' ?>>
                                                    Belum Dikirim
                                                </option>
                                                <option value="dalam_perjalanan" <?= $row['status'] == 'dalam_perjalanan' ? 'selected' : '' ?>>
                                                    Dalam Perjalanan
                                                </option>
                                                <option value="diterima" <?= $row['status'] == 'diterima' ? 'selected' : '' ?>>
                                                    Diterima
                                                </option>
                                                <option value="selesai" <?= $row['status'] == 'selesai' ? 'selected' : '' ?>>
                                                    Selesai
                                                </option>
                                            
                                            </select>
                                        </form>
                                    </td>

                                    <td style="text-align:center;">
                                        <?php if($row['rating']): ?>
                                            <span class="rating-baik"><?= $row['rating'] ?> ★</span>
                                        <?php else: ?>
                                            <span style="color:#ccc;">Belum</span>
                                        <?php endif; ?>
                                    </td>

                                    <td><?= htmlspecialchars($pemeriksaDisplay) ?></td>

                                    <td>
                                        <button class="btn-edit"
                                            data-id="<?= $row['id'] ?>"
                                            data-tanggal="<?= $row['tanggal'] ?>"
                                            data-jam="<?= $row['jam'] ?>"
                                            data-idsekolah="<?= $row['id_sekolah'] ?>" 
                                            data-porsi="<?= $row['jumlah_porsi'] ?>"
                                            data-karbo="<?= htmlspecialchars($row['karbohidrat']) ?>"
                                            data-pro="<?= htmlspecialchars($row['protein']) ?>"
                                            data-buah="<?= htmlspecialchars($row['buah']) ?>"
                                            data-sayur="<?= htmlspecialchars($row['sayur']) ?>"
                                            data-status="<?= $row['status'] ?>">
                                            Edit
                                        </button>
                                    </td>
                                    
                                    <td>
                                        <a href="index.php?m=hapus&id=<?= $row['id'] ?>" 
                                        class="btn-delete" 
                                        onclick="return confirm('Yakin hapus data ID #<?= $row['id'] ?>?')">Hapus</a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="10" style="text-align:center">Data tidak ditemukan.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- TOMBOL TAMBAH -->
            <div class="tambah-button-container">
                <button id="btnTambah" class="btn-tambah-large">
                    Tambah
                    <p>Tambahkan rencana distribusi baru</p>
                </button>
            </div>

            <!-- STATISTIKA -->
            <div class="supplier-stats profile-stats-bottom">
                <h4>Statistik Supplier (Real-time)</h4>
                <div class="stats-grid">
                    
                    <div class="stat-item">
                        <span class="stat-value"><?= number_format($stats['sekolah']) ?></span>
                        <span class="stat-label">Sekolah Dilayani</span>
                    </div>

                    <div class="stat-item">
                        <span class="stat-value"><?= number_format($stats['porsi']) ?></span>
                        <span class="stat-label">Total Porsi</span>
                    </div>

                    <div class="stat-item">
                        <span class="stat-value"><?= $stats['rating'] ?>%</span>
                        <span class="stat-label">Rating Kualitas</span>
                    </div>

                    <div class="stat-item">
                        <span class="stat-value"><?= $stats['ontime'] ?>%</span>
                        <span class="stat-label">On-Time Delivery</span>
                    </div>

                </div>
            </div>
            
        </main>
    </div>

    <!-- MODAL DETAIL -->
    <div id="modalDetail" class="modal">
        <div class="modal-content detail-modal-content"> <span class="close-btn">&times;</span>
            <h2>Detail Menu Distribusi</h2>
            <div id="detailContent">
            </div>
        </div>
    </div>
    
    <!-- MODAL FORM TAMBAH DAN EDIT -->
    <div id="modalForm" class="modal">
        <div class="modal-content large-modal"> <span class="close-btn">&times;</span>
            <h2 id="modalFormTitle">Perencanaan Distribusi</h2>
            <p class="modal-subtitle">Buat dan kelola riwayat distribusi dan perencanaan menu harian</p>
            
            <form id="distribusiForm" class="form-grid" method="POST" action="index.php?m=tambah">
                <input type="hidden" id="data_id" name="id">
                <div class="form-column">
                    <h3>Rencana Distribusi</h3>
                    <label for="tanggal">Tanggal</label>
                    <input type="date" id="tanggal" name="tanggal" required>
                    
                    <label for="jam">Jam</label>
                    <input type="time" id="jam" name="jam" required>
                    
                    <label for="id_sekolah">Pilih Sekolah</label>
                    <select id="id_sekolah" name="id_sekolah" required style="width: 100%; padding: 8px; margin-bottom: 10px;">
                        <option value="">-- Pilih Sekolah --</option>
                        <?php 
                        if (!empty($listSekolah)) {
                            foreach ($listSekolah as $sekolah) {
                                echo "<option value='" . $sekolah['id_sekolah'] . "'>" . 
                                    $sekolah['nama_sekolah'] . " (" . $sekolah['id_sekolah'] . ")" . 
                                    "</option>";
                            }
                        }
                        ?>
                    </select>
                    
                    <label for="jumlah_porsi">Jumlah Porsi</label>
                    <input type="number" id="jumlah_porsi" name="jumlah_porsi" required>

                    <div id="statusContainer" style="margin-top: 15px;">
                        <label for="status">Status Pengiriman</label>
                        <select id="status" name="status" style="width: 100%; padding: 8px;">
                            <option value="belum_dikirim">Belum Dikirim</option>
                            <option value="dalam_perjalanan">Dalam Perjalanan</option>
                            <option value="diterima">Diterima</option>
                            <option value="selesai">Selesai</option>
                        </select>
                    </div>
                </div>

                <div class="form-column">
                    <h3>Menu Makanan</h3>
                    <label for="karbohidrat">Karbohidrat</label>
                    <input type="text" id="karbohidrat" name="karbohidrat">
                    
                    <label for="protein">Protein</label>
                    <input type="text" id="protein" name="protein">
                    
                    <label for="buah">Buah</label>
                    <input type="text" id="buah" name="buah">
                    
                    <label for="sayur">Sayur</label>
                    <input type="text" id="sayur" name="sayur">
                    
                    <div class="form-actions">
                        <button type="button" id="btnDeleteModal" class="btn-delete">Hapus</button>
                        <button type="submit" class="btn-save">Simpan</button>
                    </div>
                </div>
            </form>
            
        </div>
    </div>

</body>
</html>


<script>
    // --- 1. LOGIKA MODAL FORM (TAMBAH & EDIT) ---
    const modalForm = document.getElementById('modalForm');
    const formTitle = document.getElementById('modalFormTitle');
    const formSubtitle = document.querySelector('.modal-subtitle');
    const formElement = document.getElementById('distribusiForm');
    
    // Tombol Tutup Modal
    const closeBtns = document.querySelectorAll('.close-btn');
    closeBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            modalForm.style.display = 'none';
            document.getElementById('modalDetail').style.display = 'none';
        });
    });

    // A. Klik Tombol TAMBAH
    document.getElementById('btnTambah').addEventListener('click', () => {
        formElement.reset(); // Kosongkan form
        document.getElementById('data_id').value = ''; // Hapus ID hidden

        //Sembunyikan tombol hapus
        document.getElementById('btnDeleteModal').style.display = 'none';

        // Dropdown status logic
        document.getElementById('status').value = 'belum_dikirim'; 
        if(document.getElementById('statusContainer')) {
         document.getElementById('statusContainer').style.display = 'none';
        }

        // Ubah Tampilan jadi "Tambah"
        formTitle.textContent = 'Tambah Rencana Distribusi';
        formSubtitle.textContent = 'Tambahkan rencana distribusi baru';
        formElement.action = 'index.php?m=tambah'; // Arahkan ke method tambah controller

        modalForm.style.display = 'block';
    });

    // B. Klik Tombol EDIT (Event Delegation agar jalan di elemen dinamis)
    document.querySelector('tbody').addEventListener('click', function(e) {
        if (e.target.classList.contains('btn-edit')) {
            const btn = e.target;
            
            // Isi form dengan data
            document.getElementById('data_id').value = btn.dataset.id;
            document.getElementById('tanggal').value = btn.dataset.tanggal;
            document.getElementById('jam').value = btn.dataset.jam;
            
            // PERBAIKAN 1: Sesuaikan nama dataset
            document.getElementById('id_sekolah').value = btn.dataset.idsekolah; 
            
            // PERBAIKAN 2: Pastikan elemen status ada sebelum diisi nilainya
            if(document.getElementById('status')) {
                document.getElementById('status').value = btn.dataset.status;
                document.getElementById('statusContainer').style.display = 'block';
            }

            document.getElementById('jumlah_porsi').value = btn.dataset.porsi;
            document.getElementById('karbohidrat').value = btn.dataset.karbo;
            document.getElementById('protein').value = btn.dataset.pro;
            document.getElementById('buah').value = btn.dataset.buah;
            document.getElementById('sayur').value = btn.dataset.sayur;

            //Tampilkan tombol hapus
            document.getElementById('btnDeleteModal').style.display = 'inline-block';

            // Ubah Tampilan UI Modal
            formTitle.textContent = 'Edit Distribusi';
            formSubtitle.textContent = 'Perbarui data distribusi ID: ' + btn.dataset.id;
            formElement.action = 'index.php?m=update'; 

            modalForm.style.display = 'block';
        }
    });

    // --- C. LOGIKA TOMBOL HAPUS DI DALAM MODAL ---
    document.getElementById('btnDeleteModal').addEventListener('click', function() {
        // Ambil ID dari input hidden yang sedang diedit
        const id = document.getElementById('data_id').value;

        // Pastikan ID ada
        if (id) {
            // Konfirmasi penghapusan
            if (confirm('Yakin ingin menghapus data ini secara permanen?')) {
                // Arahkan ke URL penghapusan (sama seperti tombol hapus di tabel)
                window.location.href = 'index.php?m=hapus&id=' + id;
            }
        }
    });

    // --- 2. LOGIKA MODAL DETAIL ---
    const modalDetail = document.getElementById('modalDetail');

    document.querySelector('tbody').addEventListener('click', function(e) {
        if (e.target.classList.contains('btn-detail')) {
            const btn = e.target;

            // Masukkan data ke dalam HTML Modal Detail secara manual/dinamis
            // Cari elemen di dalam modal detail dan ganti isinya
            const content = `
                <div class="detail-table">
                    <div class="detail-row header-row">
                        <div class="detail-cell">Tanggal Pengiriman</div>
                        <div class="detail-cell">ID</div>
                        <div class="detail-cell">Karbohidrat</div>
                        <div class="detail-cell">Protein</div>
                        <div class="detail-cell">Buah</div>
                        <div class="detail-cell">Sayur</div>
                    </div>
                    <div class="detail-row data-row">
                        <div class="detail-cell">${btn.dataset.tanggal}<br><span class="jam-text">${btn.dataset.jam}</span></div>
                        <div class="detail-cell">#${btn.dataset.id}</div>
                        <div class="detail-cell">${btn.dataset.karbo}</div>
                        <div class="detail-cell">${btn.dataset.pro}</div>
                        <div class="detail-cell">${btn.dataset.buah}</div>
                        <div class="detail-cell">${btn.dataset.sayur}</div>
                    </div>
                </div>
            `;
            
            document.getElementById('detailContent').innerHTML = content;
            modalDetail.style.display = 'block';
        }
    });

    // Klik di luar modal menutup modal
    window.onclick = function(event) {
        if (event.target == modalForm) modalForm.style.display = "none";
        if (event.target == modalDetail) modalDetail.style.display = "none";
    }

    // ----- 3. LOGIKA DROPDOWN PROFILE -----
    const profileTrigger = document.getElementById('profileTrigger');
    const profileDropdown = document.getElementById('profileDropdown');

    // 1. Toggle saat profil diklik
    profileTrigger.addEventListener('click', function(e) {
        e.stopPropagation(); // Mencegah event bubbling
        profileDropdown.classList.toggle('show');
    });

    // 2. Tutup jika klik di luar
    window.addEventListener('click', function(e) {
        if (!profileTrigger.contains(e.target)) {
            profileDropdown.classList.remove('show');
        }
    });
</script>
