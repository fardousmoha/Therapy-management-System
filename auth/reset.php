<?php
require_once __DIR__ . '/../includes/functions.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $stmt = db()->prepare('SELECT id FROM users WHERE reset_token = ? AND reset_expires_at > NOW() LIMIT 1');
    $stmt->execute([$_POST['token'] ?? '']);
    $user = $stmt->fetch();
    if ($user && strlen((string) $_POST['password']) >= 8) {
        $update = db()->prepare('UPDATE users SET password_hash = ?, reset_token = NULL, reset_expires_at = NULL WHERE id = ?');
        $update->execute([password_hash((string) $_POST['password'], PASSWORD_DEFAULT), $user['id']]);
        $message = 'Password updated. You can sign in now.';
    } else {
        $message = 'Invalid token or password.';
    }
}
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Reset Password</title><script>tailwind = { config: { corePlugins: { preflight: false } } };</script><script src="https://cdn.tailwindcss.com"></script><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="<?= APP_URL ?>/assets/css/style.css" rel="stylesheet"></head><body class="auth-page antialiased selection:bg-teal-100 selection:text-slate-900"><form class="auth-card" method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><h1 class="h3 fw-bold">Choose new password</h1><?php if ($message): ?><div class="alert alert-info"><?= e($message) ?></div><?php endif; ?><input class="form-control mb-3" name="token" value="<?= e($_GET['token'] ?? '') ?>" placeholder="Reset token" required><input class="form-control mb-3" type="password" name="password" placeholder="New password" required><button class="btn btn-primary w-100">Update password</button></form></body></html>
