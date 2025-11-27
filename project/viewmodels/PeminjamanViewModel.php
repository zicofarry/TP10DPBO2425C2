<?php
require_once 'models/Peminjaman.php';
require_once 'models/Buku.php';
require_once 'models/Anggota.php';

class PeminjamanViewModel {
    private $peminjamanModel;
    private $bukuModel;
    private $anggotaModel;

    public function __construct() {
        $this->peminjamanModel = new Peminjaman();
        $this->bukuModel = new Buku();
        $this->anggotaModel = new Anggota();
    }
    public function getList() { return $this->peminjamanModel->getAll(); }
    public function getById($id) { return $this->peminjamanModel->getById($id); }
    public function getBukuList() { return $this->bukuModel->getAll(); }
    public function getAnggotaList() { return $this->anggotaModel->getAll(); }
    
    public function add($id_anggota, $id_buku, $tgl_pinjam) {
        return $this->peminjamanModel->create($id_anggota, $id_buku, $tgl_pinjam);
    }
    public function update($id, $id_anggota, $id_buku, $tgl_pinjam, $tgl_kembali, $status) {
        return $this->peminjamanModel->update($id, $id_anggota, $id_buku, $tgl_pinjam, $tgl_kembali, $status);
    }
    public function delete($id) { return $this->peminjamanModel->delete($id); }
}
