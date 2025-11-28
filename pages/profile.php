<?php
// Include avatar component
include_once 'includes/avatar.php';

// Get user data
$userId = $_SESSION['user_id'];
$userData = null;
$roleData = null;

try {
    // Get user information
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $userData = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Get role-specific information
    if ($userData) {
        switch ($userData['role']) {
            case 'student':
                $stmt = $conn->prepare("
                    SELECT s.*, c.name as class_name, c.section 
                    FROM students s 
                    LEFT JOIN classes c ON s.class_id = c.id 
                    WHERE s.user_id = ?
                ");
                $stmt->execute([$userId]);
                $roleData = $stmt->fetch(PDO::FETCH_ASSOC);
                break;
                
            case 'teacher':
                $stmt = $conn->prepare("SELECT * FROM teachers WHERE user_id = ?");
                $stmt->execute([$userId]);
                $roleData = $stmt->fetch(PDO::FETCH_ASSOC);
                
                // Get assigned classes
                $stmt = $conn->prepare("
                    SELECT c.name, c.section 
                    FROM classes c 
                    WHERE c.teacher_id = ?
                ");
                $stmt->execute([$userId]);
                $assignedClasses = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                // Get assigned subjects
                $stmt = $conn->prepare("
                    SELECT s.name, c.name as class_name, c.section 
                    FROM class_subjects cs 
                    JOIN subjects s ON cs.subject_id = s.id 
                    JOIN classes c ON cs.class_id = c.id 
                    WHERE cs.teacher_id = ?
                ");
                $stmt->execute([$userId]);
                $assignedSubjects = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                if ($roleData) {
                    $roleData['assigned_classes'] = $assignedClasses;
                    $roleData['assigned_subjects'] = $assignedSubjects;
                }
                break;
                
            case 'parent':
                $stmt = $conn->prepare("SELECT * FROM parents WHERE user_id = ?");
                $stmt->execute([$userId]);
                $roleData = $stmt->fetch(PDO::FETCH_ASSOC);
                
                // Get children
                $stmt = $conn->prepare("
                    SELECT s.id, u.name, s.admission_number, c.name as class_name, c.section, sp.relationship
                    FROM student_parents sp
                    JOIN students s ON sp.student_id = s.id
                    JOIN users u ON s.user_id = u.id
                    LEFT JOIN classes c ON s.class_id = c.id
                    WHERE sp.parent_id = (SELECT id FROM parents WHERE user_id = ?)
                ");
                $stmt->execute([$userId]);
                $children = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                if ($roleData) {
                    $roleData['children'] = $children;
                }
                break;
                
            default:
                // For other roles, no additional data needed yet
                break;
        }
    }
    
    // Get recent activities
    $stmt = $conn->prepare("
        SELECT * FROM activity_logs 
        WHERE user_id = ? 
        ORDER BY created_at DESC 
        LIMIT 5
    ");
    $stmt->execute([$userId]);
    $recentActivities = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    setFlashMessage('Failed to fetch user data: ' . $e->getMessage(), 'danger');
}

// Process profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $currentPassword = $_POST['current_password'];
    $newPassword = $_POST['new_password'];
    $confirmPassword = $_POST['confirm_password'];
    
    try {
        // Validate current password if trying to change password
        $passwordChanged = false;
        if (!empty($newPassword)) {
            if (empty($currentPassword)) {
                setFlashMessage('Current password is required to set a new password.', 'danger');
            } elseif ($newPassword !== $confirmPassword) {
                setFlashMessage('New password and confirmation do not match.', 'danger');
            } else {
                // Verify current password
                $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
                $stmt->execute([$userId]);
                $storedPassword = $stmt->fetchColumn();
                
                if (!password_verify($currentPassword, $storedPassword)) {
                    setFlashMessage('Current password is incorrect.', 'danger');
                } else {
                    // Update password
                    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
                    $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
                    $stmt->execute([$hashedPassword, $userId]);
                    $passwordChanged = true;
                }
            }
        }
        
        // Update basic info
        $stmt = $conn->prepare("UPDATE users SET name = ?, email = ? WHERE id = ?");
        $stmt->execute([$name, $email, $userId]);
        
        // Log activity
        logActivity('Profile updated', 'User updated their profile' . ($passwordChanged ? ' and changed password' : ''));
        
        setFlashMessage('Profile updated successfully.', 'success');
        
        // Redirect to refresh the page
        header('Location: index.php?page=profile');
        exit;
    } catch (PDOException $e) {
        setFlashMessage('Failed to update profile: ' . $e->getMessage(), 'danger');
    }
}
?>

<div class="container mx-auto px-4 py-6">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">My Profile</h1>
    
    <?php echo displayFlashMessage(); ?>
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Profile Information -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="p-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-800">Profile Information</h2>
                </div>
                
                <div class="p-4">
                    <form method="POST" action="<?php echo SITE_URL; ?>/index.php?page=profile">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div class="form-group">
                                <label for="name" class="form-label">Full Name</label>
                                <input type="text" id="name" name="name" class="form-control" value="<?php echo $userData['name'] ?? ''; ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" id="email" name="email" class="form-control" value="<?php echo $userData['email'] ?? ''; ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="username" class="form-label">Username</label>
                                <input type="text" id="username" class="form-control" value="<?php echo $userData['username'] ?? ''; ?>" disabled>
                                <p class="text-sm text-gray-500 mt-1">Username cannot be changed</p>
                            </div>
                            
                            <div class="form-group">
                                <label for="role" class="form-label">Role</label>
                                <input type="text" id="role" class="form-control" value="<?php echo ucfirst($userData['role'] ?? ''); ?>" disabled>
                            </div>
                        </div>
                        
                        <div class="border-t border-gray-200 pt-4 mt-4">
                            <h3 class="text-md font-semibold text-gray-700 mb-3">Change Password</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="form-group">
                                    <label for="current_password" class="form-label">Current Password</label>
                                    <input type="password" id="current_password" name="current_password" class="form-control">
                                </div>
                                
                                <div class="form-group md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label for="new_password" class="form-label">New Password</label>
                                        <input type="password" id="new_password" name="new_password" class="form-control">
                                    </div>
                                    
                                    <div>
                                        <label for="confirm_password" class="form-label">Confirm New Password</label>
                                        <input type="password" id="confirm_password" name="confirm_password" class="form-control">
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-6 text-right">
                            <button type="submit" name="update_profile" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-md transition duration-200">
                                <i class="fas fa-save mr-2"></i> Update Profile
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <?php if ($userData['role'] === 'student' && $roleData): ?>
            <!-- Student Information -->
            <div class="bg-white rounded-lg shadow overflow-hidden mt-6">
                <div class="p-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-800">Student Information</h2>
                </div>
                
                <div class="p-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-500">Admission Number</p>
                            <p class="font-medium"><?php echo $roleData['admission_number'] ?? '-'; ?></p>
                        </div>
                        
                        <div>
                            <p class="text-sm text-gray-500">Roll Number</p>
                            <p class="font-medium"><?php echo $roleData['roll_number'] ?? '-'; ?></p>
                        </div>
                        
                        <div>
                            <p class="text-sm text-gray-500">Class</p>
                            <p class="font-medium"><?php echo isset($roleData['class_name']) ? $roleData['class_name'] . ' ' . $roleData['section'] : '-'; ?></p>
                        </div>
                        
                        <div>
                            <p class="text-sm text-gray-500">Date of Birth</p>
                            <p class="font-medium"><?php echo isset($roleData['date_of_birth']) ? date('d M, Y', strtotime($roleData['date_of_birth'])) : '-'; ?></p>
                        </div>
                        
                        <div>
                            <p class="text-sm text-gray-500">Gender</p>
                            <p class="font-medium"><?php echo $roleData['gender'] ?? '-'; ?></p>
                        </div>
                        
                        <div>
                            <p class="text-sm text-gray-500">Blood Group</p>
                            <p class="font-medium"><?php echo $roleData['blood_group'] ?? '-'; ?></p>
                        </div>
                        
                        <div class="md:col-span-2">
                            <p class="text-sm text-gray-500">Address</p>
                            <p class="font-medium"><?php echo $roleData['address'] ?? '-'; ?></p>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            
            <?php if ($userData['role'] === 'teacher' && $roleData): ?>
            <!-- Teacher Information -->
            <div class="bg-white rounded-lg shadow overflow-hidden mt-6">
                <div class="p-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-800">Teacher Information</h2>
                </div>
                
                <div class="p-4">
                    <h3 class="text-md font-semibold text-gray-700 mb-2">Assigned Classes</h3>
                    <?php if (!empty($roleData['assigned_classes'])): ?>
                    <ul class="list-disc pl-5 mb-4">
                        <?php foreach ($roleData['assigned_classes'] as $class): ?>
                        <li><?php echo $class['name'] . ' ' . $class['section']; ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <?php else: ?>
                    <p class="text-gray-500 mb-4">No classes assigned yet.</p>
                    <?php endif; ?>
                    
                    <h3 class="text-md font-semibold text-gray-700 mb-2">Assigned Subjects</h3>
                    <?php if (!empty($roleData['assigned_subjects'])): ?>
                    <ul class="list-disc pl-5">
                        <?php foreach ($roleData['assigned_subjects'] as $subject): ?>
                        <li><?php echo $subject['name'] . ' (' . $subject['class_name'] . ' ' . $subject['section'] . ')'; ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <?php else: ?>
                    <p class="text-gray-500">No subjects assigned yet.</p>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>
            
            <?php if ($userData['role'] === 'parent' && $roleData): ?>
            <!-- Parent Information -->
            <div class="bg-white rounded-lg shadow overflow-hidden mt-6">
                <div class="p-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-800">Parent Information</h2>
                </div>
                
                <div class="p-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <p class="text-sm text-gray-500">Occupation</p>
                            <p class="font-medium"><?php echo $roleData['occupation'] ?? '-'; ?></p>
                        </div>
                        
                        <div>
                            <p class="text-sm text-gray-500">Phone</p>
                            <p class="font-medium"><?php echo $roleData['phone'] ?? '-'; ?></p>
                        </div>
                        
                        <div class="md:col-span-2">
                            <p class="text-sm text-gray-500">Address</p>
                            <p class="font-medium"><?php echo $roleData['address'] ?? '-'; ?></p>
                        </div>
                    </div>
                    
                    <h3 class="text-md font-semibold text-gray-700 mb-2">Children</h3>
                    <?php if (!empty($roleData['children'])): ?>
                    <div class="overflow-x-auto">
                        <table class="table table-striped table-hover w-full">
                            <thead>
                                <tr>
                                    <th class="px-4 py-2 text-left">Name</th>
                                    <th class="px-4 py-2 text-left">Admission #</th>
                                    <th class="px-4 py-2 text-left">Class</th>
                                    <th class="px-4 py-2 text-left">Relationship</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($roleData['children'] as $child): ?>
                                <tr>
                                    <td class="px-4 py-2"><?php echo $child['name']; ?></td>
                                    <td class="px-4 py-2"><?php echo $child['admission_number']; ?></td>
                                    <td class="px-4 py-2"><?php echo isset($child['class_name']) ? $child['class_name'] . ' ' . $child['section'] : '-'; ?></td>
                                    <td class="px-4 py-2"><?php echo $child['relationship']; ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <p class="text-gray-500">No children linked to this account.</p>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
        
        <!-- Sidebar -->
        <div>
            <!-- User Card -->
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="p-6 text-center">
                    <?php 
                    // Use the avatar component instead of direct HTML
                    displayAvatar($userData['name'] ?? 'User', $userData['role'] ?? 'admin', null, 'xl');
                    ?>
                    <h3 class="text-xl font-semibold text-gray-800 mt-4"><?php echo $userData['name'] ?? 'User'; ?></h3>
                    <p class="text-gray-600"><?php echo ucfirst($userData['role'] ?? ''); ?></p>
                    
                    <div class="mt-4 flex justify-center">
                        <button type="button" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-md transition duration-200">
                            <i class="fas fa-camera mr-2"></i> Change Photo
                        </button>
                    </div>
                </div>
                
                <div class="border-t border-gray-200 p-4">
                    <div class="flex items-center mb-2">
                        <i class="fas fa-envelope text-gray-500 w-5"></i>
                        <span class="ml-2"><?php echo $userData['email'] ?? ''; ?></span>
                    </div>
                    <div class="flex items-center mb-2">
                        <i class="fas fa-user text-gray-500 w-5"></i>
                        <span class="ml-2"><?php echo $userData['username'] ?? ''; ?></span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-clock text-gray-500 w-5"></i>
                        <span class="ml-2">Last login: <?php echo isset($userData['last_login']) ? date('d M Y H:i', strtotime($userData['last_login'])) : 'Never'; ?></span>
                    </div>
                </div>
            </div>
            
            <!-- Recent Activity -->
            <div class="bg-white rounded-lg shadow overflow-hidden mt-6">
                <div class="p-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-800">Recent Activity</h2>
                </div>
                
                <div class="p-4">
                    <?php if (!empty($recentActivities)): ?>
                    <ul class="space-y-3">
                        <?php foreach ($recentActivities as $activity): ?>
                        <li class="flex items-start">
                            <div class="flex-shrink-0 h-8 w-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-600">
                                <i class="fas fa-history"></i>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-gray-900"><?php echo $activity['action']; ?></p>
                                <p class="text-xs text-gray-500"><?php echo date('d M Y H:i', strtotime($activity['created_at'])); ?></p>
                                <?php if ($activity['details']): ?>
                                <p class="text-xs text-gray-600 mt-1"><?php echo $activity['details']; ?></p>
                                <?php endif; ?>
                            </div>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                    <?php else: ?>
                    <p class="text-gray-500">No recent activity found.</p>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Account Actions -->
            <div class="bg-white rounded-lg shadow overflow-hidden mt-6">
                <div class="p-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-800">Account Actions</h2>
                </div>
                
                <div class="p-4">
                    <ul class="space-y-2">
                        <li>
                            <a href="<?php echo SITE_URL; ?>/index.php?page=settings" class="flex items-center text-blue-600 hover:text-blue-800">
                                <i class="fas fa-cog w-5"></i>
                                <span class="ml-2">Account Settings</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo SITE_URL; ?>/logout.php" class="flex items-center text-red-600 hover:text-red-800">
                                <i class="fas fa-sign-out-alt w-5"></i>
                                <span class="ml-2">Logout</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div> 