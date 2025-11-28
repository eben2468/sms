<?php
// Include necessary files
include_once '../includes/header.php';
include_once '../includes/user-card.php';

// Sample user data
$users = [
    [
        'name' => 'John Doe',
        'role' => 'admin',
        'email' => 'john.doe@school.edu',
        'image_path' => null,
        'additional_info' => [
            'Position' => 'System Administrator',
            'Phone' => '123-456-7890',
            'Joined' => 'Jan 15, 2022'
        ]
    ],
    [
        'name' => 'Jane Smith',
        'role' => 'teacher',
        'email' => 'jane.smith@school.edu',
        'image_path' => null,
        'additional_info' => [
            'Subject' => 'Mathematics',
            'Classes' => 'Grade 9, Grade 10',
            'Phone' => '234-567-8901'
        ]
    ],
    [
        'name' => 'Mike Johnson',
        'role' => 'student',
        'email' => 'mike.johnson@school.edu',
        'image_path' => null,
        'additional_info' => [
            'Class' => 'Grade 10-B',
            'Roll Number' => '10B21',
            'Admission' => 'S2022-103'
        ]
    ]
];
?>

<div class="container mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold mb-6">User Card Component Examples</h1>
    
    <div class="mb-8">
        <h2 class="text-xl font-semibold mb-4">Standard User Cards</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($users as $user): ?>
                <div>
                    <?php displayUserCard(
                        $user['name'],
                        $user['role'],
                        $user['email'],
                        $user['image_path'],
                        $user['additional_info']
                    ); ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    
    <div class="mb-8">
        <h2 class="text-xl font-semibold mb-4">Compact User Cards</h2>
        <div class="space-y-4">
            <?php foreach ($users as $user): ?>
                <?php displayCompactUserCard(
                    $user['name'],
                    $user['role'],
                    $user['email'],
                    $user['image_path']
                ); ?>
            <?php endforeach; ?>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-semibold mb-4">Usage Examples</h2>
        
        <div class="mb-4">
            <h3 class="text-lg font-medium mb-2">Standard User Card</h3>
            <pre class="bg-gray-100 p-4 rounded-md overflow-x-auto"><code>&lt;?php
// Include the component
include_once 'includes/user-card.php';

// Display user card
displayUserCard(
    'John Doe',
    'admin',
    'john.doe@school.edu',
    null, // Image path
    [
        'Position' => 'System Administrator',
        'Phone' => '123-456-7890'
    ]
);
?&gt;</code></pre>
        </div>
        
        <div>
            <h3 class="text-lg font-medium mb-2">Compact User Card</h3>
            <pre class="bg-gray-100 p-4 rounded-md overflow-x-auto"><code>&lt;?php
// Include the component
include_once 'includes/user-card.php';

// Display compact user card
displayCompactUserCard(
    'Jane Smith',
    'teacher',
    'jane.smith@school.edu'
);
?&gt;</code></pre>
        </div>
    </div>
</div>

<?php include_once '../includes/footer.php'; ?> 