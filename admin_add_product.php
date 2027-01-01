<?php
require_once 'admin_product_form.php';
$categories = (new Category())->getAll();

if (form_sent()) {
    $values = read_product_form($categories);
    if ($values) {
        (new Product())->add(...$values);
        flash('Product added.');
        redirect('admin_products.php');
    }
    flash('Please check the name, price, stock and category.', 'danger');
}
include 'header.php';
?>
<h2 class="text-center">Add New Product</h2>
<?php show_product_form($categories, null, 'Add Product'); ?>
<?php include 'footer.php'; ?>
