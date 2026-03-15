<?php
require_once '../../app/config/config.php';
require_once '../../app/config/database.php';
require_once '../../app/models/User.php';
require_once '../../app/helpers/email.php';

$userModel = new User($pdo);
$error = '';
$success = '';

if (isset($_POST['request_reset'])) {
    $email = trim($_POST['email']);
    
    if (empty($email)) {
        $error = "Please enter your email address.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } else {
        $user = $userModel->findByEmail($email);
        
        if ($user) {
            // Generate reset token
            $reset_token = bin2hex(random_bytes(32));
            $reset_token_expiry = date('Y-m-d H:i:s', strtotime('+1 hour'));
            
            // Save token to database
            if ($userModel->saveResetToken($user['id'], $reset_token, $reset_token_expiry)) {
                // Send reset email
                $emailHelper = new EmailHelper();
                $userName = $user['username']; // You can use full name if available
                
                if ($emailHelper->sendPasswordResetEmail($email, $userName, $reset_token)) {
                    $success = "Password reset link has been sent to your email address. Please check your inbox (and spam folder).";
                } else {
                    $error = "Failed to send email. Please try again later or contact support.";
                    // Clear the token if email failed
                    $userModel->clearResetToken($user['id']);
                }
            } else {
                $error = "Error generating reset token. Please try again.";
            }
        } else {
            // Don't reveal if email exists for security
            $success = "If your email exists in our system, you will receive a password reset link shortly.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password | <?= APP_NAME ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'inter': ['Inter', 'sans-serif'],
                    },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'fadeIn': 'fadeIn 0.5s ease-in-out',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': {
                                transform: 'translateY(0)'
                            },
                            '50%': {
                                transform: 'translateY(-10px)'
                            },
                        },
                        fadeIn: {
                            '0%': {
                                opacity: '0',
                                transform: 'translateY(10px)'
                            },
                            '100%': {
                                opacity: '1',
                                transform: 'translateY(0)'
                            },
                        }
                    }
                }
            }
        }
    </script>
    <style>
        .input-focus-effect:focus {
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
    </style>
</head>

<body class="bg-gradient-to-br from-slate-50 via-blue-50/50 to-indigo-50/30 flex items-center justify-center min-h-screen p-4 font-inter">
    <!-- Background decorative elements -->
    <div class="fixed top-10 left-10 w-20 h-20 bg-blue-200/20 rounded-full blur-xl animate-float"></div>
    <div class="fixed bottom-10 right-10 w-16 h-16 bg-indigo-300/20 rounded-full blur-xl animate-float" style="animation-delay: 2s;"></div>
    <div class="fixed top-1/3 right-1/4 w-12 h-12 bg-blue-300/30 rounded-full blur-lg animate-float" style="animation-delay: 4s;"></div>

    <div class="bg-white/95 backdrop-blur-sm rounded-3xl shadow-2xl w-full max-w-md overflow-hidden border border-white/20 animate-fadeIn relative z-10">
        <!-- Header Section -->
        <div class="bg-gradient-to-br from-blue-600 via-blue-700 to-indigo-800 px-8 py-8 text-white relative overflow-hidden">
            <!-- Background pattern -->
            <div class="absolute inset-0 opacity-10">
                <div class="absolute top-0 right-0 w-32 h-32 bg-white rounded-full -translate-y-16 translate-x-16"></div>
                <div class="absolute bottom-0 left-0 w-24 h-24 bg-white rounded-full translate-y-12 -translate-x-12"></div>
            </div>

            <div class="flex items-center justify-center mb-5 relative z-10">
                <div class="bg-white/20 p-4 rounded-2xl backdrop-blur-md border border-white/30 shadow-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </div>
            </div>
            <h2 class="text-3xl font-bold text-center mb-2 relative z-10">Reset Password</h2>
            <p class="text-blue-100 text-center text-sm font-medium">Enter your email to receive a reset link</p>
        </div>

        <!-- Content Section -->
        <div class="px-8 py-8">
            <!-- Alert Messages -->
            <?php if (!empty($error)): ?>
                <div class="bg-red-50 border-l-4 border-red-500 text-red-700 px-4 py-4 rounded-lg mb-6 flex items-start shadow-sm animate-fadeIn">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3 mt-0.5 flex-shrink-0" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg>
                    <span class="text-sm font-medium"><?= htmlspecialchars($error) ?></span>
                </div>
            <?php elseif (!empty($success)): ?>
                <div class="bg-green-50 border-l-4 border-green-500 text-green-700 px-4 py-4 rounded-lg mb-6 flex items-start shadow-sm animate-fadeIn">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3 mt-0.5 flex-shrink-0" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                    <span class="text-sm font-medium"><?= htmlspecialchars($success) ?></span>
                </div>
            <?php endif; ?>

            <!-- Forgot Password Form -->
            <form method="POST" class="space-y-6">
                <div class="space-y-2">
                    <label class="block text-gray-700 text-sm font-semibold mb-2">Email Address</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                            </svg>
                        </div>
                        <input type="email" name="email" required
                            class="input-focus-effect w-full border border-gray-300 rounded-xl pl-10 pr-4 text-sm py-3.5 focus:outline-none focus:border-blue-500 transition-all duration-200 placeholder-gray-400 text-gray-700 font-medium"
                            placeholder="Enter your email address"
                            value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                    </div>
                    <p class="text-xs text-gray-500 mt-2">
                        We'll send a password reset link to your email address. The link expires in 1 hour.
                    </p>
                </div>

                <button type="submit" name="request_reset"
                    class="w-full bg-gradient-to-r from-blue-600 to-indigo-700 hover:from-blue-700 hover:to-indigo-800 text-white py-4 rounded-xl font-bold shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300 focus:outline-none focus:ring-4 focus:ring-blue-500/30">
                    Send Reset Link
                    <svg class="w-5 h-5 inline-block ml-2 -mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                    </svg>
                </button>
            </form>

            <!-- Footer Section -->
            <div class="mt-8 pt-6 border-t border-gray-200 text-center space-y-3">
                <p class="text-gray-600 text-sm font-medium">
                    Remember your password?
                    <a href="login.php" class="text-blue-600 font-bold hover:text-blue-800 transition-colors duration-200 ml-1 hover:underline">
                        Back to Login
                    </a>
                </p>
                <p class="text-gray-600 text-sm font-medium">
                    Don't have an account?
                    <a href="register.php" class="text-blue-600 font-bold hover:text-blue-800 transition-colors duration-200 ml-1 hover:underline">
                        Create account
                    </a>
                </p>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Add focus effects to inputs
            const inputs = document.querySelectorAll('input[type="email"]');
            inputs.forEach(input => {
                input.addEventListener('focus', function() {
                    this.parentElement.classList.add('ring-2', 'ring-blue-500/20', 'rounded-xl');
                });

                input.addEventListener('blur', function() {
                    this.parentElement.classList.remove('ring-2', 'ring-blue-500/20', 'rounded-xl');
                });
            });
        });
    </script>
</body>
</html>