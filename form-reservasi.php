<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Tangkap tanggal jika dikirim dari URL, jika tidak ada gunakan default
$tanggal_dipilih = isset($_GET['tanggal']) ? $_GET['tanggal'] : '2026-10-15';

if (!isset($_SESSION['email_user'])) {
    // Jika belum login, paksa pindah ke halaman login
    header("Location: login orasis.php?pesan=harus_login");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Reservasi Pameran - Orasis Art Space</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'header.php'; ?>

<main class="main-container">
    <div class="forms-wrapper">
        <section class="form-card">
            <h2 class="form-title">Reservasi Pameran</h2>
            <p class="event-subtitle">Memory of Peru – Where Traces Linger</p>

            <form action="proses-pembayaran.php" method="POST" class="form-body">
                
                <!-- 1. Nama Pemesan -->
                <div class="form-group">
                    <label for="nama">Nama Lengkap Pemesan <span class="required">*</span></label>
                    <input type="text" id="nama" name="nama" class="form-control" placeholder="Masukkan nama Anda" required>
                </div>

                <!-- 2. Email -->
                <div class="form-group">
                    <label for="email">Email Konfirmasi E-Tiket <span class="required">*</span></label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="contoh@gmail.com" required>
                </div>

                <!-- 3. Nomor WhatsApp -->
                <div class="form-group">
                    <label for="hp">Nomor WhatsApp / HP <span class="required">*</span></label>
                    <input type="tel" id="hp" name="hp" class="form-control" placeholder="081234567890" required>
                </div>

                <!-- 4. Tanggal Kunjungan -->
                <div class="form-group">
                    <label for="tanggal">Tanggal Kunjungan <span class="required">*</span></label>
                    <input type="date" id="tanggal" name="tanggal" class="form-control" value="<?php echo htmlspecialchars($tanggal_dipilih); ?>" readonly required>
                </div>

                <!-- 5. Sesi Jam Kunjungan -->
                <div class="form-group">
                    <label for="sesi">Sesi Jam Kunjungan <span class="required">*</span></label>
                    <select id="sesi" name="sesi" class="form-control" required>
                        <option value="">-- Pilih Sesi --</option>
                        <option value="Sesi 1 (11.00 - 13.00 WIB)">Sesi 1 (11.00 - 13.00 WIB)</option>
                        <option value="Sesi 2 (13.30 - 15.30 WIB)">Sesi 2 (13.30 - 15.30 WIB)</option>
                        <option value="Sesi 3 (16.00 - 18.00 WIB)">Sesi 3 (16.00 - 18.00 WIB)</option>
                    </select>
                </div>

                <!-- 6. Kategori Tiket -->
                <div class="form-group">
                    <label class="group-title">Kategori Pengunjung <span class="required">*</span></label>
                    <div class="options-list">
                        <label class="option-item">
                            <input type="radio" name="kategori" value="umum" required>
                            <span>Pengunjung Umum (Rp88.000)</span>
                        </label>
                        <label class="option-item">
                            <input type="radio" name="kategori" value="pelajar" required>
                            <span>Pelajar / Mahasiswa (Rp50.000)</span>
                        </label>
                    </div>
                </div>

                <!-- 7. Jumlah Tiket -->
                <div class="form-group">
                    <label for="jumlah">Jumlah Tiket <span class="required">*</span></label>
                    <input type="number" id="jumlah" name="jumlah" class="form-control" min="1" value="1" required>
                </div>

                <!-- 8. Fasilitas Tambahan -->
                <div class="form-group">
                    <label class="group-title">Fasilitas Tambahan (Opsional):</label>
                    <div class="options-list">
                        <label class="option-item">
                            <input type="checkbox" name="fasilitas[]" value="tour">
                            <span>Pemandu Tur / Guided Tour (+Rp15.000)</span>
                        </label>
                        <label class="option-item">
                            <input type="checkbox" name="fasilitas[]" value="postcard">
                            <span>Postcard Merchandise (+Rp10.000)</span>
                        </label>
                    </div>
                </div>

                <!-- 9. Metode Pembayaran -->
                <div class="form-group">
                    <label class="group-title">Metode Pembayaran <span class="required">*</span></label>
                    <div class="options-list">
                        <label class="option-item">
                            <input type="radio" name="metode" value="qris" required>
                            <span>QRIS / E-Wallet (GoPay, OVO, ShopeePay)</span>
                        </label>
                        <label class="option-item">
                            <input type="radio" name="metode" value="transfer" required>
                            <span>Transfer Bank (BCA / Mandiri / BNI)</span>
                        </label>
                        <label class="option-item">
                            <input type="radio" name="metode" value="ots" required>
                            <span>Bayar di Lokasi Galeri (OTS)</span>
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn-submit">Lanjut ke Pembayaran</button>
            </form>
        </section>
    </div>
</main>

<?php include 'operasional.php'; ?>
<?php include 'footer.php'; ?>

</body>
</html>