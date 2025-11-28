<?php
require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../includes/header.php';

// Set page title
$pageTitle = "Timetable Management";

// Check user permission
if (!hasPermission('view_timetable')) {
    setFlashMessage('You do not have permission to access this page.', 'danger');
    header('Location: index.php?page=dashboard');
    exit;
}

// Get classes (in a real app, this would be fetched from the database)
$classes = [
    ['id' => 1, 'name' => 'Grade 10', 'section' => 'A'],
    ['id' => 2, 'name' => 'Grade 10', 'section' => 'B'],
    ['id' => 3, 'name' => 'Grade 11', 'section' => 'A'],
    ['id' => 4, 'name' => 'Grade 11', 'section' => 'B'],
    ['id' => 5, 'name' => 'Grade 12', 'section' => 'A']
];

// Get subjects (in a real app, this would be fetched from the database)
$subjects = [
    ['id' => 1, 'name' => 'Mathematics', 'code' => 'MATH101'],
    ['id' => 2, 'name' => 'Physics', 'code' => 'PHYS101'],
    ['id' => 3, 'name' => 'Chemistry', 'code' => 'CHEM101'],
    ['id' => 4, 'name' => 'Biology', 'code' => 'BIO101'],
    ['id' => 5, 'name' => 'English', 'code' => 'ENG101']
];

// Get teachers (in a real app, this would be fetched from the database)
$teachers = [
    ['id' => 1, 'name' => 'John Smith'],
    ['id' => 2, 'name' => 'Sarah Johnson'],
    ['id' => 3, 'name' => 'Michael Brown'],
    ['id' => 4, 'name' => 'Emily Davis'],
    ['id' => 5, 'name' => 'Robert Wilson']
];

// Get selected class
$selectedClassId = isset($_GET['class_id']) ? intval($_GET['class_id']) : 1;

// Find the selected class
$selectedClass = null;
foreach ($classes as $class) {
    if ($class['id'] === $selectedClassId) {
        $selectedClass = $class;
        break;
    }
}

// Days of the week
$days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

// Time slots
$timeSlots = [
    ['id' => 1, 'start' => '08:00', 'end' => '08:45'],
    ['id' => 2, 'start' => '08:50', 'end' => '09:35'],
    ['id' => 3, 'start' => '09:40', 'end' => '10:25'],
    ['id' => 4, 'start' => '10:40', 'end' => '11:25'],
    ['id' => 5, 'start' => '11:30', 'end' => '12:15'],
    ['id' => 6, 'start' => '12:20', 'end' => '13:05'],
    ['id' => 7, 'start' => '13:45', 'end' => '14:30'],
    ['id' => 8, 'start' => '14:35', 'end' => '15:20']
];

