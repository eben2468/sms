<?php
/**
 * Common utility functions for the School Management System
 */

/**
 * Sanitize user input
 * @param string $data
 * @return string
 */
function sanitize($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

/**
 * Generate a secure random token
 * @param int $length
 * @return string
 */
function generateToken($length = 32) {
    return bin2hex(random_bytes($length));
}

/**
 * Check if user is logged in
 * @return bool
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/**
 * Get current user role
 * @return string|null
 */
function getUserRole() {
    return isset($_SESSION['user_role']) ? $_SESSION['user_role'] : null;
}

/**
 * Check if user has permission for a specific action
 * @param string $permission
 * @return bool
 */
function hasPermission($permission) {
    // Super admin has all permissions
    if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'super_admin') {
        return true;
    }
    
    // Admin has all permissions except super admin specific ones
    if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin') {
        $restricted_permissions = ['manage_super_admin'];
        if (!in_array($permission, $restricted_permissions)) {
            return true;
        }
    }
    
    // Check specific permissions for other roles
    if (isset($_SESSION['user_permissions'])) {
        return in_array($permission, $_SESSION['user_permissions']);
    }
    
    return false;
}

/**
 * Redirect to a page
 * @param string $page
 * @return void
 */
function redirect($page) {
    header("Location: " . SITE_URL . "/$page");
    exit;
}

/**
 * Display flash message
 * @return string|null
 */
function displayFlashMessage() {
    if (isset($_SESSION['flash_message'])) {
        $message = $_SESSION['flash_message'];
        $type = $_SESSION['flash_type'] ?? 'info';
        
        unset($_SESSION['flash_message']);
        unset($_SESSION['flash_type']);
        
        return '<div class="alert alert-' . $type . '">' . $message . '</div>';
    }
    
    return null;
}

/**
 * Set flash message
 * @param string $message
 * @param string $type
 * @return void
 */
function setFlashMessage($message, $type = 'info') {
    $_SESSION['flash_message'] = $message;
    $_SESSION['flash_type'] = $type;
}

/**
 * Format date to readable format
 * @param string $date
 * @param string $format
 * @return string
 */
function formatDate($date, $format = 'd M, Y') {
    return date($format, strtotime($date));
}

/**
 * Check if user has access to a specific module
 * @param string $module
 * @return bool
 */
function hasModuleAccess($module) {
    if (!isset($_SESSION['user_modules'])) {
        return false;
    }
    
    return in_array($module, $_SESSION['user_modules']);
}

/**
 * Log user activity
 * @param string $action
 * @param string $details
 * @return void
 */
function logActivity($action, $details = '') {
    global $conn;
    
    if (!isset($_SESSION['user_id'])) {
        return;
    }
    
    $userId = $_SESSION['user_id'];
    $ip = $_SERVER['REMOTE_ADDR'];
    
    $stmt = $conn->prepare("INSERT INTO activity_logs (user_id, action, details, ip_address, created_at) VALUES (?, ?, ?, ?, NOW())");
    $stmt->execute([$userId, $action, $details, $ip]);
}
?> 