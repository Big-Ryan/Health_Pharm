-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Hôte : localhost
-- Généré le : dim. 14 juil. 2024 à 19:51
-- Version du serveur : 10.4.24-MariaDB
-- Version de PHP : 8.1.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `pharmacie`
--

-- --------------------------------------------------------

--
-- Structure de la table `administrateurs`
--

CREATE TABLE `administrateurs` (
  `id` int(11) NOT NULL,
  `nom` varchar(255) NOT NULL,
  `prenom` varchar(255) NOT NULL,
  `telephone` varchar(20) NOT NULL,
  `adresse` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `administrateurs`
--

INSERT INTO `administrateurs` (`id`, `nom`, `prenom`, `telephone`, `adresse`, `email`, `mot_de_passe`) VALUES
(1, 'dumping', 'hack', '677554433', 'aucun', 'hackdumping@gmail.com', 'qwerty');

-- --------------------------------------------------------

--
-- Structure de la table `fournisseurs`
--

CREATE TABLE `fournisseurs` (
  `code` varchar(255) NOT NULL,
  `nom` varchar(255) NOT NULL,
  `adresse` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `telephone` varchar(20) NOT NULL,
  `duree_contrat` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `fournisseurs`
--

INSERT INTO `fournisseurs` (`code`, `nom`, `adresse`, `email`, `telephone`, `duree_contrat`) VALUES
('1', 'Maurice', 'Douala', 'maurice123@gmail.com', '688888888', 10);

-- --------------------------------------------------------

--
-- Structure de la table `medicaments`
--

CREATE TABLE `medicaments` (
  `code_produit` varchar(100) NOT NULL,
  `nom` varchar(255) NOT NULL,
  `dosage` varchar(50) NOT NULL,
  `forme_pharmaceutique` varchar(50) NOT NULL,
  `unite_stockage` varchar(50) NOT NULL,
  `type_m` varchar(50) NOT NULL,
  `date_peremption` varchar(30) NOT NULL,
  `quantite_en_stock` int(11) NOT NULL,
  `prix` decimal(10,2) NOT NULL,
  `code` varchar(255) NOT NULL,
  `typ` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `medicaments`
--

INSERT INTO `medicaments` (`code_produit`, `nom`, `dosage`, `forme_pharmaceutique`, `unite_stockage`, `type_m`, `date_peremption`, `quantite_en_stock`, `prix`, `code`, `typ`) VALUES
('1001', 'paracetamol', '200mg', 'rond', '23', 'antibiotique', '2024-07-25', 23, '500.00', '1', 'Approvisionnement'),
('1002', 'bimalarim', '23mg', 'tablette', '3', 'antibiotique', '2024-08-07', 4, '600.00', '1', 'Approvisionnement'),
('1003', 'eferagan', '10mg', 'liquide', 'g', 'antidouleur', '2024-08-03', 12, '4300.00', '1', 'Approvisionnement'),
('1004', 'quinine', '20mg', 'liquide', '12', 'antidouleur', '2024-08-31', 23, '400.00', '1', 'Approvisionnement'),
('1005', 'bima', '10mg', 'liquide', '12', 'antidouleur', '2024-08-03', 12, '4300.00', '1', 'Commande'),
('1020', 'bimal', '20mg', 'liquide', '23', 'antidouleur', '2024-08-31', 23, '400.00', '1', 'Vente');

-- --------------------------------------------------------

--
-- Structure de la table `mouvements`
--

CREATE TABLE `mouvements` (
  `code` varchar(255) NOT NULL,
  `code_f` varchar(255) NOT NULL,
  `code_m` varchar(255) NOT NULL,
  `quantite` int(11) NOT NULL,
  `date_commande` varchar(40) NOT NULL,
  `type` varchar(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `administrateurs`
--
ALTER TABLE `administrateurs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Index pour la table `fournisseurs`
--
ALTER TABLE `fournisseurs`
  ADD PRIMARY KEY (`code`);

--
-- Index pour la table `medicaments`
--
ALTER TABLE `medicaments`
  ADD PRIMARY KEY (`code_produit`),
  ADD KEY `code` (`code`);

--
-- Index pour la table `mouvements`
--
ALTER TABLE `mouvements`
  ADD PRIMARY KEY (`code`),
  ADD KEY `code_f` (`code_f`),
  ADD KEY `code_m` (`code_m`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `administrateurs`
--
ALTER TABLE `administrateurs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `medicaments`
--
ALTER TABLE `medicaments`
  ADD CONSTRAINT `medicaments_ibfk_1` FOREIGN KEY (`code`) REFERENCES `fournisseurs` (`code`);

--
-- Contraintes pour la table `mouvements`
--
ALTER TABLE `mouvements`
  ADD CONSTRAINT `mouvements_ibfk_1` FOREIGN KEY (`code_f`) REFERENCES `fournisseurs` (`code`),
  ADD CONSTRAINT `mouvements_ibfk_2` FOREIGN KEY (`code_m`) REFERENCES `medicaments` (`code`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
