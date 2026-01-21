<?php
include 'koneksi.php';

$nama    = $_POST['nama'];
$email   = $_POST['email'];
$laporan = $_POST['laporan'];

$query = "INSERT INTO pengaduan (nama, email, laporan)
          VALUES ('$nama', '$email', '$laporan')";

mysqli_query($koneksi, $query);

header("Location: index.php");
?>
