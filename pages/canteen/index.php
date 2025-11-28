<?php
require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../includes/header.php';

// Check if user has canteen management permissions
$allowed_roles = ['admin', 'canteen_manager'];
$has_access = false;

foreach ($allowed_roles as $role) {
    if (isset($_SESSION['user_roles'][$role])) {
        $has_access = true;
        break;
    }
}

if (!$has_access) {
    header("Location: ../dashboard.php?error=You do not have permission to access this page");
    exit;
}
?>

<div class="container px-6 mx-auto grid">
    <h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">
        Canteen Management
    </h2>

    <!-- Overview Cards -->
    <div class="grid gap-6 mb-8 md:grid-cols-2 xl:grid-cols-4">
        <!-- Orders Card -->
        <div class="flex items-center p-4 bg-white rounded-lg shadow-xs dark:bg-gray-800">
            <div class="p-3 mr-4 text-orange-500 bg-orange-100 rounded-full dark:text-orange-100 dark:bg-orange-500">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 3H6.28l-.31-1.243A1 1 0 005 1H3zM16 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM6.5 18a1.5 1.5 0 100-3 1.5 1.5 0 000 3z"></path>
                </svg>
            </div>
            <div>
                <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-400">
                    Today's Orders
                </p>
                <p class="text-lg font-semibold text-gray-700 dark:text-gray-200" id="todayOrdersCount">
                    Loading...
                </p>
            </div>
        </div>
        
        <!-- Menu Items Card -->
        <div class="flex items-center p-4 bg-white rounded-lg shadow-xs dark:bg-gray-800">
            <div class="p-3 mr-4 text-green-500 bg-green-100 rounded-full dark:text-green-100 dark:bg-green-500">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
                </svg>
            </div>
            <div>
                <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-400">
                    Active Menu Items
                </p>
                <p class="text-lg font-semibold text-gray-700 dark:text-gray-200" id="menuItemsCount">
                    Loading...
                </p>
            </div>
        </div>
        
        <!-- Registrations Card -->
        <div class="flex items-center p-4 bg-white rounded-lg shadow-xs dark:bg-gray-800">
            <div class="p-3 mr-4 text-blue-500 bg-blue-100 rounded-full dark:text-blue-100 dark:bg-blue-500">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"></path>
                </svg>
            </div>
            <div>
                <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-400">
                    Active Registrations
                </p>
                <p class="text-lg font-semibold text-gray-700 dark:text-gray-200" id="registrationsCount">
                    Loading...
                </p>
            </div>
        </div>
        
        <!-- Inventory Card -->
        <div class="flex items-center p-4 bg-white rounded-lg shadow-xs dark:bg-gray-800">
            <div class="p-3 mr-4 text-red-500 bg-red-100 rounded-full dark:text-red-100 dark:bg-red-500">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 1.944A11.954 11.954 0 012.166 5C2.056 5.649 2 6.319 2 7c0 5.225 3.34 9.67 8 11.317C14.66 16.67 18 12.225 18 7c0-.682-.057-1.35-.166-2.001A11.954 11.954 0 0110 1.944zM11 14a1 1 0 11-2 0 1 1 0 012 0zm0-7a1 1 0 10-2 0v3a1 1 0 102 0V7z" clip-rule="evenodd"></path>
                </svg>
            </div>
            <div>
                <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-400">
                    Low Stock Items
                </p>
                <p class="text-lg font-semibold text-gray-700 dark:text-gray-200" id="lowStockCount">
                    Loading...
                </p>
            </div>
        </div>
    </div>

    <!-- Quick Access Buttons -->
    <div class="grid gap-6 mb-8 md:grid-cols-2 xl:grid-cols-4">
        <a href="menu.php" class="transform hover:scale-105 transition-transform duration-300">
            <div class="flex flex-col items-center p-6 bg-white rounded-lg shadow-xs dark:bg-gray-800 hover:bg-purple-50 dark:hover:bg-gray-700">
                <div class="p-3 mb-4 text-purple-500 bg-purple-100 rounded-full dark:text-purple-100 dark:bg-purple-500">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                    </svg>
                </div>
                <p class="text-lg font-semibold text-gray-700 dark:text-gray-200">
                    Manage Menu
                </p>
                <p class="text-sm text-gray-600 dark:text-gray-400 text-center mt-2">
                    Create and update menu items
                </p>
            </div>
        </a>
        
        <a href="orders.php" class="transform hover:scale-105 transition-transform duration-300">
            <div class="flex flex-col items-center p-6 bg-white rounded-lg shadow-xs dark:bg-gray-800 hover:bg-purple-50 dark:hover:bg-gray-700">
                <div class="p-3 mb-4 text-orange-500 bg-orange-100 rounded-full dark:text-orange-100 dark:bg-orange-500">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                    </svg>
                </div>
                <p class="text-lg font-semibold text-gray-700 dark:text-gray-200">
                    Manage Orders
                </p>
                <p class="text-sm text-gray-600 dark:text-gray-400 text-center mt-2">
                    Track and process orders
                </p>
            </div>
        </a>
        
        <a href="registrations.php" class="transform hover:scale-105 transition-transform duration-300">
            <div class="flex flex-col items-center p-6 bg-white rounded-lg shadow-xs dark:bg-gray-800 hover:bg-purple-50 dark:hover:bg-gray-700">
                <div class="p-3 mb-4 text-blue-500 bg-blue-100 rounded-full dark:text-blue-100 dark:bg-blue-500">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                    </svg>
                </div>
                <p class="text-lg font-semibold text-gray-700 dark:text-gray-200">
                    Student Registrations
                </p>
                <p class="text-sm text-gray-600 dark:text-gray-400 text-center mt-2">
                    Manage student meal plans
                </p>
            </div>
        </a>
        
        <a href="inventory.php" class="transform hover:scale-105 transition-transform duration-300">
            <div class="flex flex-col items-center p-6 bg-white rounded-lg shadow-xs dark:bg-gray-800 hover:bg-purple-50 dark:hover:bg-gray-700">
                <div class="p-3 mb-4 text-green-500 bg-green-100 rounded-full dark:text-green-100 dark:bg-green-500">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2"></path>
                    </svg>
                </div>
                <p class="text-lg font-semibold text-gray-700 dark:text-gray-200">
                    Inventory Management
                </p>
                <p class="text-sm text-gray-600 dark:text-gray-400 text-center mt-2">
                    Track food items and supplies
                </p>
            </div>
        </a>
    </div>

    <!-- Recent Activity Section -->
    <h3 class="my-6 text-xl font-semibold text-gray-700 dark:text-gray-200">
        Recent Activity
    </h3>

    <div class="grid gap-6 mb-8 md:grid-cols-2">
        <!-- Recent Orders -->
        <div class="min-w-0 p-4 bg-white rounded-lg shadow-xs dark:bg-gray-800">
            <h4 class="mb-4 font-semibold text-gray-800 dark:text-gray-300">
                Recent Orders
            </h4>
            <div class="overflow-hidden overflow-x-auto">
                <table class="w-full whitespace-no-wrap">
                    <thead>
                        <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">
                            <th class="px-4 py-3">User</th>
                            <th class="px-4 py-3">Item</th>
                            <th class="px-4 py-3">Time</th>
                            <th class="px-4 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800" id="recentOrdersTable">
                        <tr class="text-gray-700 dark:text-gray-400">
                            <td class="px-4 py-3" colspan="4">Loading recent orders...</td>
                        </tr>
                    </tbody>
                </table>
                <div class="mt-4 text-right">
                    <a href="orders.php" class="px-4 py-2 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">
                        View All Orders
                    </a>
                </div>
            </div>
        </div>

        <!-- Today's Menu -->
        <div class="min-w-0 p-4 bg-white rounded-lg shadow-xs dark:bg-gray-800">
            <h4 class="mb-4 font-semibold text-gray-800 dark:text-gray-300">
                Today's Menu
            </h4>
            <div class="overflow-hidden overflow-x-auto" id="todaysMenuContainer">
                <p class="text-gray-600 dark:text-gray-400">Loading today's menu...</p>
            </div>
            <div class="mt-4 text-right">
                <a href="menu.php" class="px-4 py-2 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">
                    Manage Menu
                </a>
            </div>
        </div>
    </div>

    <!-- Reports Section -->
    <h3 class="my-6 text-xl font-semibold text-gray-700 dark:text-gray-200">
        Reports & Analytics
    </h3>

    <div class="grid gap-6 mb-8 md:grid-cols-2">
        <!-- Orders Chart -->
        <div class="min-w-0 p-4 bg-white rounded-lg shadow-xs dark:bg-gray-800">
            <h4 class="mb-4 font-semibold text-gray-800 dark:text-gray-300">
                Orders This Week
            </h4>
            <div class="relative" style="height: 300px;">
                <canvas id="ordersChart"></canvas>
            </div>
        </div>

        <!-- Popular Items -->
        <div class="min-w-0 p-4 bg-white rounded-lg shadow-xs dark:bg-gray-800">
            <h4 class="mb-4 font-semibold text-gray-800 dark:text-gray-300">
                Popular Menu Items
            </h4>
            <div class="relative" style="height: 300px;">
                <canvas id="popularItemsChart"></canvas>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@3.7.1/dist/chart.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Fetch dashboard data
    fetchDashboardData();
    
    // Initialize charts
    initializeCharts();
    
    // Fetch recent orders
    fetchRecentOrders();
    
    // Fetch today's menu
    fetchTodaysMenu();
});

