<?php
require 'fonctions.php';
$id = (int) ($_GET['id'] ?? 0);
$r = recette($id);
if (!$r) {
    http_response_code(404);
    exit('Recette introuvable');
}
$user = utilisateur();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifier_post();
    connexion_requise();
    $action = $_POST['action'] ?? '';
    if ($action === 'favori') {
        basculer_favori($user, $id);
    } elseif ($action === 'note') {
        $n = (int) ($_POST['note'] ?? 0);
        if ($n >= 1 && $n <= 5) {
            enregistrer_note($user, $id, $n);
        }
    } elseif ($action === 'commentaire') {
        $texte = trim($_POST['texte'] ?? '');
        if ($texte !== '') {
            ajouter_commentaire($user, $id, $texte);
        }
    } elseif ($action === 'supprimer' && $r['auteur'] === $user) {
        supprimer_recette($id);
        rediriger('index.php');
    }
    rediriger('recette.php?id=' . $id);
}
$titre = $r['titre'];
$estFavori = $user !== '' && est_favori($user, $id);
require 'header.php';
?>
    <a href="index.php">← Retour aux recettes</a>
    <h1><?= e($r['titre']) ?></h1>
    <p class="muted">
        <?= e($r['categorie']) ?> · <?= e($r['duree']) ?> min · <?= e(note($r)) ?> · Par <?= e($r['auteur']) ?>
    </p>
    <?php if ($r['image']): ?>
        <img class="photo" src="<?= e($r['image']) ?>" alt="<?= e($r['titre']) ?>">
    <?php endif; ?>
    <p><?= e($r['description']) ?></p>

    <div class="actions">
        <?php if ($user): ?>
            <form method="post">
                <?php champ_jeton(); ?>
                <button name="action" value="favori">
                    <?= $estFavori ? 'Retirer des favoris' : 'Ajouter aux favoris' ?>
                </button>
            </form>
            <?php if ($user === $r['auteur']): ?>
                <a class="bouton secondaire" href="formulaire.php?id=<?= $id ?>">Modifier</a>
                <form method="post">
                    <?php champ_jeton(); ?>
                    <button name="action" value="supprimer" class="danger">Supprimer</button>
                </form>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <section class="panneau">
        <h2>Ingrédients</h2>
        <ul>
            <?php foreach (explode("\n", $r['ingredients']) as $ligne): ?>
                <?php if (trim($ligne) !== ''): ?>
                    <li><?= e($ligne) ?></li>
                <?php endif; ?>
            <?php endforeach; ?>
        </ul>

        <h2>Préparation</h2>
        <ol>
            <?php foreach (explode("\n", $r['etapes']) as $ligne): ?>
                <?php if (trim($ligne) !== ''): ?>
                    <li><?= e($ligne) ?></li>
                <?php endif; ?>
            <?php endforeach; ?>
        </ol>
    </section>

    <section class="panneau">
        <h2>Notes et commentaires</h2>
        <?php if ($user): ?>
            <form method="post" class="actions">
                <?php champ_jeton(); ?>
                <label>
                    Votre note
                    <select name="note">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <option value="<?= $i ?>" <?= ($r['notes'][$user] ?? 5) === $i ? 'selected' : '' ?>>
                                <?= $i ?>/5
                            </option>
                        <?php endfor; ?>
                    </select>
                </label>
                <button name="action" value="note">Noter</button>
            </form>
            <form method="post" class="formulaire">
                <?php champ_jeton(); ?>
                <label>
                    Votre commentaire
                    <textarea name="texte" required></textarea>
                </label>
                <button name="action" value="commentaire">Publier</button>
            </form>
        <?php else: ?>
            <p><a href="connexion.php">Connectez-vous</a> pour noter ou commenter.</p>
        <?php endif; ?>

        <?php foreach ($r['commentaires'] as $c): ?>
            <div class="commentaire">
                <strong><?= e($c['auteur']) ?></strong>
                <p><?= e($c['texte']) ?></p>
            </div>
        <?php endforeach; ?>
        <?php if (!$r['commentaires']): ?>
            <p class="muted">Aucun commentaire.</p>
        <?php endif; ?>
    </section>
