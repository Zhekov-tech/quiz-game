<?php
session_start();
require 'db.php';

if (isset($_SESSION['user_id'])) {
    $loggedIn = true;
} else {
    $loggedIn = false;
}

$isLoggedIn = isset($_SESSION['user_id']);

if ($isLoggedIn) {
    $stmt = $pdo->prepare("SELECT username FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    $username = htmlspecialchars($user['username']);
}
?>

<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welkom</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            background: url('divine_background.jpg') no-repeat center center fixed;
            background-size: cover;
            text-align: center;
            color: gold;
            font-family: Arial, sans-serif;
        }

        nav {
            padding: 15px 0;
            background: rgba(0, 0, 0, 0.7);
        }

        nav ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        nav ul li {
            display: inline;
            margin: 0 15px;
        }

        nav ul li a {
            color: gold;
            text-decoration: none;
            font-size: 18px;
            font-weight: bold;
        }

        .container {
            margin-top: 1vh;
        }

        h1 {
            margin-bottom: 20px;
            font-size: 36px;
        }

        p {
            font-size: 20px;
        }

        .button {
            background-color: transparent;
            border: 2px solid gold;
            color: gold;
            padding: 10px 20px;
            font-size: 20px;
            cursor: pointer;
            transition: 0.3s;
            text-decoration: none;
            display: inline-block;
            margin-top: 300px;
        }

        .button:hover {
            background-color: gold;
            color: black;
        }
    </style>
</head>

<body>

    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="blog.php">Blog</a></li>
            <li><a href="admin_login.php">Admin Login</a></li>
            <?php if ($isLoggedIn): ?>
                <li><a href="logout.php">Uitloggen</a></li>
            <?php else: ?>
                <li><a href="login.php">Inloggen</a></li>
                <li><a href="register.php">Registreren</a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <div class="container">
        <h1>Welkom bij de Quiz!</h1>
        <?php if ($isLoggedIn): ?>
            <p>Hallo, <strong><?php echo htmlspecialchars($username); ?></strong>! Klaar om te beginnen?</p>
            <a href="quiz.php" class="button">Start Quiz</a>
        <?php else: ?>
            <p>Log in om de quiz te starten!</p>
            <a href="login.php" class="button">Inloggen</a>
        <?php endif; ?>
    </div>

</body>

</html>