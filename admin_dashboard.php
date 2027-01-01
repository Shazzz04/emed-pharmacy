<?php
require_once 'functions.php';
require_admin();
$cards = [
    ['Orders', 'View and process all customer orders.', 'admin_orders.php'],
    ['Products', 'Add, update, or remove pharmacy products.', 'admin_products.php'],
    ['Categories', 'Organise products into categories.', 'admin_categories.php'],
    ['Prescriptions', 'Review and approve customer prescriptions.', 'admin_prescriptions.php'],
    ['Users', 'Manage customer and admin accounts.', 'admin_users.php'],
];
include 'header.php';
?>
<h1 class="text-center mb-4">Admin Dashboard</h1>
<div class="row g-4 justify-content-center">
    <?php foreach ($cards as [$title, $text, $link]): ?>
    <div class="col-md-4">
        <div class="card text-center h-100">
            <h3><?= e($title) ?></h3>
            <p><?= e($text) ?></p>
            <a href="<?= e($link) ?>" class="btn btn-success mt-auto">Manage <?= e($title) ?></a>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php include 'footer.php'; ?>
