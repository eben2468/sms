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

// Process registration form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add_registration') {
        $student_id = $_POST['student_id'] ?? '';
        $term = $_POST['term'] ?? '';
        $registration_type = $_POST['registration_type'] ?? '';
        $approved_by = $_SESSION['user_id'];
        $registration_date = date('Y-m-d');
        
        // Validate inputs
        $errors = [];
        
        if (empty($student_id)) {
            $errors[] = "Student ID is required";
        }
        
        if (empty($term)) {
            $errors[] = "Term is required";
        }
        
        if (empty($registration_type)) {
            $errors[] = "Registration type is required";
        }
        
        if (empty($errors)) {
            try {
                $stmt = $pdo->prepare("INSERT INTO canteen_registrations (student_id, term, registration_type, approved_by, registration_date) 
                                      VALUES (:student_id, :term, :registration_type, :approved_by, :registration_date)");
                $stmt->execute([
                    ':student_id' => $student_id,
                    ':term' => $term,
                    ':registration_type' => $registration_type,
                    ':approved_by' => $approved_by,
                    ':registration_date' => $registration_date
                ]);
                
                $success_message = "Registration added successfully";
            } catch (PDOException $e) {
                $error_message = "Database error: " . $e->getMessage();
            }
        } else {
            $error_message = implode(", ", $errors);
        }
    } elseif ($_POST['action'] === 'delete_registration') {
        $registration_id = $_POST['registration_id'] ?? '';
        
        if (!empty($registration_id)) {
            try {
                $stmt = $pdo->prepare("DELETE FROM canteen_registrations WHERE id = :id");
                $stmt->execute([':id' => $registration_id]);
                
                $success_message = "Registration deleted successfully";
            } catch (PDOException $e) {
                $error_message = "Database error: " . $e->getMessage();
            }
        } else {
            $error_message = "Registration ID is required";
        }
    } elseif ($_POST['action'] === 'update_registration') {
        $registration_id = $_POST['registration_id'] ?? '';
        $term = $_POST['term'] ?? '';
        $registration_type = $_POST['registration_type'] ?? '';
        
        // Validate inputs
        $errors = [];
        
        if (empty($registration_id)) {
            $errors[] = "Registration ID is required";
        }
        
        if (empty($term)) {
            $errors[] = "Term is required";
        }
        
        if (empty($registration_type)) {
            $errors[] = "Registration type is required";
        }
        
        if (empty($errors)) {
            try {
                $stmt = $pdo->prepare("UPDATE canteen_registrations SET term = :term, registration_type = :registration_type 
                                      WHERE id = :id");
                $stmt->execute([
                    ':id' => $registration_id,
                    ':term' => $term,
                    ':registration_type' => $registration_type
                ]);
                
                $success_message = "Registration updated successfully";
            } catch (PDOException $e) {
                $error_message = "Database error: " . $e->getMessage();
            }
        } else {
            $error_message = implode(", ", $errors);
        }
    }
}

// Get current academic terms
try {
    $stmt = $pdo->query("SELECT * FROM academic_terms ORDER BY start_date DESC");
    $terms = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $terms = [];
    $error_message = "Could not fetch academic terms: " . $e->getMessage();
}

