<?php
require_once 'models/Kategori.php';
class KategoriViewModel {
    private $kategoriModel;
    public function __construct() { $this->kategoriModel = new Kategori(); }
    public function getList() { return $this->kategoriModel->getAll(); }
    public function getById($id) { return $this->kategoriModel->getById($id); }
    public function add($nama) { return $this->kategoriModel->create($nama); }
    public function update($id, $nama) { return $this->kategoriModel->update($id, $nama); }
    public function delete($id) { return $this->kategoriModel->delete($id); }
}
