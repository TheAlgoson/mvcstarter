<!DOCTYPE html>
<html lang="fr">
<head>
    <!-- Métadonnées et styles Bootstrap + personnalisés -->
    <meta charset="UTF-8">
    <title>Inscription</title>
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
            <div class="col-md-5">
                <div class="card p-4 shadow">
                    <!-- Titre -->
                    <h2 class="text-center mb-4">Inscription</h2>
                    <!-- Formulaire d'inscription -->
                    <form method="POST">
                        <input type="text" name="name" class="form-control mb-3" placeholder="Nom" required>
                        <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
                        <input type="password" name="password" class="form-control mb-3" placeholder="Mot de passe" required>
                        <button type="submit" name="register" class="btn btn-fun w-100">S'inscrire</button>
                    </form>
                    <!-- Lien vers la connexion -->
                    <div class="text-center mt-3">
                        <a href="index.php?page=login" class="link-fun">Se connecter</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
