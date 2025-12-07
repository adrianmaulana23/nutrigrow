<?php
// 1. Panggil "Penjaga" dan Koneksi
require_once 'auth.php';
require_once '../config/database.php';

$message = '';

// 2. LOGIKA UPDATE PENGATURAN (POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $notif_email = isset($_POST['toggle-email']) ? 1 : 0;
        $notif_sms   = isset($_POST['toggle-sms']) ? 1 : 0;
        $notif_push  = isset($_POST['toggle-push']) ? 1 : 0;

        // PERBAIKAN: Ganti 'tabel_sekolah' -> 'sekolah'
        $sql_update = "UPDATE profil_sekolah SET 
                        notif_email = :email, 
                        notif_sms = :sms, 
                        notif_push = :push 
                       WHERE id_user = :id";
        
        $stmt = $conn->prepare($sql_update);
        $stmt->bindParam(':email', $notif_email);
        $stmt->bindParam(':sms', $notif_sms);
        $stmt->bindParam(':push', $notif_push);
        $stmt->bindParam(':id', $logged_in_user_id);
        $stmt->execute();

        $message = "Pengaturan notifikasi berhasil disimpan!";

    } catch (PDOException $e) {
        $message = "Gagal menyimpan pengaturan: " . $e->getMessage();
    }
}

// 3. LOGIKA AMBIL DATA (GET)
try {
    // PERBAIKAN: Ganti 'tabel_sekolah' -> 'sekolah'
    $sql_get = "SELECT nama_sekolah, notif_email, notif_sms, notif_push FROM profil_sekolah WHERE id_user = :id";
    $stmt_get = $conn->prepare($sql_get);
    $stmt_get->bindParam(':id', $logged_in_user_id);
    $stmt_get->execute();
    $data = $stmt_get->fetch();
    
    $nama_sekolah = $data['nama_sekolah']; 
    
    $email_checked = ($data['notif_email'] == 1) ? 'checked' : '';
    $sms_checked   = ($data['notif_sms'] == 1) ? 'checked' : '';
    $push_checked  = ($data['notif_push'] == 1) ? 'checked' : '';

} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}

// --- KONFIGURASI HEADER ---
$pageTitle = "Manajemen Notifikasi - NutriGrow";
$activePage = ""; 

include 'header.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?php echo $pageTitle; ?></title>
  <link rel="stylesheet" href="../asset/css/style2.css">
  <style>
    /* Styling untuk tombol simpan di pojok kanan notifikasi */
    .save-btn-container {
        display: flex;
        justify-content: flex-end;
        margin-top: 20px;
    }
    .save-notif-btn {
        background-color: #2563eb;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 500;
    }
    .save-notif-btn:hover {
        background-color: #1d4ed8;
    }
    .message-box {
        padding: 10px;
        margin-bottom: 15px;
        background-color: #dcfce7;
        color: #166534;
        border-radius: 6px;
        text-align: center;
    }
  </style>
</head>
<body>

<main role="main" aria-label="Manajemen Profil Notifikasi">

  <aside class="sidebar" aria-label="Sidebar profil">
    <div class="avatar" aria-hidden="true">🏫</div>
    <div class="school-name"><?php echo htmlspecialchars($nama_sekolah); ?></div>
    <div class="school-verified-text">Sekolah Terverifikasi</div>
    <div class="school-status">Aktif</div>
    
    <nav class="sidebar-nav" aria-label="Navigasi profil">
      <button type="button" aria-label="Profil Sekolah" 
              onclick="window.location.href='schoolProfile.php'">
        Profil Sekolah
      </button>
      <button type="button" aria-label="Pengaturan Keamanan" 
              onclick="window.location.href='schoolProfileSecurity.php'">
        Keamanan
      </button>
      <button type="button" aria-label="Notifikasi" class="active"
              onclick="window.location.href='schoolProfileNotifications.php'">
        Notifikasi
      </button>
      <button type="button" aria-label="Logout" class="logout-btn" 
              onclick="window.location.href='logout.php'" style="color: red; margin-top: 20px;">
        Logout
      </button>
    </nav>
  </aside>

  <section class="content" aria-label="Notifikasi">
    <h2>Notifikasi</h2>

    <?php if ($message): ?>
        <div class="message-box"><?php echo $message; ?></div>
    <?php endif; ?>

    <form method="POST" action="schoolProfileNotifications.php">
        
        <div class="notification-settings" role="list" aria-label="Pengaturan notifikasi">
          <div class="toggle-item" role="listitem">
            <label for="toggle-email">
              <svg class="icon" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M2.5 6.5h19m-19 11h19m-19-6l8 6 8-6"/></svg>
              <div>
                Email<br />
                <span class="desc">Terima notifikasi melalui email</span>
              </div>
            </label>
            <div>
              <input type="checkbox" id="toggle-email" name="toggle-email" <?php echo $email_checked; ?> />
              <label class="switch" for="toggle-email"><span class="slider"></span></label>
            </div>
          </div>

          <div class="toggle-item" role="listitem">
            <label for="toggle-sms">
              <svg class="icon" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M3 5h18v14H3z"/><path d="M3 12h18"/></svg>
              <div>
                SMS<br />
                <span class="desc">Terima notifikasi melalui SMS</span>
              </div>
            </label>
            <div>
              <input type="checkbox" id="toggle-sms" name="toggle-sms" <?php echo $sms_checked; ?> />
              <label class="switch" for="toggle-sms"><span class="slider"></span></label>
            </div>
          </div>

          <div class="toggle-item" role="listitem">
            <label for="toggle-push">
              <svg class="icon" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 6h16l-4 8v4H8v-4L4 6z"/></svg>
              <div>
                Push Notification<br />
                <span class="desc">Terima notifikasi push di browser</span>
              </div>
            </label>
            <div>
              <input type="checkbox" id="toggle-push" name="toggle-push" <?php echo $push_checked; ?> />
              <label class="switch" for="toggle-push"><span class="slider"></span></label>
            </div>
          </div>
        </div>

        <div class="save-btn-container">
            <button type="submit" class="save-notif-btn">Simpan Pengaturan</button>
        </div>

    </form>

    <h3 style="font-weight:600; color:#1E293B; margin-bottom:12px; margin-top: 30px;">Notifikasi Terbaru</h3>

    <div class="notifications-list" aria-label="Daftar notifikasi terbaru">
      <div class="notification-card" tabindex="0" role="article" aria-live="polite">
        <b>Status Pengiriman: DIKIRIM</b>
        Pesanan Anda (150 porsi Nasi Ayam) untuk besok, 3 November 2025, dari PT Sumber Nutris sedang dalam perjalanan. <br><small style="color:gray;">2 menit yang lalu</small>
      </div>
      <div class="notification-card" tabindex="0" role="article" aria-live="polite">
        <b>Rencana Baru Ditambahkan</b>
        PT Sumber Nutris telah menambahkan rencana pengiriman baru (150 porsi Gado-gado) untuk tanggal 10 November 2025. <br><small style="color:gray;">1 jam yang lalu</small>
      </div>
      <div class="notification-card" tabindex="0" role="article" aria-live="polite">
        <b>Info Sistem</b>
        Akan ada pemeliharaan sistem (maintenance) terjadwal malam ini, 2 November 2025. <br><small style="color:gray;">Baru saja</small>
      </div>
    </div>
  </section>

</main>

<?php include 'footer.php'; ?>

</body>
</html>