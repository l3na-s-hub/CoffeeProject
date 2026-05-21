<?php

require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("
        INSERT INTO users (name, email, password)
        VALUES (?, ?, ?)
    ");

    $stmt->execute([$name, $email, $password]);

    header('Location: login.php');
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="assets/style/register.css">
</head>
<body>
    <header>
        <div class="nav">
            <img class="logo" src="assets/images/IMAGE.png" alt="logo">
            
        </div>
    </header>

    <div class="register">
        <div class="register-section">
        <h1>Registration</h1>
        <form method="POST">
            <input type="text" name="name" placeholder="Name" required class="register-place">
            <br><br>
            <input type="email" name="email" placeholder="E-mail" required class="register-place">
            <br><br>
            <input type="password" name="password" placeholder="Password" required class="register-place">
            <br><br>
            <button type="submit">Registration</button>
        </form>
        <p>Already have an account?</p>
        <a href="login.php"><u>Login?</u></a>
        </div>
    </div>
</body>
</html>