<?php
// Set page title
$pageTitle = "Staff List";

// Check user permission
if (!hasPermission('view_staff')) {
    setFlashMessage('You do not have permission to access this page.', 'danger');
    header('Location: index.php?page=dashboard');
    exit;
}

// In a real application, this would be fetched from the database
$staff = [
    [
        'id' => 1,
        'staff_id' => 'STAFF001',
        'name' => 'John Doe',
        'email' => 'john.doe@school.com',
        'phone' => '+1234567890',
        'designation' => 'Principal',
        'department' => 'Administration',
        'joining_date' => '2018-07-15',
        'status' => 'active',
        'photo' => null
    ],
    [
        'id' => 2,
        'staff_id' => 'STAFF002',
        'name' => 'Jane Smith',
        'email' => 'jane.smith@school.com',
        'phone' => '+1234567891',
        'designation' => 'Vice Principal',
        'department' => 'Administration',
        'joining_date' => '2019-03-10',
        'status' => 'active',
        'photo' => null
    ],
    [
        'id' => 3,
        'staff_id' => 'STAFF003',
        'name' => 'Robert Johnson',
        'email' => 'robert.johnson@school.com',
        'phone' => '+1234567892',
        'designation' => 'Senior Teacher',
        'department' => 'Science',
        'joining_date' => '2019-06-22',
        'status' => 'active',
        'photo' => null
    ],
    [
        'id' => 4,
        'staff_id' => 'STAFF004',
        'name' => 'Emily Davis',
        'email' => 'emily.davis@school.com',
        'phone' => '+1234567893',
        'designation' => 'Teacher',
        'department' => 'Mathematics',
        'joining_date' => '2020-02-15',
        'status' => 'active',
        'photo' => null
    ],
    [
        'id' => 5,
        'staff_id' => 'STAFF005',
        'name' => 'Michael Wilson',
        'email' => 'michael.wilson@school.com',
        'phone' => '+1234567894',
        'designation' => 'Teacher',
        'department' => 'English',
        'joining_date' => '2020-07-10',
        'status' => 'inactive',
        'photo' => null
    ]
];

// Get departments for filter
$departments = [
    'Administration',
    'Science',
    'Mathematics',
    'English',
    'Social Studies',
    'Physical Education',
    'Arts',
    'Computer Science'
];

// Get designations for filter
$designations = [
    'Principal',
    'Vice Principal',
    'Senior Teacher',
    'Teacher',
    'Lab Assistant',
    'Librarian',
    'Administrative Staff',
    'Accountant'
];
?>

