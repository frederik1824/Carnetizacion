-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost:3306
-- Tiempo de generación: 19-12-2025 a las 21:04:21
-- Versión del servidor: 5.7.33
-- Versión de PHP: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `carnetizacion`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `attachments`
--

CREATE TABLE `attachments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `attachable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `attachable_id` bigint(20) UNSIGNED NOT NULL,
  `file_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `uploaded_by` bigint(20) UNSIGNED NOT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `carnets`
--

CREATE TABLE `carnets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tracking_code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `recipient_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `recipient_cedula` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `recipient_phone` text COLLATE utf8mb4_unicode_ci,
  `address_full` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `sector` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `carnet_count` int(11) NOT NULL DEFAULT '1',
  `paid` tinyint(1) NOT NULL DEFAULT '0',
  `paid_at` timestamp NULL DEFAULT NULL,
  `paid_notes` text COLLATE utf8mb4_unicode_ci,
  `payment_id` bigint(20) UNSIGNED DEFAULT NULL,
  `routing_sheet_id` bigint(20) UNSIGNED DEFAULT NULL,
  `payment_requested_at` timestamp NULL DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `delivery_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `delivery_cost` decimal(8,2) NOT NULL DEFAULT '0.00',
  `messenger_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `delivered_at` timestamp NULL DEFAULT NULL,
  `recibido_por` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `motivo_no_entrega` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `motivo_detalle` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `carnets`
--

INSERT INTO `carnets` (`id`, `tracking_code`, `recipient_name`, `recipient_cedula`, `recipient_phone`, `address_full`, `sector`, `city`, `carnet_count`, `paid`, `paid_at`, `paid_notes`, `payment_id`, `routing_sheet_id`, `payment_requested_at`, `notes`, `status`, `delivery_type`, `delivery_cost`, `messenger_id`, `created_by`, `delivered_at`, `recibido_por`, `motivo_no_entrega`, `motivo_detalle`, `created_at`, `updated_at`) VALUES
(1, '0001', 'Mrs. Roslyn Robel IV', '074-8560519-5', '(540) 241-2880', '55034 Bernadette Vista\nNew Sheldon, CT 89632', 'fort', 'Blazemouth', 1, 1, '2025-12-19 17:23:05', NULL, 1, NULL, '2025-12-19 16:38:10', NULL, 'ENTREGADO', 'Documentada', '225.00', 1, 1, '2025-12-11 17:07:24', 'Francisco', NULL, NULL, '2025-12-18 23:29:15', '2025-12-20 00:30:17'),
(2, '0002', 'Lucy Hansen', '284-6116023-2', '(332) 742-8765', '458 Larkin Dale Suite 641\nJuvenalburgh, RI 64888', 'land', 'Pfannerstillside', 1, 0, NULL, NULL, NULL, NULL, NULL, NULL, 'ENTREGADO', 'Acuse', '150.00', 3, 1, '2025-12-14 17:07:24', NULL, NULL, NULL, '2025-12-18 23:29:15', '2025-12-20 00:30:17'),
(3, '0003', 'Kamille Blanda', '956-1562938-0', '(205) 389-9267', '8404 Blanda Extensions Suite 060\nLake Spencerfurt, VA 29319', 'borough', 'Port Eldridge', 1, 1, '2025-12-19 19:03:24', NULL, 4, NULL, '2025-12-19 16:40:04', NULL, 'ENTREGADO', 'Acuse', '150.00', 1, 1, '2025-12-13 17:07:24', 'Francisco', NULL, NULL, '2025-12-18 23:29:15', '2025-12-20 00:30:17'),
(4, '0004', 'Isom Pollich', '484-1836404-7', '+1-518-891-1398', '7700 Rutherford Valleys\nPiperberg, MO 43272-2242', 'shire', 'Carolinaside', 1, 0, NULL, NULL, NULL, NULL, NULL, NULL, 'ENTREGADO', 'Acuse', '150.00', 3, 1, '2025-12-11 17:07:24', NULL, NULL, NULL, '2025-12-18 23:29:15', '2025-12-20 00:30:17'),
(5, '0005', 'Ms. Delpha Lebsack PhD', '539-0221714-0', '540.336.6902', '9316 Brakus Squares\nLake Kadefurt, IN 61682', 'side', 'Ullrichport', 1, 1, '2025-12-19 17:15:10', NULL, NULL, NULL, NULL, NULL, 'ENTREGADO', 'Acuse', '150.00', 2, 1, '2025-12-18 17:07:24', NULL, NULL, NULL, '2025-12-18 23:29:15', '2025-12-20 00:30:17'),
(6, '0006', 'Miss Kirstin Breitenberg I', '209-8851719-8', '281.877.3667', '318 Alia Views Suite 888\nSouth Pablomouth, ID 85071', 'furt', 'Alvahborough', 1, 1, '2025-12-19 17:51:39', NULL, 2, NULL, NULL, NULL, 'ENTREGADO', 'Acuse', '150.00', 1, 1, '2025-12-15 17:07:24', NULL, NULL, NULL, '2025-12-18 23:29:15', '2025-12-20 00:30:17'),
(7, '0007', 'Ms. Fannie Altenwerth III', '440-9528923-1', '+1-341-762-2726', '3020 Cronin Wall Suite 916\nShieldsside, KS 53644-2823', 'furt', 'Brigitteport', 1, 1, '2025-12-19 17:51:39', NULL, 2, NULL, NULL, NULL, 'ENTREGADO', 'Documentada', '225.00', 1, 1, '2025-12-16 17:07:24', NULL, NULL, NULL, '2025-12-18 23:29:15', '2025-12-20 00:30:17'),
(8, '0008', 'Dr. Federico Hahn', '388-8890404-3', '445.936.1919', '627 Considine Trail\nSouth Lonland, VT 75802-4691', 'fort', 'Kuvalisport', 1, 1, '2025-12-20 00:01:37', NULL, 5, NULL, NULL, NULL, 'ENTREGADO', 'Documentada', '225.00', 1, 1, '2025-12-09 17:07:24', NULL, NULL, NULL, '2025-12-18 23:29:15', '2025-12-20 00:30:17'),
(9, '0009', 'Aryanna Nicolas', '330-9404178-0', '240-425-3489', '359 Swaniawski Garden Suite 404\nSouth Immanuel, ID 86288', 'mouth', 'Dachview', 1, 0, NULL, NULL, NULL, NULL, NULL, NULL, 'ENTREGADO', 'Acuse', '150.00', 3, 1, '2025-12-15 17:07:24', NULL, NULL, NULL, '2025-12-18 23:29:15', '2025-12-20 00:30:17'),
(10, '0010', 'Moriah Kris Jr.', '471-5805120-3', '281-565-2030', '6774 Mosciski Viaduct Apt. 804\nHoweberg, DE 92780', 'mouth', 'Liamfort', 1, 0, NULL, NULL, NULL, NULL, NULL, NULL, 'ENTREGADO', 'Documentada', '225.00', 3, 1, '2025-12-11 17:07:24', NULL, NULL, NULL, '2025-12-18 23:29:15', '2025-12-20 00:30:17'),
(11, '0011', 'Mariah Jacobs', '827-2534238-4', '+1.443.400.0472', '818 Willie Neck\nO\'Connellshire, KY 19031-7937', 'haven', 'Port Braxton', 1, 1, '2025-12-19 19:03:24', NULL, 4, NULL, NULL, NULL, 'ENTREGADO', 'Documentada', '225.00', 1, 1, '2025-12-15 17:07:24', NULL, NULL, NULL, '2025-12-18 23:29:15', '2025-12-20 00:30:17'),
(12, '0012', 'Dr. Tania Hayes IV', '868-5130655-5', '325.212.8114', '7237 Litzy Heights Suite 306\nNorth Cadenmouth, DE 80120', 'burgh', 'Port Mia', 1, 0, NULL, NULL, NULL, NULL, NULL, NULL, 'ENTREGADO', 'Acuse', '150.00', 3, 1, '2025-12-11 17:07:24', NULL, NULL, NULL, '2025-12-18 23:29:15', '2025-12-20 00:30:17'),
(13, '0013', 'Flavie Daniel', '550-9950121-0', '606-653-0578', '41795 Cole Keys\nMurphyside, SC 06746-5632', 'shire', 'West Jeremieborough', 1, 1, '2025-12-19 17:15:10', NULL, NULL, NULL, NULL, NULL, 'ENTREGADO', 'Acuse', '150.00', 2, 1, '2025-12-12 17:07:24', NULL, NULL, NULL, '2025-12-18 23:29:15', '2025-12-20 00:30:17'),
(14, '0014', 'Vinnie O\'Kon', '333-5653683-3', '+1.515.656.9707', '92664 Kirlin Mall Suite 026\nNorth Gustbury, TX 83381-5219', 'town', 'Abernathyberg', 1, 0, NULL, NULL, NULL, NULL, NULL, NULL, 'ENTREGADO', 'Documentada', '225.00', 3, 1, '2025-12-12 17:07:24', NULL, NULL, NULL, '2025-12-18 23:29:15', '2025-12-20 00:30:17'),
(15, '0015', 'Justyn Labadie', '501-8519415-9', '+1-850-799-1631', '18003 Hahn Cliff Suite 194\nKulastown, CT 79476', 'mouth', 'Rogahnberg', 1, 1, '2025-12-19 17:51:39', NULL, 2, NULL, NULL, NULL, 'ENTREGADO', 'Documentada', '225.00', 1, 1, '2025-12-19 17:07:24', NULL, NULL, NULL, '2025-12-18 23:29:15', '2025-12-20 00:30:17'),
(16, '0016', 'Miss Nella King', '493-0877247-7', '+1-727-705-9610', '8499 Sipes Trail Apt. 329\nNew Maxiemouth, OR 12387', 'land', 'Lake Salvatoreburgh', 1, 0, NULL, NULL, NULL, NULL, NULL, NULL, 'ENTREGADO', 'Documentada', '225.00', 3, 1, '2025-12-17 17:07:24', NULL, NULL, NULL, '2025-12-18 23:29:15', '2025-12-20 00:30:17'),
(17, '0017', 'Mrs. Rebecca Pacocha', '890-7809979-8', '620-380-5483', '966 Kautzer Ranch Suite 318\nGottliebmouth, LA 16635', 'bury', 'Richardbury', 1, 1, '2025-12-20 00:01:37', NULL, 5, NULL, NULL, NULL, 'ENTREGADO', 'Acuse', '150.00', 1, 1, '2025-12-10 17:07:24', NULL, NULL, NULL, '2025-12-18 23:29:15', '2025-12-20 00:30:17'),
(18, '0018', 'Jazmin Cassin', '179-7798473-7', '201-496-1571', '904 Trey Fort Suite 496\nSouth Raulland, MO 17299', 'burgh', 'Beatricetown', 1, 1, '2025-12-19 17:15:10', NULL, NULL, NULL, NULL, NULL, 'ENTREGADO', 'Documentada', '225.00', 2, 1, '2025-12-14 17:07:24', NULL, NULL, NULL, '2025-12-18 23:29:15', '2025-12-20 00:30:17'),
(19, '0019', 'Keven Kshlerin', '200-9165417-2', '+1 (630) 509-1137', '259 Swaniawski View Apt. 129\nLucianoborough, SC 46491-9663', 'berg', 'Lake Theodoratown', 1, 1, '2025-12-19 17:51:39', NULL, 2, NULL, NULL, NULL, 'ENTREGADO', 'Acuse', '150.00', 1, 1, '2025-12-17 17:07:24', NULL, NULL, NULL, '2025-12-18 23:29:15', '2025-12-20 00:30:17'),
(20, '0020', 'Carson Brown', '670-2726327-8', '224-410-4015', '697 Wilfred Estate Suite 253\nPort Bradytown, LA 97804-7464', 'fort', 'South Jamaalside', 1, 1, '2025-12-19 17:51:39', NULL, 2, NULL, NULL, NULL, 'ENTREGADO', 'Documentada', '225.00', 1, 1, '2025-12-18 17:07:24', NULL, NULL, NULL, '2025-12-18 23:29:15', '2025-12-20 00:30:17'),
(21, '0021', 'Mr. Andre Mohr DDS', '273-5674877-7', '+1.325.341.9453', '55843 Nolan Roads Apt. 057\nLake Jerrodbury, PA 20061', 'shire', 'Spinkaview', 1, 1, '2025-12-19 17:15:10', NULL, NULL, NULL, NULL, NULL, 'ENTREGADO', 'Documentada', '225.00', 2, 1, '2025-12-17 17:07:24', NULL, NULL, NULL, '2025-12-18 23:29:15', '2025-12-20 00:30:17'),
(22, '0022', 'Dr. Rasheed Morissette III', '427-2348502-2', '+1 (210) 732-0842', '6239 Mosciski Center\nNorth Hildegardberg, KY 32702-4449', 'stad', 'Lake Dean', 1, 0, NULL, NULL, NULL, NULL, NULL, NULL, 'En Proceso', 'Documentada', '225.00', 3, 1, '2025-12-17 17:07:24', NULL, NULL, NULL, '2025-12-18 23:29:15', '2025-12-20 00:30:17'),
(23, '0023', 'Dr. Daisha Will PhD', '281-6054155-7', '1-559-276-2907', '611 Mireille Square\nDeangeloberg, DC 36155-6267', 'town', 'North Angela', 1, 0, NULL, NULL, NULL, NULL, NULL, NULL, 'En Proceso', 'Acuse', '150.00', 3, 1, '2025-12-10 17:07:24', NULL, NULL, NULL, '2025-12-18 23:29:15', '2025-12-20 00:30:17'),
(24, '0024', 'Miss Vivien Connelly PhD', '083-3048932-2', '+1-231-654-2914', '10225 Laila Mill Apt. 956\nKaylahside, IL 56830', 'chester', 'Ritchieborough', 1, 0, NULL, NULL, NULL, NULL, NULL, NULL, 'En Proceso', 'Documentada', '225.00', 3, 1, '2025-12-14 17:07:24', NULL, NULL, NULL, '2025-12-18 23:29:15', '2025-12-20 00:30:17'),
(25, '0025', 'Gerda Abernathy', '862-0224713-9', '808.270.5696', '135 Ismael Highway Apt. 307\nRunolfssonberg, ME 93625', 'haven', 'Mikaylastad', 1, 0, NULL, NULL, NULL, NULL, NULL, NULL, 'En Proceso', 'Documentada', '225.00', 3, 1, '2025-12-12 17:07:24', NULL, NULL, NULL, '2025-12-18 23:29:15', '2025-12-20 00:30:17'),
(26, '0026', 'Miss Pearl O\'Kon II', '027-2725118-9', '(435) 206-3522', '63522 Sam Isle\nWest Bertamouth, ND 28475-9407', 'town', 'North Nickolas', 1, 1, '2025-12-19 17:15:10', NULL, NULL, NULL, NULL, NULL, 'ENTREGADO', 'Acuse', '150.00', 2, 1, '2025-12-15 17:07:24', NULL, NULL, NULL, '2025-12-18 23:29:15', '2025-12-20 00:30:17'),
(27, '0027', 'Grady Jacobi', '496-8486424-0', '1-979-586-0743', '533 Goodwin Crest\nDanielville, NC 30989', 'haven', 'New Adolphus', 1, 1, '2025-12-20 00:01:37', NULL, 5, NULL, NULL, NULL, 'ENTREGADO', 'Documentada', '225.00', 1, 1, '2025-12-12 17:07:24', NULL, NULL, NULL, '2025-12-18 23:29:15', '2025-12-20 00:30:17'),
(28, '0028', 'Effie Schultz', '861-9792885-1', '253-913-3016', '34201 Leora Lights Apt. 334\nBoristown, CT 73094', 'town', 'Andreannefurt', 1, 1, '2025-12-19 17:51:39', NULL, 2, NULL, NULL, NULL, 'ENTREGADO', 'Documentada', '225.00', 1, 1, '2025-12-17 17:07:24', NULL, NULL, NULL, '2025-12-18 23:29:15', '2025-12-20 00:30:17'),
(29, '0029', 'Joel Klocko', '315-5397689-4', '435.460.3501', '16388 Lueilwitz Island Suite 693\nSouth Jakayla, MT 33315-0904', 'borough', 'Jalonland', 1, 1, '2025-12-19 17:51:39', NULL, 2, NULL, NULL, NULL, 'ENTREGADO', 'Documentada', '225.00', 1, 1, '2025-12-16 17:07:24', NULL, NULL, NULL, '2025-12-18 23:29:15', '2025-12-20 00:30:18'),
(30, '0030', 'Hailey King', '819-5121118-5', '470.558.9280', '9906 Koelpin Squares Suite 219\nEarlineburgh, AL 43437', 'ton', 'North Royal', 1, 1, '2025-12-20 00:01:37', NULL, 5, NULL, NULL, NULL, 'ENTREGADO', 'Documentada', '225.00', 1, 1, '2025-12-11 17:07:24', NULL, NULL, NULL, '2025-12-18 23:29:15', '2025-12-20 00:30:18'),
(31, '0031', 'Maxie Okuneva', '506-0027721-1', '574-883-8359', '75123 Jacobson Pike\nWest Thaliamouth, TN 62571-1382', 'town', 'East Modestaland', 1, 0, NULL, NULL, NULL, NULL, NULL, NULL, 'ENTREGADO', 'Documentada', '225.00', 3, 1, '2025-12-16 17:07:24', NULL, NULL, NULL, '2025-12-18 23:29:15', '2025-12-20 00:30:18'),
(32, '0032', 'Riley Schumm IV', '975-1465959-1', '+1.347.218.4080', '881 Powlowski Isle Apt. 840\nTillmanland, FL 50415-2491', 'ton', 'West Albertha', 1, 0, NULL, NULL, NULL, NULL, NULL, NULL, 'ENTREGADO', 'Documentada', '225.00', 3, 1, '2025-12-16 17:07:24', NULL, NULL, NULL, '2025-12-18 23:29:15', '2025-12-20 00:30:18'),
(33, '0033', 'Dejuan Dibbert', '226-7139753-8', '351.862.3830', '90035 Kozey Corners\nHegmannland, NC 37496', 'view', 'Lake Eloychester', 1, 1, '2025-12-19 17:15:10', NULL, NULL, NULL, NULL, NULL, 'ENTREGADO', 'Acuse', '150.00', 2, 1, '2025-12-12 17:07:24', NULL, NULL, NULL, '2025-12-18 23:29:15', '2025-12-20 00:30:18'),
(34, '0034', 'Deion Leuschke', '764-1584808-5', '+1-531-881-8857', '2718 Nienow Field Apt. 682\nShanellemouth, ND 98734', 'town', 'North Macport', 1, 0, NULL, NULL, NULL, NULL, NULL, NULL, 'ENTREGADO', 'Acuse', '150.00', 3, 1, '2025-12-14 17:07:24', NULL, NULL, NULL, '2025-12-18 23:29:15', '2025-12-20 00:30:18'),
(35, '0035', 'Jaleel Boyer', '219-7960713-9', '216-990-8256', '668 Dickens Green Apt. 463\nJewellstad, NE 81127', 'chester', 'Zemlakmouth', 1, 0, NULL, NULL, NULL, NULL, NULL, NULL, 'ENTREGADO', 'Documentada', '225.00', 3, 1, '2025-12-14 17:07:24', NULL, NULL, NULL, '2025-12-18 23:29:15', '2025-12-20 00:30:18'),
(36, '0036', 'Krystal Jacobs', '459-1073982-1', '+1.901.762.0673', '506 Kshlerin Plaza\nRiceborough, NV 97492-4431', 'haven', 'North Rubie', 1, 1, '2025-12-19 17:15:10', NULL, NULL, NULL, NULL, NULL, 'ENTREGADO', 'Acuse', '150.00', 2, 1, '2025-12-16 17:07:24', NULL, NULL, NULL, '2025-12-18 23:29:15', '2025-12-20 00:30:18'),
(37, '0037', 'Arnulfo Hermann', '271-2945632-2', '+1.916.851.7230', '4120 Farrell Bypass Suite 775\nNorth Santino, TN 09419', 'land', 'Edmouth', 1, 1, '2025-12-19 17:15:10', NULL, NULL, NULL, NULL, NULL, 'ENTREGADO', 'Documentada', '225.00', 2, 1, '2025-12-17 17:07:24', NULL, NULL, NULL, '2025-12-18 23:29:15', '2025-12-20 00:30:18'),
(38, '0038', 'Adalberto Wiza', '146-1947579-5', '1-838-925-3812', '7824 Bradtke Plaza Apt. 590\nJohnsonport, MD 05058-4337', 'side', 'New Josiahmouth', 1, 1, '2025-12-19 17:51:39', NULL, 2, NULL, NULL, NULL, 'ENTREGADO', 'Documentada', '225.00', 1, 1, '2025-12-16 17:07:24', NULL, NULL, NULL, '2025-12-18 23:29:15', '2025-12-20 00:30:18'),
(39, '0039', 'Dr. Kathryn Morar IV', '744-1613795-2', '810-729-6300', '9349 Dawn Canyon\nWest Marquise, CO 06674', 'port', 'New Rafael', 1, 1, '2025-12-20 00:01:37', NULL, 5, NULL, NULL, NULL, 'ENTREGADO', 'Acuse', '150.00', 1, 1, '2025-12-13 17:07:24', NULL, NULL, NULL, '2025-12-18 23:29:15', '2025-12-20 00:30:18'),
(40, '0040', 'Lucinda Weimann Sr.', '964-8365259-8', '+1-220-353-0884', '482 Feeney Trafficway\nRaynorborough, IA 40229-2362', 'port', 'Herzogshire', 1, 0, NULL, NULL, NULL, NULL, NULL, NULL, 'ENTREGADO', 'Acuse', '150.00', 3, 1, '2025-12-17 17:07:24', NULL, NULL, NULL, '2025-12-18 23:29:15', '2025-12-20 00:30:18'),
(41, '0041', 'Enrique Rutherford', '098-8566764-4', '+1-940-431-4972', '586 Russel Islands\nGeovanniville, WA 91179-1631', 'bury', 'New Gavin', 1, 1, '2025-12-19 17:15:10', NULL, NULL, NULL, NULL, NULL, 'ENTREGADO', 'Documentada', '225.00', 2, 1, '2025-12-13 17:07:24', NULL, NULL, NULL, '2025-12-18 23:29:15', '2025-12-20 00:30:18'),
(42, '0042', 'Dr. Andy Schiller', '155-6735888-2', '+14249169060', '9911 Wisoky Via Suite 368\nEast Peggieside, AZ 04663', 'side', 'Friesenchester', 1, 1, '2025-12-19 17:51:39', NULL, 2, NULL, NULL, NULL, 'ENTREGADO', 'Documentada', '225.00', 1, 1, '2025-12-16 17:07:24', NULL, NULL, NULL, '2025-12-18 23:29:15', '2025-12-20 00:30:18'),
(43, '0043', 'Dr. Ewald Wehner', '324-9838440-3', '838-840-2973', '6211 Teagan Ports Apt. 980\nEast Dusty, OH 84111', 'chester', 'North Garthton', 1, 0, NULL, NULL, NULL, NULL, NULL, NULL, 'ENTREGADO', 'Documentada', '225.00', 3, 1, '2025-12-15 17:07:24', NULL, NULL, NULL, '2025-12-18 23:29:15', '2025-12-20 00:30:18'),
(44, '0044', 'Hipolito Blanda', '114-7892504-7', '+16233056542', '36455 Catalina Station\nEast Lonzoton, ME 80277', 'berg', 'South Kayceechester', 1, 1, '2025-12-19 17:51:39', NULL, 2, NULL, NULL, NULL, 'ENTREGADO', 'Acuse', '150.00', 1, 1, '2025-12-16 17:07:24', NULL, NULL, NULL, '2025-12-18 23:29:15', '2025-12-20 00:30:18'),
(45, '0045', 'Lessie DuBuque', '294-7596440-0', '+17257795590', '48123 Cathrine Viaduct Suite 770\nLamarburgh, CT 57091', 'mouth', 'Lindgrenburgh', 1, 0, NULL, NULL, NULL, NULL, NULL, NULL, 'ENTREGADO', 'Acuse', '150.00', 3, 1, '2025-12-12 17:07:24', NULL, NULL, NULL, '2025-12-18 23:29:15', '2025-12-20 00:30:18'),
(46, '0046', 'Cassie Rodriguez', '780-9208904-5', '+1-419-408-4501', '52526 Nicholaus Valley\nSouth Tatyanaburgh, KS 64486', 'stad', 'Lake Madelynnstad', 1, 1, '2025-12-19 17:15:10', NULL, NULL, NULL, NULL, NULL, 'ENTREGADO', 'Documentada', '225.00', 2, 1, '2025-12-12 17:07:24', NULL, NULL, NULL, '2025-12-18 23:29:15', '2025-12-20 00:30:18'),
(47, '0047', 'Sean Heathcote', '732-9090103-3', '253-322-1441', '68080 Lorenza Spurs Apt. 477\nPort Ebba, PA 67080', 'port', 'Richiestad', 1, 1, '2025-12-20 00:01:37', NULL, 5, NULL, NULL, NULL, 'ENTREGADO', 'Acuse', '150.00', 1, 1, '2025-12-11 17:07:24', NULL, NULL, NULL, '2025-12-18 23:29:15', '2025-12-20 00:30:18'),
(48, '0048', 'Lowell Hauck MD', '628-4664942-2', '+12238693924', '136 Brown Crossing\nMaxinebury, AR 15721-1387', 'land', 'Leuschkeburgh', 1, 1, '2025-12-19 17:15:10', NULL, NULL, NULL, NULL, NULL, 'ENTREGADO', 'Documentada', '225.00', 2, 1, '2025-12-14 17:07:24', NULL, NULL, NULL, '2025-12-18 23:29:15', '2025-12-20 00:30:18'),
(49, '0049', 'Deven Kreiger', '190-0404896-2', '629-904-0597', '6302 Mann Pines Suite 992\nNorth Alfort, NY 70619', 'fort', 'New Jacinto', 1, 1, '2025-12-19 17:15:10', NULL, NULL, NULL, NULL, NULL, 'ENTREGADO', 'Documentada', '225.00', 2, 1, '2025-12-16 17:07:24', NULL, NULL, NULL, '2025-12-18 23:29:15', '2025-12-20 00:30:18'),
(50, '0050', 'Dr. Marcus Rosenbaum MD', '105-5779565-3', '856-293-2707', '9947 Quitzon Walk\nNew Audie, ID 72241', 'burgh', 'Braunmouth', 1, 1, '2025-12-19 17:51:39', NULL, 2, NULL, NULL, NULL, 'ENTREGADO', 'Acuse', '150.00', 1, 1, '2025-12-18 17:07:24', NULL, NULL, NULL, '2025-12-18 23:29:15', '2025-12-20 00:30:18'),
(51, '0051', 'ALBERT FERRER  RIVAS', '402-53212456-2', '8099212452', '\"AV. ABRAHAM LINCOLN 1015, SANTO DOMINGO D/N\r\n\r\nTEL:809-566-1045.\"', NULL, NULL, 1, 1, '2025-12-19 17:15:10', NULL, NULL, NULL, '2025-12-19 16:53:45', NULL, 'ENTREGADO', 'Documentada', '225.00', 2, 2, '2025-12-11 17:07:24', 'Francisco', NULL, NULL, '2025-12-19 01:00:44', '2025-12-20 00:30:18'),
(52, '0052', 'Juan Perez', '402-5265152-2', '80954542121', '\"\r\nMIGUELINA PINALES RAMIREZ\r\nEMPRESA> 	MADEINSA\r\nCALLE TRINITARIA NO.09\r\nSECTOR GALA, DISTRITO NACIONAL \r\nREF. PROXIMO AL PROBOCON 4TO DE LA NU;EZ\r\n+1 (809) 909-0248 \"', NULL, NULL, 1, 0, NULL, NULL, NULL, NULL, '2025-12-19 16:40:41', NULL, 'ENTREGADO', 'Documentada', '225.00', 3, 2, '2025-12-13 17:07:24', 'Francisco', NULL, NULL, '2025-12-19 01:02:23', '2025-12-20 00:30:18'),
(53, '0053', 'ALBERT FERRER  RIVAS', '402-5265152-2', '80954542124', '\"\r\nMIGUELINA PINALES RAMIREZ\r\nEMPRESA> 	MADEINSA\r\nCALLE TRINITARIA NO.09\r\nSECTOR GALA, DISTRITO NACIONAL \r\nREF. PROXIMO AL PROBOCON 4TO DE LA NU;EZ\r\n+1 (809) 909-0248 \"', NULL, NULL, 1, 1, '2025-12-19 17:15:10', NULL, NULL, NULL, '2025-12-19 01:09:27', NULL, 'ENTREGADO', 'Documentada', '225.00', 2, 2, '2025-12-17 17:07:24', 'Francisco', NULL, NULL, '2025-12-19 01:08:32', '2025-12-20 00:30:18'),
(54, '0054', 'Frederik Lopez', '079-0017590-7', '829-365-5412', 'Direccion de prueba', NULL, NULL, 1, 0, NULL, NULL, NULL, 4, NULL, NULL, 'EN RUTA', NULL, '0.00', 2, 1, NULL, NULL, NULL, NULL, '2025-12-19 17:09:55', '2025-12-19 18:34:48'),
(55, '0055', 'Patricia Geronimo', '402-2454247-5', '829-345-5284', 'Saludos', NULL, NULL, 1, 1, '2025-12-20 00:01:37', NULL, 5, 1, NULL, NULL, 'ENTREGADO', 'Acuse', '150.00', 1, 1, '2025-12-19 19:26:00', 'Francisco Morillo', NULL, NULL, '2025-12-19 17:10:55', '2025-12-20 00:01:37'),
(56, '0056', 'ANGEL MANUEL HERRERA', '4854875417', '829-365-5412', 'DIRECCION DE PRUEBA', NULL, NULL, 1, 1, '2025-12-19 18:00:04', NULL, 3, NULL, NULL, NULL, 'ENTREGADO', 'Documentada', '225.00', 2, 1, '2025-12-19 17:57:00', 'Francisco', NULL, NULL, '2025-12-19 17:56:39', '2025-12-19 18:00:04'),
(57, '0057', 'pRUEBA', '6048654651', '829-345-5284', 'KASFJONF', NULL, NULL, 1, 1, '2025-12-19 18:00:04', NULL, 3, NULL, NULL, NULL, 'ENTREGADO', 'Acuse', '150.00', 2, 1, '2025-12-19 17:59:00', 'Francisco', NULL, NULL, '2025-12-19 17:58:35', '2025-12-19 18:00:04'),
(58, '0058', 'Pruba 2', 'Pruba 2', 'Pruba 2', 'Pruba 2', NULL, NULL, 1, 1, '2025-12-20 00:01:37', NULL, 5, 1, NULL, NULL, 'ENTREGADO', 'Acuse', '150.00', 1, 1, '2025-12-19 19:32:00', 'Francisco Morillo', NULL, NULL, '2025-12-19 18:06:28', '2025-12-20 00:01:37'),
(59, '0059', 'AUDI MANUEL CHACON y MOISES RUIZ MARTE', '402-2345674-8', '829-365-4812', '\"INSTITUTO DOMINICANO DE EVALUACION E INVESTIGACION DE LA CALIDAD \r\nAV. FRANCIA NO. 141 GAZCUE, SANTO DOMINGO . D.N\r\nCEL.829) 718-2269\"', NULL, NULL, 2, 0, NULL, NULL, NULL, 3, NULL, NULL, 'EN RUTA', NULL, '0.00', 1, 1, NULL, NULL, NULL, NULL, '2025-12-19 18:23:37', '2025-12-19 18:28:45'),
(60, '0060', 'JAYCOB ALBERTO CALDERON', '402-52658421-5', '829-548-2318', '\"EMPRESA; SERVIFUMI\r\nAV 27 DE FEBRERO 260, SANTO DOMINGO D/N\r\nCEL;  (809) 534-7990\"', NULL, NULL, 1, 0, NULL, NULL, NULL, 3, NULL, NULL, 'EN RUTA', NULL, '0.00', 1, 1, NULL, NULL, NULL, NULL, '2025-12-19 18:23:47', '2025-12-19 18:28:45'),
(61, '0061', 'GABRIEL SIMON PORTES DE CASTRO', '402-2454247-5', '829-345-5284', '\"Santo Domingo: Calle Trinitaria No. 6, San Carlos.\r\nTeléfono, 809-247-3330, ext. 259\"', NULL, NULL, 2, 1, '2025-12-20 00:01:37', NULL, 5, NULL, NULL, NULL, 'ENTREGADO', 'Documentada', '225.00', 1, 1, '2025-12-19 18:57:00', 'Francisco', NULL, NULL, '2025-12-19 18:44:46', '2025-12-20 00:01:37'),
(62, '0062', 'ELIANNY ESTHER SOSA MARTE', '079-0017590-7', '829-365-5412', '\"TRABAJA EN: KTECH SOLUTIONS\r\nC/ LUIS AMIAMA TIO NO. 80, PLAZA SPRING CENTER, 2DO PISO\r\nDISTRITO NACIONAL, SECTOR: ARROLLO HONDO, CAMINO CHIQUITO\r\nTEL: 809-756-1032\r\nREF: AL LADO DEL ASCENSOR\"', NULL, NULL, 1, 1, '2025-12-20 00:01:37', NULL, 5, 5, NULL, NULL, 'ENTREGADO', 'Documentada', '225.00', 1, 1, '2025-12-19 19:23:00', 'Francisco Morillo', NULL, NULL, '2025-12-19 19:22:44', '2025-12-20 00:01:37'),
(63, '0063', 'ALAM HERRERA AGRAMONTE', '402-2454247-5', '829-345-5284', '\"TRABAJA EN: NAVY CREW SRL\r\nC/ ANGOSTURA, RESD. MADRIGAL\r\nDISTRITO NACIONAL, SECTOR: LA PUYA DE AHORRO HONDO\r\nTEL: 849-472-3614\r\nREF: PROXM. A CASA MADRIGAL\r\n\"', NULL, NULL, 1, 1, '2025-12-20 00:01:37', NULL, 5, 5, '2025-12-19 19:57:22', NULL, 'ENTREGADO', 'Acuse', '150.00', 1, 1, '2025-12-19 19:24:00', 'Francisco Morillo', NULL, NULL, '2025-12-19 19:23:04', '2025-12-20 00:01:37'),
(64, '0064', 'GABRIEL SIMON PORTES DE CASTRO', '402-2454247-5', '829-365-5412', 'Santo Domingo: Calle Trinitaria No. 6, San Carlos.\r\nTeléfono, 809-247-3330, ext. 259', NULL, NULL, 1, 0, NULL, NULL, NULL, NULL, NULL, NULL, 'DEVUELTO', NULL, '0.00', 2, 1, NULL, NULL, 'Rechazado', 'El afiliado no lo quizo recibir', '2025-12-19 23:39:20', '2025-12-20 00:38:52'),
(65, 'TEST001', 'Original', '999-9999999-9', NULL, 'Test Address', NULL, NULL, 1, 0, NULL, NULL, NULL, NULL, NULL, NULL, 'PENDING', NULL, '0.00', 1, 1, NULL, NULL, NULL, NULL, '2025-12-20 00:59:52', '2025-12-20 00:59:52');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `carnet_histories`
--

CREATE TABLE `carnet_histories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `carnet_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `carnet_histories`
--

INSERT INTO `carnet_histories` (`id`, `carnet_id`, `user_id`, `status`, `description`, `created_at`, `updated_at`) VALUES
(1, 3, 1, 'ENTREGADO', 'Estado actualizado manualmente.', '2025-12-19 16:39:54', '2025-12-19 16:39:54'),
(2, 3, 1, 'ENTREGADO', 'Pago solicitado al cliente.', '2025-12-19 16:40:04', '2025-12-19 16:40:04'),
(3, 52, 1, 'ENTREGADO', 'Estado actualizado manualmente.', '2025-12-19 16:40:28', '2025-12-19 16:40:28'),
(4, 52, 1, 'ENTREGADO', 'Pago solicitado al cliente.', '2025-12-19 16:40:41', '2025-12-19 16:40:41'),
(5, 51, 1, 'ENTREGADO', 'Estado actualizado manualmente.', '2025-12-19 16:53:38', '2025-12-19 16:53:38'),
(6, 51, 1, 'ENTREGADO', 'Pago solicitado al cliente.', '2025-12-19 16:53:45', '2025-12-19 16:53:45'),
(7, 53, 1, 'ENTREGADO', 'Estado actualizado manualmente.', '2025-12-19 16:59:25', '2025-12-19 16:59:25'),
(8, 53, 1, 'ENTREGADO', 'Estado actualizado manualmente.', '2025-12-19 16:59:46', '2025-12-19 16:59:46'),
(9, 56, 1, 'ENTREGADO', 'Estado actualizado manualmente.', '2025-12-19 17:57:57', '2025-12-19 17:57:57'),
(10, 57, 1, 'ENTREGADO', 'Estado actualizado manualmente.', '2025-12-19 17:59:18', '2025-12-19 17:59:18'),
(11, 60, 1, 'EN PROCESO', 'Estado actualizado manualmente.', '2025-12-19 18:28:24', '2025-12-19 18:28:24'),
(12, 59, 1, 'EN PROCESO', 'Estado actualizado manualmente.', '2025-12-19 18:28:36', '2025-12-19 18:28:36'),
(13, 61, 1, 'ENTREGADO', 'Estado actualizado manualmente.', '2025-12-19 18:57:21', '2025-12-19 18:57:21'),
(14, 62, 1, 'ENTREGADO', 'Estado actualizado manualmente.', '2025-12-19 19:24:12', '2025-12-19 19:24:12'),
(15, 63, 1, 'ENTREGADO', 'Estado actualizado manualmente.', '2025-12-19 19:24:21', '2025-12-19 19:24:21'),
(16, 55, 1, 'ENTREGADO', 'Estado actualizado manualmente.', '2025-12-19 19:32:55', '2025-12-19 19:32:55'),
(17, 58, 1, 'ENTREGADO', 'Estado actualizado manualmente.', '2025-12-19 19:33:04', '2025-12-19 19:33:04'),
(18, 63, 1, 'ENTREGADO', 'Pago solicitado al cliente.', '2025-12-19 19:57:22', '2025-12-19 19:57:22'),
(19, 64, 1, 'DEVUELTO', 'Estado actualizado manualmente.', '2025-12-20 00:38:52', '2025-12-20 00:38:52');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `messengers`
--

CREATE TABLE `messengers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `messengers`
--

