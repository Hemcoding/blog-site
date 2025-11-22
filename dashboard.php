<?php 
session_start();

$modules = isset($_SESSION['modules']) ? $_SESSION['modules'] : [];

$currentModule = isset($_GET['module']) 
    ? $_GET['module'] 
    : $modules[0];

    if(isset($_POST['logout'])){
        session_destroy();
        header("Location: login.php");
        exit;
    }
// echo "Welcome to the dashboard, " . $_SESSION['name'] . "! Your role is " . $_SESSION['role'] . ".";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="dashboard.css">
</head>

<body>


    <header class="header">
        <div class="logo">Blogsite</div>
        <div class="user-info">
            <span>Welcome, <?php echo $_SESSION['name']; ?></span>
        </div>
    </header>

    <div class="layout">

 
        <aside class="sidebar">
            <ul id="moduleList">
                <?php 
                    foreach ($modules as $module): 
                ?>
                <?php 
                $active = ($module === $currentModule) ? "active" : ""; 
                    ?>
                    <li class="<?= $active ?>"><a href="dashboard.php?module=<?= urlencode($module) ?>"><?= $module ?></a></li>
                <?php endforeach; ?>
            </ul>
            <!-- <a href="logout.php" class="logout-btn">Logout</a> -->
            <form method="POST" action="dashboard.php">
                <button type="submit" name="logout" class="logout-btn">Logout</button>
            </form>
        </aside>

        <main class="main-content">
          
            <?php
                $file = "modules/" . $currentModule . ".php";

            if (file_exists($file)) {
                include $file;
            } else {
            echo "<h2>Module not found: $currentModule</h2>";
            }
            ?>
        </main>

    </div>

</body>
</html>
