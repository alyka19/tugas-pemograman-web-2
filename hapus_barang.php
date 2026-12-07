<?php
require 'koneksi.php';

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id) {
    header("Location: index.php?pesan=" . urlencode("ID barang tidak valid."));
    exit;
}

try {
    $stmt = $koneksi->prepare("DELETE FROM barang WHERE id_barang = ?");
    $stmt->execute([$id]);
    header("Location: index.php?pesan=" . urlencode("Barang berhasil dihapus."));
} catch (PDOException $e) {
    // Gagal karena foreign key constraint jika barang sudah masuk riwayat detail_penjualan
    header("Location: index.php?pesan=" . urlencode("Barang tidak dapat dihapus karena sudah tercatat dalam transaksi."));
}
exit;