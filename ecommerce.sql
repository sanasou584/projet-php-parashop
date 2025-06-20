-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jun 20, 2025 at 09:34 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ecommerce`
--

-- --------------------------------------------------------

--
-- Table structure for table `categorie`
--

CREATE TABLE `categorie` (
  `id` int NOT NULL,
  `libelle` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `date_creation` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `image` varchar(300) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categorie`
--

INSERT INTO `categorie` (`id`, `libelle`, `description`, `date_creation`, `image`) VALUES
(70, 'Visage', 'Pour tous types de peaux', '2025-04-18 08:18:11', '6801fcb37cedcvisage-09022022-1-276x499.jpg.webp'),
(71, 'Corps', 'Pour tous types de peaux', '2025-04-18 08:18:47', '6801fcd76e66asolaire--2-format-site-web-276x499.jpg.webp'),
(72, 'Capillaire', 'Pour tous types de cheveux', '2025-04-18 08:19:34', '6801fd06c4de6hair-site-web-09022022-276x499.jpg.webp'),
(73, 'Compléments alimentaires', 'Tous les vitamines ', '2025-04-18 08:20:07', '6801fd27306f9Complements-Alimentaires-h-09012024-276x499.jpg.webp'),
(76, 'Bébé', 'pour le nouveau ne', '2025-05-16 19:46:26', '68278802c6028ik-naitre-grandir-bebe-nouveau-ne.jpg'),
(81, 'Homme', 'pour homme seulement', '2025-05-19 12:28:32', '682b15e08a425portrait-d-un-homme-blanc-isole.jpg'),
(82, 'TV', 'c\'est TV', '2025-05-19 14:19:56', '682b30173db29ducray-neoptide-expert-serum-fortifiant-2x50ml-1100x1100.jpg.webp');

-- --------------------------------------------------------

--
-- Table structure for table `client`
--

