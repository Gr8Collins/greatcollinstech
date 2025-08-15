<!-- add_article.php -->
<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $category = $_POST['category'];
    $content = $_POST['content'];
    $published_date = $_POST['published_date'];

    // Image handling
    $image = $_FILES['image']['name'];
    $image_tmp = $_FILES['image']['tmp_name'];
    $upload_path = "images/" . basename($image);
    move_uploaded_file($image_tmp, $upload_path);

    $stmt = $conn->prepare("INSERT INTO blog_posts (title, image, category, content, published_date) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $title, $image, $category, $content, $published_date);

    if ($stmt->execute()) {
        echo "Article added successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}
?>

<form class="article-form" action="" method="POST" enctype="multipart/form-data">
    <h2>Add New Article</h2>
    
    <input type="text" name="title" placeholder="Article Title" required>

    <select name="category" required>
        <option value="" disabled selected>Select Category</option>
        <option value="Web Design">Web Design</option>
        <option value="App Development">App Development</option>
        <option value="SEO Optimization">SEO Optimization</option>
    </select>

    <textarea name="content" placeholder="Write your article content..." rows="6" required></textarea>
    <input type="date" name="published_date" required>
    <input type="file" name="image" accept="image/*" required>
    
    <button type="submit">Add Article</button>
</form>

<style>
    .article-form {
    max-width: 600px;
    margin: 50px auto;
    padding: 30px;
    background: #f9f9f9;
    border-radius: 12px;
    box-shadow: 0 0 20px rgba(0, 0, 0, 0.05);
    font-family: 'Poppins', sans-serif;
}

.article-form h2 {
    text-align: center;
    margin-bottom: 25px;
    font-size: 24px;
    color: #333;
}

.article-form input[type="text"],
.article-form input[type="date"],
.article-form input[type="file"],
.article-form textarea {
    width: 100%;
    padding: 12px 14px;
    margin-bottom: 18px;
    font-size: 16px;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-family: inherit;
    transition: border 0.3s ease;
}

.article-form input:focus,
.article-form textarea:focus {
    border-color: #007bff;
    outline: none;
}

.article-form textarea {
    resize: vertical;
    min-height: 150px;
}

.article-form button {
    width: 100%;
    padding: 14px;
    font-size: 16px;
    color: white;
    background-color: #007bff;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.article-form button:hover {
    background-color: #0056b3;
}
.article-form select {
    width: 100%;
    padding: 12px 14px;
    margin-bottom: 18px;
    font-size: 16px;
    border: 1px solid #ccc;
    border-radius: 8px;
    background-color: white;
    font-family: inherit;
    transition: border 0.3s ease;
}

.article-form select:focus {
    border-color: #007bff;
    outline: none;
}

</style>
