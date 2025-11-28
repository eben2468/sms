<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

// Routing logic
$page = isset($_GET['page']) ? $_GET['page'] : 'login';
$allowed_pages = ['login', 'dashboard', 'forgot-password'];

if (!isset($_SESSION['user_id']) && !in_array($page, ['login', 'forgot-password'])) {
    header('Location: index.php?page=login');
    exit;
}

// Include header
include_once __DIR__ . '/includes/header.php';

// Load the requested page
if (file_exists(__DIR__ . '/pages/' . $page . '.php')) {
    include_once __DIR__ . '/pages/' . $page . '.php';
} else {
    include_once __DIR__ . '/pages/404.php';
}

// Include footer
include_once __DIR__ . '/includes/footer.php';
?> 