<?php
// No need to require config and functions as they are already included in index.php

// Check if user has permission to access this page
$userRole = getUserRole();
if ($userRole !== 'super_admin' && $userRole !== 'admin') {
    setFlashMessage('You do not have permission to access this page.', 'danger');
    header('Location: index.php?page=dashboard');
    exit;
}

$pageTitle = "Student Admission";

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate required fields
    $required_fields = [
        'first_name', 'last_name', 'email', 'class_id', 'admission_date',
        'gender', 'date_of_birth', 'parent_name', 'parent_phone'
    ];
    
    $errors = [];
    foreach ($required_fields as $field) {
        if (empty($_POST[$field])) {
            $errors[] = ucwords(str_replace('_', ' ', $field)) . ' is required';
        }
    }
    
    // Validate email format
    if (!empty($_POST['email']) && !filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email format';
    }
    
    // Validate date fields
    $date_fields = ['admission_date', 'date_of_birth'];
    foreach ($date_fields as $field) {
        if (!empty($_POST[$field])) {
            $date = date_create_from_format('Y-m-d', $_POST[$field]);
            if (!$date || $date->format('Y-m-d') !== $_POST[$field]) {
                $errors[] = 'Invalid ' . ucwords(str_replace('_', ' ', $field));
            }
        }
    }
    
    if (empty($errors)) {
        try {
            // Start transaction
            $conn->beginTransaction();
            
            // Generate admission number
            $year = date('Y');
            $stmt = $conn->prepare("SELECT MAX(CAST(SUBSTRING(admission_number, 9) AS UNSIGNED)) as max_num FROM students WHERE admission_number LIKE ?");
            $stmt->execute([$year . '%']);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            $next_num = ($result['max_num'] ?? 0) + 1;
            $admission_number = $year . str_pad($next_num, 4, '0', STR_PAD_LEFT);
            
            // Generate random password
            $password = bin2hex(random_bytes(8));
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // Create user account
            $stmt = $conn->prepare("INSERT INTO users (name, email, password, role, status) VALUES (?, ?, ?, 'student', 'active')");
            $name = $_POST['first_name'] . ' ' . $_POST['last_name'];
            $stmt->execute([$name, $_POST['email'], $hashed_password]);
            $user_id = $conn->lastInsertId();
            
            // Insert student record
            $stmt = $conn->prepare("
                INSERT INTO students (
                    user_id, admission_number, class_id, first_name, last_name,
                    gender, date_of_birth, blood_group, religion, nationality,
                    address, phone, parent_name, parent_phone, parent_email,
                    parent_occupation, emergency_contact, admission_date, previous_school,
                    previous_grade, medical_conditions, created_at
                ) VALUES (
                    ?, ?, ?, ?, ?, 
                    ?, ?, ?, ?, ?,
                    ?, ?, ?, ?, ?,
                    ?, ?, ?, ?, 
                    ?, ?, NOW()
                )
            ");
            
            $stmt->execute([
                $user_id, $admission_number, $_POST['class_id'], $_POST['first_name'], $_POST['last_name'],
                $_POST['gender'], $_POST['date_of_birth'], $_POST['blood_group'] ?? null, $_POST['religion'] ?? null, $_POST['nationality'] ?? null,
                $_POST['address'] ?? null, $_POST['phone'] ?? null, $_POST['parent_name'], $_POST['parent_phone'], $_POST['parent_email'] ?? null,
                $_POST['parent_occupation'] ?? null, $_POST['emergency_contact'] ?? null, $_POST['admission_date'], $_POST['previous_school'] ?? null,
                $_POST['previous_grade'] ?? null, $_POST['medical_conditions'] ?? null
            ]);
            
            $student_id = $conn->lastInsertId();
            
            // Handle document uploads
            $upload_dir = __DIR__ . '/../../uploads/student_documents/' . $admission_number;
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $allowed_types = ['jpg', 'jpeg', 'png', 'pdf'];
            $document_types = ['photo', 'birth_certificate', 'previous_tc', 'previous_marksheet'];
            
            foreach ($document_types as $doc_type) {
                if (isset($_FILES[$doc_type]) && $_FILES[$doc_type]['error'] === UPLOAD_ERR_OK) {
                    $file = $_FILES[$doc_type];
                    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                    
                    if (in_array($ext, $allowed_types)) {
                        $filename = $doc_type . '_' . $admission_number . '.' . $ext;
                        $filepath = $upload_dir . '/' . $filename;
                        
                        if (move_uploaded_file($file['tmp_name'], $filepath)) {
                            $stmt = $conn->prepare("INSERT INTO student_documents (student_id, document_type, file_name, uploaded_at) VALUES (?, ?, ?, NOW())");
                            $stmt->execute([$student_id, $doc_type, $filename]);
                        }
                    }
                }
            }
            
            // Commit transaction
            $conn->commit();
            
            // Set success message
            setFlashMessage('Student admitted successfully. Admission Number: ' . $admission_number . ', Password: ' . $password, 'success');
            
            // Redirect to student list
            header('Location: ' . SITE_URL . '/index.php?page=student/list');
            exit;
            
        } catch (PDOException $e) {
            // Rollback transaction on error
            $conn->rollBack();
            $errors[] = 'Failed to process admission: ' . $e->getMessage();
        }
    }
}

