<?php
// Set error reporting
error_reporting(E_ALL);
ini_set('display_errors', '0');

require_once 'config.php';

header('Content-Type: application/json');

// Verify database connection
if (!$conn) {
    echo json_encode([
        'success' => false,
        'message' => 'Database connection failed: ' . mysqli_connect_error()
    ]);
    exit();
}

// Create tables if they don't exist
$createUsersTable = "
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(120) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    remember_token VARCHAR(255),
    is_active BOOLEAN DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)
";

$createLoginHistoryTable = "
CREATE TABLE IF NOT EXISTS login_history (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    ip_address VARCHAR(45),
    user_agent TEXT,
    login_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
)
";

try {
    if (!mysqli_query($conn, $createUsersTable)) {
        throw new Exception("Error creating users table: " . mysqli_error($conn));
    }
    
    if (!mysqli_query($conn, $createLoginHistoryTable)) {
        throw new Exception("Error creating login_history table: " . mysqli_error($conn));
    }
    
    echo json_encode([
        'success' => true,
        'message' => 'Database tables created successfully!'
    ]);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Setup error: ' . $e->getMessage()
    ]);
}

mysqli_close($conn);
?>
