<?php
require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/db.php';

// Check if user is a student
if (!isset($_SESSION['user_roles']['student'])) {
    header("Location: ../dashboard.php?error=You do not have permission to access this page");
    exit;
}

// Get student information
try {
    $stmt = $pdo->prepare("SELECT s.*, u.first_name, u.last_name, c.name as class_name 
                           FROM students s 
                           JOIN users u ON s.user_id = u.id 
                           JOIN classes c ON s.class_id = c.id 
                           WHERE s.user_id = :user_id");
    $stmt->execute([':user_id' => $_SESSION['user_id']]);
    $student = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$student) {
        header("Location: ../dashboard.php?error=Student record not found");
        exit;
    }
} catch (PDOException $e) {
    $error_message = "Database error: " . $e->getMessage();
    header("Location: ../dashboard.php?error=" . urlencode($error_message));
    exit;
}

// Get current academic terms
try {
    $stmt = $pdo->query("SELECT * FROM academic_terms WHERE end_date >= CURDATE() ORDER BY start_date");
    $terms = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $terms = [];
    $error_message = "Could not fetch academic terms: " . $e->getMessage();
}

// Check if student is already registered
try {
    $stmt = $pdo->prepare("SELECT r.*, t.name as term_name, t.start_date, t.end_date 
                           FROM canteen_registrations r
                           JOIN academic_terms t ON r.term = t.id
                           WHERE r.student_id = :student_id AND t.end_date >= CURDATE()
                           ORDER BY t.start_date");
    $stmt->execute([':student_id' => $student['id']]);
    $current_registrations = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $current_registrations = [];
    $error_message = "Could not fetch registrations: " . $e->getMessage();
}

// Process registration form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'register') {
    $term_id = $_POST['term'] ?? '';
    $registration_type = $_POST['registration_type'] ?? '';
    
    // Validate inputs
    $errors = [];
    
    if (empty($term_id)) {
        $errors[] = "Term is required";
    }
    
    if (empty($registration_type)) {
        $errors[] = "Registration type is required";
    }
    
    // Check if already registered for this term
    $already_registered = false;
    foreach ($current_registrations as $reg) {
        if ($reg['term'] == $term_id) {
            $already_registered = true;
            break;
        }
    }
    
    if ($already_registered) {
        $errors[] = "You are already registered for this term";
    }
    
    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO canteen_registrations (student_id, term, registration_type, registration_date, status) 
                                  VALUES (:student_id, :term, :registration_type, :registration_date, 'pending')");
            $stmt->execute([
                ':student_id' => $student['id'],
                ':term' => $term_id,
                ':registration_type' => $registration_type,
                ':registration_date' => date('Y-m-d')
            ]);
            
            $success_message = "Your registration request has been submitted and is pending approval";
            
            // Refresh current registrations
            $stmt = $pdo->prepare("SELECT r.*, t.name as term_name, t.start_date, t.end_date 
                                  FROM canteen_registrations r
                                  JOIN academic_terms t ON r.term = t.id
                                  WHERE r.student_id = :student_id AND t.end_date >= CURDATE()
                                  ORDER BY t.start_date");
            $stmt->execute([':student_id' => $student['id']]);
            $current_registrations = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $error_message = "Database error: " . $e->getMessage();
        }
    } else {
        $error_message = implode(", ", $errors);
    }
}

