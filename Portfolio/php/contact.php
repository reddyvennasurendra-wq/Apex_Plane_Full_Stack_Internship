<?php
require_once 'db.php';

// Set response header to JSON
header('Content-Type: application/json');

// Check if request method is POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Get and sanitize input data
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    // Validation array
    $errors = [];
    
    // Validate name
    if (empty($name)) {
        $errors['name'] = 'Name is required';
    } elseif (strlen($name) < 2) {
        $errors['name'] = 'Name must be at least 2 characters';
    }
    
    // Validate email
    if (empty($email)) {
        $errors['email'] = 'Email is required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address';
    }
    
    // Validate subject
    if (empty($subject)) {
        $errors['subject'] = 'Subject is required';
    }
    
    // Validate message
    if (empty($message)) {
        $errors['message'] = 'Message is required';
    } elseif (strlen($message) < 10) {
        $errors['message'] = 'Message must be at least 10 characters';
    }
    
    // If no errors, save to database
    if (empty($errors)) {
        $db = getDB();
        
        // Prepare SQL statement to prevent SQL injection
        $stmt = mysqli_prepare($db, "INSERT INTO contacts (name, email, subject, message) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $subject, $message);
        
        if (mysqli_stmt_execute($stmt)) {
            // Send email notification (optional)
            $to = "admin@portfolio.com";
            $email_subject = "New Contact Form Submission: $subject";
            $email_body = "Name: $name\nEmail: $email\n\nMessage:\n$message";
            $headers = "From: $email";
            
            // Uncomment to send email
            // mail($to, $email_subject, $email_body, $headers);
            
            echo json_encode([
                'success' => true,
                'message' => 'Thank you for your message! We will get back to you soon.'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Database error. Please try again later.'
            ]);
        }
        
        mysqli_stmt_close($stmt);
    } else {
        echo json_encode([
            'success' => false,
            'errors' => $errors
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method'
    ]);
}
?>