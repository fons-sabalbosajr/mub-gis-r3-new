-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 16, 2022 at 04:01 PM
-- Server version: 10.4.24-MariaDB
-- PHP Version: 7.4.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `mbugisr3`
--

-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `announcement_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `title` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `message` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `announcements`
--

INSERT INTO `announcements` (`announcement_id`, `user_id`, `title`, `message`, `date_created`) VALUES
(1, 90, 'sample title', 'sample message for testing announcement in dashboard', '2022-10-16 12:22:49'),
(56, 67, 'Lorem', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua', '2022-10-16 12:22:49'),
(57, 70, 'Sample 3', 'Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur', '2022-10-16 12:22:49'),
(58, 80, 'Annoucement 4', 'Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.', '2022-10-16 12:22:49');

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `log_id` int(11) NOT NULL,
  `user_id` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `page` varchar(10) COLLATE utf8_unicode_ci DEFAULT NULL,
  `page_id` int(11) DEFAULT NULL,
  `action_taken` varchar(10) COLLATE utf8_unicode_ci DEFAULT NULL,
  `message` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`log_id`, `user_id`, `page`, `page_id`, `action_taken`, `message`, `date_created`) VALUES
(1, 'awit', NULL, NULL, NULL, 'announcement added', '2022-10-16 12:22:49'),
(2, 'sample title', NULL, NULL, NULL, 'announcement no.1 updated', '2022-10-16 12:22:49'),
(3, 'user 1', NULL, NULL, NULL, 'announcement added', '2022-10-16 12:22:49'),
(4, 'user 1', NULL, NULL, NULL, 'announcement no.54 updated', '2022-10-16 12:22:49'),
(5, 'user 1', NULL, NULL, NULL, 'announcement added', '2022-10-16 12:22:49'),
(6, 'user 1', NULL, NULL, NULL, 'announcement no.55 deleted', '2022-10-16 12:22:49'),
(7, 'user 1', NULL, NULL, NULL, 'announcement added', '2022-10-16 12:22:49');

-- --------------------------------------------------------

--
-- Table structure for table `cir_aqm`
--

CREATE TABLE `cir_aqm` (
  `cir_id` int(11) NOT NULL,
  `establishment_id` int(11) DEFAULT NULL,
  `date_inspection` datetime DEFAULT NULL,
  `poi_verify_accuracy` int(11) DEFAULT NULL,
  `poi_verify_pmpin_app` int(11) DEFAULT NULL,
  `poi_verify_pmpin_app_status` varchar(10) COLLATE utf8_unicode_ci DEFAULT NULL,
  `poi_verify_waste_id_reg` int(11) DEFAULT NULL,
  `poi_verify_waste_id_reg_status` varchar(10) COLLATE utf8_unicode_ci DEFAULT NULL,
  `poi_verify_waste_transport_reg` int(11) DEFAULT NULL,
  `poi_verify_waste_transport_reg_status` varchar(10) COLLATE utf8_unicode_ci DEFAULT NULL,
  `poi_verify_waste_tsd_reg` int(11) DEFAULT NULL,
  `poi_verify_waste_tsd_reg_status` varchar(10) COLLATE utf8_unicode_ci DEFAULT NULL,
  `poi_verify_operate` int(11) DEFAULT NULL,
  `poi_verify_operate_status` varchar(10) COLLATE utf8_unicode_ci DEFAULT NULL,
  `poi_verify_dis_permit` int(11) DEFAULT NULL,
  `poi_verify_dis_permit_status` varchar(10) COLLATE utf8_unicode_ci DEFAULT NULL,
  `poi_verify_others` int(11) DEFAULT NULL,
  `poi_verify_others_name` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `poi_verify_others_status` varchar(10) COLLATE utf8_unicode_ci NOT NULL,
  `poi_determine_comp_stat` int(11) DEFAULT NULL,
  `poi_investigate_comm_comp` int(11) DEFAULT NULL,
  `poi_status_vol_commt` int(11) DEFAULT NULL,
  `poi_status_industrial_ecowatch` int(11) DEFAULT NULL,
  `poi_status_pepp` int(11) DEFAULT NULL,
  `poi_status_pab` int(11) DEFAULT NULL,
  `poi_status_others` int(11) DEFAULT NULL,
  `poi_status_others_name` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `poi_others` int(11) DEFAULT NULL,
  `poi_others_name` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `poi_ncp` varchar(40) COLLATE utf8_unicode_ci DEFAULT NULL,
  `poi_position` varchar(30) COLLATE utf8_unicode_ci DEFAULT NULL,
  `other_observations` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `attachements` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `remarks` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `documents_reviewed` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `inspector_status` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `chief_status` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `chief_emed_status` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `stage` int(11) DEFAULT NULL,
  `status` varchar(20) COLLATE utf8_unicode_ci DEFAULT NULL,
  `inspector_id` int(11) DEFAULT NULL,
  `inspector2_id` int(11) DEFAULT NULL,
  `inspector_approved` int(11) DEFAULT NULL,
  `awecmes_chief_approved` int(11) DEFAULT NULL,
  `awecmes_chief_emed_approved` int(11) DEFAULT NULL,
  `approval_1` int(11) DEFAULT NULL,
  `approval_2` int(11) DEFAULT NULL,
  `history_logs` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `date_updated` datetime DEFAULT NULL,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cir_aqm_compliance`
--

CREATE TABLE `cir_aqm_compliance` (
  `id` int(11) NOT NULL,
  `cir_aqm_id` int(11) DEFAULT NULL,
  `table_content` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `date_updated` datetime DEFAULT NULL,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cir_aqm_emission`
--

CREATE TABLE `cir_aqm_emission` (
  `id` int(11) NOT NULL,
  `cir_id` int(11) DEFAULT NULL,
  `source_no` varchar(15) COLLATE utf8_unicode_ci DEFAULT NULL,
  `type` varchar(20) COLLATE utf8_unicode_ci DEFAULT NULL,
  `rated_capacity` varchar(10) COLLATE utf8_unicode_ci DEFAULT NULL,
  `fuel` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `operating_capacity` varchar(10) COLLATE utf8_unicode_ci DEFAULT NULL,
  `control_facility` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `notes` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `date_updated` datetime DEFAULT NULL,
  `date_created` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cir_aqm_permits`
--

CREATE TABLE `cir_aqm_permits` (
  `id` int(11) NOT NULL,
  `cir_aqm_id` int(11) DEFAULT NULL,
  `permit_id` int(11) DEFAULT NULL,
  `permit_name` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `date_issue` date DEFAULT NULL,
  `expiry_date` date DEFAULT NULL,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cir_aqm_requirements`
--

CREATE TABLE `cir_aqm_requirements` (
  `id` int(11) NOT NULL,
  `law_id` int(11) DEFAULT NULL,
  `section` varchar(40) COLLATE utf8_unicode_ci DEFAULT NULL,
  `requirements` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `cir_aqm_requirements`
--

INSERT INTO `cir_aqm_requirements` (`id`, `law_id`, `section`, `requirements`, `date_created`) VALUES
(1, 20, 'Rule 19 Section 1', 'All emission sources have a valid Permit to Operate', '2022-10-16 12:22:49'),
(2, 20, 'Rule 19 Section 3', 'As built design of the installation conforms with submitted engineering plans and specifications', '2022-10-16 12:22:49'),
(3, 20, 'Rule 19 Section 3', 'All emission sources have a valid', '2022-10-16 12:22:49'),
(4, 20, 'Rule 19 Section 3', 'Declared control facilities are installed and operational', '2022-10-16 12:22:49'),
(5, 20, 'Rule 19 Section 3', 'Installation is located as proposed in the vicinity map (plant and machinery layout)', '2022-10-16 12:22:49'),
(6, 20, 'Rule 19 Section 3', 'Facility design capacity is within the capacity declared in application for permit to operate', '2022-10-16 12:22:49'),
(7, 20, 'Rule 19 Section 5', 'Temporary Permit to Operate is still valid', '2022-10-16 12:22:49'),
(8, 20, 'Rule 19 Section 6', 'Application for renewal has been filed for expiring Permit to Operate 30 days before permit expiration date', '2022-10-16 12:22:49'),
(9, 20, 'Rule 19 Section 9', 'Permit to Operate displayed conspicuously upon the installation or in an accessible / visible place near the installation', '2022-10-16 12:22:49'),
(10, 20, 'Rule 19 Section 9', 'Conditions of the Permit to Operate are complied with', '2022-10-16 12:22:49'),
(11, 20, 'Rule 19 Section 11', 'Plant operational problems notification submitted to EMB within 24 hours of occurrence', '2022-10-16 12:22:49'),
(12, 20, 'Rule 19 Section 12', 'Quarterly submission of self-monitoring report', '2022-10-16 12:22:49'),
(13, 21, 'Part 7 Rule 25 Section 5 a#1', 'Person in charge of the plant/equipment has sufficient measure to ensure that no dark smoke is discharging from any stack in the establishment. E.g.: window view of stack, mirror to reflect top of stack, smoke, density indicator, CCTV, etc.', '2022-10-16 12:22:49'),
(14, 21, 'Part 7 Rule 25 Section 5 a#2', 'All oil-burning equipment have heaters capable of heating oil to a temperature appropriate for the oil and burner', '2022-10-16 12:22:49'),
(15, 21, 'Part 7 Rule 25 Section 5 a#3', 'Establishment is fossil fuel-fired power plant over 10MW rating installed with Continuous Emission Monitoring System (CEMS) for particulates, sulfur oxide and NOx', '2022-10-16 12:22:49'),
(16, 21, 'Part 7 Rule 25 Section 5 a#3', 'Establishment is petroleum refinery / petrochemical industry installed with CEMS for particulates, sulfur oxide, and NOx', '2022-10-16 12:22:49'),
(17, 21, 'Part 7 Rule 25 Section 5 a#3', 'Establishment is primary copper smelter installed with CEMS for particulates, sulfur oxide and NOx', '2022-10-16 12:22:49'),
(18, 21, 'Part 7 Rule 25 Section 5 a#3', 'Establishment is steel plant installed with CEMS for particulates and sulfur oxide', '2022-10-16 12:22:49'),
(19, 21, 'Part 7 Rule 25 Section 5 a#3', 'Establishment is ferro-alloy production facility installed with CEMS for particulates', '2022-10-16 12:22:49'),
(20, 21, 'Part 7 Rule 25 Section 5 a#3', 'Establishment is a cement plant installed with CEMS for particulates', '2022-10-16 12:22:49'),
(21, 21, 'Part 7 Rule 25 Section 5 b', 'Miscellaneous equipment like re-heating furnace, smoke oven, bake oven, coffee heaters, varnish kettles, etc. are installed with pollution control facilities', '2022-10-16 12:22:49'),
(22, 21, 'Part 7 Rule 25 Section 13 a', 'Establishment has precautionary controls for dusts generated during vehicular movement, transportation of materials, construction, etc. (List controls identified)', '2022-10-16 12:22:49'),
(23, 21, 'Part 7 Rule 25 Section 13 b', 'Establishment has precautionary controls for volatile organic compounds or organic solvent emissions generated during storing, pumping, handling, processing, etc. (List controls identified)', '2022-10-16 12:22:49'),
(24, 21, 'Part 7 Rule 25 Section 13 d', 'No open burning activity in the establishment', '2022-10-16 12:22:49'),
(25, 22, 'MC 2009-004', 'Standby Gensets with capacity greater than or equal to 1,250 KW undergo annual emission testing (with 3 test runs). These gensets should not have the potential to emit more than 100 ton/year of regulated pollutant.', '2022-10-16 12:22:49'),
(26, 22, 'MC 2007-003 (2)', 'Boiler rated at greater than or equal to 251 HP undergo bi-annual emission testing (with 3 test runs)', '2022-10-16 12:22:49'),
(27, 22, 'MC 2007-003 (2)', 'Other sources that have potential to emit equal to or greater than 100 tons per year of regulated pollutant undergo bi-annual emission testing (with 3 test runs)', '2022-10-16 12:22:49'),
(28, 22, 'MC 2007-003 (2)', 'Boiler rated between 100 to 250 HP undergo annual emission testing (3 test runs)', '2022-10-16 12:22:49'),
(29, 22, 'MC 2007-003 (2)', 'Diesel generator rated at 600 to 1,249 KW undergo annual testing (with 3 test runs)', '2022-10-16 12:22:49'),
(30, 22, 'MC 2007-003 (2)', 'Other sources that have the potential to emit greater than 30 but less than 100 tons per year of regulated pollutant undergo annual emission testing (with 3 test runs)', '2022-10-16 12:22:49'),
(31, 22, 'MC 2007-003 (2)', 'Sources of emissions of hazardous air pollutants included in PCL (DAO 1998-58) undergo bi-annual emission testing (with 3 test runs)', '2022-10-16 12:22:49'),
(32, 22, 'MC 2007-003 (2)', 'Emission sources of steel-making plants undergo bi-annual emission testing (with 3 test runs)', '2022-10-16 12:22:49'),
(33, 22, 'MC 2007-003 (2)', 'Emission sources of ferro-alloy making plants undergo bi-annual emission testing (with 3 test runs)', '2022-10-16 12:22:49'),
(34, 22, 'MC 2007-003 (2)', 'Emission sources of glass-making plants undergo bi-annual emission testing (with 3 test runs)', '2022-10-16 12:22:49'),
(35, 22, 'MC 2007-003 (2)', 'Boiler rated at 99HP or less undergo biennial emission testing (with 3 test runs)', '2022-10-16 12:22:49'),
(36, 22, 'MC 2007-003 (2)', 'Diesel generator rated at 599KW or less undergo biennial emission testing (with 3 test runs)', '2022-10-16 12:22:49'),
(37, 22, 'MC 2007-003 (2)', 'Other sources that have potential to emit at least 10tons per year but less than 30tons per year of regulated pollutant undergo biennial emission testing (with 3 test runs)', '2022-10-16 12:22:49'),
(38, 22, 'MC 2007-003 (2)', 'Sources using Bunker Fuel Oil, blended fuels involving Bunker Fuel Oil, or sulfur content of 1% or more undergo bi-annual emission testing', '2022-10-16 12:22:49'),
(39, 22, 'MC 2007-003 (2)', 'Appendix F (Quality Assurance Procedures)', '2022-10-16 12:22:49'),
(40, 22, 'Section 6 (8)', 'Notification has been sent to EMB for any changes made in the CEMS installation.', '2022-10-16 12:22:49'),
(41, 22, 'Section 6 (8)', 'Notification has been sent to EMB for any changes made in the CEMS quality assurance and quality control plan.', '2022-10-16 12:22:49'),
(42, 22, 'Section 6 (5)', 'Each CEMS is audited and conducted in accordance to 40 CFR Part 60 Appendix F', '2022-10-16 12:22:49'),
(43, 22, 'Section 6 (6)', 'Relative Accuracy Test Audit (RATA) is performed annually by industries in the presence of EMB personnel', '2022-10-16 12:22:49'),
(44, 22, 'Section 6 (7)', 'Calibration gases are subject to audit or relative accuracy audit test every quarter', '2022-10-16 12:22:49'),
(45, 22, 'Section 6 (7)', 'Other alternative quarterly audits employed by the establishment are approved by EMB', '2022-10-16 12:22:49'),
(46, 22, 'Section 6 (9)', 'EMB Director and Regional Director have been notified of CEMS malfunction that lasted seven (7) consecutive days', '2022-10-16 12:22:49'),
(47, 22, 'Section 7 (1)', 'Records of occurrence and duration of any start-up, shut-down or malfunction in the operation of any source or control facility is available in the establishment.', '2022-10-16 12:22:49'),
(48, 22, 'Section 7 (2)', 'Records of audits, performance testing, evaluations, calibration checks, adjustments and maintenance of any continuous emission monitors that have been installed pursuant to Rule IX Section 5 DAO 2000-81 are available in the establishment.', '2022-10-16 12:22:49'),
(49, 22, 'Section 8 (1)', 'SMR includes data on the time intervals, date and magnitude of excess emissions, nature and cause of the excess, corrective actions taken,', '2022-10-16 12:22:49'),
(50, 22, 'Section 8 (2)', 'SMR includes information on the averaging period used for data reporting corresponding to the averaging period specified in the emission test period used to determine compliance with an emission standard for the pollutant/ source category in question.', '2022-10-16 12:22:49'),
(51, 22, 'Section 8 (3)', 'SMR includes information on time and date for each period during which the continuous monitoring system was inoperative and the nature of system repairs and adjustments made in the CEMS/COMS.', '2022-10-16 12:22:49'),
(52, 22, 'Section 8 (4)', 'SMR data measurements are within 75% data capture rate?', '2022-10-16 12:22:49'),
(53, 23, 'DAO 2000-81 Part 7 Rule 25 Section 9(a)', 'EMS established within 18 months upon entering Consent Agreement with EMB', '2022-10-16 12:22:49'),
(54, 23, 'DAO 2000-81 Part 7 Rule 25 Section 9 b', 'Environmental Management Plan derived from EMS process submitted within 6 months after entering Consent Agreement with EMB.', '2022-10-16 12:22:49');

-- --------------------------------------------------------

--
-- Table structure for table `cir_eia`
--

CREATE TABLE `cir_eia` (
  `cir_id` int(11) NOT NULL,
  `establishment_id` int(11) DEFAULT NULL,
  `date_inspection` datetime DEFAULT NULL,
  `poi_verify_accuracy` int(11) DEFAULT NULL,
  `poi_verify_pmpin_app` int(11) DEFAULT NULL,
  `poi_verify_pmpin_app_status` varchar(10) COLLATE utf8_unicode_ci DEFAULT NULL,
  `poi_verify_waste_id_reg` int(11) DEFAULT NULL,
  `poi_verify_waste_id_reg_status` varchar(10) COLLATE utf8_unicode_ci DEFAULT NULL,
  `poi_verify_waste_transport_reg` int(11) DEFAULT NULL,
  `poi_verify_waste_transport_reg_status` varchar(10) COLLATE utf8_unicode_ci DEFAULT NULL,
  `poi_verify_waste_tsd_reg` int(11) DEFAULT NULL,
  `poi_verify_waste_tsd_reg_status` varchar(10) COLLATE utf8_unicode_ci DEFAULT NULL,
  `poi_verify_operate` int(11) DEFAULT NULL,
  `poi_verify_operate_status` varchar(10) COLLATE utf8_unicode_ci DEFAULT NULL,
  `poi_verify_dis_permit` int(11) DEFAULT NULL,
  `poi_verify_dis_permit_status` varchar(10) COLLATE utf8_unicode_ci DEFAULT NULL,
  `poi_verify_others` int(11) DEFAULT NULL,
  `poi_verify_others_name` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `poi_verify_others_status` varchar(10) COLLATE utf8_unicode_ci DEFAULT NULL,
  `poi_determine_comp_stat` int(11) DEFAULT NULL,
  `poi_investigate_comm_comp` int(11) DEFAULT NULL,
  `poi_status_vol_commt` int(11) DEFAULT NULL,
  `poi_status_industrial_ecowatch` int(11) DEFAULT NULL,
  `poi_status_pepp` int(11) DEFAULT NULL,
  `poi_status_pab` int(11) DEFAULT NULL,
  `poi_status_others` int(11) DEFAULT NULL,
  `poi_status_others_name` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `poi_others` int(11) DEFAULT NULL,
  `poi_others_name` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `poi_ncp` varchar(40) COLLATE utf8_unicode_ci DEFAULT NULL,
  `poi_position` varchar(30) COLLATE utf8_unicode_ci DEFAULT NULL,
  `other_observations` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `attachements` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `remarks` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `documents_reviewed` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `inspector_status` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `chief_status` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `chief_emed_status` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `stage` int(11) DEFAULT NULL,
  `status` varchar(20) COLLATE utf8_unicode_ci DEFAULT NULL,
  `inspector_id` int(11) DEFAULT NULL,
  `inspector2_id` int(11) DEFAULT NULL,
  `inspector_approved` int(11) DEFAULT NULL,
  `awecmes_chief_approved` int(11) DEFAULT NULL,
  `awecmes_chief_emed_approved` int(11) DEFAULT NULL,
  `approval_1` int(11) DEFAULT NULL,
  `approval_2` int(11) DEFAULT NULL,
  `history_logs` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `date_updated` datetime DEFAULT NULL,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cir_eia_compliance`
--

CREATE TABLE `cir_eia_compliance` (
  `id` int(11) NOT NULL,
  `cir_eia_id` int(11) DEFAULT NULL,
  `table_content` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `date_updated` datetime DEFAULT NULL,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cir_eia_compliance_ecc`
--

CREATE TABLE `cir_eia_compliance_ecc` (
  `id` int(11) NOT NULL,
  `cir_eia_id` int(11) DEFAULT NULL,
  `table_content` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `date_updated` datetime DEFAULT NULL,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cir_eia_permits`
--

CREATE TABLE `cir_eia_permits` (
  `id` int(11) NOT NULL,
  `cir_eia_id` int(11) DEFAULT NULL,
  `permit_id` int(11) DEFAULT NULL,
  `permit_name` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `date_issue` date DEFAULT NULL,
  `expiry_date` date DEFAULT NULL,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cir_eia_requirements`
--

CREATE TABLE `cir_eia_requirements` (
  `id` int(11) NOT NULL,
  `law_id` int(11) DEFAULT NULL,
  `section` varchar(30) COLLATE utf8_unicode_ci DEFAULT NULL,
  `requirements` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `cir_eia_requirements`
--

INSERT INTO `cir_eia_requirements` (`id`, `law_id`, `section`, `requirements`, `date_created`) VALUES
(1, 25, 'Chapter 2-3 19) a) (i)', 'Does the establishment submit Compliance Monitoring Report (CMR) semi-annually to EMB?', '2022-10-16 12:22:49'),
(2, 25, 'Chapter 2-3 19) a) (i)', 'a) Performance against the ECC conditions?', '2022-10-16 12:22:49'),
(3, 25, 'Chapter 2-3 19) a) (i)', 'b) Performance against the Environmental Management Plan (EMP)?', '2022-10-16 12:22:49'),
(4, 25, 'Chapter 2-3 19) a) (i)', 'c) Performance against the monitoring of actual impacts (including residual impacts) as against predicted impacts in the Environmental Impact Assessment (EIA) Report and as related to current project operations?', '2022-10-16 12:22:49'),
(5, 25, 'DAO 2003-30 Chapter 2-3 19) a)', 'Does the establishment submit to the concerned EMB Regional office detailed report on compliance to environmental standards specific to environmental laws through the quarterly Self-Monitoring Report (SMR)?', '2022-10-16 12:22:49'),
(6, 25, 'Chapter 2-3 19) a) (iii)', 'Does the establishment submit semi-annual CMRs as part of the Module 5 of the second and fourth quarter SMRs?', '2022-10-16 12:22:49'),
(7, 25, 'Chapter 2-3 19) a) (iii)', 'Does the second CMR include simple trend analysis of the environmental standards and a summary of the cumulative annual and historical performance / compliance analysis on key environmental and social parameters?', '2022-10-16 12:22:49'),
(8, 25, 'Chapter 2-3 19) a) (iv)', 'Was the first CMR submitted mid-year after the start of project implementation (except for ECC commitments/ conditions, which need to be submitted prior to project start-up)?', '2022-10-16 12:22:49'),
(9, 25, 'Chapter 2-3 19) a) (iv)', 'Did the establishment notify EMB on the start-up date of project implementation?', '2022-10-16 12:22:49'),
(10, 25, 'Chapter 2-3 19) a) (iv)', 'Is the establishment required a Multi-Partite Monitoring Team (MMT) (ECC condition)?', '2022-10-16 12:22:49'),
(11, 25, 'Chapter 2-3 19) a) (iv)', 'Has an MMT been established through a signed Memorandum of Agreement (MOA)?', '2022-10-16 12:22:49'),
(12, 25, 'Chapter 2-3 19) a) (iv)', 'Is the MMT MOA in accordance with the prescriptions?', '2022-10-16 12:22:49'),
(13, 25, 'Chapter 2-3 19) a) (iv)', 'Has the establishment facilitated the operationalization of an MMT Manual of Operations (MOO) based on prescribed Guidelines including the use of Compliance Monitoring and Validation Report (CMVR)?', '2022-10-16 12:22:49'),
(14, 25, 'Chapter 2-3 19) a) (iv)', 'Has an Environmental Monitoring Fund (EMF) been established and operationalized based on prescribed guidelines?', '2022-10-16 12:22:49'),
(15, 25, 'Chapter 2-3 19) a) (iv)', 'is the establishment required an Environmental Guarantee Fund (EGF) (ECC condition)?', '2022-10-16 12:22:49'),
(16, 25, 'Chapter 2-3 19) a) (iv)', 'Has an EGF been established?', '2022-10-16 12:22:49'),
(17, 25, 'Chapter 2-3 19) b) (iii)', 'Does the establishment address complaints, exceedance of standards, and/or suspicious data?', '2022-10-16 12:22:49');

-- --------------------------------------------------------

--
-- Table structure for table `cir_hwm`
--

CREATE TABLE `cir_hwm` (
  `cir_id` int(11) NOT NULL,
  `establishment_id` int(11) DEFAULT NULL,
  `date_inspection` datetime DEFAULT NULL,
  `poi_verify_accuracy` int(11) DEFAULT NULL,
  `poi_verify_pmpin_app` int(11) DEFAULT NULL,
  `poi_verify_pmpin_app_status` varchar(10) COLLATE utf8_unicode_ci DEFAULT NULL,
  `poi_verify_waste_id_reg` int(11) DEFAULT NULL,
  `poi_verify_waste_id_reg_status` varchar(10) COLLATE utf8_unicode_ci DEFAULT NULL,
  `poi_verify_waste_transport_reg` int(11) DEFAULT NULL,
  `poi_verify_waste_transport_reg_status` varchar(10) COLLATE utf8_unicode_ci DEFAULT NULL,
  `poi_verify_waste_tsd_reg` int(11) DEFAULT NULL,
  `poi_verify_waste_tsd_reg_status` varchar(10) COLLATE utf8_unicode_ci DEFAULT NULL,
  `poi_verify_operate` int(11) DEFAULT NULL,
  `poi_verify_operate_status` varchar(10) COLLATE utf8_unicode_ci DEFAULT NULL,
  `poi_verify_dis_permit` int(11) DEFAULT NULL,
  `poi_verify_dis_permit_status` varchar(10) COLLATE utf8_unicode_ci DEFAULT NULL,
  `poi_verify_others` int(11) DEFAULT NULL,
  `poi_verify_others_name` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `poi_verify_others_status` varchar(10) COLLATE utf8_unicode_ci DEFAULT NULL,
  `poi_determine_comp_stat` int(11) DEFAULT NULL,
  `poi_investigate_comm_comp` int(11) DEFAULT NULL,
  `poi_status_vol_commt` int(11) DEFAULT NULL,
  `poi_status_industrial_ecowatch` int(11) DEFAULT NULL,
  `poi_status_pepp` int(11) DEFAULT NULL,
  `poi_status_pab` int(11) DEFAULT NULL,
  `poi_status_others` int(11) DEFAULT NULL,
  `poi_status_others_name` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `poi_others` int(11) DEFAULT NULL,
  `poi_others_name` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `poi_ncp` varchar(40) COLLATE utf8_unicode_ci DEFAULT NULL,
  `poi_position` varchar(30) COLLATE utf8_unicode_ci DEFAULT NULL,
  `hazwaste_gen_id` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `hazwaste_gen_date_issue` date DEFAULT NULL,
  `other_observations` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `attachements` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `remarks` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `documents_reviewed` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `inspector_status` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `chief_status` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `chief_emed_status` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `stage` int(11) DEFAULT NULL,
  `status` varchar(20) COLLATE utf8_unicode_ci DEFAULT NULL,
  `inspector_id` int(11) DEFAULT NULL,
  `inspector2_id` int(11) DEFAULT NULL,
  `inspector_approved` int(11) DEFAULT NULL,
  `awecmes_chief_approved` int(11) DEFAULT NULL,
  `awecmes_chief_emed_approved` int(11) DEFAULT NULL,
  `approval_1` int(11) DEFAULT NULL,
  `approval_2` int(11) DEFAULT NULL,
  `history_logs` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `date_updated` datetime DEFAULT NULL,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cir_hwm_compliance`
--

CREATE TABLE `cir_hwm_compliance` (
  `id` int(11) NOT NULL,
  `cir_hwm_id` int(11) DEFAULT NULL,
  `table_content` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `denr_id_no` varchar(30) COLLATE utf8_unicode_ci DEFAULT NULL,
  `category` varchar(10) COLLATE utf8_unicode_ci DEFAULT NULL,
  `category_remarks` text COLLATE utf8_unicode_ci NOT NULL,
  `pco_name` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `pco_accreditation_no` varchar(30) COLLATE utf8_unicode_ci DEFAULT NULL,
  `date_updated` datetime DEFAULT NULL,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cir_hwm_permits`
--

CREATE TABLE `cir_hwm_permits` (
  `id` int(11) NOT NULL,
  `cir_hwm_id` int(11) DEFAULT NULL,
  `permit_id` int(11) DEFAULT NULL,
  `permit_name` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `date_issue` date DEFAULT NULL,
  `expiry_date` date DEFAULT NULL,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cir_hwm_requirements`
--

CREATE TABLE `cir_hwm_requirements` (
  `id` int(11) NOT NULL,
  `law_id` int(11) DEFAULT NULL,
  `section` varchar(30) COLLATE utf8_unicode_ci DEFAULT NULL,
  `requirements` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `cir_hwm_requirements`
--

INSERT INTO `cir_hwm_requirements` (`id`, `law_id`, `section`, `requirements`, `date_created`) VALUES
(1, 24, 'Chapter 3.3', 'Is the establishment registered with EMB-DENR as Hazardous Waste Generator?', '2022-10-16 12:22:49'),
(2, 24, 'Chapter 3.3', 'Has the establishment paid the Application\r\nFee?', '2022-10-16 12:22:49'),
(3, 24, 'Chapter 3.3(a)', 'Has the establishment designated a Pollution Control Officer (PCO)?', '2022-10-16 12:22:49'),
(4, 24, 'Chapter 3.3(b)', 'Is the establishment registered online?', '2022-10-16 12:22:49'),
(5, 24, 'Chapter 3.3(c)', 'Does the establishment have a permit to construct or operate hazardous waste TSD premise?', '2022-10-16 12:22:49'),
(6, 24, 'Chapter 3.3(c)', 'Has the establishment submitted the Hazardous Waste Management Module of the SMR?', '2022-10-16 12:22:49'),
(7, 24, 'Chapter 3.3(c)', 'Has the establishment submitted the Hazardous Waste Generators Quarterly Report Form? (Quarterly for Large, Annual for Small)', '2022-10-16 12:22:49'),
(8, 24, 'Chapter 3.3(d)', 'Does the establishment comply with the Hazardous Waste Storage and Transport Requirements?', '2022-10-16 12:22:49'),
(9, 24, 'Chapter 3.3(f)', 'Does the establishment comply with the Hazardous Waste Transport Manifest System?', '2022-10-16 12:22:49'),
(10, 24, 'Chapter 3.3(h)', 'Does the establishment communicate the hazards posed by improper handling, storage, transport and use of hazardous wastes and their containers to employees?', '2022-10-16 12:22:49'),
(11, 24, 'Chapter 6.1.1(a)', 'Accessible in cases of emergency and for purposes of inspection and monitoring?', '2022-10-16 12:22:49'),
(12, 24, 'Chapter 6.1.1(b)', 'Enclosed but adequately ventilated?', '2022-10-16 12:22:49'),
(13, 24, 'Chapter 6.1.1(c)', 'Equipped with floors that are impermeable to liquids and resistant to attack by chemicals, not slippery, and constructed to retain spillages?', '2022-10-16 12:22:49'),
(14, 24, 'Chapter 6.1.1(d)', 'Properly secured and not easily accessed by unauthorized persons?', '2022-10-16 12:22:49'),
(15, 24, 'Chapter 6.1.1(e)', 'Equipped with proper waste segregation according to chemical properties and waste type?', '2022-10-16 12:22:49'),
(16, 24, 'Chapter 6.1.1(f)', 'Are drum in upright position and stacked not more than two drums high?', '2022-10-16 12:22:49'),
(17, 24, 'Chapter 6.1.1(f)', 'Are drums placed on pallets that allow passage of water and circulation of air?', '2022-10-16 12:22:49'),
(18, 24, 'Chapter 6.1.1(f)', 'Are drums leak-free?', '2022-10-16 12:22:49'),
(19, 24, 'Chapter 6.1.1(f)', 'Are filled drums not stored on their side?', '2022-10-16 12:22:49'),
(20, 24, 'Chapter 6.1.1(f)', 'Are drums stored horizontally on racks provided with support for entire length of the drum?', '2022-10-16 12:22:49'),
(21, 24, 'Chapter 6.1.1(f)', 'Are drums that are stored with materials that permeate polyethylene provided with adequate ventilation?', '2022-10-16 12:22:49'),
(22, 24, 'Chapter 6.1.1(f)', 'Are adequate safety precautions observed at all times when handling filled drums?', '2022-10-16 12:22:49'),
(23, 24, 'Chapter 6.1.1(g)', 'Is the establishment equipped with full emergency response equipment?', '2022-10-16 12:22:49'),
(24, 24, 'Chapter 6.1.2', 'Does the establishment maintain maximum number of year for accumulation/ storage of hazardous waste?', '2022-10-16 12:22:49'),
(25, 24, 'Chapter 6.1.3', 'Does the establishment use appropriate types of containers for each type of containers for each type of waste?', '2022-10-16 12:22:49'),
(26, 24, 'Chapter 6.1.3', 'Does the establishment use polyethylene drums for acids and bases?', '2022-10-16 12:22:49'),
(27, 24, 'Chapter 6.1.3', 'Does the establishment use metal drums for flammable, solvents, and paints?', '2022-10-16 12:22:49'),
(28, 24, 'Chapter 6.1.3', 'Does the establishment use fiber drums for granular materials?', '2022-10-16 12:22:49'),
(29, 24, 'Chapter 6.4', 'Does the establishment follow proper packaging requirements?', '2022-10-16 12:22:49'),
(30, 24, 'Chapter 6.4.1', 'Are vessels, containers, tanks and containment buildings used for storage of hazardous wastes:', '2022-10-16 12:22:49'),
(31, 24, 'Chapter 6.4.1 (a)', 'In good condition without leaks or damage?', '2022-10-16 12:22:49'),
(32, 24, 'Chapter 6.4.1 (b)', 'Made from materials suitable for the characteristics of the wastes to be stored?', '2022-10-16 12:22:49'),
(33, 24, 'Chapter 6.4.1 (c)', 'Equipped with a strong lid or cap to prevent spillage during transport?', '2022-10-16 12:22:49'),
(34, 24, 'Chapter 6.4.2', 'Does the establishment follow and implement proper packaging procedures?', '2022-10-16 12:22:49'),
(35, 24, 'Chapter 6.2.1 (a)', 'Are the labels within the required minimum size (20cm x30cm) or readable five (5) meters from the vehicle?', '2022-10-16 12:22:49'),
(36, 24, 'Chapter 6.2.1 (b)', 'Are the colors of the label (yellow for background and black for letters) conspicuously marked in paint or other permanent form of marking?', '2022-10-16 12:22:49'),
(37, 24, 'Chapter 6.2.1 (c)', 'Are the materials of the labels scratch proof and resistant to tampering and weathering?', '2022-10-16 12:22:49'),
(38, 24, 'Chapter 6.2.2', 'Are the labels attached to the side of the vessel, container, or tank?', '2022-10-16 12:22:49'),
(39, 24, 'Chapter 6.2.1 (e)', 'Are the labels accompanied by a placard corresponding to the characteristics of wastes contained in the vessel, container, tank, or containment building?', '2022-10-16 12:22:49'),
(40, 24, 'Chapter 6.3.1 (a)', 'Are placards within the minimum size (25cmx25cm) for vessels, containers, and tanks or readable form five (5) meters afar?', '2022-10-16 12:22:49'),
(41, 24, 'Chapter 6.3.1 (b)', 'Are placards for waste transporting vehicles, readable from 10 meters?', '2022-10-16 12:22:49'),
(42, 24, 'Chapter 6.3.1 (c)', 'Are the placards square and rotated 45 degrees to form a diamond?', '2022-10-16 12:22:49'),
(43, 24, 'Chapter 6.3.1 (d)', 'Do the placards have a parallel line on each of the four sides drawn to form inner diamond 95% of the outer diamond?', '2022-10-16 12:22:49'),
(44, 24, 'Chapter 6.3.1 (e)', 'Do the colors of the placard follow the colors specified according to the Class of hazardous waste?', '2022-10-16 12:22:49'),
(45, 24, 'Chapter 6.3.2', 'Are the placards attached to the side of the vessel, container, or tank?', '2022-10-16 12:22:49'),
(46, 24, 'Chapter 3.5 (3)', 'Does the establishment ensure that transporters and treaters hired are duly accredited by DENR?', '2022-10-16 12:22:49'),
(47, 24, 'Chapter 3.5 (4)', 'Does the establishment comply with online hazardous waste manifest system in transporting hazardous waste for offsite treatment, storage, and disposal?', '2022-10-16 12:22:49'),
(48, 24, 'Chapter 3.5 (5)', 'Does the establishment ensure that treatment/disposal is completed?', '2022-10-16 12:22:49'),
(49, 24, 'Chapter 3.7 / Chapter 8', 'Has the establishment submitted an Emergency Contingency Plan to EMB?', '2022-10-16 12:22:49'),
(50, 24, 'Chapter 8.2.1', 'Emergency Response Organizational Structure (including member of their organization and their responsibilities)?', '2022-10-16 12:22:49'),
(51, 24, 'Chapter 8.2.2', 'List of potential emergency scenarios?', '2022-10-16 12:22:49'),
(52, 24, 'Chapter 8.2.3', 'Specific procedure for responding to spills or chemical releases?', '2022-10-16 12:22:49'),
(53, 24, 'Chapter 8.2.4', 'Schedule and conduct of drills?', '2022-10-16 12:22:49'),
(54, 24, 'Chapter 8.3', 'Training on Emergency Response Organization?', '2022-10-16 12:22:49'),
(55, 24, 'Chapter 8.4', 'Does the establishment have records of all response activities', '2022-10-16 12:22:49'),
(56, 24, 'Chapter 8.4', 'Does the establishment submit Incident Reports to DENR?', '2022-10-16 12:22:49'),
(57, 24, 'Chapter 8.5', 'Does the establishment update the Contingency Program based on change in process of operations, use of new chemicals and/or generation of new hazardous waste, change in emergency response organizational structure, actual release of chemicals, and/or significant change in response procedure?', '2022-10-16 12:22:49'),
(58, 24, 'Chapter 3.5 (2)', 'Immediate reporting to EMB- DENR?', '2022-10-16 12:22:49'),
(59, 24, 'Chapter 3.5 (2)', 'Securing / containing of the affected area?', '2022-10-16 12:22:49'),
(60, 24, 'Chapter 3.5 (2)', 'Cleaning up of spilled or leaked hazardous waste?', '2022-10-16 12:22:49'),
(61, 24, 'Chapter 9 (a)', 'Hazardous Waste Management?', '2022-10-16 12:22:49'),
(62, 24, 'Chapter 9 (b)', 'Contingency Plan?', '2022-10-16 12:22:49'),
(63, 24, 'Chapter 9 (c)', 'Compliance Monitoring Procedures?', '2022-10-16 12:22:49'),
(64, 24, 'Chapter 7.1', 'Does the establishment use a manifest form from the EMB Regional Office having jurisdiction over it?', '2022-10-16 12:22:49'),
(65, 24, 'Chapter 7.1', 'Does the establishment complete in duplicate required portions for waste generators?', '2022-10-16 12:22:49'),
(66, 24, 'Chapter 7.1', 'Does the establishment give a copy of the Spill Response Plan and the 2nd to 6th copies of the manifest to the recognized waste transporter?', '2022-10-16 12:22:49'),
(67, 24, 'Chapter 7.1', 'Does the establishment retain and store the 1st copy of the manifest 24 months from the date of receipt by the Regional Office having jurisdiction over the location of the waste generator?', '2022-10-16 12:22:49'),
(68, 24, 'Chapter 7.1', 'Does the generator confirm the designated waste treaterÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬ ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â‚¬Å¾Ã‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¾Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¾ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬ ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â‚¬Å¾Ã‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Â¦Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Â¦Ãƒâ€šÃ‚Â¾ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬ ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â‚¬Å¾Ã‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¾Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Â¦Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€šÃ‚Â¦ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬ ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â‚¬Å¾Ã‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¦ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Â¦Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬ ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â‚¬Å¾Ã‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¾Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¾ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬ ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â‚¬Å¾Ã‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¦ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Â¦Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬ ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â‚¬Å¾Ã‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¾Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Â¦Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬ ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â‚¬Å¾Ã‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Â¦Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€šÃ‚Â¦ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Â¦Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬ ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â‚¬Å¾Ã‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¦ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Â¦Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬ ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â‚¬Å¾Ã‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¾Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Â¦Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€šÃ‚Â¦ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬ ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â‚¬Å¾Ã‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¦ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Â¦Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬ ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â‚¬Å¾Ã‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¾Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¾ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬ ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â‚¬Å¾Ã‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¦ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Â¦Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬ ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â‚¬Å¾Ã‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¾Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Â¦Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬ ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â‚¬Å¾Ã‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Â¦Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€šÃ‚Â¦ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Â¦Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬ ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â‚¬Å¾Ã‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¦ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Â¦Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¾ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬ ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â‚¬Å¾Ã‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¾Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Â¦Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€šÃ‚Â¦ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬ ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â‚¬Å¾Ã‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¦ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Â¦Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢s acceptance of the hazardous waste by receiving 4th copy of the manifest from the designated waste generator?', '2022-10-16 12:22:49'),
(69, 24, 'Chapter 7.1', 'Does the generator confirm the designated waste treaterÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬ ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â‚¬Å¾Ã‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¾Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¾ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬ ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â‚¬Å¾Ã‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Â¦Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Â¦Ãƒâ€šÃ‚Â¾ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬ ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â‚¬Å¾Ã‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¾Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Â¦Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€šÃ‚Â¦ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬ ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â‚¬Å¾Ã‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¦ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Â¦Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬ ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â‚¬Å¾Ã‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¾Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¾ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬ ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â‚¬Å¾Ã‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¦ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Â¦Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬ ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â‚¬Å¾Ã‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¾Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Â¦Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬ ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â‚¬Å¾Ã‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Â¦Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€šÃ‚Â¦ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Â¦Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬ ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â‚¬Å¾Ã‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¦ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Â¦Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬ ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â‚¬Å¾Ã‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¾Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Â¦Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€šÃ‚Â¦ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬ ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â‚¬Å¾Ã‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¦ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Â¦Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬ ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â‚¬Å¾Ã‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¾Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¾ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬ ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â‚¬Å¾Ã‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¦ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Â¦Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬ ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â‚¬Å¾Ã‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¾Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Â¦Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬ ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â‚¬Å¾Ã‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Â¦Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€šÃ‚Â¦ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Â¦Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬ ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â‚¬Å¾Ã‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¦ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Â¦Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¾ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬ ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â‚¬Å¾Ã‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¾Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Â¦Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€šÃ‚Â¦ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬ ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬ÃƒÂ¢Ã¢â‚¬Å¾Ã‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¦ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Â¦Ãƒâ€šÃ‚Â¡ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢s completion of recycling, reprocessing, treatment, or disposal of the hazardous by receiving a certification of completion issued by the designated waste treater with a photocopy of the 6th copy of the manifest attached?', '2022-10-16 12:22:49'),
(70, 24, 'Chapter 7.1', 'Hazardous Waste Record (Online)?', '2022-10-16 12:22:49'),
(71, 24, 'Chapter 7.1', 'Has the generator paid the corresponding fees upon receipt of notification via email (get copy of OR)?', '2022-10-16 12:22:49'),
(72, 24, 'Chapter 7.1', 'Does the generator have the copy of Notice of Acceptance from the EMB-RO notifying the approval of their application?', '2022-10-16 12:22:49');

-- --------------------------------------------------------

--
-- Table structure for table `cir_hwm_types`
--

CREATE TABLE `cir_hwm_types` (
  `id` int(11) NOT NULL,
  `cir_hwm_id` int(11) DEFAULT NULL,
  `waste_generating` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `type_hazwaste` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `quantity` float DEFAULT NULL,
  `unit` varchar(30) COLLATE utf8_unicode_ci DEFAULT NULL,
  `date_updated` datetime DEFAULT NULL,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cir_wqm`
--

CREATE TABLE `cir_wqm` (
  `cir_id` int(11) NOT NULL,
  `establishment_id` int(11) DEFAULT NULL,
  `date_inspection` datetime DEFAULT NULL,
  `poi_verify_accuracy` int(11) DEFAULT NULL,
  `poi_verify_pmpin_app` int(11) DEFAULT NULL,
  `poi_verify_pmpin_app_status` varchar(10) COLLATE utf8_unicode_ci DEFAULT NULL,
  `poi_verify_waste_id_reg` int(11) DEFAULT NULL,
  `poi_verify_waste_id_reg_status` varchar(10) COLLATE utf8_unicode_ci DEFAULT NULL,
  `poi_verify_waste_transport_reg` int(11) DEFAULT NULL,
  `poi_verify_waste_transport_reg_status` varchar(10) COLLATE utf8_unicode_ci DEFAULT NULL,
  `poi_verify_waste_tsd_reg` int(11) DEFAULT NULL,
  `poi_verify_waste_tsd_reg_status` varchar(10) COLLATE utf8_unicode_ci DEFAULT NULL,
  `poi_verify_operate` int(11) DEFAULT NULL,
  `poi_verify_operate_status` varchar(10) COLLATE utf8_unicode_ci DEFAULT NULL,
  `poi_verify_dis_permit` int(11) DEFAULT NULL,
  `poi_verify_dis_permit_status` varchar(10) COLLATE utf8_unicode_ci DEFAULT NULL,
  `poi_verify_others` int(11) DEFAULT NULL,
  `poi_verify_others_name` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `poi_verify_others_status` varchar(10) COLLATE utf8_unicode_ci DEFAULT NULL,
  `poi_determine_comp_stat` int(11) DEFAULT NULL,
  `poi_investigate_comm_comp` int(11) DEFAULT NULL,
  `poi_status_vol_commt` int(11) DEFAULT NULL,
  `poi_status_industrial_ecowatch` int(11) DEFAULT NULL,
  `poi_status_pepp` int(11) DEFAULT NULL,
  `poi_status_pab` int(11) DEFAULT NULL,
  `poi_status_others` int(11) DEFAULT NULL,
  `poi_status_others_name` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `poi_others` int(11) DEFAULT NULL,
  `poi_others_name` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `poi_ncp` varchar(40) COLLATE utf8_unicode_ci DEFAULT NULL,
  `poi_position` varchar(30) COLLATE utf8_unicode_ci DEFAULT NULL,
  `water_sources` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `wastewater_sources` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `quality_abstracted` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `have_wwtp` tinyint(1) DEFAULT NULL,
  `wwtp_type` varchar(40) COLLATE utf8_unicode_ci DEFAULT NULL,
  `wwtp_installed_date` date DEFAULT NULL,
  `wwtp_capacity` varchar(15) COLLATE utf8_unicode_ci DEFAULT NULL,
  `wwtp_cost` float DEFAULT NULL,
  `wwtp_annual_cost` float DEFAULT NULL,
  `wwtp_discharge_location` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `wwtp_device_used` varchar(10) COLLATE utf8_unicode_ci DEFAULT NULL,
  `wwtp_device_used_others` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `wwtp_fr_influent` varchar(15) COLLATE utf8_unicode_ci DEFAULT NULL,
  `wwtp_fr_effluent` varchar(15) COLLATE utf8_unicode_ci DEFAULT NULL,
  `wwtp_fr_others` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `components_primary` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `components_biological` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `components_chemical` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `components_others` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `wwtp_condition` varchar(30) COLLATE utf8_unicode_ci DEFAULT NULL,
  `wwtp_under_construction` tinyint(1) DEFAULT NULL,
  `condition_reported` tinyint(1) DEFAULT NULL,
  `system_under_construction` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `system_estimated_date` date DEFAULT NULL,
  `system_treatment` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `no1_sampling_station` varchar(30) COLLATE utf8_unicode_ci DEFAULT NULL,
  `no1_sampling_time` time DEFAULT NULL,
  `no1_sample_type` varchar(30) COLLATE utf8_unicode_ci DEFAULT NULL,
  `no1_result_analysis` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `no2_sampling_station` varchar(30) COLLATE utf8_unicode_ci DEFAULT NULL,
  `no2_sampling_time` time DEFAULT NULL,
  `no2_sample_type` varchar(30) COLLATE utf8_unicode_ci DEFAULT NULL,
  `no2_result_analysis` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `info_date_sampling` date DEFAULT NULL,
  `info_sampling_station` varchar(30) COLLATE utf8_unicode_ci DEFAULT NULL,
  `info_sampling_time` time DEFAULT NULL,
  `info_sample_type` varchar(30) COLLATE utf8_unicode_ci DEFAULT NULL,
  `info_result_analysis` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `summary_findings` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `other_observations` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `attachements` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `remarks` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `documents_reviewed` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `inspector_status` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `chief_status` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `chief_emed_status` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `stage` int(11) DEFAULT NULL,
  `status` varchar(20) COLLATE utf8_unicode_ci DEFAULT NULL,
  `inspector_id` int(11) DEFAULT NULL,
  `inspector2_id` int(11) DEFAULT NULL,
  `inspector_approved` int(11) DEFAULT NULL,
  `awecmes_chief_approved` int(11) DEFAULT NULL,
  `awecmes_chief_emed_approved` int(11) DEFAULT NULL,
  `approval_1` int(11) DEFAULT NULL,
  `approval_2` int(11) DEFAULT NULL,
  `history_logs` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `date_updated` datetime DEFAULT NULL,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cir_wqm_permits`
--

CREATE TABLE `cir_wqm_permits` (
  `id` int(11) NOT NULL,
  `cir_wqm_id` int(11) DEFAULT NULL,
  `permit_id` int(11) DEFAULT NULL,
  `permit_name` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `date_issue` date DEFAULT NULL,
  `expiry_date` date DEFAULT NULL,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `environmental_law`
--

CREATE TABLE `environmental_law` (
  `id` int(11) NOT NULL,
  `law` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `environmental_law`
--

INSERT INTO `environmental_law` (`id`, `law`, `date_created`) VALUES
(1, 'PD 1586', '2022-10-16 12:22:49'),
(2, 'RA 6969', '2022-10-16 12:22:49'),
(3, 'RA 8749', '2022-10-16 12:22:49'),
(4, 'RA 9275', '2022-10-16 12:22:49'),
(5, 'RA 9003', '2022-10-16 12:22:49'),
(6, 'Pollution Control', '2022-10-16 12:22:49'),
(7, 'Self-Monitoring', '2022-10-16 12:22:49'),
(8, 'DAO 2005-10\nRule 13.1', '2022-10-16 12:22:49'),
(9, 'DAO 2005-10\nRule 14.1', '2022-10-16 12:22:49'),
(10, 'DAO 2005 ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬ ÃƒÂ¢Ã¢â€š', '2022-10-16 12:22:49'),
(11, 'DAO 2005- 10 Rule 14.9', '2022-10-16 12:22:49'),
(12, 'DAO 2005- 10 Rule 14.11', '2022-10-16 12:22:49'),
(13, 'DAO 2005- 10 Rule 14.11', '2022-10-16 12:22:49'),
(14, 'DAO 2005- 10 Rule 14.16', '2022-10-16 12:22:49'),
(15, 'DAO 1990- 35 Sec. 4-6', '2022-10-16 12:22:49'),
(16, 'DAO 1990- 25 Sec. 8', '2022-10-16 12:22:49'),
(17, 'DAO 1990- 35 Sec. 9', '2022-10-16 12:22:49'),
(18, 'DAO 1990- 35 Sec. 10', '2022-10-16 12:22:49'),
(19, 'Other Requirements', '2022-10-16 12:22:49'),
(20, 'DAO 2004-26', '2022-10-16 12:22:49'),
(21, 'DAO 2000-81', '2022-10-16 12:22:49'),
(22, 'EMB Memorandum Circulars', '2022-10-16 12:22:49'),
(23, 'For Facilities Engaged with Consent Agreement', '2022-10-16 12:22:49'),
(24, 'DAO 2013-22', '2022-10-16 12:22:49'),
(25, 'DAO 2003-30', '2022-10-16 12:22:49');

-- --------------------------------------------------------

--
-- Table structure for table `establishment`
--

CREATE TABLE `establishment` (
  `establishment_id` int(11) NOT NULL,
  `assigned_inspector_id` int(11) DEFAULT NULL,
  `name` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `proponent` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `department_id` int(11) DEFAULT NULL,
  `province` int(11) DEFAULT NULL,
  `municipality` int(11) DEFAULT NULL,
  `district` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `barangay` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `psic_code` int(11) DEFAULT NULL,
  `product_name` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `longitude` double DEFAULT NULL,
  `latitude` double DEFAULT NULL,
  `nature_business` int(11) DEFAULT NULL,
  `year_stablished` year(4) DEFAULT NULL,
  `operating_hours_hour` int(11) DEFAULT NULL,
  `operating_days_week` int(11) DEFAULT NULL,
  `operating_days_year` int(11) DEFAULT NULL,
  `name_contact_person` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `position_contact_person` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `name_managing_head` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `name_pco` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `pco_accreditation_no` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `no_personnel` int(11) DEFAULT NULL,
  `pco_effectivity_date` date DEFAULT NULL,
  `phone_no` bigint(15) DEFAULT NULL,
  `email_address` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `status` varchar(30) COLLATE utf8_unicode_ci DEFAULT '1',
  `date_updated` datetime DEFAULT NULL,
  `date_created` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `establishment`
--

INSERT INTO `establishment` (`establishment_id`, `assigned_inspector_id`, `name`, `proponent`, `department_id`, `province`, `municipality`, `district`, `barangay`, `psic_code`, `product_name`, `longitude`, `latitude`, `nature_business`, `year_stablished`, `operating_hours_hour`, `operating_days_week`, `operating_days_year`, `name_contact_person`, `position_contact_person`, `name_managing_head`, `name_pco`, `pco_accreditation_no`, `no_personnel`, `pco_effectivity_date`, `phone_no`, `email_address`, `status`, `date_updated`, `date_created`) VALUES
(1, 78, 'Azarias Pharmaceutical Laboratories Inc.', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:08'),
(2, 78, 'Baldo Merchandising And Miki Factory', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:08'),
(3, 78, 'Benjie\'s Diesel Station', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:09'),
(4, 78, 'Benry Fuel Enterprise', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:09'),
(5, 78, 'Best Print Finishing Corporation', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:09'),
(6, 78, 'Big-e Food Corp.', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:09'),
(7, 78, 'B-mirk Enterprises Corporation', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:09'),
(8, 78, 'Corvi Steam Laundry', NULL, 1, 5, 86, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:09'),
(9, 78, 'Holy Angel University', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:09'),
(10, 78, 'Honda Clark Angeles City-clark', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:09'),
(11, 78, 'Horizon Tower 1 / Projectxasia Corp.', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:09'),
(12, 78, 'Hotel Vanna', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:09'),
(13, 78, 'Ideal Fashion, Incorporated', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:09'),
(14, 78, 'L.v. Samson Gasoline Station', NULL, 1, 3, 40, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:09'),
(15, 78, 'Libtra Corporation', NULL, 1, 3, 40, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:09'),
(16, 78, 'Liway Farm', NULL, 1, 3, 40, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:09'),
(17, 78, 'Luke One Thirty Seven Agri Farm', NULL, 1, 3, 40, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:09'),
(18, 78, 'Manuel Valmadrid Farm', NULL, 1, 3, 40, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:09'),
(19, 78, 'Phelps Dodge (phils.) Energy Prod., Corp.', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:09'),
(20, 78, 'Phoenix Gasoline Station', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:09'),
(21, 78, 'Pilmico Animal Nutrition Corporation - Tarlac City', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:09'),
(22, 78, 'Pilmico Animal Nutrition Corporation - Growing Finishing 11', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:09'),
(23, 78, 'Power Venture Entp.', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:09'),
(24, 78, 'Primestocks Chemical Corporation', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:09'),
(25, 78, 'Puregold Camalig', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:09'),
(26, 78, 'Qualiblend Inc.', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:09'),
(27, 78, 'Smart Communications, Inc - Lubao Tp - Del Carmen Cell Site', NULL, 1, 5, 84, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:09'),
(28, 78, 'Smart Communications, Inc - Lubao Tp - San Anton Cell Site', NULL, 1, 5, 84, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:09'),
(29, 78, 'Smart Communications, Inc. (mining Angeles City)', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:09'),
(30, 78, 'Smart Communications, Inc. (ninoy Aquino Ave., Cfz)', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:09'),
(31, 78, 'Smart Communications, Inc. (pilte Clark, Cfz)', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:09'),
(32, 78, 'Smart Communications, Inc-angeles City2 - Cutcut Cell Site', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:10'),
(33, 78, 'Strongforth Limestone Corp.', NULL, 1, 3, 43, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:10'),
(34, 78, 'The Casobey Enterprises & Gasoline Station', NULL, 1, 3, 43, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:10'),
(35, 78, 'Triple Rrrj Piggery', NULL, 1, 5, 84, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:10'),
(36, 78, 'Tryco Pharmaceutical Corporation', NULL, 1, 3, 43, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:10'),
(37, 78, 'Vrock Corporation', NULL, 1, 3, 43, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:10'),
(38, 78, 'Wealthcore Hatchery Enterprise Inc.', NULL, 1, 3, 43, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:10'),
(39, 97, '310 Construction Specialist Corporation', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:10'),
(40, 97, '3tlj Ricemill', NULL, 7, 3, 24, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:10'),
(41, 97, 'Agri Asia Farm Dev. Inc. (formerly Lb Farm)', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:10'),
(42, 97, 'Angelou Ricemill', NULL, 7, 3, 24, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:10'),
(43, 97, 'Arijhon Backyard Piggery Farm', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:10'),
(44, 97, 'Asd Farm 2', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:10'),
(45, 97, 'Asm Ricemill (main)', NULL, 7, 3, 24, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:10'),
(46, 97, 'Balagtas Heights Housing Project-nha', NULL, 7, 3, 22, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:10'),
(47, 97, 'Beatrix Farm Corp.', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:10'),
(48, 97, 'Cdm Backyard Piggery Farm', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:10'),
(49, 97, 'Century 21 Petron Service Station', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:10'),
(50, 97, 'Ckm Farm', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:10'),
(51, 97, 'D. Mendoza Farm', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:10'),
(52, 97, 'De Mesa Backyard Piggery Farm 1', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:10'),
(53, 97, 'De Mesa Backyard Piggery Farm 2', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:10'),
(54, 97, 'Fidelis Ricemill', NULL, 7, 3, 24, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:10'),
(55, 97, 'Flying Horse Ricemiller Ii', NULL, 7, 3, 24, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:10'),
(56, 97, 'Francisco Farm 2', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:10'),
(57, 97, 'Freedom To Build, Inc.', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:10'),
(58, 97, 'Gerjen Special Chicharon Inc.', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:10'),
(59, 97, 'Globe Telecom, Inc. - Turo, Bocaue, Bulacan', NULL, 7, 3, 24, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:10'),
(60, 97, 'Globe Telecom, Inc.- Duhat, Bocaue, Bulacan', NULL, 7, 3, 24, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:10'),
(61, 97, 'Golden 5 Star Food Mfg. Inc.', NULL, 7, 3, 22, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:10'),
(62, 97, 'Goldrush Ricemill Iii', NULL, 7, 3, 22, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:10'),
(63, 97, 'Hoggs Multiplier Inc.', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:10'),
(64, 97, 'Honeybee Ricemill', NULL, 7, 3, 24, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:11'),
(65, 97, 'Hypergreen Energy Corp.', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:11'),
(66, 97, 'Ken Juat Farm', NULL, 7, 3, 24, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:11'),
(67, 97, 'Kfc Petron Nlt', NULL, 7, 3, 24, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:11'),
(68, 97, 'Kfc Shell Nlt', NULL, 7, 3, 22, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:11'),
(69, 97, 'L. Adriano\'s Dressing Plant', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:11'),
(70, 97, 'La Primera Pollo Inc.', NULL, 7, 3, 22, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:11'),
(71, 97, 'Lbb Ricemill', NULL, 7, 3, 24, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:11'),
(72, 97, 'Lindemer Feedmill', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:11'),
(73, 97, 'Lipa Quality Control Center', NULL, 7, 3, 24, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:11'),
(74, 97, 'London Industrial Products, Inc.', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:11'),
(75, 97, 'M Power Gas Station', NULL, 7, 3, 24, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:11'),
(76, 97, 'Manggahan Bounty Farm, Inc.', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:11'),
(77, 97, 'Manggahan Poultry Farm, Inc.', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:11'),
(78, 97, 'Mannycel 2 Camille Ricemill', NULL, 7, 3, 22, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:11'),
(79, 97, 'Marby Food Ventures, Corp.', NULL, 7, 3, 25, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:11'),
(80, 97, 'Marshall Poultry Farm, Inc.', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:11'),
(81, 97, 'Mas Farm', NULL, 7, 3, 24, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:11'),
(82, 97, 'Maunlad Ricemill Corp.', NULL, 7, 3, 22, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:11'),
(83, 97, 'Metro Oil Subic Inc.', NULL, 7, 3, 22, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:11'),
(84, 97, 'Mm Fortune Property Management Inc.', NULL, 7, 3, 22, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:11'),
(85, 97, 'Natsu No Basho Summer Place', NULL, 7, 3, 25, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:11'),
(86, 97, 'Nicamark Ricemill', NULL, 7, 3, 22, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:11'),
(87, 97, 'Pascual Laboratories Inc.', NULL, 7, 3, 22, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:11'),
(88, 97, 'Pilipinas Yes Food Intl. Inc.', NULL, 7, 3, 22, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:11'),
(89, 97, 'Porciuncula Farm', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:11'),
(90, 97, 'Ptt Philippines Corp. (diversion)', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:11'),
(91, 97, 'Reysan Farm 2', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:11'),
(92, 97, 'Ricce Ricemill', NULL, 7, 3, 24, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:12'),
(93, 97, 'Rkr Ricemill Main', NULL, 7, 3, 24, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:12'),
(94, 97, 'Rmt Ricemill', NULL, 7, 3, 24, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:12'),
(95, 97, 'Saffron Hills', NULL, 7, 3, 24, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:12'),
(96, 97, 'Sagittarius Ricemill (formerly Tita Neneng Ricemill)', NULL, 7, 3, 22, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:12'),
(97, 97, 'Santos Ricemill', NULL, 7, 3, 24, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:12'),
(98, 97, 'Smart Communications, Inc.- Lalakhan, Sta Maria', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:12'),
(99, 97, 'Smart Communications, Inc.- Mag-asawang Sapa, Sta Maria, Bulacan', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:12'),
(100, 97, 'Smart Communications, Inc.- Pulong Buhangin, Sta Maria', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:12'),
(101, 97, 'Smart Communications, Inc.-partida, (sta Maria Ã¢â‚¬â€œ Norzagaray Bdry.), Norzagaray', NULL, 7, 3, 34, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:12'),
(102, 97, 'Smart Communications, Inc.-sto Tomas, Sta Maria', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:12'),
(103, 97, 'St. Martha Estate Homes / Baque Corp.', NULL, 7, 3, 24, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:12'),
(104, 97, 'Stam Dressing And Further Processing Plant', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:12'),
(105, 97, 'Sts Ventures Inc. (feedmill)', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:12'),
(106, 97, 'Sts Ventures Inc.- Hatchery', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:12'),
(107, 97, 'Suidae Livestock Dev\'t Corp.', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:12'),
(108, 97, 'Superland Farms And Resources Corp.', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:12'),
(109, 97, 'Teewee Steel Corp.', NULL, 7, 3, 24, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:12'),
(110, 97, 'Thick And Thin Agri Products Inc.', NULL, 7, 3, 24, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:12'),
(111, 97, 'Triple M Ricemill', NULL, 7, 3, 22, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:12'),
(112, 97, 'Villa Zaragoza', NULL, 7, 3, 24, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:12'),
(113, 97, 'Wealthcore Hatchery Ent.', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:12'),
(114, 97, 'Winsome Development Corp. Waltermart Center Sta Maria', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:12'),
(115, 138, 'Baloc Gasoline Station', NULL, 11, 4, 73, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:12'),
(116, 138, 'Bulk Lpg Enterprises', NULL, 11, 4, 73, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:12'),
(117, 138, 'Castellano Shell', NULL, 11, 4, 70, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:12'),
(118, 138, 'Companiero Siete 1 (csi-1)', NULL, 11, 4, 70, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:12'),
(119, 138, 'Dredging And Desilting Project', NULL, 11, 4, 68, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:12'),
(120, 138, 'Establishment Of Livestock And Poultry Facility', NULL, 11, 4, 73, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:12'),
(121, 138, 'Gasoline Station', NULL, 11, 4, 70, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:12'),
(122, 138, 'Globe Telecom (gapan-lacson Lot)', NULL, 11, 4, 70, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:12'),
(123, 138, 'Junlen Funeral Homes', NULL, 11, 4, 70, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:13'),
(124, 138, 'Kamotex Co. Inc', NULL, 11, 4, 70, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:13'),
(125, 138, 'Little Port ResortÃ‚ Ã‚ ', NULL, 11, 5, 98, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:13'),
(126, 138, 'M.m. Ortiz Luis Livestock Farm', NULL, 11, 4, 68, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:13'),
(127, 138, 'Proposed Water Supply System  (casculan)', NULL, 11, 4, 73, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:13'),
(128, 138, 'Rum Agri-ventures Inc.', NULL, 11, 4, 70, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:13'),
(129, 84, 'Baliuag District Hospital', NULL, 2, 3, 23, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:13'),
(130, 84, 'Camp Aquino Station Hospital', NULL, 2, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:13'),
(131, 84, 'D. Cunanan Laboratory & Diagnostic Center', NULL, 2, 4, 68, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:13'),
(132, 84, 'De Jesus Gen. Hospital', NULL, 2, 3, 23, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:13'),
(133, 84, 'Divine Mercy Hospital', NULL, 2, 6, 100, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:13'),
(134, 84, 'Domingo B. Flores District Hospital/ Macabebe District Hospital', NULL, 2, 5, 86, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:13'),
(135, 84, 'Dr. Emigdio C. Cruz Sr. District Hospital', NULL, 2, 5, 79, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:13'),
(136, 84, 'Dr. Florentino C. Doble Memorial Hospital (formerly Kainomayan Primary Hospital)', NULL, 2, 7, 117, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:13'),
(137, 84, 'Dr. Gloria D. Lacson General Hospital', NULL, 2, 4, 70, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:13'),
(138, 84, 'Dr. Wilfredo G. Cortez Hospital Inc.', NULL, 2, 5, 79, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:13'),
(139, 84, 'Gilbert O. Teodoro Memorial Hospital', NULL, 2, 6, 101, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:13'),
(140, 84, 'Gonzales General Hospital Inc.', NULL, 2, 4, 70, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:13'),
(141, 84, 'Graman Medical & Maternity Hospital', NULL, 2, 3, 31, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:13'),
(142, 84, 'Heart Of Jesus Hospital', NULL, 2, 4, 69, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:13'),
(143, 84, 'Hi Precision Diagnostics', NULL, 2, 3, 23, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:13'),
(144, 84, 'Hi-precision Diagnostic Center-cabanatuan City (north Star Medical, Inc.)', NULL, 2, 4, 47, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:13'),
(145, 84, 'Holistic Care General Hospital', NULL, 2, 3, 41, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:13'),
(146, 84, 'Holy Trinity General Hospital', NULL, 2, 5, 79, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:13'),
(147, 84, 'Jacob Diagnostic Lab.', NULL, 2, 6, 100, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:13'),
(148, 84, 'Kairos Maternity & General Hospital', NULL, 2, 3, 41, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:13'),
(149, 84, 'Lingap Specialty Hospital', NULL, 2, 5, 79, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:13'),
(150, 84, 'Luis Tirso M Rivilla General Hospital/paniqui General Hospital', NULL, 2, 6, 108, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:13'),
(151, 84, 'Mabalacat District Hospital', NULL, 2, 5, 85, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:13'),
(152, 84, 'Marcelo Hospital Of Baliwag, Inc.', NULL, 2, 3, 23, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:13'),
(153, 84, 'Medtrust Diagnostic Laboratory & Pharmacy', NULL, 2, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:13'),
(154, 84, 'Metro San Jose Imaging & Diagnostic Center', NULL, 2, 3, 41, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:13'),
(155, 84, 'Mikrolab Diagnostic Laboratory & Health Clinic', NULL, 2, 4, 47, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:14'),
(156, 84, 'Mother & Child General Hospital', NULL, 2, 7, 123, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:14'),
(157, 84, 'Nueva Ecija Doctors Hospital Inc.', NULL, 2, 4, 47, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:14'),
(158, 84, 'Ofelia L. Mendoza Maternity & General Hospital (liang) (formerly San Roque Hospital)', NULL, 2, 3, 31, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:14'),
(159, 84, 'Ofelia Mendoza Maternity And General Hospital (mojon)', NULL, 2, 3, 31, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:14'),
(160, 84, 'Ospital Ning Capas', NULL, 2, 6, 102, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:14'),
(161, 84, 'Our Lady Of Rosary Hospital, Inc.', NULL, 2, 5, 86, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:14'),
(162, 84, 'Parian Diagnostic Laboratory (eastgate)', NULL, 2, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:14'),
(163, 84, 'Qualimed Diagnostic Laboratory', NULL, 2, 7, 121, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:14'),
(164, 84, 'R. De C. Galvez Medical Center', NULL, 2, 3, 40, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:14'),
(165, 84, 'R.a.c.h.f. Diagnostic Laboratory (health First)', NULL, 2, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:14'),
(166, 84, 'Ramos General Hospital (ctr Medical & Technological Services Corp.)', NULL, 2, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:14'),
(167, 84, 'Reign Diagnostic Laboratory', NULL, 2, 6, 102, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:14'),
(168, 84, 'Ricardo P. Rodriguez Memorial Hospital (annex Specialty Hospital)', NULL, 2, 5, 80, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:14'),
(169, 84, 'Ridon\'s St. Jude Medical Center', NULL, 2, 7, 123, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:14'),
(170, 84, 'Romel Cruz Hospital', NULL, 2, 3, 31, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:14'),
(171, 84, 'Sacred Heart Hospital Of Malolos, Inc.', NULL, 2, 3, 31, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:14'),
(172, 84, 'Salvador Gen. Hospital', NULL, 2, 6, 101, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:14'),
(173, 84, 'San Jose City General Hospital', NULL, 2, 4, 69, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:14'),
(174, 84, 'Santa Elena Diagnostic Center (baliuag Branch)', NULL, 2, 3, 23, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:14'),
(175, 84, 'Santa Elena Diagnostic Center (cabanatuan-main)', NULL, 2, 4, 47, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:14'),
(176, 84, 'Talon General Hospital', NULL, 2, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:14'),
(177, 84, 'Tiglao Medical Center Foundation Inc. (tiglao General Hospital)', NULL, 2, 5, 85, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:14'),
(178, 84, 'Tucay Multi-specialty Hospital Project', NULL, 2, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:14'),
(179, 84, 'Wesleyan University - Philippines Hospital', NULL, 2, 4, 47, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:14'),
(180, 137, 'A & G Farm', NULL, 1, 3, 36, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:14'),
(181, 137, 'Advance Feeds', NULL, 1, 3, 36, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:14'),
(182, 137, 'Alhamaris Farm', NULL, 1, 6, 110, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:14'),
(183, 137, 'Alpha Alleanza Manufacturing Inc', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:14'),
(184, 137, 'Angel Wheel Inc', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:15'),
(185, 137, 'Arkony Trading', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:15'),
(186, 137, 'Asia King Plastic International Corporation', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:15'),
(187, 137, 'Bespoke Furniture Manufacturing & Restoration Inc.', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:15'),
(188, 137, 'Best Integrated Gas Inc.', NULL, 1, 6, 109, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:15'),
(189, 137, 'Beyond Infinity Connection Philippines Inc.', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:15'),
(190, 137, 'Burger King Clark Center', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:15'),
(191, 137, 'Calfurn Manufacturing Philippines, Inc.', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:15'),
(192, 137, 'Estern Petroleum Corporation Gasoline Station Apalit Branch', NULL, 1, 5, 78, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:15'),
(193, 137, 'Far East Alcohol Corporation', NULL, 1, 5, 78, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:15'),
(194, 137, 'Gewinn Enterprises Corporation', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:15'),
(195, 137, 'Gipicom Plastic Industries', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:15'),
(196, 137, 'Global Pacific Ware Manufacturing Corp.', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:15'),
(197, 137, 'Globe Telecom Inc. (bahay Pare, Meycauayan)', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:15'),
(198, 137, 'Globe Telecom Inc. (san Vicente, Apalit)', NULL, 1, 5, 78, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:15'),
(199, 137, 'Globe Telecom, Inc. (tarlacmabini Lot)', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:15'),
(200, 137, 'Golden Acres Farm Inc.', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:15'),
(201, 137, 'Golden Mountain Farm Inc.', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:15'),
(202, 137, 'Goldi-lion Agricultural Development', NULL, 1, 6, 109, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:15'),
(203, 137, 'Greenerland Agro Inc.', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:15'),
(204, 137, 'H D E C - Megawide - Dong Ah Joint Venture ( H M D J V)', NULL, 1, 5, 78, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:15'),
(205, 137, 'Jads Poultry Farm', NULL, 1, 3, 42, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:15'),
(206, 137, 'Kee-na Poultry Farm', NULL, 1, 3, 42, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:15'),
(207, 137, 'Lserve Gasoline Station, Salapungan', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:15'),
(208, 137, 'Mab Farm', NULL, 1, 3, 42, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:15'),
(209, 137, 'Mansfield Residence', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:15'),
(210, 137, 'Marquee Place Homeowners\' Association, Inc.', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:15'),
(211, 137, 'Matam-ih Authentic Kapampangan Cuisine & Gen. Mdse. Inc', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:15'),
(212, 137, 'Mcdonald\'s Angeles City Intersection', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:15'),
(213, 137, 'Mcm Gasoline Filling Station', NULL, 1, 3, 42, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:15'),
(214, 137, 'Mgct Rice Mill', NULL, 1, 6, 109, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:15'),
(215, 137, 'Naellsons Poultry Farm', NULL, 1, 3, 42, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:15'),
(216, 137, 'Philpackaging Corporatiion', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:15'),
(217, 137, 'Pl Aguila Manufacturing Incorporated', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:15'),
(218, 137, 'Precisione International Research And Diagnostic Laboratory, Inc.', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:16'),
(219, 137, 'Psp Aqua Resources Inc.', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:16'),
(220, 137, 'Smart Communications, Inc. (palasan, Obando)', NULL, 1, 3, 35, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:16'),
(221, 137, 'Smart Communications, Inc. (paliwas, Obando)', NULL, 1, 3, 35, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:16'),
(222, 137, 'Tarlac 2 Solar Storage Plant Project', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:16'),
(223, 137, 'Tarlac City Septage Treatment Plant', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:16'),
(224, 137, 'Tarlac City Water District - Getha Pumping Station', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:16'),
(225, 137, 'Tarlac City Water District - Lazatin Pumping Station', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:16'),
(226, 139, '3jm Cattle Farm', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:16'),
(227, 139, '65 Golden Ventures Inc.', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:16'),
(228, 139, 'Adze Ents. Inc.', NULL, 7, 3, 22, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:16'),
(229, 139, 'Agro Trade Integrated Ventures Corporation', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:16'),
(230, 139, 'Alpha North Grains Enterprise (formerly Arrc Ricemill Corp.)', NULL, 7, 3, 22, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:16'),
(231, 139, 'Asa Color And Chemical Industries, Inc. - Plant Site', NULL, 7, 3, 24, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:16'),
(232, 139, 'Bel\'s Dressed Chicken', NULL, 7, 3, 22, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:16'),
(233, 139, 'Bypass Fuel Service Station', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:16'),
(234, 139, 'Cannon Textile Corp', NULL, 7, 3, 24, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:16'),
(235, 139, 'Cargill Baliuag Plant', NULL, 7, 3, 23, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:16'),
(236, 139, 'Cargill Pulilan Plant', NULL, 7, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:16');
INSERT INTO `establishment` (`establishment_id`, `assigned_inspector_id`, `name`, `proponent`, `department_id`, `province`, `municipality`, `district`, `barangay`, `psic_code`, `product_name`, `longitude`, `latitude`, `nature_business`, `year_stablished`, `operating_hours_hour`, `operating_days_week`, `operating_days_year`, `name_contact_person`, `position_contact_person`, `name_managing_head`, `name_pco`, `pco_accreditation_no`, `no_personnel`, `pco_effectivity_date`, `phone_no`, `email_address`, `status`, `date_updated`, `date_created`) VALUES
(237, 139, 'Chemical Research Products Industrial Sales Inc', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:16'),
(238, 139, 'Cool Waves & Water Park Resorts', NULL, 7, 3, 25, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:16'),
(239, 139, 'Cw Metal Recycling Inc.', NULL, 7, 3, 24, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:16'),
(240, 139, 'Cynthia Ricemill Ii', NULL, 7, 3, 24, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:16'),
(241, 139, 'Cynthia Ricemill Iii', NULL, 7, 3, 24, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:16'),
(242, 139, 'Dairy Processing Facility', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:16'),
(243, 139, 'Defu Food Products Manufacturing', NULL, 7, 3, 24, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:17'),
(244, 139, 'Dlc Fuel Service Station', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:17'),
(245, 139, 'Dynasty Ricemill', NULL, 7, 3, 22, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:17'),
(246, 139, 'Emperor\'s Feast Inc. Max Restaurant', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:17'),
(247, 139, 'Far East Broadcasting Co., Phils., Inc.', NULL, 7, 3, 24, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:17'),
(248, 139, 'Farmman Enterprises, Inc.', NULL, 7, 3, 21, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:17'),
(249, 139, 'Five Lou Piggery Farm', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:17'),
(250, 139, 'Flb Ricemill', NULL, 7, 3, 24, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:17'),
(251, 139, 'Globe Telecom Inc.-brgy. Gabriel, Sta Maria, Bulacan', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:17'),
(252, 139, 'Globe Telecom, Inc.- Pulong Gubat, Balagtas (ibaba), Bulacan', NULL, 7, 3, 22, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:17'),
(253, 139, 'Globe Telecom, Inc.-borol 1st, Balagtas (ibaba), Bulacan', NULL, 7, 3, 22, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:17'),
(254, 139, 'Globe Telecom, Inc.-san Juan, Balagtas (ibaba), Bulacan', NULL, 7, 3, 22, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:17'),
(255, 139, 'Goldrush Ricemill', NULL, 7, 3, 22, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:17'),
(256, 139, 'Goldrush Ricemill Ii', NULL, 7, 3, 22, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:17'),
(257, 139, 'Hans Stock Farm Incorporated', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:17'),
(258, 139, 'Hightension Industrial Corporation', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:17'),
(259, 139, 'Hi-top Fine Farms Corp.', NULL, 7, 3, 24, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:17'),
(260, 139, 'Holcim Philippines, Inc.', NULL, 7, 3, 34, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:17'),
(261, 139, 'Hypig Genetics Inc.', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:17'),
(262, 139, 'Hypig Genetics Inc. (holly Farm)', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:17'),
(263, 139, 'Infinite Quality Designs Center Inc.', NULL, 7, 3, 24, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:17'),
(264, 139, 'Jamboree Ricemill Corp', NULL, 7, 3, 24, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:17'),
(265, 139, 'Jess-nor Food Products And Meat Dealer', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:17'),
(266, 139, 'Joanne\'s Piggery Farm', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:17'),
(267, 139, 'Jonjing Food Products', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:17'),
(268, 139, 'Jova Ricemill', NULL, 7, 3, 22, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:17'),
(269, 139, 'Maunlad Ricemill Corp. (branch Ii)', NULL, 7, 3, 22, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:17'),
(270, 139, 'May Piggery Farm Phase 2', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:17'),
(271, 139, 'May Piggery Farm Phase I', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:17'),
(272, 139, 'Mcgills Chemical Corp.', NULL, 7, 3, 25, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:17'),
(273, 139, 'Monrich Piggery Farm', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:17'),
(274, 139, 'New Myrex Laboratories, Inc.', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:18'),
(275, 139, 'North Food Exchange', NULL, 7, 3, 22, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:18'),
(276, 139, 'Northco Petroleum, Incorporated', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:18'),
(277, 139, 'Northpoint Inc.,', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:18'),
(278, 139, 'Northwest Washing Provider Inc.', NULL, 7, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:18'),
(279, 139, 'Oink-oink Farm', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:18'),
(280, 139, 'Omg Ricemill', NULL, 7, 3, 22, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:18'),
(281, 139, 'Orange Fuel Inc. (san Jose)', NULL, 7, 3, 23, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:18'),
(282, 139, 'Oversea Warp Knitting Inc', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:18'),
(283, 139, 'Pidol Ricemill', NULL, 7, 3, 24, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:18'),
(284, 139, 'Polyfoam - Rgc International Corp', NULL, 7, 3, 38, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:18'),
(285, 139, 'Polytrade Sales And Services Inc.', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:18'),
(286, 139, 'Prime Coating & Chemical Inc.', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:18'),
(287, 139, 'Prime Flavors Company Inc.', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:18'),
(288, 139, 'Puregold Sta. Maria Supermarket', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:18'),
(289, 139, 'Qualitop Farm', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:18'),
(290, 139, 'Rrs Farm', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:18'),
(291, 139, 'Sapporo Products Incorporated', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:18'),
(292, 139, 'Spm Gasoline Station (shell Do Parada)', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:18'),
(293, 139, 'St. James Ricemill', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:18'),
(294, 139, 'Sta. Maria Industrial Park Corp', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:18'),
(295, 139, 'Sta. Maria Metals', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:18'),
(296, 139, 'Stanshaw Waste Management Inc', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:18'),
(297, 139, 'Stanshaw Waste Management Inc.', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:18'),
(298, 139, 'Stone Bridge Resort', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:18'),
(299, 139, 'Super Ceramics Mall Inc.', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:19'),
(300, 139, 'Supreme Hog Marketing Corporation', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:19'),
(301, 139, 'Triple \"e\" Ricemill', NULL, 7, 3, 24, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:19'),
(302, 139, 'Unioil Petroleum Philippines Inc. - Uniol Gasoline Station', NULL, 7, 3, 24, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:19'),
(303, 85, 'Accucare Diagnostic Center', NULL, 2, 3, 31, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:19'),
(304, 85, 'Accurate Medical Diagnostic Center (accumed) Inc. (mabalacat City)', NULL, 2, 5, 85, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:19'),
(305, 85, 'Ace Hub Medical Diagnostic Laboratory', NULL, 2, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:19'),
(306, 85, 'Amihan Medical Ventures, Inc. Ã¢â‚¬â€œ Hi-precision Diagnostics', NULL, 2, 3, 31, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:19'),
(307, 85, 'Apalit DoctorÃ¢â‚¬â„¢s Hospital Inc.', NULL, 2, 5, 78, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:19'),
(308, 85, 'Arayat Doctors Hospital', NULL, 2, 5, 79, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:19'),
(309, 85, 'Asccom-dlsumc Friendship Hospital', NULL, 2, 5, 78, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:19'),
(310, 85, 'Aurora Memorial Hospital', NULL, 2, 1, 1, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:19'),
(311, 85, 'Bongabon Dist. Hospital', NULL, 2, 4, 46, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:19'),
(312, 85, 'Candaba Municipal Infirmary', NULL, 2, 5, 81, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:19'),
(313, 85, 'Capas Medical Center (southern Tarlac Doctors Corporation)', NULL, 2, 6, 102, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:19'),
(314, 85, 'Central Luzon Doctor\'s Hospital Inc.', NULL, 2, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:19'),
(315, 85, 'Central Luzon State University Hospital', NULL, 2, 4, 71, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:19'),
(316, 85, 'Centralle Medical Diagnostics And Polyclinic (dau Branch)', NULL, 2, 5, 85, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:19'),
(317, 85, 'Cmp Diagnostics Inc.', NULL, 2, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:19'),
(318, 85, 'Commuserv Diagnostic Services', NULL, 2, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:19'),
(319, 85, 'Diaserv Diagnostic Laboratory', NULL, 2, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:19'),
(320, 85, 'Dr. M.v. Gallego Cabanatuan City General Hospital', NULL, 2, 4, 47, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:19'),
(321, 85, 'E.d. Lim Maternity & General Hospital', NULL, 2, 5, 78, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:19'),
(322, 85, 'Eduardo Joson Memorial Hospital', NULL, 2, 4, 47, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:19'),
(323, 85, 'Emilio G. Perez Memorial District Hospital', NULL, 2, 3, 30, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:19'),
(324, 85, 'First Quality Laboratory And Diagnostic Center (first Lab)', NULL, 2, 5, 91, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:19'),
(325, 85, 'Fort Magsaysay Army Station Hospital', NULL, 2, 4, 62, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:19'),
(326, 85, 'Gemini Diagnostic Laboratory', NULL, 2, 3, 23, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:19'),
(327, 85, 'Green City Medical Center', NULL, 2, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:19'),
(328, 85, 'Hi-precision Diagnostic Center-csfp (north Star Medical, Inc.)', NULL, 2, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:19'),
(329, 85, 'Htc Specialty Clinic & Diagnostic Laboratory', NULL, 2, 5, 95, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:19'),
(330, 85, 'Jecsons Medical Center', NULL, 2, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:19'),
(331, 85, 'Jesus The Good Shepherd Hospital', NULL, 2, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:20'),
(332, 85, 'Jose Songco Lapid District Hospital (formerly Porac District Hospital)', NULL, 2, 5, 91, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:20'),
(333, 85, 'Joseph Ray B Yang Cancer Institute', NULL, 2, 4, 47, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:20'),
(334, 85, 'Lab-jamm Diagnostic Laboratory', NULL, 2, 5, 85, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:20'),
(335, 85, 'Leonardo B. Manabat Sr. Hospital Inc.', NULL, 2, 5, 93, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:20'),
(336, 85, 'Lingap General Hospital', NULL, 2, 5, 79, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:20'),
(337, 85, 'Loving Mother General Hospital And Diagnostic Center, Inc', NULL, 2, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:20'),
(338, 85, 'Malolos San Vicente, Hospital', NULL, 2, 3, 31, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:20'),
(339, 85, 'Manabat Maternity & Gen. Hospital', NULL, 2, 5, 93, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:20'),
(340, 85, 'Marcelo-padilla Children\'s & Medical Hospital', NULL, 2, 3, 38, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:20'),
(341, 85, 'Maria Aurora Community Hospital', NULL, 2, 1, 7, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:20'),
(342, 85, 'Mary Immaculate Maternity And General Hospital, Inc', NULL, 2, 3, 31, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:20'),
(343, 85, 'Mateo-mabborang General Hospital (formerly Mateo Mabborang Medical Maternity And Childrens Hospital Inc.)', NULL, 2, 3, 30, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:20'),
(344, 85, 'Miraculous Faith Ultrasound & Diagnostic Center (balagtas)', NULL, 2, 3, 22, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:20'),
(345, 85, 'Mission Diagnostic Laboratory & Clinic', NULL, 2, 4, 64, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:20'),
(346, 85, 'Orani District Hospital', NULL, 2, 2, 17, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:20'),
(347, 85, 'Orion St. Michael Hospital Co.', NULL, 2, 2, 18, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:20'),
(348, 85, 'Our Lady Of Mercy General Hospital Co.', NULL, 2, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:20'),
(349, 85, 'Pampanga Premier Medical Center', NULL, 2, 5, 78, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:20'),
(350, 85, 'Premiere General Hospital Of Nueva Ecija', NULL, 2, 1, 1, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:20'),
(351, 85, 'Premiere Medical Center', NULL, 2, 4, 47, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:20'),
(352, 85, 'Quality Health Diagnostic & Medical Clinic, Inc.', NULL, 2, 5, 85, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:20'),
(353, 85, 'Reina Del Cielo Hospital (formerly San Diego Gen. Hospital)', NULL, 2, 3, 38, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:20'),
(354, 85, 'San Antonio Dist. Hospital', NULL, 2, 4, 67, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:20'),
(355, 85, 'St. Raphael Foundation Med Center', NULL, 2, 5, 85, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:20'),
(356, 85, 'Tarlac Provincial Hospital', NULL, 2, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:20'),
(357, 85, 'United Balagtas Doctor\'s Hospital Corp.', NULL, 2, 3, 22, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:20'),
(358, 140, 'Barbatos Ventures Corporation(vitarich Corporation., Chicken Dressing Plant)', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:20'),
(359, 140, 'Biotechjp Corp.', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:20'),
(360, 140, 'Bmc 888 Trading, Inc.', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:21'),
(361, 140, 'Bounty Farms Inc. San Pascual Layer Farm', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:21'),
(362, 140, 'Bounty Fresh Foods Inc. - Tangerine Farm', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:21'),
(363, 140, 'Bulacan Hjr International Corporation', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:21'),
(364, 140, 'Cablle Resources Phils Inc', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:21'),
(365, 140, 'Central Affirmative Company Inc.', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:21'),
(366, 140, 'Cesar Masalunga Poultry Farm', NULL, 1, 3, 34, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:21'),
(367, 140, 'Cesl Enterprises', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:21'),
(368, 140, 'Charoen Pokphand Foods Phil Corp.', NULL, 1, 3, 34, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:21'),
(369, 140, 'Impact Balibago Arts And Crafts', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:21'),
(370, 140, 'Iqor Philippines Inc. Clark 2', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:21'),
(371, 140, 'Iquor Philippines Inc. Site 1', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:21'),
(372, 140, 'Jad Saver\'s Development Co. Inc.', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:21'),
(373, 140, 'Jenra Grand Mall', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:21'),
(374, 140, 'Jollibee Macabebe', NULL, 1, 5, 86, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:21'),
(375, 140, 'Mared Rubber & Marketing Corp.', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:21'),
(376, 140, 'Mared Rubber & Marketing Corp. - Plant 2', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:21'),
(377, 140, 'Marilao Slaughterhouse', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:21'),
(378, 140, 'Markenburg International Food Corporation', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:21'),
(379, 140, 'Neutron Construction & Marketing Corp.', NULL, 1, 3, 40, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:21'),
(380, 140, 'One Vista Farm', NULL, 1, 3, 40, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:21'),
(381, 140, 'Pilmico Animal Nutrition Corporation - Growing Finishing 8', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:21'),
(382, 140, 'Pilmico Animal Nutrition Corporation - Growing Finishing 9', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:21'),
(383, 140, 'Pilmico Animal Nutrition Corporation - Poultry Layer Farm', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:21'),
(384, 140, 'Pldt-tarlac Exchange', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:21'),
(385, 140, 'Princess Kristine Sales Corporation', NULL, 1, 5, 86, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:21'),
(386, 140, 'Pro Pork Farm', NULL, 1, 3, 40, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:21'),
(387, 140, 'Puregold Macabebe', NULL, 1, 5, 86, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:21'),
(388, 140, 'Puregold San Ildefonso', NULL, 1, 3, 40, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:22'),
(389, 140, 'Raymund\'s Gold Smelting - Montaos', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:22'),
(390, 140, 'Raymund\'s Gold Smelting - Violeta', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:22'),
(391, 140, 'Rcd Integrated Farms, Inc.', NULL, 1, 3, 40, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:22'),
(392, 140, 'Semtro Corporation', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:22'),
(393, 140, 'Smart Communications, Inc- Malawak Cell Site', NULL, 1, 3, 26, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:22'),
(394, 140, 'Smart Communications, Inc. Pob. Macabebe', NULL, 1, 5, 86, NULL, 'San Gabriel Macabebe, Pampanga', 82, NULL, 120.6556741, 15.0672453, 116, 2016, 24, 7, 0, NULL, NULL, 'Emmanuel Argamosa', 'Aldrian Morales Briones', 'COA No. 16A-03-009', 0, '0000-00-00', 9199801457, 'ambriones@smart.com.ph', '1', '2022-08-25 06:47:54', '2022-07-02 19:04:22'),
(395, 140, 'Smart Communications, Inc-bonga Mayor,bustos Cell Site', NULL, 1, 3, 26, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:22'),
(396, 140, 'Smart Communications, Inc-bustos Cell Site', NULL, 1, 3, 26, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:22'),
(397, 140, 'Smart Communications, Inc-bustos-cambaog Cell Site', NULL, 1, 3, 26, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:22'),
(398, 140, 'Smart Communications, Inc-lawa Cell Site', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:22'),
(399, 140, 'Solfruits Inc.', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:22'),
(400, 140, 'Springside Residential Subdivision', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:22'),
(401, 140, 'Starline Gasoline Service Station', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:22'),
(402, 140, 'Steven Stanley Fast Food/mcdonald\'s Henson', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:22'),
(403, 140, 'Woodberry Resort & Events', NULL, 1, 3, 43, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:22'),
(404, 140, 'Zenith Farms, Inc', NULL, 1, 3, 43, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:22'),
(405, 96, '1200mw Coal-fired Power Plant Project', NULL, 6, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:22'),
(406, 96, '18-hole Golf Course Anvaya Cove Project', NULL, 6, 2, 16, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:22'),
(407, 96, 'Bataan Combined-cycle Power Plant Project', NULL, 6, 2, 9, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:22'),
(408, 96, 'Bataan-cavite Interlink Bridge (bcib) Project', NULL, 6, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:22'),
(409, 96, 'Camaya Golf Course Project (9- Holes)', NULL, 6, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:22'),
(410, 96, 'Gnpower Mariveles Energy Project (2x300mw Coal-fired Power Plant)\r\n\r\n1200mw Liquefied Natural Gas (lng)-fired Combined Cycle Power Plant\r\nGnpower 2x600mw Coal- Fired Power Plant Project (gmcp 2', NULL, 6, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:22'),
(411, 96, 'Petron Bataan Refinery Upgrade Project', NULL, 6, 2, 14, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:22'),
(412, 96, 'Ppdc Petrochemical Park', NULL, 6, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:22'),
(413, 96, 'Sisiman Aggregate Quarrying And Crushing Project', NULL, 6, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:22'),
(414, 96, 'Smc Limay 600 Mw Power Plant Project', NULL, 6, 2, 14, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:23'),
(415, 103, 'W.f Solomon Ricemill', NULL, 10, 7, 129, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:23'),
(416, 103, '2 & 2 Scuba Diving Resort, Corp.', NULL, 10, 7, 130, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:23'),
(417, 103, 'Aaw Subic Trading Corporation', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:23'),
(418, 103, 'Ab Square Farm, Poultry', NULL, 10, 7, 121, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:23'),
(419, 103, 'Abille Petron Gasoline Station', NULL, 10, 7, 128, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:23'),
(420, 103, 'Agra Gas Industrial Company, Inc.', NULL, 10, 7, 130, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:23'),
(421, 103, 'Agra Gas Industrial Company, Inc., Iba, National Highway', NULL, 10, 7, 121, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:23'),
(422, 103, 'Agra Gas Industrial Company, Inc., San Marcelino', NULL, 10, 7, 127, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:23'),
(423, 103, 'Amadel Poultry Farm', NULL, 10, 7, 121, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:23'),
(424, 103, 'Arrow 88 Gas Station Corporation', NULL, 10, 7, 118, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:23'),
(425, 103, 'Bcvalles Farm Corporation', NULL, 10, 7, 121, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:23'),
(426, 103, 'Beacon Marketing', NULL, 10, 7, 123, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:23'),
(427, 103, 'Bnw Gasoline Service Station', NULL, 10, 7, 120, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:23'),
(428, 103, 'Casulibay Trading', NULL, 10, 7, 129, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:23'),
(429, 103, 'Chowking Olongapo 18th St.', NULL, 10, 7, 123, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:23'),
(430, 103, 'Coto 3 Hydroelectric Power Plant', NULL, 10, 7, 122, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:23'),
(431, 103, 'Cpf Grow-out Farm (farm 2)', NULL, 10, 7, 118, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:23'),
(432, 103, 'Cresc Incorporated', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:23'),
(433, 103, 'Csi Warehouse Club Inc.', NULL, 10, 7, 121, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:23'),
(434, 103, 'Custodio\'s Place (cypres Beach Resort)', NULL, 10, 7, 123, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:23'),
(435, 103, 'Da Tian Shoes Inc.', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:23'),
(436, 103, 'Dabracz Corporation', NULL, 10, 7, 67, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:23'),
(437, 103, 'Dmci Holdings Inc./bolitoc Port Rehabilation Project', NULL, 10, 7, 129, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:23'),
(438, 103, 'Earthpro Machinery Phil. Ltd. Co.', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:23'),
(439, 103, 'Eastern Subic Fuel Depot Corporation', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:23'),
(440, 103, 'Five Ddm\'s Petroleum Station (ptt Castillejos)', NULL, 10, 7, 120, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:23'),
(441, 103, 'Harbor Point Mall', NULL, 10, 7, 123, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:23'),
(442, 103, 'Hokei Subic Corporation', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:23'),
(443, 103, 'Ipro Inc.', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:23'),
(444, 103, 'Its (subic Bay) Inc.', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:23'),
(445, 103, 'Jack Electronic Metal, Inc.', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:23'),
(446, 103, 'Jc Poultry Farm', NULL, 10, 7, 121, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:24'),
(447, 103, 'Jjb Aquafarm Resort', NULL, 10, 7, 120, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:24'),
(448, 103, 'Johnson Controls-hitachi Airconditioning Philippines Inc.', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:24'),
(449, 103, 'Jollibee Olongapo Triangle', NULL, 10, 7, 123, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:24'),
(450, 103, 'Jollibee Subic Lot 21', NULL, 10, 7, 123, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:24'),
(451, 103, 'Juken Sangyo Phils. Corp.', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:24'),
(452, 103, 'Kalayaan Petron Service Station', NULL, 10, 7, 123, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:24'),
(453, 103, 'Kaneou Global Environmental (phils) Inc.', NULL, 10, 7, 133, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:24'),
(454, 103, 'Koryo Subic Inc.', NULL, 10, 7, 123, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:24'),
(455, 103, 'Mabuhay Interflour Mill Inc.', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:24'),
(456, 103, 'Malik Subic Trading Corporation', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:24'),
(457, 103, 'Mcdonalds Magsaysay Ave', NULL, 10, 7, 123, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:24'),
(458, 103, 'Micro Base Transport Equipment Co. Inc.', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:24'),
(459, 103, 'N. Pacer Gen. Merchandise Aggregates Crushing', NULL, 10, 7, 122, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:24'),
(460, 103, 'Nabelin Subic Inc.', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:24'),
(461, 103, 'Nelmida Piggery Farm', NULL, 10, 7, 128, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:24'),
(462, 103, 'Northern Star Energy Corporation Olongapo', NULL, 10, 7, 121, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:24'),
(463, 103, 'Northern Star Energy Corporation Rizal Ave', NULL, 10, 7, 123, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:24'),
(464, 103, 'Ocean View Beach Resort', NULL, 10, 7, 123, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:24'),
(465, 103, 'One Subic Power Generation', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:24'),
(466, 103, 'One-petrol Corporation (flying V Inc.) El Kabayo', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:24'),
(467, 103, 'Orange Fuel Gasoline Station - Castillejos', NULL, 10, 7, 120, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:24'),
(468, 103, 'Petron Freeport Corporation Fuel Additives', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:24');
INSERT INTO `establishment` (`establishment_id`, `assigned_inspector_id`, `name`, `proponent`, `department_id`, `province`, `municipality`, `district`, `barangay`, `psic_code`, `product_name`, `longitude`, `latitude`, `nature_business`, `year_stablished`, `operating_hours_hour`, `operating_days_week`, `operating_days_year`, `name_contact_person`, `position_contact_person`, `name_managing_head`, `name_pco`, `pco_accreditation_no`, `no_personnel`, `pco_effectivity_date`, `phone_no`, `email_address`, `status`, `date_updated`, `date_created`) VALUES
(469, 103, 'Petron Service Station - Baretto', NULL, 10, 7, 123, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:24'),
(470, 103, 'Primer Jr Gasoline Station', NULL, 10, 7, 121, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:25'),
(471, 103, 'Ptt Philippines Corporation - Kalaklan', NULL, 10, 7, 123, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:25'),
(472, 103, 'Pundaquit Luxury Resort', NULL, 10, 7, 67, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:25'),
(473, 103, 'Quirong Rice Mill', NULL, 10, 7, 118, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:25'),
(474, 103, 'Raik Construction And Supply', NULL, 10, 7, 127, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:25'),
(475, 103, 'Redondo Peninsula Energy Inc', NULL, 10, 7, 130, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:25'),
(476, 103, 'Romnhids Farm', NULL, 10, 7, 119, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:25'),
(477, 103, 'Sambong Subic Corp.', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:25'),
(478, 103, 'Sands Of Triboa Resorts And Spa', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:25'),
(479, 103, 'Siddiqui Subic Intl Trading Corp.', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:25'),
(480, 103, 'Sm Prime Holdings, Inc - Sm City Olongapo', NULL, 10, 7, 123, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:25'),
(481, 103, 'Subic Auto Trucks And Machinery Ltd. Corp.', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:25'),
(482, 103, 'Subic Dry-dock Corporation', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:25'),
(483, 103, 'Subic Mobymix Trading Inc.', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:25'),
(484, 103, 'Suzuki Beach Hotel Inc.', NULL, 10, 7, 123, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:25'),
(485, 103, 'Tailin Abrasives Corporation (plant 1)', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:25'),
(486, 103, 'The Teleempire Inc.', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:25'),
(487, 103, 'Total Gasoline Station (tipo 1)', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:25'),
(488, 103, 'Toyota Subic Inc.', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:25'),
(489, 103, 'Umicore Specialty Chemicals Subic Inc.', NULL, 10, 7, 130, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:25'),
(490, 103, 'Venus Hog Farm', NULL, 10, 7, 129, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:25'),
(491, 103, 'Zoller Piggery Farm', NULL, 10, 7, 117, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:25'),
(492, 72, 'Cj Philippines', NULL, 1, 3, 43, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:25'),
(493, 72, 'Coex Incorporated', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:25'),
(494, 72, 'Cpr Farm Resort Corp.', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:25'),
(495, 72, 'Currey International, Incorporated', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:25'),
(496, 72, 'De Unison Trading', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:25'),
(497, 72, 'Demagus Trading Corporation (oriental Duty Free)', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:25'),
(498, 72, 'Docomo-kaibigan Corp.', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:25'),
(499, 72, 'Dolmanza Tyres & Rubber Inc.', NULL, 1, 3, 43, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:25'),
(500, 72, 'East-west Seed Company, Inc.', NULL, 1, 3, 43, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:25'),
(501, 72, 'E-cor Rubber Supplies Corp.', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:26'),
(502, 72, 'Epicurean Partners Exchange, Inc. (kenny Roger Roaster Petron Marilao )', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:26'),
(503, 72, 'Epsa Detergent Product', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:26'),
(504, 72, 'Fbh Ricemill Inc.', NULL, 1, 3, 43, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:26'),
(505, 72, 'Feedsco Technology Inc.', NULL, 1, 3, 43, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:26'),
(506, 72, 'Hgt Metacast Corporation', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:26'),
(507, 72, 'Ims Manufacturing Corporation', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:26'),
(508, 72, 'Inovero-lazatin Enterprises', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:26'),
(509, 72, 'Isoplast Inc.', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:26'),
(510, 72, 'Jollypig Livestock Corp.', NULL, 1, 3, 36, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:26'),
(511, 72, 'Kerith Brooks Trading', NULL, 1, 3, 36, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:26'),
(512, 72, 'Kfc Tarlac (bartle Beyl Inc.)', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:26'),
(513, 72, 'Kimsheng Trading', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:26'),
(514, 72, 'Kkk Turbo Fuel Corporation, Tarlac City', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:26'),
(515, 72, 'Kkk Turbo Gasoline Station - Tarlac City', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:26'),
(516, 72, 'Manatal Multi-purpose Cooperative, Inc. (feedmill)', NULL, 1, 3, 36, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:26'),
(517, 72, 'Marshall Farm Inc.', NULL, 1, 3, 36, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:26'),
(518, 72, 'Northbeacon Commercial Corp. - Marquee Mall', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:26'),
(519, 72, 'Nouveau Residence', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:26'),
(520, 72, 'O & G Leather Manufacturing Corp.', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:26'),
(521, 72, 'Oro Oxygen Corporation - Angeles City', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:26'),
(522, 72, 'Outback Five Star Clark Philippines Inc.', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:26'),
(523, 72, 'Polyhi Enterprises Inc.', NULL, 1, 6, 41, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:26'),
(524, 72, 'Rdf Feed Livestock & Foods Inc. (formerly Rdf Meatshop Inc.)', NULL, 1, 6, 41, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:26'),
(525, 72, 'San Jose Tarlac Swine', NULL, 1, 6, 41, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:26'),
(526, 72, 'Silver Arrow Stock Farm Incorporated', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:26'),
(527, 72, 'Silver Bridge Manufacturing Corp.', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:27'),
(528, 72, 'Sm Prime Holdings Inc. - Sm City Marilao', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:27'),
(529, 72, 'Smart Communications, Inc- Apalit Cell Site', NULL, 1, 5, 78, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:27'),
(530, 72, 'Smart Communications, Inc- Apalit San Juan Cell Site', NULL, 1, 5, 78, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:27'),
(531, 72, 'Smart Communications, Inc-colgante Cell Site', NULL, 1, 5, 78, NULL, 'Colgante', 82, NULL, 120.7560991, 14.94530835, 116, 2016, 24, 7, 365, NULL, NULL, 'Emmanuel Argamosa', 'Aldrian M. Briones', 'R-37000-2021J-03PA-0008', 0, '0000-00-00', 9199901457, 'ambriones@smart.com.ph', '1', '2022-08-25 07:11:57', '2022-07-02 19:04:27'),
(532, 72, 'Smart Communications, Inc-iba Meycauayan Cell Site', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:27'),
(533, 72, 'Toyota Tarlac City', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:27'),
(534, 72, 'Uni-five Farm, Inc.- A', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:27'),
(535, 72, 'Uni-five Farm, Inc.- B', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:27'),
(536, 72, 'Uni-rich Agro-industrial Corporation', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:27'),
(537, 72, 'Uno Fuel Gasoline Station Apalit', NULL, 1, 5, 78, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:27'),
(538, 72, 'Yellowstone Integrated Agro-ventures And Marketing, Inc.', NULL, 1, 6, 41, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:27'),
(539, 111, 'Adraneda\'s Farm', NULL, 11, 5, 98, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:27'),
(540, 111, 'Altrins Farm', NULL, 11, 2, 12, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:27'),
(541, 111, 'Aqua Feed Mill Manufacturing Plant', NULL, 11, 2, 20, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:27'),
(542, 111, 'Aqua Feed Mill Manufacturing Plant (cpf Samal)', NULL, 11, 2, 20, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:27'),
(543, 111, 'Axell Dave Farm', NULL, 11, 2, 12, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:27'),
(544, 111, 'Boni Sams Piggery Farm Inc', NULL, 11, 2, 9, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:27'),
(545, 111, 'Boni Sams Piggery Farm, Incorporated', NULL, 11, 6, 116, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:27'),
(546, 111, 'Bounty Fresh Foods, Incorporated Bataan Dressing Plant', NULL, 11, 2, 13, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:27'),
(547, 111, 'Crs Poultry Farm', NULL, 11, 5, 83, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:27'),
(548, 111, 'Csb Farm', NULL, 11, 2, 17, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:27'),
(549, 111, 'De Leon Poultry Farm', NULL, 11, 2, 12, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:27'),
(550, 111, 'Digitel Mobile Philippines, Incorporated (sun-dinalupihan-new Jose Cell Site)', NULL, 11, 2, 12, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:27'),
(551, 111, 'Dinalupihan Memorial Park, Inc.', NULL, 11, 2, 12, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:27'),
(552, 111, 'Filoil Ports Gas', NULL, 11, 2, 12, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:27'),
(553, 111, 'Goldwell Resources & Trading Inc.', NULL, 11, 2, 13, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:27'),
(554, 111, 'Jmek Farm', NULL, 11, 2, 9, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:27'),
(555, 111, 'Joelo Mini Farm', NULL, 11, 2, 20, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:27'),
(556, 111, 'Jollibee Balanga Diversion', NULL, 11, 2, 11, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:27'),
(557, 111, 'Jsg Farm', NULL, 11, 2, 11, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:27'),
(558, 111, 'Kamara Farm', NULL, 11, 2, 13, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:27'),
(559, 111, 'Kfc Balanga', NULL, 11, 2, 11, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:27'),
(560, 111, 'La Farina Resort', NULL, 11, 2, 12, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:28'),
(561, 111, 'La Pieta De Hermosa', NULL, 11, 2, 13, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:28'),
(562, 111, 'Leaf Elite Provider Philippines, Incorporated', NULL, 11, 2, 12, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:28'),
(563, 111, 'Lht West Virginia Piggery Farm', NULL, 11, 2, 17, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:28'),
(564, 111, 'Mauhay Farm', NULL, 11, 2, 11, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:28'),
(565, 111, 'Mb Santos Farm', NULL, 11, 2, 17, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:28'),
(566, 111, 'Montevista Subdivision', NULL, 11, 2, 11, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:28'),
(567, 111, 'Oro Oxygen Corporation - Hermosa', NULL, 11, 2, 13, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:28'),
(568, 111, 'Qlt Piggery Farm', NULL, 11, 2, 17, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:28'),
(569, 111, 'Roosevelt Park Village', NULL, 11, 2, 12, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:28'),
(570, 111, 'Tala View Point And Recreational Park', NULL, 11, 2, 17, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:28'),
(571, 111, 'Total Philippines Corp.', NULL, 11, 2, 12, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:28'),
(572, 111, 'Zenazena, Incorporated', NULL, 11, 2, 11, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:28'),
(573, 141, 'Amigo/kriskar Gasoline Station', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:28'),
(574, 141, 'Asian Carbon Neutral Power Corporation', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:28'),
(575, 141, 'Atlas Parts Industrial Corporation', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:28'),
(576, 141, 'Aust-phil Food Mfg. Corp.', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:28'),
(577, 141, 'Hl Heights Development Corp.', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:28'),
(578, 141, 'Hld Clrak Steel Pipe Co., Inc.', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:28'),
(579, 141, 'Jerdan Layer Farm, Inc.', NULL, 1, 3, 40, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:28'),
(580, 141, 'Jimwell Farm', NULL, 1, 3, 40, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:28'),
(581, 141, 'Jollibee San Ildefonso', NULL, 1, 3, 40, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:28'),
(582, 141, 'Kenny Roger Roaster Petron Marilao', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:28'),
(583, 141, 'Kfc Petron Marilao', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:28'),
(584, 141, 'MotherÃ¢â‚¬â„¢s Gaz Lpg Refilling Station, Inc. (mother Gas Lpg Refilling Station)', NULL, 1, 5, 84, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:28'),
(585, 141, 'Nct Transnational Corporation', NULL, 1, 3, 26, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:28'),
(586, 141, 'Palatex Agricultural Corporation', NULL, 1, 3, 26, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:28'),
(587, 141, 'Pd Energy International Corporation', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:28'),
(588, 141, 'Petrosolar Corporation', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:28'),
(589, 141, 'Plastech Industrial Corporation', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:28'),
(590, 141, 'Plastic Trend Houseware Manufacturing Plant', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:28'),
(591, 141, 'Smart Communications Inc (brgy. Lourdes, Lubao, Pampanga)', NULL, 1, 5, 84, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:28'),
(592, 141, 'Smart Communications, Inc-angeles City- Sta Teresita Subdivision Cell Site', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:28'),
(593, 141, 'Smart Communications, Inc-angeles City-josefa Ville Subdivision Cell Site', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:28'),
(594, 141, 'Solar Philippines San Rafael Corporation', NULL, 1, 3, 43, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:28'),
(595, 141, 'St. Tomas Builders Corporation', NULL, 1, 3, 43, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:28'),
(596, 116, '3a\'s & E Construction & Realty Development Corporation', NULL, 11, 3, 29, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:28'),
(597, 116, 'Alejandra Gasoline Station', NULL, 11, 3, 31, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:29'),
(598, 116, 'Artesian Manufacturing Corp.', NULL, 11, 3, 27, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:29'),
(599, 116, 'Asia Land Strategies Corp. / Casabuena De Pulilan Subd.', NULL, 11, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:29'),
(600, 116, 'Batching Plant And Fabrication Plant With Support Facilities ProjectÃ‚ Ã‚ ', NULL, 11, 3, 27, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:29'),
(601, 116, 'Bonchon Chicken Robinsons Malolos', NULL, 11, 3, 31, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:29'),
(602, 116, 'Bulacan Diagnostic Center', NULL, 11, 3, 23, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:29'),
(603, 116, 'C.n.w.b Group Corporation', NULL, 11, 3, 27, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:29'),
(604, 116, 'Carworld, Incorporated - Malolos', NULL, 11, 3, 31, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:29'),
(605, 116, 'Casabuena De Pulilan Phase 4', NULL, 11, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:29'),
(606, 116, 'Chowking Plaridel', NULL, 11, 3, 38, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:29'),
(607, 116, 'Community Associates Habitat Foundation, Inc.', NULL, 11, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:29'),
(608, 116, 'Continental Gas & Industrial Corporation', NULL, 11, 3, 23, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:29'),
(609, 116, 'Digitel (dalangin\'s Lot)', NULL, 11, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:29'),
(610, 116, 'E.c. De Luna Construction Corporation - Plaridel', NULL, 11, 3, 38, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:29'),
(611, 116, 'Emma Petron Service Station Branch (main Branch)', NULL, 11, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:29'),
(612, 116, 'Epc 555 Gas Station (petron)', NULL, 11, 3, 30, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:29'),
(613, 116, 'F1 Petroleum Station', NULL, 11, 6, 100, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:29'),
(614, 116, 'Fd Coil Philippines, Incorporated', NULL, 11, 3, 31, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:29'),
(615, 116, 'Fil-bio Import / Export Corporation', NULL, 11, 3, 38, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:29'),
(616, 116, 'Freeze Inc.', NULL, 11, 3, 31, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:29'),
(617, 116, 'Frey-fil Corporation Calumpit Plant', NULL, 11, 3, 27, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:29'),
(618, 116, 'Froneri Philippines, Incorporated', NULL, 11, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:29'),
(619, 116, 'Giant Headmost Manufacturing Corp.', NULL, 11, 3, 29, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:29'),
(620, 116, 'Glacier Pulilan Refrigeration Services Corporation', NULL, 11, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:29'),
(621, 116, 'Glm Lumber & Construction Supply, Incorporated', NULL, 11, 3, 23, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:29'),
(622, 116, 'Globe Care Pcb Storage Facility', NULL, 11, 3, 38, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:29'),
(623, 116, 'Globe Telecom, Inc. (bulihan, Plaridel)', NULL, 11, 3, 38, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:30'),
(624, 116, 'Gold Dream, Incorporated 1', NULL, 11, 3, 29, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:30'),
(625, 116, 'Golden Sunday Poultry Farm', NULL, 11, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:30'),
(626, 116, 'Grand Industrial Estate Phase 1a And 1b', NULL, 11, 3, 38, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:30'),
(627, 116, 'Greenwich Robinsons Malolos', NULL, 11, 3, 31, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:30'),
(628, 116, 'Himalayan Sa Kalikasan Memorial Garden', NULL, 11, 3, 31, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:30'),
(629, 116, 'Industrial Building 3', NULL, 11, 3, 27, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:30'),
(630, 116, 'Koch Fertilizer Phils. Inc.', NULL, 11, 3, 29, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:30'),
(631, 116, 'Lorenzo C. Reyes Laboratory', NULL, 11, 3, 31, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:30'),
(632, 116, 'M.s Salazar Enterprise', NULL, 11, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:30'),
(633, 116, 'Mangahas-cua Dental Clinic', NULL, 11, 3, 30, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:30'),
(634, 116, 'Manila Memorial Park-malolos', NULL, 11, 3, 31, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:30'),
(635, 116, 'Mersan Agri Development, Incorporated', NULL, 11, 3, 29, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:30'),
(636, 116, 'Metro Oil Subic, Incorporated', NULL, 11, 3, 23, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:30'),
(637, 116, 'Mgq Plastic Product Manufacturing', NULL, 11, 3, 29, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:30'),
(638, 116, 'Northfield Laboratories, Incorporated', NULL, 11, 3, 31, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:30'),
(639, 116, 'Northwest Washing Provider, Incorporated', NULL, 11, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:30'),
(640, 116, 'Orange Fuel Gasoline Refilling Station', NULL, 11, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:30'),
(641, 116, 'Petroleum Energy Ventures, Inc. (pevi)', NULL, 11, 3, 27, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:30'),
(642, 116, 'Petron Bulilit Refilling Station/m.s. Salazar Entp.', NULL, 11, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:30'),
(643, 116, 'Pilipinas Shell Petroleum Corporation (good Voyage)', NULL, 11, 3, 31, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:30'),
(644, 116, 'Proposed Gasoline Refilling Station (igb Grand Phoenex Opc)', NULL, 11, 6, 103, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:30'),
(645, 116, 'Ptt Philippines Corporation (san Pablo)', NULL, 11, 3, 31, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:30'),
(646, 116, 'Puregold Hagonoy', NULL, 11, 3, 30, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:30'),
(647, 116, 'Ramire Homes', NULL, 11, 3, 29, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:30'),
(648, 116, 'Red Oil Filling Station', NULL, 11, 3, 27, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:30'),
(649, 116, 'Rephil Dealers, Incorporated (calumpit)', NULL, 11, 3, 27, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:30'),
(650, 116, 'Robinsons Place Malolos', NULL, 11, 3, 31, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:30'),
(651, 116, 'Rombe Philippines, Incorporated', NULL, 11, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:30'),
(652, 116, 'Rommel Farm, Incorporated', NULL, 11, 2, 12, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:30'),
(653, 116, 'Scg Ready-mixed Concrete - Bulacan', NULL, 11, 3, 27, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:31'),
(654, 116, 'Sdr Intergrated Farm', NULL, 11, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:31'),
(655, 116, 'Silva Group Of Companies-petron Gas Station', NULL, 11, 3, 23, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:31'),
(656, 116, 'St. Francis Land Ventures, Inc.', NULL, 11, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:31'),
(657, 116, 'T Pan Trading (ptt)', NULL, 11, 3, 31, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:31'),
(658, 116, 'Teladeoro Garments, Incorporated', NULL, 11, 3, 23, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:31'),
(659, 116, 'Unsunbelt Corp', NULL, 11, 3, 29, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:31'),
(660, 73, '3m Limestone Corporation', NULL, 1, 3, 43, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:31'),
(661, 73, '8 Waves Waterpark And Hotel', NULL, 1, 3, 43, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:31'),
(662, 73, 'Ajp 88 Farm', NULL, 1, 3, 43, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:31'),
(663, 73, 'Arvi Agro Industrial Ã¢â‚¬â€œ Charoen Pokphand Foods Phils. Corp.', NULL, 1, 6, 41, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:31'),
(664, 73, 'Asd Farm Ii', NULL, 1, 3, 43, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:31'),
(665, 73, 'Big Rock Farm Resort', NULL, 1, 3, 43, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:31'),
(666, 73, 'Centro Manufacturing Corporation', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:31'),
(667, 73, 'Cereal Food Corporation', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:31'),
(668, 73, 'Charell Plastic Manufacturing', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:31'),
(669, 73, 'Clark Electric Distribution Corporation', NULL, 1, 5, 77, NULL, 'Bldg. N2830 St., ', 66, NULL, 120.6556668, 15.0672674, 118, 1997, 24, 7, 3, NULL, NULL, 'Baldomero N. Guisal', 'Rolando Zafra', '19E-03PA-0563', 0, '0000-00-00', 455993147, 'rolando.zafra@gmail.com', '1', '2022-08-03 04:10:08', '2022-07-02 19:04:31'),
(670, 73, 'Clark Metal Precision Technology, Inc.', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:31'),
(671, 73, 'Clark Pipeline And Depot Company Inc.', NULL, 1, 5, 77, NULL, '', 77, NULL, 120.6556527, 15.0673006, 5, 1997, 24, 7, 3, NULL, NULL, 'Rhoel Pinpin', 'Anthony M. Atibagos', '16F-03PA-143', 0, '2019-06-16', 454998117, 'anthony.atibagos@jetfuel.ph', '1', '2022-08-03 07:10:54', '2022-07-02 19:04:31'),
(672, 73, 'Clark Water Corporation', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:31'),
(673, 73, 'Clarkfield Aviation Services Incorporated', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:31'),
(674, 73, 'Crisky Powder Services', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:31'),
(675, 73, 'Crispin T. Bautista Jr. Rice Mill And Buying Palay', NULL, 1, 6, 111, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:31'),
(676, 73, 'Fs Suntan Sand Corp.', NULL, 1, 6, 41, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:31'),
(677, 73, 'Globe Telecom, Inc. (poblacion, Pandi)', NULL, 1, 3, 36, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:31'),
(678, 73, 'Globe Telecom, Inc. (siling Bata, Pandi)', NULL, 1, 3, 36, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:31'),
(679, 73, 'Globe Telecom, Inc. (snclement)', NULL, 1, 6, 111, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:31'),
(680, 73, 'Goodyear Container Corp.', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:31'),
(681, 73, 'Gotamco Wood Industries Inc.', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:31'),
(682, 73, 'Grace Farms Company Incorporated', NULL, 1, 3, 36, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:31'),
(683, 73, 'Graciano Trinidad Rice Hull Pulveriizing Plant', NULL, 1, 3, 36, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:32'),
(684, 73, 'Granville Industrial Chemical Corporation', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:32'),
(685, 73, 'Great Buffalo Manufacturing Corporation', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:32'),
(686, 73, 'Jentec Storage Inc. (tarlac Depot)', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:32'),
(687, 73, 'Jetti_petroleum Inc.', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:32'),
(688, 73, 'Jollibee Luisita', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:32'),
(689, 73, 'Jollibee Metrotown Mall', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:32'),
(690, 73, 'Montclair Gasoline Station', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:32'),
(691, 73, 'Mr. J Filling Station Angeles City', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:32'),
(692, 73, 'Mr. Norman Dennis Benasa Petron Gasoline Station', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:32'),
(693, 73, 'Nadeco Meifoods Corporation', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:32'),
(694, 73, 'Neplum, Incorporated', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:32'),
(695, 73, 'Prime Mix Pmri Concrete Corporation', NULL, 1, 5, 78, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:32'),
(696, 73, 'Princess Farrah Deandra Gasoline Station (petron Gasoline Station)', NULL, 1, 5, 78, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:32'),
(697, 73, 'Ptt Philippines Corporation', NULL, 1, 5, 78, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:32'),
(698, 73, 'Puregold Apalit', NULL, 1, 5, 78, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:32'),
(699, 73, 'Rockavilla Realty & Development Corporation', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:32'),
(700, 73, 'Rospin Chicken Company', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:32'),
(701, 73, 'Royale Cold Storage North, Inc.', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:32');
INSERT INTO `establishment` (`establishment_id`, `assigned_inspector_id`, `name`, `proponent`, `department_id`, `province`, `municipality`, `district`, `barangay`, `psic_code`, `product_name`, `longitude`, `latitude`, `nature_business`, `year_stablished`, `operating_hours_hour`, `operating_days_week`, `operating_days_year`, `name_contact_person`, `position_contact_person`, `name_managing_head`, `name_pco`, `pco_accreditation_no`, `no_personnel`, `pco_effectivity_date`, `phone_no`, `email_address`, `status`, `date_updated`, `date_created`) VALUES
(702, 73, 'Rsrh Livestock Corporation', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:32'),
(703, 73, 'Tarlac Fortune (hk) Seafood Restaurant Inc', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:32'),
(704, 73, 'Tarlac Golden Harvest Farm, Inc.', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:32'),
(705, 73, 'Tarlac Metrotown Corporation', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:32'),
(706, 73, 'Tarlac Palm Plaza 128 Corp.', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:32'),
(707, 81, 'Advantage Poultry Farm', NULL, 1, 3, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:32'),
(708, 81, 'Angeles City Beach Club Resort Corporation', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:32'),
(709, 81, 'Angeles City Fortune Hongkong Seafood Restaurant Inc', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:32'),
(710, 81, 'Angeles City Water District', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:32'),
(711, 81, 'Apl\'s Jeepney Petroleum Station (magtoto Petron Service Station)', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:33'),
(712, 81, 'Asian West Resort Project', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:33'),
(713, 81, 'Century Hom Es Realty And Development Corporation', NULL, 1, 3, 42, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:33'),
(714, 81, 'Charoen Pokphand Foods Phils. Corp. - Bbf2', NULL, 1, 3, 42, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:33'),
(715, 81, 'Chicks R Us Farm', NULL, 1, 3, 42, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:33'),
(716, 81, 'China Pearl Sea Agro Industrial Corporation', NULL, 1, 3, 42, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:33'),
(717, 81, 'Choice Agri-development', NULL, 1, 3, 42, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:33'),
(718, 81, 'Clarefelle Corporation', NULL, 1, 3, 35, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:33'),
(719, 81, 'E.c. Candor Enterprises', NULL, 1, 6, 107, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:33'),
(720, 81, 'Enriquez Funeral Chapels & Crematory', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:33'),
(721, 81, 'Farmview Agro Industrial Corp', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:33'),
(722, 81, 'Fiesta Communities Inc. - Aguso', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:33'),
(723, 81, 'Fiesta Communities Inc. - Tarlac', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:33'),
(724, 81, 'Fortune Alliance Plasticware Corp.', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:33'),
(725, 81, 'Fortune Enterprises Co. Phils., Inc.', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:33'),
(726, 81, 'Fs Petroleum Plus Traders, Inc.', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:33'),
(727, 81, 'Galvanizing Specialist Manufacturing, Inc.', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:33'),
(728, 81, 'Hcg Gas Station, Moncada', NULL, 1, 6, 107, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:33'),
(729, 81, 'Koregon Villas Inc.', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:33'),
(730, 81, 'L&k Industries Phils. Inc.', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:33'),
(731, 81, 'La Rose Noire Phils., Inc.', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:33'),
(732, 81, 'Lakshmi (bemt) Building Envelope Manufacturing & Technologies, Inc.', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:33'),
(733, 81, 'Moncada Prince Farm', NULL, 1, 6, 107, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:33'),
(734, 81, 'My Choice Livestock Farm', NULL, 1, 6, 107, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:33'),
(735, 81, 'Neutron Construction & Marketing Corporation And Atlantic  Mines & Trading Corporation', NULL, 1, 3, 28, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:33'),
(736, 81, 'Ore Asia Mining & Development Corp', NULL, 1, 3, 28, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:33'),
(737, 81, 'Oro Oxygen Corporation - Marilao', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:33'),
(738, 81, 'Pesca K & C Trading Co. Inc.', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:33'),
(739, 81, 'Petrello Enterprise', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:33'),
(740, 81, 'Petron/mauro G. Aquino Refilling Station', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:33'),
(741, 81, 'Poultrymax Omnis Inc- Balanok 6', NULL, 1, 3, 28, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:33'),
(742, 81, 'Rvl Livestock Farm Drt', NULL, 1, 3, 28, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:33'),
(743, 81, 'Sitel Philippines Corporation', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:33'),
(744, 81, 'Sm Prime Holdings Inc.- Sm City Tarlac', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:33'),
(745, 81, 'Smart Communications, Inc-tarlac City - San Jose - Bantog Cell Site', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:33'),
(746, 81, 'Sta. Luisita Farms Inc.', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:34'),
(747, 81, 'Vision Tapes & Labels Corp.', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:34'),
(748, 81, 'Wellmade Manufacturing Corporation', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:34'),
(749, 81, 'Widus International Leisure - Clark Marriott Hotel', NULL, 1, 5, 77, NULL, '5400 M.A Roxas Highway, Clark Freeport Zone', 80, NULL, 120.5251911, 15.18993208, 72, 2018, 24, 7, 365, NULL, NULL, 'Reynaldo Lenon II', 'Allan L. Gonzales', '19K-03PA-1773', 150, '2019-11-29', 9456174817, 'allan.gonzales@marriott.com', '1', '2022-08-25 07:01:24', '2022-07-02 19:04:34'),
(750, 81, 'Wind Tunnel International, Inc - Total Gas Station', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:34'),
(751, 81, 'Xenia Hotel Corporation', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:34'),
(752, 81, 'Yanmar Asia (singapore) Corp. Pte Ltd. Philippines Branch', NULL, 1, 5, 77, NULL, 'Berthaphil II Clark Freeport Zone', 85, NULL, 120.5249457, 15.17264732, 110, 2020, 8, 5, 365, NULL, NULL, 'Nicolas Ong', 'Perlito Porcare', '2020H-03PA-0396', 4, '2023-08-11', 9267264549, 'porcare_perlito@yanmar.com', '1', '2022-08-04 02:16:31', '2022-07-02 19:04:34'),
(753, 81, 'Young Advance Iron Corp.', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:34'),
(754, 88, '4j Gavia Gasoline Refilling Station', NULL, 3, 1, 6, NULL, 'poblacion', 1, NULL, 122.6111404, 17.13879983, 1, 2022, 0, 0, 0, NULL, NULL, 'blah blag', 'blagag', '4263784', 5, '0000-00-00', 58465, '', '1', '2022-08-03 03:16:27', '2022-07-02 19:04:34'),
(755, 88, 'Amco Diguisit Resort', NULL, 3, 1, 1, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:34'),
(756, 88, 'Aurora Funeral Homes (maria Aurora)', NULL, 3, 1, 7, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:34'),
(757, 88, 'Aurora Funeral Homes (san Luis)', NULL, 3, 1, 8, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:34'),
(758, 88, 'Baler Caltex Service Station', NULL, 3, 1, 1, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:34'),
(759, 88, 'Baler Memorial Homes', NULL, 3, 1, 1, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:34'),
(760, 88, 'Bay View Blue Beach Resort', NULL, 3, 1, 6, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:34'),
(761, 88, 'Bay-ler View Hotel', NULL, 3, 1, 1, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:34'),
(762, 88, 'Beachfront Of Baler Resort', NULL, 3, 1, 1, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:34'),
(763, 88, 'Car Depot Commercial Phils. (cdcp) Corp. (gt Oil)', NULL, 3, 1, 7, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:34'),
(764, 88, 'Charlie\'s Point Ocean Wave Resort', NULL, 3, 1, 1, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:34'),
(765, 88, 'Chef GerryÃ¢â‚¬â„¢s Picnic Bay', NULL, 3, 1, 1, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:34'),
(766, 88, 'Dela Torre Beach Resort', NULL, 3, 1, 1, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:34'),
(767, 88, 'Desiree\'s Lodge & Transient House', NULL, 3, 1, 1, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:34'),
(768, 88, 'Dianao Beach Resort', NULL, 3, 1, 3, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:34'),
(769, 88, 'Diva Sunshine Resort', NULL, 3, 1, 6, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:34'),
(770, 88, 'Fuel Max', NULL, 3, 1, 7, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:34'),
(771, 88, 'G.l. Eco Petrol Gasoline Refilling Station', NULL, 3, 1, 6, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:34'),
(772, 88, 'Gas N Go', NULL, 3, 1, 4, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:34'),
(773, 88, 'Geneta Ricemill', NULL, 3, 1, 7, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:34'),
(774, 88, 'Gerry ShanÃ¢â‚¬â„¢s Place Chinese & Seafood Cuisine', NULL, 3, 1, 1, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:34'),
(775, 88, 'Globe Telecom Inc. (calantas, Casiguran)', NULL, 3, 1, 2, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:35'),
(776, 88, 'Globe Telecom, Inc. (dinalungan)', NULL, 3, 1, 4, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:35'),
(777, 88, 'Globe Telecom, Inc. (masagana)', NULL, 3, 1, 3, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:35'),
(778, 88, 'Globe Telecommunication, Inc. (brgy. I Pob. Baler)', NULL, 3, 1, 2, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:35'),
(779, 88, 'Globe Telecommunication, Inc. (calabgan, Casiguran)', NULL, 3, 1, 2, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:35'),
(780, 88, 'Globe Telecommunication, Inc. (dikildit, Maria Aurora)', NULL, 3, 1, 7, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:35'),
(781, 88, 'Globe Telecommunication, Inc. (dimaseset, Dilasag)', NULL, 3, 1, 3, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:35'),
(782, 88, 'Globe Telecommunication, Inc. (ibona)', NULL, 3, 1, 5, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:35'),
(783, 88, 'Globe Telecommunication, Inc. (san Luis)', NULL, 3, 1, 8, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:35'),
(784, 88, 'Globe Telecommunication, Inc. (sitio Baclaran, Suclayin, Baler)', NULL, 3, 1, 1, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:35'),
(785, 88, 'Greenland Abitunan Resort And Lodging', NULL, 3, 1, 6, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:35'),
(786, 88, 'Hada Blanca Resort', NULL, 3, 1, 6, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:35'),
(787, 88, 'Hillside Resort', NULL, 3, 1, 2, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:35'),
(788, 88, 'Infinity Gas Station', NULL, 3, 1, 7, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:35'),
(789, 88, 'J.m. Tubera Beach Resort', NULL, 3, 1, 4, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:35'),
(790, 88, 'Janjem\'s Lodge', NULL, 3, 1, 1, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:35'),
(791, 88, 'Jdm Pacific Waves Inn (main)', NULL, 3, 1, 1, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:35'),
(792, 88, 'La Patricia Villa, Buffet And Restaurant', NULL, 3, 1, 1, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:35'),
(793, 88, 'La Sunshine Beach Resort', NULL, 3, 1, 6, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:35'),
(794, 88, 'Landbank Of The Philippines', NULL, 3, 1, 1, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:35'),
(795, 88, 'Ma. Concepcion Ricemill', NULL, 3, 1, 8, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:35'),
(796, 88, 'Mama Nene\'s Transient House', NULL, 3, 1, 1, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:35'),
(797, 88, 'Maracay Resort', NULL, 3, 1, 7, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:35'),
(798, 88, 'Mc Oil Gas Station', NULL, 3, 1, 5, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:35'),
(799, 88, 'Nina\'s Transient House And Room For Rent', NULL, 3, 1, 1, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:35'),
(800, 88, 'Orilla Del Rio Inn', NULL, 3, 1, 1, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:35'),
(801, 88, 'Petron Corporation (maria Aurora)', NULL, 3, 1, 7, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:35'),
(802, 88, 'Phoenix Maria Aurora Service Station', NULL, 3, 1, 7, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:35'),
(803, 88, 'Pleasant Valley Guesthouse', NULL, 3, 1, 1, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:36'),
(804, 88, 'Power Gas Station', NULL, 3, 1, 3, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:36'),
(805, 88, 'Rushie\'s Point Resort', NULL, 3, 1, 1, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:36'),
(806, 88, 'Seacoast Inn', NULL, 3, 1, 1, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:36'),
(807, 88, 'Smart Communications Inc. (rosal\'s Lot Brgy. Nipoo, Dingalan)', NULL, 3, 1, 4, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:36'),
(808, 88, 'Smart Communications, Inc. (baler - Reserva Cell Site)', NULL, 3, 1, 1, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:36'),
(809, 88, 'Smart Communications, Inc. (casiguran Cell Site)', NULL, 3, 1, 2, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:36'),
(810, 88, 'Smart Communications, Inc. (dipaculao Cell Site)', NULL, 3, 1, 6, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:36'),
(811, 88, 'Smart Communications, Inc. (san Luis Cell Site)', NULL, 3, 1, 8, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:36'),
(812, 88, 'Ver Amare Inn', NULL, 3, 1, 1, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:36'),
(813, 78, 'Kotech Sj Plastic Corp.', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:36'),
(814, 78, 'Leo-lor Trading', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:36'),
(815, 78, 'Llanhua Industrial Corporation', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:36'),
(816, 78, 'Lucky Pro Wpc Corporation', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:36'),
(817, 78, 'Royal Paragon Agri Ventures Inc', NULL, 1, 3, 26, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:36'),
(818, 78, 'Shimizu-ff Cruz And Co. Inc.', NULL, 1, 3, 26, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:36'),
(819, 78, 'Smart Communications, Inc- Bustos Cell Site', NULL, 1, 3, 26, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:36'),
(820, 78, 'Smart Communications, Inc- Bustos-cambaog Cell Site', NULL, 1, 3, 26, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:36'),
(821, 142, '3j88 Enterprises', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:36'),
(822, 142, 'Argento Oro Precious Metals Refinery', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:36'),
(823, 142, 'Arochem Indutries Corporation', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:36'),
(824, 142, 'Asia Giant Farm', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:36'),
(825, 142, 'Asia United Pine Wood Corporation', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:36'),
(826, 142, 'Excel Farm Corporation', NULL, 1, 3, 40, NULL, 'Palapala', 1, NULL, 121.0115138, 15.04174592, 38, 2012, 24, 7, 365, NULL, NULL, 'Sherwin Romero', 'Rogelio N. Mariano', 'None', 0, '2020-09-19', 9178675640, 'sherwin.romero@lafilfarm.com', '1', '2022-08-25 07:09:44', '2022-07-02 19:04:36'),
(827, 142, 'F. San Diego Poultry', NULL, 1, 3, 40, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:36'),
(828, 142, 'Flordeliz Piggery Farm & Meat Products', NULL, 1, 3, 40, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:36'),
(829, 142, 'Globe Telecom, Inc. (brgy. Sta. Teresa 1st)', NULL, 1, 5, 84, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:36'),
(830, 142, 'Globe Telecom, Inc. (palabul)', NULL, 1, 3, 40, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:36'),
(831, 142, 'Golden Stone Garments, Incorporated', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:36'),
(832, 142, 'H3 Technology Phils., Inc.', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:37'),
(833, 142, 'Hacienda Golf And Country Club Resort, Inc.', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:37'),
(834, 142, 'Hamby Fast Food/mcdonald\'s Nepo', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:37'),
(835, 142, 'Hanin Town Subdivision', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:37'),
(836, 142, 'Harimanok Farm', NULL, 1, 3, 40, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:37'),
(837, 142, 'Jollibee Petron Marilao', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:37'),
(838, 142, 'Joyfull Heart Food Products', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:37'),
(839, 142, 'Jy Mark Meat Dealer', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:37'),
(840, 142, 'Kaizen Food Enterprises Inc. C/o Marilao Bulacan Poultry Processing Inc.', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:37'),
(841, 142, 'La Tesoro Gas Station And Services', NULL, 1, 5, 84, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:37'),
(842, 142, 'Malawak Bustos Agri-products Corp.', NULL, 1, 3, 26, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:37'),
(843, 142, 'Marymar Livestock Entp.farm', NULL, 1, 3, 26, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:37'),
(844, 142, 'Math Breeder Farm Inc,bustos', NULL, 1, 3, 26, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:37'),
(845, 142, 'Mechaphil Corporation', NULL, 1, 5, 84, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:37'),
(846, 142, 'Mgrs Gas Refilling Station And Trading', NULL, 1, 5, 84, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:37'),
(847, 142, 'Micaela Farm', NULL, 1, 3, 26, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:37'),
(848, 142, 'Nissin - Universal Robina Corporation Tarlac Plant', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:37'),
(849, 142, 'Northern Builders', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:37'),
(850, 142, 'Nvg Vogt Philippines Solar Energy Four Inc.', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:37'),
(851, 142, 'Orientchem Incorporated', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:37'),
(852, 142, 'Oro Oxygen Corporation - Meycauayan', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:37'),
(853, 142, 'Oro Oxygen Corporation - Samberga, Tarlac', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:37'),
(854, 142, 'Oro Star Multi Ventures Inc.', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:37'),
(855, 142, 'Pacific Timber Export Corporation', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:37'),
(856, 142, 'Poultrymax Omnis Inc. (glocal Agraq Ventures Inc.) - Balanok 4', NULL, 1, 3, 43, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:37'),
(857, 142, 'Poutrymax Omnis Inc. (glocal Agraq Ventures Inc.) - Balanok 5', NULL, 1, 3, 43, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:37'),
(858, 142, 'Rafael Fattener Farm', NULL, 1, 3, 43, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:37'),
(859, 142, 'Sirus Realty Service Philippines, Inc.', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:37'),
(860, 142, 'Sm City Clark', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:37'),
(861, 142, 'Smart Communications Inc. Malabanias, Angeles City', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:38'),
(862, 142, 'Smart Communications, Inc. Bma Balagtas', NULL, 1, 3, 43, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:38'),
(863, 142, 'Smart Communications, Inc-angeles City- Angeles City Exit Marquee Mall Cell Site', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:38'),
(864, 142, 'Smv Mango Farm Resort', NULL, 1, 3, 43, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:38'),
(865, 142, 'Superior Breed Livestock, Inc.', NULL, 1, 6, 114, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:38'),
(866, 142, 'Supreme Livestocks Farm Corp.', NULL, 1, 6, 114, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:38'),
(867, 142, 'Tarlac Sentra Farm', NULL, 1, 6, 114, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:38'),
(868, 94, '41 Kaparangan Orani Bataan Filling Station Inc', NULL, 6, 2, 17, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:38'),
(869, 94, 'Amc28 Fuel Retailer Corp.', NULL, 6, 2, 18, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:38'),
(870, 94, 'Angelita A. Cruz Ii', NULL, 6, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:38'),
(871, 94, 'Anvaya Beach And Nature Club', NULL, 6, 2, 16, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:38'),
(872, 94, 'Anvaya Residential Subdivision', NULL, 6, 2, 16, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:38'),
(873, 94, 'Anvaya Residential Subdivision Phase Ii', NULL, 6, 2, 16, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:38'),
(874, 94, 'Bagac Public Market', NULL, 6, 2, 10, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:38'),
(875, 94, 'Balon Anito Community Coastal Resort', NULL, 6, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:38'),
(876, 94, 'Bpc Power Corp.- 50 Mw Diesel Power Plant', NULL, 6, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:38'),
(877, 94, 'Brisa Marina Beachfront Resort', NULL, 6, 2, 16, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:38'),
(878, 94, 'Camaya Coast', NULL, 6, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:38'),
(879, 94, 'Coloma\'s Piggery Farm', NULL, 6, 2, 10, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:38'),
(880, 94, 'Edison (bataan) Cogeneration Corporation- 58 Mw Bunker-fired Thermal Power Plant', NULL, 6, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:38'),
(881, 94, 'Empresa Mariveles', NULL, 6, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:38'),
(882, 94, 'Empress Poultry Farm B', NULL, 6, 2, 10, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:38'),
(883, 94, 'Ernesto Reyes Farm', NULL, 6, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:38'),
(884, 94, 'Existing Capinpin Port Of Philippines Ports Authority', NULL, 6, 2, 18, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:38'),
(885, 94, 'Expansion Of The Carbon Black Facility', NULL, 6, 2, 14, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:38'),
(886, 94, 'Fcf Manufacturing Corporation', NULL, 6, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:38'),
(887, 94, 'Fernando Roman Beach Resort', NULL, 6, 2, 10, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:38'),
(888, 94, 'Gallina De Consuelo Farms Inc.', NULL, 6, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:38'),
(889, 94, 'Gawad Kalinga Green Turtle Eco Tourism Park', NULL, 6, 2, 10, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:38'),
(890, 94, 'Gnpower Ltd. Company', NULL, 6, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:38'),
(891, 94, 'Grand Innovasia Concept Corp.-8th Storey Building  (phase 1)  Gicc Technopark Phase 1', NULL, 6, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:38'),
(892, 94, 'Hyatt Loading Wharf And Terminal Project', NULL, 6, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:38'),
(893, 94, 'Integrated Renewable Power Facility Hub - Limay - Limay Power Generation Corporation', NULL, 6, 2, 14, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:38'),
(894, 94, 'Integrated Renewable Power Facility Hub - Limay 2 - Universal Power Solutions, Inc. (formerly: Limay Power Generation Corporation)', NULL, 6, 2, 14, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:38'),
(895, 94, 'Its (subic Bay), Inc.', NULL, 6, 2, 16, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:39'),
(896, 94, 'Jem Beach Resort', NULL, 6, 2, 16, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:39'),
(897, 94, 'Jinying Star International Dev\'t. Corp.', NULL, 6, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:39'),
(898, 94, 'Jpkhan Corporation', NULL, 6, 2, 16, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:39'),
(899, 94, 'La Filipinan Uy Gongco Corp.', NULL, 6, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:39'),
(900, 94, 'La Jolla Luxury Beach Resort', NULL, 6, 2, 10, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:39'),
(901, 94, 'La Jolla Tez Adventure Park', NULL, 6, 2, 10, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:39'),
(902, 94, 'Lamao Port Expansion & Devt. Project', NULL, 6, 2, 14, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:39'),
(903, 94, 'Las Casas Filipinas De Acuzar', NULL, 6, 2, 10, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:39'),
(904, 94, 'Manuel Tanjuan Farm', NULL, 6, 2, 18, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:39'),
(905, 94, 'Mariveles Slaughterhouse', NULL, 6, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:39'),
(906, 94, 'Mark Jason Poultry Farm-brgy. Duale, Limay, Bataan', NULL, 6, 2, 14, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:39'),
(907, 94, 'Mark Jason Poultry Farm-sea Breeze, St. Francis Ii, Limay, Bataan', NULL, 6, 2, 14, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:39'),
(908, 94, 'Mark Juan Poultry Farm', NULL, 6, 2, 14, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:39'),
(909, 94, 'Michael Sapit Poultry Farm', NULL, 6, 2, 10, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:39'),
(910, 94, 'Mka Piggery', NULL, 6, 2, 14, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:39'),
(911, 94, 'Montemar Beach Club Inc.', NULL, 6, 2, 10, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:39'),
(912, 94, 'Morong Star Beach Resort', NULL, 6, 2, 16, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:39'),
(913, 94, 'Mountain Resort', NULL, 6, 2, 14, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:39'),
(914, 94, 'Ndc Farm', NULL, 6, 2, 14, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:39'),
(915, 94, 'Next Generation Power Technology Corp.', NULL, 6, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:39'),
(916, 94, 'Norchicks Farm', NULL, 6, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:39'),
(917, 94, 'Orani Green Coating, Inc.', NULL, 6, 2, 17, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:39'),
(918, 94, 'Oyanib Poultry Farm', NULL, 6, 2, 18, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:39'),
(919, 94, 'Perpetual Prime Mfg. Inc.', NULL, 6, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:39'),
(920, 94, 'Phil. Foremost Milling Corp.', NULL, 6, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:39'),
(921, 94, 'Philcement Mariveles Cement Terminal Project', NULL, 6, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:39'),
(922, 94, 'R.m. Seaview Inland Resort', NULL, 6, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:39'),
(923, 94, 'Rancho Bernardo Inland Resort', NULL, 6, 2, 10, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:40'),
(924, 94, 'Raquel Santiago Poultry And Piggery Production', NULL, 6, 2, 14, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:40'),
(925, 94, 'Rcd Royale Homes Bataan', NULL, 6, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:40'),
(926, 94, 'Samson Chicken Producing', NULL, 6, 2, 14, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:40'),
(927, 94, 'San Miguel Brewery, Inc.', NULL, 6, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:40'),
(928, 94, 'San Miguel Foods Inc.-bez, Mariveles, Bataan', NULL, 6, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:40'),
(929, 94, 'Seabreeze Verandas Condominium', NULL, 6, 2, 16, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:40'),
(930, 94, 'Seafront Shipyard And Port Terminal Services Corp.', NULL, 6, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:40'),
(931, 94, 'Seafront Shipyard And Port Terminal Services Corporation', NULL, 6, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:40'),
(932, 94, 'Sunrise Power Corporation- 23 Mw Diesel/bunker Fired Power Plant', NULL, 6, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:40'),
(933, 94, 'The Oriental Hotel - Bataan', NULL, 6, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:40');
INSERT INTO `establishment` (`establishment_id`, `assigned_inspector_id`, `name`, `proponent`, `department_id`, `province`, `municipality`, `district`, `barangay`, `psic_code`, `product_name`, `longitude`, `latitude`, `nature_business`, `year_stablished`, `operating_hours_hour`, `operating_days_week`, `operating_days_year`, `name_contact_person`, `position_contact_person`, `name_managing_head`, `name_pco`, `pco_accreditation_no`, `no_personnel`, `pco_effectivity_date`, `phone_no`, `email_address`, `status`, `date_updated`, `date_created`) VALUES
(934, 94, 'Tony Rose Resort', NULL, 6, 2, 14, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:40'),
(935, 94, 'Total Service Station Freeport Bataan', NULL, 6, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:40'),
(936, 94, 'Twin Hk Import & Export Corporation', NULL, 6, 2, 16, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:40'),
(937, 94, 'Vista Venice Highland Resort', NULL, 6, 2, 16, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:40'),
(938, 94, 'West Shore Devt. Corp. (eco-tourism)', NULL, 6, 2, 10, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:40'),
(939, 74, '3r Buying Palay And Rice Mill', NULL, 1, 6, 114, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:40'),
(940, 74, 'Buco Lpg Refilling Station', NULL, 1, 5, 81, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:40'),
(941, 74, 'Concepcion Farms, Inc.', NULL, 1, 6, 103, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:40'),
(942, 74, 'Dmia Terminal Expansion Project Phase 1', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:40'),
(943, 74, 'Donggwang Clark Corp', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:40'),
(944, 74, 'Dongnam Marketing Phils. Corporation', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:40'),
(945, 74, 'Dta Petrol And Service Station', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:40'),
(946, 74, 'Dubor Backtrennmittel Und Apparatebau Ag Philippines, Inc', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:40'),
(947, 74, 'Elman Gas Station', NULL, 1, 5, 81, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:40'),
(948, 74, 'Erisoil Petroleum Products', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:40'),
(949, 74, 'Everkings Corporation', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:40'),
(950, 74, 'Farenceti Services Incorporated', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:40'),
(951, 74, 'First Vcad Carpentry', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:41'),
(952, 74, 'Ggml Farm', NULL, 1, 3, 43, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:41'),
(953, 74, 'Global Oil Hauz - Capihan, San Rafael', NULL, 1, 3, 43, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:41'),
(954, 74, 'Globe Telecom Inc. (libis, San Rafael)', NULL, 1, 3, 43, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:41'),
(955, 74, 'Globe Telecom Inc. (maronguillo, San Rafael)', NULL, 1, 3, 43, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:41'),
(956, 74, 'Globe Telecom Inc. (pasong Intsik, San Rafael)', NULL, 1, 3, 43, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:41'),
(957, 74, 'Globe Telecom, Inc (candaba)', NULL, 1, 5, 81, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:41'),
(958, 74, 'Globe Telecom, Inc. (candaba 4)', NULL, 1, 5, 81, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:41'),
(959, 74, 'Jelly Cham Manufacturing Corporation', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:41'),
(960, 74, 'Jocelyn Forge Industrial Park', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:41'),
(961, 74, 'Jo-el Malhacan Petron S/s', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:41'),
(962, 74, 'Jollibee Ema Town Center', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:41'),
(963, 74, 'Krn Poultry', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:41'),
(964, 74, 'La Maja Rica Hotel', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:41'),
(965, 74, 'Lamasia Builders And Supply Corp.', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:41'),
(966, 74, 'Land Bank Of The Philippines - Tarlac Branch', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:41'),
(967, 74, 'Lv Shell Filling Station', NULL, 1, 6, 103, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:41'),
(968, 74, 'Math Breeder Farm, Inc.', NULL, 1, 3, 36, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:41'),
(969, 74, 'Maxima Agro Corp.', NULL, 1, 3, 36, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:41'),
(970, 74, 'Mq Agri Unlimited Inc.', NULL, 1, 3, 36, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:41'),
(971, 74, 'Pandi Livestock Producers Mktg. Corp', NULL, 1, 3, 36, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:41'),
(972, 74, 'Petrofusion And Energy Corporation', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:41'),
(973, 74, 'Petron Corporation -coss Pampanga', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:41'),
(974, 74, 'Petron Gasoline Service Station (clark)', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:41'),
(975, 74, 'Petron Service Station / Jb Clark Gas Station', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:41'),
(976, 74, 'Phil. Science High School-central Luzon Campus', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:41'),
(977, 74, 'Pri Logistics Properties Inc.', NULL, 1, 6, 113, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:41'),
(978, 74, 'Rene F. Gaviola (resort)', NULL, 1, 6, 113, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:41'),
(979, 74, 'Smart Communications, Inc-loma De Gato Cell Site', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:41'),
(980, 74, 'Smart Communications, Inc-marilao - Pandayan Cell Site', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:41'),
(981, 74, 'Smart Communications, Inc-marilao Tp Cell Site', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:42'),
(982, 74, 'Smart Communications, Inc-marilao-sta Rosa Cell Site', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:42'),
(983, 74, 'Wow Poultry Egg Farm', NULL, 1, 6, 113, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:42'),
(984, 74, 'Ziqin Agri-vent Corp.', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:42'),
(985, 74, 'Zygelle Place Home', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:42'),
(986, 89, 'Agustin Leisure Grove Inc.', NULL, 3, 1, 5, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:42'),
(987, 89, 'Amco Beach Resort', NULL, 3, 1, 1, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:42'),
(988, 89, 'Amco Beach Resort (extension)', NULL, 3, 1, 1, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:42'),
(989, 89, 'Amco Diguisit Lodge & Restaurant', NULL, 3, 1, 1, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:42'),
(990, 89, 'Amihan Aplaya Baler Accomodation', NULL, 3, 1, 1, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:42'),
(991, 89, 'Aurora Construction & Development Enterprise', NULL, 3, 1, 8, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:42'),
(992, 89, 'Aurora Pacific Economic Zone And Freeport Authority', NULL, 3, 1, 2, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:42'),
(993, 89, 'Aurora Pacific Economic Zone And Freeport Authority/nha-apeco Nayon Kalikasan Housing Project', NULL, 3, 1, 2, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:42'),
(994, 89, 'Ava Padiernos Petron Station', NULL, 3, 1, 5, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:42'),
(995, 89, 'Awel Seashore Inn', NULL, 3, 1, 1, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:42'),
(996, 89, 'Bahia De Baler Extension', NULL, 3, 1, 1, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:42'),
(997, 89, 'Bahia De Baler Hotel/resort', NULL, 3, 1, 1, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:42'),
(998, 89, 'Baler Water District', NULL, 3, 1, 1, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:42'),
(999, 89, 'Basco Petron Station', NULL, 3, 1, 1, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:42'),
(1000, 89, 'Batis Ni Juan Leisureland', NULL, 3, 1, 6, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:42'),
(1001, 89, 'BayÃ¢â‚¬â„¢s Inn Resort & Restaurant', NULL, 3, 1, 1, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:42'),
(1002, 89, 'Bella Vita Beach Resort', NULL, 3, 1, 6, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:42'),
(1003, 89, 'CarmenÃ¢â‚¬â„¢s Piggery Farm', NULL, 3, 1, 8, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:42'),
(1004, 89, 'Cote Beach Resort & Camping Site', NULL, 3, 1, 6, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:43'),
(1005, 89, 'Cpd Sunrise Gasoline Refilling Station', NULL, 3, 1, 7, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:43'),
(1006, 89, 'Development Bank Of The Philippines - Baler Branch', NULL, 3, 1, 3, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:43'),
(1007, 89, 'Dinadiawan Agri Resort And Development', NULL, 3, 1, 6, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:43'),
(1008, 89, 'Dipaculao Sanitary Landfill Facility', NULL, 3, 1, 6, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:43'),
(1009, 89, 'Ecomarket Solutions, Inc', NULL, 3, 1, 3, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:43'),
(1010, 89, 'Ecopetrol Gasoline Refilling Station (maria Aurora)', NULL, 3, 1, 7, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:43'),
(1011, 89, 'Ecopetrol Gasoline Refilling Station (slamac)', NULL, 3, 1, 7, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:43'),
(1012, 89, 'Edshie Gasoline Refilling Station', NULL, 3, 1, 1, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:43'),
(1013, 89, 'El Oceano Casiguran Resort', NULL, 3, 1, 2, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:43'),
(1014, 89, 'Elimac Prime Holding S, Inc. (puregold Maria Aurora', NULL, 3, 1, 7, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:43'),
(1015, 89, 'Ellimac Prime Holdings, Inc.', NULL, 3, 1, 1, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:43'),
(1016, 89, 'Emerill Inn', NULL, 3, 1, 1, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:43'),
(1017, 89, 'Exson Enterprises Company (seaoil)', NULL, 3, 1, 1, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:43'),
(1018, 89, 'Globe Telecommunication Inc. (maria Aurora)', NULL, 3, 1, 7, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:43'),
(1019, 89, 'Globe Telecommunication, Inc. (paltic, Dingalan)', NULL, 3, 1, 5, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:43'),
(1020, 89, 'Halos Enterprises', NULL, 3, 1, 6, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:43'),
(1021, 89, 'Isla Virginia Resort', NULL, 3, 1, 1, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:43'),
(1022, 89, 'Jesus M. Pineda', NULL, 3, 1, 2, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:43'),
(1023, 89, 'Jollibee Baler', NULL, 3, 1, 1, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:43'),
(1024, 89, 'June Samano Home Stay', NULL, 3, 1, 1, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:43'),
(1025, 89, 'Juvan Gas Refill (calangcuasan, Casiguran)', NULL, 3, 1, 2, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:43'),
(1026, 89, 'Juvan Gas Refill (calantas, Casiguran)', NULL, 3, 1, 2, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:43'),
(1027, 89, 'Juvan Gas Refill (dinalungan)', NULL, 3, 1, 4, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:43'),
(1028, 89, 'La Aniao Beach Resort', NULL, 3, 1, 1, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:43'),
(1029, 89, 'Lee YonÃ¢â‚¬â„¢s Oceanfront Inn', NULL, 3, 1, 1, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:43'),
(1030, 89, 'Lorentes Resort And Catering Services', NULL, 3, 1, 7, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:44'),
(1031, 89, 'M. Moreno Lodge & Restaurant', NULL, 3, 1, 1, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:44'),
(1032, 89, 'Malamig Traveller\'s Inn & Farm Resort', NULL, 3, 1, 1, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:44'),
(1033, 89, 'Maria Auorora Petron Service Station', NULL, 3, 1, 7, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:44'),
(1034, 89, 'Mrl Providers Gasoline Refilling Station', NULL, 3, 1, 7, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:44'),
(1035, 89, 'Nalu Surf Camp', NULL, 3, 1, 1, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:44'),
(1036, 89, 'Noel Carl\'s Garden & Resort', NULL, 3, 1, 1, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:44'),
(1037, 89, 'Npc Casiguran Diesel Power Plant', NULL, 3, 1, 2, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:44'),
(1038, 89, 'Pedervera Beach Resort', NULL, 3, 1, 1, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:44'),
(1039, 89, 'Petro Gazz', NULL, 3, 1, 7, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:44'),
(1040, 89, 'Petron Bulilit Gasoline Refilling Station', NULL, 3, 1, 6, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:44'),
(1041, 89, 'Petron Corporation (purok 6, Reserva, Baler)', NULL, 3, 1, 1, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:44'),
(1042, 89, 'Petron Corporation (reserva, Baler)', NULL, 3, 1, 1, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:44'),
(1043, 89, 'Playa Azul Hotel', NULL, 3, 1, 1, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:44'),
(1044, 89, 'Ptc Energy Incorporated', NULL, 3, 1, 4, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:44'),
(1045, 89, 'Ptc Energy Incorporated - 1.67 Mw Diteki Hydroelectric Power Project', NULL, 3, 1, 8, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:44'),
(1046, 89, 'Punta De Baler Hotel', NULL, 3, 1, 1, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:44'),
(1047, 89, 'Punta Sierra Verde Resort, Inc.', NULL, 3, 1, 4, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:44'),
(1048, 89, 'Rss Gasoline Staiton', NULL, 3, 1, 7, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:44'),
(1049, 89, 'Sam Pinto, Inc. Ã¢â‚¬â€œ LÃ¢â‚¬â„¢ Sirene Resort', NULL, 3, 1, 1, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:44'),
(1050, 89, 'Sands And Stars Beach Resort', NULL, 3, 1, 6, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:44'),
(1051, 89, 'Seasta Beach Resort', NULL, 3, 1, 1, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:44'),
(1052, 89, 'Smart Communications, Inc. (3 Poblacion)', NULL, 3, 1, 7, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:44'),
(1053, 89, 'Smart Communications, Inc. (brgy. 5, Baler)', NULL, 3, 1, 1, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:44'),
(1054, 89, 'Smart Communications, Inc. (casiguran Ã¢â‚¬â€œ Esteves Cell Site)', NULL, 3, 1, 2, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:44'),
(1055, 89, 'Smart Communications, Inc. (dilasag Rs Cell Site)', NULL, 3, 1, 3, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:44'),
(1056, 89, 'Smart Communications, Inc. (maligaya, Dilasag)', NULL, 3, 1, 3, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:44'),
(1057, 89, 'Smart Communications, Inc. (maria Aurora Cell Site)', NULL, 3, 1, 7, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:44'),
(1058, 89, 'Smart Communications, Inc. (paltic, Dingalan)', NULL, 3, 1, 5, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:44'),
(1059, 89, 'Smart Communications, Inc. (san Luis - Ditumabo Cell Site)', NULL, 3, 1, 6, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:44'),
(1060, 89, 'Super D Gas Refilling Station', NULL, 3, 1, 7, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:44'),
(1061, 89, 'The Farm Beach House & Fishing Resort', NULL, 3, 1, 6, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:45'),
(1062, 89, 'Ultimate Adventures Lodging And Camp Site', NULL, 3, 1, 1, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:45'),
(1063, 89, 'University Of The Philippines Manila School Of Health Sciences', NULL, 3, 1, 1, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:45'),
(1064, 89, 'Vista Aurora Inn & Restaurant', NULL, 3, 1, 1, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:45'),
(1065, 89, 'White Plains Cottages', NULL, 3, 1, 6, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:45'),
(1066, 107, 'Concrete Stone Precast Factory Project', NULL, 6, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:45'),
(1067, 107, 'Almatech Manufacturing Corp.', NULL, 6, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:45'),
(1068, 107, 'Amc28 Enterprise Shell Gasoline Station', NULL, 6, 2, 19, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:45'),
(1069, 107, 'Amica North Residences', NULL, 6, 2, 10, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:45'),
(1070, 107, 'Amica Residences (orion Bataan) Project', NULL, 6, 2, 18, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:45'),
(1071, 107, 'Amica Residences-parang', NULL, 6, 2, 10, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:45'),
(1072, 107, 'Annjoline Resort', NULL, 6, 2, 17, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:45'),
(1073, 107, 'Bataan Combined Cycle Power Plant-panasia Inc', NULL, 6, 2, 14, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:45'),
(1074, 107, 'Bataan Dreamtime Properties Inc. (resort)Ã‚ ', NULL, 6, 2, 10, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:45'),
(1075, 107, 'Bella Perez Land Development With Quarry', NULL, 6, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:45'),
(1076, 107, 'Bluvali Beach Resort', NULL, 6, 2, 16, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:45'),
(1077, 107, 'Citron Builders And Supplies', NULL, 6, 2, 10, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:45'),
(1078, 107, 'Cresta De Oro Phil. Inc.', NULL, 6, 2, 10, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:45'),
(1079, 107, 'Cuevas Ville', NULL, 6, 2, 18, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:45'),
(1080, 107, 'Danieldanica Gas Station', NULL, 6, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:45'),
(1081, 107, 'Dlx Bags Philippines Inc.', NULL, 6, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:45'),
(1082, 107, 'Dong-in Recreational Equipment Mfg.corp.', NULL, 6, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:45'),
(1083, 107, 'Dream Skyville', NULL, 6, 2, 10, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:45'),
(1084, 107, 'Dwellings', NULL, 6, 2, 17, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:45'),
(1085, 107, 'Eagle Cement Corp.-limay Slag Grinding Mill  Plant', NULL, 6, 2, 14, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:45'),
(1086, 107, 'Ebg Fuel & Service Station', NULL, 6, 2, 18, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:45'),
(1087, 107, 'Eduardo Del Rosario Crushing Plant', NULL, 6, 2, 16, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:45'),
(1088, 107, 'Fuel Life Gas Station', NULL, 6, 2, 16, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:45'),
(1089, 107, 'Fuel Plus Trading', NULL, 6, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:45'),
(1090, 107, 'Gaz 360 Refilling Station', NULL, 6, 2, 17, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:45'),
(1091, 107, 'Green Oil Gas Station', NULL, 6, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:45'),
(1092, 107, 'Gulf Gasoline Station', NULL, 6, 2, 18, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:45'),
(1093, 107, 'Hdp (bataan) Phils., Inc.', NULL, 6, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:45'),
(1094, 107, 'Jaic Petron Station', NULL, 6, 2, 19, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:46'),
(1095, 107, 'Ja-phil International Trading Corporation', NULL, 6, 2, 16, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:46'),
(1096, 107, 'Jomelle Petron Service Center', NULL, 6, 2, 14, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:46'),
(1097, 107, 'Kidsfarm Inc.', NULL, 6, 2, 18, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:46'),
(1098, 107, 'Lumina Pilar', NULL, 6, 2, 19, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:46'),
(1099, 107, 'Mans Forest Inland Resort And Store', NULL, 6, 2, 14, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:46'),
(1100, 107, 'Mighty Mix, Inc. Orani Bataan', NULL, 6, 2, 17, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:46'),
(1101, 107, 'Mitsumi Phis., Inc.', NULL, 6, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:46'),
(1102, 107, 'N.d.c. Farm', NULL, 6, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:46'),
(1103, 107, 'Oilbox Gasoline Station', NULL, 6, 2, 19, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:46'),
(1104, 107, 'Pavi Green Orion Solar Power Plant', NULL, 6, 2, 18, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:46'),
(1105, 107, 'Petron Gasoline Station', NULL, 6, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:46'),
(1106, 107, 'Philippine National Oil Company (pnoc)', NULL, 6, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:46'),
(1107, 107, 'Pishue Realty & Development Corporation', NULL, 6, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:46'),
(1108, 107, 'Premium Megastructures Inc. (batching Plant)', NULL, 6, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:46'),
(1109, 107, 'Premium Megastructures Inc. (crusher Plant)', NULL, 6, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:46'),
(1110, 107, 'Premium Megastructures Inc. (port And Causeway)', NULL, 6, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:46'),
(1111, 107, 'Ptt Mariveles', NULL, 6, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:46'),
(1112, 107, 'Redmel Gas Retailing', NULL, 6, 2, 17, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:46'),
(1113, 107, 'Residential Subdivision Project (san Antonio Hills)', NULL, 6, 2, 10, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:46'),
(1114, 107, 'Reyeld Tow Nsite Shipyard Corporation', NULL, 6, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:46'),
(1115, 107, 'Rnk Trading', NULL, 6, 2, 18, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:46'),
(1116, 107, 'Rockchips Enterprises', NULL, 6, 2, 16, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:46'),
(1117, 107, 'Seaview Highland Subdivision', NULL, 6, 2, 10, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:46'),
(1118, 107, 'Sunny Homes', NULL, 6, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:46'),
(1119, 107, 'Sunset Cove Beach Resort', NULL, 6, 2, 16, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:47'),
(1120, 107, 'Trivea Phase 3', NULL, 6, 2, 14, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:47'),
(1121, 107, 'V.p. Roque Concrete Batching Plant', NULL, 6, 2, 14, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:47'),
(1122, 107, 'Vortex Gas Station', NULL, 6, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:47'),
(1123, 107, 'Zaccheus Farm Estates 1918, Inc.', NULL, 6, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:47'),
(1124, 114, 'Altrins Farm - B', NULL, 11, 2, 12, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:47'),
(1125, 114, 'Arachik, Incorporated', NULL, 11, 2, 17, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:47'),
(1126, 114, 'Bioteque Medical Philippines, Incorporated', NULL, 11, 2, 13, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:47'),
(1127, 114, 'Brightfields Agribusiness Corporation', NULL, 11, 2, 20, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:47'),
(1128, 114, 'Carlos T. Alzul Farm', NULL, 11, 2, 17, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:47'),
(1129, 114, 'Cashleym Farm', NULL, 11, 2, 12, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:47'),
(1130, 114, 'Delicioso Chicken Farm', NULL, 11, 2, 12, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:47'),
(1131, 114, 'Dilgonz Const. Corp.', NULL, 11, 2, 11, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:47'),
(1132, 114, 'Elvira\'s Poultry Farm', NULL, 11, 2, 11, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:47'),
(1133, 114, 'Ganzon Gasoline Station', NULL, 11, 2, 9, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:47'),
(1134, 114, 'Glori Farms', NULL, 11, 2, 9, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:47'),
(1135, 114, 'Golden Green Farm', NULL, 11, 2, 11, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:47'),
(1136, 114, 'Hilltop Piggery Farm', NULL, 11, 2, 11, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:47'),
(1137, 114, 'Jby Petro Trading & Sales, Incorporated (abucay)', NULL, 11, 5, 98, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:47'),
(1138, 114, 'Jby Petro Trading And Sales, Incorporated (orani)', NULL, 11, 2, 17, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:47'),
(1139, 114, 'Jezka Agri Ventures Corporation', NULL, 11, 2, 13, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:47'),
(1140, 114, 'Prime Point Resources Corporation Poultry Hatchery', NULL, 11, 2, 20, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:47'),
(1141, 114, 'Robles Farm', NULL, 11, 3, 29, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:47'),
(1142, 114, 'Savemore Market Dinalupihan', NULL, 11, 2, 12, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:47'),
(1143, 114, 'Sir IÃƒâ€˜igo Piggery', NULL, 11, 2, 12, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:47'),
(1144, 114, 'Solana Solar Power ProjectÃ‚ Ã‚ ', NULL, 11, 2, 13, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:47'),
(1145, 114, 'Soriano Fishpond', NULL, 11, 2, 17, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:47'),
(1146, 114, 'Sumi Philippines Wiring Corporation', NULL, 11, 2, 13, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:47'),
(1147, 114, 'Sunglao Mini Rice Mill', NULL, 11, 2, 13, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:47'),
(1148, 114, 'Tang Long Plastics', NULL, 11, 2, 12, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:48'),
(1149, 114, 'Tipo Fuel Refilling Station', NULL, 11, 2, 12, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:48'),
(1150, 114, 'Tip-o Fuel Refilling Station', NULL, 11, 2, 12, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:48'),
(1151, 114, 'Total Gasoline Refilling Station (luis C. Vitug)', NULL, 11, 2, 12, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:48'),
(1152, 114, 'Vanhengson Farm Corporation', NULL, 11, 2, 12, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:48'),
(1153, 114, 'Vantage Point ResortÃ‚ Ã‚ ', NULL, 11, 2, 13, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:48'),
(1154, 114, 'Ver-sil\'s Farm', NULL, 11, 2, 9, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:48'),
(1155, 114, 'Villa De Vianzon ResortÃ‚ Ã‚ ', NULL, 11, 2, 13, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:48'),
(1156, 114, 'Vortex Gas Station', NULL, 11, 2, 13, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:48'),
(1157, 114, 'Wynnpool Industrial Gases, Incorporated', NULL, 11, 2, 13, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:48'),
(1158, 91, '18 Hole Golf Course And Country Club Project', NULL, 5, 4, 47, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:48'),
(1159, 91, 'Abar Ricemill Corp (formerly Rdp Ricemill & Trading)', NULL, 5, 4, 69, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:48'),
(1160, 91, 'Abar Ricemill I & Ii', NULL, 5, 4, 69, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:48'),
(1161, 91, 'Aliaga Farmers Ricemill', NULL, 5, 4, 45, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:48'),
(1162, 91, 'Avisha Farm', NULL, 5, 4, 75, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:48'),
(1163, 91, 'Bahamas Waterpark Hotel And Resort', NULL, 5, 4, 71, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:48'),
(1164, 91, 'Bayanihan Shell Service Center', NULL, 5, 4, 52, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:48'),
(1165, 91, 'Bbgm Ricemill', NULL, 5, 4, 69, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:48'),
(1166, 91, 'Beavans Farm', NULL, 5, 4, 64, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:48'),
(1167, 91, 'Belena 21 Corporation', NULL, 5, 4, 53, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:48'),
(1168, 91, 'Belena Petron Station', NULL, 5, 4, 69, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:48'),
(1169, 91, 'Bmd Motor / Isuzu Cabanatuan', NULL, 5, 4, 47, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:48');
INSERT INTO `establishment` (`establishment_id`, `assigned_inspector_id`, `name`, `proponent`, `department_id`, `province`, `municipality`, `district`, `barangay`, `psic_code`, `product_name`, `longitude`, `latitude`, `nature_business`, `year_stablished`, `operating_hours_hour`, `operating_days_week`, `operating_days_year`, `name_contact_person`, `position_contact_person`, `name_managing_head`, `name_pco`, `pco_accreditation_no`, `no_personnel`, `pco_effectivity_date`, `phone_no`, `email_address`, `status`, `date_updated`, `date_created`) VALUES
(1170, 91, 'Cabanatuan City Water District (cruz Roja Pumping Station)', NULL, 5, 4, 47, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:48'),
(1171, 91, 'Cabanatuan City Water District (dicarma Pumping Station)', NULL, 5, 4, 47, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:48'),
(1172, 91, 'Cabanatuan City Water District (ibabao-bana Pumping Station)', NULL, 5, 4, 47, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:48'),
(1173, 91, 'Cabanatuan City Water District (pangatian Pumping Station)', NULL, 5, 4, 47, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:48'),
(1174, 91, 'Cabanatuan Meat Products', NULL, 5, 4, 47, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:48'),
(1175, 91, 'Car Depot Commercial Phils. (calipahan)', NULL, 5, 4, 74, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:48'),
(1176, 91, 'Ce Casecnan Water And Energy Company, Inc', NULL, 5, 4, 63, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:48'),
(1177, 91, 'Charoen Pokhand Foods Philippines Corp. - Bbf 7', NULL, 5, 4, 47, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:48'),
(1178, 91, 'Charoen Pokhand Foods Philippines Corp. - Bbf5', NULL, 5, 4, 64, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:48'),
(1179, 91, 'Charoen Pokhand Foods Philippines Corp. - Bbf6', NULL, 5, 4, 64, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:48'),
(1180, 91, 'Chickenero Group Inc.', NULL, 5, 4, 65, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:49'),
(1181, 91, 'Citymall Commercial Center Inc.', NULL, 5, 4, 72, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:49'),
(1182, 91, 'Cropking Chemicals Inc', NULL, 5, 4, 46, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:49'),
(1183, 91, 'D. Libunao Gas Manufacturing Corporation', NULL, 5, 4, 52, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:49'),
(1184, 91, 'Dreamwater Fun Resort', NULL, 5, 4, 64, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:49'),
(1185, 91, 'Easter Asialand Realty And Development Corporation', NULL, 5, 4, 62, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:49'),
(1186, 91, 'Easter Asialand Realty And Development Corporation (hog)', NULL, 5, 4, 72, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:49'),
(1187, 91, 'Eastern Asialand Development Corp.', NULL, 5, 4, 72, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:49'),
(1188, 91, 'Ela & Twins Gas Station', NULL, 5, 4, 60, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:49'),
(1189, 91, 'Enzo Gas Station', NULL, 5, 4, 55, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:49'),
(1190, 91, 'First Cabanatuan Ventures Corporation (fcvc)- 30 Mw Bunker-fired Power Plant Expansion', NULL, 5, 4, 47, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:49'),
(1191, 91, 'First General Hydro Power Corp. (masiway Hydroelectric Power)', NULL, 5, 4, 63, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:49'),
(1192, 91, 'Grass Gold Renewable Energy Corporation', NULL, 5, 4, 59, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:49'),
(1193, 91, 'Green Innovations For Tomorrow Corporation', NULL, 5, 4, 74, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:49'),
(1194, 91, 'Gt Oil', NULL, 5, 4, 69, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:49'),
(1195, 91, 'Ivory Gallus Growers', NULL, 5, 4, 76, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:49'),
(1196, 91, 'J.rosa Aggregates And Ready-mix Concrete', NULL, 5, 4, 46, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:49'),
(1197, 91, 'Jem 777 Livestock Corp.', NULL, 5, 4, 53, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:49'),
(1198, 91, 'Jet Farm', NULL, 5, 4, 67, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:49'),
(1199, 91, 'Jmv Ricemill', NULL, 5, 4, 69, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:49'),
(1200, 91, 'Jonleo Ricemill', NULL, 5, 4, 69, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:49'),
(1201, 91, 'Joseph Ricemill Corp. I', NULL, 5, 4, 69, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:49'),
(1202, 91, 'Khaezy Poultry Farm', NULL, 5, 4, 64, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:49'),
(1203, 91, 'La Fuente Shell Service Station', NULL, 5, 4, 72, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:49'),
(1204, 91, 'Leivy Lance Resort', NULL, 5, 4, 51, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:49'),
(1205, 91, 'Leong Hup (philippines), Inc. - 1', NULL, 5, 4, 48, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:49'),
(1206, 91, 'Leticia T. Sanqui Enterprises', NULL, 5, 4, 69, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:49'),
(1207, 91, 'Marklein Ricemill', NULL, 5, 4, 52, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:50'),
(1208, 91, 'Master Stone Dev\'t. & Contruction Corp.', NULL, 5, 4, 47, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:50'),
(1209, 91, 'Mia\'s Ricemill (formerly Val Palilio Ricemill)', NULL, 5, 4, 74, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:50'),
(1210, 91, 'Michelle Pigland Farm Corp. ( Pl Farm)', NULL, 5, 4, 56, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:50'),
(1211, 91, 'Ne Pacific Mall', NULL, 5, 4, 47, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:50'),
(1212, 91, 'Oliver Enterprises (mechanical Drier)', NULL, 5, 4, 74, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:50'),
(1213, 91, 'Oro Oxygen Corp.', NULL, 5, 4, 72, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:50'),
(1214, 91, 'Oro Oxygen Corporation - Guimba, Nueva Ecija', NULL, 5, 4, 55, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:50'),
(1215, 91, 'Pabling Ricemill', NULL, 5, 4, 55, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:50'),
(1216, 91, 'Panela\'s Gas Station', NULL, 5, 4, 47, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:50'),
(1217, 91, 'Pantabangan Petron Bulilit Station', NULL, 5, 4, 63, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:50'),
(1218, 91, 'Petron Corporation - Jcs', NULL, 5, 4, 47, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:50'),
(1219, 91, 'Phil. Rice Research Institute', NULL, 5, 4, 71, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:50'),
(1220, 91, 'Philippine Carabao Center', NULL, 5, 4, 71, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:50'),
(1221, 91, 'R.o Cartas Ricemill', NULL, 5, 4, 71, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:50'),
(1222, 91, 'Rbo Farm', NULL, 5, 4, 62, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:50'),
(1223, 91, 'Richfoods Livestock Farms Co. Ltd.', NULL, 5, 4, 60, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:50'),
(1224, 91, 'Rjs Holdings, Inc.', NULL, 5, 4, 74, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:50'),
(1225, 91, 'Robinsons Place Gapan', NULL, 5, 4, 52, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:50'),
(1226, 91, 'Robinsons Supermarket Corp. (robinsons Townville)', NULL, 5, 4, 47, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:50'),
(1227, 91, 'Royce Motor Center Inc.', NULL, 5, 4, 47, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:50'),
(1228, 91, 'Rp Sanchez Ricemill', NULL, 5, 4, 69, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:50'),
(1229, 91, 'Rtm Farm', NULL, 5, 4, 52, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:50'),
(1230, 91, 'S&r Membership Shopping Cabanatuan/kareila Management Corp.', NULL, 5, 4, 47, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:50'),
(1231, 91, 'Saint Nichols Grains', NULL, 5, 4, 52, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:50'),
(1232, 91, 'San Jose City I Power Corporation', NULL, 5, 4, 69, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:50'),
(1233, 91, 'Smart Communications, Inc-b. Concepcion Cell Site', NULL, 5, 4, 48, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:50'),
(1234, 91, 'Smart Communications, Inc-bitas Cell Site', NULL, 5, 4, 47, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:50'),
(1235, 91, 'Smart Communications, Inc-bongabon Cell Site', NULL, 5, 4, 46, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:50'),
(1236, 91, 'Smart Communications, Inc-cabanatuan 5 - Mayapyap Cell Site', NULL, 5, 4, 47, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:50'),
(1237, 91, 'Smart Communications, Inc-carranglan Cell Site', NULL, 5, 4, 49, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:50'),
(1238, 91, 'Ssr Agri Business Corp.', NULL, 5, 4, 52, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:50'),
(1239, 91, 'Sta Rita Ricemill (ne)', NULL, 5, 4, 71, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:50'),
(1240, 91, 'Sycamore Bukid Manukan Inc.', NULL, 5, 4, 52, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:51'),
(1241, 91, 'Toyota Nueva Ecija, Inc.', NULL, 5, 4, 72, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:51'),
(1242, 91, 'V. Palilio Corporation (b)', NULL, 5, 4, 45, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:51'),
(1243, 91, 'V. Panlilio Corporation', NULL, 5, 4, 45, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:51'),
(1244, 91, 'Vc Palilio Ricemill', NULL, 5, 4, 74, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:51'),
(1245, 91, 'Villa Gonzales Poultry Farm', NULL, 5, 4, 72, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:51'),
(1246, 91, 'Vs Gripal Power Corporation', NULL, 5, 4, 69, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:51'),
(1247, 91, 'Vs Gripal Ricemill 1 & 2', NULL, 5, 4, 69, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:51'),
(1248, 91, 'Walter Mart Gapan', NULL, 5, 4, 52, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:51'),
(1249, 91, 'Waltermart Shopping Center - Talavera', NULL, 5, 4, 74, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:51'),
(1250, 91, 'Waltermart Shopping Center San Jose', NULL, 5, 4, 69, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:51'),
(1251, 91, 'Zaragoza Shell Station', NULL, 5, 4, 76, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:51'),
(1252, 108, 'Aboitiz Land, Inc.', NULL, 11, 6, 102, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:51'),
(1253, 108, 'Agb Agriventures Inc.', NULL, 11, 6, 103, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:51'),
(1254, 108, 'Aida Ordona Quarry (manganese)', NULL, 11, 6, 102, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:51'),
(1255, 108, 'Anferni Kim Martinez Commercial Sand And GravelÃ‚ Ã‚ ', NULL, 11, 6, 102, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:51'),
(1256, 108, 'Antonio C. Maniti Gasoline Station', NULL, 11, 6, 116, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:51'),
(1257, 108, 'Antonio Maniti Diesel Gasoline Station', NULL, 11, 6, 116, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:51'),
(1258, 108, 'Apung Pabling Petron (snb)', NULL, 11, 6, 103, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:51'),
(1259, 108, 'Arnold Mendoza Sand Quarry', NULL, 11, 6, 102, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:51'),
(1260, 108, 'Asephil Manufacturing Corporation', NULL, 11, 6, 102, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:51'),
(1261, 108, 'Asiawide Land Master Incorporated', NULL, 11, 6, 103, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:51'),
(1262, 108, 'Bamban Tire & Rubber Recycling (bamban)', NULL, 11, 6, 116, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:51'),
(1263, 108, 'Baron Panlilio Agro-industrial Co. Ltd.', NULL, 11, 6, 105, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:51'),
(1264, 108, 'Baron Panlilio Agro-industrial Co. Ltd.Ã‚ Ã‚ ', NULL, 11, 6, 105, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:51'),
(1265, 108, 'Bermacel Breeze ResortÃ‚ Ã‚ ', NULL, 11, 6, 103, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:51'),
(1266, 108, 'Bm Morgado Enterprise', NULL, 11, 6, 116, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:51'),
(1267, 108, 'Bounty Farms, Incorporated (victoria Layer Farm)', NULL, 11, 6, 116, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:51'),
(1268, 108, 'Bounty Fresh Food, Incorporated', NULL, 11, 6, 103, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:51'),
(1269, 108, 'Brentwood Residences Ph. IiiÃ‚ Ã‚ ', NULL, 11, 6, 102, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:51'),
(1270, 108, 'Brookside Breeding And Genetics Corporation', NULL, 11, 6, 102, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:52'),
(1271, 108, 'Brygas Lpg Refilling Station', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:52'),
(1272, 108, 'Butul Small Scale Mining Mulit-purpose Coop.', NULL, 11, 6, 102, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:52'),
(1273, 108, 'Car Depot Commercial Phils. (cdcp) Corp. - La Paz', NULL, 11, 6, 105, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:52'),
(1274, 108, 'Celeca Agro Farm', NULL, 11, 4, 70, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:52'),
(1275, 108, 'Christine Feria Sand Quarry', NULL, 11, 6, 102, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:52'),
(1276, 108, 'Commercial Sand And Gravel Extraction ProjectÃ‚ Ã‚ ', NULL, 11, 6, 102, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:52'),
(1277, 108, 'Commercial Sand And Gravel Quarry Orlando Supan Jr.', NULL, 11, 6, 102, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:52'),
(1278, 108, 'Concepcion Farm Incorporated', NULL, 11, 6, 103, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:52'),
(1279, 108, 'Concepcion Farm, Incorporated', NULL, 11, 6, 103, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:52'),
(1280, 108, 'Concepcion Farms 1', NULL, 11, 6, 103, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:52'),
(1281, 108, 'Crystal Liquid Philippines, Incorporated (dela Paz)', NULL, 11, 5, 98, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:52'),
(1282, 108, 'Dennis Junio Manganese Extraction', NULL, 11, 6, 102, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:52'),
(1283, 108, 'Dizon Parks Home', NULL, 11, 6, 102, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:52'),
(1284, 108, 'Eagle T.m Development Corporation Commercial Sand And Gravel', NULL, 11, 6, 102, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:52'),
(1285, 108, 'Edk Farm', NULL, 11, 3, 29, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:52'),
(1286, 108, 'Emp Petroleum Outlet / Go Fuel Petroleum Outlet', NULL, 11, 5, 98, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:52'),
(1287, 108, 'Fil-am Foods Inc.', NULL, 11, 6, 103, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:52'),
(1288, 108, 'Flying V Gasoline Station', NULL, 11, 4, 68, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:52'),
(1289, 108, 'Frelin Poultry Farm', NULL, 11, 5, 83, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:52'),
(1290, 108, 'Friendly Farm', NULL, 11, 6, 100, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:52'),
(1291, 108, 'Funville Farm & Resort', NULL, 11, 2, 17, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:52'),
(1292, 108, 'G & S Farm & Hatchery', NULL, 11, 6, 102, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:53'),
(1293, 108, 'G And S Far And Hatchery', NULL, 11, 6, 102, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:53'),
(1294, 108, 'Garden Gate Poultry Farms', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:53'),
(1295, 108, 'Gd Canlas Gasoline Station', NULL, 11, 5, 80, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:53'),
(1296, 108, 'Ggas Gasoline StationÃ‚ Ã‚ ', NULL, 11, 5, 79, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:53'),
(1297, 108, 'Globe Telecom, Incorporated (anupul)', NULL, 11, 6, 116, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:53'),
(1298, 108, 'Globe Telecom, Incorporated (brgy. Del Rosario)', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:53'),
(1299, 108, 'Gold Man Touch Gasoline Station', NULL, 11, 6, 103, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:53'),
(1300, 108, 'Handog Industrial Gases Distributors, Incorporated', NULL, 11, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:53'),
(1301, 108, 'Jasfer Pelleting Plant', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:53'),
(1302, 108, 'Jcl Farm', NULL, 11, 6, 103, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:53'),
(1303, 108, 'Junria Rice Mill', NULL, 11, 6, 105, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:53'),
(1304, 108, 'Kenhason Farm', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:53'),
(1305, 108, 'La Paz Farm', NULL, 11, 6, 105, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:53'),
(1306, 108, 'Ma Mi J Farm', NULL, 11, 6, 105, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:53'),
(1307, 108, 'Mapaya Memorial Park', NULL, 11, 5, 83, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:53'),
(1308, 108, 'Mwm Hog Farm', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:53'),
(1309, 108, 'P.o.w.e.r. Organic Compost Fertilizer Facility', NULL, 11, 6, 103, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:53'),
(1310, 108, 'Pfmc Realty Holding, Incorporated', NULL, 11, 6, 103, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:53'),
(1311, 108, 'Pilmico Animal Nutrition Corporation (growfin 4)', NULL, 11, 6, 102, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:53'),
(1312, 108, 'Pilmico Animal Nutrition Corporation (swine Breeder 1)', NULL, 11, 6, 102, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:53'),
(1313, 108, 'Rellie Medenilla Poultry Farm - Concepcion', NULL, 11, 6, 103, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:53'),
(1314, 108, 'Republic Gas Corporation (bamban', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:53'),
(1315, 108, 'Roquitas Rice Mill', NULL, 11, 6, 116, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:53'),
(1316, 108, 'Rsu Rattan Furniture', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:53'),
(1317, 108, 'S & T Poultry Farm', NULL, 11, 6, 105, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:54'),
(1318, 108, 'S.h. Angeles Poultry Farm', NULL, 11, 5, 80, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:54'),
(1319, 108, 'Superior Breed Livestock', NULL, 11, 6, 103, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:54'),
(1320, 108, 'Tarlac Country Chicken Growing Corporation', NULL, 11, 6, 103, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:54'),
(1321, 108, 'Tarlac Victoria Piggery Farm, Incorporated', NULL, 11, 6, 116, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:54'),
(1322, 108, 'Tita\'s Special', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:54'),
(1323, 108, 'Unioil Petroleum Philippines Inc. (unioil Gasoline Station)', NULL, 11, 5, 80, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:54'),
(1324, 108, 'Unipower Feeds, Incorporated', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:54'),
(1325, 108, 'White Feather Agricultural Ventures, Incorporated', NULL, 11, 6, 100, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:54'),
(1326, 108, 'White Feathers Agricultural Ventures', NULL, 11, 6, 100, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:54'),
(1327, 108, 'White Feathers Agricultural Ventures, Incorporated', NULL, 11, 6, 100, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:54'),
(1328, 108, 'Woodsource, Incorporated', NULL, 11, 6, 103, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:54'),
(1329, 109, 'Acli Farm - Ascrop, Incorporated', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:54'),
(1330, 109, 'Aistwentynine Farms Company', NULL, 11, 5, 80, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:54'),
(1331, 109, 'Amaia Scapes San Fernando', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:54'),
(1332, 109, 'Angel Jun @ Mega Farm', NULL, 11, 5, 79, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:54'),
(1333, 109, 'Angeles City Water District (septage Treatment Plant)', NULL, 11, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:54'),
(1334, 109, 'Bataan 230kva Reinforcement Project', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:54'),
(1335, 109, 'Blessed Hope Mem. Park', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:54'),
(1336, 109, 'Bucad\'s Piggery', NULL, 11, 5, 83, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:54'),
(1337, 109, 'Bwsi - Clpi Branches, Incorporated (san Nicolas)', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:54'),
(1338, 109, 'Ck Shell Mexico Food, Inc.', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:54'),
(1339, 109, 'Dans Petron Service Station', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:54'),
(1340, 109, 'Faith Gasoline Station', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:54'),
(1341, 109, 'Fergus General Enterprises Corp. (fergus Gasoline Station)', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:54'),
(1342, 109, 'Fiesta Communities - Mexico Extension A', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:54'),
(1343, 109, 'Franchelle Farm', NULL, 11, 5, 98, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:54'),
(1344, 109, 'Globe Telecom, Incorporated (san Fernando)', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:54'),
(1345, 109, 'Globe Telecom, Incorporated (san Mateo)', NULL, 11, 6, 100, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:54'),
(1346, 109, 'Heinen Import And Export Corp', NULL, 11, 5, 80, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:54'),
(1347, 109, 'Hyundai Pampanga, Incorporated', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:54'),
(1348, 109, 'Interbev Philippines, Incorporated', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:54'),
(1349, 109, 'Jakin Boaz Recycling Centre Company', NULL, 11, 5, 80, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:54'),
(1350, 109, 'Jollibee Guagua', NULL, 11, 5, 83, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:55'),
(1351, 109, 'Jollibee Northwalk / Shell Og', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:55'),
(1352, 109, 'Jovan Plastic Recycling Corporation', NULL, 11, 5, 98, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:55'),
(1353, 109, 'Jumbo Jenra Dolores', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:55'),
(1354, 109, 'Kennex Fuel Filling Station', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:55'),
(1355, 109, 'Kfc San Fernando (bartle Beyl)', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:55'),
(1356, 109, 'Kits Farm', NULL, 11, 5, 80, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:55'),
(1357, 109, 'Ligaya Village (neslan Realty)', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:55'),
(1358, 109, 'Madalilangyan Farm Corp.', NULL, 11, 5, 80, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:55'),
(1359, 109, 'Maritine Complex (leisure Park Resort/training Center)', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:55'),
(1360, 109, 'Mazda Pampanga', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:55'),
(1361, 109, 'Melters Steel Corporation', NULL, 11, 5, 98, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:55'),
(1362, 109, 'Mendoza Farm', NULL, 11, 5, 95, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:55'),
(1363, 109, 'National Grid Corporation Of The Philippines', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:55'),
(1364, 109, 'Pak Plas Inc.', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:55'),
(1365, 109, 'Pelaez Farm', NULL, 11, 5, 95, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:55'),
(1366, 109, 'Pepsi-cola Products Philippines, Incorporated', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:55'),
(1367, 109, 'Peter & Paul Farm', NULL, 11, 5, 80, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:55'),
(1368, 109, 'Petrogreen Corporation Pampanga Lpg Refilling Plant', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:55'),
(1369, 109, 'Pri College Of Science', NULL, 11, 5, 83, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:55'),
(1370, 109, 'Ptt Philippines Corporation (san Fernando Iii)', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:55'),
(1371, 109, 'Ptt Philippines, Incorporated (san Fernando Ii)', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:55'),
(1372, 109, 'Quail FarmÃ‚ Ã‚ ', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:55'),
(1373, 109, 'Raslag Corporation', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:55'),
(1374, 109, 'Republic Gas Corporation (san Simon)', NULL, 11, 5, 98, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:55'),
(1375, 109, 'Rrj Tilapia Hatchery', NULL, 11, 5, 83, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:55'),
(1376, 109, 'Rs Agri Development Corporation', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:55'),
(1377, 109, 'Rss Poultry Farm (camba)', NULL, 11, 5, 79, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:55'),
(1378, 109, 'Rss Poultry Farm (sta. Monica)', NULL, 11, 5, 98, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:55'),
(1379, 109, 'S&r Membership Shopping', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:55'),
(1380, 109, 'San Fernando Transport Marketing, Incorporated (petron Service Station)', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:55'),
(1381, 109, 'San Simon Star Caltex Station', NULL, 11, 5, 98, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:55'),
(1382, 109, 'Sinukuan Water Sytem Inc - Beverly Place I Pump Station', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:55'),
(1383, 109, 'Sky Hotel', NULL, 11, 5, 80, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:55'),
(1384, 109, 'Soliman E.c. Septic Tank Disposal (pozo Negro)', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:56'),
(1385, 109, 'Tantamco Petron Bulilit Service Station', NULL, 11, 5, 83, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:56'),
(1386, 109, 'The Orchid Gardens, Incorporated', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:56'),
(1387, 109, 'Tierra Vista Pampanga', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:56'),
(1388, 109, 'Toyota San Fernando Pampanga, Incorporated', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:56'),
(1389, 109, 'Unahco, Incorporated', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:56'),
(1390, 109, 'Veneth Fuel Refilling Station', NULL, 11, 5, 79, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:56'),
(1391, 109, 'Victorina T. Aquino Comm\'l Sand & Gravel Quarry', NULL, 11, 5, 80, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:56'),
(1392, 109, 'Villa De San Agustin', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:56'),
(1393, 109, 'Westville Homes Subd.', NULL, 11, 5, 80, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:56'),
(1394, 109, 'Zinctech Galvanizing Industrial Inc.Ã‚ Ã‚ ', NULL, 11, 5, 98, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:56'),
(1395, 118, 'Altima Empire Steel Corporation', NULL, 11, 5, 98, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:56'),
(1396, 118, 'Amparo Macaranas Cabrera Chicken And Pork House', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:56'),
(1397, 118, 'Ariel Sta Cruz Commercial Sand & Gravel Quarry', NULL, 11, 5, 80, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:56'),
(1398, 118, 'Beverly Place Residential Subdivision Phases 6b 6c 11', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:56'),
(1399, 118, 'Big Fat Chix Poultry Farm Corporation', NULL, 11, 5, 79, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:56'),
(1400, 118, 'Brgy. Malino Pumping Station', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:56'),
(1401, 118, 'Casriv Corp. (shell Gasoline Station)', NULL, 11, 5, 83, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:56'),
(1402, 118, 'Chevrolet Pampanga', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:57');
INSERT INTO `establishment` (`establishment_id`, `assigned_inspector_id`, `name`, `proponent`, `department_id`, `province`, `municipality`, `district`, `barangay`, `psic_code`, `product_name`, `longitude`, `latitude`, `nature_business`, `year_stablished`, `operating_hours_hour`, `operating_days_week`, `operating_days_year`, `name_contact_person`, `position_contact_person`, `name_managing_head`, `name_pco`, `pco_accreditation_no`, `no_personnel`, `pco_effectivity_date`, `phone_no`, `email_address`, `status`, `date_updated`, `date_created`) VALUES
(1403, 118, 'D & E Nlex Shell Gas Station', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:57'),
(1404, 118, 'D\' Meters Field Corporation', NULL, 11, 5, 98, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:57'),
(1405, 118, 'Development Bank Of The Philippines (dolores)', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:57'),
(1406, 118, 'Digitel Mobile Philippines, Incorporated', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:57'),
(1407, 118, 'Ds Stach Mfg. Complex', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:57'),
(1408, 118, 'Fiesta Communities - Mexico Extension B', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:57'),
(1409, 118, 'Fiesta Communities - San Fernando Extension', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:57'),
(1410, 118, 'Fuel One Gas Station Company', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:57'),
(1411, 118, 'Gas Ron Fuel Station', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:57'),
(1412, 118, 'Gazz Up, Incorporated - Seaoil Philippines, Incorporated', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:57'),
(1413, 118, 'Ggg Agriline, Incorporated', NULL, 11, 6, 105, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:57'),
(1414, 118, 'Globe Telecom, Incorporated (unisite)', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:57'),
(1415, 118, 'Happy Golden Farm, Incorporated', NULL, 11, 5, 80, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:57'),
(1416, 118, 'Hong Leong Farm Corporation', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:57'),
(1417, 118, 'I.o. Basic Poultry Supply', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:57'),
(1418, 118, 'Jollibee Dolores Junction', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:57'),
(1419, 118, 'Jollibee Guagua Hi-way', NULL, 11, 5, 83, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:57'),
(1420, 118, 'Jollibee Mexico Bayan', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:57'),
(1421, 118, 'Jollibee Nlt', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:57'),
(1422, 118, 'Jollibee San Fernando', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:57'),
(1423, 118, 'Jollibee Sta. Ana Pampanga', NULL, 11, 5, 95, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:57'),
(1424, 118, 'Jrm Refilling Station', NULL, 11, 5, 83, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:57'),
(1425, 118, 'Kia Pampanga', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:57'),
(1426, 118, 'Kimma Mosquito Coil Manufacturing', NULL, 11, 5, 98, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:57'),
(1427, 118, 'Lara 2 Poultry Farm', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:57'),
(1428, 118, 'Mr. J Filling Station (enoc San Isidro)', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:57'),
(1429, 118, 'Nan Foods Corporation', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:57'),
(1430, 118, 'National Grid Corporation Of The Philippine Ã¢â‚¬â€œ North Luzon Project Division', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:57'),
(1431, 118, 'Oro Oxygen Corporation (sindalan)', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:57'),
(1432, 118, 'Ozaki Farm', NULL, 11, 5, 79, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:57'),
(1433, 118, 'Pandacaqui Agri Resources, Incorporated', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:58'),
(1434, 118, 'Perf Restaurants, Incorporated - Burger King Andalusia', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:58'),
(1435, 118, 'Petron Tantamco Bulilit Service Station', NULL, 11, 5, 83, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:58'),
(1436, 118, 'Philippine Aminosan Corporation', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:58'),
(1437, 118, 'Pjr Poultry Farm', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:58'),
(1438, 118, 'Ptt Philippines Corporation (san Fernando I)', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:58'),
(1439, 118, 'Republic Gas Corporation - San Simon', NULL, 11, 5, 98, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:58'),
(1440, 118, 'Ricko\'s Farm', NULL, 11, 5, 80, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:58'),
(1441, 118, 'Riso Farm', NULL, 11, 5, 83, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:58'),
(1442, 118, 'Riway Hog Farm', NULL, 11, 5, 80, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:58'),
(1443, 118, 'Romero-magcalas Farm', NULL, 11, 5, 83, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:58'),
(1444, 118, 'Romy Rose Poultry Farm', NULL, 11, 5, 80, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:58'),
(1445, 118, 'Saballeno Meat & Poultry Processing Plant', NULL, 11, 5, 80, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:58'),
(1446, 118, 'Sm City Telabastagan', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:58'),
(1447, 118, 'Smart Communications, Inc Ã¢â‚¬â€œ Natividad, Guagua', NULL, 11, 5, 83, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:58'),
(1448, 118, 'Sn Smn Meat Products', NULL, 11, 5, 98, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:58'),
(1449, 118, 'St. Catherine Realty Corp. Ã¢â‚¬â€œ Pelican Preserve Residential Estate', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:58'),
(1450, 118, 'Suzuki Auto Pampanga', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:58'),
(1451, 118, 'Ventorillo Management Corporation', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:58'),
(1452, 118, 'Villa Mart Resort', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:58'),
(1453, 118, 'Xevera Subdivision', NULL, 11, 5, 80, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:58'),
(1454, 118, 'Xing Fu Fa Mining Corp. Screening/washing Plant', NULL, 11, 5, 80, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:58'),
(1455, 143, 'C & B Marble', NULL, 1, 3, 43, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:58'),
(1456, 143, 'Cagayan Corn Products Corporation', NULL, 1, 3, 43, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:58'),
(1457, 143, 'Charoen Pokphand Foods Phils. Corp. - Hatchery 3', NULL, 1, 3, 43, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:58'),
(1458, 143, 'Clarkfield Golf And Country Club', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:58'),
(1459, 143, 'Clarkton Hotel Inc.', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:58'),
(1460, 143, 'Dae Hyun Metal Trading Foundry Shop', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:58'),
(1461, 143, 'Dil Piggery Farm', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:58'),
(1462, 143, 'Greater Manila Area Distribution Center', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:58'),
(1463, 143, 'Green Earth Metal Refining Inc.', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:58'),
(1464, 143, 'Greenfield Piggery & Agricultural Corporation', NULL, 1, 3, 36, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:59'),
(1465, 143, 'Immaculate Conception M Emorial Park', NULL, 1, 3, 36, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:59'),
(1466, 143, 'Jollibee TaÃƒÂ±edo', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:59'),
(1467, 143, 'Jp Enriquez Funeral Chapels & Crematory', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:59'),
(1468, 143, 'Nepo Mall Angeles City (juan D. Nepomuceno Sons, Inc.)', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:59'),
(1469, 143, 'Niji Japanese Restaurant', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:59'),
(1470, 143, 'Paolo Antonio F. Tanjangco', NULL, 1, 6, 41, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:59'),
(1471, 143, 'Pinagpala Pt Aggregate Corp. ( San Jose Crushing Plant)', NULL, 1, 6, 41, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:59'),
(1472, 143, 'San M Iguel Integrated Logistics Services, Inc.', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:59'),
(1473, 143, 'Sejong Plastic Mfg. Corp.', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:59'),
(1474, 143, 'Sm Savemore Market Apalit', NULL, 1, 5, 78, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:59'),
(1475, 143, 'Smart Communications, Inc- Apalit 2 - Cansinala Cell Site', NULL, 1, 5, 78, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:59'),
(1476, 143, 'Tarlac Power Corporation', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:59'),
(1477, 143, 'Tarlac State University', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:59'),
(1478, 67, '4b Construction Corp.', NULL, 10, 7, 130, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:59'),
(1479, 67, 'Ab Square Farm, Iba, San Agustin', NULL, 10, 7, 121, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:59'),
(1480, 67, 'Abound Business Ventures Corp. Phoenix Petroleum (tgp Gas Station)', NULL, 10, 7, 123, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:59'),
(1481, 67, 'Acg Rice Mill', NULL, 10, 7, 128, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:59'),
(1482, 67, 'Agra Gas Industrial Company, Inc.masinloc', NULL, 10, 7, 122, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:59'),
(1483, 67, 'All Hands Beach Resort', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:59'),
(1484, 67, 'Amanentez Resto Bar (formerly Abarro\'s Place)', NULL, 10, 7, 123, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:59'),
(1485, 67, 'A\'s Gas Auto Parts And Quick Mart', NULL, 10, 7, 128, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:59'),
(1486, 67, 'Asahi Group International Corporation (ems Branch)', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:59'),
(1487, 67, 'Bcv Farm Corporation', NULL, 10, 7, 129, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:59'),
(1488, 67, 'Beacon Farms', NULL, 10, 7, 121, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:59'),
(1489, 67, 'Blue Treasure Aqua Farm', NULL, 10, 7, 117, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:59'),
(1490, 67, 'Cck Gas Station', NULL, 10, 7, 122, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:59'),
(1491, 67, 'Cdg Pacific Consolidation And Trading', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:59'),
(1492, 67, 'Chicago 777 Subic International Trading Corporation', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:59'),
(1493, 67, 'Chowking Olongapo Rizal', NULL, 10, 7, 123, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:59'),
(1494, 67, 'Coto 2 Hydroelectric Power Plant', NULL, 10, 7, 122, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:59'),
(1495, 67, 'Cpf Grow-out Farm (farm 1)', NULL, 10, 7, 121, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:04:59'),
(1496, 67, 'Dla Naturals Inc.', NULL, 10, 7, 130, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:00'),
(1497, 67, 'Dumlao Beach Resort', NULL, 10, 7, 123, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:00'),
(1498, 67, 'Enjoy Electronics Subic International Corp.', NULL, 10, 7, 123, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:00'),
(1499, 67, 'F.m. Dela Cruz Rice Mill', NULL, 10, 7, 129, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:00'),
(1500, 67, 'Finest Imports Niigata Corpoaration', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:00'),
(1501, 67, 'Five Ddm\'s Petroleum Station (ptt Calapacuan Subic)', NULL, 10, 7, 130, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:00'),
(1502, 67, 'Fncp Livestock And Poultry Farm', NULL, 10, 7, 124, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:00'),
(1503, 67, 'Fodc Agriculture & Technofarms Corp. Formerly Jans V Agri Ventures Corporation', NULL, 10, 7, 130, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:00'),
(1504, 67, 'Ggg Technology Inc.', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:00'),
(1505, 67, 'Gigasol3 Inc.', NULL, 10, 7, 124, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:00'),
(1506, 67, 'Gp-16 Ironwood Poultry Farm Formerly Msy Farm And Poultry', NULL, 10, 7, 127, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:00'),
(1507, 67, 'Gvdpm Poultry Farm', NULL, 10, 7, 121, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:00'),
(1508, 67, 'Hajmin International Trading Corporation', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:00'),
(1509, 67, 'Hhic Phils. Apartment Complex', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:00'),
(1510, 67, 'Ictsi Subic Incorporated', NULL, 10, 7, 123, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:00'),
(1511, 67, 'Isaac Farm Formerly Gerry & Lolita Poultry Farm', NULL, 10, 7, 120, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:00'),
(1512, 67, 'Jezreel Farm', NULL, 10, 7, 67, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:00'),
(1513, 67, 'Jobin-sqm Inc.', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:00'),
(1514, 67, 'Jollibee Subic Argonaut', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:00'),
(1515, 67, 'Juz Electronic Processing Plant', NULL, 10, 7, 123, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:00'),
(1516, 67, 'King Fuel Gas Station', NULL, 10, 7, 124, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:00'),
(1517, 67, 'Lipay Farm', NULL, 10, 7, 124, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:00'),
(1518, 67, 'Mega Subic Terminal Services Inc.', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:00'),
(1519, 67, 'Mfc-mcdonalds Iba Zambales', NULL, 10, 7, 121, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:00'),
(1520, 67, 'Mikuni Terminals Mechatronics Phils. Corp.', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:00'),
(1521, 67, 'Misung Subic Inc.', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:00'),
(1522, 67, 'Multi-rock Ready Mix Concrete', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:00'),
(1523, 67, 'Nakayama Precision Industries Incorporated', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:00'),
(1524, 67, 'National Grid Corporation Of The Philippines - Palauig Repeater Station', NULL, 10, 7, 124, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:00'),
(1525, 67, 'New Shell Marina Service Station', NULL, 10, 7, 123, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:01'),
(1526, 67, 'One-petrol Corporation (flying V Inc.) Subic Town', NULL, 10, 7, 130, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:01'),
(1527, 67, 'Perdido Key Distribution Corporation', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:01'),
(1528, 67, 'Philippines Coastal Storage And Pipeline Corporation', NULL, 10, 7, 123, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:01'),
(1529, 67, 'Playa Papagayo', NULL, 10, 7, 123, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:01'),
(1530, 67, 'Pldt-san Marcelino Sub Exchange', NULL, 10, 7, 127, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:01'),
(1531, 67, 'Polarmarine Inc.', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:01'),
(1532, 67, 'Ptt/bloom', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:01'),
(1533, 67, 'Puregold Duty Free Subic', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:01'),
(1534, 67, 'Rawlings Foundation Inc.', NULL, 10, 7, 121, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:01'),
(1535, 67, 'Royal Duty Free Shops Inc. (manila Ave)', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:01'),
(1536, 67, 'Sea Dragon Aqua Farm', NULL, 10, 7, 129, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:01'),
(1537, 67, 'Sgs (subic Bay) Inc.', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:01'),
(1538, 67, 'Shiela P. Tiru Beach Resort', NULL, 10, 7, 67, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:01'),
(1539, 67, 'South Coast Metal Enterprise Subic, Inc.', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:01'),
(1540, 67, 'Subic Bay Peninsular Hotel Corporation', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:01'),
(1541, 67, 'Subic Enerzone Corporation', NULL, 10, 7, 123, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:01'),
(1542, 67, 'Subic Technics Inc.', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:01'),
(1543, 67, 'Subic Yokohama Trucks Inc.', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:01'),
(1544, 67, 'Subiccon Corp. Concrete Batching Plant', NULL, 10, 7, 123, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:01'),
(1545, 67, 'Subiccon Corp. Concrete Batching Plant And Aggregate Crushing Plant', NULL, 10, 7, 120, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:01'),
(1546, 67, 'Taijima International Ventures Corporation', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:01'),
(1547, 67, 'Tiangco Rice Mill', NULL, 10, 7, 122, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:01'),
(1548, 67, 'Tiong Heng Farm', NULL, 10, 7, 118, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:01'),
(1549, 67, 'Tong Lung Phils. Metal Industries Co. Inc. Plant 2', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:01'),
(1550, 67, 'Total Gasoline Station (14th Street)', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:01'),
(1551, 67, 'Txd Electronics Corporation', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:01'),
(1552, 67, 'Uno Poultry Farm', NULL, 10, 7, 120, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:01'),
(1553, 67, 'Volkjapan Corporation', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:01'),
(1554, 67, 'Woftam Inc. Arizona International Hotel', NULL, 10, 7, 123, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:01'),
(1555, 83, 'Accucare Hospital', NULL, 2, 3, 34, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:01'),
(1556, 83, 'Alexis Diagnostic Laboratory', NULL, 2, 5, 91, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:01'),
(1557, 83, 'Allimed Diagnostic Laboratory', NULL, 2, 5, 91, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:02'),
(1558, 83, 'B.a. Diagnostic And Clinical Laboratory', NULL, 2, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:02'),
(1559, 83, 'Basa Air Base Hospital', NULL, 2, 5, 132, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:02'),
(1560, 83, 'Bataan Doctors Hospital And Medical Center, Inc.', NULL, 2, 2, 11, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:02'),
(1561, 83, 'Bataan General Hospital And Medical Center', NULL, 2, 2, 11, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:02'),
(1562, 83, 'Bataan Women\'s Hospital Inc.', NULL, 2, 2, 11, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:02'),
(1563, 83, 'Bio Vie Diagnostic And Medical Corporation', NULL, 2, 5, 85, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:02'),
(1564, 83, 'Bustos Community Hospital', NULL, 2, 3, 26, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:02'),
(1565, 83, 'Capati Diagnostic Laboratory', NULL, 2, 5, 83, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:02'),
(1566, 83, 'Cld Diagnostic Laboratory', NULL, 2, 2, 12, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:02'),
(1567, 83, 'Community Diagnostic Center & Pharma, Inc. (guagua)', NULL, 2, 5, 83, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:02'),
(1568, 83, 'Crosshealth Diagnostic Laboratory', NULL, 2, 3, 43, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:02'),
(1569, 83, 'Divine Spirit General Hospital', NULL, 2, 7, 123, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:02'),
(1570, 83, 'Dr. Paulino J. Garcia Memorial Research & Medical Center - Talavera Extension Hospital/ Talavera General Hospital', NULL, 2, 4, 74, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:02'),
(1571, 83, 'Dr. Yanga\'s Hospital', NULL, 2, 3, 24, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:02'),
(1572, 83, 'E.s. Garcia General Hospital', NULL, 2, 3, 25, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:02'),
(1573, 83, 'Emmanuel Hospital', NULL, 2, 3, 42, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:02'),
(1574, 83, 'Enrique Henry M. Cojuangco Memorial District Hospital', NULL, 2, 6, 107, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:02'),
(1575, 83, 'Gabaldon Medicare Community Hospital', NULL, 2, 4, 51, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:02'),
(1576, 83, 'Gencheck Diagnostic And Laboratory', NULL, 2, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:02'),
(1577, 83, 'Gen. Tinio Doctors General Hospital', NULL, 2, 4, 54, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:02'),
(1578, 83, 'Gerona Hospital Of The Sacred Hearth', NULL, 2, 6, 104, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:02'),
(1579, 83, 'Gregorio Del Pilar District Hospital', NULL, 2, 3, 25, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:02'),
(1580, 83, 'Guimba General Hospital', NULL, 2, 4, 55, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:02'),
(1581, 83, 'Healthwise Diagnostic Laboratory', NULL, 2, 4, 48, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:02'),
(1582, 83, 'Hospital Of Silvermed Corp. / Mother Teresa Of Calcutta Medical Center', NULL, 2, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:02'),
(1583, 83, 'Immaculate Conception Medical Center Of Luzon Inc', NULL, 2, 4, 47, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:02'),
(1584, 83, 'Jd Diagnostic & Laboratory', NULL, 2, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:02'),
(1585, 83, 'Jowell General Hospital', NULL, 2, 6, 108, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:02'),
(1586, 83, 'La Paz Medicare And Communtiy Hospital', NULL, 2, 6, 105, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:02'),
(1587, 83, 'Mexico Community Hospital', NULL, 2, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:02'),
(1588, 83, 'Meycauayan Doctors Hospital And Medical Center, Inc.', NULL, 2, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:02'),
(1589, 83, 'Mt. Carmel Medical Center Bulacan Inc.', NULL, 2, 3, 24, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:03'),
(1590, 83, 'Norzagaray Municipal Hospital', NULL, 2, 3, 34, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:03'),
(1591, 83, 'Our Lady Of Lourdes International Medical Center', NULL, 2, 7, 123, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:03'),
(1592, 83, 'Our Lady Of Mt. Carmel', NULL, 2, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:03'),
(1593, 83, 'Pamana Medical Center', NULL, 2, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:03'),
(1594, 83, 'Pampanga Eent & General Hospital', NULL, 2, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:03'),
(1595, 83, 'Paschal Coop Diagnostic Laboratory', NULL, 2, 3, 36, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:03'),
(1596, 83, 'Primex Diagnostic Laboratory', NULL, 2, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:03'),
(1597, 83, 'Rayos Valentin Hospital Inc.', NULL, 2, 6, 108, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:03'),
(1598, 83, 'Romana Pangan District Hospital', NULL, 2, 5, 132, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:03'),
(1599, 83, 'Saint Pio Infirmary', NULL, 2, 5, 81, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:03'),
(1600, 83, 'San Marcelino District Hospital', NULL, 2, 7, 127, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:03'),
(1601, 83, 'San Miguel District Hospital', NULL, 2, 3, 42, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:03'),
(1602, 83, 'St. Paul Hospital Bulacan Inc.', NULL, 2, 3, 24, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:03'),
(1603, 83, 'Sunwide Inc.', NULL, 2, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:03'),
(1604, 83, 'Testa Health Medical & Diagnostic Center', NULL, 2, 4, 52, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:03'),
(1605, 83, 'The Lord\'s Hospital', NULL, 2, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:03'),
(1606, 83, 'Ultratek Diagnostic Center', NULL, 2, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:03'),
(1607, 83, 'Ultratek Diagnostic Center Inc.', NULL, 2, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:03'),
(1608, 83, 'V.l. Makabali Memorial Hospital, Inc.', NULL, 2, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:03'),
(1609, 83, 'Zmmg Maternity Hospital', NULL, 2, 7, 123, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:03'),
(1610, 144, 'Agicon Refilling Station', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:03'),
(1611, 144, 'Ajj Holdings Corp.', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:03'),
(1612, 144, 'Alison Sy Lpg Refilling Gas Station', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:03'),
(1613, 144, 'Arbees Food Product', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:03'),
(1614, 144, 'Arc Refreshments Corporation', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:03'),
(1615, 144, 'Back Up Luzon Regional Control Center (blrcc)', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:03'),
(1616, 144, 'Balibago Waterworks System, Incorporated', NULL, 11, 3, 30, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:04'),
(1617, 144, 'Betis Best Meat Products, Incorporated', NULL, 11, 5, 83, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:04'),
(1618, 144, 'Beverly Place 9-hole Golf Course', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:04'),
(1619, 144, 'Big 5 Growers, Incorporated', NULL, 11, 5, 79, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:04'),
(1620, 144, 'Big Egg Poultry Farm', NULL, 11, 5, 80, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:04'),
(1621, 144, 'Coca-cola Beverages Philippines, Incorporated', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:04'),
(1622, 144, 'Colorsteel Systems Corporation', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:04'),
(1623, 144, 'Dura Stress Corporation', NULL, 11, 5, 80, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:04'),
(1624, 144, 'Dura-poles, Incorporated', NULL, 11, 5, 80, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:04'),
(1625, 144, 'Dwightsteel Building System, Incorporated', NULL, 11, 5, 98, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:04'),
(1626, 144, 'Elam Poultry Farm', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:04'),
(1627, 144, 'Globe Telecom, Incorporated (culubasa)', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:04'),
(1628, 144, 'Guagua Ville (nha Low Cost Housing Project)', NULL, 11, 5, 83, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:04'),
(1629, 144, 'Invictus Food Products Corporation', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:04'),
(1630, 144, 'Isa\'s Farm', NULL, 11, 5, 83, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:04'),
(1631, 144, 'Jentec Storage, Incorporated', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:04'),
(1632, 144, 'Jollibee - Sindalan Fastfood Outlet', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:04'),
(1633, 144, 'Jollibee Maimpis', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:04'),
(1634, 144, 'Kaysaya Farms Corporation', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:04'),
(1635, 144, 'Krm Farm', NULL, 11, 5, 95, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:04');
INSERT INTO `establishment` (`establishment_id`, `assigned_inspector_id`, `name`, `proponent`, `department_id`, `province`, `municipality`, `district`, `barangay`, `psic_code`, `product_name`, `longitude`, `latitude`, `nature_business`, `year_stablished`, `operating_hours_hour`, `operating_days_week`, `operating_days_year`, `name_contact_person`, `position_contact_person`, `name_managing_head`, `name_pco`, `pco_accreditation_no`, `no_personnel`, `pco_effectivity_date`, `phone_no`, `email_address`, `status`, `date_updated`, `date_created`) VALUES
(1636, 144, 'Metro Shanghai Corporation', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:04'),
(1637, 144, 'Mqm Oil Refilling And Trading', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:04'),
(1638, 144, 'Nicco Vince 2 Gas Station (petron Corporation)', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:04'),
(1639, 144, 'Northline Farms', NULL, 11, 3, 23, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:04'),
(1640, 144, 'Orange Fuel Gasoline Station - Mexico', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:04'),
(1641, 144, 'Orange Fuel, Incorporated', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:04'),
(1642, 144, 'Pampanga\'s Best, Incorporated', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:04'),
(1643, 144, 'Petrogreen Corporation', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:04'),
(1644, 144, 'Piggy Farm, Incorporated', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:04'),
(1645, 144, 'Rephil Edsa Pasay, Incorporated Mexico Branch', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:04'),
(1646, 144, 'San Fernando Transport Marketing, Incorporated (petron Service Station - San Isidro)', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:04'),
(1647, 144, 'Seven Hills Tourist Inn', NULL, 11, 5, 79, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:05'),
(1648, 144, 'Sgf Food & Processing Plant', NULL, 11, 5, 98, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:05'),
(1649, 144, 'Shell Telabastagan', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:05'),
(1650, 144, 'Skk Steel Corporation', NULL, 11, 5, 98, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:05'),
(1651, 144, 'Sosa Poultry Farm', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:05'),
(1652, 144, 'Souq Restaurant', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:05'),
(1653, 144, 'South Pacific, Incorporated', NULL, 11, 5, 98, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:05'),
(1654, 144, 'Tarah Farm', NULL, 11, 5, 98, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:05'),
(1655, 144, 'The Barn Five, Incorporated', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:05'),
(1656, 144, 'Tmc Gasoline Station & General Merchandise (unioil)', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:05'),
(1657, 144, 'Ukderm Resort And Leisure Park', NULL, 11, 5, 98, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:05'),
(1658, 144, 'Violeta Jahcson', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:05'),
(1659, 144, 'Westville Homes Subdivision', NULL, 11, 5, 80, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:05'),
(1660, 144, 'World Kiyomizu Trading', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:05'),
(1661, 144, 'Brenda C. Dizon Refilling Station', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:05'),
(1662, 144, 'Bucad Piggery', NULL, 11, 5, 83, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:05'),
(1663, 144, 'Cabetican Lpg Refilling Plant', NULL, 11, 5, 80, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:05'),
(1664, 144, 'Caslorenzo Resort', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:05'),
(1665, 144, 'Central Luzon Innovative Industrial Park', NULL, 11, 5, 98, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:05'),
(1666, 144, 'Cesares Resort', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:05'),
(1667, 144, 'Chowking San Fernando Dolores', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:05'),
(1668, 144, 'City Mall Arayat', NULL, 11, 2, 9, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:05'),
(1669, 144, 'Cleantech Fuel Gasoline StationÃ‚ Ã‚ ', NULL, 11, 5, 79, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:05'),
(1670, 133, 'Calugay Farm', NULL, 1, 6, 111, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:05'),
(1671, 133, 'Centennial Food Corp.', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:05'),
(1672, 133, 'Central Luzon Poultry Growers Mktg Coop', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:05'),
(1673, 133, 'Cgo Petron Station', NULL, 1, 6, 111, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:05'),
(1674, 133, 'Chowking Friendship', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:05'),
(1675, 133, 'Chowking Shell Marisol', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:05'),
(1676, 133, 'First Great Fortune Farm', NULL, 1, 3, 36, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:05'),
(1677, 133, 'Frank & David Snack Food', NULL, 1, 3, 36, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:05'),
(1678, 133, 'Globe Telecom, Inc. (meycauayan-sta Cruz Lot )', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:06'),
(1679, 133, 'Glory Lumber Construction Supplies Inc.', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:06'),
(1680, 133, 'Jazen Farm (tony\'s Farm)', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:06'),
(1681, 133, 'Jelexie Bakeshop', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:06'),
(1682, 133, 'Midori Clark Hotel & Casino', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:06'),
(1683, 133, 'Minette\'s Meat Products', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:06'),
(1684, 133, 'Mutuc Chicken & Egg Dealer', NULL, 1, 5, 78, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:06'),
(1685, 133, 'Petron Gasoline Service Station', NULL, 1, 5, 78, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:06'),
(1686, 133, 'Rgrs Foods', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:06'),
(1687, 133, 'Rm Primce Processing Plant Inc.', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:06'),
(1688, 133, 'Tarlac City Water District - Tariji Pumping Station', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:06'),
(1689, 133, 'Tarlac Everlasting Farm', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:06'),
(1690, 133, 'Toughedge Incorporated', NULL, 1, 3, 42, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:06'),
(1691, 133, 'Universal Robina Corporation Robina Farm 12', NULL, 1, 3, 42, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:06'),
(1692, 133, 'Universal Robina Corporation Robina Farm 16', NULL, 1, 3, 42, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:06'),
(1693, 95, 'Aganas Farm', NULL, 6, 2, 18, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:06'),
(1694, 95, 'Ajs Subic International, Inc.', NULL, 6, 2, 16, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:06'),
(1695, 95, 'Amabel Farms', NULL, 6, 2, 18, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:06'),
(1696, 95, 'Anvaya Cove Wake Ups', NULL, 6, 2, 16, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:06'),
(1697, 95, 'Azura Resort Residences', NULL, 6, 2, 16, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:06'),
(1698, 95, 'Bataan Orion Rs Farm Corporation', NULL, 6, 2, 18, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:06'),
(1699, 95, 'Bataan Properties Beach Resort/blue Turtle Cove', NULL, 6, 2, 16, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:06'),
(1700, 95, 'Bataan Terminal Of Filoil Logistic Corp.', NULL, 6, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:07'),
(1701, 95, 'Charoen Pokphand Foods Bataan Fish Hatchery', NULL, 6, 2, 19, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:07'),
(1702, 95, 'Cpg Flatglass Manufacturing', NULL, 6, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:07'),
(1703, 95, 'Earth & Shore Leisure Communities Corp', NULL, 6, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:07'),
(1704, 95, 'Earthfield Bagac Homes', NULL, 6, 2, 10, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:07'),
(1705, 95, 'Ejl Farm', NULL, 6, 2, 17, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:07'),
(1706, 95, 'Eng Gasoline Station', NULL, 6, 2, 11, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:07'),
(1707, 95, 'Essilor Facility Expansion', NULL, 6, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:07'),
(1708, 95, 'Existing Livestock (breedes Poultry Farm)- Bbf9', NULL, 6, 2, 18, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:07'),
(1709, 95, 'Fahrenheit Co. Ltd.', NULL, 6, 2, 17, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:07'),
(1710, 95, 'Fajardo\'s Beach Resort', NULL, 6, 2, 10, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:07'),
(1711, 95, 'Fbf Industrial Sales And Services', NULL, 6, 2, 18, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:07'),
(1712, 95, 'Fiesta Communities - Limay, Bataan', NULL, 6, 2, 14, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:07'),
(1713, 95, 'Filla\'s Subdivision', NULL, 6, 2, 14, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:07'),
(1714, 95, 'Gasoline Refilling Station (jby Petro Trading And Sales Inc.)', NULL, 6, 2, 17, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:07'),
(1715, 95, 'Goldcoast Beach Resort', NULL, 6, 2, 16, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:07'),
(1716, 95, 'Gracias Agri Farm', NULL, 6, 2, 17, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:07'),
(1717, 95, 'Green Berry Agri Farm', NULL, 6, 2, 18, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:07'),
(1718, 95, 'Greenday Agri Farm Inc.', NULL, 6, 2, 14, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:07'),
(1719, 95, 'Igb Grand Phoenex Opc', NULL, 6, 2, 18, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:07'),
(1720, 95, 'Islandash Beach Resort', NULL, 6, 2, 16, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:07'),
(1721, 95, 'Jby Modern World Corporation Gasoline Station', NULL, 6, 2, 18, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:07'),
(1722, 95, 'Jetti_petroleum Inc. Refilling Station', NULL, 6, 2, 19, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:07'),
(1723, 95, 'Jmbt Stone Crushing Plant', NULL, 6, 2, 10, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:07'),
(1724, 95, 'Jsen Gas Station', NULL, 6, 2, 14, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:07'),
(1725, 95, 'Juness Beach Resort', NULL, 6, 2, 16, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:07'),
(1726, 95, 'K2 International Subic Corporation', NULL, 6, 2, 16, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:07'),
(1727, 95, 'Lara\' S Gasoline Station', NULL, 6, 2, 18, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:07'),
(1728, 95, 'Limay Bulk Handling Terminal, Incorporated', NULL, 6, 2, 18, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:07'),
(1729, 95, 'Liquidgaz Phillipines Corp.', NULL, 6, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:08'),
(1730, 95, 'Lmk Sancon Agricultural Services', NULL, 6, 2, 18, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:08'),
(1731, 95, 'Luzon Black Mountain Corporation Coal Storage', NULL, 6, 2, 13, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:08'),
(1732, 95, 'Marivent Resort Hotel Corp.', NULL, 6, 2, 10, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:08'),
(1733, 95, 'Marlon Dingco Refilling Station', NULL, 6, 2, 18, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:08'),
(1734, 95, 'My Gas Station', NULL, 6, 2, 14, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:08'),
(1735, 95, 'Nha Housing Project', NULL, 6, 2, 18, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:08'),
(1736, 95, 'Orani Petron Service Station', NULL, 6, 2, 17, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:08'),
(1737, 95, 'Overland Subd. Phase Ii', NULL, 6, 2, 10, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:08'),
(1738, 95, 'Pamarta Bali Resorts Inc,', NULL, 6, 2, 16, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:08'),
(1739, 95, 'Peso Oil Gas Station', NULL, 6, 2, 17, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:08'),
(1740, 95, 'Playa/la Caleta Waterfront Estate (lgtm Corp.)', NULL, 6, 2, 10, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:08'),
(1741, 95, 'Pollo De Marcela Farm', NULL, 6, 2, 18, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:08'),
(1742, 95, 'Premium Chicken Growers Corp.', NULL, 6, 2, 18, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:08'),
(1743, 95, 'Ptt Gas Refilling Station', NULL, 6, 2, 19, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:08'),
(1744, 95, 'Rbp Petrostar Gas Station', NULL, 6, 2, 17, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:08'),
(1745, 95, 'Rchwin Farm Corp.', NULL, 6, 2, 18, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:08'),
(1746, 95, 'Romarta Bali Resorts Inc.', NULL, 6, 2, 16, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:08'),
(1747, 95, 'S. Bantog Poultry Farm', NULL, 6, 2, 18, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:08'),
(1748, 95, 'San Francisco Subdivision', NULL, 6, 2, 18, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:08'),
(1749, 95, 'San Miguel Foods Inc.-brgy. Gen. Lim, Orion, Bataan', NULL, 6, 2, 18, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:08'),
(1750, 95, 'Sheltex Gas Station', NULL, 6, 2, 14, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:08'),
(1751, 95, 'Silver Land Homes', NULL, 6, 2, 14, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:08'),
(1752, 95, 'Sioson Ville Subdivision', NULL, 6, 2, 18, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:08'),
(1753, 95, 'Smart Communication Inc.', NULL, 6, 2, 14, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:08'),
(1754, 95, 'Subic Intercon Corporation', NULL, 6, 2, 16, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:08'),
(1755, 95, 'Summer Sea Beach Resort', NULL, 6, 2, 16, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:08'),
(1756, 95, 'Sun Moon Beach Resort', NULL, 6, 2, 10, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:09'),
(1757, 95, 'Sun-limay-lamao Cellsite', NULL, 6, 2, 14, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:09'),
(1758, 95, 'Sun-pilar- Liyang Cellsite', NULL, 6, 2, 19, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:09'),
(1759, 95, 'Tala Properties Inc.', NULL, 6, 2, 17, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:09'),
(1760, 95, 'Villa Ds Farms', NULL, 6, 2, 17, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:09'),
(1761, 95, 'Villa Maria Beach Resort', NULL, 6, 2, 10, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:09'),
(1762, 95, 'Villa Paroma Subdivision', NULL, 6, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:09'),
(1763, 95, 'Weihsin Subic Bay Corporation', NULL, 6, 2, 16, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:09'),
(1764, 86, 'Agapao Diagnostic Laboratory', NULL, 2, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:09'),
(1765, 86, 'Allied Care Experts (ace) Medical Center - Baliwag', NULL, 2, 3, 23, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:09'),
(1766, 86, 'Angeles University Foundation Medical Center', NULL, 2, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:09'),
(1767, 86, 'Bataan St. Joseph Hospital & Medical Center Corporation', NULL, 2, 2, 11, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:09'),
(1768, 86, 'Bio-assay Diagnostic Center', NULL, 2, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:09'),
(1769, 86, 'Bloodline Medical & Diagnostic Center', NULL, 2, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:09'),
(1770, 86, 'Brigino General Hospital Inc.,', NULL, 2, 3, 41, NULL, '', 1, NULL, 0, 0, 74, 0000, 0, 0, 0, NULL, NULL, '', '', '', 0, '0000-00-00', 0, '', '1', '2022-08-03 01:05:53', '2022-07-02 19:05:09'),
(1771, 86, 'Bulacan Medical Mission Group Health Services Cooperative', NULL, 2, 3, 24, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:09'),
(1772, 86, 'Cabiao General Hospital, Inc.', NULL, 2, 4, 48, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:09'),
(1773, 86, 'Castro Maternity Hospital And Medical Center, Main Building', NULL, 2, 3, 23, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:09'),
(1774, 86, 'Cherubim Diagnostic Laboratory', NULL, 2, 5, 132, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:09'),
(1775, 86, 'Clark Air Base Hospital', NULL, 2, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:09'),
(1776, 86, 'Community Diagnostic Center & Pharma Inc.', NULL, 2, 2, 11, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:09'),
(1777, 86, 'Dr. Andres Luciano District Hospital', NULL, 2, 5, 87, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:09'),
(1778, 86, 'Dr. Apollo Q. Duque Memorial Hospital', NULL, 2, 4, 48, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:09'),
(1779, 86, 'Dr. Eutiquio Ll. Atanacio, Jr. Memorial Hospital', NULL, 2, 6, 103, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:09'),
(1780, 86, 'Edgt Lab-tech Diagnostic Center', NULL, 2, 2, 11, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:10'),
(1781, 86, 'Floridablanca Doctors Hospital Inc.', NULL, 2, 5, 132, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:10'),
(1782, 86, 'Grace General Hospital', NULL, 2, 3, 41, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:10'),
(1783, 86, 'Guagua Diagnostic Laboratory', NULL, 2, 5, 83, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:10'),
(1784, 86, 'Hemotek Renal Center, Inc Ã¢â‚¬â€œ Pampanga Branch', NULL, 2, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:10'),
(1785, 86, 'Holy Trinity Hospital', NULL, 2, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:10'),
(1786, 86, 'Holy Trinity Infirmary', NULL, 2, 5, 95, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:10'),
(1787, 86, 'Immaculate Concepcion Polyclinic & Hospital Inc.', NULL, 2, 6, 103, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:10'),
(1788, 86, 'Isaac And Catalina Medical Center Inc.', NULL, 2, 2, 11, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:10'),
(1789, 86, 'Jose B. Lingad Memorial Regional Hospital', NULL, 2, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:10'),
(1790, 86, 'M. NapeÃƒâ€˜as Multi-specialty Hospital', NULL, 2, 6, 103, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:10'),
(1791, 86, 'Malolos Maternity Hospital & Eye Center', NULL, 2, 3, 31, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:10'),
(1792, 86, 'Marilao St. Michael Family Hospital', NULL, 2, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:10'),
(1793, 86, 'Mariveles Mental Wellness And General Hospital', NULL, 2, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:10'),
(1794, 86, 'Merian Diagnostic Laboratory (masantol)', NULL, 2, 5, 88, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:10'),
(1795, 86, 'Nazarenus College Foundation Hospital', NULL, 2, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:10'),
(1796, 86, 'Parian Diagnostic Laboratory (mexico)', NULL, 2, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:10'),
(1797, 86, 'Peninsula Mexico Diagnostic Clinic Corp.', NULL, 2, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:10'),
(1798, 86, 'Psalm 23 Diagnostic Center', NULL, 2, 5, 87, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:10'),
(1799, 86, 'Qualimed Hospital Sjdm', NULL, 2, 3, 41, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:10'),
(1800, 86, 'Ricardo P. Rodriguez Memorial Hospital - Main', NULL, 2, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:10'),
(1801, 86, 'Rugay General Hospital, Inc.', NULL, 2, 3, 23, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:10'),
(1802, 86, 'Sacred Heart Medical Center', NULL, 2, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:10'),
(1803, 86, 'Sagrada Familia Hospital', NULL, 2, 3, 23, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:10'),
(1804, 86, 'Saint Clare Ob-gyn, Pediatric & Diagnostic Clinic', NULL, 2, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:10'),
(1805, 86, 'Saint Dominic General Hospital', NULL, 2, 4, 73, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:10'),
(1806, 86, 'San Fernandino Hospital, Inc.', NULL, 2, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:10'),
(1807, 86, 'Santa Elena Diagnostic Center (san Miguel Branch)', NULL, 2, 3, 42, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:10'),
(1808, 86, 'Santissima Trinidad Hospital', NULL, 2, 3, 31, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:10'),
(1809, 86, 'Santos General Hospital Of Malolos', NULL, 2, 3, 31, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:10'),
(1810, 86, 'SeÃ…â€¡or Sto. NiÃ…â€¡o Hospital, Inc. (camiling)', NULL, 2, 6, 101, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:10'),
(1811, 86, 'Skyline Hospital & Med. Center', NULL, 2, 3, 41, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:11'),
(1812, 86, 'Smile Crescent Diagnostic & Drug Testing Laboratory', NULL, 2, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:11'),
(1813, 86, 'Sonotech Diagnostic Center & Polyclinic', NULL, 2, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:11'),
(1814, 86, 'Sower Diagnostic Laboratory', NULL, 2, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:11'),
(1815, 86, 'Spectrum Diagnostic Center', NULL, 2, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:11'),
(1816, 86, 'St. Albert Medical & Diagnostic Clinic', NULL, 2, 4, 47, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:11'),
(1817, 86, 'Sta. Maria Medical Center 7-storey Building Hospital Projec', NULL, 2, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:11'),
(1818, 86, 'Sto. Domingo District Hospital', NULL, 2, 4, 73, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:11'),
(1819, 86, 'The Medical City / Peregrine Devt. International Inc.', NULL, 2, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:11'),
(1820, 86, 'Tolentino Gomez Medical Clinic', NULL, 2, 4, 68, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:11'),
(1821, 86, 'Total Life Care Med. Center Ii / Philippine International Hospital', NULL, 2, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:11'),
(1822, 86, 'Tri-pack Philppines Corporation', NULL, 2, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:11'),
(1823, 82, 'A.s. Meneses Farm', NULL, 1, 3, 40, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:11'),
(1824, 82, 'Agri Dynamics Breeding Corp.', NULL, 1, 3, 40, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:11'),
(1825, 82, 'Armstrong Fly Ash And Logistics Company, Inc.', NULL, 1, 3, 40, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:11'),
(1826, 82, 'Bagasin Farm', NULL, 1, 3, 40, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:11'),
(1827, 82, 'Empire Farm Inc.', NULL, 1, 6, 114, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:11'),
(1828, 82, 'Farm Machine Technik Corporation', NULL, 1, 3, 26, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:11'),
(1829, 82, 'Farm View Agro Industrial Corporation', NULL, 1, 6, 114, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:11'),
(1830, 82, 'Fdr Farm', NULL, 1, 3, 26, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:11'),
(1831, 82, 'Fiesta Communities Inc. - Angeles Tabun', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:11'),
(1832, 82, 'Fiesta Communities Inc. - Mining', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:11'),
(1833, 82, 'Filinvest Clark Mimosa, Inc.', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:11'),
(1834, 82, 'Finnella Residences & Ayda Tower Mall', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:11'),
(1835, 82, 'Fontana Development Corporation', NULL, 1, 5, 77, NULL, 'Fontana Leisure Parks, Claro M. Recto Highway, Angeles, Pampanga', 84, NULL, 120.6556674, 15.0672467, 73, 2005, 24, 7, 365, NULL, NULL, 'Vic Castillo', 'Mannie M. Dungca', '2020B-03PA-0180', 0, '0000-00-00', 9959823968, 'mm.dungca16@gmail.com', '1', '2022-08-25 07:16:15', '2022-07-02 19:05:11'),
(1836, 82, 'Globe Telecom, Inc. (bustos)', NULL, 1, 3, 26, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:11'),
(1837, 82, 'Globe Telecom, Inc. (bustossth)', NULL, 1, 3, 26, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:11'),
(1838, 82, 'Globe Telecom, Inc. (marilao)', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:11'),
(1839, 82, 'Golden 5r5j Gasoline Station', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:11'),
(1840, 82, 'Golden Canatoan Trading(formerly Santa Rosa I Goldsmith)', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:11'),
(1841, 82, 'Goldstar Realty And Development Corporation', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:11'),
(1842, 82, 'Greenland Agro Incorporated', NULL, 1, 6, 114, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:11'),
(1843, 82, 'Hfy Farm', NULL, 1, 3, 43, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:11'),
(1844, 82, 'Hilltop Multi-purpose Cooperative', NULL, 1, 3, 43, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:11'),
(1845, 82, 'Hoover Feeds', NULL, 1, 3, 43, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:12'),
(1846, 82, 'Kkhb Trading', NULL, 1, 3, 43, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:12'),
(1847, 82, 'Krexim, Inc.', NULL, 1, 3, 43, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:12'),
(1848, 82, 'Lafilipina Meats Inc.', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:12'),
(1849, 82, 'Las Vegas Farm', NULL, 1, 6, 114, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:12'),
(1850, 82, 'Linco Metalwares Corporation', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:12'),
(1851, 82, 'Liquigaz Philippines Corporation, Meycauayan', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:12'),
(1852, 82, 'Marilao Stock Farm', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:12'),
(1853, 82, 'Maver Petron Service Center - Branch 1', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:12'),
(1854, 82, 'Mcdonald\'s Metroshoppers Tarlac', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:12'),
(1855, 82, 'Mcdonald\'s Motorway Tarlac', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:12'),
(1856, 82, 'Mcdonald\'s Robinson\'s Luisita/ Hacienda Luisita', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:12'),
(1857, 82, 'Mr. J Filling Station, Candaba', NULL, 1, 5, 81, NULL, 'Buas (Pob.) , Candaba, Pampanga', 77, NULL, 120.6556925, 15.0672555, 6, 2014, 15, 7, 365, NULL, NULL, 'Juan Dino De Rivera', 'Valarie De Rivera Alcantara', '19L-03PA-5043', 0, '2022-12-26', 9230844146, 'mr.jacctselectus@gmail.com', '1', '2022-09-14 08:26:25', '2022-07-02 19:05:12'),
(1858, 82, 'Narvie Gasoline Station', NULL, 1, 5, 81, NULL, 'Brgy. Barit, Candaba, Pampangaa', 77, NULL, 120.6557065, 15.0672585, 6, 2010, 0, 0, 0, 'Mark Joseph Turla', 'BPLO/ Asst. Treasurer', 'Mr. Narciso Maglanque', 'None', 'None', 0, '0000-00-00', 0, 'No data available ', '1', '2022-09-20 00:22:47', '2022-07-02 19:05:12'),
(1859, 82, 'Prudence Development And Management Corp.', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:12'),
(1860, 82, 'Ptt Philippines Trading (ptttc) Corporation (seaflow Marketing Corporation)', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:12'),
(1861, 82, 'Puregold Balibago, Angeles City', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:12'),
(1862, 82, 'Puregold Candaba', NULL, 1, 5, 81, NULL, 'Buas (Pob), Candaba, Pampanga', 84, NULL, 120.6557077, 15.0672385, 72, 2016, 12, 7, 365, NULL, NULL, 'Clarence Clarito', 'Connie S. Baluyut', 'COA No. 17J-03PA-0961', 100, '2020-10-13', 9178013629, 'cclarito@puregold.com.ph', '1', '2022-09-21 01:43:11', '2022-07-02 19:05:12'),
(1863, 82, 'Puregold Pandan', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:12'),
(1864, 82, 'Smart Communications, Inc- Bahay Pare Cell Site', NULL, 1, 5, 81, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:12'),
(1865, 82, 'Tung Kuan Trading And M Anufacturing Corporation', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:13'),
(1866, 82, 'Unibag Polysack Corp.', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:13'),
(1867, 82, 'United Asia Integrated Farms, Inc.', NULL, 1, 3, 36, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:13'),
(1868, 82, 'Uno Fuel Gasoline Station Loma De Gato', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:13');
INSERT INTO `establishment` (`establishment_id`, `assigned_inspector_id`, `name`, `proponent`, `department_id`, `province`, `municipality`, `district`, `barangay`, `psic_code`, `product_name`, `longitude`, `latitude`, `nature_business`, `year_stablished`, `operating_hours_hour`, `operating_days_week`, `operating_days_year`, `name_contact_person`, `position_contact_person`, `name_managing_head`, `name_pco`, `pco_accreditation_no`, `no_personnel`, `pco_effectivity_date`, `phone_no`, `email_address`, `status`, `date_updated`, `date_created`) VALUES
(1869, 82, 'Valucore Business Ventures Corporation / Petron Express Center 1', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:13'),
(1870, 145, 'Alejandra Subdivision', NULL, 11, 3, 31, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:13'),
(1871, 145, 'All Tasty, Incorporated (max\'s)', NULL, 11, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:13'),
(1872, 145, 'Bountiful Farm', NULL, 11, 3, 23, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:13'),
(1873, 145, 'C.m. Pancho Construction, Incorporated', NULL, 11, 3, 38, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:13'),
(1874, 145, 'Casabuena De Pulilan', NULL, 11, 3, 31, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:13'),
(1875, 145, 'Casabuena De Pulilan Subd. Phase5b', NULL, 11, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:13'),
(1876, 145, 'Clovine Trading', NULL, 11, 3, 30, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:13'),
(1877, 145, 'Concrete Batching Plant With Concrete Fabrication', NULL, 11, 3, 27, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:13'),
(1878, 145, 'Cyk Plastic Mfg. Corporation', NULL, 11, 3, 29, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:13'),
(1879, 145, 'D.c. Rieza Piggery Farm', NULL, 11, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:13'),
(1880, 145, 'Del Pilar Steel Rolling Mill Project (relief)', NULL, 11, 3, 38, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:13'),
(1881, 145, 'E.g.g. Farm House', NULL, 11, 5, 79, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:13'),
(1882, 145, 'Emerigold Shell Service Station', NULL, 11, 3, 31, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:13'),
(1883, 145, 'Godel Batching Plant', NULL, 11, 3, 27, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:13'),
(1884, 145, 'Golden Arches Development Corporation (mcdonald\'s) (san Vicente - Malolos)', NULL, 11, 3, 31, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:13'),
(1885, 145, 'Golden Shower Mem. Park', NULL, 11, 6, 102, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:13'),
(1886, 145, 'Good Voyage Gas Service Station (shell)', NULL, 11, 3, 31, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:13'),
(1887, 145, 'Grand Touring Oil Service Center', NULL, 11, 3, 23, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:13'),
(1888, 145, 'Greenwich Malolos Crossing', NULL, 11, 3, 31, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:13'),
(1889, 145, 'Ha68 Surplus TradingÃ‚ Ã‚ ', NULL, 11, 2, 12, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:13'),
(1890, 145, 'Jetti Petroleum (san Jose)', NULL, 11, 3, 23, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:13'),
(1891, 145, 'Jmak Gas Station', NULL, 11, 3, 31, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:13'),
(1892, 145, 'Jollibee Baliuag Junction', NULL, 11, 3, 23, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:13'),
(1893, 145, 'Jollibee Plaridel', NULL, 11, 3, 38, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:13'),
(1894, 145, 'Jrv Gasoline Station', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:13'),
(1895, 145, 'Km42 Parkville Petron Service Station', NULL, 11, 3, 38, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:13'),
(1896, 145, 'La Pulilan Riverview Resort', NULL, 11, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:13'),
(1897, 145, 'Lepanto Consolidated Mining Company Bulacan Warehouse', NULL, 11, 3, 31, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:13'),
(1898, 145, 'Leticia\'s Garden Resort And Events Place', NULL, 11, 3, 27, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:14'),
(1899, 145, 'Mira Verde 3 And 3a Project', NULL, 11, 3, 29, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:14'),
(1900, 145, 'Monsanto Philippines, Incorporated - Pulilan Rib Plant', NULL, 11, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:14'),
(1901, 145, 'Northstar Meat Merchants, Incorporated', NULL, 11, 3, 29, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:14'),
(1902, 145, 'One Felco North Industrial Center, Incorporated', NULL, 11, 3, 27, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:14'),
(1903, 145, 'Optimumtread, Incorporated', NULL, 11, 3, 29, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:14'),
(1904, 145, 'Oracle Petroleum Corporation', NULL, 11, 3, 31, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:14'),
(1905, 145, 'Orovet Agri Nutrition, Inc.', NULL, 11, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:14'),
(1906, 145, 'Petron King Star Service Station', NULL, 11, 3, 27, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:14'),
(1907, 145, 'Polyfoam - Rgc International Corp.', NULL, 11, 3, 38, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:14'),
(1908, 145, 'Ptt Philippines Corporation - Pulilan', NULL, 11, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:14'),
(1909, 145, 'Red Ribbon Baliuag Bayan-smoothflow Foods Corporation', NULL, 11, 3, 23, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:14'),
(1910, 145, 'Rgs Industrial Subdivision', NULL, 11, 3, 29, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:14'),
(1911, 145, 'Robinsons Land Corp.', NULL, 11, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:14'),
(1912, 145, 'Robsen\'s Inc.', NULL, 11, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:14'),
(1913, 145, 'Santarosa De Lima Manufacturing Company', NULL, 11, 3, 23, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:14'),
(1914, 145, 'Sanyang Energy Products Corporation', NULL, 11, 3, 29, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:14'),
(1915, 145, 'Siegwerk Philippines, Incorporated', NULL, 11, 3, 29, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:14'),
(1916, 145, 'Simanila Bay Unitlan Industries Philippines, Inc.ii', NULL, 11, 3, 23, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:14'),
(1917, 145, 'Sm City Baliuag', NULL, 11, 3, 23, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:14'),
(1918, 145, 'Smart Communication, Incorporated (guiguinto)', NULL, 11, 3, 29, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:14'),
(1919, 145, 'Smb Oil Enterprises', NULL, 11, 3, 23, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:14'),
(1920, 145, 'Sta. Peregrina Swimming Pool', NULL, 11, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:14'),
(1921, 145, 'Sucere Foods Corporation', NULL, 11, 3, 31, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:14'),
(1922, 145, 'Tagumpay Manufacturing Inc.', NULL, 11, 3, 29, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:14'),
(1923, 145, 'Tan Su And Sons Corporation', NULL, 11, 3, 31, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:14'),
(1924, 145, 'Tank Up Enterprises (red Oil Gasoline Station - Hagonoy)', NULL, 11, 3, 30, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:14'),
(1925, 145, 'Titan Material Corporation', NULL, 11, 3, 29, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:14'),
(1926, 145, 'Total Petroleum Phils. Corp.', NULL, 11, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:14'),
(1927, 145, 'T-pan Trading (ptt Gasoline Station)', NULL, 11, 3, 31, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:14'),
(1928, 145, 'Unicorn Metal Corporation', NULL, 11, 3, 29, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:14'),
(1929, 145, 'Va Land Corporation (foster Foods, Incorporated)', NULL, 11, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:15'),
(1930, 145, 'Warehouse Facility With An Area Of Six Thousand One Hundred Ninety-five (6,195) Square Meters', NULL, 11, 3, 29, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:15'),
(1931, 145, 'Creek Stone (central Plains Realty & Devt. Corp.)', NULL, 11, 3, 27, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:15'),
(1932, 119, 'A.b. NagaÃƒÂ±o Petron Gasoline Station', NULL, 11, 4, 70, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:15'),
(1933, 119, 'Aces Agri-manufacturing Corporation', NULL, 11, 4, 70, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:15'),
(1934, 119, 'Blr Auto Fuel Station', NULL, 11, 4, 70, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:15'),
(1935, 119, 'Cabanatuan City Septage Treatment Corporation', NULL, 11, 4, 47, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:15'),
(1936, 119, 'Car Depot Commercial Philippines (cdcp)', NULL, 11, 4, 70, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:15'),
(1937, 119, 'Creekside Farm Inc.', NULL, 11, 4, 70, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:15'),
(1938, 119, 'Digitel Mobile Phils. Inc.', NULL, 11, 4, 73, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:15'),
(1939, 119, 'Dimitui Subdivision', NULL, 11, 5, 98, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:15'),
(1940, 119, 'E. De Leon Pultry Farm', NULL, 11, 4, 73, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:15'),
(1941, 119, 'Edric\'s Farm', NULL, 11, 4, 70, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:15'),
(1942, 119, 'Edv Gas Station', NULL, 11, 4, 70, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:15'),
(1943, 119, 'M.t.c. Gambao Piggery Farm', NULL, 11, 2, 12, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:15'),
(1944, 119, 'Mr J Gasoline Station', NULL, 11, 3, 29, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:15'),
(1945, 119, 'Nueva Ecija Aurora Beer Region / San Isidro Sales Office', NULL, 11, 3, 23, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:15'),
(1946, 119, 'Proposed Memorial Park', NULL, 11, 4, 70, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:15'),
(1947, 119, 'Proposed Piggery Farm', NULL, 11, 4, 73, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:15'),
(1948, 119, 'Proposed Water Supply System  (gen. Luna)', NULL, 11, 4, 73, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:15'),
(1949, 119, 'Qtr Farm', NULL, 11, 4, 73, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:15'),
(1950, 119, 'R And G Farm', NULL, 11, 4, 73, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:15'),
(1951, 119, 'Roseville Homeonwners Assn. Inc.', NULL, 11, 4, 70, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:16'),
(1952, 119, 'San Leonardo Memorial Garden', NULL, 11, 4, 70, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:16'),
(1953, 119, 'Smart Communication, Incorporated', NULL, 11, 4, 70, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:16'),
(1954, 119, 'St Jude Petroleum', NULL, 11, 4, 70, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:16'),
(1955, 119, 'Vicele Valley Enterprises, Incorporated', NULL, 11, 4, 70, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:16'),
(1956, 119, 'Vps Poultry Farm', NULL, 11, 4, 73, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:16'),
(1957, 115, '44 Pascual Ice Plant', NULL, 11, 3, 30, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:16'),
(1958, 115, 'Alpha Farm Corporation', NULL, 11, 3, 23, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:16'),
(1959, 115, 'Alphatech Development Corporation', NULL, 11, 3, 29, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:16'),
(1960, 115, 'Alta Vista Farm', NULL, 11, 3, 29, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:16'),
(1961, 115, 'Amco Red Oil Filling Station', NULL, 11, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:16'),
(1962, 115, 'Archer Farms', NULL, 11, 3, 29, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:16'),
(1963, 115, 'Arienze Gas', NULL, 11, 3, 27, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:16'),
(1964, 115, 'Artesian Manufacturing Corp.', NULL, 11, 3, 27, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:16'),
(1965, 115, 'Arty Ferrocast, Incorporated', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:16'),
(1966, 115, 'Baliwag Water District Septage Treatment Plant', NULL, 11, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:16'),
(1967, 115, 'Barrio Fiestra Manufacturing Corporation', NULL, 11, 3, 38, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:16'),
(1968, 115, 'Cargill Philippines, Incorporated', NULL, 11, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:16'),
(1969, 115, 'Cargill Philippines, Incorporated (cargill Premix And Nutrition)', NULL, 11, 3, 31, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:16'),
(1970, 115, 'Casabuena De Pulilan Phase 3', NULL, 11, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:16'),
(1971, 115, 'Crawn Corporation', NULL, 11, 6, 105, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:16'),
(1972, 115, 'Cycloalkane Trading (flying V Gasoline Station)', NULL, 11, 3, 31, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:16'),
(1973, 115, 'Digitel (j. Santos Lot)', NULL, 11, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:17'),
(1974, 115, 'El Tres Gas Station', NULL, 11, 3, 37, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:17'),
(1975, 115, 'Fairwin Devt. Ltd. Inc.', NULL, 11, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:17'),
(1976, 115, 'Filbrakes Manufacturing Corporation', NULL, 11, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:17'),
(1977, 115, 'Fisher Farms, Incorporated', NULL, 11, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:17'),
(1978, 115, 'Ford 888 Gasoline Station', NULL, 11, 3, 23, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:17'),
(1979, 115, 'Fourking Lumber & Construction Supply', NULL, 11, 3, 23, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:17'),
(1980, 115, 'Glori Supermarket', NULL, 11, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:17'),
(1981, 115, 'Golden Arches Development Corporation', NULL, 11, 3, 38, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:17'),
(1982, 115, 'Greenwich Sm City Baliwag', NULL, 11, 3, 23, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:17'),
(1983, 115, 'Hgb Gas Station', NULL, 11, 2, 12, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:17'),
(1984, 115, 'Jetti Gasoline Station', NULL, 11, 3, 23, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:17'),
(1985, 115, 'John Edmond Service Gas Station', NULL, 11, 3, 38, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:17'),
(1986, 115, 'Jolibee Malolos Bayan', NULL, 11, 3, 31, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:17'),
(1987, 115, 'Jollibee Sm Baliuag', NULL, 11, 3, 23, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:17'),
(1988, 115, 'Kaminari Development & Realty Corporation', NULL, 11, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:17'),
(1989, 115, 'La Aldea 1', NULL, 11, 3, 29, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:17'),
(1990, 115, 'Llyod Laboratory, Incorporated', NULL, 11, 3, 31, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:17'),
(1991, 115, 'Load Master Shell Station, Incorporated', NULL, 11, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:17'),
(1992, 115, 'Luke Oil Filling Station', NULL, 11, 3, 30, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:17'),
(1993, 115, 'Lumina Residences', NULL, 11, 3, 27, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:17'),
(1994, 115, 'New Soonly Food Products, Incorporated', NULL, 11, 3, 31, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:17'),
(1995, 115, 'Orange Fuel, Incorporated - Orange Filling Station - Baliuag', NULL, 11, 3, 23, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:17'),
(1996, 115, 'Pharmatechnica Laboratory, Incorporated', NULL, 11, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:17'),
(1997, 115, 'Phoenix Petroleum Philippines, Incorporated (pjmdc Enterprise)', NULL, 11, 3, 31, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:17'),
(1998, 115, 'Polaris Industrial Estates', NULL, 11, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:17'),
(1999, 115, 'Poultry Farm Project (bountiful Farm)', NULL, 11, 2, 11, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:17'),
(2000, 115, 'Premium Feeds Manufacturing Corp.', NULL, 11, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:17'),
(2001, 115, 'Ptt Philippines Corporation - Calumpit', NULL, 11, 3, 27, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:17'),
(2002, 115, 'Ptt Philippines Corporation - Hagonoy', NULL, 11, 3, 30, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:17'),
(2003, 115, 'Ptt Philippines Corporation (mojon Malolos)', NULL, 11, 3, 31, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:17'),
(2004, 115, 'Ptt Philippines Corporation(malolos)', NULL, 11, 3, 31, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:17'),
(2005, 115, 'Puregold Malolos', NULL, 11, 3, 31, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:17'),
(2006, 115, 'Puregold Malolos Junction', NULL, 11, 3, 31, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:17'),
(2007, 115, 'Rebtrade Int\'l. Corp.', NULL, 11, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:18'),
(2008, 115, 'Rephil Dealers, Incorporated (malolos)', NULL, 11, 3, 31, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:18'),
(2009, 115, 'Rev-up Automobile Corporation', NULL, 11, 3, 23, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:18'),
(2010, 115, 'San Jose Agro Marine Devt. Corp.', NULL, 11, 3, 31, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:18'),
(2011, 115, 'Shell Gasoline Station', NULL, 11, 3, 29, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:18'),
(2012, 115, 'Simanila Bay Unitlan Industries Philippines, Inc. I', NULL, 11, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:18'),
(2013, 115, 'St. Agustine Realty And Development Corporation', NULL, 11, 3, 23, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:18'),
(2014, 115, 'St. James The Apostle \"sja\" Gas Station (petron)', NULL, 11, 3, 38, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:18'),
(2015, 115, 'Tat Recyclables And Renewables Corporation', NULL, 11, 3, 38, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:18'),
(2016, 115, 'Teh Hsin Enterprises Philippines Corporation', NULL, 11, 3, 27, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:18'),
(2017, 115, 'United Asia Silkscreen Printing Inc.', NULL, 11, 3, 29, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:18'),
(2018, 115, 'Villa Emmanuel Wavepool & Resort', NULL, 11, 3, 38, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:18'),
(2019, 115, 'Weambard International Traders, Incorporated', NULL, 11, 3, 29, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:18'),
(2020, 115, 'Zagro Corporation', NULL, 11, 3, 29, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:18'),
(2021, 113, '3s Foods Incorporated', NULL, 11, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:18'),
(2022, 113, 'Ajinomoto Philippines Flavor Foods, Incorporated', NULL, 11, 3, 29, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:18'),
(2023, 113, 'Anden Construction Company, Incorporated', NULL, 11, 3, 31, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:18'),
(2024, 113, 'Anyatan 2 Bridge (dpwh)', NULL, 11, 3, 27, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:18'),
(2025, 113, 'Avida Parkfield Settings Pulilan', NULL, 11, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:18'),
(2026, 113, 'Baliwag Business Center', NULL, 11, 3, 23, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:18'),
(2027, 113, 'Bria Homes Plaridel', NULL, 11, 3, 38, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:18'),
(2028, 113, 'Calantipay Three Nine Farm Corporation', NULL, 11, 3, 29, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:18'),
(2029, 113, 'Calumpit Gasoline Station', NULL, 11, 3, 27, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:18'),
(2030, 113, 'Chowking Malolos Crossing', NULL, 11, 3, 31, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:18'),
(2031, 113, 'Citta Di Oro', NULL, 11, 3, 29, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:18'),
(2032, 113, 'Delicioso Buffet And Restaurant', NULL, 11, 3, 23, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:18'),
(2033, 113, 'Dj Paradise Resort', NULL, 11, 3, 31, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:18'),
(2034, 113, 'Dm Enterprises/akicall Agro Marketing/ronser Agro Mktg.', NULL, 11, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:18'),
(2035, 113, 'Dmax Gasoline Station', NULL, 11, 3, 23, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:19'),
(2036, 113, 'E.t.j Poultry Farm', NULL, 11, 3, 31, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:19'),
(2037, 113, 'Flying V Gasoline Station (pulilan)', NULL, 11, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:19'),
(2038, 113, 'Garden Grove Homes', NULL, 11, 3, 27, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:19'),
(2039, 113, 'Gasoline Filling Station (petron Banga 1 Plaridel)', NULL, 11, 3, 38, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:19'),
(2040, 113, 'Golden Arches Development Corporation (mcdonald\'s)', NULL, 11, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:19'),
(2041, 113, 'Golden Arches Development Corporation (plaridel)', NULL, 11, 3, 38, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:19'),
(2042, 113, 'Golden Four Caltex Station', NULL, 11, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:19'),
(2043, 113, 'Greenwich Pizza Corp.', NULL, 11, 3, 23, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:19'),
(2044, 113, 'Gt Oil Gas Station', NULL, 11, 3, 23, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:19'),
(2045, 113, 'Hernz Classic Ice Cream', NULL, 11, 3, 29, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:19'),
(2046, 113, 'International Chemical Industries, Incorporated', NULL, 11, 3, 29, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:19'),
(2047, 113, 'J.h. Tongco Caltex Service Station', NULL, 11, 3, 31, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:19'),
(2048, 113, 'Jaj Fuel Station Corporation', NULL, 11, 3, 31, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:19'),
(2049, 113, 'Jm 888 Trading', NULL, 11, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:19'),
(2050, 113, 'Jollibee Hagonoy', NULL, 11, 3, 30, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:19'),
(2051, 113, 'Liquid Packaging Corporation', NULL, 11, 3, 31, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:19'),
(2052, 113, 'Lyndon Alejandro\'s Farm', NULL, 11, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:19'),
(2053, 113, 'Malolos Red Oil Service Station', NULL, 11, 3, 31, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:19'),
(2054, 113, 'Manuela Gonzales Concrete Pipes', NULL, 11, 3, 37, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:19'),
(2055, 113, 'Mark Gregor Gasoline Station (total)', NULL, 11, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:19'),
(2056, 113, 'Marymar Enterprise', NULL, 11, 3, 30, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:19'),
(2057, 113, 'Meralco Pulilan Substation', NULL, 11, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:19'),
(2058, 113, 'MeralcoÃ¢â‚¬â„¢s Plaridel Sector', NULL, 11, 3, 38, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:19'),
(2059, 113, 'Mighty Corporation', NULL, 11, 3, 31, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:19'),
(2060, 113, 'Northfield Devt. Corp. Piggery Farm', NULL, 11, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:19'),
(2061, 113, 'Northstar World Steel Corporation', NULL, 11, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:19'),
(2062, 113, 'Oinkers Farm', NULL, 11, 3, 29, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:19'),
(2063, 113, 'Onatech Inc.', NULL, 11, 3, 23, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:19'),
(2064, 113, 'Pagkabuhay Poultry Farm', NULL, 11, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:19'),
(2065, 113, 'Peach Blossom Apparel Manufacturing, Incorporated', NULL, 11, 3, 23, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:19'),
(2066, 113, 'Petron Gasoline Station Ã¢â‚¬â€œ Art And Cherry Enterprises', NULL, 11, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:19'),
(2067, 113, 'Petron Service & Refilling Station', NULL, 11, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:20'),
(2068, 113, 'Power Venture Enterprises', NULL, 11, 3, 38, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:20'),
(2069, 113, 'Prima Plastic Manufacturing Corporation', NULL, 11, 3, 31, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:20'),
(2070, 113, 'Pryce Gases, Incorporated', NULL, 11, 3, 27, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:20'),
(2071, 113, 'Ptt Philippines Corporation (mojon)', NULL, 11, 3, 31, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:20'),
(2072, 113, 'Puregold Price Club, Incorporated (puregold Tuktukan)', NULL, 11, 3, 29, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:20'),
(2073, 113, 'Red Oil Gasoline Station', NULL, 11, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:20'),
(2074, 113, 'Rm Foods, Incorporated', NULL, 11, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:20'),
(2075, 113, 'Rob Fuel Marketing', NULL, 11, 3, 30, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:20'),
(2076, 113, 'Sam Gas Corporation', NULL, 11, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:20'),
(2077, 113, 'San Jose Del Monte City Water District (primewater Infrasturer, Incorporated)', NULL, 11, 3, 41, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:20'),
(2078, 113, 'Smart Communication, Incorporated - Baliuag-tilapayong', NULL, 11, 5, 98, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:20'),
(2079, 113, 'Smb Oil Enterprises (sabang)', NULL, 11, 3, 23, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:20'),
(2080, 113, 'Smb Oil Enterprises (tangos)', NULL, 11, 3, 23, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:20'),
(2081, 113, 'St. Agustine Shell Service Center', NULL, 11, 3, 23, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:20'),
(2082, 113, 'Sta. Monica Enterprises', NULL, 11, 2, 12, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:20'),
(2083, 113, 'Sta. Rita Red Oil Gasoline Station', NULL, 11, 3, 29, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:20'),
(2084, 113, 'Techno Trade Resources (davao) Inc. & Mingli Holdings Inc.', NULL, 11, 3, 27, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:20'),
(2085, 113, 'Tiaong Pump Station', NULL, 11, 6, 100, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:20'),
(2086, 113, 'Total Plaridel (mark Gregor Gasoline Station)', NULL, 11, 3, 38, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:20'),
(2087, 113, 'Traders Autocenter, Incorporated (kia Baliuag)', NULL, 11, 3, 23, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:20'),
(2088, 113, 'Uno Fuel, Incorporated', NULL, 11, 3, 31, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:20'),
(2089, 113, 'Waltermart Shopping Center Plaridel', NULL, 11, 3, 38, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:20'),
(2090, 113, 'Westport Gasoline Station', NULL, 11, 3, 31, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:20'),
(2091, 113, 'Willin Sales, Incorporated (waltermart)', NULL, 11, 3, 29, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:20'),
(2092, 129, '5goldlands Golf Course And Country Club Project', NULL, 1, 5, 84, NULL, 'sample', 1, NULL, 113.9356178, 22.53304911, 1, 2020, 2, 2, 13, NULL, NULL, 'sample', 'sample', 'sample', 2, '2022-08-01', 13132312, 'sample@gmail.com', '1', '2022-08-01 03:25:02', '2022-07-02 19:05:20'),
(2093, 129, 'A.r Plastic Packaging Corporation', NULL, 1, 3, 33, NULL, 'Sample', 1, NULL, 113.934578, 22.540323, 1, 2022, 123, 123, 123, NULL, NULL, 'Sample', 'Sample', 'Sample', 123, '2022-08-02', 9090909090, 'Sample@Sample.COM', '1', '2022-08-01 03:29:55', '2022-07-02 19:05:20'),
(2094, 129, 'Afc M Anufacturing Inc.', NULL, 1, 3, 33, NULL, '', 1, NULL, 113.934578, 22.540323, 1, 2022, 123, 123, 123, NULL, NULL, 'Sample', 'Sample', 'Sample', 123, '0000-00-00', 12312312312, 'Sample', '1', '2022-08-01 04:24:11', '2022-07-02 19:05:20'),
(2095, 129, 'Bs Huang Poultry Farm', NULL, 1, 3, 40, NULL, 'sample', 1, 'sample', 120.6495544, 15.09945309, 1, 2022, 11, 1, 1, 'sample', 'sample', 'sample', 'sample', 'sample', 123, '0000-00-00', 61316898688, 'sample', '1', '2022-08-17 03:34:13', '2022-07-02 19:05:20'),
(2096, 129, 'Buildnet Construction Inc(bci) Akle', NULL, 1, 3, 40, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:20'),
(2097, 129, 'Bulacan Solar Energy Corporation', NULL, 1, 3, 40, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:20'),
(2098, 129, 'Cas-her Enterprises', NULL, 1, 3, 40, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:20'),
(2099, 129, 'Charoen Pokphand Foods Phils. Corp.', NULL, 1, 3, 40, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:20');
INSERT INTO `establishment` (`establishment_id`, `assigned_inspector_id`, `name`, `proponent`, `department_id`, `province`, `municipality`, `district`, `barangay`, `psic_code`, `product_name`, `longitude`, `latitude`, `nature_business`, `year_stablished`, `operating_hours_hour`, `operating_days_week`, `operating_days_year`, `name_contact_person`, `position_contact_person`, `name_managing_head`, `name_pco`, `pco_accreditation_no`, `no_personnel`, `pco_effectivity_date`, `phone_no`, `email_address`, `status`, `date_updated`, `date_created`) VALUES
(2100, 129, 'Devan Farm', NULL, 1, 5, 84, NULL, 'Barangay Prado Singco', 1, NULL, 120.6548126, 15.06899779, 117, 2009, 0, 0, 0, NULL, NULL, 'Dennis Y. Letran Jr.', 'Dennis Y. Letran Jr.', 'None', 0, '0000-00-00', 0, 'No data available', '1', '2022-09-19 05:18:01', '2022-07-02 19:05:21'),
(2101, 129, 'Friendship Wash & Dry Angeles City', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:21'),
(2102, 129, 'Frp Jhk Corporation', NULL, 1, 5, 77, NULL, 'Berthaphil VI Industrial Park, Panday Pira Avenue, Clark Freeport Zone, San Francisco, \r\nMabalacat City, Pampanga', 43, NULL, 120.5233079, 15.17620288, 29, 2012, 8, 6, 312, NULL, NULL, 'Jane Alipio', 'Jane Alipio', 'None', 2, '0000-00-00', 4990040, 'jane@hokkan-kogyo.com.ph', '1', '2022-08-25 06:48:17', '2022-07-02 19:05:21'),
(2103, 129, 'Fuel Dice 3000 Assembly', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:21'),
(2104, 129, 'Fuji Plastic Industrial Phils. Inc.', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:21'),
(2105, 129, 'Globe Telecom Inc. (pulung Cacutud, Angeles City)', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:21'),
(2106, 129, 'Globe Telecom, Inc. (malawak)', NULL, 1, 3, 26, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:21'),
(2107, 129, 'Gold Spring Farm Co. Inc.', NULL, 1, 3, 26, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:21'),
(2108, 129, 'H.y.s.y. Food Products', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:21'),
(2109, 129, 'Harman Foods (zest-o Corp)', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:21'),
(2110, 129, 'Heritage Homes Marilao', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:21'),
(2111, 129, 'Heritage Homes Marilao Phase 4d', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:21'),
(2112, 129, 'Hopewell Sales Corporation', NULL, 1, 3, 26, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:21'),
(2113, 129, 'Inter Global Group Development Corp', NULL, 1, 3, 26, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:21'),
(2114, 129, 'L.r. Tiqui Builders, Inc.', NULL, 1, 3, 43, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:21'),
(2115, 129, 'Lengget Farm', NULL, 1, 3, 43, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:21'),
(2116, 129, 'Libra Farm, Inc.', NULL, 1, 6, 114, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:21'),
(2117, 129, 'M & J Farm / Mv Mendoza Farm', NULL, 1, 3, 43, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:21'),
(2118, 129, 'M.f Sabariaga Marble Plant', NULL, 1, 3, 43, NULL, '8 San Roque, San Rafael, Bulacan', 52, NULL, 120, 22.5434608, 101, 1994, 8, 6, 312, NULL, NULL, 'Luz Sabariaga', 'Lorraine Nicole F. Sabariaga', 'COA No: 19K-03BU-2039', 2, '2019-11-28', 9178530101, 'sabariagaplant02@yahoo.com', '1', '2022-08-02 01:37:08', '2022-07-02 19:05:21'),
(2119, 129, 'M.f. Sabariaga Limestone', NULL, 1, 3, 43, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:21'),
(2120, 129, 'Mcdonald\'s Tarlac Highway', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:21'),
(2121, 129, 'Mcdonald\'s Tarlac Romulo', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:21'),
(2122, 129, 'Mct', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:21'),
(2123, 129, 'Mds Distributors Inc. Tarlac', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:21'),
(2124, 129, 'Meycauayan Market Corporation', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:21'),
(2125, 129, 'Meycauayan Market Slaughterhouse', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:21'),
(2126, 129, 'Meycauayan People\'s Market', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:21'),
(2127, 129, 'Meycauayan Rsu - Pldt', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:21'),
(2128, 129, 'Mlc74 Gasoline Station', NULL, 1, 6, 114, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:21'),
(2129, 129, 'Ncjl Piggery Farm', NULL, 1, 6, 114, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:21'),
(2130, 129, 'New Bulosan Rice Mill', NULL, 1, 6, 114, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:21'),
(2131, 129, 'Rccd Dragon Plastic Center', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:21'),
(2132, 129, 'Red Planet Hotel', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:21'),
(2133, 129, 'Ritzville Corportation', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:21'),
(2134, 129, 'Rmm Cold Storage Corp.', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:22'),
(2135, 129, 'Smart Communications, Inc- Candaba Cell Site', NULL, 1, 5, 81, NULL, 'Paralaya Poblacion, Candaba, Pampanga', 82, NULL, 120.8516468, 15.08319718, 116, 2016, 24, 7, 365, NULL, NULL, 'Emmanuel Argamosa', 'Aldrian M. Briones', '16A-03-009', 2, '2022-01-11', 9999967057, 'ambriones@smart.com.ph', '1', '2022-08-25 02:42:04', '2022-07-02 19:05:22'),
(2136, 129, 'Victory Carpentry', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:22'),
(2137, 129, 'Villa Dulalia Lambakin', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:22'),
(2138, 129, 'V-tec Oil Station', NULL, 1, 5, 81, NULL, 'Purok I, Barangay Barit, Candaba, Pampanga', 77, NULL, 120.8361155, 15.02637998, 72, 2010, 24, 7, 365, 'No data available', 'No data available', 'None', 'None', 'None', 0, '0000-00-00', 0, 'No data available', '1', '2022-09-09 02:39:39', '2022-07-02 19:05:22'),
(2139, 146, 'Alia Piggery Farm', NULL, 9, 6, 101, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:22'),
(2140, 146, 'Cjt Gasoline Station (formerly Daymont Mktg. Corp.)', NULL, 9, 6, 101, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:22'),
(2141, 146, 'Dens Farm', NULL, 9, 6, 101, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:22'),
(2142, 146, 'Flibert Farm', NULL, 9, 6, 101, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:22'),
(2143, 146, 'Hi-q Swine Farm', NULL, 9, 6, 101, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:22'),
(2144, 146, 'Jollibee Foods Corp.', NULL, 9, 6, 101, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:22'),
(2145, 146, 'K & G Qui United Industries', NULL, 9, 6, 101, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:22'),
(2146, 146, 'New Western Ricemill', NULL, 9, 6, 101, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:22'),
(2147, 146, 'R. Espileta Gonzales Enterprises Inc.', NULL, 9, 6, 101, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:22'),
(2148, 146, 'Sparkling Agro Farm', NULL, 9, 6, 101, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:22'),
(2149, 112, 'Allan Gallardo\'s Farm', NULL, 11, 2, 11, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:22'),
(2150, 112, 'Almars Farm', NULL, 11, 2, 13, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:22'),
(2151, 112, 'Bataan 2020, Incorporated', NULL, 11, 2, 20, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:22'),
(2152, 112, 'Batol Canlas Diagnostic Center', NULL, 11, 2, 20, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:22'),
(2153, 112, 'Batol Canlas Diagnostic Medical Laboratory', NULL, 11, 2, 11, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:22'),
(2154, 112, 'Bernadette Isabelita Poultry Farm', NULL, 11, 3, 38, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:22'),
(2155, 112, 'Bounty Fresh Food Inc. Bataan Dressing Plant', NULL, 11, 2, 13, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:22'),
(2156, 112, 'California Hills Subd.', NULL, 11, 2, 17, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:22'),
(2157, 112, 'Camella Balanga Heights', NULL, 11, 2, 11, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:23'),
(2158, 112, 'Cnvr Farm', NULL, 11, 2, 17, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:23'),
(2159, 112, 'D\' Chicken Unlimited Company', NULL, 11, 2, 11, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:23'),
(2160, 112, 'Dinalupihan Green Residences', NULL, 11, 2, 12, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:23'),
(2161, 112, 'Dinalupihan Integrated Solid Waste MgmÃ¢â‚¬â„¢t', NULL, 11, 2, 12, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:23'),
(2162, 112, 'Dinalupihan Memorial Park', NULL, 11, 2, 12, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:23'),
(2163, 112, 'Ernesto O. Miranda Farm', NULL, 11, 2, 9, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:23'),
(2164, 112, 'Globe Telecom Inc. (sundiam Property)', NULL, 11, 2, 12, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:23'),
(2165, 112, 'Integrated Meat And Poultry Processing, Incorporated (first Florida Feed Mill\r\nCorporation)', NULL, 11, 2, 13, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:23'),
(2166, 112, 'Jby Petro Trading & Sales, Incorporated (dinalupihan)', NULL, 11, 2, 12, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:23'),
(2167, 112, 'Jezka Agri Ventures Corp. (abucay)', NULL, 11, 2, 9, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:23'),
(2168, 112, 'Jls Gasoline Service Station', NULL, 11, 2, 13, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:23'),
(2169, 112, 'Jose O. Del Rosaio  Farm', NULL, 11, 2, 17, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:23'),
(2170, 112, 'Jrd Farm', NULL, 11, 2, 17, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:23'),
(2171, 112, 'Kristan Agro Agricultural Farm', NULL, 11, 5, 79, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:23'),
(2172, 112, 'Leong Hup (philippines), Incorporated (san Juan)', NULL, 11, 2, 20, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:23'),
(2173, 112, 'Leong Hup (philippines), Incorporated (san Simon)', NULL, 11, 2, 12, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:23'),
(2174, 112, 'M.t. Farm', NULL, 11, 5, 79, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:23'),
(2175, 112, 'Matawaran Piggery Farm', NULL, 11, 2, 12, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:23'),
(2176, 112, 'Nsjdb Gasoline Station', NULL, 11, 2, 12, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:23'),
(2177, 112, 'Oro Oxygen Corporation (hermosa)', NULL, 11, 2, 13, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:23'),
(2178, 112, 'Ptt Philippines Corporation (dinalupihan)', NULL, 11, 2, 12, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:23'),
(2179, 112, 'Riverview Farm', NULL, 11, 6, 116, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:23'),
(2180, 112, 'Tala Ecotourism & Leisure Park', NULL, 11, 2, 17, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:23'),
(2181, 112, 'Tang Long Plastics (philippines) Corporation', NULL, 11, 2, 12, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:23'),
(2182, 112, 'Uno Fuel Inc.', NULL, 11, 2, 9, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:23'),
(2183, 112, 'Villa Amanda Resort And Restaurant', NULL, 11, 2, 9, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:23'),
(2184, 112, 'Villanueva Farm', NULL, 11, 2, 11, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:23'),
(2185, 68, 'Amana Water Park', NULL, 1, 3, 36, NULL, '', 1, NULL, 121.0849227, 14.7572862, 114, 0000, 0, 0, 0, '', '', '', '', '', 0, '0000-00-00', 0, '', '1', '2022-08-17 03:28:02', '2022-07-02 19:05:23'),
(2186, 68, 'Amando Dumlao Jr. Piggery', NULL, 1, 6, 111, NULL, 'test brangay', 6, NULL, 121.0802491, 14.74623159, 114, 2022, 24, 7, 365, NULL, NULL, 'testing name', 'pco test', '', 24, '2022-08-11', 9764843184, 'sample@gmail.com', '1', '2022-08-26 05:45:47', '2022-07-02 19:05:23'),
(2187, 68, 'Baham A Realty And Development Corporation', NULL, 1, 3, 32, NULL, '', 1, NULL, 0, 0, 1, 0000, 0, 0, 0, NULL, NULL, '', '', '', 0, '0000-00-00', 0, '', '1', '2022-08-01 03:11:54', '2022-07-02 19:05:23'),
(2188, 68, 'Broadway Livestock Agricultural Corporation', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:23'),
(2189, 68, 'Carworld, Inc. - Marilao', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:23'),
(2190, 68, 'Casino Filipino Angeles City', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:24'),
(2191, 68, 'Ceamsa Asia Inc', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:24'),
(2192, 68, 'Cebu Air Inc.', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:24'),
(2193, 68, 'Cfz Regency Park Inc.', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:24'),
(2194, 68, 'Charlie\'s Sunflower Development Corporation', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:24'),
(2195, 68, 'Chowking Clark Center', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:24'),
(2196, 68, 'Corfarm Piggery Inc.', NULL, 1, 3, 36, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:24'),
(2197, 68, 'East Gate Petroleum Outlet', NULL, 1, 3, 36, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:24'),
(2198, 68, 'Ejb Farm Incorporated', NULL, 1, 3, 36, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:24'),
(2199, 68, 'Globe Telecom, Inc. (brgy. Guiteb Ramos, Tarlac)', NULL, 1, 6, 110, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:24'),
(2200, 68, 'Globe Telecom, Inc. (brgy. Langka, Meycauayan, Bulacan)', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:24'),
(2201, 68, 'Globe Telecom, Inc. (lawameyc)', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:24'),
(2202, 68, 'Globe Telecom, Inc. (meycauase)', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:24'),
(2203, 68, 'Globe Telecom, Inc. (meycauayan-pajo)', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:24'),
(2204, 68, 'Globe Telecom, Inc. (ramos)', NULL, 1, 6, 110, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:24'),
(2205, 68, 'Handog Industrial Gases Distributors Inc.', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:24'),
(2206, 68, 'Holly Farm Inc', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:24'),
(2207, 68, 'International Electric Wires Phils. Corp', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:24'),
(2208, 68, 'Jaibel Food Products', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:24'),
(2209, 68, 'Jkm Gas Station', NULL, 1, 5, 78, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:24'),
(2210, 68, 'Jollibee Apalit', NULL, 1, 5, 78, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:24'),
(2211, 68, 'Josel\'s Gt Corporation', NULL, 1, 6, 110, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:24'),
(2212, 68, 'Linde Philippines, Inc.', NULL, 1, 5, 78, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:24'),
(2213, 68, 'Masa Royale Resort & Functional Hall', NULL, 1, 5, 78, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:24'),
(2214, 68, 'Mcdonalds Clark Gate', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:24'),
(2215, 68, 'Meisei Electric Phils Corporation', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:24'),
(2216, 68, 'Metro Angeles City Department Store And Supermarket (mrsgi)', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:24'),
(2217, 68, 'Metro Clark International Development Corp.', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:24'),
(2218, 68, 'Metro Oil Subic, Inc. Cacutud', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:24'),
(2219, 68, 'Philwide Meat International Incorporated', NULL, 1, 3, 42, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:24'),
(2220, 68, 'Polo Sibul Eco Farm Inc.', NULL, 1, 3, 42, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:25'),
(2221, 68, 'Puregold Casa Cecila', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:25'),
(2222, 68, 'Puregold Plaza Cecilia, Marilao', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:25'),
(2223, 68, 'R.g Dressed Chicken Dealer & Dressing Plant', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:25'),
(2224, 68, 'Rbc Best Baker Foods Inc', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:25'),
(2225, 68, 'Rjk Farm Inc', NULL, 1, 3, 42, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:25'),
(2226, 68, 'Rod And Staff Agriventures Incorporated', NULL, 1, 3, 42, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:25'),
(2227, 68, 'Somos Integrated Growers, Inc.', NULL, 1, 3, 42, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:25'),
(2228, 68, 'Tarlac City Water District - Lpds Pumping Station', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:25'),
(2229, 68, 'Tarlac City Water District - Maliwalo 2 Pumping Station', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:25'),
(2230, 68, 'Tarlac City Water District - Our Lady Of Ransom (olor)pumping Station', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:25'),
(2231, 68, 'Tarlac City Water District - St. Mary Pumping Station', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:25'),
(2232, 104, 'Ab Square Farm, Sitio Balen Pare', NULL, 10, 7, 121, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:25'),
(2233, 104, 'Agra Gas Industrial Company, Inc. San Juan (phoenix)', NULL, 10, 7, 120, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:25'),
(2234, 104, 'Agra Gas Industrial Company, Inc., Lipay', NULL, 10, 7, 129, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:25'),
(2235, 104, 'Agra Gas Industrial Company, Inc., San Felipe (ptt)', NULL, 10, 7, 126, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:25'),
(2236, 104, 'Andrewynn Poultry Farm', NULL, 10, 7, 117, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:25'),
(2237, 104, 'Apollo Subic International Trading Corporation', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:25'),
(2238, 104, 'Asahi Group International Corporation (anglo Branch)', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:25'),
(2239, 104, 'Autowide International (subic) Corp.', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:25'),
(2240, 104, 'Aviation Concepts Technical Services Inc.', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:25'),
(2241, 104, 'Bluerock Resort', NULL, 10, 7, 123, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:25'),
(2242, 104, 'Boton Gas & Fuel Station Formerly Aggressive North Developers Inc./petron Service Station', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:25'),
(2243, 104, 'Btr Farms Inc.', NULL, 10, 7, 129, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:25'),
(2244, 104, 'Capones Vista Beach Resort', NULL, 10, 7, 67, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:25'),
(2245, 104, 'Carworld Subic Inc.', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:25'),
(2246, 104, 'Ccic-philippines Inspection And Testing Inc.', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:25'),
(2247, 104, 'Chowking Iba', NULL, 10, 7, 121, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:25'),
(2248, 104, 'Chrispa Resort Corporation', NULL, 10, 7, 117, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:25'),
(2249, 104, 'Coto 1 Hydroelectric Power Plant', NULL, 10, 7, 122, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:26'),
(2250, 104, 'Cpf Grow-out Farm (farm 3)', NULL, 10, 7, 118, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:26'),
(2251, 104, 'D & D Phoenix Gasoline Station', NULL, 10, 7, 127, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:26'),
(2252, 104, 'D-j Aerospace Inc.', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:26'),
(2253, 104, 'Dureme Mansion Hotel And Resort Corporation', NULL, 10, 7, 120, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:26'),
(2254, 104, 'Forcado-tamayo Rice Mill', NULL, 10, 7, 121, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:26'),
(2255, 104, 'Hacorphil Corporation', NULL, 10, 7, 130, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:26'),
(2256, 104, 'Healthy Foods Poultry Industry Ltd. Co.', NULL, 10, 7, 128, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:26'),
(2257, 104, 'Hhic Phils. Inc.', NULL, 10, 7, 130, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:26'),
(2258, 104, 'Honeywell Ceasa (subic Bay) Co. Inc.', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:26'),
(2259, 104, 'Icove Beach Hotel', NULL, 10, 7, 123, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:26'),
(2260, 104, 'Jadelink Subic Inc.', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:26'),
(2261, 104, 'Japanese 4x4 Export Corporation', NULL, 10, 7, 130, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:26'),
(2262, 104, 'Ja-phil International Trading Corp.', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:26'),
(2263, 104, 'Johan Beach And Dive Resort', NULL, 10, 7, 123, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:26'),
(2264, 104, 'Jojac\'s Petron Bulilit Station', NULL, 10, 7, 118, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:26'),
(2265, 104, 'Jollibee Subic Bay', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:26'),
(2266, 104, 'Jollibee Subic Town', NULL, 10, 7, 130, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:26'),
(2267, 104, 'Jollibee Ulo Ng Apo', NULL, 10, 7, 123, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:26'),
(2268, 104, 'Julius And Juliet Poultry Farm', NULL, 10, 7, 126, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:26'),
(2269, 104, 'Keppel Subic Shipyard Inc', NULL, 10, 7, 130, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:26'),
(2270, 104, 'King Everlee Farm', NULL, 10, 7, 118, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:26'),
(2271, 104, 'Koushin Mechatronics Manufacturing Phils. Inc.', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:26'),
(2272, 104, 'Lindberg Ag A4', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:26'),
(2273, 104, 'Masinloc Power Partners Co.', NULL, 10, 7, 122, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:26'),
(2274, 104, 'Mcdonalds Rizal Avenue', NULL, 10, 7, 123, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:26'),
(2275, 104, 'Mcdonalds Subic Bay Gateway Rizal Higway', NULL, 10, 7, 133, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:26'),
(2276, 104, 'Microvan Inc.', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:26'),
(2277, 104, 'Naberissa Rice Mill', NULL, 10, 7, 119, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:26'),
(2278, 104, 'National Grid Corporation Of The Philippines - Olongapo Sub Station', NULL, 10, 7, 123, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:26'),
(2279, 104, 'Nicera Phils. Inc.', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:27'),
(2280, 104, 'Nidec Subic Phils. Inc.', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:27'),
(2281, 104, 'Olongapo Caltex Service Station', NULL, 10, 7, 123, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:27'),
(2282, 104, 'Olongapo Gas Corporation', NULL, 10, 7, 123, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:27'),
(2283, 104, 'One-petrol Corporation (flying V Inc.) Santiago', NULL, 10, 7, 117, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:27'),
(2284, 104, 'Oro Oxygen Corporation -  Castillejos Zambales', NULL, 10, 7, 120, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:27'),
(2285, 104, 'Pactec Subic Bay Inc.', NULL, 10, 7, 123, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:27'),
(2286, 104, 'Petron Freeport Corporation - Gimikan', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:27'),
(2287, 104, 'Philippine Inter Electronics Corporation', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:27'),
(2288, 104, 'Planet Gas Refilling Station', NULL, 10, 7, 123, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:27'),
(2289, 104, 'Potipot Gateway Resort', NULL, 10, 7, 129, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:27'),
(2290, 104, 'Ptg Poultry Farm Corporation', NULL, 10, 7, 118, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:27'),
(2291, 104, 'Pure Petroleum Corporation', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:27'),
(2292, 104, 'Red Ribbin Olongapo', NULL, 10, 7, 123, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:27'),
(2293, 104, 'Refit Electronics Technology  Incorporated', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:27'),
(2294, 104, 'Republic Gas Corporation - San Antonio', NULL, 10, 7, 67, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:27'),
(2295, 104, 'Ringsthree', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:27'),
(2296, 104, 'S&m Tindahan Inc. Formerly Designtrend 2000 Corp.', NULL, 10, 7, 120, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:27'),
(2297, 104, 'Sanyo Denki Philippines Incorporated', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:27'),
(2298, 104, 'Seaoil/danieldanica Gas Station', NULL, 10, 7, 120, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:27'),
(2299, 104, 'Subic Bay International Terminal Corporation', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:27'),
(2300, 104, 'Subic Bay Marine Exploratorium Inc.', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:27'),
(2301, 104, 'Subic Gas Phils. & Commercial Center Corp.', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:27'),
(2302, 104, 'Subic Metro Lanka International Corporation', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:27'),
(2303, 104, 'Subiccon Corp. Asphalt Batching Plant', NULL, 10, 7, 120, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:27'),
(2304, 104, 'Tailin Abrasives Corporation (plant 2)', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:27'),
(2305, 104, 'Tong Lung Phils. Metal Industries Co. Inc. Plant 1', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:27'),
(2306, 104, 'Total Gasoline Station (tipo 2)', NULL, 10, 7, 131, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:27'),
(2307, 104, 'Treasure Island Subic Shell Station', NULL, 10, 7, 130, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:27'),
(2308, 104, 'Unirock Corporation', NULL, 10, 7, 120, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:28'),
(2309, 104, 'Vpy Poultry Farm', NULL, 10, 7, 128, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:28'),
(2310, 104, 'Waltermart Ventures, Inc.', NULL, 10, 7, 130, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:28'),
(2311, 104, 'West Coast Automotive Corp. - Ford Subic', NULL, 10, 7, 133, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:28'),
(2312, 104, 'Wild Orchid Beach Resort', NULL, 10, 7, 123, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:28'),
(2313, 104, 'Wistron Infocomm (philippines) Corporation', NULL, 10, 7, 130, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:28'),
(2314, 77, 'Alab Recycling Energy Development, Inc.', NULL, 7, 3, 21, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:28'),
(2315, 77, 'Amigo Agro Industrial Dev\'t Corp', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:28'),
(2316, 77, 'Arienze Gas', NULL, 7, 3, 27, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:28'),
(2317, 77, 'Arrc Rice Dealer (main)', NULL, 7, 3, 24, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:28'),
(2318, 77, 'Asd Farm 1', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:28'),
(2319, 77, 'Balagtas Town Center', NULL, 7, 3, 22, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:28'),
(2320, 77, 'Best Reap Agri Farm Corp.', NULL, 7, 3, 25, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:28'),
(2321, 77, 'Bless Ricemill', NULL, 7, 3, 24, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:28'),
(2322, 77, 'Colortex Processing Inc.', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:28'),
(2323, 77, 'Delo Gas Refilling Station', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:28'),
(2324, 77, 'Disinfectant All-purpose Cleaner Manufacturing Facility Project', NULL, 7, 3, 29, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:28'),
(2325, 77, 'E&m Piggery Farm/ron Mendoza Hogs Farm', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:28'),
(2326, 77, 'Edmel Enterprises Backyard Farm', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:28'),
(2327, 77, 'Elco Wood Processing Corp.', NULL, 7, 3, 22, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:28'),
(2328, 77, 'Epc 555 Gas Station - Petron', NULL, 7, 3, 30, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:28'),
(2329, 77, 'Farmlandia Agro Ventures Inc.', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:28'),
(2330, 77, 'Feedmix Specialist, Inc. - Ii', NULL, 7, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:28');
INSERT INTO `establishment` (`establishment_id`, `assigned_inspector_id`, `name`, `proponent`, `department_id`, `province`, `municipality`, `district`, `barangay`, `psic_code`, `product_name`, `longitude`, `latitude`, `nature_business`, `year_stablished`, `operating_hours_hour`, `operating_days_week`, `operating_days_year`, `name_contact_person`, `position_contact_person`, `name_managing_head`, `name_pco`, `pco_accreditation_no`, `no_personnel`, `pco_effectivity_date`, `phone_no`, `email_address`, `status`, `date_updated`, `date_created`) VALUES
(2331, 77, 'Fillmills Manufacturing Enterprises, Inc.', NULL, 7, 3, 24, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:28'),
(2332, 77, 'First Republic Farm Corp.', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:28'),
(2333, 77, 'Food Manufactuing', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:28'),
(2334, 77, 'G.g.c Farm', NULL, 7, 3, 22, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:28'),
(2335, 77, 'Genetron International Marketing', NULL, 7, 3, 21, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:28'),
(2336, 77, 'Globe Telecom Inc.- Parada, Sta Maria, Bulacan', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:28'),
(2337, 77, 'Globe Telecom Inc.-san Vicente, Sta Maria, Bulacan', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:28'),
(2338, 77, 'Glocal Agraq Ventures Inc - Balanok 3', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:28'),
(2339, 77, 'Glocal Agraq Ventures, Inc- Balanok Farm I', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:28'),
(2340, 77, 'Grace Farm Co. Inc.', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:28'),
(2341, 77, 'Granville Estate', NULL, 7, 3, 24, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:29'),
(2342, 77, 'Gy Farms Development Corporation (phase 1 & Ii)', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:29'),
(2343, 77, 'Headrice Exchange International Corp.', NULL, 7, 3, 22, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:29'),
(2344, 77, 'Hill Cross Memorial Park', NULL, 7, 3, 22, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:29'),
(2345, 77, 'Integrated Food Manufacturing', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:29'),
(2346, 77, 'Intercity Energy Resources Corp', NULL, 7, 3, 22, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:29'),
(2347, 77, 'Jasoncu Food Wrapper Products', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:29'),
(2348, 77, 'Jennies Pork Chicharon', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:29'),
(2349, 77, 'Jeverps Manufacturing Corporation', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:29'),
(2350, 77, 'Joliza Farms', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:29'),
(2351, 77, 'Joneto Food Products', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:29'),
(2352, 77, 'Jsp Ricemill (main)', NULL, 7, 3, 24, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:29'),
(2353, 77, 'Juanita De Mesa Piggery Farm/paupau Piggery', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:29'),
(2354, 77, 'King William Farm', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:29'),
(2355, 77, 'Lenstar Plastic Pelletizing Services', NULL, 7, 3, 24, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:29'),
(2356, 77, 'May Harvest Corp.', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:29'),
(2357, 77, 'Mayer Knitting Corp.', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:29'),
(2358, 77, 'Mc Hills Chemical Corp', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:29'),
(2359, 77, 'Mersan Agri Development, Inc.', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:29'),
(2360, 77, 'Metro Oil - Bocaue', NULL, 7, 3, 24, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:29'),
(2361, 77, 'Morishita Seggs Pharmaceuticals Inc.', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:29'),
(2362, 77, 'Mpm Farm', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:29'),
(2363, 77, 'Multivite Feeds', NULL, 7, 3, 24, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:29'),
(2364, 77, 'Omega Supreme Livestock', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:29'),
(2365, 77, 'Osmir Farm', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:29'),
(2366, 77, 'Philippine Batteries Inc.', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:29'),
(2367, 77, 'Proposed Textile Dyeing Plant', NULL, 7, 3, 22, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:29'),
(2368, 77, 'Ptt Philippines Corporation (bagbaguin)', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:30'),
(2369, 77, 'Q.c. Styropackaging Corp.', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:30'),
(2370, 77, 'Quaensa Foods Inc.', NULL, 7, 3, 22, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:30'),
(2371, 77, 'Qualipeak Livestock Corp', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:30'),
(2372, 77, 'R & E Ricemill Ii', NULL, 7, 3, 22, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:30'),
(2373, 77, 'Ramirriam Ricemill Branch', NULL, 7, 3, 22, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:30'),
(2374, 77, 'Reysan Farm I', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:30'),
(2375, 77, 'Rml Ricemill', NULL, 7, 3, 22, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:30'),
(2376, 77, 'Rmr Ricemill - Branch', NULL, 7, 3, 24, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:30'),
(2377, 77, 'Rmr Ricemill Main', NULL, 7, 3, 24, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:30'),
(2378, 77, 'Roy Mendoza Backyard Piggery Farm', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:30'),
(2379, 77, 'Rural Industrial Corp.', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:30'),
(2380, 77, 'Silver Spring Farms Co. Inc.', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:30'),
(2381, 77, 'Smart Communications, Inc. - San Vicente, Sta. Maria', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:30'),
(2382, 77, 'Smart Communications, Inc.- Caypombo, Sta Maria, Bulacan', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:30'),
(2383, 77, 'Smart Communications, Inc.-poblacion, Sta Maria, Bulacan', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:30'),
(2384, 77, 'Smfc Plastic Manufacturing Inc.', NULL, 7, 3, 24, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:30'),
(2385, 77, 'Starwheels Caltex Service Station', NULL, 7, 3, 22, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:30'),
(2386, 77, 'Triple Ck Piggery Farm', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:30'),
(2387, 77, 'Unahco Inc.', NULL, 7, 3, 24, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:30'),
(2388, 77, 'Villa Josefina Resort', NULL, 7, 3, 22, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:30'),
(2389, 77, 'Villa Zaragoza Phase Ii', NULL, 7, 3, 24, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:30'),
(2390, 77, 'Well Breed Farms, Inc.', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:31'),
(2391, 77, 'Xiduoduo Trading Co', NULL, 7, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:31'),
(2392, 76, '2019 Dongyang Leasing Corporation', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:31'),
(2393, 76, '9ace Global Technologies Inc.', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:31'),
(2394, 76, 'Camachin Iron Ore Processing Plant', NULL, 1, 3, 28, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:31'),
(2395, 76, 'Citywalk Realty & Development Corporation', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:31'),
(2396, 76, 'Classic Baker Corporation', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:31'),
(2397, 76, 'Cm - Tarlac Macarthur Inc. (citymall Tarlac)', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:31'),
(2398, 76, 'Corteva Agriscience Philippines, Inc. (formerly Pioneer Hi-bred Philippines, Inc.)', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:31'),
(2399, 76, 'Ever Memorial Gardec Co., Inc.', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:31'),
(2400, 76, 'Everest Plastic Containers Industry Inc.', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:31'),
(2401, 76, 'Extraordinaire Gas Corporation', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:31'),
(2402, 76, 'F & A Silvergold Smelting', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:31'),
(2403, 76, 'Geosolid Aggregates Inc.', NULL, 1, 3, 28, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:31'),
(2404, 76, 'Globe Telecom, Inc. - Anao Tarlac', NULL, 1, 6, 99, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:31'),
(2405, 76, 'Hawk Poultry Farm', NULL, 1, 6, 99, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:31'),
(2406, 76, 'Jollibee Petron Clark', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:31'),
(2407, 76, 'Jollibee Sto. Domingo - Angeles City', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:31'),
(2408, 76, 'Jta Electronics Phils. Corporation', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:31'),
(2409, 76, 'Juan D. Nepomuceno & Sons, Inc. - Entec1', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:31'),
(2410, 76, 'Kennon Fram Inc.', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:31'),
(2411, 76, 'Meralco Marilao Business Center', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:31'),
(2412, 76, 'Metro Dry Clean Ventures, Inc.', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:31'),
(2413, 76, 'Millennium Jet Farm', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:31'),
(2414, 76, 'Mjb Meat Processing', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:31'),
(2415, 76, 'Polygus Enterprises (ricemilling)', NULL, 1, 6, 99, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:31'),
(2416, 76, 'Poutrymax Omnis Inc. (glocal Agraq Ventures Inc.) - Balanok 2', NULL, 1, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:31'),
(2417, 76, 'Red Poultry Farm', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:32'),
(2418, 76, 'Red Ribbon Bakeshop Inc.', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:32'),
(2419, 76, 'Rncl Prime Holdings Corp.', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:32'),
(2420, 76, 'Robinsons Luisita', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:32'),
(2421, 76, 'Sm Prime Holdings Inc.- Sm City San Jose Del Monte', NULL, 1, 3, 41, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:32'),
(2422, 76, 'Smart Communications, Inc. Sta Lucia Sasmuan', NULL, 1, 5, 94, NULL, 'Sta. Lucia', 82, NULL, 120.622383, 14.93652436, 116, 2018, 24, 7, 365, NULL, NULL, 'Emmanuel Argajosa', 'Adrian Briones', 'R-37000-2021J-03PA-009', 0, '2024-10-14', 9199801457, 'ambriones@smart.com.ph', '1', '2022-08-25 07:14:00', '2022-07-02 19:05:32'),
(2423, 76, 'Supima Holdings Inc. - Supima Square Commercial Complex', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:32'),
(2424, 76, 'Taisei-dmci Joint Venture Segment Casting Yard', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:32'),
(2425, 76, 'Teleios Agri-business Inc.', NULL, 1, 3, 40, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:32'),
(2426, 76, 'The North Riverside Resort And Leisure Park Co.', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:32'),
(2427, 76, 'Tian Long Corporation', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:32'),
(2428, 76, 'Tl Plaza', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:32'),
(2429, 76, 'Tokyo Reparts Corporation', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:32'),
(2430, 76, 'Toyota Angeles City Pampanga, Inc.', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:32'),
(2431, 76, 'Transpacific Broadband Group Int\'l Inc.', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:32'),
(2432, 76, 'Triple A Swine Genetics, Inc.', NULL, 1, 3, 40, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:32'),
(2433, 76, 'Universal Robina Corporation Robina Farm 18', NULL, 1, 3, 26, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:32'),
(2434, 76, 'Van Harsen Farms Corp.', NULL, 1, 3, 26, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:32'),
(2435, 76, 'Vertex Gasoline Station', NULL, 1, 3, 40, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:32'),
(2436, 76, 'Vita Agro Farm, Inc.', NULL, 1, 3, 40, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:32'),
(2437, 76, 'W.a.a.c. Piggery Farm', NULL, 1, 3, 40, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:32'),
(2438, 76, 'Wc Lopez Enterprises', NULL, 1, 3, 21, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:32'),
(2439, 147, 'Aldea Grove Estates', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:32'),
(2440, 147, 'Amazingly Clean, Inc.', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:32'),
(2441, 147, 'Amqk Petron Servicenter', NULL, 1, 6, 107, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:32'),
(2442, 147, 'Bounty Farms Inc.-venus Rtl Farm', NULL, 1, 3, 42, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:32'),
(2443, 147, 'Bradley\'s Poultry Farm', NULL, 1, 3, 42, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:32'),
(2444, 147, 'Cabrera Star Farm 2', NULL, 1, 3, 42, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:32'),
(2445, 147, 'Car Depot Commercial Phils. (cdcp) Corp. Moncada', NULL, 1, 6, 107, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:32'),
(2446, 147, 'Earl Meat Products', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:32'),
(2447, 147, 'El Cabalen Transients Inn', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:33'),
(2448, 147, 'Filipinas Aluminum Products', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:33'),
(2449, 147, 'Flexible B Petron Service Station', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:33'),
(2450, 147, 'Kingsley\'s Clark Hotel', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:33'),
(2451, 147, 'Kintetsu World Express Clark Inc.', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:33'),
(2452, 147, 'Mountain Silica Quarry', NULL, 1, 3, 28, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:33'),
(2453, 147, 'Nature\'s Claw Association, Inc.', NULL, 1, 3, 28, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:33'),
(2454, 147, 'Nutriasia Inc.', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:33'),
(2455, 147, 'Orange Fuel Gasoline Station - Marilao', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:33'),
(2456, 147, 'San Vicente Heights Subdivision', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:33'),
(2457, 147, 'Sea Oil Phils Inc. - Paraiso Station', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:33'),
(2458, 147, 'Vifel Ice Plant And Cold Storage, Inc.', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:33'),
(2459, 147, 'Vishun Corporation', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:33'),
(2460, 147, 'W Clark International Incorporated', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:33'),
(2461, 147, 'Westgo Chief Philippines Corporation', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:33'),
(2462, 79, '4b Construction', NULL, 1, 5, 78, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:33'),
(2463, 79, 'A & L Fishpond And Hatchery, Inc.', NULL, 1, 5, 78, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:33'),
(2464, 79, 'Acumaster Mfg. Corp.', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:33'),
(2465, 79, 'Asp Orange County Farm', NULL, 1, 6, 109, NULL, 'Barangay Singat, Pura, Tarlac', 1, NULL, 120.6299535, 15.61751793, 44, 2014, 0, 0, 0, NULL, NULL, 'Aileen Pascual', 'None', 'None', 0, '0000-00-00', 0, 'No data available', '1', '2022-08-25 07:03:03', '2022-07-02 19:05:33'),
(2466, 79, 'Atriaprime Development Corporation', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:33'),
(2467, 79, 'Avida Land Corp', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:33'),
(2468, 79, 'B & H Fuel Bar', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:33'),
(2469, 79, 'Baker Percent Bakery Corp.', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:33'),
(2470, 79, 'Bartle Beyl Inc. (kfc Marisol)', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:33'),
(2471, 79, 'Cabsan Poultry Farm', NULL, 1, 5, 78, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:33'),
(2472, 79, 'Comland Development Corporation (legacy Residences)', NULL, 1, 5, 78, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:33'),
(2473, 79, 'Dss Phoenix Gasoline Station', NULL, 1, 3, 35, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:33'),
(2474, 79, 'Farm Masters Realty, Inc.', NULL, 1, 3, 42, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:33'),
(2475, 79, 'Ferkids Poultry', NULL, 1, 3, 42, NULL, 'Partida', 1, NULL, 121.0065645, 15.1904459, 1, 2014, 10, 7, 365, NULL, NULL, 'Olivia V. Fernandez', 'Marvin Horca', 'None', 0, '0000-00-00', 9101654864, 'olivia_fernandez@yahoo.com', '1', '2022-08-04 00:23:38', '2022-07-02 19:05:33'),
(2476, 79, 'Fiesta Communities Inc. - Tarlac Extension', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:34'),
(2477, 79, 'G.l Corporation', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:34'),
(2478, 79, 'Gaddi Oil Station', NULL, 1, 3, 42, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:34'),
(2479, 79, 'Gaya Lim Farm Inc.', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:34'),
(2480, 79, 'Gbc Plastic Manufacturing', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:34'),
(2481, 79, 'Gec Em Enterprises', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:34'),
(2482, 79, 'Genesis Integrated Projects, Inc.', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:34'),
(2483, 79, 'Gerald Leather Industry', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:34'),
(2484, 79, 'Globe Tarlac Msc', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:34'),
(2485, 79, 'Globe Telecom, Inc. (sanmigwst)', NULL, 1, 3, 42, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:34'),
(2486, 79, 'Globe Telecom, Inc. (snmigueln)', NULL, 1, 3, 42, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:34'),
(2487, 79, 'Land Bank Of The Philippines - Angeles City Branch', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:34'),
(2488, 79, 'Le Man Stellar Motor Corp.', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:34'),
(2489, 79, 'Lgc Automotive Sales Service Inc.', NULL, 1, 5, 77, NULL, 'Malabanias', 1, NULL, 120.5652838, 15.16804292, 1, 2017, 8, 6, 0, NULL, NULL, 'Ashley B. Cordova', 'Engr. Vergel Sarmiento', 'None', 0, '0000-00-00', 9088198080, 'vpsarmiento@lausgroup.com', '1', '2022-08-03 10:00:17', '2022-07-02 19:05:34'),
(2490, 79, 'Lmg Gasoline Station', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:34'),
(2491, 79, 'Lpmc-la Pieta Memorial Chapels, Inc', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:34'),
(2492, 79, 'Pfd Steel Mfg.', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:34'),
(2493, 79, 'Phil Koktai Metal Inc.', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:34'),
(2494, 79, 'Philippine Chuangxin Industrial Co., Inc.', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:34'),
(2495, 79, 'Philippine Recyclers, Inc. (pri)/ Lead Smelter, Inc.', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:34'),
(2496, 79, 'Puregold Obando', NULL, 1, 3, 35, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:34'),
(2497, 79, 'Rdl Fuel Point Inc.', NULL, 1, 6, 107, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:34'),
(2498, 79, 'Sebastin Farm', NULL, 1, 6, 107, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:34'),
(2499, 79, 'Smart Communications, Inc-doÃƒâ€˜a Remedios Trinidad Cell Site', NULL, 1, 3, 28, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:34'),
(2500, 79, 'Smart Communications, Inc-obando 2 - Palasan Cell Site', NULL, 1, 3, 35, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:34'),
(2501, 79, 'Smart Communications, Inc-paco Obando Cell Site', NULL, 1, 3, 35, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:34'),
(2502, 79, 'Star Premium Gas Station Corporation, Moncada', NULL, 1, 6, 107, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:34'),
(2503, 79, 'Star Premium Gas Station Corporation, Tarlac City', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:34'),
(2504, 79, 'Subic Bay Distribution Inc.', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:34'),
(2505, 79, 'Sun City Inn', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:34'),
(2506, 79, 'Sutherland Global Services Philippines, Inc', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:34'),
(2507, 79, 'Tophill Enterprises', NULL, 1, 3, 28, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:35'),
(2508, 79, 'Verion Global Mining, Incorporated', NULL, 1, 3, 28, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:35'),
(2509, 117, '3 E\'s Gasoline Station', NULL, 11, 6, 116, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:35'),
(2510, 117, 'Abbey Roadside Inn Hotel', NULL, 11, 6, 103, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:35'),
(2511, 117, 'Agoda Heights (the New Apec Development Corporation)', NULL, 11, 6, 102, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:35'),
(2512, 117, 'Agoda Heights Phase Ii', NULL, 11, 6, 102, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:35'),
(2513, 117, 'Amaia Scapes Capas', NULL, 11, 6, 102, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:35'),
(2514, 117, 'Ampchem Industry', NULL, 11, 6, 105, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:35'),
(2515, 117, 'Andre888 Poultry Farm (andre Go)', NULL, 11, 6, 103, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:35'),
(2516, 117, 'Ar-vi Agro Industrial Corporation', NULL, 11, 6, 102, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:35'),
(2517, 117, 'Auction Market Slaughterhouse & Food Terminal', NULL, 11, 6, 102, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:35'),
(2518, 117, 'Baculong Farm', NULL, 11, 6, 116, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:35'),
(2519, 117, 'Bagong Lingap Village (caused Foundation Inc.)', NULL, 11, 6, 103, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:35'),
(2520, 117, 'Bamban Commercial Complex', NULL, 11, 6, 100, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:35'),
(2521, 117, 'Bamban Tire & Rubber Recycling', NULL, 11, 6, 102, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:35'),
(2522, 117, 'Bamboo Grill Restaurant', NULL, 11, 6, 103, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:35'),
(2523, 117, 'Baron Panlilio Agro Industrial Co. Ltd. Site 2Ã‚ Ã‚ ', NULL, 11, 6, 105, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:35'),
(2524, 117, 'Bases Conversion Devt. Authority & Phil. Army Afp', NULL, 11, 6, 102, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:35'),
(2525, 117, 'Batching Plant With Motorpool And Facilities ProjectÃ‚ Ã‚ ', NULL, 11, 6, 102, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:35'),
(2526, 117, 'Bcap Agriproduct Supply', NULL, 11, 6, 105, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:35'),
(2527, 117, 'Bounty Fresh Food Inc.', NULL, 11, 6, 116, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:35'),
(2528, 117, 'Brentwood Residences', NULL, 11, 6, 102, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:35'),
(2529, 117, 'Brookdale Farms Corp. Ii', NULL, 11, 6, 102, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:35'),
(2530, 117, 'Camella CapasÃ‚ Ã‚ ', NULL, 11, 6, 102, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:35'),
(2531, 117, 'Canopy Expansion (petron Bulilit Mfs Type-6 Filling Station)', NULL, 11, 6, 103, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:35'),
(2532, 117, 'Capas Agri Top Farm Inc.', NULL, 11, 6, 102, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:35'),
(2533, 117, 'Celevy Farm', NULL, 11, 6, 100, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:35'),
(2534, 117, 'Chowking Waltermart Concepcion', NULL, 11, 6, 103, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:35'),
(2535, 117, 'Clark Development Corporation (next Frostier Road Project)', NULL, 11, 6, 102, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:35'),
(2536, 117, 'Clean Leaf International Corporation', NULL, 11, 5, 98, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:36'),
(2537, 117, 'Comillas Cell Site (smart Communications, Inc.)', NULL, 11, 6, 105, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:36'),
(2538, 117, 'Commercial Sand And Gravel Quarry By Prime Rock Phil., Inc.Ã‚ Ã‚ ', NULL, 11, 6, 102, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:36'),
(2539, 117, 'Crisanto De Vota Commercial Sand And GravelÃ‚ Ã‚ ', NULL, 11, 6, 103, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:36'),
(2540, 117, 'Danley Hog Farm', NULL, 11, 6, 103, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:36'),
(2541, 117, 'Diomedes S. Dizon Farm', NULL, 11, 6, 100, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:36'),
(2542, 117, 'D\'luxe Bags Philippines', NULL, 11, 6, 103, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:36'),
(2543, 117, 'Erwin S. Musni (e.s. Musni Gravel And Sand Trading)', NULL, 11, 6, 103, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:36'),
(2544, 117, 'Existing Water Supply System (balibago Waterworks System Inc.)', NULL, 11, 6, 102, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:36'),
(2545, 117, 'F.v. Lapada Semi-cono', NULL, 11, 6, 116, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:36'),
(2546, 117, 'Fil-am Foods Inc. Farm 3', NULL, 11, 6, 102, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:36'),
(2547, 117, 'G3 Ricemill Corporation', NULL, 11, 6, 116, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:36'),
(2548, 117, 'Gacula Mini Cono', NULL, 11, 6, 116, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:36'),
(2549, 117, 'Gasco Fuel Station', NULL, 11, 6, 105, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:36'),
(2550, 117, 'Globe Telecom, Incorporated (capas)', NULL, 11, 6, 102, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:36'),
(2551, 117, 'Infinity Flame Mktg. Resources Inc.', NULL, 11, 6, 103, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:36'),
(2552, 117, 'Jollibee Foods, Incorporated', NULL, 11, 6, 102, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:36'),
(2553, 117, 'Jolls Enterprises', NULL, 11, 6, 103, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:36'),
(2554, 117, 'K.r.n. Poultry', NULL, 11, 6, 42, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:36'),
(2555, 117, 'Kkk Turbo Gasoline Station - Capas', NULL, 11, 6, 102, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:36'),
(2556, 117, 'Manago Farm', NULL, 11, 6, 116, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:36'),
(2557, 117, 'Mary & Jane Farm Ii', NULL, 11, 6, 102, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:36'),
(2558, 117, 'Masaya Swine Farm Corporation', NULL, 11, 6, 100, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:36'),
(2559, 117, 'Mighty Swine Corporation', NULL, 11, 6, 103, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:36'),
(2560, 117, 'Monterazza Farm', NULL, 11, 6, 103, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:36'),
(2561, 117, 'National Transmission Corp.', NULL, 11, 5, 83, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:36'),
(2562, 117, 'Ojm Farms', NULL, 11, 6, 103, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:36'),
(2563, 117, 'Pilmico Animal Nutrition Corporation - Capas', NULL, 11, 6, 102, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:36'),
(2564, 117, 'Pilmico Animal Nutrition Corporation Farm 5', NULL, 11, 6, 103, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:37');
INSERT INTO `establishment` (`establishment_id`, `assigned_inspector_id`, `name`, `proponent`, `department_id`, `province`, `municipality`, `district`, `barangay`, `psic_code`, `product_name`, `longitude`, `latitude`, `nature_business`, `year_stablished`, `operating_hours_hour`, `operating_days_week`, `operating_days_year`, `name_contact_person`, `position_contact_person`, `name_managing_head`, `name_pco`, `pco_accreditation_no`, `no_personnel`, `pco_effectivity_date`, `phone_no`, `email_address`, `status`, `date_updated`, `date_created`) VALUES
(2565, 117, 'Pragmatic Devt. & Const. Corp.', NULL, 11, 6, 103, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:37'),
(2566, 117, 'Primewater Infrastructure Corporation', NULL, 11, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:37'),
(2567, 117, 'R.c Balajadia Quarry-commercial Sand And Gravel Quarry', NULL, 11, 6, 103, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:37'),
(2568, 117, 'Red 8 Agro Corporation', NULL, 11, 6, 103, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:37'),
(2569, 117, 'Rolando\'s Rice Mill', NULL, 11, 6, 116, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:37'),
(2570, 117, 'Rrjg Gasoline Station', NULL, 11, 6, 102, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:37'),
(2571, 117, 'Sun Yorkos Industries Philippines, Incorporated', NULL, 11, 6, 116, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:37'),
(2572, 117, 'Sunfruitions Foods Corporation', NULL, 11, 6, 103, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:37'),
(2573, 117, 'Tarlac Chickboy Breeders, Incorporated', NULL, 11, 6, 116, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:37'),
(2574, 117, 'Terasu Energy, Incorporated', NULL, 11, 6, 103, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:37'),
(2575, 117, 'Umipig Gas Station', NULL, 11, 6, 105, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:37'),
(2576, 117, 'Uno Fuel Gasoline Station', NULL, 11, 6, 105, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:37'),
(2577, 117, 'Urban Remicon Build Corp.', NULL, 11, 6, 102, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:37'),
(2578, 148, 'Car Depot Commercial Phils. (cdcp) Corp., Matatalaib', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:37'),
(2579, 148, 'Carworld-tarlac', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:37'),
(2580, 148, 'Cherubin Rubber Corporation', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:37'),
(2581, 148, 'Chowking Ema Town Center', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:37'),
(2582, 148, 'Farmman Enterprises Inc.', NULL, 1, 3, 21, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:37'),
(2583, 148, 'First Fil-bio Import/export Corporation', NULL, 1, 3, 38, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:37'),
(2584, 148, 'Jollibee Angeles City', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:37'),
(2585, 148, 'Jollibee Auf Angeles City', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:37'),
(2586, 148, 'Marklene Fabricate Corporation', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:37'),
(2587, 148, 'Marnets Pharma Corporation', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:37'),
(2588, 148, 'Powergas Energy Ventures Inc.', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:37'),
(2589, 148, 'Prime Bounty Ranch Inc', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:37'),
(2590, 148, 'Sagisag Agri Farms Inc.', NULL, 1, 3, 40, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:37'),
(2591, 148, 'San Miguel Foods, Inc. Ã¢â‚¬â€œ Bmeg San Ildefonso Plant', NULL, 1, 3, 40, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:37'),
(2592, 148, 'Sander Farm Corp.', NULL, 1, 3, 40, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:38'),
(2593, 148, 'Smart Communications, Inc. (bonga Menor Cell Site)', NULL, 1, 3, 26, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:38'),
(2594, 148, 'Smart Communications, Inc-malawak Cell Site', NULL, 1, 3, 26, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:38'),
(2595, 148, 'Smart Communications, Inc-perez Meycauayan Cell Site', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:38'),
(2596, 148, 'Smart Communications, Inc-sto Nino Meycauayan Cell Site', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:38'),
(2597, 148, 'Smart Communitions, Inc. (bebe Anac, Masantol)', NULL, 1, 5, 88, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:38'),
(2598, 148, 'Super. S Fastfoods/mc Donald\'s (balibago)', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:38'),
(2599, 148, 'Sutherland Global Development Company Philippines, Inc.', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:38'),
(2600, 148, 'Twa, Inc. -flying V', NULL, 1, 5, 86, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:38'),
(2601, 87, 'Accurate Medical Diagnostic Center (accumed)', NULL, 2, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:38'),
(2602, 87, 'Accurate Medical Diagnostic Center (accumed) Magalang Branch', NULL, 2, 5, 87, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:38'),
(2603, 87, 'Aliaga General Hospital', NULL, 2, 4, 45, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:38'),
(2604, 87, 'Angeles Medical Center Inc. - Medical Arts Bldg (mab)', NULL, 2, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:38'),
(2605, 87, 'Angeles Medical Center Inc. -annex (main)', NULL, 2, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:38'),
(2606, 87, 'Balitucan District Hospital', NULL, 2, 5, 87, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:38'),
(2607, 87, 'Bataan Peninsula Medical Center', NULL, 2, 2, 12, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:38'),
(2608, 87, 'Batol Canlas Diagnostic Center-mariveles Branch', NULL, 2, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:38'),
(2609, 87, 'Cabiao Gen. Hospital', NULL, 2, 4, 48, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:38'),
(2610, 87, 'Calumpit District Hospital', NULL, 2, 3, 27, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:38'),
(2611, 87, 'Concepcion District Hospital', NULL, 2, 6, 103, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:38'),
(2612, 87, 'Diosdado P. Macapagal Memorial Hospital', NULL, 2, 5, 83, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:38'),
(2613, 87, 'Divine Word Hospital', NULL, 2, 3, 30, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:38'),
(2614, 87, 'Dr. Amando L. Garcia Med Center', NULL, 2, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:38'),
(2615, 87, 'Dr. Peralta Hospital Co.', NULL, 2, 3, 38, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:38'),
(2616, 87, 'Escolastica Romero District Hospital', NULL, 2, 5, 84, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:38'),
(2617, 87, 'Firstlab Diagnostic Clinic', NULL, 2, 5, 95, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:38'),
(2618, 87, 'Gapan District Hospital', NULL, 2, 4, 52, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:38'),
(2619, 87, 'Gen. Tinio Medicare & Community Hospital', NULL, 2, 4, 54, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:39'),
(2620, 87, 'Guiguinto Polymedic Hospital, Inc.', NULL, 2, 3, 29, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:39'),
(2621, 87, 'Guimba Community Hospital', NULL, 2, 4, 55, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:39'),
(2622, 87, 'Guimba District Hospital', NULL, 2, 4, 55, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:39'),
(2623, 87, 'Health Truevalue Diagnostic Laboratory', NULL, 2, 3, 30, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:39'),
(2624, 87, 'Hi-precision Diagnostic Center-angeles (north Star Medical, Inc.)', NULL, 2, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:39'),
(2625, 87, 'Jose C. Payumo Jr. Memorial Hospital', NULL, 2, 2, 12, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:39'),
(2626, 87, 'Jp Diagnostic Laboratory', NULL, 2, 3, 41, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:39'),
(2627, 87, 'La Consolacion University General Hospital', NULL, 2, 3, 38, NULL, 'Gov. Padilla Rd., Poblacion, Plaridel, Bulacan', 90, NULL, 120.6556487, 15.0672626, 74, 2010, 24, 7, 365, NULL, NULL, 'LEONIDA DELGADO OSA  / 09183582325 / 0447954266', 'WILOWENA A. ANGELES', 'COA NO. R-86,87-2022G-03BU-0937', 0, '0000-00-00', 9253024612, 'wilowena_angeles@yahoo.com', '1', '2022-08-26 02:18:53', '2022-07-02 19:05:39'),
(2628, 87, 'Legacy Diagnostic Service Cooperative', NULL, 2, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:39'),
(2629, 87, 'Maheseco Multi-purpose Cooperative Hospital', NULL, 2, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:39'),
(2630, 87, 'Mariveles District Hospital', NULL, 2, 2, 15, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:39'),
(2631, 87, 'Mateo\'s Diagnostic Clinic & General Hospital', NULL, 2, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:39'),
(2632, 87, 'Melverey Maternity Hospital', NULL, 2, 3, 38, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:39'),
(2633, 87, 'Mendoza General Hospital', NULL, 2, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:39'),
(2634, 87, 'Merian Diagnostic Laboratory (apalit)', NULL, 2, 5, 78, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:39'),
(2635, 87, 'Mgc Jaen Diagnostic Center', NULL, 2, 4, 56, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:39'),
(2636, 87, 'Nueva Ecija Medics Hospital', NULL, 2, 4, 68, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:39'),
(2637, 87, 'Pampanga Medical Specialist Hospital', NULL, 2, 5, 83, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:39'),
(2638, 87, 'Pandi District Hospital', NULL, 2, 3, 36, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:39'),
(2639, 87, 'Phcl Diagnostic Clinic', NULL, 2, 5, 84, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:39'),
(2640, 87, 'Philippine Rehabilitation Institute Medical Center', NULL, 2, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:39'),
(2641, 87, 'R&r Holistic Laboratory And Diagnostic Center', NULL, 2, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:39'),
(2642, 87, 'Rafael Lazatin Memorial Medical Center (formerly Ospital Ning Angeles)', NULL, 2, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:39'),
(2643, 87, 'Rogaciano M. Mercado Memorial Hospital', NULL, 2, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:40'),
(2644, 87, 'Rosario Memorial Hospital Of Guagua Incorporated', NULL, 2, 5, 83, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:40'),
(2645, 87, 'Rs Clinic & Hospital', NULL, 2, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:40'),
(2646, 87, 'San Luis District Hospital', NULL, 2, 5, 8, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:40'),
(2647, 87, 'San Pascual Baylon Maternity & General Hospital', NULL, 2, 3, 37, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:40'),
(2648, 87, 'Sfuc Diagnostics, Inc.', NULL, 2, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:40'),
(2649, 87, 'St Mary\'s Medical Services Inc.', NULL, 2, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:40'),
(2650, 87, 'St. Catherine Of Alexandria Foundation & Med. Center Inc.', NULL, 2, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:40'),
(2651, 87, 'St. Joseph Hospital Of Remedios, Inc.', NULL, 2, 5, 84, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:40'),
(2652, 87, 'Sta. Cruz Hospital', NULL, 2, 3, 27, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:40'),
(2653, 120, 'Asr Light Industry Corporation', NULL, 11, 4, 70, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:40'),
(2654, 120, 'Camino A-1 Gasoline Station', NULL, 11, 4, 70, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:40'),
(2655, 120, 'Felix Cron. Poultry Farm', NULL, 11, 4, 73, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:40'),
(2656, 120, 'Fortune Globe, Incorporated', NULL, 11, 4, 73, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:40'),
(2657, 120, 'Garagepro FuelsÃ‚ Ã‚ ', NULL, 11, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:40'),
(2658, 120, 'Green Power Nueva Ecija Philippines, Incorporated', NULL, 11, 4, 70, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:40'),
(2659, 120, 'Luison Mart Trading Inc./ Cleantech Auto-fuel', NULL, 11, 4, 73, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:40'),
(2660, 120, 'Majaleca Village', NULL, 11, 4, 70, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:40'),
(2661, 120, 'N. Franco Poulry Farm', NULL, 11, 4, 73, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:40'),
(2662, 120, 'Phoenix Refilling StationÃ‚ Ã‚ ', NULL, 11, 4, 70, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:40'),
(2663, 120, 'Proposed Gasoline Refiling Station', NULL, 11, 4, 73, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:40'),
(2664, 120, 'Proposed Lpg Refilling Plant', NULL, 11, 4, 70, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:40'),
(2665, 120, 'R. Juatco Poultry Farm', NULL, 11, 4, 70, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:40'),
(2666, 120, 'Radd Piggery', NULL, 11, 4, 70, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:41'),
(2667, 120, 'Reynaldo Mangahas Poultry Farm', NULL, 11, 4, 73, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:41'),
(2668, 120, 'Rge Fuel Station', NULL, 11, 4, 73, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:41'),
(2669, 120, 'San Isidro - Arc Farm To Market Road', NULL, 11, 4, 70, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:41'),
(2670, 120, 'Sangil Steel Phils. Inc.', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:41'),
(2671, 120, 'Villa Cristy Gilda Nipa Hut Hotel And Resort', NULL, 11, 4, 70, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:41'),
(2672, 101, 'Camiling Petron Service Station', NULL, 9, 6, 101, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:41'),
(2673, 101, 'Christine Junkshop', NULL, 9, 6, 101, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:41'),
(2674, 101, 'Delfinados Mini Cono', NULL, 9, 6, 101, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:41'),
(2675, 101, 'Golden J. Piggery Farm', NULL, 9, 6, 101, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:41'),
(2676, 101, 'Norhan Llc Poultry Farm', NULL, 9, 6, 101, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:41'),
(2677, 149, 'Alconcepcion Enterprises', NULL, 1, 3, 26, NULL, 'Brgy. Malamig, Bustos, Bulacan', 77, NULL, 120.9267735, 14.94240912, 1, 2013, 24, 7, 365, 'Angela Concepcion Pile', 'PCO', 'Alfredo S. Concepcion', 'Angela Concepcion Pile', '18J-03BU-0968', 10, '0000-00-00', 9088120028, 'concepcion.angela.ae@gmail.com', '1', '2022-08-25 06:05:46', '2022-07-02 19:05:41'),
(2678, 149, 'Banff Poultry Farm Inc.', NULL, 1, 6, 114, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:41'),
(2679, 149, 'Bdo Bulacan - Bustos', NULL, 1, 3, 26, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:41'),
(2680, 149, 'Bsb Poultry Farm', NULL, 1, 6, 114, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:41'),
(2681, 149, 'C.m. Pancho Construction, Inc. /north Point Industrial Park 2 Phase 1 Project', NULL, 1, 3, 26, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:41'),
(2682, 149, 'Chowking Bustos Drivethru', NULL, 1, 3, 26, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:41'),
(2683, 149, 'Don Jose Farm Inc.', NULL, 1, 6, 114, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:41'),
(2684, 149, 'Eba Gasoline Service Station', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:41'),
(2685, 149, 'Elecmatec Angeles City Inc.', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:41'),
(2686, 149, 'Elena\'s Mini Rice Mill', NULL, 1, 6, 114, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:41'),
(2687, 149, 'Elyseah Condotel', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:41'),
(2688, 149, 'Energence Renewable Energy Corporation', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:41'),
(2689, 149, 'Feliz Premium Manufacturing Inc.', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:41'),
(2690, 149, 'Flying V Gasoline Station (marilao)', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:41'),
(2691, 149, 'Foodcrafters, Inc.', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:41'),
(2692, 149, 'Freeway Red Oil Service Station', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:42'),
(2693, 149, 'Galaxi Petroleum Fuel, Inc.', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:42'),
(2694, 149, 'Globe Telecom Inc. (san Agustin, San Rafael)', NULL, 1, 3, 43, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:42'),
(2695, 149, 'Globe Telecom Inc. (ulingao, San Rafael)', NULL, 1, 3, 43, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:42'),
(2696, 149, 'God\'s Favorite Duck Farm And Poultry Supply', NULL, 1, 5, 81, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:42'),
(2697, 149, 'Gold Oil Enterprises Filling Station', NULL, 1, 3, 43, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:42'),
(2698, 149, 'Golden Dragon Global Manufacturing Corporation', NULL, 1, 3, 43, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:42'),
(2699, 149, 'Guilmar Marble Devt. Corp.', NULL, 1, 3, 43, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:42'),
(2700, 149, 'Jnt Petron Service Station', NULL, 1, 5, 81, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:42'),
(2701, 149, 'Jouechmin Enterprise', NULL, 1, 5, 81, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:42'),
(2702, 149, 'Jvf Trading & Refinery', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:42'),
(2703, 149, 'Kobeco Industries Co., Inc.', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:42'),
(2704, 149, 'Ksk Food Products', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:42'),
(2705, 149, 'Kyosei Packaging Solutions Incorporated', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:42'),
(2706, 149, 'Leong Hup (philippines), Inc.', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:42'),
(2707, 149, 'Lim-ha Ricemill', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:42'),
(2708, 149, 'Lola Corazon Leisure Farm Corp.', NULL, 1, 5, 81, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:42'),
(2709, 149, 'Magic Star Mall', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:42'),
(2710, 149, 'Mariposa Ricemill Inc. 2', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:42'),
(2711, 149, 'Philexcel Business Park Inc', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:42'),
(2712, 149, 'Phirst Park Homes, Inc', NULL, 1, 3, 36, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:42'),
(2713, 149, 'Phoenix Gasoline Station (sto Domingo Ac)', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:42'),
(2714, 149, 'Pilipinas Shell Petroleum Corporation', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:42'),
(2715, 149, 'Pishon Clark Phils., Inc.', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:42'),
(2716, 149, 'Rising Sun Lpg Refilling Plant Inc.', NULL, 1, 3, 36, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:42'),
(2717, 149, 'Rivera Farms', NULL, 1, 3, 36, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:42'),
(2718, 149, 'Robina Farm 19', NULL, 1, 3, 36, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:42'),
(2719, 149, 'Sts Ventures, Inc., Lawang Bato', NULL, 1, 3, 36, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:43'),
(2720, 149, 'Tabing Ilog Market Corp. (fortune Market)', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:43'),
(2721, 149, 'Tagumpay Wire Products Inc', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:43'),
(2722, 149, 'Total (philippines) Corporation', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:43'),
(2723, 149, 'Toyota Marilao, Bulacan, Inc', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:43'),
(2724, 132, 'A.c La Grande Residence Inc.', NULL, 1, 5, 77, NULL, 'Sarmiento St. Corner Mayon St. Mabalacat, Angeles City', 84, NULL, 120.5743168, 15.16249706, 73, 2018, 24, 7, 0, NULL, NULL, 'Rowena Sunga', 'Rowena Sunga', 'None', 0, '0000-00-00', 9498732957, 'info@lagranderesidence.com', '1', '2022-08-25 06:46:43', '2022-07-02 19:05:43'),
(2725, 132, 'Aderans Philippines, Inc.', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:43'),
(2726, 132, 'Alco Petroleum And M Arketing Corporation', NULL, 1, 6, 107, NULL, 'Poblacion 1', 77, NULL, 120.5742423, 15.73827059, 6, 2019, 24, 7, 365, NULL, NULL, 'aldrich hui', 'None', 'None', 4, '2019-10-01', 9688827488, 'armoj777@yahoo.com', '1', '2022-09-16 02:58:59', '2022-07-02 19:05:43'),
(2727, 132, 'Anaiah Splendid Farm Corp .', NULL, 1, 3, 42, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:43'),
(2728, 132, 'Deli Noodle Food Products, Inc.', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:43'),
(2729, 132, 'Eaca Agro Ventures Inc.', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:43'),
(2730, 132, 'F.g Gold And Silver Smelting', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:43'),
(2731, 132, 'Fibertextile Manufacturing Corporation', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:43'),
(2732, 132, 'Globe Telecom, Inc. (doÃƒâ€˜a Remedios Trinidad)', NULL, 1, 3, 28, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:43'),
(2733, 132, 'Holcim Mining And Development Corporation', NULL, 1, 3, 28, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:43'),
(2734, 132, 'Killara Corporation', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:43'),
(2735, 132, 'Kim\'s Toll Packaging Services', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:43'),
(2736, 132, 'Moldex Product Inc.', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:43'),
(2737, 132, 'Multirich Foods Corporation', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:43'),
(2738, 132, 'Ryc Poultry', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:43'),
(2739, 132, 'San Miguel Foods, Inc. - Bmeg Tarlac Plant', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:43'),
(2740, 132, 'Tosen Foods Inc.', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:43'),
(2741, 132, 'True North Golf And Country Club', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:43'),
(2742, 132, 'Uet International Corporation', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:43'),
(2743, 132, 'Uni-dravo Commercial Corp.', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:43'),
(2744, 132, 'Verfortis Development Corporation Poultry And Hatchery C/o Canary Square International Corp.', NULL, 1, 6, 99, NULL, 'san francisco', 1, NULL, 120.6036702, 15.71709572, 100, 2016, 8, 6, 0, NULL, NULL, 'willy santos', 'jerry james manangan ', 'COA No. -19L-03TA-4035', 52, '2019-12-18', 9667958036, 'jerryjames.managan@gmail.com', '1', '2022-09-30 03:10:16', '2022-07-02 19:05:43'),
(2745, 132, 'Wowo Saz Farm Co.,ltd.', NULL, 1, 3, 40, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:43'),
(2746, 132, 'Zena-zena Inc.', NULL, 1, 3, 40, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:43'),
(2747, 150, 'Caltex Phils. Inc. (r.g. Pineda Caltex Station)', NULL, 11, 3, 27, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:43'),
(2748, 150, 'Cargill Feed And Nutrition', NULL, 11, 3, 27, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:44'),
(2749, 150, 'Hoc Po Feeds Corporation', NULL, 11, 3, 29, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:44'),
(2750, 150, 'Jns Agri-business And Development Corporation', NULL, 11, 3, 38, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:44'),
(2751, 150, 'Jocker\'s Food Industries', NULL, 11, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:44'),
(2752, 150, 'Koks Multi Realty Inc.', NULL, 11, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:44'),
(2753, 150, 'Mega Oil 168 Depot Corp.', NULL, 11, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:44'),
(2754, 150, 'Orchard Place Residences', NULL, 11, 2, 12, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:44'),
(2755, 150, 'Purefeeds Corporation', NULL, 11, 3, 31, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:44'),
(2756, 150, 'Rosalita Villena Mendoza Farm', NULL, 11, 3, 27, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:44'),
(2757, 150, 'Sanyang Energy Products Corp.', NULL, 11, 3, 29, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:44'),
(2758, 150, 'Sm Baliuag Central Terminal', NULL, 11, 2, 11, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:44'),
(2759, 150, 'Sunworld Industrial Group Corporation', NULL, 11, 3, 29, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:44'),
(2760, 150, 'Yoonni Greentech Corporation', NULL, 11, 3, 39, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:44'),
(2761, 150, 'Ahroma Food Corporation', NULL, 11, 5, 83, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:44'),
(2762, 150, 'Amaia Land Corporation', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:44'),
(2763, 150, 'Aquino Basket Shop', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:44'),
(2764, 150, 'Barce Piggery', NULL, 11, 5, 79, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:44'),
(2765, 150, 'Beverly Place Phases 6a3, 6d, 6e, 10 & 10 B5', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:44'),
(2766, 150, 'Calulut Farm', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:44'),
(2767, 150, 'Carworld Caltex Station, Incorporated', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:44'),
(2768, 150, 'Celica Lead Manufacturing', NULL, 11, 5, 98, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:44'),
(2769, 150, 'Chowking Guagua', NULL, 11, 5, 83, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:44'),
(2770, 150, 'Currimao Aluminum Corporation', NULL, 11, 5, 98, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:44'),
(2771, 150, 'Dlja Poultry Farm', NULL, 11, 4, 73, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:44'),
(2772, 150, 'Dominic C. Aquino (telebastagan Shell Station)', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:44'),
(2773, 150, 'Emil\'s Laundry', NULL, 11, 5, 98, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:44'),
(2774, 150, 'Fortunata Qua Lua Farm', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:44'),
(2775, 150, 'Gac Poultry Farm', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:44'),
(2776, 150, 'Globe Telecom, Incorporated (gatiawin)', NULL, 11, 5, 79, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:45'),
(2777, 150, 'Globe Telecom, Incorporated (san Antonio)', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:45'),
(2778, 150, 'Golden Dragon Apparel, Incorporated', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:45'),
(2779, 150, 'Jcnc Gas Refilling Station - Petron Bulaon', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:45'),
(2780, 150, 'Kmk Duck Raising Farm', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:45'),
(2781, 150, 'Lara 2 Poultry Farm(ii)', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:45'),
(2782, 150, 'Masv Farm', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:45'),
(2783, 150, 'Maxi Oil Gasoline Station (bacolor)', NULL, 11, 5, 80, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:45'),
(2784, 150, 'Metro Oil Subic, Incorporated - Lazatin (fuel One Gas Station Company)', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:45'),
(2785, 150, 'Mna Shell Station', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:45'),
(2786, 150, 'Mr. J Filling Station', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:45'),
(2787, 150, 'Mr. J Filling Station (sta. Ana)', NULL, 11, 5, 95, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:45'),
(2788, 150, 'Northpoint Estates Land & Housing Devt. Proj.', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:45'),
(2789, 150, 'Nueve De Pluma Poultry Corporation', NULL, 11, 5, 80, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:45'),
(2790, 150, 'Petron Gasul Corporation Gasul San Fernando Depot', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:45'),
(2791, 150, 'Rct Farm', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:45'),
(2792, 150, 'Reliability And Confidence Gas Corporation', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:45'),
(2793, 150, 'Rephil Guirills, Incorporated (del Pilar)', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:45'),
(2794, 150, 'San Miguel Brewery, Incorporated - San Fernando Brewery', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:45');
INSERT INTO `establishment` (`establishment_id`, `assigned_inspector_id`, `name`, `proponent`, `department_id`, `province`, `municipality`, `district`, `barangay`, `psic_code`, `product_name`, `longitude`, `latitude`, `nature_business`, `year_stablished`, `operating_hours_hour`, `operating_days_week`, `operating_days_year`, `name_contact_person`, `position_contact_person`, `name_managing_head`, `name_pco`, `pco_accreditation_no`, `no_personnel`, `pco_effectivity_date`, `phone_no`, `email_address`, `status`, `date_updated`, `date_created`) VALUES
(2795, 150, 'San Simon Industrial Park', NULL, 11, 5, 98, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:45'),
(2796, 150, 'Sm Prime Holdings, Incorporated - Sm City Pampanga', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:45'),
(2797, 150, 'Smart Communications, Inc Ã¢â‚¬â€œ 30m 3-legged Self-supporting Towerr', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:45'),
(2798, 150, 'Smart Communications, Inc Ã¢â‚¬â€œ Telepayong, Arayat', NULL, 11, 5, 79, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:45'),
(2799, 150, 'Smart Communications, Incorporated (san Isidro Pampanga Cell Site)', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:45'),
(2800, 150, 'Solanaland Development, Inc.', NULL, 11, 5, 80, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:45'),
(2801, 150, 'St. John\'s Fuel Station (petron Corporation)', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:45'),
(2802, 150, 'St. Mary\'s First Holding Company, Incorporated', NULL, 11, 5, 79, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:46'),
(2803, 150, 'St. Vincent Mem. Park', NULL, 11, 5, 83, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:46'),
(2804, 150, 'Sumat Farm', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:46'),
(2805, 150, 'Surlas Poultry Farm', NULL, 11, 5, 80, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:46'),
(2806, 150, 'Systema Agro-tech Inc.', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:46'),
(2807, 150, 'Tag Mineral Resources Inc.', NULL, 11, 5, 83, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:46'),
(2808, 150, 'Teletech Customer Care Management - Philippines, Incorporated', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:46'),
(2809, 150, 'Terra Cotta Artworks Inc.', NULL, 11, 5, 98, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:46'),
(2810, 150, 'Tjm Gas Station', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:46'),
(2811, 150, 'Universal Robina Corporation - Pampanga', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:46'),
(2812, 150, 'Urosco Farm', NULL, 11, 5, 83, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:46'),
(2813, 150, 'Veltex Gasoline Station', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:46'),
(2814, 150, 'Villa De Sta. Ana Subdivision', NULL, 11, 5, 95, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:46'),
(2815, 150, 'Walter Mart Mall - San Fernando', NULL, 11, 5, 92, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:46'),
(2816, 150, 'Wan Chiong Steel Corporation', NULL, 11, 5, 98, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:46'),
(2817, 150, 'Wan Choing Steel Corporation', NULL, 11, 5, 98, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:46'),
(2818, 150, 'Wendy\'s Farm', NULL, 11, 5, 83, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:46'),
(2819, 150, 'Wijangco Poultry Farm', NULL, 11, 5, 89, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:46'),
(2820, 150, 'Yellow Poultry Farm', NULL, 11, 5, 79, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:46'),
(2821, 150, 'Zlb Motorist Center - Phoenix Guagua', NULL, 11, 5, 83, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:46'),
(2822, 70, 'Bbb Farm', NULL, 1, 5, 8, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:46'),
(2823, 70, 'Central Azucarera De Tarlac', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:46'),
(2824, 70, 'Central Luzon Doctors\' Hospital Educational Institution, Inc.', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:46'),
(2825, 70, 'Chowking Tarlac Bayan', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:46'),
(2826, 70, 'Cindy\'s Commisionary', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:46'),
(2827, 70, 'Coca-cola Beverages Phil., Inc. - Meycauayan Plant', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:46'),
(2828, 70, 'Dmci- Ready Mixed Concrete Batching Plant- Tugatog (expansion)', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:46'),
(2829, 70, 'Dmconsunji Inc.', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:46'),
(2830, 70, 'Don Tino Realty And Development Corporation', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:47'),
(2831, 70, 'Eddmari Construction &trading', NULL, 1, 5, 8, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:47'),
(2832, 70, 'Hua San Wan Foodmart Inc. (benson)', NULL, 1, 3, 41, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:47'),
(2833, 70, 'Integrated Battery Plant Expansion And Acid Plant / Philippine Batteries Inc.', NULL, 1, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:47'),
(2834, 70, 'Jollibee Balibago', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:47'),
(2835, 70, 'Jollibee Food Corp./ Front Line Foods Corp. / Jollibee Mcarthur Hi-way, Balibago, Angeles City, Pampanga', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:47'),
(2836, 70, 'Jollibee Food Corporation - Jollibee Sta. Maria Balibago', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:47'),
(2837, 70, 'Jollibee Friendship', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:47'),
(2838, 70, 'Jollibee Korean Town', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:47'),
(2839, 70, 'Mc Mai (cebu) Trading Corporation', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:47'),
(2840, 70, 'Mega Precision Corporation', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:47'),
(2841, 70, 'Megafoundation International Corporation', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:47'),
(2842, 70, 'Melan Steel Manufacturing Corporation', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:47'),
(2843, 70, 'Notre Dame De Vie Spiritual Center For Asia', NULL, 1, 3, 21, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:47'),
(2844, 70, 'Polytrade Sales & Services, Inc', NULL, 1, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:47'),
(2845, 70, 'Poutrymax Omnis Inc. (glocal Agraq Ventures Inc.) - Balanok 1', NULL, 1, 3, 44, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:47'),
(2846, 70, 'Ptt Phils Corp. - Tarlac South', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:47'),
(2847, 70, 'Purity Farm', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:47'),
(2848, 70, 'Pyp Agro Industries Inc', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:47'),
(2849, 70, 'R.narciso Rice Mill', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:47'),
(2850, 70, 'San Luis Waterworks', NULL, 1, 5, 8, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:47'),
(2851, 70, 'Savemore Market San Ildefonso', NULL, 1, 3, 40, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:47'),
(2852, 70, 'Smart Communications, Inc. (bustos Cell Site)', NULL, 1, 3, 26, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:47'),
(2853, 70, 'Smart Communications, Inc. (bustos-cambaog Cell Site)', NULL, 1, 3, 26, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:47'),
(2854, 70, 'Smart Communications, Inc. (sta. Monica, San Luis)', NULL, 1, 5, 8, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:47'),
(2855, 70, 'Smart Communications, Inc-malipampang Cell Site', NULL, 1, 3, 40, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:47'),
(2856, 70, 'Smart Communications, Inc-pinaod Cell Site', NULL, 1, 3, 40, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:47'),
(2857, 70, 'Solid Development Corporation', NULL, 1, 3, 40, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:47'),
(2858, 70, 'Solid North Mineral Corporation', NULL, 1, 3, 40, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:47'),
(2859, 70, 'St. Augustine Realty And Development Corp.', NULL, 1, 3, 26, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:47'),
(2860, 70, 'Staples Food Corporation', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:47'),
(2861, 70, 'Steel Asia Manufacturing Corp.', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:47'),
(2862, 70, 'Sts Ventures, Inc., Bustos, Liciada', NULL, 1, 3, 26, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:47'),
(2863, 70, 'Styrotech Corporation', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:47'),
(2864, 70, 'Sunglobe Enterprises', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:48'),
(2865, 70, 'Tanitec International Corporation', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:48'),
(2866, 70, 'The First Analytical Services And Technical Cooperative (f.a.s.t. Laboratories)', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:48'),
(2867, 70, 'The Infinity', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:48'),
(2868, 70, 'The Palm Resort', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:48'),
(2869, 71, 'Ag Canprint Incorporated', NULL, 1, 3, 33, NULL, '', 1, NULL, 0, 0, 1, 0000, 0, 0, 0, NULL, NULL, '', '', '', 0, '0000-00-00', 0, '', '1', '2022-08-25 06:11:19', '2022-07-02 19:05:48'),
(2870, 71, 'Allied Packaging Corporation', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:48'),
(2871, 71, 'Am Castro Mini Poultry Dressing Plant', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:48'),
(2872, 71, 'Anjene Industries Inc', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:48'),
(2873, 71, 'Cleantech Global Renewables, Inc. - Bulacan 2 Solar Power Project', NULL, 1, 3, 40, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:48'),
(2874, 71, 'Cs Phoenix Farm Inc. Ii', NULL, 1, 3, 40, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:48'),
(2875, 71, 'Curina Agri Farm Co.', NULL, 1, 3, 40, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:48'),
(2876, 71, 'Dimson Poultry Farm', NULL, 1, 5, 84, NULL, 'So. Mapayapa, Brgy. Prado Siongco', 1, NULL, 120.516133, 14.87989504, 100, 2003, 0, 0, 0, NULL, NULL, 'Anthony R. Dimson', 'None', 'None', 0, '0000-00-00', 0, 'No available data', '1', '2022-09-19 02:13:14', '2022-07-02 19:05:48'),
(2877, 71, 'Eagle Cement Corporation', NULL, 1, 3, 40, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:48'),
(2878, 71, 'Ecorock Industrial Corporation', NULL, 1, 3, 40, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:48'),
(2879, 71, 'Electus General Enterprises Corporation, San Roque Dau', NULL, 1, 5, 84, NULL, 'San Roque Dau', 77, NULL, 120.5918437, 14.97388881, 6, 2019, 15, 7, 365, NULL, NULL, 'Juan Dino De Vera', 'Jan Danielle Q. De Rivera', '19L-03PA-5041', 0, '2019-12-26', 9338568853, 'mr.jacctselectus@gmail.com', '1', '2022-09-19 07:28:46', '2022-07-02 19:05:48'),
(2880, 71, 'Emcres Management and Recycling Corporation', NULL, 1, 5, 84, NULL, 'Purok 4, Brgy. Lourdes (Lauc Pau)', 33, NULL, 120.5295755, 14.89599435, 28, 2021, 24, 7, 365, NULL, NULL, 'Alvin Embuscado', 'Isaac Embuscado III', '38210-2021I-03PA-225', 0, '2021-09-16', 9065765640, 'emcres.mrc.a@gmail.com', '1', '2022-09-19 05:46:55', '2022-07-02 19:05:48'),
(2881, 71, 'Globe Telecom, Inc. (brgy. Anunas, Angeles City)', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:48'),
(2882, 71, 'Globe Telecom, Inc. (brgy. Del Carmen, Lubao)', NULL, 1, 5, 84, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:48'),
(2883, 71, 'Globe Telecom, Inc. (cutcut, Angeles City)', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:48'),
(2884, 71, 'Globe Telecom, Inc. (pulung Cacutud, Angeles City)', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:48'),
(2885, 71, 'Gngn Eikaiwa Phils. Inc.', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:48'),
(2886, 71, 'Gold One Enterprises, Inc.', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:48'),
(2887, 71, 'Hollywood Suites Hotel & Resort', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:48'),
(2888, 71, 'Homei Manufacturing Corp.', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:48'),
(2889, 71, 'Indo Phil Acrylic Mfg. Corp.', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:48'),
(2890, 71, 'Innova Hom Es Realty Corporation', NULL, 1, 3, 32, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:48'),
(2891, 71, 'Jollibee Bustos', NULL, 1, 3, 26, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:49'),
(2892, 71, 'La Florentina Resort', NULL, 1, 3, 26, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:49'),
(2893, 71, 'Lion Ready Mix Concrete Inc.', NULL, 1, 3, 26, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:49'),
(2894, 71, 'Malamig Park Resort', NULL, 1, 3, 26, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:49'),
(2895, 71, 'Mega 8 Hog Farm Inc.', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:49'),
(2896, 71, 'Motorways Bus Stop & Re-fuelling Bays', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:49'),
(2897, 71, 'National Grid Corporation Of The Philippines - San Rafael Substation', NULL, 1, 3, 43, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:49'),
(2898, 71, 'Neovia Philippines', NULL, 1, 3, 43, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:49'),
(2899, 71, 'Nestle Business Services Aoa, Inc.', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:49'),
(2900, 71, 'New Asian Life Food Industries Corporation', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:49'),
(2901, 71, 'New Butterworld Bakeshop', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:49'),
(2902, 71, 'New Horizon Plastic Manufacturing Inc.', NULL, 1, 3, 43, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:49'),
(2903, 71, 'New Techno Agro-industrial, Inc.', NULL, 1, 6, 115, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:49'),
(2904, 71, 'Newey Industries Corp / Uni-dravo Commercial Corp.', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:49'),
(2905, 71, 'Nikkon Manufacturing Company Inc.', NULL, 1, 3, 33, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:49'),
(2906, 71, 'Northwoods Realty & Development Corporation', NULL, 1, 3, 43, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:49'),
(2907, 71, 'Popular Feedmill Corp.', NULL, 1, 3, 43, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:49'),
(2908, 71, 'Rayfile Fuel Station', NULL, 1, 6, 114, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:49'),
(2909, 71, 'Robinsons Angeles City', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:49'),
(2910, 71, 'Saint Paul American School, Inc.', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:49'),
(2911, 71, 'San Miguel Brewery Inc. Angeles City Sales Office', NULL, 1, 5, 77, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:49'),
(2912, 71, 'Seaoil Phils. Inc. - Pandan, Angeles City Station', NULL, 1, 5, 77, NULL, 'Pandan', 77, NULL, 120.65566, 15.0672439, 6, 2020, 24, 7, 0, NULL, NULL, 'Anabel Llorin Lacson', 'Joyce Ann Ramirez', '2019-13968', 1, '0000-00-00', 9285505282, 'gui.pandanangeles@gmail.com', '1', '2022-08-25 08:33:14', '2022-07-02 19:05:49'),
(2913, 71, 'Shirion Gasoline Station', NULL, 1, 6, 114, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:49'),
(2914, 71, 'Sta. Ignacia Farm Inc', NULL, 1, 6, 114, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:49'),
(2915, 71, 'Sta. Ignacia Kabalikat, Inc.', NULL, 1, 6, 114, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:49'),
(2916, 92, 'A.r Pangan Ricemill And Rice And Palay Dealer/marklein Ricemill', NULL, 5, 4, 52, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:49'),
(2917, 92, 'Abitocon Limanco Entp. / Phoenix Gasoline Station', NULL, 5, 4, 47, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:49'),
(2918, 92, 'Alloy Mtd Palayan Inc. / N.e. Gov\'t Center & Control Business Hub', NULL, 5, 4, 62, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:49'),
(2919, 92, 'Almon Waterparks', NULL, 5, 4, 72, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:49'),
(2920, 92, 'Ama Poultry Farm', NULL, 5, 4, 60, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:49'),
(2921, 92, 'Amerigas Fuel Station', NULL, 5, 4, 47, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:49'),
(2922, 92, 'Ava Refilling Plant', NULL, 5, 4, 62, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:49'),
(2923, 92, 'Bird\'s Nest Poultry Farm Co.,', NULL, 5, 4, 63, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:49'),
(2924, 92, 'Blue Chicken Ccs Farm', NULL, 5, 4, 62, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:50'),
(2925, 92, 'Brilliant Grains Ricemill', NULL, 5, 4, 49, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:50'),
(2926, 92, 'Cabanatuan City Slaughterhouse', NULL, 5, 4, 47, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:50'),
(2927, 92, 'Car Depot Commercial Phils.', NULL, 5, 4, 69, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:50'),
(2928, 92, 'Car Depot Commercial Phils. (cdcp) Corp. - Pantabangan', NULL, 5, 4, 63, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:50'),
(2929, 92, 'Central Luzon Expressway', NULL, 5, 4, 1, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:50'),
(2930, 92, 'Cf Aguilar Ricemill', NULL, 5, 4, 72, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:50'),
(2931, 92, 'Charoen Pokhand Foods Philippines Corp. - Bbf3', NULL, 5, 4, 64, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:50'),
(2932, 92, 'Charoen Pokhand Foods Philippines Corp. - Hatchery', NULL, 5, 4, 56, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:50'),
(2933, 92, 'Chas Realty And Development Corporation (sm Megacenter Cabanatuan)', NULL, 5, 4, 47, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:50'),
(2934, 92, 'Dlt Ricemill', NULL, 5, 4, 69, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:50'),
(2935, 92, 'Double S Agricultures Co.', NULL, 5, 4, 75, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:50'),
(2936, 92, 'Dvf Dairy Farm Inc.', NULL, 5, 4, 74, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:50'),
(2937, 92, 'E.c. De Luna Construction Corporation - Carranglan', NULL, 5, 4, 49, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:50'),
(2938, 92, 'E.p. Garcia Ricemill', NULL, 5, 4, 69, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:50'),
(2939, 92, 'Enzo Gas Station (saranay)', NULL, 5, 4, 55, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:50'),
(2940, 92, 'Fmjr Oliver Grains Corporation (rice Mill)', NULL, 5, 4, 69, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:50'),
(2941, 92, 'Fmn Petron Service Station', NULL, 5, 4, 74, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:50'),
(2942, 92, 'Fmrdc Ricemill', NULL, 5, 4, 55, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:50'),
(2943, 92, 'G.v. Ortiz Farm', NULL, 5, 4, 56, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:50'),
(2944, 92, 'Gabaldon Shell Service Station', NULL, 5, 4, 51, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:50'),
(2945, 92, 'Galaxi Petron Fuel Inc.', NULL, 5, 4, 72, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:50'),
(2946, 92, 'G-eleven Poultry Farm', NULL, 5, 4, 45, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:50'),
(2947, 92, 'General Natividad N.e Breeding Farm 1', NULL, 5, 4, 53, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:50'),
(2948, 92, 'Genesis Macabalo Poultry Farm', NULL, 5, 4, 52, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:50'),
(2949, 92, 'Grand Touring Oil Service (abar 1st)', NULL, 5, 4, 69, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:50'),
(2950, 92, 'Grand Touring Oil Service (aduas Sur)', NULL, 5, 4, 47, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:50'),
(2951, 92, 'Grand Touring Oil Service Center (lupao)', NULL, 5, 4, 60, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:50'),
(2952, 92, 'Grand Touring Oil Service Station (talavera)', NULL, 5, 4, 74, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:50'),
(2953, 92, 'Green Ice Farms', NULL, 5, 4, 47, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:50'),
(2954, 92, 'Herwin Nerona Poultry Farm', NULL, 5, 4, 69, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:50'),
(2955, 92, 'Highland Bali Villas Resort And Spa Corp.', NULL, 5, 4, 63, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:50'),
(2956, 92, 'James Ricemill (palilio Ricemill)', NULL, 5, 4, 74, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:50'),
(2957, 92, 'Jarel Gasoline Station', NULL, 5, 4, 51, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:50'),
(2958, 92, 'Jerome V Ricemill', NULL, 5, 4, 71, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:50'),
(2959, 92, 'Jett Ricemill', NULL, 5, 4, 71, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:50'),
(2960, 92, 'Jezka Agri Ventures Corp.', NULL, 5, 4, 69, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:50'),
(2961, 92, 'Jj Rock Broiler Inc. Farm', NULL, 5, 4, 74, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:51'),
(2962, 92, 'Jjpnm Agro Indl. Corp. 1', NULL, 5, 4, 64, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:51'),
(2963, 92, 'Jjpnm Agro Indl. Corp. 2', NULL, 5, 4, 64, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:51'),
(2964, 92, 'Jjpnm Agro Industrial Corp. Farm 3', NULL, 5, 4, 64, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:51'),
(2965, 92, 'Jmj Gas Station', NULL, 5, 4, 47, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:51'),
(2966, 92, 'John-jeff Mini Dressing Plant', NULL, 5, 4, 69, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:51'),
(2967, 92, 'King Ricemill', NULL, 5, 4, 69, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:51'),
(2968, 92, 'Lapuz Petron Service Station (rizal)', NULL, 5, 4, 66, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:51'),
(2969, 92, 'Lapuz Petron Service Station (talavera)', NULL, 5, 4, 74, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:51'),
(2970, 92, 'Leong Hup (philippines), Inc. - 2', NULL, 5, 4, 48, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:51'),
(2971, 92, 'Leonie Agri Corp.', NULL, 5, 4, 72, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:51'),
(2972, 92, 'M. Trajano Livestock Farm', NULL, 5, 4, 53, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:51'),
(2973, 92, 'Magenta Poultry Farms', NULL, 5, 4, 47, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:51'),
(2974, 92, 'Maharlika Resort Garden Grill And Restobar', NULL, 5, 4, 69, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:51'),
(2975, 92, 'Mcortiz Farm', NULL, 5, 4, 69, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:51'),
(2976, 92, 'Nagkakaisang Magsasaka Agri Pmpc', NULL, 5, 4, 74, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:51'),
(2977, 92, 'National Irrigation Administration', NULL, 5, 4, 63, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:51'),
(2978, 92, 'Oliver Enterprises', NULL, 5, 4, 74, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:51'),
(2979, 92, 'Petrolier Corporation-gaddi Oil', NULL, 5, 4, 52, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:51'),
(2980, 92, 'Pinnacle 77 Agri Corp.', NULL, 5, 4, 64, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:51'),
(2981, 92, 'Progressive Petron Service Station (concepcion)', NULL, 5, 4, 47, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:51'),
(2982, 92, 'Progressive Petron Service Station (guimba)', NULL, 5, 4, 55, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:51'),
(2983, 92, 'Qualichic Poultry Farm', NULL, 5, 4, 54, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:51'),
(2984, 92, 'R.m. Estabillo Gas Station', NULL, 5, 4, 55, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:51'),
(2985, 92, 'Rav Chicken Dressing Area', NULL, 5, 4, 47, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:51'),
(2986, 92, 'Rellie Medenilla Poultry Farm - Zaragoza', NULL, 5, 4, 76, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:51'),
(2987, 92, 'Riverside Piggery Farm', NULL, 5, 4, 52, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:51'),
(2988, 92, 'Rivson Coop. Storage Inc.', NULL, 5, 4, 62, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:51'),
(2989, 92, 'Roseville Gas Station', NULL, 5, 4, 69, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:51'),
(2990, 92, 'Sm City Cabanatuan', NULL, 5, 4, 47, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:51'),
(2991, 92, 'Smart Communications, Inc-brgy. San Antonio Cell Site', NULL, 5, 4, 50, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:51'),
(2992, 92, 'Smart Communications, Inc-cuyapo Cell Site', NULL, 5, 4, 50, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:51'),
(2993, 92, 'Smart Communications, Inc-gapan Cell Site', NULL, 5, 4, 52, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:51'),
(2994, 92, 'Smart Communications, Inc-sta. Arcadia Cell Site', NULL, 5, 4, 47, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:51'),
(2995, 92, 'Speed Grow Agro-ventures Corp.', NULL, 5, 4, 69, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:51'),
(2996, 92, 'Sta Rita Gasoline Station', NULL, 5, 4, 72, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:51'),
(2997, 92, 'Star Gas Station', NULL, 5, 4, 47, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:51'),
(2998, 92, 'Sun Chaser Farm', NULL, 5, 4, 54, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:51'),
(2999, 92, 'Sunway Resort & Hotel', NULL, 5, 4, 69, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:51'),
(3000, 92, 'Swine Masters Inc.', NULL, 5, 4, 46, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:52'),
(3001, 92, 'Tabing Ilog Resort', NULL, 5, 4, 55, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:52'),
(3002, 92, 'Taurus Gasoline Station', NULL, 5, 4, 47, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:52'),
(3003, 92, 'The Best LiÃ¢â‚¬â„¢l Chicken Ranch Corporation', NULL, 5, 4, 52, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:52'),
(3004, 92, 'Three J Poultry And Livestock Farm', NULL, 5, 4, 71, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:52'),
(3005, 92, 'Unioil Filling Station', NULL, 5, 4, 52, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:52'),
(3006, 92, 'Vsk Resort', NULL, 5, 4, 47, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:52'),
(3007, 92, 'Waltermart Shopping Center-cabanatuan', NULL, 5, 4, 47, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:52'),
(3008, 92, 'Wilfredo Gasoline Service Station', NULL, 5, 4, 55, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:52'),
(3009, 92, 'Wilfrester\'s Petron Satelite', NULL, 5, 4, 69, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:52'),
(3010, 92, 'Zaragoza A-1 Gas Station', NULL, 5, 4, 76, NULL, '', NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2022-07-02 19:05:52');

-- --------------------------------------------------------

--
-- Table structure for table `establishment_products`
--

CREATE TABLE `establishment_products` (
  `product_id` int(11) NOT NULL,
  `establishment_id` int(11) DEFAULT NULL,
  `fom_type` int(11) DEFAULT NULL,
  `product_lines` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `production_rate` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `actual_production_rate` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `date_updated` datetime DEFAULT NULL,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `establishment_products`
--

INSERT INTO `establishment_products` (`product_id`, `establishment_id`, `fom_type`, `product_lines`, `production_rate`, `actual_production_rate`, `date_updated`, `date_created`) VALUES
(11, 2138, 2, '1,683 sqm', '2 units pumping/refilling station', 'N/A', '2022-09-07 07:36:03', '2022-10-16 12:22:49'),
(12, 2138, 2, '', '4 units dispensing pump', '', '2022-09-07 07:36:03', '2022-10-16 12:22:49'),
(13, 2138, 2, '', '2 units underground tank (30,280 L capacity)', '', '2022-09-07 07:36:03', '2022-10-16 12:22:49'),
(14, 2138, 2, '', '1 unit generator set', '', '2022-09-07 07:36:03', '2022-10-16 12:22:49'),
(15, 2138, 2, '', '1 unit office building', '', '2022-09-07 07:36:03', '2022-10-16 12:22:49'),
(16, 2138, 2, '', '1 unit public toilet', '', '2022-09-07 07:36:03', '2022-10-16 12:22:49'),
(17, 2138, 2, '', 'Parking area', '', '2022-09-07 07:36:03', '2022-10-16 12:22:49'),
(26, 1857, 2, 'Project Area : 2762 sqm.', 'Three (3) units pumping/refilling station', 'Three (3) units pumping/refilling station', '2022-09-14 08:26:25', '2022-10-16 12:22:49'),
(31, 2726, 2, 'UGT', 'n/a', 'Diesel - 20L\nUnleaded â€ 250L\nPremium- 150 L', '2022-09-16 02:58:58', '2022-10-16 12:22:49'),
(41, 2100, 2, 'Hogs', '1,500 heads', 'N/A', '2022-09-19 05:18:01', '2022-10-16 12:22:49'),
(42, 2100, 2, '', '4 buildings', '', '2022-09-19 05:18:01', '2022-10-16 12:22:49'),
(43, 2100, 2, '', '20,000 sqm', '', '2022-09-19 05:18:01', '2022-10-16 12:22:49'),
(44, 2880, 2, 'Recycled Paper', '', '40 tons/day', '2022-09-19 05:46:55', '2022-10-16 12:22:49'),
(48, 2879, 2, 'Petrolem Products', '3 UGTs with capacity of 64,000 L', '3 UGTs containing 51,000 L', '2022-09-19 07:28:46', '2022-10-16 12:22:49'),
(49, 2879, 2, '', 'Commercial Stalls and Public Comfort Rooms', '', '2022-09-19 07:28:46', '2022-10-16 12:22:49'),
(50, 2879, 2, '', '1,517 sq.m. area', '', '2022-09-19 07:28:46', '2022-10-16 12:22:49'),
(51, 1858, 2, 'Not operational', 'N/A', 'N/A', '2022-09-20 00:22:47', '2022-10-16 12:22:49'),
(55, 1862, 2, 'Total Gross Floor Area', '0.1412 Ha', '0.1412 Ha', '2022-09-21 01:43:11', '2022-10-16 12:22:49'),
(57, 2744, 2, 'Egg hatchery ', '233,280 eggs each 35 units seetling house', '1,999,000 eggs 75% sellable chicks', '2022-09-30 03:10:16', '2022-10-16 12:22:49');

-- --------------------------------------------------------

--
-- Table structure for table `form_type`
--

CREATE TABLE `form_type` (
  `form_id` int(11) NOT NULL,
  `form_codename` varchar(10) COLLATE utf8_unicode_ci NOT NULL,
  `form_name` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `decription` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `date_updated` datetime DEFAULT NULL,
  `date_created` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `form_type`
--

INSERT INTO `form_type` (`form_id`, `form_codename`, `form_name`, `decription`, `date_updated`, `date_created`) VALUES
(1, 'survey', 'Survey Report', NULL, '2021-10-04 19:11:47', '2021-10-04 17:11:47'),
(2, 'icir', 'Integrated Compliance Inspection Report', NULL, '2021-10-04 19:12:26', '2021-10-04 17:12:26'),
(3, 'cir_wqm', 'Compliance Inspection Report For Water Quality Management', NULL, '2021-10-04 19:12:26', '2021-10-04 17:12:26'),
(4, 'cir_eia', 'Compliance Inspection Report For EIA', NULL, '2021-10-04 19:14:16', '2021-10-04 17:14:16'),
(5, 'cir_aqm', 'Compliance Status Inspection Report For Air Quality Management', NULL, '2021-10-04 19:14:16', '2021-10-04 17:14:16'),
(6, 'cir_hwm', 'Compliance Inspection Report For Hazardous Waste Generators', NULL, '2021-10-04 19:15:01', '2021-10-04 17:15:01');

-- --------------------------------------------------------

--
-- Table structure for table `icir`
--

CREATE TABLE `icir` (
  `icir_id` int(11) NOT NULL,
  `establishment_id` int(11) DEFAULT NULL,
  `department` varchar(20) COLLATE utf8_unicode_ci DEFAULT NULL,
  `app_law_PD_1586` tinyint(1) DEFAULT NULL,
  `app_law_RA_6969` tinyint(1) DEFAULT NULL,
  `app_law_RA_8749` tinyint(1) DEFAULT NULL,
  `app_law_RA_9275` tinyint(1) DEFAULT NULL,
  `app_law_RA_9003` tinyint(1) DEFAULT NULL,
  `date_inspection` datetime DEFAULT NULL,
  `poi_verify_accuracy` int(11) DEFAULT NULL,
  `poi_verify_operate` int(11) DEFAULT NULL,
  `poi_verify_pmpin_app` int(11) DEFAULT NULL,
  `poi_verify_waste_id_reg` int(11) DEFAULT NULL,
  `poi_verify_waste_transport_reg` int(11) DEFAULT NULL,
  `poi_verify_waste_tsd_reg` int(11) DEFAULT NULL,
  `poi_verify_dis_permit` int(11) DEFAULT NULL,
  `poi_verify_others` int(11) DEFAULT NULL,
  `poi_verify_others_name` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `poi_determine_comp_stat` int(11) DEFAULT NULL,
  `poi_investigate_comm_comp` int(11) DEFAULT NULL,
  `poi_status_vol_commt` int(11) DEFAULT NULL,
  `poi_status_industrial_ecowatch` int(11) DEFAULT NULL,
  `poi_status_pepp` int(11) DEFAULT NULL,
  `poi_status_pab` int(11) DEFAULT NULL,
  `poi_status_others` int(11) DEFAULT NULL,
  `poi_status_others_name` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `poi_ncp` int(11) DEFAULT NULL,
  `poi_position` int(11) DEFAULT NULL,
  `poi_others` int(11) DEFAULT NULL,
  `poi_others_name` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `fo_impact` int(11) DEFAULT NULL,
  `fo_impact_details` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `fo_chemicals` int(11) DEFAULT NULL,
  `fo_chemicals_details` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `fo_hazardous_waste` int(11) DEFAULT NULL,
  `fo_hazardous_waste_details` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `fo_air_quality` int(11) DEFAULT NULL,
  `fo_air_quality_details` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `fo_water_quality` int(11) DEFAULT NULL,
  `fo_water_quality_details` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `fo_solid_waste` int(11) DEFAULT NULL,
  `fo_solid_waste_details` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `fo_commitment` int(11) DEFAULT NULL,
  `fo_commitment_details` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `remarks` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `refusal_entry` int(11) DEFAULT NULL,
  `recommendations` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `attachements` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `inspector_status` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `chief_status` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `chief_emed_status` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `stage` int(11) DEFAULT NULL,
  `status` varchar(20) COLLATE utf8_unicode_ci DEFAULT NULL,
  `inspector_id` int(11) DEFAULT NULL,
  `inspector2_id` int(11) DEFAULT NULL,
  `external_link` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `additional_links` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `inspector_approved` int(11) DEFAULT NULL,
  `awecmes_chief_approved` int(11) DEFAULT NULL,
  `awecmes_chief_emed_approved` int(11) DEFAULT NULL,
  `approval_1` int(11) DEFAULT NULL,
  `approval_2` int(11) DEFAULT NULL,
  `history_logs` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `date_updated` datetime DEFAULT NULL,
  `date_created` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `icir`
--

INSERT INTO `icir` (`icir_id`, `establishment_id`, `department`, `app_law_PD_1586`, `app_law_RA_6969`, `app_law_RA_8749`, `app_law_RA_9275`, `app_law_RA_9003`, `date_inspection`, `poi_verify_accuracy`, `poi_verify_operate`, `poi_verify_pmpin_app`, `poi_verify_waste_id_reg`, `poi_verify_waste_transport_reg`, `poi_verify_waste_tsd_reg`, `poi_verify_dis_permit`, `poi_verify_others`, `poi_verify_others_name`, `poi_determine_comp_stat`, `poi_investigate_comm_comp`, `poi_status_vol_commt`, `poi_status_industrial_ecowatch`, `poi_status_pepp`, `poi_status_pab`, `poi_status_others`, `poi_status_others_name`, `poi_ncp`, `poi_position`, `poi_others`, `poi_others_name`, `fo_impact`, `fo_impact_details`, `fo_chemicals`, `fo_chemicals_details`, `fo_hazardous_waste`, `fo_hazardous_waste_details`, `fo_air_quality`, `fo_air_quality_details`, `fo_water_quality`, `fo_water_quality_details`, `fo_solid_waste`, `fo_solid_waste_details`, `fo_commitment`, `fo_commitment_details`, `remarks`, `refusal_entry`, `recommendations`, `attachements`, `inspector_status`, `chief_status`, `chief_emed_status`, `stage`, `status`, `inspector_id`, `inspector2_id`, `external_link`, `additional_links`, `inspector_approved`, `awecmes_chief_approved`, `awecmes_chief_emed_approved`, `approval_1`, `approval_2`, `history_logs`, `date_updated`, `date_created`) VALUES
(1, 1858, 'EMED - AWECMES', 1, 1, 1, 1, 1, '2022-09-01 11:35:00', 0, 0, 0, 0, 0, 0, 0, 0, '', 1, 0, 0, NULL, NULL, 0, 0, '', NULL, NULL, 0, '', 3, '', 3, '', 3, '', 3, '', 3, '', 3, '', 3, '', '[{\"remarksInput\":\"The firm was not operational since Dec. 31, 2014.\"}]', 0, '[For updating of database regarding establishments that are no longer operational.]', '[{\"description\":\"Certificate of Closure of Narvie Gasoline Station\",\"image_path\":\"https://s3.us-west-1.amazonaws.com/sanmateoprofileapp/icimes/e2588cdd-a79c-4ca4-87f0-17efa4810869.jpg\",\"latitude\":\"15.093022\",\"longitude\":\"120.827863\"},{\"description\":\"Coordination with Asst. Municipal Treasurer regarding Narvie Gasoline Station which is not operational since 2014.\",\"image_path\":\"https://s3.us-west-1.amazonaws.com/sanmateoprofileapp/icimes/3c84f26d-4b0d-43b1-b2d5-f26f23f8877c.jpg\",\"latitude\":\"15.093022\",\"longitude\":\"120.827863\"},{\"description\":\"Actual location of previously built Narvie Gasoline Station which was replaced by Phoenix Gas Station. \",\"image_path\":\"https://s3.us-west-1.amazonaws.com/sanmateoprofileapp/icimes/50df8f35-5946-437f-bacd-e4f5e71fd315.jpg\",\"latitude\":\"15.025997\",\"longitude\":\"120.837304\"}]', NULL, NULL, NULL, NULL, 'pending', 82, NULL, NULL, '[]', 1, 0, NULL, 122, NULL, '{\"status\":\"saved\",\"user\":\"82\",\"comment\":\"Submitted\",\"date\":\"2022-09-02 11:08:10\"},{\"status\":\"pending\",\"user\":\"82\",\"comment\":\"Submitted\",\"date\":\"2022-09-02 11:20:32\"},{\"status\":\"pending\",\"user\":\"82\",\"comment\":\"Submitted\",\"date\":\"2022-09-02 11:20:39\"},{\"status\":\"pending\",\"user\":\"82\",\"comment\":\"Submitted\",\"date\":\"2022-09-02 11:20:43\"},{\"status\":\"pending\",\"user\":\"82\",\"comment\":\"Submitted\",\"date\":\"2022-09-02 11:22:23\"},{\"status\":\"returned\",\"user\":\"122\",\"fullname\":\"Nesty Mendiola\",\"comment\":\"Pls indicate the proponent as per ECC and replace the pictures that are readable. tnx\",\"date\":\"2022-09-07 09:02:22\"},{\"status\":\"pending\",\"user\":\"82\",\"comment\":\"Submitted\",\"date\":\"2022-09-09 09:20:05\"}', '2022-09-20 00:22:47', '2022-09-02 03:08:10'),
(2, 1857, 'EMED - AWECMES', 1, 1, 1, 1, 1, '2022-09-01 02:50:00', 0, 0, 0, 0, 0, 0, 0, 0, '', 1, 0, 0, NULL, NULL, 0, 0, '', NULL, NULL, 0, '', 1, 'Firm has valid ECC permit.', 3, '', 2, 'Firm has applied for HWG ID but the application is still pending on the applicant for more than a year.', 1, 'Firm has valid Permit to Operate Air. ', 2, 'Firm has been operating sinde 2015 with no valid discharge permit. ', 1, '', 3, '', '[{\"remarksInput\":\"1. Firm has no valid discharge permit since the ECC was issued last 2015.\"},{\"remarksInput\":\"2. Firm has application for HWG ID but the application is still pending on the applicant since Feb. 14, 2021. \"},{\"remarksInput\":\"3. Firm has STP as Wastewater Treatment Facility and operating without valid discharge permit. \"},{\"remarksInput\":\"4. Based on records,  firm has no valid HWG ID and Discharge Permit. \"}]', 0, '[For issuance of Notice of Violation (NOV), Violation of ECC condition no. 5 for failure to secure discharge permit., Violation of ECC condition no. 5 for failure to register as hazardous waste generator.]', '[{\"description\":\"Inspection of necessary permits required by EMB.\",\"image_path\":\"https://s3.us-west-1.amazonaws.com/sanmateoprofileapp/icimes/d28bc83a-b20e-4b93-be18-55327072ac8e.jpg\",\"latitude\":\"\",\"longitude\":\"\"},{\"description\":\"Solid wastes\",\"image_path\":\"https://s3.us-west-1.amazonaws.com/sanmateoprofileapp/icimes/55a0f0c6-3fc5-44a8-ba45-b8ad2f6c89f0.jpg\",\"latitude\":\"\",\"longitude\":\"\"},{\"description\":\"20KW Standby Generator set.\",\"image_path\":\"https://s3.us-west-1.amazonaws.com/sanmateoprofileapp/icimes/7a2283c1-cef6-4111-b32e-f02cd4e16911.jpg\",\"latitude\":\"\",\"longitude\":\"\"},{\"description\":\"Underground storage units for pumping/refilling station\",\"image_path\":\"https://s3.us-west-1.amazonaws.com/sanmateoprofileapp/icimes/7f74fa69-eba3-4a13-a1c2-a96aabd709b2.jpg\",\"latitude\":\"\",\"longitude\":\"\"},{\"description\":\"Underground storage units for pumping/refilling station\",\"image_path\":\"https://s3.us-west-1.amazonaws.com/sanmateoprofileapp/icimes/15f6bbcf-69da-495f-b40a-329392e459ec.jpg\",\"latitude\":\"\",\"longitude\":\"\"},{\"description\":\"Used oil and batteries\",\"image_path\":\"https://s3.us-west-1.amazonaws.com/sanmateoprofileapp/icimes/ea3c2ebc-d07f-4b3c-a0be-1762264520f4.jpg\",\"latitude\":\"\",\"longitude\":\"\"},{\"description\":\"Discharge permit application \",\"image_path\":\"https://s3.us-west-1.amazonaws.com/sanmateoprofileapp/icimes/7c35ee85-64f4-4de8-aa90-30299d6ed0bb.jpg\",\"latitude\":\"\",\"longitude\":\"\"},{\"description\":\"HWG ID application \",\"image_path\":\"https://s3.us-west-1.amazonaws.com/sanmateoprofileapp/icimes/c04b8014-6a48-45f8-9dca-2f7e31a33699.jpg\",\"latitude\":\"\",\"longitude\":\"\"}]', NULL, NULL, NULL, NULL, 'pending', 82, NULL, NULL, '[]', 1, NULL, NULL, NULL, NULL, '{\"status\":\"saved\",\"user\":\"82\",\"comment\":\"Submitted\",\"date\":\"2022-09-05 11:08:57\"},{\"status\":\"pending\",\"user\":\"82\",\"comment\":\"Submitted\",\"date\":\"2022-09-14 16:27:24\"}', '2022-09-14 16:27:24', '2022-09-05 03:08:57'),
(3, 2744, 'EMED - AWECMES', 1, 1, 1, 1, 1, '2022-09-15 11:45:00', 0, 0, 0, 0, 0, 0, 0, 0, '', 1, 0, 0, NULL, NULL, 0, 0, '', NULL, NULL, 0, '', 1, '', 3, '', 2, '', 2, '', 2, '', 1, '', 3, '', '[{\"remarksInput\":\"\\n1. The firm has 2 standby generator with a capacity of 500Kw each units and a day tank with a capacity of 20,000 Liters, without a valid permit to operate.\"},{\"remarksInput\":\"2. The firm also operates their waste water treatment plant without a valid discharge permit.\"},{\"remarksInput\":\"3. The firm also failed to submit their 2nd quarter SMR for 2022\"},{\"remarksInput\":\"4. The firm\\u0027s hazardous waste is not properly label and stored.\"}]', 0, '[For issuance of Notice of Violation (NOV), For issuance of Notice of Violation under DAO 2013-22 sec 6.1 for failure to properly store hazardous waste., For issuance of Notice of Violation under DAO 2013-22 sec 6.2 for failure to properly label hazardous waste., For issuance of Notice of Violation under DAO ECC Condition no. 6 failure to submit SMR for 2nd quarter of 2022, For issuance of Notice of Violation under DAO 2005-10 sec 27 C for operating facilities that discharge regulated water pollutants without the valid required permits or after the permit was revoked for any violation of any condition therein., For issuance of Notice of Violation under DAO 2004-26 sec 1 for operating without valid permit to operate (air)]', '[{\"description\":\"Discussion of inspection findings for  verfortis / canary PCO.\",\"image_path\":\"https://s3.us-west-1.amazonaws.com/sanmateoprofileapp/icimes/e9791b62-84a9-4d9c-9c45-3edb8fcdb662.jpg\",\"latitude\":\"\",\"longitude\":\"\"},{\"description\":\"Standby generator 1 of Verfortis/Canary with the following details\\n\\nBrand: Caterpillar \\nCapacity: 500kw\",\"image_path\":\"https://s3.us-west-1.amazonaws.com/sanmateoprofileapp/icimes/c04a79f7-3790-4980-a4d9-033cbd87104a.jpg\",\"latitude\":\"\",\"longitude\":\"\"},{\"description\":\"Standby generator 2 of Verfortis/Canary with the following details\\n\\nBrand: Caterpillar \\nCapacity: 500Kw \",\"image_path\":\"https://s3.us-west-1.amazonaws.com/sanmateoprofileapp/icimes/650c39b8-fbdd-4025-b619-89ac7df5a65f.jpg\",\"latitude\":\"\",\"longitude\":\"\"},{\"description\":\"Waste Water Treatment Facility of Verfortis/Canary\",\"image_path\":\"https://s3.us-west-1.amazonaws.com/sanmateoprofileapp/icimes/e07cf36a-3b27-4611-996a-de7201a3b5b6.jpg\",\"latitude\":\"\",\"longitude\":\"\"},{\"description\":\"Waste Water Treatment Facility sampling point for Verfortis/Canary\",\"image_path\":\"https://s3.us-west-1.amazonaws.com/sanmateoprofileapp/icimes/0d366ee8-e5de-44cf-88be-81906b13f6b7.jpg\",\"latitude\":\"\",\"longitude\":\"\"},{\"description\":\"Hazardous Waste generated by Verfortis/Canary \",\"image_path\":\"https://s3.us-west-1.amazonaws.com/sanmateoprofileapp/icimes/2c5936e1-65a3-4c38-afe4-3494129a07f8.jpg\",\"latitude\":\"\",\"longitude\":\"\"},{\"description\":\"ECC of Verfortis/Canary \",\"image_path\":\"https://s3.us-west-1.amazonaws.com/sanmateoprofileapp/icimes/fc5497f1-8a17-4b57-b196-ca013f207103.jpg\",\"latitude\":\"\",\"longitude\":\"\"},{\"description\":\"ECC Condition of Verfortis/Canary \",\"image_path\":\"https://s3.us-west-1.amazonaws.com/sanmateoprofileapp/icimes/5f0c2416-6b65-4edc-aed4-9a597b306a8f.jpg\",\"latitude\":\"\",\"longitude\":\"\"},{\"description\":\"Generator area of Verfortis/Canary with 20,000 Liters capacity\",\"image_path\":\"https://s3.us-west-1.amazonaws.com/sanmateoprofileapp/icimes/baec445f-2aea-44bf-ad56-1f1f930c39af.jpg\",\"latitude\":\"\",\"longitude\":\"\"},{\"description\":\"Expired PTO of Verfortis \",\"image_path\":\"https://s3.us-west-1.amazonaws.com/sanmateoprofileapp/icimes/7f8fa1c5-d233-4391-b0df-53aa1f4d69b1.jpg\",\"latitude\":\"\",\"longitude\":\"\"},{\"description\":\"Expired Discharge permit of Verfortis\",\"image_path\":\"https://s3.us-west-1.amazonaws.com/sanmateoprofileapp/icimes/2500a230-f425-451b-bd89-cab98a1b7468.jpg\",\"latitude\":\"\",\"longitude\":\"\"}]', NULL, NULL, NULL, NULL, 'pending', 132, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '{\"status\":\"saved\",\"user\":\"132\",\"comment\":\"Submitted\",\"date\":\"2022-09-05 15:56:57\"},{\"status\":\"pending\",\"user\":\"132\",\"comment\":\"Submitted\",\"date\":\"2022-09-16 14:21:05\"}', '2022-09-30 03:10:17', '2022-09-05 07:56:57'),
(4, 2726, 'EMED - AWECMES', 1, 1, 1, 1, 1, '2022-09-12 14:41:00', 0, 0, 0, 0, 0, 0, 0, 0, '', 1, 0, 0, NULL, NULL, 0, 0, '', NULL, NULL, 0, '', 2, 'The firm has failed to comply with the all ECC conditions', 3, '', 2, '', 2, '', 2, '', 1, '', 3, '', '[{\"remarksInput\":\"The firm is operating with out falid permits,  they also failed to comply with all ECC conditions.\"},{\"remarksInput\":\"The firm has failed to register as hazardous waste generator.\"},{\"remarksInput\":\"The firm\\u0027s 3 underground tanks with a capacity of 15,000 Liters each tanks has no valid PTO.\"},{\"remarksInput\":\"The firm has a Comfort Room, which generates domestic waste water.\"},{\"remarksInput\":\"The firm also has no records of submission of SMR base on online and records.\"}]', 0, '[For issuance of Notice of Violation (NOV), Violation of DAO 2013-22 sec. 3.3 for failure to register as hazardous waste generator , Violation of DAO 2003-27 for failure to submit SMR. , Violation of DAO 2005-10 sec 14 for operating without valid discharge permit., Violation of DAO 2004-26 sec 1 for operating without valid Permif to Operate (air), Violation of ECC Condition no 15 for failure to designate PCO.]', '[{\"description\":\"Discussion of inspection findings with Aldrin hui operations manager of alco petroleum\",\"image_path\":\"https://s3.us-west-1.amazonaws.com/sanmateoprofileapp/icimes/ff9b4366-1678-4a54-ad7b-55f83437e420.jpg\",\"latitude\":\"\",\"longitude\":\"\"},{\"description\":\"alco petroleum pumps and UGT pit\",\"image_path\":\"https://s3.us-west-1.amazonaws.com/sanmateoprofileapp/icimes/f4b49a93-d8b2-4156-9b3e-911c22f0e001.jpg\",\"latitude\":\"\",\"longitude\":\"\"},{\"description\":\"UGT and UGT vents of alco petroleum \",\"image_path\":\"https://s3.us-west-1.amazonaws.com/sanmateoprofileapp/icimes/eb6f6408-8bc4-476f-9bbd-16bd723c6be6.jpg\",\"latitude\":\"\",\"longitude\":\"\"},{\"description\":\"ECC of Alco petroleum \",\"image_path\":\"https://s3.us-west-1.amazonaws.com/sanmateoprofileapp/icimes/ee473461-0bf9-4cdb-a035-8d34bc9c1690.jpg\",\"latitude\":\"\",\"longitude\":\"\"},{\"description\":\"ECC conditions of alco petroleum \",\"image_path\":\"https://s3.us-west-1.amazonaws.com/sanmateoprofileapp/icimes/1510f427-e74e-4888-bf4d-28bfc7153c86.jpg\",\"latitude\":\"\",\"longitude\":\"\"}]', NULL, NULL, NULL, NULL, 'pending', 132, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '{\"status\":\"saved\",\"user\":\"132\",\"comment\":\"Submitted\",\"date\":\"2022-09-05 16:02:25\"},{\"status\":\"pending\",\"user\":\"132\",\"comment\":\"Submitted\",\"date\":\"2022-09-16 11:14:16\"}', '2022-09-16 11:14:16', '2022-09-05 08:02:25'),
(5, 2138, 'EMED - AWECMES', 0, 0, 0, 0, 0, '2022-09-01 14:33:00', 0, 0, 0, 0, 0, 0, 0, 0, '', 1, 0, 0, NULL, NULL, 0, 0, '', NULL, NULL, 0, '', 3, '', 3, '', 3, '', 3, '', 3, '', 3, '', 3, '', '[{\"remarksInput\":\"According to the Barit Barangay Hall and Municipal Hall of Candaba, there is no firm within \"},{\"remarksInput\":\"the area with the name V-tec Oil Station. Upon inspection of the coordinates in the ECC, there\"},{\"remarksInput\":\"is no established gas station with the name V-tec Oil Station. Therefore, it is recommended to \"},{\"remarksInput\":\"update its status as \\\"does not exist\\\".\"}]', 0, '[Update of database for firms that do not exist]', '[{\"description\":\"Site for V-tec Oil Station as stated in the ECC\",\"image_path\":\"https://s3.us-west-1.amazonaws.com/sanmateoprofileapp/icimes/46ead5c4-cfa4-48d7-8d53-4096607d92c4.jpg\",\"latitude\":\"15Â°01\\u002738.4\\\"\",\"longitude\":\"120Â°50\\u002710.0\\\"\"},{\"description\":\"Interview in the Office of the Treasury at Candaba Municipal Hall\",\"image_path\":\"https://s3.us-west-1.amazonaws.com/sanmateoprofileapp/icimes/ae36d697-f790-40d4-92d3-6775a2cc1388.jpg\",\"latitude\":\"15.093022\",\"longitude\":\"120.827863\"}]', NULL, NULL, NULL, NULL, 'pending', 129, NULL, NULL, '[]', 1, NULL, NULL, NULL, NULL, '{\"status\":\"saved\",\"user\":\"129\",\"comment\":\"Submitted\",\"date\":\"2022-09-07 15:32:13\"},{\"status\":\"pending\",\"user\":\"129\",\"comment\":\"Submitted\",\"date\":\"2022-09-09 10:41:41\"}', '2022-09-09 10:41:41', '2022-09-07 07:32:13'),
(6, 2100, 'EMED - AWECMES', 0, 0, 0, 0, 0, '2022-09-16 12:09:00', 0, 0, 0, 0, 0, 0, 0, 0, '', 1, 0, 0, NULL, NULL, 0, 0, '', NULL, NULL, 0, '', 3, '', 3, '', 3, '', 3, '', 3, '', 3, '', 3, '', '[{\"remarksInput\":\"1. The firm has secured a valid ECC and HWG ID.\"},{\"remarksInput\":\"2. According to the Barangay Officials of Prado Siongco, Devan Farm has ceased operation\"},{\"remarksInput\":\"since 2019. Furthermore, the managing head, Mr. Dennis Letran also attested that the farm\"},{\"remarksInput\":\"has no operation since the business permit for the piggery was denied.\"}]', 0, '[For updating of database for firms that are not operational]', '[{\"description\":\"Interview at the Prado Siongco Barangay Hall\",\"image_path\":\"https://s3.us-west-1.amazonaws.com/sanmateoprofileapp/icimes/6e6a0204-c310-4bdb-8835-cb77d717d3ab.jpg\",\"latitude\":\"14.8799368\",\"longitude\":\"120.5147755\"},{\"description\":\"Certification from Prado Siongco Barangay Hall\",\"image_path\":\"https://s3.us-west-1.amazonaws.com/sanmateoprofileapp/icimes/a485f5d9-009e-420d-b687-59c9ed3189c9.jpg\",\"latitude\":\"14.8799368\",\"longitude\":\"120.5147755\"}]', NULL, NULL, NULL, NULL, 'pending', 129, 71, NULL, '[]', 1, NULL, NULL, NULL, NULL, '{\"status\":\"saved\",\"user\":\"129\",\"comment\":\"Submitted\",\"date\":\"2022-09-12 16:05:26\"},{\"status\":\"pending\",\"user\":\"129\",\"comment\":\"Submitted\",\"date\":\"2022-09-19 13:25:40\"}', '2022-09-19 13:25:40', '2022-09-12 08:05:26'),
(7, 2876, 'EMED - AWECMES', 1, 1, 1, 1, 1, '2022-09-16 12:16:00', 0, 0, 0, 0, 0, 0, 0, 0, '', 1, 0, 0, NULL, NULL, 0, 0, '', NULL, NULL, 0, '', 1, '', 3, '', 3, '', 3, '', 3, '', 3, '', 3, '', '[{\"remarksInput\":\"Based on the records of Brgy. Prado Siongco, Lubao, Pampanga, the firm is no longer operational and has permanently closed in 2019.\"}]', 0, '[For updating on our database re: industries which are no longer operational and permanently closed]', '[{\"description\":\"Certification from Brgy. Prado Siongco regarding the firm\\u0027s closure.\",\"image_path\":\"https://s3.us-west-1.amazonaws.com/sanmateoprofileapp/icimes/Title (3).jpg\",\"latitude\":\"14.87989504\",\"longitude\":\"120.516133\"}]', NULL, NULL, NULL, NULL, 'pending', 71, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '{\"status\":\"saved\",\"user\":\"71\",\"comment\":\"Submitted\",\"date\":\"2022-09-19 08:55:22\"},{\"status\":\"pending\",\"user\":\"71\",\"comment\":\"Submitted\",\"date\":\"2022-09-19 09:15:29\"},{\"status\":\"pending\",\"user\":\"71\",\"comment\":\"Submitted\",\"date\":\"2022-09-19 09:15:40\"}', '2022-09-19 02:13:14', '2022-09-19 00:55:22'),
(8, 2880, 'EMED - AWECMES', 1, 1, 1, 1, 1, '2022-09-16 10:36:00', 0, 0, 0, 0, 0, 0, 0, 0, '', 1, 0, 0, NULL, NULL, 0, 0, '', NULL, NULL, 0, '', 1, 'The firm has secured ECC with ref. code  03PA-0509-20-446-120A issued on Dec-17-2020.', 3, '', 1, 'The firm has registered as HW generator with ref. code OL-GR-R3-54-012310 issued on Dec-17-2020 for its generated I101, 407, and I104 wastes.', 1, 'The firm has an on-process application for PTO APSCI with no. 108937.', 1, 'The firm has secured DP with ref. code DP-R03-22-02908 issued on Apr-12-2022.', 1, 'The firm has a MOA with Metro Clark for hauling of their solid wastes.', 3, '', '[{\"remarksInput\":\"The firm has secured ECC, Discharge Permit, and HWG registration. It has an on-process PTO APSCI application no. 108937. It has also an accredited PCO and submission of SMR for the last quarter.\"}]', 0, '[For further monitoring]', '[{\"description\":\"Photo 1 shows the billboard notice for the establishment of the facility.\",\"image_path\":\"https://s3.us-west-1.amazonaws.com/sanmateoprofileapp/icimes/4a303e4a-8178-4bb0-ba68-721091a9b7e5.jpg\",\"latitude\":\"\",\"longitude\":\"\"},{\"description\":\"Photo 2 shows the production area in the facility.\",\"image_path\":\"https://s3.us-west-1.amazonaws.com/sanmateoprofileapp/icimes/a5b7addb-0d81-4039-9aba-c3ba4e8c9608.jpg\",\"latitude\":\"\",\"longitude\":\"\"},{\"description\":\"Photo 3 shows the output of the production process of the firm.\",\"image_path\":\"https://s3.us-west-1.amazonaws.com/sanmateoprofileapp/icimes/2623c729-c62a-455a-9dac-4dc645360ce8.jpg\",\"latitude\":\"\",\"longitude\":\"\"},{\"description\":\"Photo 4 shows the wastewater treatment plant in the facility.\",\"image_path\":\"https://s3.us-west-1.amazonaws.com/sanmateoprofileapp/icimes/46b1baee-dddf-4865-89bb-70ab2596cfd9.jpg\",\"latitude\":\"\",\"longitude\":\"\"},{\"description\":\"Photo 5 shows the 2 HP coal-fired boiler in the facility.\",\"image_path\":\"https://s3.us-west-1.amazonaws.com/sanmateoprofileapp/icimes/447a1de0-be11-465a-81de-ff66406ae995.jpg\",\"latitude\":\"\",\"longitude\":\"\"},{\"description\":\"Photo 6 shows the generated hazardous wastes of the firm.\",\"image_path\":\"https://s3.us-west-1.amazonaws.com/sanmateoprofileapp/icimes/c697a799-b190-434e-a6b7-3eb26559dc72.jpg\",\"latitude\":\"\",\"longitude\":\"\"}]', NULL, NULL, NULL, NULL, 'pending', 71, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '{\"status\":\"saved\",\"user\":\"71\",\"comment\":\"Submitted\",\"date\":\"2022-09-19 11:32:40\"},{\"status\":\"pending\",\"user\":\"71\",\"comment\":\"Submitted\",\"date\":\"2022-09-19 13:48:49\"}', '2022-09-19 13:48:49', '2022-09-19 03:32:40'),
(9, 2879, 'EMED - AWECMES', 1, 1, 1, 1, 1, '2022-09-16 09:51:00', 0, 0, 0, 0, 0, 0, 0, 0, '', 1, 0, 0, NULL, NULL, 0, 0, '', NULL, NULL, 0, '', 2, 'The firm has failed to comply with ECC condition no. 4 for failing to secure Discharge Permit.', 3, '', 1, 'The firm has an on-process HWG registration for its generated BFLs and used oils.', 1, 'The firm has secured PTO APSCI for its 16 kW diesel generator set and 3 UGTs with capacity of 64,000 L.', 2, 'The firm has no Discharge Permit', 1, '', 3, '', '[{\"remarksInput\":\"1. The firm has secured ECC and PTO APSCI.\\n2. It has also an on-process HWG registration with ref. code no. 33639.\\n3. It has no Discharge Permit.\\n4. It has an accredited PCO and submission of SMR for the last quarter.\"}]', 0, '[For issuance of Notice of Violation (NOV)]', '[{\"description\":\"Photo shows the project site.\",\"image_path\":\"https://s3.us-west-1.amazonaws.com/sanmateoprofileapp/icimes/0bf1055d-e0b0-495c-9ae1-ef964b5aec53.jpg\",\"latitude\":\"\",\"longitude\":\"\"},{\"description\":\"Photo shows the 16 kW diesel generator set.\",\"image_path\":\"https://s3.us-west-1.amazonaws.com/sanmateoprofileapp/icimes/fd9b64ee-8d44-4a43-b188-654555d59427.jpg\",\"latitude\":\"\",\"longitude\":\"\"},{\"description\":\"\",\"image_path\":\"https://s3.us-west-1.amazonaws.com/sanmateoprofileapp/icimes/aecebfe7-5f98-4ecf-b64b-7debe495c25d.jpg\",\"latitude\":\"\",\"longitude\":\"\"},{\"description\":\"\",\"image_path\":\"https://s3.us-west-1.amazonaws.com/sanmateoprofileapp/icimes/6e0ae84e-6b5c-4fd5-bf01-40e67e4b657d.jpg\",\"latitude\":\"\",\"longitude\":\"\"}]', NULL, NULL, NULL, NULL, 'pending', 71, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '{\"status\":\"saved\",\"user\":\"71\",\"comment\":\"Submitted\",\"date\":\"2022-09-19 15:19:32\"},{\"status\":\"pending\",\"user\":\"71\",\"comment\":\"Submitted\",\"date\":\"2022-09-19 15:30:13\"}', '2022-09-19 15:30:13', '2022-09-19 07:19:32'),
(10, 1862, 'EMED - AWECMES', 0, 1, 1, 1, 1, '2022-09-01 12:51:00', 0, 0, 0, 0, 0, 0, 0, 0, '', 1, 0, 0, NULL, NULL, 0, 0, '', NULL, NULL, 0, '', 3, '', 3, '', 2, 'Firm has applied for HWG ID with Application No. 109772 filed last Sep. 13, 2022. ', 2, 'Firm has Application No. 126521 which was initially filed last April 28, 2021,', 2, 'Firm has STP as Wastewater Treatment Facility but has no valid discharge permit. ', 1, '', 3, '', '[{\"remarksInput\":\"Firm has STP as Wastewater Treatment Facility  but has no valid discharge permit. \"},{\"remarksInput\":\"Firm has 275 KW genset but has no valid Permit to Operate Air.  The application for PTO was returned ajd still pending on the proponent. \"},{\"remarksInput\":\"Based on records,  firm has been operational since 2016 without valid Hazardous waste generator ID.\"}]', 0, '[For issuance of Notice of Violation (NOV), Violation of DAO 2004-26 Sec. 1 for operating without valid permit to operate air. , Violation of DAO 2013-22 Sec. 3.3 for failure to register as Hazardous waste Generator. , Violation of DAO 2005-10 Rule 27 Sec. 27.1.c for operating facilities that discharges without valid permits.]', '[{\"description\":\"Update and inspection of necessary permits required by EMB R3.\",\"image_path\":\"https://s3.us-west-1.amazonaws.com/sanmateoprofileapp/icimes/66181939-e5ed-47f6-b3ba-cbaa690684ab.jpg\",\"latitude\":\"\",\"longitude\":\"\"},{\"description\":\"Facility uses Three(3)- Chambered Septic Tank\",\"image_path\":\"https://s3.us-west-1.amazonaws.com/sanmateoprofileapp/icimes/e1b51bb3-87e9-441e-a523-c2d1479d572e.jpg\",\"latitude\":\"\",\"longitude\":\"\"},{\"description\":\"Firm\\u0027s solid waste storage and Material Recovery Facility.\",\"image_path\":\"https://s3.us-west-1.amazonaws.com/sanmateoprofileapp/icimes/2b229dac-dffa-4a87-87dd-a8cb47d2a822.jpg\",\"latitude\":\"\",\"longitude\":\"\"},{\"description\":\"Firm\\u0027s 285 KVA genset\",\"image_path\":\"https://s3.us-west-1.amazonaws.com/sanmateoprofileapp/icimes/1252881f-3ccb-4da6-8ef5-baabf395ef2a.jpg\",\"latitude\":\"\",\"longitude\":\"\"},{\"description\":\"\",\"image_path\":\"https://s3.us-west-1.amazonaws.com/sanmateoprofileapp/icimes/2697b2c6-bbc4-4d63-b0db-284424e09f55.jpg\",\"latitude\":\"\",\"longitude\":\"\"},{\"description\":\"\",\"image_path\":\"https://s3.us-west-1.amazonaws.com/sanmateoprofileapp/icimes/95a6fe02-ed69-4443-b58d-e1baac90c9b0.jpg\",\"latitude\":\"\",\"longitude\":\"\"},{\"description\":\"HWG ID Application \",\"image_path\":\"https://s3.us-west-1.amazonaws.com/sanmateoprofileapp/icimes/c83e2439-5af2-40a0-a8b4-6f1960f1e68d.jpg\",\"latitude\":\"\",\"longitude\":\"\"},{\"description\":\"PTO APPLICATION \",\"image_path\":\"https://s3.us-west-1.amazonaws.com/sanmateoprofileapp/icimes/cb29754f-bc6f-40ba-b14a-e0bf7bac093c.jpg\",\"latitude\":\"\",\"longitude\":\"\"},{\"description\":\"PTO APPLICATION \",\"image_path\":\"https://s3.us-west-1.amazonaws.com/sanmateoprofileapp/icimes/c8cc033a-e410-4bf7-9aa0-c7494815bfdb.jpg\",\"latitude\":\"\",\"longitude\":\"\"}]', NULL, NULL, NULL, NULL, 'pending', 82, NULL, NULL, '[]', 1, NULL, NULL, NULL, NULL, '{\"status\":\"saved\",\"user\":\"82\",\"comment\":\"Submitted\",\"date\":\"2022-09-20 11:47:02\"},{\"status\":\"pending\",\"user\":\"82\",\"comment\":\"Submitted\",\"date\":\"2022-09-20 13:42:16\"}', '2022-09-21 01:43:11', '2022-09-20 03:47:02');

-- --------------------------------------------------------

--
-- Table structure for table `icir_permits`
--

CREATE TABLE `icir_permits` (
  `id` int(11) NOT NULL,
  `icir_id` int(11) DEFAULT NULL,
  `permit_id` int(11) DEFAULT NULL,
  `permit_name` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `date_issue` date DEFAULT NULL,
  `expiry_date` date DEFAULT NULL,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `icir_permits`
--

INSERT INTO `icir_permits` (`id`, `icir_id`, `permit_id`, `permit_name`, `date_issue`, `expiry_date`, `date_created`) VALUES
(42, 5, 4, 'N/A', '0000-00-00', '0000-00-00', '2022-10-16 12:22:49'),
(43, 5, 5, 'N/A', '0000-00-00', '0000-00-00', '2022-10-16 12:22:49'),
(44, 5, 1, 'ECC-R03-0912-0249', '2010-02-03', '0000-00-00', '2022-10-16 12:22:49'),
(45, 5, 8, 'N/A', '0000-00-00', '0000-00-00', '2022-10-16 12:22:49'),
(46, 5, 9, 'N/A', '0000-00-00', '0000-00-00', '2022-10-16 12:22:49'),
(47, 5, 7, 'N/A', '0000-00-00', '0000-00-00', '2022-10-16 12:22:49'),
(48, 5, 13, 'N/A', '0000-00-00', '0000-00-00', '2022-10-16 12:22:49'),
(49, 5, 6, 'N/A', '0000-00-00', '0000-00-00', '2022-10-16 12:22:49'),
(50, 5, 11, 'N/A', '0000-00-00', '0000-00-00', '2022-10-16 12:22:49'),
(51, 5, 10, 'N/A', '0000-00-00', '0000-00-00', '2022-10-16 12:22:49'),
(52, 5, 12, 'N/A', '0000-00-00', '0000-00-00', '2022-10-16 12:22:49'),
(121, 2, 4, 'Application No. 33621', '0000-00-00', '0000-00-00', '2022-10-16 12:22:49'),
(122, 2, 12, 'Application No. 117257', '0000-00-00', '0000-00-00', '2022-10-16 12:22:49'),
(123, 2, 13, 'N/A', '0000-00-00', '0000-00-00', '2022-10-16 12:22:49'),
(124, 2, 11, 'PTO-OL-R03-2021-01701', '2021-03-19', '2026-03-19', '2022-10-16 12:22:49'),
(125, 2, 1, 'R03-1502-0059', '2015-02-12', '0000-00-00', '2022-10-16 12:22:49'),
(142, 4, 4, 'None', '0000-00-00', '0000-00-00', '2022-10-16 12:22:49'),
(143, 4, 11, 'None', '0000-00-00', '0000-00-00', '2022-10-16 12:22:49'),
(144, 4, 12, 'None', '0000-00-00', '0000-00-00', '2022-10-16 12:22:49'),
(145, 4, 1, 'ECC-OL-R03-2019-0323', '2019-07-11', '0000-00-00', '2022-10-16 12:22:49'),
(209, 7, 5, 'N/A', '0000-00-00', '0000-00-00', '2022-10-16 12:22:49'),
(210, 7, 8, 'N/A', '0000-00-00', '0000-00-00', '2022-10-16 12:22:49'),
(211, 7, 11, 'POA-16B-03PA-1786', '2016-07-03', '2017-07-03', '2022-10-16 12:22:49'),
(212, 7, 7, 'N/A', '0000-00-00', '0000-00-00', '2022-10-16 12:22:49'),
(213, 7, 6, 'N/A', '0000-00-00', '0000-00-00', '2022-10-16 12:22:49'),
(214, 7, 9, 'None', '0000-00-00', '0000-00-00', '2022-10-16 12:22:49'),
(215, 7, 1, 'R03-PA0212-23-127-116A', '2003-01-23', '0000-00-00', '2022-10-16 12:22:49'),
(216, 7, 12, 'DP-16B-03PA-1786-R', '2016-03-07', '2017-03-07', '2022-10-16 12:22:49'),
(217, 7, 13, 'None', '0000-00-00', '0000-00-00', '2022-10-16 12:22:49'),
(218, 7, 10, 'None', '0000-00-00', '0000-00-00', '2022-10-16 12:22:49'),
(219, 7, 4, 'GR-03-54-1003', '2014-03-11', '0000-00-00', '2022-10-16 12:22:49'),
(275, 6, 10, 'N/A', '0000-00-00', '0000-00-00', '2022-10-16 12:22:49'),
(276, 6, 13, 'N/A', '0000-00-00', '0000-00-00', '2022-10-16 12:22:49'),
(277, 6, 5, 'N/A', '0000-00-00', '0000-00-00', '2022-10-16 12:22:49'),
(278, 6, 4, 'GR-03-54-0522', '2011-09-22', '0000-00-00', '2022-10-16 12:22:49'),
(279, 6, 11, 'POA-15E-032PA-1433', '2015-04-30', '2016-04-30', '2022-10-16 12:22:49'),
(280, 6, 1, 'R3-0903-119-1213', '2009-04-30', '0000-00-00', '2022-10-16 12:22:49'),
(281, 6, 7, 'N/A', '0000-00-00', '0000-00-00', '2022-10-16 12:22:49'),
(282, 6, 6, 'N/A', '0000-00-00', '0000-00-00', '2022-10-16 12:22:49'),
(283, 6, 8, 'N/A', '0000-00-00', '0000-00-00', '2022-10-16 12:22:49'),
(284, 6, 12, 'DP-15E-03PA-1433', '2015-04-30', '2016-04-30', '2022-10-16 12:22:49'),
(285, 6, 9, 'N/A', '0000-00-00', '0000-00-00', '2022-10-16 12:22:49'),
(286, 8, 5, 'N/A', '0000-00-00', '0000-00-00', '2022-10-16 12:22:49'),
(287, 8, 8, 'N/A', '0000-00-00', '0000-00-00', '2022-10-16 12:22:49'),
(288, 8, 7, 'N/A', '0000-00-00', '0000-00-00', '2022-10-16 12:22:49'),
(289, 8, 6, 'N/A', '0000-00-00', '0000-00-00', '2022-10-16 12:22:49'),
(290, 8, 12, 'DP-R03-22-02908', '2022-04-12', '0000-00-00', '2022-10-16 12:22:49'),
(291, 8, 13, 'With MOA with Metro Clark', '0000-00-00', '0000-00-00', '2022-10-16 12:22:49'),
(292, 8, 11, 'Application No. 108937', '0000-00-00', '0000-00-00', '2022-10-16 12:22:49'),
(293, 8, 4, 'OL-GR-R3-54-012310', '2020-12-17', '0000-00-00', '2022-10-16 12:22:49'),
(294, 8, 9, 'N/A', '0000-00-00', '0000-00-00', '2022-10-16 12:22:49'),
(295, 8, 1, '03PA-0509-20-446-120A', '2020-12-17', '0000-00-00', '2022-10-16 12:22:49'),
(296, 8, 10, 'N/A', '0000-00-00', '0000-00-00', '2022-10-16 12:22:49'),
(307, 9, 5, 'N/A', '0000-00-00', '0000-00-00', '2022-10-16 12:22:49'),
(308, 9, 7, 'N/A', '0000-00-00', '0000-00-00', '2022-10-16 12:22:49'),
(309, 9, 11, 'PTO-OL-R03-2021-02452', '2021-04-24', '2026-04-24', '2022-10-16 12:22:49'),
(310, 9, 4, 'Application no. 33639', '0000-00-00', '0000-00-00', '2022-10-16 12:22:49'),
(311, 9, 9, 'N/A', '0000-00-00', '0000-00-00', '2022-10-16 12:22:49'),
(312, 9, 12, 'None', '0000-00-00', '0000-00-00', '2022-10-16 12:22:49'),
(313, 9, 1, 'R03-10222018-4676', '2018-10-31', '0000-00-00', '2022-10-16 12:22:49'),
(314, 9, 10, 'N/A', '0000-00-00', '0000-00-00', '2022-10-16 12:22:49'),
(315, 9, 8, 'N/A', '0000-00-00', '0000-00-00', '2022-10-16 12:22:49'),
(316, 9, 6, 'N/A', '0000-00-00', '0000-00-00', '2022-10-16 12:22:49'),
(317, 1, 8, 'None', '0000-00-00', '0000-00-00', '2022-10-16 12:22:49'),
(318, 1, 10, 'None', '0000-00-00', '0000-00-00', '2022-10-16 12:22:49'),
(319, 1, 5, 'None', '0000-00-00', '0000-00-00', '2022-10-16 12:22:49'),
(320, 1, 11, 'None', '0000-00-00', '0000-00-00', '2022-10-16 12:22:49'),
(321, 1, 7, 'None', '0000-00-00', '0000-00-00', '2022-10-16 12:22:49'),
(322, 1, 9, 'None', '0000-00-00', '0000-00-00', '2022-10-16 12:22:49'),
(323, 1, 6, 'None', '0000-00-00', '0000-00-00', '2022-10-16 12:22:49'),
(324, 1, 1, 'ECC R03 1001 0006', '2010-01-12', '0000-00-00', '2022-10-16 12:22:49'),
(325, 1, 12, 'None', '0000-00-00', '0000-00-00', '2022-10-16 12:22:49'),
(326, 1, 4, 'None', '0000-00-00', '0000-00-00', '2022-10-16 12:22:49'),
(327, 1, 13, 'None', '0000-00-00', '0000-00-00', '2022-10-16 12:22:49'),
(343, 10, 13, 'N/A', '0000-00-00', '0000-00-00', '2022-10-16 12:22:49'),
(344, 10, 1, 'CNC-OL-R03-2016-06-06746', '2016-06-07', '0000-00-00', '2022-10-16 12:22:49'),
(345, 10, 12, 'None', '0000-00-00', '0000-00-00', '2022-10-16 12:22:49'),
(346, 10, 4, 'Application No. 109772', '0000-00-00', '0000-00-00', '2022-10-16 12:22:49'),
(347, 10, 11, 'Application no.  126521', '0000-00-00', '0000-00-00', '2022-10-16 12:22:49'),
(352, 3, 12, 'DP-16H-03TA-006-R', '2017-02-06', '2017-08-30', '2022-10-16 12:22:49'),
(353, 3, 1, 'III-9510-119-122A', '2015-04-10', '0000-00-00', '2022-10-16 12:22:49'),
(354, 3, 4, 'GR-03-69-0321', '2012-04-18', '0000-00-00', '2022-10-16 12:22:49'),
(355, 3, 11, 'POA-19H-03TA-006', '2019-06-11', '2020-08-30', '2022-10-16 12:22:49');

-- --------------------------------------------------------

--
-- Table structure for table `icir_summary_compliance`
--

CREATE TABLE `icir_summary_compliance` (
  `id` int(11) NOT NULL,
  `icir_id` int(11) NOT NULL,
  `table_content` text COLLATE utf8_unicode_ci NOT NULL,
  `remarks_quarter` int(11) DEFAULT NULL,
  `ra6969_registration` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `ra6969_amount` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `ra6969_permittransport_refno` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `ra6969_registrationtransport_name` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `ra6969_registrationtransport_refno` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `ra6969_registrationtreaters_name` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `ra6969_registrationtreaters_refno` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `ra6969_manifestsystem_refno` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `ra6969_certtreament_refno` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `ra8749_cga_conducted` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `ra9275_dischargepermit_point` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `ra9275_dischargepermit_volume` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `ra9275_dischargepermit_loading` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `ra9275_nodischargepermit` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `ra9275_septage_provider` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `ra9275_septage_order` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `ra9275_septage_date` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `ra9275_septage_volume` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `ra9275_watersupply_provided` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `ra9275_watersupply_provided_wd` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `ra9275_watersupply_consumption` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `ra9003_segregation_amount` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `ra9003_segregation_collected` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `ra9003_segregation_collected_contractor` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `ra9003_segregation_collected_amount` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `ra9003_segregation_facility_amount` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `ra9003_disposal_amount` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `smreport_quarter_lastsubmit` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `smreport_quarter_failedsubmit` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `smreport_submission_semiannual` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `date_updated` datetime NOT NULL,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `icir_summary_compliance`
--

INSERT INTO `icir_summary_compliance` (`id`, `icir_id`, `table_content`, `remarks_quarter`, `ra6969_registration`, `ra6969_amount`, `ra6969_permittransport_refno`, `ra6969_registrationtransport_name`, `ra6969_registrationtransport_refno`, `ra6969_registrationtreaters_name`, `ra6969_registrationtreaters_refno`, `ra6969_manifestsystem_refno`, `ra6969_certtreament_refno`, `ra8749_cga_conducted`, `ra9275_dischargepermit_point`, `ra9275_dischargepermit_volume`, `ra9275_dischargepermit_loading`, `ra9275_nodischargepermit`, `ra9275_septage_provider`, `ra9275_septage_order`, `ra9275_septage_date`, `ra9275_septage_volume`, `ra9275_watersupply_provided`, `ra9275_watersupply_provided_wd`, `ra9275_watersupply_consumption`, `ra9003_segregation_amount`, `ra9003_segregation_collected`, `ra9003_segregation_collected_contractor`, `ra9003_segregation_collected_amount`, `ra9003_segregation_facility_amount`, `ra9003_disposal_amount`, `smreport_quarter_lastsubmit`, `smreport_quarter_failedsubmit`, `smreport_submission_semiannual`, `date_updated`, `date_created`) VALUES
(1, 1, '[{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"Not operational \",\"requirements_id\":\"\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"6\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"7\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"8\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"9\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"10\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"11\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"12\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"13\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"14\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"15\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"16\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"17\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"18\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"19\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"20\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"21\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"22\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"23\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"24\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"25\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"26\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"27\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"28\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"29\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"30\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"31\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"32\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"33\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"34\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"35\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"36\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"37\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"38\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"39\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"40\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"41\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"42\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"43\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"44\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"45\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"46\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"47\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"48\",\"requirements_name\":\"\"}]', NULL, 'null', '{\"list\":[]}', '', '', '', '', '', '', '', ',,', '', '', '', '0,0,0,0', '', '', '', '', '', '', '', '', '', '', NULL, '', NULL, '', '0,0,0,0', NULL, '2022-09-20 00:22:48', '2022-10-16 12:22:49'),
(2, 2, '[{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"\",\"requirements_name\":\"Secure Permit to Operate Air Pollution Source and Control Installations (APSCI)\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"\",\"requirements_name\":\"Designate a Pollution Control Officer\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"\",\"requirements_name\":\"Submit its Self-Monitoring Report\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"\",\"requirements_name\":\"Submission of CMR\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"\",\"requirements_name\":\"Register as a Hazardous Waste Generator\"},{\"compliant\":\"2\",\"condition_id\":\"\",\"remarks\":\"Application 117257\",\"requirements_id\":\"\",\"requirements_name\":\"Secure Discharge Permit for its Water Pollution Source and Control Facilities (WPSCF)\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"6\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"7\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"8\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"9\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"10\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"11\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"12\",\"requirements_name\":\"\"},{\"compliant\":\"2\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"13\",\"requirements_name\":\"\"},{\"compliant\":\"2\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"14\",\"requirements_name\":\"\"},{\"compliant\":\"2\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"15\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"16\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"17\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"18\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"19\",\"requirements_name\":\"\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"20\",\"requirements_name\":\"\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"20KW Genset (Denyo)\",\"requirements_id\":\"21\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"22\",\"requirements_name\":\"\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"23\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"24\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"25\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"26\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"27\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"28\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"Exempted \",\"requirements_id\":\"29\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"Exempted\",\"requirements_id\":\"30\",\"requirements_name\":\"\"},{\"compliant\":\"2\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"31\",\"requirements_name\":\"\"},{\"compliant\":\"2\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"32\",\"requirements_name\":\"\"},{\"compliant\":\"2\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"33\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"34\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"35\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"36\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"37\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"38\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"39\",\"requirements_name\":\"\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"40\",\"requirements_name\":\"\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"41\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"42\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"43\",\"requirements_name\":\"\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"44\",\"requirements_name\":\"\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"45\",\"requirements_name\":\"\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"46\",\"requirements_name\":\"\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"Submitted last July 16, 2022\",\"requirements_id\":\"47\",\"requirements_name\":\"\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"48\",\"requirements_name\":\"\"}]', NULL, 'null', '{\"list\":[]}', '', '', '', '', '', '', '', ',,', '', '', '', '1,0,0,0', '', '', '', '', '', '', '', '', '', '', NULL, '', NULL, 'Quarter 2', '0,0,0,0', NULL, '2022-09-14 08:26:26', '2022-10-16 12:22:49'),
(3, 3, '[{\"compliant\":\"2\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"\",\"requirements_name\":\"Secure Permit to Operate Air Pollution Source and Control Installations (APSCI)\"},{\"compliant\":\"2\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"\",\"requirements_name\":\"Secure Discharge Permit for its Water Pollution Source and Control Facilities (WPSCF)\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"\",\"requirements_name\":\"Designate a Pollution Control Officer\"},{\"compliant\":\"2\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"\",\"requirements_name\":\"Submit its Self-Monitoring Report\"},{\"compliant\":\"2\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"\",\"requirements_name\":\"Submission of CMR\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"\",\"requirements_name\":\"Register as a Hazardous Waste Generator\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"6\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"7\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"8\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"9\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"10\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"11\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"12\",\"requirements_name\":\"\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"disinfectant containers, lead acid batteries,  blf\",\"requirements_id\":\"13\",\"requirements_name\":\"\"},{\"compliant\":\"2\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"14\",\"requirements_name\":\"\"},{\"compliant\":\"2\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"15\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"16\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"17\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"18\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"19\",\"requirements_name\":\"\"},{\"compliant\":\"2\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"20\",\"requirements_name\":\"\"},{\"compliant\":\"2\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"21\",\"requirements_name\":\"\"},{\"compliant\":\"2\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"22\",\"requirements_name\":\"\"},{\"compliant\":\"2\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"23\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"24\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"25\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"26\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"27\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"28\",\"requirements_name\":\"\"},{\"compliant\":\"2\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"29\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"30\",\"requirements_name\":\"\"},{\"compliant\":\"2\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"31\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"32\",\"requirements_name\":\"\"},{\"compliant\":\"2\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"33\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"34\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"35\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"36\",\"requirements_name\":\"\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"37\",\"requirements_name\":\"\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"38\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"39\",\"requirements_name\":\"\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"40\",\"requirements_name\":\"\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"Loui saura\",\"requirements_id\":\"41\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"42\",\"requirements_name\":\"\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"43\",\"requirements_name\":\"\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"44\",\"requirements_name\":\"\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"45\",\"requirements_name\":\"\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"46\",\"requirements_name\":\"\"},{\"compliant\":\"2\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"47\",\"requirements_name\":\"\"},{\"compliant\":\"2\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"48\",\"requirements_name\":\"\"}]', NULL, 'null', '{\"list\":[{\"amount\":\"\\n\",\"type\":\"M507\",\"unit\":\"\"},{\"amount\":\"\",\"type\":\"D407\",\"unit\":\"\"},{\"amount\":\"\",\"type\":\"I101\",\"unit\":\"\"}]}', '', '', '', '', '', '', '', ',,', '', '', '', '0,1,0,0', '', '', '', '', '', '', '', '', 'maximum of 9drums per day 200L / drum', '', NULL, '', NULL, '', '0,1,0,0', NULL, '2022-09-30 03:10:17', '2022-10-16 12:22:49'),
(4, 4, '[{\"compliant\":\"2\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"\",\"requirements_name\":\"Secure Permit to Operate Air Pollution Source and Control Installations (APSCI)\"},{\"compliant\":\"2\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"\",\"requirements_name\":\"Secure Discharge Permit for its Water Pollution Source and Control Facilities (WPSCF)\"},{\"compliant\":\"2\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"\",\"requirements_name\":\"Designate a Pollution Control Officer\"},{\"compliant\":\"2\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"\",\"requirements_name\":\"Submit its Self-Monitoring Report\"},{\"compliant\":\"2\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"\",\"requirements_name\":\"Register as a Hazardous Waste Generator\"},{\"compliant\":\"2\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"6\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"7\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"8\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"9\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"10\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"11\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"12\",\"requirements_name\":\"\"},{\"compliant\":\"2\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"13\",\"requirements_name\":\"\"},{\"compliant\":\"2\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"14\",\"requirements_name\":\"\"},{\"compliant\":\"2\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"15\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"16\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"17\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"18\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"19\",\"requirements_name\":\"\"},{\"compliant\":\"2\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"20\",\"requirements_name\":\"\"},{\"compliant\":\"2\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"21\",\"requirements_name\":\"\"},{\"compliant\":\"2\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"22\",\"requirements_name\":\"\"},{\"compliant\":\"2\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"23\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"24\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"25\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"26\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"27\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"28\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"29\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"30\",\"requirements_name\":\"\"},{\"compliant\":\"2\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"31\",\"requirements_name\":\"\"},{\"compliant\":\"2\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"32\",\"requirements_name\":\"\"},{\"compliant\":\"2\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"33\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"34\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"35\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"36\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"37\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"38\",\"requirements_name\":\"\"},{\"compliant\":\"2\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"39\",\"requirements_name\":\"\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"40\",\"requirements_name\":\"\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"LGU\",\"requirements_id\":\"41\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"42\",\"requirements_name\":\"\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"43\",\"requirements_name\":\"\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"44\",\"requirements_name\":\"\"},{\"compliant\":\"2\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"45\",\"requirements_name\":\"\"},{\"compliant\":\"2\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"46\",\"requirements_name\":\"\"},{\"compliant\":\"2\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"47\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"48\",\"requirements_name\":\"\"}]', NULL, 'null', '{\"list\":[]}', '', '', '', '', '', '', '', ',,', '', '', '', '1,0,0,0', '', '', '', '', '', '', '', '', '', '', NULL, '', NULL, '', '1,1,1,1', NULL, '2022-09-16 02:58:59', '2022-10-16 12:22:49'),
(5, 5, '[{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"\",\"requirements_name\":\"Secure Permit to Operate Air Pollution Source and Control Installations (APSCI)\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"\",\"requirements_name\":\"Designate a Pollution Control Officer\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"\",\"requirements_name\":\"Submit its Self-Monitoring Report\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"\",\"requirements_name\":\"Submission of CMR\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"6\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"7\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"8\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"9\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"10\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"11\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"12\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"13\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"14\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"15\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"16\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"17\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"18\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"19\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"20\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"21\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"22\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"23\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"24\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"25\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"26\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"27\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"28\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"29\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"30\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"31\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"32\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"33\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"34\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"35\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"36\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"37\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"38\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"39\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"40\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"41\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"42\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"43\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"44\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"45\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"46\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"47\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"48\",\"requirements_name\":\"\"}]', NULL, 'null', '{\"list\":[]}', '', '', '', '', '', '', '', ',,', '', '', '', '0,0,0,0', '', '', '', '', '', '', '', '', '', '', NULL, '', NULL, '', '0,0,0,0', NULL, '2022-09-07 07:36:04', '2022-10-16 12:22:49'),
(6, 6, '[{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"\",\"requirements_name\":\"Secure Discharge Permit for its Water Pollution Source and Control Facilities (WPSCF)\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"\",\"requirements_name\":\"Designate a Pollution Control Officer\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"\",\"requirements_name\":\"Submit its Self-Monitoring Report\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"\",\"requirements_name\":\"Submission of CMR\"},{\"compliant\":\"0\",\"condition_id\":\"3\",\"remarks\":\"\",\"requirements_id\":\"\",\"requirements_name\":\"No waste shall be burned in the area\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"\",\"requirements_name\":\"Mortality pit shall be provided with lijing\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"6\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"7\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"8\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"9\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"10\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"11\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"12\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"13\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"14\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"15\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"16\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"17\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"18\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"19\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"20\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"21\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"22\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"23\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"24\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"25\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"26\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"27\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"28\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"29\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"30\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"31\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"32\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"33\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"34\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"35\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"36\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"37\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"38\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"39\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"40\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"41\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"42\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"43\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"44\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"45\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"46\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"47\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"48\",\"requirements_name\":\"\"}]', NULL, 'REGISTERED Offline', '{\"list\":[]}', '', '', '', '', '', '', '', ',,', '', '', '', '0,0,0,0', '', '', '', '', '', '', '', '', '', '', NULL, '', NULL, '', '0,0,0,0', NULL, '2022-09-19 05:18:02', '2022-10-16 12:22:49'),
(7, 7, '[{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"The firm is no longer operational.\",\"requirements_id\":\"\",\"requirements_name\":\"Secure Permit to Operate Air Pollution Source and Control Installations (APSCI)\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"The firm is no longer operational.\",\"requirements_id\":\"\",\"requirements_name\":\"Secure Discharge Permit for its Water Pollution Source and Control Facilities (WPSCF)\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"The firm is no longer operational.\",\"requirements_id\":\"\",\"requirements_name\":\"Designate a Pollution Control Officer\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"The firm is no longer operational.\",\"requirements_id\":\"\",\"requirements_name\":\"Submit its Self-Monitoring Report\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"The firm is no longer operational.\",\"requirements_id\":\"\",\"requirements_name\":\"Register as a Hazardous Waste Generator\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"6\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"7\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"8\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"9\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"10\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"11\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"12\",\"requirements_name\":\"\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"The firm is no longer operational.\",\"requirements_id\":\"13\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"14\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"15\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"16\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"17\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"18\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"19\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"The firm is no longer operational.\",\"requirements_id\":\"20\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"21\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"22\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"23\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"24\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"25\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"26\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"27\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"28\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"29\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"30\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"The firm is no longer operational.\",\"requirements_id\":\"31\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"32\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"33\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"34\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"35\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"36\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"37\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"38\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"39\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"40\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"The firm is no longer operational.\",\"requirements_id\":\"41\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"42\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"43\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"44\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"45\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"46\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"The firm is no longer operational.\",\"requirements_id\":\"47\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"48\",\"requirements_name\":\"\"}]', NULL, 'REGISTERED Offline', '{\"list\":[]}', '', '', '', '', '', '', '', ',,', '', '', '', '0,0,0,0', '', '', '', '', '', '', '', '', '', '', NULL, '', NULL, '', '0,0,0,0', NULL, '2022-09-19 02:13:15', '2022-10-16 12:22:49');
INSERT INTO `icir_summary_compliance` (`id`, `icir_id`, `table_content`, `remarks_quarter`, `ra6969_registration`, `ra6969_amount`, `ra6969_permittransport_refno`, `ra6969_registrationtransport_name`, `ra6969_registrationtransport_refno`, `ra6969_registrationtreaters_name`, `ra6969_registrationtreaters_refno`, `ra6969_manifestsystem_refno`, `ra6969_certtreament_refno`, `ra8749_cga_conducted`, `ra9275_dischargepermit_point`, `ra9275_dischargepermit_volume`, `ra9275_dischargepermit_loading`, `ra9275_nodischargepermit`, `ra9275_septage_provider`, `ra9275_septage_order`, `ra9275_septage_date`, `ra9275_septage_volume`, `ra9275_watersupply_provided`, `ra9275_watersupply_provided_wd`, `ra9275_watersupply_consumption`, `ra9003_segregation_amount`, `ra9003_segregation_collected`, `ra9003_segregation_collected_contractor`, `ra9003_segregation_collected_amount`, `ra9003_segregation_facility_amount`, `ra9003_disposal_amount`, `smreport_quarter_lastsubmit`, `smreport_quarter_failedsubmit`, `smreport_submission_semiannual`, `date_updated`, `date_created`) VALUES
(8, 8, '[{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"With on-process application\",\"requirements_id\":\"\",\"requirements_name\":\"Secure Permit to Operate Air Pollution Source and Control Installations (APSCI)\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"\",\"requirements_name\":\"Secure Discharge Permit for its Water Pollution Source and Control Facilities (WPSCF)\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"\",\"requirements_name\":\"Designate a Pollution Control Officer\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"\",\"requirements_name\":\"Submit its Self-Monitoring Report\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"\",\"requirements_name\":\"Register as a Hazardous Waste Generator\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"6\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"7\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"8\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"9\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"10\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"11\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"12\",\"requirements_name\":\"\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"13\",\"requirements_name\":\"\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"14\",\"requirements_name\":\"\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"15\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"16\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"17\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"18\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"19\",\"requirements_name\":\"\"},{\"compliant\":\"2\",\"condition_id\":\"\",\"remarks\":\"With on-process application\",\"requirements_id\":\"20\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"60 KW diesel generator set, 2 HP coal-fired boiler, pulper machine, fiberizer, chest machine, conveyor, turbo machine, vibrator screen, pressure screen machine\",\"requirements_id\":\"21\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"22\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"23\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"24\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"25\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"26\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"27\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"28\",\"requirements_name\":\"\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"Results of the stack emission sampling dated Mar-29-2021 by Pure Jjem was reported to be within the limits.\",\"requirements_id\":\"29\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"30\",\"requirements_name\":\"\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"31\",\"requirements_name\":\"\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"32\",\"requirements_name\":\"\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"33\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"34\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"35\",\"requirements_name\":\"\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"36\",\"requirements_name\":\"\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"ROLA for the effluent samples collected from the firm dated Jun-1-2022 was reported within the standards by Echem.\",\"requirements_id\":\"37\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"38\",\"requirements_name\":\"\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"39\",\"requirements_name\":\"\"},{\"compliant\":\"2\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"40\",\"requirements_name\":\"\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"Metro Clark\",\"requirements_id\":\"41\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"42\",\"requirements_name\":\"\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"43\",\"requirements_name\":\"\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"44\",\"requirements_name\":\"\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"45\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"46\",\"requirements_name\":\"\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"47\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"48\",\"requirements_name\":\"\"}]', NULL, 'REGISTERED Online', '{\"list\":[{\"amount\":\"27\",\"type\":\"I101\",\"unit\":\"liter\"},{\"amount\":\"20\",\"type\":\"D407\",\"unit\":\"piece\"},{\"amount\":\"0.5\",\"type\":\"I104\",\"unit\":\"ton\"}]}', '', '', '', '', '', '', '', ',,', 'Lourdes Creek leading to Sto. Tomas River', '36.5 cu.m/day', '', '0,0,0,0', '', '', '', '', '', '', '', '', '1 bin/quarter', '1 bin/quarter', NULL, '12 bins/quarter', NULL, 'Quarter 2', '0,0,0,0', NULL, '2022-09-19 05:46:56', '2022-10-16 12:22:49'),
(9, 9, '[{\"compliant\":\"1\",\"condition_id\":\"4\",\"remarks\":\"With valid PTO APSCI\",\"requirements_id\":\"\",\"requirements_name\":\"Secure Permit to Operate Air Pollution Source and Control Installations (APSCI)\"},{\"compliant\":\"2\",\"condition_id\":\"4\",\"remarks\":\"No Discharge Permit\",\"requirements_id\":\"\",\"requirements_name\":\"Secure Discharge Permit for its Water Pollution Source and Control Facilities (WPSCF)\"},{\"compliant\":\"1\",\"condition_id\":\"4\",\"remarks\":\"With designated PCO\",\"requirements_id\":\"\",\"requirements_name\":\"Designate a Pollution Control Officer\"},{\"compliant\":\"1\",\"condition_id\":\"4\",\"remarks\":\"With submission of SMR for Q2\",\"requirements_id\":\"\",\"requirements_name\":\"Submit its Self-Monitoring Report\"},{\"compliant\":\"0\",\"condition_id\":\"4\",\"remarks\":\"\",\"requirements_id\":\"\",\"requirements_name\":\"Submission of CMR\"},{\"compliant\":\"1\",\"condition_id\":\"4\",\"remarks\":\"On-process application\",\"requirements_id\":\"\",\"requirements_name\":\"Register as a Hazardous Waste Generator\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"6\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"7\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"8\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"9\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"10\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"11\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"12\",\"requirements_name\":\"\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"13\",\"requirements_name\":\"\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"14\",\"requirements_name\":\"\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"15\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"16\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"17\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"18\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"19\",\"requirements_name\":\"\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"16 kW diesel generator set, 3 UGTs with capacity of 64,000 L\",\"requirements_id\":\"20\",\"requirements_name\":\"\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"21\",\"requirements_name\":\"\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"22\",\"requirements_name\":\"\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"23\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"24\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"25\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"26\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"27\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"28\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"29\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"30\",\"requirements_name\":\"\"},{\"compliant\":\"2\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"31\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"32\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"33\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"34\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"35\",\"requirements_name\":\"\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"36\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"37\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"38\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"39\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"40\",\"requirements_name\":\"\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"LGU\",\"requirements_id\":\"41\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"42\",\"requirements_name\":\"\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"43\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"44\",\"requirements_name\":\"\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"45\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"46\",\"requirements_name\":\"\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"47\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"48\",\"requirements_name\":\"\"}]', NULL, 'null', '{\"list\":[]}', '', '', '', '', '', '', '', ',,', '', '', '', '1,0,0,0', '', '', '', '', '', '', '', '', '6 sacks/quarter', '6 sacks/quarter', NULL, '12 sacks/quarter', NULL, 'Quarter 2', '0,0,0,0', NULL, '2022-09-19 07:28:47', '2022-10-16 12:22:49'),
(10, 10, '[{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"6\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"7\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"8\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"9\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"10\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"11\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"12\",\"requirements_name\":\"\"},{\"compliant\":\"2\",\"condition_id\":\"\",\"remarks\":\"Application No. 109772\",\"requirements_id\":\"13\",\"requirements_name\":\"\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"14\",\"requirements_name\":\"\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"D407, D402, D406, I101, I104\",\"requirements_id\":\"15\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"16\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"17\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"18\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"19\",\"requirements_name\":\"\"},{\"compliant\":\"2\",\"condition_id\":\"\",\"remarks\":\"Application  No. 126521\",\"requirements_id\":\"20\",\"requirements_name\":\"\"},{\"compliant\":\"2\",\"condition_id\":\"\",\"remarks\":\"275 KW Genset\",\"requirements_id\":\"21\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"22\",\"requirements_name\":\"\"},{\"compliant\":\"2\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"23\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"24\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"25\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"26\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"27\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"28\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"29\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"30\",\"requirements_name\":\"\"},{\"compliant\":\"2\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"31\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"32\",\"requirements_name\":\"\"},{\"compliant\":\"2\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"33\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"34\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"35\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"36\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"37\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"38\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"39\",\"requirements_name\":\"\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"40\",\"requirements_name\":\"\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"41\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"42\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"43\",\"requirements_name\":\"\"},{\"compliant\":\"0\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"44\",\"requirements_name\":\"\"},{\"compliant\":\"2\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"45\",\"requirements_name\":\"\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"46\",\"requirements_name\":\"\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"Jul 20, 2022\",\"requirements_id\":\"47\",\"requirements_name\":\"\"},{\"compliant\":\"1\",\"condition_id\":\"\",\"remarks\":\"\",\"requirements_id\":\"48\",\"requirements_name\":\"\"}]', NULL, 'null', '{\"list\":[]}', '', '', '', '', '', '', '', ',,', '', '', '', '1,0,0,0', '', '', '', '', '', '', '', '', '', '', NULL, '', NULL, 'Quarter 2', '0,0,0,0', NULL, '2022-09-21 01:43:12', '2022-10-16 12:22:49');

-- --------------------------------------------------------

--
-- Table structure for table `municipality`
--

CREATE TABLE `municipality` (
  `id` int(11) NOT NULL,
  `province` int(11) NOT NULL,
  `municipality` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `district` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `datetimestamp` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `municipality`
--

INSERT INTO `municipality` (`id`, `province`, `municipality`, `district`, `datetimestamp`) VALUES
(1, 1, 'Baler', 'Aurora At-large District', '2022-10-16 12:22:49'),
(2, 1, 'Casiguran', 'Aurora At-large District', '2022-10-16 12:22:49'),
(3, 1, 'Dilasag', 'Aurora At-large District', '2022-10-16 12:22:49'),
(4, 1, 'Dinalungan', 'Aurora At-large District', '2022-10-16 12:22:49'),
(5, 1, 'Dingalan', 'Aurora At-large District', '2022-10-16 12:22:49'),
(6, 1, 'Dipaculao', 'Aurora At-large District', '2022-10-16 12:22:49'),
(7, 1, 'Maria Aurora', 'Aurora At-large District', '2022-10-16 12:22:49'),
(8, 1, 'San Luis', 'Aurora At-large District', '2022-10-16 12:22:49'),
(9, 2, 'Abucay', 'Bataan 1st District', '2022-10-16 12:22:49'),
(10, 2, 'Bagac', 'Bataan 3rd District', '2022-10-16 12:22:49'),
(11, 2, 'Balanga City', 'Bataan 2nd District', '2022-10-16 12:22:49'),
(12, 2, 'Dinalupihan', 'Bataan 3rd District', '2022-10-16 12:22:49'),
(13, 2, 'Hermosa', 'Bataan 1st District', '2022-10-16 12:22:49'),
(14, 2, 'Limay', 'Bataan 2nd District', '2022-10-16 12:22:49'),
(15, 2, 'Mariveles', 'Bataan 3rd District', '2022-10-16 12:22:49'),
(16, 2, 'Morong', 'Bataan 3rd District', '2022-10-16 12:22:49'),
(17, 2, 'Orani', 'Bataan 1st District', '2022-10-16 12:22:49'),
(18, 2, 'Orion', 'Bataan 2nd District', '2022-10-16 12:22:49'),
(19, 2, 'Pilar', 'Bataan 2nd District', '2022-10-16 12:22:49'),
(20, 2, 'Samal', 'Bataan 1st District', '2022-10-16 12:22:49'),
(21, 3, 'Angat', 'Bulacan 3rd District', '2022-10-16 12:22:49'),
(22, 3, 'Balagtas', 'Bulacan 2nd District', '2022-10-16 12:22:49'),
(23, 3, 'Baliuag', 'Bulacan 2nd District', '2022-10-16 12:22:49'),
(24, 3, 'Bocaue', 'Bulacan 2nd District', '2022-10-16 12:22:49'),
(25, 3, 'Bulakan', 'Bulacan 1st District', '2022-10-16 12:22:49'),
(26, 3, 'Bustos', 'Bulacan 2nd District', '2022-10-16 12:22:49'),
(27, 3, 'Calumpit', 'Bulacan 1st District', '2022-10-16 12:22:49'),
(28, 3, 'DoÃƒÂ±a Remedios Trinidad', 'Bulacan 3rd District', '2022-10-16 12:22:49'),
(29, 3, 'Guiguinto', 'Bulacan 2nd District', '2022-10-16 12:22:49'),
(30, 3, 'Hagonoy', 'Bulacan 1st District', '2022-10-16 12:22:49'),
(31, 3, 'Malolos', 'Bulacan 1st District', '2022-10-16 12:22:49'),
(32, 3, 'Marilao', 'Bulacan 4th District', '2022-10-16 12:22:49'),
(33, 3, 'Meycauayan', 'Bulacan 4th District', '2022-10-16 12:22:49'),
(34, 3, 'Norzagaray', 'Bulacan 3rd District', '2022-10-16 12:22:49'),
(35, 3, 'Obando', 'Bulacan 4th District', '2022-10-16 12:22:49'),
(36, 3, 'Pandi', 'Bulacan 2nd District', '2022-10-16 12:22:49'),
(37, 3, 'Paombong', 'Bulacan 1st District', '2022-10-16 12:22:49'),
(38, 3, 'Plaridel', 'Bulacan 2nd District', '2022-10-16 12:22:49'),
(39, 3, 'Pulilan', 'Bulacan 1st District', '2022-10-16 12:22:49'),
(40, 3, 'San Ildefonso', 'Bulacan 3rd District', '2022-10-16 12:22:49'),
(41, 3, 'San Jose Del Monte', 'San Jose Del Monte At-large District', '2022-10-16 12:22:49'),
(42, 3, 'San Miguel', 'Bulacan 3rd District', '2022-10-16 12:22:49'),
(43, 3, 'San Rafael', 'Bulacan 3rd District', '2022-10-16 12:22:49'),
(44, 3, 'Sta. Maria', 'Bulacan 4th District', '2022-10-16 12:22:49'),
(45, 4, 'Aliaga', 'Nueva Ecija 1st District', '2022-10-16 12:22:49'),
(46, 4, 'Bongabon', 'Nueva Ecija 3rd District', '2022-10-16 12:22:49'),
(47, 4, 'Cabanatuan City', 'Nueva Ecija 3rd District', '2022-10-16 12:22:49'),
(48, 4, 'Cabiao', 'Nueva Ecija 4th District', '2022-10-16 12:22:49'),
(49, 4, 'Carranglan', 'Nueva Ecija 2nd District', '2022-10-16 12:22:49'),
(50, 4, 'Cuyapo', 'Nueva Ecija 1st District', '2022-10-16 12:22:49'),
(51, 4, 'Gabaldon', 'Nueva Ecija 3rd District', '2022-10-16 12:22:49'),
(52, 4, 'Gapan City', 'Nueva Ecija 4th District', '2022-10-16 12:22:49'),
(53, 4, 'General Natividad', 'Nueva Ecija 3rd District', '2022-10-16 12:22:49'),
(54, 4, 'Gen. Tinio', 'Nueva Ecija 4th District', '2022-10-16 12:22:49'),
(55, 4, 'Guimba', 'Nueva Ecija 1st District', '2022-10-16 12:22:49'),
(56, 4, 'Jaen', 'Nueva Ecija 4th District', '2022-10-16 12:22:49'),
(57, 4, 'Laur', 'Nueva Ecija 3rd District', '2022-10-16 12:22:49'),
(58, 4, 'Licab', 'Nueva Ecija 1st District', '2022-10-16 12:22:49'),
(59, 4, 'Llanera', 'Nueva Ecija 2nd District', '2022-10-16 12:22:49'),
(60, 4, 'Lupao', 'Nueva Ecija 2nd District', '2022-10-16 12:22:49'),
(61, 4, 'Nampicuan', 'Nueva Ecija 1st District', '2022-10-16 12:22:49'),
(62, 4, 'Palayan City', 'Nueva Ecija 3rd District', '2022-10-16 12:22:49'),
(63, 4, 'Pantabangan', 'Nueva Ecija 2nd District', '2022-10-16 12:22:49'),
(64, 4, 'PeÃƒÂ±aranda', 'Nueva Ecija 4th District', '2022-10-16 12:22:49'),
(65, 4, 'Quezon', 'Nueva Ecija 1st District', '2022-10-16 12:22:49'),
(66, 4, 'Rizal', 'Nueva Ecija 2nd District', '2022-10-16 12:22:49'),
(67, 4, 'San Antonio', 'Nueva Ecija 4th District', '2022-10-16 12:22:49'),
(68, 4, 'San Isidro', 'Nueva Ecija 4th District', '2022-10-16 12:22:49'),
(69, 4, 'San Jose City', 'Nueva Ecija 2nd District', '2022-10-16 12:22:49'),
(70, 4, 'San Leonardo', 'Nueva Ecija 4th District', '2022-10-16 12:22:49'),
(71, 4, 'Science City of MuÃƒÂ±oz', 'Nueva Ecija 2nd District', '2022-10-16 12:22:49'),
(72, 4, 'Santa Rosa', 'Nueva Ecija 3rd District', '2022-10-16 12:22:49'),
(73, 4, 'Sto. Domingo', 'Nueva Ecija 1st District', '2022-10-16 12:22:49'),
(74, 4, 'Talavera', 'Nueva Ecija 1st District', '2022-10-16 12:22:49'),
(75, 4, 'Talugtug', 'Nueva Ecija 2nd District', '2022-10-16 12:22:49'),
(76, 4, 'Zaragoza', 'Nueva Ecija 1st District', '2022-10-16 12:22:49'),
(77, 5, 'Angeles City', 'Pampanga 1st District', '2022-10-16 12:22:49'),
(78, 5, 'Apalit', 'Pampanga 4th District', '2022-10-16 12:22:49'),
(79, 5, 'Arayat', 'Pampanga 3rd District', '2022-10-16 12:22:49'),
(80, 5, 'Bacolor', 'Pampanga 3rd District', '2022-10-16 12:22:49'),
(81, 5, 'Candaba', 'Pampanga 4th District', '2022-10-16 12:22:49'),
(82, 5, 'Florida Blanca', 'Pampanga 2nd District', '2022-10-16 12:22:49'),
(83, 5, 'Guagua', 'Pampanga 2nd District', '2022-10-16 12:22:49'),
(84, 5, 'Lubao', 'Pampanga 2nd District', '2022-10-16 12:22:49'),
(85, 5, 'Mabalacat City', 'Pampanga 1st District', '2022-10-16 12:22:49'),
(86, 5, 'Macabebe', 'Pampanga 4th District', '2022-10-16 12:22:49'),
(87, 5, 'Magalang', 'Pampanga 1st District', '2022-10-16 12:22:49'),
(88, 5, 'Masantol', 'Pampanga 4th District', '2022-10-16 12:22:49'),
(89, 5, 'Mexico', 'Pampanga 3rd District', '2022-10-16 12:22:49'),
(90, 5, 'Minalin', 'Pampanga 4th District', '2022-10-16 12:22:49'),
(91, 5, 'Porac', 'Pampanga 2nd District', '2022-10-16 12:22:49'),
(92, 5, 'City of San Fernando', 'Pampanga 3rd District', '2022-10-16 12:22:49'),
(93, 5, 'Sto. Tomas', 'Pampanga 4th District', '2022-10-16 12:22:49'),
(94, 5, 'Sasmuan', 'Pampanga 2nd District', '2022-10-16 12:22:49'),
(95, 5, 'Santa Ana', 'Pampanga 3rd District', '2022-10-16 12:22:49'),
(96, 5, 'Sta. Rita', 'Pampanga 2nd District', '2022-10-16 12:22:49'),
(97, 5, 'San Luis', 'Pampanga 4th District', '2022-10-16 12:22:49'),
(98, 5, 'San Simon', 'Pampanga 4th District', '2022-10-16 12:22:49'),
(99, 6, 'Anao', 'Tarlac 1st District', '2022-10-16 12:22:49'),
(100, 6, 'Bamban', 'Tarlac 3rd District', '2022-10-16 12:22:49'),
(101, 6, 'Camiling', 'Tarlac 1st District', '2022-10-16 12:22:49'),
(102, 6, 'Capas', 'Tarlac 3rd District', '2022-10-16 12:22:49'),
(103, 6, 'Concepcion', 'Tarlac 3rd District', '2022-10-16 12:22:49'),
(104, 6, 'Gerona', 'Tarlac 2nd District', '2022-10-16 12:22:49'),
(105, 6, 'La Paz', 'Tarlac 3rd District', '2022-10-16 12:22:49'),
(106, 6, 'Mayantoc', 'Tarlac 1st District', '2022-10-16 12:22:49'),
(107, 6, 'Moncada', 'Tarlac 1st District', '2022-10-16 12:22:49'),
(108, 6, 'Paniqui', 'Tarlac 1st District', '2022-10-16 12:22:49'),
(109, 6, 'Pura', 'Tarlac 1st District', '2022-10-16 12:22:49'),
(110, 6, 'Ramos', 'Tarlac 1st District', '2022-10-16 12:22:49'),
(111, 6, 'San Clemente', 'Tarlac 1st District', '2022-10-16 12:22:49'),
(112, 6, 'San Jose', 'Tarlac 2nd District', '2022-10-16 12:22:49'),
(113, 6, 'San Manuel', 'Tarlac 1st District', '2022-10-16 12:22:49'),
(114, 6, 'Santa Ignacia', 'Tarlac 1st District', '2022-10-16 12:22:49'),
(115, 6, 'Tarlac City', 'Tarlac 2nd District', '2022-10-16 12:22:49'),
(116, 6, 'Victoria', 'Tarlac 2nd District', '2022-10-16 12:22:49'),
(117, 7, 'Botolan', 'Zambales 2nd District', '2022-10-16 12:22:49'),
(118, 7, 'Cabangan', 'Zambales 2nd District', '2022-10-16 12:22:49'),
(119, 7, 'Candelaria', 'Zambales 2nd District', '2022-10-16 12:22:49'),
(120, 7, 'Castillejos', 'Zambales 1st District', '2022-10-16 12:22:49'),
(121, 7, 'Iba', 'Zambales 2nd District', '2022-10-16 12:22:49'),
(122, 7, 'Masinloc', 'Zambales 2nd District', '2022-10-16 12:22:49'),
(123, 7, 'Olongapo City', 'Zambales 1st District', '2022-10-16 12:22:49'),
(124, 7, 'Palauig', 'Zambales 2nd District', '2022-10-16 12:22:49'),
(125, 7, 'San Antonio', 'Zambales 2nd District', '2022-10-16 12:22:49'),
(126, 7, 'San Felipe', 'Zambales 2nd District', '2022-10-16 12:22:49'),
(127, 7, 'San Marcelino', 'Zambales 1st District', '2022-10-16 12:22:49'),
(128, 7, 'San Narciso', 'Zambales 2nd District', '2022-10-16 12:22:49'),
(129, 7, 'Sta. Cruz', 'Zambales 2nd District', '2022-10-16 12:22:49'),
(130, 7, 'Subic', 'Zambales 1st District', '2022-10-16 12:22:49'),
(131, 7, 'Subic Bay Freeport Zone', '', '2022-10-16 12:22:49'),
(132, 5, 'Floridablanca', '', '2022-10-16 12:22:49'),
(133, 7, 'Zambales', '', '2022-10-16 12:22:49');

-- --------------------------------------------------------

--
-- Table structure for table `nature_business_spec_subtype`
--

CREATE TABLE `nature_business_spec_subtype` (
  `id` int(11) NOT NULL,
  `type_id` int(11) DEFAULT NULL,
  `subtype_id` int(11) DEFAULT NULL,
  `specific_subtype_code` varchar(10) COLLATE utf8_unicode_ci DEFAULT NULL,
  `specific_subtype` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `nature_business_spec_subtype`
--

INSERT INTO `nature_business_spec_subtype` (`id`, `type_id`, `subtype_id`, `specific_subtype_code`, `specific_subtype`, `date_created`) VALUES
(1, 1, 3, '1.3.1', 'Petrochemical or petroleum-based projects', '2022-10-16 12:22:49'),
(2, 1, 3, '1.3.2', 'Refineries', '2022-10-16 12:22:49'),
(3, 1, 3, '1.3.3', 'Recycling of oil and other petroleum-based chemicals', '2022-10-16 12:22:49'),
(4, 1, 3, '1.3.4', 'LPG/LNG/CNG/similar product storage and refilling', '2022-10-16 12:22:49'),
(5, 1, 3, '1.3.5', 'Storage of petroleum, petrochemical or related products (including blending)', '2022-10-16 12:22:49'),
(6, 1, 3, '1.3.6', 'Refilling station projects/Gasoline station projects', '2022-10-16 12:22:49'),
(7, 1, 5, '1.5.1', 'Manufacturing, processing and/or use of substances included in the Priority Chemical List (PCL) and Chemical Control Order (CCO) per RA6969', '2022-10-16 12:22:49'),
(8, 1, 5, '1.5.2', 'Manufacture of agri-chemicals, industrial chemicals and othe substances not in the PCL or CCO', '2022-10-16 12:22:49'),
(9, 1, 5, '1.5.3', 'Manufacture of explosives, propellants and industrial gases', '2022-10-16 12:22:49'),
(10, 1, 5, '1.5.4', 'Pharmaceutical industries and manufacture of soap and detergents, health and beauty products, and other consumer products.', '2022-10-16 12:22:49'),
(11, 1, 5, '1.5.5', 'Surface coating industries (paints, pigments, varnishes, lacquers, anti-capacity fouling coating, printing inks)', '2022-10-16 12:22:49'),
(12, 1, 6, '1.6.1', 'Animal products processing (fish/meat processing, canning, slaughterhouses, etc) including other marine products, crabmeat etc.', '2022-10-16 12:22:49'),
(13, 1, 6, '1.6.2', 'Coconut processing plants (including production of other coconut based products)', '2022-10-16 12:22:49'),
(14, 1, 6, '1.6.3', 'Distillation and fermentation plants (eg. Bio-ethanol project)', '2022-10-16 12:22:49'),
(15, 1, 6, '1.6.4', 'Food preservation (eg. Drying, freezing) and similar methods from canning', '2022-10-16 12:22:49'),
(16, 1, 6, '1.6.5', 'Ice plant/processing', '2022-10-16 12:22:49'),
(17, 1, 6, '1.6.6', 'Agricultural processing including rice, corn, vegetables and other agricultural products', '2022-10-16 12:22:49'),
(18, 1, 6, '1.6.7', 'Rice/corn mill', '2022-10-16 12:22:49'),
(19, 1, 6, '1.6.8', 'Other types of food (and other  food by-products, additives, etc.) processing industries', '2022-10-16 12:22:49'),
(20, 1, 6, '1.6.9', 'Processing of dairy products', '2022-10-16 12:22:49'),
(21, 1, 6, '1.6.10', 'Sugar Mills', '2022-10-16 12:22:49'),
(22, 1, 7, '1.7.1', 'Leather and related industries', '2022-10-16 12:22:49'),
(23, 1, 7, '1.7.2', 'Textile, Wood, Rubber and fiber glass industries', '2022-10-16 12:22:49'),
(24, 1, 7, '1.7.3', 'Wood and Metal Furniture Assembly', '2022-10-16 12:22:49'),
(25, 1, 7, '1.7.4', 'Glass-based products manufacturing', '2022-10-16 12:22:49'),
(26, 1, 7, '1.7.5', 'Metal-based products manufacturing (including semiconductors, electronics)', '2022-10-16 12:22:49'),
(27, 1, 7, '1.7.6', 'Garment Manufacturing/Industries', '2022-10-16 12:22:49'),
(28, 1, 7, '1.7.7', 'Pulp and Paper Industries', '2022-10-16 12:22:49'),
(29, 1, 7, '1.7.8', 'Paper and plastic-based products', '2022-10-16 12:22:49'),
(30, 1, 7, '1.7.9', 'Car and Trucks assembly', '2022-10-16 12:22:49'),
(31, 1, 7, '1.7.10', 'Shipbuilding, boatbuilding and other marine vessel manufacturing/fabrication (including ship breaking and salvaging)', '2022-10-16 12:22:49'),
(32, 2, 8, '2.1.1', 'Coal mining', '2022-10-16 12:22:49'),
(33, 2, 8, '2.1.2', 'Extraction of metallic ores/minerals (on shore)', '2022-10-16 12:22:49'),
(34, 2, 8, '2.1.3', 'Extraction of non-metallic minerals', '2022-10-16 12:22:49'),
(35, 2, 8, '2.1.4', 'Extraction of Oil and Gas (Land-based)', '2022-10-16 12:22:49'),
(36, 2, 8, '2.1.5', 'Extraction of metallic and non-metallic minerals', '2022-10-16 12:22:49'),
(37, 2, 8, '2.1.6', 'Mineral Processing Projects', '2022-10-16 12:22:49'),
(38, 2, 9, '2.2.1', 'CBFRU; IFMA projects; TLA; PLTU; Other Forestry Projects; Forestry project co-managed with DENR', '2022-10-16 12:22:49'),
(39, 2, 9, '2.2.2', 'Wood Processing Projects', '2022-10-16 12:22:49'),
(40, 2, 9, '2.2.3', 'Intro of Exotic Fauna and Flora in Public and Private Forests', '2022-10-16 12:22:49'),
(41, 2, 9, '2.2.4', 'Grazing Projects', '2022-10-16 12:22:49'),
(42, 2, 9, '2.2.5', 'Wildlife Farming', '2022-10-16 12:22:49'),
(43, 2, 9, '2.2.6', 'Breeding/propagation of any Philippine threatened species, exotic species, or non-threathened/indigenous species', '2022-10-16 12:22:49'),
(44, 2, 9, '2.2.7', 'Livestock Animal Industries', '2022-10-16 12:22:49'),
(45, 2, 9, '2.2.8', 'Agriculture Industry', '2022-10-16 12:22:49'),
(46, 2, 10, '2.3.1', 'Fishery/Aquaculture Projects using fresh or brackish water', '2022-10-16 12:22:49'),
(47, 3, 11, '3.1.1', 'Dams (including those for irrigation, flood control, water sources', '2022-10-16 12:22:49'),
(48, 3, 11, '3.1.2', 'Irrigation Projects (distribution system only)', '2022-10-16 12:22:49'),
(49, 3, 11, '3.1.3', 'Water Supply Projects  (without dam)', '2022-10-16 12:22:49'),
(50, 3, 12, '3.2.1', 'Gas-fired Thermal Power Plants', '2022-10-16 12:22:49'),
(51, 3, 12, '3.2.2', 'Geothermal facilities', '2022-10-16 12:22:49'),
(52, 3, 12, '3.2.3', 'Hydropower facilities', '2022-10-16 12:22:49'),
(53, 3, 12, '3.2.4', 'Other thermal power plants (eg. Coal, diesel, bunker, etc.)', '2022-10-16 12:22:49'),
(54, 3, 12, '3.2.5', 'Power Barges', '2022-10-16 12:22:49'),
(55, 3, 12, '3.2.6', 'Fuel Cell', '2022-10-16 12:22:49'),
(56, 3, 12, '3.2.7', 'Renewable energy projects', '2022-10-16 12:22:49'),
(57, 3, 12, '3.2.8', 'Waste-to-energy - power projects', '2022-10-16 12:22:49'),
(58, 3, 12, '3.2.9', 'Waste-to-energy - biogas projects', '2022-10-16 12:22:49'),
(59, 3, 12, '3.2.10', 'Power transmission lines', '2022-10-16 12:22:49'),
(60, 3, 12, '3.2.11', 'Substation/switchyard', '2022-10-16 12:22:49'),
(61, 3, 14, '3.4.1', 'Roads, new construction', '2022-10-16 12:22:49'),
(62, 3, 14, '3.4.2', 'Roads, widening, rehabilitation and/or improvement', '2022-10-16 12:22:49'),
(63, 3, 14, '3.4.3', 'Bridges and viaducts (inc. elevated roads), new construction', '2022-10-16 12:22:49'),
(64, 3, 14, '3.4.4', 'Bridges and viaducts (inc. elevated roads),  rehabilitation and/or imprvement', '2022-10-16 12:22:49'),
(65, 3, 14, '3.4.5', 'Roads - flyover/cloverleaf/interchanges', '2022-10-16 12:22:49'),
(66, 3, 14, '3.4.6', 'Pedestrain passages', '2022-10-16 12:22:49'),
(67, 3, 14, '3.4.7', 'Tunnels and sub-grade roads and railways', '2022-10-16 12:22:49'),
(68, 3, 14, '3.4.8', 'On-grade railway system', '2022-10-16 12:22:49'),
(69, 3, 15, '3.5.1', 'Airports', '2022-10-16 12:22:49'),
(70, 3, 15, '3.5.2', 'Land transport terminal', '2022-10-16 12:22:49'),
(71, 3, 15, '3.5.3', 'Sea port, causeways, and harbors', '2022-10-16 12:22:49'),
(72, 3, 16, '3.6.1', 'Commercial [Business centers with residential units (mixed use), malls, supermarkets, public markets]', '2022-10-16 12:22:49'),
(73, 3, 16, '3.6.2', 'All office and residencial building such as motels, condominiums, schools, etc.', '2022-10-16 12:22:49'),
(74, 3, 16, '3.6.3', 'Institutional structures with laboratory facilities', '2022-10-16 12:22:49'),
(75, 3, 16, '3.6.4', 'Storage facilities for toxic or hazardous materials, substances or products', '2022-10-16 12:22:49'),
(76, 3, 16, '3.6.5', 'Industrial Parks with critical slopes', '2022-10-16 12:22:49'),
(77, 3, 16, '3.6.6', 'Industrial Parks in flat areas', '2022-10-16 12:22:49'),
(78, 3, 16, '3.6.7', 'Subdivision and other housing projects in areas with critical slopes', '2022-10-16 12:22:49'),
(79, 3, 16, '3.6.8', 'Subdivision and other housing projects in flat areas', '2022-10-16 12:22:49'),
(80, 3, 16, '3.6.9', 'Family dwellings/apartment type', '2022-10-16 12:22:49'),
(81, 3, 16, '3.6.10', 'Columbarium and similar projects (including funeral parlor and crematorium)', '2022-10-16 12:22:49'),
(82, 3, 16, '3.6.11', 'Cemetery, memorial park and similar projects', '2022-10-16 12:22:49'),
(83, 3, 17, '3.7.1', 'Fuel pipelines', '2022-10-16 12:22:49'),
(84, 3, 17, '3.7.2', 'Other pipelines/cables', '2022-10-16 12:22:49'),
(85, 3, 17, '3.7.3', 'Submarine pipelines/cables', '2022-10-16 12:22:49'),
(86, 3, 18, '3.8.1', 'Sanitary landfill for industrial and other wastes', '2022-10-16 12:22:49'),
(87, 3, 18, '3.8.2', 'Sanitary landfill for domestic wastes only', '2022-10-16 12:22:49'),
(88, 3, 18, '3.8.3', 'Compost/Fertilizer Making', '2022-10-16 12:22:49'),
(89, 3, 18, '3.8.4', 'Materials Receiving and Recovery Facilities (for paper, plastics, and other materials)', '2022-10-16 12:22:49'),
(90, 3, 18, '3.8.5', 'Domestic wastewater treatment facility (including septage treatment facility)', '2022-10-16 12:22:49'),
(91, 3, 18, '3.8.6', 'Material recovery using pyrolysis or similar technology', '2022-10-16 12:22:49'),
(92, 3, 18, '3.8.7', 'Hazardous waste treatment, recycling and/or disposal facilities (for recycling of lead, see details in Heavy Industries)', '2022-10-16 12:22:49'),
(93, 3, 18, '3.8.8', 'Industrial and hospital waste (non-hazardous) materials treatment facilities', '2022-10-16 12:22:49'),
(94, 3, 18, '3.8.9', 'Recycling facilities for paper, plastic and other non-hazardous materials', '2022-10-16 12:22:49'),
(95, 1, 1, NULL, 'Non-Ferrous Metal Industries', '2022-10-16 12:22:49'),
(96, 2, 1, NULL, 'Iron and Steel Mills', '2022-10-16 12:22:49'),
(97, 3, 1, NULL, 'Petroleum and Petrochemical Industries', '2022-10-16 12:22:49'),
(98, 1, 4, NULL, 'Smelting Plants', '2022-10-16 12:22:49'),
(99, 1, 5, NULL, 'Chemical Industries	', '2022-10-16 12:22:49'),
(100, 1, 6, NULL, 'Agriculture, Food and related Industries', '2022-10-16 12:22:49'),
(101, 1, 7, NULL, 'Other Processing/Manufacturing Industries', '2022-10-16 12:22:49'),
(102, 2, 8, NULL, 'Mining and Quarrying Projects', '2022-10-16 12:22:49'),
(103, 2, 9, NULL, 'Forestry Projects', '2022-10-16 12:22:49'),
(104, 2, 10, NULL, 'Fishery Projects - Dikes For/And Fishpond Development Projects', '2022-10-16 12:22:49'),
(105, 3, 11, NULL, 'Dams, Water Supply and Flood Control Project', '2022-10-16 12:22:49'),
(106, 3, 12, NULL, 'Power Plants', '2022-10-16 12:22:49'),
(107, 3, 13, NULL, 'Reclamation and other land restoration projects', '2022-10-16 12:22:49'),
(108, 3, 14, NULL, 'Roads and bridges', '2022-10-16 12:22:49'),
(109, 3, 15, NULL, 'Other transport facilities', '2022-10-16 12:22:49'),
(110, 3, 16, NULL, 'Buildings including housing, storage facilities and other structures', '2022-10-16 12:22:49'),
(111, 3, 17, NULL, 'Pipeline and similar projects', '2022-10-16 12:22:49'),
(112, 3, 18, NULL, 'Waste Management Projects', '2022-10-16 12:22:49'),
(113, 4, 19, NULL, 'Golf course projects/complex', '2022-10-16 12:22:49'),
(114, 4, 20, NULL, 'Resort and other tourism/leisure projects', '2022-10-16 12:22:49'),
(115, 5, 21, '1.5.6', 'Cut-flower Industry/Projects', '2022-10-16 12:22:49'),
(116, 5, 22, '1.5.7', 'Telecommunication Projects', '2022-10-16 12:22:49'),
(117, 5, 23, '1.5.8', 'Facilities for Barangay Micro-Business Enterprises (BMBE) Projects', '2022-10-16 12:22:49'),
(118, 5, 24, '1.5.9', 'Energy projects and non-commercial mineral and fossil mining projects', '2022-10-16 12:22:49'),
(119, 5, 25, NULL, 'Retesting of old/existing wells in indigenous energy resource locations for purposes of data gathering and/or verification of validity of historical energy resource information.', '2022-10-16 12:22:49');

-- --------------------------------------------------------

--
-- Table structure for table `nature_business_subtype`
--

CREATE TABLE `nature_business_subtype` (
  `id` int(11) NOT NULL,
  `type_id` int(11) DEFAULT NULL,
  `subtype_code` varchar(10) COLLATE utf8_unicode_ci DEFAULT NULL,
  `subtype` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `nature_business_subtype`
--

INSERT INTO `nature_business_subtype` (`id`, `type_id`, `subtype_code`, `subtype`, `date_created`) VALUES
(1, 1, '1.1', 'Non-Ferrous Metal Industries', '2022-10-16 12:22:49'),
(2, 1, '1.2', 'Iron and Steel Mills', '2022-10-16 12:22:49'),
(3, 1, '1.3', 'Petroleum and Petrochemical Industries', '2022-10-16 12:22:49'),
(4, 1, '1.4', 'Smelting Plants', '2022-10-16 12:22:49'),
(5, 1, '1.5', 'Chemical Industries	', '2022-10-16 12:22:49'),
(6, 1, '1.6', 'Agriculture, Food and related Industries', '2022-10-16 12:22:49'),
(7, 1, '1.7', 'Other Processing/Manufacturing Industries', '2022-10-16 12:22:49'),
(8, 2, '2.1', 'Mining and Quarrying Projects', '2022-10-16 12:22:49'),
(9, 2, '2.2', 'Forestry Projects', '2022-10-16 12:22:49'),
(10, 2, '2.3', 'Fishery Projects - Dikes For/And Fishpond Development Projects', '2022-10-16 12:22:49'),
(11, 3, '3.1', 'Dams, Water Supply and Flood Control Project', '2022-10-16 12:22:49'),
(12, 3, '3.2', 'Power Plants', '2022-10-16 12:22:49'),
(13, 3, '3.3', 'Reclamation and other land restoration projects', '2022-10-16 12:22:49'),
(14, 3, '3.4', 'Roads and bridges', '2022-10-16 12:22:49'),
(15, 3, '3.5', 'Other transport facilities', '2022-10-16 12:22:49'),
(16, 3, '3.6', 'Buildings including housing, storage facilities and other structures', '2022-10-16 12:22:49'),
(17, 3, '3.7', 'Pipeline and similar projects', '2022-10-16 12:22:49'),
(18, 3, '3.8', 'Waste Management Projects', '2022-10-16 12:22:49'),
(19, 4, '4.1', 'Golf course projects/complex', '2022-10-16 12:22:49'),
(20, 4, '4.2', 'Resort and other tourism/leisure projects', '2022-10-16 12:22:49'),
(21, 5, '5.1', 'Cut-flower Industry/Projects', '2022-10-16 12:22:49'),
(22, 5, '5.2', 'Telecommunication Projects', '2022-10-16 12:22:49'),
(23, 5, '5.3', 'Facilities for Barangay Micro-Business Enterprises (BMBE) Projects', '2022-10-16 12:22:49'),
(24, 5, '5.4', 'Energy projects and non-commercial mineral and fossil mining projects', '2022-10-16 12:22:49'),
(25, 5, '5.5', 'Retesting of old/existing wells in indigenous energy resource locations for purposes of data gathering and/or verification of validity of historical energy resource information.', '2022-10-16 12:22:49');

-- --------------------------------------------------------

--
-- Table structure for table `nature_business_type`
--

CREATE TABLE `nature_business_type` (
  `id` int(11) NOT NULL,
  `type_code` varchar(10) COLLATE utf8_unicode_ci DEFAULT NULL,
  `type` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `nature_business_type`
--

INSERT INTO `nature_business_type` (`id`, `type_code`, `type`, `date_created`) VALUES
(1, '1', 'Heavy and other processing/manufacturing Industries', '2022-10-16 12:22:49'),
(2, '2', 'Resource Extractive Industries', '2022-10-16 12:22:49'),
(3, '3', 'Infrastructure Projects', '2022-10-16 12:22:49'),
(4, '4', 'Golf Course and other Tourism Projects', '2022-10-16 12:22:49'),
(5, '5', 'Other Projects', '2022-10-16 12:22:49');

-- --------------------------------------------------------

--
-- Table structure for table `notice_violation`
--

CREATE TABLE `notice_violation` (
  `nov_id` int(11) NOT NULL,
  `establishment_id` int(11) DEFAULT NULL,
  `form_type_id` varchar(10) COLLATE utf8_unicode_ci NOT NULL,
  `conference_date` date DEFAULT NULL,
  `conference_email` varchar(20) COLLATE utf8_unicode_ci DEFAULT NULL,
  `conference_phone` varchar(15) COLLATE utf8_unicode_ci DEFAULT NULL,
  `conference_id` varchar(20) COLLATE utf8_unicode_ci DEFAULT NULL,
  `conference_password` varchar(20) COLLATE utf8_unicode_ci DEFAULT NULL,
  `conference_link` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `conference_qr` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `status_staff` varchar(10) COLLATE utf8_unicode_ci DEFAULT NULL,
  `status_chief` varchar(10) COLLATE utf8_unicode_ci DEFAULT NULL,
  `status_director` varchar(10) COLLATE utf8_unicode_ci DEFAULT NULL,
  `history_logs` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `date_updated` datetime DEFAULT NULL,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `notice_violation`
--

INSERT INTO `notice_violation` (`nov_id`, `establishment_id`, `form_type_id`, `conference_date`, `conference_email`, `conference_phone`, `conference_id`, `conference_password`, `conference_link`, `conference_qr`, `status_staff`, `status_chief`, `status_director`, `history_logs`, `date_updated`, `date_created`) VALUES
(1, 1858, '1', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'pending', NULL, NULL, NULL, NULL, '2022-10-16 12:22:49'),
(2, 1857, '1', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'pending', NULL, NULL, NULL, NULL, '2022-10-16 12:22:49'),
(3, 2744, '1', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'pending', NULL, NULL, NULL, NULL, '2022-10-16 12:22:49'),
(4, 2726, '1', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'pending', NULL, NULL, NULL, NULL, '2022-10-16 12:22:49'),
(5, 2138, '1', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'pending', NULL, NULL, NULL, NULL, '2022-10-16 12:22:49'),
(6, 2100, '1', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'pending', NULL, NULL, NULL, NULL, '2022-10-16 12:22:49'),
(7, 2876, '1', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'pending', NULL, NULL, NULL, NULL, '2022-10-16 12:22:49'),
(8, 2880, '1', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'pending', NULL, NULL, NULL, NULL, '2022-10-16 12:22:49'),
(9, 2879, '1', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'pending', NULL, NULL, NULL, NULL, '2022-10-16 12:22:49'),
(10, 1862, '1', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'pending', NULL, NULL, NULL, NULL, '2022-10-16 12:22:49');

-- --------------------------------------------------------

--
-- Table structure for table `permits`
--

CREATE TABLE `permits` (
  `id` int(11) NOT NULL,
  `environmental_law_id` int(11) NOT NULL,
  `permits` text COLLATE utf8_unicode_ci NOT NULL,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `permits`
--

INSERT INTO `permits` (`id`, `environmental_law_id`, `permits`, `date_created`) VALUES
(1, 1, 'ECC', '2022-10-16 12:22:49'),
(4, 2, 'DENR Registry ID', '2022-10-16 12:22:49'),
(5, 2, 'SQI Clearance', '2022-10-16 12:22:49'),
(6, 2, 'CCO Registry', '2022-10-16 12:22:49'),
(7, 2, 'PCL Compliance\r\nCertificate', '2022-10-16 12:22:49'),
(8, 2, 'Importer Clearance No.', '2022-10-16 12:22:49'),
(9, 2, 'Permit to Transport', '2022-10-16 12:22:49'),
(10, 2, 'Copy of COT issued by\r\nlicensed TSD Facility', '2022-10-16 12:22:49'),
(11, 3, 'POA No.', '2022-10-16 12:22:49'),
(12, 4, 'Discharge Permit No.', '2022-10-16 12:22:49'),
(13, 5, 'With MOA/Agreement for\r\nresiduals disposed off to\r\na SLF w/ ECC', '2022-10-16 12:22:49'),
(14, 5, 'ECC for Sanitary Landfill', '2022-10-16 12:22:49');

-- --------------------------------------------------------

--
-- Table structure for table `province`
--

CREATE TABLE `province` (
  `id` int(11) NOT NULL,
  `region` int(11) DEFAULT NULL,
  `province` varchar(30) COLLATE utf8_unicode_ci DEFAULT NULL,
  `datetimestamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `province`
--

INSERT INTO `province` (`id`, `region`, `province`, `datetimestamp`) VALUES
(1, 1, 'Aurora', '2021-06-20 16:35:11'),
(2, 1, 'Bataan', '2021-06-20 16:39:38'),
(3, 1, 'Bulacan', '2021-06-20 16:40:00'),
(4, 1, 'Nueva Ecija', '2021-06-20 16:40:20'),
(5, 1, 'Pampanga', '2021-06-20 16:41:04'),
(6, 1, 'Tarlac', '2021-06-20 16:41:04'),
(7, 1, 'Zambales', '2021-06-20 16:41:25');

-- --------------------------------------------------------

--
-- Table structure for table `psic`
--

CREATE TABLE `psic` (
  `id` int(11) NOT NULL,
  `psic_code` varchar(20) COLLATE utf8_unicode_ci DEFAULT NULL,
  `industry_category` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `psic`
--

INSERT INTO `psic` (`id`, `psic_code`, `industry_category`, `date_created`) VALUES
(1, '014', 'Animal Production', '2022-10-16 12:22:49'),
(2, '014', 'Breeding Farm', '2022-10-16 12:22:49'),
(3, '014', 'Cattle Farm', '2022-10-16 12:22:49'),
(4, '014', 'Duck Raising', '2022-10-16 12:22:49'),
(5, '014', 'Farm', '2022-10-16 12:22:49'),
(6, '014', 'Livestock', '2022-10-16 12:22:49'),
(7, '014', 'Piggery Farm', '2022-10-16 12:22:49'),
(8, '014', 'Poultry Farm', '2022-10-16 12:22:49'),
(9, '014', 'Quail Hog Farm', '2022-10-16 12:22:49'),
(10, '014', 'Tilapia Hatchery', '2022-10-16 12:22:49'),
(11, '032', 'Aquaculture', '2022-10-16 12:22:49'),
(12, '05', 'Mining of coal and lignite', '2022-10-16 12:22:49'),
(13, '06', 'Extraction of crude petroleum', '2022-10-16 12:22:49'),
(14, '07100', 'Mining of iron ores', '2022-10-16 12:22:49'),
(15, '0722', 'Gold ore mining', '2022-10-16 12:22:49'),
(16, '0722', 'Platinum ore mining', '2022-10-16 12:22:49'),
(17, '0722', 'Silver ore mining', '2022-10-16 12:22:49'),
(18, '07291', 'Copper ore mining', '2022-10-16 12:22:49'),
(19, '07292', 'Chromite ore mining', '2022-10-16 12:22:49'),
(20, '07293', 'Manganese ore mining', '2022-10-16 12:22:49'),
(21, '07294', 'Nickel ore mining', '2022-10-16 12:22:49'),
(22, '08913', 'Pyrite mining', '2022-10-16 12:22:49'),
(23, '08914', 'Rock phosphate mining', '2022-10-16 12:22:49'),
(24, '10110', 'Slaughterhouse', '2022-10-16 12:22:49'),
(25, '10110', 'Slaughtering and meat packaging', '2022-10-16 12:22:49'),
(26, '10120', 'Production processing of meat', '2022-10-16 12:22:49'),
(27, '1020', 'Processing of fish, crustaceans and mollusks', '2022-10-16 12:22:49'),
(28, '10205', 'Processing of seaweeds', '2022-10-16 12:22:49'),
(29, '1030', 'Processing of fruits and vegetables', '2022-10-16 12:22:49'),
(30, '104', 'Manufacture of vegetable and animal oils', '2022-10-16 12:22:49'),
(31, '105', 'Manufacture of dairy products', '2022-10-16 12:22:49'),
(32, '106', 'Manufacture of grain mill', '2022-10-16 12:22:49'),
(33, '10610', 'Rice milling', '2022-10-16 12:22:49'),
(34, '10621', 'Cassava flour milling', '2022-10-16 12:22:49'),
(35, '107', 'Manufacture of other food products', '2022-10-16 12:22:49'),
(36, '1072', 'Sugar milling', '2022-10-16 12:22:49'),
(37, '1072', 'Sugar refining', '2022-10-16 12:22:49'),
(38, '10800', 'Feed milling', '2022-10-16 12:22:49'),
(39, '10800', 'Manufacture of prepared animal feeds', '2022-10-16 12:22:49'),
(40, '11', 'Manufacture of beverages', '2022-10-16 12:22:49'),
(41, '12', 'Manufacture of tobacco products', '2022-10-16 12:22:49'),
(42, '13', 'Manufacture of textiles', '2022-10-16 12:22:49'),
(43, '14', 'Manufacture of bag', '2022-10-16 12:22:49'),
(44, '14', 'Manufacture of wearing apparel', '2022-10-16 12:22:49'),
(45, '15110', 'Tanning and dressing of leather', '2022-10-16 12:22:49'),
(46, '1621', 'Manufacture of plywood', '2022-10-16 12:22:49'),
(47, '1621', 'Manufacture of veneer sheets', '2022-10-16 12:22:49'),
(48, '168', 'Mall', '2022-10-16 12:22:49'),
(49, '17012', 'Pulp milling', '2022-10-16 12:22:49'),
(50, '17013', 'Paper milling', '2022-10-16 12:22:49'),
(51, '18110', 'Printing', '2022-10-16 12:22:49'),
(52, '19100', 'Manufacture of coke oven products', '2022-10-16 12:22:49'),
(53, '19200', 'Manufacture of petroleum products', '2022-10-16 12:22:49'),
(54, '19900', 'Manufacture of other fuel products (biodesel)', '2022-10-16 12:22:49'),
(55, '20111, 20114', 'Manufacture of ethanol', '2022-10-16 12:22:49'),
(56, '20112', 'Manufacture of industrial gases', '2022-10-16 12:22:49'),
(57, '20113, 20116, 20117,', 'Manufacture of inorganic chemicals', '2022-10-16 12:22:49'),
(58, '20113, 20116, 20117,', 'Manufacture of organic chemicals', '2022-10-16 12:22:49'),
(59, '20115', 'Manufacture of alcohol', '2022-10-16 12:22:49'),
(60, '20120', 'Manufacture of fertilizers', '2022-10-16 12:22:49'),
(61, '2013', 'Manufacture of plastics', '2022-10-16 12:22:49'),
(62, '20210', 'Manufacture of pesticides', '2022-10-16 12:22:49'),
(63, '2022, 20293', 'Manufacture of ink', '2022-10-16 12:22:49'),
(64, '2022, 20293', 'Manufacture of paints', '2022-10-16 12:22:49'),
(65, '2022, 20293', 'Manufacture of varnishes', '2022-10-16 12:22:49'),
(66, '2023', 'Manufacture of soap and detergents', '2022-10-16 12:22:49'),
(67, '20294', 'Manufacture of glues and adhesives', '2022-10-16 12:22:49'),
(68, '20299', 'Manufacture of miscellaneous chemical products', '2022-10-16 12:22:49'),
(69, '2030', 'Manufacture of man-made fibers', '2022-10-16 12:22:49'),
(70, '21001', 'Manufacture of drugs and medicines', '2022-10-16 12:22:49'),
(71, '2310', 'Manufacture of glass', '2022-10-16 12:22:49'),
(72, '239', 'Manufacture of ceramics', '2022-10-16 12:22:49'),
(73, '239', 'Manufacture of clay', '2022-10-16 12:22:49'),
(74, '239', 'Sand Screening Plant', '2022-10-16 12:22:49'),
(75, '23940', 'Batching Plant', '2022-10-16 12:22:49'),
(76, '23940', 'Manufacture of cement', '2022-10-16 12:22:49'),
(77, '2399', 'Manufacture of Nails', '2022-10-16 12:22:49'),
(78, '241, 2431', 'Manufacture of iron', '2022-10-16 12:22:49'),
(79, '241, 2431', 'Manufacture of steel', '2022-10-16 12:22:49'),
(80, '24210', 'Manufacture of precious metals', '2022-10-16 12:22:49'),
(81, '24220', 'Non-ferrous smelting and refining', '2022-10-16 12:22:49'),
(82, '24230', 'Non-ferrous rolling, drawing and extrusion mills', '2022-10-16 12:22:49'),
(83, '24240', 'Manufacture of pipe fittings of non-ferrious metal', '2022-10-16 12:22:49'),
(84, '24290', 'Manufacture of basic precious and non-ferrous metal', '2022-10-16 12:22:49'),
(85, '2431', 'Casting / foundry of iron and steel', '2022-10-16 12:22:49'),
(86, '2432', 'Casting of non-ferrous metal casting', '2022-10-16 12:22:49'),
(87, '25920', 'Treatment, coating and machining of metals', '2022-10-16 12:22:49'),
(88, '261', 'Manufacure of electronic components', '2022-10-16 12:22:49'),
(89, '2720', 'Manufacture of batteries and accumulators', '2022-10-16 12:22:49'),
(90, '35100', 'Biomass', '2022-10-16 12:22:49'),
(91, '35100', 'Coal', '2022-10-16 12:22:49'),
(92, '35100', 'Electric Provider', '2022-10-16 12:22:49'),
(93, '35100', 'Geothermal', '2022-10-16 12:22:49'),
(94, '35100', 'Hydro', '2022-10-16 12:22:49'),
(95, '35100', 'Natural Gas', '2022-10-16 12:22:49'),
(96, '35100', 'Oil (Petroleum)', '2022-10-16 12:22:49'),
(97, '35100', 'Power Generation', '2022-10-16 12:22:49'),
(98, '35100', 'Power Transmission', '2022-10-16 12:22:49'),
(99, '35200', 'Manufacture of gas', '2022-10-16 12:22:49'),
(100, '35300', 'Air conditioning supply', '2022-10-16 12:22:49'),
(101, '36000', 'Bulk Water Service Provider', '2022-10-16 12:22:49'),
(102, '36000', 'Sewage Treatment Plant', '2022-10-16 12:22:49'),
(103, '36000', 'Water collection', '2022-10-16 12:22:49'),
(104, '36000', 'Water District', '2022-10-16 12:22:49'),
(105, '36000', 'Water Supply', '2022-10-16 12:22:49'),
(106, '36000', 'Water Treatment', '2022-10-16 12:22:49'),
(107, '3700', 'Waste Water', '2022-10-16 12:22:49'),
(108, '37000', 'Sewerage', '2022-10-16 12:22:49'),
(109, '3811', 'Material Recovery Facility', '2022-10-16 12:22:49'),
(110, '3811', 'Waste Management', '2022-10-16 12:22:49'),
(111, '38210', 'Treatment and disposal of non-hazardous waste', '2022-10-16 12:22:49'),
(112, '38220', 'Treatment and disposal of hazardous waste', '2022-10-16 12:22:49'),
(113, '39000', 'Remediation activities and other waste management services', '2022-10-16 12:22:49'),
(114, '452, 454', 'Automotive Sales', '2022-10-16 12:22:49'),
(115, '452, 454', 'Car Services', '2022-10-16 12:22:49'),
(116, '452, 454', 'Carwash', '2022-10-16 12:22:49'),
(117, '452, 454', 'Showroom', '2022-10-16 12:22:49'),
(118, '47300, 4661', 'Gasoline Station', '2022-10-16 12:22:49'),
(119, '47300, 4661', 'Retailer of Fuel', '2022-10-16 12:22:49'),
(120, '47750', 'Refilling Plant', '2022-10-16 12:22:49'),
(121, '52104', 'Cold Storage', '2022-10-16 12:22:49'),
(122, '55', 'Apartment', '2022-10-16 12:22:49'),
(123, '55', 'Dormitories', '2022-10-16 12:22:49'),
(124, '55', 'Hotel', '2022-10-16 12:22:49'),
(125, '55', 'Lodging Inn', '2022-10-16 12:22:49'),
(126, '55', 'Resort', '2022-10-16 12:22:49'),
(127, '56', 'Bakeshop', '2022-10-16 12:22:49'),
(128, '56', 'Fast Food', '2022-10-16 12:22:49'),
(129, '56', 'Food Services', '2022-10-16 12:22:49'),
(130, '56', 'Restaurant', '2022-10-16 12:22:49'),
(131, '611', 'Telecommunication', '2022-10-16 12:22:49'),
(132, '611', 'Transmission Line', '2022-10-16 12:22:49'),
(133, '6121', 'Infrastructure Project', '2022-10-16 12:22:49'),
(134, '681', 'Bank', '2022-10-16 12:22:49'),
(135, '681', 'Central Terminal', '2022-10-16 12:22:49'),
(136, '681', 'Commercial Building', '2022-10-16 12:22:49'),
(137, '681', 'Construction Project', '2022-10-16 12:22:49'),
(138, '681', 'Construction Supply', '2022-10-16 12:22:49'),
(139, '681', 'Convenience Store', '2022-10-16 12:22:49'),
(140, '681', 'Department Store', '2022-10-16 12:22:49'),
(141, '681', 'Event\'s Place', '2022-10-16 12:22:49'),
(142, '681', 'Garments and Printing Services', '2022-10-16 12:22:49'),
(143, '681', 'Golf Course', '2022-10-16 12:22:49'),
(144, '681', 'Helmet Manufacturing Plant', '2022-10-16 12:22:49'),
(145, '681', 'Housing', '2022-10-16 12:22:49'),
(146, '681', 'Industrial Park', '2022-10-16 12:22:49'),
(147, '681', 'Junk Shop', '2022-10-16 12:22:49'),
(148, '681', 'Land Development', '2022-10-16 12:22:49'),
(149, '681', 'Leasing', '2022-10-16 12:22:49'),
(150, '681', 'LPG Refilling Plant', '2022-10-16 12:22:49'),
(151, '681', 'Office', '2022-10-16 12:22:49'),
(152, '681', 'Real Estate', '2022-10-16 12:22:49'),
(153, '681', 'Storage Facility', '2022-10-16 12:22:49'),
(154, '681', 'Stone Crafting', '2022-10-16 12:22:49'),
(155, '681', 'Subdivision', '2022-10-16 12:22:49'),
(156, '681', 'Tank Disposal', '2022-10-16 12:22:49'),
(157, '681', 'Tube Ice Manufacturing', '2022-10-16 12:22:49'),
(158, '681', 'Vacation House', '2022-10-16 12:22:49'),
(159, '681', 'Warehouse', '2022-10-16 12:22:49'),
(160, '71200', 'Technical testing and analysis', '2022-10-16 12:22:49'),
(161, '7210', 'Research and experimental development', '2022-10-16 12:22:49'),
(162, '75', 'Veterinary', '2022-10-16 12:22:49'),
(163, '822', 'Business Processing Outsourcing', '2022-10-16 12:22:49'),
(164, '85', 'Academy', '2022-10-16 12:22:49'),
(165, '85', 'School', '2022-10-16 12:22:49'),
(166, '86, 87', 'Clinic', '2022-10-16 12:22:49'),
(167, '86, 87', 'Dental Clinic', '2022-10-16 12:22:49'),
(168, '86, 87', 'Hospital', '2022-10-16 12:22:49'),
(169, '86, 87', 'Laboratory', '2022-10-16 12:22:49'),
(170, '86, 87', 'Medical Clinic', '2022-10-16 12:22:49'),
(171, '86, 87', 'Nursing Home', '2022-10-16 12:22:49'),
(172, '86900', 'Blood Service Facility', '2022-10-16 12:22:49'),
(173, '86900', 'Diagnostic Center', '2022-10-16 12:22:49'),
(174, '86900', 'Dialysis Center', '2022-10-16 12:22:49'),
(175, '86900', 'Medical Laboratory', '2022-10-16 12:22:49'),
(176, '86900', 'Ultrasound Center', '2022-10-16 12:22:49'),
(177, '9311', 'Gym', '2022-10-16 12:22:49'),
(178, '96210', 'Washing and dry cleaning', '2022-10-16 12:22:49'),
(179, '96300', 'Funeral', '2022-10-16 12:22:49'),
(180, '96300', 'Memorial Park', '2022-10-16 12:22:49'),
(181, 'OC1', 'Market', '2022-10-16 12:22:49'),
(182, 'OC1', 'Public Market', '2022-10-16 12:22:49'),
(183, '014', 'Animal Production', '2022-10-16 12:22:49'),
(184, '014', 'Breeding Farm', '2022-10-16 12:22:49'),
(185, '014', 'Cattle Farm', '2022-10-16 12:22:49'),
(186, '014', 'Duck Raising', '2022-10-16 12:22:49'),
(187, '014', 'Farm', '2022-10-16 12:22:49'),
(188, '014', 'Livestock', '2022-10-16 12:22:49'),
(189, '014', 'Piggery Farm', '2022-10-16 12:22:49'),
(190, '014', 'Poultry Farm', '2022-10-16 12:22:49'),
(191, '014', 'Quail Hog Farm', '2022-10-16 12:22:49'),
(192, '014', 'Tilapia Hatchery', '2022-10-16 12:22:49'),
(193, '032', 'Aquaculture', '2022-10-16 12:22:49'),
(194, '05', 'Mining of coal and lignite', '2022-10-16 12:22:49'),
(195, '06', 'Extraction of crude petroleum', '2022-10-16 12:22:49'),
(196, '07100', 'Mining of iron ores', '2022-10-16 12:22:49'),
(197, '0722', 'Gold ore mining', '2022-10-16 12:22:49'),
(198, '0722', 'Platinum ore mining', '2022-10-16 12:22:49'),
(199, '0722', 'Silver ore mining', '2022-10-16 12:22:49'),
(200, '07291', 'Copper ore mining', '2022-10-16 12:22:49'),
(201, '07292', 'Chromite ore mining', '2022-10-16 12:22:49'),
(202, '07293', 'Manganese ore mining', '2022-10-16 12:22:49'),
(203, '07294', 'Nickel ore mining', '2022-10-16 12:22:49'),
(204, '08913', 'Pyrite mining', '2022-10-16 12:22:49'),
(205, '08914', 'Rock phosphate mining', '2022-10-16 12:22:49'),
(206, '10110', 'Slaughterhouse', '2022-10-16 12:22:49'),
(207, '10110', 'Slaughtering and meat packaging', '2022-10-16 12:22:49'),
(208, '10120', 'Production processing of meat', '2022-10-16 12:22:49'),
(209, '1020', 'Processing of fish, crustaceans and mollusks', '2022-10-16 12:22:49'),
(210, '10205', 'Processing of seaweeds', '2022-10-16 12:22:49'),
(211, '1030', 'Processing of fruits and vegetables', '2022-10-16 12:22:49'),
(212, '104', 'Manufacture of vegetable and animal oils', '2022-10-16 12:22:49'),
(213, '105', 'Manufacture of dairy products', '2022-10-16 12:22:49'),
(214, '106', 'Manufacture of grain mill', '2022-10-16 12:22:49'),
(215, '10610', 'Rice milling', '2022-10-16 12:22:49'),
(216, '10621', 'Cassava flour milling', '2022-10-16 12:22:49'),
(217, '107', 'Manufacture of other food products', '2022-10-16 12:22:49'),
(218, '1072', 'Sugar milling', '2022-10-16 12:22:49'),
(219, '1072', 'Sugar refining', '2022-10-16 12:22:49'),
(220, '10800', 'Feed milling', '2022-10-16 12:22:49'),
(221, '10800', 'Manufacture of prepared animal feeds', '2022-10-16 12:22:49'),
(222, '11', 'Manufacture of beverages', '2022-10-16 12:22:49'),
(223, '12', 'Manufacture of tobacco products', '2022-10-16 12:22:49'),
(224, '13', 'Manufacture of textiles', '2022-10-16 12:22:49'),
(225, '14', 'Manufacture of bag', '2022-10-16 12:22:49'),
(226, '14', 'Manufacture of wearing apparel', '2022-10-16 12:22:49'),
(227, '15110', 'Tanning and dressing of leather', '2022-10-16 12:22:49'),
(228, '1621', 'Manufacture of plywood', '2022-10-16 12:22:49'),
(229, '1621', 'Manufacture of veneer sheets', '2022-10-16 12:22:49'),
(230, '168', 'Mall', '2022-10-16 12:22:49'),
(231, '17012', 'Pulp milling', '2022-10-16 12:22:49'),
(232, '17013', 'Paper milling', '2022-10-16 12:22:49'),
(233, '18110', 'Printing', '2022-10-16 12:22:49'),
(234, '19100', 'Manufacture of coke oven products', '2022-10-16 12:22:49'),
(235, '19200', 'Manufacture of petroleum products', '2022-10-16 12:22:49'),
(236, '19900', 'Manufacture of other fuel products (biodesel)', '2022-10-16 12:22:49'),
(237, '20111, 20114', 'Manufacture of ethanol', '2022-10-16 12:22:49'),
(238, '20112', 'Manufacture of industrial gases', '2022-10-16 12:22:49'),
(239, '20113, 20116, 20117,', 'Manufacture of inorganic chemicals', '2022-10-16 12:22:49'),
(240, '20113, 20116, 20117,', 'Manufacture of organic chemicals', '2022-10-16 12:22:49'),
(241, '20115', 'Manufacture of alcohol', '2022-10-16 12:22:49'),
(242, '20120', 'Manufacture of fertilizers', '2022-10-16 12:22:49'),
(243, '2013', 'Manufacture of plastics', '2022-10-16 12:22:49'),
(244, '20210', 'Manufacture of pesticides', '2022-10-16 12:22:49'),
(245, '2022, 20293', 'Manufacture of ink', '2022-10-16 12:22:49'),
(246, '2022, 20293', 'Manufacture of paints', '2022-10-16 12:22:49'),
(247, '2022, 20293', 'Manufacture of varnishes', '2022-10-16 12:22:49'),
(248, '2023', 'Manufacture of soap and detergents', '2022-10-16 12:22:49'),
(249, '20294', 'Manufacture of glues and adhesives', '2022-10-16 12:22:49'),
(250, '20299', 'Manufacture of miscellaneous chemical products', '2022-10-16 12:22:49'),
(251, '2030', 'Manufacture of man-made fibers', '2022-10-16 12:22:49'),
(252, '21001', 'Manufacture of drugs and medicines', '2022-10-16 12:22:49'),
(253, '2310', 'Manufacture of glass', '2022-10-16 12:22:49'),
(254, '239', 'Manufacture of ceramics', '2022-10-16 12:22:49'),
(255, '239', 'Manufacture of clay', '2022-10-16 12:22:49'),
(256, '239', 'Sand Screening Plant', '2022-10-16 12:22:49'),
(257, '23940', 'Batching Plant', '2022-10-16 12:22:49'),
(258, '23940', 'Manufacture of cement', '2022-10-16 12:22:49'),
(259, '2399', 'Manufacture of Nails', '2022-10-16 12:22:49'),
(260, '241, 2431', 'Manufacture of iron', '2022-10-16 12:22:49'),
(261, '241, 2431', 'Manufacture of steel', '2022-10-16 12:22:49'),
(262, '24210', 'Manufacture of precious metals', '2022-10-16 12:22:49'),
(263, '24220', 'Non-ferrous smelting and refining', '2022-10-16 12:22:49'),
(264, '24230', 'Non-ferrous rolling, drawing and extrusion mills', '2022-10-16 12:22:49'),
(265, '24240', 'Manufacture of pipe fittings of non-ferrious metal', '2022-10-16 12:22:49'),
(266, '24290', 'Manufacture of basic precious and non-ferrous metal', '2022-10-16 12:22:49'),
(267, '2431', 'Casting / foundry of iron and steel', '2022-10-16 12:22:49'),
(268, '2432', 'Casting of non-ferrous metal casting', '2022-10-16 12:22:49'),
(269, '25920', 'Treatment, coating and machining of metals', '2022-10-16 12:22:49'),
(270, '261', 'Manufacure of electronic components', '2022-10-16 12:22:49'),
(271, '2720', 'Manufacture of batteries and accumulators', '2022-10-16 12:22:49'),
(272, '35100', 'Biomass', '2022-10-16 12:22:49'),
(273, '35100', 'Coal', '2022-10-16 12:22:49'),
(274, '35100', 'Electric Provider', '2022-10-16 12:22:49'),
(275, '35100', 'Geothermal', '2022-10-16 12:22:49'),
(276, '35100', 'Hydro', '2022-10-16 12:22:49'),
(277, '35100', 'Natural Gas', '2022-10-16 12:22:49'),
(278, '35100', 'Oil (Petroleum)', '2022-10-16 12:22:49'),
(279, '35100', 'Power Generation', '2022-10-16 12:22:49'),
(280, '35100', 'Power Transmission', '2022-10-16 12:22:49'),
(281, '35200', 'Manufacture of gas', '2022-10-16 12:22:49'),
(282, '35300', 'Air conditioning supply', '2022-10-16 12:22:49'),
(283, '36000', 'Bulk Water Service Provider', '2022-10-16 12:22:49'),
(284, '36000', 'Sewage Treatment Plant', '2022-10-16 12:22:49'),
(285, '36000', 'Water collection', '2022-10-16 12:22:49'),
(286, '36000', 'Water District', '2022-10-16 12:22:49'),
(287, '36000', 'Water Supply', '2022-10-16 12:22:49'),
(288, '36000', 'Water Treatment', '2022-10-16 12:22:49'),
(289, '3700', 'Waste Water', '2022-10-16 12:22:49'),
(290, '37000', 'Sewerage', '2022-10-16 12:22:49'),
(291, '3811', 'Material Recovery Facility', '2022-10-16 12:22:49'),
(292, '3811', 'Waste Management', '2022-10-16 12:22:49'),
(293, '38210', 'Treatment and disposal of non-hazardous waste', '2022-10-16 12:22:49'),
(294, '38220', 'Treatment and disposal of hazardous waste', '2022-10-16 12:22:49'),
(295, '39000', 'Remediation activities and other waste management services', '2022-10-16 12:22:49'),
(296, '452, 454', 'Automotive Sales', '2022-10-16 12:22:49'),
(297, '452, 454', 'Car Services', '2022-10-16 12:22:49'),
(298, '452, 454', 'Carwash', '2022-10-16 12:22:49'),
(299, '452, 454', 'Showroom', '2022-10-16 12:22:49'),
(300, '47300, 4661', 'Gasoline Station', '2022-10-16 12:22:49'),
(301, '47300, 4661', 'Retailer of Fuel', '2022-10-16 12:22:49'),
(302, '47750', 'Refilling Plant', '2022-10-16 12:22:49'),
(303, '52104', 'Cold Storage', '2022-10-16 12:22:49'),
(304, '55', 'Apartment', '2022-10-16 12:22:49'),
(305, '55', 'Dormitories', '2022-10-16 12:22:49'),
(306, '55', 'Hotel', '2022-10-16 12:22:49'),
(307, '55', 'Lodging Inn', '2022-10-16 12:22:49'),
(308, '55', 'Resort', '2022-10-16 12:22:49'),
(309, '56', 'Bakeshop', '2022-10-16 12:22:49'),
(310, '56', 'Fast Food', '2022-10-16 12:22:49'),
(311, '56', 'Food Services', '2022-10-16 12:22:49'),
(312, '56', 'Restaurant', '2022-10-16 12:22:49'),
(313, '611', 'Telecommunication', '2022-10-16 12:22:49'),
(314, '611', 'Transmission Line', '2022-10-16 12:22:49'),
(315, '6121', 'Infrastructure Project', '2022-10-16 12:22:49'),
(316, '681', 'Bank', '2022-10-16 12:22:49'),
(317, '681', 'Central Terminal', '2022-10-16 12:22:49'),
(318, '681', 'Commercial Building', '2022-10-16 12:22:49'),
(319, '681', 'Construction Project', '2022-10-16 12:22:49'),
(320, '681', 'Construction Supply', '2022-10-16 12:22:49'),
(321, '681', 'Convenience Store', '2022-10-16 12:22:49'),
(322, '681', 'Department Store', '2022-10-16 12:22:49'),
(323, '681', 'Event\'s Place', '2022-10-16 12:22:49'),
(324, '681', 'Garments and Printing Services', '2022-10-16 12:22:49'),
(325, '681', 'Golf Course', '2022-10-16 12:22:49'),
(326, '681', 'Helmet Manufacturing Plant', '2022-10-16 12:22:49'),
(327, '681', 'Housing', '2022-10-16 12:22:49'),
(328, '681', 'Industrial Park', '2022-10-16 12:22:49'),
(329, '681', 'Junk Shop', '2022-10-16 12:22:49'),
(330, '681', 'Land Development', '2022-10-16 12:22:49'),
(331, '681', 'Leasing', '2022-10-16 12:22:49'),
(332, '681', 'LPG Refilling Plant', '2022-10-16 12:22:49'),
(333, '681', 'Office', '2022-10-16 12:22:49'),
(334, '681', 'Real Estate', '2022-10-16 12:22:49'),
(335, '681', 'Storage Facility', '2022-10-16 12:22:49'),
(336, '681', 'Stone Crafting', '2022-10-16 12:22:49'),
(337, '681', 'Subdivision', '2022-10-16 12:22:49'),
(338, '681', 'Tank Disposal', '2022-10-16 12:22:49'),
(339, '681', 'Tube Ice Manufacturing', '2022-10-16 12:22:49'),
(340, '681', 'Vacation House', '2022-10-16 12:22:49'),
(341, '681', 'Warehouse', '2022-10-16 12:22:49'),
(342, '71200', 'Technical testing and analysis', '2022-10-16 12:22:49'),
(343, '7210', 'Research and experimental development', '2022-10-16 12:22:49'),
(344, '75', 'Veterinary', '2022-10-16 12:22:49'),
(345, '822', 'Business Processing Outsourcing', '2022-10-16 12:22:49'),
(346, '85', 'Academy', '2022-10-16 12:22:49'),
(347, '85', 'School', '2022-10-16 12:22:49'),
(348, '86, 87', 'Clinic', '2022-10-16 12:22:49'),
(349, '86, 87', 'Dental Clinic', '2022-10-16 12:22:49'),
(350, '86, 87', 'Hospital', '2022-10-16 12:22:49'),
(351, '86, 87', 'Laboratory', '2022-10-16 12:22:49'),
(352, '86, 87', 'Medical Clinic', '2022-10-16 12:22:49'),
(353, '86, 87', 'Nursing Home', '2022-10-16 12:22:49'),
(354, '86900', 'Blood Service Facility', '2022-10-16 12:22:49'),
(355, '86900', 'Diagnostic Center', '2022-10-16 12:22:49'),
(356, '86900', 'Dialysis Center', '2022-10-16 12:22:49'),
(357, '86900', 'Medical Laboratory', '2022-10-16 12:22:49'),
(358, '86900', 'Ultrasound Center', '2022-10-16 12:22:49'),
(359, '9311', 'Gym', '2022-10-16 12:22:49'),
(360, '96210', 'Washing and dry cleaning', '2022-10-16 12:22:49'),
(361, '96300', 'Funeral', '2022-10-16 12:22:49'),
(362, '96300', 'Memorial Park', '2022-10-16 12:22:49'),
(363, 'OC1', 'Market', '2022-10-16 12:22:49'),
(364, 'OC1', 'Public Market', '2022-10-16 12:22:49');

-- --------------------------------------------------------

--
-- Table structure for table `psic_code`
--

CREATE TABLE `psic_code` (
  `id` int(11) NOT NULL,
  `psic_code` varchar(30) COLLATE utf8_unicode_ci DEFAULT NULL,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `psic_code`
--

INSERT INTO `psic_code` (`id`, `psic_code`, `date_created`) VALUES
(1, '014', '2022-06-29 11:54:21'),
(2, '032', '2022-06-29 11:54:21'),
(3, '05', '2022-06-29 11:54:21'),
(4, '06', '2022-06-29 11:54:21'),
(5, '07100', '2022-06-29 11:54:21'),
(6, '0722', '2022-06-29 11:54:21'),
(7, '07291', '2022-06-29 11:54:21'),
(8, '07292', '2022-06-29 11:54:21'),
(9, '07293', '2022-06-29 11:54:21'),
(10, '07294', '2022-06-29 11:54:21'),
(11, '08913', '2022-06-29 11:54:21'),
(12, '08914', '2022-06-29 11:54:21'),
(13, '10110', '2022-06-29 11:54:21'),
(14, '10120', '2022-06-29 11:54:21'),
(15, '1020', '2022-06-29 11:54:21'),
(16, '10205', '2022-06-29 11:54:21'),
(17, '1030', '2022-06-29 11:54:21'),
(18, '104', '2022-06-29 11:54:21'),
(19, '105', '2022-06-29 11:54:21'),
(20, '106', '2022-06-29 11:54:21'),
(21, '10610', '2022-06-29 11:54:21'),
(22, '10621', '2022-06-29 11:54:21'),
(23, '107', '2022-06-29 11:54:21'),
(24, '1072', '2022-06-29 11:54:21'),
(25, '10800', '2022-06-29 11:54:21'),
(26, '11', '2022-06-29 11:54:21'),
(27, '12', '2022-06-29 11:54:21'),
(28, '13', '2022-06-29 11:54:21'),
(29, '15110', '2022-06-29 11:54:21'),
(30, '1621', '2022-06-29 11:54:21'),
(31, '168', '2022-06-29 11:54:21'),
(32, '17012', '2022-06-29 11:54:21'),
(33, '17013', '2022-06-29 11:54:21'),
(34, '18110', '2022-06-29 11:54:21'),
(35, '19100', '2022-06-29 11:54:21'),
(36, '19200', '2022-06-29 11:54:21'),
(37, '19900', '2022-06-29 11:54:21'),
(38, '20111, 20114', '2022-06-29 11:54:21'),
(39, '20112', '2022-06-29 11:54:21'),
(40, '20113, 20116, 20117', '2022-06-29 11:54:21'),
(41, '20115', '2022-06-29 11:54:21'),
(42, '20120', '2022-06-29 11:54:21'),
(43, '2013', '2022-06-29 11:54:21'),
(44, '20210', '2022-06-29 11:54:21'),
(45, '2022, 20293', '2022-06-29 11:54:21'),
(46, '2023', '2022-06-29 11:54:21'),
(47, '20294', '2022-06-29 11:54:21'),
(48, '20299', '2022-06-29 11:54:21'),
(49, '2030', '2022-06-29 11:54:21'),
(50, '21001', '2022-06-29 11:54:21'),
(51, '2310', '2022-06-29 11:54:21'),
(52, '239', '2022-06-29 11:54:21'),
(53, '23940', '2022-06-29 11:54:21'),
(54, '2399', '2022-06-29 11:54:21'),
(55, '241, 2431', '2022-06-29 11:54:21'),
(56, '24210', '2022-06-29 11:54:21'),
(57, '24220', '2022-06-29 11:54:21'),
(58, '24230', '2022-06-29 11:54:21'),
(59, '24240', '2022-06-29 11:54:21'),
(60, '24290', '2022-06-29 11:54:21'),
(61, '2431', '2022-06-29 11:54:21'),
(62, '2432', '2022-06-29 11:54:21'),
(63, '25920', '2022-06-29 11:54:21'),
(64, '261', '2022-06-29 11:54:21'),
(65, '2720', '2022-06-29 11:54:21'),
(66, '35100', '2022-06-29 11:54:21'),
(67, '35200', '2022-06-29 11:54:21'),
(68, '35300', '2022-06-29 11:54:21'),
(69, '36000', '2022-06-29 11:54:21'),
(70, '3700', '2022-06-29 11:54:21'),
(71, '37000', '2022-06-29 11:54:21'),
(72, '3811', '2022-06-29 11:54:21'),
(73, '38210', '2022-06-29 11:54:21'),
(74, '38220', '2022-06-29 11:54:21'),
(75, '39000', '2022-06-29 11:54:21'),
(76, '452, 454', '2022-06-29 11:54:21'),
(77, '47300, 4661', '2022-06-29 11:54:21'),
(78, '47750', '2022-06-29 11:54:21'),
(79, '52104', '2022-06-29 11:54:21'),
(80, '55', '2022-06-29 11:54:21'),
(81, '56', '2022-06-29 11:54:21'),
(82, '611', '2022-06-29 11:54:21'),
(83, '6121', '2022-06-29 11:54:21'),
(84, '681', '2022-06-29 11:54:21'),
(85, '71200', '2022-06-29 11:54:21'),
(86, '7210', '2022-06-29 11:54:21'),
(87, '75', '2022-06-29 11:54:21'),
(88, '822', '2022-06-29 11:54:21'),
(89, '85', '2022-06-29 11:54:21'),
(90, '86, 87', '2022-06-29 11:54:21'),
(91, '86900', '2022-06-29 11:54:21'),
(92, '9311', '2022-06-29 11:54:21'),
(93, '96210', '2022-06-29 11:54:21'),
(94, '96300', '2022-06-29 11:54:21'),
(95, 'OC1', '2022-06-29 11:54:21');

-- --------------------------------------------------------

--
-- Table structure for table `region`
--

CREATE TABLE `region` (
  `id` int(11) NOT NULL,
  `region` varchar(20) COLLATE utf8_unicode_ci DEFAULT NULL,
  `datetimestamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `region`
--

INSERT INTO `region` (`id`, `region`, `datetimestamp`) VALUES
(1, '3', '2021-06-20 16:33:03');

-- --------------------------------------------------------

--
-- Table structure for table `sc_citation`
--

CREATE TABLE `sc_citation` (
  `id` int(11) NOT NULL,
  `environmental_law_id` int(11) DEFAULT NULL,
  `citation` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `sc_citation`
--

INSERT INTO `sc_citation` (`id`, `environmental_law_id`, `citation`, `date_created`) VALUES
(1, 1, 'Condition No. 4', '2022-10-16 12:22:49'),
(2, 2, 'Priority Chemical List', '2022-10-16 12:22:49'),
(3, 2, 'Chemical Control Order', '2022-10-16 12:22:49'),
(4, 2, 'Importation', '2022-10-16 12:22:49'),
(5, 2, 'Hazardous Waste Generator', '2022-10-16 12:22:49'),
(6, 2, 'Hazardous Waste Storage and Labeling', '2022-10-16 12:22:49'),
(7, 2, 'Waste Transporter; Waste Transport Record; Waste Treatment and Disposal Premises', '2022-10-16 12:22:49'),
(8, 3, 'Permit to Operate (Air)', '2022-10-16 12:22:49'),
(9, 3, 'Emission Testing (if applicable)', '2022-10-16 12:22:49'),
(10, 3, 'Ambient Testing (if applicable)', '2022-10-16 12:22:49'),
(11, 4, 'Discharge Permit (DP)', '2022-10-16 12:22:49'),
(12, 4, 'Effluent Test Results (if applicable)', '2022-10-16 12:22:49'),
(13, 4, 'Ambient water quality monitoring (if applicable)', '2022-10-16 12:22:49'),
(14, 4, 'Wastewater Charge System (if applicable)', '2022-10-16 12:22:49'),
(15, 5, 'Waste Segragation', '2022-10-16 12:22:49'),
(16, 5, 'Solid Waste Disposal', '2022-10-16 12:22:49'),
(17, 6, 'DAO 1992-26 or Revised Guidelines on PCO Accreditation', '2022-10-16 12:22:49'),
(18, 7, 'DAO 2003-27', '2022-10-16 12:22:49');

-- --------------------------------------------------------

--
-- Table structure for table `sc_citation_condition`
--

CREATE TABLE `sc_citation_condition` (
  `id` int(11) NOT NULL,
  `condition_no` int(11) DEFAULT NULL,
  `condition_name` varchar(20) COLLATE utf8_unicode_ci DEFAULT NULL,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `sc_citation_condition`
--

INSERT INTO `sc_citation_condition` (`id`, `condition_no`, `condition_name`, `date_created`) VALUES
(1, 1, 'Condition No. 1', '2022-10-16 12:22:49'),
(2, 2, 'Condition No. 2', '2022-10-16 12:22:49'),
(3, 3, 'Condition No. 3', '2022-10-16 12:22:49'),
(4, 4, 'Condition No. 4', '2022-10-16 12:22:49');

-- --------------------------------------------------------

--
-- Table structure for table `sc_requirements`
--

CREATE TABLE `sc_requirements` (
  `id` int(11) NOT NULL,
  `citation_id` int(11) DEFAULT NULL,
  `requirements` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `sc_requirements`
--

INSERT INTO `sc_requirements` (`id`, `citation_id`, `requirements`, `date_created`) VALUES
(6, 2, 'Valid PCL Compliance Certificate', '2022-10-16 12:22:49'),
(7, 2, 'Annual Reporting', '2022-10-16 12:22:49'),
(8, 3, 'Biennial Report for those chemicals that are for issuance of CCO', '2022-10-16 12:22:49'),
(9, 3, 'CCO Registration', '2022-10-16 12:22:49'),
(10, 4, 'Valid Small Quantity Importation Clearance', '2022-10-16 12:22:49'),
(11, 4, 'Valid Importation Clearance', '2022-10-16 12:22:49'),
(12, 4, 'Bill of Lading', '2022-10-16 12:22:49'),
(13, 5, 'Registration as Hazardous Waste Generator', '2022-10-16 12:22:49'),
(14, 5, 'With temporary Hazwaste storage facility', '2022-10-16 12:22:49'),
(15, 6, 'Hazardous waste properly labelled', '2022-10-16 12:22:49'),
(16, 6, 'Valid Permit to Transport', '2022-10-16 12:22:49'),
(17, 6, 'Valid Registration of Transporters and Treaters', '2022-10-16 12:22:49'),
(18, 7, 'Compliance with Manifest System (Waste Transport Record)', '2022-10-16 12:22:49'),
(19, 7, 'Valid/completed Certificate of Treatment(COT)', '2022-10-16 12:22:49'),
(20, 8, 'With valid POA', '2022-10-16 12:22:49'),
(21, 8, 'All emission sources is covered by a valid POA', '2022-10-16 12:22:49'),
(22, 8, 'POA is displayed in a conspicuous place near the installation.', '2022-10-16 12:22:49'),
(23, 8, 'All Permit Conditions are complied with', '2022-10-16 12:22:49'),
(24, 8, 'Wind direction device installed (if applicable)', '2022-10-16 12:22:49'),
(25, 8, 'Plant operational problems lasting for more than 1 hour should be reported to EMB w/in 24 hrs.', '2022-10-16 12:22:49'),
(26, 8, 'CCTV installed (for large sources only)', '2022-10-16 12:22:49'),
(27, 8, 'CEMS/PEMS installed (for petroleum refineries, power/cement plants or sources emitting 750Tons/yr)', '2022-10-16 12:22:49'),
(28, 8, 'Yearly RATA/ Quarterly CGA conducted (for sources w/CEMS)', '2022-10-16 12:22:49'),
(29, 9, 'Compliance w/ emission standards?', '2022-10-16 12:22:49'),
(30, 10, 'Compliance w/ ambient air quality standards?', '2022-10-16 12:22:49'),
(31, 11, 'With valid Discharge Permit', '2022-10-16 12:22:49'),
(32, 11, 'Volume of Discharge consistent with DP issued?', '2022-10-16 12:22:49'),
(33, 11, 'All permit conditions are complied with?', '2022-10-16 12:22:49'),
(34, 11, 'With working flow metering device (if applicable)', '2022-10-16 12:22:49'),
(35, 11, 'Certificate of septage siphoning hauled by accredited service provider.', '2022-10-16 12:22:49'),
(36, 12, 'In compliance with effluent standards.', '2022-10-16 12:22:49'),
(37, 13, 'With ambient water quality monitoring results.', '2022-10-16 12:22:49'),
(38, 14, 'Payment of Wastewater Charges', '2022-10-16 12:22:49'),
(39, 15, 'With MRF on site', '2022-10-16 12:22:49'),
(40, 15, 'Segragated solidwaste collected by LGU or Private Contractor', '2022-10-16 12:22:49'),
(41, 15, 'With composting facility (if applicable)', '2022-10-16 12:22:49'),
(42, 16, 'Residuals are disposed to a SLF', '2022-10-16 12:22:49'),
(43, 16, 'With MOA/Agreement w/ LGU', '2022-10-16 12:22:49'),
(44, 17, 'With valid PCO accreditation certificate', '2022-10-16 12:22:49'),
(45, 17, 'Managing head w/ 8 hrs training certification', '2022-10-16 12:22:49'),
(46, 18, 'Complete and timely submission of SMRs (quarterly)', '2022-10-16 12:22:49'),
(47, 18, 'Complete and timely submission of CMRs/CMVRs (semi-annually)', '2022-10-16 12:22:49');

-- --------------------------------------------------------

--
-- Table structure for table `survey`
--

CREATE TABLE `survey` (
  `survey_id` int(11) NOT NULL,
  `establishment_id` int(11) DEFAULT NULL,
  `department` varchar(20) COLLATE utf8_unicode_ci DEFAULT NULL,
  `app_law_PD_1586` tinyint(1) DEFAULT NULL,
  `app_law_RA_6969` tinyint(1) DEFAULT NULL,
  `app_law_RA_8749` tinyint(1) DEFAULT NULL,
  `app_law_RA_9275` tinyint(1) DEFAULT NULL,
  `app_law_RA_9003` tinyint(1) DEFAULT NULL,
  `datetime_survey` datetime DEFAULT NULL,
  `capitalization` float DEFAULT NULL,
  `authorized` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `paid_up` float DEFAULT NULL,
  `po_average_hrs_day` int(11) DEFAULT NULL,
  `po_average_days_week` int(11) DEFAULT NULL,
  `po_maximun_hrs_day` int(11) DEFAULT NULL,
  `po_maximun_hrs_week` int(11) DEFAULT NULL,
  `seasonal_variation` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `plant_empolyees_regular` int(11) DEFAULT NULL,
  `plant_empolyees_contcasual` int(11) DEFAULT NULL,
  `plant_empolyees_others` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `primary_lua_areas` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `source_water_supply` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `source_wastewater` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `points_discharge` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `name_receiveing_body_water` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `production_info_capacity` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `process_flow` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `process_description` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `mass_balance` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `findings_observations` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `remarks_recommendations` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `status` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `inspector_id` int(11) DEFAULT NULL,
  `inspector2_id` int(11) DEFAULT NULL,
  `inspector_approved` int(11) DEFAULT NULL,
  `awecmes_chief_approved` int(11) DEFAULT NULL,
  `awecmes_chief_emed_approved` int(11) DEFAULT NULL,
  `pemu_head_approved` int(11) DEFAULT NULL,
  `approval_1` int(11) DEFAULT NULL,
  `approval_2` int(11) DEFAULT NULL,
  `history_logs` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `date_updated` datetime DEFAULT NULL,
  `date_created` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `survey`
--

INSERT INTO `survey` (`survey_id`, `establishment_id`, `department`, `app_law_PD_1586`, `app_law_RA_6969`, `app_law_RA_8749`, `app_law_RA_9275`, `app_law_RA_9003`, `datetime_survey`, `capitalization`, `authorized`, `paid_up`, `po_average_hrs_day`, `po_average_days_week`, `po_maximun_hrs_day`, `po_maximun_hrs_week`, `seasonal_variation`, `plant_empolyees_regular`, `plant_empolyees_contcasual`, `plant_empolyees_others`, `primary_lua_areas`, `source_water_supply`, `source_wastewater`, `points_discharge`, `name_receiveing_body_water`, `production_info_capacity`, `process_flow`, `process_description`, `mass_balance`, `findings_observations`, `remarks_recommendations`, `status`, `inspector_id`, `inspector2_id`, `inspector_approved`, `awecmes_chief_approved`, `awecmes_chief_emed_approved`, `pemu_head_approved`, `approval_1`, `approval_2`, `history_logs`, `date_updated`, `date_created`) VALUES
(1, 1858, 'EMED - AWECMES', 0, 1, 1, 1, 0, '2022-09-01 11:35:00', 0, 'No data available ', 0, 0, 0, 0, 0, '', 0, 0, '', '', '', '', '', '', '{\"finished_product\":[{\"description\":\"No data available \",\"quantity\":\"No data available \"},{\"description\":\"\",\"quantity\":\"\"},{\"description\":\"\",\"quantity\":\"\"},{\"description\":\"\",\"quantity\":\"\"},{\"description\":\"\",\"quantity\":\"\"},{\"description\":\"\",\"quantity\":\"\"}],\"raw_material\":[{\"description\":\"No data available \",\"quantity\":\"No data available \"},{\"description\":\"\",\"quantity\":\"\"},{\"description\":\"\",\"quantity\":\"\"},{\"description\":\"\",\"quantity\":\"\"},{\"description\":\"\",\"quantity\":\"\"},{\"description\":\"\",\"quantity\":\"\"}]}', '', 'The firm ceased its operation last December 31, 2014.', '[{\"image_path\":\"https://s3.us-west-1.amazonaws.com/sanmateoprofileapp/icimes/7486591e-66af-4cc2-b910-098d7449b3e0.jpg\"}]', '[{\"findingsInput\":\"The firm was already closed and not operational since Dec. 2014.\"}]', '[{\"remarksInput\":\"For updating of establishments that are closed and not existing. \"}]', 'pending', 82, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '{\"status\":\"saved\",\"user\":\"82\",\"comment\":\"Submitted\",\"date\":\"2022-09-02 10:51:06\"},{\"status\":\"pending\",\"user\":\"82\",\"comment\":\"Submitted\",\"date\":\"2022-09-02 11:15:44\"},{\"status\":\"pending\",\"user\":\"82\",\"comment\":\"Submitted\",\"date\":\"2022-09-02 11:15:54\"}', '2022-09-09 01:11:57', '2022-09-02 02:51:06'),
(2, 2138, 'EMED - AWECMES', 0, 1, 1, 1, 1, '2022-09-01 14:33:00', 0, '-', 0, 0, 0, 0, 0, '-', 0, 0, '0', 'Commercial', 'Local WD', 'Domestic 1', '-', '-', '{\"finished_product\":[{\"description\":\"No data available \",\"quantity\":\"No data available \"},{\"description\":\"\",\"quantity\":\"\"},{\"description\":\"\",\"quantity\":\"\"},{\"description\":\"\",\"quantity\":\"\"},{\"description\":\"\",\"quantity\":\"\"},{\"description\":\"\",\"quantity\":\"\"}],\"raw_material\":[{\"description\":\"No data available \",\"quantity\":\" No data available \"},{\"description\":\"\",\"quantity\":\"\"},{\"description\":\"\",\"quantity\":\"\"},{\"description\":\"\",\"quantity\":\"\"},{\"description\":\"\",\"quantity\":\"\"},{\"description\":\"\",\"quantity\":\"\"}]}', '[{\"description\":\"\",\"image_path\":\"https://s3.us-west-1.amazonaws.com/sanmateoprofileapp/icimes/8527b737-df61-4271-ad58-e8dbb42e5d7e.jpg\",\"latitude\":\"\",\"longitude\":\"\"}]', 'The process show cover the operation of a refilling station covering an area of 1683 square meters with two units pumping/refilling station, 4 units dispensing pump for fueling position, 2 underground storage tank with a capacity of 30,280 L, one generator set one, unit office building, 1 unit public toilet, and parking area.', '[{\"image_path\":\"https://s3.us-west-1.amazonaws.com/sanmateoprofileapp/icimes/b1043ef3-5179-475b-94f7-848f30cae0e4.jpg\"}]', '[{\"findingsInput\":\"The firm has secured a valid ECC with reference no. ECC-R03-0912-0249 issued on \"},{\"findingsInput\":\"February 3, 2010. According to the Barit Barangay Hall and Municipal Hall of Candaba, there\"},{\"findingsInput\":\"is no firm within the area with the name V-tec Oil Station. Upon inspection of the coordinates \"},{\"findingsInput\":\" the ECC, there is no established gas station with the name V-tec Oil Station.\"}]', '[{\"remarksInput\":\"It is recommended to update the status of V-tec Oil Station as \\\"does not exist\\\".\"}]', 'pending', 129, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '{\"status\":\"saved\",\"user\":\"129\",\"comment\":\"Submitted\",\"date\":\"2022-09-07 14:59:01\"},{\"status\":\"pending\",\"user\":\"129\",\"comment\":\"Submitted\",\"date\":\"2022-09-09 10:41:16\"},{\"status\":\"pending\",\"user\":\"129\",\"comment\":\"Submitted\",\"date\":\"2022-09-09 10:41:22\"}', '2022-09-09 10:41:22', '2022-09-07 06:59:01');

-- --------------------------------------------------------

--
-- Table structure for table `survey_type`
--

CREATE TABLE `survey_type` (
  `id` int(11) NOT NULL,
  `name` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `date_updated` datetime DEFAULT NULL,
  `date_created` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(20) NOT NULL,
  `region` varchar(50) DEFAULT NULL,
  `username` varchar(50) NOT NULL,
  `password` tinyblob NOT NULL,
  `name_extension` varchar(20) DEFAULT NULL,
  `firstname` varchar(50) NOT NULL,
  `middlename_initial` varchar(1) DEFAULT NULL,
  `lastname` varchar(50) NOT NULL,
  `suffix` varchar(10) DEFAULT NULL,
  `position_id` int(11) DEFAULT NULL,
  `email` varchar(50) DEFAULT NULL,
  `department_id` varchar(50) NOT NULL,
  `signature` text DEFAULT NULL,
  `status` int(11) DEFAULT NULL,
  `login_status` int(11) DEFAULT NULL,
  `date_created` datetime NOT NULL,
  `date_updated` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `region`, `username`, `password`, `name_extension`, `firstname`, `middlename_initial`, `lastname`, `suffix`, `position_id`, `email`, `department_id`, `signature`, `status`, `login_status`, `date_created`, `date_updated`) VALUES
(66, NULL, 'admin', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, NULL, 'Admin', NULL, 'Admin', NULL, 12, 'test@gmail.com', '15', 'sample.png', 1, 0, '2021-10-14 16:07:15', '0000-00-00 00:00:00'),
(67, NULL, 'demo1', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, '', 'Juan', 'L', 'Valeros ', 'Jr.', 1, '', '1', 'sample.png', 1, 0, '2021-10-14 16:04:59', '2022-04-29 15:37:15'),
(68, NULL, 'demo2', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, '', 'Nelson', 'L', 'Rivera', '', 1, '', '1', 'sample.png', 1, 0, '2021-10-14 16:04:59', '2022-05-31 05:45:32'),
(69, NULL, 'demo3', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, '', 'RD', 'T', 'RD', '', 11, '', '15', 'sample.png', 1, 0, '2021-10-14 16:04:59', '2022-05-31 05:31:39'),
(70, NULL, 'demo4', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, '', 'Therence', 'L', 'Lalu', '', 9, NULL, '14', NULL, 1, 0, '2021-10-14 16:04:59', '0000-00-00 00:00:00'),
(71, NULL, 'demo5', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, '', 'Valerie', 'P', 'Cagas', '', 1, NULL, '1', NULL, 1, 0, '2021-10-14 16:04:59', '0000-00-00 00:00:00'),
(72, NULL, 'demo6', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, 'Engr.', 'Dustin', 'L', 'Tungol', '', 1, NULL, '1', NULL, 1, 0, '2021-10-14 16:04:59', '0000-00-00 00:00:00'),
(73, NULL, 'demo7', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, '', 'Ervin', 'G', 'Sevilla', '', 1, '', '1', NULL, 1, 0, '2021-10-14 16:04:59', '2022-05-12 00:52:15'),
(74, NULL, 'demo8', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, 'Engr.', 'Ian', 'S', 'Villegas', '', 1, NULL, '1', NULL, 1, 0, '2021-10-14 16:04:59', '0000-00-00 00:00:00'),
(75, NULL, 'demo9', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, '', 'Vanica Jell', 'G', 'Tabas', '', 1, NULL, '1', NULL, 1, 0, '2021-10-14 16:04:59', '0000-00-00 00:00:00'),
(76, NULL, 'demo10', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, '', 'Peniel Andrei', 'P', 'Luciano', '', 1, NULL, '1', NULL, 1, 0, '2021-10-14 16:04:59', '0000-00-00 00:00:00'),
(77, NULL, 'demo11', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, 'Engr.', 'Engr. Patricia May', 'S', 'Pasaforte', '', 1, NULL, '1', NULL, 1, 0, '2021-10-14 16:04:59', '0000-00-00 00:00:00'),
(78, NULL, 'demo12', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, '', 'Ferdinand', 'M', 'De Guzman', '', 1, NULL, '1', NULL, 1, 0, '2021-10-14 16:04:59', '0000-00-00 00:00:00'),
(79, NULL, 'demo13', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, '', 'Phoebe Mae', 'C', 'Nieto', '', 1, NULL, '1', NULL, 1, 0, '2021-10-14 16:04:59', '0000-00-00 00:00:00'),
(80, NULL, 'demo14', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, '', 'Jhon ', 'C', 'Mendoza', '', 1, NULL, '1', NULL, 1, 0, '2021-10-14 16:04:59', '0000-00-00 00:00:00'),
(81, NULL, 'demo15', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, 'Engr.', 'Eugene', 'C', 'Mendoza', '', 1, '', '1', NULL, 1, 0, '2021-10-14 16:04:59', '2022-04-20 14:18:47'),
(82, NULL, 'demo16', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, 'Engr.', 'Margarette Kaye', 'D', 'Barcelona', '', 1, '', '1', NULL, 1, 0, '2021-10-14 16:04:59', '2022-04-28 07:47:56'),
(83, NULL, 'demo17', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, 'Engr.', 'Kristine Caroline', 'R', 'Pacate', '', 1, '', '2', NULL, 1, 0, '2021-10-14 16:04:59', '2022-04-20 13:02:45'),
(84, NULL, 'demo18', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, 'Engr.', 'Ana Rhodora', 'R', 'Toroba', '', 1, NULL, '2', NULL, 1, 0, '2021-10-14 16:04:59', '0000-00-00 00:00:00'),
(85, NULL, 'demo20', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, 'Engr.', 'Arlyn', 'B', 'Trinidad', '', 1, NULL, '2', NULL, 1, 0, '2021-10-14 16:04:59', '0000-00-00 00:00:00'),
(86, NULL, 'demo21', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, 'Engr.', 'Maebelle Ann', 'G', 'Leandicho', '', 1, '', '2', NULL, 1, 0, '2021-10-14 16:04:59', '2022-05-13 00:08:00'),
(87, NULL, 'demo22', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, 'Engr.', 'Ranilo', 'S', 'Rodriguez', 'Jr.', 1, '', '2', NULL, 1, 0, '2021-10-14 16:04:59', '2022-05-31 06:38:10'),
(88, NULL, 'demo23', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, '', 'Ezra Marie', 'L', 'Lagman', '', 1, NULL, '3', 'sample.png', 1, 0, '2021-10-14 16:04:59', '0000-00-00 00:00:00'),
(89, NULL, 'demo24', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, 'Engr.', 'James', 'L', 'Romero', '', 1, NULL, '3', NULL, 1, 0, '2021-10-14 16:04:59', '0000-00-00 00:00:00'),
(90, NULL, 'demo25', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, 'Engr.', 'Nesty', 'P', 'Mendiola', '', 2, NULL, '3', NULL, 1, 0, '2021-10-14 16:04:59', '0000-00-00 00:00:00'),
(91, NULL, 'demo26', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, '', 'Jenny Rose', 'S', 'Sarmiento', '', 1, NULL, '5', NULL, 1, 0, '2021-10-14 16:04:59', '0000-00-00 00:00:00'),
(92, NULL, 'demo27', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, '', 'Wilfree Lou', 'S', 'Cortez', '', 1, NULL, '5', NULL, 1, 0, '2021-10-14 16:04:59', '0000-00-00 00:00:00'),
(93, NULL, 'demo28', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, '', 'Shirley ', '', 'Ramos', '', 2, NULL, '5', NULL, 1, 0, '2021-10-14 16:04:59', '0000-00-00 00:00:00'),
(94, NULL, 'demo29', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, 'Engr.', 'Glen Fredie', 'P', 'Aguilar', '', 1, NULL, '6', NULL, 1, 0, '2021-10-14 16:04:59', '0000-00-00 00:00:00'),
(95, NULL, 'demo30', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, '', 'Lorielyn ', 'R', 'Costales', '', 1, NULL, '6', NULL, 1, 0, '2021-10-14 16:04:59', '0000-00-00 00:00:00'),
(96, NULL, 'demo31', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, 'Engr.', 'Climaco', 'A', 'Jurado', 'Jr.', 2, NULL, '6', NULL, 1, 0, '2021-10-14 16:04:59', '0000-00-00 00:00:00'),
(97, NULL, 'demo32', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, 'Engr.', 'Aira', 'M', 'Baraceros', '', 1, '', '7', NULL, 1, 0, '2021-10-14 16:04:59', '2022-04-28 07:48:54'),
(98, NULL, 'demo33', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, '', 'Reymar ', 'A', 'Saracanlao', '', 2, NULL, '7', NULL, 1, 0, '2021-10-14 16:04:59', '0000-00-00 00:00:00'),
(99, NULL, 'demo34', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, 'Engr.', 'Vincent Joseph', 'D', 'Lagarde', '', 1, NULL, '8', NULL, 1, 0, '2021-10-14 16:04:59', '0000-00-00 00:00:00'),
(100, NULL, 'demo35', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, 'For.', 'Reynaldo', '', 'Garcia', '', 2, NULL, '8', NULL, 1, 0, '2021-10-14 16:04:59', '0000-00-00 00:00:00'),
(101, NULL, 'demo36', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, '', 'Rex', 'M', 'De Guzman', 'Jr.', 1, NULL, '9', NULL, 1, 0, '2021-10-14 16:04:59', '0000-00-00 00:00:00'),
(102, NULL, 'demo37', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, 'For.', 'Andresito', '', 'Cabalar', '', 2, NULL, '9', NULL, 1, 0, '2021-10-14 16:04:59', '0000-00-00 00:00:00'),
(103, NULL, 'demo38', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, '', 'Donald ', 'O', 'Celestial', '', 1, NULL, '10', NULL, 1, 0, '2021-10-14 16:04:59', '0000-00-00 00:00:00'),
(104, NULL, 'demo39', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, '', 'Noel', 'C', 'De Jesus', '', 1, NULL, '10', NULL, 1, 0, '2021-10-14 16:04:59', '0000-00-00 00:00:00'),
(105, NULL, 'demo40', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, 'For.', 'Redentor', '', 'Laureta', '', 2, NULL, '10', NULL, 1, 0, '2021-10-14 16:04:59', '0000-00-00 00:00:00'),
(106, NULL, 'demo41', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, 'Engr. ', 'Glen Fredie', 'P', 'Aguilar', '', 1, '', '11', NULL, 1, 0, '2021-10-14 16:04:59', '2022-05-10 02:24:00'),
(107, NULL, 'demo42', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, '', 'Janry', 'M', 'Dimal', '', 1, NULL, '11', NULL, 1, 0, '2021-10-14 16:04:59', '0000-00-00 00:00:00'),
(108, NULL, 'demo43', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, '', 'Jerehmia', 'C', 'Navarro', '', 1, NULL, '11', NULL, 1, 0, '2021-10-14 16:04:59', '0000-00-00 00:00:00'),
(109, NULL, 'demo44', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, '', 'Jessica', 'M', 'Jardinel', '', 1, NULL, '11', NULL, 1, 0, '2021-10-14 16:04:59', '0000-00-00 00:00:00'),
(110, NULL, 'demo45', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, '', 'Shaira', '', 'Celocia', '', 1, NULL, '11', NULL, 1, 0, '2021-10-14 16:04:59', '0000-00-00 00:00:00'),
(111, NULL, 'demo46', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, '', 'Earl Joseph', '', 'Torres', '', 1, NULL, '11', NULL, 1, 0, '2021-10-14 16:04:59', '0000-00-00 00:00:00'),
(112, NULL, 'demo47', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, '', 'Neil', 'S', 'Zapata', '', 1, '', '11', NULL, 1, 0, '2021-10-14 16:04:59', '2022-05-11 00:06:44'),
(113, NULL, 'demo48', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, '', 'Marlou', 'D', 'Natividad', '', 1, NULL, '11', NULL, 1, 0, '2021-10-14 16:04:59', '0000-00-00 00:00:00'),
(114, NULL, 'demo49', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, '', 'Jean Kenneth', 'M', 'Vergara', '', 1, NULL, '11', NULL, 1, 0, '2021-10-14 16:04:59', '0000-00-00 00:00:00'),
(115, NULL, 'demo50', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, '', 'Mark Lawrence', '', 'Hizon', '', 1, NULL, '11', NULL, 1, 0, '2021-10-14 16:04:59', '0000-00-00 00:00:00'),
(116, NULL, 'demo51', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, '', 'Elaine', 'D', 'Calacat', '', 1, NULL, '11', NULL, 1, 0, '2021-10-14 16:04:59', '0000-00-00 00:00:00'),
(117, NULL, 'demo52', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, '', 'Pia Monica', '', 'Apostol', '', 1, NULL, '11', NULL, 1, 0, '2021-10-14 16:04:59', '0000-00-00 00:00:00'),
(118, NULL, 'demo53', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, '', 'Jhunard', '', 'Matitu', '', 1, '', '11', NULL, 1, 0, '2021-10-14 16:04:59', '2022-05-10 00:47:26'),
(119, NULL, 'demo54', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, '', 'Mark Francis ', '', 'Munoz', '', 1, NULL, '11', NULL, 1, 0, '2021-10-14 16:04:59', '0000-00-00 00:00:00'),
(120, NULL, 'demo55', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, '', 'Redevilla', '', 'Laureta', '', 1, NULL, '11', NULL, 1, 0, '2021-10-14 16:04:59', '0000-00-00 00:00:00'),
(121, NULL, 'demo56', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, '', 'Jayson', '', 'Remetilla', '', 1, '', '11', NULL, 1, 0, '2021-10-14 16:04:59', '2022-05-31 06:00:28'),
(122, NULL, 'demo57', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, 'Engr.', 'Nesty', 'P', 'Mendiola', '', 3, NULL, '3', 'sample.png', 1, 0, '2021-10-14 16:04:59', '0000-00-00 00:00:00'),
(123, NULL, 'demo58', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, 'For.', 'Rosalie', '', 'Miclat', '', 4, NULL, '11', NULL, 1, 0, '2021-10-14 16:04:59', '0000-00-00 00:00:00'),
(124, NULL, 'demo59', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, 'Engr. ', 'Dennis', 'O', 'Celestial', '', 5, NULL, '13', 'sample.png', 1, 0, '2021-10-14 16:04:59', '0000-00-00 00:00:00'),
(125, NULL, 'test', 0x61663863343235626233343936303166303437656462616565636663306132333733366437636436, 'test', 'test', 't', 'ste', 'test', 1, 'test@gmail.com', '2', NULL, NULL, NULL, '2021-11-28 03:15:53', '0000-00-00 00:00:00'),
(126, NULL, 'test', 0x61663863343235626233343936303166303437656462616565636663306132333733366437636436, '', 'test', 't', 'test', 'test', 1, 'test@gmail.com', '2', NULL, NULL, NULL, '2021-11-28 03:18:13', '0000-00-00 00:00:00'),
(127, NULL, 'admin', 0x61663863343235626233343936303166303437656462616565636663306132333733366437636436, '', 'test', 't', 'ste', 'test', 1, 'test@gmail.com', '1', 'sample_sign1.png', NULL, NULL, '2021-11-28 03:22:01', '0000-00-00 00:00:00'),
(128, NULL, 'admin', 0x61663863343235626233343936303166303437656462616565636663306132333733366437636436, '', 'test', 't', 'ste', 'test', 1, 'test@gmail.com', '1', 'sample_sign11.png', NULL, NULL, '2021-11-28 03:22:52', '0000-00-00 00:00:00'),
(129, NULL, 'demo60', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, '', 'Mary Lorenz', 'P', 'Barotac', '', 1, 'sample@gmail.com', '1', 'sample1.png', NULL, NULL, '2022-04-11 09:36:35', '2022-04-28 07:50:10'),
(130, NULL, 'demo61', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, '', 'Ervin', '', 'Sevilla', '', 1, 'sample@gmail.com', '1', 'sample2.png', NULL, NULL, '2022-04-11 09:43:26', '0000-00-00 00:00:00'),
(131, NULL, 'demo100', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, '', 'Ranilo', 'S', 'Rodriguez', '', 1, 'rsrodriguez@gmail.com', '2', NULL, NULL, NULL, '2022-04-28 16:01:00', '2022-05-10 01:31:20'),
(132, NULL, 'demo101', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, '', 'Ron Joshua', 'D', 'Mangalindan', '', 1, 'ron.mangalindan1996@gmail.com', '1', NULL, NULL, NULL, '2022-04-29 07:59:41', '2022-05-30 01:34:15'),
(133, NULL, 'demolegal', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, 'Jane', 'Ljane', 'S', 'Salas', 'Jane', 9, 'Ljanesalas@gmail.com', '14', NULL, NULL, NULL, '2022-05-24 13:09:05', '2022-05-24 05:14:26'),
(134, NULL, 'demolegal1', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, '', 'Ron Ivan', '', 'PeÃ±a', '', 9, 'RonIvan@gmail.com', '14', 'Screenshot_2022-03-01_082224.png', NULL, NULL, '2022-05-31 12:47:42', '0000-00-00 00:00:00'),
(135, NULL, 'demochieflegal', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, 'Atty.', 'Gloria', '', 'Dulnuan', '', 10, 'chieflegal@gmail.com', '14', 'Webinar_4.png', NULL, NULL, '2022-05-31 12:55:50', '0000-00-00 00:00:00'),
(136, NULL, 'demochiefemed', 0x30656163313530616535303164623330396661363464663239623732363933613736373730303962, 'Engr.', 'Dennis', 'O', 'Celestial', '', 5, 'emedr3@gmail.com', '13', 'eth2.png', NULL, NULL, '2022-05-31 14:53:36', '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `users_assigned_area`
--

CREATE TABLE `users_assigned_area` (
  `id` int(11) NOT NULL,
  `inspector_id` int(11) DEFAULT NULL,
  `municipality_id` int(11) DEFAULT NULL,
  `date_updated` datetime DEFAULT NULL,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `users_assigned_area`
--

INSERT INTO `users_assigned_area` (`id`, `inspector_id`, `municipality_id`, `date_updated`, `date_created`) VALUES
(1, 67, 26, NULL, '2022-10-16 12:22:49'),
(2, 68, 32, NULL, '2022-10-16 12:22:49'),
(3, 97, 22, NULL, '2022-10-16 12:22:49'),
(4, 67, 119, NULL, '2022-10-16 12:22:49'),
(5, 67, 40, NULL, '2022-10-16 12:22:49'),
(6, 128, 3, NULL, '2022-10-16 12:22:49'),
(7, 128, 6, NULL, '2022-10-16 12:22:49'),
(8, 88, 1, '2022-02-01 15:36:28', '2022-10-16 12:22:49'),
(9, 88, 3, '2022-02-01 15:37:41', '2022-10-16 12:22:49'),
(10, 87, 83, NULL, '2022-10-16 12:22:49'),
(11, 112, 12, NULL, '2022-10-16 12:22:49'),
(12, 82, 26, NULL, '2022-10-16 12:22:49'),
(13, 129, 26, NULL, '2022-10-16 12:22:49'),
(14, 130, 33, NULL, '2022-10-16 12:22:49'),
(15, 118, 80, NULL, '2022-10-16 12:22:49'),
(16, 107, 19, NULL, '2022-10-16 12:22:49'),
(17, 86, 92, NULL, '2022-10-16 12:22:49'),
(18, 117, 42, NULL, '2022-10-16 12:22:49'),
(28, 81, 107, NULL, '2022-10-16 12:22:49'),
(29, 81, 115, NULL, '2022-10-16 12:22:49'),
(30, 73, 32, NULL, '2022-10-16 12:22:49'),
(31, 73, 33, NULL, '2022-10-16 12:22:49'),
(32, 73, 36, NULL, '2022-10-16 12:22:49'),
(33, 73, 43, NULL, '2022-10-16 12:22:49'),
(34, 87, 83, NULL, '2022-10-16 12:22:49'),
(35, 87, 83, NULL, '2022-10-16 12:22:49'),
(36, 87, 83, NULL, '2022-10-16 12:22:49'),
(37, 87, 83, NULL, '2022-10-16 12:22:49'),
(38, 68, 32, NULL, '2022-10-16 12:22:49'),
(39, 68, 33, NULL, '2022-10-16 12:22:49'),
(40, 68, 32, NULL, '2022-10-16 12:22:49'),
(41, 68, 33, NULL, '2022-10-16 12:22:49'),
(42, 68, 36, NULL, '2022-10-16 12:22:49'),
(43, 82, 26, NULL, '2022-10-16 12:22:49'),
(44, 82, 32, NULL, '2022-10-16 12:22:49'),
(45, 82, 33, NULL, '2022-10-16 12:22:49'),
(46, 82, 26, NULL, '2022-10-16 12:22:49'),
(47, 82, 32, NULL, '2022-10-16 12:22:49'),
(48, 82, 33, NULL, '2022-10-16 12:22:49'),
(49, 68, 32, NULL, '2022-10-16 12:22:49'),
(50, 68, 33, NULL, '2022-10-16 12:22:49'),
(51, 68, 36, NULL, '2022-10-16 12:22:49'),
(52, 68, 32, NULL, '2022-10-16 12:22:49'),
(53, 68, 33, NULL, '2022-10-16 12:22:49'),
(54, 68, 36, NULL, '2022-10-16 12:22:49'),
(55, 68, 32, NULL, '2022-10-16 12:22:49'),
(56, 68, 33, NULL, '2022-10-16 12:22:49'),
(57, 68, 36, NULL, '2022-10-16 12:22:49'),
(58, 73, 32, NULL, '2022-10-16 12:22:49'),
(59, 73, 33, NULL, '2022-10-16 12:22:49'),
(60, 73, 36, NULL, '2022-10-16 12:22:49'),
(61, 73, 43, NULL, '2022-10-16 12:22:49'),
(62, 82, 26, NULL, '2022-10-16 12:22:49'),
(63, 82, 32, NULL, '2022-10-16 12:22:49'),
(64, 82, 33, NULL, '2022-10-16 12:22:49'),
(65, 97, 22, NULL, '2022-10-16 12:22:49'),
(66, 129, 26, NULL, '2022-10-16 12:22:49'),
(67, 129, 32, NULL, '2022-10-16 12:22:49'),
(68, 129, 33, NULL, '2022-10-16 12:22:49'),
(69, 129, 40, NULL, '2022-10-16 12:22:49'),
(70, 132, 26, NULL, '2022-10-16 12:22:49'),
(71, 132, 32, NULL, '2022-10-16 12:22:49'),
(72, 132, 33, NULL, '2022-10-16 12:22:49'),
(73, 132, 36, NULL, '2022-10-16 12:22:49'),
(74, 118, 23, NULL, '2022-10-16 12:22:49'),
(75, 118, 29, NULL, '2022-10-16 12:22:49'),
(76, 118, 30, NULL, '2022-10-16 12:22:49'),
(77, 118, 80, NULL, '2022-10-16 12:22:49'),
(78, 132, 26, NULL, '2022-10-16 12:22:49'),
(79, 132, 32, NULL, '2022-10-16 12:22:49'),
(80, 132, 33, NULL, '2022-10-16 12:22:49'),
(81, 132, 36, NULL, '2022-10-16 12:22:49'),
(82, 132, 40, NULL, '2022-10-16 12:22:49'),
(83, 87, 83, NULL, '2022-10-16 12:22:49'),
(84, 67, 21, NULL, '2022-10-16 12:22:49'),
(85, 67, 26, NULL, '2022-10-16 12:22:49'),
(86, 67, 40, NULL, '2022-10-16 12:22:49'),
(87, 67, 119, NULL, '2022-10-16 12:22:49'),
(88, 67, 23, NULL, '2022-10-16 12:22:49'),
(89, 67, 26, NULL, '2022-10-16 12:22:49'),
(90, 67, 40, NULL, '2022-10-16 12:22:49'),
(91, 67, 119, NULL, '2022-10-16 12:22:49'),
(92, 67, 26, NULL, '2022-10-16 12:22:49'),
(93, 67, 40, NULL, '2022-10-16 12:22:49'),
(94, 67, 119, NULL, '2022-10-16 12:22:49'),
(95, 67, 26, NULL, '2022-10-16 12:22:49'),
(96, 67, 40, NULL, '2022-10-16 12:22:49'),
(97, 67, 119, NULL, '2022-10-16 12:22:49'),
(98, 87, 83, NULL, '2022-10-16 12:22:49'),
(99, 118, 23, NULL, '2022-10-16 12:22:49'),
(100, 118, 29, NULL, '2022-10-16 12:22:49'),
(101, 118, 30, NULL, '2022-10-16 12:22:49'),
(102, 118, 80, NULL, '2022-10-16 12:22:49'),
(103, 86, 92, NULL, '2022-10-16 12:22:49'),
(104, 86, 92, NULL, '2022-10-16 12:22:49'),
(105, 86, 92, NULL, '2022-10-16 12:22:49'),
(106, 86, 92, NULL, '2022-10-16 12:22:49'),
(107, 86, 92, NULL, '2022-10-16 12:22:49'),
(108, 86, 92, NULL, '2022-10-16 12:22:49'),
(109, 106, 10, NULL, '2022-10-16 12:22:49'),
(110, 106, 14, NULL, '2022-10-16 12:22:49'),
(111, 106, 15, NULL, '2022-10-16 12:22:49'),
(112, 106, 16, NULL, '2022-10-16 12:22:49'),
(113, 106, 18, NULL, '2022-10-16 12:22:49'),
(114, 106, 19, NULL, '2022-10-16 12:22:49'),
(115, 87, 83, NULL, '2022-10-16 12:22:49'),
(116, 87, 83, NULL, '2022-10-16 12:22:49'),
(117, 87, 83, NULL, '2022-10-16 12:22:49'),
(118, 87, 83, NULL, '2022-10-16 12:22:49'),
(119, 87, 83, NULL, '2022-10-16 12:22:49'),
(120, 87, 83, NULL, '2022-10-16 12:22:49'),
(121, 87, 83, NULL, '2022-10-16 12:22:49'),
(122, 87, 83, NULL, '2022-10-16 12:22:49'),
(123, 87, 83, NULL, '2022-10-16 12:22:49'),
(124, 87, 83, NULL, '2022-10-16 12:22:49'),
(125, 87, 83, NULL, '2022-10-16 12:22:49'),
(126, 87, 83, NULL, '2022-10-16 12:22:49'),
(127, 87, 83, NULL, '2022-10-16 12:22:49'),
(128, 87, 83, NULL, '2022-10-16 12:22:49'),
(129, 87, 83, NULL, '2022-10-16 12:22:49'),
(130, 87, 83, NULL, '2022-10-16 12:22:49'),
(131, 87, 83, NULL, '2022-10-16 12:22:49'),
(132, 87, 83, NULL, '2022-10-16 12:22:49'),
(133, 87, 83, NULL, '2022-10-16 12:22:49'),
(134, 86, 92, NULL, '2022-10-16 12:22:49'),
(135, 112, 11, NULL, '2022-10-16 12:22:49'),
(136, 112, 23, NULL, '2022-10-16 12:22:49'),
(137, 112, 83, NULL, '2022-10-16 12:22:49'),
(138, 121, 11, NULL, '2022-10-16 12:22:49'),
(139, 121, 23, NULL, '2022-10-16 12:22:49'),
(140, 121, 31, NULL, '2022-10-16 12:22:49'),
(141, 121, 39, NULL, '2022-10-16 12:22:49'),
(142, 121, 83, NULL, '2022-10-16 12:22:49'),
(143, 73, 29, NULL, '2022-10-16 12:22:49'),
(144, 73, 32, NULL, '2022-10-16 12:22:49'),
(145, 73, 33, NULL, '2022-10-16 12:22:49'),
(146, 73, 36, NULL, '2022-10-16 12:22:49'),
(147, 73, 43, NULL, '2022-10-16 12:22:49'),
(148, 86, 92, NULL, '2022-10-16 12:22:49'),
(149, 86, 92, NULL, '2022-10-16 12:22:49'),
(150, 86, 92, NULL, '2022-10-16 12:22:49'),
(151, 86, 92, NULL, '2022-10-16 12:22:49'),
(152, 86, 92, NULL, '2022-10-16 12:22:49'),
(153, 86, 92, NULL, '2022-10-16 12:22:49'),
(154, 86, 92, NULL, '2022-10-16 12:22:49'),
(155, 86, 92, NULL, '2022-10-16 12:22:49'),
(156, 86, 92, NULL, '2022-10-16 12:22:49'),
(157, 86, 92, NULL, '2022-10-16 12:22:49'),
(158, 86, 92, NULL, '2022-10-16 12:22:49'),
(159, 86, 92, NULL, '2022-10-16 12:22:49'),
(160, 132, 26, NULL, '2022-10-16 12:22:49'),
(161, 132, 32, NULL, '2022-10-16 12:22:49'),
(162, 132, 33, NULL, '2022-10-16 12:22:49'),
(163, 132, 36, NULL, '2022-10-16 12:22:49'),
(164, 132, 40, NULL, '2022-10-16 12:22:49'),
(165, 132, 42, NULL, '2022-10-16 12:22:49'),
(166, 133, 32, NULL, '2022-10-16 12:22:49'),
(167, 133, 33, NULL, '2022-10-16 12:22:49'),
(168, 133, 35, NULL, '2022-10-16 12:22:49'),
(169, 133, 36, NULL, '2022-10-16 12:22:49'),
(170, 133, 40, NULL, '2022-10-16 12:22:49'),
(171, 133, 42, NULL, '2022-10-16 12:22:49'),
(172, 133, 32, NULL, '2022-10-16 12:22:49'),
(173, 133, 33, NULL, '2022-10-16 12:22:49'),
(174, 133, 35, NULL, '2022-10-16 12:22:49'),
(175, 133, 36, NULL, '2022-10-16 12:22:49'),
(176, 133, 40, NULL, '2022-10-16 12:22:49'),
(177, 133, 42, NULL, '2022-10-16 12:22:49'),
(178, 133, 43, NULL, '2022-10-16 12:22:49'),
(179, 132, 26, NULL, '2022-10-16 12:22:49'),
(180, 132, 32, NULL, '2022-10-16 12:22:49'),
(181, 132, 33, NULL, '2022-10-16 12:22:49'),
(182, 132, 36, NULL, '2022-10-16 12:22:49'),
(183, 132, 40, NULL, '2022-10-16 12:22:49'),
(184, 132, 42, NULL, '2022-10-16 12:22:49'),
(185, 132, 43, NULL, '2022-10-16 12:22:49'),
(186, 68, 32, NULL, '2022-10-16 12:22:49'),
(187, 68, 33, NULL, '2022-10-16 12:22:49'),
(188, 68, 36, NULL, '2022-10-16 12:22:49'),
(189, 68, 32, NULL, '2022-10-16 12:22:49'),
(190, 68, 33, NULL, '2022-10-16 12:22:49'),
(191, 68, 36, NULL, '2022-10-16 12:22:49'),
(192, 121, 11, NULL, '2022-10-16 12:22:49'),
(193, 121, 23, NULL, '2022-10-16 12:22:49'),
(194, 121, 31, NULL, '2022-10-16 12:22:49'),
(195, 121, 39, NULL, '2022-10-16 12:22:49'),
(196, 121, 83, NULL, '2022-10-16 12:22:49'),
(197, 121, 92, NULL, '2022-10-16 12:22:49'),
(198, 87, 83, NULL, '2022-10-16 12:22:49'),
(199, 136, 22, NULL, '2022-10-16 12:22:49'),
(200, 136, 32, NULL, '2022-10-16 12:22:49'),
(201, 136, 33, NULL, '2022-10-16 12:22:49'),
(202, 136, 36, NULL, '2022-10-16 12:22:49'),
(203, 136, 38, NULL, '2022-10-16 12:22:49'),
(204, 136, 39, NULL, '2022-10-16 12:22:49'),
(205, 136, 40, NULL, '2022-10-16 12:22:49'),
(206, 136, 42, NULL, '2022-10-16 12:22:49'),
(207, 136, 43, NULL, '2022-10-16 12:22:49'),
(208, 136, 22, NULL, '2022-10-16 12:22:49'),
(209, 136, 32, NULL, '2022-10-16 12:22:49'),
(210, 136, 33, NULL, '2022-10-16 12:22:49'),
(211, 136, 36, NULL, '2022-10-16 12:22:49'),
(212, 136, 38, NULL, '2022-10-16 12:22:49'),
(213, 136, 39, NULL, '2022-10-16 12:22:49'),
(214, 136, 40, NULL, '2022-10-16 12:22:49'),
(215, 136, 42, NULL, '2022-10-16 12:22:49'),
(216, 136, 43, NULL, '2022-10-16 12:22:49'),
(217, 133, 32, NULL, '2022-10-16 12:22:49'),
(218, 133, 33, NULL, '2022-10-16 12:22:49'),
(219, 133, 35, NULL, '2022-10-16 12:22:49'),
(220, 133, 36, NULL, '2022-10-16 12:22:49'),
(221, 133, 40, NULL, '2022-10-16 12:22:49'),
(222, 133, 42, NULL, '2022-10-16 12:22:49'),
(223, 133, 43, NULL, '2022-10-16 12:22:49'),
(224, 132, 26, NULL, '2022-10-16 12:22:49'),
(225, 132, 32, NULL, '2022-10-16 12:22:49'),
(226, 132, 33, NULL, '2022-10-16 12:22:49'),
(227, 132, 36, NULL, '2022-10-16 12:22:49'),
(228, 132, 40, NULL, '2022-10-16 12:22:49'),
(229, 132, 42, NULL, '2022-10-16 12:22:49'),
(230, 132, 43, NULL, '2022-10-16 12:22:49'),
(231, 130, 33, NULL, '2022-10-16 12:22:49'),
(232, 129, 26, NULL, '2022-10-16 12:22:49'),
(233, 129, 32, NULL, '2022-10-16 12:22:49'),
(234, 129, 33, NULL, '2022-10-16 12:22:49'),
(235, 129, 40, NULL, '2022-10-16 12:22:49'),
(236, 121, 11, NULL, '2022-10-16 12:22:49'),
(237, 121, 23, NULL, '2022-10-16 12:22:49'),
(238, 121, 31, NULL, '2022-10-16 12:22:49'),
(239, 121, 39, NULL, '2022-10-16 12:22:49'),
(240, 121, 83, NULL, '2022-10-16 12:22:49'),
(241, 121, 92, NULL, '2022-10-16 12:22:49'),
(242, 118, 23, NULL, '2022-10-16 12:22:49'),
(243, 118, 29, NULL, '2022-10-16 12:22:49'),
(244, 118, 30, NULL, '2022-10-16 12:22:49'),
(245, 118, 80, NULL, '2022-10-16 12:22:49'),
(246, 117, 42, NULL, '2022-10-16 12:22:49'),
(247, 112, 11, NULL, '2022-10-16 12:22:49'),
(248, 112, 12, NULL, '2022-10-16 12:22:49'),
(249, 112, 23, NULL, '2022-10-16 12:22:49'),
(250, 112, 83, NULL, '2022-10-16 12:22:49'),
(251, 107, 19, NULL, '2022-10-16 12:22:49'),
(252, 106, 10, NULL, '2022-10-16 12:22:49'),
(253, 106, 14, NULL, '2022-10-16 12:22:49'),
(254, 106, 15, NULL, '2022-10-16 12:22:49'),
(255, 106, 16, NULL, '2022-10-16 12:22:49'),
(256, 106, 18, NULL, '2022-10-16 12:22:49'),
(257, 106, 19, NULL, '2022-10-16 12:22:49'),
(258, 97, 22, NULL, '2022-10-16 12:22:49'),
(259, 97, 22, NULL, '2022-10-16 12:22:49'),
(260, 86, 92, NULL, '2022-10-16 12:22:49'),
(261, 88, 1, NULL, '2022-10-16 12:22:49'),
(262, 88, 3, NULL, '2022-10-16 12:22:49'),
(263, 81, 107, NULL, '2022-10-16 12:22:49'),
(264, 81, 115, NULL, '2022-10-16 12:22:49'),
(265, 68, 32, NULL, '2022-10-16 12:22:49'),
(266, 68, 33, NULL, '2022-10-16 12:22:49'),
(267, 68, 36, NULL, '2022-10-16 12:22:49'),
(268, 67, 21, NULL, '2022-10-16 12:22:49'),
(269, 67, 23, NULL, '2022-10-16 12:22:49'),
(270, 67, 26, NULL, '2022-10-16 12:22:49'),
(271, 67, 40, NULL, '2022-10-16 12:22:49'),
(272, 67, 119, NULL, '2022-10-16 12:22:49'),
(273, 82, 26, NULL, '2022-10-16 12:22:49'),
(274, 82, 32, NULL, '2022-10-16 12:22:49'),
(275, 82, 33, NULL, '2022-10-16 12:22:49'),
(276, 87, 83, NULL, '2022-10-16 12:22:49'),
(277, 73, 29, NULL, '2022-10-16 12:22:49'),
(278, 73, 32, NULL, '2022-10-16 12:22:49'),
(279, 73, 33, NULL, '2022-10-16 12:22:49'),
(280, 73, 36, NULL, '2022-10-16 12:22:49'),
(281, 73, 43, NULL, '2022-10-16 12:22:49'),
(282, 82, 26, NULL, '2022-10-16 12:22:49'),
(283, 82, 32, NULL, '2022-10-16 12:22:49'),
(284, 82, 33, NULL, '2022-10-16 12:22:49'),
(285, 129, 26, NULL, '2022-10-16 12:22:49'),
(286, 129, 32, NULL, '2022-10-16 12:22:49'),
(287, 129, 33, NULL, '2022-10-16 12:22:49'),
(288, 129, 40, NULL, '2022-10-16 12:22:49'),
(289, 129, 26, NULL, '2022-10-16 12:22:49'),
(290, 129, 32, NULL, '2022-10-16 12:22:49'),
(291, 129, 33, NULL, '2022-10-16 12:22:49'),
(292, 129, 40, NULL, '2022-10-16 12:22:49');

-- --------------------------------------------------------

--
-- Table structure for table `users_assigned_nb`
--

CREATE TABLE `users_assigned_nb` (
  `id` int(11) NOT NULL,
  `inspector_id` int(11) DEFAULT NULL,
  `nb_specsubtype_id` int(11) DEFAULT NULL,
  `date_updated` datetime DEFAULT NULL,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `users_assigned_nb`
--

INSERT INTO `users_assigned_nb` (`id`, `inspector_id`, `nb_specsubtype_id`, `date_updated`, `date_created`) VALUES
(1, 83, 75, NULL, '2022-10-16 12:22:49'),
(2, 83, 46, NULL, '2022-10-16 12:22:49'),
(3, 87, 46, NULL, '2022-10-16 12:22:49'),
(5, 87, 97, NULL, '2022-10-16 12:22:49'),
(6, 87, 1, NULL, '2022-10-16 12:22:49'),
(7, 131, 92, NULL, '2022-10-16 12:22:49'),
(8, 131, 7, NULL, '2022-10-16 12:22:49'),
(9, 131, 8, NULL, '2022-10-16 12:22:49'),
(22, 131, 75, NULL, '2022-10-16 12:22:49'),
(25, 86, 92, NULL, '2022-10-16 12:22:49'),
(27, 86, 7, NULL, '2022-10-16 12:22:49'),
(30, 86, 75, NULL, '2022-10-16 12:22:49'),
(48, 86, 10, NULL, '2022-10-16 12:22:49'),
(75, 86, 86, NULL, '2022-10-16 12:22:49'),
(76, 86, 1, NULL, '2022-10-16 12:22:49'),
(77, 87, 74, NULL, '2022-10-16 12:22:49');

-- --------------------------------------------------------

--
-- Table structure for table `users_department`
--

CREATE TABLE `users_department` (
  `department_id` int(10) NOT NULL,
  `department_name` varchar(20) NOT NULL,
  `province_id` int(11) DEFAULT NULL,
  `date_added` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `users_department`
--

INSERT INTO `users_department` (`department_id`, `department_name`, `province_id`, `date_added`) VALUES
(1, 'EMED - AWECMES', NULL, '2022-10-16 12:22:49'),
(2, 'EMED-HAZ-AWECMES', NULL, '2022-10-16 12:22:49'),
(3, 'PEMU AURORA', 1, '2022-10-16 12:22:49'),
(5, 'PEMU NUEVA ECIJA', 2, '2022-10-16 12:22:49'),
(6, 'PEMU BATAAN', 3, '2022-10-16 12:22:49'),
(7, 'PEMU BULACAN', 4, '2022-10-16 12:22:49'),
(8, 'PEMU PAMPANGA', 5, '2022-10-16 12:22:49'),
(9, 'PEMU TARLAC', 6, '2022-10-16 12:22:49'),
(10, 'PEMU ZAMBALES', 7, '2022-10-16 12:22:49'),
(11, 'MANILA BAY UNIT', NULL, '2022-10-16 12:22:49'),
(13, 'EMED', NULL, '2022-10-16 12:22:49'),
(14, 'LEGAL', NULL, '2022-10-16 12:22:49'),
(15, 'Administrator', NULL, '2022-10-16 12:22:49');

-- --------------------------------------------------------

--
-- Table structure for table `users_positions`
--

CREATE TABLE `users_positions` (
  `id` int(11) NOT NULL,
  `position_name` varchar(40) COLLATE utf8_unicode_ci NOT NULL,
  `action_level` int(11) NOT NULL,
  `description` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `date_added` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `users_positions`
--

INSERT INTO `users_positions` (`id`, `position_name`, `action_level`, `description`, `date_added`) VALUES
(1, 'Inspector', 2, NULL, '2022-10-16 12:22:49'),
(2, 'Pemu Head', 1, NULL, '2022-10-16 12:22:49'),
(3, 'AWECMES Chief', 1, NULL, '2022-10-16 12:22:49'),
(4, 'MBU Focal Person', 1, NULL, '2022-10-16 12:22:49'),
(5, 'EMED Chief', 1, NULL, '2022-10-16 12:22:49'),
(9, 'Legal Staff', 2, NULL, '2022-10-16 12:22:49'),
(10, 'Chief Legal', 1, NULL, '2022-10-16 12:22:49'),
(11, 'Regional Director', 1, NULL, '2022-10-16 12:22:49'),
(12, 'Administrator', 1, NULL, '2022-10-16 12:22:49');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`announcement_id`);

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`log_id`);

--
-- Indexes for table `cir_aqm`
--
ALTER TABLE `cir_aqm`
  ADD PRIMARY KEY (`cir_id`);

--
-- Indexes for table `cir_aqm_compliance`
--
ALTER TABLE `cir_aqm_compliance`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cir_aqm_emission`
--
ALTER TABLE `cir_aqm_emission`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cir_aqm_permits`
--
ALTER TABLE `cir_aqm_permits`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cir_aqm_requirements`
--
ALTER TABLE `cir_aqm_requirements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cir_eia`
--
ALTER TABLE `cir_eia`
  ADD PRIMARY KEY (`cir_id`);

--
-- Indexes for table `cir_eia_compliance`
--
ALTER TABLE `cir_eia_compliance`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cir_eia_compliance_ecc`
--
ALTER TABLE `cir_eia_compliance_ecc`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cir_eia_permits`
--
ALTER TABLE `cir_eia_permits`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cir_eia_requirements`
--
ALTER TABLE `cir_eia_requirements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cir_hwm`
--
ALTER TABLE `cir_hwm`
  ADD PRIMARY KEY (`cir_id`);

--
-- Indexes for table `cir_hwm_compliance`
--
ALTER TABLE `cir_hwm_compliance`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cir_hwm_permits`
--
ALTER TABLE `cir_hwm_permits`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cir_hwm_requirements`
--
ALTER TABLE `cir_hwm_requirements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cir_hwm_types`
--
ALTER TABLE `cir_hwm_types`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cir_wqm`
--
ALTER TABLE `cir_wqm`
  ADD PRIMARY KEY (`cir_id`);

--
-- Indexes for table `cir_wqm_permits`
--
ALTER TABLE `cir_wqm_permits`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `environmental_law`
--
ALTER TABLE `environmental_law`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `establishment`
--
ALTER TABLE `establishment`
  ADD PRIMARY KEY (`establishment_id`);

--
-- Indexes for table `establishment_products`
--
ALTER TABLE `establishment_products`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `form_type`
--
ALTER TABLE `form_type`
  ADD PRIMARY KEY (`form_id`);

--
-- Indexes for table `icir`
--
ALTER TABLE `icir`
  ADD PRIMARY KEY (`icir_id`);

--
-- Indexes for table `icir_permits`
--
ALTER TABLE `icir_permits`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `icir_summary_compliance`
--
ALTER TABLE `icir_summary_compliance`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `municipality`
--
ALTER TABLE `municipality`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `nature_business_spec_subtype`
--
ALTER TABLE `nature_business_spec_subtype`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `nature_business_subtype`
--
ALTER TABLE `nature_business_subtype`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `nature_business_type`
--
ALTER TABLE `nature_business_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notice_violation`
--
ALTER TABLE `notice_violation`
  ADD PRIMARY KEY (`nov_id`);

--
-- Indexes for table `permits`
--
ALTER TABLE `permits`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `province`
--
ALTER TABLE `province`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `psic`
--
ALTER TABLE `psic`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `psic_code`
--
ALTER TABLE `psic_code`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `region`
--
ALTER TABLE `region`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sc_citation`
--
ALTER TABLE `sc_citation`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sc_citation_condition`
--
ALTER TABLE `sc_citation_condition`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sc_requirements`
--
ALTER TABLE `sc_requirements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `survey`
--
ALTER TABLE `survey`
  ADD PRIMARY KEY (`survey_id`);

--
-- Indexes for table `survey_type`
--
ALTER TABLE `survey_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `users_assigned_area`
--
ALTER TABLE `users_assigned_area`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users_assigned_nb`
--
ALTER TABLE `users_assigned_nb`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users_department`
--
ALTER TABLE `users_department`
  ADD PRIMARY KEY (`department_id`);

--
-- Indexes for table `users_positions`
--
ALTER TABLE `users_positions`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `announcements`
--
ALTER TABLE `announcements`
  MODIFY `announcement_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `log_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `cir_aqm`
--
ALTER TABLE `cir_aqm`
  MODIFY `cir_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cir_aqm_compliance`
--
ALTER TABLE `cir_aqm_compliance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cir_aqm_emission`
--
ALTER TABLE `cir_aqm_emission`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cir_aqm_permits`
--
ALTER TABLE `cir_aqm_permits`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cir_aqm_requirements`
--
ALTER TABLE `cir_aqm_requirements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT for table `cir_eia`
--
ALTER TABLE `cir_eia`
  MODIFY `cir_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cir_eia_compliance`
--
ALTER TABLE `cir_eia_compliance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cir_eia_compliance_ecc`
--
ALTER TABLE `cir_eia_compliance_ecc`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cir_eia_permits`
--
ALTER TABLE `cir_eia_permits`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cir_eia_requirements`
--
ALTER TABLE `cir_eia_requirements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `cir_hwm`
--
ALTER TABLE `cir_hwm`
  MODIFY `cir_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cir_hwm_compliance`
--
ALTER TABLE `cir_hwm_compliance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cir_hwm_permits`
--
ALTER TABLE `cir_hwm_permits`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cir_hwm_requirements`
--
ALTER TABLE `cir_hwm_requirements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=73;

--
-- AUTO_INCREMENT for table `cir_hwm_types`
--
ALTER TABLE `cir_hwm_types`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cir_wqm`
--
ALTER TABLE `cir_wqm`
  MODIFY `cir_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cir_wqm_permits`
--
ALTER TABLE `cir_wqm_permits`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `environmental_law`
--
ALTER TABLE `environmental_law`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `establishment`
--
ALTER TABLE `establishment`
  MODIFY `establishment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3011;

--
-- AUTO_INCREMENT for table `establishment_products`
--
ALTER TABLE `establishment_products`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT for table `form_type`
--
ALTER TABLE `form_type`
  MODIFY `form_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `icir`
--
ALTER TABLE `icir`
  MODIFY `icir_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `icir_permits`
--
ALTER TABLE `icir_permits`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=356;

--
-- AUTO_INCREMENT for table `icir_summary_compliance`
--
ALTER TABLE `icir_summary_compliance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `municipality`
--
ALTER TABLE `municipality`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=134;

--
-- AUTO_INCREMENT for table `nature_business_spec_subtype`
--
ALTER TABLE `nature_business_spec_subtype`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=120;

--
-- AUTO_INCREMENT for table `nature_business_subtype`
--
ALTER TABLE `nature_business_subtype`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `nature_business_type`
--
ALTER TABLE `nature_business_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `notice_violation`
--
ALTER TABLE `notice_violation`
  MODIFY `nov_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `permits`
--
ALTER TABLE `permits`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `province`
--
ALTER TABLE `province`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `psic`
--
ALTER TABLE `psic`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=365;

--
-- AUTO_INCREMENT for table `psic_code`
--
ALTER TABLE `psic_code`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=96;

--
-- AUTO_INCREMENT for table `region`
--
ALTER TABLE `region`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `sc_citation`
--
ALTER TABLE `sc_citation`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `sc_citation_condition`
--
ALTER TABLE `sc_citation_condition`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `sc_requirements`
--
ALTER TABLE `sc_requirements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `survey`
--
ALTER TABLE `survey`
  MODIFY `survey_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `survey_type`
--
ALTER TABLE `survey_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=137;

--
-- AUTO_INCREMENT for table `users_assigned_area`
--
ALTER TABLE `users_assigned_area`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=293;

--
-- AUTO_INCREMENT for table `users_assigned_nb`
--
ALTER TABLE `users_assigned_nb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=78;

--
-- AUTO_INCREMENT for table `users_department`
--
ALTER TABLE `users_department`
  MODIFY `department_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `users_positions`
--
ALTER TABLE `users_positions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
