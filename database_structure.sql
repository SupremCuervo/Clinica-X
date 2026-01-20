-- ============================================
-- Base de Datos: Sistema Clínica de Salud
-- Generado desde: DATABASE_STRUCTURE.md
-- ============================================

-- Crear base de datos (descomentar si es necesario)
-- CREATE DATABASE IF NOT EXISTS clinica_salud CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- USE clinica_salud;

-- ============================================
-- 1. Tabla: users (Usuarios del Sistema)
-- ============================================
CREATE TABLE IF NOT EXISTS `users` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `email` VARCHAR(255) NOT NULL,
    `email_verified_at` TIMESTAMP NULL DEFAULT NULL,
    `password` VARCHAR(255) NOT NULL,
    `role` ENUM('admin', 'employee', 'user') NOT NULL,
    `phone` VARCHAR(255) NULL DEFAULT NULL,
    `profile_image` VARCHAR(255) NULL DEFAULT NULL,
    `status` ENUM('active', 'inactive', 'suspended') NOT NULL DEFAULT 'active',
    `remember_token` VARCHAR(100) NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `users_email_unique` (`email`),
    KEY `users_role_index` (`role`),
    KEY `users_status_index` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 2. Tabla: employees (Empleados/Terapeutas)
-- ============================================
CREATE TABLE IF NOT EXISTS `employees` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `specialty` VARCHAR(255) NOT NULL,
    `professional_license` VARCHAR(255) NULL DEFAULT NULL,
    `rfc` VARCHAR(255) NULL DEFAULT NULL,
    `curp` VARCHAR(255) NULL DEFAULT NULL,
    `max_education_level` VARCHAR(255) NULL DEFAULT NULL,
    `graduation_year` INT NULL DEFAULT NULL,
    `postgraduate_certifications` TEXT NULL DEFAULT NULL,
    `years_of_experience` INT NULL DEFAULT NULL,
    `specific_experience` TEXT NULL DEFAULT NULL,
    `therapeutic_approach` TEXT NULL DEFAULT NULL,
    `publications_research` TEXT NULL DEFAULT NULL,
    `consultation_schedule` VARCHAR(255) NULL DEFAULT NULL,
    `office_location` VARCHAR(255) NULL DEFAULT NULL,
    `employee_number` VARCHAR(255) NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `employees_user_id_unique` (`user_id`),
    UNIQUE KEY `employees_employee_number_unique` (`employee_number`),
    KEY `employees_specialty_index` (`specialty`),
    CONSTRAINT `employees_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 3. Tabla: patients (Pacientes)
-- ============================================
CREATE TABLE IF NOT EXISTS `patients` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `patient_code` VARCHAR(255) NOT NULL,
    `full_name` VARCHAR(255) NOT NULL,
    `age` INT NOT NULL,
    `gender` ENUM('male', 'female', 'other') NULL DEFAULT NULL,
    `nationality` VARCHAR(255) NULL DEFAULT NULL,
    `marital_status` VARCHAR(255) NULL DEFAULT NULL,
    `occupation` VARCHAR(255) NULL DEFAULT NULL,
    `religion` VARCHAR(255) NULL DEFAULT NULL,
    `address` TEXT NOT NULL,
    `phone` VARCHAR(255) NOT NULL,
    `status` ENUM('active', 'inactive', 'discharged') NOT NULL DEFAULT 'active',
    `admission_type` ENUM('voluntary', 'involuntary') NULL DEFAULT NULL,
    `admission_date` DATE NULL DEFAULT NULL,
    `discharge_date` DATE NULL DEFAULT NULL,
    `responsible_employee_id` BIGINT UNSIGNED NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `patients_patient_code_unique` (`patient_code`),
    KEY `patients_status_index` (`status`),
    KEY `patients_responsible_employee_id_index` (`responsible_employee_id`),
    KEY `patients_admission_date_index` (`admission_date`),
    CONSTRAINT `patients_responsible_employee_id_foreign` FOREIGN KEY (`responsible_employee_id`) REFERENCES `employees` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 4. Tabla: patient_responsibles (Responsables/Tutores Legales)
-- ============================================
CREATE TABLE IF NOT EXISTS `patient_responsibles` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `patient_id` BIGINT UNSIGNED NOT NULL,
    `full_name` VARCHAR(255) NOT NULL,
    `relationship` VARCHAR(255) NOT NULL,
    `address` TEXT NOT NULL,
    `email` VARCHAR(255) NULL DEFAULT NULL,
    `phone` VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `patient_responsibles_patient_id_index` (`patient_id`),
    CONSTRAINT `patient_responsibles_patient_id_foreign` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 5. Tabla: medical_records (Historiales Médicos)
-- ============================================
CREATE TABLE IF NOT EXISTS `medical_records` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `patient_id` BIGINT UNSIGNED NOT NULL,
    `admission_reason` TEXT NOT NULL,
    `chronic_diseases` TEXT NULL DEFAULT NULL,
    `previous_surgeries` TEXT NULL DEFAULT NULL,
    `allergies` TEXT NULL DEFAULT NULL,
    `current_medications` TEXT NULL DEFAULT NULL,
    `psychiatric_history` TEXT NULL DEFAULT NULL,
    `family_diseases` TEXT NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `medical_records_patient_id_index` (`patient_id`),
    CONSTRAINT `medical_records_patient_id_foreign` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 6. Tabla: treatments (Tratamientos)
-- ============================================
CREATE TABLE IF NOT EXISTS `treatments` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `patient_id` BIGINT UNSIGNED NOT NULL,
    `employee_id` BIGINT UNSIGNED NOT NULL,
    `treatment_name` VARCHAR(255) NOT NULL,
    `diagnosis` TEXT NULL DEFAULT NULL,
    `description` TEXT NULL DEFAULT NULL,
    `start_date` DATE NOT NULL,
    `end_date` DATE NULL DEFAULT NULL,
    `status` ENUM('active', 'completed', 'cancelled') NOT NULL DEFAULT 'active',
    `notes` TEXT NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `treatments_patient_id_index` (`patient_id`),
    KEY `treatments_employee_id_index` (`employee_id`),
    KEY `treatments_status_index` (`status`),
    KEY `treatments_start_date_index` (`start_date`),
    CONSTRAINT `treatments_patient_id_foreign` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE,
    CONSTRAINT `treatments_employee_id_foreign` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 7. Tabla: treatment_history (Historial de Tratamientos)
-- ============================================
CREATE TABLE IF NOT EXISTS `treatment_history` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `treatment_id` BIGINT UNSIGNED NOT NULL,
    `employee_id` BIGINT UNSIGNED NOT NULL,
    `session_date` DATETIME NOT NULL,
    `session_notes` TEXT NULL DEFAULT NULL,
    `observations` TEXT NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `treatment_history_treatment_id_index` (`treatment_id`),
    KEY `treatment_history_employee_id_index` (`employee_id`),
    KEY `treatment_history_session_date_index` (`session_date`),
    CONSTRAINT `treatment_history_treatment_id_foreign` FOREIGN KEY (`treatment_id`) REFERENCES `treatments` (`id`) ON DELETE CASCADE,
    CONSTRAINT `treatment_history_employee_id_foreign` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 8. Tabla: messages (Mensajes/Chats)
-- ============================================
CREATE TABLE IF NOT EXISTS `messages` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `sender_id` BIGINT UNSIGNED NOT NULL,
    `receiver_id` BIGINT UNSIGNED NOT NULL,
    `message` TEXT NOT NULL,
    `read_at` TIMESTAMP NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `messages_sender_id_index` (`sender_id`),
    KEY `messages_receiver_id_index` (`receiver_id`),
    KEY `messages_read_at_index` (`read_at`),
    KEY `messages_created_at_index` (`created_at`),
    CONSTRAINT `messages_sender_id_foreign` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
    CONSTRAINT `messages_receiver_id_foreign` FOREIGN KEY (`receiver_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 9. Tabla: saved_patients (Pacientes Guardados por Usuarios)
