<?php session_start(); // Memulai session untuk menangani pesan error ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Akun Instansi</title>
    <link rel="stylesheet" href="../asset/css/style-register.css">
</head>
<body>

    <nav class="navbar">
        <div class="navbar-brand"><span>N</span>NutriGrow</div>
        <div class="navbar-menu">&#9776;</div>
    </nav>

    <div class="container">
        <div class="register-card">
            <div class="form-header">
                <h1>Pendaftaran Akun Instansi (PEM)</h1>
                <p>Buat akun pengelola untuk alokasi dana & monitoring program.</p>
            </div>

            <div class="form-content">
                <ol class="stepper">
                    <li class="step active" data-step="1">
                        <div class="step-number">1</div>
                        <div class="step-label">Informasi Dasar</div>
                    </li>
                    <li class="step" data-step="2">
                        <div class="step-number">2</div>
                        <div class="step-label">Alamat Instansi</div>
                    </li>
                    <li class="step" data-step="3">
                        <div class="step-number">3</div>
                        <div class="step-label">Kontak PIC</div>
                    </li>
                    <li class="step" data-step="4">
                        <div class="step-number">4</div>
                        <div class="step-label">Data Otorisasi</div>
                    </li>
                </ol>

                <?php
                if (isset($_SESSION['error_message'])) {
                    // Kita tambahkan sedikit style inline di sini agar pesan error terlihat
                    echo '<div class="alert alert-danger" style="background-color: #FED7D7; color: #C53030; padding: 12px; border-radius: 6px; margin-bottom: 20px;">' . $_SESSION['error_message'] . '</div>';
                    unset($_SESSION['error_message']); // Hapus pesan setelah ditampilkan
                }
                ?>

                <form id="registrationForm" action="proses_register.php" method="POST" enctype="multipart/form-data">
                    
                    <div class="form-step active" data-step="1">
                        <h2>Informasi Dasar Instansi</h2>
                        <div class="form-group">
                            <label for="nama_instansi">Nama Instansi / Unit Kerja <span>*</span></label>
                            <input type="text" class="form-control" id="nama_instansi" name="nama_instansi" placeholder="Masukkan nama instansi" required>
                        </div>
                        <div class="form-group">
                            <label for="kode_satker">Kode Satker (Satuan Kerja) <span>*</span></label>
                            <input type="text" class="form-control" id="kode_satker" name="kode_satker" placeholder="Masukkan Kode Satker" required>
                        </div>
                        <div class="form-group">
                            <label for="tingkat_instansi">Tingkat Instansi <span>*</span></label>
                            <select class="form-control" id="tingkat_instansi" name="tingkat_instansi" required>
                                <option value="">Pilih tingkat instansi</option>
                                <option value="Pusat">Pusat</option>
                                <option value="Provinsi">Provinsi</option>
                                <option value="Kota/Kabupaten">Kota/Kabupaten</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="jenis_instansi">Jenis Instansi <span>*</span></label>
                            <select class="form-control" id="jenis_instansi" name="jenis_instansi" required>
                                <option value="">Pilih jenis instansi</option>
                                <option value="Kementerian">Kementerian</option>
                                <option value="Lembaga">Lembaga</option>
                                <option value="Dinas">Dinas</option>
                                <option value="Badan">Badan</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div class="form-buttons">
                            <button type="button" class="btn btn-primary" onclick="nextStep(1)">Selanjutnya</button>
                        </div>
                    </div>

                    <div class="form-step" data-step="2">
                        <h2>Alamat Kantor Instansi</h2>
                        <div class="form-group">
                            <label for="alamat_lengkap">Alamat Lengkap <span>*</span></label>
                            <input type="text" class="form-control" id="alamat_lengkap" name="alamat_lengkap" placeholder="Masukkan nama jalan, nomor gedung" required>
                        </div>
                        <div class="form-group">
                            <label for="provinsi">Provinsi <span>*</span></label>
                            <select class="form-control" id="provinsi" name="provinsi" required>
                                <option value="">Pilih provinsi</option>
                                <option value="Jawa Timur">Jawa Timur</option>
                                <option value="Jawa Barat">Jawa Barat</option>
                                <option value="Jawa Tengah">Jawa Tengah</option>
                                <option value="DKI Jakarta">DKI Jakarta</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="kota_kabupaten">Kota / Kabupaten <span>*</span></label>
                            <select class="form-control" id="kota_kabupaten" name="kota_kabupaten" required>
                                 <option value="">Pilih kota/kabupaten</option>
                                 <option value="Surabaya">Surabaya</option>
                                 <option value="Bandung">Bandung</option>
                                 <option value="Semarang">Semarang</option>
                                 <option value="Jakarta Pusat">Jakarta Pusat</option>
                                 <option value="Kota Malang">Kota Malang</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="kecamatan">Kecamatan <span>*</span></label>
                            <input type="text" class="form-control" id="kecamatan" name="kecamatan" placeholder="Masukkan kecamatan" required>
                        </div>
                        <div class="form-group">
                            <label for="kelurahan_desa">Kelurahan / Desa <span>*</span></label>
                            <input type="text" class="form-control" id="kelurahan_desa" name="kelurahan_desa" placeholder="Masukkan kelurahan/desa" required>
                        </div>
                         <div class="form-group">
                            <label for="kode_pos">Kode Pos <span>*</span></label>
                            <input type="text" class="form-control" id="kode_pos" name="kode_pos" placeholder="Masukkan kode pos" required>
                        </div>
                        <div class="form-buttons">
                            <button type="button" class="btn btn-secondary" onclick="prevStep(2)">Sebelumnya</button>
                            <button type="button" class="btn btn-primary" onclick="nextStep(2)">Selanjutnya</button>
                        </div>
                    </div>

                    <div class="form-step" data-step="3">
                        <h2>Kontak Penanggung Jawab (PIC) & Akun</h2>
                        
                        <div class="form-group">
                            <label for="nama_kepala_instansi">Nama Kepala Instansi <span>*</span></label>
                            <input type="text" class="form-control" id="nama_kepala_instansi" name="nama_kepala_instansi" placeholder="Misal: Nama Dirjen / Kepala Dinas" required>
                        </div>
                        <div class="form-group">
                            <label for="nama_pic">Nama PIC (Person in Charge) <span>*</span></label>
                            <input type="text" class="form-control" id="nama_pic" name="nama_pic" placeholder="Nama lengkap PIC" required>
                        </div>
                        <div class="form-group">
                            <label for="jabatan_pic">Jabatan PIC <span>*</span></label>
                            <input type="text" class="form-control" id="jabatan_pic" name="jabatan_pic" placeholder="Misal: Staf Ahli / Koordinator Program" required>
                        </div>
                         <div class="form-group">
                            <label for="email_pic">Email PIC <span>*</span></label>
                            <input type="email" class="form-control" id="email_pic" name="email_pic" placeholder="Email aktif PIC" required>
                        </div>
                        <div class="form-group">
                            <label for="nomor_kontak">Nomor Telepon PIC (WhatsApp Aktif) <span>*</span></label>
                            <input type="tel" class="form-control" id="nomor_kontak" name="nomor_kontak" placeholder="Format: 0812xxxx" required>
                        </div>

                        <hr style="border:none; border-top: 1px solid #E0E0E0; margin: 24px 0;">
                        
                        <div class="form-group">
                            <label for="email">Email Login Akun (Email Resmi Instansi) <span>*</span></label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="Misal: info@dinas.go.id" required>
                        </div>
                        <div class="form-group">
                            <label for="password">Password <span>*</span></label>
                            <input type="password" class="form-control" id="password" name="password" placeholder="Buat password yang kuat" required>
                        </div>
                        <div class="form-group">
                            <label for="konfirmasi_password">Konfirmasi Password <span>*</span></label>
                            <input type="password" class="form-control" id="konfirmasi_password" name="konfirmasi_password" placeholder="Ulangi password" required>
                        </div>

                        <div class="form-buttons">
                            <button type="button" class="btn btn-secondary" onclick="prevStep(3)">Sebelumnya</button>
                            <button type="button" class="btn btn-primary" onclick="nextStep(3)">Selanjutnya</button>
                        </div>
                    </div>

                    <div class="form-step" data-step="4">
                        <h2>Data Otorisasi & Legalitas</h2>
                        <div class="form-group">
                            <label for="nomor_sk_pic">Nomor SK Penunjukan PIC <span>*</span></label>
                            <input type="text" class="form-control" id="nomor_sk_pic" name="nomor_sk_pic" placeholder="Nomor Surat Keputusan" required>
                        </div>
                        <div class="form-group">
                            <label for="file_sk_pic">Upload File SK Penunjukan (.pdf) <span>*</span></label>
                            <input type="file" class="form-control" id="file_sk_pic" name="file_sk_pic" accept=".pdf" required>
                        </div>
                        <div class="form-group">
                            <label for="npwp_instansi">NPWP Instansi <span>*</span></label>
                            <input type="text" class="form-control" id="npwp_instansi" name="npwp_instansi" placeholder="Masukkan nomor NPWP" required>
                        </div>
                        <div class="form-group">
                            <label for="nama_bank">Nama Bank (Rekening Operasional) <span>*</span></label>
                            <input type="text" class="form-control" id="nama_bank" name="nama_bank" placeholder="Misal: Bank Mandiri" required>
                        </div>
                        <div class="form-group">
                            <label for="nomor_rekening">Nomor Rekening (Rekening Operasional) <span>*</span></label>
                            <input type="text" class="form-control" id="nomor_rekening" name="nomor_rekening" placeholder="Masukkan nomor rekening" required>
                        </div>
                        
                        <input type="hidden" name="role" value="pem">

                        <div class="form-buttons">
                            <button type="button" class="btn btn-secondary" onclick="prevStep(4)">Sebelumnya</button>
                            <button type="submit" class="btn btn-primary">Ajukan Pendaftaran</button>
                        </div>
                    </div>

                </form>

                <div style="text-align: center; margin-top: 20px; font-size: 14px; color: #555;">
                    <p>Sudah punya akun? 
                        <a href="login.php" style="color: #6366F1; text-decoration: none; font-weight: 600;">
                            Login di sini
                        </a>
                    </p>
                </div>
                
            </div>
        </div>
    </div>

    <script>
        let currentStep = 1;

        function showStep(stepNumber) {
            document.querySelectorAll('.form-step').forEach(step => {
                step.classList.remove('active');
            });
            document.querySelector(`.form-step[data-step="${stepNumber}"]`).classList.add('active');
            
            document.querySelectorAll('.stepper .step').forEach((step, index) => {
                if (index + 1 === stepNumber) {
                    step.classList.add('active');
                    step.classList.remove('completed');
                } else if (index + 1 < stepNumber) {
                    step.classList.add('completed');
                    step.classList.remove('active');
                } else {
                    step.classList.remove('active');
                    step.classList.remove('completed');
                }
            });
            
            window.scrollTo(0, 0);
        }

        function validateStep(stepNumber) {
            let isValid = true;
            const step = document.querySelector(`.form-step[data-step="${stepNumber}"]`);
            const inputs = step.querySelectorAll('input[required], select[required]');

            inputs.forEach(input => {
                if (!input.value) {
                    isValid = false;
                    input.style.borderColor = '#E53E3E'; // Beri border merah
                } else {
                    input.style.borderColor = '#CBD5E0'; // Kembalikan ke normal
                }
            });
            
            if (stepNumber === 3) {
                const password = document.getElementById('password').value;
                const konfirmasi = document.getElementById('konfirmasi_password').value;
                if (password !== konfirmasi) {
                    isValid = false;
                    alert('Password dan Konfirmasi Password tidak cocok!');
                    document.getElementById('konfirmasi_password').style.borderColor = '#E53E3E';
                }
            }

            return isValid;
        }

        function nextStep(stepNumber) {
            if (validateStep(stepNumber)) {
                currentStep = stepNumber + 1;
                showStep(currentStep);
            } else {
                alert('Mohon isi semua field yang bertanda *');
            }
        }

        function prevStep(stepNumber) {
            currentStep = stepNumber - 1;
            showStep(currentStep);
        }

        document.addEventListener('DOMContentLoaded', () => {
            showStep(currentStep);
        });

    </script>
</body>
</html>