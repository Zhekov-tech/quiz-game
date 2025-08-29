<?php
session_start();
require 'db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

$stmt = $pdo->query("SELECT id, username, email, is_admin FROM users ORDER BY id DESC");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gebruikers Beheren</title>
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
            background: rgba(0, 0, 0, 0.6);
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.5);
            width: 90%;
            max-width: 800px;
            text-align: center;
        }

        h2 {
            color: gold;
            margin-bottom: 20px;
        }

        .back-button {
            display: inline-block;
            padding: 10px;
            margin-bottom: 15px;
            background: gold;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            color: black;
            text-decoration: none;
            transition: 0.3s;
        }

        .back-button:hover {
            background: darkgoldenrod;
        }

        table {
            width: 100%;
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

        .action-link {
            color: blue;
            text-decoration: none;
            font-weight: bold;
            margin-right: 10px;
        }

        .action-link:hover {
            color: darkblue;
        }

        .delete-link {
            color: red;
        }

        .delete-link:hover {
            color: darkred;
        }
    </style>
</head>

<body>

    <div class="container">
        <h2>Gebruikers Beheren</h2>
        <a href="admin_dashboard.php" class="back-button">← Terug naar Dashboard</a>

        <table>
            <tr>
                <th>ID</th>
                <th>Gebruikersnaam</th>
                <th>Email</th>
                <th>Rol</th>
                <th>Acties</th>
            </tr>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?php echo $user['id']; ?></td>
                    <td><?php echo htmlspecialchars($user['username']); ?></td>
                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                    <td><?php echo $user['is_admin'] ? 'Admin' : 'Gebruiker'; ?></td>
                    <td>
                        <a href="edit_user.php?id=<?php echo $user['id']; ?>" class="action-link">Bewerken</a>
                        <a href="delete_user.php?id=<?php echo $user['id']; ?>" class="action-link delete-link" onclick="return confirm('Weet je zeker dat je deze gebruiker wilt verwijderen?');">Verwijderen</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>

</body>

</html>