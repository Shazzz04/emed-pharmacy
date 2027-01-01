<?php
// Shared by the add and edit pages
require_once 'functions.php';
require_admin();

// Returns the cleaned form values, or null if something is missing or invalid
function read_product_form($categories) {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = filter_var($_POST['price'] ?? '', FILTER_VALIDATE_FLOAT);
    $stock = filter_var($_POST['stock'] ?? '', FILTER_VALIDATE_INT);
    $categoryID = (int) ($_POST['category'] ?? 0);
    $valid = $name !== '' && $price !== false && $price > 0 && $stock !== false && $stock >= 0
        && in_array($categoryID, array_map('intval', array_column($categories, 'CategoryID')), true);
    return $valid ? [$name, $description, $price, $stock, $categoryID] : null;
}

function show_product_form($categories, $product, $button) {
    ?>
    <form method="POST" class="form-box">
        <?= csrf_field() ?>
        <label class="form-label" for="name">Product Name</label>
        <input class="form-control mb-3" id="name" name="name" maxlength="100" value="<?= e($product['Name'] ?? '') ?>" required>
        <label class="form-label" for="description">Description</label>
        <textarea class="form-control mb-3" id="description" name="description"><?= e($product['Description'] ?? '') ?></textarea>
        <label class="form-label" for="price">Price</label>
        <input class="form-control mb-3" id="price" type="number" step="0.01" min="0.01" name="price" value="<?= e($product['Price'] ?? '') ?>" required>
        <label class="form-label" for="stock">Stock</label>
        <input class="form-control mb-3" id="stock" type="number" min="0" name="stock" value="<?= e($product['Stock'] ?? '') ?>" required>
        <label class="form-label" for="category">Category</label>
        <select class="form-select mb-3" id="category" name="category" required>
            <?php foreach ($categories as $c): ?>
            <option value="<?= (int) $c['CategoryID'] ?>" <?= $c['CategoryID'] == ($product['CategoryID'] ?? 0) ? 'selected' : '' ?>><?= e($c['CategoryName']) ?></option>
            <?php endforeach; ?>
        </select>
        <button class="btn btn-success w-100" type="submit"><?= e($button) ?></button>
    </form>
    <?php
}
