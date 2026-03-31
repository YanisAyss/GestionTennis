-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : lun. 19 jan. 2026 à 10:28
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
-- Base de données : `tennisclub`
--

-- --------------------------------------------------------

--
-- Structure de la table `admin`
--

CREATE TABLE `admin` (
  `id_admin` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `admin`
--

INSERT INTO `admin` (`id_admin`, `username`, `password_hash`) VALUES
(1, 'admin', '$2y$10$a/fsh7Q6GmDlvauJsgRStOWCAp/ocFX6XnPacEbDyCw2vj8J855Gi');

-- --------------------------------------------------------

--
-- Structure de la table `admin_role`
--

CREATE TABLE `admin_role` (
  `fk_id_admin` int(11) NOT NULL,
  `fk_id_role` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `admin_role`
--

INSERT INTO `admin_role` (`fk_id_admin`, `fk_id_role`) VALUES
(1, 1),
(1, 3);

-- --------------------------------------------------------

--
-- Structure de la table `fonction_bureau`
--

CREATE TABLE `fonction_bureau` (
  `id_fonction` int(11) NOT NULL,
  `libelle` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `fonction_bureau`
--

INSERT INTO `fonction_bureau` (`id_fonction`, `libelle`) VALUES
(1, 'Président'),
(2, 'Vice-président'),
(3, 'Trésorier'),
(4, 'Trésorier adjoint'),
(5, 'Secrétaire'),
(6, 'Secrétaire adjoint');

-- --------------------------------------------------------

--
-- Structure de la table `formule`
--

CREATE TABLE `formule` (
  `id_formule` int(11) NOT NULL,
  `libelle_formule` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `formule`
--

INSERT INTO `formule` (`id_formule`, `libelle_formule`) VALUES
(1, 'Cours Collectif'),
(2, 'Cours Individuel'),
(3, 'Championnat par Équipe');

-- --------------------------------------------------------

--
-- Structure de la table `historique`
--

CREATE TABLE `historique` (
  `id_historique` int(11) NOT NULL,
  `id_licencie` int(11) DEFAULT NULL,
  `numero_licence` varchar(20) DEFAULT NULL,
  `nom` varchar(50) DEFAULT NULL,
  `prenom` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `adresse` varchar(150) DEFAULT NULL,
  `date_naissance` date DEFAULT NULL,
  `date_adhesion` date DEFAULT NULL,
  `date_suppression` datetime DEFAULT NULL,
  `motif_suppression` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `inscription`
--

CREATE TABLE `inscription` (
  `fk_id_licencie` int(11) NOT NULL,
  `fk_id_formule` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `inscription`
--

INSERT INTO `inscription` (`fk_id_licencie`, `fk_id_formule`) VALUES
(1, 1),
(1, 3),
(2, 1),
(3, 2),
(4, 2),
(5, 1),
(5, 3),
(6, 1),
(7, 2),
(8, 2),
(9, 1),
(10, 1),
(11, 2),
(12, 3),
(13, 3),
(14, 3),
(15, 3);

-- --------------------------------------------------------

--
-- Structure de la table `licencie`
--

CREATE TABLE `licencie` (
  `id_licencie` int(11) NOT NULL,
  `numero_licence` varchar(20) NOT NULL,
  `nom` varchar(50) NOT NULL,
  `prenom` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `telephone` varchar(15) DEFAULT NULL,
  `adresse` varchar(150) DEFAULT NULL,
  `date_naissance` date DEFAULT NULL,
  `date_adhesion` date DEFAULT curdate()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `licencie`
--

INSERT INTO `licencie` (`id_licencie`, `numero_licence`, `nom`, `prenom`, `email`, `telephone`, `adresse`, `date_naissance`, `date_adhesion`) VALUES
(1, 'LICE01', 'Durand', 'Lucas', 'lucas.durand@gmail.com', '0601020304', '15 Rue des Fleurs, 30000 Nîmes', '2005-07-20', '2025-09-01'),
(2, 'LICE02', 'Lefevre', 'Chloé', 'chloe.lefevre@gmail.com', '0611223344', '8 Allée des Sports, 13103 St Rémy', '2007-02-14', '2025-08-28'),
(3, 'LICE03', 'Garcia', 'Noah', 'noah.garcia@gmail.com', '0633445566', '22 Avenue de la Gare, 34000 Montpellier', '2003-11-05', '2025-09-10'),
(4, 'LICE04', 'Dubois', 'Manon', 'manon.dubois@gmail.com', '0700112233', '9 Chemin du Soleil, 30230 Bouillargues', '2000-01-25', '2025-08-01'),
(5, 'LICE05', 'Petit', 'Hugo', 'hugo.petit@gmail.com', '0710111213', '4 Impasse du Tennis, 13210 Saint-Rémy', '2008-05-18', '2025-10-05'),
(6, 'LICE06', 'Roux', 'Sophie', 'sophie.roux@gmail.com', '0688990011', '30 Place Centrale, 30900 Nîmes', '1990-09-01', '2024-03-10'),
(7, 'LICE07', 'Moreau', 'Thomas', 'thomas.moreau@gmail.com', '0677665544', '1 Résidence du Parc, 13200 Arles', '1985-04-12', '2024-05-20'),
(8, 'LICE08', 'Fournier', 'Léa', 'lea.fournier@gmail.com', '0755443322', '12 Rue des Oliviers, 30300 Beaucaire', '1992-12-03', '2025-01-15'),
(9, 'LICE09', 'Lemoine', 'David', 'david.lemoine@gmail.com', '0640414243', '7 Boulevard des Cigales, 34130 Mauguio', '1976-06-28', '2023-11-01'),
(10, 'LICE10', 'Boyer', 'Eva', 'eva.boyer@gmail.com', '0760708090', '5 Avenue de Provence, 13520 Maussane', '1998-10-10', '2024-07-07'),
(11, 'LICE11', 'Richard', 'Michel', 'michel.richard@gmail.com', '0690807060', '6 Lotissement des Pins, 30127 Bellegarde', '1965-03-20', '2022-09-01'),
(12, 'LICE12', 'Garnier', 'Nicole', 'nicole.garnier@gmail.com', '0630201000', '18 Rue du Château, 13990 Fontvieille', '1958-11-17', '2023-04-05'),
(13, 'LICE13', 'Faure', 'Patrick', 'patrick.faure@gmail.com', '0715253545', '2 Place de l\'Église, 30620 Uchaud', '1970-08-08', '2025-02-20'),
(14, 'LICE14', 'Lambert', 'Anna', 'anna.lambert@gmail.com', '0689876543', '11 Chemin de la Fougasse, 30400 Villeneuve', '1982-01-03', '2024-10-30'),
(15, 'LICE15', 'Brun', 'Louis', 'louis.brun@gmail.com', '0678563412', '17 Rue de l\'Avenir, 13150 Tarascon', '1960-12-01', '2025-07-01'),
(19, '99', 'afkour', 'yanis', 'yanisafkour5@gmail.com', '+33 6 61 04 81 ', '9 ancien chemin des canaux', '2006-08-14', '2025-12-03');

--
-- Déclencheurs `licencie`
--
DELIMITER $$
CREATE TRIGGER `trg_licencie_delete` BEFORE DELETE ON `licencie` FOR EACH ROW BEGIN
    INSERT INTO historique (
        id_licencie,
        numero_licence,
        nom,
        prenom,
        email,
        adresse,
        date_naissance,
        date_adhesion,
        date_suppression,
        motif_suppression
    )
    VALUES (
        OLD.id_licencie,
        OLD.numero_licence,
        OLD.nom,
        OLD.prenom,
        OLD.email,
        OLD.adresse,
        OLD.date_naissance,
        OLD.date_adhesion,
        NOW(),
        'Suppression RGPD'
    );
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Structure de la table `mandat_bureau`
--

CREATE TABLE `mandat_bureau` (
  `id_mandat` int(11) NOT NULL,
  `fk_id_licencie` int(11) NOT NULL,
  `fk_id_fonction` int(11) NOT NULL,
  `date_debut` date NOT NULL,
  `date_fin` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `mandat_bureau`
--

INSERT INTO `mandat_bureau` (`id_mandat`, `fk_id_licencie`, `fk_id_fonction`, `date_debut`, `date_fin`) VALUES
(1, 19, 1, '2025-12-11', '2026-02-19');

-- --------------------------------------------------------

--
-- Structure de la table `personnel`
--

CREATE TABLE `personnel` (
  `id_personnel` int(11) NOT NULL,
  `fk_id_licencie` int(11) NOT NULL,
  `fk_id_type` int(11) NOT NULL,
  `date_entree` date NOT NULL,
  `date_sortie` date DEFAULT NULL,
  `actif` tinyint(1) NOT NULL DEFAULT 1,
  `remarques` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `personnel`
--

INSERT INTO `personnel` (`id_personnel`, `fk_id_licencie`, `fk_id_type`, `date_entree`, `date_sortie`, `actif`, `remarques`) VALUES
(1, 19, 4, '2025-12-10', NULL, 1, 'qualifié');

-- --------------------------------------------------------

--
-- Structure de la table `role`
--

CREATE TABLE `role` (
  `id_role` int(11) NOT NULL,
  `libelle_role` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `role`
--

INSERT INTO `role` (`id_role`, `libelle_role`) VALUES
(1, 'Administrateur'),
(3, 'DPO'),
(2, 'Lecteur');

-- --------------------------------------------------------

--
-- Structure de la table `type_personnel`
--

CREATE TABLE `type_personnel` (
  `id_type` int(11) NOT NULL,
  `libelle` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `type_personnel`
--

INSERT INTO `type_personnel` (`id_type`, `libelle`) VALUES
(1, 'Moniteur principal'),
(2, 'Moniteur'),
(3, 'Stagiaire'),
(4, 'Secrétaire');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Index pour la table `admin_role`
--
ALTER TABLE `admin_role`
  ADD PRIMARY KEY (`fk_id_admin`,`fk_id_role`),
  ADD KEY `ar_role_fk` (`fk_id_role`);

--
-- Index pour la table `fonction_bureau`
--
ALTER TABLE `fonction_bureau`
  ADD PRIMARY KEY (`id_fonction`);

--
-- Index pour la table `formule`
--
ALTER TABLE `formule`
  ADD PRIMARY KEY (`id_formule`);

--
-- Index pour la table `historique`
--
ALTER TABLE `historique`
  ADD PRIMARY KEY (`id_historique`);

--
-- Index pour la table `inscription`
--
ALTER TABLE `inscription`
  ADD PRIMARY KEY (`fk_id_licencie`,`fk_id_formule`),
  ADD KEY `fk_id_formule` (`fk_id_formule`);

--
-- Index pour la table `licencie`
--
ALTER TABLE `licencie`
  ADD PRIMARY KEY (`id_licencie`),
  ADD UNIQUE KEY `numero_licence` (`numero_licence`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Index pour la table `mandat_bureau`
--
ALTER TABLE `mandat_bureau`
  ADD PRIMARY KEY (`id_mandat`),
  ADD KEY `fk_id_licencie` (`fk_id_licencie`),
  ADD KEY `fk_id_fonction` (`fk_id_fonction`);

--
-- Index pour la table `personnel`
--
ALTER TABLE `personnel`
  ADD PRIMARY KEY (`id_personnel`),
  ADD KEY `fk_id_licencie` (`fk_id_licencie`),
  ADD KEY `fk_id_type` (`fk_id_type`);

--
-- Index pour la table `role`
--
ALTER TABLE `role`
  ADD PRIMARY KEY (`id_role`),
  ADD UNIQUE KEY `libelle_role` (`libelle_role`);

--
-- Index pour la table `type_personnel`
--
ALTER TABLE `type_personnel`
  ADD PRIMARY KEY (`id_type`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `fonction_bureau`
--
ALTER TABLE `fonction_bureau`
  MODIFY `id_fonction` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `formule`
--
ALTER TABLE `formule`
  MODIFY `id_formule` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `historique`
--
ALTER TABLE `historique`
  MODIFY `id_historique` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `licencie`
--
ALTER TABLE `licencie`
  MODIFY `id_licencie` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT pour la table `mandat_bureau`
--
ALTER TABLE `mandat_bureau`
  MODIFY `id_mandat` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `personnel`
--
ALTER TABLE `personnel`
  MODIFY `id_personnel` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `role`
--
ALTER TABLE `role`
  MODIFY `id_role` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `type_personnel`
--
ALTER TABLE `type_personnel`
  MODIFY `id_type` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `admin_role`
--
ALTER TABLE `admin_role`
  ADD CONSTRAINT `ar_admin_fk` FOREIGN KEY (`fk_id_admin`) REFERENCES `admin` (`id_admin`) ON DELETE CASCADE,
  ADD CONSTRAINT `ar_role_fk` FOREIGN KEY (`fk_id_role`) REFERENCES `role` (`id_role`) ON DELETE CASCADE;

--
-- Contraintes pour la table `inscription`
--
ALTER TABLE `inscription`
  ADD CONSTRAINT `inscription_ibfk_1` FOREIGN KEY (`fk_id_licencie`) REFERENCES `licencie` (`id_licencie`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `inscription_ibfk_2` FOREIGN KEY (`fk_id_formule`) REFERENCES `formule` (`id_formule`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `mandat_bureau`
--
ALTER TABLE `mandat_bureau`
  ADD CONSTRAINT `mandat_fonction_fk` FOREIGN KEY (`fk_id_fonction`) REFERENCES `fonction_bureau` (`id_fonction`) ON UPDATE CASCADE,
  ADD CONSTRAINT `mandat_licencie_fk` FOREIGN KEY (`fk_id_licencie`) REFERENCES `licencie` (`id_licencie`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `personnel`
--
ALTER TABLE `personnel`
  ADD CONSTRAINT `personnel_licencie_fk` FOREIGN KEY (`fk_id_licencie`) REFERENCES `licencie` (`id_licencie`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `personnel_type_fk` FOREIGN KEY (`fk_id_type`) REFERENCES `type_personnel` (`id_type`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
