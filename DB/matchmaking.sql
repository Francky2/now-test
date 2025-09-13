-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : sam. 13 sep. 2025 à 22:42
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `matchmaking`
--

-- --------------------------------------------------------

--
-- Structure de la table `eleves`
--

CREATE TABLE `eleves` (
  `id` int(11) NOT NULL,
  `nom` varchar(255) NOT NULL,
  `niveau` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `eleves`
--

INSERT INTO `eleves` (`id`, `nom`, `niveau`) VALUES
(1, 'Ali', 'Lycée'),
(2, 'Yasmine', 'Collège'),
(3, 'Karim', 'Terminale'),
(4, 'Franck', 'Terminale');

-- --------------------------------------------------------

--
-- Structure de la table `eleves_disponibilites`
--

CREATE TABLE `eleves_disponibilites` (
  `id` int(11) NOT NULL,
  `eleve_id` int(11) DEFAULT NULL,
  `jour` varchar(20) DEFAULT NULL,
  `debut` int(11) DEFAULT NULL,
  `fin` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `eleves_disponibilites`
--

INSERT INTO `eleves_disponibilites` (`id`, `eleve_id`, `jour`, `debut`, `fin`) VALUES
(1, 1, 'lundi', 18, 20),
(2, 2, 'mercredi', 14, 16),
(3, 3, 'lundi', 18, 20),
(6, 4, 'Samedi', 8, 10),
(7, 4, 'Samedi', 14, 16);

-- --------------------------------------------------------

--
-- Structure de la table `eleves_matieres`
--

CREATE TABLE `eleves_matieres` (
  `id` int(11) NOT NULL,
  `eleve_id` int(11) DEFAULT NULL,
  `matiere` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `eleves_matieres`
--

INSERT INTO `eleves_matieres` (`id`, `eleve_id`, `matiere`) VALUES
(1, 1, 'Mathématiques'),
(2, 2, 'Physique'),
(3, 3, 'Français'),
(4, 4, 'Physique');

-- --------------------------------------------------------

--
-- Structure de la table `tuteurs`
--

CREATE TABLE `tuteurs` (
  `id` int(11) NOT NULL,
  `nom` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `tuteurs`
--

INSERT INTO `tuteurs` (`id`, `nom`) VALUES
(1, 'Ahmed'),
(2, 'Sarah'),
(3, 'Karim'),
(4, 'Ferd'),
(5, 'Ferd');

-- --------------------------------------------------------

--
-- Structure de la table `tuteurs_disponibilites`
--

CREATE TABLE `tuteurs_disponibilites` (
  `id` int(11) NOT NULL,
  `tuteur_id` int(11) DEFAULT NULL,
  `jour` varchar(20) DEFAULT NULL,
  `debut` int(11) DEFAULT NULL,
  `fin` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `tuteurs_disponibilites`
--

INSERT INTO `tuteurs_disponibilites` (`id`, `tuteur_id`, `jour`, `debut`, `fin`) VALUES
(1, 1, 'lundi', 18, 20),
(2, 1, 'mercredi', 16, 20),
(3, 1, 'samedi', 10, 22),
(4, 2, 'mercredi', 14, 16),
(5, 2, 'samedi', 10, 22),
(6, 3, 'lundi', 18, 20);

-- --------------------------------------------------------

--
-- Structure de la table `tuteurs_matieres`
--

CREATE TABLE `tuteurs_matieres` (
  `id` int(11) NOT NULL,
  `tuteur_id` int(11) DEFAULT NULL,
  `matiere` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `tuteurs_matieres`
--

INSERT INTO `tuteurs_matieres` (`id`, `tuteur_id`, `matiere`) VALUES
(1, 1, 'Mathématiques'),
(2, 2, 'Physique'),
(3, 3, 'Français'),
(4, 5, 'Physique');

-- --------------------------------------------------------

--
-- Structure de la table `tuteurs_niveaux`
--

CREATE TABLE `tuteurs_niveaux` (
  `id` int(11) NOT NULL,
  `tuteur_id` int(11) DEFAULT NULL,
  `niveau` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `tuteurs_niveaux`
--

INSERT INTO `tuteurs_niveaux` (`id`, `tuteur_id`, `niveau`) VALUES
(1, 1, 'Lycée'),
(2, 2, 'Collège'),
(3, 2, 'Lycée'),
(4, 3, 'Terminale'),
(5, 5, 'Terminale');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `eleves`
--
ALTER TABLE `eleves`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `eleves_disponibilites`
--
ALTER TABLE `eleves_disponibilites`
  ADD PRIMARY KEY (`id`),
  ADD KEY `eleve_id` (`eleve_id`);

--
-- Index pour la table `eleves_matieres`
--
ALTER TABLE `eleves_matieres`
  ADD PRIMARY KEY (`id`),
  ADD KEY `eleve_id` (`eleve_id`);

--
-- Index pour la table `tuteurs`
--
ALTER TABLE `tuteurs`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `tuteurs_disponibilites`
--
ALTER TABLE `tuteurs_disponibilites`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tuteur_id` (`tuteur_id`);

--
-- Index pour la table `tuteurs_matieres`
--
ALTER TABLE `tuteurs_matieres`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tuteur_id` (`tuteur_id`);

--
-- Index pour la table `tuteurs_niveaux`
--
ALTER TABLE `tuteurs_niveaux`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tuteur_id` (`tuteur_id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `eleves`
--
ALTER TABLE `eleves`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `eleves_disponibilites`
--
ALTER TABLE `eleves_disponibilites`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT pour la table `eleves_matieres`
--
ALTER TABLE `eleves_matieres`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `tuteurs`
--
ALTER TABLE `tuteurs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `tuteurs_disponibilites`
--
ALTER TABLE `tuteurs_disponibilites`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT pour la table `tuteurs_matieres`
--
ALTER TABLE `tuteurs_matieres`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `tuteurs_niveaux`
--
ALTER TABLE `tuteurs_niveaux`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `eleves_disponibilites`
--
ALTER TABLE `eleves_disponibilites`
  ADD CONSTRAINT `eleves_disponibilites_ibfk_1` FOREIGN KEY (`eleve_id`) REFERENCES `eleves` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `eleves_matieres`
--
ALTER TABLE `eleves_matieres`
  ADD CONSTRAINT `eleves_matieres_ibfk_1` FOREIGN KEY (`eleve_id`) REFERENCES `eleves` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `tuteurs_disponibilites`
--
ALTER TABLE `tuteurs_disponibilites`
  ADD CONSTRAINT `tuteurs_disponibilites_ibfk_1` FOREIGN KEY (`tuteur_id`) REFERENCES `tuteurs` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `tuteurs_matieres`
--
ALTER TABLE `tuteurs_matieres`
  ADD CONSTRAINT `tuteurs_matieres_ibfk_1` FOREIGN KEY (`tuteur_id`) REFERENCES `tuteurs` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `tuteurs_niveaux`
--
ALTER TABLE `tuteurs_niveaux`
  ADD CONSTRAINT `tuteurs_niveaux_ibfk_1` FOREIGN KEY (`tuteur_id`) REFERENCES `tuteurs` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
