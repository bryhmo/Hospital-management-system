<?php
require_once '../../app/config/config.php';
require_once '../../app/config/database.php';
require_once '../../app/models/Rehabilitation.php';
require_once '../../app/helpers/auth.php';
requireLogin();

header('Content-Type: application/json');

$patientId = $_GET['patient_id'] ?? null;

if (!$patientId) {
    echo json_encode(['success' => false, 'message' => 'No patient ID provided.']);
    exit;
}

$rehabModel = new Rehabilitation($pdo);
$plans = $rehabModel->getTreatmentPlansByPatient($patientId);

echo json_encode(['success' => true, 'plans' => $plans]);
