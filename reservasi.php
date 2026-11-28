<?php if (isset($_SESSION['email_user'])): ?>
    <!-- JIKA SUDAH LOGIN: Langsung masuk ke form reservasi -->
    <a href="form-reservasi.php?tanggal=2026-10-07" class="btn-reservasi">
        RESERVASI <i class="fa-solid fa-arrow-right"></i>
    </a>
else
    <!-- JIKA BELUM LOGIN: Muncul peringatan & pindah ke login -->
    <a href="login orasis.php?pesan=harus_login" onclick="alert('Silakan login terlebih dahulu!');" class="btn-reservasi">
        RESERVASI <i class="fa-solid fa-arrow-right"></i>
    </a>
<?php endif; ?>



<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservasi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    
    <?php include 'header.php'; ?>

    <!-- WAPPER UTAMA HANYA DIBUKA 1 KALI UNTUK KARTU -->
    <div class="card-container">
        
        <!-- Card 1 -->
        <div class="card">
            <h2>Memory of Peru – 07 October 2026</h2>
            <p class="description">
                Where Traces Linger, curated by Yoppy Pieter, brings together works by Gabriel Barreto Bentín, Martín Chambi, César Meza, Walter O.
            </p>
            <div class="card-footer">
                <div class="date-info">
                    <i class="fa-regular fa-calendar"></i>
                    <span>7 October 2026</span>
                </div>
                <a href="form-reservasi.php?tanggal=2026-10-07" class="btn-reservasi">
                    RESERVASI <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="card">
            <h2>Memory of Peru – 08 October 2026</h2>
            <p class="description">
                Where Traces Linger, curated by Yoppy Pieter, brings together works by Gabriel Barreto Bentín, Martín Chambi, César Meza, Walter O.
            </p>
            <div class="card-footer">
                <div class="date-info">
                    <i class="fa-regular fa-calendar"></i>
                    <span>8 October 2026</span>
                </div>
                <a href="form-reservasi.php?tanggal=2026-10-08" class="btn-reservasi">
                    RESERVASI <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="card">
            <h2>Memory of Peru – 09 October 2026</h2>
            <p class="description">
                Where Traces Linger, curated by Yoppy Pieter, brings together works by Gabriel Barreto Bentín, Martín Chambi, César Meza, Walter O.
            </p>
            <div class="card-footer">
                <div class="date-info">
                    <i class="fa-regular fa-calendar"></i>
                    <span>9 October 2026</span>
                </div>
                <a href="form-reservasi.php?tanggal=2026-10-09" class="btn-reservasi">
                    RESERVASI <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </div>

    </div> 

    <!-- BAGIAN PETA -->
    <div class="map-section">
        <h2>LOKASI ORASIS SPACE</h2>
        <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d31660.555524015326!2d112.641597!3d-7.2897284!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7fded323d044d%3A0xf26d8e65cda50b7!2sOrasis%20Art%20Space!5e0!3m2!1sen!2sid!4v1789690176760!5m2!1sen!2sid" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
    </div>

    <?php include 'operasional.php'; ?>
    <?php include 'footer.php'; ?>

</body>
</html>