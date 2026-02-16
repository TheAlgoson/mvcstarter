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
    <title>Liste des utilisateurs</title>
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
            <div class="col-md-10">
                <div class="card p-4 shadow">
                    <!-- Titre -->
                    <h2 class="text-center mb-4">Liste des utilisateurs</h2>
                    <!-- Bouton d'ajout -->
                    <div class="mb-3 text-end">
                        <a href="index.php?page=register" class="btn btn-fun">Ajouter un utilisateur</a>
                    </div>
                    <!-- Formulaire de recherche -->
                    <form method="GET" class="mb-3 d-flex">
                        <input type="hidden" name="page" value="users">
                        <input type="text" name="q" class="form-control me-2" placeholder="Recherche nom ou email" value="<?= isset($_GET['q']) ? htmlspecialchars($_GET['q']) : '' ?>">
                        <button class="btn btn-fun">Rechercher</button>
                    </form>
                    <!-- Tableau des utilisateurs -->
                    <table class="table table-striped table-bordered align-middle">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nom</th>
                                <th>Email</th>
                                <th>Rôle</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach($users as $u): ?>
                            <tr>
                                <td><?= htmlspecialchars($u['id']) ?></td>
                                <td><?= htmlspecialchars($u['name']) ?></td>
                                <td><?= htmlspecialchars($u['email']) ?></td>
                                <td><?= htmlspecialchars($u['role']) ?></td>
                                <td>
                                    <!-- Boutons d'action -->
                                    <a href="index.php?page=edit&id=<?= $u['id'] ?>" class="btn btn-sm btn-warning me-1">Modifier</a>
                                    <a href="index.php?page=delete&id=<?= $u['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer cet utilisateur ?')">Supprimer</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                    <!-- Pagination -->
                    <div class="text-center mt-3">
                        <?php for($i=1; $i<=ceil($total/$limit); $i++): ?>
                            <a href="index.php?page=users&p=<?= $i ?>" class="btn btn-outline-primary btn-sm <?= ($i==$page)?'active':'' ?>">
                                <?= $i ?>
                            </a>
                        <?php endfor; ?>
                    </div>
                    <!-- Lien retour dashboard -->
                    <div class="text-center mt-3">
                        <a href="index.php?page=dashboard" class="link-fun">Retour au dashboard</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
