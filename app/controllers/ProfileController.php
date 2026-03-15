<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/auth.php';
require_once __DIR__ . '/../models/ProfileModel.php';

requireLogin();

$userId = $_SESSION['user']['id'] ?? null;
$role   = $_SESSION['user']['role'] ?? null;

if (!$userId) {
    header("Location: " . BASE_URL . "auth/login.php");
    exit;
}

$model = new ProfileModel($pdo);
$profileData = $model->getProfileData($userId, $role);

include __DIR__ . '/../../views/profile/profile.php';
