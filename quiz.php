<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$stmt = $pdo->prepare("SELECT username FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
$username = htmlspecialchars($user['username']);
?>

<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz Start</title>
    <link rel="stylesheet" href="styles.css">
    <script src="script.js" defer></script>
    <style>
        body {
            background: url('divine_background.jpg') no-repeat center center fixed;
            background-size: cover;
            text-align: center;
            font-family: Arial, sans-serif;
            color: gold;
            transition: background 0.5s ease-in-out;
        }

        .navbar {
            display: flex;
            justify-content: space-around;
            background: rgba(0, 0, 0, 0.8);
            padding: 10px;
            position: fixed;
            width: 100%;
            top: 0;
        }

        .navbar a {
            color: gold;
            text-decoration: none;
            font-size: 18px;
        }

        .button {
            background-color: transparent;
            border: 2px solid gold;
            color: gold;
            padding: 10px 20px;
            font-size: 20px;
            cursor: pointer;
            transition: 0.3s;
        }

        .button:hover {
            background-color: gold;
            color: black;
        }

        .hidden {
            display: none;
        }

        .quiz-container {
            margin-top: 20vh;
            font-size: 24px;
        }

        .letter-box {
            width: 40px;
            height: 40px;
            font-size: 24px;
            text-align: center;
            border-bottom: 2px solid gold;
            margin: 0 5px;
            background: transparent;
            color: gold;
            text-transform: uppercase;
        }

        .correct {
            color: green;
            font-weight: bold;
            border-bottom: 2px solid green;
        }
    </style>
</head>

<body>
    <nav class="navbar">
        <a href="index.php">Home</a>
        <a href="quiz.php">Quiz</a>
        <a href="logout.php">Logout</a>
    </nav>

    <div class="quiz-container">
        <div id="divine-section">
            <h1>Welkom, <?php echo $username; ?>!</h1>
            <p>They are many worlds to see, and many words to say.<br>
                With time, we become less human and more
                <span class="highlight">
                    <input type="text" class="letter-box" maxlength="1">
                    <input type="text" class="letter-box" maxlength="1">
                    <input type="text" class="letter-box" maxlength="1">
                    <input type="text" class="letter-box" maxlength="1">
                    <input type="text" class="letter-box" maxlength="1">
                    <input type="text" class="letter-box" maxlength="1">
                </span>.
            </p>
            <button class="button hidden" id="divine-next-button">Start Quiz</button>
        </div>

        <div id="quiz-section" class="hidden">
            <p id="question-text"></p>
            <div id="answer-options"></div>
            <p id="message"></p>
            <button class="button hidden" id="next-button">Volgende</button>
        </div>
    </div>
</body>

</html>