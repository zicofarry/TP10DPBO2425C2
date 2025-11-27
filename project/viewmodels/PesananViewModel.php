<?php
require_once 'models/Menu.php';
require_once 'models/Pelanggan.php';
require_once 'models/Pesanan.php';

class PesananViewModel
{
    private $menu;
    private $pelanggan;
    private $pesanan;

    public function __construct()
    {
        $this->menu = new Menu();
        $this->pelanggan = new Pelanggan();
        $this->pesanan = new Pesanan();
    }

    public function getPesananList()
    {
        return $this->pesanan->getAll();
    }

    public function getPesananById($id)
    {
        return $this->pesanan->getById($id);
    }

    public function getMenus()
    {
        return $this->menu->getAll();
    }

    public function getPelanggans()
    {
        return $this->pelanggan->getAll();
    }

    public function addPesanan($id_menu, $id_pelanggan, $jumlah)
    {
        return $this->pesanan->create($id_menu, $id_pelanggan, $jumlah);
    }

    public function updatePesanan($id, $id_menu, $id_pelanggan, $jumlah)
    {
        return $this->pesanan->update($id, $id_menu, $id_pelanggan, $jumlah);
    }

    public function deletePesanan($id)
    {
        return $this->pesanan->delete($id);
    }
}
