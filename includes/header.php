<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - School Management System' : 'School Management System'; ?></title>
    
    <!-- Tailwind CSS -->
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <!-- Alpine.js -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- Custom CSS -->
    <link href="<?php echo SITE_URL; ?>/assets/css/style.css" rel="stylesheet">
    <link href="<?php echo SITE_URL; ?>/assets/css/logo.css" rel="stylesheet">
    <link href="<?php echo SITE_URL; ?>/assets/css/avatar.css" rel="stylesheet">
    
    <!-- Custom JS -->
    <script defer src="<?php echo SITE_URL; ?>/assets/js/main.js"></script>
    
    <script>
        // Configure Tailwind colors
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#4f46e5',
                        secondary: '#64748b',
                        success: '#10b981',
                        danger: '#ef4444',
                        warning: '#f59e0b',
                        info: '#3b82f6'
                    }
                }
            }
        }
    </script>
    <style>
        .sidebar-gradient {
            background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 100%);
        }
        .sidebar-link {
            color: rgba(255, 255, 255, 0.8);
            transition: all 0.3s ease;
            border-radius: 0.5rem;
            margin-bottom: 0.25rem;
        }
        .sidebar-link:hover, .sidebar-link.active {
            color: white;
            background-color: rgba(255, 255, 255, 0.15);
            transform: translateX(4px);
        }
        .sidebar-icon {
            color: rgba(255, 255, 255, 0.7);
        }
        .sidebar-link:hover .sidebar-icon, .sidebar-link.active .sidebar-icon {
            color: white;
        }
        .top-nav {
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }
        .dropdown-menu {
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            border-radius: 0.5rem;
            border: 1px solid rgba(229, 231, 235, 0.5);
        }
        .dropdown-item {
            transition: all 0.2s ease;
            border-radius: 0.375rem;
        }
        .dropdown-item:hover {
            background-color: #f3f4f6;
        }
    </style>
