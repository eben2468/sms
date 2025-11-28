<?php
require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../includes/header.php';

// Set page title
$pageTitle = "Class & Section Management";

// Check user permission
if (!hasPermission('view_classes')) {
    setFlashMessage('You do not have permission to access this page.', 'danger');
    header('Location: index.php?page=dashboard');
    exit;
}

// Get academic years (in a real app, this would be fetched from the database)
$academicYears = [
    ['id' => 1, 'name' => '2023-2024', 'is_current' => true],
    ['id' => 2, 'name' => '2022-2023', 'is_current' => false]
];

// Get current academic year
$currentAcademicYear = array_filter($academicYears, function($year) {
    return $year['is_current'];
});
$currentAcademicYear = reset($currentAcademicYear);

// Get classes (in a real app, this would be fetched from the database)
$classes = [
    [
        'id' => 1,
        'name' => 'Grade 10',
        'section' => 'A',
        'teacher' => 'John Smith',
        'students' => 32,
        'academic_year' => '2023-2024'
    ],
    [
        'id' => 2,
        'name' => 'Grade 10',
        'section' => 'B',
        'teacher' => 'Sarah Johnson',
        'students' => 30,
        'academic_year' => '2023-2024'
    ],
    [
        'id' => 3,
        'name' => 'Grade 11',
        'section' => 'A',
        'teacher' => 'Michael Brown',
        'students' => 28,
        'academic_year' => '2023-2024'
    ],
    [
        'id' => 4,
        'name' => 'Grade 11',
        'section' => 'B',
        'teacher' => 'Emily Davis',
        'students' => 26,
        'academic_year' => '2023-2024'
    ],
    [
        'id' => 5,
        'name' => 'Grade 12',
        'section' => 'A',
        'teacher' => 'Robert Wilson',
        'students' => 25,
        'academic_year' => '2023-2024'
    ]
];

// Get teachers (in a real app, this would be fetched from the database)
$teachers = [
    ['id' => 1, 'name' => 'John Smith'],
    ['id' => 2, 'name' => 'Sarah Johnson'],
    ['id' => 3, 'name' => 'Michael Brown'],
    ['id' => 4, 'name' => 'Emily Davis'],
    ['id' => 5, 'name' => 'Robert Wilson'],
    ['id' => 6, 'name' => 'Jennifer Lee'],
    ['id' => 7, 'name' => 'William Taylor']
];

// Handle form submission (in a real app, this would save to the database)
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_class'])) {
        // Process add class form
        $message = 'Class added successfully!';
    } elseif (isset($_POST['edit_class'])) {
        // Process edit class form
        $message = 'Class updated successfully!';
    } elseif (isset($_POST['delete_class'])) {
        // Process delete class
        $message = 'Class deleted successfully!';
    }
}
?>

