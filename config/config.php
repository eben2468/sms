<?php
// Start output buffering
ob_start();

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'school_management_system');

// Application configuration
define('SITE_NAME', 'School Management System');
define('SITE_URL', 'http://localhost/sms');
define('ADMIN_EMAIL', 'admin@school.com');

// Session timeout in seconds (30 minutes)
define('SESSION_TIMEOUT', 1800);

// File upload settings
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_FILE_TYPES', 'jpg,jpeg,png,pdf,doc,docx,xls,xlsx,ppt,pptx');

// Default timezone
date_default_timezone_set('UTC');

// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Connect to database
try {
    $conn = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // If we're in setup mode, don't show error
    if (!isset($_GET['setup'])) {
        die("Connection failed: " . $e->getMessage());
    }
}
?> 