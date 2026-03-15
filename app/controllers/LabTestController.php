<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../models/LabTest.php';
require_once '../models/Patient.php';
require_once '../models/Staff.php';
require_once '../helpers/auth.php';
require_once '../helpers/logger.php';
require_once '../helpers/notification_helper.php';

requireLogin();

$labModel = new LabTest($pdo);
$patientModel = new Patient($pdo);
$staffModel = new Staff($pdo);
$action = $_GET['action'] ?? '';

// Helper function to redirect with flash message
function redirectWithMessage($url, $message = '', $type = 'success') {
    $url .= strpos($url, '?') === false ? '?' : '&';
    $url .= $type . '=' . urlencode($message);
    header("Location: $url");
    exit;
}

switch ($action) {

    case 'store':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Validation
            $patient_id   = $_POST['patient_id'] ?? '';
            $requested_by = $_POST['requested_by'] ?? '';
            $test_name    = $_POST['test_name'] ?? '';

            if (!$patient_id || !$requested_by || !$test_name) {
                redirectWithMessage(BASE_URL . "lab_tests/create.php", "Patient, requested by, and test name are required", 'error');
            }

            $data = [
                ':patient_id'   => $patient_id,
                ':requested_by' => $requested_by,
                ':test_name'    => $test_name,
                ':result'       => $_POST['result'] ?? null,
                ':status'       => $_POST['status'] ?? 'pending'
            ];

            try {
                $id = $labModel->create($data);
                logAction($pdo, $_SESSION['user']['id'], 'Created lab test', 'lab_tests', $id);
                
                // Send lab test notification
                sendLabTestNotification($pdo, $id, 'created', $_SESSION['user']['id']);
                
                redirectWithMessage(BASE_URL . "lab_tests/list.php", "Lab test created successfully");
            } catch (PDOException $e) {
                redirectWithMessage(BASE_URL . "lab_tests/create.php", "Database error: " . $e->getMessage(), 'error');
            }
        }
        break;

    case 'update':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? null;
            $test_name = $_POST['test_name'] ?? '';
            $status    = $_POST['status'] ?? '';

            if (!$id || !$test_name) {
                redirectWithMessage(BASE_URL . "lab_tests/edit.php?id=$id", "Test name is required", 'error');
            }

            $data = [
                ':id'        => $id,
                ':test_name' => $test_name,
                ':result'    => $_POST['result'] ?? null,
                ':status'    => $status
            ];

            try {
                $labModel->update($data);
                logAction($pdo, $_SESSION['user']['id'], 'Updated lab test', 'lab_tests', $id);
                
                // Send lab test update notification
                sendLabTestNotification($pdo, $id, 'updated', $_SESSION['user']['id']);
                
                redirectWithMessage(BASE_URL . "lab_tests/view.php?id=$id", "Lab test updated successfully");
            } catch (PDOException $e) {
                redirectWithMessage(BASE_URL . "lab_tests/edit.php?id=$id", "Database error: " . $e->getMessage(), 'error');
            }
        }
        break;

    case 'delete':
        $id = $_GET['id'] ?? null;
        if ($id) {
            try {
                // Get lab test details before deletion for notification
                $labTest = $labModel->find($id);
                
                $labModel->delete($id);
                logAction($pdo, $_SESSION['user']['id'], 'Deleted lab test', 'lab_tests', $id);
                
                // Send lab test deletion notification
                sendLabTestNotification($pdo, $id, 'deleted', $_SESSION['user']['id']);
                
                redirectWithMessage(BASE_URL . "lab_tests/list.php", "Lab test deleted successfully");
            } catch (PDOException $e) {
                redirectWithMessage(BASE_URL . "lab_tests/list.php", "Failed to delete lab test: " . $e->getMessage(), 'error');
            }
        }
        break;
}
?>