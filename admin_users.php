<?php
require_once 'functions.php';
require_admin();
$userClass = new User();
$roles = ['Customer', 'Admin'];

if (form_sent()) {
    $id = (int) ($_POST['id'] ?? 0);
    if ($id === (int) $_SESSION['user_id']) {
        flash("You can't change or delete your own account here.", 'warning');
    } elseif (isset($_POST['delete'])) {
        $deleted = $userClass->delete($id);
        flash($deleted ? 'User deleted.' : "This user has orders or prescriptions, so the account can't be deleted.", $deleted ? 'success' : 'warning');
    } elseif (in_array($_POST['role'] ?? '', $roles, true)) {
        $userClass->setRole($id, $_POST['role']);
        flash('Role saved. It applies the next time they log in.');
    }
    redirect('admin_users.php');
}

$users = $userClass->getAllUsers();
include 'header.php';
?>
<h2 class="mb-3">Manage Users</h2>
<div class="table-responsive">
<table class="table align-middle">
    <tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th></tr>
    <?php foreach ($users as $u): ?>
    <tr>
        <td><?= (int) $u['UserID'] ?></td>
        <td><?= e($u['Name']) ?></td>
        <td><?= e($u['Email']) ?></td>
        <td>
            <?php if ($u['UserID'] == $_SESSION['user_id']): ?>
            <?= e($u['Role']) ?> (you)
            <?php else: ?>
            <form method="POST" class="d-flex gap-2">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= (int) $u['UserID'] ?>">
                <select class="form-select form-select-sm" name="role" aria-label="Role">
                    <?php foreach ($roles as $role): ?>
                    <option <?= $role === $u['Role'] ? 'selected' : '' ?>><?= e($role) ?></option>
                    <?php endforeach; ?>
                </select>
                <button class="btn btn-sm btn-success" type="submit">Save</button>
                <button class="btn btn-sm btn-danger" type="submit" name="delete" onclick="return confirm('Delete this user?')">Delete</button>
            </form>
            <?php endif; ?>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
</div>
<?php include 'footer.php'; ?>
