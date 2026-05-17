<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/module_config.php';

$user = require_login();
verify_csrf();

$module = (string) ($_POST['module'] ?? '');
$action = (string) ($_POST['action'] ?? '');
$config = $MODULES[$module] ?? null;

if (!$config) {
    json_response(['ok' => false, 'message' => 'Unknown module.'], 404);
}

if (!can_manage($config['table'], $user) && $user['role_name'] !== 'Admin') {
    json_response(['ok' => false, 'message' => 'Permission denied.'], 403);
}

try {
    if ($action === 'delete') {
        $id = (int) ($_POST['id'] ?? 0);
        $stmt = db()->prepare('DELETE FROM ' . $config['table'] . ' WHERE id = ?');
        $stmt->execute([$id]);
        log_activity('Deleted record', $config['table'], $id);
        json_response(['ok' => true, 'message' => 'Record deleted.']);
    }

    if (!in_array($action, ['create', 'update'], true)) {
        json_response(['ok' => false, 'message' => 'Unsupported action.'], 422);
    }

    $columns = [];
    $values = [];
    foreach ($config['fields'] as $field => $meta) {
        $value = trim((string) ($_POST[$field] ?? ''));
        if (!empty($meta['required']) && $value === '') {
            json_response(['ok' => false, 'message' => $meta['label'] . ' is required.'], 422);
        }
        if (($meta['type'] ?? '') === 'email' && $value !== '' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
            json_response(['ok' => false, 'message' => 'Use a valid email address.'], 422);
        }
        $columns[] = $field;
        $values[] = $value !== '' ? $value : null;
    }

    if ($action === 'update') {
        $id = (int) ($_POST['id'] ?? 0);
        $assignments = implode(', ', array_map(static fn ($column) => $column . ' = ?', $columns));
        $stmt = db()->prepare('UPDATE ' . $config['table'] . ' SET ' . $assignments . ' WHERE id = ?');
        $stmt->execute([...$values, $id]);
        log_activity('Updated record', $config['table'], $id);
        json_response(['ok' => true, 'message' => 'Record updated.', 'id' => $id]);
    }

    $placeholders = implode(', ', array_fill(0, count($columns), '?'));
    $sql = 'INSERT INTO ' . $config['table'] . ' (' . implode(', ', $columns) . ') VALUES (' . $placeholders . ')';
    $stmt = db()->prepare($sql);
    $stmt->execute($values);
    $id = (int) db()->lastInsertId();
    log_activity('Created record', $config['table'], $id);
    json_response(['ok' => true, 'message' => 'Record saved.', 'id' => $id]);
} catch (Throwable $e) {
    json_response(['ok' => false, 'message' => 'Database error: ' . $e->getMessage()], 500);
}
