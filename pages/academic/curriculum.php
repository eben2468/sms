<?php
require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../includes/header.php';

// Set page title
$pageTitle = "Curriculum & Syllabus";

// Check user permission
if (!hasPermission('view_curriculum')) {
    setFlashMessage('You do not have permission to access this page.', 'danger');
    header('Location: index.php?page=dashboard');
    exit;
}

// Get subjects (in a real app, this would be fetched from the database)
$subjects = [
    [
        'id' => 1, 
        'name' => 'Mathematics', 
        'code' => 'MATH101', 
        'description' => 'Basic mathematics including algebra, geometry, and calculus',
        'classes' => ['Grade 10', 'Grade 11']
    ],
    [
        'id' => 2, 
        'name' => 'Physics', 
        'code' => 'PHYS101', 
        'description' => 'Fundamentals of physics including mechanics and thermodynamics',
        'classes' => ['Grade 10', 'Grade 11']
    ],
    [
        'id' => 3, 
        'name' => 'Chemistry', 
        'code' => 'CHEM101', 
        'description' => 'Introduction to chemistry including organic and inorganic chemistry',
        'classes' => ['Grade 10', 'Grade 11']
    ],
    [
        'id' => 4, 
        'name' => 'Biology', 
        'code' => 'BIO101', 
        'description' => 'Study of living organisms and their interactions',
        'classes' => ['Grade 10', 'Grade 11']
    ],
    [
        'id' => 5, 
        'name' => 'English', 
        'code' => 'ENG101', 
        'description' => 'English language and literature',
        'classes' => ['Grade 10', 'Grade 11']
    ]
];

// Handle form submission (in a real app, this would save to the database)
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_subject'])) {
        // Process add subject form
        $message = 'Subject added successfully!';
    } elseif (isset($_POST['edit_subject'])) {
        // Process edit subject form
        $message = 'Subject updated successfully!';
    } elseif (isset($_POST['delete_subject'])) {
        // Process delete subject
        $message = 'Subject deleted successfully!';
    } elseif (isset($_POST['upload_syllabus'])) {
        // Process syllabus upload
        $message = 'Syllabus uploaded successfully!';
    }
}
?>

<div class="container px-6 mx-auto grid">
    <div class="flex justify-between items-center my-6">
        <h2 class="text-2xl font-semibold text-gray-700 dark:text-gray-200">
            <?php echo $pageTitle; ?>
        </h2>
        <button id="addNewBtn" class="flex items-center justify-between px-4 py-2 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">
            <svg class="w-4 h-4 mr-2 -ml-1" fill="currentColor" aria-hidden="true" viewBox="0 0 20 20">
                <path d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd" fill-rule="evenodd"></path>
            </svg>
            <span>Add New Subject</span>
        </button>
    </div>

    <?php if ($message): ?>
    <div class="alert alert-success mb-6">
        <?php echo $message; ?>
    </div>
    <?php endif; ?>

    <!-- Search and Filter Section -->
    <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
        <div class="flex-1 w-full md:w-auto">
            <div class="relative w-full max-w-xl">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3">
                    <svg class="w-5 h-5 text-gray-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <input type="text" id="searchInput" class="w-full pl-10 pr-4 py-2 text-sm text-gray-700 placeholder-gray-500 bg-white border border-gray-300 rounded-lg focus:outline-none focus:shadow-outline-purple focus:border-purple-300" placeholder="Search subjects...">
            </div>
        </div>
        <div class="flex gap-4">
            <select id="classFilter" class="w-48 px-4 py-2 text-sm text-gray-700 bg-white border border-gray-300 rounded-lg focus:outline-none focus:shadow-outline-purple focus:border-purple-300">
                <option value="">All Classes</option>
                <?php
                $query = "SELECT * FROM classes ORDER BY name";
                $result = $conn->query($query);
                while($row = $result->fetch_assoc()) {
                    echo "<option value='".$row['id']."'>".$row['name']."</option>";
                }
                ?>
            </select>
            <button id="exportBtn" class="flex items-center px-4 py-2 text-sm font-medium text-white bg-green-600 rounded-lg hover:bg-green-700 focus:outline-none focus:shadow-outline-green">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                Export
            </button>
        </div>
    </div>

    <!-- Subjects list -->
    <div class="card">
        <div class="card-header">
            <h2 class="text-lg font-semibold">Subjects & Courses</h2>
        </div>
        <div class="card-body p-0">
            <div class="overflow-x-auto">
                <table class="table table-hover w-full">
                    <thead>
                        <tr>
                            <th class="px-4 py-3">Subject Code</th>
                            <th class="px-4 py-3">Subject Name</th>
                            <th class="px-4 py-3">Classes</th>
                            <th class="px-4 py-3">Description</th>
                            <th class="px-4 py-3">Syllabus</th>
                            <th class="px-4 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($subjects as $subject): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3"><?php echo $subject['code']; ?></td>
                            <td class="px-4 py-3 font-medium"><?php echo $subject['name']; ?></td>
                            <td class="px-4 py-3">
                                <?php foreach ($subject['classes'] as $class): ?>
                                    <span class="inline-block bg-gray-100 text-gray-800 text-xs px-2 py-1 rounded-full mr-1"><?php echo $class; ?></span>
                                <?php endforeach; ?>
                            </td>
                            <td class="px-4 py-3"><?php echo $subject['description']; ?></td>
                            <td class="px-4 py-3">
                                <button class="text-indigo-600 hover:text-indigo-800" data-modal-target="uploadSyllabusModal" data-subject-id="<?php echo $subject['id']; ?>">
                                    <i class="fas fa-upload mr-1"></i> Upload
                                </button>
                                <?php if ($subject['id'] % 2 === 0): ?>
                                <a href="#" class="text-green-600 hover:text-green-800 ml-2">
                                    <i class="fas fa-download mr-1"></i> Download
                                </a>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <button class="text-blue-600 hover:text-blue-800 mr-2" data-modal-target="editSubjectModal" data-subject-id="<?php echo $subject['id']; ?>">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="text-red-600 hover:text-red-800" data-modal-target="deleteSubjectModal" data-subject-id="<?php echo $subject['id']; ?>">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Pagination -->
    <div class="mt-6 flex justify-between items-center">
        <p class="text-sm text-gray-600">Showing 1 to 5 of 5 entries</p>
        <div class="flex space-x-1">
            <button class="px-3 py-1 rounded bg-gray-200 text-gray-600">Previous</button>
            <button class="px-3 py-1 rounded bg-indigo-600 text-white">1</button>
            <button class="px-3 py-1 rounded bg-gray-200 text-gray-600">Next</button>
        </div>
    </div>
