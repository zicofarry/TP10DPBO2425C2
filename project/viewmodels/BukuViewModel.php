<?php
require_once 'models/Buku.php';
require_once 'models/Kategori.php'; // Butuh kategori untuk dropdown

class BukuViewModel {
    private $bukuModel;
    private $kategoriModel;

    public function __construct() {
        $this->bukuModel = new Buku();
        $this->kategoriModel = new Kategori();
    }
    public function getList() { return $this->bukuModel->getAll(); }
    public function getById($id) { return $this->bukuModel->getById($id); }
    public function getKategoriList() { return $this->kategoriModel->getAll(); } // Untuk Dropdown
    public function add($judul, $penulis, $penerbit, $id_kategori) {
        return $this->bukuModel->create($judul, $penulis, $penerbit, $id_kategori);
    }
    public function update($id, $judul, $penulis, $penerbit, $id_kategori) {
        return $this->bukuModel->update($id, $judul, $penulis, $penerbit, $id_kategori);
    }
    public function delete($id) { return $this->bukuModel->delete($id); }
}
