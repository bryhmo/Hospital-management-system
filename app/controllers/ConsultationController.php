<?php
// ConsultationController.php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../helpers/email.php';
require_once '../helpers/auth.php';
require_once '../models/Consultation.php';

requireLogin();

// Create Consultation model
$consultation = new Consultation($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if it's an update/delete request
    if (isset($_POST['action'])) {
        handleConsultationAction($consultation);
        exit;
    }
    
    // Handle consultation creation
    handleConsultationCreation($consultation);
    exit;
}

function handleConsultationCreation($consultation) {
    $firstName = htmlspecialchars(strip_tags($_POST['firstName'] ?? ''));
    $lastName = htmlspecialchars(strip_tags($_POST['lastName'] ?? ''));
    $email = htmlspecialchars(strip_tags($_POST['email'] ?? ''));
    $phone = htmlspecialchars(strip_tags($_POST['phone'] ?? ''));
    $service = htmlspecialchars(strip_tags($_POST['service'] ?? ''));
    $message = htmlspecialchars(strip_tags($_POST['message'] ?? ''));

    // Validate required fields
    if (empty($firstName) || empty($lastName) || empty($email) || empty($service)) {
        header("Location: " . BASE_URL . "index.php?error=1#contact");
        exit();
    }

    $data = [
        'firstName' => $firstName,
        'lastName' => $lastName,
        'email' => $email,
        'phone' => $phone,
        'service' => $service,
        'message' => $message
    ];

    if ($consultation->create($data)) {
        $emailHelper = new EmailHelper();

        // Send confirmation email to user
        $userEmailSent = $emailHelper->sendConsultationConfirmation($email, $firstName . ' ' . $lastName, $service);

        // Send notification email to admin
        $adminEmailSent = $emailHelper->sendConsultationNotification($email, $firstName . ' ' . $lastName, $service, $phone, $message);

        header("Location: " . BASE_URL . "thank_you.php");
        exit();
    } else {
        header("Location: " . BASE_URL . "index.php?error=1#contact");
        exit();
    }
}

function handleConsultationAction($consultation) {
    if (!hasRole('admin')) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }

    $action = $_POST['action'] ?? '';
    $id = $_POST['id'] ?? null;

    if (!$id) {
        echo json_encode(['success' => false, 'message' => 'Missing consultation ID']);
        exit;
    }

    $emailHelper = new EmailHelper();
    $consultationData = $consultation->getById($id);

    if (!$consultationData) {
        echo json_encode(['success' => false, 'message' => 'Consultation not found']);
        exit;
    }

    switch ($action) {
        case 'update_status':
            $status = $_POST['status'] ?? null;
            $notes = $_POST['notes'] ?? null;
            
            if ($consultation->updateStatus($id, $status, $notes)) {
                // Send status update email to user
                $emailHelper->sendConsultationUpdate(
                    $consultationData['email'],
                    $consultationData['first_name'] . ' ' . $consultationData['last_name'],
                    $consultationData,
                    'status_update'
                );
                echo json_encode(['success' => true, 'message' => 'Status updated successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to update status']);
            }
            break;

        case 'assign_staff':
            $staffId = $_POST['staff_id'] ?? null;
            $appointmentDate = $_POST['appointment_date'] ?? null;
            $instructions = $_POST['instructions'] ?? null;
            
            if ($consultation->assignToStaff($id, $staffId, $appointmentDate, $instructions)) {
                // Send assignment email to user
                $updatedData = $consultation->getById($id);
                $emailHelper->sendConsultationUpdate(
                    $consultationData['email'],
                    $consultationData['first_name'] . ' ' . $consultationData['last_name'],
                    $updatedData,
                    'assignment'
                );
                echo json_encode(['success' => true, 'message' => 'Consultation assigned successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to assign consultation']);
            }
            break;

        case 'update_consultation':
            $data = [
                'status' => $_POST['status'] ?? 'pending',
                'assigned_to' => $_POST['assigned_to'] ?? null,
                'appointment_date' => $_POST['appointment_date'] ?? null,
                'instructions' => $_POST['instructions'] ?? null,
                'admin_notes' => $_POST['admin_notes'] ?? null
            ];
            
            if ($consultation->updateConsultation($id, $data)) {
                // Send comprehensive update email to user
                $updatedData = $consultation->getById($id);
                $emailHelper->sendConsultationUpdate(
                    $consultationData['email'],
                    $consultationData['first_name'] . ' ' . $consultationData['last_name'],
                    $updatedData,
                    'comprehensive_update'
                );
                echo json_encode(['success' => true, 'message' => 'Consultation updated successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to update consultation']);
            }
            break;

        case 'delete':
            if ($consultation->delete($id)) {
                echo json_encode(['success' => true, 'message' => 'Consultation deleted successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to delete consultation']);
            }
            break;

        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
            break;
    }
}
