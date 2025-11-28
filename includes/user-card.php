<?php
/**
 * User Card Component
 * 
 * This component displays a user card with avatar and user information
 * Usage:
 * include_once 'includes/user-card.php';
 * 
 * // Display user card with minimal info
 * displayUserCard($user['name'], $user['role'], $user['email']);
 * 
 * // Display user card with additional info
 * displayUserCard($user['name'], $user['role'], $user['email'], $user['image_path'], ['Position' => 'Math Teacher', 'Phone' => '123-456-7890']);
 */

// Make sure avatar component is included
include_once 'includes/avatar.php';

/**
 * Display a user card
 * 
 * @param string $name User's name
 * @param string $role User's role
 * @param string $email User's email
 * @param string|null $imagePath Path to user's profile image (optional)
 * @param array $additionalInfo Additional information to display as key-value pairs (optional)
 * @return void Outputs the HTML for the user card
 */
function displayUserCard($name, $role, $email, $imagePath = null, $additionalInfo = []) {
    ?>
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="p-6 text-center">
            <?php displayAvatar($name, $role, $imagePath, 'lg'); ?>
            
            <h3 class="text-xl font-semibold text-gray-800 mt-4"><?php echo htmlspecialchars($name); ?></h3>
            <p class="text-gray-600"><?php echo ucfirst(htmlspecialchars($role)); ?></p>
        </div>
        
        <div class="border-t border-gray-200 p-4">
            <div class="flex items-center mb-2">
                <i class="fas fa-envelope text-gray-500 w-5"></i>
                <span class="ml-2"><?php echo htmlspecialchars($email); ?></span>
            </div>
            
            <?php if (!empty($additionalInfo)): ?>
                <?php foreach ($additionalInfo as $label => $value): ?>
                    <div class="flex items-center mb-2">
                        <i class="fas fa-info-circle text-gray-500 w-5"></i>
                        <span class="ml-2"><strong><?php echo htmlspecialchars($label); ?>:</strong> <?php echo htmlspecialchars($value); ?></span>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
    <?php
}

/**
 * Display a compact user card (horizontal layout)
 * 
 * @param string $name User's name
 * @param string $role User's role
 * @param string $email User's email (optional)
 * @param string|null $imagePath Path to user's profile image (optional)
 * @return void Outputs the HTML for the compact user card
 */
function displayCompactUserCard($name, $role, $email = null, $imagePath = null) {
    ?>
    <div class="bg-white rounded-lg shadow overflow-hidden p-4">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <?php displayAvatar($name, $role, $imagePath, 'sm'); ?>
            </div>
            
            <div class="ml-4">
                <h4 class="text-lg font-medium text-gray-900"><?php echo htmlspecialchars($name); ?></h4>
                <p class="text-sm text-gray-500"><?php echo ucfirst(htmlspecialchars($role)); ?></p>
                <?php if ($email): ?>
                    <p class="text-sm text-gray-500 mt-1">
                        <i class="fas fa-envelope mr-1"></i> <?php echo htmlspecialchars($email); ?>
                    </p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php
}
?> 