<?php
require_once 'functions.php';

if (form_sent()) {
    $user = (new User())->login(trim($_POST['email'] ?? ''), $_POST['password'] ?? '');
    if ($user) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['UserID'];
        $_SESSION['user_name'] = $user['Name'];
        $_SESSION['role'] = $user['Role'];
        redirect($user['Role'] === 'Admin' ? 'admin_dashboard.php' : 'index.php');
    }
    flash('Invalid email or password.', 'danger');
}
include 'header.php';
?>
<div class="form-box">
    <h2>Login</h2>
    <form method="POST">
        <?= csrf_field() ?>
        <input class="form-control mb-3" type="email" name="email" required placeholder="Email">
        <input class="form-control mb-3" type="password" name="password" required placeholder="Password">
        <button class="btn btn-success w-100" type="submit">Login</button>
    </form>
    <p class="mt-3 mb-0">Don't have an account? <a href="register.php">Register now</a></p>
</div>
<?php include 'footer.php'; ?>
