<?php
require_once 'views/template/header.php';
?>

<h2 class="mt-4">Daftar Menu</h2>
<a href="index.php?entity=menu&action=add" class="">Add Menu</a>
<table class="w-full border">
    <tr>
        <th>Name</th>
        <th>Actions</th>
    </tr>
    <?php foreach ($menuList as $menu): ?>
        <tr>
            <td class="border px-4 py-2"><?php echo htmlspecialchars($menu['nama_menu']); ?></td>
            <td class="border px-4 py-2">
                <a href="index.php?entity=menu&action=edit&id=<?php echo $menu['id']; ?>">Edit</a>
                |
                <a href="index.php?entity=menu&action=delete&id=<?php echo $menu['id']; ?>" onclick="return confirm('Are you sure you want to delete this menu?');">Delete</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<?php
require_once 'views/template/footer.php';
?>
