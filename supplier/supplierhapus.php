<?php
  require_once('../koneksidb.php');

  $koneksidb = $_GET['koneksidb'];
  $KodePetugas = $_GET['id'];
  $query_sql = "DELETE FROM tb_supplier where KodeSupplier=$KodeSupplier";
  $sql = mysqli_query($koneksidb, $query_sql) or die(mysqli_error($koneksidb));
  if ($sql) {
    echo "<script>alert('Data berhasil dihapus'); window.location.href='petugas.php';</script>";
  }
?>