<?php
/**
 * Avatar Component
 * 
 * This component displays a user avatar with different sizes and role-based colors
 * Usage:
 * include_once 'includes/avatar.php';
 * 
 * // Display avatar with default size
 * displayAvatar($user['name'], $user['role'], $user['image_path']);
 * 
 * // Display avatar with specific size
 * displayAvatar($user['name'], $user['role'], $user['image_path'], 'sm|lg|xl');
 */

/**
 * Display a user avatar
 * 
 * @param string $name User's name
 * @param string $role User's role (admin, teacher, student, parent, accountant, librarian)
 * @param string|null $imagePath Path to the user's profile image (optional)
 * @param string $size Size variant (sm, lg, xl, or empty for default)
 * @return void Outputs the HTML for the avatar
 */
function displayAvatar($name, $role = '', $imagePath = null, $size = '') {
    // Get initials from name
    $nameParts = explode(' ', $name);
    $initials = '';
    
    if (count($nameParts) >= 2) {
        $initials = strtoupper(substr($nameParts[0], 0, 1) . substr($nameParts[1], 0, 1));
    } else {
        $initials = strtoupper(substr($name, 0, 2));
    }
    
    // Determine size class
    $sizeClass = '';
    if (in_array($size, ['sm', 'lg', 'xl'])) {
        $sizeClass = "avatar-{$size}";
    }
    
    // Determine role class
    $roleClass = '';
    if (in_array(strtolower($role), ['admin', 'teacher', 'student', 'parent', 'accountant', 'librarian'])) {
        $roleClass = "avatar-" . strtolower($role);
    }
    
    // Build avatar HTML
    echo '<div class="avatar ' . $sizeClass . ' ' . $roleClass . '">';
    
    if ($imagePath && file_exists($imagePath)) {
        echo '<img src="' . htmlspecialchars($imagePath) . '" alt="' . htmlspecialchars($name) . '" />';
    } else {
        echo '<span class="avatar-initials">' . $initials . '</span>';
    }
    
    echo '</div>';
} 