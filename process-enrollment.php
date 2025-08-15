<?php
// Database configuration - replace with your actual credentials
require 'config.php';
// process-enrollment.php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);
ini_set('error_log', 'php_errors.log');

header('Content-Type: application/json');




// Check connection
if ($conn->connect_error) {
    die(json_encode([
        'success' => false,
        'message' => 'Database connection failed',
        'error' => $conn->connect_error
    ]));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate required fields
    $required = ['program_name', 'full_name', 'email', 'phone', 'education', 'experience', 'payment'];
    $missing = array_diff($required, array_keys($_POST));
    
    if (!empty($missing)) {
        http_response_code(400);
        die(json_encode([
            'success' => false,
            'message' => 'Missing required fields',
            'missing_fields' => array_values($missing)
        ]));
    }

    // Prepare data - using real_escape_string for basic sanitization
    $program_name = $conn->real_escape_string($_POST['program_name']);
    $full_name = $conn->real_escape_string($_POST['full_name']);
    $email = $conn->real_escape_string($_POST['email']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $education = $conn->real_escape_string($_POST['education']);
    $experience = $conn->real_escape_string($_POST['experience']);
    $goals = isset($_POST['goals']) ? $conn->real_escape_string($_POST['goals']) : null;
    $payment = $conn->real_escape_string($_POST['payment']);
    $ip_address = $conn->real_escape_string($_SERVER['REMOTE_ADDR']);

    // Using prepared statement for better security
    $stmt = $conn->prepare("INSERT INTO enrollments (
        program_name, full_name, email, phone, 
        education_level, experience_level, 
        learning_goals, payment_option, ip_address
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

    if ($stmt === false) {
        die(json_encode([
            'success' => false,
            'message' => 'Failed to prepare statement',
            'error' => $conn->error
        ]));
    }

    $stmt->bind_param("sssssssss", 
        $program_name, $full_name, $email, $phone,
        $education, $experience, $goals, $payment, $ip_address
    );

    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'Enrollment successful!'
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Database error occurred',
            'error' => $stmt->error
        ]);
    }

    $stmt->close();
} else {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method'
    ]);
}

$conn->close();
?>