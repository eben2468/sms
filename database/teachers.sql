-- Create teachers table
CREATE TABLE IF NOT EXISTS `teachers` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `user_id` INT NOT NULL,
    `employee_id` VARCHAR(50) UNIQUE,
    `department` VARCHAR(100),
    `designation` VARCHAR(100),
    `qualification` VARCHAR(255),
    `specialization` VARCHAR(255),
    `joining_date` DATE,
    `status` ENUM('active', 'inactive') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Create users table if it doesn't exist (since teachers depends on it)
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `email` VARCHAR(255) UNIQUE NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `role` ENUM('admin', 'teacher', 'student', 'parent') NOT NULL,
    `status` ENUM('active', 'inactive') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert a sample admin user (password: admin123)
INSERT INTO `users` (`name`, `email`, `password`, `role`) 
VALUES ('Admin User', 'admin@school.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin')
ON DUPLICATE KEY UPDATE `id`=LAST_INSERT_ID(`id`);

-- Insert a sample teacher user (password: teacher123)
INSERT INTO `users` (`name`, `email`, `password`, `role`) 
VALUES ('John Doe', 'teacher@school.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'teacher')
ON DUPLICATE KEY UPDATE `id`=LAST_INSERT_ID(`id`);

-- Insert sample teacher record
INSERT INTO `teachers` (`user_id`, `employee_id`, `department`, `designation`, `qualification`, `specialization`, `joining_date`) 
SELECT `users`.`id`, 'EMP001', 'Mathematics', 'Senior Teacher', 'M.Sc. Mathematics', 'Algebra', '2023-01-01' 
FROM `users` WHERE `users`.`email` = 'teacher@school.com'
ON DUPLICATE KEY UPDATE `user_id`=`user_id`; 