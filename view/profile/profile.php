<?php
require_once '../../app/config/config.php';
require_once '../../app/config/database.php';
require_once '../../app/helpers/auth.php';
require_once '../../app/models/ProfileModel.php';
require_once '../../app/models/Notification.php';

requireLogin();

$userId = $_SESSION['user']['id'] ?? null;
$role   = $_SESSION['user']['role'] ?? null;

if (!$userId) {
    header("Location: " . BASE_URL . "auth/login.php");
    exit;
}

$model = new ProfileModel($pdo);
$profileData = $model->getProfileData($userId, $role);

// Get notifications for profile page with pagination
$notificationModel = new Notification($pdo);

// Pagination variables for notifications
$notifPage = isset($_GET['notif_page']) ? max(1, intval($_GET['notif_page'])) : 1;
$notifLimit = 5;
$notifOffset = ($notifPage - 1) * $notifLimit;

// Get total notifications count
$totalNotifications = $notificationModel->getTotalCount($userId);
$totalNotifPages = ceil($totalNotifications / $notifLimit);

// Get paginated notifications
$notifications = $notificationModel->forUser($userId, $notifLimit, $notifOffset);

include '../layouts/header.php';
include '../layouts/sidebar.php';
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <!-- Header Section -->
    <div class="mb-8">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
            <div class="mb-4 lg:mb-0">
                <div class="flex items-center space-x-3">
                    <div class="p-2 bg-blue-600 rounded-xl shadow-lg">
                        <i class="fas fa-user-circle text-white text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-gray-800">Welcome, <?= htmlspecialchars($profileData['user']['username']) ?> 👋</h1>
                        <p class="text-gray-500 mt-1">Your personalized dashboard and profile information</p>
                    </div>
                </div>
            </div>
            <div class="flex items-center space-x-4">
                <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-medium bg-blue-100 text-blue-800 border border-blue-200">
                    <i class="fas fa-shield-alt mr-2"></i>
                    <?= ucfirst(htmlspecialchars($profileData['user']['role'])) ?>
                </span>
                <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-medium bg-green-100 text-green-800 border border-green-200">
                    <i class="fas fa-circle text-xs mr-2"></i>
                    Active
                </span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Left Column - Profile Info & Activity -->
        <div class="lg:col-span-2 space-y-8">
            <!-- Profile Information Card -->
            <div class="bg-white rounded-2xl shadow-xl border border-gray-200 p-6 hover:shadow-2xl transition-all duration-300">
                <?php include 'partials/common_profile_info.php'; ?>
            </div>

            <!-- Role-Specific Dashboard -->
            <div class="bg-white rounded-2xl shadow-xl border border-gray-200 p-6 hover:shadow-2xl transition-all duration-300">
                <?php if ($profileData['user']['role'] === 'patient'): ?>
                    <?php include 'partials/patient_dashboard.php'; ?>
                <?php else: ?>
                    <?php include 'partials/staff_dashboard.php'; ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- Right Column - Notifications & Activity -->
        <div class="space-y-8">
            <!-- Notifications Card -->
            <div class="bg-white rounded-2xl shadow-xl border border-gray-200 p-6 hover:shadow-2xl transition-all duration-300">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-bold text-gray-800">Notifications</h2>
                    <div class="p-2 bg-blue-100 rounded-lg">
                        <i class="fas fa-bell text-blue-600"></i>
                    </div>
                </div>

                <?php if (!empty($notifications)): ?>
                    <div class="space-y-4">
                        <?php foreach ($notifications as $n): ?>
                            <div class="flex items-start space-x-3 p-3 rounded-xl border border-gray-200 hover:border-blue-300 transition-colors duration-200 <?= $n['status'] === 'unread' ? 'bg-blue-50 border-blue-200' : '' ?> cursor-pointer hover:shadow-md"
                                onclick="openNotificationModal(<?= $n['id'] ?>)">
                                <div class="flex-shrink-0">
                                    <?php
                                    $iconClass = [
                                        'info' => 'fas fa-info-circle text-blue-500',
                                        'success' => 'fas fa-check-circle text-green-500',
                                        'warning' => 'fas fa-exclamation-triangle text-yellow-500',
                                        'error' => 'fas fa-times-circle text-red-500'
                                    ][$n['type']] ?? 'fas fa-bell text-gray-500';
                                    ?>
                                    <i class="<?= $iconClass ?> text-lg"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm text-gray-800 font-medium"><?= htmlspecialchars($n['message']) ?></p>
                                    <div class="flex items-center space-x-2 mt-1">
                                        <span class="text-xs text-gray-500"><?= date('M d, Y g:i A', strtotime($n['created_at'])) ?></span>
                                        <?php if ($n['status'] === 'unread'): ?>
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                New
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Notifications Pagination -->
                    <?php if ($totalNotifPages > 1): ?>
                        <div class="mt-6 pt-4 border-t border-gray-200">
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                                <div class="text-sm text-gray-700 mb-4 sm:mb-0">
                                    Showing <span class="font-semibold"><?= $notifOffset + 1 ?></span> to
                                    <span class="font-semibold"><?= min($notifOffset + $notifLimit, $totalNotifications) ?></span> of
                                    <span class="font-semibold"><?= $totalNotifications ?></span> notifications
                                </div>

                                <div class="flex items-center space-x-2">
                                    <!-- Previous Button -->
                                    <?php if ($notifPage > 1): ?>
                                        <a href="?notif_page=<?= $notifPage - 1 ?>#notifications-section"
                                            class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-xl text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors duration-200">
                                            <i class="fas fa-chevron-left mr-2"></i>
                                            Previous
                                        </a>
                                    <?php endif; ?>

                                    <!-- Page Numbers -->
                                    <div class="flex space-x-1">
                                        <?php
                                        // Always show first page
                                        if ($notifPage > 3): ?>
                                            <a href="?notif_page=1#notifications-section"
                                                class="inline-flex items-center justify-center w-10 h-10 rounded-xl text-sm font-medium text-gray-700 bg-white border border-gray-300 hover:bg-gray-50 transition-colors duration-200">
                                                1
                                            </a>
                                            <?php if ($notifPage > 4): ?>
                                                <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl text-sm font-medium text-gray-500">
                                                    ...
                                                </span>
                                            <?php endif; ?>
                                        <?php endif; ?>

                                        <?php
                                        // Show pages around current page
                                        $startPage = max(1, $notifPage - 1);
                                        $endPage = min($totalNotifPages, $notifPage + 1);

                                        for ($i = $startPage; $i <= $endPage; $i++): ?>
                                            <a href="?notif_page=<?= $i ?>#notifications-section"
                                                class="inline-flex items-center justify-center w-10 h-10 rounded-xl text-sm font-medium transition-colors duration-200 <?= $i === $notifPage ? 'bg-blue-600 text-white shadow-lg' : 'text-gray-700 bg-white border border-gray-300 hover:bg-gray-50' ?>">
                                                <?= $i ?>
                                            </a>
                                        <?php endfor; ?>

                                        <?php
                                        // Always show last page
                                        if ($notifPage < $totalNotifPages - 2): ?>
                                            <?php if ($notifPage < $totalNotifPages - 3): ?>
                                                <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl text-sm font-medium text-gray-500">
                                                    ...
                                                </span>
                                            <?php endif; ?>
                                            <a href="?notif_page=<?= $totalNotifPages ?>#notifications-section"
                                                class="inline-flex items-center justify-center w-10 h-10 rounded-xl text-sm font-medium text-gray-700 bg-white border border-gray-300 hover:bg-gray-50 transition-colors duration-200">
                                                <?= $totalNotifPages ?>
                                            </a>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Next Button -->
                                    <?php if ($notifPage < $totalNotifPages): ?>
                                        <a href="?notif_page=<?= $notifPage + 1 ?>#notifications-section"
                                            class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-xl text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors duration-200">
                                            Next
                                            <i class="fas fa-chevron-right ml-2"></i>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                <?php else: ?>
                    <div class="text-center py-8">
                        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-bell-slash text-gray-400 text-xl"></i>
                        </div>
                        <p class="text-gray-500 text-sm">No notifications yet</p>
                    </div>
                <?php endif; ?>
            </div>

            <div id="activity-section"></div>

            <!-- Activity Card -->
            <div class="bg-white rounded-2xl shadow-xl border border-gray-200 p-6 hover:shadow-2xl transition-all duration-300">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-bold text-gray-800">Recent Activity</h2>
                    <div class="p-2 bg-green-100 rounded-lg">
                        <i class="fas fa-history text-green-600"></i>
                    </div>
                </div>

                <?php
                // Pagination variables for activities
                $activityPage = isset($_GET['activity_page']) ? max(1, intval($_GET['activity_page'])) : 1;
                $activityLimit = 5;
                $activityOffset = ($activityPage - 1) * $activityLimit;

                // Get total activities count
                $totalActivities = !empty($profileData['audit_logs']) ? count($profileData['audit_logs']) : 0;
                $totalActivityPages = ceil($totalActivities / $activityLimit);

                // Get paginated activities
                $paginatedActivities = !empty($profileData['audit_logs']) ?
                    array_slice($profileData['audit_logs'], $activityOffset, $activityLimit) : [];
                ?>

                <?php if (!empty($paginatedActivities)): ?>
                    <div class="space-y-4">
                        <?php foreach ($paginatedActivities as $log): ?>
                            <div class="flex items-start space-x-3 p-3 rounded-xl border border-gray-200 hover:border-green-300 transition-colors duration-200">
                                <div class="flex-shrink-0">
                                    <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                        <i class="fas fa-activity text-green-600 text-sm"></i>
                                    </div>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm text-gray-800 font-medium">
                                        <span class="text-blue-600"><?= htmlspecialchars($log['action']) ?></span>
                                        on <?= htmlspecialchars($log['entity']) ?>
                                    </p>
                                    <div class="flex items-center space-x-2 mt-1">
                                        <span class="text-xs text-gray-500"><?= date('M d, Y H:i', strtotime($log['timestamp'])) ?></span>
                                        <?php if ($log['entity_id']): ?>
                                            <span class="text-xs text-gray-400">#<?= $log['entity_id'] ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Activity Pagination -->
                    <?php if ($totalActivityPages > 1): ?>
                        <div class="mt-6 pt-4 border-t border-gray-200">
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                                <div class="text-sm text-gray-700 mb-4 sm:mb-0">
                                    Showing <span class="font-semibold"><?= $activityOffset + 1 ?></span> to
                                    <span class="font-semibold"><?= min($activityOffset + $activityLimit, $totalActivities) ?></span> of
                                    <span class="font-semibold"><?= $totalActivities ?></span> activities
                                </div>

                                <div class="flex items-center space-x-2">
                                    <!-- Previous Button -->
                                    <?php if ($activityPage > 1): ?>
                                        <a href="?activity_page=<?= $activityPage - 1 ?>#activity-section"
                                            class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-xl text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors duration-200">
                                            <i class="fas fa-chevron-left mr-2"></i>
                                            Previous
                                        </a>
                                    <?php endif; ?>

                                    <!-- Page Numbers -->
                                    <div class="flex space-x-1">
                                        <?php
                                        // Always show first page
                                        if ($activityPage > 3): ?>
                                            <a href="?activity_page=1#activity-section"
                                                class="inline-flex items-center justify-center w-10 h-10 rounded-xl text-sm font-medium text-gray-700 bg-white border border-gray-300 hover:bg-gray-50 transition-colors duration-200">
                                                1
                                            </a>
                                            <?php if ($activityPage > 4): ?>
                                                <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl text-sm font-medium text-gray-500">
                                                    ...
                                                </span>
                                            <?php endif; ?>
                                        <?php endif; ?>

                                        <?php
                                        // Show pages around current page
                                        $startPage = max(1, $activityPage - 1);
                                        $endPage = min($totalActivityPages, $activityPage + 1);

                                        for ($i = $startPage; $i <= $endPage; $i++): ?>
                                            <a href="?activity_page=<?= $i ?>#activity-section"
                                                class="inline-flex items-center justify-center w-10 h-10 rounded-xl text-sm font-medium transition-colors duration-200 <?= $i === $activityPage ? 'bg-blue-600 text-white shadow-lg' : 'text-gray-700 bg-white border border-gray-300 hover:bg-gray-50' ?>">
                                                <?= $i ?>
                                            </a>
                                        <?php endfor; ?>

                                        <?php
                                        // Always show last page
                                        if ($activityPage < $totalActivityPages - 2): ?>
                                            <?php if ($activityPage < $totalActivityPages - 3): ?>
                                                <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl text-sm font-medium text-gray-500">
                                                    ...
                                                </span>
                                            <?php endif; ?>
                                            <a href="?activity_page=<?= $totalActivityPages ?>#activity-section"
                                                class="inline-flex items-center justify-center w-10 h-10 rounded-xl text-sm font-medium text-gray-700 bg-white border border-gray-300 hover:bg-gray-50 transition-colors duration-200">
                                                <?= $totalActivityPages ?>
                                            </a>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Next Button -->
                                    <?php if ($activityPage < $totalActivityPages): ?>
                                        <a href="?activity_page=<?= $activityPage + 1 ?>#activity-section"
                                            class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-xl text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors duration-200">
                                            Next
                                            <i class="fas fa-chevron-right ml-2"></i>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                <?php else: ?>
                    <div class="text-center py-8">
                        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-clock text-gray-400 text-xl"></i>
                        </div>
                        <p class="text-gray-500 text-sm">No recent activity recorded</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Notification Details Modal -->
    <div id="notificationModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
        <div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full mx-4 max-h-[80vh] overflow-hidden">
            <!-- Modal Header -->
            <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-800">Notification Details</h3>
                <button onclick="closeNotificationModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <!-- Modal Content -->
            <div class="px-6 py-4 overflow-y-auto max-h-96">
                <div id="modalNotificationContent">
                    <!-- Content will be loaded dynamically -->
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 flex justify-end">
                <button onclick="closeNotificationModal()"
                    class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    // Global variable to track current notification ID
    let currentNotificationId = null;

    // Function to close modal
    function closeNotificationModal() {
        const modal = document.getElementById('notificationModal');
        modal.classList.add('hidden');
        modal.classList.remove('animate-fade-in');
        currentNotificationId = null;
    }

    // Enhanced notification modal functionality
    function openNotificationModal(notificationId) {
        console.log('Opening notification modal for ID:', notificationId);
        currentNotificationId = notificationId;

        // Show loading state
        document.getElementById('modalNotificationContent').innerHTML = `
        <div class="flex flex-col items-center justify-center py-12">
            <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600 mb-4"></div>
            <p class="text-gray-600">Loading notification details...</p>
        </div>
    `;

        // Show modal with animation
        const modal = document.getElementById('notificationModal');
        modal.classList.remove('hidden');
        modal.classList.add('animate-fade-in');

        // Fetch notification details
        fetchNotificationDetails(notificationId);
    }

    // Enhanced fetch function with better error handling
    async function fetchNotificationDetails(notificationId) {
        try {
            // Construct the correct path to NotificationController
            const url = `../../app/controllers/NotificationController.php?get_notification=${notificationId}`;

            console.log('Fetching from URL:', url);

            const response = await fetch(url, {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                },
                credentials: 'same-origin' // Important for session cookies
            });

            console.log('Response status:', response.status);

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const data = await response.json();
            console.log('Response data:', data);

            if (data.success && data.notification) {
                displayNotificationDetails(data.notification);

                // Auto-mark as read if unread
                if (data.notification.status === 'unread') {
                    await markAsRead(notificationId);
                }
            } else {
                throw new Error(data.error || 'Failed to load notification details');
            }
        } catch (error) {
            console.error('Error fetching notification:', error);
            displayError(`Failed to load notification: ${error.message}`);
        }
    }

    // Enhanced display function with related entity support
    function displayNotificationDetails(notification) {
        const iconConfig = {
            'info': {
                icon: 'fa-info-circle',
                color: 'text-blue-500',
                bg: 'bg-blue-100',
                text: 'text-blue-800'
            },
            'success': {
                icon: 'fa-check-circle',
                color: 'text-green-500',
                bg: 'bg-green-100',
                text: 'text-green-800'
            },
            'warning': {
                icon: 'fa-exclamation-triangle',
                color: 'text-yellow-500',
                bg: 'bg-yellow-100',
                text: 'text-yellow-800'
            },
            'error': {
                icon: 'fa-times-circle',
                color: 'text-red-500',
                bg: 'bg-red-100',
                text: 'text-red-800'
            }
        };

        const config = iconConfig[notification.type] || {
            icon: 'fa-bell',
            color: 'text-gray-500',
            bg: 'bg-gray-100',
            text: 'text-gray-800'
        };

        const modalContent = `
        <div class="space-y-6">
            <!-- Header -->
            <div class="flex items-start space-x-4">
                <div class="flex-shrink-0">
                    <i class="fas ${config.icon} ${config.color} text-3xl"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <h3 class="text-xl font-semibold text-gray-900 mb-2 leading-relaxed">
                        ${escapeHtml(notification.message)}
                    </h3>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium ${config.bg} ${config.text}">
                            ${notification.type.charAt(0).toUpperCase() + notification.type.slice(1)}
                        </span>
                        <span class="text-sm text-gray-500">
                            <i class="far fa-clock mr-1"></i>
                            ${formatDateTime(notification.created_at)}
                        </span>
                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium ${
                            notification.status === 'unread' 
                                ? 'bg-blue-100 text-blue-800' 
                                : 'bg-gray-100 text-gray-800'
                        }">
                            ${notification.status === 'unread' ? 'New' : 'Read'}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Related Entity Information -->
            ${notification.related_type ? `
            <div class="bg-blue-50 border border-blue-200 rounded-xl p-4">
                <h4 class="text-sm font-semibold text-blue-900 mb-2 flex items-center">
                    <i class="fas fa-link mr-2"></i>
                    Related Information
                </h4>
                <div class="grid grid-cols-2 gap-2 text-sm">
                    <div>
                        <span class="font-medium text-blue-700">Type:</span>
                        <span class="ml-2 text-blue-900">${formatRelatedType(notification.related_type)}</span>
                    </div>
                    ${notification.related_id ? `
                    <div>
                        <span class="font-medium text-blue-700">Reference ID:</span>
                        <span class="ml-2 text-blue-900">#${notification.related_id}</span>
                    </div>
                    ` : ''}
                </div>
            </div>
            ` : ''}

            <!-- Metadata -->
            <div class="border-t border-gray-200 pt-4">
                <h4 class="text-sm font-semibold text-gray-900 mb-3">Notification Details</h4>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
                    <div class="flex justify-between">
                        <span class="font-medium text-gray-600">Notification ID:</span>
                        <span class="text-gray-900">#${notification.id}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="font-medium text-gray-600">Status:</span>
                        <span class="font-medium ${
                            notification.status === 'unread' ? 'text-blue-600' : 'text-gray-600'
                        }">
                            ${notification.status.charAt(0).toUpperCase() + notification.status.slice(1)}
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="font-medium text-gray-600">Created:</span>
                        <span class="text-gray-900">${formatDateTime(notification.created_at)}</span>
                    </div>
                    ${notification.updated_at && notification.status === 'read' ? `
                    <div class="flex justify-between">
                        <span class="font-medium text-gray-600">Read:</span>
                        <span class="text-gray-900">${formatDateTime(notification.updated_at)}</span>
                    </div>
                    ` : ''}
                </div>
            </div>
        </div>
    `;

        document.getElementById('modalNotificationContent').innerHTML = modalContent;
    }

    // Function to display error
    function displayError(message) {
        document.getElementById('modalNotificationContent').innerHTML = `
        <div class="text-center py-8">
            <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-exclamation-triangle text-red-500 text-xl"></i>
            </div>
            <h4 class="text-red-600 font-medium text-lg mb-2">Error Loading Notification</h4>
            <p class="text-red-600 mb-4">${message}</p>
            <div class="flex justify-center space-x-3">
                <button onclick="fetchNotificationDetails(currentNotificationId)" 
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors flex items-center">
                    <i class="fas fa-redo mr-2"></i>Retry
                </button>
                <button onclick="closeNotificationModal()" 
                        class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors">
                    Close
                </button>
            </div>
        </div>
    `;
    }

    // Function to mark notification as read
    async function markAsRead(notificationId) {
        try {
            const url = `../../app/controllers/NotificationController.php?mark_read=${notificationId}`;

            const response = await fetch(url, {
                method: 'GET',
                credentials: 'same-origin'
            });

            const data = await response.json();

            if (data.success) {
                // Update the notification badge if needed
                updateNotificationBadge();

                // Update the notification item in the list
                const notificationElement = document.querySelector(`[onclick="openNotificationModal(${notificationId})"]`);
                if (notificationElement) {
                    notificationElement.classList.remove('bg-blue-50', 'border-blue-200');
                    const newBadge = notificationElement.querySelector('.bg-blue-100');
                    if (newBadge) {
                        newBadge.remove();
                    }
                }
            }
        } catch (error) {
            console.error('Error marking as read:', error);
        }
    }

    // Function to mark all notifications as read
    function markAllAsRead() {
        const url = `../../app/controllers/NotificationController.php?mark_all_read=1`;

        fetch(url, {
                method: 'GET',
                credentials: 'same-origin'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Reload the page to reflect changes
                    location.reload();
                } else {
                    alert('Failed to mark all notifications as read: ' + (data.error || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Error marking all as read:', error);
                alert('Error marking all notifications as read.');
            });
    }

    // Function to update notification badge count
    function updateNotificationBadge() {
        const badge = document.querySelector('.notification-badge');
        if (badge) {
            const currentCount = parseInt(badge.textContent);
            if (currentCount > 1) {
                badge.textContent = currentCount - 1;
            } else {
                badge.remove();
            }
        }
    }

    // Utility functions
    function escapeHtml(unsafe) {
        if (!unsafe) return '';
        return unsafe
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }

    function formatDateTime(dateTimeString) {
        if (!dateTimeString) return 'Unknown';
        try {
            const date = new Date(dateTimeString);
            if (isNaN(date.getTime())) {
                return 'Invalid Date';
            }
            return date.toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'short',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
        } catch (e) {
            return 'Invalid Date';
        }
    }

    function formatRelatedType(type) {
        if (!type) return '';
        const typeMap = {
            'appointment': 'Appointment',
            'assessment': 'Assessment',
            'billing': 'Billing',
            'care_team': 'Care Team',
            'lab_test': 'Lab Test',
            'nurse_assignment': 'Nurse Assignment',
            'patient': 'Patient',
            'pharmacy': 'Pharmacy',
            'prescription': 'Prescription',
            'prescription_item': 'Prescription Item',
            'rehabilitation': 'Rehabilitation',
            'staff': 'Staff',
            'support_contact': 'Support Contact',
            'treatment_plan': 'Treatment Plan',
            'user': 'User'
        };
        return typeMap[type] || type.charAt(0).toUpperCase() + type.slice(1).replace(/_/g, ' ');
    }

    // Close modal when clicking outside
    document.getElementById('notificationModal').addEventListener('click', function(e) {
        if (e.target.id === 'notificationModal') {
            closeNotificationModal();
        }
    });

    // Close modal with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && currentNotificationId) {
            closeNotificationModal();
        }
    });
</script>

<style>
    .animate-fade-in {
        animation: fadeIn 0.5s ease-in-out;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Mobile optimizations */
    @media (max-width: 768px) {
        .max-w-7xl {
            padding-left: 1rem;
            padding-right: 1rem;
        }
    }

    /* Hover effects */
    .hover-lift:hover {
        transform: translateY(-2px);
        transition: transform 0.2s ease-in-out;
    }
</style>

<?php include '../layouts/footer.php'; ?>