<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        body {
            background: url('admin_background.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            color: white;
        }

        .dashboard-container {
            background: rgba(0, 0, 0, 0.5);
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.5);
            width: 350px;
            text-align: center;
        }

        .dashboard-container h2 {
            margin-bottom: 20px;
            color: gold;
        }

        .dashboard-container a {
            display: block;
            padding: 10px;
            margin: 10px 0;
            background: gold;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            color: black;
            text-decoration: none;
            transition: 0.3s;
        }

        .dashboard-container a:hover {
            background: darkgoldenrod;
        }

        .logout-button {
            background: red !important;
            color: white !important;
        }

        .logout-button:hover {
            background: darkred !important;
        }
    </style>
</head>

<body>

    <div class="dashboard-container">
        <h2>Admin Dashboard</h2>
        <a href="manage_users.php">Gebruikers beheren</a>
        <a href="manage_questions.php">Vragen beheren</a>
        <a href="logout.php" class="logout-button">Uitloggen</a>
    </div>

</body>

</html>