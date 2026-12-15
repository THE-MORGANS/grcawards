-- GRC Awards: update for the existing AFRICA and EUROPE databases.
-- Import once into each. It only adds what is missing: existing rows are not changed.
-- Importing it again by mistake does no harm. Back up the database first.

SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci;
SET SESSION sql_mode = '';

-- 1. New columns
SET @n = (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'awards' AND COLUMN_NAME = 'code');
SET @s = IF(@n = 0, 'ALTER TABLE `awards` ADD COLUMN `code` VARCHAR(191) NULL AFTER `award_program_id`', 'DO 0');
PREPARE st FROM @s;
EXECUTE st;
DEALLOCATE PREPARE st;
SET @n = (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'awards' AND COLUMN_NAME = 'is_judges_only');
SET @s = IF(@n = 0, 'ALTER TABLE `awards` ADD COLUMN `is_judges_only` TINYINT(1) NOT NULL DEFAULT 0 AFTER `criteria`', 'DO 0');
PREPARE st FROM @s;
EXECUTE st;
DEALLOCATE PREPARE st;
SET @n = (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'award_programs' AND COLUMN_NAME = 'nominations_opens_at');
SET @s = IF(@n = 0, 'ALTER TABLE `award_programs` ADD COLUMN `nominations_opens_at` DATETIME NULL', 'DO 0');
PREPARE st FROM @s;
EXECUTE st;
DEALLOCATE PREPARE st;
SET @n = (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'award_programs' AND COLUMN_NAME = 'nominations_closes_at');
SET @s = IF(@n = 0, 'ALTER TABLE `award_programs` ADD COLUMN `nominations_closes_at` DATETIME NULL', 'DO 0');
PREPARE st FROM @s;
EXECUTE st;
DEALLOCATE PREPARE st;
SET @n = (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'award_programs' AND COLUMN_NAME = 'judging_opens_at');
SET @s = IF(@n = 0, 'ALTER TABLE `award_programs` ADD COLUMN `judging_opens_at` DATETIME NULL', 'DO 0');
PREPARE st FROM @s;
EXECUTE st;
DEALLOCATE PREPARE st;
SET @n = (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'award_programs' AND COLUMN_NAME = 'judging_closes_at');
SET @s = IF(@n = 0, 'ALTER TABLE `award_programs` ADD COLUMN `judging_closes_at` DATETIME NULL', 'DO 0');
PREPARE st FROM @s;
EXECUTE st;
DEALLOCATE PREPARE st;
SET @n = (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'award_programs' AND COLUMN_NAME = 'voting_opens_at');
SET @s = IF(@n = 0, 'ALTER TABLE `award_programs` ADD COLUMN `voting_opens_at` DATETIME NULL', 'DO 0');
PREPARE st FROM @s;
EXECUTE st;
DEALLOCATE PREPARE st;
SET @n = (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'award_programs' AND COLUMN_NAME = 'voting_closes_at');
SET @s = IF(@n = 0, 'ALTER TABLE `award_programs` ADD COLUMN `voting_closes_at` DATETIME NULL', 'DO 0');
PREPARE st FROM @s;
EXECUTE st;
DEALLOCATE PREPARE st;
SET @n = (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'award_programs' AND COLUMN_NAME = 'dates_confirmed');
SET @s = IF(@n = 0, 'ALTER TABLE `award_programs` ADD COLUMN `dates_confirmed` TINYINT(1) NOT NULL DEFAULT 0', 'DO 0');
PREPARE st FROM @s;
EXECUTE st;
DEALLOCATE PREPARE st;
SET @n = (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'judges_votes' AND COLUMN_NAME = 'nominee_name');
SET @s = IF(@n = 0, 'ALTER TABLE `judges_votes` ADD COLUMN `nominee_name` VARCHAR(191) NULL', 'DO 0');
PREPARE st FROM @s;
EXECUTE st;
DEALLOCATE PREPARE st;

