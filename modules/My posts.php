<?php 

   include __DIR__ . '/../db.php';
        $stmt = $conn->prepare("SELECT 
        p.*,
        c.name AS category_name,
        u.name AS author_name,
        (SELECT COUNT(*) FROM comments WHERE post_id = p.id) AS comment_count
    FROM posts p
    LEFT JOIN categories c ON p.category_id = c.id
    LEFT JOIN users u ON p.author_id = u.id
    WHERE author_id = ?
    ORDER BY p.created_at DESC
");
        $stmt->bind_param("i", $_SESSION['id']);
        $stmt->execute();
        $posts = $stmt->get_result();


        if(isset($_POST['delete'])){
            $id = $_POST['delete'];
            $delCom = $conn->prepare("DELETE FROM comments WHERE post_id = ?");
            $delCom->bind_param("i", $id);
            $delCom->execute();

            $delPost = $conn->prepare("DELETE FROM posts WHERE id = ?");
            $delPost->bind_param("i", $id);
            $delPost->execute();
            header("Location: ../dashboard.php?module=" . urlencode('My posts'));
            exit;
        }

?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>My Posts</title>

  <style>
    :root{
      --bg:#f5f6fb;
      --card:#ffffff;
      --muted:#6b7280;
      --accent:#4a90e2;
      --accent-600:#3d7dc5;
      --live: #10b981;
      --danger:#ef4444;
      --shadow: 0 6px 18px rgba(18, 24, 38, 0.06);
      --radius:10px;
      --gap:18px;
      --max-width:1100px;
      font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
      color: #111827;
    }

    /* body{
      margin:0;
      background:var(--bg);
      -webkit-font-smoothing:antialiased;
      -moz-osx-font-smoothing:grayscale;
      padding:28px;
      display:flex;
      justify-content:center;
    } */

    .wrap{
      width:100%;
      /* max-width:var(--max-width); */
    }

    /* Header */
    .page-head{
      display:flex;
      justify-content:space-between;
      align-items:center;
      gap:12px;
      margin-bottom:18px;
    }
    .title {
      font-size:20px;
      font-weight:700;
      letter-spacing:-0.2px;
    }
    .subtitle {
      color:var(--muted);
      font-size:13px;
      margin-top:6px;
    }

    .controls{
      display:flex;
      gap:10px;
      align-items:center;
    }
    .search {
      display:flex;
      align-items:center;
      background:var(--card);
      padding:8px 12px;
      border-radius:8px;
      box-shadow:var(--shadow);
      border:1px solid rgba(15, 23, 42, 0.04);
    }
    .search input{
      border:0;
      outline:0;
      min-width:140px;
      font-size:14px;
    }
    .btn{
      background:var(--accent);
      color:#fff;
      padding:8px 12px;
      border-radius:8px;
      border:0;
      cursor:pointer;
      font-weight:600;
      box-shadow:0 6px 14px rgba(74,144,226,0.12);
      text-decoration: none;
    }

    /* Card */
    .card{
      background:var(--card);
      border-radius:var(--radius);
      padding:18px;
      box-shadow:var(--shadow);
      margin-bottom:var(--gap);
    }

    /* Table */
    .posts-table{
      width:100%;
      border-collapse:collapse;
      min-width:700px;
    }
    .posts-table thead th{
      text-align:left;
      font-size:13px;
      color:var(--muted);
      padding:12px 10px;
      border-bottom:1px solid #eef2f7;
      font-weight:600;
    }
    .posts-table tbody td{
      padding:14px 10px;
      vertical-align:middle;
      border-bottom:1px solid #f3f6fa;
      font-size:14px;
    }

    .post-title{
      font-weight:600;
      margin-bottom:6px;
    }
    .meta {
      color:var(--muted);
      font-size:13px;
    }

    .badge{
      display:inline-block;
      padding:6px 10px;
      border-radius:999px;
      font-size:13px;
      font-weight:600;
    }
    .badge.published { background:#ecf8ff; color:var(--accent); }
    .badge.draft { background:#fff7ed; color:#d97706; }
    .action-btn{
      background:transparent;
      border:1px solid rgba(15,23,42,0.06);
      padding:8px 10px;
      border-radius:8px;
      cursor:pointer;
      font-weight:600;
      margin-left:8px;
      text-decoration: none;
    }
    .action-btn.edit{ color:var(--accent); border-color:rgba(74,144,226,0.14); }
    .action-btn.delete{ color:var(--danger); border-color:rgba(239,68,68,0.12); }
    .action-btn.view{ color:var(--live); border-color:rgba(44, 247, 44, 0.12); }

    /* Responsive cards for small screens */
    @media (max-width:900px){
      .posts-table { display:none; }
      .post-cards { display:block; gap:12px; }
      .post-card {
        background:var(--card);
        padding:14px;
        border-radius:12px;
        box-shadow:var(--shadow);
        margin-bottom:12px;
      }
      .post-row{
        display:flex;
        justify-content:space-between;
        align-items:flex-start;
        gap:12px;
      }
      .post-actions { margin-top:12px; display:flex; gap:8px; }
    }

    /* Desktop: hide mobile cards */
    @media (min-width:901px){
      .post-cards { display:none; }
    }

    /* utility */
    .muted { color:var(--muted); font-size:13px; }
    .small { font-size:13px; color:var(--muted); }

    /* Make table scroll horizontally on small screens */
.table-responsive {
    width: 100%;
    overflow-x: auto;
    margin-top: 10px;
    border-radius: 10px;
}

.table-responsive::-webkit-scrollbar {
    height: 8px;
}

.table-responsive::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 50px;
}

.table-responsive::-webkit-scrollbar-track {
    background: #f1f5f9;
}

/* Adjust table layout on smaller screens */
@media (max-width: 720px) {
  .posts-table thead {
    font-size: 12px;
  }
  
  .posts-table tbody td {
    font-size: 13px;
    white-space: nowrap;
  }
}

  </style>
  
</head>
<body>
  <div class="wrap">

    <div class="page-head">
      <div>
        <div class="title">My Posts</div>
        <div class="subtitle">Manage and edit posts you have published or saved as drafts.</div>
      </div>

      <div class="controls">
        
<a href="../dashboard.php?module=Create+post" style="color:white text-decoration:none"><button class="btn" >New Post</button></a>
        
      </div>
    </div>

    <div class="card">
 <div class="table-responsive">
      <table class="posts-table" aria-describedby="my-posts-list">
        <thead>
          <tr>
            <th style="min-width:300px text-align:center">Title</th>
            <th>Category</th>
            <!-- <th>Status</th> -->
            <th>Comments</th>
            <th>Published</th>
            <th style="text-align:right">Actions</th>
          </tr>
        </thead>

        <tbody>

        <?php foreach($posts as $post): ?>
          <tr>
            <td>
              <div class="post-title"><?= $post['title'] ?></div>
              <div class="meta">A short guide to kickstart your blog • <span class="small">by you</span></div>
            </td>
            <td><?= $post['category_name'] ?></td> 
            <!-- <td><span class="badge published">Published</span></td> -->
            <td><?= $post['comment_count'] ?></td>
            <td><?= date('M d, Y', strtotime($post['created_at'])) ?>   <?= date('g:i a', strtotime($post['created_at'])) ?></td>
            <td style="text-align:right">
                 <a class="action-btn view" href="dashboard.php?module=blogpage&id=<?= $post['id'] ?>">View</a>
              <a class="action-btn edit" href="dashboard.php?module=Edit post&id=<?= $post['id'] ?>">Edit</a>
              <form method="POST" action="modules/My posts.php" style="display:inline;">
                  <button type="submit" name="delete" value="<?= $post['id'] ?>" class="action-btn delete">Delete</button>
              </form>
            </td>
          </tr>

       <?php endforeach; ?>
        </tbody>
      </table>
</div>
     

  </div>

</div>
</body>
</html>
