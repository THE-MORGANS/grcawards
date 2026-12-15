-- GRC Awards: everything for the two NEW databases, MIDDLE EAST AND ASIA-PACIFIC and AMERICAS.
-- Import once into each, while it is empty.
-- Do not import it into Africa or Europe.


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `admins` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `firstname` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lastname` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role_id` bigint unsigned NOT NULL,
  `is_super` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `admins_role_id_foreign` (`role_id`),
  CONSTRAINT `admins_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

INSERT INTO `admins` VALUES (1,'System','Account','system@example.invalid',NULL,1,0,NULL,NULL);
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `award_activation_history` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `award_program_id` bigint unsigned NOT NULL,
  `action` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `admin_id` bigint unsigned DEFAULT NULL,
  `reason` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `award_activation_history_award_program_id_index` (`award_program_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `award_demotions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `award_id` bigint unsigned NOT NULL,
  `nominee_id` bigint unsigned NOT NULL,
  `reason` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `admin_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `award_demotions_award_id_id_index` (`award_id`,`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `award_programs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `year` year NOT NULL,
  `location` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `admin_id` bigint unsigned NOT NULL,
  `status` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `nominations_opens_at` datetime DEFAULT NULL,
  `nominations_closes_at` datetime DEFAULT NULL,
  `judging_opens_at` datetime DEFAULT NULL,
  `judging_closes_at` datetime DEFAULT NULL,
  `voting_opens_at` datetime DEFAULT NULL,
  `voting_closes_at` datetime DEFAULT NULL,
  `dates_confirmed` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `award_programs_admin_id_foreign` (`admin_id`),
  CONSTRAINT `award_programs_admin_id_foreign` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

INSERT INTO `award_programs` VALUES (3,'GRCFinCrimeAwards2027',2027,'TBD',1,0,'2026-12-15 12:41:38','2026-12-15 12:41:38','2027-02-01 00:00:00','2027-03-31 23:59:00','2027-04-12 00:00:00','2027-05-16 23:59:00','2027-05-24 00:00:00','2027-06-30 23:59:00',0);
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `award_rubric_criteria` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `award_id` bigint unsigned NOT NULL,
  `label` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `weight_pct` tinyint unsigned NOT NULL,
  `sort_order` tinyint unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `award_rubric_criteria_award_id_index` (`award_id`)
) ENGINE=InnoDB AUTO_INCREMENT=151 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

