<?php
session_start();

// Cek apakah user sudah login, jika belum arahkan ke login.php
if (!isset($_SESSION['nama_user'])) {
    header("Location: login orasis.php");
    exit();
}

$nama_user  = $_SESSION['nama_user'];
$email_user = $_SESSION['email_user'];
$role_user  = isset($_SESSION['role']) ? $_SESSION['role'] : 'user';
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
                    <?php echo strtoupper(substr(htmlspecialchars($nama_user), 0, 1)); ?>
                </div>
                <h2 class="profile-name"><?php echo htmlspecialchars($nama_user); ?></h2>
                <p class="profile-email"><?php echo htmlspecialchars($email_user); ?></p>
            </div>

            <hr><br>

            <div class="profile-details">
                <div class="detail-item">
                    <span class="detail-label">Nama Pengguna</span>
                    <span class="detail-value"><?php echo htmlspecialchars($nama_user); ?></span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Email Terdaftar</span>
                    <span class="detail-value"><?php echo htmlspecialchars($email_user); ?></span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Status Akun</span>
                    <span class="detail-value status-active">
                        Aktif (<?php echo ($role_user === 'admin') ? 'Administrator' : 'Pengunjung'; ?>)
                    </span>
                </div>
            </div>

            <div class="profile-actions">
                <?php if ($role_user === 'admin') : ?>
                    <a href="tambah_koleksi.php" class="btn-reservasi">+ Tambah Koleksi</a>
                    <a href="katalog.php" class="btn-logout">Kelola Katalog Koleksi</a>
                <?php else : ?>
                    <a href="reservasi.php" class="btn-reservasi">Pesan Tiket Pameran</a>
                <?php endif; ?>
                
                <a href="logout.php" class="btn-logout">Keluar / Logout</a>
            </div>
        </section>
    </div>
</main>
<?php include 'operasional.php'; ?>
<?php include 'footer.php'; ?>

</body>
</html>