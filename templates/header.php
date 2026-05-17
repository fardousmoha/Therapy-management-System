<?php
$user = $user ?? require_login();
$pageTitle = $pageTitle ?? APP_NAME;
?>
<!doctype html>
<html lang="en" data-theme="<?= e($_COOKIE['theme'] ?? 'light') ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <title><?= e($pageTitle) ?> - <?= APP_NAME ?></title>
    <script>tailwind = { config: { corePlugins: { preflight: false } } };</script>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/2.0.8/css/dataTables.bootstrap5.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="<?= APP_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body class="antialiased selection:bg-teal-100 selection:text-slate-900">
<div class="app-shell">
    <?php require __DIR__ . '/sidebar.php'; ?>
    <main class="main-panel">
        <?php require __DIR__ . '/topbar.php'; ?>
        <section class="content-wrap">
