<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['keranjang'])) {
    $_SESSION['keranjang'] = [];
}

$pesan = "";
$hasil = null;

// 1. Tambah item ke keranjang
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah_item'])) {
    $idBarang = filter_var($_POST['id_barang'] ?? null, FILTER_VALIDATE_INT);
    $jumlah = filter_var($_POST['jumlah'] ?? null, FILTER_VALIDATE_INT);

    if (!$idBarang || !$jumlah || $jumlah < 1) {
        $pesan = "Pilih barang dan masukkan jumlah minimal 1.";
    } else {
        $stmt = $koneksi->prepare("SELECT id_barang, nama_barang, harga, stok FROM barang WHERE id_barang = ?");
        $stmt->execute([$idBarang]);
        $barang = $stmt->fetch();

        if (!$barang) {
            $pesan = "Barang tidak ditemukan.";
        } elseif ($jumlah > (int)$barang['stok']) {
            $pesan = "Stok {$barang['nama_barang']} hanya tersisa {$barang['stok']}.";
        } else {
            if (isset($_SESSION['keranjang'][$idBarang])) {
                $jumlahBaru = $_SESSION['keranjang'][$idBarang]['jumlah'] + $jumlah;
                if ($jumlahBaru > (int)$barang['stok']) {
                    $pesan = "Total jumlah di keranjang melebihi stok ({$barang['stok']}).";
                } else {
                    $_SESSION['keranjang'][$idBarang]['jumlah'] = $jumlahBaru;
                    $pesan = "Jumlah barang di keranjang diperbarui.";
                }
            } else {
                $_SESSION['keranjang'][$idBarang] = [
                    'id_barang' => (int)$barang['id_barang'],
                    'nama_barang' => $barang['nama_barang'],
                    'harga' => (int)$barang['harga'],
                    'jumlah' => (int)$jumlah
                ];
                $pesan = "Barang ditambahkan ke keranjang.";
            }
        }
    }
}

// 2. Hapus item atau kosongkan keranjang
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus_item'])) {
    $idHapus = filter_var($_POST['id_hapus'] ?? null, FILTER_VALIDATE_INT);
    if ($idHapus && isset($_SESSION['keranjang'][$idHapus])) {
        unset($_SESSION['keranjang'][$idHapus]);
        $pesan = "Item dihapus dari keranjang.";
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['kosongkan_keranjang'])) {
    $_SESSION['keranjang'] = [];
    $pesan = "Keranjang dikosongkan.";
}

// 3. Proses transaksi
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['proses_transaksi'])) {
    $bayar = filter_var($_POST['bayar'] ?? null, FILTER_VALIDATE_INT);

    if (empty($_SESSION['keranjang'])) {
        $pesan = "Keranjang belanja masih kosong.";
    } elseif ($bayar === false || $bayar < 0) {
        $pesan = "Nominal uang pembayaran tidak valid.";
    } else {
        try {
            $koneksi->beginTransaction();

            $totalBelanja = 0;
            $itemDiproses = [];

            foreach ($_SESSION['keranjang'] as $item) {
                $stmt = $koneksi->prepare("SELECT * FROM barang WHERE id_barang = ? FOR UPDATE");
                $stmt->execute([$item['id_barang']]);
                $barangDb = $stmt->fetch();

                if (!$barangDb) {
                    throw new Exception("Barang '{$item['nama_barang']}' tidak ditemukan.");
                }
                if ($item['jumlah'] > (int)$barangDb['stok']) {
                    throw new Exception("Stok '{$barangDb['nama_barang']}' tidak mencukupi (sisa: {$barangDb['stok']}).");
                }

                $subtotal = (int)$barangDb['harga'] * (int)$item['jumlah'];
                $totalBelanja += $subtotal;

                $itemDiproses[] = [
                    'id_barang' => (int)$barangDb['id_barang'],
                    'nama_barang' => $barangDb['nama_barang'],
                    'harga' => (int)$barangDb['harga'],
                    'jumlah' => (int)$item['jumlah'],
                    'subtotal' => $subtotal
                ];
            }

            if ($bayar < $totalBelanja) {
                throw new Exception("Uang pembayaran kurang dari total belanja.");
            }

            $kembalian = $bayar - $totalBelanja;

            $stmtPenjualan = $koneksi->prepare(
                "INSERT INTO penjualan (total, bayar, kembalian) VALUES (?, ?, ?)"
            );
            $stmtPenjualan->execute([$totalBelanja, $bayar, $kembalian]);
            $idPenjualan = $koneksi->lastInsertId();

            $stmtDetail = $koneksi->prepare(
                "INSERT INTO detail_penjualan (id_penjualan, id_barang, jumlah, harga, subtotal) VALUES (?, ?, ?, ?, ?)"
            );
            $stmtStok = $koneksi->prepare(
                "UPDATE barang SET stok = stok - ? WHERE id_barang = ?"
            );

            foreach ($itemDiproses as $row) {
                $stmtDetail->execute([
                    $idPenjualan,
                    $row['id_barang'],
                    $row['jumlah'],
                    $row['harga'],
                    $row['subtotal']
                ]);
                $stmtStok->execute([$row['jumlah'], $row['id_barang']]);
            }

            $koneksi->commit();

            $hasil = [
                'id_penjualan' => $idPenjualan,
                'items' => $itemDiproses,
                'total' => $totalBelanja,
                'bayar' => $bayar,
                'kembalian' => $kembalian
            ];

            $_SESSION['keranjang'] = [];
            $pesan = "Transaksi #$idPenjualan berhasil disimpan.";
        } catch (Exception $e) {
            if ($koneksi->inTransaction()) {
                $koneksi->rollBack();
            }
            $pesan = $e instanceof PDOException ? "Terjadi kesalahan database." : $e->getMessage();
        }
    }
}

