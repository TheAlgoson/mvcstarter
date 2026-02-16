<?php
// Vérifie que l'utilisateur est connecté
if(!isset($_SESSION['user'])) {
    header("Location: index.php?page=login");
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <!-- Métadonnées et styles Bootstrap + personnalisés -->
    <meta charset="UTF-8">
    <title>Modifier utilisateur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #87cefa 0%, #ffb6c1 100%);
            min-height: 100vh;
        }
        .card {
            border-radius: 1.5rem;
            background: #fff8f0;
        }
        .btn-fun {
            background: #ff69b4;
            color: white;
        }
        .btn-fun:hover {
            background: #ff1493;
        }
        .link-fun {
            color: #00bfff;
        }
        .link-fun:hover {
            color: #ff69b4;
        }
    </style>
</head>
<body>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card p-4 shadow">
                <!-- Titre -->
                <h2 class="text-center mb-4">Modifier utilisateur</h2>
                <!-- Formulaire de modification -->
                <form method="POST">
                    <input type="hidden" name="id" value="<?= htmlspecialchars($user['id']) ?>">
                    <input type="text" name="name" class="form-control mb-3" value="<?= htmlspecialchars($user['name']) ?>" required>
                    <input type="email" name="email" class="form-control mb-3" value="<?= htmlspecialchars($user['email']) ?>" required>
                    <select name="role" class="form-control mb-3">
                        <option value="user" <?= $user['role']=='user'?'selected':'' ?>>Utilisateur</option>
                        <option value="admin" <?= $user['role']=='admin'?'selected':'' ?>>Admin</option>
                    </select>
                    <button type="submit" name="update" class="btn btn-fun w-100">Mettre à jour</button>
                </form>
                <!-- Lien retour liste -->
                <div class="text-center mt-3">
                    <a href="index.php?page=users" class="link-fun">Retour à la liste</a>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>