<?php
// Start output buffering before anything else
ob_start();

require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../includes/db.php';
require_once '../../config/config.php';
require_once '../../includes/auth_check.php';

header('Content-Type: application/json');

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 0); // Don't display errors in the output

// Create exams table if it doesn't exist
$create_table_query = "CREATE TABLE IF NOT EXISTS exams (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    type VARCHAR(50) NOT NULL,
    exam_date DATE NOT NULL,
    class_id INT NOT NULL,
    subject_id INT NOT NULL,
    total_marks INT NOT NULL,
    pass_marks INT NOT NULL,
    grading_system VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if (!$conn->query($create_table_query)) {
    error_log('Error creating exams table: ' . $conn->error);
}

// Create grades table if it doesn't exist
$create_grades_table = "CREATE TABLE IF NOT EXISTS grades (
    id INT PRIMARY KEY AUTO_INCREMENT,
    exam_id INT NOT NULL,
    student_id INT NOT NULL,
    marks FLOAT NOT NULL,
    grade VARCHAR(10),
    comments TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_grade (exam_id, student_id)
)";

if (!$conn->query($create_grades_table)) {
    error_log('Error creating grades table: ' . $conn->error);
}

// Initialize response array
$response = ['success' => false, 'message' => 'Invalid action'];

try {
    $action = $_POST['action'] ?? $_GET['action'] ?? '';
    error_log('Action: ' . $action);

    switch ($action) {
        case 'add':
            // Get and sanitize input
            $title = trim($_POST['title'] ?? '');
            $type = trim($_POST['type'] ?? '');
            $class_id = intval($_POST['class_id'] ?? 0);
            $subject_id = intval($_POST['subject_id'] ?? 0);
            $exam_date = trim($_POST['exam_date'] ?? '');
            $total_marks = intval($_POST['total_marks'] ?? 0);
            $pass_marks = intval($_POST['pass_marks'] ?? 0);
            $grading_system = trim($_POST['grading_system'] ?? '');

            // Validate required fields
            if (empty($title) || empty($type) || empty($class_id) || empty($subject_id) || 
                empty($exam_date) || empty($total_marks) || empty($grading_system) || empty($pass_marks)) {
                throw new Exception('All fields are required');
            }

            // Insert new exam
            $query = "INSERT INTO exams (title, type, class_id, subject_id, exam_date, total_marks, pass_marks, grading_system) 
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($query);
            if (!$stmt) {
                throw new Exception('Database error: ' . $conn->error);
            }

            $stmt->bind_param("ssiisiss", $title, $type, $class_id, $subject_id, $exam_date, $total_marks, $pass_marks, $grading_system);
            
            if (!$stmt->execute()) {
                throw new Exception('Failed to add exam: ' . $stmt->error);
            }

            $response = [
                'success' => true,
                'message' => 'Exam added successfully',
                'id' => $stmt->insert_id
            ];
            break;

        case 'edit':
            // Get and sanitize input
            $exam_id = intval($_POST['exam_id'] ?? 0);
            $title = trim($_POST['title'] ?? '');
            $type = trim($_POST['type'] ?? '');
            $class_id = intval($_POST['class_id'] ?? 0);
            $subject_id = intval($_POST['subject_id'] ?? 0);
            $exam_date = trim($_POST['exam_date'] ?? '');
            $total_marks = intval($_POST['total_marks'] ?? 0);
            $pass_marks = intval($_POST['pass_marks'] ?? 0);
            $grading_system = trim($_POST['grading_system'] ?? '');

            // Validate required fields
            if (empty($exam_id) || empty($title) || empty($type) || empty($class_id) || empty($subject_id) || 
                empty($exam_date) || empty($total_marks) || empty($grading_system) || empty($pass_marks)) {
                throw new Exception('All fields are required');
            }

            // Update exam
            $query = "UPDATE exams 
                     SET title = ?, type = ?, class_id = ?, subject_id = ?, 
                         exam_date = ?, total_marks = ?, pass_marks = ?, grading_system = ? 
                     WHERE id = ?";
            $stmt = $conn->prepare($query);
            if (!$stmt) {
                throw new Exception('Database error: ' . $conn->error);
            }

            $stmt->bind_param("ssiisissi", $title, $type, $class_id, $subject_id, $exam_date, $total_marks, $pass_marks, $grading_system, $exam_id);
            
            if (!$stmt->execute()) {
                throw new Exception('Failed to update exam: ' . $stmt->error);
            }

            $response = [
                'success' => true,
                'message' => 'Exam updated successfully'
            ];
            break;

        case 'delete':
            $id = intval($_GET['id'] ?? 0);

            if (empty($id)) {
                throw new Exception('ID is required');
            }

            // Check if grades exist for this exam
            $query = "SELECT COUNT(*) as count FROM grades WHERE exam_id = ?";
            $stmt = $conn->prepare($query);
            if (!$stmt) {
                throw new Exception('Database error: ' . $conn->error);
            }

            $stmt->bind_param("i", $id);
            if (!$stmt->execute()) {
                throw new Exception('Failed to check grades: ' . $stmt->error);
            }

            $result = $stmt->get_result();
            $row = $result->fetch_assoc();

            if ($row['count'] > 0) {
                throw new Exception('Cannot delete exam with existing grades');
            }

            // Delete the exam
            $query = "DELETE FROM exams WHERE id = ?";
            $stmt = $conn->prepare($query);
            if (!$stmt) {
                throw new Exception('Database error: ' . $conn->error);
            }

            $stmt->bind_param("i", $id);
            
            if (!$stmt->execute()) {
                throw new Exception('Failed to delete exam: ' . $stmt->error);
            }

            $response = [
                'success' => true,
                'message' => 'Exam deleted successfully'
            ];
            break;

        case 'get':
            $id = intval($_GET['id'] ?? 0);

            if (empty($id)) {
                throw new Exception('ID is required');
            }

            $query = "SELECT * FROM exams WHERE id = ?";
            $stmt = $conn->prepare($query);
            if (!$stmt) {
                throw new Exception('Database error: ' . $conn->error);
            }

            $stmt->bind_param("i", $id);
            if (!$stmt->execute()) {
                throw new Exception('Failed to get exam: ' . $stmt->error);
            }

            $result = $stmt->get_result();
            
            if ($exam = $result->fetch_assoc()) {
                $response = [
                    'success' => true,
                    'exam' => $exam
                ];
            } else {
                throw new Exception('Exam not found');
            }
            break;

        case 'get_students':
            $exam_id = intval($_GET['exam_id'] ?? 0);

            if (empty($exam_id)) {
                throw new Exception('Exam ID is required');
            }

            // Get exam details first to know the class_id
            $exam_query = "SELECT * FROM exams WHERE id = ?";
            $exam_stmt = $conn->prepare($exam_query);
            if (!$exam_stmt) {
                throw new Exception('Database error: ' . $conn->error);
            }
            
            $exam_stmt->bind_param("i", $exam_id);
            if (!$exam_stmt->execute()) {
                throw new Exception('Failed to get exam: ' . $exam_stmt->error);
            }
            
            $exam_result = $exam_stmt->get_result();
            if ($exam_result->num_rows === 0) {
                throw new Exception('Exam not found');
            }
            
            $exam = $exam_result->fetch_assoc();
            $class_id = $exam['class_id'];
            
            // Now get students from this class
            $query = "SELECT s.id, u.name, COALESCE(g.marks, 0) as marks, g.grade
                     FROM students s
                     JOIN users u ON s.user_id = u.id
                     LEFT JOIN grades g ON g.student_id = s.id AND g.exam_id = ?
                     WHERE s.class_id = ?
                     ORDER BY u.name";
            $stmt = $conn->prepare($query);
            if (!$stmt) {
                throw new Exception('Database error: ' . $conn->error);
            }
            
            $stmt->bind_param("ii", $exam_id, $class_id);
            if (!$stmt->execute()) {
                throw new Exception('Failed to get students: ' . $stmt->error);
            }
            
            $result = $stmt->get_result();
            
            $students = [];
            while ($row = $result->fetch_assoc()) {
                $students[] = $row;
            }

            $response = [
                'success' => true,
                'data' => $students
            ];
            break;

        case 'save_grades':
            $exam_id = intval($_POST['exam_id'] ?? 0);
            $grades = $_POST['grades'] ?? [];

            if (empty($exam_id) || empty($grades)) {
                throw new Exception('Required data is missing');
            }

            // Start transaction
            $conn->begin_transaction();

            try {
                // Get exam details for grade calculation
                $query = "SELECT total_marks, pass_marks, grading_system FROM exams WHERE id = ?";
                $stmt = $conn->prepare($query);
                if (!$stmt) {
                    throw new Exception('Database error: ' . $conn->error);
                }
                
                $stmt->bind_param("i", $exam_id);
                if (!$stmt->execute()) {
                    throw new Exception('Failed to get exam details: ' . $stmt->error);
                }
                
                $result = $stmt->get_result();
                if ($result->num_rows === 0) {
                    throw new Exception('Exam not found');
                }
                
                $exam = $result->fetch_assoc();

                // Prepare grade insert/update statement
                $query = "INSERT INTO grades (exam_id, student_id, marks, grade) 
                         VALUES (?, ?, ?, ?) 
                         ON DUPLICATE KEY UPDATE marks = VALUES(marks), grade = VALUES(grade)";
                $stmt = $conn->prepare($query);
                if (!$stmt) {
                    throw new Exception('Database error: ' . $conn->error);
                }

                foreach ($grades as $grade) {
                    $student_id = intval($grade['student_id']);
                    $marks = floatval($grade['marks']);
                    
                    // Calculate grade based on marks
                    $grade_letter = calculateGrade($marks, $exam['total_marks'], $exam['grading_system']);
                    
                    $stmt->bind_param("iisd", $exam_id, $student_id, $marks, $grade_letter);
                    if (!$stmt->execute()) {
                        throw new Exception('Failed to save grade for student #' . $student_id . ': ' . $stmt->error);
                    }
                }

                $conn->commit();
                $response = [
                    'success' => true,
                    'message' => 'Grades saved successfully'
                ];
            } catch (Exception $e) {
                $conn->rollback();
                throw $e;
            }
            break;

        case 'generate_report_cards':
            $exam_id = intval($_POST['exam_id'] ?? 0);

            if (empty($exam_id)) {
                throw new Exception('Exam ID is required');
            }

            try {
                // First get the exam details
                $exam_query = "SELECT e.*, c.name as class_name, c.section, s.name as subject_name
                              FROM exams e
                              JOIN classes c ON e.class_id = c.id
                              JOIN subjects s ON e.subject_id = s.id
                              WHERE e.id = ?";
                $exam_stmt = $conn->prepare($exam_query);
                if (!$exam_stmt) {
                    throw new Exception('Database error: ' . $conn->error);
                }
                
                $exam_stmt->bind_param("i", $exam_id);
                if (!$exam_stmt->execute()) {
                    throw new Exception('Failed to get exam: ' . $exam_stmt->error);
                }
                
                $exam_result = $exam_stmt->get_result();
                if ($exam_result->num_rows === 0) {
                    throw new Exception('Exam not found');
                }
                
                $exam = $exam_result->fetch_assoc();
                $class_id = $exam['class_id'];
                
                // Get all students in the class with their grades for this exam
                $query = "SELECT st.id as student_id, st.roll_number, u.name as student_name, 
                                 u.email, g.marks, g.grade, g.comments
                         FROM students st
                         JOIN users u ON st.user_id = u.id
                         LEFT JOIN grades g ON g.student_id = st.id AND g.exam_id = ?
                         WHERE st.class_id = ?
                         ORDER BY st.roll_number, u.name";
                         
                $stmt = $conn->prepare($query);
                if (!$stmt) {
                    throw new Exception('Database error: ' . $conn->error);
                }
                
                $stmt->bind_param("ii", $exam_id, $class_id);
                if (!$stmt->execute()) {
                    throw new Exception('Failed to get student data: ' . $stmt->error);
                }
                
                $result = $stmt->get_result();

                $students = [];
                while ($row = $result->fetch_assoc()) {
                    $students[] = $row;
                }
                
                if (count($students) === 0) {
                    throw new Exception('No students found in this class');
                }
                
                // Get school information
                $school_query = "SELECT * FROM settings WHERE setting_key = 'school_info' LIMIT 1";
                $school_result = $conn->query($school_query);
                $school_info = [];
                
                if ($school_result && $school_result->num_rows > 0) {
                    $school_row = $school_result->fetch_assoc();
                    $school_info = json_decode($school_row['setting_value'], true);
                }
                
                $school_name = $school_info['name'] ?? 'School Management System';
                $school_address = $school_info['address'] ?? '';
                $school_phone = $school_info['phone'] ?? '';
                $school_email = $school_info['email'] ?? '';

                // Create directory if it doesn't exist
                $dir = '../../uploads/report_cards';
                if (!is_dir($dir)) {
                    mkdir($dir, 0755, true);
                }

                // Create HTML report
                $html = '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report Cards - ' . htmlspecialchars($exam['title']) . '</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f9f9f9;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background-color: #fff;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .report-card {
            margin-bottom: 30px;
            page-break-after: always;
            border: 1px solid #ddd;
            padding: 20px;
        }
        .school-header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #3498db;
            padding-bottom: 10px;
        }
        .school-name {
            font-size: 24px;
            font-weight: bold;
            color: #3498db;
            margin: 0;
        }
        .report-title {
            text-align: center;
            margin: 20px 0;
        }
        .report-title h2 {
            font-size: 20px;
            color: #2c3e50;
            margin: 0;
        }
        .report-title p {
            font-size: 16px;
            font-style: italic;
            margin: 5px 0;
        }
        .student-info {
            background-color: #f8f9fa;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        .student-info h3 {
            margin-top: 0;
            color: #2c3e50;
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
        }
        .info-row {
            display: flex;
            margin-bottom: 10px;
        }
        .info-label {
            font-weight: bold;
            width: 120px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        .result-row {
            font-weight: bold;
        }
        .pass {
            color: green;
        }
        .fail {
            color: red;
        }
        .remarks {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .remarks h3 {
            margin-top: 0;
            color: #2c3e50;
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
        }
        .signature-section {
            display: flex;
            justify-content: space-between;
            margin-top: 50px;
        }
        .signature {
            text-align: center;
            width: 200px;
        }
        .signature-line {
            border-top: 1px solid #333;
            margin-top: 50px;
        }
        @media print {
            body {
                background-color: #fff;
            }
            .container {
                box-shadow: none;
                max-width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container">';
                
                // Add report cards for each student
                foreach ($students as $student) {
                    // Skip students without grades
                    if (empty($student['marks'])) {
                        continue;
                    }
                    
                    // Calculate percentage and result
                    $percentage = ($student['marks'] / $exam['total_marks']) * 100;
                    $result_text = ($student['marks'] >= $exam['pass_marks']) ? 'PASS' : 'FAIL';
                    $result_class = ($student['marks'] >= $exam['pass_marks']) ? 'pass' : 'fail';
                    
                    $html .= '
        <div class="report-card">
            <div class="school-header">
                <h1 class="school-name">' . htmlspecialchars($school_name) . '</h1>
                <p>' . htmlspecialchars($school_address) . '</p>
                <p>' . htmlspecialchars($school_phone . ' ' . $school_email) . '</p>
            </div>
            
            <div class="report-title">
                <h2>REPORT CARD</h2>
                <p>' . htmlspecialchars($exam['title']) . ' - ' . date('F Y', strtotime($exam['exam_date'])) . '</p>
            </div>
            
            <div class="student-info">
                <h3>STUDENT INFORMATION</h3>
                <div class="info-row">
                    <div class="info-label">Student Name:</div>
                    <div>' . htmlspecialchars($student['student_name']) . '</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Roll Number:</div>
                    <div>' . htmlspecialchars($student['roll_number']) . '</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Class:</div>
                    <div>' . htmlspecialchars($exam['class_name'] . ' ' . $exam['section']) . '</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Exam Date:</div>
                    <div>' . date('d-m-Y', strtotime($exam['exam_date'])) . '</div>
                </div>
            </div>
            
            <h3>EXAM RESULTS</h3>
            <table>
                <thead>
                    <tr>
                        <th>Subject</th>
                        <th>Marks</th>
                        <th>Max Marks</th>
                        <th>Grade</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>' . htmlspecialchars($exam['subject_name']) . '</td>
                        <td>' . $student['marks'] . '</td>
                        <td>' . $exam['total_marks'] . '</td>
                        <td>' . htmlspecialchars($student['grade']) . '</td>
                    </tr>
                    <tr class="result-row">
                        <td>Percentage</td>
                        <td colspan="3">' . number_format($percentage, 2) . '%</td>
                    </tr>
                    <tr class="result-row">
                        <td>Result</td>
                        <td colspan="3" class="' . $result_class . '">' . $result_text . '</td>
                    </tr>
                </tbody>
            </table>';
                    
                    // Add comments if available
                    if (!empty($student['comments'])) {
                        $html .= '
            <div class="remarks">
                <h3>REMARKS</h3>
                <p>' . nl2br(htmlspecialchars($student['comments'])) . '</p>
            </div>';
                    }
                    
                    // Add signature section
                    $html .= '
            <div class="signature-section">
                <div class="signature">
                    <div class="signature-line"></div>
                    <p>Class Teacher</p>
                </div>
                <div class="signature">
                    <div class="signature-line"></div>
                    <p>Principal</p>
                </div>
            </div>
        </div>';
                }
                
                $html .= '
    </div>
    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>';
                
                // Save the HTML file
                $report_file = $dir . '/report_card_' . $exam_id . '.html';
                file_put_contents($report_file, $html);

                $response = [
                    'success' => true,
                    'message' => 'Report cards generated successfully',
                    'file_url' => 'uploads/report_cards/report_card_' . $exam_id . '.html'
                ];
            } catch (Exception $e) {
                throw new Exception('Failed to generate report cards: ' . $e->getMessage());
            }
            break;

        case 'get_exams_by_class':
            $class_id = intval($_GET['class_id'] ?? 0);
            if (empty($class_id)) {
                throw new Exception('Class ID is required');
            }
            
            $query = "SELECT e.*, s.name as subject_name 
                     FROM exams e 
                     JOIN subjects s ON e.subject_id = s.id 
                     WHERE e.class_id = ? 
                     ORDER BY e.exam_date DESC";
            $stmt = $conn->prepare($query);
            if (!$stmt) {
                throw new Exception('Database error: ' . $conn->error);
            }
            
            $stmt->bind_param("i", $class_id);
            if (!$stmt->execute()) {
                throw new Exception('Failed to get exams: ' . $stmt->error);
            }
            
            $result = $stmt->get_result();
            $exams = [];
            
            while ($row = $result->fetch_assoc()) {
                $exams[] = $row;
            }
            
            $response = [
                'success' => true,
                'exams' => $exams
            ];
            break;

        default:
            throw new Exception('Invalid action specified');
    }
} catch (Exception $e) {
    $response = [
        'success' => false,
        'message' => $e->getMessage(),
        'debug' => [
            'error' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
            'trace' => $e->getTraceAsString()
        ]
    ];
    error_log('Error in exam_actions.php: ' . $e->getMessage());
}

// Clear any output that might have been generated
while (ob_get_level()) {
    ob_end_clean();
}

// Send JSON response
echo json_encode($response);
exit;

// Helper function to calculate grade
function calculateGrade($marks, $total_marks, $grading_system) {
    $percentage = ($marks / $total_marks) * 100;
    
    switch ($grading_system) {
        case 'letter':
            if ($percentage >= 90) return 'A+';
            if ($percentage >= 80) return 'A';
            if ($percentage >= 70) return 'B';
            if ($percentage >= 60) return 'C';
            if ($percentage >= 50) return 'D';
            return 'F';
            
        case 'gpa':
            if ($percentage >= 90) return '4.0';
            if ($percentage >= 80) return '3.7';
            if ($percentage >= 70) return '3.0';
            if ($percentage >= 60) return '2.0';
            if ($percentage >= 50) return '1.0';
            return '0.0';
            
        case 'percentage':
        default:
            return number_format($percentage, 1) . '%';
    }
} 