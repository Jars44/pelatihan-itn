<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Bootstrap demo</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
  <style>
  html {
    padding: 0;
    margin: 0;
    box-sizing: 0;
  }
  </style>
</head>

<body>
  <div>
    <h1 style="display: flex; justify-content: center; align-items: center;">Hello Rifqi!</h1>
    <button type="button" class="btn btn-outline-primary">Primary</button>
    <button type="button" class="btn btn-outline-secondary">Secondary</button>
    <button type="button" class="btn btn-outline-success">Success</button>
    <button type="button" class="btn btn-outline-danger">Danger</button>
    <button type="button" class="btn btn-outline-warning">Warning</button>
    <button type="button" class="btn btn-outline-info">Info</button>
    <button type="button" class="btn btn-outline-light">Light</button>
    <button type="button" class="btn btn-outline-dark">Dark</button>
  </div>
  <form name="form1" methode="POST" action="" class="form">
    <div class="form-group">
      <label for="Nama">Nama:</label>
      <input type="text" class="form-control" id="Nama" required name="Nama">
    </div>
    <div class="form-group">
      <label for="Alamat">Alamat:</label>
      <input type="text" class="form-control" id="Alamat" required name="Alamat">
    </div>
    <div class="form-group">
      <label for="Email">Jenis Kelamin :</label>
      <div class="col-md-12">
        <label class="form-check-label">
          <input type="radio" class="form-check-input" name="rdjenis" checked> Laki-Laki
        </label>
      </div>
      <label class="form-check-label">
        <input type="radio" class="form-check-input" name="rdjenis">
        Perempuan
      </label>
      <div class="form-group">
        <label for="Email">Menu makanan :</label>
        <div class="col-md-12">
          <label class="form-check-label">
            <input type="checkbox" class="form-check-input" value="" checked> Mie Ayam
          </label>
        </div>
        <div class="col-md-12">
          <label class="form-check-label">
            <input type="checkbox" class="form-check-input" value=""> Ayam Bakar
          </label>
        </div>
        <div class="col-md-12">
          <label class="form-check-label">
            <input type="checkbox" class="form-check-input" value=""> Nasi Goreng
          </label>
        </div>
      </div>
      <div class="col-md-12">
      </div>
    </div>
    <div class="form-group">
      <label for="Email">Type Button :</label>
      <div class="col-md-12">
        <button class="btn btn-warning" type="button">
          Button biasa
          <i class="ace-icon fa fa-signal"></i>
        </button>
        <a href="#"><button class="btn btn-primary" type="button">
            Button Link
            <i class="ace-icon fa fa-signal"></i>
          </button></a>
        <button class="btn btn-success" type="submit">Button submit
          <i class="ace-icon fa fa-signal"></i>
        </button>
      </div>
    </div>
    <div class="form-group">
      <label for="Email">Pilih Kategori :</label><br>
      <div class="col-md-4">
        <select class="form-control" name="kgt">
          <option value="Makanan">Makanan</option>
          <option value="Minuman">Minuman</option>
          <option value="Akesori">Akesori</option>
          <option value="Sayur">Sayur</option>
        </select>
      </div>
    </div>
    <div class="form-group">
      <label for="Nama">Nama :</label>
      <input type="text" required name="Nama" class="formcontrol">
    </div>
    <div class="form-group">
      <label for="Email">Email :</label>
      <input type="email" required name="Email" class="formcontrol">
    </div>
    <button type="submit" class="btn btn-primary">Submit</button>
  </form>
  <table class=" table table-bordered table-striped">
    <thead>
      <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Alamat</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>1</td>
        <td>Alex</td>
        <td>Jl. Merpati no 12 Rt.03 / Rw.02</td>
      </tr>
      <tr>
        <td>2</td>
        <td>Bunga</td>
        <td>Jl. Anggrek IV no 12 Rt.02 / Rw.03</td>
      </tr>
      <tr>
        <td>3</td>
        <td>Citra</td>
        <td>Perum Vila Hijau Blok A3</td>
      </tr>
    </tbody>
  </table>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous">
  </script>
</body>

</html>