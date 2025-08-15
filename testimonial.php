<?php
include 'config.php';

// Only process form if submitted via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars(trim($_POST['name']));
    $role = htmlspecialchars(trim($_POST['role']));
    $company = htmlspecialchars(trim($_POST['company']));
    $message = htmlspecialchars(trim($_POST['message']));

    // Validate required fields
    if (empty($name) || empty($message) || empty($_FILES['image']['name'])) {
        $error = "Please fill all required fields.";
    } else {
        // Upload image
        $imageName = $_FILES['image']['name'];
        $imageTmp = $_FILES['image']['tmp_name'];
        $imageTarget = 'images/' . basename($imageName);
        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
        $imageFileType = strtolower(pathinfo($imageTarget, PATHINFO_EXTENSION));

        // Validate image
        if (!in_array($imageFileType, $allowedTypes)) {
            $error = "Only JPG, JPEG, PNG & GIF files are allowed.";
        } elseif ($_FILES['image']['size'] > 5000000) { // 5MB limit
            $error = "Image file is too large (max 5MB).";
        } elseif (move_uploaded_file($imageTmp, $imageTarget)) {
            $stmt = $conn->prepare("INSERT INTO testimonials (name, role, company, image, message) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $name, $role, $company, $imageName, $message);

            if ($stmt->execute()) {
                $success = "Thank you! Your testimonial has been submitted.";
            } else {
                $error = "Database error: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $error = "Failed to upload image.";
        }
    }
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Submit Testimonial | Great Collins Technologies</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .testimonial-form {
            max-width: 600px;
            margin: 40px auto;
            padding: 25px;
            background: #f9f9f9;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }
        .testimonial-form h2 {
            text-align: center;
            margin-bottom: 25px;
        }
        .testimonial-form input,
        .testimonial-form textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        .testimonial-form button {
            padding: 12px 25px;
            background-color: #007bff;
            color: white;
            font-size: 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        .testimonial-form button:hover {
            background-color: #0056b3;
        }
        .message {
            text-align: center;
            margin: 15px 0;
            padding: 10px;
            border-radius: 4px;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
        }
        .error {
            background-color: #f8d7da;
            color: #721c24;
        }
    </style>
</head>
<body>

<a href="index.php" style="margin: 20px; display: inline-block;">← Back to Home</a>

<div class="testimonial-form">
    <h2>Share Your Testimony</h2>
    
    <?php if (isset($success)): ?>
        <div class="message success"><?php echo $success; ?></div>
        <script>
            setTimeout(function() {
                window.location.href = 'index.php';
            }, 3000);
        </script>
    <?php endif; ?>
    
    <?php if (isset($error)): ?>
        <div class="message error"><?php echo $error; ?></div>
    <?php endif; ?>

    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST" enctype="multipart/form-data">
        <input type="text" name="name" placeholder="Your Name" required value="<?php echo isset($name) ? $name : ''; ?>">
        <input type="text" name="role" placeholder="Your Role (e.g. CEO, Developer)" value="<?php echo isset($role) ? $role : ''; ?>">
        <input type="text" name="company" placeholder="Company/Organization" value="<?php echo isset($company) ? $company : ''; ?>">
        <input type="file" name="image" accept="image/*" required>
        <textarea name="message" placeholder="Write your testimony..." rows="5" required><?php echo isset($message) ? $message : ''; ?></textarea>
        <button type="submit">Submit Testimonial</button>
    </form>
</div>

</body>
</html>