// Get all classes
try {
    $stmt = $conn->query("SELECT id, name, section FROM classes ORDER BY name, section");
    $classes = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $classes = [];
    setFlashMessage('Failed to fetch classes: ' . $e->getMessage(), 'danger');
}
?>

<div class="container mx-auto">
    <!-- Page header -->
    <div class="flex flex-col md:flex-row items-center justify-between mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Student Admission</h1>
            <p class="text-gray-600 mt-1">Register a new student in the system</p>
        </div>
        <div class="mt-4 md:mt-0">
            <a href="<?php echo SITE_URL; ?>/index.php?page=student/list" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i> Back to Student List
            </a>
        </div>
    </div>
    
    <?php
    if (!empty($errors)) {
        echo '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">';
        echo '<ul class="list-disc list-inside">';
        foreach ($errors as $error) {
            echo '<li>' . htmlspecialchars($error) . '</li>';
        }
        echo '</ul>';
        echo '</div>';
    }
    
    echo displayFlashMessage();
    ?>
    
    <!-- Admission Form -->
    <div class="card">
        <div class="card-header">
            <h2 class="text-lg font-semibold">Student Admission Form</h2>
        </div>
        <div class="card-body">
            <form method="POST" action="" enctype="multipart/form-data" class="space-y-6">
                <!-- Form Sections -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Student Information -->
                    <div class="lg:col-span-2 space-y-6">
                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                            <h3 class="text-lg font-medium text-gray-800 mb-4">Student Information</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="form-group">
                                    <label for="first_name" class="form-label">First Name <span class="text-red-500">*</span></label>
                                    <input type="text" id="first_name" name="first_name" class="form-control" required value="<?php echo $_POST['first_name'] ?? ''; ?>">
                                </div>
                                
                                <div class="form-group">
                                    <label for="last_name" class="form-label">Last Name <span class="text-red-500">*</span></label>
                                    <input type="text" id="last_name" name="last_name" class="form-control" required value="<?php echo $_POST['last_name'] ?? ''; ?>">
                                </div>
                                
                                <div class="form-group">
                                    <label for="gender" class="form-label">Gender <span class="text-red-500">*</span></label>
                                    <select id="gender" name="gender" class="form-control" required>
                                        <option value="">Select Gender</option>
                                        <option value="Male" <?php echo isset($_POST['gender']) && $_POST['gender'] === 'Male' ? 'selected' : ''; ?>>Male</option>
                                        <option value="Female" <?php echo isset($_POST['gender']) && $_POST['gender'] === 'Female' ? 'selected' : ''; ?>>Female</option>
                                        <option value="Other" <?php echo isset($_POST['gender']) && $_POST['gender'] === 'Other' ? 'selected' : ''; ?>>Other</option>
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label for="date_of_birth" class="form-label">Date of Birth <span class="text-red-500">*</span></label>
                                    <input type="date" id="date_of_birth" name="date_of_birth" class="form-control" required value="<?php echo $_POST['date_of_birth'] ?? ''; ?>">
                                </div>
                                
                                <div class="form-group">
                                    <label for="admission_number" class="form-label">Admission Number <span class="text-red-500">*</span></label>
                                    <input type="text" id="admission_number" name="admission_number" class="form-control" required value="<?php echo $_POST['admission_number'] ?? ''; ?>">
                                </div>
                                
                                <div class="form-group">
                                    <label for="roll_number" class="form-label">Roll Number</label>
                                    <input type="text" id="roll_number" name="roll_number" class="form-control" value="<?php echo $_POST['roll_number'] ?? ''; ?>">
                                </div>
                                
                                <div class="form-group">
                                    <label for="class_id" class="form-label">Class <span class="text-red-500">*</span></label>
                                    <select id="class_id" name="class_id" class="form-control" required>
                                        <option value="">Select Class</option>
                                        <?php foreach ($classes as $class): ?>
                                        <option value="<?php echo $class['id']; ?>" <?php echo isset($_POST['class_id']) && $_POST['class_id'] == $class['id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($class['name'] . ' - ' . $class['section']); ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label for="admission_date" class="form-label">Admission Date <span class="text-red-500">*</span></label>
                                    <input type="date" id="admission_date" name="admission_date" class="form-control" required value="<?php echo $_POST['admission_date'] ?? date('Y-m-d'); ?>">
                                </div>
                                
                                <div class="form-group">
                                    <label for="blood_group" class="form-label">Blood Group</label>
                                    <select id="blood_group" name="blood_group" class="form-control">
                                        <option value="">Select Blood Group</option>
                                        <?php
                                        $blood_groups = ['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'];
                                        foreach ($blood_groups as $bg):
                                        ?>
                                        <option value="<?php echo $bg; ?>" <?php echo isset($_POST['blood_group']) && $_POST['blood_group'] === $bg ? 'selected' : ''; ?>><?php echo $bg; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label for="religion" class="form-label">Religion</label>
                                    <input type="text" id="religion" name="religion" class="form-control" value="<?php echo $_POST['religion'] ?? ''; ?>">
                                </div>
                            </div>
                        </div>
                        
                        <!-- Contact Information -->
                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                            <h3 class="text-lg font-medium text-gray-800 mb-4">Contact Information</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="form-group">
                                    <label for="email" class="form-label">Email <span class="text-red-500">*</span></label>
                                    <input type="email" id="email" name="email" class="form-control" required value="<?php echo $_POST['email'] ?? ''; ?>">
                                </div>
                                
                                <div class="form-group">
                                    <label for="phone" class="form-label">Phone Number</label>
                                    <input type="tel" id="phone" name="phone" class="form-control" value="<?php echo $_POST['phone'] ?? ''; ?>">
                                </div>
                                
                                <div class="form-group md:col-span-2">
                                    <label for="address" class="form-label">Address <span class="text-red-500">*</span></label>
                                    <textarea id="address" name="address" class="form-control" rows="2" required><?php echo $_POST['address'] ?? ''; ?></textarea>
                                </div>
                                
                                <div class="form-group">
                                    <label for="city" class="form-label">City <span class="text-red-500">*</span></label>
                                    <input type="text" id="city" name="city" class="form-control" required value="<?php echo $_POST['city'] ?? ''; ?>">
                                </div>
                                
                                <div class="form-group">
                                    <label for="state" class="form-label">State/Province <span class="text-red-500">*</span></label>
                                    <input type="text" id="state" name="state" class="form-control" required value="<?php echo $_POST['state'] ?? ''; ?>">
                                </div>
                                
                                <div class="form-group">
                                    <label for="postal_code" class="form-label">Postal/ZIP Code</label>
                                    <input type="text" id="postal_code" name="postal_code" class="form-control" value="<?php echo $_POST['postal_code'] ?? ''; ?>">
                                </div>
                                
                                <div class="form-group">
                                    <label for="country" class="form-label">Country <span class="text-red-500">*</span></label>
                                    <input type="text" id="country" name="country" class="form-control" required value="<?php echo $_POST['country'] ?? ''; ?>">
                                </div>
                            </div>
                        </div>
                        
                        <!-- Parent/Guardian Information -->
                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                            <h3 class="text-lg font-medium text-gray-800 mb-4">Parent/Guardian Information</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="form-group">
                                    <label for="father_name" class="form-label">Father's Name</label>
                                    <input type="text" id="father_name" name="father_name" class="form-control" value="<?php echo $_POST['father_name'] ?? ''; ?>">
                                </div>
                                
                                <div class="form-group">
                                    <label for="father_occupation" class="form-label">Father's Occupation</label>
                                    <input type="text" id="father_occupation" name="father_occupation" class="form-control" value="<?php echo $_POST['father_occupation'] ?? ''; ?>">
                                </div>
                                
                                <div class="form-group">
                                    <label for="father_phone" class="form-label">Father's Phone</label>
                                    <input type="tel" id="father_phone" name="father_phone" class="form-control" value="<?php echo $_POST['father_phone'] ?? ''; ?>">
                                </div>
                                
                                <div class="form-group">
                                    <label for="father_email" class="form-label">Father's Email</label>
                                    <input type="email" id="father_email" name="father_email" class="form-control" value="<?php echo $_POST['father_email'] ?? ''; ?>">
                                </div>
                                
                                <div class="form-group">
                                    <label for="mother_name" class="form-label">Mother's Name</label>
                                    <input type="text" id="mother_name" name="mother_name" class="form-control" value="<?php echo $_POST['mother_name'] ?? ''; ?>">
                                </div>
                                
                                <div class="form-group">
                                    <label for="mother_occupation" class="form-label">Mother's Occupation</label>
                                    <input type="text" id="mother_occupation" name="mother_occupation" class="form-control" value="<?php echo $_POST['mother_occupation'] ?? ''; ?>">
                                </div>
                                
                                <div class="form-group">
                                    <label for="mother_phone" class="form-label">Mother's Phone</label>
                                    <input type="tel" id="mother_phone" name="mother_phone" class="form-control" value="<?php echo $_POST['mother_phone'] ?? ''; ?>">
                                </div>
                                
                                <div class="form-group">
                                    <label for="mother_email" class="form-label">Mother's Email</label>
                                    <input type="email" id="mother_email" name="mother_email" class="form-control" value="<?php echo $_POST['mother_email'] ?? ''; ?>">
                                </div>
                                
                                <div class="form-group">
                                    <label for="guardian_name" class="form-label">Guardian's Name (If applicable)</label>
                                    <input type="text" id="guardian_name" name="guardian_name" class="form-control" value="<?php echo $_POST['guardian_name'] ?? ''; ?>">
                                </div>
                                
                                <div class="form-group">
                                    <label for="guardian_relationship" class="form-label">Relationship with Student</label>
                                    <input type="text" id="guardian_relationship" name="guardian_relationship" class="form-control" value="<?php echo $_POST['guardian_relationship'] ?? ''; ?>">
                                </div>
                                
                                <div class="form-group">
                                    <label for="guardian_phone" class="form-label">Guardian's Phone</label>
                                    <input type="tel" id="guardian_phone" name="guardian_phone" class="form-control" value="<?php echo $_POST['guardian_phone'] ?? ''; ?>">
                                </div>
                                
                                <div class="form-group">
                                    <label for="guardian_email" class="form-label">Guardian's Email</label>
                                    <input type="email" id="guardian_email" name="guardian_email" class="form-control" value="<?php echo $_POST['guardian_email'] ?? ''; ?>">
                                </div>
                            </div>
                        </div>
                        
                        <!-- Academic Information -->
                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                            <h3 class="text-lg font-medium text-gray-800 mb-4">Academic Information</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="form-group">
                                    <label for="previous_school" class="form-label">Previous School</label>
                                    <input type="text" id="previous_school" name="previous_school" class="form-control" value="<?php echo $_POST['previous_school'] ?? ''; ?>">
                                </div>
                                
                                <div class="form-group">
                                    <label for="previous_class" class="form-label">Previous Class/Grade</label>
                                    <input type="text" id="previous_class" name="previous_class" class="form-control" value="<?php echo $_POST['previous_class'] ?? ''; ?>">
                                </div>
                                
                                <div class="form-group">
                                    <label for="transfer_certificate" class="form-label">Transfer Certificate</label>
                                    <input type="file" id="transfer_certificate" name="transfer_certificate" class="form-control">
                                </div>
                                
                                <div class="form-group">
                                    <label for="marksheet" class="form-label">Previous Marksheet</label>
                                    <input type="file" id="marksheet" name="marksheet" class="form-control">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Photo and Documents -->
                    <div class="space-y-6">
                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                            <h3 class="text-lg font-medium text-gray-800 mb-4">Photo & Documents</h3>
                            
                            <div class="space-y-4">
                                <div class="form-group">
                                    <label for="student_photo" class="form-label">Student Photo</label>
                                    <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md">
                                        <div class="space-y-1 text-center">
                                            <div class="flex flex-col items-center">
                                                <div id="photo_preview" class="hidden mb-3">
                                                    <img src="#" alt="Preview" class="h-32 w-32 object-cover rounded-full">
                                                </div>
                                                <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                                </svg>
                                            </div>
                                            <div class="flex text-sm text-gray-600">
                                                <label for="student_photo" class="relative cursor-pointer bg-white rounded-md font-medium text-indigo-600 hover:text-indigo-500 focus-within:outline-none">
                                                    <span>Upload a photo</span>
                                                    <input id="student_photo" name="student_photo" type="file" class="sr-only" accept="image/*">
                                                </label>
                                                <p class="pl-1">or drag and drop</p>
                                            </div>
                                            <p class="text-xs text-gray-500">PNG, JPG, GIF up to 2MB</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label for="birth_certificate" class="form-label">Birth Certificate</label>
                                    <input type="file" id="birth_certificate" name="birth_certificate" class="form-control">
                                </div>
                                
                                <div class="form-group">
                                    <label for="id_proof" class="form-label">ID Proof</label>
                                    <input type="file" id="id_proof" name="id_proof" class="form-control">
                                </div>
                                
                                <div class="form-group">
                                    <label for="medical_records" class="form-label">Medical Records (if any)</label>
                                    <input type="file" id="medical_records" name="medical_records" class="form-control">
                                </div>
                            </div>
                        </div>
                        
                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                            <h3 class="text-lg font-medium text-gray-800 mb-4">Additional Information</h3>
                            
                            <div class="space-y-4">
                                <div class="form-group">
                                    <label for="medical_conditions" class="form-label">Medical Conditions (if any)</label>
                                    <textarea id="medical_conditions" name="medical_conditions" class="form-control" rows="2"><?php echo $_POST['medical_conditions'] ?? ''; ?></textarea>
                                </div>
                                
                                <div class="form-group">
                                    <label for="allergies" class="form-label">Allergies (if any)</label>
                                    <textarea id="allergies" name="allergies" class="form-control" rows="2"><?php echo $_POST['allergies'] ?? ''; ?></textarea>
                                </div>
                                
                                <div class="form-group">
                                    <label for="remarks" class="form-label">Remarks</label>
                                    <textarea id="remarks" name="remarks" class="form-control" rows="3"><?php echo $_POST['remarks'] ?? ''; ?></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Form Actions -->
                <div class="flex justify-end space-x-3 pt-4 border-t">
                    <button type="reset" class="btn btn-secondary">
                        <i class="fas fa-redo mr-2"></i> Reset
                    </button>
                    <button type="submit" name="submit_admission" class="btn btn-primary">
                        <i class="fas fa-save mr-2"></i> Submit Admission
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Photo preview
    const photoInput = document.getElementById('student_photo');
    const photoPreview = document.getElementById('photo_preview');
    const photoPreviewImg = photoPreview.querySelector('img');
    const photoPlaceholder = document.querySelector('svg.mx-auto');
    
    photoInput.addEventListener('change', function() {
        if (this.files && this.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                photoPreviewImg.src = e.target.result;
                photoPreview.classList.remove('hidden');
                photoPlaceholder.classList.add('hidden');
            };
            
            reader.readAsDataURL(this.files[0]);
        } else {
            photoPreview.classList.add('hidden');
            photoPlaceholder.classList.remove('hidden');
        }
    });
    
    // Form validation
    const form = document.querySelector('form');
    form.addEventListener('submit', function(event) {
        const requiredFields = form.querySelectorAll('[required]');
        let isValid = true;
        
        requiredFields.forEach(field => {
            if (!field.value) {
                field.classList.add('border-red-500');
                isValid = false;
            } else {
                field.classList.remove('border-red-500');
            }
        });
        
        if (!isValid) {
            event.preventDefault();
            alert('Please fill in all required fields marked with *');
        }
    });
});
</script> 