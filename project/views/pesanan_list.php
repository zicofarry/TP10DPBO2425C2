<?php
require_once 'views/template/header.php';
?>

<h2 class="mt-4">Daftar Pesanan</h2>
<a href="index.php?entity=pesanan&action=add" class="">Add Pesanan</a>
<table class="w-full border">
    <tr>
        <th>Pelanggan</th>
        <th>Menu</th>
        <th>Jumlah</th>
        <th>Actions</th>
    </tr>
    <?php foreach ($pesananList as $pesanan): ?>
        <tr>
            <td class="border px-4 py-2"><?php echo htmlspecialchars($pesanan['nama_pelanggan']); ?></td>
            <td class="border px-4 py-2"><?php echo htmlspecialchars($pesanan['nama_menu']); ?></td>
            <td class="border px-4 py-2"><?php echo htmlspecialchars($pesanan['jumlah']); ?></td>
            <td class="border px-4 py-2">
                <a href="index.php?entity=pesanan&action=edit&id=<?php echo $pesanan['id']; ?>">Edit</a>
                <a href="index.php?entity=pesanan&action=delete&id=<?php echo $pesanan['id']; ?>" onclick="return confirm('Are you sure you want to delete this pesanan?');">Delete</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<?php
require_once 'views/template/footer.php';
?>
