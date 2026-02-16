<?php
if(session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once "controllers/UserController.php";

$page = isset($_GET['page']) ? $_GET['page'] : 'login';

$controller = new UserController();

switch($page) {

    case 'register':
        $controller->register();
        require_once "views/register.php";
        break;

    case 'login':
        $controller->login();
        require_once "views/login.php";
        break;

    case 'dashboard':
        if(!isset($_SESSION['user'])) {
            header("Location: index.php?page=login");
            exit;
        }
        // On ne charge les utilisateurs que pour l'admin
        $users = [];
        if(isset($_SESSION['user']['role']) && $_SESSION['user']['role'] === 'admin') {
            $data = $controller->listUsers();
            $users = $data['users'];
        }
        require_once "views/dashboard.php";
        break;

    case 'logout':
        session_destroy();
            header("Location: index.php?page=login");
         break;

    case 'users':
    if($_SESSION['user']['role'] !== 'admin') {
        die("Accès refusé");
    }
    $data = $controller->listUsers();
    $users = $data['users'];
    $total = $data['total'];
    $limit = $data['limit'];
    $page = $data['page'];
    require_once "views/users.php";
    break;

    case 'edit':
        // Ajoute la logique pour afficher/modifier un utilisateur
        $controller->edit();
        break;

    case 'delete':
        $controller->delete();
        break;



    default:
        require_once "views/login.php";
}
