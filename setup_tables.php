<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include database connection
require_once __DIR__ . '/includes/db.php';

echo "<h1>Database Tables Setup</h1>";

// Function to check if a table exists
function tableExists($conn, $tableName) {
    $result = $conn->query("SHOW TABLES LIKE '$tableName'");
    return $result->num_rows > 0;
}

// Function to check if a column exists in a table
function columnExists($conn, $tableName, $columnName) {
    $result = $conn->query("SHOW COLUMNS FROM `$tableName` LIKE '$columnName'");
    return $result->num_rows > 0;
}

// Create classes table if it doesn't exist
if (!tableExists($conn, 'classes')) {
    echo "<p>Creating classes table...</p>";
    
    $sql = "CREATE TABLE classes (
        id INT PRIMARY KEY AUTO_INCREMENT,
        name VARCHAR(100) NOT NULL,
        section VARCHAR(10) NOT NULL,
        teacher_id INT NOT NULL,
        academic_session VARCHAR(20) NOT NULL,
        stream VARCHAR(50) DEFAULT 'General',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY unique_class (name, section, academic_session)
    )";
    
    if ($conn->query($sql)) {
        echo "<p>Classes table created successfully!</p>";
    } else {
        echo "<p>Error creating classes table: " . $conn->error . "</p>";
    }
} else {
    echo "<p>Classes table already exists.</p>";
}

// Create subjects table if it doesn't exist
if (!tableExists($conn, 'subjects')) {
    echo "<p>Creating subjects table...</p>";
    
    $sql = "CREATE TABLE subjects (
        id INT PRIMARY KEY AUTO_INCREMENT,
        name VARCHAR(255) NOT NULL,
        code VARCHAR(50) NOT NULL,
        description TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    if ($conn->query($sql)) {
        echo "<p>Subjects table created successfully!</p>";
    } else {
        echo "<p>Error creating subjects table: " . $conn->error . "</p>";
    }
} else {
    echo "<p>Subjects table already exists.</p>";
}

// Create exams table if it doesn't exist
if (!tableExists($conn, 'exams')) {
    echo "<p>Creating exams table...</p>";
    
    $sql = "CREATE TABLE exams (
        id INT PRIMARY KEY AUTO_INCREMENT,
        title VARCHAR(255) NOT NULL,
        type VARCHAR(50) NOT NULL,
        exam_date DATE NOT NULL,
        class_id INT NOT NULL,
        subject_id INT NOT NULL,
        total_marks INT NOT NULL,
        pass_marks INT NOT NULL,
        grading_system VARCHAR(50) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    if ($conn->query($sql)) {
        echo "<p>Exams table created successfully!</p>";
    } else {
        echo "<p>Error creating exams table: " . $conn->error . "</p>";
    }
} else {
    echo "<p>Exams table already exists.</p>";
    
    // Check if class_id column exists
    if (!columnExists($conn, 'exams', 'class_id')) {
        echo "<p>Adding class_id column to exams table...</p>";
        
        $sql = "ALTER TABLE exams ADD COLUMN class_id INT NOT NULL AFTER exam_date";
        
        if ($conn->query($sql)) {
            echo "<p>class_id column added successfully!</p>";
        } else {
            echo "<p>Error adding class_id column: " . $conn->error . "</p>";
        }
    }
}

// Create grades table if it doesn't exist
if (!tableExists($conn, 'grades')) {
    echo "<p>Creating grades table...</p>";
    
    $sql = "CREATE TABLE grades (
        id INT PRIMARY KEY AUTO_INCREMENT,
        exam_id INT NOT NULL,
        student_id INT NOT NULL,
        marks FLOAT NOT NULL,
        grade VARCHAR(10),
        comments TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY unique_grade (exam_id, student_id)
    )";
    
    if ($conn->query($sql)) {
        echo "<p>Grades table created successfully!</p>";
    } else {
        echo "<p>Error creating grades table: " . $conn->error . "</p>";
    }
} else {
    echo "<p>Grades table already exists.</p>";
}

// Create students table if it doesn't exist
if (!tableExists($conn, 'students')) {
    echo "<p>Creating students table...</p>";
    
    $sql = "CREATE TABLE students (
        id INT PRIMARY KEY AUTO_INCREMENT,
        user_id INT NOT NULL,
        class_id INT NOT NULL,
        roll_number VARCHAR(20) NOT NULL,
        admission_number VARCHAR(20) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY unique_student (admission_number)
    )";
    
    if ($conn->query($sql)) {
        echo "<p>Students table created successfully!</p>";
    } else {
        echo "<p>Error creating students table: " . $conn->error . "</p>";
    }
} else {
    echo "<p>Students table already exists.</p>";
}

