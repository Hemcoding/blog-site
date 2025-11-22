<?php
include __DIR__ . '/../db.php';

// Validate Post ID
if (!isset($_GET['id'])) {
    die("Invalid request.");
}

$post_id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM posts WHERE id = ? AND author_id = ?");
$stmt->bind_param("ii", $post_id, $_SESSION['id']);
$stmt->execute();
$post = $stmt->get_result()->fetch_assoc();

if (!$post) {
    die("Post not found or you are not the author.");
}


if (isset($_POST['submit'])) {

    $title = $_POST['title'];
    $content = $_POST['content'];

    $newImage = $post['image']; 

    if (!empty($_FILES['image']['name'])) {
        $imgName = time() . "_" . $_FILES['image']['name'];
        $uploadPath = __DIR__ . '/../uploads/' . $imgName;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
            $newImage = $imgName;
        }
    }


    $stmt = $conn->prepare("
        UPDATE posts 
        SET title = ?, content = ?, image = ? 
        WHERE id = ? AND author_id = ?
    ");

    $stmt->bind_param("sssii", $title, $content, $newImage, $post_id, $_SESSION['id']);
    $stmt->execute();

    header("Location: ../dashboard.php?module=" . urlencode("My Posts"));
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Post</title>
    <style>
        .container {
            max-width: 650px;
            margin: auto;
            padding: 20px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            margin-top: 40px;
        }
        label { font-weight: bold; margin-top: 15px; display: block; }
        input, textarea {
            width: 100%; padding: 12px; margin-top: 5px;
            border: 1px solid #ccc; border-radius: 6px;
        }
        button {
            margin-top: 20px;
            background: #4a90e2; color: white;
            padding: 12px; width: 100%;
            border: none; border-radius: 6px;
        }
        .current-img {
            margin-top: 10px;
        }
        img {
            max-width: 150px;
            margin-top: 10px;
            border-radius: 6px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Edit Post</h2>

    <form method="POST" action="" enctype="multipart/form-data">
        <label>Title</label>
        <input type="text" name="title" value="<?= htmlspecialchars($post['title']) ?>" required>

        <label>Content</label>
        <textarea name="content" rows="6" required><?= htmlspecialchars($post['content']) ?></textarea>

        <label>Current Image</label>
        <?php if ($post['image']): ?>
            <div class="current-img">
                <img src="../uploads/<?= $post['image'] ?>" alt="Post Image">
            </div>
        <?php else: ?>
            <p>No image uploaded.</p>
        <?php endif; ?>

        <label>Change Image</label>
        <input type="file" name="image">

        <button type="submit" name="submit">Update Post</button>
    </form>
</div>

</body>
</html>
