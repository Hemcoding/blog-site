<?php 

    include __DIR__ . '/../db.php';

    $stmt = $conn->prepare("SELECT COUNT(*) AS total_posts FROM posts where author_id = ?");
    $stmt->bind_param("i", $_SESSION['id']);
    $stmt->execute();
    $total_posts = $stmt->get_result()->fetch_assoc()['total_posts'];

    $stmt = $conn->prepare("SELECT COUNT(comments.id) AS total_comments
FROM comments
INNER JOIN posts ON comments.post_id = posts.id
WHERE posts.author_id = ?");
    $stmt->bind_param("i", $_SESSION['id']);
    $stmt->execute();
    $total_comments = $stmt->get_result()->fetch_assoc()['total_comments']; 

    $stmt = $conn->prepare("SELECT 
    (COUNT(comments.id) / COUNT(DISTINCT posts.id)) AS avg_comments
FROM posts
LEFT JOIN comments ON posts.id = comments.post_id
WHERE posts.author_id = ?;");
    $stmt->bind_param("i", $_SESSION['id']);
    $stmt->execute();
    $avg_comments = $stmt->get_result()->fetch_assoc()['avg_comments'];

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!-- <link rel="stylesheet" href="dashboard.css"> -->
     <style>
        .cards {
    display: flex;
    gap: 20px;
}

.card {
    background: white;
    padding: 20px;
    flex: 1;
    border-radius: 8px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    text-align: center;
}

.card h3 {
    font-size: 18px;
    margin-bottom: 10px;
}

.card p {
    font-size: 24px;
    font-weight: bold;
}

    </style>
</head>
<body>
     <h2>Dashboard Overview</h2>

        <div class="cards">
            <div class="card"><h3>Total Posts</h3><p><?= $total_posts ?></p></div>
            <div class="card"><h3>Total Comments</h3><p><?= $total_comments ?></p></div>
            <div class="card"><h3>Average Comments</h3><p><?= round($avg_comments) ?></p></div>
        </div>
</body>
</html>