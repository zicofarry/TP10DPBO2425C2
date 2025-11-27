<?php require_once 'views/template/header.php'; ?>
<h2><?= isset($data) ? 'Edit Kategori' : 'Tambah Kategori' ?></h2>
<form action="index.php?entity=kategori&action=<?= isset($data) ? 'update&id='.$data['id'] : 'save' ?>" method="POST">
    <label>Nama Kategori:</label>
    <input type="text" name="nama_kategori" value="<?= isset($data) ? $data['nama_kategori'] : '' ?>" required>
    <button type="submit">Simpan</button>
</form>
<?php require_once 'views/template/footer.php'; ?>
