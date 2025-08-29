<?php
require 'db.php';

$stmt = $pdo->prepare("SELECT * FROM questions ORDER BY id ASC");
$stmt->execute();
$questions = $stmt->fetchAll(PDO::FETCH_ASSOC);

header('Content-Type: application/json');
echo json_encode($questions);
?>