</head>
<body class="bg-gray-50">
    <?php if (isLoggedIn()): ?>
        <div class="flex h-screen bg-gray-50">
            <!-- Sidebar -->
            <div class="hidden md:flex md:flex-shrink-0">
                <div class="flex flex-col w-64 sidebar-gradient border-r border-indigo-800 shadow-lg">
                    <!-- Logo -->
                    <div class="p-5 border-b border-indigo-800/30">
                        <?php 
                        $inSidebar = true;
                        include_once 'includes/logo.php'; 
                        ?>
                    </div>
                    
                    <!-- Navigation -->
                    <div class="flex-1 overflow-y-auto py-4">
                        <?php include_once 'includes/sidebar.php'; ?>
                    </div>
                    
                    <!-- User Info -->
                    <div class="p-4 border-t border-indigo-800/30">
                        <div class="flex items-center">
                            <?php 
                            // Include avatar component
                            include_once 'includes/avatar.php';
                            
                            // Display user avatar
                            if (isset($_SESSION['user_name']) && isset($_SESSION['user_role'])) {
                                displayAvatar($_SESSION['user_name'], $_SESSION['user_role'], null, 'sm');
                            } else {
                                displayAvatar('User', 'admin', null, 'sm');
                            }
                            ?>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-white">
                                    <?php echo isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'User'; ?>
                                </p>
                                <p class="text-xs text-indigo-200">
                                    <?php echo isset($_SESSION['user_role']) ? ucfirst($_SESSION['user_role']) : 'Guest'; ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Content area -->
            <div class="flex flex-col flex-1 overflow-hidden">
                <!-- Top navigation -->
                <div class="bg-white shadow-sm z-10 top-nav">
                    <div class="px-4 sm:px-6 lg:px-8">
                        <div class="flex justify-between h-16">
                            <div class="flex">
                                <!-- Mobile menu button -->
                                <div class="flex items-center md:hidden">
                                    <button type="button" class="mobile-menu-button text-gray-500 hover:text-gray-900 focus:outline-none p-2 rounded-md">
                                        <i class="fas fa-bars"></i>
                                    </button>
                                </div>
                                
                                <!-- Page title -->
                                <div class="flex items-center ml-4 md:ml-0">
                                    <h1 class="text-lg font-semibold text-gray-800"><?php echo $pageTitle ?? 'Dashboard'; ?></h1>
                                </div>
                            </div>
                            
                            <div class="flex items-center space-x-4">
                                <!-- Search -->
                                <div class="hidden md:block">
                                    <div class="relative">
                                        <input type="text" placeholder="Search..." class="w-64 pl-10 pr-4 py-2 rounded-full text-sm border border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <i class="fas fa-search text-gray-400"></i>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Notifications -->
                                <div class="relative" x-data="{ open: false }">
                                    <button @click="open = !open" class="p-1 text-gray-500 hover:text-gray-900 focus:outline-none relative">
                                        <i class="fas fa-bell text-xl"></i>
                                        <span class="absolute top-0 right-0 h-2 w-2 rounded-full bg-red-500"></span>
                                    </button>
                                    
                                    <!-- Notifications dropdown -->
                                    <div x-show="open" @click.away="open = false" class="dropdown-menu origin-top-right absolute right-0 mt-2 w-80 rounded-md bg-white">
                                        <div class="py-2 px-4 border-b border-gray-100">
                                            <h3 class="text-sm font-semibold text-gray-800">Notifications</h3>
                                        </div>
                                        <div class="max-h-60 overflow-y-auto">
                                            <a href="#" class="block px-4 py-3 hover:bg-gray-50 border-b border-gray-100">
                                                <div class="flex">
                                                    <div class="flex-shrink-0">
                                                        <div class="h-10 w-10 rounded-full bg-indigo-500 flex items-center justify-center text-white">
                                                            <i class="fas fa-user-plus"></i>
                                                        </div>
                                                    </div>
                                                    <div class="ml-3">
                                                        <p class="text-sm font-medium text-gray-800">New student registration</p>
                                                        <p class="text-xs text-gray-500">2 minutes ago</p>
                                                    </div>
                                                </div>
                                            </a>
                                            <a href="#" class="block px-4 py-3 hover:bg-gray-50">
                                                <div class="flex">
                                                    <div class="flex-shrink-0">
                                                        <div class="h-10 w-10 rounded-full bg-green-500 flex items-center justify-center text-white">
                                                            <i class="fas fa-money-bill-wave"></i>
                                                        </div>
                                                    </div>
                                                    <div class="ml-3">
                                                        <p class="text-sm font-medium text-gray-800">Fee payment received</p>
                                                        <p class="text-xs text-gray-500">1 hour ago</p>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="py-2 px-4 border-t border-gray-100 text-center">
                                            <a href="#" class="text-sm text-indigo-600 hover:text-indigo-800 font-medium">View all notifications</a>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- User dropdown -->
                                <div class="relative" x-data="{ open: false }">
                                    <div>
                                        <button type="button" @click="open = !open" class="flex items-center max-w-xs rounded-full focus:outline-none">
                                            <?php 
                                            // Display user avatar
                                            if (isset($_SESSION['user_name']) && isset($_SESSION['user_role'])) {
                                                displayAvatar($_SESSION['user_name'], $_SESSION['user_role'], null, 'sm');
                                            } else {
                                                displayAvatar('User', 'admin', null, 'sm');
                                            }
                                            ?>
                                        </button>
                                    </div>
                                    
                                    <!-- User dropdown menu -->
                                    <div x-show="open" @click.away="open = false" class="dropdown-menu origin-top-right absolute right-0 mt-2 w-48 rounded-md shadow-lg bg-white">
                                        <div class="py-1">
                                            <a href="<?php echo SITE_URL; ?>/index.php?page=profile" class="dropdown-item block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                                <i class="fas fa-user mr-2"></i> Profile
                                            </a>
                                            <a href="<?php echo SITE_URL; ?>/index.php?page=settings" class="dropdown-item block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                                <i class="fas fa-cog mr-2"></i> Settings
                                            </a>
                                            <div class="border-t border-gray-100"></div>
                                            <a href="<?php echo SITE_URL; ?>/logout.php" class="dropdown-item block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                                <i class="fas fa-sign-out-alt mr-2"></i> Logout
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Mobile sidebar (hidden by default) -->
                <div class="mobile-sidebar fixed inset-0 z-40 hidden">
                    <div class="fixed inset-0 bg-gray-600 bg-opacity-75"></div>
                    <div class="relative flex-1 flex flex-col max-w-xs w-full sidebar-gradient">
                        <div class="absolute top-0 right-0 -mr-12 pt-2">
                            <button type="button" class="close-mobile-menu ml-1 flex items-center justify-center h-10 w-10 rounded-full focus:outline-none focus:ring-2 focus:ring-inset focus:ring-white">
                                <i class="fas fa-times text-white"></i>
                            </button>
                        </div>
                        <div class="flex-1 h-0 pt-5 pb-4 overflow-y-auto">
                            <div class="px-4">
                                <?php 
                                $inSidebar = true;
                                include_once 'includes/logo.php'; 
                                ?>
                            </div>
                            <div class="mt-5">
                                <?php include_once 'includes/sidebar.php'; ?>
                            </div>
                        </div>
                        
                        <!-- User Info for Mobile -->
                        <div class="p-4 border-t border-indigo-800/30">
                            <div class="flex items-center">
                                <?php 
                                // Display user avatar
                                if (isset($_SESSION['user_name']) && isset($_SESSION['user_role'])) {
                                    displayAvatar($_SESSION['user_name'], $_SESSION['user_role'], null, 'sm');
                                } else {
                                    displayAvatar('User', 'admin', null, 'sm');
                                }
                                ?>
                                <div class="ml-3">
                                    <p class="text-sm font-medium text-white">
                                        <?php echo isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'User'; ?>
                                    </p>
                                    <p class="text-xs text-indigo-200">
                                        <?php echo isset($_SESSION['user_role']) ? ucfirst($_SESSION['user_role']) : 'Guest'; ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="flex-shrink-0 w-14"></div>
                </div>
                
                <!-- Main content -->
                <main class="flex-1 overflow-y-auto bg-gray-50 p-4">
                    <?php echo displayFlashMessage(); ?>
                    
                    <div class="py-2">
                    <?php endif; ?>
                    
                    <?php if (!isLoggedIn()): ?>
                    <div class="min-h-screen bg-gray-50">
                    <?php endif; ?>
</body>
</html> 