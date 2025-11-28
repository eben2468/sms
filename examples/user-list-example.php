<?php
// Include necessary files
include_once '../includes/header.php';
include_once '../includes/user-list.php';

// Sample user data
$users = [
    [
        'id' => 1,
        'name' => 'John Doe',
        'email' => 'john.doe@school.edu',
        'username' => 'johndoe',
        'role' => 'admin',
        'status' => 'active',
        'created_at' => '2022-01-15',
        'last_login' => '2023-06-10'
    ],
    [
        'id' => 2,
        'name' => 'Jane Smith',
        'email' => 'jane.smith@school.edu',
        'username' => 'janesmith',
        'role' => 'teacher',
        'status' => 'active',
        'created_at' => '2022-02-20',
        'last_login' => '2023-06-12'
    ],
    [
        'id' => 3,
        'name' => 'Mike Johnson',
        'email' => 'mike.johnson@school.edu',
        'username' => 'mikejohnson',
        'role' => 'student',
        'status' => 'active',
        'created_at' => '2022-03-10',
        'last_login' => '2023-06-11'
    ],
    [
        'id' => 4,
        'name' => 'Sarah Williams',
        'email' => 'sarah.williams@school.edu',
        'username' => 'sarahw',
        'role' => 'parent',
        'status' => 'inactive',
        'created_at' => '2022-04-05',
        'last_login' => '2023-05-20'
    ],
    [
        'id' => 5,
        'name' => 'Robert Brown',
        'email' => 'robert.brown@school.edu',
        'username' => 'robertb',
        'role' => 'accountant',
        'status' => 'active',
        'created_at' => '2022-05-12',
        'last_login' => '2023-06-09'
    ],
    [
        'id' => 6,
        'name' => 'Emily Davis',
        'email' => 'emily.davis@school.edu',
        'username' => 'emilyd',
        'role' => 'librarian',
        'status' => 'active',
        'created_at' => '2022-06-18',
        'last_login' => '2023-06-08'
    ]
];

// View mode (list or grid)
$viewMode = isset($_GET['view']) ? $_GET['view'] : 'list';
?>

<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">User List Component Examples</h1>
        
        <div class="flex space-x-2">
            <a href="?view=list" class="<?php echo $viewMode === 'list' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700'; ?> px-4 py-2 rounded-md">
                <i class="fas fa-list mr-2"></i> List View
            </a>
            <a href="?view=grid" class="<?php echo $viewMode === 'grid' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700'; ?> px-4 py-2 rounded-md">
                <i class="fas fa-th-large mr-2"></i> Grid View
            </a>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <?php if ($viewMode === 'grid'): ?>
            <div class="p-6">
                <?php displayUserGrid($users, 'user-list-example.php'); ?>
            </div>
        <?php else: ?>
            <div class="p-4">
                <div class="mb-4">
                    <label for="columns" class="block text-sm font-medium text-gray-700 mb-1">Select columns to display:</label>
                    <div class="flex flex-wrap gap-2" id="column-toggles">
                        <button class="column-toggle px-3 py-1 text-sm rounded-full bg-blue-100 text-blue-800" data-column="name">Name</button>
                        <button class="column-toggle px-3 py-1 text-sm rounded-full bg-gray-100 text-gray-800" data-column="email">Email</button>
                        <button class="column-toggle px-3 py-1 text-sm rounded-full bg-gray-100 text-gray-800" data-column="username">Username</button>
                        <button class="column-toggle px-3 py-1 text-sm rounded-full bg-blue-100 text-blue-800" data-column="role">Role</button>
                        <button class="column-toggle px-3 py-1 text-sm rounded-full bg-gray-100 text-gray-800" data-column="status">Status</button>
                        <button class="column-toggle px-3 py-1 text-sm rounded-full bg-blue-100 text-blue-800" data-column="created_at">Created</button>
                        <button class="column-toggle px-3 py-1 text-sm rounded-full bg-gray-100 text-gray-800" data-column="last_login">Last Login</button>
                    </div>
                </div>
                
                <div id="user-list-container">
                    <?php displayUserList($users, ['name', 'role', 'created_at'], 'user-list-example.php'); ?>
                </div>
            </div>
            
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const toggleButtons = document.querySelectorAll('.column-toggle');
                    const container = document.getElementById('user-list-container');
                    
                    // Get active columns
                    function getActiveColumns() {
                        const activeColumns = [];
                        toggleButtons.forEach(button => {
                            if (button.classList.contains('bg-blue-100')) {
                                activeColumns.push(button.dataset.column);
                            }
                        });
                        return activeColumns;
                    }
                    
                    // Update user list
                    function updateUserList() {
                        const activeColumns = getActiveColumns();
                        
                        // Create a simple AJAX request to refresh the list
                        const xhr = new XMLHttpRequest();
                        xhr.onreadystatechange = function() {
                            if (this.readyState === 4 && this.status === 200) {
                                container.innerHTML = this.responseText;
                            }
                        };
                        
                        // In a real application, you would make an AJAX request to the server
                        // For this example, we'll just refresh the page with query parameters
                        const columns = activeColumns.join(',');
                        window.location.href = `?columns=${columns}`;
                    }
                    
                    // Toggle column visibility
                    toggleButtons.forEach(button => {
                        button.addEventListener('click', function() {
                            // Toggle active state
                            this.classList.toggle('bg-blue-100');
                            this.classList.toggle('text-blue-800');
                            this.classList.toggle('bg-gray-100');
                            this.classList.toggle('text-gray-800');
                            
                            // Ensure at least one column is selected
                            const activeColumns = getActiveColumns();
                            if (activeColumns.length === 0) {
                                this.classList.add('bg-blue-100');
                                this.classList.add('text-blue-800');
                                this.classList.remove('bg-gray-100');
                                this.classList.remove('text-gray-800');
                                return;
                            }
                            
                            // Update the list
                            updateUserList();
                        });
                    });
                });
            </script>
        <?php endif; ?>
    </div>
    
    <div class="bg-white rounded-lg shadow-md p-6 mt-8">
        <h2 class="text-xl font-semibold mb-4">Usage Examples</h2>
        
        <div class="mb-4">
            <h3 class="text-lg font-medium mb-2">List View</h3>
            <pre class="bg-gray-100 p-4 rounded-md overflow-x-auto"><code>&lt;?php
// Include the component
include_once 'includes/user-list.php';

// Display user list with specific columns
displayUserList(
    $users,
    ['name', 'email', 'role', 'status'],
    'index.php?page=users'
);
?&gt;</code></pre>
        </div>
        
        <div>
            <h3 class="text-lg font-medium mb-2">Grid View</h3>
            <pre class="bg-gray-100 p-4 rounded-md overflow-x-auto"><code>&lt;?php
// Include the component
include_once 'includes/user-list.php';

// Display user grid
displayUserGrid(
    $users,
    'index.php?page=users',
    ['view', 'edit'] // Only show view and edit actions
);
?&gt;</code></pre>
        </div>
    </div>
</div>

<?php include_once '../includes/footer.php'; ?> 