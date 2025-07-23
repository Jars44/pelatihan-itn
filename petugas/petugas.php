<?php
require_once('../koneksidb.php');
$query_sql = "SELECT * FROM tb_petugas";
$sql = mysqli_query($koneksidb, $query_sql);
$jumlah_data = mysqli_num_rows($sql);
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
  <!-- Custom styles for this template -->
  <link href="navbar-top.css" rel="stylesheet">
</head>

<body>
  <?php require_once('../menu.php'); ?>
  <div class="container">
    <h2>Data Petugas</h2>
    <a href="petugastambah.php">
      <button class="btn btn-primary mb-3" type="button">Tambah Petugas</button>
    </a>
    <table class="table table-responsive table-striped table-bordered table-hover" id="dynamic-table">
      <thead>
        <tr>
          <th>No</th>
          <th>Kode Petugas</th>
          <th>Nama</th>
          <th>Jabatan</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php
        if ($jumlah_data > 0) {
          $no = 1;
          do {
        ?>
        <tr>
          <td><?php echo $no++; ?></td>
          <td><?php echo $data['KodePetugas']; ?></td>
          <td><?php echo $data['Nama']; ?></td>
          <td><?php echo $data['Jabatan']; ?></td>
          <td>
            <a href="petugasedit.php?id=<?php echo $data['KodePetugas']; ?>">
              <button class="btn btn-warning btn-sm">Edit</button>
            </a>
            <a href="petugashapus.php?id=<?php echo $data['KodePetugas']; ?>">
              <button class="btn btn-danger btn-sm">Hapus</button>
            </a>
          </td>
        </tr>
        <?php
          } while ($data = mysqli_fetch_assoc($sql));
        }
        ?>
      </tbody>
    </table>
  </div>
  <!-- Bootstrap core JavaScript -->
  <!-- Placed at the end of the document so the pages load faster -->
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