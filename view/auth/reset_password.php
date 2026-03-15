<?php
require_once '../../app/config/config.php';
require_once '../../app/config/database.php';
require_once '../../app/models/User.php';

$userModel = new User($pdo);
$error = '';
$success = '';
$valid_token = false;

// Check if token is provided and valid
$token = $_GET['token'] ?? '';

if (empty($token)) {
    $error = "Invalid or missing reset token.";
} else {
    $user = $userModel->findByResetToken($token);
    
    if ($user && strtotime($user['reset_token_expiry']) > time()) {
        $valid_token = true;
        
        if (isset($_POST['reset_password'])) {
            $new_password = $_POST['new_password'];
            $confirm_password = $_POST['confirm_password'];
            
            if (empty($new_password) || empty($confirm_password)) {
                $error = "Please fill in all password fields.";
            } elseif ($new_password !== $confirm_password) {
                $error = "Passwords do not match.";
            } elseif (strlen($new_password) < 6) {
                $error = "Password must be at least 6 characters long.";
            } else {
                // Update password and clear reset token
                if ($userModel->updatePassword($user['id'], $new_password) && 
                    $userModel->clearResetToken($user['id'])) {
                    $success = "Password has been reset successfully! You can now login with your new password.";
                    $valid_token = false; // Token is now used
                } else {
                    $error = "Error resetting password. Please try again.";
                }
            }
        }
    } else {
        $error = "Invalid or expired reset token. Please request a new reset link.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Reset Password | <?= APP_NAME ?></title>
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
        .password-toggle {
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .password-toggle:hover {
            transform: scale(1.1);
        }
        .input-focus-effect:focus {
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
        .password-strength {
            height: 4px;
            border-radius: 2px;
            transition: all 0.3s ease;
        }
    </style>
</head>

<body class="bg-gradient-to-br from-slate-50 via-blue-50/50 to-indigo-50/30 flex items-center justify-center min-h-screen p-4 font-inter">
    <!-- Background decorative elements -->
    <div class="fixed top-10 left-10 w-20 h-20 bg-blue-200/20 rounded-full blur-xl animate-float"></div>
    <div class="fixed bottom-10 right-10 w-16 h-16 bg-indigo-300/20 rounded-full blur-xl animate-float" style="animation-delay: 2s;"></div>

    <div class="bg-white/95 backdrop-blur-sm rounded-3xl shadow-2xl w-full max-w-md overflow-hidden border border-white/20 animate-fadeIn relative z-10">
        <!-- Header Section -->
        <div class="bg-gradient-to-br from-blue-600 via-blue-700 to-indigo-800 px-8 py-8 text-white relative overflow-hidden">
            <div class="flex items-center justify-center mb-5 relative z-10">
                <div class="bg-white/20 p-4 rounded-2xl backdrop-blur-md border border-white/30 shadow-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                    </svg>
                </div>
            </div>
            <h2 class="text-3xl font-bold text-center mb-2 relative z-10">Set New Password</h2>
            <p class="text-blue-100 text-center text-sm font-medium">Create a new password for your account</p>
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

            <?php if ($valid_token): ?>
                <!-- Reset Password Form -->
                <form method="POST" class="space-y-6">
                    <div class="space-y-2">
                        <label class="block text-gray-700 text-sm font-semibold mb-2">New Password</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </div>
                            <input type="password" name="new_password" id="newPassword" required
                                class="input-focus-effect w-full border border-gray-300 rounded-xl pl-10 pr-12 text-sm py-3.5 focus:outline-none focus:border-blue-500 transition-all duration-200 placeholder-gray-400 text-gray-700 font-medium"
                                placeholder="Enter new password"
                                oninput="checkPasswordStrength(this.value)">
                            <button type="button" id="toggleNewPassword" class="password-toggle absolute inset-y-0 right-0 pr-3 flex items-center">
                                <svg id="eyeNewIcon" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <svg id="eyeOffNewIcon" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L6.59 6.59m9.02 9.02l3.829 3.829" />
                                </svg>
                            </button>
                        </div>
                        <!-- Password Strength Meter -->
                        <div class="mt-2">
                            <div class="flex space-x-1 mb-1">
                                <div id="strength-1" class="password-strength flex-1 bg-gray-200"></div>
                                <div id="strength-2" class="password-strength flex-1 bg-gray-200"></div>
                                <div id="strength-3" class="password-strength flex-1 bg-gray-200"></div>
                                <div id="strength-4" class="password-strength flex-1 bg-gray-200"></div>
                            </div>
                            <p id="password-feedback" class="text-xs text-gray-500"></p>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="block text-gray-700 text-sm font-semibold mb-2">Confirm Password</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </div>
                            <input type="password" name="confirm_password" id="confirmPassword" required
                                class="input-focus-effect w-full border border-gray-300 rounded-xl pl-10 pr-12 text-sm py-3.5 focus:outline-none focus:border-blue-500 transition-all duration-200 placeholder-gray-400 text-gray-700 font-medium"
                                placeholder="Confirm new password">
                            <button type="button" id="toggleConfirmPassword" class="password-toggle absolute inset-y-0 right-0 pr-3 flex items-center">
                                <svg id="eyeConfirmIcon" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <svg id="eyeOffConfirmIcon" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L6.59 6.59m9.02 9.02l3.829 3.829" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <button type="submit" name="reset_password"
                        class="w-full bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white py-4 rounded-xl font-bold shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300 focus:outline-none focus:ring-4 focus:ring-green-500/30">
                        Reset Password
                        <svg class="w-5 h-5 inline-block ml-2 -mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </button>
                </form>
            <?php elseif (empty($success)): ?>
                <!-- Invalid Token Message -->
                <div class="text-center py-6">
                    <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </div>
                    <p class="text-gray-600 mb-6">This password reset link is invalid or has expired.</p>
                    <a href="forgot_password.php" 
                       class="inline-flex items-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl transition-all duration-300">
                        Request New Reset Link
                    </a>
                </div>
            <?php endif; ?>

            <!-- Footer Section -->
            <?php if ($valid_token || !empty($success)): ?>
                <div class="mt-8 pt-6 border-t border-gray-200 text-center">
                    <p class="text-gray-600 text-sm font-medium">
                        Remember your password?
                        <a href="login.php" class="text-blue-600 font-bold hover:text-blue-800 transition-colors duration-200 ml-1 hover:underline">
                            Back to Login
                        </a>
                    </p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Password toggle functionality
            setupPasswordToggle('toggleNewPassword', 'newPassword', 'eyeNewIcon', 'eyeOffNewIcon');
            setupPasswordToggle('toggleConfirmPassword', 'confirmPassword', 'eyeConfirmIcon', 'eyeOffConfirmIcon');

            function setupPasswordToggle(toggleId, passwordId, eyeIconId, eyeOffIconId) {
                const toggle = document.getElementById(toggleId);
                const password = document.getElementById(passwordId);
                const eyeIcon = document.getElementById(eyeIconId);
                const eyeOffIcon = document.getElementById(eyeOffIconId);

                toggle.addEventListener('click', function() {
                    const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                    password.setAttribute('type', type);

                    if (type === 'text') {
                        eyeIcon.classList.add('hidden');
                        eyeOffIcon.classList.remove('hidden');
                    } else {
                        eyeIcon.classList.remove('hidden');
                        eyeOffIcon.classList.add('hidden');
                    }
                });
            }

            // Add focus effects
            const inputs = document.querySelectorAll('input[type="password"]');
            inputs.forEach(input => {
                input.addEventListener('focus', function() {
                    this.parentElement.classList.add('ring-2', 'ring-blue-500/20', 'rounded-xl');
                });

                input.addEventListener('blur', function() {
                    this.parentElement.classList.remove('ring-2', 'ring-blue-500/20', 'rounded-xl');
                });
            });
        });

        function checkPasswordStrength(password) {
            const strengthBars = [
                document.getElementById('strength-1'),
                document.getElementById('strength-2'),
                document.getElementById('strength-3'),
                document.getElementById('strength-4')
            ];
            const feedback = document.getElementById('password-feedback');
            
            let strength = 0;
            let feedbackText = '';
            let barColor = '';

            // Reset bars
            strengthBars.forEach(bar => {
                bar.style.backgroundColor = '#e5e7eb';
            });

            if (password.length === 0) {
                feedbackText = 'Enter a password';
                barColor = '';
            } else if (password.length < 6) {
                feedbackText = 'Too short';
                barColor = '#ef4444';
                strength = 1;
            } else {
                strength++;
                
                // Check for lowercase
                if (/[a-z]/.test(password)) strength++;
                
                // Check for uppercase
                if (/[A-Z]/.test(password)) strength++;
                
                // Check for numbers
                if (/[0-9]/.test(password)) strength++;
                
                // Check for special characters
                if (/[^A-Za-z0-9]/.test(password)) strength++;

                switch(strength) {
                    case 1:
                        feedbackText = 'Very weak';
                        barColor = '#ef4444';
                        break;
                    case 2:
                        feedbackText = 'Weak';
                        barColor = '#f59e0b';
                        break;
                    case 3:
                        feedbackText = 'Fair';
                        barColor = '#eab308';
                        break;
                    case 4:
                        feedbackText = 'Good';
                        barColor = '#84cc16';
                        break;
                    case 5:
                        feedbackText = 'Strong';
                        barColor = '#22c55e';
                        break;
                }
            }

            // Update bars
            for (let i = 0; i < strength; i++) {
                if (strengthBars[i]) {
                    strengthBars[i].style.backgroundColor = barColor;
                }
            }

            feedback.textContent = feedbackText;
            feedback.style.color = barColor;
        }
    </script>
</body>

</html>