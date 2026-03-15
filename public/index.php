<?php
// public/index.php 
require_once '../app/config/config.php';
require_once '../app/helpers/auth.php';

if (isLoggedIn()) {
    header("Location: " . BASE_URL . "dashboard/dashboard.php");
} else {
    header("Location: " . BASE_URL . "auth/login.php");
}

exit;
