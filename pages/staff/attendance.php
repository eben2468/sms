<?php
// Set page title
$pageTitle = "Staff Attendance";

// Check user permission
if (!hasPermission('manage_staff_attendance')) {
    setFlashMessage('You do not have permission to access this page.', 'danger');
    header('Location: index.php?page=dashboard');
    exit;
}

// Get current date
$currentDate = date('Y-m-d');

// Get selected date from query string or use current date
$selectedDate = isset($_GET['date']) ? $_GET['date'] : $currentDate;

// Validate date format
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $selectedDate)) {
    $selectedDate = $currentDate;
}

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['mark_attendance'])) {
    // In a real application, this would save to the database
    
    // Validate data
    if (isset($_POST['attendance']) && is_array($_POST['attendance'])) {
        // In a real application, save to database
        // foreach ($_POST['attendance'] as $staffId => $status) {
        //     $stmt = $conn->prepare("INSERT INTO staff_attendance (staff_id, date, status, remarks) 
        //                             VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE status = ?, remarks = ?");
        //     $remarks = isset($_POST['remarks'][$staffId]) ? $_POST['remarks'][$staffId] : '';
        //     $stmt->execute([$staffId, $_POST['date'], $status, $remarks, $status, $remarks]);
        // }
        
        setFlashMessage('Attendance marked successfully for ' . date('F d, Y', strtotime($_POST['date'])), 'success');
        header('Location: index.php?page=staff/attendance&date=' . $_POST['date']);
        exit;
    }
}

