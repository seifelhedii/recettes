<?php
require 'fonctions.php';

$recettes = toutes_recettes();
$recherche = trim((string) ($_GET['q'] ?? ''));
$categorie = (string) ($_GET['categorie'] ?? '');
$favoris = isset($_GET['favoris']);
$listeFavoris = $favoris && utilisateur() ? favoris_utilisateur(utilisateur()) : [];
$titre = $favoris ? 'Mes favoris' : 'Toutes les recettes';

require 'header.php';
?>
    <h1><?= e($titre) ?></h1>
    <p class="muted">Retrouvez et partagez vos idées de cuisine.</p>

    <form method="get" class="filtres">
        <?php if ($favoris): ?>
            <input type="hidden" name="favoris" value="1">
        <?php endif; ?>

        <input name="q" placeholder="Nom ou ingrédient" value="<?= e($recherche) ?>">
        <select name="categorie">
            <option value="">Toutes les catégories</option>
            <?php foreach (CATEGORIES as $categorieDisponible): ?>
                <option value="<?= e($categorieDisponible) ?>" <?= $categorie === $categorieDisponible ? 'selected' : '' ?>>
                    <?= e($categorieDisponible) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Rechercher</button>
        <a href="index.php<?= $favoris ? '?favoris=1' : '' ?>">Réinitialiser</a>
    </form>

    <div class="grille">
        <?php
        $nombre = 0;
        foreach ($recettes as $recetteAffichee):
            if (
                $recherche !== '' && stripos($recetteAffichee['titre'] . ' ' . $recetteAffichee['ingredients'], $recherche) === false
                || $categorie !== '' && $recetteAffichee['categorie'] !== $categorie
                || $favoris && !in_array($recetteAffichee['id'], $listeFavoris, true)
            ) {
                continue;
            }

            $nombre++;
        ?>
            <article class="carte">
                <?php if (!empty($recetteAffichee['image'])): ?>
                    <img src="<?= e($recetteAffichee['image']) ?>" alt="<?= e($recetteAffichee['titre']) ?>">
                <?php endif; ?>
                <span class="tag"><?= e($recetteAffichee['categorie']) ?></span>
                <h2>
                    <a href="recette.php?id=<?= (int) $recetteAffichee['id'] ?>">
                        <?= e($recetteAffichee['titre']) ?>
                    </a>
                </h2>
                <p><?= e($recetteAffichee['description']) ?></p>
                <p class="muted"><?= e($recetteAffichee['duree']) ?> min · <?= e(note($recetteAffichee)) ?></p>
                <a class="bouton" href="recette.php?id=<?= (int) $recetteAffichee['id'] ?>">Voir la recette</a>
            </article>
        <?php endforeach; ?>
    </div>

    <?php if ($nombre === 0): ?>
        <p>Aucune recette trouvée.</p>
    <?php endif; ?>