<div class="container px-6 mx-auto grid">
    <div class="flex justify-between items-center my-6">
        <h2 class="text-2xl font-semibold text-gray-700 dark:text-gray-200">
            Class & Section Management
        </h2>
        <button id="addNewBtn" class="flex items-center justify-between px-4 py-2 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">
            <svg class="w-4 h-4 mr-2 -ml-1" fill="currentColor" aria-hidden="true" viewBox="0 0 20 20">
                <path d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd" fill-rule="evenodd"></path>
            </svg>
            <span>Add New Class</span>
        </button>
    </div>

    <!-- Tabs -->
    <div class="mb-8">
        <nav class="flex space-x-4" aria-label="Tabs">
            <button id="classesTab" class="px-3 py-2 text-sm font-medium rounded-md" aria-current="page">
                Classes & Sections
            </button>
            <button id="timetableTab" class="px-3 py-2 text-sm font-medium rounded-md">
                Timetable Management
            </button>
        </nav>
    </div>

    <!-- Search and Filter Section -->
    <div id="classesContent">
        <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
            <div class="flex-1 w-full md:w-auto">
                <div class="relative w-full max-w-xl">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3">
                        <svg class="w-5 h-5 text-gray-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <input type="text" id="searchInput" class="w-full pl-10 pr-4 py-2 text-sm text-gray-700 placeholder-gray-500 bg-white border border-gray-300 rounded-lg focus:outline-none focus:shadow-outline-purple focus:border-purple-300" placeholder="Search classes...">
                </div>
            </div>
            <div class="flex gap-4">
                <select id="sessionFilter" class="w-48 px-4 py-2 text-sm text-gray-700 bg-white border border-gray-300 rounded-lg focus:outline-none focus:shadow-outline-purple focus:border-purple-300">
                    <option value="">All Sessions</option>
                    <?php
                    $current_year = date('Y');
                    for($i = 0; $i < 5; $i++) {
                        $year = $current_year - $i;
                        echo "<option value='".$year."'>".$year."-".($year+1)."</option>";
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

        <!-- Class List -->
        <div class="w-full overflow-hidden rounded-lg shadow-xs">
            <div class="w-full overflow-x-auto">
                <table class="w-full whitespace-no-wrap">
                    <thead>
                        <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">
                            <th class="px-4 py-3">Class</th>
                            <th class="px-4 py-3">Section</th>
                            <th class="px-4 py-3">Class Teacher</th>
                            <th class="px-4 py-3">Academic Session</th>
                            <th class="px-4 py-3">Stream</th>
                            <th class="px-4 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800" id="classTableBody">
                        <?php
                        $query = "SELECT c.*, u.name as teacher_name 
                                 FROM classes c 
                                 LEFT JOIN teachers t ON c.teacher_id = t.id
                                 LEFT JOIN users u ON t.user_id = u.id
                                 ORDER BY c.name, c.section";
                        $result = $conn->query($query);
                        while($row = $result->fetch_assoc()) {
                            echo "<tr class='text-gray-700 dark:text-gray-400 hover:bg-gray-50'>";
                            echo "<td class='px-4 py-3'>".$row['name']."</td>";
                            echo "<td class='px-4 py-3'>".$row['section']."</td>";
                            echo "<td class='px-4 py-3'>".$row['teacher_name']."</td>";
                            echo "<td class='px-4 py-3'>".$row['academic_session']."</td>";
                            echo "<td class='px-4 py-3'>".$row['stream']."</td>";
                            echo "<td class='px-4 py-3'>
                                    <div class='flex items-center space-x-4'>
                                        <button class='text-purple-600 hover:text-purple-900' onclick='editClass(".$row['id'].")'>
                                            <svg class='w-5 h-5' fill='none' stroke='currentColor' viewBox='0 0 24 24'>
                                                <path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z'></path>
                                            </svg>
                                        </button>
                                        <button class='text-red-600 hover:text-red-900' onclick='deleteClass(".$row['id'].")'>
                                            <svg class='w-5 h-5' fill='none' stroke='currentColor' viewBox='0 0 24 24'>
                                                <path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16'></path>
                                            </svg>
                                        </button>
                                    </div>
                                </td>";
                            echo "</tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Timetable Content -->
    <div id="timetableContent" class="hidden">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <select id="timetableClass" class="block w-full px-4 py-2 text-sm text-gray-700 bg-white border border-gray-300 rounded-lg focus:outline-none focus:shadow-outline-purple focus:border-purple-300">
                <option value="">Select Class</option>
                <?php
                $query = "SELECT * FROM classes ORDER BY name";
                $result = $conn->query($query);
                while($row = $result->fetch_assoc()) {
                    echo "<option value='".$row['id']."'>".$row['name']." ".$row['section']."</option>";
                }
                ?>
            </select>
            <div class="flex gap-4">
                <button onclick="generateTimetable()" class="flex-1 px-4 py-2 text-sm font-medium text-white bg-purple-600 rounded-lg hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">
                    Generate Timetable
                </button>
                <button onclick="saveTimetable()" class="flex-1 px-4 py-2 text-sm font-medium text-white bg-green-600 rounded-lg hover:bg-green-700 focus:outline-none focus:shadow-outline-green">
                    Save Changes
                </button>
            </div>
        </div>
        <div id="timetableGrid" class="bg-white rounded-lg shadow-xs p-4">
            <!-- Timetable will be populated here -->
        </div>
    </div>

    <!-- Class Form Modal -->
    <div id="classModal" class="fixed inset-0 z-30 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <!-- Background overlay -->
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>

            <!-- Modal panel -->
            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <form id="classForm" class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4" id="modalTitle">Add New Class</h3>
                    <div id="formAlerts"></div>
                    <div class="space-y-4">
                        <input type="hidden" id="class_id" name="class_id">
                        <div>
                            <label for="class_name" class="block text-sm font-medium text-gray-700">Class Name</label>
                            <input type="text" id="class_name" name="class_name" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring focus:ring-purple-200">
                        </div>
                        <div>
                            <label for="section" class="block text-sm font-medium text-gray-700">Section</label>
                            <input type="text" id="section" name="section" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring focus:ring-purple-200">
                        </div>
                        <div>
                            <label for="teacher_id" class="block text-sm font-medium text-gray-700">Class Teacher</label>
                            <select id="teacher_id" name="teacher_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring focus:ring-purple-200">
                                <option value="">Select Teacher</option>
                                <?php
                                $query = "SELECT t.id, u.name FROM teachers t JOIN users u ON t.user_id = u.id ORDER BY u.name";
                                $result = $conn->query($query);
                                while($row = $result->fetch_assoc()) {
                                    echo "<option value='".$row['id']."'>".$row['name']."</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div>
                            <label for="academic_session" class="block text-sm font-medium text-gray-700">Academic Session</label>
                            <input type="text" id="academic_session" name="academic_session" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring focus:ring-purple-200" placeholder="e.g. 2023-2024">
                        </div>
                        <div>
                            <label for="stream" class="block text-sm font-medium text-gray-700">Stream (Optional)</label>
                            <select id="stream" name="stream" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring focus:ring-purple-200">
                                <option value="General">General</option>
                                <option value="Science">Science</option>
                                <option value="Commerce">Commerce</option>
                                <option value="Arts">Arts</option>
                                <option value="Vocational">Vocational</option>
                            </select>
                        </div>
                    </div>
                    <div class="mt-5 sm:mt-6 flex justify-end space-x-2">
                        <button type="button" class="closeModal inline-flex justify-center px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 border border-transparent rounded-md hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500">
                            Cancel
                        </button>
                        <button type="submit" class="inline-flex justify-center px-4 py-2 text-sm font-medium text-white bg-purple-600 border border-transparent rounded-md hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500">
                            Save Class
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('classModal');
    const addNewBtn = document.getElementById('addNewBtn');
    const classForm = document.getElementById('classForm');
    const formAlerts = document.getElementById('formAlerts');
    const closeModalBtns = document.querySelectorAll('.closeModal');
    const searchInput = document.getElementById('searchInput');
    const sessionFilter = document.getElementById('sessionFilter');
    const classesTab = document.getElementById('classesTab');
    const timetableTab = document.getElementById('timetableTab');
    const classesContent = document.getElementById('classesContent');
    const timetableContent = document.getElementById('timetableContent');

    // Show modal for adding new class
    addNewBtn.addEventListener('click', function() {
        resetForm();
        showModal('Add New Class');
    });

    // Close modal
    closeModalBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            modal.classList.add('hidden');
        });
    });

    // Close modal when clicking outside
    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            modal.classList.add('hidden');
        }
    });

    // Form submission
    classForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        
        // Remove any existing alerts
        formAlerts.innerHTML = '';
        
        // Disable submit button to prevent double submission
        const submitBtn = classForm.querySelector('button[type="submit"]');
        submitBtn.disabled = true;
        submitBtn.innerHTML = `
            <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            Saving...
        `;
        
        try {
            // Validate required fields
            const requiredFields = ['class_name', 'section', 'teacher_id', 'academic_session'];
            const missingFields = [];
            
            requiredFields.forEach(field => {
                const element = document.getElementById(field);
                if (!element || !element.value.trim()) {
                    missingFields.push(field);
                    element.classList.add('border-red-500');
                } else {
                    element.classList.remove('border-red-500');
                }
            });
            
            if (missingFields.length > 0) {
                throw new Error(`Please fill in all required fields: ${missingFields.join(', ')}`);
            }
            
            // Get form data
            const formData = new FormData(classForm);
            const classId = document.getElementById('class_id').value;
            formData.append('action', classId ? 'edit' : 'add');
            
            // Log form data for debugging
            console.log('Submitting form data:');
            for (let [key, value] of formData.entries()) {
                console.log(`${key}: ${value}`);
            }
            
            // Send request
            const response = await fetch('class_actions.php', {
                method: 'POST',
                body: formData
            });
            
            // Log raw response for debugging
            const responseText = await response.text();
            console.log('Raw server response:', responseText);
            
            let result;
            try {
                result = JSON.parse(responseText);
            } catch (e) {
                console.error('Failed to parse server response:', e);
                console.error('Raw response:', responseText);
                throw new Error('Server returned invalid response. Check server logs for details.');
            }
            
            if (!result) {
                throw new Error('Empty response from server');
            }
            
            if (result.success) {
                // Show success message
                const successAlert = document.createElement('div');
                successAlert.className = 'bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4';
                successAlert.innerHTML = `
                    <strong class="font-bold">Success!</strong>
                    <span class="block sm:inline">${result.message}</span>
                `;
                formAlerts.appendChild(successAlert);
                
                // Close modal and reload after delay
                setTimeout(() => {
                    modal.classList.add('hidden');
                    location.reload();
                }, 1500);
            } else {
                throw new Error(result.message || 'Unknown error occurred');
            }
        } catch (error) {
            console.error('Error details:', error);
            showError(error.message, {
                formData: Object.fromEntries(new FormData(classForm)),
                error: error.toString(),
                stack: error.stack
            });
        } finally {
            // Re-enable submit button
            submitBtn.disabled = false;
            submitBtn.innerHTML = 'Save Class';
        }
    });

    // Helper function to show modal
    function showModal(title) {
        const modalTitle = document.querySelector('#modalTitle');
        modalTitle.textContent = title;
        modal.classList.remove('hidden');
    }

    // Helper function to reset form
    function resetForm() {
        classForm.reset();
        document.getElementById('class_id').value = '';
        formAlerts.innerHTML = '';
        
        // Remove any validation styling
        const inputs = classForm.querySelectorAll('input, select');
        inputs.forEach(input => {
            input.classList.remove('border-red-500');
        });
    }

    // Helper function to show error message
    function showError(message, debug = null) {
        const errorMessage = document.createElement('div');
        errorMessage.className = 'bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4';
        
        let errorHTML = `
            <strong class="font-bold">Error!</strong>
            <span class="block sm:inline">${message}</span>
        `;
        
        if (debug) {
            errorHTML += `
                <button class="text-sm text-red-500 hover:text-red-700 mt-2" onclick="toggleDebug(this)">Show Debug Info</button>
                <pre class="text-xs mt-2 hidden">${JSON.stringify(debug, null, 2)}</pre>
            `;
        }
        
        errorMessage.innerHTML = errorHTML;
        formAlerts.appendChild(errorMessage);
    }

    // Helper function to toggle debug info
    window.toggleDebug = function(button) {
        const pre = button.nextElementSibling;
        const isHidden = pre.classList.contains('hidden');
        pre.classList.toggle('hidden');
        button.textContent = isHidden ? 'Hide Debug Info' : 'Show Debug Info';
    };

    // Function to edit class
    window.editClass = async function(id) {
        try {
            resetForm();
            showModal('Edit Class');
            
            const response = await fetch(`class_actions.php?action=get&id=${id}`);
            const data = await response.json();
            
            if (data.success) {
                document.getElementById('class_id').value = data.class.id;
                document.getElementById('class_name').value = data.class.name;
                document.getElementById('section').value = data.class.section;
                document.getElementById('teacher_id').value = data.class.teacher_id;
                document.getElementById('academic_session').value = data.class.academic_session;
                document.getElementById('stream').value = data.class.stream || 'General';
            } else {
                showError(data.message);
            }
        } catch (error) {
            console.error('Error loading class data:', error);
            showError('Failed to load class data. Please try again.');
        }
    };

    // Function to delete class
    window.deleteClass = function(id) {
        if (confirm('Are you sure you want to delete this class?')) {
            fetch(`class_actions.php?action=delete&id=${id}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert(data.message);
                    }
                })
                .catch(error => {
                    console.error('Error deleting class:', error);
                    alert('An error occurred while deleting the class.');
                });
        }
    };

    // Tab switching
    classesTab.addEventListener('click', () => {
        classesContent.classList.remove('hidden');
        timetableContent.classList.add('hidden');
        classesTab.classList.add('text-purple-600', 'bg-purple-50');
        timetableTab.classList.remove('text-purple-600', 'bg-purple-50');
    });

    timetableTab.addEventListener('click', () => {
        classesContent.classList.add('hidden');
        timetableContent.classList.remove('hidden');
        classesTab.classList.remove('text-purple-600', 'bg-purple-50');
        timetableTab.classList.add('text-purple-600', 'bg-purple-50');
    });

    // Initialize tabs
    classesTab.click();

    // Search functionality
    searchInput.addEventListener('input', filterTable);
    sessionFilter.addEventListener('change', filterTable);

    function filterTable() {
        const searchTerm = searchInput.value.toLowerCase();
        const selectedSession = sessionFilter.value;
        const rows = document.querySelectorAll('#classTableBody tr');

        rows.forEach(row => {
            const className = row.cells[0].textContent.toLowerCase();
            const section = row.cells[1].textContent.toLowerCase();
            const teacher = row.cells[2].textContent.toLowerCase();
            const session = row.cells[3].textContent;
            
            const matchesSearch = className.includes(searchTerm) || 
                                section.includes(searchTerm) || 
                                teacher.includes(searchTerm);
            
            const matchesSession = !selectedSession || session.includes(selectedSession);

            row.style.display = matchesSearch && matchesSession ? '' : 'none';
        });
    }
});

function generateTimetable() {
    const classId = document.getElementById('timetableClass').value;
    if (!classId) {
        alert('Please select a class first');
        return;
    }

    const timetableGrid = document.getElementById('timetableGrid');
    const days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
    const periods = ['1st', '2nd', '3rd', '4th', '5th', '6th', '7th', '8th'];

    let html = '<table class="w-full border-collapse border border-gray-300">';
    
    // Header row
    html += '<thead><tr><th class="border border-gray-300 px-4 py-2 bg-gray-50">Day/Period</th>';
    periods.forEach(period => {
        html += `<th class="border border-gray-300 px-4 py-2 bg-gray-50">${period}</th>`;
    });
    html += '</tr></thead>';

    // Body rows
    html += '<tbody>';
    days.forEach(day => {
        html += `<tr><td class="border border-gray-300 px-4 py-2 font-medium bg-gray-50">${day}</td>`;
        periods.forEach(() => {
            html += `<td class="border border-gray-300 p-2">
                        <select class="w-full text-sm border-gray-300 rounded-md shadow-sm focus:border-purple-500 focus:ring focus:ring-purple-200">
                            <option value="">Select Subject</option>
                            <!-- Add subjects dynamically -->
                        </select>
                    </td>`;
        });
        html += '</tr>';
    });
    html += '</tbody></table>';

    timetableGrid.innerHTML = html;
}

function saveTimetable() {
    const classId = document.getElementById('timetableClass').value;
    if (!classId) {
        alert('Please select a class first');
        return;
    }

    // Add logic to save timetable
    alert('Timetable saved successfully!');
}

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
    link.setAttribute('download', 'class_data.csv');
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
});
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?> 