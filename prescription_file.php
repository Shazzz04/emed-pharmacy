<?php
// Shows a prescription to the customer who uploaded it, or to an admin
require_once 'functions.php';
require_login();

$prescription = (new Prescription())->getById((int) ($_GET['id'] ?? 0));
if (!$prescription || (!is_admin() && $prescription['UserID'] != $_SESSION['user_id'])) {
    http_response_code(404);
    exit('Prescription not found.');
}

$name = basename($prescription['FilePath']);
$path = __DIR__ . '/uploads/' . $name;
$type = array_search(pathinfo($name, PATHINFO_EXTENSION), Prescription::TYPES, true);
if (!$type || !is_file($path)) {
    http_response_code(404);
    exit('Prescription not found.');
}

header("Content-Type: $type");
header('X-Content-Type-Options: nosniff');
header('Content-Disposition: inline; filename="prescription-' . (int) $prescription['PrescriptionID'] . '"');
readfile($path);
