<?php
require_once('../koneksidb.php'); // Sesuaikan path-nya jika perlu

$KodeBarang = $_GET['id'];
$query_sql = "DELETE FROM tb_barang WHERE KodeBarang = '$KodeBarang'";
$sql = mysqli_query($koneksidb, $query_sql) or die(mysqli_error($koneksidb));

if ($sql) {
    echo "<script>alert('Berhasil Hapus.');</script>";
    echo "<script>window.location.href='barang.php';</script>";
}