<?php require_once 'views/template/header.php'; ?>
<h2><?= isset($data) ? 'Edit Buku' : 'Tambah Buku' ?></h2>
<form action="index.php?entity=buku&action=<?= isset($data) ? 'update&id='.$data['id'] : 'save' ?>" method="POST">
    <label>Judul:</label>
    <input type="text" name="judul" value="<?= isset($data) ? $data['judul'] : '' ?>" required>
    
    <label>Penulis:</label>
    <input type="text" name="penulis" value="<?= isset($data) ? $data['penulis'] : '' ?>" required>
    
    <label>Penerbit:</label>
    <input type="text" name="penerbit" value="<?= isset($data) ? $data['penerbit'] : '' ?>" required>

    <label>Kategori:</label>
    <select name="id_kategori" required>
        <option value="">Pilih Kategori</option>
        <?php foreach ($kategoriList as $k): ?>
            <option value="<?= $k['id'] ?>" <?= (isset($data) && $data['id_kategori'] == $k['id']) ? 'selected' : '' ?>>
                <?= $k['nama_kategori'] ?>
            </option>
        <?php endforeach; ?>
    </select>
    <button type="submit">Simpan</button>
</form>
<?php require_once 'views/template/footer.php'; ?>