// In a real application, this would be fetched from the database
// For demo purposes, we're using a static array
$staffMembers = [
    [
        'id' => 1,
        'staff_id' => 'STAFF001',
        'name' => 'John Doe',
        'designation' => 'Principal',
        'department' => 'Administration',
        'attendance' => [
            $selectedDate => [
                'status' => 'present',
                'check_in' => '08:30:00',
                'check_out' => '16:45:00',
                'remarks' => ''
            ]
        ]
    ],
    [
        'id' => 2,
        'staff_id' => 'STAFF002',
        'name' => 'Jane Smith',
        'designation' => 'Vice Principal',
        'department' => 'Administration',
        'attendance' => [
            $selectedDate => [
                'status' => 'present',
                'check_in' => '08:15:00',
                'check_out' => '16:30:00',
                'remarks' => ''
            ]
        ]
    ],
    [
        'id' => 3,
        'staff_id' => 'STAFF003',
        'name' => 'Robert Johnson',
        'designation' => 'Senior Teacher',
        'department' => 'Science',
        'attendance' => [
            $selectedDate => [
                'status' => 'late',
                'check_in' => '09:45:00',
                'check_out' => '16:30:00',
                'remarks' => 'Traffic delay'
            ]
        ]
    ],
    [
        'id' => 4,
        'staff_id' => 'STAFF004',
        'name' => 'Emily Davis',
        'designation' => 'Teacher',
        'department' => 'Mathematics',
        'attendance' => [
            $selectedDate => [
                'status' => 'absent',
                'check_in' => null,
                'check_out' => null,
                'remarks' => 'Sick leave'
            ]
        ]
    ],
    [
        'id' => 5,
        'staff_id' => 'STAFF005',
        'name' => 'Michael Wilson',
        'designation' => 'Teacher',
        'department' => 'English',
        'attendance' => [
            $selectedDate => [
                'status' => 'half_day',
                'check_in' => '08:30:00',
                'check_out' => '12:15:00',
                'remarks' => 'Doctor appointment'
            ]
        ]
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

// Calculate attendance statistics
$statistics = [
    'total' => count($staffMembers),
    'present' => 0,
    'absent' => 0,
    'late' => 0,
    'half_day' => 0,
    'on_leave' => 0
];

foreach ($staffMembers as $staff) {
    if (isset($staff['attendance'][$selectedDate])) {
        $status = $staff['attendance'][$selectedDate]['status'];
        if (isset($statistics[$status])) {
            $statistics[$status]++;
        }
    } else {
        $statistics['absent']++;
    }
}
?>

<div class="container mx-auto py-6">
    <!-- Page header -->
    <div class="flex flex-col md:flex-row items-start md:items-center justify-between mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Staff Attendance</h1>
            <p class="text-gray-600 mt-1">Manage and track staff attendance records</p>
        </div>
        <div class="mt-4 md:mt-0">
            <a href="#" class="btn btn-outline-primary mr-2" id="printBtn">
                <i class="fas fa-print mr-2"></i> Print
            </a>
            <a href="#" class="btn btn-outline-success" id="exportBtn">
                <i class="fas fa-file-excel mr-2"></i> Export
            </a>
        </div>
    </div>
    
    <!-- Date selection and filters -->
    <div class="card mb-6">
        <div class="card-body">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label for="attendance-date" class="form-label">Select Date</label>
                    <div class="flex">
                        <input type="date" id="attendance-date" class="form-control rounded-r-none" value="<?php echo $selectedDate; ?>">
                        <button id="go-date" class="btn btn-primary rounded-l-none">Go</button>
                    </div>
                </div>
                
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
                    <label for="filter-status" class="form-label">Status</label>
                    <select id="filter-status" class="form-control">
                        <option value="">All Status</option>
                        <option value="present">Present</option>
                        <option value="absent">Absent</option>
                        <option value="late">Late</option>
                        <option value="half_day">Half Day</option>
                        <option value="on_leave">On Leave</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Attendance statistics -->
    <div class="grid grid-cols-2 md:grid-cols-6 gap-4 mb-6">
        <div class="card bg-gray-50">
            <div class="card-body p-4 text-center">
                <div class="text-3xl font-bold text-gray-800"><?php echo $statistics['total']; ?></div>
                <div class="text-sm text-gray-600 mt-1">Total Staff</div>
            </div>
        </div>
        
        <div class="card bg-green-50">
            <div class="card-body p-4 text-center">
                <div class="text-3xl font-bold text-green-600"><?php echo $statistics['present']; ?></div>
                <div class="text-sm text-gray-600 mt-1">Present</div>
            </div>
        </div>
        
        <div class="card bg-red-50">
            <div class="card-body p-4 text-center">
                <div class="text-3xl font-bold text-red-600"><?php echo $statistics['absent']; ?></div>
                <div class="text-sm text-gray-600 mt-1">Absent</div>
            </div>
        </div>
        
        <div class="card bg-yellow-50">
            <div class="card-body p-4 text-center">
                <div class="text-3xl font-bold text-yellow-600"><?php echo $statistics['late']; ?></div>
                <div class="text-sm text-gray-600 mt-1">Late</div>
            </div>
        </div>
        
        <div class="card bg-orange-50">
            <div class="card-body p-4 text-center">
                <div class="text-3xl font-bold text-orange-600"><?php echo $statistics['half_day']; ?></div>
                <div class="text-sm text-gray-600 mt-1">Half Day</div>
            </div>
        </div>
        
        <div class="card bg-blue-50">
            <div class="card-body p-4 text-center">
                <div class="text-3xl font-bold text-blue-600"><?php echo $statistics['on_leave']; ?></div>
                <div class="text-sm text-gray-600 mt-1">On Leave</div>
            </div>
        </div>
    </div>
    
    <!-- Attendance form -->
    <div class="card">
        <div class="card-header flex justify-between items-center">
            <h2 class="card-title">
                <i class="fas fa-clipboard-check text-indigo-500 mr-2"></i>
                Attendance for <?php echo date('F d, Y', strtotime($selectedDate)); ?>
            </h2>
            
            <?php if ($selectedDate === $currentDate): ?>
            <div class="text-sm">
                <span class="text-green-600 font-medium">
                    <i class="fas fa-clock mr-1"></i> 
                    Current Time: <span id="current-time"><?php echo date('h:i:s A'); ?></span>
                </span>
            </div>
            <?php endif; ?>
        </div>
        
        <div class="card-body p-0">
            <form action="" method="POST">
                <input type="hidden" name="date" value="<?php echo $selectedDate; ?>">
                
                <div class="overflow-x-auto">
                    <table class="table table-hover w-full">
                        <thead>
                            <tr>
                                <th class="px-4 py-3 w-12">#</th>
                                <th class="px-4 py-3">Staff ID</th>
                                <th class="px-4 py-3">Name</th>
                                <th class="px-4 py-3">Designation</th>
                                <th class="px-4 py-3">Department</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3">Check In</th>
                                <th class="px-4 py-3">Check Out</th>
                                <th class="px-4 py-3">Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($staffMembers as $index => $staff): ?>
                            <?php 
                                $attendanceData = isset($staff['attendance'][$selectedDate]) ? $staff['attendance'][$selectedDate] : null;
                                $status = $attendanceData ? $attendanceData['status'] : '';
                                $checkIn = $attendanceData && $attendanceData['check_in'] ? $attendanceData['check_in'] : '';
                                $checkOut = $attendanceData && $attendanceData['check_out'] ? $attendanceData['check_out'] : '';
                                $remarks = $attendanceData ? $attendanceData['remarks'] : '';
                            ?>
                            <tr class="staff-row" 
                                data-department="<?php echo strtolower($staff['department']); ?>"
                                data-status="<?php echo $status; ?>">
                                <td class="px-4 py-3"><?php echo $index + 1; ?></td>
                                <td class="px-4 py-3"><?php echo $staff['staff_id']; ?></td>
                                <td class="px-4 py-3">
                                    <a href="<?php echo SITE_URL; ?>/index.php?page=staff/profile&id=<?php echo $staff['id']; ?>" class="font-medium text-indigo-600 hover:text-indigo-800">
                                        <?php echo $staff['name']; ?>
                                    </a>
                                </td>
                                <td class="px-4 py-3"><?php echo $staff['designation']; ?></td>
                                <td class="px-4 py-3"><?php echo $staff['department']; ?></td>
                                <td class="px-4 py-3">
                                    <select name="attendance[<?php echo $staff['id']; ?>]" class="form-control form-control-sm status-select">
                                        <option value="present" <?php echo $status === 'present' ? 'selected' : ''; ?>>Present</option>
                                        <option value="absent" <?php echo $status === 'absent' ? 'selected' : ''; ?>>Absent</option>
                                        <option value="late" <?php echo $status === 'late' ? 'selected' : ''; ?>>Late</option>
                                        <option value="half_day" <?php echo $status === 'half_day' ? 'selected' : ''; ?>>Half Day</option>
                                        <option value="on_leave" <?php echo $status === 'on_leave' ? 'selected' : ''; ?>>On Leave</option>
                                    </select>
                                </td>
                                <td class="px-4 py-3">
                                    <input type="time" name="check_in[<?php echo $staff['id']; ?>]" class="form-control form-control-sm" value="<?php echo $checkIn ? date('H:i', strtotime($checkIn)) : ''; ?>">
                                </td>
                                <td class="px-4 py-3">
                                    <input type="time" name="check_out[<?php echo $staff['id']; ?>]" class="form-control form-control-sm" value="<?php echo $checkOut ? date('H:i', strtotime($checkOut)) : ''; ?>">
                                </td>
                                <td class="px-4 py-3">
                                    <input type="text" name="remarks[<?php echo $staff['id']; ?>]" class="form-control form-control-sm" value="<?php echo $remarks; ?>" placeholder="Add remarks">
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="p-4 border-t flex justify-end">
                    <button type="submit" name="mark_attendance" class="btn btn-primary">
                        <i class="fas fa-save mr-2"></i> Save Attendance
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Monthly attendance summary -->
    <div class="card mt-6">
        <div class="card-header">
            <h2 class="card-title">
                <i class="fas fa-calendar-alt text-indigo-500 mr-2"></i>
                Monthly Attendance Summary (<?php echo date('F Y', strtotime($selectedDate)); ?>)
            </h2>
        </div>
        <div class="card-body p-0">
            <div class="overflow-x-auto">
                <table class="table table-hover w-full">
                    <thead>
                        <tr>
                            <th class="px-4 py-3">Staff Name</th>
                            <th class="px-4 py-3">Working Days</th>
                            <th class="px-4 py-3">Present</th>
                            <th class="px-4 py-3">Absent</th>
                            <th class="px-4 py-3">Late</th>
                            <th class="px-4 py-3">Half Day</th>
                            <th class="px-4 py-3">On Leave</th>
                            <th class="px-4 py-3">Attendance %</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($staffMembers as $staff): ?>
                        <tr>
                            <td class="px-4 py-3 font-medium"><?php echo $staff['name']; ?></td>
                            <td class="px-4 py-3 text-center">22</td>
                            <td class="px-4 py-3 text-center">20</td>
                            <td class="px-4 py-3 text-center">0</td>
                            <td class="px-4 py-3 text-center">1</td>
                            <td class="px-4 py-3 text-center">1</td>
                            <td class="px-4 py-3 text-center">0</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center">
                                    <div class="w-full bg-gray-200 rounded-full h-2 mr-2">
                                        <div class="bg-green-500 h-2 rounded-full" style="width: 95%"></div>
                                    </div>
                                    <span class="text-sm font-medium">95%</span>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Current time updater
    const currentTimeElement = document.getElementById('current-time');
    if (currentTimeElement) {
        setInterval(function() {
            const now = new Date();
            const hours = now.getHours();
            const minutes = now.getMinutes();
            const seconds = now.getSeconds();
            const ampm = hours >= 12 ? 'PM' : 'AM';
            const formattedHours = hours % 12 || 12;
            const formattedTime = 
                (formattedHours < 10 ? '0' : '') + formattedHours + ':' +
                (minutes < 10 ? '0' : '') + minutes + ':' +
                (seconds < 10 ? '0' : '') + seconds + ' ' + ampm;
            
            currentTimeElement.textContent = formattedTime;
        }, 1000);
    }
    
    // Date navigation
    document.getElementById('go-date').addEventListener('click', function() {
        const selectedDate = document.getElementById('attendance-date').value;
        if (selectedDate) {
            window.location.href = '<?php echo SITE_URL; ?>/index.php?page=staff/attendance&date=' + selectedDate;
        }
    });
    
    // Status change handler
    const statusSelects = document.querySelectorAll('.status-select');
    statusSelects.forEach(select => {
        select.addEventListener('change', function() {
            const row = this.closest('tr');
            const checkInInput = row.querySelector('input[name^="check_in"]');
            const checkOutInput = row.querySelector('input[name^="check_out"]');
            const remarksInput = row.querySelector('input[name^="remarks"]');
            
            if (this.value === 'absent' || this.value === 'on_leave') {
                checkInInput.value = '';
                checkOutInput.value = '';
                
                if (this.value === 'on_leave' && remarksInput.value === '') {
                    remarksInput.placeholder = 'Specify leave reason';
                }
            } else if (this.value === 'present' && checkInInput.value === '') {
                const now = new Date();
                const hours = now.getHours().toString().padStart(2, '0');
                const minutes = now.getMinutes().toString().padStart(2, '0');
                checkInInput.value = hours + ':' + minutes;
            }
            
            // Update data attribute for filtering
            row.setAttribute('data-status', this.value);
        });
    });
    
    // Print functionality
    document.getElementById('printBtn').addEventListener('click', function(e) {
        e.preventDefault();
        window.print();
    });
    
    // Export functionality
    document.getElementById('exportBtn').addEventListener('click', function(e) {
        e.preventDefault();
        alert('In a real application, this would export the attendance data as Excel/CSV');
    });
    
    // Filter functionality
    const filterDepartment = document.getElementById('filter-department');
    const filterStatus = document.getElementById('filter-status');
    
    function applyFilters() {
        const departmentFilter = filterDepartment.value.toLowerCase();
        const statusFilter = filterStatus.value.toLowerCase();
        
        const staffRows = document.querySelectorAll('.staff-row');
        staffRows.forEach(row => {
            const rowDepartment = row.getAttribute('data-department').toLowerCase();
            const rowStatus = row.getAttribute('data-status').toLowerCase();
            
            const matchesDepartment = departmentFilter === '' || rowDepartment === departmentFilter;
            const matchesStatus = statusFilter === '' || rowStatus === statusFilter;
            
            row.style.display = matchesDepartment && matchesStatus ? '' : 'none';
        });
    }
    
    filterDepartment.addEventListener('change', applyFilters);
    filterStatus.addEventListener('change', applyFilters);
});
</script> 