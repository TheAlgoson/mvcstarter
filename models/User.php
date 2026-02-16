<?php
require_once "config/database.php";

class User {

    // Inscription d'un utilisateur
    public function register($name, $email, $password) {
        global $pdo;
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (name, email, password) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$name, $email, $hashedPassword]);
    }

    // Connexion d'un utilisateur
    public function login($email, $password) {
        global $pdo;
        $sql = "SELECT * FROM users WHERE email = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }

    // Récupérer tous les utilisateurs (sans pagination)
    public function getAllUsers() {
        global $pdo;
        $stmt = $pdo->query("SELECT * FROM users");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Supprimer un utilisateur par son id
    public function deleteUser($id) {
        global $pdo;
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        return $stmt->execute([$id]);
    }

    // Récupérer les utilisateurs avec pagination
    public function getUsers($limit = 10, $offset = 0) {
        global $pdo;
        $sql = "SELECT * FROM users LIMIT :limit OFFSET :offset";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Récupérer un utilisateur par son id
    public function getUserById($id) {
        global $pdo;
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Mettre à jour un utilisateur
    public function updateUser($id, $name, $email, $role) {
        global $pdo;
        $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ?, role = ? WHERE id = ?");
        return $stmt->execute([$name, $email, $role, $id]);
    }

    // Rechercher des utilisateurs par nom ou email avec pagination
    public function searchUsers($q, $limit = 10, $offset = 0) {
        global $pdo;
        $sql = "SELECT * FROM users WHERE name LIKE :q OR email LIKE :q LIMIT :limit OFFSET :offset";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':q', '%'.$q.'%', PDO::PARAM_STR);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Compter le nombre total d'utilisateurs (avec ou sans recherche)
    public function countUsers($q = '') {
        global $pdo;
        if ($q !== '') {
            $sql = "SELECT COUNT(*) as total FROM users WHERE name LIKE :q OR email LIKE :q";
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':q', '%'.$q.'%', PDO::PARAM_STR);
            $stmt->execute();
        } else {
            $sql = "SELECT COUNT(*) as total FROM users";
            $stmt = $pdo->query($sql);
        }
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }
}
