<?php
// Start output buffering and error suppression
ob_start();
error_reporting(E_ALL);
ini_set('display_errors', '0');

require_once 'config.php';
session_start();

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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['remember']) ? true : false;
    
    $errors = [];
    
    // Validate input
    if (empty($email)) {
        $errors['email'] = 'Email is required';
    }
    
    if (empty($password)) {
        $errors['password'] = 'Password is required';
    }
    
    if (!empty($errors)) {
        echo json_encode(['success' => false, 'errors' => $errors]);
        exit();
    }
    
    // Check user in database
    $stmt = mysqli_prepare($conn, "SELECT id, first_name, last_name, email, password FROM users WHERE email = ? AND is_active = 1");
    
    if (!$stmt) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . mysqli_error($conn)]);
        mysqli_close($conn);
        exit();
    }
    
    mysqli_stmt_bind_param($stmt, "s", $email);
    
    if (!mysqli_stmt_execute($stmt)) {
        echo json_encode(['success' => false, 'message' => 'Query error: ' . mysqli_stmt_error($stmt)]);
        mysqli_stmt_close($stmt);
        mysqli_close($conn);
        exit();
    }
    
    $result = mysqli_stmt_get_result($stmt);
    
    if ($user = mysqli_fetch_assoc($result)) {
        // Verify password
        if (password_verify($password, $user['password'])) {
            // Login successful
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
            $_SESSION['user_email'] = $user['email'];
            
            // Set remember me cookie (30 days)
            if ($remember) {
                $token = bin2hex(random_bytes(32));
                setcookie('remember_token', $token, time() + (86400 * 30), "/");
                
                // Save token to database (optional - ignore errors)
                $updateStmt = mysqli_prepare($conn, "UPDATE users SET remember_token = ? WHERE id = ?");
                if ($updateStmt) {
                    mysqli_stmt_bind_param($updateStmt, "si", $token, $user['id']);
                    mysqli_stmt_execute($updateStmt);
                    mysqli_stmt_close($updateStmt);
                }
            }
            
            // Record login history (optional - ignore errors if table doesn't exist)
            $ip = $_SERVER['REMOTE_ADDR'];
            $userAgent = $_SERVER['HTTP_USER_AGENT'];
            $historyStmt = mysqli_prepare($conn, "INSERT INTO login_history (user_id, ip_address, user_agent) VALUES (?, ?, ?)");
            if ($historyStmt) {
                mysqli_stmt_bind_param($historyStmt, "iss", $user['id'], $ip, $userAgent);
                @mysqli_stmt_execute($historyStmt);
                mysqli_stmt_close($historyStmt);
            }
            
            echo json_encode([
                'success' => true, 
                'message' => 'Login successful!',
                'user' => [
                    'name' => $_SESSION['user_name'],
                    'email' => $_SESSION['user_email']
                ]
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid password']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'User not found']);
    }
    
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>