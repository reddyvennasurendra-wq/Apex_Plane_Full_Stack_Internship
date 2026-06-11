<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', ''); // Leave empty for XAMPP
define('DB_NAME', 'apex_auth_system');

// Try to create connection (don't pass DB_NAME yet in case database doesn't exist)
$conn = @mysqli_connect(DB_HOST, DB_USER, DB_PASS);

// Check connection
if (!$conn) {
    error_log("Database connection failed: " . mysqli_connect_error());
} else {
    // Now try to select the database
    if (!@mysqli_select_db($conn, DB_NAME)) {
        error_log("Database '" . DB_NAME . "' not found: " . mysqli_error($conn));
        // Connection is OK but database doesn't exist
        // The calling script will check $conn and handle this
    } else {
        // Set charset to UTF-8
        mysqli_set_charset($conn, 'utf8mb4');
    }
}
?>


