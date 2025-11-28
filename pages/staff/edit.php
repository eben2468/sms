<?php
// Set page title
$pageTitle = "Edit Staff";

// Check user permission
if (!hasPermission('edit_staff')) {
    setFlashMessage('You do not have permission to access this page.', 'danger');
    header('Location: index.php?page=dashboard');
    exit;
}

// Get staff ID from URL
$staff_id = isset($_GET['id']) ? $_GET['id'] : null;

if (!$staff_id) {
    setFlashMessage('Staff ID is required.', 'danger');
    header('Location: index.php?page=staff/list');
    exit;
}

// In a real application, this would be fetched from the database
// For demo purposes, we're using a static array
$staffMembers = [
    1 => [
        'id' => 1,
        'staff_id' => 'STAFF001',
        'name' => 'John Doe',
        'email' => 'john.doe@school.com',
        'phone' => '+1234567890',
        'designation' => 'Principal',
        'department' => 'Administration',
        'joining_date' => '2018-07-15',
        'address' => '123 Main St, Anytown, State 12345',
        'qualification' => 'Ph.D. in Education Administration',
        'experience' => '15 years',
        'bio' => 'Dr. John Doe has been serving as the Principal of our school for the past 5 years. He has extensive experience in educational leadership and administration. Under his guidance, the school has achieved numerous accolades and maintained high academic standards.',
        'status' => 'active',
        'photo' => null,
        'emergency_contact' => [
            'name' => 'Jane Doe',
            'relation' => 'Spouse',
            'phone' => '+1234567899'
        ]
    ],
    3 => [
        'id' => 3,
        'staff_id' => 'STAFF003',
        'name' => 'Robert Johnson',
        'email' => 'robert.johnson@school.com',
        'phone' => '+1234567892',
        'designation' => 'Senior Teacher',
        'department' => 'Science',
        'joining_date' => '2019-06-22',
        'address' => '456 Oak Ave, Anytown, State 12345',
        'qualification' => 'M.Sc. in Physics',
        'experience' => '10 years',
        'bio' => 'Robert Johnson is a dedicated science teacher with expertise in physics and chemistry. He is known for his innovative teaching methods and has been instrumental in developing the school\'s science curriculum.',
        'status' => 'active',
        'photo' => null,
        'emergency_contact' => [
            'name' => 'Sarah Johnson',
            'relation' => 'Spouse',
            'phone' => '+1234567895'
        ]
    ]
];

// Get staff details
if (!isset($staffMembers[$staff_id])) {
    setFlashMessage('Staff not found.', 'danger');
    header('Location: index.php?page=staff/list');
    exit;
}

$staff = $staffMembers[$staff_id];

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // In a real application, this would validate and update the database
    
    // Validate required fields
    $requiredFields = ['name', 'email', 'phone', 'designation', 'department', 'joining_date'];
    $errors = [];
    
    foreach ($requiredFields as $field) {
        if (empty($_POST[$field])) {
            $errors[] = ucfirst(str_replace('_', ' ', $field)) . ' is required.';
        }
    }
    
    // Validate email
    if (!empty($_POST['email']) && !filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    
    // If no errors, process the form
    if (empty($errors)) {
        // Handle photo upload
        $photoName = $staff['photo']; // Keep existing photo by default
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
            if (in_array($_FILES['photo']['type'], $allowedTypes)) {
                $photoName = $staff['staff_id'] . '_' . time() . '.' . pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
                $uploadPath = '../../uploads/staff/';
                
                // In a real application, ensure directory exists and is writable
                // move_uploaded_file($_FILES['photo']['tmp_name'], $uploadPath . $photoName);
            } else {
                $errors[] = 'Invalid file type. Please upload a JPG, PNG, or GIF image.';
            }
        }
        
        if (empty($errors)) {
            // In a real application, update database
            // $stmt = $conn->prepare("UPDATE staff SET name = ?, email = ?, ... WHERE id = ?");
            // $stmt->execute([$_POST['name'], $_POST['email'], ..., $staff_id]);
            
            setFlashMessage('Staff member updated successfully.', 'success');
            header('Location: index.php?page=staff/profile&id=' . $staff_id);
            exit;
        }
    }
}

// Get departments for dropdown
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

// Get designations for dropdown
$designations = [
    'Principal',
    'Vice Principal',
    'Senior Teacher',
    'Teacher',
    'Lab Assistant',
    'Librarian',
    'Administrative Staff',
    'Accountant'
];
?>

