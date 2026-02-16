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
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #ffb6c1 0%, #87cefa 100%);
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
                <div class="card p-4 shadow text-center">
                    <!-- Message de bienvenue -->
                    <h2>Bienvenue <?php echo $_SESSION['user']['name']; ?> 🎉</h2>
                    <a href="index.php?page=logout" class="btn btn-fun mt-4">Déconnexion</a>
                    <?php if(isset($_SESSION['user']['role']) && $_SESSION['user']['role'] === 'admin'): ?>
                        <hr>
                        <h4 class="mb-3">Liste des utilisateurs</h4>
                        <!-- Tableau des utilisateurs pour l'admin -->
                        <table class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>Nom</th>
                                    <th>Email</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($users) && is_array($users)): ?>
                                    <?php foreach($users as $user): ?>
                                        <?php if(is_array($user) && isset($user['name'], $user['email'], $user['id'])): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($user['name']); ?></td>
                                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                                <td>
                                                    <!-- Boutons d'action -->
                                                    <a href="index.php?page=edit&id=<?php echo $user['id']; ?>" class="btn btn-sm btn-warning">Modifier</a>
                                                    <a href="index.php?page=delete&id=<?php echo $user['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer cet utilisateur ?')">Supprimer</a>
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="3">Aucun utilisateur trouvé.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