CREATE TABLE `client` (
  `id_client` int NOT NULL,
  `nom` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `prenom` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `telephone` varchar(7) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `date_creation` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `client`
--

INSERT INTO `client` (`id_client`, `nom`, `prenom`, `telephone`, `email`, `password`, `date_creation`) VALUES
(1, 'sana', 'ben', '1234567', 'ben@gmail.com', '123', '2025-03-30'),
(2, 'mouna', 'ben', '1234', 'ben@gmail.com', '123', '2025-04-12'),
(3, 'rim', 'rim', '1234567', 'rim@gmail.com', '123', '2025-04-13'),
(4, 'asmasamou', 'ben abid', '1234567', 'asma@gmail.com', '1234', '2025-04-13');

-- --------------------------------------------------------

--
-- Table structure for table `commande`
--

CREATE TABLE `commande` (
  `id` int NOT NULL,
  `id_client` int NOT NULL,
  `total` decimal(10,0) NOT NULL,
  `date_creation` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `etat` varchar(50) COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'En cours'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `commande`
--

INSERT INTO `commande` (`id`, `id_client`, `total`, `date_creation`, `etat`) VALUES
(1, 1, '144', '2025-03-30 23:29:11', 'En cours'),
(2, 1, '6000', '2025-03-30 23:50:20', 'Expédiée'),
(3, 1, '3000', '2025-03-30 23:51:16', 'Expédiée'),
(4, 1, '11111111', '2025-03-31 00:02:24', 'En cours'),
(5, 1, '3000', '2025-03-31 00:03:05', 'En cours'),
(6, 1, '3000', '2025-03-31 00:04:55', 'En cours'),
(7, 1, '3000', '2025-03-31 00:05:42', 'Expédiée'),
(8, 1, '144', '2025-03-31 00:10:00', 'En cours'),
(9, 1, '3000', '2025-03-31 01:32:22', 'En cours'),
(10, 1, '144', '2025-03-31 01:33:25', 'En cours'),
(11, 1, '11111111', '2025-03-31 01:35:23', 'En cours'),
(12, 1, '9000', '2025-03-31 12:25:54', 'En cours'),
(13, 2, '22222222', '2025-04-12 23:44:51', 'En cours'),
(14, 4, '11111111', '2025-04-13 16:54:13', 'En cours'),
(15, 3, '11111111', '2025-04-13 17:33:52', 'En cours'),
(16, 4, '40', '2025-04-18 13:14:40', 'En cours'),
(17, 4, '20', '2025-04-19 20:53:07', 'En cours'),
(18, 4, '20', '2025-04-19 23:01:37', 'Livrée'),
(19, 4, '25', '2025-04-21 08:20:32', 'En cours'),
(20, 4, '25', '2025-04-22 08:07:29', 'En cours'),
(21, 4, '12', '2025-04-22 08:07:39', 'En cours'),
(22, 4, '20', '2025-04-22 08:08:55', 'En cours'),
(23, 4, '25', '2025-04-22 08:11:36', 'En cours'),
(24, 4, '25', '2025-04-22 08:14:10', 'En cours'),
(25, 4, '25', '2025-04-22 08:14:56', 'En cours'),
(26, 4, '25', '2025-04-22 08:15:43', 'En cours'),
(27, 4, '25', '2025-04-22 08:23:24', 'En cours'),
(28, 4, '25', '2025-04-22 08:24:20', 'En cours'),
(29, 4, '25', '2025-04-22 08:25:17', 'En cours'),
(30, 4, '12', '2025-04-22 08:29:21', 'En cours'),
(31, 4, '25', '2025-04-22 08:29:51', 'En cours'),
(32, 4, '126', '2025-05-05 13:17:51', 'En cours'),
(33, 4, '32', '2025-05-17 21:13:33', 'En cours'),
(34, 4, '35', '2025-05-19 14:21:29', 'En cours');

-- --------------------------------------------------------

--
-- Table structure for table `ligne_commande`
--

CREATE TABLE `ligne_commande` (
  `id` int NOT NULL,
  `id_produit` int NOT NULL,
  `prix` decimal(10,0) NOT NULL,
  `quantite` int NOT NULL,
  `total` decimal(10,0) NOT NULL,
  `id_commande` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ligne_commande`
--

INSERT INTO `ligne_commande` (`id`, `id_produit`, `prix`, `quantite`, `total`, `id_commande`) VALUES
(1, 56, '144', 1, '144', 1),
(2, 58, '3000', 2, '6000', 2),
(3, 57, '3000', 1, '3000', 3),
(4, 56, '11111111', 1, '11111111', 4),
(5, 57, '3000', 1, '3000', 5),
(16, 55, '20', 2, '40', 16),
(17, 55, '20', 1, '20', 17),
(18, 55, '20', 1, '20', 18),
(22, 55, '20', 1, '20', 22),
(32, 55, '20', 4, '80', 32),
(33, 68, '46', 1, '46', 32),
(34, 82, '16', 2, '32', 33),
(35, 94, '35', 1, '35', 34);

-- --------------------------------------------------------

--
-- Table structure for table `panier`
--

CREATE TABLE `panier` (
  `id` int NOT NULL,
  `id_client` int DEFAULT NULL,
  `id_produit` int NOT NULL,
  `quantite` int NOT NULL,
  `date_creation` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `produit`
--

CREATE TABLE `produit` (
  `id` int NOT NULL,
  `libelle` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `prix` decimal(10,2) DEFAULT NULL,
  `discount` int NOT NULL,
  `id_categorie` int NOT NULL,
  `date_creation` datetime NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `images` varchar(250) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produit`
--

INSERT INTO `produit` (`id`, `libelle`, `prix`, `discount`, `id_categorie`, `date_creation`, `description`, `images`) VALUES
(55, 'SVR SUN SECURE BLUR SPF50+', '20.00', 2, 70, '2025-04-18 00:00:00', 'SVR SUN SECURE BLUR CREME MOUSSE SPF50+ 50ML\r\n\r\nL\'écran SUN SECURE Blur de SVR est l’association parfaite d’une haute protection solaire SPF50 et d’une crème mousse, qui unifie le teint, floute les imperfections, et donne à la peaux un aspect veloutée.\r\n\r\nSUN Blur est un soin 2en1 base de maquillage et protection solaire, qui convient à tous les types de peaux.\r\n\r\nSUN SECURE Blur de SVR est une crème qui corrige les imperfections du teint et protège la peau des rayons UVA/UVB. Elle combine un effet flou invisible avec un écran solaire haute protection pour offrir un look nude, comme si vous n\'aviez rien appliqué d\'autre que votre maquillage. SVR Blur réduit visiblement l\'apparence des pores, pour une sensation incroyablement veloutée.', '6801ff2e09443svr-sun-secure-blur-spf50-plus-250x250.jpg.webp'),
(56, 'LA ROCHE POSAY   SPF 50+ ecran', '25.00', 0, 70, '2025-04-18 00:00:00', 'LA ROCHE POSAY ANTHELIOS UVMUNE 400 OIL CONTROL GEL CREME TEINTE SPF 50+\r\nLe Gel Crème teinté Anthelios SPF50+ Anti-Brillance de La roche-posay est un écran solaire de très haute protection, destinè à la peau sensible et/ou intolérante au soleil.\r\nAvec une texture gel-crème toucher sec, LA ROCHE POSAY ANTHELIOS est ideale pour la peau normale à mixte qui à tendance à briller et pour homogénéiser le teint..\r\nla roche posay gel creme toucher sec aide notament à la prévention de l\'apparition de tàches pigmentaires (photosensibilisation, grossesse...)\r\nRésistant à l\'eau\r\nNon-gras\r\nFini toucher sec\r\nAnti-brillance', '6802004b6170dla-roche-posay-anthelios-uvmune-400-oil-control-gel-creme-teinte-spf-50-250x250.jpg.webp'),
(57, 'SENSILIS Water Fluid SPF50+ 40ML - Color', '56.00', 0, 70, '2025-04-18 00:00:00', 'FILORGA VOTRE COFFRET NCEF\r\nFILORGA VOTRE COFFRET NCEF une sélection de soins de la gamme NCEF. Il contient :\r\nFILORGA NCEF-SHOT 15ML : le produit soin visage concentré anti-âge et anti-rides qui réduit visiblement les rides pour une peau ferme et éclatante.\r\nFILORGA NCEF NIGHT MASK 15ML OFFERT\r\nFILORGA NCEF REVERSE EYES 4ML OFFERT\r\nFILORGA Bougie OFFERTE.', '680200f85d069sensilis-water-fluid-spf50-40ml-color-250x250.jpg.webp'),
(58, 'ISDIN Fotoprotector Fusion  50+ 50ML', '49.00', 0, 70, '2025-04-18 00:00:00', 'ISDIN Active Unify COLOR Fusion Fluid SPF 50+\r\n\r\nISDIN l\'ecran Unify Color permet d\'éclaircir et unifier le teint de votre peau. il permet d\'Aider à réduire les trouble pigmentaires causés par le soleil et aider à réguler la production de mélanine grâce au DP3-Unify Complex qui agit sur les principales phases de la mélanogenèse et unifier le teint grâce à sa formule teintée.\r\n\r\nLe fluid ISDIN Active Unify COLOR Offre une protection contre les rayons UVA qui stimulent la pigmentation, 2 fois supérieure au minimum requis dans un protecteur solaire SPF 50+.\r\n\r\nSPF 106 et UVA 49. Sa texture Fusion Fluid fond sur votre peau.', '68020150ae399isdin-active-unify-color-fusion-fluid-spf50-550x550.jpg.webp'),
(68, 'VICHY CAPITAL SOLEIL  SPF50+', '46.23', 6, 71, '2025-04-24 00:00:00', 'VICHY CAPITAL SOLEIL UV AGE DAILY TEINTE SPF50+\r\nVICHY CAPITAL SOLEIL UV AGE DAILY TEINTE SPF50+ une sélection de soins de la gamme NCEF. Il contient :\r\nFILORGA NCEF-SHOT 15ML : le produit soin visage concentré anti-âge et anti-rides qui réduit visiblement les rides pour une peau ferme et éclatante.\r\nFILORGA NCEF NIGHT MASK 15ML OFFERT\r\nFILORGA NCEF REVERSE EYES 4ML OFFERT\r\nFILORGA Bougie OFFERTE.', '680a7150d1466vichy-capital-soleil-uv-age-daily-teinte-250x250.jpg.webp'),
(69, 'SVR [B3] AMPOULE HYDRA corps', '17.24', 0, 71, '2025-04-24 00:00:00', 'SVR [B3] AMPOULE HYDRA\r\nSVR [B3] AMPOULE HYDRA une sélection de soins de la gamme NCEF. Il contient :\r\nFILORGA NCEF-SHOT 15ML : le produit soin visage concentré anti-âge et anti-rides qui réduit visiblement les rides pour une peau ferme et éclatante.\r\nFILORGA NCEF NIGHT MASK 15ML OFFERT\r\nFILORGA NCEF REVERSE EYES 4ML OFFERT\r\nFILORGA Bougie OFFERTE.', '680a9c1b42171svr-clairial-coffret-votre-duo-anti-taches-550x550.jpg.webp'),
(70, 'FILORGA HYDRA-AOX  30ML corps', '10.23', 6, 71, '2025-04-24 00:00:00', 'FILORGA HYDRA-AOX [5] Serum Antioxydant Intensif 30ML\r\nFILORGA VOTRE COFFRET NCEF une sélection de soins de la gamme NCEF. Il contient :\r\nFILORGA NCEF-SHOT 15ML : le produit soin visage concentré anti-âge et anti-rides qui réduit visiblement les rides pour une peau ferme et éclatante.\r\nFILORGA NCEF NIGHT MASK 15ML OFFERT\r\nFILORGA NCEF REVERSE EYES 4ML OFFERT\r\nFILORGA Bougie OFFERTE.', '680a71d921b0afilorga-hydra-aox-5-30ml-250x250.jpg.webp'),
(71, 'PURE SKIN AS PEEL 30ML Corps', '63.25', 5, 71, '2025-04-24 00:00:00', 'PURE SKIN AS PEEL 30ML\r\nPURE SKIN AS PEEL 30MLune sélection de soins de la gamme NCEF. Il contient :\r\nFILORGA NCEF-SHOT 15ML : le produit soin visage concentré anti-âge et anti-rides qui réduit visiblement les rides pour une peau ferme et éclatante.\r\nFILORGA NCEF NIGHT MASK 15ML OFFERT\r\nFILORGA NCEF REVERSE EYES 4ML OFFERT\r\nFILORGA Bougie OFFERTE.', '680a7212ee804pure-skin-as-peel-30ml-250x250.jpg.webp'),
(72, 'APOTHICA KERA LISS  250ML', '45.25', 4, 72, '2025-04-24 00:00:00', 'APOTHICA KERA LISS SHAMPOOING LISSANT 250ML\r\nAPOTHICA KERA LISS SHAMPOOING LISSANT 250ML une sélection de soins de la gamme NCEF. Il contient :\r\nFILORGA NCEF-SHOT 15ML : le produit soin visage concentré anti-âge et anti-rides qui réduit visiblement les rides pour une peau ferme et éclatante.\r\nFILORGA NCEF NIGHT MASK 15ML OFFERT\r\nFILORGA NCEF REVERSE EYES 4ML OFFERT\r\nFILORGA Bougie OFFERTE.', '680a7306eab0fapothica-kera-liss-shampooing-lissant-250ml-250x250.jpg.webp'),
(73, 'JOUVENCE KERAVIE 250ML', '65.25', 5, 72, '2025-04-24 00:00:00', 'JOUVENCE KERAVIE SHAMPOOING ANTICHUTE 250ML\r\nJOUVENCE KERAVIE SHAMPOOING ANTICHUTE 250ML une sélection de soins de la gamme NCEF. Il contient :\r\nJOUVENCE KERAVIE SHAMPOOING ANTICHUTE 250ML : le produit soin visage concentré anti-âge et anti-rides qui réduit visiblement les rides pour une peau ferme et éclatante.\r\nFILORGA NCEF NIGHT MASK 15ML OFFERT\r\nFILORGA NCEF REVERSE EYES 4ML OFFERT\r\nFILORGA Bougie OFFERTE.', '680a8474cf62djouvence-keravie-shampooing-antichute-250ml-250x250.jpg.webp'),
(75, 'ACM NOVOPHANE 200ML  vitamines ', '25.22', 5, 73, '2025-04-24 00:00:00', 'ACM NOVOPHANE SHAMPOOING ÉNERGISANT 200ML\r\nACM NOVOPHANE SHAMPOOING ÉNERGISANT 200ML une sélection de soins de la gamme NCEF. Il contient :\r\nACM NOVOPHANE SHAMPOOING ÉNERGISANT 200ML : le produit soin visage concentré anti-âge et anti-rides qui réduit visiblement les rides pour une peau ferme et éclatante.\r\nFILORGA NCEF NIGHT MASK 15ML OFFERT\r\nFILORGA NCEF REVERSE EYES 4ML OFFERT\r\nFILORGA Bougie OFFERTE.', '680a84e69ab64acm-novophane-complement-alimentaire-60gelules-250x250.jpg.webp'),
(76, 'PHYTO PHYTOCYANE  250ML', '56.12', 5, 72, '2025-04-24 00:00:00', 'PHYTO PHYTOCYANE SHAMPOOING REVIGORANT 250ML\r\nPHYTO PHYTOCYANE SHAMPOOING REVIGORANT 250ML une sélection de soins de la gamme NCEF. Il contient :\r\nPHYTO PHYTOCYANE SHAMPOOING REVIGORANT 250ML : le produit soin visage concentré anti-âge et anti-rides qui réduit visiblement les rides pour une peau ferme et éclatante.\r\nFILORGA NCEF NIGHT MASK 15ML OFFERT\r\nFILORGA NCEF REVERSE EYES 4ML OFFERT\r\nFILORGA Bougie OFFERTE.', '680a86ca8accbphyto-shampooing-hydratation-boucles-250ml-250x250.jpg.webp'),
(77, 'Phyto Phytophanere Complément ', '15.23', 0, 73, '2025-05-16 00:00:00', 'Phytophanere, Complément alimentaire Action antichute  - 120 capsules\r\n\r\n\r\n\r\nLe complément alimentaire PHYTOPHANERE est conçu pour donner plus de tonus aux cheveux. Ce produit contient différentes vitamines qui agissent ensemble pour rendre ces derniers plus résistants. \r\n\r\nUne formule complète et concentrée riche de 15 ingrédients dont :\r\n\r\nLe zinc qui favorise la croissance des cheveux et prévient le vieillissement capillaire.\r\nLa vitamine B6 contribue à la synthèse normale de cystéine qui joue un rôle fondamental dans la formation d\'ongles et de cheveux solides\r\nLa biotine (vitamine B8) qui contribue au maintien de cheveux normaux.', '68277a9042c03phytophanere-complement-alimentaire-action-antichute-et-fortifiante-120-capsules-1100x1100.jpg.webp'),
(78, 'MARÉ-MAG 60 gélules  vitamines ', '21.86', 0, 73, '2025-05-16 00:00:00', 'MARÉ-MAG 60 gélules\r\n\r\nMARE MAG est un Complément alimentaire à base de magnésium marin ( jusqu\'à 55%) et de vitamine B6:\r\n\r\nContribue à réduire la fatigue notamment en période de surmenage.\r\nParticipe au bon fonctionnement du système nerveux.\r\nUne gélule apporte 300mg de mg et 2mg de Vitamine B6', '68277bc4a1b15maremag-60-gelules-1100x1100.jpg.webp'),
(79, 'VITAVEA Magnésium + vitamines B1, B2, B6', '26.58', 0, 73, '2025-05-16 00:00:00', 'VITAVEA Magnésium + vitamines B1, B2, B6 \r\n\r\n\r\n\r\nVITAVEA Magnésium + vitamines B1, B2, B6  est une association de magnésium et de vitamines de groupe B qui servent à retrouver léquilibre nerveux et à favoriser la détente. \r\n\r\nLe magnésium favorise la détente et contribue à réduire la fatigue.\r\nLes vitamines B1, B2 et B6 permettent de lutter contre la fatigue passagère et participe au métabolisme énergétique normal.', '68277c027474avitavea-magnesium-vitamines-b1-b2-b6-1100x1100.jpg.webp'),
(80, 'PHYTÉAL ULTRALISS 250ML', '52.45', 0, 72, '2025-05-16 00:00:00', 'PHYTÉAL ULTRALISS SHAMPOOING LISSANT À LA KÉRATINE 250ML\r\n\r\nULTRALISS shampooing lissant est un soin réparant pour les cheveux cassants et abimés.\r\nComposé de kératine organique, ULTRALISS shampooing lissant apporte brillance et tonicité à votre chevelure.\r\nGrâce aux vertus de la kératine, ULTRALISS shampooing lissant restaure et protège les chevelures endommagées.\r\nVos cheveux seront faciles à peigner et prêts pour un coiffage lissant sans aucune résistance. Il redonnera vigueur et force.', '68277df529bd7phyteal-ultraliss-shampooing-250ml-1100x1100.jpg.webp'),
(81, 'Canpol Babies Royal Baby Set - Girl - 0294exp', '9.98', 0, 76, '2025-05-16 00:00:00', 'Canpol Babies Royal Baby Set - Girl\r\n\r\nCanpol Babies Royal Baby Set - Girl  comprend des biberons en deux tailles et des sucettes avec attache-sucette avec ruban. Emballé dans une boîte élégante, il peut être utilisé comme cadeau de bienvenue pour le nouveau-né. 0m +\r\n\r\nLa valve anti-coliques efficace empêche les bulles d’air dans les aliments, réduit les coliques, les éructations excessives et l’accumulation de gaz.\r\nFacilite l’association de l’allaitement et du biberon, la forme est similaire à la forme du sein.\r\nUne bouteille faite d’un matériau sûr et moderne est légère et transparente\r\nCompatible avec les tire-lait pour bébés Canpol.\r\nDe l’avis de 93 % des neurologopédistes, un bouclier fin a une influence significative sur le développement de la cavité buccale de l’enfant. La tétine Light touch est extrêmement légère, elle n’alourdit donc pas la morsure.\r\nLe caoutchouc de silicone extrêmement doux nécessite moins d’effort pour aspirer, il s’apaise donc rapidement.\r\nForme spécialement profilée sous le nez pour faciliter la respiration.\r\nEtui moderne pour une stérilisation rapide et pratique au four à micro-ondes – 2 minutes et un peu d’eau suffisent pour garder les tétines hygiéniquement propres. Il protégera votre sucette préférée pour empêcher votre bébé de tomber, de se salir ou de se perdre.\r\nRuban universel – s’adapte à toutes les sucettes avec support.\r\nClip de sécurité – permet d’attacher la chaîne aux vêtements de l’enfant.\r\nPeut être utilisé au lave-vaisselle\r\nÂge proposé 0m +', '68278850833c9canpol-babies-royal-baby-set-girl-1100x1100.jpg.webp'),
(82, 'BIOLANE SAC MAMAN MATELASSE ROSE', '15.89', 0, 76, '2025-05-16 00:00:00', 'BIOLANE SAC MAMAN MATELASSE ROSE\r\n\r\nBIOLANE SAC MAMAN MATELASSE contient : \r\n\r\nBiolane Savon Doux Surgras 150g	\r\nBiolane Eau de Toilette Fraicheur 200ML	\r\nBIOLANE TALC LIQUIDE 100ML	\r\nBiolane Gel Lavant Corps et Cheveux 2en1 350ML	\r\nBIOLANE CREME DE CHANGE 50ML	\r\nBIOLANE Crème Nourrissante et Hydratante 100ML	\r\n2 Mini doses GRATUITES \r\nSac maman GRATUIT', '682788b3162f3biolane-sac-maman-matelasse-rose-1100x1100.jpg.webp'),
(83, 'Chicco Biberon en Verre 240ML - Rose', '25.45', 0, 76, '2025-05-16 00:00:00', 'Chicco Biberon en Verre 240ML - Rose\r\n\r\nChicco Biberon en Verre 240ML en haute qualité et résiste donc aux chocs thermiques et à la chaleur. Ce biberon garantit une excellente convivialité grâce à sa forme ergonomique, qui permet au lait de s\'écouler lentement. Vous n\'avez donc pas à vous soucier de l\'étouffement de votre bébé de cette façon. La tétine en silicone super douce rappelle au bébé le sein doux de la mère.\r\n\r\n\r\n\r\nCaractéristiques:\r\n\r\nCouleur: transparent, rose\r\nMatériau de la bouteille: verre\r\nMatériau de la ventouse: silicone\r\nContenu: 240 ml\r\nPoids: 280 grammes\r\nDimensions: 6,5 x 6,5 x 21 cm (L x P x H)\r\nManuel de Langue : anglais\r\nÂge: à partir de 0 mois', '682788f0842d4chicco-biberon-en-verre-240ml-rose-1100x1100.jpg.webp'),
(84, 'Chicco Biberon en Verre 240ML - Bleu', '24.25', 0, 76, '2025-05-16 00:00:00', 'Chicco Biberon en Verre 240ML - Bleu\r\n\r\nChicco Biberon en Verre 240ML en haute qualité et résiste donc aux chocs thermiques et à la chaleur. Ce biberon garantit une excellente convivialité grâce à sa forme ergonomique, qui permet au lait de s\'écouler lentement. Vous n\'avez donc pas à vous soucier de l\'étouffement de votre bébé de cette façon. La tétine en silicone super douce rappelle au bébé le sein doux de la mère.\r\n\r\n\r\n\r\nCaractéristiques:\r\n\r\nCouleur: transparent, bleu\r\nMatériau de la bouteille: verre\r\nMatériau de la ventouse: silicone\r\nContenu: 240 ml\r\nPoids: 280 grammes\r\nDimensions: 6,5 x 6,5 x 21 cm (L x P x H)\r\nManuel de Langue : anglais\r\nÂge: à partir de 0 mois', '68278ba26cce8chicco-biberon-en-verre-240ml-bleu-1100x1100.jpg.webp'),
(85, 'BEURER Kit d’Accessoires BY40 / BY70', '41.00', 0, 76, '2025-05-16 00:00:00', 'BEURER Kit d’Accessoires BY40 / BY70\r\n\r\nBEURER Kit d’Accessoires BY40 / BY70 : \r\n\r\n1 Embout de pompe en silicone avec soupapes\r\n1 Coussinet en silicone\r\n1 Tuyau\r\n1 Biberon avec capuchon', '68278c0f2fb29beurer-kit-daccessoires-by40-by70-1100x1100.jpg.webp'),
(86, 'BABE PEDIATRIC VISAGE 50ML', '23.45', 0, 76, '2025-05-16 00:00:00', 'BABE PEDIATRIC CRÈME HYDRATANTE VISAGE 50ML\r\n\r\nBABE PEDIATRIC CRÈME HYDRATANTE VISAGE est spécifique pour le soin quotidien de la peau délicate du bébé et de l\'enfant. BABE PEDIATRIC CRÈME HYDRATANTE renforce la protection naturelle contre les agressions extérieures (froid, soleil, vent), laissant une peau douce et délicate. Sa texture onctueuse lui confère un pouvoir hydratant supérieur et facilite son application sur le visage des plus petits.\r\n\r\nRésultats : \r\n\r\n95% : Nourrit la peau\r\n95% : Protège la peau\r\n95% : Peau douce', '68278c4b80752babe-pediatric-creme-hydratante-visage-1100x1100.jpg.webp'),
(87, 'BABE PEDIATRIC Pack Naissance', '46.23', 0, 76, '2025-05-16 00:00:00', 'BABE PEDIATRIC Pack Naissance\r\n\r\n\r\n\r\nCe pack se compose de :\r\n\r\n\r\nBABE PEDIATRIC CRÈME ÉRYTHÈME FESSIER 100ML\r\nBABE PEDIATRIC CRÈME ÉRYTHÈME FESSIER aide à protéger instantanément la peau sensible des fesses de bébé. Avec une texture douce facile à étendre et à enlever, elle apaise les rougeurs cutanées causées par la couche et favorise sa réparation. ', '68278c885c99cbabe-pediatric-pack-naissance1-1100x1100.jpg.webp'),
(88, 'BIOLANE Lingettes Pure Water 48pcs', '17.00', 0, 76, '2025-05-16 00:00:00', 'BIOLANE Lingettes Pure Water 48pcs\r\n\r\nBIOLANE Lingettes Pure Water nettoient délicatement et en un seul geste le siège, le corps et le visage de votre bébé.\r\n\r\nAvec seulement 2 ingrédients, elles sont composées à 99,9% d\'eau purifiée, pour les peaux les plus délicates.\r\n\r\nUne formule testée cliniquement sous contrôle médical pour la plus grande sécurité des bébés.', '68278cc7bb005biolane-lingettes-pure-water-48pcs-1100x1100.jpg.webp'),
(89, 'BIOLANE Trousse les Essentiels Bebe', '43.00', 0, 76, '2025-05-16 00:00:00', 'BIOLANE Trousse les Essentiels Bebe\r\n\r\nBIOLANE Trousse les Essentiels Bebe : \r\n\r\nCrème de change 100ML\r\nCrème nourrissante et hydratante 100ML\r\nGel lavant corps cheveu 2en1 350ML\r\nLiniment 300ML\r\nEau de toilette fraîcheur offerte 200ML OFFERTE', '68278d048fce8biolane-trousse-les-essentiels-bebe-1100x1100.jpg.webp'),
(90, 'Biolane Eau de Toilette Fraicheur 200ML', '23.00', 0, 76, '2025-05-16 00:00:00', 'Biolane Eau de Toilette Fraîcheur 200ML\r\n\r\nParfume et rafraîchit bébé à tout moment de la journée.\r\n\r\nPropriétés:\r\n\r\nUne formule spécialement adaptée pour compléter agréablement la toilette et rafraîchir bébé à tout moment de la journée.\r\nSon parfum délicatement hespéridé et très fleuri, à base de chèvrefeuille et de pois de senteur fait de la toilette de bébé un moment unique de fraîcheur et de plaisir. C’est la petite touche finale qui met bébé tout en beauté !', '68278d42c9ddabiolane-eau-de-toilette-fraicheur-200ml-1100x1100.jpg.webp'),
(91, 'BABY PUR SUCETTE PRETTY 6M+', '6.00', 0, 76, '2025-05-16 00:00:00', 'BABY PUR SUCETTE PRETTY 6M+\r\n\r\nBABY PUR SUCETTE PRETTY 6M+ est une une sucette orthodontique en silicone doux et extra-souple, idéale pour bébés de 6 mois et plus. Sans BPA, elle respecte le développement de la cavité buccale de votre bébé.', '68278d7e19344baby-pur-sucette-pretty-6m-1100x1100.jpg.webp'),
(92, 'CANPOL BABIES BAVOIR - Beige - 74/027', '48.00', 0, 76, '2025-05-16 00:00:00', 'CANPOL BABIES BAVOIR SILICONE AVEC POCHE est un Bavoir pratique en silicone imperméable qui protègera les vêtements de votre bébé de la saleté. Il a une poche pratique qui arrête les restes de nourriture qui tombent. Le fermoir réglable permet d\'ajuster facilement la taille du bavoir aux besoins. Il est parfait à la maison et en déplacement. Le bavoir est composé à 100% de silicone léger et sûr. Disponible en trois couleurs inspirées des dernières tendances.', '68278dd2b2114canpol-babies-bavoir-silicone-avec-poche-bonjour-paris-beige-1100x1100.jpg.webp'),
(93, 'LIERAC HOMME TROUSSE NOIRE ', '25.25', 0, 81, '2025-05-19 00:00:00', 'LIERAC HOMME TROUSSE NOIRE LE SOIN EN PLUS SIMPLE\r\nLIERAC HOMME GEL DOUCHE INTEGRAL 200ML - corps, le visage, les cheveux. : LIERAC HOMME GEL DOUCHE INTEGRAL un produit le tout-en-un, 3 en 1 : Corps - Visage - Cheveux Un seul produit, un seul geste, pour une peau, des cheveux et une barbe ultra clean. LIERAC HOMME GEL DOUCHE INTEGRAL nettoie sans agresser, apporte douceur, tonus et fraîcheur.', '682b162729e64lierac-homme-trousse-noire-le-soin-en-plus-simple-1100x1100.jpg.webp'),
(94, 'ANIVAGENE Lotion Tonique Capillaire', '35.00', 0, 81, '2025-05-19 00:00:00', 'ANIVAGENE Lotion Tonique permet de : \r\n\r\nRéduire la chute des cheveux\r\nRevitaliser et gaine les cheveux\r\nConserver le volume normal des cheveux\r\nAméliorer la microcirculation du cuir chevelu', '682b16f31c32eanivagene-lotion-tonique-capillaire-homme-125ml-1100x1100.jpg.webp'),
(95, 'VICHY DERCOS ANTI PELLICULAIRE ', '31.00', 0, 81, '2025-05-19 00:00:00', 'VICHY DERCOS ANTI PELLICULAIRE Shampooing traitant Cheveux secs :\r\n\r\nPellicules, rougeurs et démangeaisons.\r\nCheveux secs.\r\nAnti-pelliculaire.', '682b1736ccaf8vichy-dercos-anti-pelliculaire-shampooing-traitant-cheveux-secs-390ml-1100x1100.jpg.webp'),
(96, 'ALANIA PACK Shampooing ', '32.00', 0, 81, '2025-05-19 00:00:00', 'ALANIA Shampooing Réparateur Prodige 250ML : Le shampooing Réparateur Prodige d’Alania est un véritable soin revitalisant et anti-chute. Sa formule donne douceur, force et brillance à vos cheveux de la racine jusqu’aux pointe.\r\nALANIA Creme Cheveux Sans Rinçage Reparateur Prodigue 100ML : ALANIA Creme Cheveux Sans Rinçage Prodige est un soin capillaire enrichi en actifs réparateurs et hydratants. Formulée pour répondre aux besoins des cheveux abîmés, secs, et fragilisés, elle offre une solution complète et sans rinçage pour revitaliser les cheveux tout en facilitant Ieur coiffage.', '682b1866632b4alania-shampooing-reparateur-prodige-250-ml-1100x1100.jpg.webp'),
(97, 'Nutricap Anti Chute Serum 10 Ampoules', '12.00', 0, 81, '2025-05-19 00:00:00', 'Nutricap Anti Chute Serum freine la chute, stimule la pousse et la croissance.\r\nA la prolytéine, extrait d’origine végétale qui aide à retarder la chute des cheveux, et à l’ancrine qui diminue de 30% le nombre de cheveux en phase télogène (chute), Nutricap Anti Chute Serum agit à la racine pour aider à lutter contre la perte des cheveux et favoriser la pousse des cheveux existants.', '682b17ab83018nutricap-anti-chute-serum-10ampoules-1100x1100.jpg.webp'),
(98, 'DUCRAY NEOPTIDE EXPERT SERUM', '46.23', 0, 81, '2025-05-19 00:00:00', 'Freine la chute\r\nRelance la croissance\r\nAugmente l’épaisseur du cheveu\r\nAugmente l’ancrage des cheveux\r\nApporte du volume\r\nDensifie la chevelure', '682b17e2710cfducray-neoptide-expert-serum-fortifiant-2x50ml-1100x1100.jpg.webp'),
(99, 'ECRINAL SHAMPOOING FORTIFIANT', '45.00', 0, 81, '2025-05-19 00:00:00', 'ECRINAL SHAMPOOING FORTIFIANT HOMME 200ML\r\n\r\nECRINAL SHAMPOOING FORTIFIANT HOMME nettoie en douceur les cheveux sans irriter le cuir chevelu. Il exerce une action stimulante sur la racine et fortifie le cheveu. Son utilisation est particulièrement indiquée dans le cas d’un traitement anti-chute.', '682b183ac7656ecrinal-shampooing-fortifiant-homme-lanp2-200ml-1100x1100.jpg.webp'),
(100, 'PLATINUM MEN SHAMPOOING ANTI CHUTE', '25.00', 0, 81, '2025-05-19 00:00:00', 'PLATINUM MEN SHAMPOOING ANTI CHUTE Stimule efficacement la croissance des follicules pileux, provoquant un épaississement visible des cheveux et améliorant leur état. Un ingrédient actif unique du shampooing, le complexe Pro-Fibrogrowth, cible précisément les besoins capillaires masculins, stimulant la repousse et la régénération des cheveux. Une utilisation régulière du shampooing rend les cheveux plus forts, avec un volume et une épaisseur visiblement accrus tandis que le cuir chevelu est mieux hydraté. Un parfum léger et rafraîchissant laisse une sensation de fraîcheur durable. Le shampooing convient à tous les types de peau et de cheveux.', '682b18d32c99eplatinum-men-shampooing-anti-chute-200ml-1100x1100.jpg.webp'),
(101, 'PHARMACERIS SHAMPOOING ', '25.00', 0, 81, '2025-05-19 00:00:00', 'PHARMACERIS H-PURIN DRY SHAMPOOING ANTI-PELLICULES SÉCHES pour prendre soin du cuir chevelu sensible, avec des pellicules sèches, sujettes aux démangeaisons ,aux irritations  et à la desquamation.\r\n\r\n', '682b190a11636pharmaceris-h-purin-dry-shampooing-anti-pellicules-seches-1100x1100.jpg.webp'),
(102, 'BIO ORIENT Huile d\'Ortie - 90ML', '11.00', 0, 81, '2025-05-19 00:00:00', 'Anti pellicules\r\nAnti chute des cheveux\r\nFortifiant capillaire naturel \r\nRégule le sébum pour les cheveux gras', '682b1943f397fbio-orient-huile-d-ortie-1100x1100.jpg.webp');

-- --------------------------------------------------------

--
-- Table structure for table `souhait`
--

CREATE TABLE `souhait` (
  `id` int NOT NULL,
  `id_client` int NOT NULL,
  `id_produit` int NOT NULL,
  `date_ajout` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `souhait`
--

INSERT INTO `souhait` (`id`, `id_client`, `id_produit`, `date_ajout`) VALUES
(11, 4, 76, '2025-05-03 00:39:48'),
(12, 4, 72, '2025-05-17 21:39:25');

-- --------------------------------------------------------

--
-- Table structure for table `utilisateur`
--

CREATE TABLE `utilisateur` (
  `id` int NOT NULL,
  `nom` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `prenom` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `telephone` varchar(10) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `date_creation` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `utilisateur`
--

INSERT INTO `utilisateur` (`id`, `nom`, `prenom`, `telephone`, `email`, `password`, `date_creation`) VALUES
(1, 'sana', 'ben abid', '1234556', 'benabidsana@gmail.com', 'sana', '2025-03-24'),
(39, 'ahmed', 'ben abid', '2356478', 'ahmed@gmail.com', 'ahmed', '2025-05-16'),
(40, 'chokri', 'ben abid', '2013456', 'chokri@gmail.com', '12345', '2025-05-19'),
(41, 'mohamed', 'aziz', '2068915', 'aziz@gmail.com', '1234', '2025-05-19');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categorie`
--
ALTER TABLE `categorie`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `client`
--
ALTER TABLE `client`
  ADD PRIMARY KEY (`id_client`);

--
-- Indexes for table `commande`
--
ALTER TABLE `commande`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_client` (`id_client`);

--
-- Indexes for table `ligne_commande`
--
ALTER TABLE `ligne_commande`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_produit` (`id_produit`),
  ADD KEY `id_commande` (`id_commande`);

--
-- Indexes for table `panier`
--
ALTER TABLE `panier`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`id_client`,`id_produit`),
  ADD KEY `produit_id` (`id_produit`);

--
-- Indexes for table `produit`
--
ALTER TABLE `produit`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_categorie` (`id_categorie`);

--
-- Indexes for table `souhait`
--
ALTER TABLE `souhait`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id_client` (`id_client`,`id_produit`);

--
-- Indexes for table `utilisateur`
--
ALTER TABLE `utilisateur`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categorie`
--
ALTER TABLE `categorie`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=83;

--
-- AUTO_INCREMENT for table `client`
--
ALTER TABLE `client`
  MODIFY `id_client` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `commande`
--
ALTER TABLE `commande`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `ligne_commande`
--
ALTER TABLE `ligne_commande`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `panier`
--
ALTER TABLE `panier`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `produit`
--
ALTER TABLE `produit`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=103;

--
-- AUTO_INCREMENT for table `souhait`
--
ALTER TABLE `souhait`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `utilisateur`
--
ALTER TABLE `utilisateur`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `commande`
--
ALTER TABLE `commande`
  ADD CONSTRAINT `commande_ibfk_1` FOREIGN KEY (`id_client`) REFERENCES `client` (`id_client`);

--
-- Constraints for table `ligne_commande`
--
ALTER TABLE `ligne_commande`
  ADD CONSTRAINT `ligne_commande_ibfk_1` FOREIGN KEY (`id_produit`) REFERENCES `produit` (`id`),
  ADD CONSTRAINT `ligne_commande_ibfk_2` FOREIGN KEY (`id_commande`) REFERENCES `commande` (`id`);

--
-- Constraints for table `panier`
--
ALTER TABLE `panier`
  ADD CONSTRAINT `panier_ibfk_1` FOREIGN KEY (`id_client`) REFERENCES `client` (`id_client`),
  ADD CONSTRAINT `panier_ibfk_2` FOREIGN KEY (`id_produit`) REFERENCES `produit` (`id`);

--
-- Constraints for table `produit`
--
ALTER TABLE `produit`
  ADD CONSTRAINT `produit_ibfk_1` FOREIGN KEY (`id_categorie`) REFERENCES `categorie` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
