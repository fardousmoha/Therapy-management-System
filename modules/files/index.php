<?php
require_once __DIR__ . '/../../includes/functions.php';
$user = require_role(['Admin', 'Doctor', 'Therapist', 'Receptionist']);
$pageTitle = 'File Management';
$patients = option_rows('patients', 'full_name');
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    try {
        $path = upload_file('record_file', 'medical-records');
        $stmt = db()->prepare('INSERT INTO medical_records (patient_id, title, file_path, file_type, uploaded_by) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([(int) $_POST['patient_id'], $_POST['title'], $path, pathinfo($path ?? '', PATHINFO_EXTENSION), $user['id']]);
        log_activity('Uploaded file', 'medical_records', (int) db()->lastInsertId());
        $message = 'File uploaded securely.';
    } catch (Throwable $e) {
        $message = $e->getMessage();
    }
}
$records = db()->query('SELECT r.*, p.full_name FROM medical_records r JOIN patients p ON p.id = r.patient_id ORDER BY r.created_at DESC')->fetchAll();
require __DIR__ . '/../../templates/header.php';
?>
<?php if ($message): ?><div class="alert alert-info"><?= e($message) ?></div><?php endif; ?>
<div class="row g-4">
    <div class="col-lg-4"><form class="panel" method="post" enctype="multipart/form-data"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><div class="panel-title"><h2>Upload Record</h2></div><select class="form-select mb-3" name="patient_id" required><option value="">Select patient</option><?php foreach ($patients as $p): ?><option value="<?= (int) $p['id'] ?>"><?= e($p['label']) ?></option><?php endforeach; ?></select><input class="form-control mb-3" name="title" placeholder="Document title" required><input class="form-control mb-3" type="file" name="record_file" accept=".pdf,.jpg,.jpeg,.png,.webp" required><button class="btn btn-primary w-100">Upload</button></form></div>
    <div class="col-lg-8"><div class="panel"><div class="panel-title"><h2>Medical Documents</h2><input class="form-control w-auto" data-table-search="#fileTable" placeholder="Search files"></div><div class="table-responsive"><table class="table" id="fileTable"><thead><tr><th>Patient</th><th>Title</th><th>Type</th><th>Date</th><th></th></tr></thead><tbody><?php foreach ($records as $r): ?><tr><td><?= e($r['full_name']) ?></td><td><?= e($r['title']) ?></td><td><?= e($r['file_type']) ?></td><td><?= e($r['created_at']) ?></td><td><a class="btn btn-sm btn-outline-primary" target="_blank" href="<?= APP_URL ?>/<?= e($r['file_path']) ?>">Preview</a></td></tr><?php endforeach; ?></tbody></table></div></div></div>
</div>
<?php require __DIR__ . '/../../templates/footer.php'; ?>

