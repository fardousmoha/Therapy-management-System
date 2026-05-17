<?php
require_once __DIR__ . '/../includes/functions.php';
log_activity('Logged out', 'auth', $_SESSION['user_id'] ?? null);
$_SESSION = [];
session_destroy();
redirect(APP_URL . '/auth/login.php');