</div>

<!-- Add Subject Modal -->
<div id="addSubjectModal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="fixed inset-0 bg-black opacity-50"></div>
        <div class="bg-white rounded-lg shadow-xl w-full max-w-md z-10">
            <div class="flex justify-between items-center p-5 border-b">
                <h3 class="text-lg font-semibold">Add New Subject</h3>
                <button class="text-gray-400 hover:text-gray-500" data-modal-close>
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form method="POST" action="">
                <div class="p-5 space-y-4">
                    <div class="form-group">
                        <label for="subject_name" class="form-label">Subject Name</label>
                        <input type="text" id="subject_name" name="subject_name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="subject_code" class="form-label">Subject Code</label>
                        <input type="text" id="subject_code" name="subject_code" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="classes" class="form-label">Classes</label>
                        <select id="classes" name="classes[]" class="form-control" multiple required>
                            <option value="Grade 10">Grade 10</option>
                            <option value="Grade 11">Grade 11</option>
                            <option value="Grade 12">Grade 12</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="description" class="form-label">Description</label>
                        <textarea id="description" name="description" class="form-control" rows="3"></textarea>
                    </div>
                </div>
                <div class="p-5 border-t flex justify-end space-x-3">
                    <button type="button" class="btn btn-secondary" data-modal-close>Cancel</button>
                    <button type="submit" name="add_subject" class="btn btn-primary">Add Subject</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Subject Modal -->
<div id="editSubjectModal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="fixed inset-0 bg-black opacity-50"></div>
        <div class="bg-white rounded-lg shadow-xl w-full max-w-md z-10">
            <div class="flex justify-between items-center p-5 border-b">
                <h3 class="text-lg font-semibold">Edit Subject</h3>
                <button class="text-gray-400 hover:text-gray-500" data-modal-close>
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form method="POST" action="">
                <input type="hidden" name="subject_id" id="edit_subject_id">
                <div class="p-5 space-y-4">
                    <div class="form-group">
                        <label for="edit_subject_name" class="form-label">Subject Name</label>
                        <input type="text" id="edit_subject_name" name="subject_name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="edit_subject_code" class="form-label">Subject Code</label>
                        <input type="text" id="edit_subject_code" name="subject_code" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="edit_classes" class="form-label">Classes</label>
                        <select id="edit_classes" name="classes[]" class="form-control" multiple required>
                            <option value="Grade 10">Grade 10</option>
                            <option value="Grade 11">Grade 11</option>
                            <option value="Grade 12">Grade 12</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="edit_description" class="form-label">Description</label>
                        <textarea id="edit_description" name="description" class="form-control" rows="3"></textarea>
                    </div>
                </div>
                <div class="p-5 border-t flex justify-end space-x-3">
                    <button type="button" class="btn btn-secondary" data-modal-close>Cancel</button>
                    <button type="submit" name="edit_subject" class="btn btn-primary">Update Subject</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Upload Syllabus Modal -->
