<?php
require_once '../../app/config/config.php';
require_once '../../app/helpers/auth.php';
logout();
header("Location: " . BASE_URL . "auth/login.php");
exit;
