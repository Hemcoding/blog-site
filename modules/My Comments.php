<?php 

include __DIR__ . '/../db.php';

$stmt = $conn->prepare("SELECT 
    c.*,
    p.title AS post_title,
    u.name AS user_name
FROM comments c
LEFT JOIN posts p ON c.post_id = p.id
LEFT JOIN users u ON c.user_id = u.id
WHERE c.user_id = ?
ORDER BY c.created_at DESC
");
$stmt->bind_param("i", $_SESSION['id']);
$stmt->execute();   
$comments = $stmt->get_result();

?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Documents</title>

<style>
:root {
    --bg:#f5f6fb;
    --card:#ffffff;
    --text:#1f2937;
    --muted:#6b7280;
    --accent:#4a90e2;
    --shadow:0 5px 16px rgba(0,0,0,0.06);
    --radius:12px;
    font-family: Inter, sans-serif;
}

.wrap {
    width:100%;
    max-width:900px;
}

h2 {
    margin-bottom:16px;
    font-size:24px;
}

/* Comment Card */
.comment-card {
    background:var(--card);
    padding:18px;
    border-radius:var(--radius);
    box-shadow:var(--shadow);
    margin-bottom:16px;
    display:flex;
    gap:15px;
}

.comment-image img {
    width:90px;
    height:70px;
    object-fit:cover;
    border-radius:10px;
}

.comment-content {
    flex:1;
}

.post-title {
    font-size:16px;
    font-weight:600;
    margin-bottom:6px;
}

.comment-text {
    margin:8px 0;
    font-size:14px;
    line-height:1.5;
}

.comment-date {
    font-size:13px;
    color:var(--muted);
}

.view-btn {
    display:inline-block;
    margin-top:10px;
    padding:8px 12px;
    background:var(--accent);
    color:white;
    text-decoration:none;
    border-radius:8px;
    font-size:14px;
    font-weight:600;
}

/* Responsive */
@media(max-width:600px) {
    .comment-card {
        flex-direction:column;
        text-align:center;
    }

    .comment-image img {
        width:100%;
        height:160px;
    }

    .view-btn {
        width:100%;
        text-align:center;
        margin-top:14px;
    }
}
</style>
</head>

<body>
<div class="wrap">
    <h2>My Comments</h2>

    <?php if ($comments->num_rows > 0): ?>
        <?php while($row = $comments->fetch_assoc()): ?>
        
        <div class="comment-card">

            <div class="comment-content">
                <div class="post-title"><?= $row['post_title'] ?></div>
                <div class="comment-text">“<?= htmlspecialchars($row['comment']) ?>”</div>
                <div class="comment-date">
                    <?= date("M d, Y • g:i A", strtotime($row['created_at'])) ?>
                </div>

                <a href="dashboard.php?module=blogpage&id=<?= $row['post_id'] ?>" 
                   class="view-btn">View Post</a>
            </div>
        </div>

        <?php endwhile; ?>
    <?php else: ?>
        <p>No comments yet.</p>
    <?php endif; ?>
</div>
</body>
</html>
