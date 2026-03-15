<?php
// /app/controllers/AuthController.php

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/User.php';

$userModel = new User($pdo);
$error = '';
$success = '';

// Initialize form fields with empty values
$formData = [
    'username' => '',
    'email' => '',
    'phone' => '',
    'role' => 'patient'
];

// ---------- LOGIN ----------
if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if ($username === '' || $password === '') {
        $error = "Please enter both username and password.";
    } else {
        $user = $userModel->findByUsername($username);

        if ($user) {
            // Check if account is active
            if ($user['status'] === 'inactive') {
                $error = "Your account is inactive. Please contact the administrator to activate your account.";
            } elseif (password_verify($password, $user['password'])) {
                $_SESSION['user'] = [
                    'id'    => $user['id'],
                    'username' => $user['username'],
                    'role'  => $user['role'],
                    'email' => $user['email'],
                    'status' => $user['status']
                ];

                // Redirect by role
                switch ($user['role']) {
                    case 'admin':
                        header("Location: " . BASE_URL . "dashboard/dashboard.php");
                        break;
                    case 'doctor':
                        header("Location: " . BASE_URL . "appointments/manage.php");
                        break;
                    case 'nurse':
                        header("Location: " . BASE_URL . "patients/list.php");
                        break;
                    case 'therapist':
                        header("Location: " . BASE_URL . "rehab/list.php");
                        break;
                    case 'lab_technician':
                        header("Location: " . BASE_URL . "lab_tests/list.php");
                        break;
                    case 'pharmacist':
                        header("Location: " . BASE_URL . "pharmacy/list.php");
                        break;
                    case 'accountant':
                        header("Location: " . BASE_URL . "billing/list.php");
                        break;
                    case 'patient':
                        header("Location: " . BASE_URL . "appointments/manage.php");
                        break;
                    default:
                        header("Location: " . BASE_URL . "dashboard/dashboard.php");
                }
                exit;
            } else {
                $error = "Invalid username or password.";
            }
        } else {
            $error = "Invalid username or password.";
        }
    }
}

// ---------- REGISTER ----------
if (isset($_POST['register'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $role = $_POST['role'] ?? 'patient';

    // Store form data for repopulation on error
    $formData = [
        'username' => $username,
        'email' => $email,
        'phone' => $phone,
        'role' => $role
    ];

    if ($username === '' || $password === '') {
        $error = "Username and password are required.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } elseif ($userModel->findByUsername($username)) {
        $error = "Username already exists.";
    } else {
        // In your registration section, after successful registration:
        if ($userModel->create($username, $email, $phone, $password, $role)) {
            // Send welcome email
            $emailHelper = new EmailHelper();
            $emailHelper->sendWelcomeEmail($email, $username, $username);

            $success = "Registration successful! A welcome email has been sent to your email address.";
            // Clear form data after successful registration
            $formData = [
                'username' => '',
                'email' => '',
                'phone' => '',
                'role' => 'patient'
            ];
        } else {
            $error = "Error creating account. Try again.";
        }
    }
}
