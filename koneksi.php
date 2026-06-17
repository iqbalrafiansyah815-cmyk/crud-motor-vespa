<?php
$koneksi = mysqli_connect("localhost", "root", "", "db_vespa");

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>