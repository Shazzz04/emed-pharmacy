<?php
require_once 'functions.php';
require_admin();
$categoryClass = new Category();

if (form_sent()) {
    $id = (int) ($_POST['id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    if (isset($_POST['delete'])) {
        $deleted = $categoryClass->delete($id);
        flash($deleted ? 'Category deleted.' : "This category has products, so it can't be deleted.", $deleted ? 'success' : 'warning');
    } elseif ($name === '') {
        flash('Enter a category name.', 'danger');
    } elseif ($id) {
        $categoryClass->rename($id, $name);
        flash('Category saved.');
    } else {
        $categoryClass->add($name);
        flash('Category added.');
    }
    redirect('admin_categories.php');
}

$categories = $categoryClass->getAll();
include 'header.php';
?>
<h2>Manage Categories</h2>
<form method="POST" class="d-flex gap-2 my-3">
    <?= csrf_field() ?>
    <input class="form-control" name="name" maxlength="100" placeholder="New category name" aria-label="New category name" required>
    <button class="btn btn-success text-nowrap" type="submit">Add Category</button>
</form>
<table class="table align-middle">
    <tr><th>ID</th><th>Name</th></tr>
    <?php foreach ($categories as $c): ?>
    <tr>
        <td><?= (int) $c['CategoryID'] ?></td>
        <td>
            <form method="POST" class="d-flex gap-2">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= (int) $c['CategoryID'] ?>">
                <input class="form-control" name="name" maxlength="100" value="<?= e($c['CategoryName']) ?>" aria-label="Category name" required>
                <button class="btn btn-sm btn-success" type="submit">Save</button>
                <button class="btn btn-sm btn-danger" type="submit" name="delete" onclick="return confirm('Delete this category?')">Delete</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
<?php include 'footer.php'; ?>
