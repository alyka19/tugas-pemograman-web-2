<?php
require "koneksi.php";

$data = $conn->query(
    "SELECT * FROM karyawan ORDER BY id DESC"
);

$riwayat = $conn->query(
    "SELECT p.*, k.nama, k.jabatan
     FROM penggajian p
     JOIN karyawan k ON p.karyawan_id = k.id
     ORDER BY p.id DESC"
);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistem Penggajian Karyawan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f6fb;
            margin: 0;
        }
        header {
            background: #174ea6;
            color: white;
            padding: 22px;
            text-align: center;
        }
        .container {
            max-width: 1100px;
            margin: 30px auto;
            padding: 0 16px;
        }
        .card {
            background: white;
            padding: 22px;
            border-radius: 10px;
            margin-bottom: 24px;
            box-shadow: 0 2px 8px #ddd;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }
        th {
            background: #174ea6;
            color: white;
        }
        input, select {
            padding: 10px;
            margin: 6px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button, .btn {
            background: #174ea6;
            color: white;
            padding: 10px 14px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
        }
        .danger { background: #c62828; }
        .success { background: #218838; }
        .info { background: #0277bd; }
        .table-wrap { overflow-x: auto; }
        .alert {
            padding: 14px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-weight: bold;
        }
        .alert-error {
            background: #ffebee;
            color: #c62828;
            border: 1px solid #ef9a9a;
        }
        .alert-success {
            background: #e8f5e9;
            color: #2e7d32;
            border: 1px solid #a5d6a7;
        }
        .form-group {
            margin-bottom: 10px;
        }
        .preset-btn {
            background: #e8f0fe;
            color: #174ea6;
            border: 1px solid #174ea6;
            padding: 7px 10px;
            font-size: 12px;
            margin: 2px;
        }
        .preset-btn:hover {
            background: #174ea6;
            color: white;
        }
        .preview-box {
            background: #f4f7fc;
            padding: 10px 14px;
            border-radius: 6px;
            margin: 8px 6px;
            font-size: 14px;
        }
    </style>
</head>
<body>

<header>
    <h1>Sistem Informasi Penggajian Karyawan</h1>
    <p>Aplikasi PHP dan MySQL</p>
</header>

<div class="container">

    <?php if (isset($_GET['status'])): ?>
        <?php if ($_GET['status'] === 'sudah_gajian'): ?>
            <div class="alert alert-error">
                Gagal memproses: Karyawan tersebut sudah menerima gaji pada bulan dan tahun yang dipilih! (Maksimal 1x dalam sebulan).
            </div>
        <?php elseif ($_GET['status'] === 'sukses'): ?>
            <div class="alert alert-success">
                Penggajian berhasil disimpan! Silakan cetak slip gaji pada tabel Riwayat Penggajian di bawah.
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <div class="card">
        <h2>Tambah Karyawan</h2>
        <form action="tambah_karyawan.php" method="POST">
            <div class="form-group">
                <input type="text" name="nama" placeholder="Nama Karyawan" required>
                <input type="text" name="jabatan" placeholder="Jabatan" required>
            </div>

            <div class="form-group">
                <input type="number" id="gaji_pokok" name="gaji_pokok" placeholder="Gaji Pokok" min="0" step="0.01" required>
                <button type="button" class="preset-btn" onclick="setNominal('gaji_pokok', 3500000)">Rp 3.500.000</button>
                <button type="button" class="preset-btn" onclick="setNominal('gaji_pokok', 4500000)">Rp 4.500.000</button>
                <button type="button" class="preset-btn" onclick="setNominal('gaji_pokok', 7000000)">Rp 7.000.000</button>
            </div>

            <div class="form-group">
                <input type="number" id="tunjangan" name="tunjangan" placeholder="Tunjangan" min="0" step="0.01" required>
                <button type="button" class="preset-btn" onclick="setNominal('tunjangan', 0)">Rp 0</button>
                <button type="button" class="preset-btn" onclick="setNominal('tunjangan', 300000)">Rp 300.000</button>
                <button type="button" class="preset-btn" onclick="setNominal('tunjangan', 500000)">Rp 500.000</button>
                <button type="button" class="preset-btn" onclick="setNominal('tunjangan', 1500000)">Rp 1.500.000</button>
            </div>

            <button type="submit">Simpan</button>
        </form>
    </div>

    <div class="card">
        <h2>Data Karyawan</h2>
        <div class="table-wrap">
            <table>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Jabatan</th>
                    <th>Gaji Pokok</th>
                    <th>Tunjangan</th>
                    <th>Aksi</th>
                </tr>
                <?php $no = 1; ?>
                <?php while ($row = $data->fetch_assoc()): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= e($row['nama']) ?></td>
                    <td><?= e($row['jabatan']) ?></td>
                    <td><?= rupiah($row['gaji_pokok']) ?></td>
                    <td><?= rupiah($row['tunjangan']) ?></td>
                    <td>
                        <form action="hapus_karyawan.php" method="POST" onsubmit="return confirm('Hapus karyawan?')">
                            <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                            <button class="danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>

    <div class="card">
        <h2>Proses Penggajian</h2>
        <form action="proses_gaji.php" method="POST">
            <div class="form-group">
                <label for="pilih_karyawan_gaji">Pilih Karyawan</label>
                <select id="pilih_karyawan_gaji" name="karyawan_id" required onchange="updateInfoKaryawan()">
                    <option value="" data-gaji="0" data-tunjangan="0">-- Pilih Karyawan --</option>
                    <?php
                    $list = $conn->query("SELECT id, nama, jabatan, gaji_pokok, tunjangan FROM karyawan ORDER BY nama");
                    while ($k = $list->fetch_assoc()):
                    ?>
                    <option value="<?= (int)$k['id'] ?>"
                            data-gaji="<?= (float)$k['gaji_pokok'] ?>"
                            data-tunjangan="<?= (float)$k['tunjangan'] ?>">
                        <?= e($k['nama']) ?> (<?= e($k['jabatan']) ?>)
                    </option>
                    <?php endwhile; ?>
                </select>

                <label for="tanggal_gaji">Tanggal</label>
                <input type="date" id="tanggal_gaji" name="tanggal" value="<?= date('Y-m-d') ?>" required>
            </div>

            <div class="preview-box" id="info_gaji_karyawan">
                Gaji Pokok: <strong>Rp 0</strong> | Tunjangan: <strong>Rp 0</strong>
            </div>

            <div class="form-group">
                <label for="potongan">Potongan (Rp)</label>
                <input type="number" id="potongan" name="potongan" value="0" min="0" step="0.01" required>
                <button type="button" class="preset-btn" onclick="setNominal('potongan', 0)">Rp 0</button>
                <button type="button" class="preset-btn" onclick="setNominal('potongan', 50000)">Rp 50.000</button>
                <button type="button" class="preset-btn" onclick="setNominal('potongan', 100000)">Rp 100.000</button>
                <button type="button" class="preset-btn" onclick="setNominal('potongan', 250000)">Rp 250.000</button>
                <button type="button" class="preset-btn" onclick="setNominal('potongan', 500000)">Rp 500.000</button>
            </div>

            <button class="success" type="submit">Hitung dan Simpan Gaji</button>
        </form>
    </div>

    <div class="card">
        <h2>Riwayat Penggajian</h2>
        <div class="table-wrap">
            <table>
                <tr>
                    <th>Tanggal</th>
                    <th>Karyawan</th>
                    <th>Jabatan</th>
                    <th>Gaji Pokok</th>
                    <th>Tunjangan</th>
                    <th>Potongan</th>
                    <th>Gaji Bersih</th>
                    <th>Slip Gaji</th>
                </tr>
                <?php while ($g = $riwayat->fetch_assoc()): ?>
                <tr>
                    <td><?= e($g['tanggal']) ?></td>
                    <td><?= e($g['nama']) ?></td>
                    <td><?= e($g['jabatan']) ?></td>
                    <td><?= rupiah($g['gaji_pokok']) ?></td>
                    <td><?= rupiah($g['tunjangan']) ?></td>
                    <td><?= rupiah($g['potongan']) ?></td>
                    <td><strong><?= rupiah($g['gaji_bersih']) ?></strong></td>
                    <td>
                        <a href="slip_gaji.php?id=<?= (int)$g['id'] ?>" target="_blank" class="btn info">
                            Cetak Slip
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>

</div>

<script>
function setNominal(inputId, nilai) {
    document.getElementById(inputId).value = nilai;
}

function formatRupiah(angka) {
    return "Rp " + Number(angka || 0).toLocaleString("id-ID");
}

function updateInfoKaryawan() {
    const select = document.getElementById("pilih_karyawan_gaji");
    const opt = select.options[select.selectedIndex];
    const gaji = Number(opt.getAttribute("data-gaji") || 0);
    const tunjangan = Number(opt.getAttribute("data-tunjangan") || 0);

    document.getElementById("info_gaji_karyawan").innerHTML =
        `Gaji Pokok: <strong>${formatRupiah(gaji)}</strong> | Tunjangan: <strong>${formatRupiah(tunjangan)}</strong>`;
}
</script>

</body>
</html>