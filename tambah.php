<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data Motor</title>
</head>
<body>

<h2>Tambah Data Motor Vespa</h2>

<form method="POST">

    Nama Motor <br>
    <input type="text" name="nama_motor"><br><br>

    Warna <br>
    <input type="text" name="warna"><br><br>

    Tahun <br>
    <input type="text" name="tahun"><br><br>

    Harga <br>
    <input type="text" name="harga"><br><br>

    <input type="submit" name="simpan" value="Simpan">

</form>

</body>
</html>

<?php
include 'koneksi.php';

if(isset($_POST['simpan'])){

    $nama_motor = $_POST['nama_motor'];
    $warna = $_POST['warna'];
    $tahun = $_POST['tahun'];
    $harga = $_POST['harga'];

    mysqli_query($koneksi, "INSERT INTO motor VALUES(
        '',
        '$nama_motor',
        '$warna',
        '$tahun',
        '$harga'
    )");

    echo "<script>
            alert('Data berhasil disimpan');
            window.location='index.php';
          </script>";
}
?>