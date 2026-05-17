<?php
require_once __DIR__ . '/includes/functions.php';
$user = require_login();
$pageTitle = 'Profile';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $stmt = db()->prepare('UPDATE users SET name = ?, phone = ?, locale = ? WHERE id = ?');
    $stmt->execute([$_POST['name'], $_POST['phone'], $_POST['locale'], $user['id']]);
    log_activity('Updated profile', 'users', (int) $user['id']);
    $message = 'Profile updated.';
    $user = current_user();
}
require __DIR__ . '/templates/header.php';
?>
<form class="panel" method="post">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <div class="panel-title"><h2>Profile Settings</h2><span class="badge-soft"><?= e($user['role_name']) ?></span></div>
    <?php if ($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
    <div class="row g-3">
        <div class="col-md-6"><label class="form-label">Name</label><input class="form-control" name="name" value="<?= e($user['name']) ?>"></div>
        <div class="col-md-6"><label class="form-label">Email</label><input class="form-control" value="<?= e($user['email']) ?>" disabled></div>
        <div class="col-md-6"><label class="form-label">Phone</label><input class="form-control" name="phone" value="<?= e($user['phone']) ?>"></div>
        <div class="col-md-6"><label class="form-label">Language</label><select class="form-select" name="locale"><option value="en">English</option><option value="sw">Swahili</option><option value="ar">Arabic</option></select></div>
    </div>
    <button class="btn btn-primary mt-4">Save Changes</button>
</form>
<?php require __DIR__ . '/templates/footer.php'; ?>