-- ============================================
CREATE TABLE IF NOT EXISTS `saved_patients` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `patient_id` BIGINT UNSIGNED NOT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `saved_patients_user_id_index` (`user_id`),
    KEY `saved_patients_patient_id_index` (`patient_id`),
    UNIQUE KEY `saved_patients_user_id_patient_id_unique` (`user_id`, `patient_id`),
    CONSTRAINT `saved_patients_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
    CONSTRAINT `saved_patients_patient_id_foreign` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 10. Tabla: transparency_content (Contenido de Transparencia)
-- ============================================
CREATE TABLE IF NOT EXISTS `transparency_content` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `content_type` ENUM('title', 'subtitle1', 'subtitle2', 'paragraph', 'image') NOT NULL,
    `content_order` INT NOT NULL,
    `title` VARCHAR(255) NULL DEFAULT NULL,
    `subtitle1` VARCHAR(255) NULL DEFAULT NULL,
    `subtitle2` VARCHAR(255) NULL DEFAULT NULL,
    `paragraph` TEXT NULL DEFAULT NULL,
    `image_path` VARCHAR(255) NULL DEFAULT NULL,
    `is_active` BOOLEAN NOT NULL DEFAULT TRUE,
    `created_by` BIGINT UNSIGNED NOT NULL,
    `updated_by` BIGINT UNSIGNED NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `transparency_content_content_type_index` (`content_type`),
    KEY `transparency_content_content_order_index` (`content_order`),
    KEY `transparency_content_is_active_index` (`is_active`),
    CONSTRAINT `transparency_content_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
    CONSTRAINT `transparency_content_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 11. Tabla: therapies (Terapias Disponibles)
-- ============================================
CREATE TABLE IF NOT EXISTS `therapies` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `description` TEXT NULL DEFAULT NULL,
    `image_path` VARCHAR(255) NULL DEFAULT NULL,
    `is_active` BOOLEAN NOT NULL DEFAULT TRUE,
    `created_by` BIGINT UNSIGNED NOT NULL,
    `updated_by` BIGINT UNSIGNED NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `therapies_is_active_index` (`is_active`),
    KEY `therapies_name_index` (`name`),
    CONSTRAINT `therapies_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
    CONSTRAINT `therapies_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 12. Tabla: activity_logs (Registro de Actividad)
-- ============================================
CREATE TABLE IF NOT EXISTS `activity_logs` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` BIGINT UNSIGNED NULL DEFAULT NULL,
    `action` VARCHAR(255) NOT NULL,
    `model_type` VARCHAR(255) NULL DEFAULT NULL,
    `model_id` BIGINT UNSIGNED NULL DEFAULT NULL,
    `description` TEXT NULL DEFAULT NULL,
    `ip_address` VARCHAR(255) NULL DEFAULT NULL,
    `user_agent` TEXT NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `activity_logs_user_id_index` (`user_id`),
    KEY `activity_logs_action_index` (`action`),
    KEY `activity_logs_model_type_index` (`model_type`),
    KEY `activity_logs_model_id_index` (`model_id`),
    KEY `activity_logs_created_at_index` (`created_at`),
    CONSTRAINT `activity_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- FIN DEL SCRIPT
-- ============================================

