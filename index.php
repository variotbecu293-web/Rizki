<?php
include 'koneksi.php';

$masuk = mysqli_fetch_assoc(mysqli_query(
    $koneksi,
    "SELECT SUM(jumlah) AS total FROM transaksi WHERE jenis='masuk'"
))['total'] ?? 0;

$keluar = mysqli_fetch_assoc(mysqli_query(
    $koneksi,
    "SELECT SUM(jumlah) AS total FROM transaksi WHERE jenis='keluar'"
))['total'] ?? 0;

$saldo = $masuk - $keluar;

function rupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Aplikasi Menabung</title>
    <style>
        body {
            font-family: Arial;
            background: #eee;
            margin: 0;
        }
        .header {
            background: green;
            color: white;
            padding: 20px;
            text-align: center;
        }
        .menu {
            background: #222;
            padding: 15px;
        }
        .menu a {
            color: white;
            text-decoration: none;
            margin: 15px;
        }
        .container {
            padding: 25px;
        }
        .card {
            background: white;
            padding: 25px;
            margin: 15px 0;
            border-radius: 10px;
        }
        h2 { color: green; }
    </style>
</head>
<body>

<div class="header">
    <h1>APLIKASI MENABUNG UANG</h1>
</div>

<div class="menu">
    <a href="index.php">Dashboard</a>
    <a href="tambah.php">Tambah Tabungan</a>
    <a href="tarik.php">Penarikan</a>
    <a href="riwayat.php">Riwayat</a>
</div>

<div class="container">

    <div class="card">
        <h3>Total Saldo Tabungan</h3>
        <h2><?= rupiah($saldo); ?></h2>
    </div>

    <div class="card">
        <h3>Total Uang Masuk</h3>
        <h2><?= rupiah($masuk); ?></h2>
    </div>

    <div class="card">
        <h3>Total Uang Keluar</h3>
        <h2><?= rupiah($keluar); ?></h2>
    </div>

</div>

</body>
</html>