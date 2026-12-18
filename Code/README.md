# SIMASET - Sistem Manajemen Multi-Tabel Sederhana

Aplikasi CRUD berbasis web menggunakan **PHP Native (OOP + Terstruktur)**, **MySQL/MariaDB (PDO Prepared Statements)**, **Bootstrap 5**, dan **SweetAlert2** yang disusun sesuai Dokumen Kebutuhan Perangkat Lunak (SRS) dan Tugas Praktik Demonstrasi (BNSP Pemrogram Muda).

## Fitur Utama
- **Manajemen Pengguna** (`pengguna`): Lihat daftar, tambah, ubah, dan hapus dengan validasi nama wajib isi dan format email unik.
- **Manajemen Produk** (`produk`): Lihat daftar, tambah, ubah, dan hapus dengan validasi harga dan stok berupa bilangan bulat $\ge 0$.
- **Keamanan**: Seluruh query menggunakan *Native PDO Prepared Statements* (`NFR-I.6` / `NFR-S.1`), sanitasi input, serta *output escaping* anti-XSS.
- **Antarmuka**: Bootstrap 5 responsif (aset lokal tersedia di `assets/vendor/`) dan SweetAlert2 untuk notifikasi sukses/gagal serta konfirmasi hapus.

## Cara Menjalankan
1. Pastikan **Apache** dan **MySQL/MariaDB** aktif (mis. via XAMPP Control Panel).
2. Impor skrip basis data [database/simaset.sql](file:///D:/Catatan%20Semester%207/UjiKom/Code/database/simaset.sql) ke MariaDB/MySQL (akan membuat database `simaset_db` beserta tabel `pengguna` dan `produk`):
   ```powershell
   Get-Content "database\simaset.sql" | C:\xampp\mysql\bin\mysql.exe -u root
   ```
3. Jalankan server PHP lokal dari direktori proyek:
   ```powershell
   C:\xampp\php\php.exe -S localhost:8000
   ```
   Atau salin folder proyek ke `C:\xampp\htdocs\simaset` dan akses `http://localhost/simaset/index.php`.
4. Buka di browser: `http://localhost:8000/index.php`

## Menjalankan Pengujian Unit
```powershell
C:\xampp\php\php.exe tests\unit_test.php
```

## Dokumen UjiKom (BNSP Pemrogram Muda)
1. [01_Dokumen_Desain_UML_Flowchart.md](file:///D:/Catatan%20Semester%207/UjiKom/Code/docs/01_Dokumen_Desain_UML_Flowchart.md) — Use Case Diagram, Flowchart, Activity Diagram, Class Diagram
2. [02_Dokumen_Spesifikasi_Database_ERD_LRS.md](file:///D:/Catatan%20Semester%207/UjiKom/Code/docs/02_Dokumen_Spesifikasi_Database_ERD_LRS.md) — ER Diagram, LRS, Kamus Data, Skrip DDL
3. [03_Dokumen_Kode_Program.md](file:///D:/Catatan%20Semester%207/UjiKom/Code/docs/03_Dokumen_Kode_Program.md) — Dokumentasi Kode Program & Arsitektur
4. [04_Laporan_Proyek_dan_Pengujian.md](file:///D:/Catatan%20Semester%207/UjiKom/Code/docs/04_Laporan_Proyek_dan_Pengujian.md) — Laporan Proyek, Debugging, Unit Test, & Black Box Testing
