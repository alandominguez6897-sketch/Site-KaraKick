-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: May 01, 2026 at 10:24 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `karakick`
--

-- --------------------------------------------------------

--
-- Table structure for table `chanson`
--

CREATE TABLE `chanson` (
  `idChanson` int NOT NULL,
  `titre` varchar(255) NOT NULL,
  `artiste` varchar(255) NOT NULL,
  `description` text,
  `categorie` text NOT NULL,
  `prixBase` decimal(10,2) NOT NULL,
  `actif` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `chanson`
--

INSERT INTO `chanson` (`idChanson`, `titre`, `artiste`, `description`, `categorie`, `prixBase`, `actif`) VALUES
(2, 'Fuel', 'Eminem', 'Musique de Eminem faisant partie de son album \"The Death Of Slim Shady\". Ce son est accompagné de JID.', 'Hip-Hop', 11.00, 10),
(6, 'Animals Pt.1', 'JID', 'Musique de JID faisant partie des préludes de son album \"God Does Like Ugly\". Ce son est accompagné de Eminem.', 'Hip-Hop', 10.00, 11),
(7, 'Killer (Remix)', 'Eminem', 'Musique de Eminem remixée avec de nouveaux couplets, la musique originale est Killer faisant partie de l\'album Music To Be Murdered By (Side B). Ce son est accompagné de Jack Harlow et Cordae.', 'Hip-Hop', 10.00, 15),
(8, 'Psychopath Killer', 'Slaughterhouse', 'Musique du groupe Slaughterhouse. Ce son est accompagné de Eminem, Royce Da 5\'9, KING CROOKED et Yelawolf.', 'Hip-Hop', 10.00, 22),
(9, 'Crystal Lake', 'Luv Resval', 'Musique de Luv Resval. Ce son est accompagné de Freeze Corleone.', 'Rap français', 8.00, 10),
(10, 'Feu de bois', 'Damso', 'Musique de Damso faisant partie de son album \"Lithopédion\".', 'Rap français', 8.00, 5);

-- --------------------------------------------------------

--
-- Table structure for table `commande`
--

CREATE TABLE `commande` (
  `idCommande` int NOT NULL,
  `idUtilisateur` int NOT NULL,
  `dateCommande` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `totalTtc` decimal(10,2) NOT NULL,
  `statut` enum('en_attente','payee','annulee','remboursee') NOT NULL DEFAULT 'en_attente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `commande`
--

INSERT INTO `commande` (`idCommande`, `idUtilisateur`, `dateCommande`, `totalTtc`, `statut`) VALUES
(1, 5, '2026-04-22 17:58:53', 18.00, 'en_attente'),
(2, 5, '2026-04-22 18:02:47', 8.00, 'en_attente'),
(3, 5, '2026-04-22 18:05:06', 8.00, 'en_attente'),
(4, 5, '2026-04-22 18:05:23', 8.00, 'en_attente'),
(5, 5, '2026-04-22 18:09:35', 11.00, 'en_attente'),
(6, 5, '2026-04-22 18:13:55', 10.00, 'en_attente'),
(7, 5, '2026-04-22 18:16:39', 8.00, 'en_attente'),
(8, 5, '2026-04-30 17:09:07', 16.00, 'en_attente');

-- --------------------------------------------------------

--
-- Table structure for table `ligne_commande`
--

CREATE TABLE `ligne_commande` (
  `idLigneCommande` int NOT NULL,
  `idCommande` int NOT NULL,
  `idChanson` int NOT NULL,
  `idOption` int DEFAULT NULL,
  `prixCapture` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `ligne_commande`
--

INSERT INTO `ligne_commande` (`idLigneCommande`, `idCommande`, `idChanson`, `idOption`, `prixCapture`) VALUES
(1, 1, 7, NULL, 18.00),
(2, 2, 7, NULL, 8.00),
(3, 3, 7, NULL, 8.00),
(4, 4, 7, NULL, 8.00),
(5, 5, 2, NULL, 11.00),
(6, 6, 8, NULL, 10.00),
(7, 7, 8, NULL, 8.00),
(8, 8, 10, NULL, 16.00);

-- --------------------------------------------------------

--
-- Table structure for table `ligne_panier`
--

CREATE TABLE `ligne_panier` (
  `idLignePanier` int NOT NULL,
  `idPanier` int NOT NULL,
  `idChanson` int NOT NULL,
  `idOption` int DEFAULT NULL,
  `prixCapture` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `message`
--

CREATE TABLE `message` (
  `idMessage` int NOT NULL,
  `idUtilisateur` int NOT NULL,
  `contenu` text NOT NULL,
  `dateEnvoi` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `message`
--

INSERT INTO `message` (`idMessage`, `idUtilisateur`, `contenu`, `dateEnvoi`) VALUES
(1, 5, 'azdazadazd', '2026-05-01 20:45:37'),
(2, 5, 'ezffefezf', '2026-05-01 20:45:46');

-- --------------------------------------------------------

--
-- Table structure for table `option_produit`
--

CREATE TABLE `option_produit` (
  `idOption` int NOT NULL,
  `libelle` varchar(255) NOT NULL,
  `surcout` decimal(10,2) NOT NULL,
  `actif` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `paiement`
--

CREATE TABLE `paiement` (
  `idPaiement` int NOT NULL,
  `idCommande` int NOT NULL,
  `datePaiement` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `montant` decimal(10,2) NOT NULL,
  `modePaiement` varchar(50) NOT NULL,
  `statut` enum('en_attente','valide','refuse','rembourse') NOT NULL DEFAULT 'en_attente',
  `referenceExterne` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `panier`
--

CREATE TABLE `panier` (
  `idPanier` int NOT NULL,
  `idUtilisateur` int NOT NULL,
  `dateCreation` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `statut` enum('actif','converti','abandonne') NOT NULL DEFAULT 'actif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `possession`
--

CREATE TABLE `possession` (
  `idPossession` int NOT NULL,
  `idUtilisateur` int NOT NULL,
  `idChanson` int NOT NULL,
  `dateAchat` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `utilisateur`
--

CREATE TABLE `utilisateur` (
  `idUtilisateur` int NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `motDePasseHash` varchar(255) NOT NULL,
  `telephone` varchar(30) DEFAULT NULL,
  `entreprise` varchar(150) DEFAULT NULL,
  `role` enum('client','admin') NOT NULL DEFAULT 'client',
  `dateCreation` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `utilisateur`
--

INSERT INTO `utilisateur` (`idUtilisateur`, `nom`, `prenom`, `email`, `motDePasseHash`, `telephone`, `entreprise`, `role`, `dateCreation`) VALUES
(5, 'aaa', 'alana', 'alan@gmail.com', '$2y$10$QzwWR7xj.G432PV31iUy3ePzNmAg3k4ZgbQFRrb4Y3YxjokMqkmCa', '0669047721', '', 'client', '2026-04-21 17:36:04'),
(6, 'Maman', 'Caca dzdz', 'aaa@gmail.com', '$2y$10$EDlvwjnTaWukeEHGjxK4vOOWWqALdJGsibeO7TTLexfwsy9PF92ri', NULL, NULL, 'client', '2026-04-22 22:25:23');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `chanson`
--
ALTER TABLE `chanson`
  ADD PRIMARY KEY (`idChanson`);

--
-- Indexes for table `commande`
--
ALTER TABLE `commande`
  ADD PRIMARY KEY (`idCommande`),
  ADD KEY `fk_commande_utilisateur` (`idUtilisateur`);

--
-- Indexes for table `ligne_commande`
--
ALTER TABLE `ligne_commande`
  ADD PRIMARY KEY (`idLigneCommande`),
  ADD UNIQUE KEY `uq_ligne_commande_chanson` (`idCommande`,`idChanson`),
  ADD KEY `fk_ligne_commande_chanson` (`idChanson`),
  ADD KEY `fk_ligne_commande_option` (`idOption`);

--
-- Indexes for table `ligne_panier`
--
ALTER TABLE `ligne_panier`
  ADD PRIMARY KEY (`idLignePanier`),
  ADD UNIQUE KEY `uq_ligne_panier_chanson` (`idPanier`,`idChanson`),
  ADD KEY `fk_ligne_panier_chanson` (`idChanson`),
  ADD KEY `fk_ligne_panier_option` (`idOption`);

--
-- Indexes for table `message`
--
ALTER TABLE `message`
  ADD PRIMARY KEY (`idMessage`),
  ADD KEY `fk_message_utilisateur` (`idUtilisateur`);

--
-- Indexes for table `option_produit`
--
ALTER TABLE `option_produit`
  ADD PRIMARY KEY (`idOption`),
  ADD UNIQUE KEY `uq_option_libelle` (`libelle`);

--
-- Indexes for table `paiement`
--
ALTER TABLE `paiement`
  ADD PRIMARY KEY (`idPaiement`),
  ADD UNIQUE KEY `uq_paiement_reference` (`referenceExterne`),
  ADD KEY `fk_paiement_commande` (`idCommande`);

--
-- Indexes for table `panier`
--
ALTER TABLE `panier`
  ADD PRIMARY KEY (`idPanier`),
  ADD UNIQUE KEY `uq_panier_utilisateur` (`idUtilisateur`);

--
-- Indexes for table `possession`
--
ALTER TABLE `possession`
  ADD PRIMARY KEY (`idPossession`),
  ADD UNIQUE KEY `uq_possession` (`idUtilisateur`,`idChanson`),
  ADD KEY `fk_possession_chanson` (`idChanson`);

--
-- Indexes for table `utilisateur`
--
ALTER TABLE `utilisateur`
  ADD PRIMARY KEY (`idUtilisateur`),
  ADD UNIQUE KEY `uq_utilisateur_email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `chanson`
--
ALTER TABLE `chanson`
  MODIFY `idChanson` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `commande`
--
ALTER TABLE `commande`
  MODIFY `idCommande` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `ligne_commande`
--
ALTER TABLE `ligne_commande`
  MODIFY `idLigneCommande` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `ligne_panier`
--
ALTER TABLE `ligne_panier`
  MODIFY `idLignePanier` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `message`
--
ALTER TABLE `message`
  MODIFY `idMessage` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `option_produit`
--
ALTER TABLE `option_produit`
  MODIFY `idOption` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `paiement`
--
ALTER TABLE `paiement`
  MODIFY `idPaiement` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `panier`
--
ALTER TABLE `panier`
  MODIFY `idPanier` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `possession`
--
ALTER TABLE `possession`
  MODIFY `idPossession` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `utilisateur`
--
ALTER TABLE `utilisateur`
  MODIFY `idUtilisateur` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `commande`
--
ALTER TABLE `commande`
  ADD CONSTRAINT `fk_commande_utilisateur` FOREIGN KEY (`idUtilisateur`) REFERENCES `utilisateur` (`idUtilisateur`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `ligne_commande`
--
ALTER TABLE `ligne_commande`
  ADD CONSTRAINT `fk_ligne_commande_chanson` FOREIGN KEY (`idChanson`) REFERENCES `chanson` (`idChanson`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ligne_commande_commande` FOREIGN KEY (`idCommande`) REFERENCES `commande` (`idCommande`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ligne_commande_option` FOREIGN KEY (`idOption`) REFERENCES `option_produit` (`idOption`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `ligne_panier`
--
ALTER TABLE `ligne_panier`
  ADD CONSTRAINT `fk_ligne_panier_chanson` FOREIGN KEY (`idChanson`) REFERENCES `chanson` (`idChanson`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ligne_panier_option` FOREIGN KEY (`idOption`) REFERENCES `option_produit` (`idOption`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ligne_panier_panier` FOREIGN KEY (`idPanier`) REFERENCES `panier` (`idPanier`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `message`
--
ALTER TABLE `message`
  ADD CONSTRAINT `fk_message_utilisateur` FOREIGN KEY (`idUtilisateur`) REFERENCES `utilisateur` (`idUtilisateur`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `paiement`
--
ALTER TABLE `paiement`
  ADD CONSTRAINT `fk_paiement_commande` FOREIGN KEY (`idCommande`) REFERENCES `commande` (`idCommande`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `panier`
--
ALTER TABLE `panier`
  ADD CONSTRAINT `fk_panier_utilisateur` FOREIGN KEY (`idUtilisateur`) REFERENCES `utilisateur` (`idUtilisateur`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `possession`
--
ALTER TABLE `possession`
  ADD CONSTRAINT `fk_possession_chanson` FOREIGN KEY (`idChanson`) REFERENCES `chanson` (`idChanson`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_possession_utilisateur` FOREIGN KEY (`idUtilisateur`) REFERENCES `utilisateur` (`idUtilisateur`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
