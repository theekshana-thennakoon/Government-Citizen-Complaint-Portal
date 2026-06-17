CREATE DATABASE IF NOT EXISTS `complain` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `complain`;

-- --------------------------------------------------------
-- Table: departments
-- --------------------------------------------------------
DROP TABLE IF EXISTS `feedback`;
DROP TABLE IF EXISTS `complaint_status_history`;
DROP TABLE IF EXISTS `complaint_assignments`;
DROP TABLE IF EXISTS `complaint_comments`;
DROP TABLE IF EXISTS `complaint_attachments`;
DROP TABLE IF EXISTS `notifications`;
DROP TABLE IF EXISTS `complaints`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `departments`;
DROP TABLE IF EXISTS `audit_logs`;

CREATE TABLE `departments` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `department_name` VARCHAR(150) NOT NULL UNIQUE,
  `description` TEXT NULL,
  `status` ENUM('active', 'inactive') DEFAULT 'active'
) ENGINE=InnoDB;

-- --------------------------------------------------------
-- Table: categories
-- --------------------------------------------------------
CREATE TABLE `categories` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `category_name` VARCHAR(100) NOT NULL UNIQUE,
  `description` TEXT NULL,
  `default_department_id` INT NULL,
  `status` ENUM('active', 'inactive') DEFAULT 'active',
  FOREIGN KEY (`default_department_id`) REFERENCES `departments`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- --------------------------------------------------------
-- Table: users
-- --------------------------------------------------------
CREATE TABLE `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nic` VARCHAR(12) NULL UNIQUE,
  `full_name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL UNIQUE,
  `mobile` VARCHAR(20) NOT NULL,
  `address` TEXT NULL,
  `province` VARCHAR(100) NULL,
  `district` VARCHAR(100) NULL,
  `ds_division` VARCHAR(100) NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('citizen', 'officer', 'dept_head', 'admin') NOT NULL,
  `department_id` INT NULL,
  `status` ENUM('active', 'inactive') DEFAULT 'active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`department_id`) REFERENCES `departments`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- --------------------------------------------------------
-- Table: complaints
-- --------------------------------------------------------
CREATE TABLE `complaints` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `complaint_no` VARCHAR(20) NOT NULL UNIQUE,
  `citizen_id` INT NULL,
  `anonymous_pin` VARCHAR(6) NULL,
  `category_id` INT NOT NULL,
  `department_id` INT NULL,
  `title` VARCHAR(255) NOT NULL,
  `description` TEXT NOT NULL,
  `priority` ENUM('low', 'medium', 'high', 'urgent') DEFAULT 'medium',
  `province` VARCHAR(100) NOT NULL,
  `district` VARCHAR(100) NOT NULL,
  `ds_division` VARCHAR(100) NOT NULL,
  `location` VARCHAR(255) NULL,
  `latitude` DECIMAL(10, 8) NULL,
  `longitude` DECIMAL(11, 8) NULL,
  `status` ENUM('pending', 'assigned', 'investigating', 'info_requested', 'resolved', 'closed', 'rejected') DEFAULT 'pending',
  `escalated` TINYINT(1) DEFAULT 0,
  `escalated_at` TIMESTAMP NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`citizen_id`) REFERENCES `users`(`id`) ON DELETE SET NULL,
  FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`department_id`) REFERENCES `departments`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- --------------------------------------------------------
-- Table: complaint_attachments
-- --------------------------------------------------------
CREATE TABLE `complaint_attachments` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `complaint_id` INT NOT NULL,
  `file_name` VARCHAR(255) NOT NULL,
  `file_path` VARCHAR(255) NOT NULL,
  `file_type` VARCHAR(100) NOT NULL,
  `uploaded_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`complaint_id`) REFERENCES `complaints`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- --------------------------------------------------------
-- Table: complaint_comments
-- --------------------------------------------------------
CREATE TABLE `complaint_comments` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `complaint_id` INT NOT NULL,
  `user_id` INT NULL,
  `user_type` ENUM('citizen', 'officer', 'dept_head', 'admin') NOT NULL,
  `comment` TEXT NOT NULL,
  `is_internal` TINYINT(1) DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`complaint_id`) REFERENCES `complaints`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- --------------------------------------------------------
