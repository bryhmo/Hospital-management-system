<?php
// /app/controllers/PatientController.php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Patient.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../helpers/auth.php';
require_once __DIR__ . '/../helpers/logger.php';
require_once __DIR__ . '/../helpers/notification_helper.php';

requireLogin();

$patientModel = new Patient($pdo);

// Helper function to redirect with flash messages
function redirectWithMessage($url, $message = '', $type = 'success') {
    $url .= strpos($url, '?') === false ? '?' : '&';
    $url .= $type . '=' . urlencode($message);
    header("Location: $url");
    exit;
}

// CREATE
if (isset($_POST['create_patient'])) {
    $data = [
        'user_id' => $_POST['user_id'] ?? null,
        'full_name' => $_POST['full_name'] ?? '',
        'gender' => $_POST['gender'] ?? '',
        'dob' => $_POST['dob'] ?? null,
        'address' => $_POST['address'] ?? '',
        'emergency_contact' => $_POST['emergency_contact'] ?? '',
        'diagnosis' => $_POST['diagnosis'] ?? '',
        'admission_date' => $_POST['admission_date'] ?? null,
        'discharge_date' => $_POST['discharge_date'] ?? null
    ];

    // Basic validation
    if (empty($data['user_id'])) {
        redirectWithMessage(BASE_URL . "patients/create.php", "Please select a user", 'error');
    }

    if (empty($data['full_name'])) {
        redirectWithMessage(BASE_URL . "patients/create.php", "Full name is required", 'error');
    }

    try {
        $patientId = $patientModel->create($data);
        logAction($pdo, $_SESSION['user']['id'], 'Added new patient', 'patients', $patientId);
        
        // Send patient creation notification
        sendPatientNotification($pdo, $patientId, 'created', $_SESSION['user']['id']);
        
        redirectWithMessage(BASE_URL . "patients/list.php", "Patient added successfully");
    } catch (PDOException $e) {
        redirectWithMessage(BASE_URL . "patients/create.php", "Database error: " . $e->getMessage(), 'error');
    }
}

// UPDATE
if (isset($_POST['update_patient'])) {
    $id = intval($_POST['id']);
    $data = [
        'full_name' => $_POST['full_name'] ?? '',
        'gender' => $_POST['gender'] ?? '',
        'dob' => $_POST['dob'] ?? null,
        'address' => $_POST['address'] ?? '',
        'emergency_contact' => $_POST['emergency_contact'] ?? '',
        'diagnosis' => $_POST['diagnosis'] ?? '',
        'admission_date' => $_POST['admission_date'] ?? null,
        'discharge_date' => $_POST['discharge_date'] ?? null
    ];

    if (empty($data['full_name'])) {
        redirectWithMessage(BASE_URL . "patients/edit.php?id=$id", "Full name is required", 'error');
    }

    try {
        if ($patientModel->update($id, $data)) {
            logAction($pdo, $_SESSION['user']['id'], 'Updated patient record', 'patients', $id);
            
            // Send patient update notification
            sendPatientNotification($pdo, $id, 'updated', $_SESSION['user']['id']);
            
            redirectWithMessage(BASE_URL . "patients/list.php", "Patient updated successfully");
        } else {
            redirectWithMessage(BASE_URL . "patients/edit.php?id=$id", "Failed to update patient", 'error');
        }
    } catch (PDOException $e) {
        redirectWithMessage(BASE_URL . "patients/edit.php?id=$id", "Database error: " . $e->getMessage(), 'error');
    }
}

// DELETE
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);

    try {
        // Get patient details before deletion for notification
        $patient = $patientModel->find($id);
        
        if ($patientModel->delete($id)) {
            logAction($pdo, $_SESSION['user']['id'], 'Deleted patient', 'patients', $id);
            
            // Send patient deletion notification
            sendPatientNotification($pdo, $id, 'deleted', $_SESSION['user']['id']);
            
            redirectWithMessage(BASE_URL . "patients/list.php", "Patient deleted successfully");
        } else {
            redirectWithMessage(BASE_URL . "patients/list.php", "Failed to delete patient", 'error');
        }
    } catch (PDOException $e) {
        redirectWithMessage(BASE_URL . "patients/list.php", "Database error: " . $e->getMessage(), 'error');
    }
}
?>