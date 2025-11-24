<?php
session_start();

$error = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $email = $_POST['email'];
    $password = $_POST['password'];

    // debug output removed to avoid leaking credentials and to allow header redirects

    include 'db.php';

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
   
    if($result->num_rows > 0){
        $user = $result->fetch_assoc();
       
        if(password_verify($password, $user['password'])){
            
            $_SESSION['email'] = $user['email'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['id'] = $user['id'];

            $authorModules = ["Statistic", "Create post", "My posts"];
            $subscriberModules = ["Blogs", "My Comments"];

            if($user['role'] == 'author'){
                $_SESSION['modules'] = $authorModules;
            } else{
                $_SESSION['modules'] = $subscriberModules;
            }
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Invalid password";
        }
    } else {
        $error = "Email not found";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <link rel="stylesheet" href="index.css"> 
</head>
<body>

    <?php if ($error): ?>
        <p style="color: red; font-weight: bold; padding-bottom: 10px;"><?= $error ?></p>
    <?php endif; ?>
    <div class="login-container">
        <form action="login.php" method="POST">
            <h2>Login</h2>

            <label for="email">Email</label>
            <input type="email" name="email" id="email" required>

            <label for="password">Password</label>
            <input type="password" name="password" id="password" required>

            <input type="submit" name="submit" value="Login">
            <div style="width: 100%; text-align: center; margin-top: 10px;">
                <a href="register.php">Register</a>
            </div>
        </form>


    </div>
   

       

</body>
</html>