INSERT INTO `messengers` (`id`, `name`, `phone`, `notes`, `active`, `created_at`, `updated_at`) VALUES
(1, 'Juan Perez', '555-1234', NULL, 1, '2025-12-19 00:44:08', '2025-12-19 00:44:08'),
(2, 'Miguel Rosario', '80262143216', NULL, 1, '2025-12-19 01:10:32', '2025-12-19 01:10:32'),
(3, 'Manuel Guzman', '8293457621', NULL, 1, '2025-12-19 17:00:35', '2025-12-19 18:59:27');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2025_12_18_192554_add_role_to_users_table', 1),
(6, '2025_12_18_192606_create_carnets_table', 1),
(7, '2025_12_18_192616_create_dispatch_batches_table', 1),
(8, '2025_12_18_192626_create_carnet_dispatch_batch_table', 1),
(9, '2025_12_18_192637_create_carnet_histories_table', 1),
(10, '2025_12_18_192654_create_attachments_table', 1),
(11, '2025_12_18_203759_create_messengers_table', 2),
(12, '2025_12_18_203814_refactor_carnets_and_remove_batches', 2),
(13, '2025_12_18_210408_add_payment_requested_at_to_carnets_table', 3),
(14, '2025_12_19_125026_add_delivery_columns_to_carnets_table', 4),
(15, '2025_12_19_131816_create_payments_table', 5),
(16, '2025_12_19_131934_add_payment_id_to_carnets_table', 5),
(17, '2025_12_19_141807_create_routing_sheets_table', 6),
(18, '2025_12_19_141816_add_routing_sheet_id_to_carnets_table', 6),
(19, '2025_12_19_204822_add_unique_constraint_to_recipient_cedula_in_carnets_table', 7);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `messenger_id` bigint(20) UNSIGNED NOT NULL,
  `payment_code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `payments`
--

INSERT INTO `payments` (`id`, `messenger_id`, `payment_code`, `amount`, `notes`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 1, 'PAY-694551B9AF35B', '225.00', 'Test Payment via Script', 1, '2025-12-19 17:23:05', '2025-12-19 17:23:05'),
(2, 1, 'PAY-6945586B4C1DD', '2175.00', 'Pago generado por el sistema.', 1, '2025-12-19 17:51:39', '2025-12-19 17:51:39'),
(3, 2, 'PAY-69455A6470875', '375.00', 'Pago generado por el sistema.', 1, '2025-12-19 18:00:04', '2025-12-19 18:00:04'),
(4, 1, 'PAY-6945693C19F28', '375.00', 'Pago generado por el sistema.', 1, '2025-12-19 19:03:24', '2025-12-19 19:03:24'),
(5, 1, 'PAY-6945AF210B895', '2025.00', 'Pago generado por el sistema.', 1, '2025-12-20 00:01:37', '2025-12-20 00:01:37');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `routing_sheets`
--

CREATE TABLE `routing_sheets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `messenger_id` bigint(20) UNSIGNED NOT NULL,
  `sheet_code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `routing_sheets`
--

INSERT INTO `routing_sheets` (`id`, `messenger_id`, `sheet_code`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 1, 'ROUTE-69455F97C92E7', 1, '2025-12-19 18:22:15', '2025-12-19 18:22:15'),
(2, 1, 'ROUTE-69456002A23F4', 1, '2025-12-19 18:24:02', '2025-12-19 18:24:02'),
(3, 1, 'ROUTE-6945611D282FD', 1, '2025-12-19 18:28:45', '2025-12-19 18:28:45'),
(4, 2, 'ROUTE-694562880BFFA', 1, '2025-12-19 18:34:48', '2025-12-19 18:34:48'),
(5, 1, 'ROUTE-69456DE74B579', 1, '2025-12-19 19:23:19', '2025-12-19 19:23:19');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'operator'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role`) VALUES
(1, 'Francisco Morillo', 'admin@example.com', '2025-12-18 23:29:15', '$2y$10$8NCM3CDadQh/DxwD/.SPU.ilJNZR/Wz0whZY3J6Uw2oXs4xOEgTWS', 'VQy0ZCfAlyfxj8UfWNSQshnAae4fm818pMsRJxruspo0ndxScbmyzWHsfT5W', '2025-12-18 23:29:15', '2025-12-18 23:29:15', 'admin'),
(2, 'Operator User', 'operator@example.com', '2025-12-18 23:29:15', '$2y$10$gniR4VCgAeu/WPtWyefvoOiVnPNZ/hLpiZ/XcdYVC2GicnMcwGaQu', 'pXjgraHB29', '2025-12-18 23:29:15', '2025-12-18 23:29:15', 'operator'),
(3, 'Juan Messenger', 'messenger1@example.com', '2025-12-18 23:29:15', '$2y$10$uKZi.Rz.CT0Xx44/GXmi2.CYKAb6mpVss68emnB3Jmr9iebGlQbUO', 'U2sKMnlRTP', '2025-12-18 23:29:15', '2025-12-18 23:29:15', 'messenger'),
(4, 'Pedro Messenger', 'messenger2@example.com', '2025-12-18 23:29:15', '$2y$10$ntdaEmngx2J4TJDGpuhnOO1iXE5oTozYpeMEFuJGH.qUmGXP.2cZW', 'NgoYYAM8pU', '2025-12-18 23:29:15', '2025-12-18 23:29:15', 'messenger');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `attachments`
--
ALTER TABLE `attachments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `attachments_attachable_type_attachable_id_index` (`attachable_type`,`attachable_id`),
  ADD KEY `attachments_uploaded_by_foreign` (`uploaded_by`);

--
-- Indices de la tabla `carnets`
--
ALTER TABLE `carnets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `carnets_tracking_code_unique` (`tracking_code`),
  ADD KEY `carnets_created_by_foreign` (`created_by`),
  ADD KEY `carnets_messenger_id_foreign` (`messenger_id`),
  ADD KEY `carnets_payment_id_foreign` (`payment_id`),
  ADD KEY `carnets_routing_sheet_id_foreign` (`routing_sheet_id`);

