<?php
require_once __DIR__ . '/../includes/functions.php';
$roles = db()->query("SELECT id, name FROM roles WHERE name <> 'Admin' ORDER BY name")->fetchAll();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim((string) $_POST['name']);
    $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
    $password = (string) $_POST['password'];
    $roleId = (int) $_POST['role_id'];

    if (!$email || strlen($password) < 8) {
        $error = 'Use a valid email and at least 8 password characters.';
    } else {
        $stmt = db()->prepare('INSERT INTO users (role_id, name, email, password_hash, phone, status) VALUES (?, ?, ?, ?, ?, "Active")');
        $stmt->execute([$roleId, $name, $email, password_hash($password, PASSWORD_DEFAULT), $_POST['phone'] ?? '']);
        redirect(APP_URL . '/auth/login.php');
    }
}
?>
<!doctype html><html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Register - <?= APP_NAME ?></title>
<script>tailwind = { config: { corePlugins: { preflight: false } } };</script>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="<?= APP_URL ?>/assets/css/style.css" rel="stylesheet">
</head><body class="auth-page antialiased selection:bg-teal-100 selection:text-slate-900">
<form class="auth-card" method="post">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <h1 class="h3 fw-bold">Create account</h1>
    <p class="text-secondary">Register a secure clinic workspace profile.</p>
    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
    <input class="form-control mb-3" name="name" placeholder="Full name" required>
    <input class="form-control mb-3" type="email" name="email" placeholder="Email" required>
    <input class="form-control mb-3" name="phone" placeholder="Phone">
    <select class="form-select mb-3" name="role_id" required><?php foreach ($roles as $role): ?><option value="<?= (int) $role['id'] ?>"><?= e($role['name']) ?></option><?php endforeach; ?></select>
    <input class="form-control mb-4" type="password" name="password" placeholder="Password" required>
    <button class="btn btn-primary w-100" type="submit">Register</button>
    <p class="mt-4 mb-0 text-center"><a href="<?= APP_URL ?>/auth/login.php">Back to login</a></p>
</form>
</body></html>