// Get all students
try {
    $stmt = $pdo->query("SELECT s.id, s.admission_number, u.first_name, u.last_name, c.name as class_name 
                         FROM students s 
                         JOIN users u ON s.user_id = u.id 
                         JOIN classes c ON s.class_id = c.id 
                         ORDER BY c.name, u.last_name, u.first_name");
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $students = [];
    $error_message = "Could not fetch students: " . $e->getMessage();
}

// Get all registrations
try {
    $stmt = $pdo->query("SELECT r.*, 
                         s.admission_number,
                         CONCAT(u_student.first_name, ' ', u_student.last_name) as student_name,
                         c.name as class_name,
                         CONCAT(u_staff.first_name, ' ', u_staff.last_name) as approved_by_name
                         FROM canteen_registrations r
                         JOIN students s ON r.student_id = s.id
                         JOIN users u_student ON s.user_id = u_student.id
                         JOIN classes c ON s.class_id = c.id
                         JOIN users u_staff ON r.approved_by = u_staff.id
                         ORDER BY r.registration_date DESC");
    $registrations = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $registrations = [];
    $error_message = "Could not fetch registrations: " . $e->getMessage();
}
?>

<div class="container px-6 mx-auto grid">
    <h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">
        Canteen Registrations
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
    
    <!-- Registration Form -->
    <div class="px-4 py-3 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800">
        <h4 class="mb-4 text-lg font-semibold text-gray-600 dark:text-gray-300">
            Add New Registration
        </h4>
        
        <form action="" method="POST">
            <input type="hidden" name="action" value="add_registration">
            
            <div class="grid gap-6 mb-4 md:grid-cols-2">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-400" for="student_id">
                        Student
                    </label>
                    <select id="student_id" name="student_id" class="block w-full mt-1 text-sm dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray" required>
                        <option value="">Select Student</option>
                        <?php foreach ($students as $student): ?>
                        <option value="<?php echo $student['id']; ?>">
                            <?php echo $student['admission_number'] . ' - ' . $student['first_name'] . ' ' . $student['last_name'] . ' (' . $student['class_name'] . ')'; ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-400" for="term">
                        Term
                    </label>
                    <select id="term" name="term" class="block w-full mt-1 text-sm dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray" required>
                        <option value="">Select Term</option>
                        <?php foreach ($terms as $term): ?>
                        <option value="<?php echo $term['id']; ?>">
                            <?php echo $term['name'] . ' (' . date('d M Y', strtotime($term['start_date'])) . ' - ' . date('d M Y', strtotime($term['end_date'])) . ')'; ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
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
                    Register Student
                </button>
            </div>
        </form>
    </div>
    
    <!-- Registrations Table -->
    <div class="w-full overflow-hidden rounded-lg shadow-xs mb-8">
        <h4 class="mb-4 text-lg font-semibold text-gray-600 dark:text-gray-300">
            Current Registrations
        </h4>
        
        <div class="w-full overflow-x-auto">
            <table class="w-full whitespace-no-wrap">
                <thead>
                    <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">
                        <th class="px-4 py-3">Student</th>
                        <th class="px-4 py-3">Class</th>
                        <th class="px-4 py-3">Term</th>
                        <th class="px-4 py-3">Type</th>
                        <th class="px-4 py-3">Registration Date</th>
                        <th class="px-4 py-3">Approved By</th>
                        <th class="px-4 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
                    <?php if (count($registrations) > 0): ?>
                        <?php foreach ($registrations as $reg): ?>
                        <tr class="text-gray-700 dark:text-gray-400">
                            <td class="px-4 py-3">
                                <div class="flex items-center text-sm">
                                    <div>
                                        <p class="font-semibold"><?php echo htmlspecialchars($reg['student_name']); ?></p>
                                        <p class="text-xs text-gray-600 dark:text-gray-400"><?php echo htmlspecialchars($reg['admission_number']); ?></p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-sm">
                                <?php echo htmlspecialchars($reg['class_name']); ?>
                            </td>
                            <td class="px-4 py-3 text-sm">
                                <?php 
                                $term_name = '';
                                foreach ($terms as $term) {
                                    if ($term['id'] == $reg['term']) {
                                        $term_name = $term['name'];
                                        break;
                                    }
                                }
                                echo htmlspecialchars($term_name); 
                                ?>
                            </td>
                            <td class="px-4 py-3 text-sm">
                                <span class="px-2 py-1 font-semibold leading-tight text-green-700 bg-green-100 rounded-full dark:bg-green-700 dark:text-green-100">
                                    <?php echo ucfirst(htmlspecialchars($reg['registration_type'])); ?>
                                </span>
                            </td>
                            <td class="px-4 py-3 text-sm">
                                <?php echo date('d M Y', strtotime($reg['registration_date'])); ?>
                            </td>
                            <td class="px-4 py-3 text-sm">
                                <?php echo htmlspecialchars($reg['approved_by_name']); ?>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center space-x-4 text-sm">
                                    <button @click="openEditModal(<?php echo htmlspecialchars(json_encode($reg)); ?>)" class="flex items-center justify-between px-2 py-2 text-sm font-medium leading-5 text-purple-600 rounded-lg dark:text-gray-400 focus:outline-none focus:shadow-outline-gray" aria-label="Edit">
                                        <svg class="w-5 h-5" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"></path>
                                        </svg>
                                    </button>
                                    <form action="" method="POST" onsubmit="return confirm('Are you sure you want to delete this registration?');" class="inline">
                                        <input type="hidden" name="action" value="delete_registration">
                                        <input type="hidden" name="registration_id" value="<?php echo $reg['id']; ?>">
                                        <button type="submit" class="flex items-center justify-between px-2 py-2 text-sm font-medium leading-5 text-purple-600 rounded-lg dark:text-gray-400 focus:outline-none focus:shadow-outline-gray" aria-label="Delete">
                                            <svg class="w-5 h-5" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr class="text-gray-700 dark:text-gray-400">
                            <td colspan="7" class="px-4 py-3 text-sm text-center">
                                No registrations found
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Edit Registration Modal -->
    <div x-data="{ isModalOpen: false, registrationData: {} }"
         x-show="isModalOpen"
         x-on:open-edit-modal.window="isModalOpen = true; registrationData = $event.detail"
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
                    Edit Registration
                </h2>
                <button @click="isModalOpen = false" class="inline-flex items-center justify-center w-6 h-6 text-gray-400 transition-colors duration-150 rounded dark:hover:text-gray-200 hover:text-gray-700">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" fill-rule="evenodd"></path>
                    </svg>
                </button>
            </header>
            
            <form action="" method="POST">
                <input type="hidden" name="action" value="update_registration">
                <input type="hidden" name="registration_id" x-bind:value="registrationData.id">
                
                <div class="mt-4 mb-6">
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Student
                        </label>
                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400" x-text="registrationData.student_name + ' (' + registrationData.admission_number + ')'"></p>
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-400" for="edit_term">
                            Term
                        </label>
                        <select id="edit_term" name="term" class="block w-full mt-1 text-sm dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray" required>
                            <option value="">Select Term</option>
                            <?php foreach ($terms as $term): ?>
                            <option value="<?php echo $term['id']; ?>" x-bind:selected="registrationData.term == <?php echo $term['id']; ?>">
                                <?php echo $term['name'] . ' (' . date('d M Y', strtotime($term['start_date'])) . ' - ' . date('d M Y', strtotime($term['end_date'])) . ')'; ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Registration Type
                        </label>
                        <div class="mt-2">
                            <label class="inline-flex items-center text-gray-600 dark:text-gray-400 mr-6">
                                <input type="radio" name="registration_type" value="term" class="text-purple-600 form-radio focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray" x-bind:checked="registrationData.registration_type === 'term'">
                                <span class="ml-2">Term-based</span>
                            </label>
                            <label class="inline-flex items-center text-gray-600 dark:text-gray-400">
                                <input type="radio" name="registration_type" value="yearly" class="text-purple-600 form-radio focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray" x-bind:checked="registrationData.registration_type === 'yearly'">
                                <span class="ml-2">Yearly</span>
                            </label>
                        </div>
                    </div>
                </div>
                
                <footer class="flex flex-col items-center justify-end px-6 py-3 -mx-6 -mb-4 space-y-4 sm:space-y-0 sm:space-x-6 sm:flex-row bg-gray-50 dark:bg-gray-800">
                    <button @click="isModalOpen = false" type="button" class="w-full px-5 py-3 text-sm font-medium leading-5 text-gray-700 transition-colors duration-150 border border-gray-300 rounded-lg dark:text-gray-400 sm:px-4 sm:py-2 sm:w-auto active:bg-transparent hover:border-gray-500 focus:border-gray-500 active:text-gray-500 focus:outline-none focus:shadow-outline-gray">
                        Cancel
                    </button>
                    <button type="submit" class="w-full px-5 py-3 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg sm:w-auto sm:px-4 sm:py-2 active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">
                        Save Changes
                    </button>
                </footer>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Alpine.js is required for the modal functionality
    window.openEditModal = function(registrationData) {
        window.dispatchEvent(new CustomEvent('open-edit-modal', { detail: registrationData }));
    };
});
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?> 