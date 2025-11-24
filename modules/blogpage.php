<?php
// session_start();
if (session_status() == PHP_SESSION_NONE) {
         session_start();
    }
include __DIR__ . '/../db.php';

if (!isset($_GET['id']) && !isset($_POST['post_id'])) {
    die("Post ID is required.");
}

$post_id = isset($_GET['id']) ? $_GET['id'] : $_POST['post_id'];


if (isset($_POST['submit'])) {

    $comment = $_POST['comment'];
    $user_id = $_SESSION['id'];
    $email   = $_SESSION['email'];

    $stmt = $conn->prepare("
        INSERT INTO comments (post_id, user_id, email, comment)
        VALUES (?, ?, ?, ?)
    ");
    $stmt->bind_param("iiss", $post_id, $user_id, $email, $comment);
    $stmt->execute();

    header("Location: ../dashboard.php?module=blogpage&id=" . $post_id);
    exit;
}


$stmt = $conn->prepare("
    SELECT 
        p.id AS post_id,
        p.title,
        p.content,
        p.image,
        p.created_at,
        u.name AS author_name,
        c.name AS category_name
    FROM posts p
    LEFT JOIN users u ON p.author_id = u.id
    LEFT JOIN categories c ON p.category_id = c.id
    WHERE p.id = ?
");
$stmt->bind_param("i", $post_id);
$stmt->execute();
$post = $stmt->get_result()->fetch_assoc();

if (!$post) {
    die("Post not found.");
}


$stmt = $conn->prepare(" SELECT 
        c.*,
        u.name AS user_name
    FROM comments c
    LEFT JOIN users u ON c.user_id = u.id
    WHERE c.post_id = ?
    ORDER BY c.created_at DESC");
$stmt->bind_param("i", $post_id);
$stmt->execute();
$comments = $stmt->get_result();

?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>document</title>

<style>

    .blog-container {
        max-width: 900px;
        margin: 40px auto;
        background: #fff;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    .blog-title {
        font-size: 32px;
        font-weight: bold;
        margin-bottom: 10px;
    }

    .blog-meta {
        color: #666;
        font-size: 14px;
        margin-bottom: 20px;
    }

    .blog-image {
        width: 100%;
        border-radius: 10px;
        margin-bottom: 20px;
    }

    .blog-content {
        font-size: 18px;
        line-height: 1.7;
        color: #333;
        margin-bottom: 40px;
    }

    /* Comments section */
    .comments-box {
        margin-top: 40px;
        padding: 20px;
        background: #fafafa;
        border-radius: 10px;
        border: 1px solid #ddd;
    }

    .comments-title {
        font-size: 22px;
        font-weight: bold;
        margin-bottom: 15px;
    }

    .comment-item {
        background: #fff;
        padding: 15px;
        border-radius: 8px;
        border: 1px solid #ddd;
        margin-bottom: 12px;
    }

    .comment-author {
        font-weight: bold;
    }

    .comment-date {
        font-size: 12px;
        color: #777;
    }

    .comment-text {
        margin-top: 10px;
        font-size: 16px;
    }

    /* Add Comment Form */
    .comment-form textarea {
        width: 100%;
        padding: 12px;
        border-radius: 6px;
        border: 1px solid #ccc;
        resize: vertical;
    }

    .comment-form button {
        margin-top: 12px;
        background: #4a90e2;
        color: white;
        border: none;
        padding: 12px 20px;
        border-radius: 6px;
        cursor: pointer;
        font-size: 16px;
    }

    .comment-form button:hover {
        background: #3d7cc7;
    }

</style>
</head>
<body>

<div class="blog-container">
    <!-- <a href="../dashboard.php?module=My+posts" style="text-decoration:none; color:black;">Back to My Posts</a> -->

    <h1 class="blog-title"><?= htmlspecialchars($post['title']) ?></h1>

    <div class="blog-meta">
        By <strong><?= htmlspecialchars($post['author_name'] ?? "Unknown") ?></strong> • 
        <?= date("F d, Y h:i A", strtotime($post['created_at'])) ?>
        <br>
        Category: <strong><?= htmlspecialchars($post['category_name'] ?? "Uncategorized") ?></strong>
    </div>

    <?php if (!empty($post['image'])): ?>
        <img src="../uploads/<?= htmlspecialchars($post['image']) ?>" alt="Blog Image" class="blog-image">
    <?php endif; ?>

    <div class="blog-content">
        <?= nl2br(htmlspecialchars($post['content'])) ?>
    </div>

    <!-- COMMENTS -->
    <div class="comments-box">
        <h3 class="comments-title">Comments</h3>

        <!-- Example Comment Loop -->
        <?php foreach ($comments as $c): ?>
            <div class="comment-item">
                <div class="comment-author">
                    <?= htmlspecialchars($c['user_name']) ?>
                </div>

                <div class="comment-date">
                    <?= date("F d, Y h:i A", strtotime($c['created_at'])) ?>
                </div>

                <p class="comment-text"><?= nl2br(htmlspecialchars($c['comment'])) ?></p>
            </div>
        <?php endforeach; ?>

        <!-- If no comments -->
        <?php if ($comments->num_rows == 0): ?>
            <p style="padding-bottom:20px;">No comments yet. Be the first!</p>
        <?php endif; ?>

        <!-- Add Comment Form -->
        <div class="comment-form">
            <h3>Add a Comment</h3>
            <form action="modules/blogpage.php" method="POST">
                <input type="hidden" name="post_id" value="<?= $post_id ?>">

                <textarea name="comment" rows="4" placeholder="Write your comment..." required></textarea>

                <button type="submit" name = "submit">Submit Comment</button>
            </form>
        </div>
    </div>

</div>

</body>
</html>
