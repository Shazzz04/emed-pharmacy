<?php
require_once 'functions.php';
require_login();
$cart = $_SESSION['cart'] ?? [];
if (!$cart) {
    redirect('cart.php');
}

if (form_sent()) {
    $error = (new Order())->place($_SESSION['user_id'], $cart);
    if ($error) {
        flash($error, 'danger');
        redirect('cart.php');
    }
    unset($_SESSION['cart']);
    flash('Order placed successfully.');
    redirect('orders.php');
}

$rows = (new Product())->getCartRows($cart);
include 'header.php';
?>
<h2 class="mb-4">Checkout</h2>
<div class="table-responsive">
<table class="table">
    <tr><th>Product</th><th>Price</th><th>Quantity</th><th>Subtotal</th></tr>
    <?php foreach ($rows as $row): ?>
    <tr>
        <td><?= e($row['Name']) ?></td>
        <td>$<?= number_format($row['Price'], 2) ?></td>
        <td><?= (int) $row['Quantity'] ?></td>
        <td>$<?= number_format($row['Subtotal'], 2) ?></td>
    </tr>
    <?php endforeach; ?>
    <tr><th colspan="3" class="text-end">Total</th><th>$<?= number_format(array_sum(array_column($rows, 'Subtotal')), 2) ?></th></tr>
</table>
</div>
<form method="POST">
    <?= csrf_field() ?>
    <button class="btn btn-success w-100" type="submit">Place Order</button>
</form>
<?php include 'footer.php'; ?>
