# Pelatihan ITN

> **Repo Tugas Sekolah**
>
> Repo ini berisi tugas sekolah dan dibuat terutama untuk coursework/pembelajaran, bukan untuk produksi.

## Deskripsi

Pelatihan ITN adalah aplikasi web PHP untuk latihan/pelatihan pengelolaan data.
Aplikasi menyediakan halaman login dan modul-modul data yang masing-masing
memiliki halaman daftar, tambah, edit, dan hapus.
Project ini dibuat sebagai tugas sekolah, bukan untuk produksi.

## Isi Proyek

- `login.php` — halaman login, dan `index.php` sebagai halaman utama.
- `menu.php` — menu navigasi aplikasi.
- `barang/` — modul barang: daftar (`barang.php`), tambah (`barangtambah.php`), edit (`barangedit.php`), hapus (`baranghapus.php`).
- `pelanggan/` — modul pelanggan: daftar (`pelanggan.php`), tambah (`pelanggantambah.php`), edit (`pelangganedit.php`), hapus (`pelangganhapus.php`).
- `petugas/` — modul petugas: daftar (`petugas.php`), tambah (`petugastambah.php`), edit (`petugasedit.php`), hapus (`petugashapus.php`).
- `supplier/` — modul supplier: daftar (`supplier.php`), tambah (`suppliertambah.php`), edit (`supplieredit.php`), hapus (`supplierhapus.php`).
- `masuk/` — modul masuk: daftar (`masuk.php`), tambah (`masuktambah.php`), edit (`masukedit.php`), hapus (`masukhapus.php`).
- `koneksidb.php` — file koneksi database yang dipakai aplikasi.
- `style.css` — stylesheet aplikasi.
- `testing.php` — file PHP tambahan di root project.

## Struktur Proyek

```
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

Prasyarat: PHP dengan web server PHP dan database yang terkonfigurasi
sesuai file koneksi yang sudah ada di project (`koneksidb.php`).

1. Siapkan web server PHP dan database yang dipakai aplikasi.
2. Pastikan database sudah tersedia dan terkonfigurasi melalui file
   koneksi yang sudah ada di repo.
3. Jalankan aplikasi melalui web server PHP, lalu buka halaman utama
   (`index.php`) di browser.

## Lisensi

Lihat [LICENSE](LICENSE) (MIT).
