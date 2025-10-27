<?php
require '../src/db.php';
require '../vendor/autoload.php';

$loader = new \Twig\Loader\FilesystemLoader('../templates');
$twig = new \Twig\Environment($loader);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);

    if ($stmt->rowCount() > 0) {
        echo $twig->render('signup.twig', ['error' => 'Email already exists!']);
        exit;
    }

    $stmt = $pdo->prepare("INSERT INTO users (email, password) VALUES (?, ?)");
    if ($stmt->execute([$email, $password])) {
        header("Location: login.php"); // redirect to login page
        exit;
    } else {
        echo $twig->render('signup.twig', ['error' => 'Signup failed!']);
    }
} else {
    echo $twig->render('signup.twig');
}