$barangList = $koneksi->query(
    "SELECT * FROM barang WHERE stok > 0 ORDER BY nama_barang ASC"
)->fetchAll();

$totalKeranjang = 0;
foreach ($_SESSION['keranjang'] as $k) {
    $totalKeranjang += $k['harga'] * $k['jumlah'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Transaksi Kasir Minimarket</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <div class="no-print">
        <h2>Transaksi Kasir Minimarket</h2>

        <div class="nav">
            <a class="btn btn-gray" href="index.php">Daftar Barang</a>
            <a class="btn" href="riwayat.php">Riwayat Transaksi</a>
        </div>

        <?php if ($pesan !== ''): ?>
            <div class="alert"><?= htmlspecialchars($pesan) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Pilih Barang</label>
                <select name="id_barang" required>
                    <?php foreach ($barangList as $b): ?>
                        <option value="<?= (int)$b['id_barang'] ?>">
                            <?= htmlspecialchars($b['nama_barang']) ?> - Rp <?= number_format($b['harga'], 0, ',', '.') ?> (Stok: <?= (int)$b['stok'] ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Jumlah</label>
                <input type="number" name="jumlah" min="1" value="1" required>
            </div>

            <button type="submit" name="tambah_item">+ Tambah ke Keranjang</button>
        </form>

        <hr style="margin: 24px 0;">

        <h3>Keranjang Belanja</h3>
        <?php if (empty($_SESSION['keranjang'])): ?>
            <p>Belum ada barang di keranjang.</p>
        <?php else: ?>
            <table>
                <tr>
                    <th>Barang</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                    <th>Aksi</th>
                </tr>
                <?php foreach ($_SESSION['keranjang'] as $item): ?>
                    <?php $sub = $item['harga'] * $item['jumlah']; ?>
                    <tr>
                        <td><?= htmlspecialchars($item['nama_barang']) ?></td>
                        <td>Rp <?= number_format($item['harga'], 0, ',', '.') ?></td>
                        <td><?= (int)$item['jumlah'] ?></td>
                        <td>Rp <?= number_format($sub, 0, ',', '.') ?></td>
                        <td>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="id_hapus" value="<?= (int)$item['id_barang'] ?>">
                                <button type="submit" name="hapus_item" class="btn-red btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>

            <p style="font-size: 18px; margin-top: 15px;">
                <strong>Total Belanja: Rp <?= number_format($totalKeranjang, 0, ',', '.') ?></strong>
            </p>

            <form method="POST" style="margin-bottom: 16px;">
                <button type="submit" name="kosongkan_keranjang" class="btn-gray btn-sm">Kosongkan Keranjang</button>
            </form>

            <form method="POST">
                <div class="form-group">
                    <label>Uang Pembayaran (Rp)</label>
                    <input type="number" name="bayar" min="<?= (int)$totalKeranjang ?>" required>
                </div>
                <button type="submit" name="proses_transaksi" class="btn-green">Proses Transaksi</button>
            </form>
        <?php endif; ?>
    </div>

    <?php if ($hasil): ?>
        <div class="struk-box">
            <h3>Struk Pembayaran — No. #<?= (int)$hasil['id_penjualan'] ?></h3>
            <p><strong>MINIMARKET POS</strong><br>Tanggal: <?= date('d-m-Y H:i:s') ?></p>
            <table>
                <tr>
                    <th>Barang</th>
                    <th>Qty</th>
                    <th>Harga</th>
                    <th>Subtotal</th>
                </tr>
                <?php foreach ($hasil['items'] as $it): ?>
                <tr>
                    <td><?= htmlspecialchars($it['nama_barang']) ?></td>
                    <td><?= (int)$it['jumlah'] ?></td>
                    <td>Rp <?= number_format($it['harga'], 0, ',', '.') ?></td>
                    <td>Rp <?= number_format($it['subtotal'], 0, ',', '.') ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
            <p>
                <strong>Total:</strong> Rp <?= number_format($hasil['total'], 0, ',', '.') ?><br>
                <strong>Bayar:</strong> Rp <?= number_format($hasil['bayar'], 0, ',', '.') ?><br>
                <strong>Kembalian:</strong> Rp <?= number_format($hasil['kembalian'], 0, ',', '.') ?>
            </p>
            <button class="no-print" onclick="window.print()">Cetak Struk</button>
        </div>
    <?php endif; ?>
</div>
</body>
</html>