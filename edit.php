<?php
include 'koneksi.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);
$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM motor WHERE id='$id'");
$d = mysqli_fetch_array($data);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data</title>
</head>
<body>

<h2>Edit Data Motor</h2>

<form method="POST">

    Nama Motor <br>
    <input type="text" name="nama_motor" value="<?php echo $d['nama_motor']; ?>"><br><br>

    Warna <br>
    <input type="text" name="warna" value="<?php echo $d['warna']; ?>"><br><br>

    Tahun <br>
    <input type="text" name="tahun" value="<?php echo $d['tahun']; ?>"><br><br>

    Harga <br>
    <input type="text" name="harga" value="<?php echo $d['harga']; ?>"><br><br>

    <input type="submit" name="update" value="Update">

</form>

</body>
</html>

<?php

if(isset($_POST['update'])){

    mysqli_query($koneksi, "UPDATE motor SET
        nama_motor='$_POST[nama_motor]',
        warna='$_POST[warna]',
        tahun='$_POST[tahun]',
        harga='$_POST[harga]'
        WHERE id='$id'
    ");

    echo "<script>
            alert('Data berhasil diupdate');
            window.location='index.php';
          </script>";
}
?>