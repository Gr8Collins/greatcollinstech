<?php
function renderLatestBlogPosts() {
    include 'config.php';

    $result = $conn->query("SELECT * FROM blog_posts ORDER BY published_date DESC LIMIT 3");

    if (!$result) {
        echo "<p style='color:red;'>Query error: " . $conn->error . "</p>";
        return;
    }

    if ($result->num_rows === 0) {
        echo "<p>No blog posts found.</p>";
        return;
    }

    while ($row = $result->fetch_assoc()) {
        echo '
        <div class="blog-card wow fadeInUp">
            <img src="images/' . htmlspecialchars($row["image"]) . '" alt="Blog Image" class="blog-img">
            <div class="blog-content">
                <div class="blog-meta">
                    <span><i class="far fa-calendar"></i> ' . htmlspecialchars($row["published_date"]) . '</span>
                    <span><i class="far fa-folder"></i> ' . htmlspecialchars($row["category"]) . '</span>
                </div>
                <h3>' . htmlspecialchars($row["title"]) . '</h3>
                <p>' . substr(strip_tags($row["content"]), 0, 100) . '...</p>
                <a href="#" class="blog-link">Read More <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>';
    }

    $conn->close();
}

?>
