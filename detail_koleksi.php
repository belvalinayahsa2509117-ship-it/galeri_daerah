<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include "service/database.php";

$id_koleksi = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id_koleksi < 1) {
    header("Location: katalog.php");
    exit();
}

$query = "SELECT
            tabel_koleksi.nomor_inventaris,
            tabel_koleksi.judul_koleksi,
            tabel_koleksi.tahun_perolehan,
            tabel_koleksi.lokasi_pameran,
            tabel_koleksi.deskripsi_tambahan,
            kategori.nama_kategori,
            seniman.nama_seniman
          FROM tabel_koleksi
          JOIN kategori ON tabel_koleksi.id_kategori_fk = kategori.id_kategori
          JOIN seniman ON tabel_koleksi.id_seniman_fk = seniman.id_seniman
          WHERE tabel_koleksi.id_koleksi = $id_koleksi";
$result = mysqli_query($db, $query);

if (!$result) {
    die("Gagal memuat detail koleksi: " . htmlspecialchars(mysqli_error($db), ENT_QUOTES, 'UTF-8'));
}

$koleksi = mysqli_fetch_assoc($result);
if (!$koleksi) {
    header("Location: katalog.php");
    exit();
}

$kembali = "katalog.php";
if (isset($_GET['kata_kunci']) && $_GET['kata_kunci'] !== '') {
    $kembali .= "?kata_kunci=" . urlencode($_GET['kata_kunci']);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($koleksi['judul_koleksi'], ENT_QUOTES, 'UTF-8'); ?> - Detail Koleksi</title>
    <link rel="stylesheet" href="glam_katalog.css?v=2">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include "header.php"; ?>

    <main class="glam-container glam-detail-container">
        <a href="<?= htmlspecialchars($kembali, ENT_QUOTES, 'UTF-8'); ?>" class="glam-back">
            &larr; Kembali ke Katalog
        </a>

        <span class="glam-detail-inventory">
            <?= htmlspecialchars($koleksi['nomor_inventaris'], ENT_QUOTES, 'UTF-8'); ?>
        </span>
        <h1 class="glam-title"><?= htmlspecialchars($koleksi['judul_koleksi'], ENT_QUOTES, 'UTF-8'); ?></h1>

        <dl class="glam-detail-meta">
            <div>
                <dt>Tahun Perolehan</dt>
                <dd><?= htmlspecialchars($koleksi['tahun_perolehan'], ENT_QUOTES, 'UTF-8'); ?></dd>
            </div>
            <div>
                <dt>Lokasi Pameran</dt>
                <dd><?= htmlspecialchars($koleksi['lokasi_pameran'], ENT_QUOTES, 'UTF-8'); ?></dd>
            </div>
            <div>
                <dt>Kategori</dt>
                <dd><?= htmlspecialchars($koleksi['nama_kategori'], ENT_QUOTES, 'UTF-8'); ?></dd>
            </div>
            <div>
                <dt>Seniman</dt>
                <dd><?= htmlspecialchars($koleksi['nama_seniman'], ENT_QUOTES, 'UTF-8'); ?></dd>
            </div>
        </dl>

        <section class="glam-detail-description">
            <h3>Deskripsi Tambahan</h3>
            <?php if (!empty($koleksi['deskripsi_tambahan'])): ?>
                <p><?= nl2br(htmlspecialchars($koleksi['deskripsi_tambahan'], ENT_QUOTES, 'UTF-8')); ?></p>
            <?php else: ?>
                <p>Belum ada deskripsi tambahan untuk koleksi ini.</p>
            <?php endif; ?>
        </section>
    </main>

    <?php include "operasional.php"; ?>
    <?php include "footer.php"; ?>
</body>
</html>