// Create teachers table if it doesn't exist
if (!tableExists($conn, 'teachers')) {
    echo "<p>Creating teachers table...</p>";
    
    $sql = "CREATE TABLE teachers (
        id INT PRIMARY KEY AUTO_INCREMENT,
        user_id INT NOT NULL,
        specialization VARCHAR(100),
        qualification VARCHAR(100),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    if ($conn->query($sql)) {
        echo "<p>Teachers table created successfully!</p>";
    } else {
        echo "<p>Error creating teachers table: " . $conn->error . "</p>";
    }
} else {
    echo "<p>Teachers table already exists.</p>";
}

// Create staff table if it doesn't exist
if (!tableExists($conn, 'staff')) {
    echo "<p>Creating staff table...</p>";
    
    $sql = "CREATE TABLE staff (
        id INT PRIMARY KEY AUTO_INCREMENT,
        staff_id VARCHAR(20) NOT NULL,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL,
        phone VARCHAR(20) NOT NULL,
        designation VARCHAR(50) NOT NULL,
        department VARCHAR(50) NOT NULL,
        joining_date DATE NOT NULL,
        address TEXT,
        qualification VARCHAR(100),
        experience VARCHAR(50),
        bio TEXT,
        status ENUM('active', 'inactive') DEFAULT 'active',
        photo VARCHAR(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        UNIQUE KEY unique_staff_id (staff_id),
        UNIQUE KEY unique_email (email)
    )";
    
    if ($conn->query($sql)) {
        echo "<p>Staff table created successfully!</p>";
    } else {
        echo "<p>Error creating staff table: " . $conn->error . "</p>";
    }
} else {
    echo "<p>Staff table already exists.</p>";
}

// Create staff_emergency_contacts table if it doesn't exist
if (!tableExists($conn, 'staff_emergency_contacts')) {
    echo "<p>Creating staff_emergency_contacts table...</p>";
    
    $sql = "CREATE TABLE staff_emergency_contacts (
        id INT PRIMARY KEY AUTO_INCREMENT,
        staff_id INT NOT NULL,
        name VARCHAR(100) NOT NULL,
        relation VARCHAR(50) NOT NULL,
        phone VARCHAR(20) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (staff_id) REFERENCES staff(id) ON DELETE CASCADE
    )";
    
    if ($conn->query($sql)) {
        echo "<p>Staff emergency contacts table created successfully!</p>";
    } else {
        echo "<p>Error creating staff emergency contacts table: " . $conn->error . "</p>";
    }
} else {
    echo "<p>Staff emergency contacts table already exists.</p>";
}

// Create staff_documents table if it doesn't exist
if (!tableExists($conn, 'staff_documents')) {
    echo "<p>Creating staff_documents table...</p>";
    
    $sql = "CREATE TABLE staff_documents (
        id INT PRIMARY KEY AUTO_INCREMENT,
        staff_id INT NOT NULL,
        document_type VARCHAR(50) NOT NULL,
        file_name VARCHAR(255) NOT NULL,
        uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (staff_id) REFERENCES staff(id) ON DELETE CASCADE
    )";
    
    if ($conn->query($sql)) {
        echo "<p>Staff documents table created successfully!</p>";
    } else {
        echo "<p>Error creating staff documents table: " . $conn->error . "</p>";
    }
} else {
    echo "<p>Staff documents table already exists.</p>";
}

// Create staff_attendance table if it doesn't exist
if (!tableExists($conn, 'staff_attendance')) {
    echo "<p>Creating staff_attendance table...</p>";
    
    $sql = "CREATE TABLE staff_attendance (
        id INT PRIMARY KEY AUTO_INCREMENT,
        staff_id INT NOT NULL,
        date DATE NOT NULL,
        status ENUM('present', 'absent', 'late', 'half_day', 'on_leave') NOT NULL,
        check_in TIME,
        check_out TIME,
        remarks TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        UNIQUE KEY unique_attendance (staff_id, date),
        FOREIGN KEY (staff_id) REFERENCES staff(id) ON DELETE CASCADE
    )";
    
    if ($conn->query($sql)) {
        echo "<p>Staff attendance table created successfully!</p>";
    } else {
        echo "<p>Error creating staff attendance table: " . $conn->error . "</p>";
    }
} else {
    echo "<p>Staff attendance table already exists.</p>";
}

