<?php
$hostname = "localhost";
$username = "root";      // Default XAMPP/Laragon
$password = "";          // Default XAMPP/Laragon kosong
$database_name = "db_glam_orasisartspace";

// Membuat koneksi ke database
$db = mysqli_connect($hostname, $username, $password, $database_name);

// Cek jika koneksi gagal
if (!$db) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>