<!DOCTYPE html>
<html lang="fr">
<head>
    <!-- Métadonnées et styles Bootstrap + personnalisés -->
    <meta charset="UTF-8">
    <title>Connexion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #87cefa 0%, #ffb6c1 100%);
            min-height: 100vh;
        }
        .card {
            border-radius: 1.5rem;
            background: #f0fff8;
        }
        .btn-fun {
            background: #00bfff;
            color: white;
        }
        .btn-fun:hover {
            background: #1e90ff;
        }
        .link-fun {
            color: #ff69b4;
        }
        .link-fun:hover {
            color: #00bfff;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card p-4 shadow">
                    <!-- Titre -->
                    <h2 class="text-center mb-4">Connexion</h2>
                    <!-- Formulaire de connexion -->
                    <form method="POST">
                        <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
                        <input type="password" name="password" class="form-control mb-3" placeholder="Mot de passe" required>
                        <button type="submit" name="login" class="btn btn-fun w-100">Se connecter</button>
                    </form>
                    <!-- Lien vers l'inscription -->
                    <div class="text-center mt-3">
                        <a href="index.php?page=register" class="link-fun">Créer un compte</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
