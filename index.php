<?php
require 'koneksi.php';

$cari = trim($_GET['cari'] ?? '');
$pesan = $_GET['pesan'] ?? '';

if ($cari !== '') {
    $stmt = $koneksi->prepare(
        "SELECT * FROM barang 
         WHERE kode_barang LIKE ? OR nama_barang LIKE ? 
         ORDER BY id_barang DESC"
    );
    $keyword = "%$cari%";
    $stmt->execute([$keyword, $keyword]);
    $barang = $stmt->fetchAll();
} else {
    $query = $koneksi->query("SELECT * FROM barang ORDER BY id_barang DESC");
    $barang = $query->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kasir Minimarket</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Sistem Kasir Minimarket</h2>

    <div class="nav">
        <a class="btn" href="tambah_barang.php">+ Tambah Barang</a>
        <a class="btn btn-green" href="transaksi.php">Transaksi Kasir</a>
        <a class="btn btn-gray" href="riwayat.php">Riwayat Transaksi</a>
    </div>

    <?php if ($pesan !== ''): ?>
        <div class="alert"><?= htmlspecialchars($pesan) ?></div>
    <?php endif; ?>

    <form method="GET" style="margin-bottom: 15px; display: flex; gap: 8px; flex-wrap: wrap;">
        <input type="text" name="cari" placeholder="Cari kode atau nama barang..." value="<?= htmlspecialchars($cari) ?>">
        <button type="submit">Cari</button>
        <?php if ($cari !== ''): ?>
            <a class="btn btn-gray" href="index.php">Reset</a>
        <?php endif; ?>
    </form>

    <table>
        <tr>
            <th>Kode</th>
            <th>Nama Barang</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
        <?php if (empty($barang)): ?>
            <tr>
                <td colspan="5" style="text-align:center;">Data barang tidak ditemukan.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($barang as $b): ?>
            <tr>
                <td><?= htmlspecialchars($b['kode_barang']) ?></td>
                <td><?= htmlspecialchars($b['nama_barang']) ?></td>
                <td>Rp <?= number_format($b['harga'], 0, ',', '.') ?></td>
                <td><?= (int)$b['stok'] ?></td>
                <td>
                    <a class="btn btn-sm" href="edit_barang.php?id=<?= (int)$b['id_barang'] ?>">Edit</a>
                    <a class="btn btn-red btn-sm"
                       href="hapus_barang.php?id=<?= (int)$b['id_barang'] ?>"
                       onclick="return confirm('Yakin ingin menghapus barang ini?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </table>
</div>
</body>
</html>