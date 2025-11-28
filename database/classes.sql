-- Create classes table
CREATE TABLE IF NOT EXISTS `classes` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `name` VARCHAR(100) NOT NULL,
    `section` VARCHAR(50) NOT NULL,
    `teacher_id` INT NOT NULL,
    `academic_session` VARCHAR(20) NOT NULL,
    `stream` VARCHAR(100),
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`teacher_id`) REFERENCES `teachers`(`id`) ON DELETE RESTRICT,
    UNIQUE KEY `unique_class_section_session` (`name`, `section`, `academic_session`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert sample class data
INSERT INTO `classes` (`name`, `section`, `teacher_id`, `academic_session`, `stream`)
SELECT 'Class 10', 'A', t.id, '2023-2024', 'Science'
FROM `teachers` t
JOIN `users` u ON t.user_id = u.id
WHERE u.email = 'teacher@school.com'
LIMIT 1; 