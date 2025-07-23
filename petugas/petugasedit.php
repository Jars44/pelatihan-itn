<?php
require_once('../koneksidb.php');

if (isset($_POST['btnsimpan']) == 'btnsimpan') {
    $KodePetugas = trim($_POST['KodePetugas']);
    $Nama = trim($_POST['Nama']);
    $Jabatan = trim($_POST['Jabatan']);

    $query_sql = "UPDATE tb_petugas SET Nama='$Nama', Jabatan='$Jabatan' 
                      WHERE KodePetugas='$KodePetugas'";
    $sql = mysqli_query($koneksidb, $query_sql) or die(mysqli_error($koneksidb));

    if ($sql) {
        echo "<script> alert('Berhasil simpan.') </script>";
        echo "<script>window.location.href='petugas.php';</script>";
    }
}

$KodePetugas = $_GET['id'];
$query_sql = "SELECT * FROM tb_petugas WHERE KodePetugas='$KodePetugas'";
$sql = mysqli_query($koneksidb, $query_sql) or die(mysqli_error($koneksidb));
$data = mysqli_fetch_assoc($sql);
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">
  <link rel="icon" href="docs/4.0/assets/img/favicons/favicon.ico">

  <title>Aplikasi PHP MySQL</title>
  <link rel="canonical" href="https://getbootstrap.com/docs/4.0/examples/navbar-static/">

  <!-- Bootstrap core CSS -->
  <link href="../../css/bootstrap.min.css" rel="stylesheet">
  <link href="navbar-top.css" rel="stylesheet">
</head>

<body>

  <?php require_once('../menu.php'); ?>

  <div class="container">
    <h2>Edit Data Petugas</h2>
    <form method="post" name="form1">
      <div class="form-group">
        <label for="KodePetugas">Kode Petugas :</label>
        <input type="text" name="KodePetugas" disabled value="<?php echo $data['KodePetugas']; ?>" class="form-control">
        <input type="hidden" name="KodePetugas" value="<?php echo $data['KodePetugas']; ?>">
      </div>
      <div class="form-group">
        <label for="Nama">Nama :</label>
        <input type="text" required name="Nama" value="<?php echo $data['Nama']; ?>" class="form-control">
      </div>
      <div class="form-group">
        <label for="Jabatan">Jabatan :</label>
        <input type="text" required name="Jabatan" value="<?php echo $data['Jabatan']; ?>" class="form-control">
      </div>
      <div class="form-check mb-12 mt-2 text-end">
        <button class="btn btn-success" name="btnsimpan" value="btnsimpan" type="submit">Simpan</button>
        <button class="btn btn-danger" type="reset">Reset</button>
        <a href="petugas.php"><button class="btn btn-primary" type="button">Data Petugas</button></a>
      </div>
    </form>
  </div>

  <!-- Bootstrap core JavaScript -->
  <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"
    integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous">
  </script>
  <!-- <script>
        window.jQuery || document.write('<script src="assets/js/vendor/jquery-slim.min.js"><\/script>')
    </script>
    <script src="assets/js/vendor/popper.min.js"></script> -->
  <script src="../../js/bootstrap.min.js"></script>

</body>

</html>