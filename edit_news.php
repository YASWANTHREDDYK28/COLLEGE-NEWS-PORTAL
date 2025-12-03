<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: admin_login.php');
    exit();
}

$conn = new mysqli('localhost', 'root', '', 'college_news_portal');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch news to edit
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $result = $conn->query("SELECT * FROM news WHERE id=$id");
    $news = $result->fetch_assoc();
}

// Handle update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = intval($_POST['id']);
    $title = $conn->real_escape_string($_POST['title']);
    $content = $conn->real_escape_string($_POST['content']);
    $category = $conn->real_escape_string($_POST['category']);
    $link = isset($_POST['link']) && $_POST['link'] != '' ? $conn->real_escape_string($_POST['link']) : NULL;
    $image = $_POST['old_image'];

    // Handle new image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "uploads/";
        $image = time() . '_' . basename($_FILES['image']['name']);
        $target_file = $target_dir . $image;
        move_uploaded_file($_FILES['image']['tmp_name'], $target_file);
        
        // Delete old image
        if ($_POST['old_image'] && file_exists("uploads/" . $_POST['old_image'])) {
            unlink("uploads/" . $_POST['old_image']);
        }
    }

    $sql = "UPDATE news SET title='$title', content='$content', category='$category', link=" . ($link ? "'$link'" : "NULL") . ", image='$image' WHERE id=$id";
    
    if ($conn->query($sql) === TRUE) {
        header('Location: admin_dashboard.php');
    } else {
        echo "Error: " . $conn->error;
    }
    $conn->close();
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit News - College News Portal</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .edit-form { max-width:600px; margin:30px auto; background:#fff; padding:24px; border-radius:9px; box-shadow:0 2px 7px rgba(0,0,0,0.08);}
        textarea { width:100%; height:120px; padding:8px; margin:4px 0 12px 0; border:1px solid #bbb; border-radius:4px;}
        select { width:100%; padding:8px; margin:4px 0 12px 0; border:1px solid #bbb; border-radius:4px;}
        input[type="url"] { width:100%; padding:8px; margin:4px 0 12px 0; border:1px solid #bbb; border-radius:4px;}
    </style>
</head>
<body>
    <div class="edit-form">
        <h2>Edit News</h2>
        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo $news['id']; ?>">
            <input type="hidden" name="old_image" value="<?php echo $news['image']; ?>">
            
            <label>Title:</label><br>
            <input type="text" name="title" value="<?php echo htmlspecialchars($news['title']); ?>" required><br>
            
            <label>Category:</label><br>
            <select name="category" required>
                <option value="General" <?php echo ($news['category']=='General')?'selected':''; ?>>General</option>
                <option value="Events" <?php echo ($news['category']=='Events')?'selected':''; ?>>Events</option>
                <option value="Announcements" <?php echo ($news['category']=='Announcements')?'selected':''; ?>>Announcements</option>
                <option value="Sports" <?php echo ($news['category']=='Sports')?'selected':''; ?>>Sports</option>
                <option value="Academic" <?php echo ($news['category']=='Academic')?'selected':''; ?>>Academic</option>
                <option value="Cultural" <?php echo ($news['category']=='Cultural')?'selected':''; ?>>Cultural</option>
            </select>
            
            <label>Content:</label><br>
            <textarea name="content" required><?php echo htmlspecialchars($news['content']); ?></textarea><br>
            
            <label>External Link (Optional):</label><br>
            <input type="url" name="link" placeholder="https://example.com" value="<?php echo htmlspecialchars($news['link'] ?? ''); ?>"><br>
            
            <label>Current Image:</label><br>
            <?php if ($news['image']) { ?>
                <img src="uploads/<?php echo $news['image']; ?>" alt="current image" width="100"><br><br>
            <?php } ?>
            
            <label>Upload New Image (optional):</label><br>
            <input type="file" name="image"><br><br>
            
            <button type="submit">Update News</button>
            <a href="admin_dashboard.php" style="margin-left:10px;">Cancel</a>
        </form>
    </div>
</body>
</html>
<?php $conn->close(); ?>
