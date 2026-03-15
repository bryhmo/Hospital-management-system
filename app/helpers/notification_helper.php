<?php
// app/helpers/notification_helper.php

function sendAppointmentNotification($pdo, $appointmentId, $action, $currentUserId)
{
    require_once __DIR__ . '/../models/Notification.php';
    require_once __DIR__ . '/../models/Appointment.php';
    require_once __DIR__ . '/../models/Patient.php';
    require_once __DIR__ . '/../models/Staff.php';

    $notificationModel = new Notification($pdo);
    $appointmentModel = new Appointment($pdo);
    $patientModel = new Patient($pdo);
    $staffModel = new Staff($pdo);

    // Get appointment details with relations
    $appointment = $appointmentModel->findWithRelations($appointmentId);
    if (!$appointment) return false;

    $patientName = $appointment['patient_name'] ?? 'Unknown patient';
    $staffName = $appointment['staff_name'] ?? '';
    $date = $appointment['appointment_date'] ?? '';

    switch ($action) {
        case 'created':
            $message = "New appointment for $patientName with $staffName on $date";
            $type = 'info';
            break;
        case 'updated':
            $message = "Appointment updated for $patientName on $date";
            $type = 'warning';
            break;
        case 'cancelled':
            $message = "Appointment cancelled for $patientName on $date";
            $type = 'error';
            break;
        default:
            $message = "Appointment updated for $patientName";
            $type = 'info';
    }

    $userIdsToNotify = getUsersToNotifyForAppointment($pdo, $appointment, $currentUserId);

    if (!empty($userIdsToNotify)) {
        return $notificationModel->createForUsers($userIdsToNotify, [
            'message' => $message,
            'type' => $type,
            'related_type' => 'appointment',
            'related_id' => $appointmentId
        ]);
    }

    return true;
}

function sendAssessmentNotification($pdo, $assessmentId, $action, $currentUserId)
{
    require_once __DIR__ . '/../models/Notification.php';
    require_once __DIR__ . '/../models/Assessment.php';
    require_once __DIR__ . '/../models/Patient.php';
    require_once __DIR__ . '/../models/Staff.php';

    $notificationModel = new Notification($pdo);
    $assessmentModel = new Assessment($pdo);
    $patientModel = new Patient($pdo);
    $staffModel = new Staff($pdo);

    // Get assessment details
    $assessment = $assessmentModel->find($assessmentId);
    if (!$assessment) return false;

    $patientName = $assessment['patient_name'] ?? 'Unknown patient';
    $assessmentType = $assessment['assessment_type'] ?? '';
    $score = $assessment['score'] ?? '';

    switch ($action) {
        case 'created':
            $message = "New assessment created: $assessmentType for $patientName (Score: $score)";
            $type = 'info';
            break;
        case 'updated':
            $message = "Assessment updated: $assessmentType for $patientName (Score: $score)";
            $type = 'warning';
            break;
        case 'deleted':
            $message = "Assessment deleted: $assessmentType for $patientName";
            $type = 'error';
            break;
        default:
            $message = "Assessment modified: $assessmentType for $patientName";
            $type = 'info';
    }

    $userIdsToNotify = getUsersToNotifyForAssessment($pdo, $assessment, $currentUserId);

    if (!empty($userIdsToNotify)) {
        return $notificationModel->createForUsers($userIdsToNotify, [
            'message' => $message,
            'type' => $type,
            'related_type' => 'assessment',
            'related_id' => $assessmentId
        ]);
    }

    return true;
}

function sendBillingNotification($pdo, $billId, $action, $currentUserId)
{
    require_once __DIR__ . '/../models/Notification.php';
    require_once __DIR__ . '/../models/Billing.php';
    require_once __DIR__ . '/../models/Patient.php';

    $notificationModel = new Notification($pdo);
    $billingModel = new Billing($pdo);
    $patientModel = new Patient($pdo);

    // Get bill details with relations
    $bill = $billingModel->findBill($billId);
    if (!$bill) return false;

    $patientName = $bill['patient_name'] ?? 'Unknown patient';
    $amount = number_format($bill['total_amount'] ?? 0, 2);

    switch ($action) {
        case 'created':
            $message = "New bill created for $patientName: ₦$amount";
            $type = 'info';
            break;
        case 'payment_added':
            $message = "Payment received for $patientName's bill";
            $type = 'success';
            break;
        case 'payment_deleted':
            $message = "Payment removed from $patientName's bill";
            $type = 'warning';
            break;
        case 'deleted':
            $message = "Bill deleted for $patientName";
            $type = 'error';
            break;
        default:
            $message = "Billing update for $patientName";
            $type = 'info';
    }

    $userIdsToNotify = getUsersToNotifyForBilling($pdo, $bill, $currentUserId);

    if (!empty($userIdsToNotify)) {
        return $notificationModel->createForUsers($userIdsToNotify, [
            'message' => $message,
            'type' => $type,
            'related_type' => 'billing',
            'related_id' => $billId
        ]);
    }

    return true;
}

