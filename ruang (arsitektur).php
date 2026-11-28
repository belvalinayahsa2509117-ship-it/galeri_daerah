<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arsitektur</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    

<?php include 'header.php'; ?>


<div class="main-menu2">
      <h1>Arsitekstur</h1>
</div>

    <main class="container">
      <div class="image-section">
      <img src="konseptual.jpg" alt="Gedung Orasis">
    </div>
    <div class="text-section">
      <h2>Konseptual</h2>
      <p>
        Gedung Orasis dirancang oleh Hermawan Dasmanto – Founder ARA Studion yang merupakan salah satu biro arsitek di Indonesia, yang juga dikenal sebagai kurator untuk beberapa pameran arsitektur dan konsultan sejumlah proyek ruang publik vital di beberapa kota di Indonesia. 
      </p>
      <br>
      <p>
        Melalui isu dari lokasi, dengan menganalisa kebisingan, potensi, pemandangan, dan identitas pemilik, konsep introvert dengan tampilan eksternal yang tertutup dan monokrom cenderung lebih diam; berfokus ke dalam perasaan di dalam diri. Sebagai sebuah ruang, Orasis tidak ingin tampil menjadi dominan sehingga memiliki fleksibilitas yang tinggi dalam pengkurasian karya seni sebagai ruh dari eksistensi fisik bangunan.
      </p>
    </div>
     
    </main>
     
    <div>
    <h2>Ruang</h2>
    <div class="gallery-container">
    <a href="#img1"><img src="ruang orasis1.jpg" alt="ruang orasis 1"></a>
    <a href="#img2"><img src="ruang orasis2.jpg" alt="ruang orasis 2"></a>
    <a href="#img3"><img src="ruang orasis3.jpg" alt="ruang orasis 3"></a>
  </div>
  </div>

  <!-- Lightbox Pop-up Foto 1 -->
  <div class="lightbox" id="img1">
    <a href="#" class="close">&times;</a>
    <img src="ruang orasis1.jpg" alt="ruang orasis 1">
    <p class="caption">IMG_(1)</p>
  </div>

  <!-- Lightbox Pop-up Foto 2 -->
  <div class="lightbox" id="img2">
    <a href="#" class="close">&times;</a>
    <img src="ruang orasis2.jpg" alt="ruang orasis 2">
    <p class="caption">IMG_(2)</p>
  </div>

  <!-- Lightbox Pop-up Foto 3 -->
  <div class="lightbox" id="img3">
    <a href="#" class="close">&times;</a>
    <img src="ruang orasis3.jpg" alt="ruang orasis 3">
    <p class="caption">IMG_(3)</p>
  </div>


     <div class="main-menu2">
      <h1>Rent</h1>
</div>

    <section class="container">
      <div class="image-section">
      <img src="eksterior-bangunan-sangat.jpg" alt="Gedung Orasis">
    </div>
    <div class="text-section">
      <h2>Sewa Ruang</h2>
      <p>
        Orasis Art Space memiliki ruang-ruang yang didesain selayaknya blank canvas sehingga adaptif terhadap berbagai bentuk dekorasi. Ruang-ruang yang berada dalam habitat bernama Orasis Art Space dapat digunakan untuk acara-acara pribadi seperti engagement, wedding, birthday party dan corporate event. Selain itu, dapat digunakan untuk sesi photoshoot atau videoshoot seperti prewedding maupun komersil.
      </p>
      <br>
      <p>
        Silahkan unduh katalog ruang-ruang tersedia pada link terlampir di bawah. Untuk informasi lebih lanjut hubungi kontak yang tertera.
      </p>

      <p><b>Kontak</b>
        <br>business@orasis.art
        <br>+62 821–4297–0689
      </p>
    </div>
  </section>



    <section class="gallery-card">
        <!-- Foto Galeri -->
        <div class="gallery-image-container">
          <img src="galerry utama.jpg" alt="Gallery Utama">
        </div>

        <!-- Banner Informasi Oranye -->
        <div class="gallery-info-banner">
          <h1 class="gallery-title">1. Gallery Utama</h1>

        <div class="gallery-details">
          <div class="detail-row">
              <span class="detail-label">Luas</span>
              <span class="detail-value">113,92 m2</span>
            </div>
        <div class="detail-row">
              <span class="detail-label">Kapasitas</span>
              <span class="detail-value">85 orang</span>
        </section>


        <section class="gallery-card">
        <!-- Foto Galeri -->
        <div class="gallery-image-container">
          <img src="atria1.jpg" src="atria2.jpg" alt="Atria">
           <!-- Tombol Geser Kiri & Kanan -->
           <button class="slider-btn prev-btn" onclick="slideGallery(this, -1)">&#10094;</button>
           <button class="slider-btn next-btn" onclick="slideGallery(this, 1)">&#10095;</button>

           <!-- Gambar-gambar yang bisa digeser (masukkan daftar gambar di sini) -->
        <img class="slide-img active" src="atria1.jpg" alt="Slide 1">
        <img class="slide-img" src="atria2.jpg" alt="Slide 2">
        </div>

        <!-- Banner Informasi Oranye -->
        <div class="gallery-info-banner">
          <h1 class="gallery-title">2. Atria</h1>

        <div class="gallery-details">
          <div class="detail-row">
              <span class="detail-label">Luas</span>
              <span class="detail-value">43,296 m2</span>
            </div>
        <div class="detail-row">
              <span class="detail-label">Kapasitas</span>
              <span class="detail-value">25 orang</span>
        </section>

        <section class="gallery-card">
        <!-- Foto Galeri -->
        <div class="gallery-image-container">
          <img src="caferetail" alt="Cafe & Retail">
        </div>

        <!-- Banner Informasi Oranye -->
        <div class="gallery-info-banner">
          <h1 class="gallery-title">3. Cafe & Retail</h1>

        <div class="gallery-details">
          <div class="detail-row">
              <span class="detail-label">Luas</span>
              <span class="detail-value">63,00 m2</span>
            </div>
        <div class="detail-row">
              <span class="detail-label">Kapasitas</span>
              <span class="detail-value">45 orang</span>
        </section>

        <section class="gallery-card">
        <!-- Foto Galeri -->
        <div class="gallery-image-container">
          <img src="patio.jpg" alt="Patio">
        </div>

        <!-- Banner Informasi Oranye -->
        <div class="gallery-info-banner">
          <h1 class="gallery-title">4. Patio</h1>

        <div class="gallery-details">
          <div class="detail-row">
              <span class="detail-label">Luas</span>
              <span class="detail-value">162 m2</span>
            </div>
        <div class="detail-row">
              <span class="detail-label">Kapasitas</span>
              <span class="detail-value">75 orang</span>
        </section>


        <section class="gallery-card">
        <!-- Foto Galeri -->
        <div class="gallery-image-container">
          <img src="allarea.jpg" alt="All Area">
        </div>

        <!-- Banner Informasi Oranye -->
        <div class="gallery-info-banner">
          <h1 class="gallery-title">5. All Area</h1>

        <div class="gallery-details">
          <div class="detail-row">
              <span class="detail-label">Luas</span>
              <span class="detail-value">407 m2</span>
            </div>
        <div class="detail-row">
              <span class="detail-label">Kapasitas</span>
              <span class="detail-value">100-150 orang</span>
        </section>


<?php include 'operasional.php'; ?>
<?php include 'footer.php'; ?>
        
    
   
</body>
</html>