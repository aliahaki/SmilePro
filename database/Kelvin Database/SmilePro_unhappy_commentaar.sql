-- SMILEPRO: UNHAPPY SCENARIO (lege tabellen)
-- LET OP: dit script vervangt de bestaande 23 tabellen in smilepro.
-- Maak eerst een back-up. De database zelf hoeft niet te worden verwijderd.
-- Alle 14 INSERT-statements staan in /* ... */ commentaar.
-- Happy scenario: verwijder de commentaartekens rond de INSERT-blokken
-- en importeer opnieuw, of gebruik de oorspronkelijke SQL-back-up.
-- Hergebruik oude sessies niet; laat het INSERT-blok voor sessions uit.
-- Niet opnieuw migreren zolang je dit bestaande schema gebruikt.

-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 01, 2026 at 09:16 PM
-- Server version: 9.1.0
-- PHP Version: 8.5.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `smilepro`
--

CREATE DATABASE IF NOT EXISTS `smilepro` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `smilepro`;

SET @OLD_FOREIGN_KEY_CHECKS = @@SESSION.FOREIGN_KEY_CHECKS;
SET SESSION FOREIGN_KEY_CHECKS = 0;


-- --------------------------------------------------------

--
-- Table structure for table `afspraak`
--

DROP TABLE IF EXISTS `afspraak`;
CREATE TABLE IF NOT EXISTS `afspraak` (
  `Id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `PatientId` int UNSIGNED NOT NULL,
  `MedewerkerId` int UNSIGNED NOT NULL,
  `BehandelingId` int UNSIGNED NOT NULL,
  `StartDatumTijd` datetime NOT NULL,
  `EindDatumTijd` datetime NOT NULL,
  `Status` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `isActief` tinyint(1) NOT NULL DEFAULT '1',
  `Opmerkingen` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `Datumaangemaakt` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `Datumgewijzigd` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `BevestigingVerzonden` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`Id`),
  KEY `fk_Afspraak_PatientId` (`PatientId`),
  KEY `fk_Afspraak_MedewerkerId` (`MedewerkerId`),
  KEY `fk_Afspraak_BehandelingId` (`BehandelingId`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `afspraak`
--

/*
INSERT INTO `afspraak` (`Id`, `PatientId`, `MedewerkerId`, `BehandelingId`, `StartDatumTijd`, `EindDatumTijd`, `Status`, `isActief`, `Opmerkingen`, `Datumaangemaakt`, `Datumgewijzigd`, `BevestigingVerzonden`) VALUES
(1, 1, 121, 1, '2026-12-10 10:00:00', '2026-12-10 10:30:00', 'Bevestigd', 1, NULL, '2026-12-01 20:10:10', '2026-12-01 20:12:18', 1),
(2, 2, 122, 2, '2026-11-27 09:00:00', '2026-11-27 09:45:00', 'Afgerond', 1, 'SMILEPRO-FACTUUR-DEMO-0002', '2026-12-01 22:03:34', '2026-12-01 22:03:34', 1),
(3, 3, 121, 3, '2026-11-27 10:00:00', '2026-11-27 10:45:00', 'Afgerond', 1, 'SMILEPRO-FACTUUR-DEMO-0003', '2026-12-01 22:03:35', '2026-12-01 22:03:35', 1),
(4, 4, 125, 4, '2026-11-30 09:00:00', '2026-11-30 09:30:00', 'Afgerond', 1, 'SMILEPRO-FACTUUR-DEMO-0004', '2026-12-01 22:03:35', '2026-12-01 22:03:35', 1),
(5, 5, 125, 5, '2026-11-30 10:00:00', '2026-11-30 11:00:00', 'Afgerond', 1, 'SMILEPRO-FACTUUR-DEMO-0005', '2026-12-01 22:03:35', '2026-12-01 22:03:35', 1);
*/

-- --------------------------------------------------------

--
-- Table structure for table `behandeling`
--

DROP TABLE IF EXISTS `behandeling`;
CREATE TABLE IF NOT EXISTS `behandeling` (
  `Id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `MedewerkerId` int UNSIGNED NOT NULL,
  `PatientId` int UNSIGNED NOT NULL,
  `Naam` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Beschrijving` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `DuurInminuten` smallint UNSIGNED NOT NULL,
  `Tarief` decimal(8,2) NOT NULL,
  `Isactief` tinyint(1) NOT NULL DEFAULT '1',
  `Opmerkingen` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `DatumAangemaakt` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `Datumgewijzigd` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`Id`),
  KEY `fk_behandeling_MedewerkerId` (`MedewerkerId`),
  KEY `fk_behandeling_PatientId` (`PatientId`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `behandeling`
--

/*
INSERT INTO `behandeling` (`Id`, `MedewerkerId`, `PatientId`, `Naam`, `Beschrijving`, `DuurInminuten`, `Tarief`, `Isactief`, `Opmerkingen`, `DatumAangemaakt`, `Datumgewijzigd`) VALUES
(1, 121, 1, 'Controle', 'Testbehandeling voor afspraakbevestiging', 30, 25.00, 1, NULL, '2026-12-01 20:10:10', '2026-12-01 20:10:10'),
(2, 122, 2, 'Gebitsreiniging', 'Professionele gebitsreiniging', 45, 75.00, 1, 'SMILEPRO-FACTUUR-DEMO-0002', '2026-12-01 22:03:34', '2026-12-01 22:03:34'),
(3, 121, 3, 'Vulling', 'Tandkleurige vulling', 45, 95.00, 1, 'SMILEPRO-FACTUUR-DEMO-0003', '2026-12-01 22:03:35', '2026-12-01 22:03:35'),
(4, 125, 4, 'Periodieke controle', 'Controle van het gebit', 30, 25.00, 1, 'SMILEPRO-FACTUUR-DEMO-0004', '2026-12-01 22:03:35', '2026-12-01 22:03:35'),
(5, 125, 5, 'Wortelkanaalbehandeling', 'Behandeling van het wortelkanaal', 60, 225.00, 1, 'SMILEPRO-FACTUUR-DEMO-0005', '2026-12-01 22:03:35', '2026-12-01 22:03:35');
*/

-- --------------------------------------------------------

--
-- Table structure for table `beschikbaar`
--

DROP TABLE IF EXISTS `beschikbaar`;
CREATE TABLE IF NOT EXISTS `beschikbaar` (
  `Id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `PraktijkmanagmentId` int UNSIGNED NOT NULL,
  `MedewerkerId` int UNSIGNED NOT NULL,
  `Datum` date NOT NULL,
  `Starttijd` time NOT NULL,
  `Eindtijd` time NOT NULL,
  `Isactief` tinyint(1) NOT NULL DEFAULT '1',
  `Opmerkingen` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `Datumaangemaakt` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `Datumgewijzigd` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`Id`),
  KEY `fk_Beschikbaar_PraktijkmanagmentId` (`PraktijkmanagmentId`),
  KEY `fk_Beschikbaar_MedewerkerId` (`MedewerkerId`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `beschikbaar`
--

/*
INSERT INTO `beschikbaar` (`Id`, `PraktijkmanagmentId`, `MedewerkerId`, `Datum`, `Starttijd`, `Eindtijd`, `Isactief`, `Opmerkingen`, `Datumaangemaakt`, `Datumgewijzigd`) VALUES
(1, 20, 121, '2026-12-02', '08:00:00', '12:00:00', 1, 'Ochtendspreekuur', '2026-12-01 16:44:08', '2026-12-01 16:44:08'),
(2, 20, 122, '2026-12-02', '13:00:00', '17:00:00', 1, 'Middagspreekuur', '2026-12-01 16:44:08', '2026-12-01 16:44:08'),
(3, 20, 123, '2026-12-03', '08:00:00', '16:00:00', 1, 'Beschikbaar voor afspraken', '2026-12-01 16:44:08', '2026-12-01 16:44:08'),
(4, 20, 121, '2026-12-04', '09:00:00', '17:00:00', 1, 'Beschikbaar voor afspraken', '2026-12-01 16:44:08', '2026-12-01 16:44:08'),
(5, 21, 125, '2026-12-02', '08:00:00', '17:00:00', 1, 'Beschikbaar voor afspraken', '2026-12-01 16:44:08', '2026-12-01 16:44:08'),
(6, 21, 124, '2026-12-03', '08:00:00', '12:00:00', 1, 'Ochtendspreekuur', '2026-12-01 16:44:08', '2026-12-01 16:44:08'),
(7, 21, 125, '2026-12-04', '13:00:00', '17:00:00', 1, 'Middagspreekuur', '2026-12-01 16:44:08', '2026-12-01 16:44:08');
*/

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `demo_patienten`
--

DROP TABLE IF EXISTS `demo_patienten`;
CREATE TABLE IF NOT EXISTS `demo_patienten` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `patientnummer` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `voornaam` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `achternaam` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `geboortedatum` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `demo_patienten_patientnummer_unique` (`patientnummer`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `demo_patienten`
--

/*
INSERT INTO `demo_patienten` (`id`, `patientnummer`, `voornaam`, `achternaam`, `geboortedatum`, `created_at`, `updated_at`) VALUES
(1, '10482', 'Sara', 'Jansen', '1994-09-12', '2026-11-30 10:07:22', '2026-11-30 10:07:22');
*/

-- --------------------------------------------------------

--
-- Table structure for table `demo_patient_contactgegevens`
--

DROP TABLE IF EXISTS `demo_patient_contactgegevens`;
CREATE TABLE IF NOT EXISTS `demo_patient_contactgegevens` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `demo_patient_id` bigint UNSIGNED NOT NULL,
  `adres` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `postcode` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `woonplaats` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `telefoonnummer` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `demo_patient_contactgegevens_demo_patient_id_unique` (`demo_patient_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `demo_patient_contactgegevens`
--

/*
INSERT INTO `demo_patient_contactgegevens` (`id`, `demo_patient_id`, `adres`, `postcode`, `woonplaats`, `telefoonnummer`, `email`, `created_at`, `updated_at`) VALUES
(1, 1, 'Lindelaan 42', '3511 AB', 'Utrecht', '06 12 34 56 78', 'sara.jansen@voorbeeld.nl', '2026-11-30 10:07:22', '2026-11-30 10:07:22');
*/

-- --------------------------------------------------------

--
-- Table structure for table `factuur`
--

DROP TABLE IF EXISTS `factuur`;
CREATE TABLE IF NOT EXISTS `factuur` (
  `Id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `PatientId` int UNSIGNED NOT NULL,
  `AfspraakId` int UNSIGNED NOT NULL,
  `Factuurnummer` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Factuurdatum` date NOT NULL,
  `Vervaldatum` date NOT NULL,
  `totaalbedrag` decimal(10,2) NOT NULL,
  `Isactief` tinyint(1) NOT NULL DEFAULT '1',
  `opmerkingen` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `Datumaangemaakt` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `DatumGewijzigd` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`Id`),
  UNIQUE KEY `Factuurnummer` (`Factuurnummer`),
  KEY `fk_Factuur_PatientId` (`PatientId`),
  KEY `fk_Factuur_AfspraakId` (`AfspraakId`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `factuur`
--

/*
INSERT INTO `factuur` (`Id`, `PatientId`, `AfspraakId`, `Factuurnummer`, `Factuurdatum`, `Vervaldatum`, `totaalbedrag`, `Isactief`, `opmerkingen`, `Datumaangemaakt`, `DatumGewijzigd`) VALUES
(1, 1, 1, 'DEMO-2026-0001', '2026-12-10', '2026-12-24', 25.00, 1, 'Demo-factuur voor het testen van SmilePro', '2026-12-01 22:03:34', '2026-12-01 22:03:34'),
(2, 2, 2, 'DEMO-2026-0002', '2026-11-27', '2026-12-11', 75.00, 1, 'SMILEPRO-FACTUUR-DEMO-0002', '2026-12-01 22:03:34', '2026-12-01 22:03:34'),
(3, 3, 3, 'DEMO-2026-0003', '2026-11-27', '2026-12-11', 95.00, 1, 'SMILEPRO-FACTUUR-DEMO-0003', '2026-12-01 22:03:35', '2026-12-01 22:03:35'),
(4, 4, 4, 'DEMO-2026-0004', '2026-11-30', '2026-12-14', 25.00, 1, 'SMILEPRO-FACTUUR-DEMO-0004', '2026-12-01 22:03:35', '2026-12-01 22:03:35'),
(5, 5, 5, 'DEMO-2026-0005', '2026-11-30', '2026-12-14', 225.00, 1, 'SMILEPRO-FACTUUR-DEMO-0005', '2026-12-01 22:03:35', '2026-12-01 22:03:35');
*/

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

DROP TABLE IF EXISTS `feedback`;
CREATE TABLE IF NOT EXISTS `feedback` (
  `Id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `PatientId` int UNSIGNED NOT NULL,
  `AfspraakId` int UNSIGNED NOT NULL,
  `Rating` tinyint UNSIGNED NOT NULL,
  `Bericht` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `IsActief` tinyint(1) NOT NULL DEFAULT '1',
  `Opmerkingen` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `DatumAangemaakt` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `Datumgewijzigd` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`Id`),
  KEY `fk_Feedback_PatientId` (`PatientId`),
  KEY `fk_Feedback_AfspraakId` (`AfspraakId`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `feedback`
--

/*
INSERT INTO `feedback` (`Id`, `PatientId`, `AfspraakId`, `Rating`, `Bericht`, `IsActief`, `Opmerkingen`, `DatumAangemaakt`, `Datumgewijzigd`) VALUES
(6, 1, 1, 5, 'Zeer vriendelijke tandarts en uitstekende behandeling.', 1, 'Ik ben zeer tevreden!', '2026-12-01 21:01:05', '2026-12-01 21:01:05'),
(7, 1, 1, 4, 'De behandeling verliep goed.', 1, 'De wachttijd was iets langer.', '2026-12-01 21:01:05', '2026-12-01 21:01:05'),
(8, 1, 1, 3, 'De behandeling was prima.', 1, 'Ik had meer uitleg verwacht.', '2026-12-01 21:01:05', '2026-12-01 21:01:05'),
(9, 1, 1, 2, 'Ik moest lang wachten.', 1, 'Niet helemaal tevreden.', '2026-12-01 21:01:05', '2026-12-01 21:01:05'),
(10, 1, 1, 1, 'Ik voelde mij niet goed geholpen.', 1, 'Slechte ervaring.', '2026-12-01 21:01:05', '2026-12-01 21:01:05');
*/

-- --------------------------------------------------------

--
-- Table structure for table `homepagina_gegevens`
--

DROP TABLE IF EXISTS `homepagina_gegevens`;
CREATE TABLE IF NOT EXISTS `homepagina_gegevens` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `naam` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slogan` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `introductie` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `over_ons` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `adres` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `postcode_stad` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `telefoon` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `homepagina_gegevens`
--

/*
INSERT INTO `homepagina_gegevens` (`id`, `naam`, `slogan`, `introductie`, `over_ons`, `adres`, `postcode_stad`, `telefoon`, `email`, `created_at`, `updated_at`) VALUES
(1, 'SmilePro', 'Een gezonde glimlach begint bij SmilePro', 'Moderne tandheelkunde in een rustige en vertrouwde omgeving. Ons ervaren team neemt de tijd voor u.', 'Bij SmilePro geloven we dat goede tandheelkunde begint met luisteren. We combineren moderne technieken met een persoonlijke, rustige benadering.', 'Maliebaan 88', '3581 CV Utrecht', '030 - 123 45 67', 'info@smilepro.nl', '2026-11-26 11:28:18', '2026-11-26 11:28:18');
*/

-- --------------------------------------------------------

--
-- Table structure for table `homepagina_onderdelen`
--

DROP TABLE IF EXISTS `homepagina_onderdelen`;
CREATE TABLE IF NOT EXISTS `homepagina_onderdelen` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `homepagina_id` bigint UNSIGNED NOT NULL,
  `soort` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `naam` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `beschrijving` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `functie` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `icoon` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `afbeelding_url` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `volgorde` smallint UNSIGNED NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `homepagina_onderdelen_homepagina_id_foreign` (`homepagina_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `homepagina_onderdelen`
--

/*
INSERT INTO `homepagina_onderdelen` (`id`, `homepagina_id`, `soort`, `naam`, `beschrijving`, `functie`, `icoon`, `afbeelding_url`, `volgorde`, `created_at`, `updated_at`) VALUES
(1, 1, 'behandeling', 'Periodieke controles', 'Voorkomen is beter dan genezen. Wij houden uw gebit gezond.', NULL, 'fa-shield-halved', NULL, 1, '2026-11-26 11:28:18', '2026-11-26 11:28:18'),
(2, 1, 'behandeling', 'Vullingen', 'Duurzame en tandkleurige oplossingen met persoonlijke aandacht.', NULL, 'fa-plus', NULL, 2, '2026-11-26 11:28:18', '2026-11-26 11:28:18'),
(3, 1, 'behandeling', 'Gebitsreiniging', 'Een fris en gezond gebit door onze ervaren mondhygiënisten.', NULL, 'fa-check', NULL, 3, '2026-11-26 11:28:18', '2026-11-26 11:28:18'),
(4, 1, 'behandeling', 'Orthodontie', 'Een rechte glimlach met een behandelplan dat bij u past.', NULL, 'fa-arrow-right', NULL, 4, '2026-11-26 11:28:18', '2026-11-26 11:28:18'),
(5, 1, 'behandeling', 'Wortelkanaalbehandeling', 'Pijnvrij behandelen en uw natuurlijke tand behouden.', NULL, 'fa-file-medical', NULL, 5, '2026-11-26 11:28:18', '2026-11-26 11:28:18'),
(6, 1, 'team', 'drs. Lotte de Vries', NULL, 'Tandarts & praktijkhouder', NULL, 'https://images.unsplash.com/photo-1683349370055-7eba66a404c6?auto=format&fit=crop&w=800&q=85', 6, '2026-11-26 11:28:18', '2026-11-26 11:28:18'),
(7, 1, 'team', 'dr. Amir El Idrissi', NULL, 'Tandarts', NULL, 'https://www.hrccd.com/assets/images/preventive-dentistry-3.webp', 7, '2026-11-26 11:28:18', '2026-11-26 11:28:18'),
(8, 1, 'team', 'drs. Emma Meijer', NULL, 'Tandarts', NULL, 'https://img.osteocom.me/img/67165e2da76a8a6c5875b570', 8, '2026-11-26 11:28:18', '2026-11-26 11:28:18');
*/

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `medewerker`
--

DROP TABLE IF EXISTS `medewerker`;
CREATE TABLE IF NOT EXISTS `medewerker` (
  `Id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `PraktijkmanagmentId` int UNSIGNED NOT NULL,
  `Naam` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Functie` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Email` varchar(254) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Wachtwoord` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Isactief` tinyint(1) NOT NULL DEFAULT '1',
  `Opmerkingen` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `Datumaangemaakt` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `Datumgewijzigd` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`Id`),
  KEY `fk_Medewerker_PraktijkmanagmentId` (`PraktijkmanagmentId`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `medewerker`
--

/*
INSERT INTO `medewerker` (`Id`, `PraktijkmanagmentId`, `Naam`, `Functie`, `Email`, `Wachtwoord`, `Isactief`, `Opmerkingen`, `Datumaangemaakt`, `Datumgewijzigd`) VALUES
(121, 20, 'Jan Jansen', 'Tandarts', 'jan@smilepro.nl', 'test123', 1, NULL, '2026-11-30 22:07:53', '2026-11-30 22:07:53'),
(122, 20, 'Lisa de Vries', 'Mondhygiënist', 'lisa@smilepro.nl', 'test123', 1, NULL, '2026-11-30 22:07:53', '2026-11-30 22:07:53'),
(123, 20, 'Pieter Bakker', 'Tandartsassistent', 'pieter@smilepro.nl', 'test123', 1, NULL, '2026-11-30 22:07:53', '2026-11-30 22:07:53'),
(124, 21, 'Sophie Visser', 'Administratief medewerker', 'sophie@smilepro.nl', 'test123', 1, NULL, '2026-11-30 22:07:53', '2026-11-30 22:07:53'),
(125, 21, 'Mark Smit', 'Tandarts', 'mark@smilepro.nl', 'test123', 1, NULL, '2026-11-30 22:07:53', '2026-11-30 22:07:53');
*/

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

/*
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_11_26_000001_create_homepagina_tables', 1),
(5, '2026_11_26_114757_create_sp_medewerker_overzicht', 2);
*/

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `patient`
--

DROP TABLE IF EXISTS `patient`;
CREATE TABLE IF NOT EXISTS `patient` (
  `Id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `FeedbackId` int UNSIGNED DEFAULT NULL,
  `Voornaam` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Achternaam` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Geboortedatum` date DEFAULT NULL,
  `Email` varchar(254) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Wachtwoord` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Telefoonnummer` varchar(25) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Isactief` tinyint(1) NOT NULL DEFAULT '1',
  `Opmerkingen` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `Datumaangemaakt` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `Datumgewijzigd` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`Id`),
  KEY `fk_Patient_FeedbackId` (`FeedbackId`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `patient`
--

/*
INSERT INTO `patient` (`Id`, `FeedbackId`, `Voornaam`, `Achternaam`, `Geboortedatum`, `Email`, `Wachtwoord`, `Telefoonnummer`, `Isactief`, `Opmerkingen`, `Datumaangemaakt`, `Datumgewijzigd`) VALUES
(1, NULL, 'Test', 'Patient', '2000-05-15', 'test@example.com', 'test-wachtwoord', '0612345678', 1, NULL, '2026-12-01 20:10:10', '2026-12-01 20:10:10'),
(2, NULL, 'Emma', 'Bakker', NULL, '', '', NULL, 1, NULL, '2026-12-01 20:59:00', '2026-12-01 20:59:00'),
(3, NULL, 'Lucas', 'Visser', NULL, '', '', NULL, 1, NULL, '2026-12-01 20:59:00', '2026-12-01 20:59:00'),
(4, NULL, 'Sophie', 'de Vries', NULL, '', '', NULL, 1, NULL, '2026-12-01 20:59:00', '2026-12-01 20:59:00'),
(5, NULL, 'Daan', 'Jansen', NULL, '', '', NULL, 1, NULL, '2026-12-01 20:59:00', '2026-12-01 20:59:00');
*/

-- --------------------------------------------------------

--
-- Table structure for table `patientmedewerker`
--

DROP TABLE IF EXISTS `patientmedewerker`;
CREATE TABLE IF NOT EXISTS `patientmedewerker` (
  `Id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `Medewerker` int UNSIGNED NOT NULL,
  `Patient` int UNSIGNED NOT NULL,
  `Isactief` tinyint(1) NOT NULL DEFAULT '1',
  `Opmerkingen` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `Datumaangemaakt` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `Datumgewijzigd` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`Id`),
  KEY `fk_PatientMedewerker_Medewerker` (`Medewerker`),
  KEY `fk_PatientMedewerker_Patient` (`Patient`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `praktijkmanagment`
--

DROP TABLE IF EXISTS `praktijkmanagment`;
CREATE TABLE IF NOT EXISTS `praktijkmanagment` (
  `Id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `Beschikbaarheid` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `IsActief` tinyint(1) NOT NULL DEFAULT '1',
  `Opmerkingen` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `Datumaangemaakt` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `Datumgewijzigd` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`Id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `praktijkmanagment`
--

/*
INSERT INTO `praktijkmanagment` (`Id`, `Beschikbaarheid`, `IsActief`, `Opmerkingen`, `Datumaangemaakt`, `Datumgewijzigd`) VALUES
(1, 'SmilePro Tandartspraktijk', 1, 'Testpraktijk voor de beschikbaarheid demo', '2026-12-01 16:30:57', '2026-12-01 16:30:57'),
(20, 'Maandag t/m vrijdag 08:00-17:00', 1, 'SmilePro praktijk 1', '2026-12-01 16:40:55', '2026-12-01 16:40:55'),
(21, 'Maandag t/m vrijdag 08:00-17:00', 1, 'SmilePro praktijk 2', '2026-12-01 16:40:55', '2026-12-01 16:40:55');
*/

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

/*
INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('AXQAOv1pNMu7s5FLoSrA4kSMTn1BZNRf0DFN8HFy', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:161.0) Gecko/20100101 Firefox/161.0', 'eyJfdG9rZW4iOiJ4MEVrWFQ3UGRCZnlUc21lV2FVNGlON2hlc0FndmtieVBXcGwzZm5hIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9tZWRld2Vya2VycyIsInJvdXRlIjoiTWVkZXdlcmtlci5pbmRleCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1796159701);
*/

-- --------------------------------------------------------

--
-- Table structure for table `sp_factuur_bekijken_procedure`
--

DROP TABLE IF EXISTS `sp_factuur_bekijken_procedure`;
CREATE TABLE IF NOT EXISTS `sp_factuur_bekijken_procedure` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Constraints for dumped tables
--

SET SESSION FOREIGN_KEY_CHECKS = 1;

--
-- Constraints for table `afspraak`
--
ALTER TABLE `afspraak`
  ADD CONSTRAINT `fk_Afspraak_BehandelingId` FOREIGN KEY (`BehandelingId`) REFERENCES `behandeling` (`Id`),
  ADD CONSTRAINT `fk_Afspraak_MedewerkerId` FOREIGN KEY (`MedewerkerId`) REFERENCES `medewerker` (`Id`),
  ADD CONSTRAINT `fk_Afspraak_PatientId` FOREIGN KEY (`PatientId`) REFERENCES `patient` (`Id`);

--
-- Constraints for table `behandeling`
--
ALTER TABLE `behandeling`
  ADD CONSTRAINT `fk_behandeling_MedewerkerId` FOREIGN KEY (`MedewerkerId`) REFERENCES `medewerker` (`Id`),
  ADD CONSTRAINT `fk_behandeling_PatientId` FOREIGN KEY (`PatientId`) REFERENCES `patient` (`Id`);

--
-- Constraints for table `beschikbaar`
--
ALTER TABLE `beschikbaar`
  ADD CONSTRAINT `fk_Beschikbaar_MedewerkerId` FOREIGN KEY (`MedewerkerId`) REFERENCES `medewerker` (`Id`),
  ADD CONSTRAINT `fk_Beschikbaar_PraktijkmanagmentId` FOREIGN KEY (`PraktijkmanagmentId`) REFERENCES `praktijkmanagment` (`Id`);

--
-- Constraints for table `factuur`
--
ALTER TABLE `factuur`
  ADD CONSTRAINT `fk_Factuur_AfspraakId` FOREIGN KEY (`AfspraakId`) REFERENCES `afspraak` (`Id`),
  ADD CONSTRAINT `fk_Factuur_PatientId` FOREIGN KEY (`PatientId`) REFERENCES `patient` (`Id`);

--
-- Constraints for table `feedback`
--
ALTER TABLE `feedback`
  ADD CONSTRAINT `fk_Feedback_AfspraakId` FOREIGN KEY (`AfspraakId`) REFERENCES `afspraak` (`Id`),
  ADD CONSTRAINT `fk_Feedback_PatientId` FOREIGN KEY (`PatientId`) REFERENCES `patient` (`Id`);

--
-- Constraints for table `homepagina_onderdelen`
--
ALTER TABLE `homepagina_onderdelen`
  ADD CONSTRAINT `homepagina_onderdelen_homepagina_id_foreign` FOREIGN KEY (`homepagina_id`) REFERENCES `homepagina_gegevens` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `medewerker`
--
ALTER TABLE `medewerker`
  ADD CONSTRAINT `fk_Medewerker_PraktijkmanagmentId` FOREIGN KEY (`PraktijkmanagmentId`) REFERENCES `praktijkmanagment` (`Id`);

--
-- Constraints for table `patient`
--
ALTER TABLE `patient`
  ADD CONSTRAINT `fk_Patient_FeedbackId` FOREIGN KEY (`FeedbackId`) REFERENCES `feedback` (`Id`);

--
-- Constraints for table `patientmedewerker`
--
ALTER TABLE `patientmedewerker`
  ADD CONSTRAINT `fk_PatientMedewerker_Medewerker` FOREIGN KEY (`Medewerker`) REFERENCES `medewerker` (`Id`),
  ADD CONSTRAINT `fk_PatientMedewerker_Patient` FOREIGN KEY (`Patient`) REFERENCES `patient` (`Id`);

DELIMITER $$
--
-- Procedures
--
DROP PROCEDURE IF EXISTS `sp_FactuurBekijken`$$
CREATE PROCEDURE `sp_FactuurBekijken` (IN `p_Id` INT UNSIGNED)   BEGIN
                SELECT
                    f.Id,
                    f.Factuurnummer,
                    f.Factuurdatum,
                    f.Vervaldatum,
                    f.totaalbedrag,
                    f.opmerkingen,
                    CONCAT(p.Voornaam, ' ', p.Achternaam) AS PatientNaam,
                    p.Email,
                    p.Telefoonnummer,
                    a.Id AS AfspraakId,
                    a.StartDatumTijd,
                    b.Naam AS BehandelingNaam,
                    b.Beschrijving AS BehandelingBeschrijving,
                    b.DuurInminuten,
                    b.Tarief,
                    m.Naam AS MedewerkerNaam,
                    m.Functie AS MedewerkerFunctie
                FROM factuur AS f

                INNER JOIN patient AS p
                    ON f.PatientId = p.Id

                INNER JOIN afspraak AS a
                    ON f.AfspraakId = a.Id
                    AND a.PatientId = p.Id

                INNER JOIN behandeling AS b
                    ON a.BehandelingId = b.Id
                    AND b.PatientId = p.Id

                INNER JOIN medewerker AS m
                    ON a.MedewerkerId = m.Id

                WHERE f.Id = p_Id
                    AND f.Isactief = 1;
            END$$

DROP PROCEDURE IF EXISTS `sp_FactuurOverzicht`$$
CREATE PROCEDURE `sp_FactuurOverzicht` ()   BEGIN
                SELECT
                    f.Id,
                    f.Factuurnummer,
                    CONCAT(p.Voornaam, ' ', p.Achternaam) AS PatientNaam,
                    f.AfspraakId,
                    f.Factuurdatum,
                    f.Vervaldatum,
                    f.totaalbedrag

                FROM factuur AS f

                INNER JOIN patient AS p
                    ON f.PatientId = p.Id

                WHERE f.Isactief = 1

                ORDER BY f.Factuurdatum DESC;
            END$$

DROP PROCEDURE IF EXISTS `sp_MedewerkerOverzicht`$$
CREATE PROCEDURE `sp_MedewerkerOverzicht` ()   BEGIN
                SELECT
                    m.Id AS MedewerkerId,
                    m.Naam,
                    m.Functie,
                    m.Email,
                    m.PraktijkmanagmentId,
                    p.Beschikbaarheid,
                    m.Isactief,
                    m.Opmerkingen,
                    m.Datumaangemaakt,
                    m.Datumgewijzigd
                FROM medewerker m
                LEFT JOIN praktijkmanagment p
                    ON m.PraktijkmanagmentId = p.Id
                ORDER BY m.Naam ASC;
            END$$

DELIMITER ;

SET SESSION FOREIGN_KEY_CHECKS = @OLD_FOREIGN_KEY_CHECKS;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
