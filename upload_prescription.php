<?php
require_once 'functions.php';
require_login();
$prescriptionClass = new Prescription();

if (form_sent()) {
    $error = $prescriptionClass->upload($_SESSION['user_id'], $_FILES['prescription'] ?? null);
    flash($error ?? 'Prescription uploaded. We will review it soon.', $error ? 'danger' : 'success');
    redirect('upload_prescription.php');
}

$prescriptions = $prescriptionClass->getUserPrescriptions($_SESSION['user_id']);
include 'header.php';
?>
<div class="form-box">
    <h2>Upload Prescription</h2>
    <form method="POST" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input class="form-control mb-2" type="file" name="prescription" accept=".jpg,.jpeg,.png,.pdf" required aria-label="Prescription file">
        <p class="text-muted small">JPG, PNG or PDF, up to 2 MB</p>
        <button class="btn btn-success w-100" type="submit">Upload</button>
    </form>
</div>
<?php if ($prescriptions): ?>
<h3 class="mt-5">My Prescriptions</h3>
<table class="table">
    <tr><th>File</th><th>Status</th><th>Date</th></tr>
    <?php foreach ($prescriptions as $p): ?>
    <tr>
        <td><a href="prescription_file.php?id=<?= (int) $p['PrescriptionID'] ?>" target="_blank" rel="noopener">View</a></td>
        <td><?= e($p['Status']) ?></td>
        <td><?= e($p['UploadDate']) ?></td>
    </tr>
    <?php endforeach; ?>
</table>
<?php endif; ?>
<?php include 'footer.php'; ?>
