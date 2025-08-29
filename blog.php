<?php
session_start();
require 'db.php';

$isLoggedIn = isset($_SESSION['user_id']);
$username = $isLoggedIn ? htmlspecialchars($_SESSION['username']) : '';

$stmt = $pdo->query("SELECT * FROM blog_posts ORDER BY created_at DESC");
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            background: url('blog_background.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: Arial, sans-serif;
            color: gold;
        }

        nav {
            display: flex;
            justify-content: center;
            background: rgba(0, 0, 0, 0.8);
            padding: 15px;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin: 0 15px;
            font-size: 18px;
            font-weight: bold;
        }

        nav a:hover {
            color: gold;
        }

        .container {
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: rgba(0, 0, 0, 0.5);
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.5);
            flex: 1;
        }

        .blog-post {
            background: rgba(255, 255, 255, 0.1);
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .blog-post h2 {
            color: gold;
        }

        .blog-post p {
            color: white;
        }

        .blog-post .button {
            display: inline-block;
            padding: 10px 15px;
            background: gold;
            color: black;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
            border: none;
        }

        .blog-post .button:hover {
            background: darkgoldenrod;
        }

        .full-content {
            display: none;
            margin-top: 10px;
            color: white;
        }

        .contact-section {
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background: rgba(0, 0, 0, 0.7);
            color: gold;
            border-radius: 10px;
            text-align: center;
        }

        .contact-section input,
        .contact-section textarea {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
            border: 1px solid gold;
            background: rgba(255, 255, 255, 0.1);
            color: white;
        }

        .contact-section button {
            background: gold;
            color: black;
            padding: 10px 15px;
            border: none;
            cursor: pointer;
            font-weight: bold;
            border-radius: 5px;
        }

        .contact-section button:hover {
            background: darkgoldenrod;
        }

        footer {
            text-align: center;
            padding: 20px;
            background: rgba(0, 0, 0, 0.8);
            color: gold;
            margin-top: auto;
        }
    </style>
</head>

<body>
    <nav>
        <a href="index.php">Home</a>
        <a href="quiz.php">Quiz</a>
        <a href="blog.php">Blog</a>
        <?php if ($isLoggedIn): ?>
            <a href="logout.php">Uitloggen</a>
        <?php else: ?>
            <a href="login.php">Inloggen</a>
            <a href="register.php">Registreren</a>
        <?php endif; ?>
    </nav>

    <div class="container">
        <h1>Blog</h1>
        <?php foreach ($posts as $post): ?>
            <div class="blog-post">
                <h2><?php echo htmlspecialchars($post['title']); ?></h2>
                <p class="short-content"><?php echo nl2br(htmlspecialchars(substr($post['content'], 0, 200))); ?>...</p>
                <p class="full-content"><?php echo nl2br(htmlspecialchars($post['content'])); ?></p>
                <button class="button read-more" onclick="toggleContent(this)">Lees meer</button>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="contact-section">
        <h2>Contacteer Ons</h2>
        <form method="POST" action="contact_process.php">
            <input type="text" name="name" placeholder="Je naam" required>
            <input type="email" name="email" placeholder="Je e-mail" required>
            <textarea name="message" placeholder="Je bericht" rows="5" required></textarea>
            <button type="submit">Verstuur</button>
        </form>
    </div>

    <footer>
        <p>Contact: info@jouwwebsite.nl | Telefoon: +31 123 456 789</p>
    </footer>

    <script>
        function toggleContent(button) {
            let post = button.closest(".blog-post");
            let shortContent = post.querySelector(".short-content");
            let fullContent = post.querySelector(".full-content");

            if (fullContent.style.display === "none" || fullContent.style.display === "") {
                fullContent.style.display = "block";
                shortContent.style.display = "none";
                button.innerText = "Lees minder";
            } else {
                fullContent.style.display = "none";
                shortContent.style.display = "block";
                button.innerText = "Lees meer";
            }
        }
    </script>
</body>

</html>