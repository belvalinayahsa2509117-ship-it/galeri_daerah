<?php
session_start();

include "service/database.php";

$nama_user = isset($_SESSION['nama_user']) ? $_SESSION['nama_user'] : "Pengunjung";
$tahun_cari = isset($_GET['tahun']) ? trim((string) $_GET['tahun']) : '';
$tahun_valid = $tahun_cari === '' ? null : filter_var($tahun_cari, FILTER_VALIDATE_INT);
$pesan_pencarian = '';

if ($tahun_cari !== '' && $tahun_valid === false) {
    $result_koleksi = false;
    $pesan_pencarian = "Tahun yang dicari tidak valid.";
} else {
    $query_koleksi = "SELECT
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

    if ($tahun_valid !== null) {
        $query_koleksi .= " WHERE tabel_koleksi.tahun_perolehan = " . (int) $tahun_valid;
    }

    $query_koleksi .= " ORDER BY tabel_koleksi.id_koleksi DESC";
    $result_koleksi = mysqli_query($db, $query_koleksi);
    if (!$result_koleksi) {
        die("Gagal memuat koleksi: " . htmlspecialchars(mysqli_error($db), ENT_QUOTES, 'UTF-8'));
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orasis Art Space</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    

   <?php include 'header.php'; ?>




    <main class="content">

        
        <div class="tentang">
          <h1 class="welcome">Welcome to Orasis Art Space, <?php echo htmlspecialchars($nama_user, ENT_QUOTES, 'UTF-8'); ?>! 👋</h1>
          <br>
          <p><b>Orasis Art Space</b> adalah galeri dan ruang seni. Nama Orasis berasal dari bahasa Yunani Kuno yang memiliki arti <i>'sebuah penglihatan.'</i> Dalam konteks ruang seni, Orasis adalah sebuah gerbang yang terbuka untuk melihat lebih dalam nilai-nilai yang terkandung pada proses berkesenian. Terinspirasi dari nama Orasis; <b>Memandang Lebih Dalam, Melihat Lebih Luas</b> dipilih untuk menjadi slogan utama dan mencerminkan tujuan dari setiap program artistik yang dijalankan.</p>   
        </div>

    

        <div class="visi-misi-foto">
         <div class="foto-galeri">
            <img src="fotito.jpg" alt="Foto Galeri" class="foto-galeri">
        </div>


        <div class="section-block">
        <h2 class="Visi">Visi</h2>
            <p>Meningkatkan apresiasi kultural di masyarakat luas melalui pengembangan seni dan desain untuk kualitas hidup yang lebih baik.</p>
        </div>
    

        <div class="section-block">
            <h2 class="Misi">Misi</h2>
            <ul>
              <li>Menjadi wadah bertukar ide dan pengetahuan antara pelaku seni, desain dan publik. </li>
              <li>Menstimulasi kreativitas melalui program yang kontekstual, inspiratif, dan berkelanjutan.</li>
              <li>Berkontribusi secara positif pada perkembangan dialog lintas budaya untuk mewujudkan komunitas yang saling terhubung secara supportif.</li>
            </ul>
     
        </div>
    </div>  
    </main>

    

<div class="history">
    <h2>History</h2>
    
    <h3>2002-2005<br>Pelangi Nusantara Art Gallery</h3>
    <p>Perjalanan Orasis diawali dari kecintaan Elizabeth terhadap karya lukis seniman-seniman Indonesia.
    <br>Di tahun 2002, beliau mendirikan sebuah ruang bernama Pelangi Nusantara sebelum akhirnya berganti nama menjadi Orasis Art Gallery dan dikenal sebagai salah satu pioneer galeri komersil di Surabaya.</p>
    
    <h3>2005-2018<br>Orasis Art Gallery</h3>
    <p>Berbekal pengalaman lebih dari 12 tahun, Orasis melakukan peremajaan dan reposisi kreatif dengan mendirikan gedung baru di area Surabaya Barat. 
     Dirancang khusus sebagai ruang seni, Orasis hadir menstimulus perkembangan ekosistem seni di Indonesia, khususnya Surabaya dan sekitarnya melalui program yang kontekstual, inspiratif dan berkelanjutan.</p>
    
    <h3>2022-sekarang<br>Orasis Art Space</h3>
    <p>Di tahun 2022, Orasis lahir kembali dengan menggunakan nama Orasis Art Space. Melalui pengembangan seni dan desain, Orasis berkeinginan untuk turut meningkatkan apresiasi kultural serta kualitas hidup yang lebih baik.</p>
</div>

<section class="collection-section" id="koleksi">
    <div class="collection-heading">
        <div>
            <h2>Koleksi Orasis</h2>
            <p>Jelajahi koleksi yang tersimpan di katalog kami.</p>
        </div>
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
            <a href="katalog.php" class="collection-manage-link">Kelola Katalog</a>
        <?php endif; ?>
    </div>

    <form class="collection-search-form" action="index.php#koleksi" method="GET">
        <label for="tahun">Cari koleksi berdasarkan tahun</label>
        <div class="collection-search-controls">
            <input type="number" id="tahun" name="tahun" placeholder="Contoh: 2026"
                   value="<?= htmlspecialchars($tahun_cari, ENT_QUOTES, 'UTF-8'); ?>">
            <button type="submit">Cari</button>
            <?php if ($tahun_cari !== ''): ?>
                <a href="index.php#koleksi">Tampilkan Semua</a>
            <?php endif; ?>
        </div>
    </form>

    <?php if ($pesan_pencarian !== ''): ?>
        <p class="collection-empty"><?= htmlspecialchars($pesan_pencarian, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php elseif (mysqli_num_rows($result_koleksi) > 0): ?>
        <div class="collection-grid">
            <?php while ($koleksi = mysqli_fetch_assoc($result_koleksi)): ?>
                <article class="collection-card">
                    <span class="collection-inventory">
                        <?= htmlspecialchars($koleksi['nomor_inventaris'], ENT_QUOTES, 'UTF-8'); ?>
                    </span>
                    <h3><?= htmlspecialchars($koleksi['judul_koleksi'], ENT_QUOTES, 'UTF-8'); ?></h3>
                    <dl>
                        <div>
                            <dt>Tahun</dt>
                            <dd><?= htmlspecialchars($koleksi['tahun_perolehan'], ENT_QUOTES, 'UTF-8'); ?></dd>
                        </div>
                        <div>
                            <dt>Kategori</dt>
                            <dd><?= htmlspecialchars($koleksi['nama_kategori'], ENT_QUOTES, 'UTF-8'); ?></dd>
                        </div>
                        <div>
                            <dt>Seniman</dt>
                            <dd><?= htmlspecialchars($koleksi['nama_seniman'], ENT_QUOTES, 'UTF-8'); ?></dd>
                        </div>
                        <div>
                            <dt>Lokasi</dt>
                            <dd><?= htmlspecialchars($koleksi['lokasi_pameran'], ENT_QUOTES, 'UTF-8'); ?></dd>
                        </div>
                    </dl>
                    <?php if (!empty($koleksi['deskripsi_tambahan'])): ?>
                        <p class="collection-description">
                            <?= nl2br(htmlspecialchars($koleksi['deskripsi_tambahan'], ENT_QUOTES, 'UTF-8')); ?>
                        </p>
                    <?php endif; ?>
                </article>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <p class="collection-empty">
            <?= $tahun_cari !== '' ? 'Tidak ada koleksi untuk tahun tersebut.' : 'Belum ada koleksi yang tersedia.'; ?>
        </p>
    <?php endif; ?>
</section>

    <?php include 'operasional.php'; ?>
    <?php include 'footer.php'; ?>

</body>
</html>