<?php
require_once "models/User.php";

class UserController {

    // Gère l'inscription d'un nouvel utilisateur
    public function register() {
        if(isset($_POST['register'])) {
            $user = new User();
            $user->register($_POST['name'], $_POST['email'], $_POST['password']);
            header("Location: index.php?page=login");
        }
    }

    // Gère la connexion d'un utilisateur
    public function login() {
        if(isset($_POST['login'])) {
            $user = new User();
            $result = $user->login($_POST['email'], $_POST['password']);

            if($result) {
                // Connexion réussie, on démarre la session
                session_start();
                $_SESSION['user'] = $result;
                header("Location: index.php?page=dashboard");
            } else {
                // Identifiants incorrects
                echo "Email ou mot de passe incorrect";
            }
        }
    }

    // Récupère la liste des utilisateurs (avec pagination et recherche)
    public function listUsers() {
        $user = new User();
        $page = isset($_GET['p']) ? (int)$_GET['p'] : 1; // Page courante
        $limit = 10; // Nombre d'utilisateurs par page
        $offset = ($page - 1) * $limit;
        $q = isset($_GET['q']) ? trim($_GET['q']) : ''; // Terme de recherche

        if ($q !== '') {
            // Recherche par nom ou email
            $users = $user->searchUsers($q, $limit, $offset);
            $total = $user->countUsers($q);
        } else {
            // Liste simple
            $users = $user->getUsers($limit, $offset);
            $total = $user->countUsers();
        }
        // On retourne toutes les infos nécessaires à la vue
        return [
            'users' => $users,
            'total' => $total,
            'limit' => $limit,
            'page' => $page
        ];
    }

    // Supprime un utilisateur par son id
    public function delete() {
        if(isset($_GET['id'])) {
            $user = new User();
            $user->deleteUser($_GET['id']);
            header("Location: index.php?page=users");
        }
    }

    // Recherche d'utilisateurs (utilisé pour l'autocomplétion ou API)
    public function search() {
        $user = new User();
        $q = isset($_GET['q']) ? $_GET['q'] : '';
        $page = isset($_GET['p']) ? (int)$_GET['p'] : 1;
        $limit = 10;
        $offset = ($page - 1) * $limit;
        $users = $user->searchUsers($q, $limit, $offset);
        return $users;
    }

    // Gère la modification d'un utilisateur (affichage + traitement)
    public function edit() {
        $userModel = new User();
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
            // Traitement de la mise à jour
            $id = $_POST['id'];
            $name = $_POST['name'];
            $email = $_POST['email'];
            $role = $_POST['role'];
            $userModel->updateUser($id, $name, $email, $role);
            header("Location: index.php?page=users");
            exit;
        } else {
            // Affichage du formulaire pré-rempli
            if (isset($_GET['id'])) {
                $user = $userModel->getUserById($_GET['id']);
                require "views/edit_user.php";
            } else {
                header("Location: index.php?page=users");
                exit;
            }
        }
    }

}