// Sample timetable data (in a real app, this would be fetched from the database)
$timetable = [
    'Monday' => [
        1 => ['subject_id' => 1, 'teacher_id' => 1],
        2 => ['subject_id' => 2, 'teacher_id' => 3],
        3 => ['subject_id' => 3, 'teacher_id' => 4],
        4 => ['subject_id' => 5, 'teacher_id' => 2],
        5 => ['subject_id' => 4, 'teacher_id' => 5],
        6 => null,
        7 => ['subject_id' => 1, 'teacher_id' => 1],
        8 => ['subject_id' => 3, 'teacher_id' => 4]
    ],
    'Tuesday' => [
        1 => ['subject_id' => 5, 'teacher_id' => 2],
        2 => ['subject_id' => 1, 'teacher_id' => 1],
        3 => ['subject_id' => 2, 'teacher_id' => 3],
        4 => ['subject_id' => 4, 'teacher_id' => 5],
        5 => ['subject_id' => 3, 'teacher_id' => 4],
        6 => null,
        7 => ['subject_id' => 2, 'teacher_id' => 3],
        8 => ['subject_id' => 5, 'teacher_id' => 2]
    ],
    'Wednesday' => [
        1 => ['subject_id' => 3, 'teacher_id' => 4],
        2 => ['subject_id' => 4, 'teacher_id' => 5],
        3 => ['subject_id' => 1, 'teacher_id' => 1],
        4 => ['subject_id' => 2, 'teacher_id' => 3],
        5 => ['subject_id' => 5, 'teacher_id' => 2],
        6 => null,
        7 => ['subject_id' => 4, 'teacher_id' => 5],
        8 => ['subject_id' => 1, 'teacher_id' => 1]
    ],
    'Thursday' => [
        1 => ['subject_id' => 2, 'teacher_id' => 3],
        2 => ['subject_id' => 5, 'teacher_id' => 2],
        3 => ['subject_id' => 4, 'teacher_id' => 5],
        4 => ['subject_id' => 1, 'teacher_id' => 1],
        5 => ['subject_id' => 3, 'teacher_id' => 4],
        6 => null,
        7 => ['subject_id' => 5, 'teacher_id' => 2],
        8 => ['subject_id' => 2, 'teacher_id' => 3]
    ],
    'Friday' => [
        1 => ['subject_id' => 4, 'teacher_id' => 5],
        2 => ['subject_id' => 3, 'teacher_id' => 4],
        3 => ['subject_id' => 5, 'teacher_id' => 2],
        4 => ['subject_id' => 2, 'teacher_id' => 3],
        5 => ['subject_id' => 1, 'teacher_id' => 1],
        6 => null,
        7 => ['subject_id' => 3, 'teacher_id' => 4],
        8 => ['subject_id' => 4, 'teacher_id' => 5]
    ],
    'Saturday' => [
        1 => ['subject_id' => 1, 'teacher_id' => 1],
        2 => ['subject_id' => 5, 'teacher_id' => 2],
        3 => ['subject_id' => 3, 'teacher_id' => 4],
        4 => null,
        5 => null,
        6 => null,
        7 => null,
        8 => null
    ]
];

// Helper function to get subject name by ID
function getSubjectName($subjectId, $subjects) {
    foreach ($subjects as $subject) {
        if ($subject['id'] === $subjectId) {
            return $subject['name'];
        }
    }
    return 'Unknown Subject';
}

// Helper function to get teacher name by ID
function getTeacherName($teacherId, $teachers) {
    foreach ($teachers as $teacher) {
        if ($teacher['id'] === $teacherId) {
            return $teacher['name'];
        }
    }
    return 'Unknown Teacher';
}

// Handle form submission (in a real app, this would save to the database)
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['save_timetable'])) {
        // Process save timetable form
        $message = 'Timetable saved successfully!';
    } elseif (isset($_POST['publish_timetable'])) {
        // Process publish timetable
        $message = 'Timetable published successfully!';
    }
}
?>