// Get weekly menu
try {
    $stmt = $pdo->query("SELECT * FROM canteen_menu 
                         WHERE date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)
                         ORDER BY date, meal_time");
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
?>

<div class="container px-6 mx-auto grid">
    <h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">
        Canteen Registration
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
    
    <!-- Student Info Card -->
    <div class="px-4 py-3 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800">
        <div class="flex items-center">
            <div class="p-3 mr-4 text-blue-500 bg-blue-100 rounded-full dark:text-blue-100 dark:bg-blue-500">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
            </div>
            <div>
                <p class="text-lg font-semibold text-gray-700 dark:text-gray-200">
                    <?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?>
                </p>
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    <?php echo htmlspecialchars($student['admission_number'] . ' | ' . $student['class_name']); ?>
                </p>
            </div>
        </div>
    </div>
    
    <div class="grid gap-6 mb-8 md:grid-cols-2">
        <!-- Current Registrations -->
        <div class="min-w-0 p-4 bg-white rounded-lg shadow-xs dark:bg-gray-800">
            <h4 class="mb-4 font-semibold text-gray-800 dark:text-gray-300">
                Your Current Registrations
            </h4>
            
            <?php if (count($current_registrations) > 0): ?>
                <div class="overflow-hidden overflow-x-auto">
                    <table class="w-full whitespace-no-wrap">
                        <thead>
                            <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">
                                <th class="px-4 py-3">Term</th>
                                <th class="px-4 py-3">Type</th>
                                <th class="px-4 py-3">Status</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
                            <?php foreach ($current_registrations as $reg): ?>
                            <tr class="text-gray-700 dark:text-gray-400">
                                <td class="px-4 py-3">
                                    <div>
                                        <p class="font-semibold"><?php echo htmlspecialchars($reg['term_name']); ?></p>
                                        <p class="text-xs text-gray-600 dark:text-gray-400">
                                            <?php echo date('d M Y', strtotime($reg['start_date'])) . ' - ' . date('d M Y', strtotime($reg['end_date'])); ?>
                                        </p>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-sm">
                                    <?php echo ucfirst(htmlspecialchars($reg['registration_type'])); ?>
                                </td>
                                <td class="px-4 py-3 text-sm">
                                    <?php if ($reg['status'] === 'approved'): ?>
                                    <span class="px-2 py-1 font-semibold leading-tight text-green-700 bg-green-100 rounded-full dark:bg-green-700 dark:text-green-100">
                                        Approved
                                    </span>
                                    <?php elseif ($reg['status'] === 'pending'): ?>
                                    <span class="px-2 py-1 font-semibold leading-tight text-orange-700 bg-orange-100 rounded-full dark:bg-orange-700 dark:text-orange-100">
                                        Pending
                                    </span>
                                    <?php else: ?>
                                    <span class="px-2 py-1 font-semibold leading-tight text-red-700 bg-red-100 rounded-full dark:bg-red-700 dark:text-red-100">
                                        Rejected
                                    </span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="text-gray-600 dark:text-gray-400">You are not currently registered for any canteen services.</p>
            <?php endif; ?>
        </div>
        
        <!-- Registration Form -->
        <div class="min-w-0 p-4 bg-white rounded-lg shadow-xs dark:bg-gray-800">
            <h4 class="mb-4 font-semibold text-gray-800 dark:text-gray-300">
                Register for Canteen Service
            </h4>
            
            <?php if (count($terms) > 0): ?>
                <form action="" method="POST">
                    <input type="hidden" name="action" value="register">
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-400" for="term">
                            Select Term
                        </label>
                        <select id="term" name="term" class="block w-full mt-1 text-sm dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray" required>
                            <option value="">Select Term</option>
                            <?php foreach ($terms as $term): ?>
                                <?php
                                // Check if already registered for this term
                                $is_registered = false;
                                foreach ($current_registrations as $reg) {
                                    if ($reg['term'] == $term['id']) {
                                        $is_registered = true;
                                        break;
                                    }
                                }
                                if (!$is_registered):
                                ?>
                                <option value="<?php echo $term['id']; ?>">
                                    <?php echo $term['name'] . ' (' . date('d M Y', strtotime($term['start_date'])) . ' - ' . date('d M Y', strtotime($term['end_date'])) . ')'; ?>
                                </option>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Registration Type
                        </label>
                        <div class="mt-2">
                            <label class="inline-flex items-center text-gray-600 dark:text-gray-400 mr-6">
                                <input type="radio" name="registration_type" value="term" class="text-purple-600 form-radio focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray" checked>
                                <span class="ml-2">Term-based</span>
                            </label>
                            <label class="inline-flex items-center text-gray-600 dark:text-gray-400">
                                <input type="radio" name="registration_type" value="yearly" class="text-purple-600 form-radio focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray">
                                <span class="ml-2">Yearly</span>
                            </label>
                        </div>
                    </div>
                    
                    <div class="flex justify-end">
                        <button type="submit" class="px-4 py-2 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">
                            Submit Registration
                        </button>
                    </div>
                </form>
            <?php else: ?>
                <p class="text-gray-600 dark:text-gray-400">No active terms available for registration.</p>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Weekly Menu -->
    <h3 class="my-6 text-xl font-semibold text-gray-700 dark:text-gray-200">
        Weekly Menu
    </h3>
    
    <div class="w-full overflow-hidden rounded-lg shadow-xs mb-8">
        <?php if (count($menu_by_date) > 0): ?>
            <div class="grid gap-6 mb-8 md:grid-cols-2 xl:grid-cols-3">
                <?php foreach ($menu_by_date as $date => $items): ?>
                <div class="min-w-0 p-4 bg-white rounded-lg shadow-xs dark:bg-gray-800">
                    <h4 class="mb-4 font-semibold text-gray-800 dark:text-gray-300">
                        <?php echo date('l, F j', strtotime($date)); ?>
                    </h4>
                    
                    <div class="overflow-hidden overflow-x-auto">
                        <table class="w-full whitespace-no-wrap">
                            <thead>
                                <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">
                                    <th class="px-4 py-3">Meal</th>
                                    <th class="px-4 py-3">Items</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
                                <?php 
                                $meal_times = ['breakfast', 'lunch', 'dinner'];
                                foreach ($meal_times as $meal_time): 
                                    $meal_items = array_filter($items, function($item) use ($meal_time) {
                                        return $item['meal_time'] === $meal_time;
                                    });
                                ?>
                                <tr class="text-gray-700 dark:text-gray-400">
                                    <td class="px-4 py-3 text-sm font-semibold">
                                        <?php echo ucfirst($meal_time); ?>
                                    </td>
                                    <td class="px-4 py-3 text-sm">
                                        <?php if (count($meal_items) > 0): ?>
                                            <ul class="list-disc pl-5">
                                                <?php foreach ($meal_items as $item): ?>
                                                <li><?php echo htmlspecialchars($item['item_name']); ?></li>
                                                <?php endforeach; ?>
                                            </ul>
                                        <?php else: ?>
                                            <span class="text-gray-500">Not specified</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="p-4 bg-white rounded-lg shadow-xs dark:bg-gray-800">
                <p class="text-gray-600 dark:text-gray-400">No menu items available for the upcoming week.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?> 