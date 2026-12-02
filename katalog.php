<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include "service/database.php";

// Cek apakah admin sudah login
$is_admin = (isset($_SESSION['role']) && $_SESSION['role'] === 'admin');

$query = "SELECT 
            tabel_koleksi.id_koleksi,
            tabel_koleksi.nomor_inventaris,
            tabel_koleksi.judul_koleksi,
            tabel_koleksi.tahun_perolehan,
            tabel_koleksi.lokasi_pameran,
            tabel_koleksi.deskripsi_tambahan,
            kategori.nama_kategori,
            seniman.nama_seniman
          FROM tabel_koleksi
          JOIN kategori ON tabel_koleksi.id_kategori_fk = kategori.id_kategori
          JOIN seniman ON tabel_koleksi.id_seniman_fk = seniman.id_seniman";

// Filter pencarian berdasarkan tahun jika dicari
if (isset($_GET['tahun']) && !empty($_GET['tahun'])) {
    $tahun = mysqli_real_escape_string($db, $_GET['tahun']);
    $query .= " WHERE tabel_koleksi.tahun_perolehan = '$tahun' ORDER BY tabel_koleksi.id_koleksi DESC";
    $result = mysqli_query($db, $query);
} else {
    if ($is_admin) {
        $query .= " ORDER BY tabel_koleksi.id_koleksi DESC";
        $result = mysqli_query($db, $query);
    } else {
        $result = false;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Katalog Koleksi - Orasis Art Space</title>
    <link rel="stylesheet" href="glam_katalog.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include "header.php"; ?>

<div class="glam-container">
    <h2 class="glam-title">Katalog Koleksi Digital - Orasis Art Space</h2>

    <?php if ($is_admin): ?>
        <a href="tambah_koleksi.php" class="glam-btn-tambah">+ Tambah Koleksi Baru</a>
    <?php endif; ?>

    <?php if (isset($_GET['tahun']) && !empty($_GET['tahun'])): ?>
        <p style="margin: 15px 0;">
            Menampilkan hasil pencarian tahun: <strong><?= htmlspecialchars($_GET['tahun']); ?></strong>
            <?php if ($is_admin): ?>
                | <a href="katalog.php">Tampilkan Semua</a>
            <?php endif; ?>
        </p>
    <?php endif; ?>

        <?php if ($result && mysqli_num_rows($result) > 0): ?>
            <div class="glam-collection-grid">
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <article class="glam-collection-card">
                        <a class="glam-collection-card-link"
                           href="detail_koleksi.php?id=<?= (int) $row['id_koleksi']; ?><?= isset($_GET['tahun']) && $_GET['tahun'] !== '' ? '&tahun=' . urlencode($_GET['tahun']) : ''; ?>">
                            <span class="glam-collection-inventory">
                                <?= htmlspecialchars($row['nomor_inventaris'], ENT_QUOTES, 'UTF-8'); ?>
                            </span>
                            <h3><?= htmlspecialchars($row['judul_koleksi'], ENT_QUOTES, 'UTF-8'); ?></h3>
                            <dl class="glam-collection-meta">
                                <div>
                                    <dt>Tahun</dt>
                                    <dd><?= htmlspecialchars($row['tahun_perolehan'], ENT_QUOTES, 'UTF-8'); ?></dd>
                                </div>
                                <div>
                                    <dt>Kategori</dt>
                                    <dd><?= htmlspecialchars($row['nama_kategori'], ENT_QUOTES, 'UTF-8'); ?></dd>
                                </div>
                                <div>
                                    <dt>Seniman</dt>
                                    <dd><?= htmlspecialchars($row['nama_seniman'], ENT_QUOTES, 'UTF-8'); ?></dd>
                                </div>
                                <div>
                                    <dt>Lokasi</dt>
                                    <dd><?= htmlspecialchars($row['lokasi_pameran'], ENT_QUOTES, 'UTF-8'); ?></dd>
                                </div>
                            </dl>
                            <span class="glam-collection-detail-link">Lihat Detail &rarr;</span>
                        </a>
                        <?php if ($is_admin): ?>
                            <div class="glam-collection-actions">
                                <a href="edit.php?id=<?= (int) $row['id_koleksi']; ?>" class="glam-btn-edit">Edit</a>
                                <a href="hapus_koleksi.php?id=<?= (int) $row['id_koleksi']; ?>"
                                   class="glam-btn-hapus"
                                   onclick="return confirm('Yakin ingin menghapus koleksi ini?')">Hapus</a>
                            </div>
                        <?php endif; ?>
                    </article>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <p class="glam-collection-empty">
                <?= isset($_GET['tahun']) && !empty($_GET['tahun']) ? 'Data koleksi untuk tahun tersebut tidak ditemukan.' : 'Silakan masukkan tahun pada kolom pencarian di atas.'; ?>
            </p>
        <?php endif; ?>
    </div>
</div>
<?php include "operasional.php"; ?>
<?php include "footer.php"; ?>
</body>
</html>