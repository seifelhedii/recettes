<?php
session_start();

const db_host = 'localhost';
const db_name = 'recette';
const db_user = 'root';
const db_password = '';
const CATEGORIES = ['Entrée', 'Plat', 'Dessert', 'Autre'];

function db(): PDO {
    static $connexion;

    if (!$connexion) {
        $connexion = new PDO(
            'mysql:host=' . db_host . ';dbname=' . db_name . ';charset=utf8mb4',
            db_user,
            db_password,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );
    }

    return $connexion;
}

function e($texte): string {
    return htmlspecialchars((string) $texte, ENT_QUOTES, 'UTF-8');
}

function rediriger($url): void {
    header('Location: ' . $url);
    exit;
}

function utilisateur(): string {
    return $_SESSION['user'] ?? '';
}

function connexion_requise(): void {
    $nom = utilisateur();

    if (!$nom) {
        rediriger('connexion.php');
    }

    if (!trouver_utilisateur($nom)) {
        unset($_SESSION['user']);
        $_SESSION['erreur_connexion'] = 'Votre compte est absent de la base MySQL. Reconnectez-vous avec un compte existant ou importez les comptes depuis data/recettes.json avec migrer_json.php.';
        rediriger('connexion.php');
    }
}

function trouver_utilisateur(string $nom): ?array {
    $requete = db()->prepare('SELECT id, username, password_hash FROM `user` WHERE username = ?');
    $requete->execute([$nom]);
    $utilisateur = $requete->fetch();

    return $utilisateur ?: null;
}

function inscrire_utilisateur(string $nom, string $motDePasse): bool {
    try {
        $requete = db()->prepare('INSERT INTO `user` (username, password_hash) VALUES (?, ?)');
        $requete->execute([$nom, password_hash($motDePasse, PASSWORD_DEFAULT)]);

        return true;
    } catch (PDOException $erreur) {
        if ($erreur->getCode() === '23000') {
            return false;
        }

        throw $erreur;
    }
}

function id_utilisateur(string $nom): int {
    $requete = db()->prepare('SELECT id FROM `user` WHERE username = ?');
    $requete->execute([$nom]);
    $id = $requete->fetchColumn();

    if ($id === false) {
        throw new RuntimeException('Utilisateur introuvable.');
    }

    return (int) $id;
}

function charger_interactions(array &$recettes): void {
    if (!$recettes) {
        return;
    }

    $ids = array_column($recettes, 'id');
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $parId = [];

    foreach ($recettes as $index => $recette) {
        $recettes[$index]['notes'] = [];
        $recettes[$index]['commentaires'] = [];
        $parId[$recette['id']] = $index;
    }

    $requete = db()->prepare(
        "SELECT n.recette_id, u.username, n.note
         FROM notes n
         JOIN `user` u ON u.id = n.user_id
         WHERE n.recette_id IN ($placeholders)"
    );
    $requete->execute($ids);

    foreach ($requete as $note) {
        $recettes[$parId[$note['recette_id']]]['notes'][$note['username']] = (int) $note['note'];
    }

    $requete = db()->prepare(
        "SELECT c.recette_id, u.username, c.texte
         FROM commentaires c
         JOIN `user` u ON u.id = c.user_id
         WHERE c.recette_id IN ($placeholders)
         ORDER BY c.id"
    );
    $requete->execute($ids);

    foreach ($requete as $commentaire) {
        $recettes[$parId[$commentaire['recette_id']]]['commentaires'][] = [
            'auteur' => $commentaire['username'],
            'texte' => $commentaire['texte'],
        ];
    }
}

function toutes_recettes(): array {
    $recettes = db()->query(
        "SELECT r.id, r.titre, r.description, r.categorie, r.ingredients, r.etapes,
                r.duree, r.image, COALESCE(u.username, 'Cuisine') AS auteur
         FROM recettes r
         LEFT JOIN `user` u ON u.id = r.auteur_id
         ORDER BY r.id DESC"
    )->fetchAll();

    foreach ($recettes as &$recette) {
        $recette['id'] = (int) $recette['id'];
        $recette['duree'] = (int) $recette['duree'];
    }
    unset($recette);

    charger_interactions($recettes);

    return $recettes;
}

