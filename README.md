# Aplikasi Mini CRUD — mysqli (OOP) + Prepared Statement

Tugas Proyek **Pemrograman Web II** — aplikasi mini berbasis web untuk operasi dasar
database (**C**reate, **R**ead, **U**pdate, **D**elete) menggunakan koneksi MySQL
melalui ekstensi **mysqli** dengan gaya **object-oriented (OOP)** dan **prepared statement**.

## Fitur

- Menampilkan data dari database (Read)
- Menambah data baru (Create)
- Mengedit data (Update)
- Menghapus data (Delete)
- Pesan error bila koneksi atau query gagal
- Input aman menggunakan **prepared statement** (mencegah SQL Injection)

## Teknologi

- PHP (ekstensi **mysqli**, style OOP)
- MySQL / MariaDB
- HTML & CSS

## Struktur File

```
crud-mahasiswa/
├── config.php      # Koneksi database (mysqli OOP) + cek error
├── index.php       # READ  — menampilkan semua data
├── create.php      # CREATE — form & proses tambah data (prepared statement)
├── update.php      # UPDATE — form & proses edit data (prepared statement)
├── delete.php      # DELETE — proses hapus data (prepared statement)
├── style.css       # Tampilan
├── database.sql    # Struktur database & data contoh
└── README.md
```

## Cara Menjalankan (XAMPP)

1. Salin folder `crud-mahasiswa` ke `C:\xampp\htdocs\`.
2. Jalankan **Apache** dan **MySQL** dari XAMPP Control Panel.
3. Buka phpMyAdmin (`http://localhost/phpmyadmin`), buat database, lalu **Import**
   file `database.sql` (atau salin isinya ke tab SQL dan jalankan).
4. Sesuaikan `config.php` bila username/password MySQL berbeda dari default.
5. Buka di browser: `http://localhost/crud-mahasiswa/index.php`.

## Catatan Keamanan

Seluruh operasi yang menerima input pengguna (Create, Update, Delete, dan
pengambilan data per-ID) menggunakan **prepared statement** (`prepare()` +
`bind_param()`), sehingga nilai input tidak pernah disisipkan langsung ke
dalam query SQL. Output juga difilter dengan `htmlspecialchars()` untuk
mencegah XSS.
