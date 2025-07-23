<?php
require_once('../koneksidb.php');

// Proses update jika form dikirim
if (isset($_POST['btnsimpan']) && $_POST['btnsimpan'] == 'btnsimpan') {
    $KodeBarang = trim($_POST['KodeBarang']);
    $Nama = trim($_POST['Nama']);
    $KodeSupplier = trim($_POST['KodeSupplier']);
    $Jenis = trim($_POST['Jenis']);
    $HargaBeli = trim($_POST['HargaBeli']);
    $HargaJual = trim($_POST['HargaJual']);
    $Stok = trim($_POST['Stok']);
    $Satuan = trim($_POST['Satuan']);

    $query_sql = "UPDATE tb_barang SET 
                    Nama='$Nama',
                    KodeSupplier='$KodeSupplier',
                    Jenis='$Jenis',
                    HargaBeli='$HargaBeli',
                    HargaJual='$HargaJual',
                    Stok='$Stok',
                    Satuan='$Satuan'
                  WHERE KodeBarang='$KodeBarang'";
    $sql = mysqli_query($koneksidb, $query_sql) or die(mysqli_error($koneksidb));

    if ($sql) {
        echo "<script>alert('Data berhasil diupdate.');</script>";
        echo "<script>window.location.href='barang.php';</script>";
    }
}

// Ambil data lama berdasarkan KodeBarang
$KodeBarang = $_GET['id'];
$query_sql = "SELECT * FROM tb_barang WHERE KodeBarang='$KodeBarang'";
$sql = mysqli_query($koneksidb, $query_sql) or die(mysqli_error($koneksidb));
$data = mysqli_fetch_assoc($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Edit Data Barang</title>
  <link rel="stylesheet" href="../../css/bootstrap.min.css">
  <link rel="stylesheet" href="navbar-top.css">
</head>

<body>

  <?php require_once('../menu.php'); ?>

  <div class="container">
    <h2>Edit Data Barang</h2>
    <div class="col-lg-12">
      <form method="post" name="form1">
        <div class="card">
          <div class="card-header">Perbarui data barang</div>
          <div class="card-body">
            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label for="KodeBarang">Kode Barang :</label>
                  <input type="text" name="KodeBarang" class="form-control" value="<?php echo $data['KodeBarang']; ?>"
                    readonly>
                </div>
                <div class="form-group">
                  <label for="Nama">Nama :</label>
                  <input type="text" name="Nama" class="form-control" value="<?php echo $data['Nama']; ?>" required>
                </div>
                <div class="form-group">
                  <label for="HargaBeli">Harga Beli :</label>
                  <input type="text" name="HargaBeli" class="form-control" value="<?php echo $data['HargaBeli']; ?>"
                    required>
                </div>
                <div class="form-group">
                  <label for="HargaJual">Harga Jual :</label>
                  <input type="text" name="HargaJual" class="form-control" value="<?php echo $data['HargaJual']; ?>"
                    required>
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label for="KodeSupplier">Kode Supplier :</label>
                  <select class="form-control" name="KodeSupplier" required>
                    <?php
                                        $query_supplier = "SELECT * FROM tb_supplier ORDER BY KodeSupplier ASC";
                                        $result_supplier = mysqli_query($koneksidb, $query_supplier) or die(mysqli_error($koneksidb));
                                        while ($sup = mysqli_fetch_array($result_supplier)) {
                                            $selected = ($data['KodeSupplier'] == $sup['KodeSupplier']) ? "selected" : "";
                                            echo "<option value='" . $sup['KodeSupplier'] . "' $selected>" . $sup['KodeSupplier'] . "</option>";
                                        }
                                        ?>
                  </select>
                </div>
                <div class="form-group">
                  <label for="Jenis">Jenis :</label>
                  <input type="text" name="Jenis" class="form-control" value="<?php echo $data['Jenis']; ?>" required>
                </div>
                <div class="form-group">
                  <label for="Stok">Stok :</label>
                  <input type="text" name="Stok" class="form-control" value="<?php echo $data['Stok']; ?>" required>
                </div>
                <div class="form-group">
                  <label for="Satuan">Satuan :</label>
                  <select class="form-select" name="Satuan" required>
                    <option value="PCS" <?php if ($data['Satuan'] == "PCS") echo "selected"; ?>>PCS</option>
                    <option value="KG" <?php if ($data['Satuan'] == "KG") echo "selected"; ?>>KG</option>
                    <option value="BALL" <?php if ($data['Satuan'] == "BALL") echo "selected"; ?>>BALL</option>
                    <option value="DUS" <?php if ($data['Satuan'] == "DUS") echo "selected"; ?>>DUS</option>
                  </select>
                </div>
              </div>
            </div>
          </div>

          <div class="card-footer">
            <button class="btn btn-success" name="btnsimpan" value="btnsimpan" type="submit">
              <i class="ace-icon fa fa-signal"></i> Simpan
            </button>
            <a href="barang.php">
              <button class="btn btn-primary" type="button">
                <i class="ace-icon fa fa-signal"></i> Kembali
              </button>
            </a>
          </div>
        </div>
      </form>
    </div>
  </div>

  <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
  <script src="../../js/bootstrap.min.js"></script>
</body>

</html>