<?php
// Process forgot password form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email']);
    
    // Validate input
    if (empty($email)) {
        setFlashMessage('Please enter your email address.', 'danger');
    } else {
        try {
            // Check if email exists
            $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($user) {
                // Generate reset token
                $token = generateToken();
                $expiry = date('Y-m-d H:i:s', time() + (60 * 60)); // 1 hour
                
                // Save token to database
                $stmt = $conn->prepare("INSERT INTO password_resets (user_id, token, expires_at) VALUES (?, ?, ?)");
                $stmt->execute([$user['id'], $token, $expiry]);
                
                // Send email with reset link (in a real app)
                $resetLink = SITE_URL . '/index.php?page=reset-password&token=' . $token;
                
                // For demo purposes, just show success message
                setFlashMessage('Password reset link has been sent to your email address. Please check your inbox.', 'success');
            } else {
                // Don't reveal if email exists or not for security
                setFlashMessage('If your email exists in our system, you will receive a password reset link.', 'info');
            }
        } catch (PDOException $e) {
            setFlashMessage('Failed to process request: ' . $e->getMessage(), 'danger');
        }
    }
}
?>

<div class="login-container">
    <div class="login-card">
        <div class="login-logo">
            <img src="<?php echo SITE_URL; ?>/assets/images/logo.png" alt="School Logo" class="h-16">
            <h1 class="text-2xl font-bold text-gray-800 mt-4">Forgot Password</h1>
            <p class="text-sm text-gray-600">Enter your email to reset your password</p>
        </div>
        
        <?php echo displayFlashMessage(); ?>
        
        <form method="POST" action="<?php echo SITE_URL; ?>/index.php?page=forgot-password" class="space-y-4">
            <div class="form-group">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email address" required autofocus>
            </div>
            
            <div>
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-md transition duration-200">
                    Send Reset Link
                </button>
            </div>
            
            <div class="text-center mt-4">
                <a href="<?php echo SITE_URL; ?>/index.php?page=login" class="text-sm text-blue-600 hover:underline">
                    <i class="fas fa-arrow-left mr-1"></i> Back to Login
                </a>
            </div>
        </form>
        
        <div class="mt-6 text-center text-sm text-gray-600">
            <p>© <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. All rights reserved.</p>
        </div>
    </div>
</div> 