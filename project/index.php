<?php
require_once 'viewmodels/KategoriViewModel.php';
require_once 'viewmodels/BukuViewModel.php';
require_once 'viewmodels/AnggotaViewModel.php';
require_once 'viewmodels/PeminjamanViewModel.php';

$entity = isset($_GET['entity']) ? $_GET['entity'] : 'kategori';
$action = isset($_GET['action']) ? $_GET['action'] : 'list';
$id = isset($_GET['id']) ? $_GET['id'] : null;

switch ($entity) {
    case 'kategori':
        $vm = new KategoriViewModel();
        if ($action == 'list') {
            $kategoriList = $vm->getList();
            require_once 'views/kategori_list.php';
        } elseif ($action == 'add') {
            require_once 'views/kategori_form.php';
        } elseif ($action == 'save') {
            $vm->add($_POST['nama_kategori']);
            header("Location: index.php?entity=kategori");
        } elseif ($action == 'edit') {
            $data = $vm->getById($id);
            require_once 'views/kategori_form.php';
        } elseif ($action == 'update') {
            $vm->update($id, $_POST['nama_kategori']);
            header("Location: index.php?entity=kategori");
        } elseif ($action == 'delete') {
            $vm->delete($id);
            header("Location: index.php?entity=kategori");
        }
        break;

    case 'buku':
        $vm = new BukuViewModel();
        if ($action == 'list') {
            $bukuList = $vm->getList();
            require_once 'views/buku_list.php';
        } elseif ($action == 'add') {
            $kategoriList = $vm->getKategoriList(); // Untuk dropdown
            require_once 'views/buku_form.php';
        } elseif ($action == 'save') {
            $vm->add($_POST['judul'], $_POST['penulis'], $_POST['penerbit'], $_POST['id_kategori']);
            header("Location: index.php?entity=buku");
        } elseif ($action == 'edit') {
            $data = $vm->getById($id);
            $kategoriList = $vm->getKategoriList();
            require_once 'views/buku_form.php';
        } elseif ($action == 'update') {
            $vm->update($id, $_POST['judul'], $_POST['penulis'], $_POST['penerbit'], $_POST['id_kategori']);
            header("Location: index.php?entity=buku");
        } elseif ($action == 'delete') {
            $vm->delete($id);
            header("Location: index.php?entity=buku");
        }
        break;

    case 'anggota':
        $vm = new AnggotaViewModel();
        if ($action == 'list') {
            $anggotaList = $vm->getList();
            require_once 'views/anggota_list.php';
        } elseif ($action == 'add') {
            require_once 'views/anggota_form.php';
        } elseif ($action == 'save') {
            $vm->add($_POST['nama_anggota'], $_POST['nomor_telepon'], $_POST['alamat']);
            header("Location: index.php?entity=anggota");
        } elseif ($action == 'edit') {
            $data = $vm->getById($id);
            require_once 'views/anggota_form.php';
        } elseif ($action == 'update') {
            $vm->update($id, $_POST['nama_anggota'], $_POST['nomor_telepon'], $_POST['alamat']);
            header("Location: index.php?entity=anggota");
        } elseif ($action == 'delete') {
            $vm->delete($id);
            header("Location: index.php?entity=anggota");
        }
        break;

    case 'peminjaman':
        $vm = new PeminjamanViewModel();
        if ($action == 'list') {
            $peminjamanList = $vm->getList();
            require_once 'views/peminjaman_list.php';
        } elseif ($action == 'add') {
            $anggotaList = $vm->getAnggotaList();
            $bukuList = $vm->getBukuList();
            require_once 'views/peminjaman_form.php';
        } elseif ($action == 'save') {
            $vm->add($_POST['id_anggota'], $_POST['id_buku'], $_POST['tanggal_pinjam']);
            header("Location: index.php?entity=peminjaman");
        } elseif ($action == 'edit') {
            $data = $vm->getById($id);
            $anggotaList = $vm->getAnggotaList();
            $bukuList = $vm->getBukuList();
            require_once 'views/peminjaman_form.php';
        } elseif ($action == 'update') {
            $vm->update($id, $_POST['id_anggota'], $_POST['id_buku'], $_POST['tanggal_pinjam'], $_POST['tanggal_kembali'], $_POST['status']);
            header("Location: index.php?entity=peminjaman");
        } elseif ($action == 'delete') {
            $vm->delete($id);
            header("Location: index.php?entity=peminjaman");
        }
        break;

    default:
        echo "Entity not found. <a href='index.php?entity=kategori'>Go Home</a>";
        break;
}
?>