// Create users table if it doesn't exist
if (!tableExists($conn, 'users')) {
    echo "<p>Creating users table...</p>";
    
    $sql = "CREATE TABLE users (
        id INT PRIMARY KEY AUTO_INCREMENT,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL,
        password VARCHAR(255) NOT NULL,
        role ENUM('admin', 'teacher', 'student', 'parent') NOT NULL,
        status ENUM('active', 'inactive') DEFAULT 'active',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY unique_email (email)
    )";
    
    if ($conn->query($sql)) {
        echo "<p>Users table created successfully!</p>";
        
        // Add default admin user
        $name = 'Admin';
        $email = 'admin@example.com';
        $password = password_hash('admin123', PASSWORD_DEFAULT);
        $role = 'admin';
        
        $sql = "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $name, $email, $password, $role);
        
        if ($stmt->execute()) {
            echo "<p>Default admin user created successfully!</p>";
            echo "<p>Email: admin@example.com</p>";
            echo "<p>Password: admin123</p>";
        } else {
            echo "<p>Error creating default admin user: " . $stmt->error . "</p>";
        }
    } else {
        echo "<p>Error creating users table: " . $conn->error . "</p>";
    }
} else {
    echo "<p>Users table already exists.</p>";
}

// Create canteen_menu table
$sql = "CREATE TABLE IF NOT EXISTS `canteen_menu` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `date` DATE NOT NULL,
    `item_name` VARCHAR(255) NOT NULL,
    `description` TEXT,
    `category` VARCHAR(50) NOT NULL,
    `price` DECIMAL(10,2) NOT NULL,
    `available` TINYINT(1) DEFAULT 1,
    `image` VARCHAR(255) DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

if ($conn->query($sql) === TRUE) {
    echo "Table canteen_menu created successfully<br>";
} else {
    echo "Error creating table canteen_menu: " . $conn->error . "<br>";
}

// Create canteen_orders table
$sql = "CREATE TABLE IF NOT EXISTS `canteen_orders` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `user_id` INT(11) NOT NULL,
    `staff_id` INT(11) DEFAULT NULL,
    `menu_id` INT(11) NOT NULL,
    `order_time` DATETIME NOT NULL,
    `quantity` INT(11) NOT NULL DEFAULT 1,
    `total_price` DECIMAL(10,2) NOT NULL,
    `status` ENUM('pending', 'processing', 'completed', 'cancelled') NOT NULL DEFAULT 'pending',
    `notes` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`menu_id`) REFERENCES `canteen_menu` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

if ($conn->query($sql) === TRUE) {
    echo "Table canteen_orders created successfully<br>";
} else {
    echo "Error creating table canteen_orders: " . $conn->error . "<br>";
}

// Create canteen_inventory table
$sql = "CREATE TABLE IF NOT EXISTS `canteen_inventory` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `item_name` VARCHAR(255) NOT NULL,
    `quantity` INT(11) NOT NULL,
    `unit` VARCHAR(50) NOT NULL,
    `unit_price` DECIMAL(10,2) NOT NULL,
    `supplier` VARCHAR(255) DEFAULT NULL,
    `last_updated` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `min_quantity` INT(11) DEFAULT 10,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

if ($conn->query($sql) === TRUE) {
    echo "Table canteen_inventory created successfully<br>";
} else {
    echo "Error creating table canteen_inventory: " . $conn->error . "<br>";
}

// Create canteen_registrations table
$sql = "CREATE TABLE IF NOT EXISTS `canteen_registrations` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `student_id` INT(11) NOT NULL,
    `term` VARCHAR(50) NOT NULL,
    `start_date` DATE NOT NULL,
    `end_date` DATE NOT NULL,
    `meal_plan` VARCHAR(50) NOT NULL DEFAULT 'standard',
    `dietary_restrictions` TEXT,
    `approved_by` INT(11) DEFAULT NULL,
    `status` ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'pending',
    `registration_date` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `unique_registration` (`student_id`, `term`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

if ($conn->query($sql) === TRUE) {
    echo "Table canteen_registrations created successfully<br>";
} else {
    echo "Error creating table canteen_registrations: " . $conn->error . "<br>";
}

// Create canteen_meal_plans table
$sql = "CREATE TABLE IF NOT EXISTS `canteen_meal_plans` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(100) NOT NULL,
    `description` TEXT,
    `price` DECIMAL(10,2) NOT NULL,
    `meals_included` TEXT NOT NULL,
    `active` TINYINT(1) DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

if ($conn->query($sql) === TRUE) {
    echo "Table canteen_meal_plans created successfully<br>";
} else {
    echo "Error creating table canteen_meal_plans: " . $conn->error . "<br>";
}

// Create canteen_staff_accounts table
$sql = "CREATE TABLE IF NOT EXISTS `canteen_staff_accounts` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `staff_id` INT(11) NOT NULL,
    `balance` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `last_transaction` DATETIME DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `unique_staff` (`staff_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

if ($conn->query($sql) === TRUE) {
    echo "Table canteen_staff_accounts created successfully<br>";
} else {
    echo "Error creating table canteen_staff_accounts: " . $conn->error . "<br>";
}

echo "<h2>Database setup complete!</h2>";
echo "<p><a href='index.php'>Go to homepage</a></p>";

// Close connection
$conn->close();
?> 