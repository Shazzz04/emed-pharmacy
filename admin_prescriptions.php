<?php
require_once 'functions.php';
require_admin();
$prescriptionClass = new Prescription();

if (form_sent()) {
    if (in_array($_POST['status'] ?? '', ['Approved', 'Rejected'], true)) {
        $prescriptionClass->setStatus((int) ($_POST['id'] ?? 0), $_POST['status']);
        flash('Prescription updated.');
    }
    redirect('admin_prescriptions.php');
}

$prescriptions = $prescriptionClass->getAll();
include 'header.php';
?>
<h2 class="mb-3">Uploaded Prescriptions</h2>
<div class="table-responsive">
<table class="table align-middle">
    <tr><th>ID</th><th>Customer</th><th>File</th><th>Status</th><th>Date</th><th>Actions</th></tr>
    <?php foreach ($prescriptions as $p): ?>
    <tr>
        <td><?= (int) $p['PrescriptionID'] ?></td>
        <td><?= e($p['Customer']) ?></td>
        <td><a href="prescription_file.php?id=<?= (int) $p['PrescriptionID'] ?>" target="_blank" rel="noopener">View</a></td>
        <td><?= e($p['Status']) ?></td>
        <td><?= e($p['UploadDate']) ?></td>
        <td>
            <form method="POST" class="d-flex gap-2">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= (int) $p['PrescriptionID'] ?>">
                <button class="btn btn-sm btn-success" type="submit" name="status" value="Approved">Approve</button>
                <button class="btn btn-sm btn-danger" type="submit" name="status" value="Rejected">Reject</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
</div>
<?php include 'footer.php'; ?>
