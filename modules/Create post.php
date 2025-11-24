<?php

// session_start();

// if(isset($_SESSION['id'])){
    // print_r($_SESSION);
    // $user_id = $_SESSION['id'];
    // echo $user_id;
// } 
// $user_id = $_SESSION['id'];
    if(isset($_POST['submit'])){
        $title = $_POST['title'];
        $content = $_POST['content'];
        $category_id = $_POST['category_id'];


        $imagename = null;

        if(!empty($_FILES['image']['name'])){
           $imagename = time() . '_' . basename($_FILES['image']['name']);
           $target_dir = "../uploads/". $imagename;

        // if(!file_exists($target_dir)){
        //     mkdir("../uploads/", 0777, true);
        // } 

        move_uploaded_file($_FILES['image']['tmp_name'], $target_dir);
        }
        // print_r($_POST);

        include __DIR__ . '/../db.php';
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        $user_id = $_SESSION['id'];

        $stmt = $conn->prepare("INSERT INTO posts (title, content, category_id, author_id, image) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssiis", $title, $content, $category_id, $user_id, $imagename);
        $stmt->execute();

        header("Location: ../dashboard.php?module=" . urlencode('My posts'));
        exit;
    }

 ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
    .form-container {
        width: 100%;
        margin: 3rem auto;
        background: #fff;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        max-width: 600px;
    }

    form label {
        display: block;
        margin-top: 15px;
        font-weight: bold;
    }

    input[type="text"],
    textarea,
    select {
        width: 100%;
        padding: 10px;
        margin-top: 5px;
        border: 1px solid #ccc;
        border-radius: 5px;
    }

    form input:focus,
    form select:focus {
    border-color: #4a90e2;
    box-shadow: 0 0 4px rgba(108, 92, 231, 0.4);
    outline: none;
    }

    .btn {
        margin-top: 20px;
        background: #4a90e2;
        color: white;
        padding: 12px 18px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 16px;
        display: block;
    }

    .btn:hover {
        background: #3d7dc5;
    }
</style>
</head> 
<body>
    
    <div class="form-container">
        <h2>Create New Post</h2>

    <form action="modules/Create post.php" method="POST" enctype="multipart/form-data">


        <label>Post Title</label>
        <input type="text" name="title" required>

        <label>Content</label>
        <textarea name="content" rows="6" required></textarea>

        <label>Category</label>
        <?php 
        include 'db.php';
        $stmt = $conn->prepare("SELECT * FROM categories");
        $stmt->execute();
        $categories = $stmt->get_result();
        ?>
        <select name="category_id" required>
            <?php foreach($categories as $cat): ?>
           
                <option value="<?= $cat['id']; ?>"><?= $cat['name']; ?></option>
            <?php endforeach; ?>
        </select>


        <label>Featured Image</label>
        <input type="file" name="image" required>

        <button type="submit" class="btn" name="submit">Publish Post</button>
    </form>

</div>
</body>
</html>