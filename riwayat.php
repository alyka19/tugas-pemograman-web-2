<?php
require 'koneksi.php';

$penjualanList = $koneksi->query(
    "SELECT * FROM penjualan ORDER BY id_penjualan DESC"
)->fetchAll();

$detailId = filter_var($_GET['detail'] ?? null, FILTER_VALIDATE_INT);
$detailTransaksi = null;
$detailItems = [];

if ($detailId) {
    $stmtHeader = $koneksi->prepare("SELECT * FROM penjualan WHERE id_penjualan = ?");
    $stmtHeader->execute([$detailId]);
    $detailTransaksi = $stmtHeader->fetch();

    if ($detailTransaksi) {
        $stmtDetail = $koneksi->prepare(
            "SELECT dp.*, b.kode_barang, b.nama_barang 
             FROM detail_penjualan dp
             JOIN barang b ON dp.id_barang = b.id_barang
             WHERE dp.id_penjualan = ?"
        );
        $stmtDetail->execute([$detailId]);
        $detailItems = $stmtDetail->fetchAll();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Transaksi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <div class="no-print">
        <h2>Riwayat Transaksi Penjualan</h2>

        <div class="nav">
            <a class="btn btn-gray" href="index.php">Daftar Barang</a>
            <a class="btn btn-green" href="transaksi.php">Transaksi Baru</a>
        </div>

        <table>
            <tr>
                <th>No. Nota</th>
                <th>Tanggal</th>
                <th>Total</th>
                <th>Bayar</th>
                <th>Kembalian</th>
                <th>Aksi</th>
            </tr>
            <?php if (empty($penjualanList)): ?>
                <tr>
                    <td colspan="6" style="text-align:center;">Belum ada transaksi tersimpan.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($penjualanList as $p): ?>
                <tr>
                    <td>#<?= (int)$p['id_penjualan'] ?></td>
                    <td><?= htmlspecialchars($p['tanggal']) ?></td>
                    <td>Rp <?= number_format($p['total'], 0, ',', '.') ?></td>
                    <td>Rp <?= number_format($p['bayar'], 0, ',', '.') ?></td>
                    <td>Rp <?= number_format($p['kembalian'], 0, ',', '.') ?></td>
                    <td>
                        <a class="btn btn-sm" href="riwayat.php?detail=<?= (int)$p['id_penjualan'] ?>">Lihat Struk</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </table>
    </div>

    <?php if ($detailTransaksi): ?>
        <div class="struk-box">
            <h3>Detail Struk — No. #<?= (int)$detailTransaksi['id_penjualan'] ?></h3>
            <p><strong>MINIMARKET POS</strong><br>Tanggal: <?= htmlspecialchars($detailTransaksi['tanggal']) ?></p>
            <table>
                <tr>
                    <th>Kode</th>
                    <th>Barang</th>
                    <th>Qty</th>
                    <th>Harga</th>
                    <th>Subtotal</th>
                </tr>
                <?php foreach ($detailItems as $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item['kode_barang']) ?></td>
                    <td><?= htmlspecialchars($item['nama_barang']) ?></td>
                    <td><?= (int)$item['jumlah'] ?></td>
                    <td>Rp <?= number_format($item['harga'], 0, ',', '.') ?></td>
                    <td>Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
            <p>
                <strong>Total:</strong> Rp <?= number_format($detailTransaksi['total'], 0, ',', '.') ?><br>
                <strong>Bayar:</strong> Rp <?= number_format($detailTransaksi['bayar'], 0, ',', '.') ?><br>
                <strong>Kembalian:</strong> Rp <?= number_format($detailTransaksi['kembalian'], 0, ',', '.') ?>
            </p>
            <button class="no-print" onclick="window.print()">Cetak Ulang Struk</button>
        </div>
    <?php endif; ?>
</div>
</body>
</html>