<div class="container mx-auto py-6">
    <!-- Page header -->
    <div class="flex flex-col md:flex-row items-start md:items-center justify-between mb-6">
        <div>
            <div class="flex items-center">
                <a href="<?php echo SITE_URL; ?>/index.php?page=staff/profile&id=<?php echo $staff_id; ?>" class="mr-4 text-gray-500 hover:text-indigo-600">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <h1 class="text-3xl font-bold text-gray-800">Edit Staff</h1>
            </div>
            <p class="text-gray-600 mt-1">Update information for <?php echo htmlspecialchars($staff['name']); ?></p>
        </div>
    </div>

    <!-- Display errors if any -->
    <?php if (!empty($errors)): ?>
    <div class="mb-6">
        <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-4" role="alert">
            <p class="font-bold">Please fix the following errors:</p>
            <ul class="mt-2 ml-4 list-disc">
                <?php foreach ($errors as $error): ?>
                <li><?php echo $error; ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
    <?php endif; ?>

    <!-- Staff form -->
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">
                <i class="fas fa-user-edit text-indigo-500 mr-2"></i>
                Staff Information
            </h2>
        </div>
        <div class="card-body">
            <form action="" method="POST" enctype="multipart/form-data">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Basic Information -->
                    <div class="md:col-span-1">
                        <h3 class="text-lg font-semibold mb-4 pb-2 border-b">Basic Information</h3>
                        
                        <div class="mb-4">
                            <label for="staff_id" class="form-label">Staff ID</label>
                            <input type="text" id="staff_id" class="form-control bg-gray-100" value="<?php echo htmlspecialchars($staff['staff_id']); ?>" readonly disabled>
                            <p class="text-xs text-gray-500 mt-1">Staff ID cannot be changed</p>
                        </div>
                        
                        <div class="mb-4">
                            <label for="name" class="form-label required">Full Name</label>
                            <input type="text" id="name" name="name" class="form-control" value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : htmlspecialchars($staff['name']); ?>" required>
                        </div>
                        
                        <div class="mb-4">
                            <label for="email" class="form-label required">Email Address</label>
                            <input type="email" id="email" name="email" class="form-control" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : htmlspecialchars($staff['email']); ?>" required>
                        </div>
                        
                        <div class="mb-4">
                            <label for="phone" class="form-label required">Phone Number</label>
                            <input type="tel" id="phone" name="phone" class="form-control" value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : htmlspecialchars($staff['phone']); ?>" required>
                        </div>
                        
                        <div class="mb-4">
                            <label for="photo" class="form-label">Profile Photo</label>
                            <div class="flex items-center mb-2">
                                <?php if ($staff['photo']): ?>
                                <img src="<?php echo SITE_URL; ?>/uploads/staff/<?php echo $staff['photo']; ?>" alt="<?php echo htmlspecialchars($staff['name']); ?>" class="h-12 w-12 rounded-full object-cover mr-3">
                                <?php else: ?>
                                <div class="h-12 w-12 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-500 mr-3">
                                    <span class="text-lg font-bold"><?php echo strtoupper(substr($staff['name'], 0, 1)); ?></span>
                                </div>
                                <?php endif; ?>
                                <span class="text-sm text-gray-600"><?php echo $staff['photo'] ? 'Current photo' : 'No photo uploaded'; ?></span>
                            </div>
                            <input type="file" id="photo" name="photo" class="form-control" accept="image/*">
                            <p class="text-xs text-gray-500 mt-1">Upload a new photo (JPG, PNG, GIF)</p>
                        </div>
                    </div>
                    
                    <!-- Professional Information -->
                    <div class="md:col-span-1">
                        <h3 class="text-lg font-semibold mb-4 pb-2 border-b">Professional Information</h3>
                        
                        <div class="mb-4">
                            <label for="designation" class="form-label required">Designation</label>
                            <select id="designation" name="designation" class="form-control" required>
                                <option value="">Select Designation</option>
                                <?php foreach ($designations as $designation): ?>
                                <option value="<?php echo $designation; ?>" <?php echo (isset($_POST['designation']) ? $_POST['designation'] === $designation : $staff['designation'] === $designation) ? 'selected' : ''; ?>>
                                    <?php echo $designation; ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="mb-4">
                            <label for="department" class="form-label required">Department</label>
                            <select id="department" name="department" class="form-control" required>
                                <option value="">Select Department</option>
                                <?php foreach ($departments as $department): ?>
                                <option value="<?php echo $department; ?>" <?php echo (isset($_POST['department']) ? $_POST['department'] === $department : $staff['department'] === $department) ? 'selected' : ''; ?>>
                                    <?php echo $department; ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="mb-4">
                            <label for="joining_date" class="form-label required">Joining Date</label>
                            <input type="date" id="joining_date" name="joining_date" class="form-control" value="<?php echo isset($_POST['joining_date']) ? htmlspecialchars($_POST['joining_date']) : htmlspecialchars($staff['joining_date']); ?>" required>
                        </div>
                        
                        <div class="mb-4">
                            <label for="qualification" class="form-label">Qualification</label>
                            <input type="text" id="qualification" name="qualification" class="form-control" value="<?php echo isset($_POST['qualification']) ? htmlspecialchars($_POST['qualification']) : htmlspecialchars($staff['qualification']); ?>">
                        </div>
                        
                        <div class="mb-4">
                            <label for="experience" class="form-label">Experience</label>
                            <input type="text" id="experience" name="experience" class="form-control" value="<?php echo isset($_POST['experience']) ? htmlspecialchars($_POST['experience']) : htmlspecialchars($staff['experience']); ?>">
                        </div>
                    </div>
                    
                    <!-- Additional Information -->
                    <div class="md:col-span-1">
                        <h3 class="text-lg font-semibold mb-4 pb-2 border-b">Additional Information</h3>
                        
                        <div class="mb-4">
                            <label for="address" class="form-label">Address</label>
                            <textarea id="address" name="address" class="form-control" rows="3"><?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : htmlspecialchars($staff['address']); ?></textarea>
                        </div>
                        
                        <div class="mb-4">
                            <label for="bio" class="form-label">Biography</label>
                            <textarea id="bio" name="bio" class="form-control" rows="4"><?php echo isset($_POST['bio']) ? htmlspecialchars($_POST['bio']) : htmlspecialchars($staff['bio']); ?></textarea>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label">Status</label>
                            <div class="flex items-center space-x-4">
                                <label class="inline-flex items-center">
                                    <input type="radio" name="status" value="active" class="form-radio" <?php echo (isset($_POST['status']) ? $_POST['status'] === 'active' : $staff['status'] === 'active') ? 'checked' : ''; ?>>
                                    <span class="ml-2">Active</span>
                                </label>
                                <label class="inline-flex items-center">
                                    <input type="radio" name="status" value="inactive" class="form-radio" <?php echo (isset($_POST['status']) ? $_POST['status'] === 'inactive' : $staff['status'] === 'inactive') ? 'checked' : ''; ?>>
                                    <span class="ml-2">Inactive</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Emergency Contact -->
                <div class="mt-8">
                    <h3 class="text-lg font-semibold mb-4 pb-2 border-b">Emergency Contact</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="mb-4">
                            <label for="emergency_name" class="form-label">Contact Name</label>
                            <input type="text" id="emergency_name" name="emergency_name" class="form-control" value="<?php echo isset($_POST['emergency_name']) ? htmlspecialchars($_POST['emergency_name']) : htmlspecialchars($staff['emergency_contact']['name']); ?>">
                        </div>
                        
                        <div class="mb-4">
                            <label for="emergency_relation" class="form-label">Relation</label>
                            <input type="text" id="emergency_relation" name="emergency_relation" class="form-control" value="<?php echo isset($_POST['emergency_relation']) ? htmlspecialchars($_POST['emergency_relation']) : htmlspecialchars($staff['emergency_contact']['relation']); ?>">
                        </div>
                        
                        <div class="mb-4">
                            <label for="emergency_phone" class="form-label">Phone Number</label>
                            <input type="tel" id="emergency_phone" name="emergency_phone" class="form-control" value="<?php echo isset($_POST['emergency_phone']) ? htmlspecialchars($_POST['emergency_phone']) : htmlspecialchars($staff['emergency_contact']['phone']); ?>">
                        </div>
                    </div>
                </div>
                
                <!-- Form Actions -->
                <div class="mt-8 flex justify-end space-x-4">
                    <a href="<?php echo SITE_URL; ?>/index.php?page=staff/profile&id=<?php echo $staff_id; ?>" class="btn btn-secondary">
                        Cancel
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save mr-2"></i> Update Staff
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Form validation
    const form = document.querySelector('form');
    
    form.addEventListener('submit', function(event) {
        const requiredFields = form.querySelectorAll('[required]');
        let hasError = false;
        
        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                field.classList.add('border-red-500');
                hasError = true;
            } else {
                field.classList.remove('border-red-500');
            }
        });
        
        if (hasError) {
            event.preventDefault();
            alert('Please fill all required fields.');
        }
    });
});
</script> 