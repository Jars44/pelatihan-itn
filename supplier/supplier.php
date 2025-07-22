<?php
    $koneksidb = require_once('../koneksidb.php');
    $query_sql = "SELECT * FROM tb_supplier";
    $sql = mysqli_query($koneksidb, $query_sql) or die(mysqli_error($koneksidb));
    $totaldata = mysqli_num_rows($sql);
    $data = mysqli_fetch_assoc($sql);
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aplikasi Persedian</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
</head>

<body>
    <?php require_once('../menu.php')?>
    <br>
    <div class="container">
        <h2>Data Supplier</h2>
        <a href="suppliertambah.php">
            <button type="button" class="btn btn-primary" id="dynamic-table">Tambah Supplier
                <i class="ace-icon fa fa-signal"></i>
            </button></a>
        <br>

        <table align="table-responsive" class="table table-stipped table-bordered table-hover">
            <thead>
                <th>Ubah / Hapus</th>
                <th>Kode</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Telp</th>
            </thead>  
            <tbody>
                <?php do {
                        if($totaldata== 0) {
                            echo 'data kosong.';
                        } else{ ?>
                <tr>
                    <td>
                        <a href="supplieredit.php?id=<?php echo $data['KodeSupplier']; ?>">
                            <button class="btn=warning">Ubah</button>
                        </a>
                        <a href="supplierhapus.php?id=<?php echo $data['KodeSupplier']; ?>">
                            <button class="btn=danger">Hapus</button>
                        </a>
                    </td>
                    <td><?php echo $data['KodeSupplier']; ?></td>
                    <td><?php echo $data['Nama']; ?></td>
                    <td><?php echo $data['Alamat']; ?></td>
                    <td><?php echo $data['Telp']; ?></td>
                </tr>
                <?php }
                    } while($data = mysqli_fetch_assoc($sql));
                    ?>
            </tbody>
        </table>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous">
    </script>
</body>

</html>