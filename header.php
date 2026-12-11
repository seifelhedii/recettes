<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titre ?? 'Carnet de recettes') ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <nav>
            <a class="logo" href="index.php">Carnet de recettes</a>
            <div class="liens">
                <a href="index.php">Recettes</a>
                <?php if (utilisateur()): ?>
                    <a href="index.php?favoris=1">Favoris</a>
                    <a href="formulaire.php">+ Ajouter</a>
                    <form method="post" action="connexion.php" class="inline">
                        <?php champ_jeton(); ?>
                        <button type="submit" name="action" value="logout" class="secondaire">Déconnexion</button>
                    </form>
                <?php else: ?>
                    <a href="connexion.php">Connexion</a>
                <?php endif; ?>
            </div>
        </nav>
    </header>
    <main>
