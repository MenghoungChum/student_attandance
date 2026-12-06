-- Seed data for subjects
-- Run after schema.sql

USE `student_attendance`;

-- Subjects
INSERT IGNORE INTO `subjects` (`id`, `subject_name`, `subject_code`, `created_at`, `updated_at`) VALUES
(1, 'Mathematics', 'MATH101', '2024-01-15 08:00:00', '2024-01-15 08:00:00'),
(2, 'Physics', 'PHYS101', '2024-01-15 08:00:00', '2024-01-15 08:00:00'),
(3, 'Chemistry', 'CHEM101', '2024-01-15 08:00:00', '2024-01-15 08:00:00'),
(4, 'Biology', 'BIOL101', '2024-01-15 08:00:00', '2024-01-15 08:00:00'),
(5, 'English Literature', 'ENG101', '2024-01-15 08:00:00', '2024-01-15 08:00:00'),
(6, 'History', 'HIST101', '2024-01-15 08:00:00', '2024-01-15 08:00:00'),
(7, 'Computer Science', 'CS101', '2024-01-15 08:00:00', '2024-01-15 08:00:00'),
(8, 'Economics', 'ECON101', '2024-01-15 08:00:00', '2024-01-15 08:00:00');

-- Reset auto increment
ALTER TABLE `subjects` AUTO_INCREMENT = 9;