function sendCareTeamNotification($pdo, $teamId, $action, $currentUserId, $patientIds = [], $staffIds = [])
{
    require_once __DIR__ . '/../models/Notification.php';
    require_once __DIR__ . '/../models/CareTeam.php';
    require_once __DIR__ . '/../models/Patient.php';
    require_once __DIR__ . '/../models/Staff.php';

    $notificationModel = new Notification($pdo);
    $careTeamModel = new CareTeam($pdo);
    $patientModel = new Patient($pdo);
    $staffModel = new Staff($pdo);

    // Get care team details
    $careTeam = $careTeamModel->find($teamId);
    if (!$careTeam) return false;

    $teamName = $careTeam['team_name'] ?? 'Unknown team';

    switch ($action) {
        case 'created':
            $message = "New care team created: $teamName";
            $type = 'info';
            break;
        case 'updated':
            $message = "Care team updated: $teamName";
            $type = 'warning';
            break;
        case 'deleted':
            $message = "Care team deleted: $teamName";
            $type = 'error';
            break;
        default:
            $message = "Care team modified: $teamName";
            $type = 'info';
    }

    $userIdsToNotify = getUsersToNotifyForCareTeam($pdo, $teamId, $currentUserId, $patientIds, $staffIds);

    if (!empty($userIdsToNotify)) {
        return $notificationModel->createForUsers($userIdsToNotify, [
            'message' => $message,
            'type' => $type,
            'related_type' => 'care_team',
            'related_id' => $teamId
        ]);
    }

    return true;
}

function sendLabTestNotification($pdo, $labTestId, $action, $currentUserId)
{
    require_once __DIR__ . '/../models/Notification.php';
    require_once __DIR__ . '/../models/LabTest.php';
    require_once __DIR__ . '/../models/Patient.php';
    require_once __DIR__ . '/../models/Staff.php';

    $notificationModel = new Notification($pdo);
    $labTestModel = new LabTest($pdo);
    $patientModel = new Patient($pdo);
    $staffModel = new Staff($pdo);

    // Get lab test details
    $labTest = $labTestModel->find($labTestId);
    if (!$labTest) return false;

    $patientName = $labTest['patient_name'] ?? 'Unknown patient';
    $testName = $labTest['test_name'] ?? '';
    $status = $labTest['status'] ?? '';

    switch ($action) {
        case 'created':
            $message = "New lab test ordered: $testName for $patientName";
            $type = 'info';
            break;
        case 'updated':
            $message = "Lab test updated: $testName for $patientName (Status: $status)";
            $type = 'warning';
            break;
        case 'deleted':
            $message = "Lab test deleted: $testName for $patientName";
            $type = 'error';
            break;
        default:
            $message = "Lab test modified: $testName for $patientName";
            $type = 'info';
    }

    $userIdsToNotify = getUsersToNotifyForLabTest($pdo, $labTest, $currentUserId);

    if (!empty($userIdsToNotify)) {
        return $notificationModel->createForUsers($userIdsToNotify, [
            'message' => $message,
            'type' => $type,
            'related_type' => 'lab_test',
            'related_id' => $labTestId
        ]);
    }

    return true;
}

function sendNurseAssignmentNotification($pdo, $patientId, $nurseId, $action, $currentUserId)
{
    require_once __DIR__ . '/../models/Notification.php';
    require_once __DIR__ . '/../models/Patient.php';
    require_once __DIR__ . '/../models/Staff.php';

    $notificationModel = new Notification($pdo);
    $patientModel = new Patient($pdo);
    $staffModel = new Staff($pdo);

    // Get patient and nurse details
    $patient = $patientModel->find($patientId);
    $nurse = $staffModel->find($nurseId);

    if (!$patient || !$nurse) return false;

    $patientName = $patient['full_name'] ?? 'Unknown patient';
    $nurseName = $nurse['full_name'] ?? 'Unknown nurse';

    switch ($action) {
        case 'assigned':
            $message = "Nurse $nurseName assigned to patient $patientName";
            $type = 'info';
            break;
        case 'updated':
            $message = "Nurse assignment updated for $patientName";
            $type = 'warning';
            break;
        case 'removed':
            $message = "Nurse $nurseName removed from patient $patientName";
            $type = 'error';
            break;
        default:
            $message = "Nurse assignment modified for $patientName";
            $type = 'info';
    }

    $userIdsToNotify = getUsersToNotifyForNurseAssignment($pdo, $patientId, $nurseId, $currentUserId);

    if (!empty($userIdsToNotify)) {
        return $notificationModel->createForUsers($userIdsToNotify, [
            'message' => $message,
            'type' => $type,
            'related_type' => 'nurse_assignment'
        ]);
    }

    return true;
}

