<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: admin_login.php');
    exit();
}

// Database connection
$conn = new mysqli('localhost', 'root', '', 'college_news_portal');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle news deletion
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM news WHERE id=$id");
    header('Location: admin_dashboard.php');
}

// Fetch news with filters
$filter = '';
$conditions = [];

if (isset($_GET['search']) && $_GET['search'] != '') {
    $search = $conn->real_escape_string($_GET['search']);
    $conditions[] = "(title LIKE '%$search%' OR content LIKE '%$search%')";
}

if (isset($_GET['category']) && $_GET['category'] != '') {
    $cat = $conn->real_escape_string($_GET['category']);
    $conditions[] = "category = '$cat'";
}

if (count($conditions) > 0) {
    $filter = "WHERE " . implode(' AND ', $conditions);
}

$result = $conn->query("SELECT * FROM news $filter ORDER BY date_posted DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - College News Portal</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .dashboard { max-width:1100px; margin:30px auto; background:#fff; padding:24px; border-radius:9px; box-shadow:0 2px 7px rgba(0,0,0,0.08);}
        table { width:100%; border-collapse:collapse; margin-top:18px; font-size:14px; }
        th, td { border:1px solid #eee; padding:8px; text-align:left;}
        th {background:#e3eafc; color:#1a237e;}
        .actions a { margin-right:10px; font-size:13px;}
        textarea { width:100%; height:68px; padding:8px; border:1px solid #bbb; border-radius:4px;}
        select { width:100%; padding:8px; margin:4px 0 12px 0; border:1px solid #bbb; border-radius:4px;}
        .filter-section { background:#f9f9f9; padding:15px; border-radius:6px; margin:20px 0;}
        .filter-section form { display:flex; gap:10px; align-items:end;}
        .filter-section input, .filter-section select { margin:0;}
    </style>
    
</head>
<body>
    <div class="dashboard">
        <h2>Welcome, Admin</h2>
        <a href="logout.php" style="float:right; background:#d32f2f; color:white; padding:8px 15px; border-radius:5px; text-decoration:none;">Logout</a>
        <div style="clear:both;"></div>
        
       <h3>Add News</h3>
<form method="post" action="add_news.php" enctype="multipart/form-data">
    <label>Title:</label>
    <input type="text" name="title" placeholder="News Title" required><br>
    
    <label>Category:</label>
    <select name="category" required>
        <option value="General">General</option>
        <option value="Events">Events</option>
        <option value="Announcements">Announcements</option>
        <option value="Sports">Sports</option>
        <option value="Academic">Academic</option>
        <option value="Cultural">Cultural</option>
    </select>
    
    <label>Content:</label>
    <textarea name="content" placeholder="News Content" required></textarea><br>
    
    <label>External Link (Optional):</label>
    <input type="url" name="link" placeholder="https://example.com" style="width:100%; padding:8px; margin:4px 0 12px 0; border:1px solid #bbb; border-radius:4px;"><br>
    
    <label>Upload Image:</label>
    <input type="file" name="image" accept="image/*"><br><br>
    <button type="submit">Add News</button>
</form>


        <h3>Manage All News</h3>
        
        <div class="filter-section">
            <form method="get">
                <div style="flex:1;">
                    <label>Search:</label>
                    <input type="text" name="search" placeholder="Search news..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                </div>
                <div style="flex:1;">
                    <label>Category:</label>
                    <select name="category">
                        <option value="">All Categories</option>
                        <option value="General" <?php echo (isset($_GET['category']) && $_GET['category']=='General')?'selected':''; ?>>General</option>
                        <option value="Events" <?php echo (isset($_GET['category']) && $_GET['category']=='Events')?'selected':''; ?>>Events</option>
                        <option value="Announcements" <?php echo (isset($_GET['category']) && $_GET['category']=='Announcements')?'selected':''; ?>>Announcements</option>
                        <option value="Sports" <?php echo (isset($_GET['category']) && $_GET['category']=='Sports')?'selected':''; ?>>Sports</option>
                        <option value="Academic" <?php echo (isset($_GET['category']) && $_GET['category']=='Academic')?'selected':''; ?>>Academic</option>
                        <option value="Cultural" <?php echo (isset($_GET['category']) && $_GET['category']=='Cultural')?'selected':''; ?>>Cultural</option>
                    </select>
                </div>
                <button type="submit">Filter</button>
                <a href="admin_dashboard.php"><button type="button">Reset</button></a>
            </form>
        </div>
        
        <table>
           <tr>
    <th>Title</th>
    <th>Category</th>
    <th>Content</th>
    <th>Link</th>
    <th>Date</th>
    <th>Views</th>
    <th>Image</th>
    <th>Actions</th>
</tr>

            <?php if ($result->num_rows > 0) { ?>
                <?php while($row = $result->fetch_assoc()) { ?>
                <tr>
    <td><?php echo htmlspecialchars($row['title']); ?></td>
    <td><span style="background:#e3f2fd; padding:4px 8px; border-radius:4px; font-size:12px;"><?php echo htmlspecialchars($row['category']); ?></span></td>
    <td><?php echo substr(htmlspecialchars($row['content']), 0, 80) . '...'; ?></td>
    <td>
        <?php if ($row['link']) { ?>
            <a href="<?php echo htmlspecialchars($row['link']); ?>" target="_blank" style="color:#1976d2; font-size:12px;">🔗 View Link</a>
        <?php } else { echo "-"; } ?>
    </td>
    <td><?php echo date('M j, Y', strtotime($row['date_posted'])); ?></td>
    <td><strong><?php echo $row['views']; ?></strong> 👁️</td>
    <td>
        <?php if ($row['image']) { ?>
            <img src="uploads/<?php echo $row['image']; ?>" alt="news image" width="50" style="border-radius:4px;">
        <?php } else { echo "No image"; } ?>
    </td>
    <td class="actions">
        <a href="edit_news.php?id=<?php echo $row['id']; ?>" style="color:#1976d2;">Edit</a>
        <a href="admin_dashboard.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete this news?');" style="color:#d32f2f;">Delete</a>
    </td>
</tr>

                <?php } ?>
            <?php } else { ?>
                <tr><td colspan="6" style="text-align:center; color:#999;">No news found</td></tr>
            <?php } ?>
        </table>
    </div>
    <script>
document.querySelector('input[type="file"]').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(event) {
            let preview = document.getElementById('imagePreview');
            if (!preview) {
                preview = document.createElement('img');
                preview.id = 'imagePreview';
                preview.style.maxWidth = '200px';
                preview.style.marginTop = '10px';
                preview.style.borderRadius = '5px';
                e.target.parentElement.appendChild(preview);
            }
            preview.src = event.target.result;
        };
        reader.readAsDataURL(file);
    }
});
</script>

</body>
</html>
<?php $conn->close(); ?>
