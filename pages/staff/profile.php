<?php
// Set page title
$pageTitle = "Staff Profile";

// Check user permission
if (!hasPermission('view_staff')) {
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
        ],
        'classes' => [],
        'documents' => [
            [
                'document_type' => 'resume',
                'file_name' => 'john_doe_resume.pdf',
                'uploaded_at' => '2021-06-15'
            ],
            [
                'document_type' => 'certificate',
                'file_name' => 'phd_certificate.pdf',
                'uploaded_at' => '2021-06-15'
            ]
        ],
        'attendance' => [
            'present_days' => 22,
            'absent_days' => 1,
            'late_days' => 2,
            'total_days' => 25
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
        ],
        'classes' => [
            ['class_name' => 'Grade 10', 'section' => 'A', 'subject' => 'Physics'],
            ['class_name' => 'Grade 11', 'section' => 'B', 'subject' => 'Chemistry'],
            ['class_name' => 'Grade 12', 'section' => 'A', 'subject' => 'Physics']
        ],
        'documents' => [
            [
                'document_type' => 'resume',
                'file_name' => 'robert_johnson_resume.pdf',
                'uploaded_at' => '2019-06-20'
            ]
        ],
        'attendance' => [
            'present_days' => 24,
            'absent_days' => 0,
            'late_days' => 1,
            'total_days' => 25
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
?>

<div class="container mx-auto py-6">
    <!-- Page header -->
    <div class="flex flex-col md:flex-row items-start md:items-center justify-between mb-6">
        <div>
            <div class="flex items-center">
                <a href="<?php echo SITE_URL; ?>/index.php?page=staff/list" class="mr-4 text-gray-500 hover:text-indigo-600">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <h1 class="text-3xl font-bold text-gray-800">Staff Profile</h1>
            </div>
            <p class="text-gray-600 mt-1">View detailed information about <?php echo htmlspecialchars($staff['name']); ?></p>
        </div>
        
        <?php if (hasPermission('edit_staff')): ?>
        <div class="mt-4 md:mt-0">
            <a href="<?php echo SITE_URL; ?>/index.php?page=staff/edit&id=<?php echo $staff_id; ?>" class="btn btn-primary">
                <i class="fas fa-edit mr-2"></i> Edit Profile
            </a>
        </div>
        <?php endif; ?>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column -->
        <div class="lg:col-span-1 space-y-6">
            <!-- Staff Profile Card -->
            <div class="card">
                <div class="card-body p-6">
                    <div class="flex flex-col items-center">
                        <?php if ($staff['photo']): ?>
                            <img src="<?php echo SITE_URL; ?>/uploads/staff/<?php echo $staff['photo']; ?>" 
                                 alt="<?php echo htmlspecialchars($staff['name']); ?>" 
                                 class="h-32 w-32 rounded-full object-cover border-4 border-white shadow">
                        <?php else: ?>
                            <div class="h-32 w-32 rounded-full bg-gradient-to-r from-indigo-500 to-purple-600 flex items-center justify-center text-white shadow">
                                <span class="text-4xl font-bold"><?php echo strtoupper(substr($staff['name'], 0, 1)); ?></span>
                            </div>
                        <?php endif; ?>
                        
                        <h2 class="text-2xl font-bold text-gray-800 mt-4"><?php echo htmlspecialchars($staff['name']); ?></h2>
                        <span class="px-3 py-1 text-sm rounded-full bg-indigo-100 text-indigo-800 mt-2">
                            <?php echo htmlspecialchars($staff['designation']); ?>
                        </span>
                        <p class="text-gray-500 mt-2"><?php echo htmlspecialchars($staff['staff_id']); ?></p>
                        
                        <div class="mt-4 w-full">
                            <span class="inline-block px-3 py-1 text-xs rounded-full <?php echo $staff['status'] === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?> mb-2">
                                <?php echo ucfirst($staff['status']); ?>
                            </span>
                        </div>
                    </div>
                    
                    <div class="mt-6 border-t border-gray-100 pt-4">
                        <div class="grid grid-cols-1 gap-y-4">
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-500 mr-3">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Email Address</p>
                                    <p class="font-medium"><?php echo htmlspecialchars($staff['email']); ?></p>
                                </div>
                            </div>
                            
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center text-green-500 mr-3">
                                    <i class="fas fa-phone"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Phone Number</p>
                                    <p class="font-medium"><?php echo htmlspecialchars($staff['phone']); ?></p>
                                </div>
                            </div>
                            
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-full bg-purple-100 flex items-center justify-center text-purple-500 mr-3">
                                    <i class="fas fa-building"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Department</p>
                                    <p class="font-medium"><?php echo htmlspecialchars($staff['department']); ?></p>
                                </div>
                            </div>
                            
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-full bg-yellow-100 flex items-center justify-center text-yellow-500 mr-3">
                                    <i class="fas fa-calendar-alt"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Joining Date</p>
                                    <p class="font-medium"><?php echo date('M d, Y', strtotime($staff['joining_date'])); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Emergency Contact -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-exclamation-circle text-red-500 mr-2"></i>
                        Emergency Contact
                    </h3>
                </div>
                <div class="card-body p-6">
                    <div class="grid grid-cols-1 gap-y-4">
                        <div class="flex items-center">
                            <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-500 mr-3">
                                <i class="fas fa-user"></i>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500">Name</p>
                                <p class="font-medium"><?php echo htmlspecialchars($staff['emergency_contact']['name']); ?></p>
                            </div>
                        </div>
                        
                        <div class="flex items-center">
                            <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-500 mr-3">
                                <i class="fas fa-user-friends"></i>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500">Relation</p>
                                <p class="font-medium"><?php echo htmlspecialchars($staff['emergency_contact']['relation']); ?></p>
                            </div>
                        </div>
                        
                        <div class="flex items-center">
                            <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center text-green-500 mr-3">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500">Phone Number</p>
                                <p class="font-medium"><?php echo htmlspecialchars($staff['emergency_contact']['phone']); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Right Column -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Bio and Qualifications -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-user-circle text-indigo-500 mr-2"></i>
                        Profile Information
                    </h3>
                </div>
                <div class="card-body p-6">
                    <div class="mb-6">
                        <h4 class="text-lg font-semibold mb-2">Biography</h4>
                        <p class="text-gray-700"><?php echo nl2br(htmlspecialchars($staff['bio'])); ?></p>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h4 class="text-lg font-semibold mb-2">Qualifications</h4>
                            <p class="text-gray-700"><?php echo htmlspecialchars($staff['qualification']); ?></p>
                        </div>
                        
                        <div>
                            <h4 class="text-lg font-semibold mb-2">Experience</h4>
                            <p class="text-gray-700"><?php echo htmlspecialchars($staff['experience']); ?></p>
                        </div>
                    </div>
                    
                    <div class="mt-6">
                        <h4 class="text-lg font-semibold mb-2">Address</h4>
                        <p class="text-gray-700"><?php echo htmlspecialchars($staff['address']); ?></p>
                    </div>
                </div>
            </div>
            
            <!-- Attendance Statistics -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-calendar-check text-indigo-500 mr-2"></i>
                        Attendance (Current Month)
                    </h3>
                </div>
                <div class="card-body p-6">
                    <div class="grid grid-cols-4 gap-4">
                        <div class="text-center p-4 rounded-lg bg-gray-50">
                            <div class="text-3xl font-bold text-gray-800"><?php echo $staff['attendance']['total_days']; ?></div>
                            <div class="text-sm text-gray-600 mt-1">Total Days</div>
                        </div>
                        
                        <div class="text-center p-4 rounded-lg bg-green-50">
                            <div class="text-3xl font-bold text-green-600"><?php echo $staff['attendance']['present_days']; ?></div>
                            <div class="text-sm text-gray-600 mt-1">Present</div>
                        </div>
                        
                        <div class="text-center p-4 rounded-lg bg-red-50">
                            <div class="text-3xl font-bold text-red-600"><?php echo $staff['attendance']['absent_days']; ?></div>
                            <div class="text-sm text-gray-600 mt-1">Absent</div>
                        </div>
                        
                        <div class="text-center p-4 rounded-lg bg-yellow-50">
                            <div class="text-3xl font-bold text-yellow-600"><?php echo $staff['attendance']['late_days']; ?></div>
                            <div class="text-sm text-gray-600 mt-1">Late</div>
                        </div>
                    </div>
                    
                    <div class="mt-6">
                        <div class="flex justify-between mb-1 text-xs">
                            <span>Attendance Rate</span>
                            <span><?php echo round(($staff['attendance']['present_days'] / $staff['attendance']['total_days']) * 100); ?>%</span>
                        </div>
                        <div class="w-full h-2 bg-gray-200 rounded-full overflow-hidden">
                            <div class="h-full rounded-full bg-green-500" style="width: <?php echo ($staff['attendance']['present_days'] / $staff['attendance']['total_days']) * 100; ?>%"></div>
                        </div>
                    </div>
                </div>
            </div>
            
            <?php if (!empty($staff['classes'])): ?>
            <!-- Classes Taught -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chalkboard-teacher text-indigo-500 mr-2"></i>
                        Classes Taught
                    </h3>
                </div>
                <div class="card-body p-0">
                    <div class="overflow-x-auto">
                        <table class="table table-hover w-full">
                            <thead>
                                <tr>
                                    <th class="px-6 py-3">Class</th>
                                    <th class="px-6 py-3">Section</th>
                                    <th class="px-6 py-3">Subject</th>
                                    <th class="px-6 py-3 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($staff['classes'] as $class): ?>
                                <tr>
                                    <td class="px-6 py-4 font-medium"><?php echo htmlspecialchars($class['class_name']); ?></td>
                                    <td class="px-6 py-4"><?php echo htmlspecialchars($class['section']); ?></td>
                                    <td class="px-6 py-4"><?php echo htmlspecialchars($class['subject']); ?></td>
                                    <td class="px-6 py-4 text-right">
                                        <a href="<?php echo SITE_URL; ?>/index.php?page=academic/class&class=<?php echo urlencode($class['class_name']); ?>&section=<?php echo urlencode($class['section']); ?>" class="text-indigo-600 hover:text-indigo-800">
                                            View Class
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Documents -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-file-alt text-indigo-500 mr-2"></i>
                        Documents
                    </h3>
                </div>
                <div class="card-body p-6">
                    <?php if (empty($staff['documents'])): ?>
                    <div class="text-center py-6">
                        <div class="text-gray-400 mb-2">
                            <i class="fas fa-folder-open text-5xl"></i>
                        </div>
                        <p class="text-gray-500">No documents found</p>
                    </div>
                    <?php else: ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <?php foreach ($staff['documents'] as $document): ?>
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
                            <a href="<?php echo SITE_URL; ?>/uploads/staff/documents/<?php echo $document['file_name']; ?>"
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