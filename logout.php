<?php
session_start();
require_once 'config/config.php';
require_once 'includes/functions.php';

// Log the logout activity if user is logged in
if (isset($_SESSION['user_id'])) {
    try {
        $conn = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        logActivity('User logout', 'User logged out successfully');
    } catch (PDOException $e) {
        // Silently fail if database connection fails
    }
}

// Remove remember me cookie if it exists
if (isset($_COOKIE['remember_token'])) {
    try {
        $conn = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        $stmt = $conn->prepare("DELETE FROM remember_tokens WHERE token = ?");
        $stmt->execute([$_COOKIE['remember_token']]);
    } catch (PDOException $e) {
        // Silently fail if database connection fails
    }
    
    setcookie('remember_token', '', time() - 3600, '/', '', false, true);
}

// Destroy the session
session_unset();
session_destroy();

// Redirect to login page
header('Location: index.php?page=login');
exit;
?> 