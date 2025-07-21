<?php
    require_once("koneksi.php");
    $query_sql = "SELECT * FROM tb_petugas.php";
    $sql = mysqli_query($koneksidb, $query_sql) or die(mysqli_error());
    $totaldata = mysqli_num_rows($sql);
    $data = mysqli_fetch_assoc($sql);
?>