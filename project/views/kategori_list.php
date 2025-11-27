<?php require_once 'views/template/header.php'; ?>
<h2>Daftar Kategori</h2>
<a href="index.php?entity=kategori&action=add" class="btn">Tambah Kategori</a>
<table>
    <tr><th>Nama Kategori</th><th>Aksi</th></tr>
    <?php foreach ($kategoriList as $k): ?>
    <tr>
        <td><?= htmlspecialchars($k['nama_kategori']) ?></td>
        <td>
            <a href="index.php?entity=kategori&action=edit&id=<?= $k['id'] ?>">Edit</a> | 
            <a href="index.php?entity=kategori&action=delete&id=<?= $k['id'] ?>" onclick="return confirm('Hapus?')">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
<?php require_once 'views/template/footer.php'; ?>
