# Janji
Saya Muhammad 'Azmi Salam dengan NIM 2406010 mengerjakan Tugas Praktikum 10 pada Mata Kuliah Desain dan Pemrograman Berorientasi Objek (DPBO) untuk keberkahan-Nya maka saya tidak melakukan kecurangan seperti yang telah dispesifikasikan. Aamiin


# Sistem Manajemen Perpustakaan (Library Management System)

## Deskripsi Proyek

Sistem Manajemen Perpustakaan adalah aplikasi berbasis web yang dikembangkan untuk mengelola data operasional perpustakaan secara digital. Aplikasi ini dibangun menggunakan bahasa pemrograman PHP (Native) dengan arsitektur perangkat lunak MVVM (Model-View-ViewModel) untuk memisahkan logika bisnis, antarmuka pengguna, dan manipulasi data.

Proyek ini dibuat untuk memenuhi tugas praktikum mata kuliah Desain dan Pemrograman Berorientasi Objek (DPBO). Aplikasi ini memungkinkan pengguna untuk mengelola data master (Kategori, Buku, Anggota) serta menangani transaksi peminjaman buku.

## Arsitektur Sistem

Aplikasi ini menerapkan pola arsitektur **MVVM (Model-View-ViewModel)** dengan rincian sebagai berikut:

  * **Model:** Merepresentasikan struktur data dan logika bisnis langsung ke database. Bertanggung jawab untuk operasi CRUD (Create, Read, Update, Delete) melalui koneksi PDO.
  * **View:** Bertanggung jawab untuk menampilkan data kepada pengguna (Antarmuka/UI). View hanya menerima data dari ViewModel dan tidak memiliki akses langsung ke Database.
  * **ViewModel:** Bertindak sebagai perantara antara Model dan View. ViewModel mengambil data dari Model, memprosesnya jika diperlukan, dan menyediakannya untuk View.
  * **Controller (Index):** Bertindak sebagai *entry point* yang mengatur navigasi dan *data binding* antara View dan ViewModel.

## Spesifikasi Teknis

  * **Bahasa Pemrograman:** PHP (Native)
  * **Basis Data:** MySQL / MariaDB
  * **Server:** Apache (via XAMPP/Laragon)
  * **Frontend:** HTML5, CSS3 (Custom Styling)

## Desain Basis Data

Sistem ini menggunakan basis data relasional dengan 4 tabel utama yang saling terhubung:

1.  **Tabel `kategori`**
      * Menyimpan data kategori atau genre buku.
      * Atribut: `id` (Primary Key), `nama_kategori`.
2.  **Tabel `buku`**
      * Menyimpan informasi buku yang tersedia.
      * Memiliki relasi *Many-to-One* ke tabel `kategori`.
      * Atribut: `id` (PK), `judul`, `penulis`, `penerbit`, `id_kategori` (Foreign Key).
3.  **Tabel `anggota`**
      * Menyimpan data anggota perpustakaan yang terdaftar.
      * Atribut: `id` (PK), `nama_anggota`, `nomor_telepon`, `alamat`.
4.  **Tabel `peminjaman`**
      * Tabel transaksi yang mencatat aktivitas peminjaman buku.
      * Memiliki relasi ke tabel `anggota` dan tabel `buku`.
      * Atribut: `id` (PK), `id_anggota` (FK), `id_buku` (FK), `tanggal_pinjam`, `tanggal_kembali`, `status` (Dipinjam/Kembali).

## Struktur Folder

Struktur direktori proyek disusun berdasarkan pola MVVM:

```text
/project
|-- config/
|   |-- Database.php        # Konfigurasi koneksi database PDO
|-- database/
|   |-- library.sql         # File import database MySQL
|-- models/                 # Akses data langsung (Query SQL)
|   |-- Anggota.php
|   |-- Buku.php
|   |-- Kategori.php
|   |-- Peminjaman.php
|-- viewmodels/             # Logika penghubung Model dan View
|   |-- AnggotaViewModel.php
|   |-- BukuViewModel.php
|   |-- KategoriViewModel.php
|   |-- PeminjamanViewModel.php
|-- views/                  # Antarmuka Pengguna (HTML/PHP)
|   |-- template/           # Header dan Footer
|   |-- anggota_list.php
|   |-- anggota_form.php
|   |-- buku_list.php
|   |-- ... (file view lainnya)
|-- index.php               # Controller utama (Routing & Data Binding)
```

## Panduan Instalasi

Ikuti langkah-langkah berikut untuk menjalankan aplikasi ini di komputer lokal:

1.  **Persiapan Lingkungan:**
    Pastikan Anda telah menginstal XAMPP atau Laragon yang mencakup Apache dan MySQL.

2.  **Konfigurasi Database:**

      * Buka phpMyAdmin atau klien database lainnya.
      * Buat database baru dengan nama `library`.
      * Impor file SQL yang terletak di `project/database/library.sql`.

3.  **Konfigurasi Koneksi:**

      * Buka file `project/config/Database.php`.
      * Sesuaikan konfigurasi `$username`, `$password`, dan `$database` jika diperlukan (Default: root, tanpa password, db: library).

4.  **Menjalankan Aplikasi:**

      * Pindahkan folder proyek ke direktori server (`htdocs` untuk XAMPP atau `www` untuk Laragon).
      * Buka browser dan akses alamat: `http://localhost/nama_folder_proyek/project/index.php`.

## Fitur Utama

  * **CRUD Kategori:** Menambah, mengubah, dan menghapus kategori buku.
  * **CRUD Buku:** Manajemen data buku dengan pemilihan kategori.
  * **CRUD Anggota:** Pendaftaran dan pengelolaan data anggota perpustakaan.
  * **Transaksi Peminjaman:** Mencatat peminjaman buku oleh anggota, mengubah status peminjaman, dan mencatat tanggal pengembalian.

# Dokumentasi

https://github.com/user-attachments/assets/24f9aa86-d251-4c75-9e20-acebebbb2788