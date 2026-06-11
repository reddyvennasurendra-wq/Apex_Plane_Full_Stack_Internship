<?php
// Set error reporting
error_reporting(E_ALL);
ini_set('display_errors', '0');

header('Content-Type: application/json');

session_start();
session_destroy();

// Clear remember me cookie if exists
if (isset($_COOKIE['remember_token'])) {
    setcookie('remember_token', '', time() - 3600, '/');
}

echo json_encode(['success' => true]);
?>