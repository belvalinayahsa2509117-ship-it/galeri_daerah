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

    <div class="glam-table-wrap">
        <table class="glam-table">
            <thead>
                <tr>
                    <th>No. Inventaris</th>
                    <th>Judul Koleksi</th>
                    <th>Tahun</th>
                    <th>Lokasi Pameran</th>
                    <th>Kategori</th>
                    <th>Seniman</th>
                    <th>Deskripsi Tambahan</th> 
                    <?php if ($is_admin): ?>
                        <th>Aksi</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && mysqli_num_rows($result) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['nomor_inventaris']); ?></td>
                            <td><?= htmlspecialchars($row['judul_koleksi']); ?></td>
                            <td><?= htmlspecialchars($row['tahun_perolehan']); ?></td>
                            <td><?= htmlspecialchars($row['lokasi_pameran']); ?></td>
                            <td><?= htmlspecialchars($row['nama_kategori']); ?></td>
                            <td><?= htmlspecialchars($row['nama_seniman']); ?></td>
                            <td>
                                <?php if (!empty($row['deskripsi_tambahan'])): ?>
                                    <details style="cursor: pointer;">
                                        <summary style="color: #0066cc; font-weight: bold;">Lihat Detail</summary>
                                        <div style="margin-top: 8px; font-weight: normal; color: #333; line-height: 1.4;">
                                            <?= nl2br(htmlspecialchars($row['deskripsi_tambahan'])); ?>
                                        </div>
                                    </details>
                                <?php else: ?>
                                    <span style="color: #999;">-</span>
                                <?php endif; ?>
                            </td>
                            <?php if ($is_admin): ?>
                                <td>
                                    <a href="edit.php?id=<?= (int) $row['id_koleksi']; ?>"
                                       class="glam-btn-edit">Edit</a>
                                    <a href="hapus_koleksi.php?id=<?= $row['id_koleksi']; ?>" 
                                       class="glam-btn-hapus" 
                                       onclick="return confirm('Yakin ingin menghapus koleksi ini?')">Hapus</a>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="<?= $is_admin ? '8' : '7'; ?>" style="text-align: center;">
                            <?= isset($_GET['tahun']) && !empty($_GET['tahun']) ? 'Data koleksi untuk tahun tersebut tidak ditemukan.' : 'Silakan masukkan tahun pada kolom pencarian di atas.'; ?>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include "operasional.php"; ?>
<?php include "footer.php"; ?>
</body>
</html>