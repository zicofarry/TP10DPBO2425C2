<?php
require_once 'views/template/header.php';
?>

<h2 class="text-xl mb-4"><?php echo isset($menu) ? 'Edit Shift' : 'Add Shift'; ?></h2>
<form action="index.php?entity=menu&action=<?php echo isset($menu) ? 'update&id=' . $menu['id'] : 'save'; ?>" method="POST" class="space-y-4">
    <div>
        <label class="block">Name:</label>
        <input type="text" name="nama_menu" value="<?php echo isset($menu) ? $menu['nama_menu'] : ''; ?>" class="border p-2 w-full" required>
    </div>
    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Save</button>
</form>

<?php
require_once 'views/template/footer.php';
?>
