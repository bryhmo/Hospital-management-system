<?php
require_once __DIR__ . '/../models/AuditLog.php';

function logAction($pdo, $userId, $action, $entity, $entityId = null) {
    $logger = new AuditLog($pdo);
    $logger->log($userId, $action, $entity, $entityId);
}
