<?php
// hospital_management_system/app/controllers/NotificationController.php

// Set headers FIRST before any output or errors
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: Content-Type');

// Disable error display (log to file instead)
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

// Start session and include required files
if (!isset($_SESSION)) {
    session_start();
}

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/auth.php';
require_once __DIR__ . '/../models/Notification.php';

// Check if user is logged in
requireLogin();

// Initialize database connection and model
try {
    $notificationModel = new Notification($pdo);
    $userId = $_SESSION['user']['id'];
    
    if (!$userId) {
        throw new Exception('User not authenticated');
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'System error: ' . $e->getMessage()]);
    exit;
}

// Get single notification details
if (isset($_GET['get_notification'])) {
    $id = intval($_GET['get_notification']);
    
    if ($id <= 0) {
        echo json_encode(['success' => false, 'error' => 'Invalid notification ID']);
        exit;
    }
    
    try {
        $notification = $notificationModel->find($id);
        
        if (!$notification) {
            echo json_encode(['success' => false, 'error' => 'Notification not found']);
            exit;
        }
        
        // Security check: ensure user can only access their own notifications
        if ($notification['user_id'] != $userId) {
            error_log("Security violation: User $userId attempted to access notification $id belonging to user {$notification['user_id']}");
            echo json_encode(['success' => false, 'error' => 'Access denied']);
            exit;
        }
        
        // Format the response data
        $responseData = [
            'id' => $notification['id'],
            'user_id' => $notification['user_id'],
            'message' => $notification['message'],
            'type' => $notification['type'],
            'related_type' => $notification['related_type'],
            'related_id' => $notification['related_id'],
            'status' => $notification['status'],
            'created_at' => $notification['created_at'],
            'updated_at' => $notification['updated_at']
        ];
        
        echo json_encode([
            'success' => true,
            'notification' => $responseData
        ]);
        
    } catch (Exception $e) {
        error_log("Notification fetch error for ID $id: " . $e->getMessage());
        echo json_encode(['success' => false, 'error' => 'Failed to fetch notification details: ' . $e->getMessage()]);
    }
    exit;
}

// Mark single notification as read
if (isset($_GET['mark_read'])) {
    $id = intval($_GET['mark_read']);
    
    if ($id <= 0) {
        echo json_encode(['success' => false, 'error' => 'Invalid notification ID']);
        exit;
    }
    
    try {
        $notification = $notificationModel->find($id);
        
        if (!$notification) {
            echo json_encode(['success' => false, 'error' => 'Notification not found']);
            exit;
        }
        
        if ($notification['user_id'] != $userId) {
            echo json_encode(['success' => false, 'error' => 'Access denied']);
            exit;
        }
        
        if ($notificationModel->markAsRead($id)) {
            echo json_encode(['success' => true, 'message' => 'Notification marked as read']);
        } else {
            echo json_encode(['success' => false, 'error' => 'Failed to update notification status']);
        }
    } catch (Exception $e) {
        error_log("Mark as read error for ID $id: " . $e->getMessage());
        echo json_encode(['success' => false, 'error' => 'System error while updating notification']);
    }
    exit;
}

// Mark all notifications as read
if (isset($_GET['mark_all_read'])) {
    try {
        if ($notificationModel->markAllAsRead($userId)) {
            $unreadCount = $notificationModel->getUnreadCount($userId);
            echo json_encode([
                'success' => true, 
                'message' => 'All notifications marked as read',
                'unreadCount' => $unreadCount
            ]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Failed to update notifications']);
        }
    } catch (Exception $e) {
        error_log("Mark all as read error for user $userId: " . $e->getMessage());
        echo json_encode(['success' => false, 'error' => 'System error while updating notifications']);
    }
    exit;
}

// Default response for invalid requests
echo json_encode(['success' => false, 'error' => 'Invalid request method or parameters']);
?>