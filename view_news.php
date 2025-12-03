<?php
// Database connection
$conn = new mysqli('localhost', 'root', '', 'college_news_portal');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get news ID
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Update view count
$conn->query("UPDATE news SET views = views + 1 WHERE id = $id");

// Fetch news
$result = $conn->query("SELECT * FROM news WHERE id = $id");
$news = $result->fetch_assoc();

if (!$news) {
    echo "News not found!";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($news['title']); ?> - College News Portal</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            margin: 0;
            padding: 0;
            background: #f6f8fa;
        }
        .header {
            background: linear-gradient(135deg, #1976d2 0%, #1565c0 100%);
            color: white;
            padding: 20px;
            text-align: center;
        }
        .container {
            max-width: 900px;
            margin: 30px auto;
            padding: 0 20px;
        }
        .news-detail {
            background: white;
            border-radius: 8px;
            padding: 40px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .news-category {
            display: inline-block;
            background: #e3f2fd;
            color: #1976d2;
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 15px;
        }
        .news-detail h1 {
            color: #1976d2;
            margin: 15px 0;
            font-size: 32px;
            line-height: 1.3;
        }
        .news-meta {
            color: #666;
            font-size: 14px;
            margin: 20px 0;
            padding-bottom: 20px;
            border-bottom: 2px solid #eee;
        }
        .news-meta span {
            margin-right: 20px;
        }
        .news-detail img {
            width: 100%;
            height: auto;
            border-radius: 8px;
            margin: 20px 0;
        }
        .news-content {
            font-size: 16px;
            line-height: 1.8;
            color: #333;
            margin: 20px 0;
        }
        .back-button {
            display: inline-block;
            background: #1976d2;
            color: white;
            padding: 12px 25px;
            border-radius: 5px;
            text-decoration: none;
            margin-top: 30px;
        }
        .back-button:hover {
            background: #1565c0;
        }
        @media (max-width: 768px) {
            .news-detail {
                padding: 20px;
            }
            .news-detail h1 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>College News Portal</h2>
    </div>

    <div class="container">
        <div class="news-detail">
            <span class="news-category"><?php echo htmlspecialchars($news['category']); ?></span>
            <h1><?php echo htmlspecialchars($news['title']); ?></h1>
            
           <div class="news-meta">
    <span>📅 <?php echo date('F j, Y, g:i a', strtotime($news['date_posted'])); ?></span>
</div>
 <div class="news-meta">
    <span>📅 <?php echo date('F j, Y, g:i a', strtotime($news['date_posted'])); ?></span>
</div>


            <?php if ($news['image']) { ?>
                <img src="uploads/<?php echo $news['image']; ?>" alt="<?php echo htmlspecialchars($news['title']); ?>">
            <?php } ?>

            <div class="news-content">
                <?php echo nl2br(htmlspecialchars($news['content'])); ?>
            </div>

            <a href="index.php" class="back-button">← Back to News</a>
            <div class="news-content">
    <?php echo $news['content']; ?>
</div>

<?php if ($news['link']) { ?>
    <a href="<?php echo htmlspecialchars($news['link']); ?>" target="_blank" style="display:inline-block; background:#4CAF50; color:white; padding:12px 25px; border-radius:5px; text-decoration:none; margin-top:20px;">
        🔗 Visit External Link
    </a>
<?php } ?>

<a href="index.php" class="back-button">← Back to News</a>

        </div>
    </div>
</body>
</html>
<?php $conn->close(); ?>
