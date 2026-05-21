<?php

session_start();

require_once 'db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("
        SELECT * FROM users WHERE email = ?
    ");

    $stmt->execute([$email]);

    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {

        $_SESSION['user'] = [
    'id' => $user['id'],
    'name' => $user['name'],
    'email' => $user['email'],
    'is_admin' => $user['is_admin']
];

        header('Location: index.php');
        exit();

    } else {
        $error = 'Неверный логин или пароль';
    }
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="assets/style/login.css">
</head>
<body>
    <header>
        <div class="nav">
            <img class="logo" src="assets/images/IMAGE.png" alt="logo">
            
        </div>
    </header>
    <div class="auth">
        <div class="auth-section">
        <h1>Authorization</h1>

        <?php if ($error): ?>
            <p><?= $error ?></p>
        <?php endif; ?>

        <form method="POST">

            <input type="email" name="email" placeholder="Email" required class="auth-place">
            <br><br>

            <input type="password" name="password" placeholder="Пароль" required class="auth-place">
            <br><br>

            <button type="submit">Login</button>

        </form>
        <p>Already have an account?</p>
        <a href="register.php"><u>Register</u></a>
        </div>
    </div>
</body>
</html>