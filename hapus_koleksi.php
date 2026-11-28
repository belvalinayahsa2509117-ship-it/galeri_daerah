<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login orasis.php");
    exit();
}

include "service/database.php";

if (isset($_GET['id'])) {
    $id_koleksi = (int) $_GET['id'];

    $sql = "DELETE FROM tabel_koleksi WHERE id_koleksi = $id_koleksi";

    if (mysqli_query($db, $sql)) {
        header("Location: katalog.php");
        exit();
    } else {
        echo "Gagal menghapus data: " . mysqli_error($db);
    }
} else {
    header("Location: katalog.php");
    exit();
}
?>