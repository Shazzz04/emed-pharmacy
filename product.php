<?php
require_once 'functions.php';
$categories = (new Category())->getAll();
$selected = (int) ($_GET['category'] ?? 0);
$products = array_filter((new Product())->getAllProducts(), function ($p) use ($selected) {
    return !$selected || $p['CategoryID'] == $selected;
});
include 'header.php';
?>
<h2 class="mb-4">Browse Medicines</h2>
<form method="GET" class="mb-4">
    <label for="category" class="form-label">Choose Category</label>
    <select class="form-select" id="category" name="category" onchange="this.form.submit()">
        <option value="0">All categories</option>
        <?php foreach ($categories as $c): ?>
        <option value="<?= (int) $c['CategoryID'] ?>" <?= $c['CategoryID'] == $selected ? 'selected' : '' ?>><?= e($c['CategoryName']) ?></option>
        <?php endforeach; ?>
    </select>
</form>
<div class="table-responsive">
<table class="table table-striped align-middle">
    <tr><th>Name</th><th>Description</th><th>Category</th><th>Price</th><th>Stock</th><th></th></tr>
    <?php foreach ($products as $p): ?>
    <tr>
        <td><?= e($p['Name']) ?></td>
        <td><?= e($p['Description']) ?></td>
        <td><?= e($p['CategoryName']) ?></td>
        <td>$<?= number_format($p['Price'], 2) ?></td>
        <td><?= (int) $p['Stock'] ?></td>
        <td>
            <?php if ($p['Stock'] > 0): ?>
            <form method="POST" action="cart.php">
                <?= csrf_field() ?>
                <input type="hidden" name="product_id" value="<?= (int) $p['ProductID'] ?>">
                <button class="btn btn-sm btn-success" type="submit" name="add">Add to Cart</button>
            </form>
            <?php endif; ?>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
</div>
<?php include 'footer.php'; ?>
