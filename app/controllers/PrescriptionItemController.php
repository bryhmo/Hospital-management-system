<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../models/PrescriptionItem.php';
require_once '../models/Prescription.php';
require_once '../models/Patient.php';
require_once '../models/Staff.php';
require_once '../helpers/auth.php';
require_once '../helpers/logger.php';
require_once '../helpers/notification_helper.php';

requireLogin();

$itemModel = new PrescriptionItem($pdo);
$prescriptionModel = new Prescription($pdo);
$patientModel = new Patient($pdo);
$staffModel = new Staff($pdo);
$action = $_GET['action'] ?? '';

switch ($action) {
    case 'store':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                ':prescription_id' => $_POST['prescription_id'],
                ':drug_id' => $_POST['drug_id'],
                ':dosage' => $_POST['dosage'],
                ':duration' => $_POST['duration']
            ];
            $id = $itemModel->create($data);
            logAction($pdo, $_SESSION['user']['id'], 'Added prescription item', 'prescription_items', $id);
            
            // Send prescription item notification
            sendPrescriptionItemNotification($pdo, $id, 'added', $_SESSION['user']['id']);
            
            header("Location: " . BASE_URL . "prescriptions/view.php?id=" . $_POST['prescription_id']);
            exit;
        }
        break;

    case 'update':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                ':id' => $_POST['id'],
                ':drug_id' => $_POST['drug_id'],
                ':dosage' => $_POST['dosage'],
                ':duration' => $_POST['duration']
            ];
            $itemModel->update($data);
            logAction($pdo, $_SESSION['user']['id'], 'Updated prescription item', 'prescription_items', $_POST['id']);
            
            // Send prescription item update notification
            sendPrescriptionItemNotification($pdo, $_POST['id'], 'updated', $_SESSION['user']['id']);
            
            header("Location: " . BASE_URL . "prescriptions/view.php?id=" . $_POST['prescription_id']);
            exit;
        }
        break;

    case 'delete':
        $id = $_GET['id'] ?? null;
        $prescription_id = $_GET['prescription_id'] ?? null;
        if ($id) {
            // Get prescription item details before deletion for notification
            $item = $itemModel->find($id);
            
            $itemModel->delete($id);
            logAction($pdo, $_SESSION['user']['id'], 'Deleted prescription item', 'prescription_items', $id);
            
            // Send prescription item deletion notification
            sendPrescriptionItemNotification($pdo, $id, 'removed', $_SESSION['user']['id']);
        }
        header("Location: " . BASE_URL . "prescriptions/view.php?id=" . $prescription_id);
        exit;
}
?>