INSERT INTO `award_rubric_criteria` VALUES (1,85,'Governance structure and leadership accountability',25,1,'2026-12-15 12:41:38','2026-12-15 12:41:38'),(2,85,'Risk management and compliance effectiveness',20,2,'2026-12-15 12:41:38','2026-12-15 12:41:38'),(3,85,'Measurable organisational achievements',25,3,'2026-12-15 12:41:38','2026-12-15 12:41:38'),(4,85,'Quality and credibility of supporting evidence',20,4,'2026-12-15 12:41:38','2026-12-15 12:41:38'),(5,85,'Ethical culture and sustainability',10,5,'2026-12-15 12:41:38','2026-12-15 12:41:38'),(6,86,'Financial crime prevention strategy and governance',25,1,'2026-12-15 12:41:38','2026-12-15 12:41:38'),(7,86,'Detection, prevention and investigation capabilities',20,2,'2026-12-15 12:41:38','2026-12-15 12:41:38'),(8,86,'Demonstrable financial crime prevention outcomes',25,3,'2026-12-15 12:41:38','2026-12-15 12:41:38'),(9,86,'Quality and credibility of supporting evidence',20,4,'2026-12-15 12:41:38','2026-12-15 12:41:38'),(10,86,'Ethical conduct and continuous improvement',10,5,'2026-12-15 12:41:38','2026-12-15 12:41:38'),(11,87,'Governance and risk ownership',25,1,'2026-12-15 12:41:38','2026-12-15 12:41:38'),(12,87,'Proportionality and effectiveness of controls',20,2,'2026-12-15 12:41:38','2026-12-15 12:41:38'),(13,87,'Business improvements and measurable achievements',25,3,'2026-12-15 12:41:38','2026-12-15 12:41:38'),(14,87,'Quality and credibility of supporting evidence',20,4,'2026-12-15 12:41:38','2026-12-15 12:41:38'),(15,87,'Ethical conduct and sustainable growth',10,5,'2026-12-15 12:41:38','2026-12-15 12:41:38'),(16,88,'Banking governance and prudential risk management',25,1,'2026-12-15 12:41:38','2026-12-15 12:41:38'),(17,88,'Financial crime prevention and regulatory compliance',20,2,'2026-12-15 12:41:38','2026-12-15 12:41:38'),(18,88,'Customer protection and measurable performance',25,3,'2026-12-15 12:41:38','2026-12-15 12:41:38'),(19,88,'Quality and credibility of supporting evidence',20,4,'2026-12-15 12:41:38','2026-12-15 12:41:38'),(20,88,'Ethical banking and financial inclusion',10,5,'2026-12-15 12:41:38','2026-12-15 12:41:38'),(21,89,'Insurance governance and risk management',25,1,'2026-12-15 12:41:38','2026-12-15 12:41:38'),(22,89,'Fraud prevention and regulatory compliance',20,2,'2026-12-15 12:41:38','2026-12-15 12:41:38'),(23,89,'Policyholder protection and measurable outcomes',25,3,'2026-12-15 12:41:38','2026-12-15 12:41:38'),(24,89,'Quality and credibility of supporting evidence',20,4,'2026-12-15 12:41:38','2026-12-15 12:41:38'),(25,89,'Ethics and sustainable insurance practices',10,5,'2026-12-15 12:41:38','2026-12-15 12:41:38'),(26,90,'Investment governance and fiduciary accountability',25,1,'2026-12-15 12:41:38','2026-12-15 12:41:38'),(27,90,'Risk management and regulatory compliance',20,2,'2026-12-15 12:41:38','2026-12-15 12:41:38'),(28,90,'Investor and beneficiary protection outcomes',25,3,'2026-12-15 12:41:38','2026-12-15 12:41:38'),(29,90,'Quality and credibility of supporting evidence',20,4,'2026-12-15 12:41:38','2026-12-15 12:41:38'),(30,90,'Transparency and responsible investment',10,5,'2026-12-15 12:41:38','2026-12-15 12:41:38'),(31,91,'Digital financial risk governance',25,1,'2026-12-15 12:41:38','2026-12-15 12:41:38'),(32,91,'Financial crime prevention and regulatory controls',20,2,'2026-12-15 12:41:38','2026-12-15 12:41:38'),(33,91,'Innovation, consumer protection and measurable outcomes',25,3,'2026-12-15 12:41:38','2026-12-15 12:41:38'),(34,91,'Quality and credibility of supporting evidence',20,4,'2026-12-15 12:41:38','2026-12-15 12:41:38'),(35,91,'Responsible technology and business conduct',10,5,'2026-12-15 12:41:38','2026-12-15 12:41:38'),(36,92,'Clinical, product and organisational governance',25,1,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(37,92,'Regulatory compliance and ethical procurement',20,2,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(38,92,'Safety, quality and measurable performance outcomes',25,3,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(39,92,'Quality and credibility of supporting evidence',20,4,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(40,92,'Patient protection and ethical practices',10,5,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(41,93,'Operational and environmental governance',25,1,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(42,93,'Regulatory compliance and supply chain integrity',20,2,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(43,93,'Safety, resilience and measurable outcomes',25,3,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(44,93,'Quality and credibility of supporting evidence',20,4,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(45,93,'Responsible resource management',10,5,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(46,94,'Technology governance and digital risk management',25,1,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(47,94,'Cybersecurity, privacy and regulatory compliance',20,2,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(48,94,'Innovation, reliability and measurable outcomes',25,3,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(49,94,'Quality and credibility of supporting evidence',20,4,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(50,94,'Digital ethics and responsible technology',10,5,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(51,95,'Sector-specific governance and operational risk management',25,1,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(52,95,'Regulatory compliance and procurement integrity',20,2,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(53,95,'Quality, safety and measurable business outcomes',25,3,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(54,95,'Quality and credibility of supporting evidence',20,4,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(55,95,'Ethical and sustainable business practices',10,5,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(56,96,'Professional expertise and technical competence',25,1,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(57,96,'Innovation and practical implementation',20,2,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(58,96,'Measurable individual contributions',25,3,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(59,96,'Quality and credibility of supporting evidence',20,4,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(60,96,'Professional ethics and continuous development',10,5,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(61,97,'Strategic leadership and vision',25,1,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(62,97,'Governance transformation and stakeholder engagement',20,2,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(63,97,'Measurable organisational and industry impact',25,3,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(64,97,'Quality and credibility of supporting evidence',20,4,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(65,97,'Ethical leadership and talent development',10,5,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(66,98,'Strategic leadership and financial crime expertise',25,1,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(67,98,'Prevention, detection and investigation effectiveness',20,2,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(68,98,'Measurable professional and institutional outcomes',25,3,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(69,98,'Quality and credibility of supporting evidence',20,4,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(70,98,'Ethics, accountability and professional development',10,5,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(71,99,'Professional expertise and leadership',25,1,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(72,99,'Strategic contribution and innovation',20,2,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(73,99,'Measurable organisational or industry impact',25,3,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(74,99,'Quality and credibility of supporting evidence',20,4,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(75,99,'Professional integrity and advancement of opportunity',10,5,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(76,100,'Financial crime expertise and professional leadership',25,1,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(77,100,'Innovation and effectiveness of interventions',20,2,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(78,100,'Measurable prevention or investigation outcomes',25,3,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(79,100,'Quality and credibility of supporting evidence',20,4,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(80,100,'Professional integrity and industry contribution',10,5,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(81,101,'Professional competence and audit methodology',25,1,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(82,101,'Independence, objectivity and assurance quality',20,2,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(83,101,'Measurable governance and control improvements',25,3,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(84,101,'Quality and credibility of supporting evidence',20,4,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(85,101,'Professional ethics and continuous development',10,5,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(86,102,'Professional development and technical potential',25,1,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(87,102,'Initiative, innovation and problem-solving',20,2,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(88,102,'Measurable early-career achievements',25,3,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(89,102,'Quality and credibility of supporting evidence',20,4,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(90,102,'Professional integrity and leadership potential',10,5,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(91,103,'Product capabilities and innovation',25,1,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(92,103,'Security, integration and implementation effectiveness',20,2,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(93,103,'Verified customer outcomes and business impact',25,3,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(94,103,'Quality and credibility of supporting evidence',20,4,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(95,103,'Responsible technology and product governance',10,5,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(96,104,'Advisory expertise and professional quality',25,1,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(97,104,'Delivery methodology and client engagement',20,2,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(98,104,'Measurable client outcomes',25,3,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(99,104,'Quality and credibility of supporting evidence',20,4,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(100,104,'Professional independence and ethical conduct',10,5,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(101,105,'Curriculum quality and industry relevance',25,1,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(102,105,'Training delivery and educational quality assurance',20,2,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(103,105,'Measurable learner and professional outcomes',25,3,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(104,105,'Quality and credibility of supporting evidence',20,4,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(105,105,'Accessibility and educational integrity',10,5,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(106,106,'Specialist industry knowledge and recruitment capability',25,1,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(107,106,'Candidate assessment and service quality',20,2,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(108,106,'Measurable client and candidate outcomes',25,3,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(109,106,'Quality and credibility of supporting evidence',20,4,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(110,106,'Ethical recruitment and inclusive talent development',10,5,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(111,107,'Institutional governance and public accountability',25,1,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(112,107,'Procurement integrity and internal control effectiveness',20,2,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(113,107,'Measurable public service and institutional outcomes',25,3,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(114,107,'Quality and credibility of supporting evidence',20,4,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(115,107,'Transparency and ethical stewardship',10,5,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(116,108,'Investigative governance and institutional accountability',25,1,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(117,108,'Investigation effectiveness and professional standards',20,2,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(118,108,'Verified prevention, enforcement or institutional outcomes',25,3,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(119,108,'Quality and credibility of supporting evidence',20,4,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(120,108,'Ethics, legality and procedural integrity',10,5,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(121,109,'Regulatory strategy and risk-based supervision',25,1,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(122,109,'Transparency, proportionality and supervisory effectiveness',20,2,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(123,109,'Measurable regulatory and market outcomes',25,3,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(124,109,'Quality and credibility of supporting evidence',20,4,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(125,109,'Institutional independence and integrity',10,5,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(126,110,'Content quality, accuracy and professional relevance',25,1,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(127,110,'Thought leadership, accessibility and engagement',20,2,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(128,110,'Measurable educational or societal impact',25,3,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(129,110,'Quality and credibility of supporting evidence',20,4,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(130,110,'Editorial independence and ethical communication',10,5,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(131,111,'Team governance, collaboration and professional capability',25,1,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(132,111,'Innovation and operational effectiveness',20,2,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(133,111,'Measurable collective achievements',25,3,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(134,111,'Quality and credibility of supporting evidence',20,4,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(135,111,'Team culture, integrity and professional development',10,5,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(136,112,'Innovation, technical quality and strategic relevance',25,1,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(137,112,'Security, governance and implementation effectiveness',20,2,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(138,112,'Measurable risk reduction or transformation outcomes',25,3,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(139,112,'Quality and credibility of supporting evidence',20,4,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(140,112,'Responsible technology and ethical innovation',10,5,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(141,113,'Strategic governance and initiative relevance',25,1,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(142,113,'Implementation, risk management and control effectiveness',20,2,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(143,113,'Measurable sustainability or resilience outcomes',25,3,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(144,113,'Quality and credibility of supporting evidence',20,4,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(145,113,'Ethical stewardship and long-term value',10,5,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(146,114,'Sustained distinguished professional service',25,1,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(147,114,'Contribution to institutional and industry development',20,2,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(148,114,'Lasting professional and societal impact',25,3,'2026-12-15 12:41:40','2026-12-15 12:41:40'),(149,114,'Quality and credibility of supporting evidence',20,4,'2026-12-15 12:41:40','2026-12-15 12:41:40'),(150,114,'Professional integrity and ethical legacy',10,5,'2026-12-15 12:41:40','2026-12-15 12:41:40');
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `awards` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `sector_id` bigint unsigned NOT NULL,
  `award_program_id` bigint unsigned NOT NULL,
  `code` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `criteria` text COLLATE utf8mb4_unicode_ci,
  `is_judges_only` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `awards_sector_id_foreign` (`sector_id`),
  KEY `awards_award_program_id_foreign` (`award_program_id`),
  CONSTRAINT `awards_award_program_id_foreign` FOREIGN KEY (`award_program_id`) REFERENCES `award_programs` (`id`) ON DELETE CASCADE,
  CONSTRAINT `awards_sector_id_foreign` FOREIGN KEY (`sector_id`) REFERENCES `sectors` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=115 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

INSERT INTO `awards` VALUES (85,26,3,'OE01','Organisational Excellence in Governance, Risk & Compliance','Recognises outstanding governance, enterprise risk management and regulatory compliance embedded in strategy, leadership and operations.','Who can be nominated: Private companies, financial institutions, public enterprises, non-profits and institutions across industries.\n\nEligibility: Operational GRC framework; Board or executive oversight; Risk identification, assessment, monitoring and reporting; Internal controls and compliance assurance; Measurable improvements and ethical culture.',0,'2026-12-15 12:41:38','2026-12-15 12:41:38'),(86,26,3,'OE02','Organisational Excellence in Financial Crime Prevention','Recognises exceptional prevention, detection, investigation and mitigation of money laundering, terrorist financing, fraud, bribery, corruption and sanctions violations.','Who can be nominated: Financial institutions, commercial organisations, regulated businesses, professional services and technology companies.\n\nEligibility: Risk-based financial crime framework; Customer or third-party due diligence as applicable; Monitoring, detection and investigation; Escalation and reporting; Measurable control effectiveness and staff training.',0,'2026-12-15 12:41:38','2026-12-15 12:41:38'),(87,26,3,'OE03','SME Excellence in GRC & Financial Crime Prevention','Recognises smaller enterprises implementing effective, proportionate governance and financial crime controls.','Who can be nominated: SMEs, start-ups and independent businesses across industries.\n\nEligibility: Fewer than 250 employees globally including controlled entities (proposed definition); Active regional operations; Defined governance and risk responsibilities; Proportionate controls; Measurable improvements relative to resources.',0,'2026-12-15 12:41:38','2026-12-15 12:41:38'),(88,27,3,'SE01','Banking, Microfinance & Inclusive Finance Excellence','Recognises exceptional banking governance, prudential risk, compliance, customer protection and financial crime prevention.','Who can be nominated: Banks, development banks, digital banks, microfinance institutions, credit unions, cooperatives and lenders.\n\nEligibility: Regulatory authorisation where required; Credit, liquidity, operational and conduct risk controls; AML and KYC; Consumer protection and fair treatment; Internal assurance and responsible inclusion.',0,'2026-12-15 12:41:38','2026-12-15 12:41:38'),(89,27,3,'SE02','Insurance & Reinsurance Excellence','Recognises risk governance, regulatory compliance, fraud prevention, policyholder protection and resilience.','Who can be nominated: Life and general insurers, reinsurers, brokers and intermediaries.\n\nEligibility: Appropriate licensing; Underwriting, claims and enterprise risk controls; Insurance fraud prevention; Policyholder protection and complaints management; Regulatory compliance and assurance.',0,'2026-12-15 12:41:38','2026-12-15 12:41:38'),(90,27,3,'SE03','Investment, Asset Management & Pension Excellence','Recognises fiduciary responsibility, investment governance, market conduct and investor or pension beneficiary protection.','Who can be nominated: Asset managers, investment firms, fund managers, wealth managers, pension administrators, custodians and securities firms.\n\nEligibility: Authorisation where applicable; Investment and fiduciary governance; Market, liquidity and operational risk controls; Financial crime and investor due diligence; Transparent disclosures and beneficiary protection.',0,'2026-12-15 12:41:38','2026-12-15 12:41:38'),(91,27,3,'SE04','FinTech, Payments & Digital Assets Excellence','Recognises secure, compliant and responsible digital finance, payment, blockchain and virtual asset innovation.','Who can be nominated: FinTech, payment providers, mobile money, e-money institutions, blockchain businesses, digital asset custodians, exchanges and VASPs.\n\nEligibility: Licensing or registration where required; Digital onboarding and identity verification; Transaction monitoring and fraud prevention; AML, sanctions and digital asset risk controls; Cybersecurity, privacy and consumer protection; Operational services with results.',0,'2026-12-15 12:41:38','2026-12-15 12:41:38'),(92,27,3,'SE05','Healthcare, Pharmaceuticals & Life Sciences Excellence','Recognises clinical governance, patient safety, regulatory compliance, information governance, ethical procurement and fraud prevention.','Who can be nominated: Hospitals, healthcare providers, pharmaceuticals, medical devices, laboratories, biotechnology and health technology.\n\nEligibility: Licensing or accreditation where applicable; Clinical or product safety governance; Patient and research data protection; Ethical procurement and anti-bribery; Quality assurance and regulatory compliance; Measurable safety or performance improvements.',0,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(93,27,3,'SE06','Energy, Utilities & Natural Resources Excellence','Recognises environmental responsibility, operational risk, compliance and anti-corruption across resource sectors.','Who can be nominated: Oil and gas, renewables, electricity, water utilities, mining and related operators.\n\nEligibility: Applicable licences and permits; Environmental, health and safety controls; Anti-bribery and corruption; Supplier due diligence; Continuity and resilience; Sustainable business practices.',0,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(94,27,3,'SE07','Technology & Telecommunications Excellence','Recognises digital governance, cybersecurity, information management, compliance and responsible innovation.','Who can be nominated: Telecom operators, software companies, cloud providers, data centres, digital platforms and cybersecurity businesses.\n\nEligibility: Technology governance; Cybersecurity and data protection; Regulatory compliance; Digital supply chain risk management; Responsible development; Service reliability and resilience.',0,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(95,27,3,'SE08','Industrial, Infrastructure & Commercial Sector Excellence','Recognises operational governance, ethical procurement, compliance and financial integrity across industrial and commercial sectors.','Who can be nominated: Manufacturing, engineering, construction, infrastructure, aviation, maritime, logistics, agriculture, retail, hospitality, real estate and professional services.\n\nEligibility: Sector-appropriate risk governance; Safety, quality and operational controls; Responsible procurement and third-party checks; Fraud and anti-corruption controls; Applicable regulatory compliance; Measurable improvements.',0,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(96,28,3,'IL01','GRC Professional of the Year','Recognises exceptional technical expertise and personal contributions to governance, risk and compliance.','Who can be nominated: GRC practitioners, risk managers, compliance officers, regulatory affairs and assurance professionals.\n\nEligibility: Relevant professional experience; Individual ownership of achievements; Sound technical knowledge; Organisational or industry improvements; Ethical conduct and professional development.',0,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(97,28,3,'IL02','Governance, Risk & Compliance Leader of the Year','Recognises senior strategic leadership in GRC transformation, accountability and risk-informed decision-making.','Who can be nominated: CROs, CCOs, governance directors, heads of GRC and senior assurance leaders.\n\nEligibility: Strategic or executive responsibilities; Leadership in GRC framework development; Board and stakeholder engagement; Measurable governance or control improvements; Team development and ethical leadership.',0,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(98,28,3,'IL03','Financial Crime & Fraud Prevention Leader of the Year','Recognises strategic leadership in combating money laundering, terrorist financing, fraud, bribery, corruption and sanctions violations.','Who can be nominated: MLROs, heads of financial crime, fraud leaders, sanctions specialists, forensic leaders and senior investigators.\n\nEligibility: Leadership responsibility; Financial crime strategy development; Oversight of monitoring, investigations and reporting; Measurable control improvements; Lawful and ethical practice.',0,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(99,28,3,'IL04','GRC Woman of the Year','Celebrates women advancing GRC through expertise, leadership, innovation and professional achievement.','Who can be nominated: Women in governance, risk, compliance, internal control, regulatory affairs and assurance across industries.\n\nEligibility: Relevant achievements; Individual contribution; Leadership, influence or innovation; Measurable impact; Ethical conduct; mentorship encouraged, not mandatory.',0,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(100,28,3,'IL05','Financial Crime Prevention Woman of the Year','Recognises women achieving exceptional results in financial crime prevention, detection and investigation.','Who can be nominated: Women in AML, CTF, sanctions, fraud, forensic investigations, intelligence and anti-corruption.\n\nEligibility: Relevant experience; Individual prevention or investigation contributions; Leadership or technical innovation; Measurable effectiveness; Lawful and ethical practice.',0,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(101,28,3,'IL06','Internal Audit & Assurance Professional of the Year','Recognises independent assurance and audit contributions to effective governance, internal controls and risk management.','Who can be nominated: Internal auditors, chief audit executives, IT auditors and risk or compliance assurance practitioners.\n\nEligibility: Relevant audit experience; Risk-based assurance activities; Independence and objectivity; Measurable control improvements; Stakeholder communication and remediation monitoring.',0,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(102,28,3,'IL07','GRC & Financial Crime Prevention Rising Star of the Year','Recognises emerging professionals demonstrating initiative, development and early-career achievements.','Who can be nominated: Graduates, analysts, junior practitioners and career transitioners.\n\nEligibility: No more than five years of relevant experience (proposed); No age restriction; Achievements relative to career stage; Initiative and problem-solving; Continuous learning and leadership potential.',0,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(103,29,3,'SP01','GRC & Financial Crime Prevention Technology Solution Provider of the Year','Recognises effective, innovative and commercially deployed platforms improving GRC and financial crime prevention.','Who can be nominated: GRC software, RegTech, risk intelligence, AML, screening, fraud, identity and monitoring providers.\n\nEligibility: Operational commercially available solution; Successful customer deployment; Measurable improvements; Cybersecurity and privacy; Customer support and product governance; Responsible AI where applicable.',0,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(104,29,3,'SP02','GRC & Financial Crime Prevention Advisory Firm of the Year','Recognises high-quality independent advisory services improving GRC and financial crime capabilities.','Who can be nominated: Management consultancies, GRC specialists, forensic and risk advisory firms.\n\nEligibility: Established advisory services; Relevant expertise; Completed engagements; Independence and confidentiality; Client satisfaction and measurable results.',0,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(105,29,3,'SP03','GRC & Financial Crime Prevention Training Provider of the Year','Recognises exceptional learning, certification, capacity-building and workforce development.','Who can be nominated: Universities, professional institutes, certification bodies, corporate and online training providers.\n\nEligibility: Relevant programmes; Qualified trainers and quality assurance; Industry-relevant curricula and assessment; Successful delivery; Measurable learning outcomes.',0,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(106,29,3,'SP04','GRC & Financial Crime Prevention Recruitment & Talent Partner of the Year','Recognises specialist recruitment and talent development strengthening institutional GRC capabilities.','Who can be nominated: Recruitment agencies, executive search, staffing and talent development organisations.\n\nEligibility: Relevant specialist services; Successful placements or development programmes; Candidate assessment methodology; Fair recruitment, privacy and employment ethics; Positive client and candidate outcomes.',0,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(107,30,3,'PS01','Excellence in Public Sector Governance, Risk & Compliance','Recognises transparency, accountable public resource management, effective risk controls and service delivery.','Who can be nominated: Ministries, agencies, local authorities, departments, state-owned enterprises and public bodies.\n\nEligibility: Institutional accountability; Public resource and operational risk management; Procurement and financial controls; Anti-corruption measures; Measurable service or institutional improvements.',0,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(108,30,3,'PS02','Excellence in Law Enforcement & Financial Crime Investigation','Recognises lawful, accountable and effective financial crime enforcement and investigation.','Who can be nominated: Police, FIUs, anti-corruption commissions, economic crime agencies, customs and authorised investigators.\n\nEligibility: Recognised legal mandate; Institutional accountability; Effective prevention or investigations; Inter-agency collaboration where appropriate; Lawful procedures, confidentiality and human rights; Verified outcomes.',1,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(109,30,3,'PS03','Regulatory & Supervisory Institution of the Year','Recognises effective regulation, market integrity, consumer protection and institutional stability.','Who can be nominated: Central banks, securities, insurance, pension, privacy and competition authorities and statutory supervisors.\n\nEligibility: Statutory or delegated mandate; Risk-based supervision; Evidence of compliance improvements; Transparent and proportionate practices; Stakeholder engagement; Measurable market or consumer outcomes.',1,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(110,31,3,'MA01','GRC & Financial Crime Prevention Media, Thought Leadership & Advocacy Award','Recognises public understanding, professional education, research, journalism and responsible advocacy.','Who can be nominated: Journalists, publishers, authors, academics, researchers, influencers, podcasters, associations, NGOs and advocates.\n\nEligibility: Relevant contributions; Published work or educational campaigns; Accuracy and independence; Audience engagement; Meaningful educational or societal impact.',0,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(111,32,3,'TE01','GRC & Financial Crime Prevention Team of the Year','Recognises collective excellence, collaboration and measurable contributions to GRC, assurance or financial crime prevention.','Who can be nominated: GRC, risk, AML, fraud, sanctions, monitoring, investigation, audit, cyber risk and multidisciplinary teams.\n\nEligibility: Established team and clear responsibilities; Collective achievement; Team governance and accountability; Control or operational improvements; Measurable outcomes; Professional development and ethics.',0,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(112,33,3,'IN01','Excellence in AI, Cybersecurity, Data Governance & Digital Innovation','Recognises implemented innovations in AI, cybersecurity, data governance, analytics, automation and transformation.','Who can be nominated: Individuals, organisations and teams implementing responsible technology and digital innovation.\n\nEligibility: Operational initiative, not concept only; Defined risk or business challenge; Measurable improvements; Technology risk and data protection; Human oversight and model governance where applicable; Ethical implementation.',0,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(113,33,3,'IN02','Excellence in ESG, Sustainable Governance & Operational Resilience','Recognises sustainability, responsible supply chains, ethical governance and operational preparedness.','Who can be nominated: Organisations and teams in public, private and non-profit sectors.\n\nEligibility: Implemented ESG, sustainability or resilience initiative; Executive accountability; Relevant environmental, social, operational and third-party controls; Measurable improvements; Transparent reporting and safeguards against misleading claims.',0,'2026-12-15 12:41:39','2026-12-15 12:41:39'),(114,33,3,'IN03','Lifetime Achievement in GRC & Financial Crime Prevention','The highest individual distinction for sustained distinguished service and lasting professional or societal impact.','Who can be nominated: Distinguished executives, regulators, policymakers, academics, pioneers and professional leaders.\n\nEligibility: At least 20 years of relevant contribution (proposed); Sustained excellence; Significant institutional or industry contribution; Impact beyond routine duties; Established ethical leadership; career-wide assessment.',1,'2026-12-15 12:41:39','2026-12-15 12:41:39');
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `awards_criterias` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `details` text COLLATE utf8mb4_unicode_ci,
  `criteria` text COLLATE utf8mb4_unicode_ci,
  `nominees_id` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `awards_summit_registrations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `registration_id` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `organization` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ticket_type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ticket_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantity` int NOT NULL DEFAULT '1',
  `amount` decimal(10,2) NOT NULL,
  `currency` varchar(3) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'USD',
  `payment_status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `payment_method` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'stripe',
  `region` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'africa',
  `stripe_session_id` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `paypal_order_id` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ticket_number` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `seat_numbers` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `awards_summit_registrations_registration_id_unique` (`registration_id`),
  UNIQUE KEY `awards_summit_registrations_ticket_number_unique` (`ticket_number`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `best_esg_initiatives` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `award_id` int DEFAULT NULL,
  `nominee_id` int DEFAULT NULL,
  `sector_id` int DEFAULT NULL,
  `number_of_votes` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `percentage_votes` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fraud_awareness` text COLLATE utf8mb4_unicode_ci,
  `fraud_prevention_policies_whistle_blowing` text COLLATE utf8mb4_unicode_ci,
  `additional_information` text COLLATE utf8mb4_unicode_ci,
  `adverse_media` text COLLATE utf8mb4_unicode_ci,
  `judges_votes` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `total_of_judges_score_converted_to_percentage` text COLLATE utf8mb4_unicode_ci,
  `eighty_percent_of_judges_score` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `twenty_percent_votes` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `overall_score` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `board_members` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `position` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `path_to_image` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `profile` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `ln_link` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `award_program_id` bigint unsigned NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `categories_award_program_id_foreign` (`award_program_id`),
  CONSTRAINT `categories_award_program_id_foreign` FOREIGN KEY (`award_program_id`) REFERENCES `award_programs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

INSERT INTO `categories` VALUES (14,3,'Organisational Excellence','Recognises organisations demonstrating outstanding governance, financial crime prevention and proportionate controls at enterprise and SME scale.','2026-12-15 12:41:38','2026-12-15 12:41:38'),(15,3,'Sector Excellence','Recognises excellence in governance, risk, compliance and financial crime prevention across banking, insurance, investment, FinTech, healthcare, energy, technology and industrial sectors.','2026-12-15 12:41:38','2026-12-15 12:41:38'),(16,3,'Individual & Leadership Excellence','Recognises individual professionals and senior leaders demonstrating exceptional expertise, strategic leadership and measurable impact in GRC and financial crime prevention.','2026-12-15 12:41:39','2026-12-15 12:41:39'),(17,3,'Solution & Service Provider Excellence','Recognises technology, advisory, training and recruitment providers strengthening institutional GRC and financial crime prevention capability.','2026-12-15 12:41:39','2026-12-15 12:41:39'),(18,3,'Public Sector & Institutional Excellence','Recognises public sector bodies, law enforcement and regulatory institutions demonstrating accountable governance, effective investigation and supervisory excellence.','2026-12-15 12:41:39','2026-12-15 12:41:39'),(19,3,'Media, Education & Advocacy','Recognises media, academic and advocacy contributions that advance public understanding of GRC and financial crime prevention.','2026-12-15 12:41:39','2026-12-15 12:41:39'),(20,3,'Team Excellence','Recognises collective team excellence and measurable contributions to GRC, assurance or financial crime prevention.','2026-12-15 12:41:39','2026-12-15 12:41:39'),(21,3,'Innovation, Future-Readiness & Distinguished Achievement','Recognises innovation in AI, cybersecurity, data governance and ESG/resilience, and sustained distinguished lifetime contribution to the profession.','2026-12-15 12:41:39','2026-12-15 12:41:39');
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `com_bank_chief_risk_officers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `award_id` int DEFAULT NULL,
  `nominee_id` int DEFAULT NULL,
  `sector_id` int DEFAULT NULL,
  `number_of_votes` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `percentage_votes` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `names` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `profile_on_linkedIn` text COLLATE utf8mb4_unicode_ci,
  `recognised_professional_association_membership` text COLLATE utf8mb4_unicode_ci,
  `number_of_independent_non_executive_directors` text COLLATE utf8mb4_unicode_ci,
  `board_committee_in_place_covering_risk_management` text COLLATE utf8mb4_unicode_ci,
  `evidence_of_policy_on_fin_crime_prevention` text COLLATE utf8mb4_unicode_ci,
  `aml_policy` text COLLATE utf8mb4_unicode_ci,
  `documentation` text COLLATE utf8mb4_unicode_ci,
  `adverse_media` text COLLATE utf8mb4_unicode_ci,
  `judges_votes` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `total_of_judges_score_converted_to_percentage` text COLLATE utf8mb4_unicode_ci,
  `eighty_percent_of_judges_score` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `twenty_percent_votes` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `overall_score` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `com_bank_fraud_awarenesses` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `award_id` int DEFAULT NULL,
  `nominee_id` int DEFAULT NULL,
  `sector_id` int DEFAULT NULL,
  `number_of_votes` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `percentage_votes` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fraud_awareness` text COLLATE utf8mb4_unicode_ci,
  `fraud_prevention_policies` text COLLATE utf8mb4_unicode_ci,
  `additional_information` text COLLATE utf8mb4_unicode_ci,
  `adverse_media` text COLLATE utf8mb4_unicode_ci,
  `judges_votes` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `total_of_judges_score_converted_to_percentage` text COLLATE utf8mb4_unicode_ci,
  `eighty_percent_of_judges_score` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `twenty_percent_votes` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `overall_score` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `com_bank_risk_complainces` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `award_id` int DEFAULT NULL,
  `nominee_id` int DEFAULT NULL,
  `sector_id` int DEFAULT NULL,
  `number_of_votes` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `percentage_votes` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `board_composition` text COLLATE utf8mb4_unicode_ci,
  `policies_and_framework_in_place_enhancing_customer_experience` text COLLATE utf8mb4_unicode_ci,
  `additional_information` text COLLATE utf8mb4_unicode_ci,
  `adverse_media` text COLLATE utf8mb4_unicode_ci,
  `judges_votes` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `total_of_judges_score_converted_to_percentage` text COLLATE utf8mb4_unicode_ci,
  `eighty_percent_of_judges_score` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `twenty_percent_votes` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `overall_score` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `crime_prevention_advisory_services` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `award_id` int DEFAULT NULL,
  `nominee_id` int DEFAULT NULL,
  `sector_id` int DEFAULT NULL,
  `number_of_votes` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `percentage_votes` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `profile_of_the_advisory_service_provider` text COLLATE utf8mb4_unicode_ci,
  `evidence_of_innovative_ways_of_promoting` text COLLATE utf8mb4_unicode_ci,
  `clients_of_advisory_services` text COLLATE utf8mb4_unicode_ci,
  `client_rating_of_advisory_service_provider` text COLLATE utf8mb4_unicode_ci,
  `affiliations` text COLLATE utf8mb4_unicode_ci,
  `judges_votes` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `total_of_judges_score_converted_to_percentage` text COLLATE utf8mb4_unicode_ci,
  `eighty_percent_of_judges_score` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `twenty_percent_votes` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `overall_score` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `custom_award_nominees` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `award_id` int DEFAULT NULL,
  `nominee` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reason` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `gallery` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `award_program_id` bigint unsigned NOT NULL,
  `path` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'image or video',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `gallery_award_program_id_foreign` (`award_program_id`),
  CONSTRAINT `gallery_award_program_id_foreign` FOREIGN KEY (`award_program_id`) REFERENCES `award_programs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `governors_votes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `award_id` int DEFAULT NULL,
  `nominee_id` int DEFAULT NULL,
  `nominee_name` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sector_id` int DEFAULT NULL,
  `number_of_votes` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `percentage_votes` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Achievements` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `adverse_media` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `judges_votes` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `total_of_judges_score_converted_to_percentage` text COLLATE utf8mb4_unicode_ci,
  `eighty_percent_of_judges_score` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `twenty_percent_votes` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `overall_score` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `grc_anti_fin_crim_reporters` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `award_id` int DEFAULT NULL,
  `nominee_id` int DEFAULT NULL,
  `sector_id` int DEFAULT NULL,
  `number_of_votes` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `percentage_votes` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `profile_of_the_reporter` text COLLATE utf8mb4_unicode_ci,
  `areas_anti_fincrime_the_reporter_covers` text COLLATE utf8mb4_unicode_ci,
  `evidence_of_reporter_work` text COLLATE utf8mb4_unicode_ci,
  `achievements` text COLLATE utf8mb4_unicode_ci,
  `adverse_media` text COLLATE utf8mb4_unicode_ci,
  `judges_votes` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `total_of_judges_score_converted_to_percentage` text COLLATE utf8mb4_unicode_ci,
  `eighty_percent_of_judges_score` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `twenty_percent_votes` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `overall_score` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `grc_employers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `award_id` int DEFAULT NULL,
  `nominee_id` int DEFAULT NULL,
  `sector_id` int DEFAULT NULL,
  `number_of_votes` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `percentage_votes` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `No_of_employees_who_rated` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `worklife_balance` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pay_and_benefits` text COLLATE utf8mb4_unicode_ci,
  `job_security_and_advancement` text COLLATE utf8mb4_unicode_ci,
  `management` text COLLATE utf8mb4_unicode_ci,
  `culture` text COLLATE utf8mb4_unicode_ci,
  `average_rating` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `judges_votes` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `total_of_judges_score_converted_to_percentage` text COLLATE utf8mb4_unicode_ci,
  `eighty_percent_of_judges_score` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `twenty_percent_votes` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `overall_score` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `grc_solution_providers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `award_id` int DEFAULT NULL,
  `nominee_id` int DEFAULT NULL,
  `sector_id` int DEFAULT NULL,
  `number_of_votes` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `percentage_votes` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `profile_of_the_software_provider` text COLLATE utf8mb4_unicode_ci,
  `areas_of_grc_the_software_covers` text COLLATE utf8mb4_unicode_ci,
  `clients_of_grc_software_providers` text COLLATE utf8mb4_unicode_ci,
  `clients_rating_of_grc_software_provider` text COLLATE utf8mb4_unicode_ci,
  `affiliations` text COLLATE utf8mb4_unicode_ci,
  `judges_votes` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `total_of_judges_score_converted_to_percentage` text COLLATE utf8mb4_unicode_ci,
  `eighty_percent_of_judges_score` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `twenty_percent_votes` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `overall_score` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `grc_training_providers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `award_id` int DEFAULT NULL,
  `nominee_id` int DEFAULT NULL,
  `sector_id` int DEFAULT NULL,
  `number_of_votes` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `percentage_votes` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `profile_of_the_training_provider_and_areas_of_grc_covered` text COLLATE utf8mb4_unicode_ci,
  `evidence_of_innovative_ways_of_teaching` text COLLATE utf8mb4_unicode_ci,
  `clients_of_training_providers` text COLLATE utf8mb4_unicode_ci,
  `clients_rating_of_training_provider` text COLLATE utf8mb4_unicode_ci,
  `affiliations` text COLLATE utf8mb4_unicode_ci,
  `judges_votes` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `total_of_judges_score_converted_to_percentage` text COLLATE utf8mb4_unicode_ci,
  `eighty_percent_of_judges_score` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `twenty_percent_votes` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `overall_score` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `judge_audit_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `admin_id` bigint unsigned NOT NULL,
  `award_program_id` bigint unsigned DEFAULT NULL,
  `award_id` bigint unsigned DEFAULT NULL,
  `event` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `judge_audit_logs_admin_id_created_at_index` (`admin_id`,`created_at`),
  KEY `judge_audit_logs_award_program_id_created_at_index` (`award_program_id`,`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `judge_criterion_scores` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `judge_id` bigint unsigned NOT NULL,
  `award_id` bigint unsigned NOT NULL,
  `nominee_id` bigint unsigned NOT NULL,
  `criterion_id` bigint unsigned NOT NULL,
  `score` tinyint unsigned NOT NULL,
  `comment` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `judge_criterion_scores_unique` (`judge_id`,`award_id`,`nominee_id`,`criterion_id`),
  KEY `judge_criterion_scores_criterion_id_foreign` (`criterion_id`),
  CONSTRAINT `judge_criterion_scores_criterion_id_foreign` FOREIGN KEY (`criterion_id`) REFERENCES `award_rubric_criteria` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `judge_feedback_surveys` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `admin_id` bigint unsigned NOT NULL,
  `award_program_id` bigint unsigned NOT NULL,
  `region` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `answers` json NOT NULL,
  `testimonial_text` text COLLATE utf8mb4_unicode_ci,
  `testimonial_consent` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `judge_feedback_surveys_unique` (`admin_id`,`award_program_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `judges` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `admin_id` bigint unsigned DEFAULT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `position` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `path_to_image` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `profile` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `award_program_id` bigint unsigned NOT NULL,
  `fb_link` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ig_link` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ln_link` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `judges_admin_id_foreign` (`admin_id`),
  KEY `judges_award_program_id_foreign` (`award_program_id`),
  CONSTRAINT `judges_admin_id_foreign` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE CASCADE,
  CONSTRAINT `judges_award_program_id_foreign` FOREIGN KEY (`award_program_id`) REFERENCES `award_programs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `judges_votes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `judge_id` int DEFAULT NULL,
  `award_id` int DEFAULT NULL,
  `nominee_id` int DEFAULT NULL,
  `votes` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `comment` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `nominee_name` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `judgings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `award_program_id` bigint unsigned NOT NULL,
  `award_id` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `criteria_id` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `votes` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `judges_id` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `votes_id` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nominee_id` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `judgings_award_program_id_foreign` (`award_program_id`),
  CONSTRAINT `judgings_award_program_id_foreign` FOREIGN KEY (`award_program_id`) REFERENCES `award_programs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `lusaka_sponsorship_downloads` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `full_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `lusaka_summit_registrations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `registration_id` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `organization` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `attendance_option` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `delegate_count` int NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `currency` varchar(3) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'USD',
  `payment_status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `stripe_session_id` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ticket_number` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `delegates_data` json DEFAULT NULL,
  `referred_by_ssth` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `lusaka_summit_registrations_registration_id_unique` (`registration_id`),
  UNIQUE KEY `lusaka_summit_registrations_ticket_number_unique` (`ticket_number`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `media_votes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `award_id` int DEFAULT NULL,
  `nominee_id` int DEFAULT NULL,
  `nominee_name` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sector_id` int DEFAULT NULL,
  `number_of_votes` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `percentage_votes` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `profile_of_the_reporter` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `areas_of_GRC_and_anti_FinCrime_the_Reporter_Covers` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Evidence_of_Reporter_Work` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `judges_votes` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `total_of_judges_score_converted_to_percentage` text COLLATE utf8mb4_unicode_ci,
  `eighty_percent_of_judges_score` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `twenty_percent_votes` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `overall_score` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=69 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

INSERT INTO `migrations` VALUES (1,'2014_10_12_000000_create_users_table',1),(2,'2014_10_12_100000_create_password_resets_table',1),(3,'2019_08_19_000000_create_failed_jobs_table',1),(4,'2019_12_14_000001_create_personal_access_tokens_table',1),(5,'2021_09_21_110736_create_roles_table',1),(6,'2021_09_21_124703_create_admins_table',1),(7,'2021_09_24_114917_create_award_programs_table',1),(8,'2021_09_26_130234_create_categories_table',1),(9,'2021_09_28_145711_create_sectors_table',1),(10,'2021_10_01_210829_create_awards_table',1),(11,'2021_10_06_112347_create_voters_table',1),(12,'2021_10_11_010508_create_nominees_table',1),(13,'2021_10_12_222936_create_other_votes_table',1),(14,'2021_10_12_222936_create_votes_table',1),(15,'2021_10_14_130230_create_judges_table',1),(16,'2021_12_22_143819_create_gallery_table',1),(17,'2023_04_13_124903_create_judgings_table',1),(18,'2023_04_13_140270_create_awards_criterias_table',1),(19,'2023_05_18_141059_add_field_to_voters',1),(20,'2023_05_18_145356_create_vote_counts_table',1),(21,'2023_05_23_084705_create_judges_criterias_table',1),(22,'2023_05_23_085318_create_judges_votes_table',1),(23,'2023_05_23_093346_add_new_field_to_awards',1),(24,'2023_05_29_001424_create_grc_employers_table',1),(25,'2023_05_30_095951_create_com_bank_risk_complainces_table',1),(26,'2023_05_30_100416_create_com_bank_fraud_awarenesses_table',1),(27,'2023_05_30_102546_create_com_bank_chief_risk_officers_table',1),(28,'2023_05_30_112033_create_grc_training_providers_table',1),(29,'2023_05_30_112828_create_grc_solution_providers_table',1),(30,'2023_05_30_151808_create_grc_anti_fin_crim_reporters_table',1),(31,'2023_06_02_132016_create_crime_prevention_advisory_services_table',1),(32,'2023_06_03_135423_add_fields_to_judges_votes',1),(33,'2023_09_25_092519_add_fields_to_judges',1),(34,'2023_09_27_145251_adds_fields_to_judges',1),(35,'2023_09_29_104816_create_women_in_grcs_table',1),(36,'2023_09_29_104905_create_media_votes_table',1),(37,'2023_09_29_104919_create_governors_votes_table',1),(38,'2023_09_29_104941_create_nonfi_votes_table',1),(39,'2024_09_10_120942_create_best_esg_initiatives_table',1),(40,'2024_10_11_081006_add_field_to_women_in_grc',1),(41,'2024_10_11_092900_add_field_to_media_votes',1),(42,'2024_10_11_112731_add_field_to_governors_votes',1),(43,'2025_04_22_230759_create_board_members_table',1),(44,'2025_07_15_175120_create_custom_award_nominees_table',1),(45,'2026_02_04_085036_create_lusaka_summit_registrations_table',1),(46,'2026_02_07_093833_create_lusaka_sponsorship_downloads_table',1),(47,'2026_02_24_092349_add_referred_by_ssth_to_lusaka_summit_registrations_table',1),(48,'2026_07_08_120000_create_awards_summit_registrations_table',1),(49,'2026_07_20_200000_add_seat_numbers_to_awards_summit_registrations_table',1),(50,'2026_08_30_140326_add_comment_to_judges_votes_table',1),(51,'2026_09_02_100425_create_nominee_evidence_table',1),(52,'2026_09_02_150000_create_judge_audit_logs_table',1),(53,'2026_09_04_090000_create_judge_feedback_surveys_table',1),(54,'2026_09_22_120000_create_award_demotions_table',1),(55,'2026_10_15_120000_add_payment_method_to_awards_summit_registrations_table',1),(56,'2026_11_10_120000_add_role_to_awards_summit_registrations_table',1),(57,'2026_12_09_064016_add_code_and_is_judges_only_to_awards_table',1),(58,'2026_12_09_070000_create_award_rubric_criteria_table',1),(59,'2026_12_09_070001_create_judge_criterion_scores_table',1),(60,'2026_12_10_090000_create_nomination_submissions_table',1),(61,'2026_12_10_090001_create_nomination_achievements_table',1),(62,'2026_12_10_090002_create_nomination_documents_table',1),(63,'2026_12_10_090003_create_nomination_consents_table',1),(64,'2026_12_10_100000_add_consent_fields_to_nomination_tables',1),(65,'2026_12_10_110000_add_review_fields_to_nomination_submissions',1),(66,'2026_12_10_120000_create_award_activation_history_table',1),(67,'2026_12_10_130000_add_cycle_windows_to_award_programs_table',1),(68,'2026_12_15_100000_create_event_enquiries_table',1);
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `nomination_achievements` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nomination_submission_id` bigint unsigned NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `nomination_achievements_nomination_submission_id_index` (`nomination_submission_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `nomination_consents` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nomination_submission_id` bigint unsigned NOT NULL,
  `accuracy_declaration` tinyint(1) NOT NULL DEFAULT '0',
  `privacy_declaration` tinyint(1) NOT NULL DEFAULT '0',
  `due_diligence_consent` tinyint(1) NOT NULL DEFAULT '0',
  `declared_at` timestamp NULL DEFAULT NULL,
  `third_party_consent_token` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `third_party_consent_confirmed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nomination_consents_third_party_consent_token_unique` (`third_party_consent_token`),
  KEY `nomination_consents_nomination_submission_id_index` (`nomination_submission_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `nomination_documents` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nomination_submission_id` bigint unsigned NOT NULL,
  `path` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `original_filename` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `nomination_documents_nomination_submission_id_index` (`nomination_submission_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `nomination_submissions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `award_program_id` bigint unsigned NOT NULL,
  `category_id` bigint unsigned NOT NULL,
  `sector_id` bigint unsigned NOT NULL,
  `award_id` bigint unsigned NOT NULL,
  `status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `nominee_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nominee_email` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nominee_type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nominee_designation` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nominee_organisation` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nominee_country` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nominator_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nominator_email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nominator_phone` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_third_party` tinyint(1) NOT NULL DEFAULT '0',
  `profile_text` text COLLATE utf8mb4_unicode_ci,
  `statement_text` text COLLATE utf8mb4_unicode_ci,
  `conduct_disclosure` text COLLATE utf8mb4_unicode_ci,
  `submitted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `nominee_id` bigint unsigned DEFAULT NULL,
  `reviewed_by` bigint unsigned DEFAULT NULL,
  `reviewed_at` timestamp NULL DEFAULT NULL,
  `review_note` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`),
  KEY `nomination_submissions_award_program_id_award_id_index` (`award_program_id`,`award_id`),
  KEY `nomination_submissions_status_index` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `nominee_evidence` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nominee_id` bigint unsigned NOT NULL,
  `award_id` bigint unsigned NOT NULL,
  `criterion` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `weight` tinyint unsigned DEFAULT NULL,
  `evidence` text COLLATE utf8mb4_unicode_ci,
  `assessment` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `strength` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `primary_source` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `primary_url` text COLLATE utf8mb4_unicode_ci,
  `authority_source` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `authority_url` text COLLATE utf8mb4_unicode_ci,
  `secondary_source` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `secondary_url` text COLLATE utf8mb4_unicode_ci,
  `verification_note` text COLLATE utf8mb4_unicode_ci,
  `eligibility_treatment` text COLLATE utf8mb4_unicode_ci,
  `vote_tie_note` text COLLATE utf8mb4_unicode_ci,
  `competition_status` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `adverse_screen` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `adverse_materiality` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `adverse_summary` text COLLATE utf8mb4_unicode_ci,
  `adverse_event_date` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `adverse_source_1` text COLLATE utf8mb4_unicode_ci,
  `adverse_source_2` text COLLATE utf8mb4_unicode_ci,
  `judge_materiality_treatment` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nominee_evidence_unique` (`nominee_id`,`award_id`,`criterion`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `nominees` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sector_id` int NOT NULL,
  `award_ids` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `award_program_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `nominees_award_program_id_foreign` (`award_program_id`),
  CONSTRAINT `nominees_award_program_id_foreign` FOREIGN KEY (`award_program_id`) REFERENCES `award_programs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=462 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `nonfi_votes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `award_id` int DEFAULT NULL,
  `nominee_name` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sector_id` int DEFAULT NULL,
  `number_of_votes` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `percentage_votes` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `No_of_employees_who_rated` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `worklife_balance` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pay_and_benefits` text COLLATE utf8mb4_unicode_ci,
  `job_security_and_advancement` text COLLATE utf8mb4_unicode_ci,
  `management` text COLLATE utf8mb4_unicode_ci,
  `culture` text COLLATE utf8mb4_unicode_ci,
  `average_rating` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `additional_information` text COLLATE utf8mb4_unicode_ci,
  `adverse_media` text COLLATE utf8mb4_unicode_ci,
  `judges_votes` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `total_of_judges_score_converted_to_percentage` text COLLATE utf8mb4_unicode_ci,
  `eighty_percent_of_judges_score` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `twenty_percent_votes` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `overall_score` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `other_votes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `voter` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ip_address` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `award_id` bigint unsigned NOT NULL,
  `nominee` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `award_program_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `other_votes_award_id_foreign` (`award_id`),
  KEY `other_votes_award_program_id_foreign` (`award_program_id`),
  CONSTRAINT `other_votes_award_id_foreign` FOREIGN KEY (`award_id`) REFERENCES `awards` (`id`) ON DELETE CASCADE,
  CONSTRAINT `other_votes_award_program_id_foreign` FOREIGN KEY (`award_program_id`) REFERENCES `award_programs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_resets` (
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  KEY `password_resets_email_index` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `personal_access_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint unsigned NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

INSERT INTO `roles` VALUES (1,'super admin',NULL,NULL),(2,'admin',NULL,NULL),(3,'judge',NULL,NULL),(4,'external observer',NULL,NULL),(5,'voter',NULL,NULL);
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sectors` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `category_id` bigint unsigned NOT NULL,
  `award_program_id` bigint unsigned NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sectors_category_id_foreign` (`category_id`),
  KEY `sectors_award_program_id_foreign` (`award_program_id`),
  CONSTRAINT `sectors_award_program_id_foreign` FOREIGN KEY (`award_program_id`) REFERENCES `award_programs` (`id`) ON DELETE CASCADE,
  CONSTRAINT `sectors_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=34 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

INSERT INTO `sectors` VALUES (26,14,3,'General','2026-12-15 12:41:38','2026-12-15 12:41:38'),(27,15,3,'General','2026-12-15 12:41:38','2026-12-15 12:41:38'),(28,16,3,'General','2026-12-15 12:41:39','2026-12-15 12:41:39'),(29,17,3,'General','2026-12-15 12:41:39','2026-12-15 12:41:39'),(30,18,3,'General','2026-12-15 12:41:39','2026-12-15 12:41:39'),(31,19,3,'General','2026-12-15 12:41:39','2026-12-15 12:41:39'),(32,20,3,'General','2026-12-15 12:41:39','2026-12-15 12:41:39'),(33,21,3,'General','2026-12-15 12:41:39','2026-12-15 12:41:39');
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `vote_counts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nominee_id` bigint unsigned DEFAULT NULL,
  `award_id` int DEFAULT NULL,
  `award_program_id` int DEFAULT NULL,
  `voteCount` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `voters` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ip_address` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `award_program_id` bigint unsigned NOT NULL,
  `email_verified` tinyint(1) NOT NULL DEFAULT '0',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `active` tinyint(1) DEFAULT NULL,
  `agreement` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `votesCount` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `voters_award_program_id_foreign` (`award_program_id`),
  CONSTRAINT `voters_award_program_id_foreign` FOREIGN KEY (`award_program_id`) REFERENCES `award_programs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `votes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `voter` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ip_address` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `award_id` bigint unsigned NOT NULL,
  `nominee_id` bigint unsigned NOT NULL,
  `award_program_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `votes_award_id_foreign` (`award_id`),
  KEY `votes_nominee_id_foreign` (`nominee_id`),
  KEY `votes_award_program_id_foreign` (`award_program_id`),
  CONSTRAINT `votes_award_id_foreign` FOREIGN KEY (`award_id`) REFERENCES `awards` (`id`) ON DELETE CASCADE,
  CONSTRAINT `votes_award_program_id_foreign` FOREIGN KEY (`award_program_id`) REFERENCES `award_programs` (`id`) ON DELETE CASCADE,
  CONSTRAINT `votes_nominee_id_foreign` FOREIGN KEY (`nominee_id`) REFERENCES `nominees` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `women_in_grcs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `award_id` int DEFAULT NULL,
  `nominee_id` int DEFAULT NULL,
  `nominee_name` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sector_id` int DEFAULT NULL,
  `number_of_votes` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `percentage_votes` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Company_and_linkedin_profile_link` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `recognised_professional_association_membership` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `adverse_media` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `judges_votes` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `total_of_judges_score_converted_to_percentage` text COLLATE utf8mb4_unicode_ci,
  `eighty_percent_of_judges_score` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `twenty_percent_votes` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `overall_score` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

