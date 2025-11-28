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
        Canteen Inventory Management
    </h2>

    <!-- Inventory Actions -->
    <div class="flex justify-between items-center mb-6">
        <div class="flex space-x-4">
            <button id="addItemBtn" class="px-4 py-2 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">
                <i class="fas fa-plus mr-2"></i> Add New Item
            </button>
            <button id="exportInventoryBtn" class="px-4 py-2 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-green-600 border border-transparent rounded-lg active:bg-green-600 hover:bg-green-700 focus:outline-none focus:shadow-outline-green">
                <i class="fas fa-file-export mr-2"></i> Export Inventory
            </button>
        </div>
        <div class="relative w-64">
            <input id="inventorySearch" class="block w-full pl-10 pr-4 py-2 text-sm text-gray-700 border rounded-lg focus:border-purple-400 focus:outline-none focus:shadow-outline-purple" placeholder="Search inventory..." type="text">
            <div class="absolute inset-y-0 left-0 flex items-center pl-3">
                <i class="fas fa-search text-gray-400"></i>
            </div>
        </div>
    </div>

    <!-- Inventory Categories -->
    <div class="mb-6">
        <div class="flex space-x-2 overflow-x-auto pb-2">
            <button class="category-btn px-4 py-2 text-sm font-medium rounded-full bg-purple-600 text-white">All Items</button>
            <button class="category-btn px-4 py-2 text-sm font-medium rounded-full bg-gray-200 text-gray-700 hover:bg-gray-300">Vegetables</button>
            <button class="category-btn px-4 py-2 text-sm font-medium rounded-full bg-gray-200 text-gray-700 hover:bg-gray-300">Fruits</button>
            <button class="category-btn px-4 py-2 text-sm font-medium rounded-full bg-gray-200 text-gray-700 hover:bg-gray-300">Dairy</button>
            <button class="category-btn px-4 py-2 text-sm font-medium rounded-full bg-gray-200 text-gray-700 hover:bg-gray-300">Grains</button>
            <button class="category-btn px-4 py-2 text-sm font-medium rounded-full bg-gray-200 text-gray-700 hover:bg-gray-300">Meat</button>
            <button class="category-btn px-4 py-2 text-sm font-medium rounded-full bg-gray-200 text-gray-700 hover:bg-gray-300">Beverages</button>
            <button class="category-btn px-4 py-2 text-sm font-medium rounded-full bg-gray-200 text-gray-700 hover:bg-gray-300">Spices</button>
            <button class="category-btn px-4 py-2 text-sm font-medium rounded-full bg-gray-200 text-gray-700 hover:bg-gray-300">Snacks</button>
            <button class="category-btn px-4 py-2 text-sm font-medium rounded-full bg-gray-200 text-gray-700 hover:bg-gray-300">Disposables</button>
        </div>
    </div>

    <!-- Inventory Table -->
    <div class="w-full overflow-hidden rounded-lg shadow-xs mb-8">
        <div class="w-full overflow-x-auto">
            <table class="w-full whitespace-no-wrap">
                <thead>
                    <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">
                        <th class="px-4 py-3">Item Name</th>
                        <th class="px-4 py-3">Category</th>
                        <th class="px-4 py-3">Quantity</th>
                        <th class="px-4 py-3">Unit</th>
                        <th class="px-4 py-3">Reorder Level</th>
                        <th class="px-4 py-3">Last Updated</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800" id="inventoryTable">
                    <!-- Sample Data - Will be replaced with dynamic data -->
                    <tr class="text-gray-700 dark:text-gray-400">
                        <td class="px-4 py-3">
                            <div class="flex items-center text-sm">
                                <div>
                                    <p class="font-semibold">Rice</p>
                                    <p class="text-xs text-gray-600 dark:text-gray-400">Basmati Long Grain</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-sm">Grains</td>
                        <td class="px-4 py-3 text-sm">25</td>
                        <td class="px-4 py-3 text-sm">kg</td>
                        <td class="px-4 py-3 text-sm">10</td>
                        <td class="px-4 py-3 text-sm">2023-05-10</td>
                        <td class="px-4 py-3 text-xs">
                            <span class="px-2 py-1 font-semibold leading-tight text-green-700 bg-green-100 rounded-full dark:bg-green-700 dark:text-green-100">
                                In Stock
                            </span>
                        </td>
                        <td class="px-4 py-3 text-sm">
                            <div class="flex items-center space-x-4">
                                <button class="flex items-center justify-between px-2 py-2 text-sm font-medium leading-5 text-purple-600 rounded-lg dark:text-gray-400 focus:outline-none focus:shadow-outline-gray" aria-label="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="flex items-center justify-between px-2 py-2 text-sm font-medium leading-5 text-purple-600 rounded-lg dark:text-gray-400 focus:outline-none focus:shadow-outline-gray" aria-label="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr class="text-gray-700 dark:text-gray-400">
                        <td class="px-4 py-3">
                            <div class="flex items-center text-sm">
                                <div>
                                    <p class="font-semibold">Potatoes</p>
                                    <p class="text-xs text-gray-600 dark:text-gray-400">Fresh</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-sm">Vegetables</td>
                        <td class="px-4 py-3 text-sm">8</td>
                        <td class="px-4 py-3 text-sm">kg</td>
                        <td class="px-4 py-3 text-sm">15</td>
                        <td class="px-4 py-3 text-sm">2023-05-12</td>
                        <td class="px-4 py-3 text-xs">
                            <span class="px-2 py-1 font-semibold leading-tight text-red-700 bg-red-100 rounded-full dark:bg-red-700 dark:text-red-100">
                                Low Stock
                            </span>
                        </td>
                        <td class="px-4 py-3 text-sm">
                            <div class="flex items-center space-x-4">
                                <button class="flex items-center justify-between px-2 py-2 text-sm font-medium leading-5 text-purple-600 rounded-lg dark:text-gray-400 focus:outline-none focus:shadow-outline-gray" aria-label="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="flex items-center justify-between px-2 py-2 text-sm font-medium leading-5 text-purple-600 rounded-lg dark:text-gray-400 focus:outline-none focus:shadow-outline-gray" aria-label="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr class="text-gray-700 dark:text-gray-400">
                        <td class="px-4 py-3">
                            <div class="flex items-center text-sm">
                                <div>
                                    <p class="font-semibold">Milk</p>
                                    <p class="text-xs text-gray-600 dark:text-gray-400">Full Fat</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-sm">Dairy</td>
                        <td class="px-4 py-3 text-sm">20</td>
                        <td class="px-4 py-3 text-sm">liter</td>
                        <td class="px-4 py-3 text-sm">10</td>
                        <td class="px-4 py-3 text-sm">2023-05-13</td>
                        <td class="px-4 py-3 text-xs">
                            <span class="px-2 py-1 font-semibold leading-tight text-green-700 bg-green-100 rounded-full dark:bg-green-700 dark:text-green-100">
                                In Stock
                            </span>
                        </td>
                        <td class="px-4 py-3 text-sm">
                            <div class="flex items-center space-x-4">
                                <button class="flex items-center justify-between px-2 py-2 text-sm font-medium leading-5 text-purple-600 rounded-lg dark:text-gray-400 focus:outline-none focus:shadow-outline-gray" aria-label="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="flex items-center justify-between px-2 py-2 text-sm font-medium leading-5 text-purple-600 rounded-lg dark:text-gray-400 focus:outline-none focus:shadow-outline-gray" aria-label="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="grid px-4 py-3 text-xs font-semibold tracking-wide text-gray-500 uppercase border-t dark:border-gray-700 bg-gray-50 sm:grid-cols-9 dark:text-gray-400 dark:bg-gray-800">
            <span class="flex items-center col-span-3">
                Showing 1-3 of 50
            </span>
            <span class="col-span-2"></span>
            <!-- Pagination -->
            <span class="flex col-span-4 mt-2 sm:mt-auto sm:justify-end">
                <nav aria-label="Table navigation">
                    <ul class="inline-flex items-center">
                        <li>
                            <button class="px-3 py-1 rounded-md rounded-l-lg focus:outline-none focus:shadow-outline-purple" aria-label="Previous">
                                <i class="fas fa-chevron-left"></i>
                            </button>
                        </li>
                        <li>
                            <button class="px-3 py-1 text-white transition-colors duration-150 bg-purple-600 rounded-md focus:outline-none focus:shadow-outline-purple">1</button>
                        </li>
                        <li>
                            <button class="px-3 py-1 rounded-md focus:outline-none focus:shadow-outline-purple">2</button>
                        </li>
                        <li>
                            <button class="px-3 py-1 rounded-md focus:outline-none focus:shadow-outline-purple">3</button>
                        </li>
                        <li>
                            <button class="px-3 py-1 rounded-md rounded-r-lg focus:outline-none focus:shadow-outline-purple" aria-label="Next">
                                <i class="fas fa-chevron-right"></i>
                            </button>
                        </li>
                    </ul>
                </nav>
            </span>
        </div>
    </div>

    <!-- Add/Edit Item Modal -->
    <div id="itemModal" class="fixed inset-0 z-30 hidden items-end bg-black bg-opacity-50 sm:items-center sm:justify-center">
        <div class="w-full px-6 py-4 overflow-hidden bg-white rounded-t-lg dark:bg-gray-800 sm:rounded-lg sm:m-4 sm:max-w-xl" role="dialog" id="itemModalDialog">
            <header class="flex justify-between">
                <h2 class="text-xl font-medium text-gray-700 dark:text-gray-300" id="modalTitle">
                    Add New Inventory Item
                </h2>
                <button class="inline-flex items-center justify-center w-6 h-6 text-gray-400 transition-colors duration-150 rounded dark:hover:text-gray-200 hover:text-gray-700" aria-label="close" id="closeModal">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20" role="img" aria-hidden="true">
                        <path d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" fill-rule="evenodd"></path>
                    </svg>
                </button>
            </header>
            <div class="mt-4 mb-6">
                <!-- Form Fields -->
                <form id="itemForm">
                    <input type="hidden" id="itemId" value="">
                    <div class="grid gap-6 mb-4 md:grid-cols-2">
                        <div>
                            <label class="block text-sm text-gray-700 dark:text-gray-400 mb-2" for="itemName">
                                Item Name
                            </label>
                            <input class="block w-full px-4 py-2 text-sm border rounded-lg bg-gray-50 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:bg-gray-700 dark:border-gray-600 dark:text-gray-300" id="itemName" type="text" placeholder="Item name" required>
                        </div>
                        <div>
                            <label class="block text-sm text-gray-700 dark:text-gray-400 mb-2" for="itemCategory">
                                Category
                            </label>
                            <select class="block w-full px-4 py-2 text-sm border rounded-lg bg-gray-50 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:bg-gray-700 dark:border-gray-600 dark:text-gray-300" id="itemCategory" required>
                                <option value="">Select category</option>
                                <option value="Vegetables">Vegetables</option>
                                <option value="Fruits">Fruits</option>
                                <option value="Dairy">Dairy</option>
                                <option value="Grains">Grains</option>
                                <option value="Meat">Meat</option>
                                <option value="Beverages">Beverages</option>
                                <option value="Spices">Spices</option>
                                <option value="Snacks">Snacks</option>
                                <option value="Disposables">Disposables</option>
                            </select>
                        </div>
                    </div>
                    <div class="grid gap-6 mb-4 md:grid-cols-3">
                        <div>
                            <label class="block text-sm text-gray-700 dark:text-gray-400 mb-2" for="itemQuantity">
                                Quantity
                            </label>
                            <input class="block w-full px-4 py-2 text-sm border rounded-lg bg-gray-50 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:bg-gray-700 dark:border-gray-600 dark:text-gray-300" id="itemQuantity" type="number" min="0" step="0.01" placeholder="0" required>
                        </div>
                        <div>
                            <label class="block text-sm text-gray-700 dark:text-gray-400 mb-2" for="itemUnit">
                                Unit
                            </label>
                            <select class="block w-full px-4 py-2 text-sm border rounded-lg bg-gray-50 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:bg-gray-700 dark:border-gray-600 dark:text-gray-300" id="itemUnit" required>
                                <option value="">Select unit</option>
                                <option value="kg">Kilogram (kg)</option>
                                <option value="g">Gram (g)</option>
                                <option value="liter">Liter (L)</option>
                                <option value="ml">Milliliter (ml)</option>
                                <option value="pcs">Pieces (pcs)</option>
                                <option value="dozen">Dozen</option>
                                <option value="box">Box</option>
                                <option value="packet">Packet</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm text-gray-700 dark:text-gray-400 mb-2" for="itemReorderLevel">
                                Reorder Level
                            </label>
                            <input class="block w-full px-4 py-2 text-sm border rounded-lg bg-gray-50 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:bg-gray-700 dark:border-gray-600 dark:text-gray-300" id="itemReorderLevel" type="number" min="0" placeholder="0" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm text-gray-700 dark:text-gray-400 mb-2" for="itemDescription">
                            Description
                        </label>
                        <textarea class="block w-full px-4 py-2 text-sm border rounded-lg bg-gray-50 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:bg-gray-700 dark:border-gray-600 dark:text-gray-300" id="itemDescription" rows="3" placeholder="Item description"></textarea>
                    </div>
                    <div class="flex justify-end">
                        <button type="button" id="cancelItemBtn" class="px-4 py-2 mr-2 text-sm font-medium leading-5 text-gray-700 transition-colors duration-150 border border-gray-300 rounded-lg dark:text-gray-400 active:bg-gray-100 hover:bg-gray-50 focus:outline-none focus:shadow-outline-gray">
                            Cancel
                        </button>
                        <button type="submit" class="px-4 py-2 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">
                            Save Item
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Modal functionality
    const itemModal = document.getElementById('itemModal');
    const addItemBtn = document.getElementById('addItemBtn');
    const closeModal = document.getElementById('closeModal');
    const cancelItemBtn = document.getElementById('cancelItemBtn');
    
    // Open modal
    addItemBtn.addEventListener('click', function() {
        document.getElementById('modalTitle').textContent = 'Add New Inventory Item';
        document.getElementById('itemForm').reset();
        document.getElementById('itemId').value = '';
        itemModal.classList.remove('hidden');
        itemModal.classList.add('flex');
    });
    
    // Close modal
    function closeModalFunc() {
        itemModal.classList.add('hidden');
        itemModal.classList.remove('flex');
    }
    
    closeModal.addEventListener('click', closeModalFunc);
    cancelItemBtn.addEventListener('click', closeModalFunc);
    
    // Close modal when clicking outside
    itemModal.addEventListener('click', function(e) {
        if (e.target === itemModal) {
            closeModalFunc();
        }
    });
    
    // Form submission
    document.getElementById('itemForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Here you would normally send data to server
        // For now, just close the modal
        alert('Item saved successfully!');
        closeModalFunc();
    });
    
    // Category buttons
    const categoryBtns = document.querySelectorAll('.category-btn');
    categoryBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            categoryBtns.forEach(b => {
                b.classList.remove('bg-purple-600', 'text-white');
                b.classList.add('bg-gray-200', 'text-gray-700');
            });
            this.classList.remove('bg-gray-200', 'text-gray-700');
            this.classList.add('bg-purple-600', 'text-white');
            
            // Filter table based on category
            // This would normally filter the data
        });
    });
    
    // Search functionality
    document.getElementById('inventorySearch').addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        // Filter table based on search term
        // This would normally filter the data
    });
});
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?> 