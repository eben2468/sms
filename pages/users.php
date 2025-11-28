<?php
// No need to require config and functions as they are already included in index.php

// Check if user has permission to access this page
$userRole = getUserRole();
if ($userRole !== 'super_admin' && $userRole !== 'admin') {
    setFlashMessage('You do not have permission to access this page.', 'danger');
    header('Location: index.php?page=dashboard');
    exit;
}

$pageTitle = "User Management";

// Process form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Add new user
    if (isset($_POST['action']) && $_POST['action'] === 'add') {
        $username = sanitize($_POST['username']);
        $email = sanitize($_POST['email']);
        $password = $_POST['password'];
        $name = sanitize($_POST['name']);
        $role = sanitize($_POST['role']);
        
        // Validate input
        if (empty($username) || empty($email) || empty($password) || empty($name) || empty($role)) {
            setFlashMessage('All fields are required.', 'danger');
        } else {
            try {
                // Check if username or email already exists
                $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
                $stmt->execute([$username, $email]);
                $existingUser = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($existingUser) {
                    setFlashMessage('Username or email already exists.', 'danger');
                } else {
                    // Hash password
                    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                    
                    // Insert new user
                    $stmt = $conn->prepare("INSERT INTO users (username, email, password, name, role) VALUES (?, ?, ?, ?, ?)");
                    $stmt->execute([$username, $email, $hashedPassword, $name, $role]);
                    
                    setFlashMessage('User added successfully.', 'success');
                    
                    // Log activity
                    logActivity('User added', 'Added user: ' . $username);
                }
            } catch (PDOException $e) {
                setFlashMessage('Failed to add user: ' . $e->getMessage(), 'danger');
            }
        }
    }
    
    // Update user
    elseif (isset($_POST['action']) && $_POST['action'] === 'edit') {
        $userId = (int)$_POST['user_id'];
        $username = sanitize($_POST['username']);
        $email = sanitize($_POST['email']);
        $name = sanitize($_POST['name']);
        $role = sanitize($_POST['role']);
        $status = sanitize($_POST['status']);
        
        // Validate input
        if (empty($username) || empty($email) || empty($name) || empty($role) || empty($status)) {
            setFlashMessage('All fields are required.', 'danger');
        } else {
            try {
                // Check if username or email already exists for another user
                $stmt = $conn->prepare("SELECT * FROM users WHERE (username = ? OR email = ?) AND id != ?");
                $stmt->execute([$username, $email, $userId]);
                $existingUser = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($existingUser) {
                    setFlashMessage('Username or email already exists.', 'danger');
                } else {
                    // Update user
                    $stmt = $conn->prepare("UPDATE users SET username = ?, email = ?, name = ?, role = ?, status = ? WHERE id = ?");
                    $stmt->execute([$username, $email, $name, $role, $status, $userId]);
                    
                    // Update password if provided
                    if (!empty($_POST['password'])) {
                        $hashedPassword = password_hash($_POST['password'], PASSWORD_DEFAULT);
                        $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
                        $stmt->execute([$hashedPassword, $userId]);
                    }
                    
                    setFlashMessage('User updated successfully.', 'success');
                    
                    // Log activity
                    logActivity('User updated', 'Updated user: ' . $username);
                }
            } catch (PDOException $e) {
                setFlashMessage('Failed to update user: ' . $e->getMessage(), 'danger');
            }
        }
    }
    
    // Delete user
    elseif (isset($_POST['action']) && $_POST['action'] === 'delete') {
        $userId = (int)$_POST['user_id'];
        
        try {
            // Get user details for logging
            $stmt = $conn->prepare("SELECT username FROM users WHERE id = ?");
            $stmt->execute([$userId]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Delete user
            $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
            $stmt->execute([$userId]);
            
            setFlashMessage('User deleted successfully.', 'success');
            
            // Log activity
            if ($user) {
                logActivity('User deleted', 'Deleted user: ' . $user['username']);
            }
        } catch (PDOException $e) {
            setFlashMessage('Failed to delete user: ' . $e->getMessage(), 'danger');
        }
    }
}

// Include header after all potential header modifications
include_once __DIR__ . '/../includes/header.php';

// Get all users
try {
    $stmt = $conn->query("SELECT * FROM users ORDER BY id DESC");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $users = [];
    setFlashMessage('Failed to fetch users: ' . $e->getMessage(), 'danger');
}
?>

