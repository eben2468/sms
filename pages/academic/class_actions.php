<?php
// Start output buffering before anything else
ob_start();

require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../includes/db.php';

header('Content-Type: application/json');

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 0); // Don't display errors in the output

// Log the incoming request
error_log('Received request: ' . json_encode($_POST));

// Initialize response array
$response = ['success' => false, 'message' => 'Invalid action'];

try {
    $action = $_POST['action'] ?? $_GET['action'] ?? '';
    error_log('Action: ' . $action);

    switch ($action) {
        case 'add':
            // Get and sanitize input
            $class_name = trim($_POST['class_name'] ?? '');
            $section = trim($_POST['section'] ?? '');
            $teacher_id = intval($_POST['teacher_id'] ?? 0);
            $academic_session = trim($_POST['academic_session'] ?? '');
            $stream = trim($_POST['stream'] ?? '');

            // Log the received data
            error_log('Received data for add action: ' . json_encode([
                'class_name' => $class_name,
                'section' => $section,
                'teacher_id' => $teacher_id,
                'academic_session' => $academic_session,
                'stream' => $stream
            ]));

            // Validate required fields
            if (empty($class_name) || empty($section) || empty($teacher_id) || empty($academic_session)) {
                throw new Exception('All required fields must be filled out. Please check all fields and try again.');
            }

            // Validate teacher exists
            $teacher_check = $conn->prepare("SELECT id FROM teachers WHERE id = ?");
            if (!$teacher_check) {
                throw new Exception('Database error while checking teacher: ' . $conn->error);
            }
            $teacher_check->bind_param("i", $teacher_id);
            $teacher_check->execute();
            if ($teacher_check->get_result()->num_rows === 0) {
                throw new Exception('Selected teacher does not exist.');
            }

            // Check if class already exists
            $check_stmt = $conn->prepare("SELECT id FROM classes WHERE name = ? AND section = ? AND academic_session = ?");
            if (!$check_stmt) {
                throw new Exception('Database error while checking class existence: ' . $conn->error);
            }

            $check_stmt->bind_param("sss", $class_name, $section, $academic_session);
            if (!$check_stmt->execute()) {
                throw new Exception('Error checking class existence: ' . $check_stmt->error);
            }
            $result = $check_stmt->get_result();

            if ($result->num_rows > 0) {
                throw new Exception('A class with this name, section, and academic session already exists.');
            }

            // Begin transaction
            $conn->begin_transaction();

            try {
                // Insert new class
                $stmt = $conn->prepare("INSERT INTO classes (name, section, teacher_id, academic_session, stream) VALUES (?, ?, ?, ?, ?)");
                if (!$stmt) {
                    throw new Exception('Database error while preparing insert: ' . $conn->error);
                }

                $stmt->bind_param("ssiss", $class_name, $section, $teacher_id, $academic_session, $stream);
                
                if (!$stmt->execute()) {
                    throw new Exception('Failed to add class: ' . $stmt->error);
                }

                // Commit transaction
                $conn->commit();

                $response = [
                    'success' => true,
                    'message' => 'Class added successfully',
                    'id' => $stmt->insert_id
                ];
            } catch (Exception $e) {
                $conn->rollback();
                throw $e;
            }
            break;

        case 'edit':
            $id = intval($_POST['class_id'] ?? 0);
            $class_name = trim($_POST['class_name'] ?? '');
            $section = trim($_POST['section'] ?? '');
            $teacher_id = intval($_POST['teacher_id'] ?? 0);
            $academic_session = trim($_POST['academic_session'] ?? '');
            $stream = trim($_POST['stream'] ?? '');

            if (!$id || empty($class_name) || empty($section) || empty($teacher_id) || empty($academic_session)) {
                throw new Exception('All required fields must be filled out.');
            }

            // Check if another class exists with same details (excluding current class)
            $check_stmt = $conn->prepare("SELECT id FROM classes WHERE name = ? AND section = ? AND academic_session = ? AND id != ?");
            if (!$check_stmt) {
                throw new Exception('Database error: ' . $conn->error);
            }

            $check_stmt->bind_param("sssi", $class_name, $section, $academic_session, $id);
            $check_stmt->execute();
            $result = $check_stmt->get_result();

            if ($result->num_rows > 0) {
                throw new Exception('Another class with this name, section, and academic session already exists.');
            }

            // Update class
            $stmt = $conn->prepare("UPDATE classes SET name = ?, section = ?, teacher_id = ?, academic_session = ?, stream = ? WHERE id = ?");
            if (!$stmt) {
                throw new Exception('Database error: ' . $conn->error);
            }

            $stmt->bind_param("ssissi", $class_name, $section, $teacher_id, $academic_session, $stream, $id);
            
            if (!$stmt->execute()) {
                throw new Exception('Failed to update class: ' . $stmt->error);
            }

            $response = [
                'success' => true,
                'message' => 'Class updated successfully'
            ];
            break;

        case 'delete':
            $id = intval($_GET['id'] ?? 0);

            if (!$id) {
                throw new Exception('Invalid class ID.');
            }

            // Check if class has any dependencies
            $check_stmt = $conn->prepare("SELECT COUNT(*) as count FROM students WHERE class_id = ?");
            if (!$check_stmt) {
                throw new Exception('Database error: ' . $conn->error);
            }

            $check_stmt->bind_param("i", $id);
            $check_stmt->execute();
            $result = $check_stmt->get_result();
            $row = $result->fetch_assoc();

            if ($row['count'] > 0) {
                throw new Exception('Cannot delete class: There are students assigned to this class.');
            }

            // Delete class
            $stmt = $conn->prepare("DELETE FROM classes WHERE id = ?");
            if (!$stmt) {
                throw new Exception('Database error: ' . $conn->error);
            }

            $stmt->bind_param("i", $id);
            
            if (!$stmt->execute()) {
                throw new Exception('Failed to delete class: ' . $stmt->error);
            }

            $response = [
                'success' => true,
                'message' => 'Class deleted successfully'
            ];
            break;

        case 'get':
            $id = intval($_GET['id'] ?? 0);

            if (!$id) {
                throw new Exception('Invalid class ID.');
            }

            $stmt = $conn->prepare("SELECT * FROM classes WHERE id = ?");
            if (!$stmt) {
                throw new Exception('Database error: ' . $conn->error);
            }

            $stmt->bind_param("i", $id);
            
            if (!$stmt->execute()) {
                throw new Exception('Failed to get class: ' . $stmt->error);
            }

            $result = $stmt->get_result();
            
            if ($class = $result->fetch_assoc()) {
                $response = [
                    'success' => true,
                    'class' => $class
                ];
            } else {
                throw new Exception('Class not found.');
            }
            break;

        case 'get_timetable':
            $class_id = $_GET['class_id'] ?? '';

            if (empty($class_id)) {
                $response['message'] = 'Class ID is required';
                break;
            }

            $query = "SELECT t.*, s.name as subject_name, u.name as teacher_name 
                     FROM timetable t
                     JOIN subjects s ON t.subject_id = s.id
                     JOIN teachers tc ON s.teacher_id = tc.id
                     JOIN users u ON tc.user_id = u.id
                     WHERE t.class_id = ?
                     ORDER BY t.day, t.period";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("i", $class_id);
            $stmt->execute();
            $result = $stmt->get_result();
            
            $timetable = [];
            while ($row = $result->fetch_assoc()) {
                $timetable[] = $row;
            }

            $response = [
                'success' => true,
                'data' => $timetable
            ];
            break;

        case 'save_timetable':
            $class_id = $_POST['class_id'] ?? '';
            $timetable_data = $_POST['timetable'] ?? [];

            if (empty($class_id) || empty($timetable_data)) {
                $response['message'] = 'Required data is missing';
                break;
            }

            // Start transaction
            $conn->begin_transaction();

            try {
                // Delete existing timetable for this class
                $query = "DELETE FROM timetable WHERE class_id = ?";
                $stmt = $conn->prepare($query);
                $stmt->bind_param("i", $class_id);
                $stmt->execute();

                // Insert new timetable entries
                $query = "INSERT INTO timetable (class_id, subject_id, day, period) VALUES (?, ?, ?, ?)";
                $stmt = $conn->prepare($query);

                foreach ($timetable_data as $entry) {
                    $stmt->bind_param("iiii", $class_id, $entry['subject_id'], $entry['day'], $entry['period']);
                    $stmt->execute();
                }

                $conn->commit();
                $response = [
                    'success' => true,
                    'message' => 'Timetable saved successfully'
                ];
            } catch (Exception $e) {
                $conn->rollback();
                $response['message'] = 'Failed to save timetable: ' . $e->getMessage();
            }
            break;

        default:
            throw new Exception('Invalid action specified.');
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
    error_log('Error in class_actions.php: ' . $e->getMessage());
}

// Clear any output that might have been generated
while (ob_get_level()) {
    ob_end_clean();
}

// Send JSON response
echo json_encode($response);
exit; 