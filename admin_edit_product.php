<?php
require_once 'admin_product_form.php';
$productClass = new Product();
$categories = (new Category())->getAll();
$id = (int) ($_GET['id'] ?? 0);
$product = $productClass->getProductById($id);

if (!$product) {
    flash('Product not found.', 'warning');
    redirect('admin_products.php');
}

if (form_sent()) {
    $values = read_product_form($categories);
    if ($values) {
        $productClass->update($id, ...$values);
        flash('Product updated.');
        redirect('admin_products.php');
    }
    flash('Please check the name, price, stock and category.', 'danger');
}
include 'header.php';
?>
<h2 class="text-center">Edit Product</h2>
<?php show_product_form($categories, $product, 'Update Product'); ?>
<?php include 'footer.php'; ?>
