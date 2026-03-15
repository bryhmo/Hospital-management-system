<?php
// app/controllers/StaffController.php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Staff.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../helpers/auth.php';
require_once __DIR__ . '/../helpers/logger.php';
require_once __DIR__ . '/../helpers/notification_helper.php';

requireLogin();

$staffModel = new Staff($pdo);

// Helper for flash messages
function redirectWithMessage($url, $message = '', $type = 'success') {
    $url .= strpos($url, '?') === false ? '?' : '&';
    $url .= $type . '=' . urlencode($message);
    header("Location: $url");
    exit;
}

// CREATE
if (isset($_POST['create_staff'])) {
    $data = [
        'user_id' => $_POST['user_id'] ?? null,
        'full_name' => trim($_POST['full_name'] ?? ''),
        'department' => trim($_POST['department'] ?? ''),
        'specialization' => trim($_POST['specialization'] ?? ''),
        'qualification' => trim($_POST['qualification'] ?? ''),
        'contact' => trim($_POST['contact'] ?? ''),
        'linkedin_url' => trim($_POST['linkedin_url'] ?? ''),
        'twitter_url' => trim($_POST['twitter_url'] ?? ''),
        'facebook_url' => trim($_POST['facebook_url'] ?? ''),
        'instagram_url' => trim($_POST['instagram_url'] ?? '')
    ];

    // Basic validation
    if (empty($data['user_id'])) {
        redirectWithMessage(BASE_URL . "staffs/add.php", "User selection is required", 'error');
    }
    if (empty($data['full_name'])) {
        redirectWithMessage(BASE_URL . "staffs/add.php", "Full name is required", 'error');
    }

    // Validate URLs if provided
    if (!empty($data['linkedin_url']) && !filter_var($data['linkedin_url'], FILTER_VALIDATE_URL)) {
        redirectWithMessage(BASE_URL . "staffs/add.php", "Invalid LinkedIn URL format", 'error');
    }
    if (!empty($data['twitter_url']) && !filter_var($data['twitter_url'], FILTER_VALIDATE_URL)) {
        redirectWithMessage(BASE_URL . "staffs/add.php", "Invalid Twitter URL format", 'error');
    }
    if (!empty($data['facebook_url']) && !filter_var($data['facebook_url'], FILTER_VALIDATE_URL)) {
        redirectWithMessage(BASE_URL . "staffs/add.php", "Invalid Facebook URL format", 'error');
    }
    if (!empty($data['instagram_url']) && !filter_var($data['instagram_url'], FILTER_VALIDATE_URL)) {
        redirectWithMessage(BASE_URL . "staffs/add.php", "Invalid Instagram URL format", 'error');
    }

    try {
        $id = $staffModel->create($data);
        logAction($pdo, $_SESSION['user']['id'], 'Created new staff member', 'staff', $id);
        
        // Send staff creation notification
        sendStaffNotification($pdo, $id, 'created', $_SESSION['user']['id']);
        
        redirectWithMessage(BASE_URL . "staffs/list.php", "Staff added successfully");
    } catch (PDOException $e) {
        redirectWithMessage(BASE_URL . "staffs/add.php", "Database error: " . $e->getMessage(), 'error');
    }
}

// UPDATE
if (isset($_POST['update_staff'])) {
    $id = intval($_POST['id']);
    $data = [
        'full_name' => trim($_POST['full_name'] ?? ''),
        'department' => trim($_POST['department'] ?? ''),
        'specialization' => trim($_POST['specialization'] ?? ''),
        'qualification' => trim($_POST['qualification'] ?? ''),
        'contact' => trim($_POST['contact'] ?? ''),
        'linkedin_url' => trim($_POST['linkedin_url'] ?? ''),
        'twitter_url' => trim($_POST['twitter_url'] ?? ''),
        'facebook_url' => trim($_POST['facebook_url'] ?? ''),
        'instagram_url' => trim($_POST['instagram_url'] ?? '')
    ];

    // Validation
    if (empty($data['full_name'])) {
        redirectWithMessage(BASE_URL . "staffs/edit.php?id=$id", "Full name is required", 'error');
    }

    // Validate URLs if provided
    if (!empty($data['linkedin_url']) && !filter_var($data['linkedin_url'], FILTER_VALIDATE_URL)) {
        redirectWithMessage(BASE_URL . "staffs/edit.php?id=$id", "Invalid LinkedIn URL format", 'error');
    }
    if (!empty($data['twitter_url']) && !filter_var($data['twitter_url'], FILTER_VALIDATE_URL)) {
        redirectWithMessage(BASE_URL . "staffs/edit.php?id=$id", "Invalid Twitter URL format", 'error');
    }
    if (!empty($data['facebook_url']) && !filter_var($data['facebook_url'], FILTER_VALIDATE_URL)) {
        redirectWithMessage(BASE_URL . "staffs/edit.php?id=$id", "Invalid Facebook URL format", 'error');
    }
    if (!empty($data['instagram_url']) && !filter_var($data['instagram_url'], FILTER_VALIDATE_URL)) {
        redirectWithMessage(BASE_URL . "staffs/edit.php?id=$id", "Invalid Instagram URL format", 'error');
    }

    try {
        $staffModel->update($id, $data);
        logAction($pdo, $_SESSION['user']['id'], 'Updated staff member', 'staff', $id);
        
        // Send staff update notification
        sendStaffNotification($pdo, $id, 'updated', $_SESSION['user']['id']);
        
        redirectWithMessage(BASE_URL . "staffs/list.php", "Staff updated successfully");
    } catch (PDOException $e) {
        redirectWithMessage(BASE_URL . "staffs/edit.php?id=$id", "Database error: " . $e->getMessage(), 'error');
    }
}

// DELETE
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    try {
        // Get staff details before deletion for notification
        $staff = $staffModel->find($id);
        
        $staffModel->delete($id);
        logAction($pdo, $_SESSION['user']['id'], 'Deleted staff member', 'staff', $id);
        
        // Send staff deletion notification
        sendStaffNotification($pdo, $id, 'deleted', $_SESSION['user']['id']);
        
        redirectWithMessage(BASE_URL . "staffs/list.php", "Staff deleted successfully");
    } catch (PDOException $e) {
        redirectWithMessage(BASE_URL . "staffs/list.php", "Failed to delete staff: " . $e->getMessage(), 'error');
    }
}

// GET RANDOM STAFF FOR HOMEPAGE
if (isset($_GET['action']) && $_GET['action'] === 'getRandomStaff') {
    try {
        $staffMembers = $staffModel->getRandomStaff(4);
        header('Content-Type: application/json');
        echo json_encode($staffMembers);
        exit;
    } catch (PDOException $e) {
        header('Content-Type: application/json');
        echo json_encode([]);
        exit;
    }
}

// LIST STAFF
try {
    $staffMembers = $staffModel->all() ?? [];
} catch (PDOException $e) {
    $staffMembers = [];
    redirectWithMessage(BASE_URL . "staffs/list.php", "Failed to fetch staff list: " . $e->getMessage(), 'error');
}