--
-- Indices de la tabla `carnet_histories`
--
ALTER TABLE `carnet_histories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `carnet_histories_carnet_id_foreign` (`carnet_id`),
  ADD KEY `carnet_histories_user_id_foreign` (`user_id`);

--
-- Indices de la tabla `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indices de la tabla `messengers`
--
ALTER TABLE `messengers`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`email`);

--
-- Indices de la tabla `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `payments_payment_code_unique` (`payment_code`),
  ADD KEY `payments_messenger_id_foreign` (`messenger_id`),
  ADD KEY `payments_created_by_foreign` (`created_by`);

--
-- Indices de la tabla `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indices de la tabla `routing_sheets`
--
ALTER TABLE `routing_sheets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `routing_sheets_sheet_code_unique` (`sheet_code`),
  ADD KEY `routing_sheets_messenger_id_foreign` (`messenger_id`),
  ADD KEY `routing_sheets_created_by_foreign` (`created_by`);

--
-- Indices de la tabla `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `attachments`
--
ALTER TABLE `attachments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `carnets`
--
ALTER TABLE `carnets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=66;

--
-- AUTO_INCREMENT de la tabla `carnet_histories`
--
ALTER TABLE `carnet_histories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT de la tabla `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `messengers`
--
ALTER TABLE `messengers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT de la tabla `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `routing_sheets`
--
ALTER TABLE `routing_sheets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `attachments`
--
ALTER TABLE `attachments`
  ADD CONSTRAINT `attachments_uploaded_by_foreign` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`);

--
-- Filtros para la tabla `carnets`
--
ALTER TABLE `carnets`
  ADD CONSTRAINT `carnets_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `carnets_messenger_id_foreign` FOREIGN KEY (`messenger_id`) REFERENCES `messengers` (`id`),
  ADD CONSTRAINT `carnets_payment_id_foreign` FOREIGN KEY (`payment_id`) REFERENCES `payments` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `carnets_routing_sheet_id_foreign` FOREIGN KEY (`routing_sheet_id`) REFERENCES `routing_sheets` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `carnet_histories`
--
ALTER TABLE `carnet_histories`
  ADD CONSTRAINT `carnet_histories_carnet_id_foreign` FOREIGN KEY (`carnet_id`) REFERENCES `carnets` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `carnet_histories_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Filtros para la tabla `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `payments_messenger_id_foreign` FOREIGN KEY (`messenger_id`) REFERENCES `messengers` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `routing_sheets`
--
ALTER TABLE `routing_sheets`
  ADD CONSTRAINT `routing_sheets_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `routing_sheets_messenger_id_foreign` FOREIGN KEY (`messenger_id`) REFERENCES `messengers` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
