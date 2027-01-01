<?php
require_once 'functions.php';
require_admin();
$productClass = new Product();

if (form_sent()) {
    $deleted = $productClass->delete((int) ($_POST['id'] ?? 0));
    flash($deleted ? 'Product deleted.' : "This product is part of an order, so it can't be deleted.", $deleted ? 'success' : 'warning');
    redirect('admin_products.php');
}

$products = $productClass->getAllProducts();
include 'header.php';
?>
<h2>Manage Products</h2>
<a class="btn btn-success my-3" href="admin_add_product.php">+ Add New Product</a>
<div class="table-responsive">
<table class="table align-middle">
    <tr><th>ID</th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Actions</th></tr>
    <?php foreach ($products as $p): ?>
    <tr>
        <td><?= (int) $p['ProductID'] ?></td>
        <td><?= e($p['Name']) ?></td>
        <td><?= e($p['CategoryName']) ?></td>
        <td>$<?= number_format($p['Price'], 2) ?></td>
        <td><?= (int) $p['Stock'] ?></td>
        <td class="d-flex gap-2">
            <a class="btn btn-sm btn-warning" href="admin_edit_product.php?id=<?= (int) $p['ProductID'] ?>">Edit</a>
            <form method="POST" onsubmit="return confirm('Delete this product?')">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= (int) $p['ProductID'] ?>">
                <button class="btn btn-sm btn-danger" type="submit">Delete</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
</div>
<?php include 'footer.php'; ?>
