<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Supplier - NutriGrow</title>
    <link rel="stylesheet" href="../../asset/css/style-registrasi.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>

    <form action="index.php?m=proses_registrasi" method="POST" class="form">
        
        <h1 class="text-center">Form Registrasi Supplier</h1>

        <div class="progressbar">
            <div class="progress" id="progress"></div>
            
            <div class="progress-step progress-step-active" data-title="Akun"></div>
            <div class="progress-step" data-title="PJ"></div>
            <div class="progress-step" data-title="Perusahaan"></div>
            <div class="progress-step" data-title="Bank"></div>
            <div class="progress-step" data-title="Selesai"></div>
        </div>

        <div class="form-step form-step-activate">
            <div class="input-group">
                <label for="emailPerusahaan">Email Perusahaan (Untuk Login)</label>
                <input type="email" name="emailPerusahaan" id="emailPerusahaan" placeholder="contoh@perusahaan.com" required>
            </div>
            <div class="input-group">
                <label for="noTelpPerusahaan">Nomor Telepon Perusahaan</label>
                <input type="text" name="noTelpPerusahaan" id="noTelpPerusahaan" placeholder="021-xxxxxxx" required>
            </div>
            <div class="input-group">
                <label for="passwordPerusahaan">Password</label>
                <input type="password" name="passwordPerusahaan" id="passwordPerusahaan" placeholder="Buat Password" required>
            </div>
            <div class="btns-group">
                <a href="#" class="btn btn-next ml-auto">Selanjutnya</a>
            </div>
        </div>

        <div class="form-step">
            <div class="input-group">
                <label for="namaPenanggungJawab">Nama Penanggung Jawab</label>
                <input type="text" name="namaPenanggungJawab" id="namaPenanggungJawab" placeholder="Nama Lengkap" required>
            </div>
            <div class="input-group">
                <label for="NIKPenanggungJawab">NIK Penanggung Jawab</label>
                <input type="text" name="NIKPenanggungJawab" id="NIKPenanggungJawab" placeholder="Nomor Induk Kependudukan" required>
            </div>
            <div class="input-group">
                <label for="noTelpPenanggungJawab">Nomor HP Penanggung Jawab</label>
                <input type="text" name="noTelpPenanggungJawab" id="noTelpPenanggungJawab" placeholder="08xxxxxxxxxx" required>
            </div>
            <div class="input-group">
                <label for="emailPenanggungJawab">Email Pribadi PJ</label>
                <input type="email" name="emailPenanggungJawab" id="emailPenanggungJawab" placeholder="email.pj@gmail.com" required>
            </div>
            <div class="input-group">
                <label for="alamatPenanggungJawab">Alamat Lengkap PJ</label>
                <input type="text" name="alamatPenanggungJawab" id="alamatPenanggungJawab" placeholder="Jl. Alamat Rumah..." required>
            </div>
            <div class="btns-group">
                <a href="#" class="btn btn-prev">Sebelumnya</a>
                <a href="#" class="btn btn-next">Selanjutnya</a>
            </div>
        </div>

        <div class="form-step">
            <div class="input-group">
                <label for="namaPerusahaan">Nama Perusahaan / Usaha</label>
                <input type="text" name="namaPerusahaan" id="namaPerusahaan" placeholder="PT / CV / UD ..." required>
            </div>
            <div class="input-group">
                <label for="bentukPerusahaan">Bentuk Badan Usaha</label>
                <input type="text" name="bentukPerusahaan" id="bentukPerusahaan" placeholder="Contoh: Perseroan Terbatas" required>
            </div>
            <div class="input-group">
                <label for="NPWPPerusahaan">NPWP Perusahaan</label>
                <input type="text" name="NPWPPerusahaan" id="NPWPPerusahaan" placeholder="Nomor NPWP" required>
            </div>
            <div class="input-group">
                <label for="SIUPPerusahaan">Nomor SIUP</label>
                <input type="text" name="SIUPPerusahaan" id="SIUPPerusahaan" placeholder="Nomor SIUP" required>
            </div>
            <div class="input-group">
                <label for="TDPNIBPerusahaan">Nomor TDP / NIB</label>
                <input type="text" name="TDPNIBPerusahaan" id="TDPNIBPerusahaan" placeholder="Nomor Induk Berusaha" required>
            </div>
            <div class="input-group">
                <label for="aktaPerusahaan">Nomor Akta Perusahaan</label>
                <input type="text" name="aktaPerusahaan" id="aktaPerusahaan" placeholder="Nomor Akta" required>
            </div>
            <div class="input-group">
                <label for="SKDPPerusahaan">Nomor SKDP</label>
                <input type="text" name="SKDPPerusahaan" id="SKDPPerusahaan" placeholder="Surat Keterangan Domisili" required>
            </div>
            <div class="btns-group">
                <a href="#" class="btn btn-prev">Sebelumnya</a>
                <a href="#" class="btn btn-next">Selanjutnya</a>
            </div>
        </div>

        <div class="form-step">
            <div class="input-group">
                <label for="namaBankPerusahaan">Nama Bank</label>
                <input type="text" name="namaBankPerusahaan" id="namaBankPerusahaan" placeholder="Contoh: BCA / Mandiri / BRI" required>
            </div>
            <div class="input-group">
                <label for="nomorRekeningPerusahaan">Nomor Rekening</label>
                <input type="text" name="nomorRekeningPerusahaan" id="nomorRekeningPerusahaan" placeholder="Nomor Rekening" required>
            </div>
            <div class="input-group">
                <label for="namaPemilikRekeningPerusahaan">Atas Nama Rekening</label>
                <input type="text" name="namaPemilikRekeningPerusahaan" id="namaPemilikRekeningPerusahaan" placeholder="Nama Pemilik Rekening" required>
            </div>
            <div class="btns-group">
                <a href="#" class="btn btn-prev">Sebelumnya</a>
                <a href="#" class="btn btn-next">Selanjutnya</a>
            </div>
        </div>

        <div class="form-step">
            <div class="input-group text-center">
                <h3>Konfirmasi Pendaftaran</h3>
                <p>Pastikan semua data yang Anda masukkan sudah benar dan valid.</p>
                <br>
                <p style="font-size: 0.9rem; color: #666;">Dengan mengklik tombol kirim, Anda menyetujui syarat dan ketentuan menjadi mitra supplier NutriGrow.</p>
            </div>
            <div class="btns-group">
                <a href="#" class="btn btn-prev">Sebelumnya</a>
                <input type="submit" value="Kirim Pendaftaran" class="btn btn-submit">
            </div>
        </div>
        
        <div style="text-align: center; margin-top: 20px; font-size: 0.9rem;">
            Sudah punya akun? <a href="index.php?m=login" style="color: #4c3d8a; font-weight: bold; text-decoration: none;">Login disini</a>
        </div>

    </form>

    <script>
        const prevBtns = document.querySelectorAll(".btn-prev");
        const nextBtns = document.querySelectorAll(".btn-next");
        const progress = document.getElementById("progress");
        const formSteps = document.querySelectorAll(".form-step");
        const progressSteps = document.querySelectorAll(".progress-step");

        let formStepsNum = 0;

        // --- TOMBOL SELANJUTNYA ---
        nextBtns.forEach((btn) => {
            btn.addEventListener("click", (e) => {
                e.preventDefault();
                
                // CEK VALIDASI DULU SEBELUM LANJUT
                if (validateStep()) {
                    formStepsNum++;
                    updateFormSteps();
                    updateProgressbar();
                }
            });
        });

        // --- TOMBOL SEBELUMNYA ---
        prevBtns.forEach((btn) => {
            btn.addEventListener("click", (e) => {
                e.preventDefault();
                formStepsNum--;
                updateFormSteps();
                updateProgressbar();
            });
        });

        // --- FUNGSI VALIDASI INPUT ---
        function validateStep() {
            // Ambil step yang sedang aktif
            const activeStep = formSteps[formStepsNum];
            
            // Ambil semua input di dalam step tersebut
            const inputs = activeStep.querySelectorAll("input");
            
            let isValid = true;

            inputs.forEach((input) => {
                // Jika input kosong
                if (input.value.trim() === "") {
                    isValid = false;
                    // Beri warna merah di border
                    input.style.border = "2px solid red";
                } else {
                    // Jika sudah diisi, kembalikan warna normal
                    input.style.border = "1px solid #ddd";
                }
            });

            if (!isValid) {
                alert("Harap lengkapi semua data sebelum melanjutkan!");
            }

            return isValid;
        }

        // --- FUNGSI UPDATE TAMPILAN ---
        function updateFormSteps() {
            formSteps.forEach((formStep) => {
                formStep.classList.contains("form-step-activate") &&
                    formStep.classList.remove("form-step-activate");
            });
            formSteps[formStepsNum].classList.add("form-step-activate");
        }

        // --- FUNGSI UPDATE PROGRESS BAR ---
        function updateProgressbar() {
            progressSteps.forEach((progressStep, idx) => {
                if (idx < formStepsNum + 1) {
                    progressStep.classList.add("progress-step-active");
                } else {
                    progressStep.classList.remove("progress-step-active");
                }
            });

            const progressActive = document.querySelectorAll(".progress-step-active");
            progress.style.width = ((progressActive.length - 1) / (progressSteps.length - 1)) * 100 + "%";
        }

    </script>
</body>
</html>