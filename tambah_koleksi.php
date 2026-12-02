<?php
session_start(); 
include "service/database.php";
include_once "service/seniman.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login orasis.php");
    exit();
}

$pesan = "";
$nama_seniman = "";

if (isset($_POST['simpan'])) {
    $nomor_inventaris   = mysqli_real_escape_string($db, $_POST['nomor_inventaris']);
    $judul_koleksi      = mysqli_real_escape_string($db, $_POST['judul_koleksi']);
    $tahun_perolehan    = (int) $_POST['tahun_perolehan'];
    $lokasi_pameran     = mysqli_real_escape_string($db, $_POST['lokasi_pameran']);
    $id_kategori_fk     = (int) $_POST['id_kategori_fk'];
    $nama_seniman       = isset($_POST['nama_seniman']) ? trim($_POST['nama_seniman']) : '';
    $deskripsi_tambahan = mysqli_real_escape_string($db, $_POST['deskripsi_tambahan']);

    // Cek apakah nomor inventaris sudah terdaftar
    $cek_inv = mysqli_query($db, "SELECT nomor_inventaris FROM tabel_koleksi WHERE nomor_inventaris = '$nomor_inventaris'");

    if (mysqli_num_rows($cek_inv) > 0) {
        $pesan = "Nomor inventaris <b>$nomor_inventaris</b> sudah terdaftar! Silakan gunakan nomor urut yang lain.";
    } elseif ($nama_seniman === '') {
        $pesan = "Silakan pilih atau masukkan nama seniman.";
    } else {
        if (!mysqli_begin_transaction($db)) {
            $pesan = "Gagal memulai penyimpanan data: " . mysqli_error($db);
        } else {
            $error_seniman = "";
            $id_seniman_fk = cari_atau_buat_seniman($db, $nama_seniman, $error_seniman);

            if ($id_seniman_fk === false) {
                mysqli_rollback($db);
                $pesan = "Gagal menyimpan nama seniman: " . $error_seniman;
            } else {
                $sql = "INSERT INTO tabel_koleksi
                        (nomor_inventaris, judul_koleksi, tahun_perolehan, lokasi_pameran, id_kategori_fk, id_seniman_fk, deskripsi_tambahan)
                        VALUES
                        ('$nomor_inventaris', '$judul_koleksi', '$tahun_perolehan', '$lokasi_pameran', '$id_kategori_fk', '$id_seniman_fk', '$deskripsi_tambahan')";

                if (mysqli_query($db, $sql) && mysqli_commit($db)) {
                    header("Location: katalog.php");
                    exit();
                }

                $pesan = "Gagal menyimpan data koleksi: " . mysqli_error($db);
                mysqli_rollback($db);
            }
        }
    }
}

$q_sen = mysqli_query($db, "SELECT id_seniman, nama_seniman FROM seniman ORDER BY nama_seniman");
if (!$q_sen) {
    die("Gagal memuat daftar seniman: " . htmlspecialchars(mysqli_error($db), ENT_QUOTES, 'UTF-8'));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Input Koleksi - Orasis Art Space</title>
    <link rel="stylesheet" href="glam_katalog.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <?php include 'header.php'; ?>

    <div class="glam-container glam-form-box">
        <a href="katalog.php" class="glam-back">&larr; Kembali ke Katalog Koleksi</a>
        <h2 class="glam-title">Form Input Koleksi </h2>
        
        <?php if ($pesan != "") : ?>
            <div class="glam-alert"><?= $pesan; ?></div>
        <?php endif; ?>

        <form action="tambah_koleksi.php" method="POST">
            <div class="glam-field">
                <label>Kategori</label>
                <select name="id_kategori_fk" id="pilih_kategori" required>
                    <option value="">-- Pilih Kategori --</option>
                    <?php
                    $q_kat = mysqli_query($db, "SELECT * FROM kategori");
                    while ($kat = mysqli_fetch_assoc($q_kat)) {
                        echo "                        <option value='{$kat['id_kategori']}'>{$kat['nama_kategori']}</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="glam-field">
                <label>Nomor Inventaris</label>
                <input type="text" name="nomor_inventaris" id="nomor_inventaris" placeholder="EXH-2026-001 / DOC-2026-001 / CAT-2026-001" required>
                <small style="color: #666; font-size: 12px; display: block; margin-top: 4px;">
                    Format: <b>EXH</b> (Pameran), <b>DOC</b> (Dokumentasi), atau <b>CAT</b> (Katalog).
                </small>
            </div>

            <div class="glam-field">
                <label>Judul Koleksi</label>
                <input type="text" name="judul_koleksi" placeholder="Masukkan judul karya" required>
            </div>

            <div class="glam-field">
                <label>Tahun Perolehan</label>
                <input type="number" name="tahun_perolehan" value="2026" required>
            </div>

            <div class="glam-field">
                <label>Lokasi Pameran</label>
                <input type="text" name="lokasi_pameran" value="Orasis Art Space" required>
            </div>

            <div class="glam-field">
                <label>Seniman</label>
                <input type="text" name="nama_seniman" list="daftar_seniman"
                       value="<?= htmlspecialchars($nama_seniman, ENT_QUOTES, 'UTF-8'); ?>"
                       placeholder="Pilih atau ketik nama seniman" autocomplete="off" required>
                <datalist id="daftar_seniman">
                    <?php while ($sen = mysqli_fetch_assoc($q_sen)): ?>
                        <option value="<?= htmlspecialchars($sen['nama_seniman'], ENT_QUOTES, 'UTF-8'); ?>"></option>
                    <?php endwhile; ?>
                </datalist>
            </div>

            <div class="glam-field">
                <label>Deskripsi Tambahan</label>
                <textarea name="deskripsi_tambahan" rows="4" placeholder="Masukkan keterangan karya, media, atau catatan kuratorial (opsional)" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px; font-family: inherit;"></textarea>
            </div>

            <button type="submit" name="simpan" class="glam-btn-simpan">Simpan Koleksi</button>
        </form>
    </div>

    <?php include 'operasional.php'; ?>
    <?php include 'footer.php'; ?>

    <script>
    document.getElementById('pilih_kategori').addEventListener('change', function() {
        const teksKategori = this.options[this.selectedIndex].text.toLowerCase();
        const inputInv = document.getElementById('nomor_inventaris');
        const tahun = new Date().getFullYear();

        if (teksKategori.includes('pameran')) {
            inputInv.value = `EXH-${tahun}-`;
        } else if (teksKategori.includes('dokumentasi')) {
            inputInv.value = `DOC-${tahun}-`;
        } else if (teksKategori.includes('katalog')) {
            inputInv.value = `CAT-${tahun}-`;
        }
    });
    </script>

</body>
</html>