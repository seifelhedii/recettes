-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : lun. 14 déc. 2026 à 08:45
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `recette`
--

-- --------------------------------------------------------

--
-- Structure de la table `commentaires`
--

CREATE TABLE `commentaires` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `recette_id` int(10) UNSIGNED NOT NULL,
  `texte` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `commentaires`
--

INSERT INTO `commentaires` (`id`, `user_id`, `recette_id`, `texte`, `created_at`) VALUES
(1, 1, 1, 'Salut', '2026-12-11 21:15:29');

-- --------------------------------------------------------

--
-- Structure de la table `favoris`
--

CREATE TABLE `favoris` (
  `user_id` int(10) UNSIGNED NOT NULL,
  `recette_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `favoris`
--

INSERT INTO `favoris` (`user_id`, `recette_id`) VALUES
(1, 1);

-- --------------------------------------------------------

--
-- Structure de la table `notes`
--

CREATE TABLE `notes` (
  `user_id` int(10) UNSIGNED NOT NULL,
  `recette_id` int(10) UNSIGNED NOT NULL,
  `note` tinyint(3) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `notes`
--

INSERT INTO `notes` (`user_id`, `recette_id`, `note`) VALUES
(1, 1, 5);

-- --------------------------------------------------------

--
-- Structure de la table `recettes`
--

CREATE TABLE `recettes` (
  `id` int(10) UNSIGNED NOT NULL,
  `titre` varchar(150) NOT NULL,
  `description` text NOT NULL,
  `categorie` varchar(30) NOT NULL,
  `ingredients` text NOT NULL,
  `etapes` text NOT NULL,
  `duree` smallint(5) UNSIGNED NOT NULL,
  `image` varchar(2048) DEFAULT NULL,
  `auteur_id` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `recettes`
--

INSERT INTO `recettes` (`id`, `titre`, `description`, `categorie`, `ingredients`, `etapes`, `duree`, `image`, `auteur_id`, `created_at`) VALUES
(1, 'Crepe', 'Pour des crêpes légères et fines à l\'eau et au lait (environ 12 à 15 crêpes), mélangez 250 g de farine, 3 œufs, 250 ml de lait, 250 ml d\'eau, 2 cuillères à soupe d\'huile ou de beurre fondu, 2 cuillères à soupe de sucre (ou rien pour du salé) et 1 pincée de sel', 'Plat', '• 250 g de farine (type T45 ou T55)\r\n• 3 œufs\r\n• 250 ml de lait (entier ou demi-écrémé)\r\n• 250 ml d\'eau (plate, ou gazeuse pour encore plus de légèreté)\r\n• 2 c. à soupe d\'huile neutre ou de beurre fondu\r\n• 2 c. à soupe de sucre (facultatif pour une version salée)\r\n• 1 pincée de sel\r\n• Optionnel : un peu d\'arome vanille', '1. Mélanger les secs : versez la farine, le sel et le sucre dans un saladier, puis creusez un puits au centre.\r\n2. Ajouter les œufs et la matière grasse : cassez les œufs au centre et ajoutez l\'huile ou le beurre fondu, puis commencez à fouetter.\r\n3. Détendre la pâte : versez progressivement le lait puis l\'eau tout en fouettant pour obtenir une pâte fluide et sans grumeaux. Ajoutez l\'arôme si souhaité.\r\n4. Laisser reposer : couvrez et laissez reposer 30 minutes à 1 heure (optionnel si vous êtes pressé, mais la pâte se tient mieux).\r\n5. Cuire : faites chauffer une poêle légèrement graissée sur feu moyen-vif. Versez une louche de pâte, inclinez la poêle pour répartir finement, puis faites dorer environ 1 à 2 minutes de chaque côté.', 20, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRO1disgpbTrih8Hwc31fPOZqrBZp2nWPpZXK9WBwq2S7cjniO417JiigA_&s=10', 1, '2026-12-11 21:15:22');

-- --------------------------------------------------------

--
-- Structure de la table `user`
--

CREATE TABLE `user` (
  `id` int(10) UNSIGNED NOT NULL,
  `username` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `user`
--

INSERT INTO `user` (`id`, `username`, `password_hash`, `created_at`) VALUES
(1, 'Seif', '$2y$10$CZyS3wnViSnRuDMykSDq0.nwK7knf18Ngt4SERswS9UNwG8Q6NRLy', '2026-12-11 21:14:19');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `commentaires`
--
ALTER TABLE `commentaires`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_commentaires_recette` (`recette_id`,`id`),
  ADD KEY `fk_commentaires_user` (`user_id`);

--
-- Index pour la table `favoris`
--
ALTER TABLE `favoris`
  ADD PRIMARY KEY (`user_id`,`recette_id`),
  ADD KEY `fk_favoris_recette` (`recette_id`);

--
-- Index pour la table `notes`
--
ALTER TABLE `notes`
  ADD PRIMARY KEY (`user_id`,`recette_id`),
  ADD KEY `fk_notes_recette` (`recette_id`);

--
-- Index pour la table `recettes`
--
ALTER TABLE `recettes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_recettes_auteur` (`auteur_id`);

--
-- Index pour la table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `commentaires`
--
ALTER TABLE `commentaires`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `recettes`
--
ALTER TABLE `recettes`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `commentaires`
--
ALTER TABLE `commentaires`
  ADD CONSTRAINT `fk_commentaires_recette` FOREIGN KEY (`recette_id`) REFERENCES `recettes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_commentaires_user` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `favoris`
--
ALTER TABLE `favoris`
  ADD CONSTRAINT `fk_favoris_recette` FOREIGN KEY (`recette_id`) REFERENCES `recettes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_favoris_user` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `notes`
--
ALTER TABLE `notes`
  ADD CONSTRAINT `fk_notes_recette` FOREIGN KEY (`recette_id`) REFERENCES `recettes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_notes_user` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `recettes`
--
ALTER TABLE `recettes`
  ADD CONSTRAINT `fk_recettes_auteur` FOREIGN KEY (`auteur_id`) REFERENCES `user` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
