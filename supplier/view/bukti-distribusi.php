<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unggah Bukti Distribusi - NutriGrow</title>
    <link rel="stylesheet" href="style-bukti-distribusi.css">
    <link rel="stylesheet" href="../../asset/css/style-header.css">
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
                    <li>
                        <a href="index.php?">Perencanaan Distribusi</a>
                    </li>
                    <li class="active">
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
                <h2>Unggah Bukti Distribusi</h2>
                <p>Unggah bukti distribusi dari menu harian</p>
            </div>
            
            <!-- AREA FILTER -->
            <div class="filter-area">
                <p class="filter-title">Cari Riwayat Distribusi</p>
                <p class="filter-desc">Cari berdasarkan ID, sekolah, atau status bukti...</p>
                
                <form action="index.php" method="GET" style="width: 100%;">
                    
                    <input type="hidden" name="m" value="halaman_bukti"> 
                    
                    <div class="filter-controls">
                        
                        <input type="text" name="q" placeholder="Cari ID atau Sekolah..." 
                            value="<?= isset($_GET['q']) ? htmlspecialchars($_GET['q']) : '' ?>">
                        
                        <div class="select-group">
                            <label for="kondisi">Status</label>
                            <select id="kondisi" name="status" onchange="this.form.submit()">
                                <option value="">Semua Status</option>
                                <?php 
                                    // Kita pakai status yang relevan saja
                                    $opsiStatus = ['diterima', 'selesai']; 
                                    foreach($opsiStatus as $st) {
                                        $selected = (isset($_GET['status']) && $_GET['status'] == $st) ? 'selected' : '';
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
                                    for ($i = 0; $i < 12; $i++) {
                                        $time = strtotime("-$i months"); 
                                        $val  = date('Y-m', $time);      
                                        $show = date('F Y', $time);      
                                        $selected = (isset($_GET['bulan']) && $_GET['bulan'] == $val) ? 'selected' : '';
                                        echo "<option value='$val' $selected>$show</option>";
                                    }
                                ?>
                            </select>
                        </div>

                        <button type="submit" class="btn-filter-secondary" style="background:#4c3d8a; color:white; border:none;">
                            <i class="fas fa-search"></i> Cari
                        </button>

                        <a href="index.php?m=halaman_bukti" class="btn-filter-secondary" style="text-decoration:none; display:inline-block; text-align:center;">
                            Reset
                        </a>
                        
                    </div>
                </form>
            </div>

            <div class="data-view">
                <p class="data-info">Menampilkan konfirmasi</p>

            <div class="data-view">
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>ID Pengiriman</th>
                                <th>Nama Sekolah</th>
                                <th>Penerima (Verifikator)</th>
                                <th>Jam Terima</th>
                                <th>Waktu Upload</th>
                                <th>Bukti Serah Terima</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($data)): ?>
                                <?php foreach ($data as $row): 
                                    $tgl_indo = date('d F Y', strtotime($row['tanggal']));
                                    $jam_indo = date('H:i', strtotime($row['jam']));
                                    
                                    // Cek apakah bukti sudah ada di database
                                    $sudahUpload = !empty($row['bukti_foto']);
                                ?>
                                <tr>
                                    <td><?= $tgl_indo ?><br><small><?= $jam_indo ?></small></td>
                                    <td>#<?= $row['id'] ?></td>
                                    <td><?= htmlspecialchars($row['nama_sekolah']) ?></td>
                                    
                                    <td>
                                        <?= $row['pemeriksa'] ? htmlspecialchars($row['pemeriksa']) : '-' ?>
                                    </td>
                                    
                                    <td>
                                        <?= $row['jam_terima'] ? date('H:i', strtotime($row['jam_terima'])) : '-' ?>
                                    </td>

                                    <td>
                                        <?php if($row['waktu_upload']): ?>
                                            <span style="font-size:13px; color:#555;">
                                                <?= date('d M Y', strtotime($row['waktu_upload'])) ?>
                                            </span>
                                            <br>
                                            <small style="color:#888;">
                                                Pukul <?= date('H:i', strtotime($row['waktu_upload'])) ?>
                                            </small>
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                    
                                    <td>
                                        <?php if ($sudahUpload): ?>
                                            <div style="display: flex; gap: 5px; align-items: center;">
                                                
                                                <button class="btn-lihat-foto" 
                                                        data-foto="uploads/<?= $row['bukti_foto'] ?>"
                                                        title="Lihat Foto">
                                                    Lihat
                                                </button>

                                                <a href="index.php?m=hapus_bukti&id=<?= $row['id'] ?>" 
                                                class="btn-hapus-bukti"
                                                onclick="return confirm('Yakin ingin menghapus bukti foto ini?')"
                                                title="Hapus Bukti">
                                                    Hapus
                                                </a>

                                            </div>
                                        <?php else: ?>
                                            <button class="btn-bukti-belum btn-upload-trigger" 
                                                    data-id="<?= $row['id'] ?>">
                                                Unggah Bukti
                                            </button>
                                        <?php endif; ?>
                                    </td>

                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="6" style="text-align:center">Belum ada data distribusi.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <div id="modalUpload" class="modal">
        <div class="modal-content"> <span class="close-btn">&times;</span>
            <h2>Unggah Bukti</h2>
            <p class="modal-subtitle">Silakan upload foto serah terima</p>
            
            <form action="index.php?m=proses_upload" method="POST" enctype="multipart/form-data">
                <input type="hidden" id="upload_id" name="id">
                
                <label for="jam_terima">Jam Terima:</label><br>
                <input type="time" name="jam_terima" required style="width:100%; padding:8px; margin-bottom:15px;"><br>

                <label for="bukti_foto">Pilih Foto:</label><br>
                <input type="file" name="bukti_foto" accept="image/*" required style="margin-bottom:20px;"><br>

                <button type="submit" class="btn-save" style="width:100%">Simpan Bukti</button>
            </form>
        </div>
    </div>

    <div id="modalPreview" class="modal">
        <div class="modal-content" style="text-align: center;"> 
            <span class="close-btn close-preview">&times;</span>
            <h3>Bukti Serah Terima</h3>
            
            <img id="imgTampil" src="" alt="Bukti Foto" style="max-width: 100%; max-height: 400px; border-radius: 8px; margin-top: 10px; border: 1px solid #ccc;">
            
            <br><br>
            <button type="button" class="btn-save" onclick="document.getElementById('modalPreview').style.display='none'">Tutup</button>
        </div>
    </div>
