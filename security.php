<?php
// Shared helpers for sessions, access checks, form tokens and safe output
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

// Make text safe to show inside HTML
function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect($page) {
    header("Location: $page");
    exit();
}

function is_admin() {
    return isset($_SESSION['user_id']) && ($_SESSION['role'] ?? '') === 'Admin';
}

function require_login() {
    if (!isset($_SESSION['user_id'])) {
        redirect('login.php');
    }
}

function require_admin() {
    if (!is_admin()) {
        redirect('login.php');
    }
}

// Every form that changes something carries this token
function csrf_field() {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}

// True when a form was sent from our own page
function form_sent() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return false;
    }
    $sent = $_POST['csrf'] ?? '';
    if (!is_string($sent) || empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $sent)) {
        http_response_code(403);
        exit('This form could not be verified. Go back, refresh the page and try again.');
    }
    return true;
}

// One-time messages shown at the top of the next page
function flash($message, $type = 'success') {
    $_SESSION['flash'] = [$message, $type];
}

function show_flash() {
    if (isset($_SESSION['flash'])) {
        [$message, $type] = $_SESSION['flash'];
        unset($_SESSION['flash']);
        echo '<div class="alert alert-' . e($type) . '">' . e($message) . '</div>';
    }
}
