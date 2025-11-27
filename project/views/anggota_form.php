<?php require_once 'views/template/header.php'; ?>

<div class="content-header">
    <h2><?= isset($data) ? 'Edit Anggota' : 'Tambah Anggota' ?></h2>
    <a href="index.php?entity=anggota" class="btn btn-secondary">Kembali</a>
</div>

<div class="card form-container">
    <form action="index.php?entity=anggota&action=<?= isset($data) ? 'update&id='.$data['id'] : 'save' ?>" method="POST">
        <div class="form-group">
            <label>Nama Anggota:</label>
            <input type="text" name="nama_anggota" value="<?= isset($data) ? htmlspecialchars($data['nama_anggota']) : '' ?>" required placeholder="Masukkan nama lengkap">
        </div>
        
        <div class="form-group">
            <label>Nomor Telepon:</label>
            <input type="text" name="nomor_telepon" value="<?= isset($data) ? htmlspecialchars($data['nomor_telepon']) : '' ?>" required placeholder="08xxxxxxxxxx">
        </div>
        
        <div class="form-group">
            <label>Alamat:</label>
            <textarea name="alamat" rows="3" required placeholder="Masukkan alamat lengkap"><?= isset($data) ? htmlspecialchars($data['alamat']) : '' ?></textarea>
        </div>

        <button type="submit" class="btn btn-success">Simpan Data</button>
    </form>
</div>

<?php require_once 'views/template/footer.php'; ?>
