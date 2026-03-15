<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../models/Assessment.php';
require_once '../models/Patient.php';
require_once '../models/Staff.php';
require_once '../helpers/auth.php';
require_once '../helpers/logger.php';
require_once '../helpers/notification_helper.php';

requireLogin();

$assessmentModel = new Assessment($pdo);
$patientModel = new Patient($pdo);
$staffModel = new Staff($pdo);
$action = $_GET['action'] ?? '';

switch ($action) {

    // ✅ CREATE
    case 'store':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'patient_id' => $_POST['patient_id'] ?? null,
                'staff_id' => $_POST['staff_id'] ?? null,
                'assessment_type' => $_POST['assessment_type'] ?? '',
                'score' => $_POST['score'] ?? null,
                'remarks' => $_POST['remarks'] ?? '',
                'assessed_on' => $_POST['assessed_on'] ?? date('Y-m-d')
            ];

            try {
                $id = $assessmentModel->create($data);
                if ($id) {
                    logAction($pdo, $_SESSION['user']['id'], 'Created assessment', 'assessments', $id);
                    
                    // Send assessment notification
                    sendAssessmentNotification($pdo, $id, 'created', $_SESSION['user']['id']);
                    
                    header("Location: " . BASE_URL . "assessments/list.php?success=Assessment created successfully");
                    exit;
                } else {
                    throw new Exception("Failed to create assessment");
                }
            } catch (Exception $e) {
                header("Location: " . BASE_URL . "assessments/create.php?error=" . urlencode($e->getMessage()));
                exit;
            }
        }
        break;

    // ✅ UPDATE
    case 'update':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'id' => $_POST['id'],
                'patient_id' => $_POST['patient_id'] ?? null,
                'staff_id' => $_POST['staff_id'] ?? null,
                'assessment_type' => $_POST['assessment_type'] ?? '',
                'score' => $_POST['score'] ?? null,
                'remarks' => $_POST['remarks'] ?? '',
                'assessed_on' => $_POST['assessed_on'] ?? date('Y-m-d')
            ];

            try {
                if ($assessmentModel->update($data)) {
                    logAction($pdo, $_SESSION['user']['id'], 'Updated assessment', 'assessments', $data['id']);
                    
                    // Send assessment notification
                    sendAssessmentNotification($pdo, $data['id'], 'updated', $_SESSION['user']['id']);
                    
                    header("Location: " . BASE_URL . "assessments/list.php?success=Assessment updated successfully");
                    exit;
                } else {
                    throw new Exception("Failed to update assessment");
                }
            } catch (Exception $e) {
                header("Location: " . BASE_URL . "assessments/edit.php?id=" . $data['id'] . "&error=" . urlencode($e->getMessage()));
                exit;
            }
        }
        break;

    // ✅ DELETE
    case 'delete':
        $id = $_GET['id'] ?? null;
        if ($id) {
            try {
                // Get assessment details before deletion for notification
                $assessment = $assessmentModel->find($id);
                
                if ($assessmentModel->delete($id)) {
                    logAction($pdo, $_SESSION['user']['id'], 'Deleted assessment', 'assessments', $id);
                    
                    // Send assessment notification
                    sendAssessmentNotification($pdo, $id, 'deleted', $_SESSION['user']['id']);
                    
                    header("Location: " . BASE_URL . "assessments/list.php?success=Assessment deleted successfully");
                    exit;
                } else {
                    throw new Exception("Failed to delete assessment");
                }
            } catch (Exception $e) {
                header("Location: " . BASE_URL . "assessments/list.php?error=" . urlencode($e->getMessage()));
                exit;
            }
        }
        break;

    default:
        header("Location: " . BASE_URL . "assessments/list.php?error=Invalid action");
        exit;
}
?>