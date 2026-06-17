<?php
include 'koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Motor Vespa</title>
</head>
<body>

    <h2>Data Motor Vespa Sprint 2025</h2>

    <a href="tambah.php">Tambah Data</a>

    <br><br>

    <table border="1" cellpadding="10">
        <tr>
            <th>No</th>
            <th>Nama Motor</th>
            <th>Warna</th>
            <th>Tahun</th>
            <th>Harga</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;
        $data = mysqli_query($koneksi, "SELECT * FROM motor");

        while($d = mysqli_fetch_array($data)){
        ?>

        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo $d['nama_motor']; ?></td>
            <td><?php echo $d['warna']; ?></td>
            <td><?php echo $d['tahun']; ?></td>
            <td><?php echo $d['harga']; ?></td>
            <td>
    <a href="edit.php?id=<?php echo $d['id']; ?>">Edit</a>
    |
    <a href="hapus.php?id=<?php echo $d['id']; ?>">Hapus</a>
</td>
        </tr>

        <?php } ?>

    </table>

</body>
</html>