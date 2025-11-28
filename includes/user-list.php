<?php
/**
 * User List Component
 * 
 * This component displays a list of users with avatars
 * Usage:
 * include_once 'includes/user-list.php';
 * 
 * // Display user list
 * displayUserList($users, ['name', 'email', 'role', 'created_at'], 'index.php?page=users');
 */

// Make sure avatar component is included
include_once 'includes/avatar.php';

/**
 * Display a list of users with avatars
 * 
 * @param array $users Array of user data
 * @param array $columns Columns to display (e.g., ['name', 'email', 'role'])
 * @param string $baseUrl Base URL for actions (optional)
 * @param array $actions Available actions (optional)
 * @return void Outputs the HTML for the user list
 */
function displayUserList($users, $columns = ['name', 'email', 'role'], $baseUrl = '', $actions = ['view', 'edit', 'delete']) {
    // Define column headers and data mappings
    $columnHeaders = [
        'id' => 'ID',
        'name' => 'Name',
        'email' => 'Email',
        'username' => 'Username',
        'role' => 'Role',
        'status' => 'Status',
        'created_at' => 'Created',
        'last_login' => 'Last Login'
    ];
    
    // Function to format cell data
    $formatCell = function($user, $column) {
        switch ($column) {
            case 'role':
                return ucfirst($user[$column]);
            case 'status':
                $statusClass = $user[$column] == 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800';
                return '<span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full ' . $statusClass . '">' . 
                       ucfirst($user[$column]) . '</span>';
            case 'created_at':
            case 'last_login':
                return isset($user[$column]) ? date('M d, Y', strtotime($user[$column])) : '-';
            default:
                return $user[$column] ?? '-';
        }
    };
    ?>
    
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <?php foreach ($columns as $column): ?>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <?php echo $columnHeaders[$column] ?? ucfirst($column); ?>
                        </th>
                    <?php endforeach; ?>
                    
                    <?php if (!empty($actions)): ?>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Actions
                        </th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php if (empty($users)): ?>
                    <tr>
                        <td colspan="<?php echo count($columns) + (!empty($actions) ? 1 : 0); ?>" class="px-6 py-4 text-center text-sm text-gray-500">
                            No users found
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <?php foreach ($columns as $column): ?>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <?php if ($column === 'name'): ?>
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-10 w-10">
                                                <?php displayAvatar($user['name'], $user['role'] ?? '', null, 'sm'); ?>
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900">
                                                    <?php echo htmlspecialchars($user['name']); ?>
                                                </div>
                                                <?php if (isset($user['username']) && !in_array('username', $columns)): ?>
                                                    <div class="text-sm text-gray-500">
                                                        @<?php echo htmlspecialchars($user['username']); ?>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php else: ?>
                                        <div class="text-sm text-gray-900">
                                            <?php echo $formatCell($user, $column); ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                            <?php endforeach; ?>
                            
                            <?php if (!empty($actions)): ?>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <?php if (in_array('view', $actions)): ?>
                                        <a href="<?php echo $baseUrl . '&action=view&id=' . $user['id']; ?>" class="text-blue-600 hover:text-blue-900 mr-3">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    <?php endif; ?>
                                    
                                    <?php if (in_array('edit', $actions)): ?>
                                        <a href="<?php echo $baseUrl . '&action=edit&id=' . $user['id']; ?>" class="text-indigo-600 hover:text-indigo-900 mr-3">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    <?php endif; ?>
                                    
                                    <?php if (in_array('delete', $actions)): ?>
                                        <a href="#" onclick="confirmDelete('<?php echo $baseUrl . '&action=delete&id=' . $user['id']; ?>')" class="text-red-600 hover:text-red-900">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    <?php endif; ?>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <?php if (in_array('delete', $actions)): ?>
        <script>
            function confirmDelete(url) {
                if (confirm('Are you sure you want to delete this user? This action cannot be undone.')) {
                    window.location.href = url;
                }
            }
        </script>
    <?php endif;
}

/**
 * Display a grid of user cards
 * 
 * @param array $users Array of user data
 * @param string $baseUrl Base URL for actions (optional)
 * @param array $actions Available actions (optional)
 * @return void Outputs the HTML for the user grid
 */
function displayUserGrid($users, $baseUrl = '', $actions = ['view', 'edit', 'delete']) {
    // Include user card component
    include_once 'includes/user-card.php';
    ?>
    
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
        <?php if (empty($users)): ?>
            <div class="col-span-full text-center py-8 text-gray-500">
                No users found
            </div>
        <?php else: ?>
            <?php foreach ($users as $user): ?>
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <div class="p-4 text-center">
                        <?php displayAvatar($user['name'], $user['role'] ?? '', null, 'md'); ?>
                        
                        <h3 class="mt-2 text-lg font-medium text-gray-900"><?php echo htmlspecialchars($user['name']); ?></h3>
                        <p class="text-sm text-gray-500"><?php echo ucfirst($user['role'] ?? ''); ?></p>
                        <p class="text-sm text-gray-500 mt-1"><?php echo htmlspecialchars($user['email']); ?></p>
                    </div>
                    
                    <?php if (!empty($actions)): ?>
                        <div class="border-t border-gray-200 bg-gray-50 px-4 py-3 flex justify-center space-x-4">
                            <?php if (in_array('view', $actions)): ?>
                                <a href="<?php echo $baseUrl . '&action=view&id=' . $user['id']; ?>" class="text-blue-600 hover:text-blue-900">
                                    <i class="fas fa-eye mr-1"></i> View
                                </a>
                            <?php endif; ?>
                            
                            <?php if (in_array('edit', $actions)): ?>
                                <a href="<?php echo $baseUrl . '&action=edit&id=' . $user['id']; ?>" class="text-indigo-600 hover:text-indigo-900">
                                    <i class="fas fa-edit mr-1"></i> Edit
                                </a>
                            <?php endif; ?>
                            
                            <?php if (in_array('delete', $actions)): ?>
                                <a href="#" onclick="confirmDelete('<?php echo $baseUrl . '&action=delete&id=' . $user['id']; ?>')" class="text-red-600 hover:text-red-900">
                                    <i class="fas fa-trash mr-1"></i> Delete
                                </a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    
    <?php if (in_array('delete', $actions)): ?>
        <script>
            function confirmDelete(url) {
                if (confirm('Are you sure you want to delete this user? This action cannot be undone.')) {
                    window.location.href = url;
                }
            }
        </script>
    <?php endif;
}
?> 