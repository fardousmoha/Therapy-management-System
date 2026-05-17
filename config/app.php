<?php
declare(strict_types=1);

const APP_NAME = 'Serena Therapy Management';
const APP_URL = 'http://localhost/therapy%20management%20sys';
const DEFAULT_LOCALE = 'en';

date_default_timezone_set('Africa/Nairobi');

ini_set('session.cookie_httponly', '1');
ini_set('session.cookie_samesite', 'Lax');
ini_set('session.use_strict_mode', '1');

if (session_status() === PHP_SESSION_NONE) {
    session_name('therapy_mgmt_session');
    session_start();
}
