<?php
require_once 'models/Anggota.php';
class AnggotaViewModel {
    private $anggotaModel;
    public function __construct() { $this->anggotaModel = new Anggota(); }
    public function getList() { return $this->anggotaModel->getAll(); }
    public function getById($id) { return $this->anggotaModel->getById($id); }
    public function add($nama, $telp, $alamat) { return $this->anggotaModel->create($nama, $telp, $alamat); }
    public function update($id, $nama, $telp, $alamat) { return $this->anggotaModel->update($id, $nama, $telp, $alamat); }
    public function delete($id) { return $this->anggotaModel->delete($id); }
}
