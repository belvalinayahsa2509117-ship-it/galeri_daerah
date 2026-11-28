<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
 
if (!isset($_SESSION['email_user'])) {
    header("Location: login orasis.php?pesan=harus_login");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Ambil Data dari Form
    $nama_pemesan        = htmlspecialchars($_POST['nama']);
    $email_konfirmasi    = htmlspecialchars($_POST['email']);
    $nomer_hp            = htmlspecialchars($_POST['hp']);
    $tanggal_kunjungan   = $_POST['tanggal'];
    $sesi_kunjungan      = $_POST['sesi'];
    $kategori_pengunjung = $_POST['kategori'];
    $jumlah_tiket        = (int)$_POST['jumlah'];
    $metode_pembayaran   = $_POST['metode'];

    // Tambahkan ini di bawah baris 20 pada proses-pembayaran.php
$akun_user = $_SESSION['email_user'];
    // 2. Hitung Harga Tiket x Jumlah
    $harga_satuan = ($kategori_pengunjung === 'umum') ? 88000 : 50000;
    $label_kategori = ($kategori_pengunjung === 'umum') ? "Pengunjung Umum" : "Pelajar / Mahasiswa";
    $total = $harga_satuan * $jumlah_tiket;

    // 3. Hitung Fasilitas Tambahan x Jumlah
    $fasilitas_tambahan = [];
    if (isset($_POST['fasilitas']) && is_array($_POST['fasilitas'])) {
        foreach ($_POST['fasilitas'] as $item) {
            if ($item === 'tour') {
                $total += 15000;
                $fasilitas_tambahan[] = "Pemandu Tur (+Rp15.000/pemesan)";
            }
            if ($item === 'postcard') {
                $total += (10000 * $jumlah_tiket);
                $fasilitas_tambahan[] = "Postcard Merchandise (+Rp10.000/orang)";
            }
        }
    }

    $fasilitas_str = !empty($fasilitas_tambahan) ? implode(', ', $fasilitas_tambahan) : 'Tidak ada';

    // 4. Format Pesan WhatsApp Otomatis
    $teks_wa = "Halo Orasis Art Space, saya ingin konfirmasi reservasi pameran:%0A%0A"
             . "*RINCIAN PEMESANAN*%0A"
             . "• *Nama:* " . urlencode($nama_pemesan) . "%0A"
             . "• *Email:* " . urlencode($email_konfirmasi) . "%0A"
             . "• *No. HP/WA:* " . urlencode($nomer_hp) . "%0A"
             . "• *Tanggal:* " . urlencode($tanggal_kunjungan) . "%0A"
             . "• *Sesi:* " . urlencode($sesi_kunjungan) . "%0A"
             . "• *Kategori:* " . urlencode($label_kategori) . "%0A"
             . "• *Jumlah Tiket:* " . $jumlah_tiket . " Orang%0A"
             . "• *Fasilitas:* " . urlencode($fasilitas_str) . "%0A"
             . "• *Metode Bayar:* " . strtoupper($metode_pembayaran) . "%0A"
             . "• *TOTAL TAGIHAN:* Rp" . number_format($total, 0, ',', '.') . "%0A%0A"
             . "Mohon dikonfirmasi pesanan saya. Terima kasih!";

} else {
    header("Location: form-reservasi.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Reservasi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'header.php'; ?>

<main class="main-container">
    <div class="forms-wrapper">
        <section class="form-card">
            <h2 class="form-title">Konfirmasi Reservasi</h2>
            <p class="event-subtitle">Terima kasih, <strong><?php echo $nama_pemesan; ?></strong>. Silakan periksa rincian pesanan Anda di bawah ini.</p>
            <hr><br>
            
            <p><strong>Rincian Pesanan:</strong></p>
            <ul>
                <li><strong>Nama Pemesan:</strong> <?php echo $nama_pemesan; ?></li>
                <li><strong>Tanggal Kunjungan:</strong> <?php echo $tanggal_kunjungan; ?></li>
                <li><strong>Sesi:</strong> <?php echo $sesi_kunjungan; ?></li>
                <li><strong>Kategori:</strong> <?php echo $label_kategori; ?></li>
                <li><strong>Jumlah Tiket:</strong> <?php echo $jumlah_tiket; ?> Orang</li>
                <li><strong>Fasilitas:</strong> <?php echo $fasilitas_str; ?></li>
            </ul>

            <div class="total-box">
                Total Tagihan: <span>Rp<?php echo number_format($total, 0, ',', '.'); ?></span>
            </div>

            <!-- Instruksi Pembayaran Dinamis -->
            <div class="pay-box">
                <?php if ($metode_pembayaran === 'qris'): ?>
                    <h3>Instruksi QRIS</h3>
                    <p>Silakan scan Kode QRIS sebesar <strong>Rp<?php echo number_format($total, 0, ',', '.'); ?></strong>:</p>
                    <img src="Logo-orasis-hitam (1).png" alt="QRIS Code" class="qris-img">
                
                <?php elseif ($metode_pembayaran === 'transfer'): ?>
                    <h3>Instruksi Transfer Bank</h3>
                    <p>Silakan transfer ke rekening berikut:</p>
                    <p><strong>Bank BCA:</strong> 123-456-7890<br>a.n. Orasis Art Space</p>
                
                <?php elseif ($metode_pembayaran === 'ots'): ?>
                    <h3>Pembayaran On-The-Spot (OTS)</h3>
                    <p>Silakan tunjukkan bukti konfirmasi WhatsApp ke kasir saat Anda tiba di lokasi galeri.</p>
                <?php endif; ?>
            </div>

            <!-- Tombol Kirim Rincian ke WhatsApp -->
            <a href="https://wa.me/6285134729536?text=<?php echo $teks_wa; ?>" target="_blank" class="btn-wa">
                Kirim Rincian Pesanan ke WhatsApp Admin
            </a>

            <!-- Tombol Kembali / Edit (Tanggal Tetap Terbawa) -->
            <div style="margin-top: 15px; text-align: center;">
                <a href="form-reservasi.php?tanggal=<?php echo urlencode($tanggal_kunjungan); ?>" style="color: #666; text-decoration: none; font-size: 14px;">
                   ← Ubah Data Pesanan
                </a>
            </div>

        </section>
    </div>
</main>

<?php include 'operasional.php'; ?>
<?php include 'footer.php'; ?>

</body>
</html>