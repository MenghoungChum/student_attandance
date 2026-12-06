-- Seed data for students
-- Run after schema.sql

USE `student_attendance`;

-- Students
INSERT IGNORE INTO `students` (`id`, `student_name`, `created_at`, `updated_at`) VALUES
(1, 'John Smith', '2024-01-15 08:00:00', '2024-01-15 08:00:00'),
(2, 'Jane Doe', '2024-01-15 08:00:00', '2024-01-15 08:00:00'),
(3, 'Michael Johnson', '2024-01-15 08:00:00', '2024-01-15 08:00:00'),
(4, 'Emily Williams', '2024-01-15 08:00:00', '2024-01-15 08:00:00'),
(5, 'David Brown', '2024-01-15 08:00:00', '2024-01-15 08:00:00'),
(6, 'Sarah Davis', '2024-01-15 08:00:00', '2024-01-15 08:00:00'),
(7, 'Christopher Miller', '2024-01-15 08:00:00', '2024-01-15 08:00:00'),
(8, 'Jessica Wilson', '2024-01-15 08:00:00', '2024-01-15 08:00:00'),
(9, 'Matthew Taylor', '2024-01-15 08:00:00', '2024-01-15 08:00:00'),
(10, 'Amanda Anderson', '2024-01-15 08:00:00', '2024-01-15 08:00:00');

-- Reset auto increment
ALTER TABLE `students` AUTO_INCREMENT = 11;