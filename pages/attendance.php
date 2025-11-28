<?php
// Get filter parameters
$classFilter = isset($_GET['class']) ? (int)$_GET['class'] : null;
$dateFilter = isset($_GET['date']) ? sanitize($_GET['date']) : date('Y-m-d');

// Get all classes for the filter dropdown
try {
    $stmt = $conn->query("SELECT * FROM classes ORDER BY name, section");
    $classes = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $classes = [];
    setFlashMessage('Failed to fetch classes: ' . $e->getMessage(), 'danger');
}

// Get students for selected class
$students = [];
if ($classFilter) {
    try {
        $stmt = $conn->prepare("SELECT s.*, u.name 
                               FROM students s 
                               JOIN users u ON s.user_id = u.id 
                               WHERE s.class_id = ? AND u.status = 'active' 
                               ORDER BY u.name");
        $stmt->execute([$classFilter]);
        $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        setFlashMessage('Failed to fetch students: ' . $e->getMessage(), 'danger');
    }
}

// Get existing attendance records for the selected class and date
$attendanceRecords = [];
if ($classFilter && $dateFilter) {
    try {
        $stmt = $conn->prepare("SELECT * FROM attendance WHERE class_id = ? AND date = ?");
        $stmt->execute([$classFilter, $dateFilter]);
        $records = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Index records by student_id for easy lookup
        foreach ($records as $record) {
            $attendanceRecords[$record['student_id']] = $record;
        }
    } catch (PDOException $e) {
        setFlashMessage('Failed to fetch attendance records: ' . $e->getMessage(), 'danger');
    }
}

// Process attendance form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_attendance'])) {
    $classId = (int)$_POST['class_id'];
    $date = sanitize($_POST['date']);
    $studentIds = $_POST['student_id'] ?? [];
    $statuses = $_POST['status'] ?? [];
    $remarks = $_POST['remarks'] ?? [];
    
    try {
        // Start transaction
        $conn->beginTransaction();
        
        // First, delete any existing records for this class and date
        $stmt = $conn->prepare("DELETE FROM attendance WHERE class_id = ? AND date = ?");
        $stmt->execute([$classId, $date]);
        
        // Insert new attendance records
        $stmt = $conn->prepare("INSERT INTO attendance (student_id, class_id, date, status, remarks, marked_by) VALUES (?, ?, ?, ?, ?, ?)");
        
        foreach ($studentIds as $index => $studentId) {
            $status = $statuses[$index] ?? 'Absent';
            $remark = $remarks[$index] ?? '';
            
            $stmt->execute([
                $studentId,
                $classId,
                $date,
                $status,
                $remark,
                $_SESSION['user_id']
            ]);
        }
        
        // Commit transaction
        $conn->commit();
        
        setFlashMessage('Attendance marked successfully.', 'success');
        
        // Log activity
        logActivity('Attendance marked', 'Marked attendance for class ID ' . $classId . ' on ' . $date);
        
        // Redirect to prevent form resubmission
        header('Location: index.php?page=attendance&class=' . $classId . '&date=' . $date);
        exit;
    } catch (PDOException $e) {
        // Rollback transaction on error
        $conn->rollBack();
        setFlashMessage('Failed to mark attendance: ' . $e->getMessage(), 'danger');
    }
}

