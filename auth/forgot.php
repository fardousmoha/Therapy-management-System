<?php
require_once __DIR__ . '/../includes/functions.php';
$sent = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
    if ($email) {
        $token = bin2hex(random_bytes(32));
        $stmt = db()->prepare('UPDATE users SET reset_token = ?, reset_expires_at = DATE_ADD(NOW(), INTERVAL 30 MINUTE) WHERE email = ?');
        $stmt->execute([$token, $email]);
    }
    $sent = true;
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Forgot Password</title><script>tailwind = { config: { corePlugins: { preflight: false } } };</script><script src="https://cdn.tailwindcss.com"></script><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="<?= APP_URL ?>/assets/css/style.css" rel="stylesheet"></head>
<body class="auth-page antialiased selection:bg-teal-100 selection:text-slate-900"><form class="auth-card" method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><h1 class="h3 fw-bold">Reset password</h1><p class="text-secondary">Enter your account email. In production, connect this to your mail provider.</p><?php if ($sent): ?><div class="alert alert-success">If the email exists, a reset token has been generated in the database.</div><?php endif; ?><input class="form-control mb-3" type="email" name="email" placeholder="Email address" required><button class="btn btn-primary w-100">Send reset link</button><p class="mt-4 mb-0 text-center"><a href="<?= APP_URL ?>/auth/login.php">Back to login</a></p></form></body></html>
