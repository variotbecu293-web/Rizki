<?php
include 'koneksi.php';

if (isset($_POST['tarik'])) {

    $jumlah = (int)$_POST['jumlah'];
    $keterangan = mysqli_real_escape_string(
        $koneksi,
        $_POST['keterangan']
    );

    $masuk = mysqli_fetch_assoc(mysqli_query(
        $koneksi,
        "SELECT COALESCE(SUM(jumlah),0) AS total
         FROM transaksi WHERE jenis='masuk'"
    ))['total'];

    $keluar = mysqli_fetch_assoc(mysqli_query(
        $koneksi,
        "SELECT COALESCE(SUM(jumlah),0) AS total
         FROM transaksi WHERE jenis='keluar'"
    ))['total'];

    $saldo = $masuk - $keluar;

    if ($jumlah <= 0) {

        echo "<script>alert('Jumlah tidak valid');</script>";

    } elseif ($jumlah > $saldo) {

        echo "<script>alert('Saldo tidak mencukupi');</script>";

    } else {

        mysqli_query($koneksi, "
            INSERT INTO transaksi
            (jenis, jumlah, keterangan)
            VALUES
            ('keluar', '$jumlah', '$keterangan')
        ");

        echo "<script>
            alert('Penarikan berhasil!');
            window.location='index.php';
        </script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Penarikan Uang</title>
</head>
<body>

<h2>Penarikan Tabungan</h2>

<form method="POST">

    <label>Jumlah Penarikan</label><br>
    <input type="number" name="jumlah" min="1" required>
    <br><br>

    <label>Keterangan</label><br>
    <input type="text" name="keterangan" required>
    <br><br>

    <button type="submit" name="tarik">
        Tarik Uang
    </button>

</form>

<br>
<a href="index.php">Kembali</a>

</body>
</html>