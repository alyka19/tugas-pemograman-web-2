<?php
require "koneksi.php";

$result = $conn->query(
    "SELECT id, nama, jabatan, gaji_pokok, tunjangan
     FROM karyawan ORDER BY nama ASC"
);
$karyawanList = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Input Penggajian</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f8; padding: 30px; }
        .box { max-width: 500px; margin: auto; background: #fff; padding: 24px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input, select { width: 100%; padding: 8px; margin-top: 4px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 5px; }
        button, .btn-link { margin-top: 18px; padding: 10px 16px; cursor: pointer; border: none; border-radius: 5px; text-decoration: none; display: inline-block; font-size: 14px; }
        button { background: #218838; color: #fff; }
        .btn-link { background: #555; color: #fff; }
    </style>
</head>
<body>
<div class="box">
    <h2>Input Penggajian Karyawan</h2>

    <form action="proses_gaji.php" method="POST">
        <label for="pick_gaji">Pilih Karyawan</label>
        <select id="pick_gaji" name="karyawan_id" required onchange="isiGajiOtomatis()">
            <option value="" data-gaji="0" data-tunjangan="0">-- Pilih Karyawan --</option>
            <?php foreach ($karyawanList as $k): ?>
                <option value="<?= (int)$k['id'] ?>"
                        data-gaji="<?= (float)$k['gaji_pokok'] ?>"
                        data-tunjangan="<?= (float)$k['tunjangan'] ?>">
                    <?= e($k['nama']) ?> (<?= e($k['jabatan']) ?>) - <?= rupiah($k['gaji_pokok']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="gaji_pokok_tampil">Gaji Pokok (Otomatis)</label>
        <input type="text" id="gaji_pokok_tampil" value="Rp 0" readonly>

        <label for="tunjangan_tampil">Tunjangan Master (Otomatis)</label>
        <input type="text" id="tunjangan_tampil" value="Rp 0" readonly>

        <label for="tanggal">Tanggal Bayar</label>
        <input type="date" id="tanggal" name="tanggal" value="<?= date('Y-m-d') ?>" required>

        <label for="potongan">Potongan (Rp)</label>
        <input type="number" id="potongan" name="potongan" value="0" min="0" step="0.01" required>

        <button type="submit">Hitung dan Simpan Gaji</button>
        <a href="index.php" class="btn-link">Kembali</a>
    </form>
</div>

<script>
function formatRupiah(angka) {
    return "Rp " + Number(angka || 0).toLocaleString("id-ID");
}

function isiGajiOtomatis() {
    const select = document.getElementById("pick_gaji");
    const optionDipilih = select.options[select.selectedIndex];
    const gaji = Number(optionDipilih.getAttribute("data-gaji") || 0);
    const tunjangan = Number(optionDipilih.getAttribute("data-tunjangan") || 0);

    document.getElementById("gaji_pokok_tampil").value = formatRupiah(gaji);
    document.getElementById("tunjangan_tampil").value = formatRupiah(tunjangan);
}
</script>
</body>
</html>