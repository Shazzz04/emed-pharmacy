<?php
require_once 'functions.php';
$products = (new Product())->getAllProducts();
include 'header.php';
?>
<section class="hero">
    <h1>Your Health, Our Priority</h1>
    <p>Medicines and health essentials, with prescriptions checked by our team.</p>
    <a href="product.php" class="btn btn-light">Explore Products</a>
</section>

<h2 class="my-4">Products</h2>
<div class="row g-4">
<?php foreach ($products as $product): ?>
    <div class="col-sm-6 col-lg-3">
        <div class="product-card">
            <h3><?= e($product['Name']) ?></h3>
            <p><?= e($product['Description']) ?></p>
            <p class="text-muted"><?= e($product['CategoryName']) ?></p>
            <p class="fw-bold">$<?= number_format($product['Price'], 2) ?></p>
            <?php if ($product['Stock'] > 0): ?>
            <form method="POST" action="cart.php">
                <?= csrf_field() ?>
                <input type="hidden" name="product_id" value="<?= (int) $product['ProductID'] ?>">
                <button class="btn btn-success" type="submit" name="add">Add to Cart</button>
            </form>
            <?php else: ?>
            <p class="text-danger">Out of stock</p>
            <?php endif; ?>
        </div>
    </div>
<?php endforeach; ?>
</div>
<?php include 'footer.php'; ?>
