<?php
require 'koneksi.php';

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
            $sql = "INSERT INTO barang (kode_barang, nama_barang, harga, stok) VALUES (?, ?, ?, ?)";
            $stmt = $koneksi->prepare($sql);
            $stmt->execute([$kode, $nama, $harga, $stok]);
            $pesan = "Barang berhasil disimpan.";
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $pesan = "Kode barang '$kode' sudah terdaftar. Gunakan kode lain.";
            } else {
                $pesan = "Gagal menyimpan data barang.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Barang Minimarket</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Tambah Barang Minimarket</h2>

    <?php if ($pesan !== ''): ?>
        <div class="alert"><?= htmlspecialchars($pesan) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Kode Barang</label>
            <input type="text" name="kode" placeholder="Contoh: BRG006" required>
        </div>

        <div class="form-group">
            <label>Nama Barang</label>
            <input type="text" name="nama" placeholder="Contoh: Kopi Kapal Api" required>
        </div>

        <div class="form-group">
            <label>Harga (Rp)</label>
            <input type="number" name="harga" min="0" required>
        </div>

        <div class="form-group">
            <label>Stok</label>
            <input type="number" name="stok" min="0" required>
        </div>

        <button type="submit" class="btn-green">Simpan Barang</button>
        <a class="btn btn-gray" href="index.php">Kembali</a>
    </form>
</div>
</body>
</html>