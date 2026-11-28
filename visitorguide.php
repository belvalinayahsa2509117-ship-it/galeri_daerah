<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visitor Guide - Orasis Art Spaces</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="faq.css">
</head>
<body>
    

<?php include 'header.php'; ?>


<div class="guide-container">
    <h1 class="guide-title">Visitor Guide at Orasis Art Space</h1>
    <p class="guide-date">Diterbitkan sejak 10 September 2023</p>

    <h2 class="guide-subtitle">Ketentuan Reservasi Kunjungan</h2>
    <ol class="guide-list">
        <li>
            Reservasi kunjungan dapat dilakukan melalui website resmi Orasis Art Space. Pengunjung disarankan untuk melakukan reservasi kunjungan maksimal 1X24 jam sebelum kunjungan dilangsungkan sesuai dengan tanggal dan sesi yang telah tersedia di laman tersebut, Klik <a href="reservasi.php" class="link-pink">di sini</a> untuk reservasi sekarang.
        </li>
        <li>
            Pengunjung tidak diperkenankan untuk mengalihkan tiket reservasi yang telah dibeli; tiket tidak dapat ditukarkan, dijadwalkan ulang, diperjualbelikan, serta ditukarkan dengan uang.
        </li>
        <li>
            Setelah reservasi, artinya pengunjung telah menyetujui durasi kunjungan yang bersifat terbatas sesuai dengan yang tertera saat melakukan reservasi.
        </li>
        <li>
            Pengajuan refund hanya dapat diajukan oleh pihak Orasis Art Space.
        </li>
        <li>
            Kebijakan reservasi terkait pencantuman data pribadi yang diberikan saat melakukan reservasi melalui website resmi Orasis Art Space dapat digunakan untuk kepentingan administrasi dan pemasaran Orasis Art Space.
        </li>
        <li>
            Setiap pengunjung yang telah melakukan reservasi kunjungan Orasis Art Space dianggap telah mengetahui dan menyetujui seluruh ketentuan yang berlaku dan telah diatur dalam halaman ini.
        </li>
    </ol>

    <h2 class="guide-subtitle">Ketentuan Dokumentasi</h2>
    <ol class="guide-list">
        <li>
            Pengunjung diperbolehkan mendokumentasikan kunjungannya dalam bentuk foto dan video hanya menggunakan kamera dari ponsel pintar (smartphone) saja.
        </li>
        <li>
            Pengunjung tidak diperkenankan menggunakan kamera digital (DSLR, Mirrorless, kamera saku digital); kamera analog, polaroid dan instax; tripod; serta tongkat swafoto (tongsis) di dalam Orasis Art Space. Apabila terlanjur membawa benda tersebut, mohon disimpan di dalam tas dan/atau dititipkan ke area penitipan barang.
        </li>
        <li>
            Pengunjung tidak diperkenankan melakukan foto menggunakan fitur cahaya kilat (flash) di dalam area galeri, dan/atau di area sekitar yang mengganggu kenyamanan pengunjung lain.
        </li>
        <li>
            Kebijakan dokumentasi terkait kebutuhan liputan atau pembuatan konten publikasi masa dengan menggunakan kamera profesional, perlu mengajukan izin kepada pihak Orasis Art Space sebelum kunjungan dilakukan. Pengajuan izin dapat dilakukan melalui kontak Instagram atau Nomor <a href="https://wa.me/6285134729536" target="_blank" class="link-pink">Whatsapp</a> yang sudah terlampir.
        </li>
    </ol>
</div>

<?php include 'operasional.php'; ?>
<?php include 'footer.php'; ?>
</body>
</html>