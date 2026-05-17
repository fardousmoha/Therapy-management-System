<?php
require_once __DIR__ . '/../includes/functions.php';
if (current_user()) redirect(APP_URL . '/dashboard.php');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
    $password = (string) ($_POST['password'] ?? '');
    $stmt = db()->prepare('SELECT users.*, roles.name AS role_name FROM users JOIN roles ON roles.id = users.role_id WHERE email = ? AND users.status = "Active" LIMIT 1');
    $stmt->execute([$email]);
    $found = $stmt->fetch();

    if ($found && password_verify($password, $found['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $found['id'];
        if (!empty($_POST['remember'])) {
            setcookie('remember_email', $found['email'], time() + 60 * 60 * 24 * 30, '/', '', false, true);
        }
        log_activity('Logged in', 'auth', (int) $found['id']);
        redirect(APP_URL . '/dashboard.php');
    }
    $error = 'Invalid email or password.';
}
?>
<!doctype html><html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login - <?= APP_NAME ?></title>
<script>tailwind = { config: { corePlugins: { preflight: false } } };</script>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
<link href="<?= APP_URL ?>/assets/css/style.css" rel="stylesheet">
</head><body class="auth-page antialiased selection:bg-teal-100 selection:text-slate-900">
<form class="auth-card" method="post">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <div class="auth-logo"><i class="fa-solid fa-spa fa-xl"></i></div>
    <h1 class="h3 fw-bold">Welcome back</h1>
    <p class="text-secondary">Sign in to manage appointments, sessions, billing, and records.</p>
    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
    <label class="form-label">Email</label>
    <input class="form-control mb-3" type="email" name="email" value="<?= e($_COOKIE['remember_email'] ?? 'admin@theracare.test') ?>" required>
    <label class="form-label">Password</label>
    <input class="form-control mb-3" type="password" name="password" value="Admin@123" required>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <label class="form-check"><input class="form-check-input" type="checkbox" name="remember"> <span class="form-check-label">Remember me</span></label>
        <a href="<?= APP_URL ?>/auth/forgot.php">Forgot password?</a>
    </div>
    <button class="btn btn-primary w-100 py-2" type="submit">Login</button>
    <p class="mt-4 mb-0 text-center">New clinic user? <a href="<?= APP_URL ?>/auth/register.php">Create account</a></p>
</form>
</body></html>
