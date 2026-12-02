<?php
session_start();
$nama_user = isset($_SESSION['nama_user']) ? $_SESSION['nama_user'] : "Pengunjung";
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
          <h1 class="welcome">Welcome to Orasis Art Space, <?php echo htmlspecialchars($nama_user); ?>! 👋</h1>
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

    <?php include 'operasional.php'; ?>
    <?php include 'footer.php'; ?>

</body>
</html>