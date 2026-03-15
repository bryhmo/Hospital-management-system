<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../models/TreatmentPlan.php';
require_once '../models/Patient.php';
require_once '../models/Staff.php';
require_once '../helpers/auth.php';
require_once '../helpers/logger.php';
require_once '../helpers/notification_helper.php';

requireLogin();

$tpModel = new TreatmentPlan($pdo);
$patientModel = new Patient($pdo);
$staffModel = new Staff($pdo);
$patients = $patientModel->all() ?? [];
$staff = $staffModel->all() ?? [];

// Helper for flash messages
function redirectWithMessage($url, $message = '', $type = 'success') {
    $url .= strpos($url, '?') === false ? '?' : '&';
    $url .= $type . '=' . urlencode($message);
    header("Location: $url");
    exit;
}

// CREATE
if (isset($_POST['create_treatment_plan'])) {
    try {
        // Basic validation example (adjust as needed)
        if (empty($_POST['patient_id']) || empty($_POST['plan_name'])) {
            redirectWithMessage(BASE_URL . "treatment_plans/add.php", "Patient and plan name are required.", 'error');
        }

        $id = $tpModel->create($_POST);
        logAction($pdo, $_SESSION['user']['id'], 'Created treatment plan', 'treatment_plans', $id);
        
        // Send treatment plan notification
        sendTreatmentPlanNotification($pdo, $id, 'created', $_SESSION['user']['id']);
        
        redirectWithMessage(BASE_URL . "treatment_plans/list.php", "Treatment plan added successfully.");
    } catch (PDOException $e) {
        redirectWithMessage(BASE_URL . "treatment_plans/add.php", "Failed to create treatment plan: " . $e->getMessage(), 'error');
    }
}

// UPDATE
if (isset($_POST['update_treatment_plan'])) {
    try {
        $id = $_POST['id'] ?? null;
        if (!$id) {
            redirectWithMessage(BASE_URL . "treatment_plans/list.php", "Invalid treatment plan ID.", 'error');
        }

        if (empty($_POST['patient_id']) || empty($_POST['plan_name'])) {
            redirectWithMessage(BASE_URL . "treatment_plans/edit.php?id={$id}", "Patient and plan name are required.", 'error');
        }

        $tpModel->update($id, $_POST);
        logAction($pdo, $_SESSION['user']['id'], 'Updated treatment plan', 'treatment_plans', $id);
        
        // Send treatment plan update notification
        sendTreatmentPlanNotification($pdo, $id, 'updated', $_SESSION['user']['id']);
        
        redirectWithMessage(BASE_URL . "treatment_plans/list.php", "Treatment plan updated successfully.");
    } catch (PDOException $e) {
        redirectWithMessage(BASE_URL . "treatment_plans/edit.php?id={$id}", "Failed to update treatment plan: " . $e->getMessage(), 'error');
    }
}

// DELETE
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    try {
        // Get treatment plan details before deletion for notification
        $plan = $tpModel->find($id);
        
        $tpModel->delete($id);
        logAction($pdo, $_SESSION['user']['id'], 'Deleted treatment plan', 'treatment_plans', $id);
        
        // Send treatment plan deletion notification
        sendTreatmentPlanNotification($pdo, $id, 'deleted', $_SESSION['user']['id']);
        
        redirectWithMessage(BASE_URL . "treatment_plans/list.php", "Treatment plan deleted successfully.");
    } catch (PDOException $e) {
        redirectWithMessage(BASE_URL . "treatment_plans/list.php", "Failed to delete treatment plan: " . $e->getMessage(), 'error');
    }
}
?>