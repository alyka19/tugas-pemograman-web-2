<?php
require "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$id = filter_var(
    $_POST['id'] ?? null,
    FILTER_VALIDATE_INT
);

if (!$id) {
    exit("ID karyawan tidak valid.");
}

$conn->begin_transaction();

try {
    $hapusRiwayat = $conn->prepare("DELETE FROM penggajian WHERE karyawan_id = ?");
    $hapusRiwayat->bind_param("i", $id);
    $hapusRiwayat->execute();

    $hapusKaryawan = $conn->prepare("DELETE FROM karyawan WHERE id = ?");
    $hapusKaryawan->bind_param("i", $id);
    $hapusKaryawan->execute();

    $conn->commit();
} catch (Throwable $e) {
    $conn->rollback();
    throw $e;
}

header("Location: index.php?status=karyawan_dihapus");
exit;
?>