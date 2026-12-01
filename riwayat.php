<?php
include 'koneksi.php';

$query = mysqli_query($koneksi, "
    SELECT * FROM transaksi
    ORDER BY tanggal DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Riwayat Tabungan</title>

    <style>
        body {
            font-family: Arial;
            padding: 20px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th, td {
            border: 1px solid black;
            padding: 10px;
            text-align: center;
        }

        th {
            background: green;
            color: white;
        }
    </style>
</head>

<body>

<h2>Riwayat Transaksi Tabungan</h2>

<table>

<tr>
    <th>No</th>
    <th>Tanggal</th>
    <th>Jenis Transaksi</th>
    <th>Jumlah</th>
    <th>Keterangan</th>
</tr>

<?php
$no = 1;

while ($data = mysqli_fetch_assoc($query)) {
?>

<tr>

    <td><?= $no++; ?></td>

    <td><?= htmlspecialchars($data['tanggal']); ?></td>

    <td>
        <?php
        if ($data['jenis'] == 'masuk') {
            echo "Menabung";
        } else {
            echo "Penarikan";
        }
        ?>
    </td>

    <td>
        Rp <?= number_format($data['jumlah'], 0, ',', '.'); ?>
    </td>

    <td>
        <?= htmlspecialchars($data['keterangan']); ?>
    </td>

</tr>

<?php } ?>

</table>

<br>

<a href="index.php">Kembali ke Dashboard</a>

<br><br>

<button onclick="window.print()">Cetak Laporan</button>

</body>
</html>