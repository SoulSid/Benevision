<?php
/** Amorçage commun à toutes les entrées (public + admin). */

if (!is_file(__DIR__ . '/config.php')) {
    // Pas encore installé : on tente de guider l'utilisateur.
    if (basename($_SERVER['SCRIPT_NAME'] ?? '') !== 'install.php') {
        header('Location: ' . dirname($_SERVER['SCRIPT_NAME'] ?? '/') . '/install.php');
        exit;
    }
}

if (is_file(__DIR__ . '/config.php')) {
    require __DIR__ . '/config.php';
}

if (defined('APP_ENV') && APP_ENV === 'dev') {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE);
    ini_set('display_errors', '0');
}

// Session sécurisée
$secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'secure'   => $secure,
    'httponly' => true,
    'samesite' => 'Lax',
]);
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require __DIR__ . '/db.php';
require __DIR__ . '/functions.php';
require __DIR__ . '/images.php';
require __DIR__ . '/auth.php';

// Racine web (dossier contenant index.php)
if (!defined('WEBROOT')) {
    define('WEBROOT', dirname(__DIR__));
}
if (!defined('UPLOAD_DIR')) {
    define('UPLOAD_DIR', WEBROOT . '/uploads');
}