<div id="uploadSyllabusModal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="fixed inset-0 bg-black opacity-50"></div>
        <div class="bg-white rounded-lg shadow-xl w-full max-w-md z-10">
            <div class="flex justify-between items-center p-5 border-b">
                <h3 class="text-lg font-semibold">Upload Syllabus</h3>
                <button class="text-gray-400 hover:text-gray-500" data-modal-close>
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form method="POST" action="" enctype="multipart/form-data">
                <input type="hidden" name="subject_id" id="syllabus_subject_id">
                <div class="p-5 space-y-4">
                    <div class="form-group">
                        <label for="syllabus_file" class="form-label">Select File (PDF, DOC, DOCX)</label>
                        <input type="file" id="syllabus_file" name="syllabus_file" class="form-control" accept=".pdf,.doc,.docx" required>
                    </div>
                    <div class="form-group">
                        <label for="syllabus_description" class="form-label">Description</label>
                        <textarea id="syllabus_description" name="syllabus_description" class="form-control" rows="3"></textarea>
                    </div>
                </div>
                <div class="p-5 border-t flex justify-end space-x-3">
                    <button type="button" class="btn btn-secondary" data-modal-close>Cancel</button>
                    <button type="submit" name="upload_syllabus" class="btn btn-primary">Upload</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Subject Modal -->
