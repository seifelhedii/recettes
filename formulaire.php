<?php
require 'fonctions.php';
connexion_requise();
$id = (int) ($_GET['id'] ?? 0);
$r = $id ? recette($id) : [
    'titre' => '',
    'description' => '',
    'categorie' => 'Plat',
    'ingredients' => '',
    'etapes' => '',
    'duree' => 20,
    'image' => '',
    'auteur' => utilisateur(),
    'notes' => [],
    'commentaires' => [],
];

if (!$r || ($id && $r['auteur'] !== utilisateur())) {
    http_response_code(403);
    exit('Accès refusé');
}

$erreur = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifier_post();
    foreach (['titre', 'description', 'categorie', 'ingredients', 'etapes', 'image'] as $champ) {
        $r[$champ] = trim($_POST[$champ] ?? '');
    }

    $r['duree'] = (int) ($_POST['duree'] ?? 0);
    if (
        !$r['titre']
        || !$r['description']
        || !$r['ingredients']
        || !$r['etapes']
        || !in_array($r['categorie'], CATEGORIES, true)
        || $r['duree'] < 1
        || !image_valide($r['image'])
    ) {
        $erreur = 'Vérifiez les champs obligatoires, la durée et le lien de la photo.';
    } else {
        $id = enregistrer_recette($r, $id ?: null);
        rediriger('recette.php?id=' . $id);
    }
}
$titre = $id ? 'Modifier la recette' : 'Ajouter une recette';
require 'header.php';
?>
    <h1><?= e($titre) ?></h1>
    <form method="post" class="panneau formulaire">
        <?php champ_jeton(); ?>
        <?php if ($erreur): ?>
            <p class="erreur"><?= e($erreur) ?></p>
        <?php endif; ?>

        <label>
            Titre
            <input name="titre" required value="<?= e($r['titre']) ?>">
        </label>
        <label>
            Description
            <textarea name="description" required><?= e($r['description']) ?></textarea>
        </label>
        <label>
            Catégorie
            <select name="categorie">
                <?php foreach (CATEGORIES as $c): ?>
                    <option <?= $r['categorie'] === $c ? 'selected' : '' ?>><?= e($c) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>
            Durée (minutes)
            <input type="number" min="1" name="duree" required value="<?= e($r['duree']) ?>">
        </label>
        <label>
            Ingrédients (un par ligne)
            <textarea name="ingredients" rows="5" required><?= e($r['ingredients']) ?></textarea>
        </label>
        <label>
            Étapes (une par ligne)
            <textarea name="etapes" rows="5" required><?= e($r['etapes']) ?></textarea>
        </label>
        <label>
            Photo (URL facultative)
            <input type="url" name="image" value="<?= e($r['image']) ?>">
        </label>
        <button>Enregistrer</button>
        <a href="index.php">Annuler</a>
    </form>
