-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : dim. 17 sep. 2023 à 14:43
-- Version du serveur : 10.4.27-MariaDB
-- Version de PHP : 8.0.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `erp`
--

-- --------------------------------------------------------

--
-- Structure de la table `cart`
--

CREATE TABLE `cart` (
  `id` int(100) NOT NULL,
  `user_id` int(100) NOT NULL,
  `nom_produit` varchar(100) NOT NULL,
  `prix` varchar(100) NOT NULL,
  `image` varchar(100) NOT NULL,
  `quantite` int(100) NOT NULL,
  `id_produit` int(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `nom_produit`, `prix`, `image`, `quantite`, `id_produit`) VALUES
(15, 0, 'froumage', '8.00', 'froumage.jpeg', 2, 19),
(16, 10, 'Coca Cola Maxi 50CL', '6.00', 'téléchargement (6).jpeg', 1, 20),
(17, 0, 'Coca Cola Maxi 50CL', '6.00', 'téléchargement (6).jpeg', 1, 20),
(34, 13, 'Fromage 24 PORTIONS', '39.94', 'téléchargement (8).jpeg', 12, 19);

-- --------------------------------------------------------

--
-- Structure de la table `client`
--

CREATE TABLE `client` (
  `id_client` int(11) NOT NULL,
  `nom` varchar(240) NOT NULL,
  `email` varchar(240) NOT NULL,
  `password` varchar(255) NOT NULL,
  `tel` int(15) NOT NULL,
  `adresse` varchar(255) NOT NULL,
  `last_login` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `client`
--

INSERT INTO `client` (`id_client`, `nom`, `email`, `password`, `tel`, `adresse`, `last_login`) VALUES
(11, 'zineb', 'zinebeladli303@gmail.com', 'b77fb1c7da34235978129b41f4a01407', 678235609, 'hay falah rue 2 N° 56', '2023-09-12 18:45:23'),
(12, 'Ali', 'ali@gmail.com', '86318e52f5ed4801abe1d13d509443de', 654230987, '73 Allée Sidi Bernoussi Ain Sebaa، Casablanca', '2023-09-14 22:47:16'),
(13, 'Snack amine', 'snack_amine@gmail.com', '30d2310007b75bf0180f5ed831f20fdb', 678943245, 'HCV2+9F4, Avenue Mohammed V, Casablanca 20250', '2023-09-16 11:22:26'),
(15, 'aya chahrani', 'ayachahrani@gmail.com', '80a095a2da9695ccf95662827e02c5c0', 0, '6f4a646d3a927873c70de8da38c955dc', '2023-09-15 20:28:32');

-- --------------------------------------------------------

--
-- Structure de la table `commande`
--

CREATE TABLE `commande` (
  `id_commande` int(11) NOT NULL,
  `id_client` int(11) DEFAULT NULL,
  `grand_total` decimal(10,2) DEFAULT NULL,
  `date_commande` datetime NOT NULL,
  `livrai_status` varchar(255) NOT NULL,
  `date_livrai` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `commande`
--

INSERT INTO `commande` (`id_commande`, `id_client`, `grand_total`, `date_commande`, `livrai_status`, `date_livrai`) VALUES
(4, 11, '1560.00', '0000-00-00 00:00:00', 'Delivered', '2023-09-12'),
(5, 13, '1587.00', '0000-00-00 00:00:00', 'Delivered', '2023-09-15'),
(6, 13, '754.00', '0000-00-00 00:00:00', 'Delivered', '2023-09-14'),
(9, 15, '536.78', '0000-00-00 00:00:00', '', ''),
(10, 13, '878.98', '0000-00-00 00:00:00', 'Delivered', '2023-09-16');

-- --------------------------------------------------------

--
-- Structure de la table `demande`
--

CREATE TABLE `demande` (
  `id_demande` int(11) NOT NULL,
  `nom_entreprise` varchar(420) NOT NULL,
  `image` mediumtext NOT NULL,
  `nom_produit` varchar(420) NOT NULL,
  `quantite` varchar(50) NOT NULL,
  `date` date NOT NULL,
  `prix_total` float(7,2) NOT NULL,
  `prix` float(7,2) NOT NULL,
  `approve_status` varchar(255) NOT NULL,
  `date_recu` date NOT NULL,
  `id_produit` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `demande`
--

INSERT INTO `demande` (`id_demande`, `nom_entreprise`, `image`, `nom_produit`, `quantite`, `date`, `prix_total`, `prix`, `approve_status`, `date_recu`, `id_produit`) VALUES
(89, ' Coca Cola', ' téléchargement (6).jpeg', 'Coca Cola Maxi 50CL', ' 234', '2023-09-08', 1404.00, 6.00, 'Delivered', '2023-09-12', 20),
(90, ' Coca Cola', ' téléchargement (6).jpeg', 'Coca Cola Maxi 50CL', ' 1', '2023-09-08', 6.00, 6.00, 'Delivered', '2023-09-12', 20),
(91, ' La vache qui rit', ' froumage.jpeg', 'froumage', ' 123', '2023-09-12', 984.00, 8.00, 'Delivered', '2023-09-12', 19),
(92, ' Jaouda', ' lait.png', 'Lait frais pasteurisé 1/2 L‏', ' 345', '2023-09-12', 2415.00, 7.00, 'Delivered', '2023-09-12', 21),
(93, ' Jaouda', ' téléchargement (7).jpeg', 'Yaourt brassé poire vanille Grec 110g', ' 360', '2023-09-14', 720.00, 2.00, 'Delivered', '2023-09-14', 26),
(94, ' La vache qui rit', ' froumage.jpeg', 'froumage', ' 280', '2023-09-15', 2240.00, 8.00, 'Delivered', '2023-09-15', 19),
(95, ' Jaouda', ' téléchargement (7).jpeg', 'Yaourt brassé poire vanille Grec 110g', ' 600', '2023-09-15', 1500.00, 2.50, 'Delivered', '2023-09-15', 26),
(96, ' Jaouda', ' images (3).jpeg', 'RAIBI Panaché Carton', ' 567', '2023-09-15', 1701.00, 3.00, 'Delivered', '2023-09-15', 30),
(97, ' Jaouda', ' RAIB-FRAIS-SAVEUR-CITRON-450G-JAOUDA.png', 'Raib Citron 450g', ' 200', '2023-09-15', 1000.00, 5.00, 'Delivered', '2023-09-15', 31),
(98, ' Jaouda', ' images (4).jpeg', 'Raibi Lait Fermenté Aromatise au Panaché 165g', ' 540', '2023-09-15', 1350.00, 2.50, 'Delivered', '2023-09-15', 32),
(99, ' Coca Cola', ' 1 (2).jpg', 'Coca-Cola - Canette 25cl', ' 360', '2023-09-15', 1080.00, 3.00, 'Delivered', '2023-09-16', 38),
(100, ' Danone', ' images (2).jpeg', 'Yaourt à Boire Aux Fruits Naturels Fraise 440g - Assiri - Piceri‏', ' 130', '2023-09-15', 773.50, 5.95, '', '0000-00-00', 29),
(101, ' koutoubia', ' CHR6290-saucisson-sec-de-boeuf-80-g.jpg', 'SAUCISSON SEC DE BOEUF 80g', ' 400', '2023-09-15', 7800.00, 19.50, 'Delivered', '2023-09-15', 42),
(102, ' koutoubia', ' LUN_001-1278377.jpg', 'LUNCHEON KOUTOUBIA 600G - Champion Gourmet‏ ‏', ' 400', '2023-09-15', 6800.00, 17.00, '', '0000-00-00', 39),
(103, ' koutoubia', ' Cnsz0s9L1wOWyjEkRCcaKzDCSdpct0gzNRYaqFkl.jpg', 'Saucisses hot dog 250g', ' 120', '2023-09-15', 2268.00, 18.90, '', '0000-00-00', 43),
(104, ' koutoubia', ' 90105-90105-jambon-dinde-fumee-80g.jpg', 'JAMBON DE DINDE FUME au Kg', ' 300', '2023-09-15', 25560.00, 85.20, 'Delivered', '2023-09-15', 40),
(105, ' Star', ' SAUCE-PIZZA-170x185.jpg', 'STAR Vinaigre Citron', ' 304', '2023-09-15', 3496.00, 11.50, 'Delivered', '2023-09-15', 45),
(106, ' Star', ' SAUCE-PIZZA-170x185.jpg', 'STAR Vinaigre Citron', ' 456', '2023-09-15', 5244.00, 11.50, 'Delivered', '2023-09-15', 45),
(107, ' Star', ' MAYONNAISE-STAR-170x185.jpg', 'MAYONNAISE STAR TETE/BAS 270G', ' 431', '2023-09-15', 6788.25, 15.75, 'Delivered', '2023-09-15', 46),
(108, ' Star', ' STAR-Ketchup-1-170x185.jpg', 'STAR Ketchup 480g', ' 103', '2023-09-15', 1534.70, 14.90, 'Delivered', '2023-09-15', 44),
(109, ' La vache qui rit', ' téléchargement (8).jpeg', 'Fromage 24 PORTIONS', ' 123', '2023-09-15', 4912.62, 39.94, 'Delivered', '2023-09-15', 19),
(110, ' koutoubia', ' 90100-Cuisse_de_dinde_fume_aux_poivres.png', 'FILET DE DINDE FUME au Kg', ' 100', '2023-09-15', 8880.00, 88.80, 'Delivered', '2023-09-15', 41),
(111, ' Jaouda', ' images (3).jpeg', 'RAIBI Panaché Carton', ' 123', '2023-09-15', 369.00, 3.00, 'Delivered', '2023-09-15', 30),
(112, ' Coca Cola', ' 1 (1).jpg', 'Coca-Cola -1L', ' 120', '2023-09-15', 840.00, 7.00, 'Delivered', '2023-09-15', 36),
(113, ' Coca Cola', ' 1.jpg', 'Coca-Cola - Zero Sucre 1l', ' 100', '2023-09-15', 600.00, 6.00, 'Delivered', '2023-09-15', 37),
(114, ' Jaouda', ' lait.png', 'Lait frais pasteurisé 1/2 L‏', ' 12', '2023-09-15', 84.00, 7.00, '', '0000-00-00', 21),
(115, ' Jaouda', ' RAIB-FRAIS-SAVEUR-CITRON-450G-JAOUDA.png', 'Raib Citron 450g', ' 20', '2023-09-16', 100.00, 5.00, '', '0000-00-00', 31);

-- --------------------------------------------------------

--
-- Structure de la table `fournisseur`
--

CREATE TABLE `fournisseur` (
  `id_fournisseur` int(11) NOT NULL,
  `nom_entreprise` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `tel` int(16) NOT NULL,
  `adresse` varchar(255) NOT NULL,
  `logo` mediumtext NOT NULL,
  `date_debut` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `fournisseur`
--

INSERT INTO `fournisseur` (`id_fournisseur`, `nom_entreprise`, `email`, `tel`, `adresse`, `logo`, `date_debut`) VALUES
(13, 'Jaouda', 'jaouda@gmail.com', 522293978, 'Rdc., 20000 Quartier:, 30 Rue de Terves, Casablanca 20100', 'jawda.jpeg', '2023-09-03'),
(14, 'La vache qui rit', 'LaVacheQuiRit@gmail.com', 608050608, '73 Allée Sidi Bernoussi Ain Sebaa، Casablanca', 'téléchargement.png', '2023-09-03'),
(15, 'Coca Cola', 'CocaCola@gmail.com', 969392900, 'HCV2+9F4, Avenue Mohammed V, Casablanca 20250', 'Coca Cola.png', '2023-09-03'),
(17, 'Danone', 'danone12@gmail.com', 800092020, 'J95G+849, Casablanca 20000', 'danone.png', '2023-09-15'),
(18, 'koutoubia', 'koutoubia@gmail.ma', 522705628, 'HF72+3JF, MLY RACHID, Casablanca 20660', 'logo_koutoubia.png', '2023-09-15'),
(19, 'Star', 'starSauce@gmail.ma', 522901061, '20000, Casablanca 20000', 'unnamed.jpg', '2023-09-15');

-- --------------------------------------------------------

--
-- Structure de la table `order_details`
--

CREATE TABLE `order_details` (
  `id` int(11) NOT NULL,
  `id_commande` int(255) NOT NULL,
  `nom_produit` varchar(255) NOT NULL,
  `prix` float(7,2) NOT NULL,
  `quantite` int(255) NOT NULL,
  `id_produit` int(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `order_details`
--

INSERT INTO `order_details` (`id`, `id_commande`, `nom_produit`, `prix`, `quantite`, `id_produit`) VALUES
(6, 4, 'Coca Cola Maxi 50CL', 6.00, 112, 20),
(7, 4, 'froumage', 8.00, 111, 19),
(8, 5, 'Lait frais pasteurisé 1/2 L‏', 7.00, 123, 21),
(9, 5, 'Coca Cola Maxi 50CL', 6.00, 121, 20),
(10, 6, 'Coca Cola Maxi 50CL', 6.00, 123, 20),
(11, 6, 'froumage', 8.00, 2, 19),
(12, 7, 'froumage', 8.00, 1, 19),
(13, 8, 'Fromage 24 PORTIONS', 8.00, 9, 19),
(14, 9, 'Fromage 24 PORTIONS', 39.94, 12, 19),
(15, 9, 'Raibi Lait Fermenté Aromatise au Panaché 165g', 2.50, 23, 32),
(16, 10, 'Fromage 24 PORTIONS', 39.94, 12, 19),
(17, 10, 'Yaourt brassé poire vanille Grec 110g', 2.50, 123, 26),
(18, 10, 'Coca-Cola -1L', 7.00, 1, 36),
(19, 10, 'JAMBON DE DINDE FUME au Kg', 85.20, 1, 40);

-- --------------------------------------------------------

--
-- Structure de la table `produit`
--

CREATE TABLE `produit` (
  `id_produit` int(11) NOT NULL,
  `id_fournisseur` int(255) NOT NULL,
  `nom_produit` varchar(255) NOT NULL,
  `prix` float(7,2) NOT NULL,
  `image` mediumtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `produit`
--

INSERT INTO `produit` (`id_produit`, `id_fournisseur`, `nom_produit`, `prix`, `image`) VALUES
(19, 14, 'Fromage 24 PORTIONS', 39.94, 'téléchargement (8).jpeg'),
(20, 15, 'Coca Cola Maxi 50CL', 6.00, 'téléchargement (6).jpeg'),
(21, 13, 'Lait frais pasteurisé 1/2 L‏', 7.00, 'lait.png'),
(26, 13, 'Yaourt brassé poire vanille Grec 110g', 2.50, 'téléchargement (7).jpeg'),
(28, 17, 'Yaourt Brassé Vanille Danone 480g', 9.50, 'images.jpeg'),
(29, 17, 'Yaourt à Boire Aux Fruits Naturels Fraise 440g - Assiri - Piceri‏', 5.95, 'images (2).jpeg'),
(30, 13, 'RAIBI Panaché Carton', 3.00, 'images (3).jpeg'),
(31, 13, 'Raib Citron 450g', 5.00, 'RAIB-FRAIS-SAVEUR-CITRON-450G-JAOUDA.png'),
(32, 13, 'Raibi Lait Fermenté Aromatise au Panaché 165g', 2.50, 'images (4).jpeg'),
(33, 13, 'Raïbi Grenadine Pot', 2.50, 'Raïbi-Grenadine-Pot-JAOUDA-170-G.jpg'),
(34, 14, 'Fromage rouge 24 PORTIONS', 49.95, 'bel-maroc.jpg'),
(35, 14, 'La vache qui Rit 64 Portion', 79.95, 'vita.png'),
(36, 15, 'Coca-Cola -1L', 7.00, '1 (1).jpg'),
(37, 15, 'Coca-Cola - Zero Sucre 1l', 6.00, '1.jpg'),
(38, 15, 'Coca-Cola - Canette 25cl', 3.00, '1 (2).jpg'),
(39, 18, 'LUNCHEON KOUTOUBIA 600G - Champion Gourmet‏ ‏', 17.00, 'LUN_001-1278377.jpg'),
(40, 18, 'JAMBON DE DINDE FUME au Kg', 85.20, '90105-90105-jambon-dinde-fumee-80g.jpg'),
(41, 18, 'FILET DE DINDE FUME au Kg', 88.80, '90100-Cuisse_de_dinde_fume_aux_poivres.png'),
(42, 18, 'SAUCISSON SEC DE BOEUF 80g', 19.50, 'CHR6290-saucisson-sec-de-boeuf-80-g.jpg'),
(43, 18, 'Saucisses hot dog 250g', 18.90, 'Cnsz0s9L1wOWyjEkRCcaKzDCSdpct0gzNRYaqFkl.jpg'),
(44, 19, 'STAR Ketchup 480g', 14.90, 'STAR-Ketchup-1-170x185.jpg'),
(45, 19, 'STAR Vinaigre Citron', 11.50, 'SAUCE-PIZZA-170x185.jpg'),
(46, 19, 'MAYONNAISE STAR TETE/BAS 270G', 15.75, 'MAYONNAISE-STAR-170x185.jpg');

-- --------------------------------------------------------

--
-- Structure de la table `rh`
--

CREATE TABLE `rh` (
  `id` int(11) NOT NULL,
  `photo` mediumtext NOT NULL,
  `prénom` varchar(255) NOT NULL,
  `nom` varchar(255) NOT NULL,
  `post` varchar(255) NOT NULL,
  `tel` int(19) NOT NULL,
  `email` varchar(244) NOT NULL,
  `CV` mediumtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `rh`
--

INSERT INTO `rh` (`id`, `photo`, `prénom`, `nom`, `post`, `tel`, `email`, `CV`) VALUES
(8, 'WhatsApp Image 2023-07-19 at 19.58.32.jpeg', 'Aya', 'Chahrani', 'Responsable des fournisseurs', 690018064, 'ayachahrani@gmail.com', 'CV _ AYA CHAHRANI.pdf');

-- --------------------------------------------------------

--
-- Structure de la table `serviceverif`
--

CREATE TABLE `serviceverif` (
  `id_service` varchar(15) NOT NULL,
  `image_resp` mediumtext NOT NULL,
  `name` varchar(430) NOT NULL,
  `email` varchar(430) NOT NULL,
  `fonction` varchar(240) NOT NULL,
  `last_login` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `serviceverif`
--

INSERT INTO `serviceverif` (`id_service`, `image_resp`, `name`, `email`, `fonction`, `last_login`) VALUES
('A002', 'aa.jpeg', 'aya chahrani', 'ayachahrani@gmail.com', 'responsable des fournisseurs', '2023-09-16 11:32:05'),
('A00B', 'ff.jpeg', 'zineb eladly', 'zinebeladli79@gmail.com', 'admine', '2023-09-16 11:45:38'),
('A016', 'a17b5aab-25e3-4f1b-ac79-b2bac7528e52.jpeg', 'fatima chahrani', 'fatimachahrani123@gmail.com', 'responsable des commande', '2023-09-16 12:05:36'),
('AA0C', '', 'ali  faiz', 'alifaiz@gmail.com', 'responsable de ressource humaines', '2023-09-15 20:33:02');

-- --------------------------------------------------------

--
-- Structure de la table `stock`
--

CREATE TABLE `stock` (
  `id_stock` int(255) NOT NULL,
  `quantite` int(255) NOT NULL,
  `nom_entreprise` varchar(255) NOT NULL,
  `prix` float(7,2) NOT NULL,
  `date` datetime NOT NULL,
  `id_produit` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `stock`
--

INSERT INTO `stock` (`id_stock`, `quantite`, `nom_entreprise`, `prix`, `date`, `id_produit`) VALUES
(1232, 114, ' Coca Cola', 6.00, '2023-09-08 14:19:37', 20),
(1233, 401, ' La vache qui rit', 8.00, '2023-09-12 02:01:09', 19),
(1234, 222, ' Jaouda', 7.00, '2023-09-12 02:17:59', 21),
(1235, 837, ' Jaouda', 2.00, '2023-09-14 20:14:44', 26),
(1236, 200, ' Jaouda', 5.00, '2023-09-15 21:24:54', 31),
(1237, 540, ' Jaouda', 2.50, '2023-09-15 21:24:58', 32),
(1238, 400, ' koutoubia', 19.50, '2023-09-15 21:25:02', 42),
(1239, 103, ' Star', 14.90, '2023-09-15 21:25:06', 44),
(1240, 431, ' Star', 15.75, '2023-09-15 21:25:08', 46),
(1241, 760, ' Star', 11.50, '2023-09-15 21:25:10', 45),
(1242, 299, ' koutoubia', 85.20, '2023-09-15 21:25:16', 40),
(1243, 100, ' Coca Cola', 6.00, '2023-09-15 21:26:35', 37),
(1244, 119, ' Coca Cola', 7.00, '2023-09-15 21:26:37', 36),
(1245, 690, ' Jaouda', 3.00, '2023-09-15 21:26:39', 30),
(1246, 100, ' koutoubia', 88.80, '2023-09-15 21:26:42', 41),
(1247, 360, ' Coca Cola', 3.00, '2023-09-16 12:35:11', 38);

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `client`
--
ALTER TABLE `client`
  ADD PRIMARY KEY (`id_client`);

--
-- Index pour la table `commande`
--
ALTER TABLE `commande`
  ADD PRIMARY KEY (`id_commande`),
  ADD KEY `id_client` (`id_client`);

--
-- Index pour la table `demande`
--
ALTER TABLE `demande`
  ADD PRIMARY KEY (`id_demande`),
  ADD KEY `fkdemande` (`id_produit`);

--
-- Index pour la table `fournisseur`
--
ALTER TABLE `fournisseur`
  ADD PRIMARY KEY (`id_fournisseur`);

--
-- Index pour la table `order_details`
--
ALTER TABLE `order_details`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `produit`
--
ALTER TABLE `produit`
  ADD PRIMARY KEY (`id_produit`),
  ADD KEY `fkproduit` (`id_fournisseur`);

--
-- Index pour la table `rh`
--
ALTER TABLE `rh`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `serviceverif`
--
ALTER TABLE `serviceverif`
  ADD PRIMARY KEY (`id_service`);

--
-- Index pour la table `stock`
--
ALTER TABLE `stock`
  ADD PRIMARY KEY (`id_stock`),
  ADD KEY `fk_stock_produit` (`id_produit`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT pour la table `client`
--
ALTER TABLE `client`
  MODIFY `id_client` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT pour la table `commande`
--
ALTER TABLE `commande`
  MODIFY `id_commande` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT pour la table `demande`
--
ALTER TABLE `demande`
  MODIFY `id_demande` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=116;

--
-- AUTO_INCREMENT pour la table `fournisseur`
--
ALTER TABLE `fournisseur`
  MODIFY `id_fournisseur` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT pour la table `order_details`
--
ALTER TABLE `order_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT pour la table `produit`
--
ALTER TABLE `produit`
  MODIFY `id_produit` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT pour la table `rh`
--
ALTER TABLE `rh`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT pour la table `stock`
--
ALTER TABLE `stock`
  MODIFY `id_stock` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1248;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `commande`
--
ALTER TABLE `commande`
  ADD CONSTRAINT `commande_ibfk_2` FOREIGN KEY (`id_client`) REFERENCES `client` (`id_client`);

--
-- Contraintes pour la table `demande`
--
ALTER TABLE `demande`
  ADD CONSTRAINT `fkdemande` FOREIGN KEY (`id_produit`) REFERENCES `produit` (`id_produit`);

--
-- Contraintes pour la table `stock`
--
ALTER TABLE `stock`
  ADD CONSTRAINT `fk_stock_produit` FOREIGN KEY (`id_produit`) REFERENCES `produit` (`id_produit`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
