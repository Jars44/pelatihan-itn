<?php
require_once('../koneksidb.php');
$query_sql = "SELECT * FROM tb_barang";
$sql = mysqli_query($koneksidb, $query_sql) or die(mysqli_error($koneksidb));
$totaldata = mysqli_num_rows($sql);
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
    <h2>Data Barang</h2>
    <a href="barangtambah.php">
      <button class="btn btn-primary" type="button">
        <i class="ace-icon fa fa-signal"></i> Tambah Barang
      </button>
    </a>
    <br><br>

    <table align="table-responsive" class="table table-striped table-bordered table-hover" id="dynamic-table">
      <thead>
        <tr>
          <th>Kode</th>
          <th>Nama</th>
          <th>Supplier</th>
          <th>Satuan</th>
          <th>Harga</th>
          <th>Stok</th>
          <th>Petugas</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php
                do {
                    if ($totaldata == 0) {
                        echo "<tr><td colspan='8'>data kosong.</td></tr>";
                    } else {
                ?>
        <tr>
          <td><?php echo $data['KodeBarang']; ?></td>
          <td><?php echo $data['Nama']; ?></td>
          <td><?php echo $data['KodeSupplier']; ?></td>
          <td><?php echo $data['Satuan']; ?></td>
          <td><?php echo $data['HargaJual']; ?></td>
          <td><?php echo $data['Stok']; ?></td>
          <td><?php echo $data['Petugas']; ?></td>
          <td>
            <a href="barangedit.php?id=<?php echo $data['KodeBarang']; ?>">
              <button class="btn btn-warning">Ubah</button>
            </a>
            <a href="baranghapus.php?id=<?php echo $data['KodeBarang']; ?>">
              <button class="btn btn-danger">Hapus</button>
            </a>
          </td>
        </tr>
        <?php
                    }
                } while ($data = mysqli_fetch_assoc($sql));
                ?>
      </tbody>
    </table>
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