<?php
require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/db.php';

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

// Get today's date in Y-m-d format
$today = date('Y-m-d');
?>

<div class="container px-6 mx-auto grid">
    <div class="flex justify-between items-center my-6">
        <h2 class="text-2xl font-semibold text-gray-700 dark:text-gray-200">
            Order Management
        </h2>
        <button id="exportOrdersBtn" class="flex items-center justify-between px-4 py-2 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">
            <svg class="w-5 h-5 mr-2 -ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
            </svg>
            <span>Export Orders</span>
        </button>
    </div>

    <!-- Orders Tabs -->
    <div class="mb-4 border-b border-gray-200 dark:border-gray-700">
        <ul class="flex flex-wrap -mb-px text-sm font-medium text-center" id="orderTabs" role="tablist">
            <li class="mr-2" role="presentation">
                <button class="inline-block p-4 rounded-t-lg border-b-2 border-transparent hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300 active" id="today-tab" data-tab="today" type="button" role="tab">
                    Today's Orders
                </button>
            </li>
            <li class="mr-2" role="presentation">
                <button class="inline-block p-4 rounded-t-lg border-b-2 border-transparent hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300" id="pending-tab" data-tab="pending" type="button" role="tab">
                    Pending Orders
                </button>
            </li>
            <li class="mr-2" role="presentation">
                <button class="inline-block p-4 rounded-t-lg border-b-2 border-transparent hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300" id="all-tab" data-tab="all" type="button" role="tab">
                    All Orders
                </button>
            </li>
        </ul>
    </div>

    <!-- Filter and Search -->
    <div class="flex flex-col md:flex-row justify-between mb-6 space-y-4 md:space-y-0">
        <div class="flex flex-col md:flex-row space-y-4 md:space-y-0 md:space-x-4">
            <div class="relative">
                <select id="statusFilter" class="block w-full mt-1 text-sm dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray">
                    <option value="">All Statuses</option>
                    <option value="pending">Pending</option>
                    <option value="processing">Processing</option>
                    <option value="completed">Completed</option>
                    <option value="cancelled">Cancelled</option>
                </select>
            </div>
            <div class="relative">
                <input type="date" id="dateFilter" value="<?= $today ?>" class="block w-full mt-1 text-sm dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 form-input focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray">
            </div>
        </div>
        <div class="relative w-full max-w-md md:max-w-xs">
            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                <svg class="w-5 h-5 text-gray-500 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </div>
            <input type="text" id="searchInput" class="block w-full pl-10 mt-1 text-sm text-black dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray form-input" placeholder="Search orders...">
        </div>
    </div>

    <!-- Orders Table -->
    <div class="w-full overflow-hidden rounded-lg shadow-xs mb-8">
        <div class="w-full overflow-x-auto">
            <table class="w-full whitespace-no-wrap">
                <thead>
                    <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">
                        <th class="px-4 py-3">Order ID</th>
                        <th class="px-4 py-3">User</th>
                        <th class="px-4 py-3">Items</th>
                        <th class="px-4 py-3">Total</th>
                        <th class="px-4 py-3">Date & Time</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody id="ordersTableBody" class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
                    <tr>
                        <td class="px-4 py-3" colspan="7">
                            <div class="flex justify-center">
                                <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-purple-600"></div>
                                <span class="ml-2 text-gray-600 dark:text-gray-400">Loading orders...</span>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="grid px-4 py-3 text-xs font-semibold tracking-wide text-gray-500 uppercase border-t dark:border-gray-700 bg-gray-50 sm:grid-cols-9 dark:text-gray-400 dark:bg-gray-800">
            <span class="flex items-center col-span-3">
                Showing <span id="paginationInfo" class="mx-1">0-0 of 0</span>
            </span>
            <span class="col-span-2"></span>
            <span class="flex col-span-4 mt-2 sm:mt-auto sm:justify-end">
                <nav aria-label="Table navigation">
                    <ul class="inline-flex items-center">
                        <li>
                            <button id="prevPageBtn" class="px-3 py-1 rounded-md rounded-l-lg focus:outline-none focus:shadow-outline-purple" aria-label="Previous">
                                <svg class="w-4 h-4 fill-current" aria-hidden="true" viewBox="0 0 20 20">
                                    <path d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" fill-rule="evenodd"></path>
                                </svg>
                            </button>
                        </li>
                        <li>
                            <span id="currentPage" class="px-3 py-1">1</span>
                        </li>
                        <li>
                            <button id="nextPageBtn" class="px-3 py-1 rounded-md rounded-r-lg focus:outline-none focus:shadow-outline-purple" aria-label="Next">
                                <svg class="w-4 h-4 fill-current" aria-hidden="true" viewBox="0 0 20 20">
                                    <path d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" fill-rule="evenodd"></path>
                                </svg>
                            </button>
                        </li>
                    </ul>
                </nav>
            </span>
        </div>
    </div>

    <!-- Order Detail Modal -->
    <div id="orderDetailModal" class="fixed inset-0 z-30 hidden overflow-y-auto">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 transition-opacity" aria-hidden="true">
                <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
            </div>

            <!-- Modal content -->
            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full dark:bg-gray-800">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-200 mb-4">Order Details</h3>
                    
                    <div id="orderDetailContent">
                        <div class="animate-pulse">
                            <div class="h-4 bg-gray-200 rounded dark:bg-gray-700 w-3/4 mb-4"></div>
                            <div class="h-4 bg-gray-200 rounded dark:bg-gray-700 w-1/2 mb-4"></div>
                            <div class="h-4 bg-gray-200 rounded dark:bg-gray-700 w-5/6 mb-4"></div>
                            <div class="h-4 bg-gray-200 rounded dark:bg-gray-700 w-2/3 mb-4"></div>
                        </div>
                    </div>
                    
                    <div id="orderStatusUpdate" class="mt-6 border-t pt-4 dark:border-gray-700">
                        <h4 class="text-md font-medium text-gray-900 dark:text-gray-200 mb-2">Update Order Status</h4>
                        <div class="flex space-x-2">
                            <select id="orderStatusSelect" class="block w-full text-sm dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray">
                                <option value="pending">Pending</option>
                                <option value="processing">Processing</option>
                                <option value="completed">Completed</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                            <button id="updateStatusBtn" class="px-4 py-2 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">
                                Update
                            </button>
                        </div>
                    </div>
                    
                    <div class="mt-5 sm:mt-6 flex justify-end">
                        <button type="button" id="closeDetailBtn" class="inline-flex justify-center px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 border border-transparent rounded-md hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600">
                            Close
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize variables
    let orders = [];
    let filteredOrders = [];
    let currentPage = 1;
    let ordersPerPage = 10;
    let currentTab = 'today';
    let currentOrderId = null;
    
    // DOM elements
    const ordersTableBody = document.getElementById('ordersTableBody');
    const orderDetailModal = document.getElementById('orderDetailModal');
    const orderDetailContent = document.getElementById('orderDetailContent');
    const closeDetailBtn = document.getElementById('closeDetailBtn');
    const updateStatusBtn = document.getElementById('updateStatusBtn');
    const orderStatusSelect = document.getElementById('orderStatusSelect');
    const statusFilter = document.getElementById('statusFilter');
    const dateFilter = document.getElementById('dateFilter');
    const searchInput = document.getElementById('searchInput');
    const prevPageBtn = document.getElementById('prevPageBtn');
    const nextPageBtn = document.getElementById('nextPageBtn');
    const currentPageSpan = document.getElementById('currentPage');
    const paginationInfo = document.getElementById('paginationInfo');
    const exportOrdersBtn = document.getElementById('exportOrdersBtn');
    const orderTabs = document.querySelectorAll('#orderTabs button');
    
    // Fetch orders
    fetchOrders();
    
    // Event listeners
    orderTabs.forEach(tab => {
        tab.addEventListener('click', () => {
            orderTabs.forEach(t => t.classList.remove('active', 'text-purple-600', 'border-purple-600'));
            tab.classList.add('active', 'text-purple-600', 'border-purple-600');
            currentTab = tab.dataset.tab;
            currentPage = 1;
            filterOrders();
        });
    });
    
    closeDetailBtn.addEventListener('click', closeOrderDetail);
    updateStatusBtn.addEventListener('click', updateOrderStatus);
    statusFilter.addEventListener('change', filterOrders);
    dateFilter.addEventListener('change', filterOrders);
    searchInput.addEventListener('input', filterOrders);
    prevPageBtn.addEventListener('click', goToPreviousPage);
    nextPageBtn.addEventListener('click', goToNextPage);
    exportOrdersBtn.addEventListener('click', exportOrders);
    
    // Set active tab
    document.getElementById('today-tab').classList.add('text-purple-600', 'border-purple-600');
    
    // Functions
    function fetchOrders() {
        // In a real application, this would be an AJAX call to the server
        // For now, we'll use mock data
        setTimeout(() => {
            const today = new Date().toISOString().split('T')[0];
            const yesterday = new Date(Date.now() - 86400000).toISOString().split('T')[0];
            
            orders = [
                { id: 1001, user_name: 'John Doe', user_type: 'Staff', items: [{ name: 'Chicken Sandwich', quantity: 1, price: 5.99 }], total: 5.99, order_time: `${today}T10:30:00`, status: 'completed' },
                { id: 1002, user_name: 'Jane Smith', user_type: 'Student', items: [{ name: 'Vegetable Salad', quantity: 1, price: 4.50 }], total: 4.50, order_time: `${today}T11:15:00`, status: 'processing' },
                { id: 1003, user_name: 'Robert Johnson', user_type: 'Staff', items: [{ name: 'Beef Burger', quantity: 1, price: 6.99 }], total: 6.99, order_time: `${today}T12:05:00`, status: 'completed' },
                { id: 1004, user_name: 'Emily Davis', user_type: 'Student', items: [{ name: 'Fruit Smoothie', quantity: 1, price: 2.99 }, { name: 'Pancakes', quantity: 1, price: 3.99 }], total: 6.98, order_time: `${today}T09:20:00`, status: 'pending' },
                { id: 1005, user_name: 'Michael Brown', user_type: 'Staff', items: [{ name: 'Pasta Primavera', quantity: 1, price: 7.50 }], total: 7.50, order_time: `${today}T13:45:00`, status: 'pending' },
                { id: 1006, user_name: 'Sarah Wilson', user_type: 'Student', items: [{ name: 'Chicken Sandwich', quantity: 2, price: 11.98 }], total: 11.98, order_time: `${yesterday}T11:30:00`, status: 'completed' },
                { id: 1007, user_name: 'David Lee', user_type: 'Staff', items: [{ name: 'Beef Burger', quantity: 1, price: 6.99 }, { name: 'Fruit Smoothie', quantity: 1, price: 2.99 }], total: 9.98, order_time: `${yesterday}T12:15:00`, status: 'cancelled' },
                { id: 1008, user_name: 'Lisa Garcia', user_type: 'Student', items: [{ name: 'Vegetable Salad', quantity: 1, price: 4.50 }, { name: 'Pasta Primavera', quantity: 1, price: 7.50 }], total: 12.00, order_time: `${yesterday}T13:00:00`, status: 'completed' }
            ];
            
            filterOrders();
        }, 1000);
    }
    
    function filterOrders() {
        const status = statusFilter.value.toLowerCase();
        const date = dateFilter.value;
        const searchTerm = searchInput.value.toLowerCase();
        
        // Filter based on tab
        let tabFiltered = orders;
        if (currentTab === 'today') {
            const today = new Date().toISOString().split('T')[0];
            tabFiltered = orders.filter(order => order.order_time.startsWith(today));
        } else if (currentTab === 'pending') {
            tabFiltered = orders.filter(order => order.status === 'pending' || order.status === 'processing');
        }
        
        // Apply additional filters
        filteredOrders = tabFiltered.filter(order => {
            const matchesStatus = !status || order.status === status;
            const matchesDate = !date || order.order_time.startsWith(date);
            const matchesSearch = !searchTerm || 
                order.user_name.toLowerCase().includes(searchTerm) || 
                order.id.toString().includes(searchTerm) ||
                order.items.some(item => item.name.toLowerCase().includes(searchTerm));
                
            return matchesStatus && matchesDate && matchesSearch;
        });
        
        // Sort by order time (newest first)
        filteredOrders.sort((a, b) => new Date(b.order_time) - new Date(a.order_time));
        
        renderOrders();
    }
    
    function renderOrders() {
        const startIndex = (currentPage - 1) * ordersPerPage;
        const endIndex = Math.min(startIndex + ordersPerPage, filteredOrders.length);
        const currentOrders = filteredOrders.slice(startIndex, endIndex);
        
        if (currentOrders.length === 0) {
            ordersTableBody.innerHTML = `
                <tr class="text-gray-700 dark:text-gray-400">
                    <td class="px-4 py-3 text-sm" colspan="7">No orders found.</td>
                </tr>
            `;
            paginationInfo.textContent = '0-0 of 0';
            return;
        }
        
        let html = '';
        currentOrders.forEach(order => {
            const orderDate = new Date(order.order_time);
            const formattedDate = orderDate.toLocaleDateString();
            const formattedTime = orderDate.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
            
            let statusClass = '';
            let statusBg = '';
            
            switch (order.status) {
                case 'pending':
                    statusClass = 'text-orange-700 dark:text-orange-100';
                    statusBg = 'bg-orange-100 dark:bg-orange-600';
                    break;
                case 'processing':
                    statusClass = 'text-blue-700 dark:text-blue-100';
                    statusBg = 'bg-blue-100 dark:bg-blue-600';
                    break;
                case 'completed':
                    statusClass = 'text-green-700 dark:text-green-100';
                    statusBg = 'bg-green-100 dark:bg-green-700';
                    break;
                case 'cancelled':
                    statusClass = 'text-red-700 dark:text-red-100';
                    statusBg = 'bg-red-100 dark:bg-red-700';
                    break;
            }
            
            html += `
                <tr class="text-gray-700 dark:text-gray-400">
                    <td class="px-4 py-3 text-sm">#${order.id}</td>
                    <td class="px-4 py-3">
                        <div class="flex items-center text-sm">
                            <div>
                                <p class="font-semibold">${order.user_name}</p>
                                <p class="text-xs text-gray-600 dark:text-gray-400">${order.user_type}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-3 text-sm">
                        ${order.items.map(item => `${item.name} x${item.quantity}`).join('<br>')}
                    </td>
                    <td class="px-4 py-3 text-sm">$${order.total.toFixed(2)}</td>
                    <td class="px-4 py-3 text-sm">
                        ${formattedDate}<br>${formattedTime}
                    </td>
                    <td class="px-4 py-3 text-xs">
                        <span class="px-2 py-1 font-semibold leading-tight ${statusClass} ${statusBg} rounded-full">
                            ${order.status.charAt(0).toUpperCase() + order.status.slice(1)}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-sm">
                        <button class="view-order-btn px-2 py-1 text-xs text-white bg-purple-600 rounded-md hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-opacity-50" data-id="${order.id}">
                            View Details
                        </button>
                    </td>
                </tr>
            `;
        });
        
        ordersTableBody.innerHTML = html;
        
        // Update pagination info
        paginationInfo.textContent = `${startIndex + 1}-${endIndex} of ${filteredOrders.length}`;
        currentPageSpan.textContent = currentPage;
        
        // Enable/disable pagination buttons
        prevPageBtn.disabled = currentPage === 1;
        nextPageBtn.disabled = endIndex >= filteredOrders.length;
        
        prevPageBtn.classList.toggle('opacity-50', currentPage === 1);
        nextPageBtn.classList.toggle('opacity-50', endIndex >= filteredOrders.length);
        
        // Add event listeners to view buttons
        document.querySelectorAll('.view-order-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const id = parseInt(e.target.dataset.id);
                showOrderDetail(id);
            });
        });
    }
    
    function showOrderDetail(id) {
        const order = orders.find(order => order.id === id);
        if (!order) return;
        
        // Store current order ID
        currentOrderId = id;
        
        // Set status select value
        orderStatusSelect.value = order.status;
        
        // Format order date and time
        const orderDate = new Date(order.order_time);
        const formattedDate = orderDate.toLocaleDateString();
        const formattedTime = orderDate.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
        
        // Generate items HTML
        let itemsHtml = '';
        order.items.forEach(item => {
            itemsHtml += `
                <div class="flex justify-between py-2">
                    <span>${item.name} x${item.quantity}</span>
                    <span>$${(item.price).toFixed(2)}</span>
                </div>
            `;
        });
        
        // Generate order detail HTML
        const html = `
            <div class="mb-4">
                <h4 class="text-sm font-medium text-gray-600 dark:text-gray-400">Order #${order.id}</h4>
                <p class="text-lg font-semibold text-gray-800 dark:text-gray-200">${formattedDate} at ${formattedTime}</p>
            </div>
            
            <div class="mb-4">
                <h4 class="text-sm font-medium text-gray-600 dark:text-gray-400">Customer</h4>
                <p class="text-gray-800 dark:text-gray-200">${order.user_name} (${order.user_type})</p>
            </div>
            
            <div class="mb-4">
                <h4 class="text-sm font-medium text-gray-600 dark:text-gray-400">Items</h4>
                <div class="mt-2 border-t border-b dark:border-gray-700 py-2">
                    ${itemsHtml}
                </div>
                <div class="flex justify-between font-semibold mt-2">
                    <span>Total</span>
                    <span>$${order.total.toFixed(2)}</span>
                </div>
            </div>
            
            <div class="mb-4">
                <h4 class="text-sm font-medium text-gray-600 dark:text-gray-400">Status</h4>
                <p class="text-gray-800 dark:text-gray-200 capitalize">${order.status}</p>
            </div>
        `;
        
        orderDetailContent.innerHTML = html;
        
        // Show modal
        orderDetailModal.classList.remove('hidden');
    }
    
    function closeOrderDetail() {
        orderDetailModal.classList.add('hidden');
        currentOrderId = null;
    }
    
    function updateOrderStatus() {
        if (!currentOrderId) return;
        
        const newStatus = orderStatusSelect.value;
        
        // In a real application, this would be an AJAX call to update the status
        // For now, we'll just update our local array
        const orderIndex = orders.findIndex(order => order.id === currentOrderId);
        if (orderIndex !== -1) {
            orders[orderIndex].status = newStatus;
        }
        
        // Close modal and refresh list
        closeOrderDetail();
        filterOrders();
        
        // Show success message (in a real app)
        alert('Order status updated successfully!');
    }
    
    function goToPreviousPage() {
        if (currentPage > 1) {
            currentPage--;
            renderOrders();
        }
    }
    
    function goToNextPage() {
        const maxPage = Math.ceil(filteredOrders.length / ordersPerPage);
        if (currentPage < maxPage) {
            currentPage++;
            renderOrders();
        }
    }
    
    function exportOrders() {
        // In a real application, this would generate a CSV or Excel file
        // For now, we'll just show an alert
        alert('Orders exported successfully!');
    }
});
</script>

<?php include __DIR__ . '/../../includes/footer.php'; ?> 