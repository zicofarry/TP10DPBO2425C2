<?php
require_once 'models/Menu.php';

class MenuViewModel
{
    private $menu;

    public function __construct()
    {
        $this->menu = new Menu();
    }

    public function getMenuList()
    {
        return $this->menu->getAll();
    }

    public function getMenuById($id)
    {
        return $this->menu->getById($id);
    }

    public function addMenu($nama_menu)
    {
        return $this->menu->create($nama_menu);
    }

    public function updateMenu($id, $nama_menu)
    {
        return $this->menu->update($id, $nama_menu);
    }

    public function deleteMenu($id)
    {
        return $this->menu->delete($id);
    }
}
