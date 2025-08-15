<?php
include 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Articles | Great Collins Technologies</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<a href="index.php" style="margin: 20px; display: inline-block;">← Back to Home</a>

<div class="container">
    <h2 style="text-align:center; margin-bottom: 30px;">All Articles</h2>
    <div class="blog-grid">
        <?php
        $result = $conn->query("SELECT * FROM blog_posts ORDER BY published_date DESC");

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo '
                <div class="blog-card">
                    <img src="images/' . htmlspecialchars($row['image']) . '" class="blog-img" alt="Blog Image">
                    <div class="blog-content">
                        <div class="blog-meta">
                            <span><i class="far fa-calendar"></i> ' . htmlspecialchars($row['published_date']) . '</span>
                            <span><i class="far fa-folder"></i> ' . htmlspecialchars($row['category']) . '</span>
                        </div>
                        <h3>' . htmlspecialchars($row['title']) . '</h3>
                        <p>' . substr(strip_tags($row['content']), 0, 100) . '...</p>
                        <a href="#" class="blog-link">Read More <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>';
            }
        } else {
            echo "<p>No articles found.</p>";
        }

        $conn->close();
        ?>
    </div>
</div>

</body>
</html>
