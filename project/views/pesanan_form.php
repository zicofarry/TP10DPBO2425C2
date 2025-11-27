<?php
require_once 'views/template/header.php';
?>

<h2 class="text-xl mb-4"><?php echo isset($pesanan) ? 'Edit Shift' : 'Add Shift'; ?></h2>
<form action="index.php?entity=pesanan&action=<?php echo isset($pesanan) ? 'update&id=' . $pesanan['id'] : 'save'; ?>" method="POST" class="space-y-4">
    <div>
        <label class="block">Name:</label>
        <select name="id_pelanggan" class="border p-2 w-full" required>
            <option value="">Select Pelanggan</option>
            <?php foreach ($pelangganList as $pelanggan): ?>
                <option value="<?php echo $pelanggan['id']; ?>" <?php echo (isset($pesanan) && $pesanan['id_pelanggan'] == $pelanggan['id']) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($pelanggan['nama_pelanggan']); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div>
        <label class="block">Menu:</label>
        <select name="id_menu" class="border p-2 w-full" required>
            <option value="">Select Menu</option>
            <?php foreach ($menuList as $menu): ?>
                <option value="<?php echo $menu['id']; ?>" <?php echo (isset($pesanan) && $pesanan['id_menu'] == $menu['id']) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($menu['nama_menu']); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div>
        <label class="block">Jumlah:</label>
        <input type="number" name="jumlah" class="border p-2 w-full" value="<?php echo isset($pesanan) ? htmlspecialchars($pesanan['jumlah']) : ''; ?>" required>
    </div>
    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Save</button>
</form>

<?php
require_once 'views/template/footer.php';
?>
