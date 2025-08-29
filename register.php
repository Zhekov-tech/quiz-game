<?php
session_start();
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if ($username && $email && $password) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        try {
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)");
            $stmt->execute([$username, $email, $hashed_password]);

            $_SESSION['user_id'] = $pdo->lastInsertId();
            header("Location: quiz.php");
            exit;
        } catch (PDOException $e) {
            $error = "Gebruikersnaam of e-mail bestaat al.";
        }
    } else {
        $error = "Vul alle velden in.";
    }
}
?>

<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registreren</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            background: url('divine_background.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: Arial, sans-serif;
        }

        .register-container {
            width: 350px;
            padding: 20px;
            background: rgba(0, 0, 0, 0.35);
            margin: 100px auto;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.5);
            text-align: center;
        }

        .register-container h2 {
            color: gold;
        }

        .register-container label {
            display: block;
            text-align: left;
            font-size: 14px;
            color: gold;
            margin: 5px 0;
            font-weight: bold;
        }

        .register-container input {
            width: 100%;
            padding: 10px;
            margin: 5px 0 15px;
            border: none;
            border-radius: 5px;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            font-size: 16px;
        }

        .register-container input::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }

        .register-container input:focus {
            background: rgba(255, 255, 255, 0.1);
            outline: none;
        }

        .register-container button {
            width: 100%;
            padding: 10px;
            background: gold;
            color: black;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        .register-container button:hover {
            background: darkgoldenrod;
        }

        .register-container a {
            color: gold;
            text-decoration: none;
        }

        .register-container a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="register-container">
        <h2>Registreren</h2>
        <form method="POST" action="">
            <label for="username">Gebruikersnaam:</label>
            <input type="text" name="username" id="username" required>

            <label for="email">Email:</label>
            <input type="email" name="email" id="email" required>

            <label for="password">Wachtwoord:</label>
            <input type="password" name="password" id="password" required>

            <button type="submit">Registreren</button>
        </form>
        <?php if (isset($error)) echo "<p style='color: red;'>$error</p>"; ?>
        <p>Heb je al een account? <a href="login.php">Log in</a></p>
    </div>
</body>

</html>