function sendPatientNotification($pdo, $patientId, $action, $currentUserId)
{
    require_once __DIR__ . '/../models/Notification.php';
    require_once __DIR__ . '/../models/Patient.php';

    $notificationModel = new Notification($pdo);
    $patientModel = new Patient($pdo);

    // Get patient details
    $patient = $patientModel->find($patientId);
    if (!$patient) return false;

    $patientName = $patient['full_name'] ?? 'Unknown patient';

    switch ($action) {
        case 'created':
            $message = "New patient registered: $patientName";
            $type = 'info';
            break;
        case 'updated':
            $message = "Patient record updated: $patientName";
            $type = 'warning';
            break;
        case 'deleted':
            $message = "Patient record deleted: $patientName";
            $type = 'error';
            break;
        default:
            $message = "Patient record modified: $patientName";
            $type = 'info';
    }

    $userIdsToNotify = getUsersToNotifyForPatient($pdo, $patientId, $currentUserId);

    if (!empty($userIdsToNotify)) {
        return $notificationModel->createForUsers($userIdsToNotify, [
            'message' => $message,
            'type' => $type,
            'related_type' => 'patient',
            'related_id' => $patientId
        ]);
    }

    return true;
}

function sendPharmacyNotification($pdo, $drugId, $action, $currentUserId)
{
    require_once __DIR__ . '/../models/Notification.php';
    require_once __DIR__ . '/../models/PharmacyInventory.php';

    $notificationModel = new Notification($pdo);
    $pharmacyModel = new PharmacyInventory($pdo);

    // Get drug details
    $drug = $pharmacyModel->find($drugId);
    if (!$drug) return false;

    $drugName = $drug['drug_name'] ?? 'Unknown drug';
    $quantity = $drug['quantity'] ?? 0;

    switch ($action) {
        case 'created':
            $message = "New drug added to pharmacy: $drugName (Qty: $quantity)";
            $type = 'info';
            break;
        case 'updated':
            $message = "Drug inventory updated: $drugName (Qty: $quantity)";
            $type = 'warning';
            break;
        case 'deleted':
            $message = "Drug removed from pharmacy: $drugName";
            $type = 'error';
            break;
        default:
            $message = "Pharmacy inventory modified: $drugName";
            $type = 'info';
    }

    $userIdsToNotify = getUsersToNotifyForPharmacy($pdo, $currentUserId);

    if (!empty($userIdsToNotify)) {
        return $notificationModel->createForUsers($userIdsToNotify, [
            'message' => $message,
            'type' => $type,
            'related_type' => 'pharmacy',
            'related_id' => $drugId
        ]);
    }

    return true;
}

function sendPrescriptionNotification($pdo, $prescriptionId, $action, $currentUserId)
{
    require_once __DIR__ . '/../models/Notification.php';
    require_once __DIR__ . '/../models/Prescription.php';
    require_once __DIR__ . '/../models/Patient.php';
    require_once __DIR__ . '/../models/Staff.php';

    $notificationModel = new Notification($pdo);
    $prescriptionModel = new Prescription($pdo);
    $patientModel = new Patient($pdo);
    $staffModel = new Staff($pdo);

    // Get prescription details
    $prescription = $prescriptionModel->find($prescriptionId);
    if (!$prescription) return false;

    $patientName = $prescription['patient_name'] ?? 'Unknown patient';
    $staffName = $prescription['staff_name'] ?? 'Unknown staff';

    switch ($action) {
        case 'created':
            $message = "New prescription created for $patientName by $staffName";
            $type = 'info';
            break;
        case 'updated':
            $message = "Prescription updated for $patientName";
            $type = 'warning';
            break;
        case 'deleted':
            $message = "Prescription deleted for $patientName";
            $type = 'error';
            break;
        default:
            $message = "Prescription modified for $patientName";
            $type = 'info';
    }

    $userIdsToNotify = getUsersToNotifyForPrescription($pdo, $prescription, $currentUserId);

    if (!empty($userIdsToNotify)) {
        return $notificationModel->createForUsers($userIdsToNotify, [
            'message' => $message,
            'type' => $type,
            'related_type' => 'prescription',
            'related_id' => $prescriptionId
        ]);
    }

    return true;
}

function sendPrescriptionItemNotification($pdo, $itemId, $action, $currentUserId)
{
    require_once __DIR__ . '/../models/Notification.php';
    require_once __DIR__ . '/../models/PrescriptionItem.php';
    require_once __DIR__ . '/../models/Prescription.php';
    require_once __DIR__ . '/../models/Patient.php';
    require_once __DIR__ . '/../models/Staff.php';

    $notificationModel = new Notification($pdo);
    $itemModel = new PrescriptionItem($pdo);
    $prescriptionModel = new Prescription($pdo);
    $patientModel = new Patient($pdo);
    $staffModel = new Staff($pdo);

    // Get prescription item details
    $item = $itemModel->find($itemId);
    if (!$item) return false;

    $patientName = $item['patient_name'] ?? 'Unknown patient';
    $drugName = $item['drug_name'] ?? 'Unknown drug';
    $prescriptionId = $item['prescription_id'] ?? '';

    switch ($action) {
        case 'added':
            $message = "Prescription item added for $patientName: $drugName";
            $type = 'info';
            break;
        case 'updated':
            $message = "Prescription item updated for $patientName: $drugName";
            $type = 'warning';
            break;
        case 'removed':
            $message = "Prescription item removed for $patientName: $drugName";
            $type = 'error';
            break;
        default:
            $message = "Prescription item modified for $patientName";
            $type = 'info';
    }

    $userIdsToNotify = getUsersToNotifyForPrescriptionItem($pdo, $item, $currentUserId);

    if (!empty($userIdsToNotify)) {
        return $notificationModel->createForUsers($userIdsToNotify, [
            'message' => $message,
            'type' => $type,
            'related_type' => 'prescription_item',
            'related_id' => $itemId
        ]);
    }

    return true;
}

