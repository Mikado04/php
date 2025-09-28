-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : dim. 28 sep. 2025 à 20:33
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
-- Base de données : `bibliotheque`
--

-- --------------------------------------------------------

--
-- Structure de la table `ajouter`
--

CREATE TABLE `ajouter` (
  `id_livre` int(11) NOT NULL,
  `id_lecteur` int(11) NOT NULL,
  `date_emprun` timestamp NOT NULL DEFAULT current_timestamp(),
  `date_retour` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `ajouter`
--

INSERT INTO `ajouter` (`id_livre`, `id_lecteur`, `date_emprun`, `date_retour`) VALUES
(10, 27, '2025-09-28 17:52:49', NULL),
(11, 27, '2025-09-28 17:52:48', NULL),
(12, 27, '2025-09-28 17:52:48', NULL),
(24, 27, '2025-09-28 17:52:47', NULL),
(25, 27, '2025-09-28 17:52:45', NULL),
(27, 27, '2025-09-28 17:52:46', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `lecteur`
--

CREATE TABLE `lecteur` (
  `id_lect` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `lecteur`
--

INSERT INTO `lecteur` (`id_lect`, `nom`, `prenom`, `email`, `password`) VALUES
(1, 'dfs', 'asfsdfe', 'seth@dfs', 'Atgmga40898'),
(3, 'dfs', 'asfsdfe', 'seth@dfd', 'fajsf'),
(4, '', '', '', ''),
(5, 'efowjkef', 'fwoejkf', 'seth@fs', 'Atgmga40898'),
(6, '', '', 'seth@sds', 'Atgmga40898'),
(8, '', '', 'seth@shjgbhjgb', 'Atgmga40898'),
(10, '', '', 'seth@sjfh', 'Atgmga40898'),
(19, 'yjug', 'uydth', 'seth@sjfhfwe', ''),
(20, 'yjug', 'uydth', 'seth@sjfhfwed', ''),
(22, 'yjug', 'uydth', 'seth@sjfhfweds', ''),
(26, '', '', 'seth@vsv', 'Atgmga40898'),
(27, '', '', 'seth@kjd', 'Atgmga40898');

-- --------------------------------------------------------

--
-- Structure de la table `livres`
--

CREATE TABLE `livres` (
  `id` int(11) NOT NULL,
  `titre` varchar(100) NOT NULL,
  `auteur` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `maison_edition` varchar(100) NOT NULL,
  `nombre_exemplair` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `livres`
--

INSERT INTO `livres` (`id`, `titre`, `auteur`, `description`, `maison_edition`, `nombre_exemplair`) VALUES
(10, 'La Mare au diable (1846)', 'George Sand', 'George Sand (1804–1876), de son vrai nom Aurore Dupin, est une des premières grandes femmes de lettres françaises. Figure libre et engagée, elle scandalisa son époque par sa vie amoureuse, son engagement politique et son choix de porter des vêtements masculins. Elle fut pourtant admirée par ses contemporains, dont Balzac et Flaubert. La Mare au diable est un roman champêtre qui célèbre la vie rurale et la nature. L’histoire raconte l’amour simple et pur entre Germain, un paysan veuf, et Marie, une jeune bergère. En exaltant la beauté du monde paysan et en dénonçant les injustices sociales, George Sand se fait la porte-parole d’une vision humaniste et égalitaire. Son style, empreint de lyrisme et de réalisme, en fait une pionnière du roman social.', 'Desessart (édition originale)', 400),
(11, 'Le Misanthrope (1666)', 'Molière', 'Molière (1622–1673), de son vrai nom Jean-Baptiste Poquelin, est l’un des dramaturges les plus célèbres de l’histoire. Fondateur de la Comédie-Française, il a révolutionné le théâtre avec ses comédies satiriques qui mêlent humour, critique sociale et analyse psychologique. Le Misanthrope raconte l’histoire d’Alceste, un homme intègre mais intransigeant, qui rejette l’hypocrisie et la mondanité de la société, mais se retrouve épris d’une femme coquette et frivole, Célimène. La pièce illustre le conflit entre l’idéal moral et les réalités sociales, avec une finesse et une ironie remarquables. Molière y pose une question toujours actuelle : peut-on vivre en société sans compromis ?\r\n', 'Théâtre du Palais-Royal (première représentation, édition imprimée ultérieure)', 600),
(12, 'Candide ou l’Optimisme (1759)', 'Voltaire', 'voltaire (1694–1778) est l’un des grands philosophes des Lumières. Écrivain, poète, dramaturge, historien et polémiste, il a combattu toute sa vie pour la tolérance, la liberté de penser et la justice. Candide, publié en 1759, est un conte philosophique qui raconte les aventures d’un jeune homme naïf, formé par son précepteur Pangloss à croire que « tout est pour le mieux dans le meilleur des mondes possibles ». Confronté aux guerres, aux catastrophes naturelles, aux persécutions et à la misère, Candide découvre peu à peu l’absurdité de cet optimisme béat. À travers une écriture vive, ironique et parfois cruelle, Voltaire dénonce l’intolérance religieuse, la guerre, l’esclavage et les injustices sociales. L’œuvre est un chef-d’œuvre de satire et de philosophie populaire, toujours étudiée aujourd’hui.\r\n', 'Édition clandestine à Genève (édition originale)', 1000),
(24, 'mhjgh', 'jgfjhh', 'hjghj', 'ghfg', 200),
(25, 'KJZEFZ', 'FZEJKF', 'ZEFJLE', 'KJZEF', 200),
(27, 'EZUEFJ', 'EZFLZ', 'ashjas', 'RGEG', 300);

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `ajouter`
--
ALTER TABLE `ajouter`
  ADD PRIMARY KEY (`id_livre`),
  ADD KEY `id_lecteur` (`id_lecteur`);

--
-- Index pour la table `lecteur`
--
ALTER TABLE `lecteur`
  ADD PRIMARY KEY (`id_lect`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Index pour la table `livres`
--
ALTER TABLE `livres`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `lecteur`
--
ALTER TABLE `lecteur`
  MODIFY `id_lect` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT pour la table `livres`
--
ALTER TABLE `livres`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `ajouter`
--
ALTER TABLE `ajouter`
  ADD CONSTRAINT `ajouter_ibfk_1` FOREIGN KEY (`id_lecteur`) REFERENCES `lecteur` (`id_lect`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `ajouter_ibfk_2` FOREIGN KEY (`id_livre`) REFERENCES `livres` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
