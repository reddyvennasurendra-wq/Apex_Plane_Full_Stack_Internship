<?php
// Error handler wrapper - include this in all PHP files
error_reporting(E_ALL);
ini_set('display_errors', '0');

// Set error handler to output JSON
set_error_handler(function($errno, $errstr, $errfile, $errline) {
    // Only log errors related to database/config
    if (strpos($errfile, 'config.php') !== false || strpos($errfile, 'register.php') !== false || strpos($errfile, 'login.php') !== false) {
        error_log("[$errno] $errstr in $errfile on line $errline");
    }
    return true;
});

// Set exception handler
set_exception_handler(function($exception) {
    http_response_code(500);
    header('Content-Type: application/json');
    echo json_encode([
        'success' => false,
        'message' => 'Server error: ' . $exception->getMessage()
    ]);
    exit();
});

// Shutdown handler to catch fatal errors
register_shutdown_function(function() {
    $error = error_get_last();
    if ($error !== null && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR])) {
        http_response_code(500);
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'message' => 'Fatal error: ' . $error['message'] . ' in ' . $error['file'] . ':' . $error['line']
        ]);
    }
});
?>
