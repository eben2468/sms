<?php
// Include necessary files
include_once '../includes/header.php';
include_once '../includes/avatar.php';

// Sample user data
$users = [
    [
        'name' => 'John Doe',
        'role' => 'admin',
        'image_path' => null
    ],
    [
        'name' => 'Jane Smith',
        'role' => 'teacher',
        'image_path' => null
    ],
    [
        'name' => 'Mike Johnson',
        'role' => 'student',
        'image_path' => null
    ],
    [
        'name' => 'Sarah Williams',
        'role' => 'parent',
        'image_path' => null
    ],
    [
        'name' => 'Robert Brown',
        'role' => 'accountant',
        'image_path' => null
    ],
    [
        'name' => 'Emily Davis',
        'role' => 'librarian',
        'image_path' => null
    ]
];
?>

<div class="container mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold mb-6">Avatar Component Examples</h1>
    
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <h2 class="text-xl font-semibold mb-4">Default Size Avatars</h2>
        <div class="flex flex-wrap gap-4 items-center">
            <?php foreach ($users as $user): ?>
                <div class="flex flex-col items-center">
                    <?php displayAvatar($user['name'], $user['role'], $user['image_path']); ?>
                    <span class="mt-2 text-sm"><?php echo htmlspecialchars($user['role']); ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <h2 class="text-xl font-semibold mb-4">Small Size Avatars</h2>
        <div class="flex flex-wrap gap-4 items-center">
            <?php foreach ($users as $user): ?>
                <div class="flex flex-col items-center">
                    <?php displayAvatar($user['name'], $user['role'], $user['image_path'], 'sm'); ?>
                    <span class="mt-2 text-xs"><?php echo htmlspecialchars($user['role']); ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <h2 class="text-xl font-semibold mb-4">Large Size Avatars</h2>
        <div class="flex flex-wrap gap-4 items-center">
            <?php foreach ($users as $user): ?>
                <div class="flex flex-col items-center">
                    <?php displayAvatar($user['name'], $user['role'], $user['image_path'], 'lg'); ?>
                    <span class="mt-2 text-sm"><?php echo htmlspecialchars($user['role']); ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-semibold mb-4">Extra Large Size Avatars</h2>
        <div class="flex flex-wrap gap-4 items-center">
            <?php foreach ($users as $user): ?>
                <div class="flex flex-col items-center">
                    <?php displayAvatar($user['name'], $user['role'], $user['image_path'], 'xl'); ?>
                    <span class="mt-2 text-sm"><?php echo htmlspecialchars($user['role']); ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php include_once '../includes/footer.php'; ?> 