-- Table: complaint_assignments
-- --------------------------------------------------------
CREATE TABLE `complaint_assignments` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `complaint_id` INT NOT NULL,
  `officer_id` INT NOT NULL,
  `assigned_by` INT NOT NULL,
  `assigned_date` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `status` ENUM('active', 'reassigned', 'completed') DEFAULT 'active',
  FOREIGN KEY (`complaint_id`) REFERENCES `complaints`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`officer_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`assigned_by`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- --------------------------------------------------------
-- Table: complaint_status_history
-- --------------------------------------------------------
CREATE TABLE `complaint_status_history` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `complaint_id` INT NOT NULL,
  `old_status` VARCHAR(50) NOT NULL,
  `new_status` VARCHAR(50) NOT NULL,
  `changed_by` INT NULL,
  `remarks` TEXT NULL,
  `changed_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`complaint_id`) REFERENCES `complaints`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`changed_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- --------------------------------------------------------
-- Table: feedback
-- --------------------------------------------------------
CREATE TABLE `feedback` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `complaint_id` INT NOT NULL UNIQUE,
  `rating` INT NOT NULL,
  `feedback` TEXT NULL,
  `submitted_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`complaint_id`) REFERENCES `complaints`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- --------------------------------------------------------
-- Table: notifications
-- --------------------------------------------------------
CREATE TABLE `notifications` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `complaint_id` INT NULL,
  `recipient_type` ENUM('citizen', 'officer', 'admin') NOT NULL,
  `recipient_contact` VARCHAR(150) NOT NULL,
  `type` ENUM('email', 'sms') NOT NULL,
  `subject` VARCHAR(255) NULL,
  `message` TEXT NOT NULL,
  `status` ENUM('sent', 'failed') DEFAULT 'sent',
  `sent_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`complaint_id`) REFERENCES `complaints`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- --------------------------------------------------------
-- Table: audit_logs
-- --------------------------------------------------------
CREATE TABLE `audit_logs` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NULL,
  `action` VARCHAR(100) NOT NULL,
  `description` TEXT NOT NULL,
  `ip_address` VARCHAR(45) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;


-- ========================================================
-- SEED DATA
-- ========================================================

-- Departments
INSERT INTO `departments` (`id`, `department_name`, `description`, `status`) VALUES
(1, 'Road Development Authority (RDA)', 'Responsible for maintenance of national highways and roads.', 'active'),
(2, 'National Water Supply and Drainage Board (NWSDB)', 'Provides safe drinking water and sanitation services.', 'active'),
(3, 'Ceylon Electricity Board (CEB)', 'Responsible for electricity generation and distribution.', 'active'),
(4, 'Central Environmental Authority (CEA)', 'Ensures environmental protection and pollution control.', 'active'),
(5, 'Ministry of Health (MOH)', 'Manages public sanitation and medical infrastructure.', 'active'),
(6, 'Ministry of Education (MOE)', 'Regulates public schools and educational policy.', 'active'),
(7, 'Commission to Investigate Allegations of Bribery or Corruption (CIABOC)', 'Investigates corruption and bribery in public institutions.', 'active'),
(8, 'Sri Lanka Police', 'Public safety, law enforcement, and crime investigation.', 'active');

-- Categories
INSERT INTO `categories` (`id`, `category_name`, `description`, `default_department_id`, `status`) VALUES
(1, 'Roads & Highways', 'Potholes, damaged highways, streetlights, or drainage issues.', 1, 'active'),
(2, 'Water Supply', 'No water supply, water leaks, low pressure, or billing issues.', 2, 'active'),
(3, 'Electricity', 'Power outages, broken wires, meter issues, or voltage instability.', 3, 'active'),
(4, 'Environment', 'Illegal waste dumping, noise pollution, or environmental threats.', 4, 'active'),
(5, 'Public Health', 'Mosquito breeding sites, unhygienic local outlets, or disease concerns.', 5, 'active'),
(6, 'Education', 'School admissions, teacher issues, or infrastructure problems.', 6, 'active'),
(7, 'Corruption & Bribery', 'Bribe demands or corrupt activity in government offices.', 7, 'active'),
(8, 'Public Safety', 'Criminal threats, illegal activities, or safety hazards.', 8, 'active'),
(9, 'Other', 'General complaints not fitting any other category.', NULL, 'active');

-- Users
-- Password for all accounts: password123
-- Hash: $2y$10$ynXg68v.zW3R9NGEznERTejf8JGMk1K5ES9j8witaBYqMH1jBR4VC
INSERT INTO `users` (`id`, `nic`, `full_name`, `email`, `mobile`, `address`, `province`, `district`, `ds_division`, `password`, `role`, `department_id`, `status`) VALUES
(1, '198500000001', 'System Admin', 'admin@gccms.gov.lk', '0771234567', 'GCCMS HQ, Colombo 01', 'Western', 'Colombo', 'Colombo', '$2y$10$ynXg68v.zW3R9NGEznERTejf8JGMk1K5ES9j8witaBYqMH1jBR4VC', 'admin', NULL, 'active'),
(2, '197022334455', 'Dr. Anura Perera', 'head@gccms.gov.lk', '0772345678', 'Water Board Office, Colombo 03', 'Western', 'Colombo', 'Thimbirigasyaya', '$2y$10$ynXg68v.zW3R9NGEznERTejf8JGMk1K5ES9j8witaBYqMH1jBR4VC', 'dept_head', 2, 'active'),
(3, '199255667788', 'Sunil Silva', 'officer@gccms.gov.lk', '0773456789', 'Water Board Branch, Kandy', 'Central', 'Kandy', 'Kandy Four Gravets', '$2y$10$ynXg68v.zW3R9NGEznERTejf8JGMk1K5ES9j8witaBYqMH1jBR4VC', 'officer', 2, 'active'),
(4, '199012345678', 'Kamal Fernando', 'citizen@gccms.gov.lk', '0779876543', '12/A, Galle Road, Bambalapitiya', 'Western', 'Colombo', 'Thimbirigasyaya', '$2y$10$ynXg68v.zW3R9NGEznERTejf8JGMk1K5ES9j8witaBYqMH1jBR4VC', 'citizen', NULL, 'active');

-- Complaints
-- 1. Pending (Roads & Highways, Colombo)
INSERT INTO `complaints` (`id`, `complaint_no`, `citizen_id`, `anonymous_pin`, `category_id`, `department_id`, `title`, `description`, `priority`, `province`, `district`, `ds_division`, `location`, `latitude`, `longitude`, `status`, `escalated`, `created_at`) VALUES
(1, 'GCCMS-2026-0001', 4, NULL, 1, 1, 'Huge Pothole on Galle Road, Bambalapitiya', 'There is a massive pothole in front of Majestic City on the Galle Road main track. It is extremely dangerous for motorbikes and has caused several traffic jams. Please repair this as soon as possible.', 'high', 'Western', 'Colombo', 'Thimbirigasyaya', 'Galle Road, Bambalapitiya (Near Majestic City)', 6.8939, 79.8547, 'pending', 0, '2026-06-15 10:00:00');

-- 2. Assigned (Water Supply, Kandy)
INSERT INTO `complaints` (`id`, `complaint_no`, `citizen_id`, `anonymous_pin`, `category_id`, `department_id`, `title`, `description`, `priority`, `province`, `district`, `ds_division`, `location`, `latitude`, `longitude`, `status`, `escalated`, `created_at`) VALUES
(2, 'GCCMS-2026-0002', 4, NULL, 2, 2, 'Burst Water Pipe Near Lake Round Kandy', 'A main water supply pipe has burst near the Kandy Lake round, leading to massive clean water wastage. Several houses in the vicinity have had no water supply for over 24 hours. Emergency repairs are needed.', 'high', 'Central', 'Kandy', 'Kandy Four Gravets', 'Lake Round Road, Kandy', 7.2906, 80.6427, 'assigned', 0, '2026-06-16 08:30:00');

-- Assignment for Complaint 2
INSERT INTO `complaint_assignments` (`complaint_id`, `officer_id`, `assigned_by`, `assigned_date`, `status`) VALUES
(2, 3, 2, '2026-06-16 09:00:00', 'active');

-- Status history for Complaint 2
INSERT INTO `complaint_status_history` (`complaint_id`, `old_status`, `new_status`, `changed_by`, `remarks`, `changed_at`) VALUES
(2, 'pending', 'assigned', 2, 'Assigned to Sunil Silva at Kandy branch for immediate check.', '2026-06-16 09:00:00');

-- 3. Investigating (Electricity, Gampaha) - Anonymous
INSERT INTO `complaints` (`id`, `complaint_no`, `citizen_id`, `anonymous_pin`, `category_id`, `department_id`, `title`, `description`, `priority`, `province`, `district`, `ds_division`, `location`, `latitude`, `longitude`, `status`, `escalated`, `created_at`) VALUES
(3, 'GCCMS-2026-0003', NULL, '482051', 3, 3, 'Unstable Voltage Issues in Ja-Ela', 'For the past week, the electricity voltage in our street fluctuates constantly. Bulbs are burning out and electronic appliances are making weird noises. We are afraid it will cause a fire.', 'medium', 'Western', 'Gampaha', 'Ja-Ela', 'Negombo Road, Weligampitiya, Ja-Ela', 7.0792, 79.8929, 'investigating', 0, '2026-06-12 14:15:00');

-- Status history for Complaint 3
INSERT INTO `complaint_status_history` (`complaint_id`, `old_status`, `new_status`, `changed_by`, `remarks`, `changed_at`) VALUES
(3, 'pending', 'assigned', 1, 'Auto-assigned to Ceylon Electricity Board.', '2026-06-12 14:20:00'),
(3, 'assigned', 'investigating', 1, 'Technical team is inspecting the local transformer at Weligampitiya.', '2026-06-13 11:00:00');

-- Comments on Complaint 3
INSERT INTO `complaint_comments` (`complaint_id`, `user_id`, `user_type`, `comment`, `is_internal`, `created_at`) VALUES
(3, 1, 'admin', 'System automatic allocation completed.', 1, '2026-06-12 14:20:00'),
(3, NULL, 'citizen', 'Can you please update me on this? I am losing home appliances.', 0, '2026-06-14 09:00:00');

-- 4. Resolved (Public Health, Galle)
INSERT INTO `complaints` (`id`, `complaint_no`, `citizen_id`, `anonymous_pin`, `category_id`, `department_id`, `title`, `description`, `priority`, `province`, `district`, `ds_division`, `location`, `latitude`, `longitude`, `status`, `escalated`, `created_at`, `updated_at`) VALUES
(4, 'GCCMS-2026-0004', 4, NULL, 5, 5, 'Dengue Mosquito Breeding Spot in Abandoned Block', 'An empty land plot next to my house has accumulated rain water and is filled with overgrown bushes. Multiple dengue cases have been reported in our neighborhood. Action is urgently required to clean this or fine the owner.', 'urgent', 'Southern', 'Galle', 'Galle Four Gravets', 'Richmond Hill Road, Galle', 6.0428, 80.2078, 'resolved', 0, '2026-06-10 09:00:00', '2026-06-13 16:00:00');

-- Status history for Complaint 4
INSERT INTO `complaint_status_history` (`complaint_id`, `old_status`, `new_status`, `changed_by`, `remarks`, `changed_at`) VALUES
(4, 'pending', 'assigned', 1, 'Assigned to MOH.', '2026-06-10 09:30:00'),
(4, 'assigned', 'investigating', 1, 'Public Health Inspector (PHI) deployed to inspect the site.', '2026-06-11 10:00:00'),
(4, 'investigating', 'resolved', 1, 'PHI inspected. Block owner was identified and fined. Land was cleared and sprayed with insecticide on 13th June.', '2026-06-13 16:00:00');

-- Feedback on Complaint 4
INSERT INTO `feedback` (`complaint_id`, `rating`, `feedback`, `submitted_at`) VALUES
(4, 5, 'Thank you so much! The PHI team arrived quickly, fined the owner, and got the plot cleared. Highly appreciate the prompt government response!', '2026-06-14 10:00:00');

-- 5. Escalated Complaint (Urgent, Public Safety, Western - Overdue)
-- Urgents escalate in 3 days. Created on 2026-06-10, and it is now June 17, so it should be marked as escalated.
INSERT INTO `complaints` (`id`, `complaint_no`, `citizen_id`, `anonymous_pin`, `category_id`, `department_id`, `title`, `description`, `priority`, `province`, `district`, `ds_division`, `location`, `latitude`, `longitude`, `status`, `escalated`, `escalated_at`, `created_at`) VALUES
(5, 'GCCMS-2026-0005', 4, NULL, 8, 8, 'Unlawful Excavation Near Public Road', 'Someone is excavating soil from a steep slope adjacent to the main public road, creating a severe landslide risk during rains. This is a critical public safety threat. No permits are displayed.', 'urgent', 'Western', 'Colombo', 'Kaduwela', 'Kaduwela Road, Koswatta', 6.9075, 79.9482, 'assigned', 1, '2026-06-14 09:00:00', '2026-06-10 09:00:00');

-- Status history for Complaint 5
INSERT INTO `complaint_status_history` (`complaint_id`, `old_status`, `new_status`, `changed_by`, `remarks`, `changed_at`) VALUES
(5, 'pending', 'assigned', 1, 'Assigned to police for safety verification.', '2026-06-10 09:05:00'),
(5, 'assigned', 'assigned', NULL, 'System auto-escalated this complaint: Priority is Urgent and no resolution was reached within SLA (3 days).', '2026-06-13 09:00:00');

-- Seeding some audit logs
INSERT INTO `audit_logs` (`user_id`, `action`, `description`, `ip_address`) VALUES
(1, 'USER_LOGIN', 'Administrator successfully logged into the system.', '127.0.0.1'),
(1, 'CONFIG_UPDATE', 'Added default department routing configurations.', '127.0.0.1'),
(2, 'USER_LOGIN', 'Department Head Anura Perera logged in.', '127.0.0.1'),
(2, 'ASSIGN_COMPLAINT', 'Assigned complaint GCCMS-2026-0002 to officer Sunil Silva.', '127.0.0.1');

-- Seeding simulated notifications
INSERT INTO `notifications` (`complaint_id`, `recipient_type`, `recipient_contact`, `type`, `subject`, `message`, `status`) VALUES
(1, 'citizen', 'citizen@gccms.gov.lk', 'email', 'Complaint Submitted - GCCMS-2026-0001', 'Dear Kamal Fernando, your complaint (No: GCCMS-2026-0001) has been successfully submitted and is under pending review.', 'sent'),
(1, 'citizen', '0779876543', 'sms', NULL, 'GCCMS: Complaint GCCMS-2026-0001 submitted. Track at gccms.gov.lk using your phone or NIC.', 'sent'),
(2, 'officer', 'officer@gccms.gov.lk', 'email', 'New Complaint Assigned - GCCMS-2026-0002', 'Hello Sunil Silva, you have been assigned a new complaint (No: GCCMS-2026-0002) regarding: Burst Water Pipe Near Lake Round Kandy.', 'sent'),
(4, 'citizen', 'citizen@gccms.gov.lk', 'email', 'Complaint Resolved - GCCMS-2026-0004', 'Dear Kamal Fernando, your complaint (No: GCCMS-2026-0004) has been resolved. Remarks: PHI inspected. Block owner was identified and fined. Land was cleared and sprayed with insecticide on 13th June. Please log in to leave your feedback.', 'sent');