<div class="container mx-auto py-6 px-4">
    <!-- Page header -->
    <div class="flex flex-col md:flex-row items-start md:items-center justify-between mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Timetable Management</h1>
            <p class="text-gray-600 mt-1">Create and manage class schedules</p>
        </div>
        <div class="mt-4 md:mt-0 flex gap-3">
            <button id="printBtn" class="btn btn-outline-primary">
                <i class="fas fa-print mr-2"></i> Print
            </button>
            <button id="exportBtn" class="btn btn-outline-success">
                <i class="fas fa-file-export mr-2"></i> Export
            </button>
        </div>
    </div>

    <?php if ($message): ?>
    <div class="alert alert-success mb-6">
        <?php echo $message; ?>
    </div>
    <?php endif; ?>

    <!-- Class selection and filters -->
    <div class="card mb-6">
        <div class="card-body">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label for="class-select" class="form-label">Select Class</label>
                    <select id="class-select" class="form-control" onchange="window.location.href='?page=academic/timetable&class_id=' + this.value">
                        <?php foreach ($classes as $class): ?>
                        <option value="<?php echo $class['id']; ?>" <?php echo $selectedClassId === $class['id'] ? 'selected' : ''; ?>>
                            <?php echo $class['name'] . ' ' . $class['section']; ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label for="academic-year" class="form-label">Academic Year</label>
                    <select id="academic-year" class="form-control">
                        <option value="2023-2024" selected>2023-2024</option>
                        <option value="2022-2023">2022-2023</option>
                    </select>
                </div>
                <div>
                    <label for="term" class="form-label">Term</label>
                    <select id="term" class="form-control">
                        <option value="1" selected>Term 1</option>
                        <option value="2">Term 2</option>
                        <option value="3">Term 3</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- Timetable tabs -->
    <div class="mb-6">
        <ul class="flex flex-wrap text-sm font-medium text-center border-b border-gray-200">
            <li class="mr-2">
                <a href="#" class="inline-block p-4 text-blue-600 bg-gray-100 rounded-t-lg active">Weekly View</a>
            </li>
            <li class="mr-2">
                <a href="#" class="inline-block p-4 rounded-t-lg hover:text-gray-600 hover:bg-gray-50">Daily View</a>
            </li>
            <li class="mr-2">
                <a href="#" class="inline-block p-4 rounded-t-lg hover:text-gray-600 hover:bg-gray-50">Teacher Schedule</a>
            </li>
        </ul>
    </div>

    <!-- Timetable -->
    <div class="card mb-6">
        <div class="card-header flex justify-between items-center">
            <h2 class="card-title">
                <i class="fas fa-calendar-alt text-indigo-500 mr-2"></i>
                Class Timetable: <?php echo $selectedClass ? $selectedClass['name'] . ' ' . $selectedClass['section'] : 'No class selected'; ?>
            </h2>
            <div class="flex gap-2">
                <button class="btn btn-sm btn-primary" id="editTimetableBtn">
                    <i class="fas fa-edit mr-1"></i> Edit
                </button>
                <button class="btn btn-sm btn-success" id="publishTimetableBtn">
                    <i class="fas fa-check-circle mr-1"></i> Publish
                </button>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="overflow-x-auto">
                <table class="table table-bordered w-full">
                    <thead>
                        <tr class="bg-gray-50">
                            <th class="px-4 py-3 text-center">Time</th>
                            <?php foreach ($days as $day): ?>
                            <th class="px-4 py-3 text-center"><?php echo $day; ?></th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($timeSlots as $slot): ?>
                        <tr>
                            <td class="px-4 py-3 text-center font-medium">
                                <?php echo $slot['start'] . ' - ' . $slot['end']; ?>
                            </td>
                            <?php foreach ($days as $day): ?>
                                <?php 
                                $period = isset($timetable[$day][$slot['id']]) ? $timetable[$day][$slot['id']] : null;
                                $subjectId = $period ? $period['subject_id'] : null;
                                $teacherId = $period ? $period['teacher_id'] : null;
                                $subjectName = $subjectId ? getSubjectName($subjectId, $subjects) : '';
                                $teacherName = $teacherId ? getTeacherName($teacherId, $teachers) : '';
                                
                                if ($period === null) {
                                    $bgColor = 'bg-gray-50';
                                    $textColor = 'text-gray-400';
                                } else {
                                    // Assign different colors based on subject
                                    $colorClasses = [
                                        1 => 'bg-blue-50 text-blue-800',
                                        2 => 'bg-green-50 text-green-800',
                                        3 => 'bg-purple-50 text-purple-800',
                                        4 => 'bg-orange-50 text-orange-800',
                                        5 => 'bg-red-50 text-red-800'
                                    ];
                                    $bgColor = isset($colorClasses[$subjectId]) ? $colorClasses[$subjectId] : 'bg-gray-50';
                                    $textColor = 'text-gray-800';
                                }
                                ?>
                                <td class="px-4 py-3 text-center <?php echo $bgColor; ?> <?php echo $textColor; ?>">
                                    <?php if ($period): ?>
                                    <div class="font-medium"><?php echo $subjectName; ?></div>
                                    <div class="text-xs"><?php echo $teacherName; ?></div>
                                    <?php else: ?>
                                    <span>-</span>
                                    <?php endif; ?>
                                </td>
                            <?php endforeach; ?>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Subject color legend -->
    <div class="card mb-6">
        <div class="card-header">
            <h2 class="card-title">
                <i class="fas fa-palette text-indigo-500 mr-2"></i>
                Subject Legend
            </h2>
        </div>
        <div class="card-body">
            <div class="flex flex-wrap gap-4">
                <?php foreach ($subjects as $subject): ?>
                <?php 
                $colorClasses = [
                    1 => 'bg-blue-50 text-blue-800 border-blue-300',
                    2 => 'bg-green-50 text-green-800 border-green-300',
                    3 => 'bg-purple-50 text-purple-800 border-purple-300',
                    4 => 'bg-orange-50 text-orange-800 border-orange-300',
                    5 => 'bg-red-50 text-red-800 border-red-300'
                ];
                $colorClass = isset($colorClasses[$subject['id']]) ? $colorClasses[$subject['id']] : 'bg-gray-50 text-gray-800 border-gray-300';
                ?>
                <div class="px-3 py-2 rounded-lg border <?php echo $colorClass; ?>">
                    <?php echo $subject['name']; ?> (<?php echo $subject['code']; ?>)
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Teacher availability -->
    <div class="card mb-6">
        <div class="card-header">
            <h2 class="card-title">
                <i class="fas fa-user-clock text-indigo-500 mr-2"></i>
                Teacher Availability
            </h2>
        </div>
        <div class="card-body p-0">
            <div class="overflow-x-auto">
                <table class="table table-hover w-full">
                    <thead>
                        <tr>
                            <th class="px-4 py-3">Teacher</th>
                            <th class="px-4 py-3">Subject</th>
                            <th class="px-4 py-3">Total Hours</th>
                            <th class="px-4 py-3">Available Slots</th>
                            <th class="px-4 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($teachers as $teacher): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 font-medium"><?php echo $teacher['name']; ?></td>
                            <td class="px-4 py-3">
                                <?php 
                                // In a real app, this would show the subjects taught by this teacher
                                echo $teacher['id'] === 1 ? 'Mathematics' : 
                                     ($teacher['id'] === 2 ? 'English' : 
                                     ($teacher['id'] === 3 ? 'Physics' : 
                                     ($teacher['id'] === 4 ? 'Chemistry' : 'Biology')));
                                ?>
                            </td>
                            <td class="px-4 py-3"><?php echo rand(15, 25); ?> hours</td>
                            <td class="px-4 py-3"><?php echo rand(5, 15); ?> slots</td>
                            <td class="px-4 py-3">
                                <?php if ($teacher['id'] % 3 === 0): ?>
                                <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">Near Capacity</span>
                                <?php elseif ($teacher['id'] % 4 === 0): ?>
                                <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Full</span>
                                <?php else: ?>
                                <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Available</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Edit Timetable Modal -->
