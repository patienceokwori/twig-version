<?php
require_once __DIR__ . '/../src/db.php';

$title = $_POST['title'];
$description = $_POST['description'];

$stmt = $pdo->prepare("INSERT INTO tickets (title, description) VALUES (?, ?)");
$stmt->execute([$title, $description]);

header("Location: tickets.php");
exit;
