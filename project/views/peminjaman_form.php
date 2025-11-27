<?php require_once 'views/template/header.php'; ?>
<h2><?= isset($data) ? 'Edit Peminjaman' : 'Tambah Peminjaman' ?></h2>
<form action="index.php?entity=peminjaman&action=<?= isset($data) ? 'update&id='.$data['id'] : 'save' ?>" method="POST">
    
    <label>Anggota:</label>
    <select name="id_anggota" required>
        <option value="">Pilih Anggota</option>
        <?php foreach ($anggotaList as $a): ?>
            <option value="<?= $a['id'] ?>" <?= (isset($data) && $data['id_anggota'] == $a['id']) ? 'selected' : '' ?>>
                <?= $a['nama_anggota'] ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Buku:</label>
    <select name="id_buku" required>
        <option value="">Pilih Buku</option>
        <?php foreach ($bukuList as $b): ?>
            <option value="<?= $b['id'] ?>" <?= (isset($data) && $data['id_buku'] == $b['id']) ? 'selected' : '' ?>>
                <?= $b['judul'] ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Tanggal Pinjam:</label>
    <input type="date" name="tanggal_pinjam" value="<?= isset($data) ? $data['tanggal_pinjam'] : date('Y-m-d') ?>" required>

    <?php if(isset($data)): // Form Tambahan hanya muncul saat Edit ?>
        <label>Tanggal Kembali:</label>
        <input type="date" name="tanggal_kembali" value="<?= $data['tanggal_kembali'] ?>">

        <label>Status:</label>
        <select name="status">
            <option value="Dipinjam" <?= $data['status'] == 'Dipinjam' ? 'selected' : '' ?>>Dipinjam</option>
            <option value="Kembali" <?= $data['status'] == 'Kembali' ? 'selected' : '' ?>>Kembali</option>
        </select>
    <?php endif; ?>

    <button type="submit">Simpan</button>
</form>
<?php require_once 'views/template/footer.php'; ?>
