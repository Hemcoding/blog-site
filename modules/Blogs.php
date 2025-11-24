<?php
include __DIR__ . '/../db.php';

// Fetch all blogs with category + user
$stmt = $conn->prepare("
    SELECT p.*, c.name As category_name, u.name As author_name
    FROM posts p
    LEFT JOIN categories c ON p.category_id = c.id
    LEFT JOIN users u ON p.author_id = u.id
    ORDER BY p.created_at DESC
");
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blogs</title>

    <style>
        body {
            font-family: "Poppins", sans-serif;
            background: #f5f7fa;
            margin: 0;
            padding: 0;
        }

        .header2 {
            background: #4a90e2;
            color: white;
            padding: 20px;
            /* text-align: center; */
            font-size: 26px;
            font-weight: bold;
            /* position: sticky;
            top: 5rem;
            z-index: 100; */
            border-radius: 8px;
        }

        .blog-container {
            max-width: 1100px;
            margin: 30px auto;
            padding: 20px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(290px, 1fr));
            gap: 25px;
        }

        .card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            transition: 0.3s ease;
        }

        .card:hover {
            transform: translateY(-6px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }

        .card img {
            width: 100%;
            height: 190px;
            object-fit: cover;
        }

        .card-content {
            padding: 18px;
        }

        .card-title {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 8px;
            color: #333;
        }

        .card-meta {
            font-size: 14px;
            color: #777;
            margin-bottom: 12px;
        }

        .card-desc {
            font-size: 15px;
            color: #444;
            margin-bottom: 15px;
        }

        .read-btn {
            display: inline-block;
            background: #4a90e2;
            color: white;
            padding: 10px 15px;
            border-radius: 6px;
            font-size: 14px;
            text-decoration: none;
        }

        .read-btn:hover {
            background: #3b7bc1;
        }

    </style>
</head>
<body>




    <div class="header2">Latest Blogs</div>
    
    <div class="blog-container">
        
        <?php while($row = $result->fetch_assoc()): ?>
            <div class="card">
                
                <?php if (!empty($row['image'])): ?>
                    <img src="uploads/<?= $row['image'] ?>" alt="Blog Image">
                <?php else: ?>
                    <img src="https://via.placeholder.com/400x250?text=No+Image" alt="No Image">
                <?php endif; ?>
    
                <div class="card-content">
                    <div class="card-title"><?= $row['title'] ?></div>
    
                    <div class="card-meta">
                        Category: <b><?= $row['category_name'] ?></b> • 
                        By <?= $row['author_name'] ?>
                    </div>
    
                    <div class="card-desc">
                        <?= substr($row['content'], 0, 120) ?>...
                    </div>
    
                    <a href="dashboard.php?module=blogpage&id=<?= $row['id'] ?>" class="read-btn">Read More</a>
                </div>
            </div>
        <?php endwhile; ?>
    
    </div>


</body>
</html>
