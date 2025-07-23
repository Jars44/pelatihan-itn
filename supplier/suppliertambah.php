<?php
require_once('../koneksidb.php');

if (isset($_POST['btnsimpan'])) {
    $KodeSupplier = trim($_POST['KodeSupplier']);
    $Nama = trim($_POST['Nama']);
    $Alamat = trim($_POST['Alamat']);
    $Telp = trim($_POST['Telp']);

    // Ganti ke tabel yang sesuai: tb_supplier
    $query_sql = "INSERT INTO tb_supplier (KodeSupplier, Nama, Alamat, Telp)
                  VALUES ('$KodeSupplier', '$Nama', '$Alamat', '$Telp')";
    $sql = mysqli_query($koneksidb, $query_sql) or die(mysqli_error($koneksidb));

    if ($sql) {
        echo "<script>alert('Berhasil simpan.');</script>";
        echo "<script>window.location.href='supplier.php';</script>";
    }
}
?>

<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">
  <link rel="icon" href="docs/4.0/assets/img/favicons/favicon.ico">

  <title>Tambah Supplier</title>

  <link rel="canonical" href="https://getbootstrap.com/docs/4.0/examples/navbar-static/">

  <!-- Bootstrap core CSS -->
  <link href="../../css/bootstrap.min.css" rel="stylesheet">

  <!-- Custom styles for this template -->
  <link href="navbar-top.css" rel="stylesheet">
</head>

<body>

  <?php require_once('../menu.php'); ?>

  <div class="container mt-4">
    <h2>Tambah Data Supplier</h2>
    <form method="post" name="form1">
      <div class="form-group">
        <label for="KodeSupplier">Kode Supplier :</label>
        <input type="text" required name="KodeSupplier" class="form-control">
      </div>
      <div class="form-group">
        <label for="Nama">Nama :</label>
        <input type="text" required name="Nama" class="form-control">
      </div>
      <div class="form-group">
        <label for="Alamat">Alamat :</label>
        <input type="text" required name="Alamat" class="form-control">
      </div>
      <div class="form-group">
        <label for="Telp">Telp :</label>
        <input type="number" required name="Telp" class="form-control">
      </div>
      <div class="form-check mb-3 mt-3 text-end">
        <button class="btn btn-success" name="btnsimpan" value="btnsimpan" type="submit">
          <i class="ace-icon fa fa-save"></i> Simpan
        </button>
        <button class="btn btn-danger" type="reset">
          <i class="ace-icon fa fa-refresh"></i> Reset
        </button>
        <a href="supplier.php" class="btn btn-primary">
          <i class="ace-icon fa fa-database"></i> Data Supplier
        </a>
      </div>
    </form>
  </div>

  <!-- Bootstrap core JavaScript -->
  <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"
    integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous">
  </script>
  <script src="../js/bootstrap.min.js"></script>
</body>

</html>