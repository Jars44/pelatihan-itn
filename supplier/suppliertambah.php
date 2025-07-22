<?php
    require_once('../koneksidb.php');

    if(isset($_POST['btnsimpan']) == 'btnsimpan') {
        $KodeSupplier = trim($_POST['KodeSupplier']);
        $Nama = trim($_POST['Nama']);
        $Alamat = trim($_POST['Alamat']);
        $Telp = trim($_POST['Telp']);

        $query_sql = "INSERT INTO tb_supplier (KodeSupplier, Nama, Alamat, Telp) VALUES ('$KodeSupplier', '$Nama', '$Alamat', '$Telp')";
        $sql = mysqli_query($koneksidb, $query_sql) or die(mysqli_error($koneksidb));
        if ($sql) {
            echo "<script>alert('Data berhasil disimpan'); window.location.href='petugas.php';</script>";
        }
    }
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aplikasi Persedian</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
  </head>
  <body>
    <?php require_once('../menu.php')?>
    <br>
    <div class="container">
        <h2>Tambah Data Supplier</h2>
        <form method="post" name="form1">
            <div class="form-group">
                <div class="form=group">
                    <label for="KodeSupplier">Kode Supplier: </label>
                    <input type="text" required name="KodeSupplier" class="form-control">
                </div>
                <div class="form=group">
                    <label for="Nama">Nama: </label>
                    <input type="text" required name="Nama" class="form-control">
                </div>
                <div class="form=group">
                    <label for="Alamat">Alamat: </label>
                    <input type="text" required name="Alamat" class="form-control">
                </div>
                <div class="form=group">
                    <label for="Telp">Telp: </label>
                    <input type="text" required name="Telp" class="form-control">
                </div>

                <div class="form-check mb-12">
                    <button class="btn btn-success" name="btnsimpan" value="btnsimpan" type="submit">Simpan
                        <i class="ace-icon fa fa-signal"></i>
                    </button>
                    <button class="btn btn-danger" type="Reset">Reset
                        <i class="ace-icon fa fa-signal"></i>
                    </button>
                    <a href="supplier.php"><button class="btn btn-primary" type="button">Data Supplier
                        <i class="ace-icon fa fa-signal"></i>
                    </button></a>
                </div>
            </div>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
  </body>
</html>