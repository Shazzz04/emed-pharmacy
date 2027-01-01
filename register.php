<?php
require_once 'functions.php';

if (form_sent()) {
    $name = trim($_POST['name'] ?? '');
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';

    if ($name === '' || !$email || strlen($password) < 8) {
        flash('Enter your name, a valid email and a password of at least 8 characters.', 'danger');
    } elseif ((new User())->register($name, $email, $password)) {
        flash('Registration successful. You can log in now.');
        redirect('login.php');
    } else {
        flash('Registration failed. This email may already be registered.', 'danger');
    }
}
include 'header.php';
?>
<div class="form-box">
    <h2>Create Account</h2>
    <form method="POST">
        <?= csrf_field() ?>
        <input class="form-control mb-3" type="text" name="name" maxlength="100" required placeholder="Full Name">
        <input class="form-control mb-3" type="email" name="email" maxlength="100" required placeholder="Email">
        <input class="form-control mb-3" type="password" name="password" minlength="8" required placeholder="Password (at least 8 characters)">
        <button class="btn btn-success w-100" type="submit">Register</button>
    </form>
    <p class="mt-3 mb-0">Already have an account? <a href="login.php">Login here</a></p>
</div>
<?php include 'footer.php'; ?>
