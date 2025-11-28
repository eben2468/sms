<?php
require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../includes/db.php';

header('Content-Type: application/json');

$action = $_POST['action'] ?? '';
$response = ['success' => false, 'message' => 'Invalid action'];

switch ($action) {
    case 'add':
        $subject_name = $_POST['subject_name'] ?? '';
        $class_id = $_POST['class_id'] ?? '';
        $prerequisites = $_POST['prerequisites'] ?? '';
        $description = $_POST['description'] ?? '';

        if (empty($subject_name) || empty($class_id)) {
            $response['message'] = 'Required fields are missing';
            break;
        }

        // Handle file upload for course materials
        $materials_path = '';
        if (isset($_FILES['course_materials']) && $_FILES['course_materials']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = '../../uploads/course_materials/';
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $file_name = time() . '_' . $_FILES['course_materials']['name'];
            $target_path = $upload_dir . $file_name;
            
            if (move_uploaded_file($_FILES['course_materials']['tmp_name'], $target_path)) {
                $materials_path = 'uploads/course_materials/' . $file_name;
            }
        }

        $query = "INSERT INTO curriculum (subject_name, class_id, prerequisites, description, materials_path) 
                 VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("sisss", $subject_name, $class_id, $prerequisites, $description, $materials_path);
        
        if ($stmt->execute()) {
            $response = [
                'success' => true,
                'message' => 'Curriculum added successfully',
                'id' => $stmt->insert_id
            ];
        } else {
            $response['message'] = 'Failed to add curriculum';
        }
        break;

    case 'edit':
        $id = $_POST['id'] ?? '';
        $subject_name = $_POST['subject_name'] ?? '';
        $class_id = $_POST['class_id'] ?? '';
        $prerequisites = $_POST['prerequisites'] ?? '';
        $description = $_POST['description'] ?? '';

        if (empty($id) || empty($subject_name) || empty($class_id)) {
            $response['message'] = 'Required fields are missing';
            break;
        }

        // Handle file upload for course materials
        $materials_path = '';
        if (isset($_FILES['course_materials']) && $_FILES['course_materials']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = '../../uploads/course_materials/';
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $file_name = time() . '_' . $_FILES['course_materials']['name'];
            $target_path = $upload_dir . $file_name;
            
            if (move_uploaded_file($_FILES['course_materials']['tmp_name'], $target_path)) {
                $materials_path = 'uploads/course_materials/' . $file_name;
                
                // Update materials path in query
                $query = "UPDATE curriculum 
                         SET subject_name = ?, class_id = ?, prerequisites = ?, description = ?, materials_path = ? 
                         WHERE id = ?";
                $stmt = $conn->prepare($query);
                $stmt->bind_param("sisssi", $subject_name, $class_id, $prerequisites, $description, $materials_path, $id);
            }
        } else {
            // Update without changing materials path
            $query = "UPDATE curriculum 
                     SET subject_name = ?, class_id = ?, prerequisites = ?, description = ? 
                     WHERE id = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("sissi", $subject_name, $class_id, $prerequisites, $description, $id);
        }
        
        if ($stmt->execute()) {
            $response = [
                'success' => true,
                'message' => 'Curriculum updated successfully'
            ];
        } else {
            $response['message'] = 'Failed to update curriculum';
        }
        break;

    case 'delete':
        $id = $_POST['id'] ?? '';

        if (empty($id)) {
            $response['message'] = 'ID is required';
            break;
        }

        // Get materials path before deleting
        $query = "SELECT materials_path FROM curriculum WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        // Delete the file if it exists
        if (!empty($row['materials_path'])) {
            $file_path = '../../' . $row['materials_path'];
            if (file_exists($file_path)) {
                unlink($file_path);
            }
        }

        // Delete the record
        $query = "DELETE FROM curriculum WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            $response = [
                'success' => true,
                'message' => 'Curriculum deleted successfully'
            ];
        } else {
            $response['message'] = 'Failed to delete curriculum';
        }
        break;

    case 'get':
        $id = $_GET['id'] ?? '';

        if (empty($id)) {
            $response['message'] = 'ID is required';
            break;
        }

        $query = "SELECT c.*, cl.name as class_name 
                 FROM curriculum c 
                 JOIN classes cl ON c.class_id = cl.id 
                 WHERE c.id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($row = $result->fetch_assoc()) {
            $response = [
                'success' => true,
                'data' => $row
            ];
        } else {
            $response['message'] = 'Curriculum not found';
        }
        break;
}

echo json_encode($response); 