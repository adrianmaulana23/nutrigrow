<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Profil - NutriGrow</title>
    <link rel="stylesheet" href="../../asset/css/style-profil.css">
    <link rel="stylesheet" href="../../asset/css/style-profil-input.css">
    <link rel="stylesheet" href="../../asset/css/style-header.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

    <div class="app-container">
        <!-- HEADER -->
        <header class="top-header">
            <div class="logo">
                <span class="logo-icon">N</span> NutriGrow
            </div>
            <!-- NAVBAR -->
            <nav>
                <ul>
                    <li><a href="index.php?">Perencanaan Distribusi</a></li>
                    <li><a href="index.php?m=halaman_bukti">Upload Bukti Distribusi</a></li>
                    <li class="active"><a href="index.php?m=profil">Management Profil</a></li> 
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

        <main class="content-wrapper">
            
            <!-- BANNER PROFIL -->
            <div class="page-banner profile-banner">
                <h2>Manajemen Profil</h2>
                <p>Kelola informasi profil dan pengaturan akun supplier Anda</p>
            </div>

            <div class="profile-summary-block">
                <div class="summary-left">
                    <div class="profile-avatar">
                        <i class="fa-solid fa-truck-moving"></i> 
                        <div class="status-badge">Aktif</div>
                    </div>
                    <div class="summary-details">
                        <h3><?= htmlspecialchars($data['nama_perusahaan'] ?? 'Nama Perusahaan') ?></h3>
                        <p class="supplier-role">Supplier Terverifikasi</p>
                        
                        <div class="summary-actions">
                            <button type="button" id="btnEnableEdit" class="btn-supplier-profile">
                                <i class="fas fa-edit"></i> Edit Profil
                            </button>
                            
                            <button class="btn-supplier-action"><i class="fas fa-key"></i> Keamanan</button>
                        </div>
                    </div>
                </div>
            </div>
        `   
            <!-- FORM -->
            <form id="formProfil" action="index.php?m=update_profil" method="POST">
                
                <!-- INFORMASI AKUN -->
                <div class="info-block">
                    <div class="info-header">
                        <h3>Informasi Akun</h3>
                    </div>
                    <div class="info-body two-column-form">
                        <div class="input-group">
                            <label>Email Akun (Login)</label>
                            <input type="text" value="<?= $data['email_perusahaan'] ?? '' ?>" readonly style="background:#e9ecef; cursor: not-allowed;">
                        </div>
                        <div class="input-group">
                            <label for="telp_pt">No Telp Perusahaan</label>
                            <input type="text" name="telp_pt" class="editable" value="<?= $data['no_telp_perusahaan'] ?? '' ?>" readonly>
                        </div>
                    </div>
                </div>

                <!-- INFORMASI PROFIL PENANGGUNG JAWAB -->
                <div class="info-block">
                    <div class="info-header">
                        <h3>Informasi Profil Penanggung Jawab</h3>
                    </div>
                    <div class="info-body two-column-form">
                        <div class="input-group">
                            <label for="nama_pj">Nama Penanggung Jawab</label>
                            <input type="text" name="nama_pj" class="editable" value="<?= $data['nama_pj'] ?? '' ?>" readonly>
                        </div>
                        <div class="input-group">
                            <label for="nik_pj">NIK Penanggung Jawab</label>
                            <input type="text" name="nik_pj" class="editable" value="<?= $data['nik_pj'] ?? '' ?>" readonly>
                        </div>
                        <div class="input-group">
                            <label for="alamat_pj">Alamat Penanggung Jawab</label>
                            <input type="text" name="alamat_pj" class="editable" value="<?= $data['alamat_pj'] ?? '' ?>" readonly>
                        </div>
                        <div class="input-group">
                            <label for="email_pj">E-Mail Penanggung Jawab</label>
                            <input type="email" name="email_pj" class="editable" value="<?= $data['email_pj'] ?? '' ?>" readonly>
                        </div>
                        <div class="input-group">
                            <label for="telp_pj">No. Telpon Penanggung Jawab</label>
                            <input type="text" name="telp_pj" class="editable" value="<?= $data['no_telp_pj'] ?? '' ?>" readonly>
                        </div>
                    </div>
                </div>

                <!-- INFORMASI PROFIL PERUSAHAAN -->
                <div class="info-block">
                    <div class="info-header">
                        <h3>Informasi Profil Perusahaan</h3>
                    </div>
                    <div class="info-body two-column-form">
                        <div class="input-group">
                            <label for="nama_pt">Nama Perusahaan</label>
                            <input type="text" name="nama_pt" class="editable" value="<?= $data['nama_perusahaan'] ?? '' ?>" readonly>
                        </div>
                        <div class="input-group">
                            <label for="bentuk_usaha">Bentuk Badan Usaha</label>
                            <input type="text" name="bentuk_usaha" class="editable" value="<?= $data['bentuk_perusahaan'] ?? '' ?>" readonly>
                        </div>
                        <div class="input-group">
                            <label for="area">Area Pemasaran</label>
                            <input type="text" id="area" value="<?= $data['area_pemasaran'] ?? '' ?>" readonly style="background:#e9ecef; cursor: not-allowed;">
                        </div>
                        <div class="input-group">
                            <label for="npwp">NPWP</label>
                            <input type="text" name="npwp" class="editable" value="<?= $data['npwp'] ?? '' ?>" readonly>
                        </div>
                        <div class="input-group">
                            <label for="siup">SIUP</label>
                            <input type="text" name="siup" class="editable" value="<?= $data['siup'] ?? '' ?>" readonly>
                        </div>
                        <div class="input-group">
                            <label>TDP / NIB</label>
                            <input type="text" name="tdp" class="editable" value="<?= $data['tdp_nib'] ?? '' ?>" readonly>
                        </div>
                        <div class="input-group">
                            <label>Akta Perusahaan</label>
                            <input type="text" name="akta" class="editable" value="<?= $data['akta_perusahaan'] ?? '' ?>" readonly>
                        </div>
                        <div class="input-group">
                            <label>SKDP</label>
                            <input type="text" name="skdp" class="editable" value="<?= $data['skdp'] ?? '' ?>" readonly>
                        </div>
                    </div>
                </div>

                <!-- INFORMASI REKENING BANK -->
                 <div class="info-block">
                    <div class="info-header">
                        <h3>Informasi Rekening Bank</h3>
                    </div>
                    <div class="info-body two-column-form">
                        <div class="input-group">
                            <label>Nama Bank</label>
                            <input type="text" name="nama_bank" class="editable" value="<?= $data['nama_bank'] ?? '' ?>" readonly>
                        </div>
                        <div class="input-group">
                            <label>Nomor Rekening</label>
                            <input type="text" name="no_rekening" class="editable" value="<?= $data['no_rekening'] ?? '' ?>" readonly>
                        </div>
                        <div class="input-group">
                            <label>Atas Nama (Pemilik)</label>
                            <input type="text" name="pemilik_rekening" class="editable" value="<?= $data['pemilik_rekening'] ?? '' ?>" readonly>
                        </div>
                        
                        <div class="input-group">
                            <label>Rekening Koran Terakhir</label>
                            <input type="text" value="Terunggah (rekening_koran.pdf)" readonly style="background:#eee; cursor:pointer;" onclick="alert('Fitur download dokumen belum aktif')">
                        </div>
                    </div>
                </div>

                <!-- TOMBOL SIMPAN PERUBAHAN -->
                <div id="actionButtons" style="margin-top: 30px; text-align: right; display: none;">
                    <button type="button" id="btnBatal" class="btn-cancel" style="margin-right: 10px;">Batal</button>
                    <button type="submit" class="btn-save-big">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                </div>

            </form>
            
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
    
</body>
</html>

<script>
    // Ambil elemen-elemen penting
    const btnEnableEdit = document.getElementById('btnEnableEdit');
    const actionButtons = document.getElementById('actionButtons');
    const btnBatal = document.getElementById('btnBatal');
        
    // Ambil semua input yang punya class 'editable'
    const editableInputs = document.querySelectorAll('.editable');

    // FUNGSI 1: KLIK TOMBOL "EDIT PROFIL"
    btnEnableEdit.addEventListener('click', function() {
        // Loop semua input editable dan hapus kunci readonly
        editableInputs.forEach(input => {
            input.removeAttribute('readonly');
        });

        // Munculkan tombol Simpan & Batal
        actionButtons.style.display = 'block';
            
        // Sembunyikan tombol Edit Profil
        btnEnableEdit.style.display = 'none';
            
        // Fokus otomatis ke input pertama agar user tahu sudah bisa ngetik
        if(editableInputs.length > 0) {
            editableInputs[0].focus();
        }
    });

    // FUNGSI 2: KLIK TOMBOL "BATAL"
    btnBatal.addEventListener('click', function() {
        // Kunci kembali semua input
        editableInputs.forEach(input => {
            input.setAttribute('readonly', true);
        });

        // Sembunyikan tombol Simpan & Batal
        actionButtons.style.display = 'none';
            
        // Munculkan kembali tombol Edit Profil
        btnEnableEdit.style.display = 'inline-block';
            
        // Refresh halaman agar data kembali ke awal (reset perubahan yang belum disave)
        location.reload(); 
    });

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