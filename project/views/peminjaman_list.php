<?php require_once 'views/template/header.php'; ?>
<h2>Daftar Peminjaman</h2>
<a href="index.php?entity=peminjaman&action=add" class="btn">Pinjam Buku</a>
<table>
    <tr><th>Anggota</th><th>Buku</th><th>Tgl Pinjam</th><th>Status</th><th>Aksi</th></tr>
    <?php foreach ($peminjamanList as $p): ?>
    <tr>
        <td><?= htmlspecialchars($p['nama_anggota']) ?></td>
        <td><?= htmlspecialchars($p['judul']) ?></td>
        <td><?= htmlspecialchars($p['tanggal_pinjam']) ?></td>
        <td><?= htmlspecialchars($p['status']) ?></td>
        <td>
            <a href="index.php?entity=peminjaman&action=edit&id=<?= $p['id'] ?>">Edit/Kembali</a> | 
            <a href="index.php?entity=peminjaman&action=delete&id=<?= $p['id'] ?>" onclick="return confirm('Hapus?')">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
<?php require_once 'views/template/footer.php'; ?>