<div class="container mx-auto">
    <!-- Page header -->
    <div class="flex flex-col md:flex-row items-center justify-between mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Staff List</h1>
            <p class="text-gray-600 mt-1">Manage and view all staff members</p>
        </div>
        <div class="mt-4 md:mt-0">
            <?php if (hasPermission('add_staff')): ?>
            <a href="<?php echo SITE_URL; ?>/index.php?page=staff/add" class="btn btn-primary">
                <i class="fas fa-user-plus mr-2"></i> Add New Staff
            </a>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Filter and search -->
    <div class="card mb-6">
        <div class="card-body">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label for="filter-department" class="form-label">Department</label>
                    <select id="filter-department" class="form-control">
                        <option value="">All Departments</option>
                        <?php foreach ($departments as $department): ?>
                        <option value="<?php echo $department; ?>"><?php echo $department; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label for="filter-designation" class="form-label">Designation</label>
                    <select id="filter-designation" class="form-control">
                        <option value="">All Designations</option>
                        <?php foreach ($designations as $designation): ?>
                        <option value="<?php echo $designation; ?>"><?php echo $designation; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label for="filter-status" class="form-label">Status</label>
                    <select id="filter-status" class="form-control">
                        <option value="">All Status</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
                <div>
                    <label for="search" class="form-label">Search</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                        <input type="text" id="search" class="form-control pl-10" placeholder="Search by name, email, ID...">
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Staff list -->
    <div class="card">
        <div class="card-header flex justify-between items-center">
            <h2 class="text-lg font-semibold">Staff Members</h2>
            <div class="flex space-x-2">
                <button id="card-view-btn" class="px-3 py-1 text-sm rounded-full text-gray-500 hover:bg-gray-100">
                    <i class="fas fa-th-large mr-1"></i> Card View
                </button>
                <button id="list-view-btn" class="px-3 py-1 text-sm rounded-full bg-indigo-100 text-indigo-700">
                    <i class="fas fa-list mr-1"></i> List View
                </button>
                <button id="export-btn" class="px-3 py-1 text-sm rounded-full text-gray-500 hover:bg-gray-100">
                    <i class="fas fa-download mr-1"></i> Export
                </button>
            </div>
        </div>
        
        <!-- List View (default) -->
        <div class="card-body p-0" id="list-view">
            <div class="overflow-x-auto">
                <table class="table table-hover w-full">
                    <thead>
                        <tr>
                            <th class="px-4 py-3">Staff ID</th>
                            <th class="px-4 py-3">Name</th>
                            <th class="px-4 py-3">Designation</th>
                            <th class="px-4 py-3">Department</th>
                            <th class="px-4 py-3">Email</th>
                            <th class="px-4 py-3">Phone</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($staff as $member): ?>
                        <tr class="hover:bg-gray-50 staff-row"
                            data-department="<?php echo strtolower($member['department']); ?>"
                            data-designation="<?php echo strtolower($member['designation']); ?>"
                            data-status="<?php echo strtolower($member['status']); ?>"
                            data-search="<?php echo strtolower($member['name'] . ' ' . $member['email'] . ' ' . $member['staff_id']); ?>">
                            <td class="px-4 py-3"><?php echo $member['staff_id']; ?></td>
                            <td class="px-4 py-3">
                                <div class="flex items-center">
                                    <?php if ($member['photo']): ?>
                                    <img src="<?php echo SITE_URL; ?>/uploads/staff/<?php echo $member['photo']; ?>" alt="<?php echo $member['name']; ?>" class="h-8 w-8 rounded-full mr-2">
                                    <?php else: ?>
                                    <div class="h-8 w-8 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-500 mr-2">
                                        <span class="text-sm font-bold"><?php echo strtoupper(substr($member['name'], 0, 1)); ?></span>
                                    </div>
                                    <?php endif; ?>
                                    <span class="font-medium"><?php echo $member['name']; ?></span>
                                </div>
                            </td>
                            <td class="px-4 py-3"><?php echo $member['designation']; ?></td>
                            <td class="px-4 py-3"><?php echo $member['department']; ?></td>
                            <td class="px-4 py-3"><?php echo $member['email']; ?></td>
                            <td class="px-4 py-3"><?php echo $member['phone']; ?></td>
                            <td class="px-4 py-3">
                                <?php if ($member['status'] === 'active'): ?>
                                <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Active</span>
                                <?php else: ?>
                                <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Inactive</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <a href="<?php echo SITE_URL; ?>/index.php?page=staff/profile&id=<?php echo $member['id']; ?>" class="text-indigo-600 hover:text-indigo-800 mr-2" title="View Profile">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <?php if (hasPermission('edit_staff')): ?>
                                <a href="<?php echo SITE_URL; ?>/index.php?page=staff/edit&id=<?php echo $member['id']; ?>" class="text-blue-600 hover:text-blue-800 mr-2" title="Edit Staff">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <?php endif; ?>
                                <?php if (hasPermission('delete_staff')): ?>
                                <button class="text-red-600 hover:text-red-800" title="Delete Staff" onclick="confirmDelete(<?php echo $member['id']; ?>)">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Card View -->
        <div class="card-body grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="card-view" style="display: none;">
            <?php foreach ($staff as $member): ?>
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden staff-card"
                 data-department="<?php echo strtolower($member['department']); ?>"
                 data-designation="<?php echo strtolower($member['designation']); ?>"
                 data-status="<?php echo strtolower($member['status']); ?>"
                 data-search="<?php echo strtolower($member['name'] . ' ' . $member['email'] . ' ' . $member['staff_id']); ?>">
                <div class="p-4 flex items-start">
                    <div class="flex-shrink-0 mr-4">
                        <?php if ($member['photo']): ?>
                        <img src="<?php echo SITE_URL; ?>/uploads/staff/<?php echo $member['photo']; ?>" alt="<?php echo $member['name']; ?>" class="h-16 w-16 rounded-full object-cover">
                        <?php else: ?>
                        <div class="h-16 w-16 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-500">
                            <span class="text-2xl font-bold"><?php echo strtoupper(substr($member['name'], 0, 1)); ?></span>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-lg font-semibold text-gray-800"><?php echo $member['name']; ?></h3>
                        <p class="text-sm text-gray-600"><?php echo $member['designation']; ?></p>
                        <div class="mt-2">
                            <?php if ($member['status'] === 'active'): ?>
                            <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Active</span>
                            <?php else: ?>
                            <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Inactive</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="border-t border-gray-100 px-4 py-3 bg-gray-50">
                    <div class="grid grid-cols-2 gap-2 text-sm">
                        <div>
                            <p class="text-gray-500">Department</p>
                            <p class="font-medium"><?php echo $member['department']; ?></p>
                        </div>
                        <div>
                            <p class="text-gray-500">Joined</p>
                            <p class="font-medium"><?php echo date('M d, Y', strtotime($member['joining_date'])); ?></p>
                        </div>
                    </div>
                </div>
                <div class="border-t border-gray-100 px-4 py-3 flex justify-between items-center">
                    <a href="<?php echo SITE_URL; ?>/index.php?page=staff/profile&id=<?php echo $member['id']; ?>" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">
                        View Profile
                    </a>
                    <div>
                        <?php if (hasPermission('edit_staff')): ?>
                        <a href="<?php echo SITE_URL; ?>/index.php?page=staff/edit&id=<?php echo $member['id']; ?>" class="text-blue-600 hover:text-blue-800 mr-2" title="Edit Staff">
                            <i class="fas fa-edit"></i>
                        </a>
                        <?php endif; ?>
                        <?php if (hasPermission('delete_staff')): ?>
                        <button class="text-red-600 hover:text-red-800" title="Delete Staff" onclick="confirmDelete(<?php echo $member['id']; ?>)">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <!-- Pagination -->
        <div class="card-footer flex justify-between items-center">
            <p class="text-sm text-gray-600">Showing 1 to 5 of 5 entries</p>
            <div class="flex space-x-1">
                <button class="px-3 py-1 rounded bg-gray-200 text-gray-600">Previous</button>
                <button class="px-3 py-1 rounded bg-indigo-600 text-white">1</button>
                <button class="px-3 py-1 rounded bg-gray-200 text-gray-600">Next</button>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="fixed inset-0 bg-black opacity-50"></div>
        <div class="bg-white rounded-lg shadow-xl w-full max-w-md z-10">
            <div class="flex justify-between items-center p-5 border-b">
                <h3 class="text-lg font-semibold">Delete Staff</h3>
                <button class="text-gray-400 hover:text-gray-500" onclick="closeModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="p-5">
                <p class="text-gray-700">Are you sure you want to delete this staff member? This action cannot be undone.</p>
            </div>
            <div class="p-5 border-t flex justify-end space-x-3">
                <button class="btn btn-secondary" onclick="closeModal()">Cancel</button>
                <button class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Toggle between card and list view
    const cardViewBtn = document.getElementById('card-view-btn');
    const listViewBtn = document.getElementById('list-view-btn');
    const cardView = document.getElementById('card-view');
    const listView = document.getElementById('list-view');
    
    cardViewBtn.addEventListener('click', function() {
        cardView.style.display = '';
        listView.style.display = 'none';
        cardViewBtn.classList.add('bg-indigo-100', 'text-indigo-700');
        cardViewBtn.classList.remove('text-gray-500', 'hover:bg-gray-100');
        listViewBtn.classList.add('text-gray-500', 'hover:bg-gray-100');
        listViewBtn.classList.remove('bg-indigo-100', 'text-indigo-700');
    });
    
    listViewBtn.addEventListener('click', function() {
        cardView.style.display = 'none';
        listView.style.display = '';
        listViewBtn.classList.add('bg-indigo-100', 'text-indigo-700');
        listViewBtn.classList.remove('text-gray-500', 'hover:bg-gray-100');
        cardViewBtn.classList.add('text-gray-500', 'hover:bg-gray-100');
        cardViewBtn.classList.remove('bg-indigo-100', 'text-indigo-700');
    });
    
    // Filter functionality
    const filterDepartment = document.getElementById('filter-department');
    const filterDesignation = document.getElementById('filter-designation');
    const filterStatus = document.getElementById('filter-status');
    const searchInput = document.getElementById('search');
    
    function applyFilters() {
        const departmentFilter = filterDepartment.value.toLowerCase();
        const designationFilter = filterDesignation.value.toLowerCase();
        const statusFilter = filterStatus.value.toLowerCase();
        const searchFilter = searchInput.value.toLowerCase();
        
        // Filter table rows
        const staffRows = document.querySelectorAll('.staff-row');
        staffRows.forEach(row => {
            const rowDepartment = row.getAttribute('data-department').toLowerCase();
            const rowDesignation = row.getAttribute('data-designation').toLowerCase();
            const rowStatus = row.getAttribute('data-status').toLowerCase();
            const rowSearch = row.getAttribute('data-search').toLowerCase();
            
            const matchesDepartment = departmentFilter === '' || rowDepartment === departmentFilter;
            const matchesDesignation = designationFilter === '' || rowDesignation === designationFilter;
            const matchesStatus = statusFilter === '' || rowStatus === statusFilter;
            const matchesSearch = searchFilter === '' || rowSearch.includes(searchFilter);
            
            row.style.display = matchesDepartment && matchesDesignation && matchesStatus && matchesSearch ? '' : 'none';
        });
        
        // Filter cards
        const staffCards = document.querySelectorAll('.staff-card');
        staffCards.forEach(card => {
            const cardDepartment = card.getAttribute('data-department').toLowerCase();
            const cardDesignation = card.getAttribute('data-designation').toLowerCase();
            const cardStatus = card.getAttribute('data-status').toLowerCase();
            const cardSearch = card.getAttribute('data-search').toLowerCase();
            
            const matchesDepartment = departmentFilter === '' || cardDepartment === departmentFilter;
            const matchesDesignation = designationFilter === '' || cardDesignation === designationFilter;
            const matchesStatus = statusFilter === '' || cardStatus === statusFilter;
            const matchesSearch = searchFilter === '' || cardSearch.includes(searchFilter);
            
            card.style.display = matchesDepartment && matchesDesignation && matchesStatus && matchesSearch ? '' : 'none';
        });
    }
    
    filterDepartment.addEventListener('change', applyFilters);
    filterDesignation.addEventListener('change', applyFilters);
    filterStatus.addEventListener('change', applyFilters);
    searchInput.addEventListener('input', applyFilters);
    
    // Export functionality
    document.getElementById('export-btn').addEventListener('click', function() {
        alert('In a real application, this would export the staff list as CSV/Excel');
    });
});

// Delete confirmation modal
let staffIdToDelete = null;

function confirmDelete(id) {
    staffIdToDelete = id;
    document.getElementById('deleteModal').classList.remove('hidden');
}

function closeModal() {
    document.getElementById('deleteModal').classList.add('hidden');
    staffIdToDelete = null;
}

document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
    if (staffIdToDelete) {
        // In a real app, this would send an AJAX request to delete the staff
        alert('Staff with ID ' + staffIdToDelete + ' would be deleted in a real application');
        closeModal();
    }
});
</script> 