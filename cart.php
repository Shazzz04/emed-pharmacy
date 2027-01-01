<?php
require_once 'functions.php';
$productClass = new Product();
$cart = $_SESSION['cart'] ?? [];

if (form_sent()) {
    $productID = (int) ($_POST['product_id'] ?? 0);
    $product = $productClass->getProductById($productID);

    if (isset($_POST['remove']) || !$product) {
        unset($cart[$productID]);
    } else {
        $quantity = isset($_POST['add']) ? ($cart[$productID] ?? 0) + 1 : max(1, (int) ($_POST['quantity'] ?? 1));
        if ($quantity > $product['Stock']) {
            flash("Only {$product['Stock']} of {$product['Name']} in stock.", 'warning');
        }
        $cart[$productID] = min($quantity, $product['Stock']);
        if ($cart[$productID] < 1) {
            unset($cart[$productID]);
        }
    }
    $_SESSION['cart'] = $cart;
    redirect('cart.php');
}

$rows = $productClass->getCartRows($cart);
include 'header.php';
?>
<h2 class="mb-4">Your Cart</h2>
<?php if (!$rows): ?>
<p>Your cart is empty. <a href="product.php">Browse products</a></p>
<?php else: ?>
<div class="table-responsive">
<table class="table align-middle">
    <tr><th>Product</th><th>Price</th><th>Quantity</th><th>Subtotal</th><th></th></tr>
    <?php foreach ($rows as $row): ?>
    <tr>
        <td><?= e($row['Name']) ?></td>
        <td>$<?= number_format($row['Price'], 2) ?></td>
        <td>
            <form method="POST" class="d-flex gap-2">
                <?= csrf_field() ?>
                <input type="hidden" name="product_id" value="<?= (int) $row['ProductID'] ?>">
                <input class="form-control quantity" type="number" name="quantity" min="1" max="<?= (int) $row['Stock'] ?>" value="<?= (int) $row['Quantity'] ?>" aria-label="Quantity">
                <button class="btn btn-sm btn-outline-success" type="submit">Update</button>
            </form>
        </td>
        <td>$<?= number_format($row['Subtotal'], 2) ?></td>
        <td>
            <form method="POST">
                <?= csrf_field() ?>
                <input type="hidden" name="product_id" value="<?= (int) $row['ProductID'] ?>">
                <button class="btn btn-sm btn-danger" type="submit" name="remove">Remove</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
</div>
<p class="fs-5 fw-bold">Total: $<?= number_format(array_sum(array_column($rows, 'Subtotal')), 2) ?></p>
<a class="btn btn-success" href="checkout.php">Checkout</a>
<?php endif; ?>
<?php include 'footer.php'; ?>
