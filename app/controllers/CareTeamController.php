<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/CareTeam.php';
require_once __DIR__ . '/../models/CareTeamStaff.php';
require_once __DIR__ . '/../models/CareTeamPatients.php';
require_once __DIR__ . '/../models/Patient.php';
require_once __DIR__ . '/../models/Staff.php';
require_once __DIR__ . '/../helpers/auth.php';
require_once __DIR__ . '/../helpers/logger.php';

requireLogin();

$teamModel = new CareTeam($pdo);
$staffLink = new CareTeamStaff($pdo);
$patientLink = new CareTeamPatients($pdo);
$patientModel = new Patient($pdo);
$staffModel = new Staff($pdo);

// ✅ CREATE
if (isset($_POST['create_care_team'])) {
    $userRole = $_SESSION['user']['role'];
    $userId   = $_SESSION['user']['id'];

    $data = [
        'team_name'    => trim($_POST['team_name'] ?? ''),
        'description'  => trim($_POST['description'] ?? '')
    ];

    try {
        // Extra validation
        if (empty($data['team_name'])) {
            throw new Exception("Team name is required");
        }

        $team_id = $teamModel->create($data);

        if ($team_id) {
            // Add patients if provided
            if (!empty($_POST['patient_ids'])) {
                $patientLink->addPatients($team_id, $_POST['patient_ids']);
            }

            // Add staff if provided
            if (!empty($_POST['staff_ids'])) {
                $roles = $_POST['staff_roles'] ?? [];
                $staffLink->addStaff($team_id, $_POST['staff_ids'], $roles);
            }

            logAction($pdo, $userId, 'Created care team', 'care_teams', $team_id);
            header("Location: " . BASE_URL . "care_teams/manage.php?success=Care team created successfully");
            exit;
        } else {
            throw new Exception("Failed to create care team");
        }
    } catch (Exception $e) {
        header("Location: " . BASE_URL . "care_teams/create.php?error=" . urlencode($e->getMessage()));
        exit;
    }
}

// ✅ UPDATE
if (isset($_POST['update_care_team'])) {
    $userRole = $_SESSION['user']['role'];
    $userId   = $_SESSION['user']['id'];
    $id = intval($_POST['id']);

    $data = [
        'team_name'    => trim($_POST['team_name'] ?? ''),
        'description'  => trim($_POST['description'] ?? '')
    ];

    try {
        // Extra validation
        if (empty($data['team_name'])) {
            throw new Exception("Team name is required");
        }

        if ($teamModel->update($id, $data)) {
            // Update patients
            $patientLink->deleteByTeam($id);
            if (!empty($_POST['patient_ids'])) {
                $patientLink->addPatients($id, $_POST['patient_ids']);
            }

            // Update staff
            $staffLink->deleteByTeam($id);
            if (!empty($_POST['staff_ids'])) {
                $roles = $_POST['staff_roles'] ?? [];
                $staffLink->addStaff($id, $_POST['staff_ids'], $roles);
            }

            logAction($pdo, $userId, 'Updated care team', 'care_teams', $id);
            header("Location: " . BASE_URL . "care_teams/manage.php?success=Care team updated successfully");
            exit;
        } else {
            throw new Exception("Failed to update care team");
        }
    } catch (Exception $e) {
        header("Location: " . BASE_URL . "care_teams/edit.php?id=$id&error=" . urlencode($e->getMessage()));
        exit;
    }
}

// ✅ DELETE
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    try {
        if ($teamModel->delete($id)) {
            logAction($pdo, $_SESSION['user']['id'], 'Deleted care team', 'care_teams', $id);
            header("Location: " . BASE_URL . "care_teams/manage.php?success=Care team deleted successfully");
            exit;
        } else {
            throw new Exception("Failed to delete care team");
        }
    } catch (Exception $e) {
        header("Location: " . BASE_URL . "care_teams/manage.php?error=" . urlencode($e->getMessage()));
        exit;
    }
}

// ✅ Retrieve all care teams if needed
$care_teams = $teamModel->all() ?? [];