-- 2. New tables
CREATE TABLE IF NOT EXISTS `award_rubric_criteria` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `award_id` bigint unsigned NOT NULL,
  `label` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `weight_pct` tinyint unsigned NOT NULL,
  `sort_order` tinyint unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `award_rubric_criteria_award_id_index` (`award_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `judge_criterion_scores` (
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

CREATE TABLE IF NOT EXISTS `nomination_submissions` (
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

CREATE TABLE IF NOT EXISTS `nomination_achievements` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nomination_submission_id` bigint unsigned NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `nomination_achievements_nomination_submission_id_index` (`nomination_submission_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `nomination_documents` (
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

CREATE TABLE IF NOT EXISTS `nomination_consents` (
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

CREATE TABLE IF NOT EXISTS `award_activation_history` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `award_program_id` bigint unsigned NOT NULL,
  `action` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `admin_id` bigint unsigned DEFAULT NULL,
  `reason` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `award_activation_history_award_program_id_index` (`award_program_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `event_enquiries` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `event` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `organisation` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `job_title` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `country` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `details` text COLLATE utf8mb4_unicode_ci,
  `wants_updates` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `event_enquiries_type_index` (`type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. The 2027 programme, switched off, with draft dates that are not confirmed
INSERT INTO award_programs (name, year, location, admin_id, status, created_at, updated_at)
SELECT 'GRCFinCrimeAwards2027', 2027, 'TBD', (SELECT MIN(id) FROM admins), 0, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_programs WHERE name = 'GRCFinCrimeAwards2027' AND year = 2027);
SET @p = (SELECT MIN(id) FROM award_programs WHERE name = 'GRCFinCrimeAwards2027' AND year = 2027);
UPDATE award_programs SET nominations_opens_at = '2027-02-01 00:00:00', nominations_closes_at = '2027-03-31 23:59:00', judging_opens_at = '2027-04-12 00:00:00', judging_closes_at = '2027-05-16 23:59:00', voting_opens_at = '2027-05-24 00:00:00', voting_closes_at = '2027-06-30 23:59:00'
WHERE id = @p AND nominations_opens_at IS NULL;

-- 4. The 2027 categories, awards and scoring criteria

INSERT INTO categories (award_program_id, name, description, created_at, updated_at)
SELECT @p, 'Organisational Excellence', 'Recognises organisations demonstrating outstanding governance, financial crime prevention and proportionate controls at enterprise and SME scale.', UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM categories WHERE award_program_id = @p AND name = 'Organisational Excellence');
SET @c = (SELECT MIN(id) FROM categories WHERE award_program_id = @p AND name = 'Organisational Excellence');
INSERT INTO sectors (award_program_id, category_id, name, created_at, updated_at)
SELECT @p, @c, 'General', UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM sectors WHERE award_program_id = @p AND category_id = @c AND name = 'General');
SET @s = (SELECT MIN(id) FROM sectors WHERE award_program_id = @p AND category_id = @c AND name = 'General');
INSERT INTO awards (sector_id, award_program_id, code, name, description, criteria, is_judges_only, created_at, updated_at)
SELECT @s, @p, 'OE01', 'Organisational Excellence in Governance, Risk & Compliance', 'Recognises outstanding governance, enterprise risk management and regulatory compliance embedded in strategy, leadership and operations.', 'Who can be nominated: Private companies, financial institutions, public enterprises, non-profits and institutions across industries.\n\nEligibility: Operational GRC framework; Board or executive oversight; Risk identification, assessment, monitoring and reporting; Internal controls and compliance assurance; Measurable improvements and ethical culture.', 0, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM awards WHERE award_program_id = @p AND code = 'OE01');
SET @a = (SELECT MIN(id) FROM awards WHERE award_program_id = @p AND code = 'OE01');
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Governance structure and leadership accountability', 25, 1, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 1);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Risk management and compliance effectiveness', 20, 2, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 2);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Measurable organisational achievements', 25, 3, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 3);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Quality and credibility of supporting evidence', 20, 4, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 4);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Ethical culture and sustainability', 10, 5, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 5);
INSERT INTO awards (sector_id, award_program_id, code, name, description, criteria, is_judges_only, created_at, updated_at)
SELECT @s, @p, 'OE02', 'Organisational Excellence in Financial Crime Prevention', 'Recognises exceptional prevention, detection, investigation and mitigation of money laundering, terrorist financing, fraud, bribery, corruption and sanctions violations.', 'Who can be nominated: Financial institutions, commercial organisations, regulated businesses, professional services and technology companies.\n\nEligibility: Risk-based financial crime framework; Customer or third-party due diligence as applicable; Monitoring, detection and investigation; Escalation and reporting; Measurable control effectiveness and staff training.', 0, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM awards WHERE award_program_id = @p AND code = 'OE02');
SET @a = (SELECT MIN(id) FROM awards WHERE award_program_id = @p AND code = 'OE02');
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Financial crime prevention strategy and governance', 25, 1, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 1);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Detection, prevention and investigation capabilities', 20, 2, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 2);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Demonstrable financial crime prevention outcomes', 25, 3, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 3);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Quality and credibility of supporting evidence', 20, 4, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 4);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Ethical conduct and continuous improvement', 10, 5, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 5);
INSERT INTO awards (sector_id, award_program_id, code, name, description, criteria, is_judges_only, created_at, updated_at)
SELECT @s, @p, 'OE03', 'SME Excellence in GRC & Financial Crime Prevention', 'Recognises smaller enterprises implementing effective, proportionate governance and financial crime controls.', 'Who can be nominated: SMEs, start-ups and independent businesses across industries.\n\nEligibility: Fewer than 250 employees globally including controlled entities (proposed definition); Active regional operations; Defined governance and risk responsibilities; Proportionate controls; Measurable improvements relative to resources.', 0, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM awards WHERE award_program_id = @p AND code = 'OE03');
SET @a = (SELECT MIN(id) FROM awards WHERE award_program_id = @p AND code = 'OE03');
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Governance and risk ownership', 25, 1, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 1);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Proportionality and effectiveness of controls', 20, 2, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 2);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Business improvements and measurable achievements', 25, 3, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 3);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Quality and credibility of supporting evidence', 20, 4, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 4);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Ethical conduct and sustainable growth', 10, 5, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 5);

INSERT INTO categories (award_program_id, name, description, created_at, updated_at)
SELECT @p, 'Sector Excellence', 'Recognises excellence in governance, risk, compliance and financial crime prevention across banking, insurance, investment, FinTech, healthcare, energy, technology and industrial sectors.', UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM categories WHERE award_program_id = @p AND name = 'Sector Excellence');
SET @c = (SELECT MIN(id) FROM categories WHERE award_program_id = @p AND name = 'Sector Excellence');
INSERT INTO sectors (award_program_id, category_id, name, created_at, updated_at)
SELECT @p, @c, 'General', UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM sectors WHERE award_program_id = @p AND category_id = @c AND name = 'General');
SET @s = (SELECT MIN(id) FROM sectors WHERE award_program_id = @p AND category_id = @c AND name = 'General');
INSERT INTO awards (sector_id, award_program_id, code, name, description, criteria, is_judges_only, created_at, updated_at)
SELECT @s, @p, 'SE01', 'Banking, Microfinance & Inclusive Finance Excellence', 'Recognises exceptional banking governance, prudential risk, compliance, customer protection and financial crime prevention.', 'Who can be nominated: Banks, development banks, digital banks, microfinance institutions, credit unions, cooperatives and lenders.\n\nEligibility: Regulatory authorisation where required; Credit, liquidity, operational and conduct risk controls; AML and KYC; Consumer protection and fair treatment; Internal assurance and responsible inclusion.', 0, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM awards WHERE award_program_id = @p AND code = 'SE01');
SET @a = (SELECT MIN(id) FROM awards WHERE award_program_id = @p AND code = 'SE01');
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Banking governance and prudential risk management', 25, 1, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 1);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Financial crime prevention and regulatory compliance', 20, 2, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 2);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Customer protection and measurable performance', 25, 3, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 3);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Quality and credibility of supporting evidence', 20, 4, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 4);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Ethical banking and financial inclusion', 10, 5, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 5);
INSERT INTO awards (sector_id, award_program_id, code, name, description, criteria, is_judges_only, created_at, updated_at)
SELECT @s, @p, 'SE02', 'Insurance & Reinsurance Excellence', 'Recognises risk governance, regulatory compliance, fraud prevention, policyholder protection and resilience.', 'Who can be nominated: Life and general insurers, reinsurers, brokers and intermediaries.\n\nEligibility: Appropriate licensing; Underwriting, claims and enterprise risk controls; Insurance fraud prevention; Policyholder protection and complaints management; Regulatory compliance and assurance.', 0, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM awards WHERE award_program_id = @p AND code = 'SE02');
SET @a = (SELECT MIN(id) FROM awards WHERE award_program_id = @p AND code = 'SE02');
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Insurance governance and risk management', 25, 1, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 1);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Fraud prevention and regulatory compliance', 20, 2, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 2);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Policyholder protection and measurable outcomes', 25, 3, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 3);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Quality and credibility of supporting evidence', 20, 4, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 4);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Ethics and sustainable insurance practices', 10, 5, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 5);
INSERT INTO awards (sector_id, award_program_id, code, name, description, criteria, is_judges_only, created_at, updated_at)
SELECT @s, @p, 'SE03', 'Investment, Asset Management & Pension Excellence', 'Recognises fiduciary responsibility, investment governance, market conduct and investor or pension beneficiary protection.', 'Who can be nominated: Asset managers, investment firms, fund managers, wealth managers, pension administrators, custodians and securities firms.\n\nEligibility: Authorisation where applicable; Investment and fiduciary governance; Market, liquidity and operational risk controls; Financial crime and investor due diligence; Transparent disclosures and beneficiary protection.', 0, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM awards WHERE award_program_id = @p AND code = 'SE03');
SET @a = (SELECT MIN(id) FROM awards WHERE award_program_id = @p AND code = 'SE03');
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Investment governance and fiduciary accountability', 25, 1, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 1);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Risk management and regulatory compliance', 20, 2, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 2);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Investor and beneficiary protection outcomes', 25, 3, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 3);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Quality and credibility of supporting evidence', 20, 4, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 4);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Transparency and responsible investment', 10, 5, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 5);
INSERT INTO awards (sector_id, award_program_id, code, name, description, criteria, is_judges_only, created_at, updated_at)
SELECT @s, @p, 'SE04', 'FinTech, Payments & Digital Assets Excellence', 'Recognises secure, compliant and responsible digital finance, payment, blockchain and virtual asset innovation.', 'Who can be nominated: FinTech, payment providers, mobile money, e-money institutions, blockchain businesses, digital asset custodians, exchanges and VASPs.\n\nEligibility: Licensing or registration where required; Digital onboarding and identity verification; Transaction monitoring and fraud prevention; AML, sanctions and digital asset risk controls; Cybersecurity, privacy and consumer protection; Operational services with results.', 0, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM awards WHERE award_program_id = @p AND code = 'SE04');
SET @a = (SELECT MIN(id) FROM awards WHERE award_program_id = @p AND code = 'SE04');
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Digital financial risk governance', 25, 1, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 1);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Financial crime prevention and regulatory controls', 20, 2, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 2);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Innovation, consumer protection and measurable outcomes', 25, 3, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 3);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Quality and credibility of supporting evidence', 20, 4, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 4);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Responsible technology and business conduct', 10, 5, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 5);
INSERT INTO awards (sector_id, award_program_id, code, name, description, criteria, is_judges_only, created_at, updated_at)
SELECT @s, @p, 'SE05', 'Healthcare, Pharmaceuticals & Life Sciences Excellence', 'Recognises clinical governance, patient safety, regulatory compliance, information governance, ethical procurement and fraud prevention.', 'Who can be nominated: Hospitals, healthcare providers, pharmaceuticals, medical devices, laboratories, biotechnology and health technology.\n\nEligibility: Licensing or accreditation where applicable; Clinical or product safety governance; Patient and research data protection; Ethical procurement and anti-bribery; Quality assurance and regulatory compliance; Measurable safety or performance improvements.', 0, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM awards WHERE award_program_id = @p AND code = 'SE05');
SET @a = (SELECT MIN(id) FROM awards WHERE award_program_id = @p AND code = 'SE05');
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Clinical, product and organisational governance', 25, 1, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 1);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Regulatory compliance and ethical procurement', 20, 2, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 2);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Safety, quality and measurable performance outcomes', 25, 3, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 3);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Quality and credibility of supporting evidence', 20, 4, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 4);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Patient protection and ethical practices', 10, 5, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 5);
INSERT INTO awards (sector_id, award_program_id, code, name, description, criteria, is_judges_only, created_at, updated_at)
SELECT @s, @p, 'SE06', 'Energy, Utilities & Natural Resources Excellence', 'Recognises environmental responsibility, operational risk, compliance and anti-corruption across resource sectors.', 'Who can be nominated: Oil and gas, renewables, electricity, water utilities, mining and related operators.\n\nEligibility: Applicable licences and permits; Environmental, health and safety controls; Anti-bribery and corruption; Supplier due diligence; Continuity and resilience; Sustainable business practices.', 0, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM awards WHERE award_program_id = @p AND code = 'SE06');
SET @a = (SELECT MIN(id) FROM awards WHERE award_program_id = @p AND code = 'SE06');
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Operational and environmental governance', 25, 1, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 1);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Regulatory compliance and supply chain integrity', 20, 2, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 2);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Safety, resilience and measurable outcomes', 25, 3, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 3);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Quality and credibility of supporting evidence', 20, 4, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 4);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Responsible resource management', 10, 5, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 5);
INSERT INTO awards (sector_id, award_program_id, code, name, description, criteria, is_judges_only, created_at, updated_at)
SELECT @s, @p, 'SE07', 'Technology & Telecommunications Excellence', 'Recognises digital governance, cybersecurity, information management, compliance and responsible innovation.', 'Who can be nominated: Telecom operators, software companies, cloud providers, data centres, digital platforms and cybersecurity businesses.\n\nEligibility: Technology governance; Cybersecurity and data protection; Regulatory compliance; Digital supply chain risk management; Responsible development; Service reliability and resilience.', 0, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM awards WHERE award_program_id = @p AND code = 'SE07');
SET @a = (SELECT MIN(id) FROM awards WHERE award_program_id = @p AND code = 'SE07');
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Technology governance and digital risk management', 25, 1, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 1);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Cybersecurity, privacy and regulatory compliance', 20, 2, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 2);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Innovation, reliability and measurable outcomes', 25, 3, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 3);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Quality and credibility of supporting evidence', 20, 4, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 4);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Digital ethics and responsible technology', 10, 5, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 5);
INSERT INTO awards (sector_id, award_program_id, code, name, description, criteria, is_judges_only, created_at, updated_at)
SELECT @s, @p, 'SE08', 'Industrial, Infrastructure & Commercial Sector Excellence', 'Recognises operational governance, ethical procurement, compliance and financial integrity across industrial and commercial sectors.', 'Who can be nominated: Manufacturing, engineering, construction, infrastructure, aviation, maritime, logistics, agriculture, retail, hospitality, real estate and professional services.\n\nEligibility: Sector-appropriate risk governance; Safety, quality and operational controls; Responsible procurement and third-party checks; Fraud and anti-corruption controls; Applicable regulatory compliance; Measurable improvements.', 0, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM awards WHERE award_program_id = @p AND code = 'SE08');
SET @a = (SELECT MIN(id) FROM awards WHERE award_program_id = @p AND code = 'SE08');
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Sector-specific governance and operational risk management', 25, 1, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 1);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Regulatory compliance and procurement integrity', 20, 2, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 2);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Quality, safety and measurable business outcomes', 25, 3, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 3);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Quality and credibility of supporting evidence', 20, 4, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 4);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Ethical and sustainable business practices', 10, 5, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 5);

INSERT INTO categories (award_program_id, name, description, created_at, updated_at)
SELECT @p, 'Individual & Leadership Excellence', 'Recognises individual professionals and senior leaders demonstrating exceptional expertise, strategic leadership and measurable impact in GRC and financial crime prevention.', UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM categories WHERE award_program_id = @p AND name = 'Individual & Leadership Excellence');
SET @c = (SELECT MIN(id) FROM categories WHERE award_program_id = @p AND name = 'Individual & Leadership Excellence');
INSERT INTO sectors (award_program_id, category_id, name, created_at, updated_at)
SELECT @p, @c, 'General', UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM sectors WHERE award_program_id = @p AND category_id = @c AND name = 'General');
SET @s = (SELECT MIN(id) FROM sectors WHERE award_program_id = @p AND category_id = @c AND name = 'General');
INSERT INTO awards (sector_id, award_program_id, code, name, description, criteria, is_judges_only, created_at, updated_at)
SELECT @s, @p, 'IL01', 'GRC Professional of the Year', 'Recognises exceptional technical expertise and personal contributions to governance, risk and compliance.', 'Who can be nominated: GRC practitioners, risk managers, compliance officers, regulatory affairs and assurance professionals.\n\nEligibility: Relevant professional experience; Individual ownership of achievements; Sound technical knowledge; Organisational or industry improvements; Ethical conduct and professional development.', 0, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM awards WHERE award_program_id = @p AND code = 'IL01');
SET @a = (SELECT MIN(id) FROM awards WHERE award_program_id = @p AND code = 'IL01');
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Professional expertise and technical competence', 25, 1, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 1);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Innovation and practical implementation', 20, 2, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 2);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Measurable individual contributions', 25, 3, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 3);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Quality and credibility of supporting evidence', 20, 4, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 4);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Professional ethics and continuous development', 10, 5, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 5);
INSERT INTO awards (sector_id, award_program_id, code, name, description, criteria, is_judges_only, created_at, updated_at)
SELECT @s, @p, 'IL02', 'Governance, Risk & Compliance Leader of the Year', 'Recognises senior strategic leadership in GRC transformation, accountability and risk-informed decision-making.', 'Who can be nominated: CROs, CCOs, governance directors, heads of GRC and senior assurance leaders.\n\nEligibility: Strategic or executive responsibilities; Leadership in GRC framework development; Board and stakeholder engagement; Measurable governance or control improvements; Team development and ethical leadership.', 0, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM awards WHERE award_program_id = @p AND code = 'IL02');
SET @a = (SELECT MIN(id) FROM awards WHERE award_program_id = @p AND code = 'IL02');
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Strategic leadership and vision', 25, 1, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 1);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Governance transformation and stakeholder engagement', 20, 2, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 2);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Measurable organisational and industry impact', 25, 3, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 3);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Quality and credibility of supporting evidence', 20, 4, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 4);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Ethical leadership and talent development', 10, 5, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 5);
INSERT INTO awards (sector_id, award_program_id, code, name, description, criteria, is_judges_only, created_at, updated_at)
SELECT @s, @p, 'IL03', 'Financial Crime & Fraud Prevention Leader of the Year', 'Recognises strategic leadership in combating money laundering, terrorist financing, fraud, bribery, corruption and sanctions violations.', 'Who can be nominated: MLROs, heads of financial crime, fraud leaders, sanctions specialists, forensic leaders and senior investigators.\n\nEligibility: Leadership responsibility; Financial crime strategy development; Oversight of monitoring, investigations and reporting; Measurable control improvements; Lawful and ethical practice.', 0, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM awards WHERE award_program_id = @p AND code = 'IL03');
SET @a = (SELECT MIN(id) FROM awards WHERE award_program_id = @p AND code = 'IL03');
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Strategic leadership and financial crime expertise', 25, 1, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 1);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Prevention, detection and investigation effectiveness', 20, 2, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 2);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Measurable professional and institutional outcomes', 25, 3, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 3);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Quality and credibility of supporting evidence', 20, 4, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 4);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Ethics, accountability and professional development', 10, 5, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 5);
INSERT INTO awards (sector_id, award_program_id, code, name, description, criteria, is_judges_only, created_at, updated_at)
SELECT @s, @p, 'IL04', 'GRC Woman of the Year', 'Celebrates women advancing GRC through expertise, leadership, innovation and professional achievement.', 'Who can be nominated: Women in governance, risk, compliance, internal control, regulatory affairs and assurance across industries.\n\nEligibility: Relevant achievements; Individual contribution; Leadership, influence or innovation; Measurable impact; Ethical conduct; mentorship encouraged, not mandatory.', 0, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM awards WHERE award_program_id = @p AND code = 'IL04');
SET @a = (SELECT MIN(id) FROM awards WHERE award_program_id = @p AND code = 'IL04');
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Professional expertise and leadership', 25, 1, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 1);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Strategic contribution and innovation', 20, 2, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 2);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Measurable organisational or industry impact', 25, 3, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 3);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Quality and credibility of supporting evidence', 20, 4, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 4);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Professional integrity and advancement of opportunity', 10, 5, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 5);
INSERT INTO awards (sector_id, award_program_id, code, name, description, criteria, is_judges_only, created_at, updated_at)
SELECT @s, @p, 'IL05', 'Financial Crime Prevention Woman of the Year', 'Recognises women achieving exceptional results in financial crime prevention, detection and investigation.', 'Who can be nominated: Women in AML, CTF, sanctions, fraud, forensic investigations, intelligence and anti-corruption.\n\nEligibility: Relevant experience; Individual prevention or investigation contributions; Leadership or technical innovation; Measurable effectiveness; Lawful and ethical practice.', 0, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM awards WHERE award_program_id = @p AND code = 'IL05');
SET @a = (SELECT MIN(id) FROM awards WHERE award_program_id = @p AND code = 'IL05');
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Financial crime expertise and professional leadership', 25, 1, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 1);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Innovation and effectiveness of interventions', 20, 2, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 2);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Measurable prevention or investigation outcomes', 25, 3, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 3);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Quality and credibility of supporting evidence', 20, 4, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 4);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Professional integrity and industry contribution', 10, 5, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 5);
INSERT INTO awards (sector_id, award_program_id, code, name, description, criteria, is_judges_only, created_at, updated_at)
SELECT @s, @p, 'IL06', 'Internal Audit & Assurance Professional of the Year', 'Recognises independent assurance and audit contributions to effective governance, internal controls and risk management.', 'Who can be nominated: Internal auditors, chief audit executives, IT auditors and risk or compliance assurance practitioners.\n\nEligibility: Relevant audit experience; Risk-based assurance activities; Independence and objectivity; Measurable control improvements; Stakeholder communication and remediation monitoring.', 0, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM awards WHERE award_program_id = @p AND code = 'IL06');
SET @a = (SELECT MIN(id) FROM awards WHERE award_program_id = @p AND code = 'IL06');
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Professional competence and audit methodology', 25, 1, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 1);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Independence, objectivity and assurance quality', 20, 2, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 2);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Measurable governance and control improvements', 25, 3, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 3);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Quality and credibility of supporting evidence', 20, 4, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 4);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Professional ethics and continuous development', 10, 5, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 5);
INSERT INTO awards (sector_id, award_program_id, code, name, description, criteria, is_judges_only, created_at, updated_at)
SELECT @s, @p, 'IL07', 'GRC & Financial Crime Prevention Rising Star of the Year', 'Recognises emerging professionals demonstrating initiative, development and early-career achievements.', 'Who can be nominated: Graduates, analysts, junior practitioners and career transitioners.\n\nEligibility: No more than five years of relevant experience (proposed); No age restriction; Achievements relative to career stage; Initiative and problem-solving; Continuous learning and leadership potential.', 0, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM awards WHERE award_program_id = @p AND code = 'IL07');
SET @a = (SELECT MIN(id) FROM awards WHERE award_program_id = @p AND code = 'IL07');
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Professional development and technical potential', 25, 1, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 1);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Initiative, innovation and problem-solving', 20, 2, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 2);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Measurable early-career achievements', 25, 3, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 3);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Quality and credibility of supporting evidence', 20, 4, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 4);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Professional integrity and leadership potential', 10, 5, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 5);

INSERT INTO categories (award_program_id, name, description, created_at, updated_at)
SELECT @p, 'Solution & Service Provider Excellence', 'Recognises technology, advisory, training and recruitment providers strengthening institutional GRC and financial crime prevention capability.', UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM categories WHERE award_program_id = @p AND name = 'Solution & Service Provider Excellence');
SET @c = (SELECT MIN(id) FROM categories WHERE award_program_id = @p AND name = 'Solution & Service Provider Excellence');
INSERT INTO sectors (award_program_id, category_id, name, created_at, updated_at)
SELECT @p, @c, 'General', UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM sectors WHERE award_program_id = @p AND category_id = @c AND name = 'General');
SET @s = (SELECT MIN(id) FROM sectors WHERE award_program_id = @p AND category_id = @c AND name = 'General');
INSERT INTO awards (sector_id, award_program_id, code, name, description, criteria, is_judges_only, created_at, updated_at)
SELECT @s, @p, 'SP01', 'GRC & Financial Crime Prevention Technology Solution Provider of the Year', 'Recognises effective, innovative and commercially deployed platforms improving GRC and financial crime prevention.', 'Who can be nominated: GRC software, RegTech, risk intelligence, AML, screening, fraud, identity and monitoring providers.\n\nEligibility: Operational commercially available solution; Successful customer deployment; Measurable improvements; Cybersecurity and privacy; Customer support and product governance; Responsible AI where applicable.', 0, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM awards WHERE award_program_id = @p AND code = 'SP01');
SET @a = (SELECT MIN(id) FROM awards WHERE award_program_id = @p AND code = 'SP01');
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Product capabilities and innovation', 25, 1, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 1);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Security, integration and implementation effectiveness', 20, 2, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 2);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Verified customer outcomes and business impact', 25, 3, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 3);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Quality and credibility of supporting evidence', 20, 4, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 4);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Responsible technology and product governance', 10, 5, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 5);
INSERT INTO awards (sector_id, award_program_id, code, name, description, criteria, is_judges_only, created_at, updated_at)
SELECT @s, @p, 'SP02', 'GRC & Financial Crime Prevention Advisory Firm of the Year', 'Recognises high-quality independent advisory services improving GRC and financial crime capabilities.', 'Who can be nominated: Management consultancies, GRC specialists, forensic and risk advisory firms.\n\nEligibility: Established advisory services; Relevant expertise; Completed engagements; Independence and confidentiality; Client satisfaction and measurable results.', 0, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM awards WHERE award_program_id = @p AND code = 'SP02');
SET @a = (SELECT MIN(id) FROM awards WHERE award_program_id = @p AND code = 'SP02');
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Advisory expertise and professional quality', 25, 1, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 1);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Delivery methodology and client engagement', 20, 2, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 2);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Measurable client outcomes', 25, 3, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 3);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Quality and credibility of supporting evidence', 20, 4, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 4);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Professional independence and ethical conduct', 10, 5, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 5);
INSERT INTO awards (sector_id, award_program_id, code, name, description, criteria, is_judges_only, created_at, updated_at)
SELECT @s, @p, 'SP03', 'GRC & Financial Crime Prevention Training Provider of the Year', 'Recognises exceptional learning, certification, capacity-building and workforce development.', 'Who can be nominated: Universities, professional institutes, certification bodies, corporate and online training providers.\n\nEligibility: Relevant programmes; Qualified trainers and quality assurance; Industry-relevant curricula and assessment; Successful delivery; Measurable learning outcomes.', 0, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM awards WHERE award_program_id = @p AND code = 'SP03');
SET @a = (SELECT MIN(id) FROM awards WHERE award_program_id = @p AND code = 'SP03');
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Curriculum quality and industry relevance', 25, 1, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 1);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Training delivery and educational quality assurance', 20, 2, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 2);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Measurable learner and professional outcomes', 25, 3, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 3);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Quality and credibility of supporting evidence', 20, 4, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 4);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Accessibility and educational integrity', 10, 5, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 5);
INSERT INTO awards (sector_id, award_program_id, code, name, description, criteria, is_judges_only, created_at, updated_at)
SELECT @s, @p, 'SP04', 'GRC & Financial Crime Prevention Recruitment & Talent Partner of the Year', 'Recognises specialist recruitment and talent development strengthening institutional GRC capabilities.', 'Who can be nominated: Recruitment agencies, executive search, staffing and talent development organisations.\n\nEligibility: Relevant specialist services; Successful placements or development programmes; Candidate assessment methodology; Fair recruitment, privacy and employment ethics; Positive client and candidate outcomes.', 0, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM awards WHERE award_program_id = @p AND code = 'SP04');
SET @a = (SELECT MIN(id) FROM awards WHERE award_program_id = @p AND code = 'SP04');
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Specialist industry knowledge and recruitment capability', 25, 1, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 1);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Candidate assessment and service quality', 20, 2, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 2);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Measurable client and candidate outcomes', 25, 3, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 3);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Quality and credibility of supporting evidence', 20, 4, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 4);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Ethical recruitment and inclusive talent development', 10, 5, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 5);

INSERT INTO categories (award_program_id, name, description, created_at, updated_at)
SELECT @p, 'Public Sector & Institutional Excellence', 'Recognises public sector bodies, law enforcement and regulatory institutions demonstrating accountable governance, effective investigation and supervisory excellence.', UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM categories WHERE award_program_id = @p AND name = 'Public Sector & Institutional Excellence');
SET @c = (SELECT MIN(id) FROM categories WHERE award_program_id = @p AND name = 'Public Sector & Institutional Excellence');
INSERT INTO sectors (award_program_id, category_id, name, created_at, updated_at)
SELECT @p, @c, 'General', UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM sectors WHERE award_program_id = @p AND category_id = @c AND name = 'General');
SET @s = (SELECT MIN(id) FROM sectors WHERE award_program_id = @p AND category_id = @c AND name = 'General');
INSERT INTO awards (sector_id, award_program_id, code, name, description, criteria, is_judges_only, created_at, updated_at)
SELECT @s, @p, 'PS01', 'Excellence in Public Sector Governance, Risk & Compliance', 'Recognises transparency, accountable public resource management, effective risk controls and service delivery.', 'Who can be nominated: Ministries, agencies, local authorities, departments, state-owned enterprises and public bodies.\n\nEligibility: Institutional accountability; Public resource and operational risk management; Procurement and financial controls; Anti-corruption measures; Measurable service or institutional improvements.', 0, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM awards WHERE award_program_id = @p AND code = 'PS01');
SET @a = (SELECT MIN(id) FROM awards WHERE award_program_id = @p AND code = 'PS01');
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Institutional governance and public accountability', 25, 1, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 1);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Procurement integrity and internal control effectiveness', 20, 2, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 2);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Measurable public service and institutional outcomes', 25, 3, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 3);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Quality and credibility of supporting evidence', 20, 4, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 4);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Transparency and ethical stewardship', 10, 5, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 5);
INSERT INTO awards (sector_id, award_program_id, code, name, description, criteria, is_judges_only, created_at, updated_at)
SELECT @s, @p, 'PS02', 'Excellence in Law Enforcement & Financial Crime Investigation', 'Recognises lawful, accountable and effective financial crime enforcement and investigation.', 'Who can be nominated: Police, FIUs, anti-corruption commissions, economic crime agencies, customs and authorised investigators.\n\nEligibility: Recognised legal mandate; Institutional accountability; Effective prevention or investigations; Inter-agency collaboration where appropriate; Lawful procedures, confidentiality and human rights; Verified outcomes.', 1, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM awards WHERE award_program_id = @p AND code = 'PS02');
SET @a = (SELECT MIN(id) FROM awards WHERE award_program_id = @p AND code = 'PS02');
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Investigative governance and institutional accountability', 25, 1, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 1);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Investigation effectiveness and professional standards', 20, 2, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 2);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Verified prevention, enforcement or institutional outcomes', 25, 3, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 3);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Quality and credibility of supporting evidence', 20, 4, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 4);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Ethics, legality and procedural integrity', 10, 5, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 5);
INSERT INTO awards (sector_id, award_program_id, code, name, description, criteria, is_judges_only, created_at, updated_at)
SELECT @s, @p, 'PS03', 'Regulatory & Supervisory Institution of the Year', 'Recognises effective regulation, market integrity, consumer protection and institutional stability.', 'Who can be nominated: Central banks, securities, insurance, pension, privacy and competition authorities and statutory supervisors.\n\nEligibility: Statutory or delegated mandate; Risk-based supervision; Evidence of compliance improvements; Transparent and proportionate practices; Stakeholder engagement; Measurable market or consumer outcomes.', 1, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM awards WHERE award_program_id = @p AND code = 'PS03');
SET @a = (SELECT MIN(id) FROM awards WHERE award_program_id = @p AND code = 'PS03');
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Regulatory strategy and risk-based supervision', 25, 1, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 1);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Transparency, proportionality and supervisory effectiveness', 20, 2, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 2);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Measurable regulatory and market outcomes', 25, 3, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 3);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Quality and credibility of supporting evidence', 20, 4, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 4);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Institutional independence and integrity', 10, 5, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 5);

INSERT INTO categories (award_program_id, name, description, created_at, updated_at)
SELECT @p, 'Media, Education & Advocacy', 'Recognises media, academic and advocacy contributions that advance public understanding of GRC and financial crime prevention.', UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM categories WHERE award_program_id = @p AND name = 'Media, Education & Advocacy');
SET @c = (SELECT MIN(id) FROM categories WHERE award_program_id = @p AND name = 'Media, Education & Advocacy');
INSERT INTO sectors (award_program_id, category_id, name, created_at, updated_at)
SELECT @p, @c, 'General', UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM sectors WHERE award_program_id = @p AND category_id = @c AND name = 'General');
SET @s = (SELECT MIN(id) FROM sectors WHERE award_program_id = @p AND category_id = @c AND name = 'General');
INSERT INTO awards (sector_id, award_program_id, code, name, description, criteria, is_judges_only, created_at, updated_at)
SELECT @s, @p, 'MA01', 'GRC & Financial Crime Prevention Media, Thought Leadership & Advocacy Award', 'Recognises public understanding, professional education, research, journalism and responsible advocacy.', 'Who can be nominated: Journalists, publishers, authors, academics, researchers, influencers, podcasters, associations, NGOs and advocates.\n\nEligibility: Relevant contributions; Published work or educational campaigns; Accuracy and independence; Audience engagement; Meaningful educational or societal impact.', 0, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM awards WHERE award_program_id = @p AND code = 'MA01');
SET @a = (SELECT MIN(id) FROM awards WHERE award_program_id = @p AND code = 'MA01');
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Content quality, accuracy and professional relevance', 25, 1, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 1);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Thought leadership, accessibility and engagement', 20, 2, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 2);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Measurable educational or societal impact', 25, 3, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 3);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Quality and credibility of supporting evidence', 20, 4, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 4);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Editorial independence and ethical communication', 10, 5, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 5);

INSERT INTO categories (award_program_id, name, description, created_at, updated_at)
SELECT @p, 'Team Excellence', 'Recognises collective team excellence and measurable contributions to GRC, assurance or financial crime prevention.', UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM categories WHERE award_program_id = @p AND name = 'Team Excellence');
SET @c = (SELECT MIN(id) FROM categories WHERE award_program_id = @p AND name = 'Team Excellence');
INSERT INTO sectors (award_program_id, category_id, name, created_at, updated_at)
SELECT @p, @c, 'General', UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM sectors WHERE award_program_id = @p AND category_id = @c AND name = 'General');
SET @s = (SELECT MIN(id) FROM sectors WHERE award_program_id = @p AND category_id = @c AND name = 'General');
INSERT INTO awards (sector_id, award_program_id, code, name, description, criteria, is_judges_only, created_at, updated_at)
SELECT @s, @p, 'TE01', 'GRC & Financial Crime Prevention Team of the Year', 'Recognises collective excellence, collaboration and measurable contributions to GRC, assurance or financial crime prevention.', 'Who can be nominated: GRC, risk, AML, fraud, sanctions, monitoring, investigation, audit, cyber risk and multidisciplinary teams.\n\nEligibility: Established team and clear responsibilities; Collective achievement; Team governance and accountability; Control or operational improvements; Measurable outcomes; Professional development and ethics.', 0, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM awards WHERE award_program_id = @p AND code = 'TE01');
SET @a = (SELECT MIN(id) FROM awards WHERE award_program_id = @p AND code = 'TE01');
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Team governance, collaboration and professional capability', 25, 1, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 1);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Innovation and operational effectiveness', 20, 2, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 2);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Measurable collective achievements', 25, 3, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 3);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Quality and credibility of supporting evidence', 20, 4, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 4);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Team culture, integrity and professional development', 10, 5, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 5);

INSERT INTO categories (award_program_id, name, description, created_at, updated_at)
SELECT @p, 'Innovation, Future-Readiness & Distinguished Achievement', 'Recognises innovation in AI, cybersecurity, data governance and ESG/resilience, and sustained distinguished lifetime contribution to the profession.', UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM categories WHERE award_program_id = @p AND name = 'Innovation, Future-Readiness & Distinguished Achievement');
SET @c = (SELECT MIN(id) FROM categories WHERE award_program_id = @p AND name = 'Innovation, Future-Readiness & Distinguished Achievement');
INSERT INTO sectors (award_program_id, category_id, name, created_at, updated_at)
SELECT @p, @c, 'General', UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM sectors WHERE award_program_id = @p AND category_id = @c AND name = 'General');
SET @s = (SELECT MIN(id) FROM sectors WHERE award_program_id = @p AND category_id = @c AND name = 'General');
INSERT INTO awards (sector_id, award_program_id, code, name, description, criteria, is_judges_only, created_at, updated_at)
SELECT @s, @p, 'IN01', 'Excellence in AI, Cybersecurity, Data Governance & Digital Innovation', 'Recognises implemented innovations in AI, cybersecurity, data governance, analytics, automation and transformation.', 'Who can be nominated: Individuals, organisations and teams implementing responsible technology and digital innovation.\n\nEligibility: Operational initiative, not concept only; Defined risk or business challenge; Measurable improvements; Technology risk and data protection; Human oversight and model governance where applicable; Ethical implementation.', 0, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM awards WHERE award_program_id = @p AND code = 'IN01');
SET @a = (SELECT MIN(id) FROM awards WHERE award_program_id = @p AND code = 'IN01');
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Innovation, technical quality and strategic relevance', 25, 1, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 1);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Security, governance and implementation effectiveness', 20, 2, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 2);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Measurable risk reduction or transformation outcomes', 25, 3, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 3);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Quality and credibility of supporting evidence', 20, 4, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 4);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Responsible technology and ethical innovation', 10, 5, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 5);
INSERT INTO awards (sector_id, award_program_id, code, name, description, criteria, is_judges_only, created_at, updated_at)
SELECT @s, @p, 'IN02', 'Excellence in ESG, Sustainable Governance & Operational Resilience', 'Recognises sustainability, responsible supply chains, ethical governance and operational preparedness.', 'Who can be nominated: Organisations and teams in public, private and non-profit sectors.\n\nEligibility: Implemented ESG, sustainability or resilience initiative; Executive accountability; Relevant environmental, social, operational and third-party controls; Measurable improvements; Transparent reporting and safeguards against misleading claims.', 0, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM awards WHERE award_program_id = @p AND code = 'IN02');
SET @a = (SELECT MIN(id) FROM awards WHERE award_program_id = @p AND code = 'IN02');
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Strategic governance and initiative relevance', 25, 1, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 1);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Implementation, risk management and control effectiveness', 20, 2, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 2);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Measurable sustainability or resilience outcomes', 25, 3, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 3);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Quality and credibility of supporting evidence', 20, 4, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 4);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Ethical stewardship and long-term value', 10, 5, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 5);
INSERT INTO awards (sector_id, award_program_id, code, name, description, criteria, is_judges_only, created_at, updated_at)
SELECT @s, @p, 'IN03', 'Lifetime Achievement in GRC & Financial Crime Prevention', 'The highest individual distinction for sustained distinguished service and lasting professional or societal impact.', 'Who can be nominated: Distinguished executives, regulators, policymakers, academics, pioneers and professional leaders.\n\nEligibility: At least 20 years of relevant contribution (proposed); Sustained excellence; Significant institutional or industry contribution; Impact beyond routine duties; Established ethical leadership; career-wide assessment.', 1, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM awards WHERE award_program_id = @p AND code = 'IN03');
SET @a = (SELECT MIN(id) FROM awards WHERE award_program_id = @p AND code = 'IN03');
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Sustained distinguished professional service', 25, 1, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 1);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Contribution to institutional and industry development', 20, 2, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 2);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Lasting professional and societal impact', 25, 3, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 3);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Quality and credibility of supporting evidence', 20, 4, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 4);
INSERT INTO award_rubric_criteria (award_id, label, weight_pct, sort_order, created_at, updated_at)
SELECT @a, 'Professional integrity and ethical legacy', 10, 5, UTC_TIMESTAMP(), UTC_TIMESTAMP() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM award_rubric_criteria WHERE award_id = @a AND sort_order = 5);

-- 5. Record these updates so the site does not try to repeat them
SET @b = (SELECT COALESCE(MAX(batch), 0) + 1 FROM migrations);
INSERT INTO migrations (migration, batch) SELECT '2026_12_09_064016_add_code_and_is_judges_only_to_awards_table', @b FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM migrations WHERE migration = '2026_12_09_064016_add_code_and_is_judges_only_to_awards_table');
INSERT INTO migrations (migration, batch) SELECT '2026_12_09_070000_create_award_rubric_criteria_table', @b FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM migrations WHERE migration = '2026_12_09_070000_create_award_rubric_criteria_table');
INSERT INTO migrations (migration, batch) SELECT '2026_12_09_070001_create_judge_criterion_scores_table', @b FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM migrations WHERE migration = '2026_12_09_070001_create_judge_criterion_scores_table');
INSERT INTO migrations (migration, batch) SELECT '2026_12_10_090000_create_nomination_submissions_table', @b FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM migrations WHERE migration = '2026_12_10_090000_create_nomination_submissions_table');
INSERT INTO migrations (migration, batch) SELECT '2026_12_10_090001_create_nomination_achievements_table', @b FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM migrations WHERE migration = '2026_12_10_090001_create_nomination_achievements_table');
INSERT INTO migrations (migration, batch) SELECT '2026_12_10_090002_create_nomination_documents_table', @b FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM migrations WHERE migration = '2026_12_10_090002_create_nomination_documents_table');
INSERT INTO migrations (migration, batch) SELECT '2026_12_10_090003_create_nomination_consents_table', @b FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM migrations WHERE migration = '2026_12_10_090003_create_nomination_consents_table');
INSERT INTO migrations (migration, batch) SELECT '2026_12_10_100000_add_consent_fields_to_nomination_tables', @b FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM migrations WHERE migration = '2026_12_10_100000_add_consent_fields_to_nomination_tables');
INSERT INTO migrations (migration, batch) SELECT '2026_12_10_110000_add_review_fields_to_nomination_submissions', @b FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM migrations WHERE migration = '2026_12_10_110000_add_review_fields_to_nomination_submissions');
INSERT INTO migrations (migration, batch) SELECT '2026_12_10_120000_create_award_activation_history_table', @b FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM migrations WHERE migration = '2026_12_10_120000_create_award_activation_history_table');
INSERT INTO migrations (migration, batch) SELECT '2026_12_10_130000_add_cycle_windows_to_award_programs_table', @b FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM migrations WHERE migration = '2026_12_10_130000_add_cycle_windows_to_award_programs_table');
INSERT INTO migrations (migration, batch) SELECT '2026_12_15_100000_create_event_enquiries_table', @b FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM migrations WHERE migration = '2026_12_15_100000_create_event_enquiries_table');
