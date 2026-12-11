<?php
require 'fonctions.php';
$inscription = isset($_GET['inscription']);
$erreur = $_SESSION['erreur_connexion'] ?? '';
unset($_SESSION['erreur_connexion']);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifier_post();
    if (($_POST['action'] ?? '') === 'logout') {
        session_destroy();
        rediriger('index.php');
    }

    $nom = trim($_POST['nom'] ?? '');
    $mdp = $_POST['mdp'] ?? '';

    if ($inscription) {
        if (!preg_match('/^[a-zA-Z][a-zA-Z0-9_]{2,29}$/', $nom) || strlen($mdp) < 8) {
            $erreur = 'Pseudo de 3 à 30 caractères (lettres, chiffres, _ ; commence par une lettre) et mot de passe de 8 caractères minimum.';
        } elseif (!inscrire_utilisateur($nom, $mdp)) {
            $erreur = 'Ce pseudo existe déjà.';
        }
    } else {
        $compte = trouver_utilisateur($nom);
        if (!$compte || !password_verify($mdp, $compte['password_hash'])) {
            $erreur = 'Identifiants incorrects.';
        }
    }

    if (!$erreur) {
        session_regenerate_id(true);
        $_SESSION['user'] = $nom;
        rediriger('index.php');
    }
}
$titre = $inscription ? 'Inscription' : 'Connexion';
require 'header.php';
?>
    <h1><?= e($titre) ?></h1>
    <form method="post" class="panneau formulaire court">
        <?php champ_jeton(); ?>
        <?php if ($erreur): ?>
            <p class="erreur"><?= e($erreur) ?></p>
        <?php endif; ?>

        <label>
            Pseudo
            <input name="nom" required>
        </label>
        <label>
            Mot de passe
            <input name="mdp" type="password" required>
        </label>
        <button><?= e($titre) ?></button>
        <?php if ($inscription): ?>
            <a href="connexion.php">Déjà un compte ?</a>
        <?php else: ?>
            <a href="connexion.php?inscription=1">Créer un compte</a>
        <?php endif; ?>
    </form>
