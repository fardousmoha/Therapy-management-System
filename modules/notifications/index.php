<?php
require_once __DIR__ . '/../../includes/functions.php';
$user = require_login();
$pageTitle = 'Notifications';
$notes = db()->query('SELECT * FROM notifications ORDER BY created_at DESC LIMIT 100')->fetchAll();
require __DIR__ . '/../../templates/header.php';
?>
<div class="panel">
    <div class="panel-title"><h2>Clinic Alerts</h2><span class="badge-soft"><?= count($notes) ?> messages</span></div>
    <?php foreach ($notes as $note): ?>
        <div class="d-flex gap-3 border-bottom py-3"><i class="fa-regular fa-bell text-primary mt-1"></i><div><strong><?= e($note['title']) ?></strong><p class="text-secondary mb-1"><?= e($note['message']) ?></p><small><?= e($note['created_at']) ?></small></div></div>
    <?php endforeach; ?>
</div>
<?php require __DIR__ . '/../../templates/footer.php'; ?>

