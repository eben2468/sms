<?php
// Database configuration
if (!defined('DB_HOST')) define('DB_HOST', 'localhost');
if (!defined('DB_USER')) define('DB_USER', 'root');
if (!defined('DB_PASS')) define('DB_PASS', '');
if (!defined('DB_NAME')) define('DB_NAME', 'school_management_system');

// Site configuration
if (!defined('SITE_URL')) define('SITE_URL', 'http://localhost/sms');
if (!defined('SITE_NAME')) define('SITE_NAME', 'School Management System');

// Create database connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to utf8mb4
$conn->set_charset("utf8mb4");

// Function to escape user input
function escape($string) {
    global $conn;
    return $conn->real_escape_string($string);
}

// Function to get last insert ID
function getLastInsertId() {
    global $conn;
    return $conn->insert_id;
}

// Function to close database connection
function closeConnection() {
    global $conn;
    $conn->close();
}

// Register shutdown function to close connection
register_shutdown_function('closeConnection');
?> 