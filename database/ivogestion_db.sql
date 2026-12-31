-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3307
-- Généré le : jeu. 31 déc. 2026 à 11:44
-- Version du serveur : 11.4.9-MariaDB
-- Version de PHP : 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `ivogestion_db`
--

-- --------------------------------------------------------

--
-- Structure de la table `cache`
--

DROP TABLE IF EXISTS `cache`;
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(191) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(191) NOT NULL,
  `owner` varchar(191) NOT NULL,
  `expiration` bigint(20) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `clients`
--

DROP TABLE IF EXISTS `clients`;
CREATE TABLE IF NOT EXISTS `clients` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `type_client` varchar(10) NOT NULL DEFAULT 'B2B',
  `nom` varchar(191) NOT NULL,
  `ncc` varchar(30) DEFAULT NULL,
  `rccm` varchar(50) DEFAULT NULL,
  `telephone` varchar(30) DEFAULT NULL,
  `email` varchar(191) DEFAULT NULL,
  `ville` varchar(191) NOT NULL DEFAULT 'Abidjan',
  `adresse` varchar(191) DEFAULT NULL,
  `exonere_tva` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `clients_company_id_index` (`company_id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Déchargement des données de la table `clients`
--

INSERT INTO `clients` (`id`, `company_id`, `type_client`, `nom`, `ncc`, `rccm`, `telephone`, `email`, `ville`, `adresse`, `exonere_tva`, `created_at`, `updated_at`) VALUES
(1, 1, 'B2B', 'SOCIÉTÉ IVOIRIENNE DE BTP (SIBTP)', '1904521M', NULL, '+225 27 21 33 44 55', 'compta@sibtp.ci', 'Abidjan', 'Abidjan - Zone 4', 0, '2026-12-31 11:42:42', '2026-12-31 11:42:42'),
(2, 1, 'B2G', 'MINISTÈRE DE L\'ÉQUIPEMENT ET DE L\'ENTRETIEN ROUTIER', NULL, NULL, '+225 27 20 21 00 00', NULL, 'Abidjan', 'Abidjan - Plateau', 0, '2026-12-31 11:42:42', '2026-12-31 11:42:42'),
(3, 1, 'B2C', 'KONAN Yao Serge', NULL, NULL, '+225 07 08 11 22 33', NULL, 'Abidjan', 'Abidjan - Cocody Angré', 0, '2026-12-31 11:42:42', '2026-12-31 11:42:42');

-- --------------------------------------------------------

--
-- Structure de la table `companies`
--

DROP TABLE IF EXISTS `companies`;
CREATE TABLE IF NOT EXISTS `companies` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `raison_sociale` varchar(191) NOT NULL,
  `sigle` varchar(191) DEFAULT NULL,
  `forme_juridique` varchar(191) NOT NULL DEFAULT 'SARL',
  `ncc` varchar(30) NOT NULL,
  `rccm` varchar(50) DEFAULT NULL,
  `numero_cnps` varchar(30) DEFAULT NULL,
  `regime_imposition` varchar(191) NOT NULL DEFAULT 'RSI',
  `centre_impots` varchar(191) DEFAULT NULL,
  `code_sigomap` varchar(50) DEFAULT NULL,
  `telephone` varchar(191) DEFAULT NULL,
  `email` varchar(191) DEFAULT NULL,
  `ville` varchar(191) NOT NULL DEFAULT 'Abidjan',
  `adresse` varchar(191) DEFAULT NULL,
  `banque` varchar(191) DEFAULT NULL,
  `rib` varchar(50) DEFAULT NULL,
  `logo_path` varchar(191) DEFAULT NULL,
  `fne_mode` varchar(191) NOT NULL DEFAULT 'sandbox',
  `fne_api_key` text DEFAULT NULL,
  `fne_actif` tinyint(1) NOT NULL DEFAULT 0,
  `plan_abonnement` varchar(191) NOT NULL DEFAULT 'essentiel',
  `abonnement_expire_le` date DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `companies_ncc_unique` (`ncc`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Déchargement des données de la table `companies`
--

INSERT INTO `companies` (`id`, `raison_sociale`, `sigle`, `forme_juridique`, `ncc`, `rccm`, `numero_cnps`, `regime_imposition`, `centre_impots`, `code_sigomap`, `telephone`, `email`, `ville`, `adresse`, `banque`, `rib`, `logo_path`, `fne_mode`, `fne_api_key`, `fne_actif`, `plan_abonnement`, `abonnement_expire_le`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'IVOIRE TECH & SERVICES SARL', 'ITS-CI', 'SARL', '2408915K', 'CI-ABJ-03-2024-B12-00458', '389451', 'RSI', 'DGE / Cocody-Riviera', 'SIG-2024-8891', '+225 27 22 44 55 66', 'contact@ivoiretech.ci', 'Abidjan - Cocody', 'Riviera Palmeraie, Rue Ministre', 'NSIA Banque CI', 'CI042 01001 012345678901 45', NULL, 'sandbox', NULL, 1, 'entreprise', '2027-12-30', 1, '2026-12-30 14:57:42', '2026-12-30 14:57:42'),
(2, 'LAGUNE LOGISTIQUE & TRANSIT SA', 'LLT SA', 'SARL', '2207845B', NULL, NULL, 'RNI', NULL, NULL, NULL, NULL, 'Abidjan - Treichville', NULL, NULL, NULL, NULL, 'sandbox', NULL, 0, 'pro', '2027-08-31', 1, '2026-12-31 11:42:42', '2026-12-31 11:42:42');

-- --------------------------------------------------------

--
-- Structure de la table `employees`
--

DROP TABLE IF EXISTS `employees`;
CREATE TABLE IF NOT EXISTS `employees` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `matricule` varchar(30) NOT NULL,
  `nom_complet` varchar(191) NOT NULL,
  `poste` varchar(191) NOT NULL,
  `numero_cnps` varchar(30) DEFAULT NULL,
  `type_contrat` varchar(20) NOT NULL DEFAULT 'CDI',
  `date_embauche` date DEFAULT NULL,
  `parts_fiscales` decimal(3,1) NOT NULL DEFAULT 1.0,
  `salaire_base` decimal(15,2) NOT NULL DEFAULT 0.00,
  `sursalaire` decimal(15,2) NOT NULL DEFAULT 0.00,
  `prime_transport` decimal(15,2) NOT NULL DEFAULT 30000.00,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `employees_company_id_index` (`company_id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Déchargement des données de la table `employees`
--

INSERT INTO `employees` (`id`, `company_id`, `matricule`, `nom_complet`, `poste`, `numero_cnps`, `type_contrat`, `date_embauche`, `parts_fiscales`, `salaire_base`, `sursalaire`, `prime_transport`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 'EMP-001', 'KOUASSI Jean-Marc', 'Ingénieur Réseaux & Cloud', '1458963210', 'CDI', NULL, 2.0, 450000.00, 100000.00, 30000.00, 1, '2026-12-31 11:42:42', '2026-12-31 11:42:42'),
(2, 1, 'EMP-002', 'TRAORÉ Aminata', 'Responsable Administrative & Financière', '1458963211', 'CDI', NULL, 1.5, 400000.00, 50000.00, 30000.00, 1, '2026-12-31 11:42:42', '2026-12-31 11:42:42');

-- --------------------------------------------------------

--
-- Structure de la table `expenses`
--

DROP TABLE IF EXISTS `expenses`;
CREATE TABLE IF NOT EXISTS `expenses` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `date_depense` date NOT NULL,
  `fournisseur` varchar(191) NOT NULL,
  `ncc_fournisseur` varchar(30) DEFAULT NULL,
  `numero_facture_fne` varchar(80) DEFAULT NULL,
  `categorie` varchar(191) NOT NULL DEFAULT 'Fournitures & Services',
  `montant_ht` decimal(15,2) NOT NULL DEFAULT 0.00,
  `taux_tva` decimal(5,2) NOT NULL DEFAULT 18.00,
  `montant_tva` decimal(15,2) NOT NULL DEFAULT 0.00,
  `montant_ttc` decimal(15,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `expenses_company_id_index` (`company_id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Déchargement des données de la table `expenses`
--

INSERT INTO `expenses` (`id`, `company_id`, `date_depense`, `fournisseur`, `ncc_fournisseur`, `numero_facture_fne`, `categorie`, `montant_ht`, `taux_tva`, `montant_tva`, `montant_ttc`, `created_at`, `updated_at`) VALUES
(1, 1, '2026-12-31', 'CIE (Compagnie Ivoirienne d\'Électricité)', '0100045B', 'FNE-CIE-2026-1024', 'Loyer & Charges (CIE/SODECI)', 350000.00, 18.00, 63000.00, 413000.00, '2026-12-31 11:42:42', '2026-12-31 11:42:42'),
(2, 1, '2026-12-31', 'ORANGE CÔTE D\'IVOIRE', '9504120K', 'FNE-OCI-2026-5591', 'Télécoms & Internet', 150000.00, 18.00, 27000.00, 177000.00, '2026-12-31 11:42:42', '2026-12-31 11:42:42');

-- --------------------------------------------------------

--
-- Structure de la table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` varchar(191) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `invoices`
--

DROP TABLE IF EXISTS `invoices`;
CREATE TABLE IF NOT EXISTS `invoices` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `client_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `numero_interne` varchar(50) NOT NULL,
  `type_facture` varchar(20) NOT NULL DEFAULT 'vente',
  `parent_invoice_id` bigint(20) UNSIGNED DEFAULT NULL,
  `date_emission` date NOT NULL,
  `date_echeance` date DEFAULT NULL,
  `total_ht` decimal(15,2) NOT NULL DEFAULT 0.00,
  `total_remise` decimal(15,2) NOT NULL DEFAULT 0.00,
  `total_tva` decimal(15,2) NOT NULL DEFAULT 0.00,
  `airsi_montant` decimal(15,2) NOT NULL DEFAULT 0.00,
  `total_ttc` decimal(15,2) NOT NULL DEFAULT 0.00,
  `montant_paye` decimal(15,2) NOT NULL DEFAULT 0.00,
  `statut_paiement` varchar(20) NOT NULL DEFAULT 'impayee',
  `mode_paiement` varchar(30) NOT NULL DEFAULT 'virement',
  `fne_status` varchar(20) NOT NULL DEFAULT 'brouillon',
  `fne_reference` varchar(100) DEFAULT NULL,
  `fne_sticker_id` varchar(100) DEFAULT NULL,
  `fne_token` text DEFAULT NULL,
  `fne_certified_at` timestamp NULL DEFAULT NULL,
  `fne_error_message` text DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `invoices_company_id_index` (`company_id`),
  KEY `invoices_client_id_index` (`client_id`),
  KEY `invoices_user_id_index` (`user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Déchargement des données de la table `invoices`
--

INSERT INTO `invoices` (`id`, `company_id`, `client_id`, `user_id`, `numero_interne`, `type_facture`, `parent_invoice_id`, `date_emission`, `date_echeance`, `total_ht`, `total_remise`, `total_tva`, `airsi_montant`, `total_ttc`, `montant_paye`, `statut_paiement`, `mode_paiement`, `fne_status`, `fne_reference`, `fne_sticker_id`, `fne_token`, `fne_certified_at`, `fne_error_message`, `notes`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 'FAC-2026-0001', 'vente', NULL, '2026-12-31', '2027-01-30', 2500000.00, 0.00, 450000.00, 0.00, 2950000.00, 2950000.00, 'payee', 'virement', 'certifiee', 'FNE-CI-2026-884920A', 'STK-994821', 'https://dgi.gouv.ci', '2026-12-31 11:42:42', NULL, NULL, '2026-12-31 11:42:42', '2026-12-31 11:42:42'),
(2, 1, 2, 1, 'FAC-2026-0002', 'vente', NULL, '2026-12-31', '2027-02-14', 1200000.00, 0.00, 216000.00, 0.00, 1416000.00, 0.00, 'impayee', 'virement', 'brouillon', NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-31 11:42:42', '2026-12-31 11:42:42');

-- --------------------------------------------------------

--
-- Structure de la table `invoice_items`
--

DROP TABLE IF EXISTS `invoice_items`;
CREATE TABLE IF NOT EXISTS `invoice_items` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `invoice_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED DEFAULT NULL,
  `designation` varchar(191) NOT NULL,
  `quantite` decimal(12,2) NOT NULL DEFAULT 1.00,
  `prix_unitaire_ht` decimal(15,2) NOT NULL DEFAULT 0.00,
  `remise_pourcent` decimal(5,2) NOT NULL DEFAULT 0.00,
  `taux_tva` decimal(5,2) NOT NULL DEFAULT 18.00,
  `montant_ht` decimal(15,2) NOT NULL DEFAULT 0.00,
  `montant_tva` decimal(15,2) NOT NULL DEFAULT 0.00,
  `montant_ttc` decimal(15,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `invoice_items_invoice_id_index` (`invoice_id`),
  KEY `invoice_items_product_id_index` (`product_id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Déchargement des données de la table `invoice_items`
--

INSERT INTO `invoice_items` (`id`, `invoice_id`, `product_id`, `designation`, `quantite`, `prix_unitaire_ht`, `remise_pourcent`, `taux_tva`, `montant_ht`, `montant_tva`, `montant_ttc`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, 'Déploiement infrastructure réseau & serveurs', 1.00, 2500000.00, 0.00, 18.00, 2500000.00, 450000.00, 2950000.00, '2026-12-31 11:42:42', '2026-12-31 11:42:42'),
(2, 2, NULL, 'Maintenance annuelle parc informatique', 1.00, 1200000.00, 0.00, 18.00, 1200000.00, 216000.00, 1416000.00, '2026-12-31 11:42:42', '2026-12-31 11:42:42');

-- --------------------------------------------------------

--
-- Structure de la table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `queue` varchar(191) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint(5) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(191) NOT NULL,
  `name` varchar(191) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` varchar(191) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Déchargement des données de la table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_12_30_143350_create_permission_tables', 1),
(5, '2026_12_30_144704_create_companies_table', 2),
(6, '2026_12_30_144715_add_company_id_to_users_table', 2),
(7, '2026_12_30_145812_create_clients_table', 3),
(8, '2026_12_30_145813_create_products_table', 3),
(9, '2026_12_30_145814_create_invoices_table', 3),
(10, '2026_12_30_145815_create_invoice_items_table', 3),
(11, '2026_12_31_101216_create_employees_table', 4),
(12, '2026_12_31_101217_create_payslips_table', 4),
(13, '2026_12_31_101218_create_tenders_table', 4),
(14, '2026_12_31_101219_create_tender_documents_table', 4),
(15, '2026_12_31_105515_create_expenses_table', 5);

-- --------------------------------------------------------

--
-- Structure de la table `model_has_permissions`
--

DROP TABLE IF EXISTS `model_has_permissions`;
CREATE TABLE IF NOT EXISTS `model_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(191) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL,
  PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `model_has_roles`
--

DROP TABLE IF EXISTS `model_has_roles`;
CREATE TABLE IF NOT EXISTS `model_has_roles` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(191) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL,
  PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Déchargement des données de la table `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 1),
(2, 'App\\Models\\User', 1),
(2, 'App\\Models\\User', 4),
(3, 'App\\Models\\User', 2),
(4, 'App\\Models\\User', 3);

-- --------------------------------------------------------

--
-- Structure de la table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(191) NOT NULL,
  `token` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `payslips`
--

DROP TABLE IF EXISTS `payslips`;
CREATE TABLE IF NOT EXISTS `payslips` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` bigint(20) UNSIGNED NOT NULL,
  `periode` varchar(20) NOT NULL,
  `salaire_brut_imposable` decimal(15,2) NOT NULL DEFAULT 0.00,
  `prime_transport` decimal(15,2) NOT NULL DEFAULT 0.00,
  `cnps_salarie` decimal(15,2) NOT NULL DEFAULT 0.00,
  `its_retenu` decimal(15,2) NOT NULL DEFAULT 0.00,
  `cnps_patronal` decimal(15,2) NOT NULL DEFAULT 0.00,
  `fdfp_patronal` decimal(15,2) NOT NULL DEFAULT 0.00,
  `net_a_payer` decimal(15,2) NOT NULL DEFAULT 0.00,
  `statut` varchar(20) NOT NULL DEFAULT 'valide',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `payslips_company_id_index` (`company_id`),
  KEY `payslips_employee_id_index` (`employee_id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Déchargement des données de la table `payslips`
--

INSERT INTO `payslips` (`id`, `company_id`, `employee_id`, `periode`, `salaire_brut_imposable`, `prime_transport`, `cnps_salarie`, `its_retenu`, `cnps_patronal`, `fdfp_patronal`, `net_a_payer`, `statut`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '2026-12', 550000.00, 30000.00, 34650.00, 80500.00, 47775.00, 6600.00, 464850.00, 'valide', '2026-12-31 11:42:42', '2026-12-31 11:42:42');

-- --------------------------------------------------------

--
-- Structure de la table `permissions`
--

DROP TABLE IF EXISTS `permissions`;
CREATE TABLE IF NOT EXISTS `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) NOT NULL,
  `guard_name` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`) USING HASH
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `products`
--

DROP TABLE IF EXISTS `products`;
CREATE TABLE IF NOT EXISTS `products` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `reference` varchar(50) DEFAULT NULL,
  `designation` varchar(191) NOT NULL,
  `description` text DEFAULT NULL,
  `type` varchar(191) NOT NULL DEFAULT 'service',
  `unite` varchar(191) NOT NULL DEFAULT 'Unité',
  `prix_unitaire_ht` decimal(15,2) NOT NULL DEFAULT 0.00,
  `taux_tva` decimal(5,2) NOT NULL DEFAULT 18.00,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `products_company_id_index` (`company_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `roles`
--

DROP TABLE IF EXISTS `roles`;
CREATE TABLE IF NOT EXISTS `roles` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) NOT NULL,
  `guard_name` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`) USING HASH
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Déchargement des données de la table `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'super-admin', 'web', '2026-12-30 14:57:42', '2026-12-30 14:57:42'),
(2, 'gerant', 'web', '2026-12-30 14:57:42', '2026-12-30 14:57:42'),
(3, 'comptable', 'web', '2026-12-30 14:57:42', '2026-12-30 14:57:42'),
(4, 'rh', 'web', '2026-12-30 14:57:42', '2026-12-30 14:57:42'),
(5, 'marches', 'web', '2026-12-30 14:57:42', '2026-12-30 14:57:42');

-- --------------------------------------------------------

--
-- Structure de la table `role_has_permissions`
--

DROP TABLE IF EXISTS `role_has_permissions`;
CREATE TABLE IF NOT EXISTS `role_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL,
  PRIMARY KEY (`permission_id`,`role_id`),
  KEY `role_has_permissions_role_id_foreign` (`role_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(191) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Déchargement des données de la table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('h1JRNjac4SJttEzPYVVeEvUBDNkRi7au1Q7suTlU', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJUYVV4NjJ3VHFTUTZXSERFUVlMWFI5eFpnaVBvVFY3Sk5PYU9kOVJCIiwidXJsIjpbXSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9wYXJhbWV0cmVzXC91dGlsaXNhdGV1cnMiLCJyb3V0ZSI6InNldHRpbmdzLnVzZXJzLmluZGV4In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjEsInBhc3N3b3JkX2hhc2hfd2ViIjoiNThkMDU3OWVhNTRkMjNjODMxYmZmNGVkNzk2NTBkNzdiYzhjZWQyYjdhNzRlZTdjYTgwY2YwMTU2OWZmZmVkYiJ9', 1798717114);

-- --------------------------------------------------------

--
-- Structure de la table `tenders`
--

DROP TABLE IF EXISTS `tenders`;
CREATE TABLE IF NOT EXISTS `tenders` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `reference_sigomap` varchar(80) NOT NULL,
  `autorite_contractante` varchar(191) NOT NULL,
  `objet` varchar(191) NOT NULL,
  `montant_offre` decimal(15,2) NOT NULL DEFAULT 0.00,
  `caution_soumission` decimal(15,2) NOT NULL DEFAULT 0.00,
  `date_limite_depot` date NOT NULL,
  `statut` varchar(30) NOT NULL DEFAULT 'en_preparation',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `tenders_company_id_index` (`company_id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Déchargement des données de la table `tenders`
--

INSERT INTO `tenders` (`id`, `company_id`, `reference_sigomap`, `autorite_contractante`, `objet`, `montant_offre`, `caution_soumission`, `date_limite_depot`, `statut`, `created_at`, `updated_at`) VALUES
(1, 1, 'AO-2026-045-MEER', 'Ministère de l\'Équipement et de l\'Entretien Routier', 'Fourniture et installation de matériels informatiques', 28500000.00, 500000.00, '2027-01-12', 'en_preparation', '2026-12-31 11:42:42', '2026-12-31 11:42:42'),
(2, 1, 'AO-2026-019-SODECI', 'SODECI', 'Maintenance applicative et sécurité', 14200000.00, 250000.00, '2026-12-21', 'attribue', '2026-12-31 11:42:42', '2026-12-31 11:42:42');

-- --------------------------------------------------------

--
-- Structure de la table `tender_documents`
--

DROP TABLE IF EXISTS `tender_documents`;
CREATE TABLE IF NOT EXISTS `tender_documents` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `type_piece` varchar(191) NOT NULL,
  `numero_piece` varchar(80) DEFAULT NULL,
  `date_delivrance` date DEFAULT NULL,
  `date_expiration` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `tender_documents_company_id_index` (`company_id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Déchargement des données de la table `tender_documents`
--

INSERT INTO `tender_documents` (`id`, `company_id`, `type_piece`, `numero_piece`, `date_delivrance`, `date_expiration`, `created_at`, `updated_at`) VALUES
(1, 1, 'Attestation de Régularité Fiscale (DGI)', 'DGI-ARF-2026-4412', NULL, '2027-02-14', '2026-12-31 11:42:42', '2026-12-31 11:42:42'),
(2, 1, 'Attestation de Mise à Jour CNPS', 'CNPS-2026-9901', NULL, '2027-01-09', '2026-12-31 11:42:42', '2026-12-31 11:42:42');

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `company_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(191) NOT NULL,
  `email` varchar(191) NOT NULL,
  `fonction` varchar(191) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_company_id_index` (`company_id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `company_id`, `name`, `email`, `fonction`, `email_verified_at`, `password`, `is_active`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 1, 'Administrateur IvoGestion', 'admin@ivogestion.ci', 'Directeur Général', NULL, '$2y$12$JSezGCMdX053/RitSZJZue5jItAno4R.phaAiWi.XqY8SVv4IUxx6', 1, NULL, '2026-12-30 14:57:43', '2026-12-30 14:57:43'),
(2, 1, 'KOUADIO Akissi Mireille', 'compta@ivogestion.ci', 'Chef Comptable', NULL, '$2y$12$VkbC1.Zf7UvCxptUCf0/6.2xoGMzW4vTbJpPeoLWhf527o4cXSyEu', 1, NULL, '2026-12-31 11:42:42', '2026-12-31 11:42:42'),
(3, 1, 'BAMBA Sekou', 'rh@ivogestion.ci', 'Responsable RH & Paie', NULL, '$2y$12$zZT3gpCgh.j4W34hKrQM7.FjP5ggR/PsBcR4UfTPG6tFrnINGfQGy', 1, NULL, '2026-12-31 11:42:42', '2026-12-31 11:42:42'),
(4, 2, 'N\'GUESSAN Patrick', 'dg@lagunelogistique.ci', 'Directeur Général', NULL, '$2y$12$VE.w22xGEmBWpq2Mf7zQdOTZqxl8Igo6L8o5GL.GrOdA41ClbailS', 1, NULL, '2026-12-31 11:42:42', '2026-12-31 11:42:42');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
