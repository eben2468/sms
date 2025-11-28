<?php
// Set page as setup
$_GET['setup'] = true;

require_once 'config/config.php';

// Check if already installed
try {
    $conn = new PDO("mysql:host=" . DB_HOST, DB_USER, DB_PASS);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Check if database exists
    $stmt = $conn->query("SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = '" . DB_NAME . "'");
    $dbExists = $stmt->fetch();
    
    if ($dbExists) {
        // Check if users table exists
        try {
            $conn = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            $stmt = $conn->query("SHOW TABLES LIKE 'users'");
            $tableExists = $stmt->fetch();
            
            if ($tableExists) {
                echo "Database is already set up. <a href='index.php'>Go to login page</a>";
                exit;
            }
        } catch (PDOException $e) {
            // Continue with setup
        }
    }
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Process setup form
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $conn = new PDO("mysql:host=" . DB_HOST, DB_USER, DB_PASS);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Create database if not exists
        $conn->exec("CREATE DATABASE IF NOT EXISTS " . DB_NAME);
        $conn->exec("USE " . DB_NAME);
        
        // Create tables
        $tables = [
            // Users and authentication
            "CREATE TABLE IF NOT EXISTS roles (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(50) NOT NULL UNIQUE,
                description TEXT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            )",
            
            "CREATE TABLE IF NOT EXISTS users (
                id INT AUTO_INCREMENT PRIMARY KEY,
                username VARCHAR(50) NOT NULL UNIQUE,
                email VARCHAR(100) NOT NULL UNIQUE,
                password VARCHAR(255) NOT NULL,
                name VARCHAR(100) NOT NULL,
                role ENUM('super_admin', 'admin', 'principal', 'teacher', 'student', 'parent', 'accountant', 'librarian', 'transport_officer', 'hostel_warden') NOT NULL,
                status ENUM('active', 'inactive', 'pending') DEFAULT 'active',
                last_login DATETIME,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            )",
            
            "CREATE TABLE IF NOT EXISTS user_permissions (
                id INT AUTO_INCREMENT PRIMARY KEY,
                user_id INT NOT NULL,
                permission VARCHAR(100) NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
            )",
            
            "CREATE TABLE IF NOT EXISTS user_modules (
                id INT AUTO_INCREMENT PRIMARY KEY,
                user_id INT NOT NULL,
                module VARCHAR(100) NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
            )",
            
            "CREATE TABLE IF NOT EXISTS remember_tokens (
                id INT AUTO_INCREMENT PRIMARY KEY,
                user_id INT NOT NULL,
                token VARCHAR(255) NOT NULL,
                expires_at DATETIME NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
            )",
            
            "CREATE TABLE IF NOT EXISTS password_resets (
                id INT AUTO_INCREMENT PRIMARY KEY,
                user_id INT NOT NULL,
                token VARCHAR(255) NOT NULL,
                expires_at DATETIME NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
            )",
            
            "CREATE TABLE IF NOT EXISTS activity_logs (
                id INT AUTO_INCREMENT PRIMARY KEY,
                user_id INT,
                action VARCHAR(255) NOT NULL,
                details TEXT,
                ip_address VARCHAR(45),
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
            )",
            
            // Academic
            "CREATE TABLE IF NOT EXISTS academic_years (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(50) NOT NULL,
                start_date DATE NOT NULL,
                end_date DATE NOT NULL,
                is_current BOOLEAN DEFAULT FALSE,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            )",
            
            "CREATE TABLE IF NOT EXISTS classes (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(50) NOT NULL,
                section VARCHAR(20) NOT NULL,
                teacher_id INT,
                academic_year_id INT NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                FOREIGN KEY (teacher_id) REFERENCES users(id) ON DELETE SET NULL,
                FOREIGN KEY (academic_year_id) REFERENCES academic_years(id)
            )",
            
            "CREATE TABLE IF NOT EXISTS subjects (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(100) NOT NULL,
                code VARCHAR(20) NOT NULL,
                description TEXT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            )",
            
            "CREATE TABLE IF NOT EXISTS class_subjects (
                id INT AUTO_INCREMENT PRIMARY KEY,
                class_id INT NOT NULL,
                subject_id INT NOT NULL,
                teacher_id INT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE,
                FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE,
                FOREIGN KEY (teacher_id) REFERENCES users(id) ON DELETE SET NULL
            )",
            
            "CREATE TABLE IF NOT EXISTS timetable (
                id INT AUTO_INCREMENT PRIMARY KEY,
                class_id INT NOT NULL,
                subject_id INT NOT NULL,
                teacher_id INT,
                day_of_week ENUM('Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday') NOT NULL,
                start_time TIME NOT NULL,
                end_time TIME NOT NULL,
                room VARCHAR(50),
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE,
                FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE,
                FOREIGN KEY (teacher_id) REFERENCES users(id) ON DELETE SET NULL
            )",
            
            // Students
            "CREATE TABLE IF NOT EXISTS students (
                id INT AUTO_INCREMENT PRIMARY KEY,
                user_id INT NOT NULL,
                admission_number VARCHAR(50) NOT NULL UNIQUE,
                roll_number VARCHAR(50),
                class_id INT,
                date_of_birth DATE,
                gender ENUM('Male', 'Female', 'Other'),
                blood_group VARCHAR(10),
                address TEXT,
                phone VARCHAR(20),
                admission_date DATE,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
                FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE SET NULL
            )",
            
            "CREATE TABLE IF NOT EXISTS parents (
                id INT AUTO_INCREMENT PRIMARY KEY,
                user_id INT NOT NULL,
                occupation VARCHAR(100),
                address TEXT,
                phone VARCHAR(20),
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
            )",
            
            "CREATE TABLE IF NOT EXISTS student_parents (
                id INT AUTO_INCREMENT PRIMARY KEY,
                student_id INT NOT NULL,
                parent_id INT NOT NULL,
                relationship ENUM('Father', 'Mother', 'Guardian') NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
                FOREIGN KEY (parent_id) REFERENCES parents(id) ON DELETE CASCADE
            )",
            
            // Attendance
            "CREATE TABLE IF NOT EXISTS attendance (
                id INT AUTO_INCREMENT PRIMARY KEY,
                student_id INT NOT NULL,
                class_id INT NOT NULL,
                date DATE NOT NULL,
                status ENUM('Present', 'Absent', 'Late', 'Half Day', 'Excused') NOT NULL,
                remarks TEXT,
                marked_by INT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
                FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE,
                FOREIGN KEY (marked_by) REFERENCES users(id) ON DELETE SET NULL
            )",
            
            // Exams and Grades
            "CREATE TABLE IF NOT EXISTS exam_types (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(100) NOT NULL,
                description TEXT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            )",
            
            "CREATE TABLE IF NOT EXISTS exams (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(100) NOT NULL,
                exam_type_id INT NOT NULL,
                start_date DATE NOT NULL,
                end_date DATE NOT NULL,
                academic_year_id INT NOT NULL,
                description TEXT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                FOREIGN KEY (exam_type_id) REFERENCES exam_types(id) ON DELETE CASCADE,
                FOREIGN KEY (academic_year_id) REFERENCES academic_years(id) ON DELETE CASCADE
            )",
            
            "CREATE TABLE IF NOT EXISTS exam_schedules (
                id INT AUTO_INCREMENT PRIMARY KEY,
                exam_id INT NOT NULL,
                class_id INT NOT NULL,
                subject_id INT NOT NULL,
                exam_date DATE NOT NULL,
                start_time TIME NOT NULL,
                end_time TIME NOT NULL,
                room VARCHAR(50),
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                FOREIGN KEY (exam_id) REFERENCES exams(id) ON DELETE CASCADE,
                FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE,
                FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE
            )",
            
            "CREATE TABLE IF NOT EXISTS grades (
                id INT AUTO_INCREMENT PRIMARY KEY,
                student_id INT NOT NULL,
                exam_id INT NOT NULL,
                subject_id INT NOT NULL,
                marks DECIMAL(5,2) NOT NULL,
                grade VARCHAR(10),
                remarks TEXT,
                created_by INT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
                FOREIGN KEY (exam_id) REFERENCES exams(id) ON DELETE CASCADE,
                FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE,
                FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
            )",
            
            // Finance
            "CREATE TABLE IF NOT EXISTS fee_types (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(100) NOT NULL,
                description TEXT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            )",
            
            "CREATE TABLE IF NOT EXISTS fee_structures (
                id INT AUTO_INCREMENT PRIMARY KEY,
                class_id INT NOT NULL,
                fee_type_id INT NOT NULL,
                amount DECIMAL(10,2) NOT NULL,
                term ENUM('Term 1', 'Term 2', 'Term 3', 'Annual') NOT NULL,
                academic_year_id INT NOT NULL,
                due_date DATE,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE,
                FOREIGN KEY (fee_type_id) REFERENCES fee_types(id) ON DELETE CASCADE,
                FOREIGN KEY (academic_year_id) REFERENCES academic_years(id) ON DELETE CASCADE
            )",
            
            "CREATE TABLE IF NOT EXISTS fee_invoices (
                id INT AUTO_INCREMENT PRIMARY KEY,
                student_id INT NOT NULL,
                total_amount DECIMAL(10,2) NOT NULL,
                paid_amount DECIMAL(10,2) DEFAULT 0,
                balance DECIMAL(10,2) AS (total_amount - paid_amount),
                status ENUM('Paid', 'Partial', 'Unpaid') AS (CASE WHEN paid_amount >= total_amount THEN 'Paid' WHEN paid_amount > 0 THEN 'Partial' ELSE 'Unpaid' END),
                due_date DATE NOT NULL,
                academic_year_id INT NOT NULL,
                term ENUM('Term 1', 'Term 2', 'Term 3', 'Annual') NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
                FOREIGN KEY (academic_year_id) REFERENCES academic_years(id) ON DELETE CASCADE
            )",
            
            "CREATE TABLE IF NOT EXISTS fee_payments (
                id INT AUTO_INCREMENT PRIMARY KEY,
                invoice_id INT NOT NULL,
                amount DECIMAL(10,2) NOT NULL,
                payment_date DATE NOT NULL,
                payment_method ENUM('Cash', 'Bank Transfer', 'Credit Card', 'Debit Card', 'Cheque', 'Online Payment') NOT NULL,
                reference_number VARCHAR(100),
                notes TEXT,
                received_by INT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                FOREIGN KEY (invoice_id) REFERENCES fee_invoices(id) ON DELETE CASCADE,
                FOREIGN KEY (received_by) REFERENCES users(id) ON DELETE SET NULL
            )",
            
            // Library
            "CREATE TABLE IF NOT EXISTS book_categories (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(100) NOT NULL,
                description TEXT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            )",
            
            "CREATE TABLE IF NOT EXISTS books (
                id INT AUTO_INCREMENT PRIMARY KEY,
                title VARCHAR(255) NOT NULL,
                author VARCHAR(255) NOT NULL,
                category_id INT,
                isbn VARCHAR(50),
                publisher VARCHAR(255),
                publication_year INT,
                edition VARCHAR(50),
                total_copies INT NOT NULL DEFAULT 0,
                available_copies INT NOT NULL DEFAULT 0,
                rack_number VARCHAR(50),
                price DECIMAL(10,2),
                description TEXT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                FOREIGN KEY (category_id) REFERENCES book_categories(id) ON DELETE SET NULL
            )",
            
            "CREATE TABLE IF NOT EXISTS book_issues (
                id INT AUTO_INCREMENT PRIMARY KEY,
                book_id INT NOT NULL,
                user_id INT NOT NULL,
                issue_date DATE NOT NULL,
                due_date DATE NOT NULL,
                return_date DATE,
                fine_amount DECIMAL(10,2) DEFAULT 0,
                status ENUM('Issued', 'Returned', 'Overdue', 'Lost') DEFAULT 'Issued',
                issued_by INT,
                returned_to INT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
                FOREIGN KEY (issued_by) REFERENCES users(id) ON DELETE SET NULL,
                FOREIGN KEY (returned_to) REFERENCES users(id) ON DELETE SET NULL
            )",
            
            // Transport
            "CREATE TABLE IF NOT EXISTS vehicles (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(100) NOT NULL,
                registration_number VARCHAR(50) NOT NULL UNIQUE,
                model VARCHAR(100),
                seating_capacity INT,
                driver_name VARCHAR(100),
                driver_license VARCHAR(50),
                driver_contact VARCHAR(20),
                status ENUM('Active', 'Maintenance', 'Inactive') DEFAULT 'Active',
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            )",
            
            "CREATE TABLE IF NOT EXISTS transport_routes (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(100) NOT NULL,
                description TEXT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            )",
            
            "CREATE TABLE IF NOT EXISTS transport_stops (
                id INT AUTO_INCREMENT PRIMARY KEY,
                route_id INT NOT NULL,
                name VARCHAR(100) NOT NULL,
                stop_time TIME,
                fare DECIMAL(10,2),
                sequence INT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                FOREIGN KEY (route_id) REFERENCES transport_routes(id) ON DELETE CASCADE
            )",
            
            "CREATE TABLE IF NOT EXISTS transport_assignments (
                id INT AUTO_INCREMENT PRIMARY KEY,
                student_id INT NOT NULL,
                route_id INT NOT NULL,
                stop_id INT NOT NULL,
                vehicle_id INT,
                effective_from DATE NOT NULL,
                effective_to DATE,
                status ENUM('Active', 'Inactive') DEFAULT 'Active',
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
                FOREIGN KEY (route_id) REFERENCES transport_routes(id) ON DELETE CASCADE,
                FOREIGN KEY (stop_id) REFERENCES transport_stops(id) ON DELETE CASCADE,
                FOREIGN KEY (vehicle_id) REFERENCES vehicles(id) ON DELETE SET NULL
            )",
            
            // Hostel
            "CREATE TABLE IF NOT EXISTS hostels (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(100) NOT NULL,
                type ENUM('Boys', 'Girls', 'Combined') NOT NULL,
                address TEXT,
                capacity INT,
                warden_id INT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                FOREIGN KEY (warden_id) REFERENCES users(id) ON DELETE SET NULL
            )",
            
            "CREATE TABLE IF NOT EXISTS hostel_rooms (
                id INT AUTO_INCREMENT PRIMARY KEY,
                hostel_id INT NOT NULL,
                room_number VARCHAR(20) NOT NULL,
                room_type ENUM('Single', 'Double', 'Triple', 'Quad', 'Dormitory') NOT NULL,
                capacity INT NOT NULL,
                occupied INT DEFAULT 0,
                floor VARCHAR(20),
                status ENUM('Available', 'Full', 'Under Maintenance') DEFAULT 'Available',
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                FOREIGN KEY (hostel_id) REFERENCES hostels(id) ON DELETE CASCADE
            )",
            
            "CREATE TABLE IF NOT EXISTS hostel_allocations (
                id INT AUTO_INCREMENT PRIMARY KEY,
                student_id INT NOT NULL,
                hostel_id INT NOT NULL,
                room_id INT NOT NULL,
                bed_number INT,
                allocated_from DATE NOT NULL,
                allocated_till DATE,
                status ENUM('Active', 'Inactive') DEFAULT 'Active',
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
                FOREIGN KEY (hostel_id) REFERENCES hostels(id) ON DELETE CASCADE,
                FOREIGN KEY (room_id) REFERENCES hostel_rooms(id) ON DELETE CASCADE
            )",
            
            // Communications
            "CREATE TABLE IF NOT EXISTS announcements (
                id INT AUTO_INCREMENT PRIMARY KEY,
                title VARCHAR(255) NOT NULL,
                message TEXT NOT NULL,
                start_date DATE NOT NULL,
                end_date DATE NOT NULL,
                for_students BOOLEAN DEFAULT TRUE,
                for_parents BOOLEAN DEFAULT TRUE,
                for_teachers BOOLEAN DEFAULT TRUE,
                for_admin BOOLEAN DEFAULT TRUE,
                created_by INT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
            )",
            
            "CREATE TABLE IF NOT EXISTS messages (
                id INT AUTO_INCREMENT PRIMARY KEY,
                sender_id INT NOT NULL,
                receiver_id INT NOT NULL,
                subject VARCHAR(255),
                message TEXT NOT NULL,
                read_status BOOLEAN DEFAULT FALSE,
                read_at DATETIME,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE,
                FOREIGN KEY (receiver_id) REFERENCES users(id) ON DELETE CASCADE
            )",
            
            // Calendar and Events
            "CREATE TABLE IF NOT EXISTS events (
                id INT AUTO_INCREMENT PRIMARY KEY,
                title VARCHAR(255) NOT NULL,
                description TEXT,
                start_date DATE NOT NULL,
                end_date DATE NOT NULL,
                start_time TIME,
                end_time TIME,
                location VARCHAR(255),
                for_students BOOLEAN DEFAULT TRUE,
                for_parents BOOLEAN DEFAULT TRUE,
                for_teachers BOOLEAN DEFAULT TRUE,
                for_admin BOOLEAN DEFAULT TRUE,
                created_by INT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
            )",
            
            // Settings
            "CREATE TABLE IF NOT EXISTS settings (
                id INT AUTO_INCREMENT PRIMARY KEY,
                setting_key VARCHAR(100) NOT NULL UNIQUE,
                setting_value TEXT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            )"
        ];
        
        foreach ($tables as $sql) {
            $conn->exec($sql);
        }
        
        // Insert default data
        
        // Default academic year
        $conn->exec("INSERT INTO academic_years (name, start_date, end_date, is_current) VALUES 
            ('2023-2024', '2023-09-01', '2024-06-30', 1)");
        
        // Default admin user
        $adminPassword = password_hash('admin123', PASSWORD_DEFAULT);
        $conn->exec("INSERT INTO users (username, email, password, name, role) VALUES 
            ('admin', 'admin@school.com', '$adminPassword', 'System Administrator', 'super_admin')");
        
        // Default roles
        $conn->exec("INSERT INTO roles (name, description) VALUES 
            ('Super Admin', 'Has full access to all features'),
            ('Admin', 'Has access to administrative features'),
            ('Principal', 'School principal with oversight capabilities'),
            ('Teacher', 'Teaching staff with academic access'),
            ('Student', 'Student with limited access'),
            ('Parent', 'Parent with access to their child\\'s information'),
            ('Accountant', 'Manages financial aspects'),
            ('Librarian', 'Manages library resources'),
            ('Transport Officer', 'Manages transportation'),
            ('Hostel Warden', 'Manages hostel facilities')");
        
        // Default exam types
        $conn->exec("INSERT INTO exam_types (name, description) VALUES 
            ('Midterm Exam', 'Conducted in the middle of the term'),
            ('Final Exam', 'Conducted at the end of the term'),
            ('Quiz', 'Short assessment'),
            ('Assignment', 'Take-home or in-class assignment')");
        
        // Default fee types
        $conn->exec("INSERT INTO fee_types (name, description) VALUES 
            ('Tuition Fee', 'Regular tuition fee'),
            ('Admission Fee', 'One-time admission fee'),
            ('Examination Fee', 'Fee for examinations'),
            ('Library Fee', 'Fee for library services'),
            ('Transport Fee', 'Fee for transportation services'),
            ('Hostel Fee', 'Fee for hostel accommodation')");
        
        // Default book categories
        $conn->exec("INSERT INTO book_categories (name, description) VALUES 
            ('Textbook', 'Academic textbooks'),
            ('Reference', 'Reference books and encyclopedias'),
            ('Fiction', 'Fiction books'),
            ('Non-Fiction', 'Non-fiction books'),
            ('Magazine', 'Periodicals and magazines')");
        
        // Default settings
        $conn->exec("INSERT INTO settings (setting_key, setting_value) VALUES 
            ('school_name', 'School Management System'),
            ('school_address', '123 Education Street, City, Country'),
            ('school_phone', '+1234567890'),
            ('school_email', 'info@school.com'),
            ('school_website', 'www.school.com'),
            ('system_timezone', 'UTC'),
            ('academic_year', '1'),
            ('grading_system', 'percentage'),
            ('attendance_method', 'daily'),
            ('currency', 'USD'),
            ('date_format', 'Y-m-d'),
            ('time_format', 'H:i'),
            ('logo', 'logo.png'),
            ('favicon', 'favicon.ico'),
            ('theme_color', '#3B82F6')");
        
        $message = "Database setup completed successfully! <a href='index.php'>Go to login page</a>";
    } catch (PDOException $e) {
        $message = "Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Management System - Setup</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="bg-white p-8 rounded-lg shadow-md w-full max-w-md">
        <div class="text-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">School Management System</h1>
            <p class="text-gray-600">Database Setup</p>
        </div>
        
        <?php if ($message): ?>
        <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-6">
            <p class="text-blue-700"><?php echo $message; ?></p>
        </div>
        <?php endif; ?>
        
        <form method="post" action="setup.php">
            <div class="space-y-4">
                <div>
                    <p class="text-gray-700 mb-2">This script will set up the database for your School Management System. It will:</p>
                    <ul class="list-disc pl-5 text-gray-600">
                        <li>Create necessary tables</li>
                        <li>Add default data</li>
                        <li>Create a super admin user</li>
                    </ul>
                </div>
                
                <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4">
                    <p class="text-yellow-700">Default login details:</p>
                    <p class="text-yellow-700"><strong>Username:</strong> admin</p>
                    <p class="text-yellow-700"><strong>Password:</strong> admin123</p>
                    <p class="text-yellow-700 text-sm mt-2">Please change these credentials after your first login.</p>
                </div>
                
                <div>
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-md transition duration-200">
                        Set Up Database
                    </button>
                </div>
            </div>
        </form>
    </div>
</body>
</html> 