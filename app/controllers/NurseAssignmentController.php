<?php
// /app/controllers/NurseAssignmentController.php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/NurseAssignment.php';
require_once __DIR__ . '/../models/Patient.php';
require_once __DIR__ . '/../models/Staff.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../helpers/auth.php';
require_once __DIR__ . '/../helpers/logger.php';
require_once __DIR__ . '/../helpers/notification_helper.php';

requireLogin();

$nurseAssignmentModel = new NurseAssignment($pdo);
$patientModel = new Patient($pdo);
$staffModel = new Staff($pdo);

// ✅ Simple redirect function
function redirect($url)
{
    header("Location: $url");
    exit;
}

// CREATE Nurse Assignment
if (isset($_POST['create_nurse_assignment'])) {
    $data = [
        'patient_id' => $_POST['patient_id'] ?? null,
        'nurse_id' => $_POST['nurse_id'] ?? null,
        'assigned_by' => $_SESSION['user']['id'],
        'assignment_date' => $_POST['assignment_date'] ?? date('Y-m-d'),
        'shift' => $_POST['shift'] ?? 'morning',
        'notes' => $_POST['notes'] ?? '',
        'status' => $_POST['status'] ?? 'active'
    ];

    // Validation
    if (empty($data['patient_id']) || empty($data['nurse_id'])) {
        $_SESSION['error'] = "Patient and Nurse are required";
        redirect(BASE_URL . "patients/nurse-assignments.php?patient_id=" . $data['patient_id']);
    }

    // Check for duplicate assignment
    if ($nurseAssignmentModel->isAlreadyAssigned($data['patient_id'], $data['nurse_id'], $data['assignment_date'], $data['shift'])) {
        $_SESSION['error'] = "This nurse is already assigned to this patient for the selected shift and date";
        redirect(BASE_URL . "patients/nurse-assignments.php?patient_id=" . $data['patient_id']);
    }

    try {
        if ($nurseAssignmentModel->create($data)) {
            logAction($pdo, $_SESSION['user']['id'], 'Assigned nurse to patient', 'patient_nurse_assignments');
            
            // Send nurse assignment notification
            sendNurseAssignmentNotification($pdo, $data['patient_id'], $data['nurse_id'], 'assigned', $_SESSION['user']['id']);
            
            $_SESSION['success'] = "Nurse assigned successfully";
        } else {
            $_SESSION['error'] = "Failed to assign nurse";
        }
    } catch (PDOException $e) {
        $_SESSION['error'] = "Database error: " . $e->getMessage();
    }

    redirect(BASE_URL . "patients/nurse-assignments.php?patient_id=" . $data['patient_id']);
}

// UPDATE Nurse Assignment
if (isset($_POST['update_nurse_assignment'])) {
    $id = intval($_POST['id']);
    $data = [
        'nurse_id' => $_POST['nurse_id'] ?? null,
        'assignment_date' => $_POST['assignment_date'] ?? date('Y-m-d'),
        'shift' => $_POST['shift'] ?? 'morning',
        'notes' => $_POST['notes'] ?? '',
        'status' => $_POST['status'] ?? 'active'
    ];

    $currentAssignment = $nurseAssignmentModel->find($id);

    if (!$currentAssignment) {
        $_SESSION['error'] = "Assignment not found";
        redirect(BASE_URL . "patients/nurse-assignments.php");
    }

    // Check for duplicate assignment (excluding current one)
    if ($nurseAssignmentModel->isAlreadyAssigned($currentAssignment['patient_id'], $data['nurse_id'], $data['assignment_date'], $data['shift'], $id)) {
        $_SESSION['error'] = "This nurse is already assigned to this patient for the selected shift and date";
        redirect(BASE_URL . "patients/nurse-assignments.php?patient_id=" . $currentAssignment['patient_id']);
    }

    try {
        if ($nurseAssignmentModel->update($id, $data)) {
            logAction($pdo, $_SESSION['user']['id'], 'Updated nurse assignment', 'patient_nurse_assignments', $id);
            
            // Send nurse assignment update notification
            sendNurseAssignmentNotification($pdo, $currentAssignment['patient_id'], $data['nurse_id'], 'updated', $_SESSION['user']['id']);
            
            $_SESSION['success'] = "Assignment updated successfully";
        } else {
            $_SESSION['error'] = "Failed to update assignment";
        }
    } catch (PDOException $e) {
        $_SESSION['error'] = "Database error: " . $e->getMessage();
    }

    redirect(BASE_URL . "patients/nurse-assignments.php?patient_id=" . $currentAssignment['patient_id']);
}

// DELETE Nurse Assignment
if (isset($_GET['delete_assignment'])) {
    $id = intval($_GET['delete_assignment']);
    $assignment = $nurseAssignmentModel->find($id);

    if (!$assignment) {
        $_SESSION['error'] = "Assignment not found";
        redirect(BASE_URL . "patients/nurse-assignments.php");
    }

    try {
        if ($nurseAssignmentModel->delete($id)) {
            logAction($pdo, $_SESSION['user']['id'], 'Deleted nurse assignment', 'patient_nurse_assignments', $id);
            
            // Send nurse assignment deletion notification
            sendNurseAssignmentNotification($pdo, $assignment['patient_id'], $assignment['nurse_id'], 'removed', $_SESSION['user']['id']);
            
            $_SESSION['success'] = "Assignment deleted successfully";
        } else {
            $_SESSION['error'] = "Failed to delete assignment";
        }
    } catch (PDOException $e) {
        $_SESSION['error'] = "Database error: " . $e->getMessage();
    }

    redirect(BASE_URL . "patients/nurse-assignments.php?patient_id=" . $assignment['patient_id']);
}
?>