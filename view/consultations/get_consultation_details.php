<?php
require_once '../../app/config/config.php';
require_once '../../app/config/database.php';
require_once '../../app/helpers/auth.php';
require_once '../../app/models/Consultation.php';

requireLogin();

if (!hasRole('admin')) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$consultation = new Consultation($pdo);

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    $consultationData = $consultation->getById($id);
    
    if ($consultationData) {
        echo json_encode(['success' => true, 'consultation' => $consultationData]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Consultation not found']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Missing consultation ID']);
}
?>