<?php
require_once 'functions.php';
require_login();
$orderClass = new Order();
$orders = $orderClass->getUserOrders($_SESSION['user_id']);
include 'header.php';
?>
<h2 class="mb-4">My Orders</h2>
<?php if (!$orders): ?>
<p>You have no orders yet.</p>
<?php else: ?>
<div class="table-responsive">
<table class="table">
    <tr><th>Order</th><th>Items</th><th>Total</th><th>Status</th><th>Date</th></tr>
    <?php foreach ($orders as $order): ?>
    <tr>
        <td><?= (int) $order['OrderID'] ?></td>
        <td>
            <?php foreach ($orderClass->getOrderItems($order['OrderID']) as $item): ?>
            <div><?= e($item['Name']) ?> × <?= (int) $item['Quantity'] ?></div>
            <?php endforeach; ?>
        </td>
        <td>$<?= number_format($order['TotalAmount'], 2) ?></td>
        <td><?= e($order['Status']) ?></td>
        <td><?= e($order['OrderDate']) ?></td>
    </tr>
    <?php endforeach; ?>
</table>
</div>
<?php endif; ?>
<?php include 'footer.php'; ?>
