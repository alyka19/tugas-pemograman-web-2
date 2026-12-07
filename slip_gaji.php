<?php
require "koneksi.php";

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);

if (!$id) {
    exit("ID slip gaji tidak valid.");
}

$stmt = $conn->prepare(
    "SELECT p.*, k.nama, k.jabatan 
     FROM penggajian p 
     JOIN karyawan k ON p.karyawan_id = k.id 
     WHERE p.id = ?"
);
$stmt->bind_param("i", $id);
$stmt->execute();
$slip = $stmt->get_result()->fetch_assoc();

if (!$slip) {
    exit("Data slip gaji tidak ditemukan.");
}

$periode = date('F Y', strtotime($slip['tanggal']));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Slip Gaji - <?= e($slip['nama']) ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f6fb;
            margin: 0;
            padding: 30px 15px;
            color: #222;
        }
        .slip-box {
            max-width: 650px;
            margin: 0 auto;
            background: #fff;
            padding: 35px;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }
        .kop {
            text-align: center;
            border-bottom: 2px solid #174ea6;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .kop h2 {
            margin: 0 0 5px;
            color: #174ea6;
            letter-spacing: 1px;
        }
        .kop p {
            margin: 0;
            font-size: 13px;
            color: #555;
        }
        .info-table {
            width: 100%;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .info-table td {
            padding: 5px 0;
        }
        .rincian-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }
        .rincian-table th, .rincian-table td {
            padding: 12px;
            border: 1px solid #ddd;
        }
        .rincian-table th {
            background: #f4f7fc;
            text-align: left;
        }
        .text-right {
            text-align: right;
        }
        .total-row {
            background: #e8f0fe;
            font-weight: bold;
            font-size: 16px;
            color: #174ea6;
        }
        .ttd-area {
            display: flex;
            justify-content: space-between;
            margin-top: 40px;
            text-align: center;
            font-size: 14px;
        }
        .ttd-box {
            width: 200px;
        }
        .ttd-space {
            height: 65px;
        }
        .actions {
            max-width: 650px;
            margin: 0 auto 15px;
            display: flex;
            gap: 10px;
        }
        .btn {
            padding: 10px 18px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            text-decoration: none;
            color: white;
        }
        .btn-print { background: #174ea6; }
        .btn-back { background: #555; }

        /* Pengaturan khusus saat dicetak / Print */
        @media print {
            body {
                background: white;
                padding: 0;
            }
            .actions {
                display: none;
            }
            .slip-box {
                box-shadow: none;
                border: none;
                max-width: 100%;
                padding: 0;
            }
        }
    </style>
</head>
<body>

<div class="actions">
    <button onclick="window.print()" class="btn btn-print">🖨️ Cetak / Print Slip Gaji</button>
    <a href="index.php" class="btn btn-back">Kembali</a>
</div>

<div class="slip-box">
    <div class="kop">
        <h2>SLIP GAJI KARYAWAN</h2>
        <p>Sistem Informasi Penggajian Perusahaan</p>
    </div>

    <table class="info-table">
        <tr>
            <td width="140"><strong>No. Slip</strong></td>
            <td>: SLIP-<?= str_pad((string)$slip['id'], 4, '0', STR_PAD_LEFT) ?></td>
            <td width="130"><strong>Tanggal Bayar</strong></td>
            <td>: <?= e($slip['tanggal']) ?></td>
        </tr>
        <tr>
            <td><strong>Nama Karyawan</strong></td>
            <td>: <?= e($slip['nama']) ?></td>
            <td><strong>Periode</strong></td>
            <td>: <?= e($periode) ?></td>
        </tr>
        <tr>
            <td><strong>Jabatan</strong></td>
            <td>: <?= e($slip['jabatan']) ?></td>
            <td></td>
            <td></td>
        </tr>
    </table>

    <table class="rincian-table">
        <tr>
            <th>Keterangan</th>
            <th class="text-right">Jumlah</th>
        </tr>
        <tr>
            <td>Gaji Pokok</td>
            <td class="text-right"><?= rupiah($slip['gaji_pokok']) ?></td>
        </tr>
        <tr>
            <td>Tunjangan</td>
            <td class="text-right"><?= rupiah($slip['tunjangan']) ?></td>
        </tr>
        <tr>
            <td>Potongan</td>
            <td class="text-right">- <?= rupiah($slip['potongan']) ?></td>
        </tr>
        <tr class="total-row">
            <td>TOTAL GAJI BERSIH</td>
            <td class="text-right"><?= rupiah($slip['gaji_bersih']) ?></td>
        </tr>
    </table>

    <div class="ttd-area">
        <div class="ttd-box">
            <p>Penerima,</p>
            <div class="ttd-space"></div>
            <p><strong>( <?= e($slip['nama']) ?> )</strong></p>
        </div>
        <div class="ttd-box">
            <p>Bagian Keuangan / HRD,</p>
            <div class="ttd-space"></div>
            <p><strong>( ____________________ )</strong></p>
        </div>
    </div>
</div>

</body>
</html>