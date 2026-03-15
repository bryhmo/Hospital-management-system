<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Appointment.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../helpers/auth.php';
require_once __DIR__ . '/../helpers/logger.php';
require_once __DIR__ . '/../helpers/notification_helper.php';

requireLogin();

$appointmentModel = new Appointment($pdo);
require_once __DIR__ . '/../models/Patient.php';
require_once __DIR__ . '/../models/Staff.php';

$patientModel = new Patient($pdo);
$staffModel = new Staff($pdo);

// ✅ CREATE
if (isset($_POST['create_appointment'])) {
    $userRole = $_SESSION['user']['role'];
    $userId   = $_SESSION['user']['id'];

    // Determine the patient_id based on role
    if ($userRole === 'patient') {
        $patient = $patientModel->forUser($userId);
        $patient_id = $patient['id'] ?? null;
    } else {
        $patient_id = $_POST['patient_id'] ?? null;
    }

    $data = [
        'patient_id'       => $patient_id,
        'staff_id'         => $_POST['staff_id'] ?? null,
        'appointment_date' => $_POST['appointment_date'] ?? null,
        'purpose'          => $_POST['purpose'] ?? null,
        'status'           => $_POST['status'] ?? 'scheduled',
        'notes'            => $_POST['notes'] ?? ''
    ];

    try {
        // Extra validation
        if (!$data['patient_id']) {
            throw new Exception("Invalid patient selection");
        }

        $created = $appointmentModel->create($data);
        if ($created) {
            $appointmentId = $pdo->lastInsertId();
            logAction($pdo, $userId, 'Created appointment', 'appointments', $appointmentId);

            // Send notification
            sendAppointmentNotification($pdo, $appointmentId, 'created', $userId);

            header("Location: " . BASE_URL . "appointments/manage.php?success=Appointment created successfully");
            exit;
        } else {
            throw new Exception("Failed to create appointment");
        }
    } catch (Exception $e) {
        header("Location: " . BASE_URL . "appointments/create.php?error=" . urlencode($e->getMessage()));
        exit;
    }
}

// ✅ UPDATE
if (isset($_POST['update_appointment'])) {
    $userRole = $_SESSION['user']['role'];
    $userId   = $_SESSION['user']['id'];
    $id = intval($_POST['id']);

    // Determine the patient_id based on role
    if ($userRole === 'patient') {
        $patient = $patientModel->forUser($userId);
        $patient_id = $patient['id'] ?? null;
    } else {
        $patient_id = $_POST['patient_id'] ?? null;
    }

    $data = [
        'patient_id'       => $patient_id,
        'staff_id'         => $_POST['staff_id'] ?? null,
        'appointment_date' => $_POST['appointment_date'] ?? null,
        'purpose'          => $_POST['purpose'] ?? null,
        'status'           => $_POST['status'] ?? 'scheduled',
        'notes'            => $_POST['notes'] ?? ''
    ];

    try {
        if (!$data['patient_id']) {
            throw new Exception("Invalid patient selection");
        }

        if ($appointmentModel->update($id, $data)) {
            logAction($pdo, $userId, 'Updated appointment', 'appointments', $id);

            // Send notification
            sendAppointmentNotification($pdo, $id, 'updated', $userId);

            header("Location: " . BASE_URL . "appointments/manage.php?success=Appointment updated successfully");
            exit;
        } else {
            throw new Exception("Failed to update appointment");
        }
    } catch (Exception $e) {
        header("Location: " . BASE_URL . "appointments/edit.php?id=$id&error=" . urlencode($e->getMessage()));
        exit;
    }
}

// ✅ DELETE
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    try {
        // Get appointment details before deletion for notification
        $appointment = $appointmentModel->find($id);

        if ($appointmentModel->delete($id)) {
            logAction($pdo, $_SESSION['user']['id'], 'Deleted appointment', 'appointments', $id);

            // Send cancellation notification
            sendAppointmentNotification($pdo, $id, 'cancelled', $_SESSION['user']['id']);

            header("Location: " . BASE_URL . "appointments/manage.php?success=Appointment deleted successfully");
            exit;
        } else {
            throw new Exception("Failed to delete appointment");
        }
    } catch (Exception $e) {
        header("Location: " . BASE_URL . "appointments/manage.php?error=" . urlencode($e->getMessage()));
        exit;
    }
}

// ✅ Retrieve all appointments if needed
$appointments = $appointmentModel->all() ?? [];
