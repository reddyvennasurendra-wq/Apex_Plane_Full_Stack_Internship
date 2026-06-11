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
        'available' => true,
        'message' => 'Database check unavailable'
    ]);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    
    if (empty($email)) {
        echo json_encode(['available' => false, 'error' => 'Email is required']);
        exit();
    }
    
    $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
    
    if (!$stmt) {
        // Table might not exist yet, return available
        echo json_encode(['available' => true]);
        mysqli_close($conn);
        exit();
    }
    
    mysqli_stmt_bind_param($stmt, "s", $email);
    
    if (!mysqli_stmt_execute($stmt)) {
        // Table might not exist yet, return available
        echo json_encode(['available' => true]);
        mysqli_stmt_close($stmt);
        mysqli_close($conn);
        exit();
    }
    
    mysqli_stmt_store_result($stmt);
    
    $available = mysqli_stmt_num_rows($stmt) === 0;
    
    echo json_encode(['available' => $available]);
    
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
} else {
    echo json_encode(['available' => false, 'error' => 'Invalid request method']);
}
?>