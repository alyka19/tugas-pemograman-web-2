<?php
require 'koneksi.php';

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id) {
    header("Location: index.php?pesan=" . urlencode("ID barang tidak valid."));
    exit;
}

$stmt = $koneksi->prepare("SELECT * FROM barang WHERE id_barang = ?");
$stmt->execute([$id]);
$barang = $stmt->fetch();

if (!$barang) {
    header("Location: index.php?pesan=" . urlencode("Barang tidak ditemukan."));
    exit;
}

$pesan = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode = trim($_POST['kode'] ?? '');
    $nama = trim($_POST['nama'] ?? '');
    $harga = filter_var($_POST['harga'] ?? null, FILTER_VALIDATE_INT);
    $stok = filter_var($_POST['stok'] ?? null, FILTER_VALIDATE_INT);

    if ($kode === '' || $nama === '' ||
        $harga === false || $harga < 0 ||
        $stok === false || $stok < 0) {
        $pesan = "Data barang tidak valid.";
    } else {
        try {
            $sql = "UPDATE barang SET kode_barang = ?, nama_barang = ?, harga = ?, stok = ? WHERE id_barang = ?";
            $stmtUpdate = $koneksi->prepare($sql);
            $stmtUpdate->execute([$kode, $nama, $harga, $stok, $id]);

            header("Location: index.php?pesan=" . urlencode("Data barang berhasil diperbarui."));
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $pesan = "Kode barang '$kode' sudah digunakan barang lain.";
            } else {
                $pesan = "Gagal memperbarui data barang.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Barang</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Edit Barang Minimarket</h2>

    <?php if ($pesan !== ''): ?>
        <div class="alert"><?= htmlspecialchars($pesan) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Kode Barang</label>
            <input type="text" name="kode" value="<?= htmlspecialchars($barang['kode_barang']) ?>" required>
        </div>

        <div class="form-group">
            <label>Nama Barang</label>
            <input type="text" name="nama" value="<?= htmlspecialchars($barang['nama_barang']) ?>" required>
        </div>

        <div class="form-group">
            <label>Harga (Rp)</label>
            <input type="number" name="harga" min="0" value="<?= (int)$barang['harga'] ?>" required>
        </div>

        <div class="form-group">
            <label>Stok</label>
            <input type="number" name="stok" min="0" value="<?= (int)$barang['stok'] ?>" required>
        </div>

        <button type="submit">Update Barang</button>
        <a class="btn btn-gray" href="index.php">Batal</a>
    </form>
</div>
</body>
</html>