<?php
require_once('../koneksidb.php'); // Sesuaikan path-nya jika perlu

$KodePetugas = $_GET['id'];
$query_sql = "DELETE FROM tb_petugas WHERE KodePetugas = '$KodePetugas'";
$sql = mysqli_query($koneksidb, $query_sql) or die(mysqli_error($koneksidb));

if ($sql) {
    echo "<script>alert('Berhasil Hapus.');</script>";
    echo "<script>window.location.href='petugas.php';</script>";
}