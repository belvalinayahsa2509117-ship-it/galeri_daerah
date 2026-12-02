<?php
function cari_atau_buat_seniman($db, $nama_seniman, &$error)
{
    $error = "";
    $stmt = mysqli_prepare($db, "SELECT id_seniman FROM seniman WHERE nama_seniman = ? LIMIT 1");
    if (!$stmt) {
        $error = mysqli_error($db);
        return false;
    }

    mysqli_stmt_bind_param($stmt, "s", $nama_seniman);
    if (!mysqli_stmt_execute($stmt)) {
        $error = mysqli_stmt_error($stmt);
        mysqli_stmt_close($stmt);
        return false;
    }

    $result = mysqli_stmt_get_result($stmt);
    $seniman = $result ? mysqli_fetch_assoc($result) : false;
    mysqli_stmt_close($stmt);

    if ($seniman) {
        return (int) $seniman['id_seniman'];
    }

    if (!$result) {
        $error = mysqli_error($db);
        return false;
    }

    $stmt = mysqli_prepare($db, "INSERT INTO seniman (nama_seniman) VALUES (?)");
    if (!$stmt) {
        $error = mysqli_error($db);
        return false;
    }

    mysqli_stmt_bind_param($stmt, "s", $nama_seniman);
    if (!mysqli_stmt_execute($stmt)) {
        $error = mysqli_stmt_error($stmt);
        mysqli_stmt_close($stmt);
        return false;
    }

    $id_seniman = mysqli_insert_id($db);
    mysqli_stmt_close($stmt);

    return (int) $id_seniman;
}
