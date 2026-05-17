<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';

$message = '';
$ok = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $schema = file_get_contents(__DIR__ . '/database/schema.sql');
        if ($schema === false) {
            throw new RuntimeException('Could not read database/schema.sql.');
        }

        server_db()->exec($schema);
        $ok = true;
        $message = 'Database installed successfully. You can now log in.';
    } catch (Throwable $exception) {
        $message = $exception->getMessage();
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Install - Serena Therapy Management</title>
    <script>tailwind = { config: { corePlugins: { preflight: false } } };</script>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= APP_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body class="auth-page antialiased selection:bg-teal-100 selection:text-slate-900">
    <main class="auth-card">
        <h1 class="h3 fw-bold">Install database</h1>
        <p class="text-secondary">This will create the `therapy_management` database and load the demo clinic data.</p>
        <?php if ($message): ?>
            <div class="alert alert-<?= $ok ? 'success' : 'danger' ?>"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>
        <?php if ($ok): ?>
            <a class="btn btn-primary w-100" href="<?= APP_URL ?>/auth/login.php">Go to login</a>
        <?php else: ?>
            <form method="post">
                <button class="btn btn-primary w-100" type="submit">Create database now</button>
            </form>
        <?php endif; ?>
        <p class="small text-secondary mt-3 mb-0">Default login: admin@theracare.test / Admin@123</p>
    </main>
</body>
</html>
