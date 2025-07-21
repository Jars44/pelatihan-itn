<?php
    $server = "localhost";
    $database = "db_aplikasi_persedian";
    $username = "root";
    $password = "";
    $connection = mysqli_connect($server, $username, $password, $database);
    if($connection) {
        echo "Koneksi Berhasil";
    } else {
        echo "Koneksi Gagal: " . mysqli_connect_error();
    }
?>