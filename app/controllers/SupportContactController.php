<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../models/SupportContact.php';
require_once '../models/Patient.php';
require_once '../helpers/auth.php';
require_once '../helpers/logger.php';
require_once '../helpers/notification_helper.php';

requireLogin();

$model = new SupportContact($pdo);
$patientModel = new Patient($pdo);

// Helper for flash messages
function redirectWithMessage($url, $message = '', $type = 'success') {
    $url .= strpos($url, '?') === false ? '?' : '&';
    $url .= $type . '=' . urlencode($message);
    header("Location: $url");
    exit;
}

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'store':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'patient_id' => $_POST['patient_id'] ?? null,
                'name' => trim($_POST['name'] ?? ''),
                'relation' => trim($_POST['relation'] ?? ''),
                'contact' => trim($_POST['contact'] ?? ''),
                'involvement_level' => trim($_POST['involvement_level'] ?? ''),
                'notes' => trim($_POST['notes'] ?? '')
            ];

            // Basic validation
            if (empty($data['patient_id']) || empty($data['name']) || empty($data['contact'])) {
                redirectWithMessage(BASE_URL . "support_contacts/add.php", "Patient, name, and contact are required.", 'error');
            }

            try {
                $id = $model->create($data);
                logAction($pdo, $_SESSION['user']['id'], 'Added new support contact', 'support_contacts', $id);
                
                // Send support contact notification
                sendSupportContactNotification($pdo, $id, 'created', $_SESSION['user']['id']);
                
                redirectWithMessage(BASE_URL . "support_contacts/list.php", "Support contact added successfully.");
            } catch (PDOException $e) {
                redirectWithMessage(BASE_URL . "support_contacts/add.php", "Failed to add support contact: " . $e->getMessage(), 'error');
            }
        }
        break;

    case 'update':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'id' => $_POST['id'] ?? null,
                'patient_id' => $_POST['patient_id'] ?? null,
                'name' => trim($_POST['name'] ?? ''),
                'relation' => trim($_POST['relation'] ?? ''),
                'contact' => trim($_POST['contact'] ?? ''),
                'involvement_level' => trim($_POST['involvement_level'] ?? ''),
                'notes' => trim($_POST['notes'] ?? '')
            ];

            if (empty($data['id']) || empty($data['patient_id']) || empty($data['name']) || empty($data['contact'])) {
                redirectWithMessage(BASE_URL . "support_contacts/edit.php?id={$data['id']}", "Patient, name, and contact are required.", 'error');
            }

            try {
                $model->update($data);
                logAction($pdo, $_SESSION['user']['id'], 'Updated support contact', 'support_contacts', $data['id']);
                
                // Send support contact update notification
                sendSupportContactNotification($pdo, $data['id'], 'updated', $_SESSION['user']['id']);
                
                redirectWithMessage(BASE_URL . "support_contacts/list.php", "Support contact updated successfully.");
            } catch (PDOException $e) {
                redirectWithMessage(BASE_URL . "support_contacts/edit.php?id={$data['id']}", "Failed to update support contact: " . $e->getMessage(), 'error');
            }
        }
        break;

    case 'delete':
        $id = $_GET['id'] ?? null;
        if (!$id) {
            redirectWithMessage(BASE_URL . "support_contacts/list.php", "Invalid contact ID.", 'error');
        }

        try {
            // Get support contact details before deletion for notification
            $contact = $model->find($id);
            
            $model->delete($id);
            logAction($pdo, $_SESSION['user']['id'], 'Deleted support contact', 'support_contacts', $id);
            
            // Send support contact deletion notification
            sendSupportContactNotification($pdo, $id, 'deleted', $_SESSION['user']['id']);
            
            redirectWithMessage(BASE_URL . "support_contacts/list.php", "Support contact deleted successfully.");
        } catch (PDOException $e) {
            redirectWithMessage(BASE_URL . "support_contacts/list.php", "Failed to delete support contact: " . $e->getMessage(), 'error');
        }
        break;

    default:
        redirectWithMessage(BASE_URL . "support_contacts/list.php", "Invalid action.", 'error');
        break;
}
?>