function sendRehabilitationNotification($pdo, $sessionId, $action, $currentUserId)
{
    require_once __DIR__ . '/../models/Notification.php';
    require_once __DIR__ . '/../models/Rehabilitation.php';
    require_once __DIR__ . '/../models/Patient.php';
    require_once __DIR__ . '/../models/Staff.php';

    $notificationModel = new Notification($pdo);
    $rehabModel = new Rehabilitation($pdo);
    $patientModel = new Patient($pdo);
    $staffModel = new Staff($pdo);

    // Get rehabilitation session details
    $session = $rehabModel->find($sessionId);
    if (!$session) return false;

    $patientName = $session['patient_name'] ?? 'Unknown patient';
    $therapistName = $session['therapist_name'] ?? 'Unknown therapist';
    $sessionDate = date('M j, Y', strtotime($session['session_date'] ?? 'now'));

    switch ($action) {
        case 'created':
            $message = "New rehab session scheduled: $patientName with $therapistName on $sessionDate";
            $type = 'info';
            break;
        case 'updated':
            $message = "Rehab session updated: $patientName with $therapistName on $sessionDate";
            $type = 'warning';
            break;
        case 'deleted':
            $message = "Rehab session cancelled: $patientName with $therapistName on $sessionDate";
            $type = 'error';
            break;
        default:
            $message = "Rehab session modified: $patientName with $therapistName";
            $type = 'info';
    }

    $userIdsToNotify = getUsersToNotifyForRehabilitation($pdo, $session, $currentUserId);

    if (!empty($userIdsToNotify)) {
        return $notificationModel->createForUsers($userIdsToNotify, [
            'message' => $message,
            'type' => $type,
            'related_type' => 'rehabilitation',
            'related_id' => $sessionId
        ]);
    }

    return true;
}

function sendStaffNotification($pdo, $staffId, $action, $currentUserId)
{
    require_once __DIR__ . '/../models/Notification.php';
    require_once __DIR__ . '/../models/Staff.php';

    $notificationModel = new Notification($pdo);
    $staffModel = new Staff($pdo);

    // Get staff details
    $staff = $staffModel->find($staffId);
    if (!$staff) return false;

    $staffName = $staff['full_name'] ?? 'Unknown staff';
    $department = $staff['department'] ?? '';

    switch ($action) {
        case 'created':
            $message = "New staff member added: $staffName ($department)";
            $type = 'info';
            break;
        case 'updated':
            $message = "Staff profile updated: $staffName ($department)";
            $type = 'warning';
            break;
        case 'deleted':
            $message = "Staff member removed: $staffName ($department)";
            $type = 'error';
            break;
        default:
            $message = "Staff profile modified: $staffName";
            $type = 'info';
    }

    $userIdsToNotify = getUsersToNotifyForStaff($pdo, $currentUserId);

    if (!empty($userIdsToNotify)) {
        return $notificationModel->createForUsers($userIdsToNotify, [
            'message' => $message,
            'type' => $type,
            'related_type' => 'staff',
            'related_id' => $staffId
        ]);
    }

    return true;
}

function sendSupportContactNotification($pdo, $contactId, $action, $currentUserId)
{
    require_once __DIR__ . '/../models/Notification.php';
    require_once __DIR__ . '/../models/SupportContact.php';
    require_once __DIR__ . '/../models/Patient.php';

    $notificationModel = new Notification($pdo);
    $contactModel = new SupportContact($pdo);
    $patientModel = new Patient($pdo);

    // Get support contact details
    $contact = $contactModel->find($contactId);
    if (!$contact) return false;

    $contactName = $contact['name'] ?? 'Unknown contact';
    $patientName = $contact['patient_name'] ?? 'Unknown patient';
    $relation = $contact['relation'] ?? '';

    switch ($action) {
        case 'created':
            $message = "New support contact added for $patientName: $contactName ($relation)";
            $type = 'info';
            break;
        case 'updated':
            $message = "Support contact updated for $patientName: $contactName ($relation)";
            $type = 'warning';
            break;
        case 'deleted':
            $message = "Support contact removed for $patientName: $contactName ($relation)";
            $type = 'error';
            break;
        default:
            $message = "Support contact modified for $patientName";
            $type = 'info';
    }

    $userIdsToNotify = getUsersToNotifyForSupportContact($pdo, $contact, $currentUserId);

    if (!empty($userIdsToNotify)) {
        return $notificationModel->createForUsers($userIdsToNotify, [
            'message' => $message,
            'type' => $type,
            'related_type' => 'support_contact',
            'related_id' => $contactId
        ]);
    }

    return true;
}