<div id="editTimetableModal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="fixed inset-0 bg-black opacity-50"></div>
        <div class="bg-white rounded-lg shadow-xl w-full max-w-4xl z-10">
            <div class="flex justify-between items-center p-5 border-b">
                <h3 class="text-lg font-semibold">Edit Timetable</h3>
                <button class="text-gray-400 hover:text-gray-500" onclick="closeModal('editTimetableModal')">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="p-5">
                <form action="" method="POST">
                    <div class="mb-4">
                        <label class="form-label">Select Day & Period to Edit</label>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <select class="form-control" id="edit-day">
                                <?php foreach ($days as $day): ?>
                                <option value="<?php echo $day; ?>"><?php echo $day; ?></option>
                                <?php endforeach; ?>
                            </select>
                            <select class="form-control" id="edit-period">
                                <?php foreach ($timeSlots as $slot): ?>
                                <option value="<?php echo $slot['id']; ?>"><?php echo $slot['start'] . ' - ' . $slot['end']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label">Assign Subject & Teacher</label>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <select class="form-control" id="edit-subject">
                                <option value="">-- No Subject (Free Period) --</option>
                                <?php foreach ($subjects as $subject): ?>
                                <option value="<?php echo $subject['id']; ?>"><?php echo $subject['name'] . ' (' . $subject['code'] . ')'; ?></option>
                                <?php endforeach; ?>
                            </select>
                            <select class="form-control" id="edit-teacher">
                                <option value="">-- Select Teacher --</option>
                                <?php foreach ($teachers as $teacher): ?>
                                <option value="<?php echo $teacher['id']; ?>"><?php echo $teacher['name']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label">Notes (Optional)</label>
                        <textarea class="form-control" rows="2" placeholder="Any special instructions or notes"></textarea>
                    </div>
                    
                    <div class="flex justify-between mt-6">
                        <div>
                            <button type="button" class="btn btn-danger" id="clearPeriodBtn">
                                <i class="fas fa-trash-alt mr-2"></i> Clear Period
                            </button>
                        </div>
                        <div class="flex gap-2">
                            <button type="button" class="btn btn-secondary" onclick="closeModal('editTimetableModal')">Cancel</button>
                            <button type="submit" name="save_timetable" class="btn btn-primary">Save Changes</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Publish Timetable Modal -->
