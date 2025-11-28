<?php
require_once '../../config/config.php';
require_once '../../includes/functions.php';

// Set page title
$pageTitle = "Student Profile";

// Check if user is logged in
checkLogin();

// Get student ID from URL or session
$student_id = isset($_GET['id']) ? $_GET['id'] : null;

// If no ID provided and user is a student, get their own profile
if (!$student_id && $_SESSION['user_role'] === 'student') {
    try {
        $stmt = $conn->prepare("SELECT id FROM students WHERE user_id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $student_id = $stmt->fetchColumn();
    } catch (PDOException $e) {
        setFlashMessage('Failed to fetch student ID: ' . $e->getMessage(), 'danger');
    }
}

// Check permissions
if ($_SESSION['user_role'] === 'student' && $student_id != $_SESSION['user_id']) {
    setFlashMessage('You can only view your own profile', 'danger');
    header('Location: index.php?page=dashboard');
    exit;
}

// Fetch student details
try {
    $stmt = $conn->prepare("
        SELECT s.*, u.name, u.email, c.name as class_name, c.section
        FROM students s
        JOIN users u ON s.user_id = u.id
        JOIN classes c ON s.class_id = c.id
        WHERE s.id = ?
    ");
    $stmt->execute([$student_id]);
    $student = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$student) {
        setFlashMessage('Student not found', 'danger');
        header('Location: index.php?page=dashboard');
        exit;
    }
    
    // Fetch attendance statistics
    $stmt = $conn->prepare("
        SELECT 
            COUNT(*) as total_days,
            SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) as present_days,
            SUM(CASE WHEN status = 'absent' THEN 1 ELSE 0 END) as absent_days,
            SUM(CASE WHEN status = 'late' THEN 1 ELSE 0 END) as late_days
        FROM attendance
        WHERE student_id = ? AND date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
    ");
    $stmt->execute([$student_id]);
    $attendance = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Fetch recent exam results
    $stmt = $conn->prepare("
        SELECT e.name as exam_name, e.exam_date, e.total_marks, s.name as subject_name,
               eg.marks_obtained, eg.remarks
        FROM exam_grades eg
        JOIN exams e ON eg.exam_id = e.id
        JOIN subjects s ON e.subject_id = s.id
        WHERE eg.student_id = ?
        ORDER BY e.exam_date DESC
        LIMIT 5
    ");
    $stmt->execute([$student_id]);
    $examResults = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Fetch documents
    $stmt = $conn->prepare("
        SELECT document_type, file_name, uploaded_at
        FROM student_documents
        WHERE student_id = ?
        ORDER BY uploaded_at DESC
    ");
    $stmt->execute([$student_id]);
    $documents = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    setFlashMessage('Failed to fetch student details: ' . $e->getMessage(), 'danger');
}
?>

<div class="container mx-auto py-6">
    <!-- Page header -->
    <div class="flex flex-col md:flex-row items-start md:items-center justify-between mb-6">
        <div>
            <div class="flex items-center">
                <a href="<?php echo SITE_URL; ?>/index.php?page=student/list" class="mr-4 text-gray-500 hover:text-indigo-600">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <h1 class="text-3xl font-bold text-gray-800">Student Profile</h1>
            </div>
            <p class="text-gray-600 mt-1">View detailed student information</p>
        </div>
        
        <?php if (hasPermission('edit_students')): ?>
        <div class="mt-4 md:mt-0">
            <a href="<?php echo SITE_URL; ?>/index.php?page=student/edit&id=<?php echo $student_id; ?>" class="btn btn-primary">
                <i class="fas fa-edit mr-2"></i> Edit Profile
            </a>
        </div>
        <?php endif; ?>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column -->
        <div class="lg:col-span-1 space-y-6">
            <!-- Student Profile Card -->
            <div class="card">
                <div class="card-body p-6">
                    <div class="flex flex-col items-center">
                        <?php if (file_exists('../../uploads/student_documents/' . $student['admission_number'] . '/photo_' . $student['admission_number'] . '.jpg')): ?>
                            <img src="<?php echo SITE_URL; ?>/uploads/student_documents/<?php echo $student['admission_number']; ?>/photo_<?php echo $student['admission_number']; ?>.jpg"
                                 alt="Student Photo"
                                 class="h-32 w-32 rounded-full object-cover border-4 border-white shadow">
                        <?php else: ?>
                            <div class="h-32 w-32 rounded-full bg-gradient-to-r from-indigo-500 to-purple-600 flex items-center justify-center text-white shadow">
                                <span class="text-4xl font-bold"><?php echo strtoupper(substr($student['name'], 0, 1)); ?></span>
                            </div>
                        <?php endif; ?>
                        
                        <h2 class="text-2xl font-bold text-gray-800 mt-4"><?php echo htmlspecialchars($student['name']); ?></h2>
                        <span class="px-3 py-1 text-sm rounded-full bg-indigo-100 text-indigo-800 mt-2">
                            <?php echo htmlspecialchars($student['class_name'] . ' - ' . $student['section']); ?>
                        </span>
                        <p class="text-gray-500 mt-2"><?php echo htmlspecialchars($student['admission_number']); ?></p>
                    </div>
                    
                    <div class="mt-6 border-t border-gray-100 pt-4">
                        <div class="grid grid-cols-1 gap-y-4">
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-500 mr-3">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Email Address</p>
                                    <p class="font-medium"><?php echo htmlspecialchars($student['email']); ?></p>
                                </div>
                            </div>
                            
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center text-green-500 mr-3">
                                    <i class="fas fa-phone"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Phone Number</p>
                                    <p class="font-medium"><?php echo htmlspecialchars($student['phone']); ?></p>
                                </div>
                            </div>
                            
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-full bg-purple-100 flex items-center justify-center text-purple-500 mr-3">
                                    <i class="fas fa-calendar"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Date of Birth</p>
                                    <p class="font-medium"><?php echo date('M d, Y', strtotime($student['date_of_birth'])); ?></p>
                                </div>
                            </div>
                            
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center text-red-500 mr-3">
                                    <i class="fas fa-tint"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Blood Group</p>
                                    <p class="font-medium"><?php echo htmlspecialchars($student['blood_group']); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Parent Information -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-user-friends text-indigo-500 mr-2"></i>
                        Parent/Guardian Information
                    </h3>
                </div>
                <div class="card-body p-6">
                    <div class="grid grid-cols-1 gap-y-4">
                        <div class="flex items-center">
                            <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-500 mr-3">
                                <i class="fas fa-user"></i>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500">Parent/Guardian Name</p>
                                <p class="font-medium"><?php echo htmlspecialchars($student['parent_name']); ?></p>
                            </div>
                        </div>
                        
                        <div class="flex items-center">
                            <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center text-green-500 mr-3">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500">Phone Number</p>
                                <p class="font-medium"><?php echo htmlspecialchars($student['parent_phone']); ?></p>
                            </div>
                        </div>
                        
                        <div class="flex items-center">
                            <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-500 mr-3">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500">Email Address</p>
                                <p class="font-medium"><?php echo htmlspecialchars($student['parent_email']); ?></p>
                            </div>
                        </div>
                        
                        <div class="flex items-center">
                            <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center text-red-500 mr-3">
                                <i class="fas fa-exclamation-circle"></i>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500">Emergency Contact</p>
                                <p class="font-medium"><?php echo htmlspecialchars($student['emergency_contact']); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Right Column -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Attendance Statistics -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-calendar-check text-indigo-500 mr-2"></i>
                        Attendance (Last 30 Days)
                    </h3>
                </div>
                <div class="card-body p-6">
                    <div class="grid grid-cols-4 gap-4">
                        <div class="text-center p-4 rounded-lg bg-gray-50">
                            <div class="text-3xl font-bold text-gray-800"><?php echo $attendance['total_days'] ?? 0; ?></div>
                            <div class="text-sm text-gray-600 mt-1">Total Days</div>
                        </div>
                        
                        <div class="text-center p-4 rounded-lg bg-green-50">
                            <div class="text-3xl font-bold text-green-600"><?php echo $attendance['present_days'] ?? 0; ?></div>
                            <div class="text-sm text-gray-600 mt-1">Present</div>
                        </div>
                        
                        <div class="text-center p-4 rounded-lg bg-red-50">
                            <div class="text-3xl font-bold text-red-600"><?php echo $attendance['absent_days'] ?? 0; ?></div>
                            <div class="text-sm text-gray-600 mt-1">Absent</div>
                        </div>
                        
                        <div class="text-center p-4 rounded-lg bg-yellow-50">
                            <div class="text-3xl font-bold text-yellow-600"><?php echo $attendance['late_days'] ?? 0; ?></div>
                            <div class="text-sm text-gray-600 mt-1">Late</div>
                        </div>
                    </div>
                    
                    <?php if (isset($attendance['total_days']) && $attendance['total_days'] > 0): ?>
                    <div class="mt-6">
                        <div class="flex justify-between mb-1 text-xs">
                            <span>Attendance Rate</span>
                            <span><?php echo round(($attendance['present_days'] / $attendance['total_days']) * 100); ?>%</span>
                        </div>
                        <div class="w-full h-2 bg-gray-200 rounded-full overflow-hidden">
                            <div class="h-full rounded-full bg-green-500" style="width: <?php echo ($attendance['present_days'] / $attendance['total_days']) * 100; ?>%"></div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Recent Exam Results -->
            <div class="card">
                <div class="card-header flex justify-between items-center">
                    <h3 class="card-title">
                        <i class="fas fa-graduation-cap text-indigo-500 mr-2"></i>
                        Recent Exam Results
                    </h3>
                    <a href="<?php echo SITE_URL; ?>/index.php?page=academic/exams" class="text-sm text-indigo-600 hover:text-indigo-800">
                        View All <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="overflow-x-auto">
                        <table class="table table-hover w-full">
                            <thead>
                                <tr>
                                    <th class="px-6 py-3">Exam</th>
                                    <th class="px-6 py-3">Subject</th>
                                    <th class="px-6 py-3">Marks</th>
                                    <th class="px-6 py-3">Grade</th>
                                    <th class="px-6 py-3">Remarks</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($examResults)): ?>
                                <tr>
                                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">No exam results found.</td>
                                </tr>
                                <?php else: ?>
                                <?php foreach ($examResults as $result): ?>
                                <?php 
                                    $percentage = ($result['marks_obtained'] / $result['total_marks']) * 100;
                                    $gradeClass = '';
                                    $grade = '';
                                    
                                    if ($percentage >= 90) {
                                        $grade = 'A+';
                                        $gradeClass = 'bg-green-100 text-green-800';
                                    } elseif ($percentage >= 80) {
                                        $grade = 'A';
                                        $gradeClass = 'bg-green-100 text-green-800';
                                    } elseif ($percentage >= 70) {
                                        $grade = 'B';
                                        $gradeClass = 'bg-blue-100 text-blue-800';
                                    } elseif ($percentage >= 60) {
                                        $grade = 'C';
                                        $gradeClass = 'bg-yellow-100 text-yellow-800';
                                    } elseif ($percentage >= 50) {
                                        $grade = 'D';
                                        $gradeClass = 'bg-orange-100 text-orange-800';
                                    } else {
                                        $grade = 'F';
                                        $gradeClass = 'bg-red-100 text-red-800';
                                    }
                                ?>
                                <tr>
                                    <td class="px-6 py-4">
                                        <div class="font-medium text-gray-900"><?php echo htmlspecialchars($result['exam_name']); ?></div>
                                        <div class="text-xs text-gray-500"><?php echo date('M d, Y', strtotime($result['exam_date'])); ?></div>
                                    </td>
                                    <td class="px-6 py-4 text-gray-600">
                                        <?php echo htmlspecialchars($result['subject_name']); ?>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="font-medium"><?php echo $result['marks_obtained']; ?> / <?php echo $result['total_marks']; ?></div>
                                        <div class="text-xs text-gray-500"><?php echo round($percentage, 1); ?>%</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-2 py-1 text-xs rounded-full <?php echo $gradeClass; ?>"><?php echo $grade; ?></span>
                                    </td>
                                    <td class="px-6 py-4 text-gray-600">
                                        <?php echo htmlspecialchars($result['remarks']); ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- Documents -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-file-alt text-indigo-500 mr-2"></i>
                        Documents
                    </h3>
                </div>
                <div class="card-body p-6">
                    <?php if (empty($documents)): ?>
                    <div class="text-center py-6">
                        <div class="text-gray-400 mb-2">
                            <i class="fas fa-folder-open text-5xl"></i>
                        </div>
                        <p class="text-gray-500">No documents found</p>
                    </div>
                    <?php else: ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <?php foreach ($documents as $document): ?>
                        <div class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition">
                            <div class="flex-shrink-0">
                                <?php if (in_array(pathinfo($document['file_name'], PATHINFO_EXTENSION), ['jpg', 'jpeg', 'png'])): ?>
                                <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-500">
                                    <i class="fas fa-image"></i>
                                </div>
                                <?php elseif (in_array(pathinfo($document['file_name'], PATHINFO_EXTENSION), ['pdf'])): ?>
                                <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center text-red-500">
                                    <i class="fas fa-file-pdf"></i>
                                </div>
                                <?php else: ?>
                                <div class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-500">
                                    <i class="fas fa-file"></i>
                                </div>
                                <?php endif; ?>
                            </div>
                            <div class="ml-4 flex-1">
                                <div class="font-medium text-gray-900">
                                    <?php echo ucwords(str_replace('_', ' ', $document['document_type'])); ?>
                                </div>
                                <div class="text-xs text-gray-500">
                                    Uploaded: <?php echo date('M d, Y', strtotime($document['uploaded_at'])); ?>
                                </div>
                            </div>
                            <a href="<?php echo SITE_URL; ?>/uploads/student_documents/<?php echo $student['admission_number']; ?>/<?php echo $document['file_name']; ?>"
                               target="_blank"
                               class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-download mr-1"></i> Download
                            </a>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once '../../includes/footer.php'; ?> 