<div id="deleteSubjectModal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="fixed inset-0 bg-black opacity-50"></div>
        <div class="bg-white rounded-lg shadow-xl w-full max-w-md z-10">
            <div class="flex justify-between items-center p-5 border-b">
                <h3 class="text-lg font-semibold">Delete Subject</h3>
                <button class="text-gray-400 hover:text-gray-500" data-modal-close>
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form method="POST" action="">
                <input type="hidden" name="subject_id" id="delete_subject_id">
                <div class="p-5">
                    <p class="text-gray-700">Are you sure you want to delete this subject? This action cannot be undone.</p>
                </div>
                <div class="p-5 border-t flex justify-end space-x-3">
                    <button type="button" class="btn btn-secondary" data-modal-close>Cancel</button>
                    <button type="submit" name="delete_subject" class="btn btn-danger">Delete</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('curriculumModal');
    const addNewBtn = document.getElementById('addNewBtn');
    const closeModalBtns = document.querySelectorAll('.closeModal');
    const searchInput = document.getElementById('searchInput');
    const classFilter = document.getElementById('classFilter');
    const curriculumForm = document.getElementById('curriculumForm');

    // Show modal
    addNewBtn.addEventListener('click', () => {
        modal.classList.remove('hidden');
        curriculumForm.reset();
        document.getElementById('curriculum_id').value = '';
    });

    // Hide modal
    closeModalBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            modal.classList.add('hidden');
        });
    });

    // Close modal when clicking outside
    modal.addEventListener('click', (e) => {
        if (e.target === modal) {
            modal.classList.add('hidden');
        }
    });

    // Form submission
    curriculumForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = new FormData(curriculumForm);
        
        try {
            const response = await fetch('curriculum_actions.php', {
                method: 'POST',
                body: formData
            });
            
            const result = await response.json();
            
            if (result.success) {
                modal.classList.add('hidden');
                location.reload();
            } else {
                alert(result.message || 'Error saving curriculum');
            }
        } catch (error) {
            console.error('Error:', error);
            alert('An error occurred while saving');
        }
    });

    // Search functionality
    searchInput.addEventListener('input', filterTable);
    classFilter.addEventListener('change', filterTable);

    function filterTable() {
        const searchTerm = searchInput.value.toLowerCase();
        const selectedClass = classFilter.value;
        const rows = document.querySelectorAll('#curriculumTableBody tr');

        rows.forEach(row => {
            const subject = row.cells[0].textContent.toLowerCase();
            const className = row.cells[1].textContent.toLowerCase();
            const prerequisites = row.cells[2].textContent.toLowerCase();
            
            const matchesSearch = subject.includes(searchTerm) || 
                                className.includes(searchTerm) || 
                                prerequisites.includes(searchTerm);
            
            const matchesClass = !selectedClass || row.cells[1].textContent === classFilter.options[classFilter.selectedIndex].text;

            row.style.display = matchesSearch && matchesClass ? '' : 'none';
        });
    }

    // Modal functionality
    const modalTriggers = document.querySelectorAll('[data-modal-target]');
    const modalCloseButtons = document.querySelectorAll('[data-modal-close]');
    
    modalTriggers.forEach(trigger => {
        trigger.addEventListener('click', function() {
            const modalId = this.getAttribute('data-modal-target');
            const modal = document.getElementById(modalId);
            
            if (modal) {
                modal.classList.remove('hidden');
                
                // If this is an edit or delete button, set the subject ID
                const subjectId = this.getAttribute('data-subject-id');
                if (subjectId) {
                    if (modalId === 'editSubjectModal') {
                        document.getElementById('edit_subject_id').value = subjectId;
                        // In a real app, you would fetch the subject data and populate the form
                        // For this example, we'll just set some dummy data
                        const subject = <?php echo json_encode($subjects); ?>.find(s => s.id == subjectId);
                        if (subject) {
                            document.getElementById('edit_subject_name').value = subject.name;
                            document.getElementById('edit_subject_code').value = subject.code;
                            document.getElementById('edit_description').value = subject.description;
                            // Set selected classes (this is simplified)
                            const classSelect = document.getElementById('edit_classes');
                            for (let i = 0; i < classSelect.options.length; i++) {
                                classSelect.options[i].selected = subject.classes.includes(classSelect.options[i].value);
                            }
                        }
                    } else if (modalId === 'deleteSubjectModal') {
                        document.getElementById('delete_subject_id').value = subjectId;
                    } else if (modalId === 'uploadSyllabusModal') {
                        document.getElementById('syllabus_subject_id').value = subjectId;
                    }
                }
            }
        });
    });
    
    modalCloseButtons.forEach(button => {
        button.addEventListener('click', function() {
            const modal = this.closest('[id^="modal"]') || this.closest('.fixed');
            if (modal) {
                modal.classList.add('hidden');
            }
        });
    });
    
    // Close modal when clicking outside
    document.addEventListener('click', function(event) {
        const modals = document.querySelectorAll('.fixed.inset-0:not(.hidden)');
        modals.forEach(modal => {
            if (event.target === modal) {
                modal.classList.add('hidden');
            }
        });
    });
    
    // Filter functionality
    const filterClass = document.getElementById('filter-class');
    const filterSubject = document.getElementById('filter-subject');
    const searchInput = document.getElementById('search');
    
    function applyFilters() {
        const classFilter = filterClass.value.toLowerCase();
        const subjectFilter = filterSubject.value.toLowerCase();
        const searchFilter = searchInput.value.toLowerCase();
        
        const rows = document.querySelectorAll('tbody tr');
        rows.forEach(row => {
            const subjectName = row.querySelector('td:nth-child(2)').textContent.toLowerCase();
            const classes = row.querySelector('td:nth-child(3)').textContent.toLowerCase();
            const description = row.querySelector('td:nth-child(4)').textContent.toLowerCase();
            
            const matchesClass = classFilter === '' || classes.includes(classFilter);
            const matchesSubject = subjectFilter === '' || subjectName.includes(subjectFilter);
            const matchesSearch = searchFilter === '' || 
                                  subjectName.includes(searchFilter) || 
                                  description.includes(searchFilter);
            
            row.style.display = matchesClass && matchesSubject && matchesSearch ? '' : 'none';
        });
    }
    
    filterClass.addEventListener('change', applyFilters);
    filterSubject.addEventListener('change', applyFilters);
    searchInput.addEventListener('input', applyFilters);
});

// Export functionality
document.getElementById('exportBtn').addEventListener('click', function() {
    const table = document.querySelector('table');
    const rows = Array.from(table.querySelectorAll('tr:not([style*="display: none"])'));
    
    let csvContent = "data:text/csv;charset=utf-8,";
    
    // Add headers
    const headers = Array.from(rows[0].querySelectorAll('th'));
    csvContent += headers.map(header => header.textContent).join(',') + '\n';
    
    // Add visible rows
    rows.slice(1).forEach(row => {
        const cells = Array.from(row.querySelectorAll('td'));
        csvContent += cells.map(cell => `"${cell.textContent}"`).join(',') + '\n';
    });
    
    const encodedUri = encodeURI(csvContent);
    const link = document.createElement('a');
    link.setAttribute('href', encodedUri);
    link.setAttribute('download', 'curriculum_data.csv');
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
});
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?> 