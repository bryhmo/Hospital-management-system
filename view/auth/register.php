<?php
require_once '../../app/controllers/AuthController.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Register | <?= APP_NAME ?></title>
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
    </style>
</head>

<body class="bg-gradient-to-br from-slate-50 via-blue-50/50 to-indigo-50/30 flex items-center justify-center min-h-screen p-4 font-inter">
    <!-- Background decorative elements -->
    <div class="fixed top-10 left-10 w-20 h-20 bg-blue-200/20 rounded-full blur-xl animate-float"></div>
    <div class="fixed bottom-10 right-10 w-16 h-16 bg-indigo-300/20 rounded-full blur-xl animate-float" style="animation-delay: 2s;"></div>
    <div class="fixed top-1/3 right-1/4 w-12 h-12 bg-blue-300/30 rounded-full blur-lg animate-float" style="animation-delay: 4s;"></div>

    <div class="bg-white/95 backdrop-blur-sm rounded-3xl shadow-2xl w-full max-w-lg overflow-hidden border border-white/20 animate-fadeIn relative z-10">
        <!-- Header Section with enhanced design -->
        <div class="bg-gradient-to-br from-blue-600 via-blue-700 to-indigo-800 px-8 py-8 text-white relative overflow-hidden">
            <!-- Background pattern -->
            <div class="absolute inset-0 opacity-10">
                <div class="absolute top-0 right-0 w-32 h-32 bg-white rounded-full -translate-y-16 translate-x-16"></div>
                <div class="absolute bottom-0 left-0 w-24 h-24 bg-white rounded-full translate-y-12 -translate-x-12"></div>
            </div>

            <div class="flex items-center justify-center mb-5 relative z-10">
                <div class="bg-white/20 p-4 rounded-2xl backdrop-blur-md border border-white/30 shadow-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                    </svg>
                </div>
            </div>
            <h2 class="text-3xl font-bold text-center mb-2 relative z-10">Create Account</h2>
            <p class="text-blue-100 text-center text-sm font-medium">Join <?= APP_NAME ?> to get started</p>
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

            <!-- Registration Form -->
            <form method="POST" class="space-y-5">
                <div class="space-y-2">
                    <label class="block text-gray-700 text-sm font-semibold mb-2">Username <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <input type="text" name="username" required
                            value="<?= htmlspecialchars($formData['username']) ?>"
                            class="input-focus-effect w-full border border-gray-300 rounded-xl pl-10 pr-4 text-sm py-3.5 focus:outline-none focus:border-blue-500 transition-all duration-200 placeholder-gray-400 text-gray-700 font-medium"
                            placeholder="Enter your username">
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="block text-gray-700 text-sm font-semibold mb-2">Email</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <input type="email" name="email"
                            value="<?= htmlspecialchars($formData['email']) ?>"
                            class="input-focus-effect w-full border border-gray-300 rounded-xl pl-10 pr-4 text-sm py-3.5 focus:outline-none focus:border-blue-500 transition-all duration-200 placeholder-gray-400 text-gray-700 font-medium"
                            placeholder="your.email@example.com">
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="block text-gray-700 text-sm font-semibold mb-2">Phone</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                        </div>
                        <input type="text" name="phone"
                            value="<?= htmlspecialchars($formData['phone']) ?>"
                            class="input-focus-effect w-full border border-gray-300 rounded-xl pl-10 pr-4 text-sm py-3.5 focus:outline-none focus:border-blue-500 transition-all duration-200 placeholder-gray-400 text-gray-700 font-medium"
                            placeholder="Your phone number">
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="block text-gray-700 text-sm font-semibold mb-2">
                        Password <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <input type="password" name="password" id="passwordField" required
                            class="input-focus-effect w-full border border-gray-300 rounded-xl pl-10 pr-12 text-sm py-3.5 focus:outline-none focus:border-blue-500 transition-all duration-200 placeholder-gray-400 text-gray-700 font-medium"
                            placeholder="Create a password">
                        <button type="button" id="togglePassword"
                            class="password-toggle absolute inset-y-0 right-0 pr-3 flex items-center">
                            <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <svg id="eyeOffIcon" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400 hidden" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L6.59 6.59m9.02 9.02l3.829 3.829" />
                            </svg>
                        </button>
                    </div>
                    <!-- 🔥 Password strength message -->
                    <p id="passwordStrength" class="text-sm mt-1 font-medium transition-all"></p>
                </div>

                <div class="space-y-2">
                    <label class="block text-gray-700 text-sm font-semibold mb-2">Confirm Password <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                        <input type="password" name="confirm_password" id="confirmPasswordField" required
                            class="input-focus-effect w-full border border-gray-300 rounded-xl pl-10 pr-12 text-sm py-3.5 focus:outline-none focus:border-blue-500 transition-all duration-200 placeholder-gray-400 text-gray-700 font-medium"
                            placeholder="Confirm your password">
                        <button type="button" id="toggleConfirmPassword" class="password-toggle absolute inset-y-0 right-0 pr-3 flex items-center">
                            <svg id="confirmEyeIcon" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <svg id="confirmEyeOffIcon" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L6.59 6.59m9.02 9.02l3.829 3.829" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="block text-gray-700 text-sm font-semibold mb-2">Role</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <select name="role" class="w-full border border-gray-300 rounded-xl pl-10 pr-4 text-sm py-3.5 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 text-gray-700 bg-white appearance-none">
                            <option value="patient" <?= $formData['role'] === 'patient' ? 'selected' : '' ?>>Patient</option>
                            <option value="doctor" <?= $formData['role'] === 'doctor' ? 'selected' : '' ?>>Doctor</option>
                            <option value="nurse" <?= $formData['role'] === 'nurse' ? 'selected' : '' ?>>Nurse</option>
                            <option value="pharmacist" <?= $formData['role'] === 'pharmacist' ? 'selected' : '' ?>>Pharmacist</option>
                            <option value="therapist" <?= $formData['role'] === 'therapist' ? 'selected' : '' ?>>Therapist</option>
                            <option value="lab_technician" <?= $formData['role'] === 'lab_technician' ? 'selected' : '' ?>>Lab Technician</option>
                            <option value="accountant" <?= $formData['role'] === 'accountant' ? 'selected' : '' ?>>Accountant</option>
                            <option value="admin" <?= $formData['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </div>
                    </div>
                </div>

                <button type="submit" name="register"
                    class="w-full bg-gradient-to-r from-blue-600 to-indigo-700 hover:from-blue-700 hover:to-indigo-800 text-white py-4 rounded-xl font-bold shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300 focus:outline-none focus:ring-4 focus:ring-blue-500/30">
                    Create Account
                    <svg class="w-5 h-5 inline-block ml-2 -mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                    </svg>
                </button>
            </form>

            <!-- Footer Section -->
            <div class="mt-8 pt-6 border-t border-gray-200 text-center">
                <p class="text-gray-600 text-sm font-medium">
                    Already have an account?
                    <a href="login.php" class="text-blue-600 font-bold hover:text-blue-800 transition-colors duration-200 ml-1 hover:underline">
                        Sign in
                    </a>
                </p>
            </div>
        </div>
    </div>

    <script>
        // Password toggle functionality
        document.addEventListener('DOMContentLoaded', function() {
            // Password field toggle
            const togglePassword = document.getElementById('togglePassword');
            const passwordField = document.getElementById('passwordField');
            const eyeIcon = document.getElementById('eyeIcon');
            const eyeOffIcon = document.getElementById('eyeOffIcon');

            togglePassword.addEventListener('click', function() {
                const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordField.setAttribute('type', type);

                if (type === 'text') {
                    eyeIcon.classList.add('hidden');
                    eyeOffIcon.classList.remove('hidden');
                } else {
                    eyeIcon.classList.remove('hidden');
                    eyeOffIcon.classList.add('hidden');
                }
            });

            // Password strength validation
            const strengthText = document.getElementById('passwordStrength');
            passwordField.addEventListener('input', function() {
                const value = passwordField.value;
                let strength = 0;

                if (value.length >= 8) strength++;
                if (/[A-Z]/.test(value)) strength++;
                if (/[a-z]/.test(value)) strength++;
                if (/[0-9]/.test(value)) strength++;
                if (/[^A-Za-z0-9]/.test(value)) strength++;

                if (!value) {
                    strengthText.textContent = '';
                } else if (strength <= 2) {
                    strengthText.textContent = 'Weak password';
                    strengthText.className = 'text-red-600 text-sm mt-1 font-medium';
                } else if (strength === 3 || strength === 4) {
                    strengthText.textContent = 'Medium strength';
                    strengthText.className = 'text-yellow-600 text-sm mt-1 font-medium';
                } else if (strength >= 5) {
                    strengthText.textContent = 'Strong password';
                    strengthText.className = 'text-green-600 text-sm mt-1 font-medium';
                }
            });

            // Confirm password field toggle
            const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');
            const confirmPasswordField = document.getElementById('confirmPasswordField');
            const confirmEyeIcon = document.getElementById('confirmEyeIcon');
            const confirmEyeOffIcon = document.getElementById('confirmEyeOffIcon');

            toggleConfirmPassword.addEventListener('click', function() {
                const type = confirmPasswordField.getAttribute('type') === 'password' ? 'text' : 'password';
                confirmPasswordField.setAttribute('type', type);

                if (type === 'text') {
                    confirmEyeIcon.classList.add('hidden');
                    confirmEyeOffIcon.classList.remove('hidden');
                } else {
                    confirmEyeIcon.classList.remove('hidden');
                    confirmEyeOffIcon.classList.add('hidden');
                }
            });

            // Password match validation
            const passwordFields = [passwordField, confirmPasswordField];

            passwordFields.forEach(field => {
                field.addEventListener('input', function() {
                    if (passwordField.value && confirmPasswordField.value) {
                        if (passwordField.value !== confirmPasswordField.value) {
                            confirmPasswordField.classList.add('border-red-500');
                            confirmPasswordField.classList.remove('border-gray-300');
                        } else {
                            confirmPasswordField.classList.remove('border-red-500');
                            confirmPasswordField.classList.add('border-gray-300');
                        }
                    }
                });
            });

            // Add focus effects to inputs
            const inputs = document.querySelectorAll('input[type="text"], input[type="email"], input[type="password"], select');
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
