# Pelatihan ITN

> **Repo Tugas Sekolah**
>
> Repo ini dibuat untuk keperluan tugas sekolah dan dikelola terutama untuk coursework/pembelajaran, bukan untuk penggunaan produksi.

## Deskripsi

Pelatihan ITN adalah aplikasi web PHP sederhana untuk latihan mengelola data.
Di dalamnya ada halaman login, lalu modul-modul untuk mengolah data barang,
pelanggan, petugas, supplier, dan masuk, dengan halaman daftar, tambah, edit,
dan hapus di tiap modul. Saya membuat proyek ini sebagai tugas sekolah, jadi
isinya memang saya susun untuk latihan dan keperluan belajar.

## Isi Proyek

- `login.php`: halaman login aplikasi.
- `index.php`: halaman utama yang dibuka pengguna.
- `menu.php`: menu navigasi aplikasi.
- `barang/`: modul barang, berisi halaman daftar (`barang.php`), tambah (`barangtambah.php`), edit (`barangedit.php`), dan hapus (`baranghapus.php`).
- `pelanggan/`: modul pelanggan, berisi halaman daftar (`pelanggan.php`), tambah (`pelanggantambah.php`), edit (`pelangganedit.php`), dan hapus (`pelangganhapus.php`).
- `petugas/`: modul petugas, berisi halaman daftar (`petugas.php`), tambah (`petugastambah.php`), edit (`petugasedit.php`), dan hapus (`petugashapus.php`).
- `supplier/`: modul supplier, berisi halaman daftar (`supplier.php`), tambah (`suppliertambah.php`), edit (`supplieredit.php`), dan hapus (`supplierhapus.php`).
- `masuk/`: modul masuk, berisi halaman daftar (`masuk.php`), tambah (`masuktambah.php`), edit (`masukedit.php`), dan hapus (`masukhapus.php`).
- `koneksidb.php`: file yang menghubungkan aplikasi ke database.
- `style.css`: file stylesheet untuk tampilan aplikasi.
- `testing.php`: file PHP lain yang ada di root proyek.

## Struktur Proyek

```text
pelatihan-itn/
├── barang/          # modul barang (daftar, tambah, edit, hapus)
├── pelanggan/       # modul pelanggan (daftar, tambah, edit, hapus)
├── petugas/         # modul petugas (daftar, tambah, edit, hapus)
├── supplier/        # modul supplier (daftar, tambah, edit, hapus)
├── masuk/           # modul masuk (daftar, tambah, edit, hapus)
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

Pastikan dulu database yang dipakai aplikasi sudah tersedia dan bisa dihubungkan lewat `koneksidb.php` yang sudah ada di repo. Setelah itu, jalankan aplikasi lewat web server PHP yang sudah disiapkan, lalu buka halaman utama (`index.php`) di browser.

## Lisensi

Lisensi proyek ini adalah MIT. Baca berkas [LICENSE](LICENSE) untuk isi lengkapnya.
