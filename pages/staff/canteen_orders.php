<?php
require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/db.php';

// Check if user is staff
$is_staff = false;
$staff_roles = ['teacher', 'admin', 'principal', 'librarian', 'accountant', 'transport_officer', 'hostel_warden'];

foreach ($staff_roles as $role) {
    if (isset($_SESSION['user_roles'][$role])) {
        $is_staff = true;
        break;
    }
}

if (!$is_staff) {
    header("Location: ../dashboard.php?error=You do not have permission to access this page");
    exit;
}

// Get staff information
try {
    $stmt = $pdo->prepare("SELECT s.*, u.first_name, u.last_name, d.name as department_name 
                           FROM staff s 
                           JOIN users u ON s.user_id = u.id 
                           LEFT JOIN departments d ON s.department_id = d.id
                           WHERE s.user_id = :user_id");
    $stmt->execute([':user_id' => $_SESSION['user_id']]);
    $staff = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$staff) {
        // Create a basic staff record if it doesn't exist
        $staff = [
            'id' => 0,
            'first_name' => $_SESSION['first_name'],
            'last_name' => $_SESSION['last_name'],
            'department_name' => 'Not Assigned'
        ];
    }
} catch (PDOException $e) {
    $error_message = "Database error: " . $e->getMessage();
}

// Process order form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'place_order') {
    $menu_id = $_POST['menu_id'] ?? '';
    $quantity = $_POST['quantity'] ?? 1;
    $notes = $_POST['notes'] ?? '';
    
    // Validate inputs
    $errors = [];
    
    if (empty($menu_id)) {
        $errors[] = "Menu item is required";
    }
    
    if (!is_numeric($quantity) || $quantity < 1) {
        $errors[] = "Quantity must be at least 1";
    }
    
    if (empty($errors)) {
        try {
            // Get menu item price
            $stmt = $pdo->prepare("SELECT price FROM canteen_menu WHERE id = :menu_id");
            $stmt->execute([':menu_id' => $menu_id]);
            $menu_item = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$menu_item) {
                $errors[] = "Menu item not found";
            } else {
                $total_price = $menu_item['price'] * $quantity;
                
                // Insert order
                $stmt = $pdo->prepare("INSERT INTO canteen_orders (staff_id, menu_id, order_time, quantity, total_price, notes, status) 
                                      VALUES (:staff_id, :menu_id, NOW(), :quantity, :total_price, :notes, 'pending')");
                $stmt->execute([
                    ':staff_id' => $staff['id'],
                    ':menu_id' => $menu_id,
                    ':quantity' => $quantity,
                    ':total_price' => $total_price,
                    ':notes' => $notes
                ]);
                
                $success_message = "Your order has been placed successfully";
            }
        } catch (PDOException $e) {
            $error_message = "Database error: " . $e->getMessage();
        }
    } else {
        $error_message = implode(", ", $errors);
    }
}

// Get weekly menu
try {
    $stmt = $pdo->query("SELECT m.*, COUNT(o.id) as order_count 
                         FROM canteen_menu m
                         LEFT JOIN canteen_orders o ON m.id = o.menu_id
                         WHERE m.date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)
                         GROUP BY m.id
                         ORDER BY m.date, m.meal_time");
    $weekly_menu = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Group menu by date
    $menu_by_date = [];
    foreach ($weekly_menu as $item) {
        $date = $item['date'];
        if (!isset($menu_by_date[$date])) {
            $menu_by_date[$date] = [];
        }
        $menu_by_date[$date][] = $item;
    }
} catch (PDOException $e) {
    $weekly_menu = [];
    $menu_by_date = [];
    $error_message = "Could not fetch menu: " . $e->getMessage();
}

