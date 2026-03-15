<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../models/Prescription.php';
require_once '../models/Patient.php';
require_once '../models/Staff.php';
require_once '../helpers/auth.php';
require_once '../helpers/logger.php';
require_once '../helpers/notification_helper.php';

requireLogin();

$prescriptionModel = new Prescription($pdo);
$patientModel = new Patient($pdo);
$staffModel = new Staff($pdo);

// Helper function for flash messages
function redirectWithMessage($url, $message = '', $type = 'success') {
    $url .= strpos($url, '?') === false ? '?' : '&';
    $url .= $type . '=' . urlencode($message);
    header("Location: $url");
    exit;
}

$action = $_GET['action'] ?? '';

switch ($action) {
    // CREATE
    case 'store':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'appointment_id' => $_POST['appointment_id'] ?? null,
                'patient_id' => $_POST['patient_id'] ?? null,
                'staff_id' => $_POST['staff_id'] ?? null,
                'notes' => trim($_POST['notes'] ?? '')
            ];

            // Validation
            if (empty($data['patient_id'])) {
                redirectWithMessage(BASE_URL . "prescriptions/add.php", "Patient is required", 'error');
            }
            if (empty($data['staff_id'])) {
                redirectWithMessage(BASE_URL . "prescriptions/add.php", "Staff is required", 'error');
            }

            try {
                $id = $prescriptionModel->create($data);
                logAction($pdo, $_SESSION['user']['id'], 'Created prescription', 'prescriptions', $id);
                
                // Send prescription notification
                sendPrescriptionNotification($pdo, $id, 'created', $_SESSION['user']['id']);
                
                redirectWithMessage(BASE_URL . "prescriptions/list.php", "Prescription created successfully");
            } catch (PDOException $e) {
                redirectWithMessage(BASE_URL . "prescriptions/add.php", "Database error: " . $e->getMessage(), 'error');
            }
        }
        break;

    // UPDATE
    case 'update':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'id' => intval($_POST['id']),
                'appointment_id' => $_POST['appointment_id'] ?? null,
                'patient_id' => $_POST['patient_id'] ?? null,
                'staff_id' => $_POST['staff_id'] ?? null,
                'notes' => trim($_POST['notes'] ?? '')
            ];

            // Validation
            if (empty($data['patient_id'])) {
                redirectWithMessage(BASE_URL . "prescriptions/edit.php?id={$data['id']}", "Patient is required", 'error');
            }
            if (empty($data['staff_id'])) {
                redirectWithMessage(BASE_URL . "prescriptions/edit.php?id={$data['id']}", "Staff is required", 'error');
            }

            try {
                $prescriptionModel->update($data);
                logAction($pdo, $_SESSION['user']['id'], 'Updated prescription', 'prescriptions', $data['id']);
                
                // Send prescription update notification
                sendPrescriptionNotification($pdo, $data['id'], 'updated', $_SESSION['user']['id']);
                
                redirectWithMessage(BASE_URL . "prescriptions/list.php", "Prescription updated successfully");
            } catch (PDOException $e) {
                redirectWithMessage(BASE_URL . "prescriptions/edit.php?id={$data['id']}", "Database error: " . $e->getMessage(), 'error');
            }
        }
        break;

    // DELETE
    case 'delete':
        $id = intval($_GET['id'] ?? 0);
        if ($id) {
            try {
                // Get prescription details before deletion for notification
                $prescription = $prescriptionModel->find($id);
                
                $prescriptionModel->delete($id);
                logAction($pdo, $_SESSION['user']['id'], 'Deleted prescription', 'prescriptions', $id);
                
                // Send prescription deletion notification
                sendPrescriptionNotification($pdo, $id, 'deleted', $_SESSION['user']['id']);
                
                redirectWithMessage(BASE_URL . "prescriptions/list.php", "Prescription deleted successfully");
            } catch (PDOException $e) {
                redirectWithMessage(BASE_URL . "prescriptions/list.php", "Failed to delete prescription: " . $e->getMessage(), 'error');
            }
        }
        break;
}
?>