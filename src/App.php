<?php
namespace App;

use Twig\Loader\FilesystemLoader;
use Twig\Environment;

class App {
    private $twig;

    public function __construct() {
        $loader = new FilesystemLoader(__DIR__ . '/templates');
        $this->twig = new Environment($loader);
        session_start(); // start PHP session for auth simulation
    }

    public function run() {
        $page = $_GET['page'] ?? 'landing';

        // Simple routing
        switch ($page) {
            case 'login':
                echo $this->twig->render('login.twig', ['error' => $_SESSION['error'] ?? '']);
                unset($_SESSION['error']);
                break;

            case 'signup':
                echo $this->twig->render('signup.twig');
                break;

            case 'dashboard':
                $tickets = $this->getTickets();
                echo $this->twig->render('dashboard.twig', ['tickets' => $tickets]);
                break;

            default:
                echo $this->twig->render('landing.twig');
        }
    }

    private function getTickets() {
        // Replace with DB query; here we mock data
        return [
            ['title' => 'Bug #1', 'description' => 'Fix login bug', 'status' => 'open'],
            ['title' => 'Feature Request', 'description' => 'Add dark mode', 'status' => 'pending'],
        ];
    }
}