function recette(int $id): ?array {
    $requete = db()->prepare(
        "SELECT r.id, r.titre, r.description, r.categorie, r.ingredients, r.etapes,
                r.duree, r.image, COALESCE(u.username, 'Cuisine') AS auteur
         FROM recettes r
         LEFT JOIN `user` u ON u.id = r.auteur_id
         WHERE r.id = ?"
    );
    $requete->execute([$id]);
    $recettes = $requete->fetchAll();

    if (!$recettes) {
        return null;
    }

    $recettes[0]['id'] = (int) $recettes[0]['id'];
    $recettes[0]['duree'] = (int) $recettes[0]['duree'];
    charger_interactions($recettes);

    return $recettes[0];
}

function enregistrer_recette(array $recette, ?int $id = null): int {
    $champs = [
        $recette['titre'],
        $recette['description'],
        $recette['categorie'],
        $recette['ingredients'],
        $recette['etapes'],
        $recette['duree'],
        $recette['image'] !== '' ? $recette['image'] : null,
    ];

    if ($id === null) {
        $requete = db()->prepare(
            'INSERT INTO recettes
                (titre, description, categorie, ingredients, etapes, duree, image, auteur_id)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $requete->execute([...$champs, id_utilisateur(utilisateur())]);

        return (int) db()->lastInsertId();
    }

    $requete = db()->prepare(
        'UPDATE recettes
         SET titre = ?, description = ?, categorie = ?, ingredients = ?, etapes = ?, duree = ?, image = ?
         WHERE id = ? AND auteur_id = ?'
    );
    $requete->execute([...$champs, $id, id_utilisateur(utilisateur())]);

    return $id;
}

function supprimer_recette(int $id): void {
    $requete = db()->prepare(
        'DELETE FROM recettes WHERE id = ? AND auteur_id = ?'
    );
    $requete->execute([$id, id_utilisateur(utilisateur())]);
}

function favoris_utilisateur(string $nom): array {
    $requete = db()->prepare(
        'SELECT f.recette_id
         FROM favoris f
         JOIN `user` u ON u.id = f.user_id
         WHERE u.username = ?'
    );
    $requete->execute([$nom]);

    return array_map('intval', $requete->fetchAll(PDO::FETCH_COLUMN));
}

function est_favori(string $nom, int $recetteId): bool {
    $requete = db()->prepare(
        'SELECT 1
         FROM favoris f
         JOIN `user` u ON u.id = f.user_id
         WHERE u.username = ? AND f.recette_id = ?'
    );
    $requete->execute([$nom, $recetteId]);

    return (bool) $requete->fetchColumn();
}

function basculer_favori(string $nom, int $recetteId): void {
    $connexion = db();
    $utilisateurId = id_utilisateur($nom);
    $connexion->beginTransaction();

    try {
        $requete = $connexion->prepare('DELETE FROM favoris WHERE user_id = ? AND recette_id = ?');
        $requete->execute([$utilisateurId, $recetteId]);

        if ($requete->rowCount() === 0) {
            $requete = $connexion->prepare('INSERT INTO favoris (user_id, recette_id) VALUES (?, ?)');
            $requete->execute([$utilisateurId, $recetteId]);
        }

        $connexion->commit();
    } catch (Throwable $erreur) {
        $connexion->rollBack();
        throw $erreur;
    }
}

function enregistrer_note(string $nom, int $recetteId, int $note): void {
    $requete = db()->prepare(
        'INSERT INTO notes (user_id, recette_id, note) VALUES (?, ?, ?)
         ON DUPLICATE KEY UPDATE note = VALUES(note)'
    );
    $requete->execute([id_utilisateur($nom), $recetteId, $note]);
}

function ajouter_commentaire(string $nom, int $recetteId, string $texte): void {
    $requete = db()->prepare(
        'INSERT INTO commentaires (user_id, recette_id, texte) VALUES (?, ?, ?)'
    );
    $requete->execute([id_utilisateur($nom), $recetteId, $texte]);
}

function note(array $recette): string {
    $notes = $recette['notes'] ?? [];

    return count($notes)
        ? round(array_sum($notes) / count($notes), 1) . '/5'
        : 'Pas encore notée';
}

function jeton(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }

    return $_SESSION['csrf'];
}

function verifier_post(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !hash_equals(jeton(), $_POST['csrf'] ?? '')) {
        http_response_code(403);
        exit('Requête invalide');
    }
}

function champ_jeton(): void {
    echo '<input type="hidden" name="csrf" value="' . e(jeton()) . '">';
}

function image_valide(string $url): bool {
    return $url === '' || filter_var($url, FILTER_VALIDATE_URL)
        && in_array(parse_url($url, PHP_URL_SCHEME), ['http', 'https'], true);
}
