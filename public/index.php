<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Twig\Loader\FilesystemLoader;
use Twig\Environment;

// Initialize Twig
$loader = new FilesystemLoader(__DIR__ . '/../templates');
$twig = new Environment($loader, [
    'cache' => false,
]);

// Simple router
$page = $_GET['page'] ?? 'landing';

// Simulate session token
$session = $_COOKIE['ticketapp_session'] ?? null;

// Routes that require login
$protected_routes = ['dashboard'];

if (in_array($page, $protected_routes) && !$session) {
    // Redirect to login if not authenticated
    header("Location: index.php?page=login");
    exit;
}

switch ($page) {
    case 'login':
        echo $twig->render('login.twig', ['app_name' => 'Ticket App']);
        break;

    case 'signup':
        echo $twig->render('signup.twig', ['app_name' => 'Ticket App']);
        break;

    case 'dashboard':
        echo $twig->render('dashboard.twig', ['app_name' => 'Ticket App']);
        break;

    case 'landing':
    default:
        echo $twig->render('landing.twig', ['app_name' => 'Ticket App']);
        break;
}
