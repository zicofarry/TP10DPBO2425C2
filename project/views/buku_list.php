<?php require_once 'views/template/header.php'; ?>
<h2>Daftar Buku</h2>
<a href="index.php?entity=buku&action=add" class="btn">Tambah Buku</a>
<table>
    <tr><th>Judul</th><th>Penulis</th><th>Kategori</th><th>Aksi</th></tr>
    <?php foreach ($bukuList as $b): ?>
    <tr>
        <td><?= htmlspecialchars($b['judul']) ?></td>
        <td><?= htmlspecialchars($b['penulis']) ?></td>
        <td><?= htmlspecialchars($b['nama_kategori']) ?></td>
        <td>
            <a href="index.php?entity=buku&action=edit&id=<?= $b['id'] ?>">Edit</a> | 
            <a href="index.php?entity=buku&action=delete&id=<?= $b['id'] ?>" onclick="return confirm('Hapus?')">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
<?php require_once 'views/template/footer.php'; ?>
