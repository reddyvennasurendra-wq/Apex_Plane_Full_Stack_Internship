<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', ''); // Set your MySQL password
define('DB_NAME', 'portfolio_db');

// Site configuration
define('SITE_NAME', 'My Portfolio');
define('SITE_URL', 'http://localhost/portfolio/');

// Error reporting (turn off in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start session for user management
session_start();
?>