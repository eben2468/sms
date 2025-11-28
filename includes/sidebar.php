<?php
$role = getUserRole();
$currentPage = $page ?? '';
?>

<ul class="space-y-2 px-4 py-2">
    <!-- Dashboard - Common for all users -->
    <li>
        <a href="<?php echo SITE_URL; ?>/index.php?page=dashboard" class="sidebar-link flex items-center space-x-3 py-2 px-3 rounded-md <?php echo $currentPage === 'dashboard' ? 'active' : ''; ?>">
            <i class="sidebar-icon fas fa-tachometer-alt w-5 text-center"></i>
            <span>Dashboard</span>
        </a>
    </li>
    
    <?php if($role === 'admin' || $role === 'super_admin'): ?>
    <!-- User Management - Admin only -->
    <li>
        <a href="<?php echo SITE_URL; ?>/index.php?page=users" class="sidebar-link flex items-center space-x-3 py-2 px-3 rounded-md <?php echo $currentPage === 'users' ? 'active' : ''; ?>">
            <i class="sidebar-icon fas fa-users w-5 text-center"></i>
            <span>User Management</span>
        </a>
    </li>
    <?php endif; ?>
    
    <?php if($role === 'admin' || $role === 'super_admin' || $role === 'principal'): ?>
    <!-- Staff Management -->
    <li x-data="{ open: <?php echo strpos($currentPage, 'staff') !== false ? 'true' : 'false'; ?> }">
        <button @click="open = !open" class="sidebar-link flex items-center justify-between w-full py-2 px-3 rounded-md">
            <div class="flex items-center space-x-3">
                <i class="sidebar-icon fas fa-user-tie w-5 text-center"></i>
                <span>Staff</span>
            </div>
            <i class="fas" :class="open ? 'fa-chevron-down' : 'fa-chevron-right'"></i>
        </button>
        <ul x-show="open" class="pl-8 mt-2 space-y-1">
            <li>
                <a href="<?php echo SITE_URL; ?>/index.php?page=staff/list" class="sidebar-link flex items-center space-x-3 py-2 px-3 rounded-md <?php echo $currentPage === 'staff/list' ? 'active' : ''; ?>">
                    <i class="sidebar-icon fas fa-list w-5 text-center"></i>
                    <span>Staff List</span>
                </a>
            </li>
            <?php if($role === 'admin' || $role === 'super_admin'): ?>
            <li>
                <a href="<?php echo SITE_URL; ?>/index.php?page=staff/add" class="sidebar-link flex items-center space-x-3 py-2 px-3 rounded-md <?php echo $currentPage === 'staff/add' ? 'active' : ''; ?>">
                    <i class="sidebar-icon fas fa-user-plus w-5 text-center"></i>
                    <span>Add Staff</span>
                </a>
            </li>
            <?php endif; ?>
            <li>
                <a href="<?php echo SITE_URL; ?>/index.php?page=staff/attendance" class="sidebar-link flex items-center space-x-3 py-2 px-3 rounded-md <?php echo $currentPage === 'staff/attendance' ? 'active' : ''; ?>">
                    <i class="sidebar-icon fas fa-calendar-check w-5 text-center"></i>
                    <span>Staff Attendance</span>
                </a>
            </li>
            <li>
                <a href="<?php echo SITE_URL; ?>/index.php?page=staff/canteen_orders" class="sidebar-link flex items-center space-x-3 py-2 px-3 rounded-md <?php echo $currentPage === 'staff/canteen_orders' ? 'active' : ''; ?>">
                    <i class="sidebar-icon fas fa-utensils w-5 text-center"></i>
                    <span>Canteen Orders</span>
                </a>
            </li>
        </ul>
    </li>
    <?php endif; ?>
    
    <?php if($role === 'admin' || $role === 'super_admin' || $role === 'principal'): ?>
    <!-- Academic Management -->
    <li x-data="{ open: <?php echo strpos($currentPage, 'academic') !== false || strpos($currentPage, 'classes') !== false || strpos($currentPage, 'subjects') !== false || strpos($currentPage, 'timetable') !== false || strpos($currentPage, 'exams') !== false ? 'true' : 'false'; ?> }">
        <button @click="open = !open" class="sidebar-link flex items-center justify-between w-full py-2 px-3 rounded-md">
            <div class="flex items-center space-x-3">
                <i class="sidebar-icon fas fa-graduation-cap w-5 text-center"></i>
                <span>Academic</span>
            </div>
            <i class="fas" :class="open ? 'fa-chevron-down' : 'fa-chevron-right'"></i>
        </button>
        <ul x-show="open" class="pl-8 mt-2 space-y-1">
            <li>
                <a href="<?php echo SITE_URL; ?>/index.php?page=academic/curriculum" class="sidebar-link flex items-center space-x-3 py-2 px-3 rounded-md <?php echo $currentPage === 'academic/curriculum' ? 'active' : ''; ?>">
                    <i class="sidebar-icon fas fa-book w-5 text-center"></i>
                    <span>Curriculum & Syllabus</span>
                </a>
            </li>
            <li>
                <a href="<?php echo SITE_URL; ?>/index.php?page=academic/class-management" class="sidebar-link flex items-center space-x-3 py-2 px-3 rounded-md <?php echo $currentPage === 'academic/class-management' ? 'active' : ''; ?>">
                    <i class="sidebar-icon fas fa-chalkboard w-5 text-center"></i>
                    <span>Class & Section</span>
                </a>
            </li>
            <li>
                <a href="<?php echo SITE_URL; ?>/index.php?page=academic/exams" class="sidebar-link flex items-center space-x-3 py-2 px-3 rounded-md <?php echo $currentPage === 'academic/exams' ? 'active' : ''; ?>">
                    <i class="sidebar-icon fas fa-file-alt w-5 text-center"></i>
                    <span>Exams & Grading</span>
                </a>
            </li>
            <li>
                <a href="<?php echo SITE_URL; ?>/index.php?page=academic/timetable" class="sidebar-link flex items-center space-x-3 py-2 px-3 rounded-md <?php echo $currentPage === 'academic/timetable' ? 'active' : ''; ?>">
                    <i class="sidebar-icon fas fa-calendar-alt w-5 text-center"></i>
                    <span>Timetable</span>
                </a>
            </li>
        </ul>
    </li>
    <?php endif; ?>
    
    <?php if($role === 'admin' || $role === 'super_admin' || $role === 'teacher'): ?>
    <!-- Student Management -->
    <li x-data="{ open: <?php echo strpos($currentPage, 'student') !== false || strpos($currentPage, 'admission') !== false || strpos($currentPage, 'attendance') !== false || strpos($currentPage, 'grades') !== false ? 'true' : 'false'; ?> }">
        <button @click="open = !open" class="sidebar-link flex items-center justify-between w-full py-2 px-3 rounded-md">
            <div class="flex items-center space-x-3">
                <i class="sidebar-icon fas fa-user-graduate w-5 text-center"></i>
                <span>Students</span>
            </div>
            <i class="fas" :class="open ? 'fa-chevron-down' : 'fa-chevron-right'"></i>
        </button>
        <ul x-show="open" class="pl-8 mt-2 space-y-1">
            <?php if($role === 'admin' || $role === 'super_admin'): ?>
            <li>
                <a href="<?php echo SITE_URL; ?>/index.php?page=student/admission" class="sidebar-link flex items-center space-x-3 py-2 px-3 rounded-md <?php echo $currentPage === 'student/admission' ? 'active' : ''; ?>">
                    <i class="sidebar-icon fas fa-user-plus w-5 text-center"></i>
                    <span>New Admission</span>
                </a>
            </li>
            <?php endif; ?>
            <li>
                <a href="<?php echo SITE_URL; ?>/index.php?page=student/list" class="sidebar-link flex items-center space-x-3 py-2 px-3 rounded-md <?php echo $currentPage === 'student/list' ? 'active' : ''; ?>">
                    <i class="sidebar-icon fas fa-list w-5 text-center"></i>
                    <span>Student List</span>
                </a>
            </li>
            <li>
                <a href="<?php echo SITE_URL; ?>/index.php?page=student/attendance" class="sidebar-link flex items-center space-x-3 py-2 px-3 rounded-md <?php echo $currentPage === 'student/attendance' ? 'active' : ''; ?>">
                    <i class="sidebar-icon fas fa-calendar-check w-5 text-center"></i>
                    <span>Attendance</span>
                </a>
            </li>
            <li>
                <a href="<?php echo SITE_URL; ?>/index.php?page=student/grades" class="sidebar-link flex items-center space-x-3 py-2 px-3 rounded-md <?php echo $currentPage === 'student/grades' ? 'active' : ''; ?>">
                    <i class="sidebar-icon fas fa-chart-line w-5 text-center"></i>
                    <span>Grades</span>
                </a>
            </li>
            <li>
                <a href="<?php echo SITE_URL; ?>/index.php?page=student/canteen_registration" class="sidebar-link flex items-center space-x-3 py-2 px-3 rounded-md <?php echo $currentPage === 'student/canteen_registration' ? 'active' : ''; ?>">
                    <i class="sidebar-icon fas fa-utensils w-5 text-center"></i>
                    <span>Canteen Registration</span>
                </a>
            </li>
        </ul>
    </li>
    <?php endif; ?>
    
    <?php if($role === 'admin' || $role === 'super_admin' || $role === 'accountant'): ?>
    <!-- Finance Management -->
    <li x-data="{ open: <?php echo strpos($currentPage, 'finance') !== false || strpos($currentPage, 'fee') !== false || strpos($currentPage, 'payment') !== false || strpos($currentPage, 'expense') !== false || strpos($currentPage, 'financial') !== false ? 'true' : 'false'; ?> }">
        <button @click="open = !open" class="sidebar-link flex items-center justify-between w-full py-2 px-3 rounded-md">
            <div class="flex items-center space-x-3">
                <i class="sidebar-icon fas fa-money-bill-wave w-5 text-center"></i>
                <span>Finance</span>
            </div>
            <i class="fas" :class="open ? 'fa-chevron-down' : 'fa-chevron-right'"></i>
        </button>
        <ul x-show="open" class="pl-8 mt-2 space-y-1">
            <li>
                <a href="<?php echo SITE_URL; ?>/index.php?page=finance/fee-structure" class="sidebar-link flex items-center space-x-3 py-2 px-3 rounded-md <?php echo $currentPage === 'finance/fee-structure' ? 'active' : ''; ?>">
                    <i class="sidebar-icon fas fa-file-invoice-dollar w-5 text-center"></i>
                    <span>Fee Structure</span>
                </a>
            </li>
            <li>
                <a href="<?php echo SITE_URL; ?>/index.php?page=finance/payments" class="sidebar-link flex items-center space-x-3 py-2 px-3 rounded-md <?php echo $currentPage === 'finance/payments' ? 'active' : ''; ?>">
                    <i class="sidebar-icon fas fa-credit-card w-5 text-center"></i>
                    <span>Payments</span>
                </a>
            </li>
            <li>
                <a href="<?php echo SITE_URL; ?>/index.php?page=finance/expenses" class="sidebar-link flex items-center space-x-3 py-2 px-3 rounded-md <?php echo $currentPage === 'finance/expenses' ? 'active' : ''; ?>">
                    <i class="sidebar-icon fas fa-receipt w-5 text-center"></i>
                    <span>Expenses</span>
                </a>
            </li>
            <li>
                <a href="<?php echo SITE_URL; ?>/index.php?page=finance/reports" class="sidebar-link flex items-center space-x-3 py-2 px-3 rounded-md <?php echo $currentPage === 'finance/reports' ? 'active' : ''; ?>">
                    <i class="sidebar-icon fas fa-chart-pie w-5 text-center"></i>
                    <span>Reports</span>
                </a>
            </li>
        </ul>
    </li>
    <?php endif; ?>
    
    <?php if($role === 'admin' || $role === 'super_admin' || $role === 'librarian'): ?>
    <!-- Library Management -->
    <li x-data="{ open: <?php echo strpos($currentPage, 'library') !== false ? 'true' : 'false'; ?> }">
        <button @click="open = !open" class="sidebar-link flex items-center justify-between w-full py-2 px-3 rounded-md">
            <div class="flex items-center space-x-3">
                <i class="sidebar-icon fas fa-book-reader w-5 text-center"></i>
                <span>Library</span>
            </div>
            <i class="fas" :class="open ? 'fa-chevron-down' : 'fa-chevron-right'"></i>
        </button>
        <ul x-show="open" class="pl-8 mt-2 space-y-1">
            <li>
                <a href="<?php echo SITE_URL; ?>/index.php?page=library/books" class="sidebar-link flex items-center space-x-3 py-2 px-3 rounded-md <?php echo $currentPage === 'library/books' ? 'active' : ''; ?>">
                    <i class="sidebar-icon fas fa-book w-5 text-center"></i>
                    <span>Books</span>
                </a>
            </li>
            <li>
                <a href="<?php echo SITE_URL; ?>/index.php?page=library/issue" class="sidebar-link flex items-center space-x-3 py-2 px-3 rounded-md <?php echo $currentPage === 'library/issue' ? 'active' : ''; ?>">
                    <i class="sidebar-icon fas fa-exchange-alt w-5 text-center"></i>
                    <span>Issue/Return</span>
                </a>
            </li>
            <li>
                <a href="<?php echo SITE_URL; ?>/index.php?page=library/members" class="sidebar-link flex items-center space-x-3 py-2 px-3 rounded-md <?php echo $currentPage === 'library/members' ? 'active' : ''; ?>">
                    <i class="sidebar-icon fas fa-users w-5 text-center"></i>
                    <span>Members</span>
                </a>
            </li>
        </ul>
    </li>
    <?php endif; ?>
    
    <?php if($role === 'admin' || $role === 'super_admin' || $role === 'transport_officer'): ?>
    <!-- Transport Management -->
    <li x-data="{ open: <?php echo strpos($currentPage, 'transport') !== false ? 'true' : 'false'; ?> }">
        <button @click="open = !open" class="sidebar-link flex items-center justify-between w-full py-2 px-3 rounded-md">
            <div class="flex items-center space-x-3">
                <i class="sidebar-icon fas fa-bus w-5 text-center"></i>
                <span>Transport</span>
            </div>
            <i class="fas" :class="open ? 'fa-chevron-down' : 'fa-chevron-right'"></i>
        </button>
        <ul x-show="open" class="pl-8 mt-2 space-y-1">
            <li>
                <a href="<?php echo SITE_URL; ?>/index.php?page=transport/routes" class="sidebar-link flex items-center space-x-3 py-2 px-3 rounded-md <?php echo $currentPage === 'transport/routes' ? 'active' : ''; ?>">
                    <i class="sidebar-icon fas fa-route w-5 text-center"></i>
                    <span>Routes</span>
                </a>
            </li>
            <li>
                <a href="<?php echo SITE_URL; ?>/index.php?page=transport/vehicles" class="sidebar-link flex items-center space-x-3 py-2 px-3 rounded-md <?php echo $currentPage === 'transport/vehicles' ? 'active' : ''; ?>">
                    <i class="sidebar-icon fas fa-bus-alt w-5 text-center"></i>
                    <span>Vehicles</span>
                </a>
            </li>
            <li>
                <a href="<?php echo SITE_URL; ?>/index.php?page=transport/drivers" class="sidebar-link flex items-center space-x-3 py-2 px-3 rounded-md <?php echo $currentPage === 'transport/drivers' ? 'active' : ''; ?>">
                    <i class="sidebar-icon fas fa-id-card w-5 text-center"></i>
                    <span>Drivers</span>
                </a>
            </li>
        </ul>
    </li>
    <?php endif; ?>
    
    <?php if($role === 'admin' || $role === 'super_admin' || $role === 'hostel_warden'): ?>
    <!-- Hostel Management -->
    <li x-data="{ open: <?php echo strpos($currentPage, 'hostel') !== false ? 'true' : 'false'; ?> }">
        <button @click="open = !open" class="sidebar-link flex items-center justify-between w-full py-2 px-3 rounded-md">
            <div class="flex items-center space-x-3">
                <i class="sidebar-icon fas fa-building w-5 text-center"></i>
                <span>Hostel</span>
            </div>
            <i class="fas" :class="open ? 'fa-chevron-down' : 'fa-chevron-right'"></i>
        </button>
        <ul x-show="open" class="pl-8 mt-2 space-y-1">
            <li>
                <a href="<?php echo SITE_URL; ?>/index.php?page=hostel/rooms" class="sidebar-link flex items-center space-x-3 py-2 px-3 rounded-md <?php echo $currentPage === 'hostel/rooms' ? 'active' : ''; ?>">
                    <i class="sidebar-icon fas fa-door-open w-5 text-center"></i>
                    <span>Rooms</span>
                </a>
            </li>
            <li>
                <a href="<?php echo SITE_URL; ?>/index.php?page=hostel/allocation" class="sidebar-link flex items-center space-x-3 py-2 px-3 rounded-md <?php echo $currentPage === 'hostel/allocation' ? 'active' : ''; ?>">
                    <i class="sidebar-icon fas fa-bed w-5 text-center"></i>
                    <span>Room Allocation</span>
                </a>
            </li>
            <li>
                <a href="<?php echo SITE_URL; ?>/index.php?page=hostel/visitors" class="sidebar-link flex items-center space-x-3 py-2 px-3 rounded-md <?php echo $currentPage === 'hostel/visitors' ? 'active' : ''; ?>">
                    <i class="sidebar-icon fas fa-user-friends w-5 text-center"></i>
                    <span>Visitors</span>
                </a>
            </li>
        </ul>
    </li>
    <?php endif; ?>
    
    <?php if($role === 'admin' || $role === 'super_admin' || $role === 'canteen_manager'): ?>
    <!-- Canteen Management -->
    <li x-data="{ open: <?php echo strpos($currentPage, 'canteen') !== false ? 'true' : 'false'; ?> }">
        <button @click="open = !open" class="sidebar-link flex items-center justify-between w-full py-2 px-3 rounded-md">
            <div class="flex items-center space-x-3">
                <i class="sidebar-icon fas fa-utensils w-5 text-center"></i>
                <span>Canteen</span>
            </div>
            <i class="fas" :class="open ? 'fa-chevron-down' : 'fa-chevron-right'"></i>
        </button>
        <ul x-show="open" class="pl-8 mt-2 space-y-1">
            <li>
                <a href="<?php echo SITE_URL; ?>/index.php?page=canteen/index" class="sidebar-link flex items-center space-x-3 py-2 px-3 rounded-md <?php echo $currentPage === 'canteen/index' ? 'active' : ''; ?>">
                    <i class="sidebar-icon fas fa-home w-5 text-center"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="<?php echo SITE_URL; ?>/index.php?page=canteen/menu" class="sidebar-link flex items-center space-x-3 py-2 px-3 rounded-md <?php echo $currentPage === 'canteen/menu' ? 'active' : ''; ?>">
                    <i class="sidebar-icon fas fa-clipboard-list w-5 text-center"></i>
                    <span>Menu Management</span>
                </a>
            </li>
            <li>
                <a href="<?php echo SITE_URL; ?>/index.php?page=canteen/orders" class="sidebar-link flex items-center space-x-3 py-2 px-3 rounded-md <?php echo $currentPage === 'canteen/orders' ? 'active' : ''; ?>">
                    <i class="sidebar-icon fas fa-shopping-basket w-5 text-center"></i>
                    <span>Orders</span>
                </a>
            </li>
            <li>
                <a href="<?php echo SITE_URL; ?>/index.php?page=canteen/registrations" class="sidebar-link flex items-center space-x-3 py-2 px-3 rounded-md <?php echo $currentPage === 'canteen/registrations' ? 'active' : ''; ?>">
                    <i class="sidebar-icon fas fa-user-plus w-5 text-center"></i>
                    <span>Student Registrations</span>
                </a>
            </li>
            <li>
                <a href="<?php echo SITE_URL; ?>/index.php?page=canteen/inventory" class="sidebar-link flex items-center space-x-3 py-2 px-3 rounded-md <?php echo $currentPage === 'canteen/inventory' ? 'active' : ''; ?>">
                    <i class="sidebar-icon fas fa-boxes w-5 text-center"></i>
                    <span>Inventory</span>
                </a>
            </li>
        </ul>
    </li>
    <?php endif; ?>
    
    <?php if($role === 'admin' || $role === 'super_admin'): ?>
    <!-- Communication -->
    <li x-data="{ open: <?php echo strpos($currentPage, 'communication') !== false ? 'true' : 'false'; ?> }">
        <button @click="open = !open" class="sidebar-link flex items-center justify-between w-full py-2 px-3 rounded-md">
            <div class="flex items-center space-x-3">
                <i class="sidebar-icon fas fa-envelope w-5 text-center"></i>
                <span>Communication</span>
            </div>
            <i class="fas" :class="open ? 'fa-chevron-down' : 'fa-chevron-right'"></i>
        </button>
        <ul x-show="open" class="pl-8 mt-2 space-y-1">
            <li>
                <a href="<?php echo SITE_URL; ?>/index.php?page=communication/notices" class="sidebar-link flex items-center space-x-3 py-2 px-3 rounded-md <?php echo $currentPage === 'communication/notices' ? 'active' : ''; ?>">
                    <i class="sidebar-icon fas fa-bullhorn w-5 text-center"></i>
                    <span>Notices</span>
                </a>
            </li>
            <li>
                <a href="<?php echo SITE_URL; ?>/index.php?page=communication/messages" class="sidebar-link flex items-center space-x-3 py-2 px-3 rounded-md <?php echo $currentPage === 'communication/messages' ? 'active' : ''; ?>">
                    <i class="sidebar-icon fas fa-comment w-5 text-center"></i>
                    <span>Messages</span>
                </a>
            </li>
            <li>
                <a href="<?php echo SITE_URL; ?>/index.php?page=communication/email" class="sidebar-link flex items-center space-x-3 py-2 px-3 rounded-md <?php echo $currentPage === 'communication/email' ? 'active' : ''; ?>">
                    <i class="sidebar-icon fas fa-envelope-open w-5 text-center"></i>
                    <span>Email</span>
                </a>
            </li>
        </ul>
    </li>
    
    <!-- Reports -->
    <li x-data="{ open: <?php echo strpos($currentPage, 'reports') !== false ? 'true' : 'false'; ?> }">
        <button @click="open = !open" class="sidebar-link flex items-center justify-between w-full py-2 px-3 rounded-md">
            <div class="flex items-center space-x-3">
                <i class="sidebar-icon fas fa-chart-bar w-5 text-center"></i>
                <span>Reports</span>
            </div>
            <i class="fas" :class="open ? 'fa-chevron-down' : 'fa-chevron-right'"></i>
        </button>
        <ul x-show="open" class="pl-8 mt-2 space-y-1">
            <li>
                <a href="<?php echo SITE_URL; ?>/index.php?page=reports/academic" class="sidebar-link flex items-center space-x-3 py-2 px-3 rounded-md <?php echo $currentPage === 'reports/academic' ? 'active' : ''; ?>">
                    <i class="sidebar-icon fas fa-graduation-cap w-5 text-center"></i>
                    <span>Academic Reports</span>
                </a>
            </li>
            <li>
                <a href="<?php echo SITE_URL; ?>/index.php?page=reports/attendance" class="sidebar-link flex items-center space-x-3 py-2 px-3 rounded-md <?php echo $currentPage === 'reports/attendance' ? 'active' : ''; ?>">
                    <i class="sidebar-icon fas fa-calendar-check w-5 text-center"></i>
                    <span>Attendance Reports</span>
                </a>
            </li>
            <li>
                <a href="<?php echo SITE_URL; ?>/index.php?page=reports/finance" class="sidebar-link flex items-center space-x-3 py-2 px-3 rounded-md <?php echo $currentPage === 'reports/finance' ? 'active' : ''; ?>">
                    <i class="sidebar-icon fas fa-money-bill-wave w-5 text-center"></i>
                    <span>Financial Reports</span>
                </a>
            </li>
        </ul>
    </li>
    
    <!-- Settings -->
    <li x-data="{ open: <?php echo strpos($currentPage, 'settings') !== false ? 'true' : 'false'; ?> }">
        <button @click="open = !open" class="sidebar-link flex items-center justify-between w-full py-2 px-3 rounded-md">
            <div class="flex items-center space-x-3">
                <i class="sidebar-icon fas fa-cog w-5 text-center"></i>
                <span>Settings</span>
            </div>
            <i class="fas" :class="open ? 'fa-chevron-down' : 'fa-chevron-right'"></i>
        </button>
        <ul x-show="open" class="pl-8 mt-2 space-y-1">
            <li>
                <a href="<?php echo SITE_URL; ?>/index.php?page=settings/general" class="sidebar-link flex items-center space-x-3 py-2 px-3 rounded-md <?php echo $currentPage === 'settings/general' ? 'active' : ''; ?>">
                    <i class="sidebar-icon fas fa-sliders-h w-5 text-center"></i>
                    <span>General Settings</span>
                </a>
            </li>
            <li>
                <a href="<?php echo SITE_URL; ?>/index.php?page=settings/academic" class="sidebar-link flex items-center space-x-3 py-2 px-3 rounded-md <?php echo $currentPage === 'settings/academic' ? 'active' : ''; ?>">
                    <i class="sidebar-icon fas fa-school w-5 text-center"></i>
                    <span>Academic Settings</span>
                </a>
            </li>
            <li>
                <a href="<?php echo SITE_URL; ?>/index.php?page=settings/permissions" class="sidebar-link flex items-center space-x-3 py-2 px-3 rounded-md <?php echo $currentPage === 'settings/permissions' ? 'active' : ''; ?>">
                    <i class="sidebar-icon fas fa-lock w-5 text-center"></i>
                    <span>Permissions</span>
                </a>
            </li>
        </ul>
    </li>
    <?php endif; ?>
    
    <!-- Help & Support - Common for all users -->
    <li>
        <a href="<?php echo SITE_URL; ?>/index.php?page=support" class="sidebar-link flex items-center space-x-3 py-2 px-3 rounded-md <?php echo $currentPage === 'support' ? 'active' : ''; ?>">
            <i class="sidebar-icon fas fa-question-circle w-5 text-center"></i>
            <span>Help & Support</span>
        </a>
    </li>
</ul> 