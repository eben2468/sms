<?php
$pageTitle = "Student List";

// Check user permission
if (!hasPermission('view_students')) {
    setFlashMessage('You do not have permission to access this page.', 'danger');
    header('Location: index.php?page=dashboard');
    exit;
}

// Get filters from URL
$class_id = isset($_GET['class_id']) ? (int)$_GET['class_id'] : null;
$status = isset($_GET['status']) ? sanitize($_GET['status']) : null;
$search = isset($_GET['search']) ? sanitize($_GET['search']) : null;

// Build the query
$query = "SELECT s.*, u.name, u.email, u.status, c.name as class_name, c.section 
          FROM students s 
          JOIN users u ON s.user_id = u.id 
          JOIN classes c ON s.class_id = c.id 
          WHERE 1=1";
$params = [];

if ($class_id) {
    $query .= " AND s.class_id = ?";
    $params[] = $class_id;
}

if ($status) {
    $query .= " AND u.status = ?";
    $params[] = $status;
}

if ($search) {
    $query .= " AND (u.name LIKE ? OR s.admission_number LIKE ? OR u.email LIKE ?)";
    $searchTerm = "%$search%";
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $params[] = $searchTerm;
}

$query .= " ORDER BY s.admission_number DESC";

// Get all classes for filter
try {
    $stmt = $conn->query("SELECT id, name, section FROM classes ORDER BY name, section");
    $classes = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $classes = [];
    setFlashMessage('Failed to fetch classes: ' . $e->getMessage(), 'danger');
}

// Get students
try {
    $stmt = $conn->prepare($query);
    $stmt->execute($params);
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $students = [];
    setFlashMessage('Failed to fetch students: ' . $e->getMessage(), 'danger');
}
?>

