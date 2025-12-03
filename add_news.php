<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: admin_login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $category = $_POST['category'];
    $link = isset($_POST['link']) && $_POST['link'] != '' ? $_POST['link'] : NULL;
    $image = '';

    // Handle image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "uploads/";
        $image = time() . '_' . basename($_FILES['image']['name']);
        $target_file = $target_dir . $image;
        move_uploaded_file($_FILES['image']['tmp_name'], $target_file);
    }

    // Database connection
    $conn = new mysqli('localhost', 'root', '', 'college_news_portal');
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $title = $conn->real_escape_string($title);
    $content = $conn->real_escape_string($content);
    $category = $conn->real_escape_string($category);
    
    if ($link) {
        $link = $conn->real_escape_string($link);
        $sql = "INSERT INTO news (title, content, link, category, image) VALUES ('$title', '$content', '$link', '$category', '$image')";
    } else {
        $sql = "INSERT INTO news (title, content, category, image) VALUES ('$title', '$content', '$category', '$image')";
    }
    
    if ($conn->query($sql) === TRUE) {
        header('Location: admin_dashboard.php');
    } else {
        echo "Error: " . $conn->error;
    }
    $conn->close();
}
?>
