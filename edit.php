<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include "service/database.php";
include_once "service/seniman.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login orasis.php");
    exit();
}

$id_koleksi = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id_koleksi < 1) {
    header("Location: katalog.php");
    exit();
}

$result = mysqli_query(
    $db,
    "SELECT tabel_koleksi.*, seniman.nama_seniman
     FROM tabel_koleksi
     JOIN seniman ON tabel_koleksi.id_seniman_fk = seniman.id_seniman
     WHERE tabel_koleksi.id_koleksi = $id_koleksi"
);
if (!$result) {
    die("Gagal memuat data koleksi: " . htmlspecialchars(mysqli_error($db), ENT_QUOTES, 'UTF-8'));
}

$data = mysqli_fetch_assoc($result);
if (!$data) {
    header("Location: katalog.php");
    exit();
}

$kategori = mysqli_query($db, "SELECT id_kategori, nama_kategori FROM kategori ORDER BY nama_kategori");
$seniman = mysqli_query($db, "SELECT id_seniman, nama_seniman FROM seniman ORDER BY nama_seniman");
if (!$kategori || !$seniman) {
    die("Gagal memuat pilihan kategori atau seniman: " . htmlspecialchars(mysqli_error($db), ENT_QUOTES, 'UTF-8'));
}

$fields = array(
    'nomor_inventaris',
    'judul_koleksi',
    'tahun_perolehan',
    'lokasi_pameran',
    'id_kategori_fk',
    'nama_seniman',
    'deskripsi_tambahan'
);
$form = $data;
$pesan = "";

if (isset($_POST['update'])) {
    foreach ($fields as $field) {
        $form[$field] = isset($_POST[$field]) ? trim($_POST[$field]) : '';
    }

    $tahun_perolehan = filter_var($form['tahun_perolehan'], FILTER_VALIDATE_INT);
    $id_kategori_fk = filter_var($form['id_kategori_fk'], FILTER_VALIDATE_INT);

    if ($form['nomor_inventaris'] === '' || $form['judul_koleksi'] === '' ||
        $form['lokasi_pameran'] === '' || $tahun_perolehan === false ||
        $id_kategori_fk === false || $form['nama_seniman'] === '') {
        $pesan = "Mohon isi semua data wajib dengan benar.";
    } else {
        if (!mysqli_begin_transaction($db)) {
            $pesan = "Gagal memulai perubahan: " . mysqli_error($db);
        } else {
            $error_seniman = "";
            $id_seniman_fk = cari_atau_buat_seniman($db, $form['nama_seniman'], $error_seniman);

            if ($id_seniman_fk === false) {
                mysqli_rollback($db);
                $pesan = "Gagal menyimpan nama seniman: " . $error_seniman;
            } else {
                $stmt = mysqli_prepare(
                    $db,
                    "UPDATE tabel_koleksi SET
                        nomor_inventaris = ?,
                        judul_koleksi = ?,
                        tahun_perolehan = ?,
                        lokasi_pameran = ?,
                        id_kategori_fk = ?,
                        id_seniman_fk = ?,
                        deskripsi_tambahan = ?
                     WHERE id_koleksi = ?"
                );

                if (!$stmt) {
                    mysqli_rollback($db);
                    $pesan = "Gagal menyiapkan perubahan: " . mysqli_error($db);
                } else {
                    mysqli_stmt_bind_param(
                        $stmt,
                        "ssisiisi",
                        $form['nomor_inventaris'],
                        $form['judul_koleksi'],
                        $tahun_perolehan,
                        $form['lokasi_pameran'],
                        $id_kategori_fk,
                        $id_seniman_fk,
                        $form['deskripsi_tambahan'],
                        $id_koleksi
                    );

                    if (mysqli_stmt_execute($stmt) && mysqli_commit($db)) {
                        mysqli_stmt_close($stmt);
                        header("Location: katalog.php");
                        exit();
                    }

                    $pesan = "Gagal mengubah data: " . mysqli_stmt_error($stmt);
                    mysqli_stmt_close($stmt);
                    mysqli_rollback($db);
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Koleksi - Orasis Art Space</title>
    <link rel="stylesheet" href="glam_katalog.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include "header.php"; ?>

    <div class="glam-container glam-form-box">
        <a href="katalog.php" class="glam-back">&larr; Kembali ke Katalog Koleksi</a>
        <h2 class="glam-title">Edit Koleksi</h2>

        <?php if ($pesan !== ""): ?>
            <div class="glam-alert"><?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>

        <form method="POST" action="edit.php?id=<?= $id_koleksi; ?>">
            <div class="glam-field">
                <label for="nomor_inventaris">Nomor Inventaris</label>
                <input type="text" id="nomor_inventaris" name="nomor_inventaris"
                       value="<?= htmlspecialchars($form['nomor_inventaris'], ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>

            <div class="glam-field">
                <label for="judul_koleksi">Judul Koleksi</label>
                <input type="text" id="judul_koleksi" name="judul_koleksi"
                       value="<?= htmlspecialchars($form['judul_koleksi'], ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>

            <div class="glam-field">
                <label for="tahun_perolehan">Tahun Perolehan</label>
                <input type="number" id="tahun_perolehan" name="tahun_perolehan"
                       value="<?= htmlspecialchars((string) $form['tahun_perolehan'], ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>

            <div class="glam-field">
                <label for="lokasi_pameran">Lokasi Pameran</label>
                <input type="text" id="lokasi_pameran" name="lokasi_pameran"
                       value="<?= htmlspecialchars($form['lokasi_pameran'], ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>

            <div class="glam-field">
                <label for="id_kategori_fk">Kategori</label>
                <select id="id_kategori_fk" name="id_kategori_fk" required>
                    <option value="">-- Pilih Kategori --</option>
                    <?php while ($row = mysqli_fetch_assoc($kategori)): ?>
                        <option value="<?= (int) $row['id_kategori']; ?>"
                            <?= (string) $form['id_kategori_fk'] === (string) $row['id_kategori'] ? 'selected' : ''; ?>>
                            <?= htmlspecialchars($row['nama_kategori'], ENT_QUOTES, 'UTF-8'); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="glam-field">
                <label for="nama_seniman">Seniman</label>
                <input type="text" id="nama_seniman" name="nama_seniman" list="daftar_seniman"
                       value="<?= htmlspecialchars($form['nama_seniman'], ENT_QUOTES, 'UTF-8'); ?>"
                       placeholder="Pilih atau ketik nama seniman" autocomplete="off" required>
                <datalist id="daftar_seniman">
                    <?php while ($row = mysqli_fetch_assoc($seniman)): ?>
                        <option value="<?= htmlspecialchars($row['nama_seniman'], ENT_QUOTES, 'UTF-8'); ?>"></option>
                    <?php endwhile; ?>
                </datalist>
            </div>

            <div class="glam-field">
                <label for="deskripsi_tambahan">Deskripsi Tambahan</label>
                <textarea id="deskripsi_tambahan" name="deskripsi_tambahan" rows="4"
                          style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px; font-family: inherit;"><?= htmlspecialchars($form['deskripsi_tambahan'], ENT_QUOTES, 'UTF-8'); ?></textarea>
            </div>

            <button type="submit" name="update" class="glam-btn-simpan">Simpan Perubahan</button>
        </form>
    </div>

    <?php include "operasional.php"; ?>
    <?php include "footer.php"; ?>
</body>
</html>