// Get staff orders
try {
    $stmt = $pdo->prepare("SELECT o.*, m.item_name, m.date, m.meal_time, m.price
                          FROM canteen_orders o
                          JOIN canteen_menu m ON o.menu_id = m.id
                          WHERE o.staff_id = :staff_id
                          ORDER BY o.order_time DESC
                          LIMIT 20");
    $stmt->execute([':staff_id' => $staff['id']]);
    $staff_orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $staff_orders = [];
    $error_message = "Could not fetch orders: " . $e->getMessage();
}
?>

<div class="container px-6 mx-auto grid">
    <h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">
        Canteen Menu & Orders
    </h2>
    
    <!-- Alert Messages -->
    <?php if (isset($success_message)): ?>
    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6" role="alert">
        <p><?php echo $success_message; ?></p>
    </div>
    <?php endif; ?>
    
    <?php if (isset($error_message)): ?>
    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6" role="alert">
        <p><?php echo $error_message; ?></p>
    </div>
    <?php endif; ?>
    
    <!-- Staff Info Card -->
    <div class="px-4 py-3 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800">
        <div class="flex items-center">
            <div class="p-3 mr-4 text-blue-500 bg-blue-100 rounded-full dark:text-blue-100 dark:bg-blue-500">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
            </div>
            <div>
                <p class="text-lg font-semibold text-gray-700 dark:text-gray-200">
                    <?php echo htmlspecialchars($staff['first_name'] . ' ' . $staff['last_name']); ?>
                </p>
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    <?php echo htmlspecialchars($staff['department_name']); ?>
                </p>
            </div>
        </div>
    </div>
    
    <div class="grid gap-6 mb-8 md:grid-cols-2">
        <!-- Weekly Menu -->
        <div class="min-w-0 p-4 bg-white rounded-lg shadow-xs dark:bg-gray-800">
            <h4 class="mb-4 font-semibold text-gray-800 dark:text-gray-300">
                Weekly Menu
            </h4>
            
            <?php if (count($menu_by_date) > 0): ?>
                <div class="accordion" id="menuAccordion">
                    <?php foreach ($menu_by_date as $date => $items): ?>
                    <div class="mb-4 border border-gray-200 rounded-lg overflow-hidden">
                        <h2 class="mb-0" id="heading<?php echo date('Ymd', strtotime($date)); ?>">
                            <button class="relative flex items-center w-full px-4 py-3 text-left bg-gray-50 dark:bg-gray-700 border-0 rounded-none transition focus:outline-none" 
                                    type="button" 
                                    data-toggle="collapse" 
                                    data-target="#collapse<?php echo date('Ymd', strtotime($date)); ?>" 
                                    aria-expanded="<?php echo date('Y-m-d') === $date ? 'true' : 'false'; ?>" 
                                    aria-controls="collapse<?php echo date('Ymd', strtotime($date)); ?>">
                                <span class="text-sm font-semibold text-gray-700 dark:text-gray-200">
                                    <?php echo date('l, F j', strtotime($date)); ?>
                                </span>
                                <svg class="absolute right-4 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                        </h2>
                        <div id="collapse<?php echo date('Ymd', strtotime($date)); ?>" 
                             class="collapse <?php echo date('Y-m-d') === $date ? 'show' : ''; ?>" 
                             aria-labelledby="heading<?php echo date('Ymd', strtotime($date)); ?>" 
                             data-parent="#menuAccordion">
                            <div class="px-4 py-3">
                                <?php 
                                $meal_times = ['breakfast', 'lunch', 'dinner'];
                                foreach ($meal_times as $meal_time): 
                                    $meal_items = array_filter($items, function($item) use ($meal_time) {
                                        return $item['meal_time'] === $meal_time;
                                    });
                                    if (count($meal_items) > 0):
                                ?>
                                <div class="mb-4">
                                    <h5 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                                        <?php echo ucfirst($meal_time); ?>
                                    </h5>
                                    <div class="grid gap-4 grid-cols-1 sm:grid-cols-2">
                                        <?php foreach ($meal_items as $item): ?>
                                        <div class="p-3 border border-gray-200 rounded-lg">
                                            <div class="flex justify-between items-center">
                                                <div>
                                                    <p class="font-medium text-gray-700 dark:text-gray-300">
                                                        <?php echo htmlspecialchars($item['item_name']); ?>
                                                    </p>
                                                    <p class="text-xs text-gray-500 dark:text-gray-400">
                                                        Price: $<?php echo number_format($item['price'], 2); ?>
                                                    </p>
                                                </div>
                                                <button type="button" 
                                                        class="order-btn px-3 py-1 text-xs font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-md active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple"
                                                        data-menu-id="<?php echo $item['id']; ?>"
                                                        data-item-name="<?php echo htmlspecialchars($item['item_name']); ?>"
                                                        data-price="<?php echo $item['price']; ?>"
                                                        data-date="<?php echo date('l, F j', strtotime($item['date'])); ?>"
                                                        data-meal-time="<?php echo ucfirst($item['meal_time']); ?>">
                                                    Order
                                                </button>
                                            </div>
                                        </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                                <?php endif; ?>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="text-gray-600 dark:text-gray-400">No menu items available for the upcoming week.</p>
            <?php endif; ?>
        </div>
        
        <!-- Recent Orders -->
        <div class="min-w-0 p-4 bg-white rounded-lg shadow-xs dark:bg-gray-800">
            <h4 class="mb-4 font-semibold text-gray-800 dark:text-gray-300">
                Your Recent Orders
            </h4>
            
            <?php if (count($staff_orders) > 0): ?>
                <div class="overflow-hidden overflow-x-auto">
                    <table class="w-full whitespace-no-wrap">
                        <thead>
                            <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">
                                <th class="px-4 py-3">Item</th>
                                <th class="px-4 py-3">Date</th>
                                <th class="px-4 py-3">Qty</th>
                                <th class="px-4 py-3">Total</th>
                                <th class="px-4 py-3">Status</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
                            <?php foreach ($staff_orders as $order): ?>
                            <tr class="text-gray-700 dark:text-gray-400">
                                <td class="px-4 py-3">
                                    <div>
                                        <p class="font-semibold"><?php echo htmlspecialchars($order['item_name']); ?></p>
                                        <p class="text-xs text-gray-600 dark:text-gray-400">
                                            <?php echo ucfirst($order['meal_time']) . ' - ' . date('M j', strtotime($order['date'])); ?>
                                        </p>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-sm">
                                    <?php echo date('M j, g:i A', strtotime($order['order_time'])); ?>
                                </td>
                                <td class="px-4 py-3 text-sm">
                                    <?php echo $order['quantity']; ?>
                                </td>
                                <td class="px-4 py-3 text-sm">
                                    $<?php echo number_format($order['total_price'], 2); ?>
                                </td>
                                <td class="px-4 py-3 text-sm">
                                    <?php if ($order['status'] === 'completed'): ?>
                                    <span class="px-2 py-1 font-semibold leading-tight text-green-700 bg-green-100 rounded-full dark:bg-green-700 dark:text-green-100">
                                        Completed
                                    </span>
                                    <?php elseif ($order['status'] === 'pending'): ?>
                                    <span class="px-2 py-1 font-semibold leading-tight text-orange-700 bg-orange-100 rounded-full dark:bg-orange-700 dark:text-orange-100">
                                        Pending
                                    </span>
                                    <?php elseif ($order['status'] === 'cancelled'): ?>
                                    <span class="px-2 py-1 font-semibold leading-tight text-red-700 bg-red-100 rounded-full dark:bg-red-700 dark:text-red-100">
                                        Cancelled
                                    </span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="text-gray-600 dark:text-gray-400">You haven't placed any orders yet.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Order Modal -->
<div x-data="{ isModalOpen: false, menuId: null, itemName: '', price: 0, date: '', mealTime: '' }"
     x-show="isModalOpen"
     x-on:open-order-modal.window="isModalOpen = true; menuId = $event.detail.menuId; itemName = $event.detail.itemName; price = $event.detail.price; date = $event.detail.date; mealTime = $event.detail.mealTime"
     x-on:keydown.escape.window="isModalOpen = false"
     x-transition:enter="transition ease-out duration-150"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-150"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     class="fixed inset-0 z-30 flex items-end bg-black bg-opacity-50 sm:items-center sm:justify-center"
     style="display: none;">
    
    <!-- Modal -->
    <div x-show="isModalOpen"
         x-transition:enter="transition ease-out duration-150"
         x-transition:enter-start="opacity-0 transform translate-y-1/2"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0 transform translate-y-1/2"
         @click.away="isModalOpen = false"
         @keydown.escape="isModalOpen = false"
         class="w-full px-6 py-4 overflow-hidden bg-white rounded-t-lg dark:bg-gray-800 sm:rounded-lg sm:m-4 sm:max-w-xl">
        
        <header class="flex justify-between">
            <h2 class="text-lg font-medium text-gray-700 dark:text-gray-400">
                Place Order
            </h2>
            <button @click="isModalOpen = false" class="inline-flex items-center justify-center w-6 h-6 text-gray-400 transition-colors duration-150 rounded dark:hover:text-gray-200 hover:text-gray-700">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" fill-rule="evenodd"></path>
                </svg>
            </button>
        </header>
        
        <form action="" method="POST">
            <input type="hidden" name="action" value="place_order">
            <input type="hidden" name="menu_id" x-bind:value="menuId">
            
            <div class="mt-4 mb-6">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Item
                    </label>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400" x-text="itemName"></p>
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Date & Meal
                    </label>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400" x-text="date + ' - ' + mealTime"></p>
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Price
                    </label>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400" x-text="'$' + Number(price).toFixed(2)"></p>
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-400" for="quantity">
                        Quantity
                    </label>
                    <input id="quantity" name="quantity" type="number" min="1" value="1" 
                           class="block w-full mt-1 text-sm dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 form-input focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray" 
                           required>
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-400" for="notes">
                        Special Instructions (Optional)
                    </label>
                    <textarea id="notes" name="notes" rows="2" 
                              class="block w-full mt-1 text-sm dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 form-textarea focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray"></textarea>
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Total Price
                    </label>
                    <p class="mt-1 text-lg font-semibold text-gray-700 dark:text-gray-300" x-text="'$' + (Number(price) * document.getElementById('quantity')?.value || 1).toFixed(2)"></p>
                </div>
            </div>
            
            <footer class="flex flex-col items-center justify-end px-6 py-3 -mx-6 -mb-4 space-y-4 sm:space-y-0 sm:space-x-6 sm:flex-row bg-gray-50 dark:bg-gray-800">
                <button @click="isModalOpen = false" type="button" class="w-full px-5 py-3 text-sm font-medium leading-5 text-gray-700 transition-colors duration-150 border border-gray-300 rounded-lg dark:text-gray-400 sm:px-4 sm:py-2 sm:w-auto active:bg-transparent hover:border-gray-500 focus:border-gray-500 active:text-gray-500 focus:outline-none focus:shadow-outline-gray">
                    Cancel
                </button>
                <button type="submit" class="w-full px-5 py-3 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg sm:w-auto sm:px-4 sm:py-2 active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">
                    Place Order
                </button>
            </footer>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Set up order buttons
    const orderButtons = document.querySelectorAll('.order-btn');
    orderButtons.forEach(button => {
        button.addEventListener('click', function() {
            const menuId = this.getAttribute('data-menu-id');
            const itemName = this.getAttribute('data-item-name');
            const price = this.getAttribute('data-price');
            const date = this.getAttribute('data-date');
            const mealTime = this.getAttribute('data-meal-time');
            
            window.dispatchEvent(new CustomEvent('open-order-modal', { 
                detail: { 
                    menuId: menuId,
                    itemName: itemName,
                    price: price,
                    date: date,
                    mealTime: mealTime
                } 
            }));
        });
    });
    
    // Set up quantity change event
    document.getElementById('quantity')?.addEventListener('change', function() {
        const price = document.querySelector('[x-text="\'$\' + Number(price).toFixed(2)"]').textContent.replace('$', '');
        const total = document.querySelector('[x-text="\'$\' + (Number(price) * document.getElementById(\'quantity\')?.value || 1).toFixed(2)"]');
        if (total) {
            const quantity = this.value || 1;
            total.textContent = '$' + (Number(price) * Number(quantity)).toFixed(2);
        }
    });
    
    // Set up accordion functionality
    const accordionButtons = document.querySelectorAll('[data-toggle="collapse"]');
    accordionButtons.forEach(button => {
        button.addEventListener('click', function() {
            const target = document.querySelector(this.getAttribute('data-target'));
            if (target) {
                target.classList.toggle('show');
                const expanded = target.classList.contains('show');
                this.setAttribute('aria-expanded', expanded);
                
                // Toggle icon rotation
                const icon = this.querySelector('svg');
                if (icon) {
                    if (expanded) {
                        icon.style.transform = 'rotate(180deg)';
                    } else {
                        icon.style.transform = 'rotate(0)';
                    }
                }
            }
        });
    });
});
</script>

<style>
.collapse {
    display: none;
}
.collapse.show {
    display: block;
}
</style>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?> 