</body>
</html>

<script>
    // Script untuk Modal Upload
    const modalUpload = document.getElementById('modalUpload');
    const closeUploadBtn = modalUpload.querySelector('.close-btn');

    // Klik Tombol Unggah
    document.querySelectorAll('.btn-upload-trigger').forEach(btn => {
        btn.addEventListener('click', () => {
            // Isi ID ke dalam form
            document.getElementById('upload_id').value = btn.dataset.id;
            modalUpload.style.display = 'block';
        });
    });

    // Tutup Modal
    closeUploadBtn.addEventListener('click', () => modalUpload.style.display = 'none');
    window.onclick = (e) => { if(e.target == modalUpload) modalUpload.style.display = 'none'; }

    // --- LOGIKA MODAL PREVIEW FOTO ---
    const modalPreview = document.getElementById('modalPreview');
    const imgTampil = document.getElementById('imgTampil');
    const closePreviewBtn = document.querySelector('.close-preview');

    // Klik Tombol Lihat
    document.querySelectorAll('.btn-lihat-foto').forEach(btn => {
        btn.addEventListener('click', () => {
            // Ambil url foto dari atribut data-foto
            const urlFoto = btn.dataset.foto;
            imgTampil.src = urlFoto; // Pasang ke tag <img>
            modalPreview.style.display = 'block';
        });
    });

    // Tutup Modal Preview
    closePreviewBtn.addEventListener('click', () => modalPreview.style.display = 'none');

    // Klik luar modal menutup modal (Update window.onclick yang lama)
    window.onclick = (e) => { 
        if(e.target == modalUpload) modalUpload.style.display = 'none'; 
        if(e.target == modalPreview) modalPreview.style.display = 'none'; 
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
