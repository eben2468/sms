<?php
// Process login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username']);
    $password = $_POST['password'];
    $remember = isset($_POST['remember']) ? true : false;
    
    // Validate input
    if (empty($username) || empty($password)) {
        setFlashMessage('Please enter both username and password.', 'danger');
    } else {
        // Check credentials (in a real app, this would query the database)
        try {
            $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? OR email = ? LIMIT 1");
            $stmt->execute([$username, $username]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($user && password_verify($password, $user['password'])) {
                // Set session variables
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_role'] = $user['role'];
                
                // Load user permissions
                $stmt = $conn->prepare("SELECT permission FROM user_permissions WHERE user_id = ?");
                $stmt->execute([$user['id']]);
                $_SESSION['user_permissions'] = $stmt->fetchAll(PDO::FETCH_COLUMN);
                
                // Load user modules
                $stmt = $conn->prepare("SELECT module FROM user_modules WHERE user_id = ?");
                $stmt->execute([$user['id']]);
                $_SESSION['user_modules'] = $stmt->fetchAll(PDO::FETCH_COLUMN);
                
                // Set remember me cookie if requested
                if ($remember) {
                    $token = generateToken();
                    $expiry = time() + (30 * 24 * 60 * 60); // 30 days
                    
                    $stmt = $conn->prepare("INSERT INTO remember_tokens (user_id, token, expires_at) VALUES (?, ?, ?)");
                    $stmt->execute([$user['id'], $token, date('Y-m-d H:i:s', $expiry)]);
                    
                    setcookie('remember_token', $token, $expiry, '/', '', false, true);
                }
                
                // Log activity
                logActivity('User login', 'User logged in successfully');
                
                // Redirect to dashboard
                header('Location: index.php?page=dashboard');
                exit;
            } else {
                setFlashMessage('Invalid username or password.', 'danger');
            }
        } catch (PDOException $e) {
            setFlashMessage('Login failed: ' . $e->getMessage(), 'danger');
        }
    }
}
?>

<div class="login-container">
    <div class="grid grid-cols-1 lg:grid-cols-2 min-h-screen">
        <!-- Left Side - Login Form -->
        <div class="flex items-center justify-center p-6 sm:p-12">
            <div class="w-full max-w-md">
                <div class="text-center mb-8">
                    <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-white shadow-md mb-4">
                        <img src="<?php echo SITE_URL; ?>/assets/images/logo.png" alt="School Logo" class="h-16">
                    </div>
                    <h1 class="text-3xl font-bold text-white"><?php echo SITE_NAME; ?></h1>
                    <p class="text-indigo-100 mt-2">Sign in to your account</p>
                </div>
                
                <div class="bg-white rounded-lg shadow-xl p-8">
                    <?php if ($flashMessage = displayFlashMessage()): ?>
                        <div class="mb-6"><?php echo $flashMessage; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" action="<?php echo SITE_URL; ?>/index.php?page=login" class="space-y-6">
                        <div class="form-group">
                            <label for="username" class="form-label">Username or Email</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-user text-gray-400"></i>
                                </div>
                                <input type="text" id="username" name="username" class="form-control pl-10" placeholder="Enter your username or email" required autofocus>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="password" class="form-label">Password</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-lock text-gray-400"></i>
                                </div>
                                <input type="password" id="password" name="password" class="form-control pl-10" placeholder="Enter your password" required>
                            </div>
                        </div>
                        
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <input type="checkbox" id="remember" name="remember" class="h-4 w-4 text-indigo-600 rounded border-gray-300">
                                <label for="remember" class="ml-2 text-sm text-gray-700">Remember me</label>
                            </div>
                            
                            <a href="<?php echo SITE_URL; ?>/index.php?page=forgot-password" class="text-sm text-indigo-600 hover:text-indigo-800 font-medium">Forgot password?</a>
                        </div>
                        
                        <div>
                            <button type="submit" class="btn btn-primary w-full flex justify-center items-center">
                                <i class="fas fa-sign-in-alt mr-2"></i> Sign In
                            </button>
                        </div>
                    </form>
                </div>
                
                <div class="mt-6 text-center">
                    <p class="text-sm text-indigo-100">© <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. All rights reserved.</p>
                </div>
            </div>
        </div>
        
        <!-- Right Side - Image and Info -->
        <div class="hidden lg:block relative">
            <div class="absolute inset-0 bg-gradient-to-r from-indigo-600/50 to-indigo-900/90"></div>
            <div class="absolute inset-0 flex flex-col items-center justify-center px-12 text-white">
                <h2 class="text-4xl font-bold mb-6">Welcome to <?php echo SITE_NAME; ?></h2>
                <p class="text-xl mb-8 text-center">A comprehensive platform for managing all aspects of your educational institution.</p>
                
                <div class="grid grid-cols-2 gap-6 w-full max-w-lg">
                    <div class="bg-white/10 backdrop-blur-sm rounded-lg p-4 flex items-center">
                        <div class="rounded-full bg-white/20 p-3 mr-4">
                            <i class="fas fa-user-graduate text-2xl"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold">Student Management</h3>
                            <p class="text-sm text-indigo-100">Track academic progress and attendance</p>
                        </div>
                    </div>
                    
                    <div class="bg-white/10 backdrop-blur-sm rounded-lg p-4 flex items-center">
                        <div class="rounded-full bg-white/20 p-3 mr-4">
                            <i class="fas fa-chalkboard-teacher text-2xl"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold">Teacher Portal</h3>
                            <p class="text-sm text-indigo-100">Manage classes and assignments</p>
                        </div>
                    </div>
                    
                    <div class="bg-white/10 backdrop-blur-sm rounded-lg p-4 flex items-center">
                        <div class="rounded-full bg-white/20 p-3 mr-4">
                            <i class="fas fa-chart-line text-2xl"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold">Advanced Reports</h3>
                            <p class="text-sm text-indigo-100">Detailed analytics and insights</p>
                        </div>
                    </div>
                    
                    <div class="bg-white/10 backdrop-blur-sm rounded-lg p-4 flex items-center">
                        <div class="rounded-full bg-white/20 p-3 mr-4">
                            <i class="fas fa-mobile-alt text-2xl"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold">Mobile Friendly</h3>
                            <p class="text-sm text-indigo-100">Access from any device, anywhere</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> 