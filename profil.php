<?php
session_start();

// Cek apakah user sudah login, jika belum arahkan ke login.php
if (!isset($_SESSION['nama_user'])) {
    header("Location: login orasis.php");
    exit();
}

$nama_user  = $_SESSION['nama_user'];
$email_user = $_SESSION['email_user'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - Orasis Space</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'header.php'; ?>

<main class="main-container">
    <div class="forms-wrapper" style="max-width: 500px;">
        <section class="profile-card">
            <div class="profile-header">
                <div class="profile-avatar">
                    <?php echo strtoupper(substr($nama_user, 0, 1)); ?>
                </div>
                <h2 class="profile-name"><?php echo $nama_user; ?></h2>
                <p class="profile-email"><?php echo $email_user; ?></p>
            </div>

            <hr><br>

            <div class="profile-details">
                <div class="detail-item">
                    <span class="detail-label">Nama Pengguna</span>
                    <span class="detail-value"><?php echo $nama_user; ?></span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Email Terdaftar</span>
                    <span class="detail-value"><?php echo $email_user; ?></span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Status Akun</span>
                    <span class="detail-value status-active">Aktif</span>
                </div>
            </div>

            <div class="profile-actions">
                <a href="reservasi.php" class="btn-reservasi">Pesan Tiket Pameran</a>
                <a href="logout.php" class="btn-logout">Keluar / Logout</a>
            </div>
        </section>
    </div>
</main>

<?php include 'footer.php'; ?>

</body>
</html>