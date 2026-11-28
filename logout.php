<?php
session_start();

// 1. Hapus semua variabel session
session_unset();
unset($_SESSION['nama_user']);
unset($_SESSION['email_user']);
unset($_SESSION['role']);


// 3. Arahkan kembali ke halaman login.php
header("Location: login orasis.php");
exit();
?>