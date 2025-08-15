<?php
// Database configuration
require_once 'config.php';

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $created_at = date('Y-m-d H:i:s');
    
    // Validate inputs
    $errors = [];
    
    if (empty($name)) {
        $errors[] = 'Name is required.';
    }
    
    if (empty($email)) {
        $errors[] = 'Email is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    
    if (empty($message)) {
        $errors[] = 'Message is required.';
    }
    
    // If no errors, save to database
    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO contacts (name, email, subject, message, ip_address, created_at) 
                                  VALUES (:name, :email, :subject, :message, :ip_address, :created_at)");
            
            $stmt->execute([
                ':name' => $name,
                ':email' => $email,
                ':subject' => $subject,
                ':message' => $message,
                ':ip_address' => $ip_address,
                ':created_at' => $created_at
            ]);
            
            // Send email notification
            $to = 'info@greatcollins.tech';
            $email_subject = 'New Contact Form Submission: ' . $subject;
            $email_body = "You have received a new message from your website contact form.\n\n".
                         "Name: $name\n".
                         "Email: $email\n".
                         "Subject: $subject\n".
                         "Message:\n$message";
            $headers = "From: $email";
            
            mail($to, $email_subject, $email_body, $headers);
            
            // Return success response
            echo json_encode([
                'status' => 'success',
                'message' => 'Thank you for your message. We will get back to you soon!'
            ]);
            exit;
            
        } catch (PDOException $e) {
            $errors[] = 'Database error: ' . $e->getMessage();
        }
    }
    
    // Return error response
    echo json_encode([
        'status' => 'error',
        'message' => implode('<br>', $errors)
    ]);
    exit;
}

// If not a POST request, redirect to home
header('Location: index.html');
exit;
?>