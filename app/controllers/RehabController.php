<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../models/Rehabilitation.php';
require_once '../models/Patient.php';
require_once '../models/Staff.php';
require_once '../helpers/auth.php';
require_once '../helpers/logger.php';
require_once '../helpers/notification_helper.php';

requireLogin();

$rehabModel = new Rehabilitation($pdo);
$patientModel = new Patient($pdo);
$staffModel = new Staff($pdo);

// Helper for flash messages
function redirectWithMessage($url, $message = '', $type = 'success')
{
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
                'patient_id'        => $_POST['patient_id'] ?? null,
                'therapist_id'      => $_POST['therapist_id'] ?? null,
                'assistant_therapist_id' => $_POST['assistant_therapist_id'] ?? null,
                'session_date'      => $_POST['session_date'] ?? null,
                'session_type'      => $_POST['session_type'] ?? 'individual',
                'therapy_type'      => $_POST['therapy_type'] ?? 'general',
                'duration'          => $_POST['duration'] ?? 60,
                'notes'             => trim($_POST['notes'] ?? ''),
                'progress_score'    => $_POST['progress_score'] ?? 0,
                'treatment_plan_id' => $_POST['treatment_plan_id'] ?? null,
                'attendance'        => $_POST['attendance'] ?? 'present'
            ];

            // 🔒 Therapist self-assignment
            if ($_SESSION['user']['role'] === 'therapist') {
                $stmt = $pdo->prepare("SELECT id FROM staff WHERE user_id = :uid LIMIT 1");
                $stmt->execute([':uid' => $_SESSION['user']['id']]);
                $staffId = $stmt->fetchColumn();
                $data['therapist_id'] = $staffId ?: null;
            }

            // Validation
            if (empty($data['patient_id'])) {
                redirectWithMessage(BASE_URL . "rehab/add.php", "Patient is required", 'error');
            }
            if (empty($data['therapist_id'])) {
                redirectWithMessage(BASE_URL . "rehab/add.php", "Therapist is required", 'error');
            }

            try {
                $id = $rehabModel->create($data);
                logAction($pdo, $_SESSION['user']['id'], 'Created rehabilitation session', 'rehabilitation_sessions', $id);
                
                // Send rehabilitation session notification
                sendRehabilitationNotification($pdo, $id, 'created', $_SESSION['user']['id']);
                
                redirectWithMessage(BASE_URL . "rehab/list.php", "Rehabilitation session created successfully");
            } catch (PDOException $e) {
                redirectWithMessage(BASE_URL . "rehab/add.php", "Database error: " . $e->getMessage(), 'error');
            }
        }
        break;

    // UPDATE
    case 'update':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'id'                => intval($_POST['id']),
                'patient_id'        => $_POST['patient_id'] ?? null,
                'therapist_id'      => $_POST['therapist_id'] ?? null,
                'assistant_therapist_id' => $_POST['assistant_therapist_id'] ?? null,
                'session_date'      => $_POST['session_date'] ?? null,
                'session_type'      => $_POST['session_type'] ?? 'individual',
                'therapy_type'      => $_POST['therapy_type'] ?? 'general',
                'duration'          => $_POST['duration'] ?? 60,
                'notes'             => trim($_POST['notes'] ?? ''),
                'progress_score'    => $_POST['progress_score'] ?? 0,
                'treatment_plan_id' => $_POST['treatment_plan_id'] ?? null,
                'attendance'        => $_POST['attendance'] ?? 'present'
            ];

            // Validation
            if (empty($data['patient_id'])) {
                redirectWithMessage(BASE_URL . "rehab/edit.php?id={$data['id']}", "Patient is required", 'error');
            }
            if (empty($data['therapist_id'])) {
                redirectWithMessage(BASE_URL . "rehab/edit.php?id={$data['id']}", "Therapist is required", 'error');
            }

            try {
                $rehabModel->update($data);
                logAction($pdo, $_SESSION['user']['id'], 'Updated rehabilitation session', 'rehabilitation_sessions', $data['id']);
                
                // Send rehabilitation session update notification
                sendRehabilitationNotification($pdo, $data['id'], 'updated', $_SESSION['user']['id']);
                
                redirectWithMessage(BASE_URL . "rehab/list.php", "Rehabilitation session updated successfully");
            } catch (PDOException $e) {
                redirectWithMessage(BASE_URL . "rehab/edit.php?id={$data['id']}", "Database error: " . $e->getMessage(), 'error');
            }
        }
        break;

    // DELETE
    case 'delete':
        $id = intval($_GET['id'] ?? 0);
        if ($id) {
            try {
                // Get rehabilitation session details before deletion for notification
                $session = $rehabModel->find($id);
                
                $rehabModel->delete($id);
                logAction($pdo, $_SESSION['user']['id'], 'Deleted rehabilitation session', 'rehabilitation_sessions', $id);
                
                // Send rehabilitation session deletion notification
                sendRehabilitationNotification($pdo, $id, 'deleted', $_SESSION['user']['id']);
                
                redirectWithMessage(BASE_URL . "rehab/list.php", "Rehabilitation session deleted successfully");
            } catch (PDOException $e) {
                redirectWithMessage(BASE_URL . "rehab/list.php", "Failed to delete rehabilitation session: " . $e->getMessage(), 'error');
            }
        }
        break;
}
?>