<div id="publishTimetableModal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="fixed inset-0 bg-black opacity-50"></div>
        <div class="bg-white rounded-lg shadow-xl w-full max-w-md z-10">
            <div class="flex justify-between items-center p-5 border-b">
                <h3 class="text-lg font-semibold">Publish Timetable</h3>
                <button class="text-gray-400 hover:text-gray-500" onclick="closeModal('publishTimetableModal')">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="p-5">
                <form action="" method="POST">
                    <p class="mb-4">Are you sure you want to publish this timetable? Once published, it will be visible to all teachers and students.</p>
                    
                    <div class="mb-4">
                        <label class="form-label">Effective From</label>
                        <input type="date" class="form-control" value="<?php echo date('Y-m-d'); ?>">
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label">Notification</label>
                        <div class="flex items-center space-x-2">
                            <input type="checkbox" id="notify-teachers" class="form-checkbox" checked>
                            <label for="notify-teachers">Notify Teachers</label>
                        </div>
                        <div class="flex items-center space-x-2 mt-2">
                            <input type="checkbox" id="notify-students" class="form-checkbox" checked>
                            <label for="notify-students">Notify Students</label>
                        </div>
                    </div>
                    
                    <div class="flex justify-end mt-6">
                        <button type="button" class="btn btn-secondary mr-2" onclick="closeModal('publishTimetableModal')">Cancel</button>
                        <button type="submit" name="publish_timetable" class="btn btn-success">Publish Timetable</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Edit Timetable Button
    document.getElementById('editTimetableBtn').addEventListener('click', function() {
        document.getElementById('editTimetableModal').classList.remove('hidden');
    });
    
    // Publish Timetable Button
    document.getElementById('publishTimetableBtn').addEventListener('click', function() {
        document.getElementById('publishTimetableModal').classList.remove('hidden');
    });
    
    // Print Button
    document.getElementById('printBtn').addEventListener('click', function() {
        window.print();
    });
    
    // Export Button
    document.getElementById('exportBtn').addEventListener('click', function() {
        alert('In a real application, this would export the timetable as Excel/PDF');
    });
    
    // Clear Period Button
    document.getElementById('clearPeriodBtn').addEventListener('click', function() {
        document.getElementById('edit-subject').value = '';
        document.getElementById('edit-teacher').value = '';
    });
});

// Close modal function
function closeModal(modalId) {
    document.getElementById(modalId).classList.add('hidden');
}
</script> 