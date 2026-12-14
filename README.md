# Pelatihan ITN

> **Repo Tugas Sekolah**
>
> Repo ini dibuat untuk keperluan tugas sekolah dan dikelola terutama untuk coursework/pembelajaran, bukan untuk penggunaan produksi.

## Deskripsi

Pelatihan ITN adalah aplikasi web PHP sederhana untuk latihan mengelola data persediaan barang.
Di dalamnya ada halaman login, halaman utama, dan modul untuk data barang, pelanggan, petugas, supplier, serta barang masuk, yang disusun dengan pola halaman daftar, tambah, edit, dan hapus.
Saya membuat proyek ini sebagai tugas sekolah, jadi isinya memang saya susun untuk latihan dan keperluan belajar.

## Isi Proyek

- `index.php`: halaman utama aplikasi, memuat `menu.php` sebagai navigasi.
- `login.php`: halaman login berisi formulir dengan kolom email dan password.
- `menu.php`: navigasi Bootstrap berisi tautan ke halaman utama dan modul barang, pelanggan, petugas, supplier, serta masuk.
- `barang/barang.php`: halaman daftar data barang dari database.
- `barang/barangtambah.php`: halaman tambah data barang baru ke database.
- `barang/barangedit.php`: halaman edit data barang yang sudah ada di database.
- `barang/baranghapus.php`: halaman untuk menghapus data barang dari database.
- `pelanggan/pelanggan.php`: halaman daftar data pelanggan dari database.
- `pelanggan/pelanggantambah.php`: halaman tambah data pelanggan baru ke database.
- `pelanggan/pelangganedit.php`: halaman edit data pelanggan yang sudah ada di database.
- `pelanggan/pelangganhapus.php`: halaman untuk menghapus data pelanggan dari database.
- `petugas/petugas.php`: halaman daftar data petugas dari database.
- `petugas/petugastambah.php`: halaman tambah data petugas baru ke database.
- `petugas/petugasedit.php`: halaman edit data petugas yang sudah ada di database.
- `petugas/petugashapus.php`: halaman untuk menghapus data petugas dari database.
- `supplier/supplier.php`: halaman daftar data supplier dari database.
- `supplier/suppliertambah.php`: halaman tambah data supplier baru ke database.
- `supplier/supplieredit.php`: halaman edit data supplier yang sudah ada di database.
- `supplier/supplierhapus.php`: halaman untuk menghapus data supplier dari database.
- `masuk/masuk.php`: halaman daftar data barang masuk dari database.
- `masuk/masuktambah.php`: berkas masih kosong, jadi halaman tambah barang masuk belum ada isinya.
- `masuk/masukedit.php`: berkas masih kosong, jadi halaman edit barang masuk belum ada isinya.
- `masuk/masukhapus.php`: berkas masih kosong, jadi halaman hapus barang masuk belum ada isinya.
- `koneksidb.php`: berkas koneksi ke database yang dimuat halaman halaman modul.
- `style.css`: stylesheet kecil berisi satu aturan flex untuk memusatkan tampilan.
- `testing.php`: halaman uji coba tampilan Bootstrap yang mengambil data dari database dan menampilkannya dalam tabel.

## Struktur Proyek

```text
pelatihan-itn/
├── barang/          # modul barang
│   ├── barang.php
│   ├── barangtambah.php
│   ├── barangedit.php
│   └── baranghapus.php
├── pelanggan/       # modul pelanggan
│   ├── pelanggan.php
│   ├── pelanggantambah.php
│   ├── pelangganedit.php
│   └── pelangganhapus.php
├── petugas/         # modul petugas
│   ├── petugas.php
│   ├── petugastambah.php
│   ├── petugasedit.php
│   └── petugashapus.php
├── supplier/        # modul supplier
│   ├── supplier.php
│   ├── suppliertambah.php
│   ├── supplieredit.php
│   └── supplierhapus.php
├── masuk/           # modul barang masuk
│   ├── masuk.php
│   ├── masuktambah.php
│   ├── masukedit.php
│   └── masukhapus.php
├── index.php        # halaman utama
├── login.php        # halaman login
├── menu.php         # menu navigasi
├── koneksidb.php    # file koneksi database
├── style.css        # stylesheet
├── testing.php
├── .gitignore
├── README.md
├── LICENSE
├── CONTRIBUTING.md
├── CODE_OF_CONDUCT.md
├── SECURITY.md
└── .github/
    └── PULL_REQUEST_TEMPLATE.md
```

## Cara Menjalankan

Prasyarat: PHP dengan web server PHP dan database server yang terkonfigurasi lewat file koneksi `koneksidb.php`.

Letakkan folder proyek ini di dalam document root web server PHP kamu. Pastikan database yang dipakai aplikasi sudah tersedia dan bisa dihubungkan lewat `koneksidb.php` yang sudah ada di repo, lalu buka `index.php` atau `login.php` di browser untuk masuk ke aplikasi.

## Lisensi

Lisensi proyek ini adalah MIT. Baca berkas [LICENSE](LICENSE) untuk isi lengkapnya.