<div class="container mx-auto">
    <!-- Page header -->
    <div class="flex flex-col md:flex-row items-center justify-between mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Student List</h1>
            <p class="text-gray-600 mt-1">Manage and view all students</p>
        </div>
        <div class="mt-4 md:mt-0">
            <a href="<?php echo SITE_URL; ?>/index.php?page=student/admission" class="btn btn-primary">
                <i class="fas fa-user-plus mr-2"></i> New Admission
            </a>
        </div>
    </div>
    
    <!-- Filter and search -->
    <div class="card mb-6">
        <div class="card-body">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label for="filter-class" class="form-label">Filter by Class</label>
                    <select id="filter-class" class="form-control">
                        <option value="">All Classes</option>
                        <?php foreach ($classes as $class): ?>
                        <option value="<?php echo $class['name'] . ' ' . $class['section']; ?>">
                            <?php echo $class['name'] . ' - ' . $class['section']; ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label for="filter-gender" class="form-label">Filter by Gender</label>
                    <select id="filter-gender" class="form-control">
                        <option value="">All Genders</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                <div>
                    <label for="filter-status" class="form-label">Filter by Status</label>
                    <select id="filter-status" class="form-control">
                        <option value="">All Status</option>
                        <option value="Active">Active</option>
                        <option value="Inactive">Inactive</option>
                    </select>
                </div>
                <div>
                    <label for="search" class="form-label">Search</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                        <input type="text" id="search" class="form-control pl-10" placeholder="Search by name, admission number...">
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Students list -->
    <div class="card">
        <div class="card-header flex justify-between items-center">
            <h2 class="text-lg font-semibold">Students</h2>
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
                            <th class="px-4 py-3">Admission #</th>
                            <th class="px-4 py-3">Student Name</th>
                            <th class="px-4 py-3">Class</th>
                            <th class="px-4 py-3">Gender</th>
                            <th class="px-4 py-3">Phone</th>
                            <th class="px-4 py-3">Parent/Guardian</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $student): ?>
                        <tr class="hover:bg-gray-50 student-row"
                            data-class="<?php echo $student['class_name'] . ' ' . $student['section']; ?>"
                            data-gender="<?php echo $student['gender']; ?>"
                            data-status="<?php echo $student['status']; ?>"
                            data-search="<?php echo strtolower($student['name'] . ' ' . $student['admission_number']); ?>">
                            <td class="px-4 py-3"><?php echo $student['admission_number']; ?></td>
                            <td class="px-4 py-3 font-medium"><?php echo $student['name']; ?></td>
                            <td class="px-4 py-3"><?php echo $student['class_name'] . ' - ' . $student['section']; ?></td>
                            <td class="px-4 py-3"><?php echo $student['gender']; ?></td>
                            <td class="px-4 py-3"><?php echo $student['phone']; ?></td>
                            <td class="px-4 py-3"><?php echo $student['parent_name']; ?></td>
                            <td class="px-4 py-3">
                                <?php if ($student['status'] === 'active'): ?>
                                <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Active</span>
                                <?php else: ?>
                                <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Inactive</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <a href="<?php echo SITE_URL; ?>/index.php?page=student/profile&id=<?php echo $student['id']; ?>" class="text-indigo-600 hover:text-indigo-800 mr-2" title="View Profile">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="<?php echo SITE_URL; ?>/index.php?page=student/edit&id=<?php echo $student['id']; ?>" class="text-blue-600 hover:text-blue-800 mr-2" title="Edit Student">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button class="text-red-600 hover:text-red-800" title="Delete Student" onclick="confirmDelete(<?php echo $student['id']; ?>)">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Card View -->
        <div class="card-body grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="card-view" style="display: none;">
            <?php foreach ($students as $student): ?>
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden student-card"
                 data-class="<?php echo $student['class_name'] . ' ' . $student['section']; ?>"
                 data-gender="<?php echo $student['gender']; ?>"
                 data-status="<?php echo $student['status']; ?>"
                 data-search="<?php echo strtolower($student['name'] . ' ' . $student['admission_number']); ?>">
                <div class="p-4 flex items-start">
                    <div class="flex-shrink-0 mr-4">
                        <?php if ($student['gender'] === 'Male'): ?>
                        <div class="w-16 h-16 rounded-full bg-blue-100 flex items-center justify-center text-blue-500">
                            <i class="fas fa-user text-2xl"></i>
                        </div>
                        <?php else: ?>
                        <div class="w-16 h-16 rounded-full bg-pink-100 flex items-center justify-center text-pink-500">
                            <i class="fas fa-user text-2xl"></i>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-lg font-semibold text-gray-800"><?php echo $student['name']; ?></h3>
                        <p class="text-sm text-gray-600"><?php echo $student['admission_number']; ?></p>
                        <div class="mt-2">
                            <?php if ($student['status'] === 'active'): ?>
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
                            <p class="text-gray-500">Class</p>
                            <p class="font-medium"><?php echo $student['class_name'] . ' - ' . $student['section']; ?></p>
                        </div>
                        <div>
                            <p class="text-gray-500">Gender</p>
                            <p class="font-medium"><?php echo $student['gender']; ?></p>
                        </div>
                    </div>
                </div>
                <div class="border-t border-gray-100 px-4 py-3 flex justify-between items-center">
                    <a href="<?php echo SITE_URL; ?>/index.php?page=student/profile&id=<?php echo $student['id']; ?>" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">
                        View Profile
                    </a>
                    <div>
                        <a href="<?php echo SITE_URL; ?>/index.php?page=student/edit&id=<?php echo $student['id']; ?>" class="text-blue-600 hover:text-blue-800 mr-2" title="Edit Student">
                            <i class="fas fa-edit"></i>
                        </a>
                        <button class="text-red-600 hover:text-red-800" title="Delete Student" onclick="confirmDelete(<?php echo $student['id']; ?>)">
                            <i class="fas fa-trash-alt"></i>
                        </button>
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
                <h3 class="text-lg font-semibold">Delete Student</h3>
                <button class="text-gray-400 hover:text-gray-500" onclick="closeModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="p-5">
                <p class="text-gray-700">Are you sure you want to delete this student? This action cannot be undone.</p>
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
    const filterClass = document.getElementById('filter-class');
    const filterGender = document.getElementById('filter-gender');
    const filterStatus = document.getElementById('filter-status');
    const searchInput = document.getElementById('search');
    
    function applyFilters() {
        const classFilter = filterClass.value.toLowerCase();
        const genderFilter = filterGender.value.toLowerCase();
        const statusFilter = filterStatus.value.toLowerCase();
        const searchFilter = searchInput.value.toLowerCase();
        
        // Filter table rows
        const studentRows = document.querySelectorAll('.student-row');
        studentRows.forEach(row => {
            const rowClass = row.getAttribute('data-class').toLowerCase();
            const rowGender = row.getAttribute('data-gender').toLowerCase();
            const rowStatus = row.getAttribute('data-status').toLowerCase();
            const rowSearch = row.getAttribute('data-search').toLowerCase();
            
            const matchesClass = classFilter === '' || rowClass.includes(classFilter);
            const matchesGender = genderFilter === '' || rowGender === genderFilter;
            const matchesStatus = statusFilter === '' || rowStatus === statusFilter;
            const matchesSearch = searchFilter === '' || rowSearch.includes(searchFilter);
            
            row.style.display = matchesClass && matchesGender && matchesStatus && matchesSearch ? '' : 'none';
        });
        
        // Filter cards
        const studentCards = document.querySelectorAll('.student-card');
        studentCards.forEach(card => {
            const cardClass = card.getAttribute('data-class').toLowerCase();
            const cardGender = card.getAttribute('data-gender').toLowerCase();
            const cardStatus = card.getAttribute('data-status').toLowerCase();
            const cardSearch = card.getAttribute('data-search').toLowerCase();
            
            const matchesClass = classFilter === '' || cardClass.includes(classFilter);
            const matchesGender = genderFilter === '' || cardGender === genderFilter;
            const matchesStatus = statusFilter === '' || cardStatus === statusFilter;
            const matchesSearch = searchFilter === '' || cardSearch.includes(searchFilter);
            
            card.style.display = matchesClass && matchesGender && matchesStatus && matchesSearch ? '' : 'none';
        });
    }
    
    filterClass.addEventListener('change', applyFilters);
    filterGender.addEventListener('change', applyFilters);
    filterStatus.addEventListener('change', applyFilters);
    searchInput.addEventListener('input', applyFilters);
    
    // Export functionality
    document.getElementById('export-btn').addEventListener('click', function() {
        alert('In a real application, this would export the student list as CSV/Excel');
    });
});

// Delete confirmation modal
let studentIdToDelete = null;

function confirmDelete(id) {
    studentIdToDelete = id;
    document.getElementById('deleteModal').classList.remove('hidden');
}

function closeModal() {
    document.getElementById('deleteModal').classList.add('hidden');
    studentIdToDelete = null;
}

document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
    if (studentIdToDelete) {
        // In a real app, this would send an AJAX request to delete the student
        alert('Student with ID ' + studentIdToDelete + ' would be deleted in a real application');
        closeModal();
    }
});
</script> 