function sendTreatmentPlanNotification($pdo, $planId, $action, $currentUserId)
{
    require_once __DIR__ . '/../models/Notification.php';
    require_once __DIR__ . '/../models/TreatmentPlan.php';
    require_once __DIR__ . '/../models/Patient.php';
    require_once __DIR__ . '/../models/Staff.php';

    $notificationModel = new Notification($pdo);
    $planModel = new TreatmentPlan($pdo);
    $patientModel = new Patient($pdo);
    $staffModel = new Staff($pdo);

    // Get treatment plan details
    $plan = $planModel->find($planId);
    if (!$plan) return false;

    $patientName = $plan['patient_name'] ?? 'Unknown patient';
    $planName = $plan['plan_name'] ?? 'Unknown plan';
    $therapistName = $plan['therapist_name'] ?? 'Unknown therapist';

    switch ($action) {
        case 'created':
            $message = "New treatment plan created for $patientName: $planName by $therapistName";
            $type = 'info';
            break;
        case 'updated':
            $message = "Treatment plan updated for $patientName: $planName";
            $type = 'warning';
            break;
        case 'deleted':
            $message = "Treatment plan deleted for $patientName: $planName";
            $type = 'error';
            break;
        default:
            $message = "Treatment plan modified for $patientName";
            $type = 'info';
    }

    $userIdsToNotify = getUsersToNotifyForTreatmentPlan($pdo, $plan, $currentUserId);

    if (!empty($userIdsToNotify)) {
        return $notificationModel->createForUsers($userIdsToNotify, [
            'message' => $message,
            'type' => $type,
            'related_type' => 'treatment_plan',
            'related_id' => $planId
        ]);
    }

    return true;
}

function sendUserNotification($pdo, $userId, $action, $currentUserId, $username = 'User')
{
    require_once __DIR__ . '/../models/Notification.php';

    $notificationModel = new Notification($pdo);

    $username = htmlspecialchars($username);

    switch ($action) {
        case 'created':
            $message = "New user account created: $username";
            $type = 'info';
            break;
        case 'updated':
            $message = "User account updated: $username";
            $type = 'warning';
            break;
        case 'deleted':
            $message = "User account deleted: $username";
            $type = 'error';
            break;
        case 'activated':
            $message = "User account activated: $username";
            $type = 'success';
            break;
        case 'deactivated':
            $message = "User account deactivated: $username";
            $type = 'error';
            break;
        default:
            $message = "User account modified: $username";
            $type = 'info';
    }

    $userIdsToNotify = getUsersToNotifyForUserManagement($pdo, $currentUserId);

    if (!empty($userIdsToNotify)) {
        return $notificationModel->createForUsers($userIdsToNotify, [
            'message' => $message,
            'type' => $type,
            'related_type' => 'user',
            'related_id' => $userId
        ]);
    }

    return true;
}

// Helper functions to get users to notify
function getUsersToNotifyForAppointment($pdo, $appointment, $currentUserId)
{
    $userIdsToNotify = [];
    require_once __DIR__ . '/../models/Patient.php';
    require_once __DIR__ . '/../models/Staff.php';

    $patientModel = new Patient($pdo);
    $staffModel = new Staff($pdo);

    // Notify the patient
    if (!empty($appointment['patient_id'])) {
        $patientUser = $patientModel->getUserByPatientId($appointment['patient_id']);
        if ($patientUser && $patientUser['user_id'] != $currentUserId) {
            $userIdsToNotify[] = $patientUser['user_id'];
        }
    }

    // Notify the staff assigned to the appointment
    if (!empty($appointment['staff_id'])) {
        $staffUser = $staffModel->getUserByStaffId($appointment['staff_id']);
        if ($staffUser && $staffUser['user_id'] != $currentUserId) {
            $userIdsToNotify[] = $staffUser['user_id'];
        }
    }

    // Notify administrators
    $adminUsers = getAdminUsers($pdo);
    foreach ($adminUsers as $admin) {
        if ($admin['id'] != $currentUserId) {
            $userIdsToNotify[] = $admin['id'];
        }
    }

    return array_unique($userIdsToNotify);
}

function getUsersToNotifyForAssessment($pdo, $assessment, $currentUserId)
{
    $userIdsToNotify = [];
    require_once __DIR__ . '/../models/Patient.php';
    require_once __DIR__ . '/../models/Staff.php';

    $patientModel = new Patient($pdo);
    $staffModel = new Staff($pdo);

    // Notify the patient
    if (!empty($assessment['patient_id'])) {
        $patientUser = $patientModel->getUserByPatientId($assessment['patient_id']);
        if ($patientUser && $patientUser['user_id'] != $currentUserId) {
            $userIdsToNotify[] = $patientUser['user_id'];
        }
    }

    // Notify the staff member who conducted assessment
    if (!empty($assessment['staff_id'])) {
        $staffUser = $staffModel->getUserByStaffId($assessment['staff_id']);
        if ($staffUser && $staffUser['user_id'] != $currentUserId) {
            $userIdsToNotify[] = $staffUser['user_id'];
        }
    }

    // Notify administrators
    $adminUsers = getAdminUsers($pdo);
    foreach ($adminUsers as $admin) {
        if ($admin['id'] != $currentUserId) {
            $userIdsToNotify[] = $admin['id'];
        }
    }

    return array_unique($userIdsToNotify);
}