// Get attendance summary for the selected class
$attendanceSummary = [];
if ($classFilter) {
    try {
        // Get total students in the class
        $stmt = $conn->prepare("SELECT COUNT(*) FROM students WHERE class_id = ?");
        $stmt->execute([$classFilter]);
        $totalStudents = $stmt->fetchColumn();
        
        // Get attendance summary for the current month
        $currentMonth = date('Y-m');
        $stmt = $conn->prepare("
            SELECT 
                date, 
                SUM(CASE WHEN status = 'Present' THEN 1 ELSE 0 END) as present,
                SUM(CASE WHEN status = 'Absent' THEN 1 ELSE 0 END) as absent,
                SUM(CASE WHEN status = 'Late' THEN 1 ELSE 0 END) as late,
                SUM(CASE WHEN status = 'Half Day' THEN 1 ELSE 0 END) as half_day,
                SUM(CASE WHEN status = 'Excused' THEN 1 ELSE 0 END) as excused
            FROM attendance 
            WHERE class_id = ? AND date LIKE ?
            GROUP BY date
            ORDER BY date DESC
        ");
        $stmt->execute([$classFilter, $currentMonth . '%']);
        $attendanceSummary = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        setFlashMessage('Failed to fetch attendance summary: ' . $e->getMessage(), 'danger');
    }
}
?>

<div class="container mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Attendance Management</h1>
        <a href="<?php echo SITE_URL; ?>/index.php?page=attendance-reports" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-md transition duration-200">
            <i class="fas fa-chart-bar mr-2"></i> Attendance Reports
        </a>
    </div>
    
    <?php echo displayFlashMessage(); ?>
    
    <!-- Filters -->
    <div class="bg-white rounded-lg shadow p-4 mb-6">
        <form method="GET" action="<?php echo SITE_URL; ?>/index.php">
            <input type="hidden" name="page" value="attendance">
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="form-group">
                    <label for="class" class="form-label">Select Class</label>
                    <select id="class" name="class" class="form-control" required>
                        <option value="">Select Class</option>
                        <?php foreach ($classes as $class): ?>
                        <option value="<?php echo $class['id']; ?>" <?php echo $classFilter == $class['id'] ? 'selected' : ''; ?>>
                            <?php echo $class['name'] . ' ' . $class['section']; ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="date" class="form-label">Select Date</label>
                    <input type="date" id="date" name="date" class="form-control" value="<?php echo $dateFilter; ?>" required>
                </div>
                
                <div class="form-group flex items-end">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-md transition duration-200">
                        <i class="fas fa-search mr-2"></i> Load Students
                    </button>
                </div>
            </div>
        </form>
    </div>
    
    <?php if ($classFilter && $dateFilter && !empty($students)): ?>
    <!-- Attendance Form -->
    <div class="bg-white rounded-lg shadow overflow-hidden mb-6">
        <div class="p-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-800">Mark Attendance</h2>
        </div>
        
        <form method="POST" action="<?php echo SITE_URL; ?>/index.php?page=attendance">
            <input type="hidden" name="class_id" value="<?php echo $classFilter; ?>">
            <input type="hidden" name="date" value="<?php echo $dateFilter; ?>">
            
            <div class="overflow-x-auto">
                <table class="table table-striped table-hover w-full">
                    <thead>
                        <tr>
                            <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Roll #</th>
                            <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Photo</th>
                            <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                            <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Remarks</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php foreach ($students as $student): ?>
                        <tr>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <?php echo $student['roll_number'] ?? '-'; ?>
                                <input type="hidden" name="student_id[]" value="<?php echo $student['id']; ?>">
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <img src="<?php echo SITE_URL; ?>/assets/images/students/<?php echo $student['id']; ?>.jpg" alt="Student Photo" class="h-10 w-10 rounded-full object-cover" onerror="this.src='<?php echo SITE_URL; ?>/assets/images/avatar.png'">
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap"><?php echo $student['name']; ?></td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <select name="status[]" class="form-control">
                                    <option value="Present" <?php echo isset($attendanceRecords[$student['id']]) && $attendanceRecords[$student['id']]['status'] === 'Present' ? 'selected' : ''; ?>>Present</option>
                                    <option value="Absent" <?php echo isset($attendanceRecords[$student['id']]) && $attendanceRecords[$student['id']]['status'] === 'Absent' ? 'selected' : ''; ?>>Absent</option>
                                    <option value="Late" <?php echo isset($attendanceRecords[$student['id']]) && $attendanceRecords[$student['id']]['status'] === 'Late' ? 'selected' : ''; ?>>Late</option>
                                    <option value="Half Day" <?php echo isset($attendanceRecords[$student['id']]) && $attendanceRecords[$student['id']]['status'] === 'Half Day' ? 'selected' : ''; ?>>Half Day</option>
                                    <option value="Excused" <?php echo isset($attendanceRecords[$student['id']]) && $attendanceRecords[$student['id']]['status'] === 'Excused' ? 'selected' : ''; ?>>Excused</option>
                                </select>
                            </td>
                            <td class="px-4 py-3">
                                <input type="text" name="remarks[]" class="form-control" placeholder="Optional remarks" value="<?php echo isset($attendanceRecords[$student['id']]) ? $attendanceRecords[$student['id']]['remarks'] : ''; ?>">
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="bg-gray-50 px-4 py-3 border-t border-gray-200 text-right">
                <button type="submit" name="submit_attendance" class="bg-green-600 hover:bg-green-700 text-white font-medium py-2 px-4 rounded-md transition duration-200">
                    <i class="fas fa-save mr-2"></i> Save Attendance
                </button>
            </div>
        </form>
    </div>
    
    <?php elseif ($classFilter && $dateFilter && empty($students)): ?>
    <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-6">
        <div class="flex">
            <div class="flex-shrink-0">
                <i class="fas fa-exclamation-triangle text-yellow-400"></i>
            </div>
            <div class="ml-3">
                <p class="text-sm text-yellow-700">No students found in this class. Please select a different class or add students to this class.</p>
            </div>
        </div>
    </div>
    <?php endif; ?>
    
    <?php if ($classFilter && !empty($attendanceSummary)): ?>
    <!-- Attendance Summary -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="p-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-800">Attendance Summary (Current Month)</h2>
        </div>
        
        <div class="overflow-x-auto">
            <table class="table table-striped table-hover w-full">
                <thead>
                    <tr>
                        <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Present</th>
                        <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Absent</th>
                        <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Late</th>
                        <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Half Day</th>
                        <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Excused</th>
                        <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Attendance %</th>
                        <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php foreach ($attendanceSummary as $summary): ?>
                    <?php 
                        $totalMarked = $summary['present'] + $summary['absent'] + $summary['late'] + $summary['half_day'] + $summary['excused'];
                        $attendancePercentage = $totalMarked > 0 ? round(($summary['present'] + $summary['late'] + $summary['half_day'] + $summary['excused']) / $totalMarked * 100, 1) : 0;
                    ?>
                    <tr>
                        <td class="px-4 py-3 whitespace-nowrap"><?php echo date('d M Y (D)', strtotime($summary['date'])); ?></td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800"><?php echo $summary['present']; ?></span>
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800"><?php echo $summary['absent']; ?></span>
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800"><?php echo $summary['late']; ?></span>
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-orange-100 text-orange-800"><?php echo $summary['half_day']; ?></span>
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800"><?php echo $summary['excused']; ?></span>
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <?php if ($attendancePercentage >= 90): ?>
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800"><?php echo $attendancePercentage; ?>%</span>
                            <?php elseif ($attendancePercentage >= 75): ?>
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800"><?php echo $attendancePercentage; ?>%</span>
                            <?php else: ?>
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800"><?php echo $attendancePercentage; ?>%</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <a href="<?php echo SITE_URL; ?>/index.php?page=attendance&class=<?php echo $classFilter; ?>&date=<?php echo $summary['date']; ?>" class="text-blue-600 hover:text-blue-900">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    
                    <?php if (empty($attendanceSummary)): ?>
                    <tr>
                        <td colspan="8" class="px-4 py-3 text-center text-gray-500">No attendance records found for the current month.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Quick select all present
    document.getElementById('selectAllPresent').addEventListener('click', function() {
        document.querySelectorAll('select[name="status[]"]').forEach(select => {
            select.value = 'Present';
        });
    });
    
    // Quick select all absent
    document.getElementById('selectAllAbsent').addEventListener('click', function() {
        document.querySelectorAll('select[name="status[]"]').forEach(select => {
            select.value = 'Absent';
        });
    });
});
</script> 