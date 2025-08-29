<?php
session_start();
require 'db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: manage_questions.php");
    exit;
}

$question_id = intval($_GET['id']);

$stmt = $pdo->prepare("DELETE FROM questions WHERE id = ?");
$stmt->execute([$question_id]);

header("Location: manage_questions.php");
exit;
