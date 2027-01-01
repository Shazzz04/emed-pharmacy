<?php
require_once 'functions.php';
require_admin();
$orderClass = new Order();
$statuses = ['Pending', 'Completed', 'Cancelled'];

if (form_sent()) {
    if (in_array($_POST['status'] ?? '', $statuses, true)) {
        $orderClass->setStatus((int) ($_POST['id'] ?? 0), $_POST['status']);
        flash('Order updated.');
    }
    redirect('admin_orders.php');
}

$orders = $orderClass->getAllOrders();
include 'header.php';
?>
<h2 class="mb-3">All Orders</h2>
<div class="table-responsive">
<table class="table align-middle">
    <tr><th>ID</th><th>Customer</th><th>Total</th><th>Date</th><th>Status</th></tr>
    <?php foreach ($orders as $o): ?>
    <tr>
        <td><?= (int) $o['OrderID'] ?></td>
        <td><?= e($o['Customer']) ?></td>
        <td>$<?= number_format($o['TotalAmount'], 2) ?></td>
        <td><?= e($o['OrderDate']) ?></td>
        <td>
            <form method="POST" class="d-flex gap-2">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= (int) $o['OrderID'] ?>">
                <select class="form-select form-select-sm" name="status" aria-label="Status">
                    <?php foreach ($statuses as $status): ?>
                    <option <?= $status === $o['Status'] ? 'selected' : '' ?>><?= e($status) ?></option>
                    <?php endforeach; ?>
                </select>
                <button class="btn btn-sm btn-success" type="submit">Save</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
</div>
<?php include 'footer.php'; ?>
