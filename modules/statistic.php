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
            <div class="card"><h3>Total Posts</h3><p>12</p></div>
            <div class="card"><h3>Published</h3><p>10</p></div>
            <div class="card"><h3>Drafts</h3><p>2</p></div>
        </div>
</body>
</html>