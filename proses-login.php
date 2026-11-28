<?php
// proses-profil.php

// Cek apakah ada kiriman aksi dari FORM (POST) atau LINK (GET)
$aksi = $_POST['aksi'] ?? $_GET['aksi'] ?? '';

if ($aksi === 'update_profil') {
    $nama  = $_POST['nama'];
    $email = $_POST['email'];
    $nohp  = $_POST['nohp'];

    // TODO: Jalankan query UPDATE database di sini
    // UPDATE users SET nama='$nama', email='$email', nohp='$nohp' WHERE id=...

    header('Location: profil.php?status=sukses_update');
    exit;

} elseif ($aksi === 'tambah_alamat') {
    $alamat = $_POST['alamat'];

    // TODO: Jalankan query INSERT (Create) ke database di sini
    // INSERT INTO alamat (user_id, alamat) VALUES (...)

    header('Location: profil.php?status=sukses_tambah_alamat');
    exit;

} elseif ($aksi === 'hapus_alamat') {
    $id_alamat = $_GET['id'];

    // TODO: Jalankan query DELETE dari database di sini
    // DELETE FROM alamat WHERE id='$id_alamat'

    header('Location: profil.php?status=sukses_hapus');
    exit;

} else {
    // Jika tidak ada aksi, kembalikan ke profil
    header('Location: profil.php');
    exit;
}