function getUsersToNotifyForBilling($pdo, $bill, $currentUserId)
{
    $userIdsToNotify = [];
    require_once __DIR__ . '/../models/Patient.php';

    $patientModel = new Patient($pdo);

    // Notify the patient
    if (!empty($bill['patient_id'])) {
        $patientUser = $patientModel->getUserByPatientId($bill['patient_id']);
        if ($patientUser && $patientUser['user_id'] != $currentUserId) {
            $userIdsToNotify[] = $patientUser['user_id'];
        }
    }

    // Notify administrators
    $adminUsers = getAdminUsers($pdo);
    foreach ($adminUsers as $admin) {
        if ($admin['id'] != $currentUserId) {
            $userIdsToNotify[] = $admin['id'];
        }
    }

    return array_unique($userIdsToNotify);
}

function getUsersToNotifyForCareTeam($pdo, $teamId, $currentUserId, $patientIds = [], $staffIds = [])
{
    $userIdsToNotify = [];
    require_once __DIR__ . '/../models/Patient.php';
    require_once __DIR__ . '/../models/Staff.php';
    require_once __DIR__ . '/../models/CareTeamPatients.php';
    require_once __DIR__ . '/../models/CareTeamStaff.php';

    $patientModel = new Patient($pdo);
    $staffModel = new Staff($pdo);
    $careTeamPatients = new CareTeamPatients($pdo);
    $careTeamStaff = new CareTeamStaff($pdo);

    // If patient IDs are provided, use them; otherwise get from database
    if (empty($patientIds)) {
        $teamPatients = $careTeamPatients->getPatientsByTeam($teamId);
        $patientIds = array_column($teamPatients, 'id');
    }

    // If staff IDs are provided, use them; otherwise get from database
    if (empty($staffIds)) {
        $teamStaff = $careTeamStaff->getStaffByTeam($teamId);
        $staffIds = array_column($teamStaff, 'id');
    }

    // Notify patients in the care team
    foreach ($patientIds as $patientId) {
        $patientUser = $patientModel->getUserByPatientId($patientId);
        if ($patientUser && $patientUser['user_id'] != $currentUserId) {
            $userIdsToNotify[] = $patientUser['user_id'];
        }
    }

    // Notify staff in the care team
    foreach ($staffIds as $staffId) {
        $staffUser = $staffModel->getUserByStaffId($staffId);
        if ($staffUser && $staffUser['user_id'] != $currentUserId) {
            $userIdsToNotify[] = $staffUser['user_id'];
        }
    }

    // Notify administrators
    $adminUsers = getAdminUsers($pdo);
    foreach ($adminUsers as $admin) {
        if ($admin['id'] != $currentUserId) {
            $userIdsToNotify[] = $admin['id'];
        }
    }

    return array_unique($userIdsToNotify);
}

function getUsersToNotifyForLabTest($pdo, $labTest, $currentUserId)
{
    $userIdsToNotify = [];
    require_once __DIR__ . '/../models/Patient.php';
    require_once __DIR__ . '/../models/Staff.php';

    $patientModel = new Patient($pdo);
    $staffModel = new Staff($pdo);

    // Notify the patient
    if (!empty($labTest['patient_id'])) {
        $patientUser = $patientModel->getUserByPatientId($labTest['patient_id']);
        if ($patientUser && $patientUser['user_id'] != $currentUserId) {
            $userIdsToNotify[] = $patientUser['user_id'];
        }
    }

    // Notify the staff who requested the test
    if (!empty($labTest['requested_by'])) {
        $staffUser = $staffModel->getUserByStaffId($labTest['requested_by']);
        if ($staffUser && $staffUser['user_id'] != $currentUserId) {
            $userIdsToNotify[] = $staffUser['user_id'];
        }
    }

    // Notify administrators
    $adminUsers = getAdminUsers($pdo);
    foreach ($adminUsers as $admin) {
        if ($admin['id'] != $currentUserId) {
            $userIdsToNotify[] = $admin['id'];
        }
    }

    return array_unique($userIdsToNotify);
}

