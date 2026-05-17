<?php
require_once __DIR__ . '/../includes/functions.php';
$user = require_role(['Admin', 'Doctor', 'Therapist', 'Receptionist']);
$type = $_GET['type'] ?? 'patients';
$allowed = ['patients' => 'patients', 'invoices' => 'invoices', 'appointments' => 'appointments'];
$table = $allowed[$type] ?? 'patients';
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="' . $table . '-' . date('Ymd') . '.csv"');
$out = fopen('php://output', 'w');
$rows = db()->query('SELECT * FROM ' . $table . ' ORDER BY id DESC')->fetchAll();
if ($rows) {
    fputcsv($out, array_keys($rows[0]));
    foreach ($rows as $row) fputcsv($out, $row);
}
exit;

