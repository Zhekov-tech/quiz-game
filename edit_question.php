<?php
session_start();
require 'db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: manage_questions.php");
    exit;
}

$question_id = intval($_GET['id']);

$stmt = $pdo->prepare("SELECT * FROM questions WHERE id = ?");
$stmt->execute([$question_id]);
$question = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$question) {
    header("Location: manage_questions.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $question_text = trim($_POST['question_text']);
    $option_1 = trim($_POST['option_1']);
    $option_2 = trim($_POST['option_2']);
    $option_3 = trim($_POST['option_3']);
    $option_4 = trim($_POST['option_4']);
    $correct_option = intval($_POST['correct_option']);

    if ($question_text && $option_1 && $option_2 && $option_3 && $option_4 && in_array($correct_option, [1, 2, 3, 4])) {
        $stmt = $pdo->prepare("UPDATE questions SET question_text = ?, option_1 = ?, option_2 = ?, option_3 = ?, option_4 = ?, correct_option = ? WHERE id = ?");
        $stmt->execute([$question_text, $option_1, $option_2, $option_3, $option_4, $correct_option, $question_id]);
        header("Location: manage_questions.php");
        exit;
    } else {
        $error = "Vul alle velden correct in.";
    }
}
?>

<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vraag Bewerken</title>
    <style>
        body {
            background: url('admin_background.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: Arial, sans-serif;
            display: flex;
            flex-direction: column;
            align-items: center;
            height: 100vh;
            margin: 0;
            color: white;
        }

        .container {
            background: rgba(0, 0, 0, 0.7);
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.5);
            width: 90%;
            max-width: 500px;
            text-align: center;
        }

        h2 {
            color: gold;
            margin-bottom: 20px;
        }

        .buttons {
            margin-bottom: 15px;
        }

        .button {
            display: inline-block;
            padding: 10px;
            margin: 5px;
            background: gold;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            color: black;
            text-decoration: none;
            transition: 0.3s;
        }

        .button:hover {
            background: darkgoldenrod;
        }

        form {
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 100%;
        }

        label {
            font-weight: bold;
            margin-top: 10px;
        }

        input {
            width: 90%;
            padding: 8px;
            margin-top: 5px;
            border: none;
            border-radius: 5px;
        }

        button {
            margin-top: 20px;
            padding: 10px;
            background: gold;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: darkgoldenrod;
        }

        .error {
            color: red;
            margin-top: 10px;
        }
    </style>
</head>

<body>

    <div class="container">
        <h2>Vraag Bewerken</h2>

        <div class="buttons">
            <a href="manage_questions.php" class="button">← Terug naar Vragen Beheren</a>
        </div>

        <form method="POST" action="">
            <label>Vraag:</label>
            <input type="text" name="question_text" value="<?php echo htmlspecialchars($question['question_text']); ?>" required>

            <label>Optie 1:</label>
            <input type="text" name="option_1" value="<?php echo htmlspecialchars($question['option_1']); ?>" required>

            <label>Optie 2:</label>
            <input type="text" name="option_2" value="<?php echo htmlspecialchars($question['option_2']); ?>" required>

            <label>Optie 3:</label>
            <input type="text" name="option_3" value="<?php echo htmlspecialchars($question['option_3']); ?>" required>

            <label>Optie 4:</label>
            <input type="text" name="option_4" value="<?php echo htmlspecialchars($question['option_4']); ?>" required>

            <label>Correcte Optie (1-4):</label>
            <input type="number" name="correct_option" value="<?php echo $question['correct_option']; ?>" min="1" max="4" required>

            <button type="submit">Opslaan</button>
        </form>

        <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
    </div>

</body>

</html>