<?php
// Database connection
$conn = new mysqli('localhost', 'root', '', 'college_news_portal');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Pagination settings
$items_per_page = 6;
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$offset = ($page - 1) * $items_per_page;

// Handle filtering
$conditions = [];
if (isset($_GET['search']) && $_GET['search'] != '') {
    $search = $conn->real_escape_string($_GET['search']);
    $conditions[] = "(title LIKE '%$search%' OR content LIKE '%$search%')";
}

if (isset($_GET['category']) && $_GET['category'] != '') {
    $cat = $conn->real_escape_string($_GET['category']);
    $conditions[] = "category = '$cat'";
}

$filter = '';
if (count($conditions) > 0) {
    $filter = "WHERE " . implode(' AND ', $conditions);
}

// Count total news for pagination
$count_result = $conn->query("SELECT COUNT(*) as total FROM news $filter");
$total_news = $count_result->fetch_assoc()['total'];
$total_pages = ceil($total_news / $items_per_page);

// Fetch news with pagination
$result = $conn->query("SELECT * FROM news $filter ORDER BY date_posted DESC LIMIT $items_per_page OFFSET $offset");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>College News Portal</title>
    <link rel="stylesheet" href="style.css">
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            padding: 0;
        }
        .header {
            background: linear-gradient(135deg, #1976d2 0%, #1565c0 100%);
            color: white;
            padding: 30px 20px;
            text-align: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .header img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            margin-bottom: 10px;
            background: white;
            padding: 5px;
            object-fit: contain;
        }
        .header h1 {
            margin: 10px 0;
            font-size: 32px;
        }
        .header p {
            margin: 5px 0;
            opacity: 0.95;
        }
        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }
        .filter-section {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.08);
            margin-bottom: 30px;
        }
        .filter-form {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        .filter-form input[type="text"] {
            flex: 2;
            min-width: 200px;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .filter-form select {
            flex: 1;
            min-width: 150px;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .filter-form button {
            padding: 10px 20px;
            background: #1976d2;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .filter-form button:hover {
            background: #1565c0;
        }
        .news-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }
        .news-card {
            background: white;
            border-radius: 8px;
            padding: 0;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            transition: transform 0.2s, box-shadow 0.2s;
            overflow: hidden;
        }
        .news-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
        }
        .news-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        .news-content {
            padding: 20px;
        }
        .news-category {
            display: inline-block;
            background: #e3f2fd;
            color: #1976d2;
            padding: 4px 12px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .news-card h3 {
            color: #1976d2;
            margin: 10px 0;
            font-size: 20px;
        }
        .news-card p {
            color: #555;
            line-height: 1.6;
            margin: 10px 0;
        }
        .news-date {
            color: #999;
            font-size: 13px;
            margin-top: 15px;
            display: flex;
            align-items: center;
        }
        .no-news {
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }
        .pagination {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin: 40px 0;
            flex-wrap: wrap;
        }
        .pagination a, .pagination span {
            padding: 10px 15px;
            background: white;
            border: 1px solid #ddd;
            border-radius: 5px;
            text-decoration: none;
            color: #1976d2;
        }
        .pagination a:hover {
            background: #1976d2;
            color: white;
        }
        .pagination .active {
            background: #1976d2;
            color: white;
            border-color: #1976d2;
        }
        .admin-link {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #1976d2;
            color: white;
            padding: 12px 20px;
            border-radius: 25px;
            text-decoration: none;
            box-shadow: 0 3px 10px rgba(0,0,0,0.3);
            z-index: 1000;
        }
        .admin-link:hover {
            background: #1565c0;
        }
        
        /* Mobile Responsive */
        @media (max-width: 768px) {
            .header h1 {
                font-size: 24px;
            }
            .header img {
                width: 60px;
                height: 60px;
            }
            .news-grid {
                grid-template-columns: 1fr;
            }
            .filter-form {
                flex-direction: column;
            }
            .filter-form input[type="text"],
            .filter-form select {
                width: 100%;
            }
            .admin-link {
                bottom: 10px;
                right: 10px;
                padding: 10px 15px;
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <div class="header">
    <?php if (file_exists('uploads/college_logo.jpg')) { ?>
        <img src="uploads/college_logo.jpg" alt="College Logo">
    <?php } ?>
    <h1>VEL TECH UNIVERSITY</h1>
    <p>Stay Updated with Campus News & Events</p>
</div>

    <div class="container">
        <div class="filter-section">
            <form method="get" class="filter-form">
                <input type="text" name="search" placeholder="Search for news, events, activities..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                
                <select name="category">
                    <option value="">All Categories</option>
                    <option value="General" <?php echo (isset($_GET['category']) && $_GET['category']=='General')?'selected':''; ?>>General</option>
                    <option value="Events" <?php echo (isset($_GET['category']) && $_GET['category']=='Events')?'selected':''; ?>>Events</option>
                    <option value="Announcements" <?php echo (isset($_GET['category']) && $_GET['category']=='Announcements')?'selected':''; ?>>Announcements</option>
                    <option value="Sports" <?php echo (isset($_GET['category']) && $_GET['category']=='Sports')?'selected':''; ?>>Sports</option>
                    <option value="Academic" <?php echo (isset($_GET['category']) && $_GET['category']=='Academic')?'selected':''; ?>>Academic</option>
                    <option value="Cultural" <?php echo (isset($_GET['category']) && $_GET['category']=='Cultural')?'selected':''; ?>>Cultural</option>
                </select>
                
                <button type="submit">Search</button>
                <?php if (isset($_GET['search']) || isset($_GET['category'])) { ?>
                    <a href="index.php"><button type="button">Reset</button></a>
                <?php } ?>
            </form>
        </div>

        <?php if ($result->num_rows > 0) { ?>
            <div class="news-grid">
                <?php while($row = $result->fetch_assoc()) { ?>
                    <div class="news-card">
                        <?php if ($row['image']) { ?>
                            <img src="uploads/<?php echo $row['image']; ?>" alt="<?php echo htmlspecialchars($row['title']); ?>">
                        <?php } ?>
                        <div class="news-content">
                            <span class="news-category"><?php echo htmlspecialchars($row['category']); ?></span>
                            <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                            <p><?php echo nl2br(htmlspecialchars(substr($row['content'], 0, 150))); ?><?php echo strlen($row['content']) > 150 ? '...' : ''; ?></p>
                            <div class="news-date">📅 <?php echo date('F j, Y', strtotime($row['date_posted'])); ?></div>
                        </div>
                       <div class="news-date">
    📅 <?php echo date('F j, Y', strtotime($row['date_posted'])); ?>
</div>

<?php if ($row['link']) { ?>
    <a href="<?php echo htmlspecialchars($row['link']); ?>" target="_blank" style="display:inline-block; margin-top:8px; color:#4CAF50; text-decoration:none; font-size:13px; font-weight:bold;">🔗 External Link</a>
<?php } ?>
<a href="view_news.php?id=<?php echo $row['id']; ?>" style="display:inline-block; margin-top:10px; color:#1976d2; text-decoration:none; font-weight:bold;">Read More →</a>

                    </div>
                <?php } ?>
            </div>

            <!-- Pagination -->
            <?php if ($total_pages > 1) { ?>
                <div class="pagination">
                    <?php if ($page > 1) { ?>
                        <a href="?page=<?php echo ($page-1); ?><?php echo isset($_GET['search']) ? '&search='.$_GET['search'] : ''; ?><?php echo isset($_GET['category']) ? '&category='.$_GET['category'] : ''; ?>">← Previous</a>
                    <?php } ?>
                    
                    <?php for ($i = 1; $i <= $total_pages; $i++) { ?>
                        <?php if ($i == $page) { ?>
                            <span class="active"><?php echo $i; ?></span>
                        <?php } else { ?>
                            <a href="?page=<?php echo $i; ?><?php echo isset($_GET['search']) ? '&search='.$_GET['search'] : ''; ?><?php echo isset($_GET['category']) ? '&category='.$_GET['category'] : ''; ?>"><?php echo $i; ?></a>
                        <?php } ?>
                    <?php } ?>
                    
                    <?php if ($page < $total_pages) { ?>
                        <a href="?page=<?php echo ($page+1); ?><?php echo isset($_GET['search']) ? '&search='.$_GET['search'] : ''; ?><?php echo isset($_GET['category']) ? '&category='.$_GET['category'] : ''; ?>">Next →</a>
                    <?php } ?>
                </div>
            <?php } ?>
            
        <?php } else { ?>
            <div class="no-news">
                <h3>📰 No news found</h3>
                <p>Check back later for updates!</p>
            </div>
        <?php } ?>
    </div>

    <a href="admin_login.php" class="admin-link">🔐 Admin Login</a>
</body>
</html>
<?php $conn->close(); ?>
