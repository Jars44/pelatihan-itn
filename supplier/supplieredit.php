<?php
require_once('../koneksidb.php');

// Proses simpan jika form dikirim
if (isset($_POST['btnsimpan']) == 'btnsimpan') {
    $KodeSupplier = trim($_POST['KodeSupplier']);
    $Nama = trim($_POST['Nama']);
    $Alamat = trim($_POST['Alamat']);
    $Telp = trim($_POST['Telp']);

    $query_sql = "UPDATE tb_supplier 
                  SET Nama='$Nama', Alamat='$Alamat', Telp='$Telp' 
                  WHERE KodeSupplier='$KodeSupplier'";
    $sql = mysqli_query($koneksidb, $query_sql) or die(mysqli_error($koneksidb));

    if ($sql) {
        echo "<script>alert('Berhasil simpan.');</script>";
        echo "<script>window.location.href='supplier.php';</script>";
    }
}

// Ambil data supplier berdasarkan KodeSupplier (GET)
$KodeSupplier = $_GET['id'];
$query_sql = "SELECT * FROM tb_supplier WHERE KodeSupplier='$KodeSupplier'";
$sql = mysqli_query($koneksidb, $query_sql) or die(mysqli_error($koneksidb));
$data = mysqli_fetch_assoc($sql);
?>

<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Edit Supplier</title>
  <link href="../../css/bootstrap.min.css" rel="stylesheet">
  <link href="navbar-top.css" rel="stylesheet">
</head>

<body>

  <?php require_once('../menu.php'); ?>

  <div class="container">
    <h2>Edit Data Supplier</h2>
    <form method="post" name="form1">
      <input type="hidden" name="KodeSupplier" value="<?php echo $data['KodeSupplier']; ?>">
      <div class="form-group">
        <label for="KodeSupplier">Kode Supplier :</label>
        <input type="text" name="KodeSupplier" class="form-control" value="<?php echo $data['KodeSupplier']; ?>"
          disabled>
      </div>
      <div class="form-group">
        <label for="Nama">Nama :</label>
        <input type="text" name="Nama" class="form-control" value="<?php echo $data['Nama']; ?>" required>
      </div>
      <div class="form-group">
        <label for="Alamat">Alamat :</label>
        <input type="text" name="Alamat" class="form-control" value="<?php echo $data['Alamat']; ?>" required>
      </div>
      <div class="form-group">
        <label for="Telp">Telp :</label>
        <input type="text" name="Telp" class="form-control" value="<?php echo $data['Telp']; ?>" required>
      </div>
      <div class="form-check mb-12 mt-3 text-end">
        <button class="btn btn-success" name="btnsimpan" value="btnsimpan" type="submit">
          <i class="ace-icon fa fa-signal"></i> Simpan
        </button>
        <button class="btn btn-danger" type="reset">
          <i class="ace-icon fa fa-signal"></i> Reset
        </button>
        <a href="supplier.php">
          <button class="btn btn-primary" type="button">
            <i class="ace-icon fa fa-signal"></i> Data Supplier
          </button>
        </a>
      </div>
    </form>
  </div>

  <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
  <script src="../js/bootstrap.min.js"></script>
</body>

</html>