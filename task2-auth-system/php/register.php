<?php
// Start output buffering and error suppression
ob_start();
error_reporting(E_ALL);
ini_set('display_errors', '0');

require_once 'config.php';

header('Content-Type: application/json');

// Clean any output that might have been generated
ob_clean();

// Verify database connection
if (!$conn) {
    echo json_encode([
        'success' => false,
        'message' => 'Database connection failed'
    ]);
    ob_end_flush();
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    ob_end_flush();
    exit();
}

$firstName = trim($_POST['firstName'] ?? '');
$lastName = trim($_POST['lastName'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$confirmPassword = $_POST['confirmPassword'] ?? '';

$errors = [];

// Validation
if (empty($firstName)) {
    $errors['firstName'] = 'First name is required';
} elseif (strlen($firstName) < 2) {
    $errors['firstName'] = 'First name must be at least 2 characters';
}

if (empty($lastName)) {
    $errors['lastName'] = 'Last name is required';
}

if (empty($email)) {
    $errors['email'] = 'Email is required';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Please enter a valid email address';
} else {
    // Check if email already exists
    $checkStmt = @mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
    if ($checkStmt) {
        @mysqli_stmt_bind_param($checkStmt, "s", $email);
        @mysqli_stmt_execute($checkStmt);
        @mysqli_stmt_store_result($checkStmt);
        
        if (@mysqli_stmt_num_rows($checkStmt) > 0) {
            $errors['email'] = 'Email already registered';
        }
        @mysqli_stmt_close($checkStmt);
    }
}

if (empty($password)) {
    $errors['password'] = 'Password is required';
} elseif (strlen($password) < 8) {
    $errors['password'] = 'Password must be at least 8 characters';
}

if ($password !== $confirmPassword) {
    $errors['confirmPassword'] = 'Passwords do not match';
}

if (!empty($errors)) {
    echo json_encode(['success' => false, 'errors' => $errors]);
    ob_end_flush();
    @mysqli_close($conn);
    exit();
}

// Hash password and insert user
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$stmt = @mysqli_prepare($conn, "INSERT INTO users (first_name, last_name, email, password) VALUES (?, ?, ?, ?)");

if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'Database error']);
    ob_end_flush();
    @mysqli_close($conn);
    exit();
}

@mysqli_stmt_bind_param($stmt, "ssss", $firstName, $lastName, $email, $hashedPassword);

if (@mysqli_stmt_execute($stmt)) {
    // Success!
    echo json_encode(['success' => true, 'message' => 'Registration successful! Please login.']);
} else {
    // Failed to insert
    echo json_encode(['success' => false, 'message' => 'Registration failed. Email might already exist.']);
}

@mysqli_stmt_close($stmt);
@mysqli_close($conn);
ob_end_flush();
?>

