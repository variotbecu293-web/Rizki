<?php
include 'koneksi.php';

if (isset($_POST['simpan'])) {

    $jumlah = (int)$_POST['jumlah'];
    $keterangan = mysqli_real_escape_string(
        $koneksi,
        $_POST['keterangan']
    );

    if ($jumlah > 0) {

        $query = mysqli_query($koneksi, "
            INSERT INTO transaksi
            (jenis, jumlah, keterangan)
            VALUES
            ('masuk', '$jumlah', '$keterangan')
        ");

        if ($query) {
            echo "<script>
                alert('Tabungan berhasil ditambahkan!');
                window.location='index.php';
            </script>";
        }

    } else {
        echo "<script>alert('Jumlah harus lebih dari 0');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Tabungan</title>
</head>
<body>

<h2>Tambah Tabungan</h2>

<form method="POST">

    <label>Jumlah Tabungan</label><br>
    <input type="number" name="jumlah" min="1" required>
    <br><br>

    <label>Keterangan</label><br>
    <input type="text" name="keterangan" required>
    <br><br>

    <button type="submit" name="simpan">
        Simpan Tabungan
    </button>

</form>

<br>
<a href="index.php">Kembali</a>

</body>
</html>