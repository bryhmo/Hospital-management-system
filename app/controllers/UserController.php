<?php
require_once '../../app/config/config.php';
require_once '../../app/config/database.php';
require_once '../../app/helpers/auth.php';
require_once '../../app/models/User.php';
require_once '../../app/helpers/logger.php';
require_once '../../app/helpers/notification_helper.php';

requireLogin();

if (!hasRole('admin')) {
    $_SESSION['error'] = 'Access denied. Admin role required.';
    header("Location: " . BASE_URL . "auth/login.php");
    exit;
}

// Initialize User model
$userModel = new User($pdo);

// Handle different actions
if (isset($_GET['delete'])) {
    deleteUser($userModel);
} elseif (isset($_GET['deactivate'])) {
    toggleUserStatus($userModel, $_GET['deactivate'], 'inactive');
} elseif (isset($_GET['activate'])) {
    toggleUserStatus($userModel, $_GET['activate'], 'active');
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_user'])) {
        updateUser($userModel);
    } elseif (isset($_POST['create_user'])) {
        createUser($userModel);
    }
}

function deleteUser($userModel)
{
    global $pdo;
    $user_id = $_GET['delete'];

    // Prevent self-deletion
    if ($user_id == $_SESSION['user']['id']) {
        $_SESSION['error'] = 'You cannot delete your own account.';
        header("Location: " . BASE_URL . "user/users.php");
        exit;
    }

    try {
        $pdo->beginTransaction();

        // Get user details before deletion for notification
        $user = $userModel->find($user_id);

        // Delete user using model
        $userModel->delete($user_id);

        $pdo->commit();
        
        // Send user deletion notification
        sendUserNotification($pdo, $user_id, 'deleted', $_SESSION['user']['id'], $user['username'] ?? 'User');
        
        $_SESSION['msg'] = 'User deleted successfully.';
    } catch (Exception $e) {
        $pdo->rollBack();
        $_SESSION['error'] = 'Error deleting user: ' . $e->getMessage();
    }

    header("Location: " . BASE_URL . "user/users.php");
    exit;
}

function toggleUserStatus($userModel, $user_id, $status)
{
    global $pdo;
    // Prevent self-deactivation
    if ($user_id == $_SESSION['user']['id']) {
        $_SESSION['error'] = 'You cannot change your own status.';
        header("Location: " . BASE_URL . "user/users.php");
        exit;
    }

    try {
        // Get user details before status change for notification
        $user = $userModel->find($user_id);

        // Update status using model
        $userModel->updateStatus($user_id, $status);

        $action = $status === 'active' ? 'activated' : 'deactivated';
        
        // Send user status change notification
        sendUserNotification($pdo, $user_id, $action, $_SESSION['user']['id'], $user['username'] ?? 'User');
        
        $_SESSION['msg'] = "User {$action} successfully.";
    } catch (Exception $e) {
        $_SESSION['error'] = "Error updating user status: " . $e->getMessage();
    }

    header("Location: " . BASE_URL . "user/users.php");
    exit;
}

function updateUser($userModel)
{
    global $pdo;
    $user_id = $_POST['user_id'];
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $role = $_POST['role'];
    $status = $_POST['status'];

    try {
        $pdo->beginTransaction();

        // Get old user data for comparison
        $oldUser = $userModel->find($user_id);

        // Update user using model
        $userModel->update($user_id, $username, $email, $phone, $role, $status);

        // Update profile based on role using model
        if (in_array($role, ['admin', 'doctor', 'nurse', 'therapist', 'pharmacist', 'lab_technician', 'accountant'])) {
            $userModel->updateStaffProfile($user_id, $_POST);

            // Remove patient profile if exists
            $pdo->prepare("DELETE FROM patients WHERE user_id = ?")->execute([$user_id]);
        } elseif ($role === 'patient') {
            $userModel->updatePatientProfile($user_id, $_POST);

            // Remove staff profile if exists
            $pdo->prepare("DELETE FROM staff WHERE user_id = ?")->execute([$user_id]);
        }

        $pdo->commit();
        
        // Send user update notification
        sendUserNotification($pdo, $user_id, 'updated', $_SESSION['user']['id'], $username);
        
        $_SESSION['msg'] = 'User updated successfully.';
    } catch (Exception $e) {
        $pdo->rollBack();
        $_SESSION['error'] = 'Error updating user: ' . $e->getMessage();
    }

    header("Location: " . BASE_URL . "user/users.php");
    exit;
}

function createUser($userModel)
{
    global $pdo;
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    try {
        $pdo->beginTransaction();

        // Create user using model
        $userModel->create($username, $email, $phone, $password, $role);
        $user_id = $pdo->lastInsertId();

        // Create profile based on role
        if (in_array($role, ['admin', 'doctor', 'nurse', 'therapist', 'pharmacist', 'lab_technician', 'accountant'])) {
            createStaffProfile($user_id, $_POST);
        } elseif ($role === 'patient') {
            createPatientProfile($user_id, $_POST);
        }

        $pdo->commit();
        
        // Send user creation notification
        sendUserNotification($pdo, $user_id, 'created', $_SESSION['user']['id'], $username);
        
        $_SESSION['msg'] = 'User created successfully.';
    } catch (Exception $e) {
        $pdo->rollBack();
        $_SESSION['error'] = 'Error creating user: ' . $e->getMessage();
    }

    header("Location: " . BASE_URL . "user/users.php");
    exit;
}

function createStaffProfile($user_id, $data)
{
    global $pdo;

    $stmt = $pdo->prepare("
        INSERT INTO staff (user_id, full_name, department, specialization, qualification, contact)
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([
        $user_id,
        $data['full_name'] ?? '',
        $data['department'] ?? '',
        $data['specialization'] ?? '',
        $data['qualification'] ?? '',
        $data['contact'] ?? ''
    ]);
}

function createPatientProfile($user_id, $data)
{
    global $pdo;

    $stmt = $pdo->prepare("
        INSERT INTO patients (user_id, full_name, gender, dob, address, emergency_contact, 
                            diagnosis, admission_date, discharge_date, patient_status)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([
        $user_id,
        $data['full_name'] ?? '',
        $data['gender'] ?? '',
        $data['dob'] ?? '',
        $data['address'] ?? '',
        $data['emergency_contact'] ?? '',
        $data['diagnosis'] ?? '',
        $data['admission_date'] ?? '',
        $data['discharge_date'] ?? '',
        $data['patient_status'] ?? 'active'
    ]);
}
?>