<?php
header('Content-Type: application/json');

// Test database connection and setup
$errors = [];
$warnings = [];
$success = [];

// 1. Test database connection
require_once 'config.php';

if (!$conn) {
    $errors[] = "Database connection failed: " . mysqli_connect_error();
} else {
    $success[] = "Database connection successful";
}

// 2. Check if database exists and select it
if ($conn && !mysqli_select_db($conn, 'apex_auth_system')) {
    $errors[] = "Database 'apex_auth_system' not found or not accessible";
} else if ($conn) {
    $success[] = "Database 'apex_auth_system' selected";
}

// 3. Check if users table exists
if ($conn) {
    $tableCheck = mysqli_query($conn, "SHOW TABLES LIKE 'users'");
    if ($tableCheck && mysqli_num_rows($tableCheck) > 0) {
        $success[] = "Table 'users' exists";
        
        // Check table structure
        $columnsResult = mysqli_query($conn, "DESCRIBE users");
        $columns = [];
        while ($row = mysqli_fetch_assoc($columnsResult)) {
            $columns[] = $row['Field'];
        }
        
        $requiredColumns = ['id', 'first_name', 'last_name', 'email', 'password'];
        foreach ($requiredColumns as $col) {
            if (in_array($col, $columns)) {
                $success[] = "Column '$col' exists in users table";
            } else {
                $errors[] = "Column '$col' missing from users table";
            }
        }
    } else {
        $warnings[] = "Table 'users' does not exist - please run setup.php first";
    }
}

// 4. Check if login_history table exists
if ($conn) {
    $tableCheck = mysqli_query($conn, "SHOW TABLES LIKE 'login_history'");
    if ($tableCheck && mysqli_num_rows($tableCheck) > 0) {
        $success[] = "Table 'login_history' exists";
    } else {
        $warnings[] = "Table 'login_history' does not exist (optional)";
    }
}

// 5. Test creating a user (dummy test)
if ($conn && mysqli_select_db($conn, 'apex_auth_system')) {
    $testEmail = 'test_' . time() . '@example.com';
    $testPassword = password_hash('test123', PASSWORD_DEFAULT);
    
    $stmt = mysqli_prepare($conn, "INSERT INTO users (first_name, last_name, email, password) VALUES (?, ?, ?, ?)");
    if ($stmt) {
        $firstName = "Test";
        $lastName = "User";
        mysqli_stmt_bind_param($stmt, "ssss", $firstName, $lastName, $testEmail, $testPassword);
        
        if (mysqli_stmt_execute($stmt)) {
            $success[] = "Test insert successful - database write operations work";
            $userId = mysqli_insert_id($conn);
            
            // Clean up test user
            $deleteStmt = mysqli_prepare($conn, "DELETE FROM users WHERE id = ?");
            mysqli_stmt_bind_param($deleteStmt, "i", $userId);
            mysqli_stmt_execute($deleteStmt);
        } else {
            $errors[] = "Test insert failed: " . mysqli_stmt_error($stmt);
        }
        mysqli_stmt_close($stmt);
    } else {
        $errors[] = "Failed to prepare test statement: " . mysqli_error($conn);
    }
}

// 6. Check PHP version
$success[] = "PHP version: " . phpversion();

// 7. Check error reporting
$errors_before = ini_get('display_errors');
$success[] = "Error display: " . ($errors_before ? "Enabled" : "Disabled");

// Build response
$response = [
    'status' => empty($errors) ? 'OK' : 'ERROR',
    'success_count' => count($success),
    'error_count' => count($errors),
    'warning_count' => count($warnings),
    'checks' => [
        'success' => $success,
        'errors' => $errors,
        'warnings' => $warnings
    ]
];

// Add setup instructions if tables don't exist
if (!empty($warnings)) {
    $response['setup_instructions'] = [
        'step1' => 'Open phpMyAdmin: http://localhost/phpmyadmin',
        'step2' => 'Create database named "apex_auth_system"',
        'step3' => 'Run the SQL setup script',
        'step4' => 'Or navigate to: http://localhost/task2-auth-system/php/setup.php to auto-create tables'
    ];
}

echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);

mysqli_close($conn);
?>