<div class="container mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">User Management</h1>
        <button type="button" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-md transition duration-200" data-modal-target="addUserModal">
            <i class="fas fa-plus mr-2"></i> Add New User
        </button>
    </div>
    
    <?php echo displayFlashMessage(); ?>
    
    <!-- Users Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="table table-striped table-hover w-full">
                <thead>
                    <tr>
                        <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                        <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                        <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Username</th>
                        <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                        <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                        <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Last Login</th>
                        <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php foreach ($users as $user): ?>
                    <tr>
                        <td class="px-4 py-3 whitespace-nowrap"><?php echo $user['id']; ?></td>
                        <td class="px-4 py-3 whitespace-nowrap"><?php echo $user['name']; ?></td>
                        <td class="px-4 py-3 whitespace-nowrap"><?php echo $user['username']; ?></td>
                        <td class="px-4 py-3 whitespace-nowrap"><?php echo $user['email']; ?></td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <?php if ($user['role'] === 'super_admin'): ?>
                                <span class="badge badge-primary">Super Admin</span>
                            <?php elseif ($user['role'] === 'admin'): ?>
                                <span class="badge badge-info">Admin</span>
                            <?php elseif ($user['role'] === 'teacher'): ?>
                                <span class="badge badge-success">Teacher</span>
                            <?php elseif ($user['role'] === 'student'): ?>
                                <span class="badge badge-warning">Student</span>
                            <?php elseif ($user['role'] === 'parent'): ?>
                                <span class="badge badge-secondary">Parent</span>
                            <?php else: ?>
                                <span class="badge badge-info"><?php echo ucfirst($user['role']); ?></span>
                            <?php endif; ?>
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <?php if ($user['status'] === 'active'): ?>
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Active</span>
                            <?php elseif ($user['status'] === 'inactive'): ?>
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Inactive</span>
                            <?php else: ?>
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Pending</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap"><?php echo $user['last_login'] ? date('d M Y H:i', strtotime($user['last_login'])) : 'Never'; ?></td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <div class="flex space-x-2">
                                <button type="button" class="text-blue-600 hover:text-blue-900" data-modal-target="editUserModal" data-user-id="<?php echo $user['id']; ?>" data-user-name="<?php echo $user['name']; ?>" data-user-username="<?php echo $user['username']; ?>" data-user-email="<?php echo $user['email']; ?>" data-user-role="<?php echo $user['role']; ?>" data-user-status="<?php echo $user['status']; ?>">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <?php if ($user['id'] !== $_SESSION['user_id']): ?>
                                <button type="button" class="text-red-600 hover:text-red-900" data-modal-target="deleteUserModal" data-user-id="<?php echo $user['id']; ?>" data-user-name="<?php echo $user['name']; ?>">
                                    <i class="fas fa-trash"></i>
                                </button>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    
                    <?php if (empty($users)): ?>
                    <tr>
                        <td colspan="8" class="px-4 py-3 text-center text-gray-500">No users found.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add User Modal -->
<div id="addUserModal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity" aria-hidden="true">
            <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
        </div>
        
        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <form method="POST" action="<?php echo SITE_URL; ?>/index.php?page=users">
                <input type="hidden" name="action" value="add">
                
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Add New User</h3>
                    
                    <div class="grid grid-cols-1 gap-4">
                        <div class="form-group">
                            <label for="name" class="form-label">Full Name</label>
                            <input type="text" id="name" name="name" class="form-control" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" id="username" name="username" class="form-control" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" id="email" name="email" class="form-control" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" id="password" name="password" class="form-control" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="role" class="form-label">Role</label>
                            <select id="role" name="role" class="form-control" required>
                                <option value="">Select Role</option>
                                <?php if (getUserRole() === 'super_admin'): ?>
                                <option value="super_admin">Super Admin</option>
                                <option value="admin">Admin</option>
                                <?php endif; ?>
                                <option value="principal">Principal</option>
                                <option value="teacher">Teacher</option>
                                <option value="student">Student</option>
                                <option value="parent">Parent</option>
                                <option value="accountant">Accountant</option>
                                <option value="librarian">Librarian</option>
                                <option value="transport_officer">Transport Officer</option>
                                <option value="hostel_warden">Hostel Warden</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none sm:ml-3 sm:w-auto sm:text-sm">
                        Add User
                    </button>
                    <button type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm modal-close">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit User Modal -->
