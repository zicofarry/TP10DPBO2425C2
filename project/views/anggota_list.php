<?php require_once 'views/template/header.php'; ?>

<div class="content-header">
    <h2>Daftar Anggota</h2>
    <a href="index.php?entity=anggota&action=add" class="btn btn-primary">Tambah Anggota</a>
</div>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>Nama Anggota</th>
                <th>Nomor Telepon</th>
                <th>Alamat</th>
                <th width="150">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($anggotaList)): ?>
                <tr>
                    <td colspan="4" style="text-align:center;">Belum ada data anggota.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($anggotaList as $anggota): ?>
                <tr>
                    <td><?= htmlspecialchars($anggota['nama_anggota']) ?></td>
                    <td><?= htmlspecialchars($anggota['nomor_telepon']) ?></td>
                    <td><?= htmlspecialchars($anggota['alamat']) ?></td>
                    <td>
                        <a href="index.php?entity=anggota&action=edit&id=<?= $anggota['id'] ?>" class="btn-small btn-warning">Edit</a>
                        <a href="index.php?entity=anggota&action=delete&id=<?= $anggota['id'] ?>" onclick="return confirm('Yakin ingin menghapus anggota ini?')" class="btn-small btn-danger">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once 'views/template/footer.php'; ?>
