<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Koneksi langsung ke database tanpa require file luar
$hostname = "localhost";
$username = "root";
$password = "";
$database_name = "db_glam_orasisartspace";

$db = mysqli_connect($hostname, $username, $password, $database_name);
if (!$db) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

$error_pesan = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama     = trim($_POST['nama']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    // 1. Cek format nama: hanya huruf & spasi, minimal 3 karakter
    if (!preg_match("/^[a-zA-Z\s]{3,}$/", $nama)) {
        $error_pesan = "Jangan menggunakan karakter aneh! hanya boleh huruf serta spasi.";
    } else {
        // 2. Cek apakah email sudah ada di database (menggunakan variabel $db)
        $stmt = mysqli_prepare($db, "SELECT id, nama, password, role FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($row = mysqli_fetch_assoc($result)) {
            // JIKA EMAIL SUDAH ADA DI DATABASE: Cocokkan password
            if (password_verify($password, $row['password'])) {
                $_SESSION['user_id']    = $row['id'];
                $_SESSION['nama_user']  = $row['nama'];
                $_SESSION['email_user'] = $email;
                $_SESSION['role']       = $row['role'];

                header("Location: " . ($row['role'] === 'admin' ? "katalog.php" : "index.php"));
                exit();
            } else {
                $error_pesan = "Email sudah terdaftar, namun password yang Anda masukkan salah!";
            }
        } else {
            // JIKA EMAIL BELUM ADA: Simpan otomatis ke tabel users & langsung login
            $role = ($email === 'adminorasis@mail.com' && $password === 'admin123') ? 'admin' : 'user';
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $insert = mysqli_prepare($db, "INSERT INTO users (nama, email, password, role) VALUES (?, ?, ?, ?)");
            mysqli_stmt_bind_param($insert, "ssss", $nama, $email, $hashed_password, $role);

            if (mysqli_stmt_execute($insert)) {
                $_SESSION['user_id']    = mysqli_insert_id($db);
                $_SESSION['nama_user']  = $nama;
                $_SESSION['email_user'] = $email;
                $_SESSION['role']       = $role;

                header("Location: " . ($role === 'admin' ? "katalog.php" : "index.php"));
                exit();
            } else {
                $error_pesan = "Gagal menyimpan data ke database.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Member - Orasis Space</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'header.php'; ?>

<main class="main-container">
    <div class="forms-wrapper" style="max-width: 450px;">
        <section class="form-card">
            <h2 class="form-title">Masuk ke Sistem</h2>
            <p class="event-subtitle">Masukkan Email dan Password Anda</p>

            <!-- Kotak Peringatan Jika Dilempar dari Halaman Reservasi -->
            <?php if (isset($_GET['pesan']) && $_GET['pesan'] === 'harus_login'): ?>
                <div style="background-color: #ffe6e6; color: #cc0000; border: 1px solid #cc0000; padding: 12px; border-radius: 6px; margin-bottom: 15px; text-align: center; font-size: 14px; font-weight: bold;">
                    ⚠️ Anda harus login terlebih dahulu sebelum melakukan reservasi!
                </div>
            <?php endif; ?>

            <!-- Kotak Peringatan Jika Nama Mengandung Karakter Aneh / Password Salah -->
            <?php if (!empty($error_pesan)): ?>
                <div style="background-color: #ffe6e6; color: #cc0000; border: 1px solid #cc0000; padding: 12px; border-radius: 6px; margin-bottom: 15px; text-align: center; font-size: 14px; font-weight: bold;">
                    ⚠️ <?= $error_pesan; ?>
                </div>
            <?php endif; ?>

            <form action="" method="POST" class="form-body" style="grid-template-columns: 1fr;">
                <div class="form-group">
                    <label for="nama">Nama Lengkap <span class="required">*</span></label>
                    <input type="text" id="nama" name="nama" class="form-control" 
                           placeholder="Masukkan nama Anda" 
                           minlength="3" 
                           pattern="[A-Za-z\s]+" 
                           title="Jangan menggunakan karakter aneh! Nama minimal 3 huruf dan hanya boleh huruf serta spasi." 
                           required>
                </div>

                <div class="form-group">
                    <label for="email">Email <span class="required">*</span></label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="nama@gmail.com" required>
                </div>

                <div class="form-group">
                    <label for="password">Password <span class="required">*</span></label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan password" required>
                </div>
                 
                <button type="submit" class="btn-submit">Langsung Masuk</button>
            </form>
        </section>
    </div>
</main>

<?php include 'footer.php'; ?>

</body>
</html>