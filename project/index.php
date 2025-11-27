<?php
require_once 'viewmodels/PelangganViewModel.php';
require_once 'viewmodels/MenuViewModel.php';
require_once 'viewmodels/PesananViewModel.php';

$entity = isset($_GET['entity']) ? $_GET['entity'] : 'pelanggan';
$action = isset($_GET['action']) ? $_GET['action'] : 'list';

if ($entity === 'pelanggan') {
    $pelangganVM = new PelangganViewModel();

    switch ($action) {
        case 'list':
            $pelangganList = $pelangganVM->getPelangganList();
            require_once 'views/pelanggan_list.php';
            break;
        case 'add':
            require_once 'views/pelanggan_form.php';
            break;
        case 'edit':
            $id = $_GET['id'];
            $pelanggan = $pelangganVM->getPelangganById($id);
            require_once 'views/pelanggan_form.php';
            break;
        case 'save':
            $nama_pelanggan = $_POST['nama_pelanggan'];
            $kontak = $_POST['kontak'];
            $pelangganVM->addPelanggan($nama_pelanggan, $kontak);
            header('Location: index.php?entity=pelanggan&action=list');
            break;
        case 'update':
            $id = $_GET['id'];
            $nama_pelanggan = $_POST['nama_pelanggan'];
            $kontak = $_POST['kontak'];
            $pelangganVM->updatePelanggan($id, $nama_pelanggan, $kontak);
            header('Location: index.php?entity=pelanggan&action=list');
            break;
        case 'delete':
            $id = $_GET['id'];
            $pelangganVM->deletePelanggan($id);
            header('Location: index.php?entity=pelanggan&action=list');
            break;
        default:
            echo "Invalid action.";
            break;
    }
} elseif ($entity === 'menu') {
    $menuVM = new MenuViewModel();

    switch ($action) {
        case 'list':
            $menuList = $menuVM->getMenuList();
            require_once 'views/menu_list.php';
            break;
        case 'add':
            require_once 'views/menu_form.php';
            break;
        case 'edit':
            $id = $_GET['id'];
            $menu = $menuVM->getMenuById($id);
            require_once 'views/menu_form.php';
            break;
        case 'save':
            $nama_menu = $_POST['nama_menu'];
            $menuVM->addMenu($nama_menu);
            header('Location: index.php?entity=menu&action=list');
            break;
        case 'update':
            $id = $_GET['id'];
            $nama_menu = $_POST['nama_menu'];
            $menuVM->updateMenu($id, $nama_menu);
            header('Location: index.php?entity=menu&action=list');
            break;
        case 'delete':
            $id = $_GET['id'];
            $menuVM->deleteMenu($id);
            header('Location: index.php?entity=menu&action=list');
            break;
        default:
            echo "Invalid action.";
            break;
    }
} elseif ($entity === 'pesanan') {
    $pesananVM = new PesananViewModel();

    switch ($action) {
        case 'list':
            $pesananList = $pesananVM->getPesananList();
            require_once 'views/pesanan_list.php';
            break;
        case 'add':
            $pelangganList = $pesananVM->getPelanggans();
            $menuList = $pesananVM->getMenus();
            require_once 'views/pesanan_form.php';
            break;
        case 'edit':
            $id = $_GET['id'];
            $pesanan = $pesananVM->getPesananById($id);
            require_once 'views/pesanan_form.php';
            break;
        case 'save':
            $id_menu = $_POST['id_menu'];
            $id_pelanggan = $_POST['id_pelanggan'];
            $jumlah = $_POST['jumlah'];
            $pesananVM->addPesanan($id_menu, $id_pelanggan, $jumlah);
            header('Location: index.php?entity=pesanan&action=list');
            break;
        case 'update':
            $id = $_GET['id'];
            $id_menu = $_POST['id_menu'];
            $id_pelanggan = $_POST['id_pelanggan'];
            $jumlah = $_POST['jumlah'];
            $pesananVM->updatePesanan($id, $id_menu, $id_pelanggan, $jumlah);
            header('Location: index.php?entity=pesanan&action=list');
            break;
        case 'delete':
            $id = $_GET['id'];
            $pesananVM->deletePesanan($id);
            header('Location: index.php?entity=pesanan&action=list');
            break;
        default:
            echo "Invalid action.";
            break;
    }
} else {
    echo "Invalid entity.";
}