function fetchDashboardData() {
    // This would be an AJAX call to the backend
    // For now, we'll simulate with static data
    setTimeout(() => {
        document.getElementById('todayOrdersCount').textContent = '24';
        document.getElementById('menuItemsCount').textContent = '15';
        document.getElementById('registrationsCount').textContent = '142';
        document.getElementById('lowStockCount').textContent = '3';
    }, 500);
}

function fetchRecentOrders() {
    // This would be an AJAX call to the backend
    // For now, we'll simulate with static data
    setTimeout(() => {
        const ordersHTML = `
            <tr class="text-gray-700 dark:text-gray-400">
                <td class="px-4 py-3">
                    <div class="flex items-center text-sm">
                        <div class="relative hidden w-8 h-8 mr-3 rounded-full md:block">
                            <div class="absolute inset-0 rounded-full shadow-inner" aria-hidden="true"></div>
                        </div>
                        <div>
                            <p class="font-semibold">John Doe</p>
                            <p class="text-xs text-gray-600 dark:text-gray-400">Staff</p>
                        </div>
                    </div>
                </td>
                <td class="px-4 py-3 text-sm">Chicken Sandwich</td>
                <td class="px-4 py-3 text-sm">10:30 AM</td>
                <td class="px-4 py-3 text-xs">
                    <span class="px-2 py-1 font-semibold leading-tight text-green-700 bg-green-100 rounded-full dark:bg-green-700 dark:text-green-100">
                        Completed
                    </span>
                </td>
            </tr>
            <tr class="text-gray-700 dark:text-gray-400">
                <td class="px-4 py-3">
                    <div class="flex items-center text-sm">
                        <div class="relative hidden w-8 h-8 mr-3 rounded-full md:block">
                            <div class="absolute inset-0 rounded-full shadow-inner" aria-hidden="true"></div>
                        </div>
                        <div>
                            <p class="font-semibold">Jane Smith</p>
                            <p class="text-xs text-gray-600 dark:text-gray-400">Student</p>
                        </div>
                    </div>
                </td>
                <td class="px-4 py-3 text-sm">Vegetable Salad</td>
                <td class="px-4 py-3 text-sm">11:15 AM</td>
                <td class="px-4 py-3 text-xs">
                    <span class="px-2 py-1 font-semibold leading-tight text-orange-700 bg-orange-100 rounded-full dark:bg-orange-600 dark:text-orange-100">
                        Processing
                    </span>
                </td>
            </tr>
            <tr class="text-gray-700 dark:text-gray-400">
                <td class="px-4 py-3">
                    <div class="flex items-center text-sm">
                        <div class="relative hidden w-8 h-8 mr-3 rounded-full md:block">
                            <div class="absolute inset-0 rounded-full shadow-inner" aria-hidden="true"></div>
                        </div>
                        <div>
                            <p class="font-semibold">Robert Johnson</p>
                            <p class="text-xs text-gray-600 dark:text-gray-400">Staff</p>
                        </div>
                    </div>
                </td>
                <td class="px-4 py-3 text-sm">Beef Burger</td>
                <td class="px-4 py-3 text-sm">12:05 PM</td>
                <td class="px-4 py-3 text-xs">
                    <span class="px-2 py-1 font-semibold leading-tight text-green-700 bg-green-100 rounded-full dark:bg-green-700 dark:text-green-100">
                        Completed
                    </span>
                </td>
            </tr>
        `;
        document.getElementById('recentOrdersTable').innerHTML = ordersHTML;
    }, 800);
}