<div id="editUserModal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity" aria-hidden="true">
            <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
        </div>
        
        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <form method="POST" action="<?php echo SITE_URL; ?>/index.php?page=users">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="user_id" id="edit_user_id">
                
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Edit User</h3>
                    
                    <div class="grid grid-cols-1 gap-4">
                        <div class="form-group">
                            <label for="edit_name" class="form-label">Full Name</label>
                            <input type="text" id="edit_name" name="name" class="form-control" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="edit_username" class="form-label">Username</label>
                            <input type="text" id="edit_username" name="username" class="form-control" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="edit_email" class="form-label">Email</label>
                            <input type="email" id="edit_email" name="email" class="form-control" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="edit_password" class="form-label">Password (leave blank to keep current)</label>
                            <input type="password" id="edit_password" name="password" class="form-control">
                        </div>
                        
                        <div class="form-group">
                            <label for="edit_role" class="form-label">Role</label>
                            <select id="edit_role" name="role" class="form-control" required>
                                <option value="">Select Role</option>
                                <?php if (getUserRole() === 'super_admin'): ?>
                                <option value="super_admin">Super Admin</option>
                                <option value="admin">Admin</option>
                                <?php endif; ?>
                                <option value="principal">Principal</option>
                                <option value="teacher">Teacher</option>
                                <option value="student">Student</option>
                                <option value="parent">Parent</option>
                                <option value="accountant">Accountant</option>
                                <option value="librarian">Librarian</option>
                                <option value="transport_officer">Transport Officer</option>
                                <option value="hostel_warden">Hostel Warden</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="edit_status" class="form-label">Status</label>
                            <select id="edit_status" name="status" class="form-control" required>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                                <option value="pending">Pending</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none sm:ml-3 sm:w-auto sm:text-sm">
                        Update User
                    </button>
                    <button type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm modal-close">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete User Modal -->
<div id="deleteUserModal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity" aria-hidden="true">
            <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
        </div>
        
        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <form method="POST" action="<?php echo SITE_URL; ?>/index.php?page=users">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="user_id" id="delete_user_id">
                
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                            <i class="fas fa-exclamation-triangle text-red-600"></i>
                        </div>
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                            <h3 class="text-lg leading-6 font-medium text-gray-900">Delete User</h3>
                            <div class="mt-2">
                                <p class="text-sm text-gray-500">Are you sure you want to delete this user? This action cannot be undone.</p>
                                <p class="text-sm font-bold mt-2">User: <span id="delete_user_name"></span></p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none sm:ml-3 sm:w-auto sm:text-sm">
                        Delete
                    </button>
                    <button type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm modal-close">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Modal handling
    const modalButtons = document.querySelectorAll('[data-modal-target]');
    const modalCloseButtons = document.querySelectorAll('.modal-close');
    
    modalButtons.forEach(button => {
        button.addEventListener('click', function() {
            const modalId = this.getAttribute('data-modal-target');
            const modal = document.getElementById(modalId);
            
            if (modal) {
                modal.classList.remove('hidden');
                
                // If it's the edit modal, populate the form
                if (modalId === 'editUserModal') {
                    document.getElementById('edit_user_id').value = this.getAttribute('data-user-id');
                    document.getElementById('edit_name').value = this.getAttribute('data-user-name');
                    document.getElementById('edit_username').value = this.getAttribute('data-user-username');
                    document.getElementById('edit_email').value = this.getAttribute('data-user-email');
                    document.getElementById('edit_role').value = this.getAttribute('data-user-role');
                    document.getElementById('edit_status').value = this.getAttribute('data-user-status');
                }
                
                // If it's the delete modal, populate the form
                if (modalId === 'deleteUserModal') {
                    document.getElementById('delete_user_id').value = this.getAttribute('data-user-id');
                    document.getElementById('delete_user_name').textContent = this.getAttribute('data-user-name');
                }
            }
        });
    });
    
    modalCloseButtons.forEach(button => {
        button.addEventListener('click', function() {
            const modal = this.closest('[id$="Modal"]');
            if (modal) {
                modal.classList.add('hidden');
            }
        });
    });
    
    // Close modal when clicking outside
    window.addEventListener('click', function(event) {
        const modals = document.querySelectorAll('[id$="Modal"]');
        modals.forEach(modal => {
            if (event.target === modal) {
                modal.classList.add('hidden');
            }
        });
    });
});
</script> 