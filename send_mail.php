<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars(trim($_POST['name']));
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $subject = htmlspecialchars(trim($_POST['subject']));
    $message = htmlspecialchars(trim($_POST['message']));

    if (empty($name) || empty($email) || empty($message)) {
        echo "Please fill in all required fields.";
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)");

    if ($stmt === false) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("ssss", $name, $email, $subject, $message);

    if ($stmt->execute()) {
        // Email sending skipped in local XAMPP setup
        // $adminEmail = "info@greatcollins.tech";
        // $mailSubject = !empty($subject) ? $subject : "New Contact Message from Website";
        // $mailBody = "You have received a new message:\n\n";
        // $mailBody .= "Name: $name\nEmail: $email\n\nMessage:\n$message\n";
        // $headers = "From: $name <$email>\r\nReply-To: $email";

        // mail($adminEmail, $mailSubject, $mailBody, $headers); // Commented out

        echo "Message saved successfully!";
    } else {
        echo "Error saving message: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Invalid request method.";
}
?>
<?php


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars(trim($_POST['name']));
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $subject = htmlspecialchars(trim($_POST['subject']));
    $message = htmlspecialchars(trim($_POST['message']));

    if (empty($name) || empty($email) || empty($message)) {
        echo "Please fill in all required fields.";
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)");

    if ($stmt === false) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("ssss", $name, $email, $subject, $message);

    if ($stmt->execute()) {
        echo "<div style='
                font-family: Poppins, sans-serif;
                text-align: center;
                margin-top: 100px;
                font-size: 18px;
                color: green;
            '>Message sent successfully!...</div>";
        
        // Redirect to index.php after 3 seconds
        header("refresh:2;url=index.php");
        exit;
    } else {
        echo "Error saving message: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Invalid request method.";
}
?>