function getUsersToNotifyForNurseAssignment($pdo, $patientId, $nurseId, $currentUserId)
{
    $userIdsToNotify = [];
    require_once __DIR__ . '/../models/Patient.php';
    require_once __DIR__ . '/../models/Staff.php';

    $patientModel = new Patient($pdo);
    $staffModel = new Staff($pdo);

    // Notify the patient
    $patientUser = $patientModel->getUserByPatientId($patientId);
    if ($patientUser && $patientUser['user_id'] != $currentUserId) {
        $userIdsToNotify[] = $patientUser['user_id'];
    }

    // Notify the nurse
    $nurseUser = $staffModel->getUserByStaffId($nurseId);
    if ($nurseUser && $nurseUser['user_id'] != $currentUserId) {
        $userIdsToNotify[] = $nurseUser['user_id'];
    }

    // Notify administrators
    $adminUsers = getAdminUsers($pdo);
    foreach ($adminUsers as $admin) {
        if ($admin['id'] != $currentUserId) {
            $userIdsToNotify[] = $admin['id'];
        }
    }

    return array_unique($userIdsToNotify);
}

function getUsersToNotifyForPatient($pdo, $patientId, $currentUserId)
{
    $userIdsToNotify = [];
    require_once __DIR__ . '/../models/Patient.php';

    $patientModel = new Patient($pdo);

    // Notify the patient themselves
    $patientUser = $patientModel->getUserByPatientId($patientId);
    if ($patientUser && $patientUser['user_id'] != $currentUserId) {
        $userIdsToNotify[] = $patientUser['user_id'];
    }

    // Notify administrators
    $adminUsers = getAdminUsers($pdo);
    foreach ($adminUsers as $admin) {
        if ($admin['id'] != $currentUserId) {
            $userIdsToNotify[] = $admin['id'];
        }
    }

    return array_unique($userIdsToNotify);
}

function getUsersToNotifyForPharmacy($pdo, $currentUserId)
{
    $userIdsToNotify = [];

    // Notify administrators and pharmacy staff
    $adminUsers = getAdminUsers($pdo);
    foreach ($adminUsers as $admin) {
        if ($admin['id'] != $currentUserId) {
            $userIdsToNotify[] = $admin['id'];
        }
    }

    // You can add specific pharmacy staff roles here if needed
    $pharmacyStaff = getPharmacyStaff($pdo);
    foreach ($pharmacyStaff as $staff) {
        if ($staff['id'] != $currentUserId) {
            $userIdsToNotify[] = $staff['id'];
        }
    }

    return array_unique($userIdsToNotify);
}

function getUsersToNotifyForPrescription($pdo, $prescription, $currentUserId)
{
    $userIdsToNotify = [];
    require_once __DIR__ . '/../models/Patient.php';
    require_once __DIR__ . '/../models/Staff.php';

    $patientModel = new Patient($pdo);
    $staffModel = new Staff($pdo);

    // Notify the patient
    if (!empty($prescription['patient_id'])) {
        $patientUser = $patientModel->getUserByPatientId($prescription['patient_id']);
        if ($patientUser && $patientUser['user_id'] != $currentUserId) {
            $userIdsToNotify[] = $patientUser['user_id'];
        }
    }

    // Notify the prescribing staff
    if (!empty($prescription['staff_id'])) {
        $staffUser = $staffModel->getUserByStaffId($prescription['staff_id']);
        if ($staffUser && $staffUser['user_id'] != $currentUserId) {
            $userIdsToNotify[] = $staffUser['user_id'];
        }
    }

    // Notify pharmacy staff
    $pharmacyStaff = getPharmacyStaff($pdo);
    foreach ($pharmacyStaff as $staff) {
        if ($staff['id'] != $currentUserId) {
            $userIdsToNotify[] = $staff['id'];
        }
    }

    // Notify administrators
    $adminUsers = getAdminUsers($pdo);
    foreach ($adminUsers as $admin) {
        if ($admin['id'] != $currentUserId) {
            $userIdsToNotify[] = $admin['id'];
        }
    }

    return array_unique($userIdsToNotify);
}

function getUsersToNotifyForPrescriptionItem($pdo, $item, $currentUserId)
{
    $userIdsToNotify = [];
    require_once __DIR__ . '/../models/Patient.php';
    require_once __DIR__ . '/../models/Staff.php';

    $patientModel = new Patient($pdo);
    $staffModel = new Staff($pdo);

    // Notify the patient
    if (!empty($item['patient_id'])) {
        $patientUser = $patientModel->getUserByPatientId($item['patient_id']);
        if ($patientUser && $patientUser['user_id'] != $currentUserId) {
            $userIdsToNotify[] = $patientUser['user_id'];
        }
    }

    // Notify the prescribing doctor
    if (!empty($item['staff_id'])) {
        $staffUser = $staffModel->getUserByStaffId($item['staff_id']);
        if ($staffUser && $staffUser['user_id'] != $currentUserId) {
            $userIdsToNotify[] = $staffUser['user_id'];
        }
    }

    // Notify pharmacy staff
    $pharmacyStaff = getPharmacyStaff($pdo);
    foreach ($pharmacyStaff as $staff) {
        if ($staff['id'] != $currentUserId) {
            $userIdsToNotify[] = $staff['id'];
        }
    }

    // Notify administrators
    $adminUsers = getAdminUsers($pdo);
    foreach ($adminUsers as $admin) {
        if ($admin['id'] != $currentUserId) {
            $userIdsToNotify[] = $admin['id'];
        }
    }

    return array_unique($userIdsToNotify);
}

