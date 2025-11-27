# Janji
Saya Muhammad 'Azmi Salam dengan NIM 2406010 mengerjakan Tugas Praktikum 10 pada Mata Kuliah Desain dan Pemrograman Berorientasi Objek (DPBO) untuk keberkahan-Nya maka saya tidak melakukan kecurangan seperti yang telah dispesifikasikan. Aamiin


# Sistem Manajemen Perpustakaan


## Deskripsi Proyek

Sistem Manajemen Perpustakaan adalah aplikasi berbasis web yang dikembangkan untuk mengelola data operasional perpustakaan secara digital. Aplikasi ini dibangun menggunakan bahasa pemrograman PHP (Native) dengan arsitektur perangkat lunak MVVM (Model-View-ViewModel) untuk memisahkan logika bisnis, antarmuka pengguna, dan manipulasi data.

Proyek ini dibuat untuk memenuhi tugas praktikum mata kuliah Desain dan Pemrograman Berorientasi Objek (DPBO). Aplikasi ini memungkinkan pengguna untuk mengelola data master (Kategori, Buku, Anggota) serta menangani transaksi peminjaman buku.

## Arsitektur Sistem

Aplikasi ini menerapkan pola arsitektur **MVVM (Model-View-ViewModel)** dengan rincian sebagai berikut:

  * **Model:** Merepresentasikan struktur data dan logika bisnis langsung ke database. Bertanggung jawab untuk operasi CRUD (Create, Read, Update, Delete) melalui koneksi PDO.
  * **View:** Bertanggung jawab untuk menampilkan data kepada pengguna (Antarmuka/UI). View hanya menerima data dari ViewModel dan tidak memiliki akses langsung ke Database.
  * **ViewModel:** Bertindak sebagai perantara antara Model dan View. ViewModel mengambil data dari Model, memprosesnya jika diperlukan, dan menyediakannya untuk View.
  * **Controller (Index):** Bertindak sebagai *entry point* yang mengatur navigasi dan *data binding* antara View dan ViewModel.

## Diagram

<img src="dokumentasi/Diagram.png" style="width: 100%;"> 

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
TP10DPBO2425C2/
├── project/
│   ├── config/
│   │   └── Database.php
│   │
│   ├── database/
│   │   └── library.sql
│   │
│   ├── models/
│   │   ├── Anggota.php 
│   │   ├── Buku.php 
│   │   ├── Kategori.php 
│   │   └── Peminjaman.php 
│   │
│   ├── viewmodels/
│   │   ├── AnggotaViewModel.php 
│   │   ├── BukuViewModel.php 
│   │   ├── KategoriViewModel.php 
│   │   └── PeminjamanViewModel.php 
│   │
│   ├── views/
│   │   ├── template
│   │   │   ├── header.php
│   │   │   └── footer.php
│   │   │   
│   │   ├── anggota_list.php
│   │   ├── anggota_form.php
│   │   ├── buku_list.php
│   │   ├── buku_form.php
│   │   ├── kategori_list.php
│   │   ├── kategori_form.php
│   │   ├── peminjaman_list.php
│   │   └── peminjaman_form.php
│   │
│   └── index.php
│
├── dokumentasi/
│   ├── Diagram.png
│   └── Record.mp4
│
├── library.sql
└── README.md
````

## Fitur Utama

  * **CRUD Kategori:** Menambah, mengubah, dan menghapus kategori buku.
  * **CRUD Buku:** Manajemen data buku dengan pemilihan kategori.
  * **CRUD Anggota:** Pendaftaran dan pengelolaan data anggota perpustakaan.
  * **Transaksi Peminjaman:** Mencatat peminjaman buku oleh anggota, mengubah status peminjaman, dan mencatat tanggal pengembalian.

# Dokumentasi

https://github.com/user-attachments/assets/24f9aa86-d251-4c75-9e20-acebebbb2788