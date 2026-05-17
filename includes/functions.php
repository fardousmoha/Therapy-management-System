<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(): void
{
    $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(419);
        exit('Invalid security token.');
    }
}

function current_user(): ?array
{
    if (empty($_SESSION['user_id'])) {
        return null;
    }

    $stmt = db()->prepare('SELECT users.*, roles.name AS role_name FROM users JOIN roles ON roles.id = users.role_id WHERE users.id = ? LIMIT 1');
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch() ?: null;
}

function require_login(): array
{
    $user = current_user();
    if (!$user) {
        redirect(APP_URL . '/auth/login.php');
    }
    return $user;
}

function require_role(array $roles): array
{
    $user = require_login();
    if (!in_array($user['role_name'], $roles, true)) {
        http_response_code(403);
        exit('You do not have permission to access this page.');
    }
    return $user;
}

function can_manage(string $module, array $user): bool
{
    if ($user['role_name'] === 'Admin') {
        return true;
    }

    $matrix = [
        'patients' => ['Doctor', 'Therapist', 'Receptionist'],
        'doctors' => ['Receptionist'],
        'therapists' => ['Receptionist'],
        'appointments' => ['Doctor', 'Therapist', 'Receptionist'],
        'therapy_sessions' => ['Therapist', 'Doctor'],
        'invoices' => ['Receptionist'],
        'payments' => ['Receptionist'],
        'medical_records' => ['Doctor', 'Therapist'],
    ];

    return in_array($user['role_name'], $matrix[$module] ?? [], true);
}

function log_activity(string $action, string $module, ?int $recordId = null): void
{
    if (empty($_SESSION['user_id'])) {
        return;
    }

    $stmt = db()->prepare('INSERT INTO activity_logs (user_id, action, module, record_id, ip_address, user_agent) VALUES (?, ?, ?, ?, ?, ?)');
    $stmt->execute([
        $_SESSION['user_id'],
        $action,
        $module,
        $recordId,
        $_SERVER['REMOTE_ADDR'] ?? '',
        substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255),
    ]);
}

function upload_file(string $field, string $folder = 'documents'): ?string
{
    if (empty($_FILES[$field]['name']) || $_FILES[$field]['error'] !== UPLOAD_ERR_OK) {
        return null;
    }

    $allowed = ['image/jpeg', 'image/png', 'image/webp', 'application/pdf'];
    $mime = mime_content_type($_FILES[$field]['tmp_name']);
    if (!in_array($mime, $allowed, true) || $_FILES[$field]['size'] > 8 * 1024 * 1024) {
        throw new RuntimeException('Only JPG, PNG, WebP, and PDF files up to 8MB are allowed.');
    }

    $dir = __DIR__ . '/../assets/uploads/' . $folder;
    if (!is_dir($dir)) {
        mkdir($dir, 0775, true);
    }

    $extension = pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION);
    $name = bin2hex(random_bytes(16)) . '.' . strtolower($extension);
    move_uploaded_file($_FILES[$field]['tmp_name'], $dir . '/' . $name);

    return 'assets/uploads/' . $folder . '/' . $name;
}

function json_response(array $payload, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($payload, JSON_THROW_ON_ERROR);
    exit;
}

function option_rows(string $table, string $labelColumn = 'name'): array
{
    $allowed = ['patients', 'doctors', 'therapists'];
    if (!in_array($table, $allowed, true)) {
        return [];
    }
    return db()->query("SELECT id, {$labelColumn} AS label FROM {$table} ORDER BY {$labelColumn}")->fetchAll();
}
