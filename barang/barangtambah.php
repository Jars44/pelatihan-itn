<?php
require_once('../koneksidb.php');

if (isset($_POST['btnsimpan']) && $_POST['btnsimpan'] == 'btnsimpan') {
    $KodeBarang = trim($_POST['KodeBarang']);
    $Nama = trim($_POST['Nama']);
    $KodeSupplier = trim($_POST['KodeSupplier']);
    $Jenis = trim($_POST['Jenis']);
    $HargaBeli = trim($_POST['HargaBeli']);
    $HargaJual = trim($_POST['HargaJual']);
    $Stok = trim($_POST['Stok']);
    $Satuan = trim($_POST['Satuan']);
    $Petugas = 'ADMIN';

    $query_sql = "SELECT * FROM tb_barang WHERE KodeBarang='$KodeBarang'";
    $sql = mysqli_query($koneksidb, $query_sql) or die(mysqli_error($koneksidb));
    $totaldata = mysqli_num_rows($sql);

    if ($totaldata > 0) {
        echo "<script>alert('Data Barang sudah pernah ada.')</script>";
        echo "<script>window.location.href='barangtambah.php';</script>";
    } else {
        $query_sql = "INSERT INTO tb_barang (KodeBarang, Nama, KodeSupplier, Jenis, HargaBeli, HargaJual, Stok, Satuan, Petugas)
                      VALUES ('$KodeBarang', '$Nama', '$KodeSupplier', '$Jenis', '$HargaBeli', '$HargaJual', '$Stok', '$Satuan', '$Petugas')";
        $sql = mysqli_query($koneksidb, $query_sql) or die(mysqli_error($koneksidb));

        if ($sql) {
            echo "<script>alert('Berhasil simpan.')</script>";
            echo "<script>window.location.href='barang.php';</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Aplikasi PHP MySQL</title>
  <link rel="stylesheet" href="../../css/bootstrap.min.css">
  <link rel="stylesheet" href="navbar-top.css">
</head>

<body>

  <?php require_once('../menu.php'); ?>

  <div class="container">
    <h2>Tambah Data Barang</h2>
    <div class="col-lg-12">
      <form method="post" name="form1">
        <div class="card">
          <div class="card-header">Isi kan data barang</div>
          <div class="card-body">
            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label for="KodeBarang">Kode Barang :</label>
                  <input type="text" name="KodeBarang" class="form-control" required>
                </div>
                <div class="form-group">
                  <label for="Nama">Nama :</label>
                  <input type="text" name="Nama" class="form-control" required>
                </div>
                <div class="form-group">
                  <label for="HargaBeli">Harga Beli :</label>
                  <input type="text" name="HargaBeli" class="form-control" required>
                </div>
                <div class="form-group">
                  <label for="HargaJual">Harga Jual :</label>
                  <input type="text" name="HargaJual" class="form-control" required>
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label for="KodeSupplier">Kode Supplier :</label>
                  <select class="form-control" name="KodeSupplier" required>
                    <?php
                                        $query_Rg_Sp = "SELECT * FROM tb_supplier ORDER BY KodeSupplier ASC";
                                        $Rg_Sp = mysqli_query($koneksidb, $query_Rg_Sp) or die(mysqli_error($koneksidb));
                                        while ($data = mysqli_fetch_array($Rg_Sp)) {
                                            echo "<option value='" . $data['KodeSupplier'] . "'>" . $data['KodeSupplier'] . "</option>";
                                        }
                                        ?>
                  </select>
                </div>
                <div class="form-group">
                  <label for="Jenis">Jenis :</label>
                  <input type="text" name="Jenis" class="form-control" required>
                </div>
                <div class="form-group">
                  <label for="Stok">Stok :</label>
                  <input type="text" name="Stok" class="form-control" required>
                </div>
                <div class="form-group">
                  <label for="Satuan">Satuan :</label>
                  <select class="form-select" name="Satuan" required>
                    <option value="PCS">PCS</option>
                    <option value="KG">KG</option>
                    <option value="BALL">BALL</option>
                    <option value="DUS">DUS</option>
                  </select>
                </div>
              </div>
            </div>
          </div>

          <div class="card-footer">
            <button class="btn btn-success" name="btnsimpan" value="btnsimpan" type="submit">
              <i class="ace-icon fa fa-signal"></i> Simpan
            </button>
            <button class="btn btn-danger" type="reset">
              <i class="ace-icon fa fa-signal"></i> Reset
            </button>
            <a href="barang.php">
              <button class="btn btn-primary" type="button">
                <i class="ace-icon fa fa-signal"></i> Data Barang
              </button>
            </a>
          </div>
        </div>
      </form>
    </div>
  </div>

  <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
  <!-- <script src="assets/js/vendor/popper.min.js"></script> -->
  <script src="../../js/bootstrap.min.js"></script>
</body>

</html>