function fetchTodaysMenu() {
    // This would be an AJAX call to the backend
    // For now, we'll simulate with static data
    setTimeout(() => {
        const menuHTML = `
            <div class="grid grid-cols-1 gap-4">
                <div class="flex items-center p-3 bg-gray-50 rounded-lg dark:bg-gray-700">
                    <div class="flex-shrink-0 mr-3">
                        <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center">
                            <span class="text-blue-500 font-bold">B</span>
                        </div>
                    </div>
                    <div class="flex-1">
                        <h5 class="font-medium text-gray-700 dark:text-gray-200">Breakfast</h5>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Eggs, Toast, Oatmeal</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-semibold text-gray-700 dark:text-gray-200">7:00 - 9:00 AM</p>
                    </div>
                </div>
                
                <div class="flex items-center p-3 bg-gray-50 rounded-lg dark:bg-gray-700">
                    <div class="flex-shrink-0 mr-3">
                        <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center">
                            <span class="text-green-500 font-bold">L</span>
                        </div>
                    </div>
                    <div class="flex-1">
                        <h5 class="font-medium text-gray-700 dark:text-gray-200">Lunch</h5>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Sandwiches, Salad, Soup</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-semibold text-gray-700 dark:text-gray-200">12:00 - 2:00 PM</p>
                    </div>
                </div>
                
                <div class="flex items-center p-3 bg-gray-50 rounded-lg dark:bg-gray-700">
                    <div class="flex-shrink-0 mr-3">
                        <div class="w-10 h-10 rounded-full bg-purple-100 flex items-center justify-center">
                            <span class="text-purple-500 font-bold">D</span>
                        </div>
                    </div>
                    <div class="flex-1">
                        <h5 class="font-medium text-gray-700 dark:text-gray-200">Dinner</h5>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Pasta, Chicken, Vegetables</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-semibold text-gray-700 dark:text-gray-200">5:30 - 7:30 PM</p>
                    </div>
                </div>
            </div>
        `;
        document.getElementById('todaysMenuContainer').innerHTML = menuHTML;
    }, 800);
}

function initializeCharts() {
    // Orders Chart
    const ordersCtx = document.getElementById('ordersChart').getContext('2d');
    const ordersChart = new Chart(ordersCtx, {
        type: 'line',
        data: {
            labels: ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
            datasets: [{
                label: 'Orders',
                data: [65, 59, 80, 81, 56, 55, 40],
                fill: false,
                borderColor: 'rgb(75, 85, 99)',
                tension: 0.1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
    
    // Popular Items Chart
    const popularItemsCtx = document.getElementById('popularItemsChart').getContext('2d');
    const popularItemsChart = new Chart(popularItemsCtx, {
        type: 'doughnut',
        data: {
            labels: ['Chicken Sandwich', 'Vegetable Salad', 'Beef Burger', 'Pizza', 'Pasta'],
            datasets: [{
                label: 'Orders',
                data: [30, 25, 20, 15, 10],
                backgroundColor: [
                    'rgb(255, 99, 132)',
                    'rgb(54, 162, 235)',
                    'rgb(255, 206, 86)',
                    'rgb(75, 192, 192)',
                    'rgb(153, 102, 255)'
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
}
</script>

<?php include __DIR__ . '/../../includes/footer.php'; ?> 