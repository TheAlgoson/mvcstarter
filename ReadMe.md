# Application de gestion des utilisateurs – PHP MVC

## Présentation

Cette application web permet de gérer des utilisateurs (inscription, connexion, CRUD, recherche, pagination) avec une interface moderne et sécurisée grâce à Bootstrap.  
Elle est idéale pour un projet de BTS SIO, une soutenance ou une première commercialisation.

---

## Fonctionnalités

- Authentification (inscription, connexion, déconnexion)
- Tableau de bord avec gestion des utilisateurs (admin)
- Ajout, modification, suppression d’utilisateurs (CRUD)
- Recherche et pagination sur la liste des utilisateurs
- Gestion des rôles (admin/utilisateur)
- Sécurité : protection XSS, accès restreint, mots de passe hashés

---

## Installation

1. **Cloner le projet**
   ```bash
   git clone https://github.com/toncompte/tonprojet.git
   ```

2. **Configurer la base de données**
   - Crée une base de données MySQL/MariaDB.
   - Importe le fichier `database.sql` fourni.
   - Modifie la connexion dans `config/database.php` :
     ```php
     $pdo = new PDO('mysql:host=localhost;dbname=nom_de_ta_db', 'user', 'password');
     ```

3. **Lancer le serveur local**
   - Place le dossier dans `htdocs` (XAMPP) ou `www` (WAMP).
   - Accède à [http://localhost/mvcstarter/index.php](http://localhost/mvcstarter/index.php)

---

## Utilisation

- **Connexion** : via la page d’accueil.
- **Admin** : accès au dashboard, gestion complète des utilisateurs.
- **Utilisateur** : accès limité à son profil.

---

## Structure du projet

```
mvcstarter/
│
├── config/
│   └── database.php
├── controllers/
│   └── UserController.php
├── models/
│   └── User.php
├── views/
│   ├── login.php
│   ├── register.php
│   ├── dashboard.php
│   ├── users.php
│   └── edit_user.php
└── index.php
```

---

## Sécurité

- Accès aux pages protégées uniquement pour les utilisateurs connectés.
- Mots de passe hashés (bcrypt).
- Protection contre les failles XSS (affichage sécurisé).
- Vérification du rôle pour les actions sensibles.

---

## Auteur

- Nom Dylan Kenmoe
- Contact : ton.email@mail.com

---

> **Conseil** : Pour la soutenance ou la vente, exporte ce README en PDF (depuis Word, Google Docs ou un outil comme [pandoc](https://pandoc.org/)).