function getUsersToNotifyForRehabilitation($pdo, $session, $currentUserId)
{
    $userIdsToNotify = [];
    require_once __DIR__ . '/../models/Patient.php';
    require_once __DIR__ . '/../models/Staff.php';

    $patientModel = new Patient($pdo);
    $staffModel = new Staff($pdo);

    // Notify the patient
    if (!empty($session['patient_id'])) {
        $patientUser = $patientModel->getUserByPatientId($session['patient_id']);
        if ($patientUser && $patientUser['user_id'] != $currentUserId) {
            $userIdsToNotify[] = $patientUser['user_id'];
        }
    }

    // Notify the therapist
    if (!empty($session['therapist_id'])) {
        $therapistUser = $staffModel->getUserByStaffId($session['therapist_id']);
        if ($therapistUser && $therapistUser['user_id'] != $currentUserId) {
            $userIdsToNotify[] = $therapistUser['user_id'];
        }
    }

    // Notify assistant therapist if exists
    if (!empty($session['assistant_therapist_id'])) {
        $assistantUser = $staffModel->getUserByStaffId($session['assistant_therapist_id']);
        if ($assistantUser && $assistantUser['user_id'] != $currentUserId) {
            $userIdsToNotify[] = $assistantUser['user_id'];
        }
    }

    // Notify administrators
    $adminUsers = getAdminUsers($pdo);
    foreach ($adminUsers as $admin) {
        if ($admin['id'] != $currentUserId) {
            $userIdsToNotify[] = $admin['id'];
        }
    }

    return array_unique($userIdsToNotify);
}

function getUsersToNotifyForStaff($pdo, $currentUserId)
{
    $userIdsToNotify = [];

    // Notify administrators only for staff changes
    $adminUsers = getAdminUsers($pdo);
    foreach ($adminUsers as $admin) {
        if ($admin['id'] != $currentUserId) {
            $userIdsToNotify[] = $admin['id'];
        }
    }

    return array_unique($userIdsToNotify);
}

function getUsersToNotifyForSupportContact($pdo, $contact, $currentUserId)
{
    $userIdsToNotify = [];
    require_once __DIR__ . '/../models/Patient.php';

    $patientModel = new Patient($pdo);

    // Notify the patient
    if (!empty($contact['patient_id'])) {
        $patientUser = $patientModel->getUserByPatientId($contact['patient_id']);
        if ($patientUser && $patientUser['user_id'] != $currentUserId) {
            $userIdsToNotify[] = $patientUser['user_id'];
        }
    }

    // Notify administrators
    $adminUsers = getAdminUsers($pdo);
    foreach ($adminUsers as $admin) {
        if ($admin['id'] != $currentUserId) {
            $userIdsToNotify[] = $admin['id'];
        }
    }

    return array_unique($userIdsToNotify);
}

function getUsersToNotifyForTreatmentPlan($pdo, $plan, $currentUserId)
{
    $userIdsToNotify = [];
    require_once __DIR__ . '/../models/Patient.php';
    require_once __DIR__ . '/../models/Staff.php';

    $patientModel = new Patient($pdo);
    $staffModel = new Staff($pdo);

    // Notify the patient
    if (!empty($plan['patient_id'])) {
        $patientUser = $patientModel->getUserByPatientId($plan['patient_id']);
        if ($patientUser && $patientUser['user_id'] != $currentUserId) {
            $userIdsToNotify[] = $patientUser['user_id'];
        }
    }

    // Notify the therapist
    if (!empty($plan['therapist_id'])) {
        $therapistUser = $staffModel->getUserByStaffId($plan['therapist_id']);
        if ($therapistUser && $therapistUser['user_id'] != $currentUserId) {
            $userIdsToNotify[] = $therapistUser['user_id'];
        }
    }

    // Notify administrators
    $adminUsers = getAdminUsers($pdo);
    foreach ($adminUsers as $admin) {
        if ($admin['id'] != $currentUserId) {
            $userIdsToNotify[] = $admin['id'];
        }
    }

    return array_unique($userIdsToNotify);
}

function getUsersToNotifyForUserManagement($pdo, $currentUserId)
{
    $userIdsToNotify = [];

    // Only notify other administrators for user management actions
    $adminUsers = getAdminUsers($pdo);
    foreach ($adminUsers as $admin) {
        if ($admin['id'] != $currentUserId) {
            $userIdsToNotify[] = $admin['id'];
        }
    }

    return array_unique($userIdsToNotify);
}

// Core helper functions
function getAdminUsers($pdo)
{
    $stmt = $pdo->prepare("SELECT id FROM users WHERE role = 'admin'");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getPharmacyStaff($pdo)
{
    $stmt = $pdo->prepare("
        SELECT u.id 
        FROM users u 
        WHERE u.role IN ('admin', 'pharmacist', 'doctor')
    ");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>