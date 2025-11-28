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

// Get menu categories for filter
$categories = [];
$category_query = "SELECT DISTINCT category FROM canteen_menu ORDER BY category";
$category_result = $conn->query($category_query);
if ($category_result && $category_result->num_rows > 0) {
    while ($row = $category_result->fetch_assoc()) {
        $categories[] = $row['category'];
    }
}

// Default categories if none exist yet
if (empty($categories)) {
    $categories = ['Breakfast', 'Lunch', 'Dinner', 'Snacks', 'Beverages'];
}
?>

<div class="container px-6 mx-auto grid">
    <div class="flex justify-between items-center my-6">
        <h2 class="text-2xl font-semibold text-gray-700 dark:text-gray-200">
            Menu Management
        </h2>
        <button id="addMenuItemBtn" class="flex items-center justify-between px-4 py-2 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">
            <svg class="w-5 h-5 mr-2 -ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
            </svg>
            <span>Add Menu Item</span>
        </button>
    </div>

    <!-- Filter and Search -->
    <div class="flex flex-col md:flex-row justify-between mb-6 space-y-4 md:space-y-0">
        <div class="flex flex-col md:flex-row space-y-4 md:space-y-0 md:space-x-4">
            <div class="relative">
                <select id="categoryFilter" class="block w-full mt-1 text-sm dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= htmlspecialchars($category) ?>"><?= htmlspecialchars($category) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="relative">
                <select id="availabilityFilter" class="block w-full mt-1 text-sm dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray">
                    <option value="">All Items</option>
                    <option value="1">Available</option>
                    <option value="0">Not Available</option>
                </select>
            </div>
        </div>
        <div class="relative w-full max-w-md md:max-w-xs">
            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                <svg class="w-5 h-5 text-gray-500 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </div>
            <input type="text" id="searchInput" class="block w-full pl-10 mt-1 text-sm text-black dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray form-input" placeholder="Search menu items...">
        </div>
    </div>

    <!-- Menu Items Grid -->
    <div class="grid gap-6 mb-8 md:grid-cols-2 xl:grid-cols-3" id="menuItemsContainer">
        <div class="flex justify-center items-center p-8 h-32">
            <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-purple-600"></div>
            <span class="ml-2 text-gray-600 dark:text-gray-400">Loading menu items...</span>
        </div>
    </div>

    <!-- Add/Edit Menu Item Modal -->
    <div id="menuItemModal" class="fixed inset-0 z-30 hidden overflow-y-auto">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 transition-opacity" aria-hidden="true">
                <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
            </div>

            <!-- Modal content -->
            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full dark:bg-gray-800">
                <form id="menuItemForm" class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-200 mb-4" id="modalTitle">Add Menu Item</h3>
                    
                    <input type="hidden" id="menuItemId" name="id">
                    
                    <div class="mb-4">
                        <label for="itemName" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Item Name</label>
                        <input type="text" id="itemName" name="item_name" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring focus:ring-purple-200 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    </div>
                    
                    <div class="mb-4">
                        <label for="category" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Category</label>
                        <select id="category" name="category" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring focus:ring-purple-200 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            <?php foreach ($categories as $category): ?>
                                <option value="<?= htmlspecialchars($category) ?>"><?= htmlspecialchars($category) ?></option>
                            <?php endforeach; ?>
                            <option value="custom">Add New Category...</option>
                        </select>
                    </div>
                    
                    <div id="customCategoryDiv" class="mb-4 hidden">
                        <label for="customCategory" class="block text-sm font-medium text-gray-700 dark:text-gray-300">New Category Name</label>
                        <input type="text" id="customCategory" name="custom_category" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring focus:ring-purple-200 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    </div>
                    
                    <div class="mb-4">
                        <label for="price" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Price</label>
                        <div class="mt-1 relative rounded-md shadow-sm">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <span class="text-gray-500 sm:text-sm">$</span>
                            </div>
                            <input type="number" id="price" name="price" required min="0" step="0.01" class="pl-7 block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring focus:ring-purple-200 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Description</label>
                        <textarea id="description" name="description" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring focus:ring-purple-200 dark:bg-gray-700 dark:border-gray-600 dark:text-white"></textarea>
                    </div>
                    
                    <div class="mb-4">
                        <label for="menuDate" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Date Available</label>
                        <input type="date" id="menuDate" name="date" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring focus:ring-purple-200 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    </div>
                    
                    <div class="mb-4">
                        <label class="flex items-center">
                            <input type="checkbox" id="available" name="available" checked class="rounded border-gray-300 text-purple-600 shadow-sm focus:border-purple-500 focus:ring focus:ring-purple-200 focus:ring-opacity-50 dark:bg-gray-700 dark:border-gray-600">
                            <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Available</span>
                        </label>
                    </div>
                    
                    <div class="mb-4">
                        <label for="imageUpload" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Item Image</label>
                        <input type="file" id="imageUpload" name="image" accept="image/*" class="mt-1 block w-full text-sm text-gray-700 dark:text-gray-300">
                        <div id="imagePreviewContainer" class="mt-2 hidden">
                            <img id="imagePreview" class="h-32 w-32 object-cover rounded" src="" alt="Menu item preview">
                            <button type="button" id="removeImageBtn" class="mt-1 text-sm text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300">Remove image</button>
                        </div>
                    </div>
                    
                    <div class="mt-5 sm:mt-6 flex justify-end space-x-2">
                        <button type="button" id="cancelBtn" class="inline-flex justify-center px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 border border-transparent rounded-md hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600">
                            Cancel
                        </button>
                        <button type="submit" class="inline-flex justify-center px-4 py-2 text-sm font-medium text-white bg-purple-600 border border-transparent rounded-md hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500">
                            Save
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="fixed inset-0 z-30 hidden overflow-y-auto">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 transition-opacity" aria-hidden="true">
                <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
            </div>

            <!-- Modal content -->
            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full dark:bg-gray-800">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-200 mb-4">Confirm Delete</h3>
                    <p class="text-gray-700 dark:text-gray-300 mb-4">Are you sure you want to delete this menu item? This action cannot be undone.</p>
                    
                    <div class="mt-5 sm:mt-6 flex justify-end space-x-2">
                        <button type="button" id="cancelDeleteBtn" class="inline-flex justify-center px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 border border-transparent rounded-md hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600">
                            Cancel
                        </button>
                        <button type="button" id="confirmDeleteBtn" class="inline-flex justify-center px-4 py-2 text-sm font-medium text-white bg-red-600 border border-transparent rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                            Delete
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
    let menuItems = [];
    let currentItemId = null;
    
    // DOM elements
    const menuItemsContainer = document.getElementById('menuItemsContainer');
    const menuItemModal = document.getElementById('menuItemModal');
    const deleteModal = document.getElementById('deleteModal');
    const menuItemForm = document.getElementById('menuItemForm');
    const addMenuItemBtn = document.getElementById('addMenuItemBtn');
    const cancelBtn = document.getElementById('cancelBtn');
    const categorySelect = document.getElementById('category');
    const customCategoryDiv = document.getElementById('customCategoryDiv');
    const imageUpload = document.getElementById('imageUpload');
    const imagePreview = document.getElementById('imagePreview');
    const imagePreviewContainer = document.getElementById('imagePreviewContainer');
    const removeImageBtn = document.getElementById('removeImageBtn');
    const cancelDeleteBtn = document.getElementById('cancelDeleteBtn');
    const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
    const categoryFilter = document.getElementById('categoryFilter');
    const availabilityFilter = document.getElementById('availabilityFilter');
    const searchInput = document.getElementById('searchInput');
    
    // Fetch menu items
    fetchMenuItems();
    
    // Event listeners
    addMenuItemBtn.addEventListener('click', showAddModal);
    cancelBtn.addEventListener('click', closeModal);
    menuItemForm.addEventListener('submit', saveMenuItem);
    categorySelect.addEventListener('change', toggleCustomCategory);
    imageUpload.addEventListener('change', handleImageUpload);
    removeImageBtn.addEventListener('click', removeImage);
    cancelDeleteBtn.addEventListener('click', closeDeleteModal);
    confirmDeleteBtn.addEventListener('click', deleteMenuItem);
    categoryFilter.addEventListener('change', filterMenuItems);
    availabilityFilter.addEventListener('change', filterMenuItems);
    searchInput.addEventListener('input', filterMenuItems);
    
    // Functions
    function fetchMenuItems() {
        // In a real application, this would be an AJAX call to the server
        // For now, we'll use mock data
        setTimeout(() => {
            menuItems = [
                { id: 1, item_name: 'Chicken Sandwich', category: 'Lunch', price: 5.99, description: 'Grilled chicken with lettuce and mayo', date: '2023-06-18', available: 1, image: 'https://via.placeholder.com/150' },
                { id: 2, item_name: 'Vegetable Salad', category: 'Lunch', price: 4.50, description: 'Fresh mixed vegetables with vinaigrette', date: '2023-06-18', available: 1, image: 'https://via.placeholder.com/150' },
                { id: 3, item_name: 'Beef Burger', category: 'Lunch', price: 6.99, description: 'Juicy beef patty with cheese and pickles', date: '2023-06-18', available: 1, image: 'https://via.placeholder.com/150' },
                { id: 4, item_name: 'Pancakes', category: 'Breakfast', price: 3.99, description: 'Fluffy pancakes with maple syrup', date: '2023-06-18', available: 1, image: 'https://via.placeholder.com/150' },
                { id: 5, item_name: 'Fruit Smoothie', category: 'Beverages', price: 2.99, description: 'Blended fruits with yogurt', date: '2023-06-18', available: 0, image: 'https://via.placeholder.com/150' },
                { id: 6, item_name: 'Pasta Primavera', category: 'Dinner', price: 7.50, description: 'Pasta with seasonal vegetables', date: '2023-06-18', available: 1, image: 'https://via.placeholder.com/150' }
            ];
            renderMenuItems(menuItems);
        }, 1000);
    }
    
    function renderMenuItems(items) {
        if (items.length === 0) {
            menuItemsContainer.innerHTML = `
                <div class="col-span-full flex justify-center items-center p-8">
                    <p class="text-gray-600 dark:text-gray-400">No menu items found.</p>
                </div>
            `;
            return;
        }
        
        let html = '';
        items.forEach(item => {
            html += `
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xs overflow-hidden" data-id="${item.id}" data-category="${item.category}" data-available="${item.available}">
                    <div class="relative">
                        <img class="h-48 w-full object-cover" src="${item.image || 'https://via.placeholder.com/300x150?text=No+Image'}" alt="${item.item_name}">
                        <div class="absolute top-0 right-0 mt-2 mr-2">
                            ${item.available ? 
                                '<span class="px-2 py-1 text-xs font-semibold leading-tight text-green-700 bg-green-100 rounded-full dark:bg-green-700 dark:text-green-100">Available</span>' : 
                                '<span class="px-2 py-1 text-xs font-semibold leading-tight text-red-700 bg-red-100 rounded-full dark:bg-red-700 dark:text-red-100">Not Available</span>'
                            }
                        </div>
                    </div>
                    <div class="p-4">
                        <div class="flex justify-between items-start">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">${item.item_name}</h3>
                                <p class="text-sm text-gray-600 dark:text-gray-400">${item.category}</p>
                            </div>
                            <p class="text-lg font-bold text-purple-600 dark:text-purple-400">$${item.price.toFixed(2)}</p>
                        </div>
                        <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">${item.description || 'No description available'}</p>
                        <div class="mt-4 flex justify-end space-x-2">
                            <button class="edit-btn px-3 py-1 text-sm text-white bg-blue-500 rounded-md hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50" data-id="${item.id}">
                                Edit
                            </button>
                            <button class="delete-btn px-3 py-1 text-sm text-white bg-red-500 rounded-md hover:bg-red-600 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-opacity-50" data-id="${item.id}">
                                Delete
                            </button>
                        </div>
                    </div>
                </div>
            `;
        });
        
        menuItemsContainer.innerHTML = html;
        
        // Add event listeners to edit and delete buttons
        document.querySelectorAll('.edit-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const id = parseInt(e.target.dataset.id);
                showEditModal(id);
            });
        });
        
        document.querySelectorAll('.delete-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const id = parseInt(e.target.dataset.id);
                showDeleteModal(id);
            });
        });
    }
    
    function filterMenuItems() {
        const category = categoryFilter.value.toLowerCase();
        const availability = availabilityFilter.value;
        const searchTerm = searchInput.value.toLowerCase();
        
        const filteredItems = menuItems.filter(item => {
            const matchesCategory = !category || item.category.toLowerCase() === category;
            const matchesAvailability = availability === '' || item.available.toString() === availability;
            const matchesSearch = !searchTerm || 
                item.item_name.toLowerCase().includes(searchTerm) || 
                item.description.toLowerCase().includes(searchTerm);
                
            return matchesCategory && matchesAvailability && matchesSearch;
        });
        
        renderMenuItems(filteredItems);
    }
    
    function showAddModal() {
        // Reset form
        menuItemForm.reset();
        document.getElementById('menuItemId').value = '';
        document.getElementById('modalTitle').textContent = 'Add Menu Item';
        
        // Set default date to today
        const today = new Date().toISOString().split('T')[0];
        document.getElementById('menuDate').value = today;
        
        // Hide image preview
        imagePreviewContainer.classList.add('hidden');
        
        // Show modal
        menuItemModal.classList.remove('hidden');
    }
    
    function showEditModal(id) {
        const item = menuItems.find(item => item.id === id);
        if (!item) return;
        
        // Set form values
        document.getElementById('menuItemId').value = item.id;
        document.getElementById('itemName').value = item.item_name;
        document.getElementById('category').value = item.category;
        document.getElementById('price').value = item.price;
        document.getElementById('description').value = item.description || '';
        document.getElementById('menuDate').value = item.date;
        document.getElementById('available').checked = item.available === 1;
        
        // Show image preview if available
        if (item.image) {
            imagePreview.src = item.image;
            imagePreviewContainer.classList.remove('hidden');
        } else {
            imagePreviewContainer.classList.add('hidden');
        }
        
        // Update modal title
        document.getElementById('modalTitle').textContent = 'Edit Menu Item';
        
        // Show modal
        menuItemModal.classList.remove('hidden');
        
        // Store current item ID
        currentItemId = id;
    }
    
    function closeModal() {
        menuItemModal.classList.add('hidden');
        currentItemId = null;
    }
    
    function showDeleteModal(id) {
        const item = menuItems.find(item => item.id === id);
        if (!item) return;
        
        // Store current item ID
        currentItemId = id;
        
        // Show modal
        deleteModal.classList.remove('hidden');
    }
    
    function closeDeleteModal() {
        deleteModal.classList.add('hidden');
        currentItemId = null;
    }
    
    function saveMenuItem(e) {
        e.preventDefault();
        
        // Get form data
        const formData = new FormData(menuItemForm);
        const id = formData.get('id') ? parseInt(formData.get('id')) : null;
        const itemName = formData.get('item_name');
        const category = formData.get('category') === 'custom' ? formData.get('custom_category') : formData.get('category');
        const price = parseFloat(formData.get('price'));
        const description = formData.get('description');
        const date = formData.get('date');
        const available = formData.get('available') ? 1 : 0;
        
        // In a real application, this would be an AJAX call to save the data
        // For now, we'll just update our local array
        
        if (id) {
            // Update existing item
            const index = menuItems.findIndex(item => item.id === id);
            if (index !== -1) {
                menuItems[index] = {
                    ...menuItems[index],
                    item_name: itemName,
                    category: category,
                    price: price,
                    description: description,
                    date: date,
                    available: available
                };
            }
        } else {
            // Add new item
            const newId = menuItems.length > 0 ? Math.max(...menuItems.map(item => item.id)) + 1 : 1;
            menuItems.push({
                id: newId,
                item_name: itemName,
                category: category,
                price: price,
                description: description,
                date: date,
                available: available,
                image: 'https://via.placeholder.com/150'  // Default image for new items
            });
        }
        
        // Close modal and refresh list
        closeModal();
        renderMenuItems(menuItems);
        
        // Show success message (in a real app)
        alert(id ? 'Menu item updated successfully!' : 'Menu item added successfully!');
    }
    
    function deleteMenuItem() {
        if (!currentItemId) return;
        
        // In a real application, this would be an AJAX call to delete the item
        // For now, we'll just update our local array
        menuItems = menuItems.filter(item => item.id !== currentItemId);
        
        // Close modal and refresh list
        closeDeleteModal();
        renderMenuItems(menuItems);
        
        // Show success message (in a real app)
        alert('Menu item deleted successfully!');
    }
    
    function toggleCustomCategory() {
        if (categorySelect.value === 'custom') {
            customCategoryDiv.classList.remove('hidden');
            document.getElementById('customCategory').setAttribute('required', 'required');
        } else {
            customCategoryDiv.classList.add('hidden');
            document.getElementById('customCategory').removeAttribute('required');
        }
    }
    
    function handleImageUpload(e) {
        const file = e.target.files[0];
        if (!file) return;
        
        // In a real application, this would upload the file to the server
        // For now, we'll just show a preview
        const reader = new FileReader();
        reader.onload = function(event) {
            imagePreview.src = event.target.result;
            imagePreviewContainer.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    }
    
    function removeImage() {
        imageUpload.value = '';
        imagePreviewContainer.classList.add('hidden');
    }
});
</script>

<?php include __DIR__ . '/../../includes/footer.php'; ?> 