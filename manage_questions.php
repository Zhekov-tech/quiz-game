<?php
session_start();
require 'db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

$stmt = $pdo->query("SELECT * FROM questions ORDER BY id DESC");
$questions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vragen Beheren</title>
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
            max-width: 600px;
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

        table {
            width: 100%;
            margin-top: 15px;
            border-collapse: collapse;
            background: white;
            color: black;
            border-radius: 5px;
            overflow: hidden;
        }

        th,
        td {
            padding: 10px;
            border: 1px solid black;
            text-align: left;
        }

        th {
            background: darkgoldenrod;
            color: white;
        }

        .action-links a {
            margin-right: 10px;
            color: blue;
            text-decoration: none;
            font-weight: bold;
        }

        .action-links a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <div class="container">
        <h2>Vragen Beheren</h2>

        <div class="buttons">
            <a href="admin_dashboard.php" class="button">← Terug naar Dashboard</a>
            <a href="add_question.php" class="button">+ Nieuwe Vraag Toevoegen</a>
        </div>

        <table>
            <tr>
                <th>ID</th>
                <th>Vraag</th>
                <th>Acties</th>
            </tr>
            <?php foreach ($questions as $question): ?>
                <tr>
                    <td><?php echo $question['id']; ?></td>
                    <td><?php echo htmlspecialchars($question['question_text']); ?></td>
                    <td class="action-links">
                        <a href="edit_question.php?id=<?php echo $question['id']; ?>">Bewerken</a> |
                        <a href="delete_question.php?id=<?php echo $question['id']; ?>" onclick="return confirm('Weet je zeker dat je deze vraag wilt verwijderen?');">Verwijderen</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>

</body>

</html>