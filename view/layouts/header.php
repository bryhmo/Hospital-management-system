<?php
require_once '../../app/config/config.php';
require_once '../../app/helpers/auth.php';
require_once '../../app/models/Notification.php';

requireLogin();

$user = $_SESSION['user'];

// Get notifications for the current user
$notificationModel = new Notification($pdo);
$recentNotifications = $notificationModel->forUser($user['id'], 3);
$unreadCount = $notificationModel->getUnreadCount($user['id']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= APP_NAME ?> - Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'inter': ['Inter', 'sans-serif'],
                    },
                    colors: {
                        primary: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            overflow: hidden;
        }

        .sidebar-transition {
            transition: all 0.3s ease-in-out;
        }

        .mobile-menu-open {
            transform: translateX(0);
        }

        .mobile-menu-closed {
            transform: translateX(-100%);
        }

        @media (min-width: 768px) {
            .mobile-menu-closed {
                transform: translateX(0);
            }
        }

        .nav-item {
            position: relative;
            transition: all 0.2s ease;
        }

        .nav-item:hover::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 4px;
            background: #3b82f6;
            border-radius: 0 2px 2px 0;
        }

        .dropdown-enter {
            opacity: 0;
            transform: translateY(-10px);
        }

        .dropdown-enter-active {
            opacity: 1;
            transform: translateY(0);
            transition: opacity 0.2s, transform 0.2s;
        }

        .main-container {
            height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .content-wrapper {
            flex: 1;
            display: flex;
            overflow: hidden;
        }

        .sidebar-fixed {
            height: 100%;
            overflow-y: auto;
        }

        .main-content-scrollable {
            flex: 1;
            overflow-y: auto;
            height: 100%;
        }

        .notification-unread {
            background-color: #eff6ff;
            border-left: 4px solid #3b82f6;
        }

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
    </style>
</head>

<body class="bg-gray-50 text-gray-800 font-inter">
    <!-- Mobile Menu Button -->
    <div class="md:hidden fixed top-4 left-4 z-50">
        <button id="mobileMenuButton" class="bg-white p-2 rounded-lg shadow-lg z-50">
            <i class="fas fa-bars text-gray-600"></i>
        </button>
    </div>

    <div class="main-container">
        <!-- Top Navbar -->
        <nav class="bg-gradient-to-r from-primary-600 to-primary-700 text-white p-4 flex justify-between items-center shadow-lg sticky top-0 z-40 flex-shrink-0">
            <div class="flex items-center space-x-3">
                <div class="bg-white/20 p-2 rounded-lg backdrop-blur-sm">
                    <i class="fas fa-hospital text-white text-xl"></i>
                </div>
                <h1 class="font-bold text-xl"><?= APP_NAME ?></h1>
            </div>

            <div class="flex items-center space-x-4">
                <!-- Dynamic Notifications -->
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" class="p-2 rounded-full hover:bg-white/10 transition-colors relative">
                        <i class="fas fa-bell"></i>
                        <?php if ($unreadCount > 0): ?>
                            <span class="notification-badge absolute -top-1 -right-1 bg-red-500 text-xs rounded-full h-5 w-5 flex items-center justify-center text-white animate-pulse">
                                <?= $unreadCount ?>
                            </span>
                        <?php endif; ?>
                    </button>

                    <!-- Notifications Dropdown -->
                    <div x-show="open"
                        @click.away="open = false"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 transform scale-95"
                        x-transition:enter-end="opacity-100 transform scale-100"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 transform scale-100"
                        x-transition:leave-end="opacity-0 transform scale-95"
                        class="absolute right-0 mt-2 w-80 bg-white rounded-xl shadow-xl border border-gray-200 z-50 max-h-96 overflow-hidden"
                        style="display: none;">

                        <!-- Header -->
                        <div class="px-4 py-3 border-b border-gray-200 bg-gray-50">
                            <div class="flex items-center justify-between">
                                <h3 class="font-semibold text-gray-800">Notifications</h3>
                                <?php if ($unreadCount > 0): ?>
                                    <button onclick="markAllAsRead()" class="text-sm text-blue-600 hover:text-blue-800 transition-colors">
                                        Mark all as read
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Notifications List -->
                        <div class="divide-y divide-gray-100 max-h-64 overflow-y-auto">
                            <?php if (empty($recentNotifications)): ?>
                                <div class="px-4 py-6 text-center text-gray-500">
                                    <i class="fas fa-bell-slash text-2xl mb-2"></i>
                                    <p>No notifications</p>
                                </div>
                            <?php else: ?>
                                <?php foreach ($recentNotifications as $notification): ?>
                                    <div class="px-4 py-3 hover:bg-gray-50 transition-colors <?= $notification['status'] === 'unread' ? 'notification-unread' : '' ?> cursor-pointer"
                                        onclick="openNotificationModal(<?= $notification['id'] ?>)">
                                        <div class="flex items-start space-x-3">
                                            <div class="flex-shrink-0 mt-1">
                                                <?php
                                                $iconClass = [
                                                    'info' => 'fas fa-info-circle text-blue-500',
                                                    'success' => 'fas fa-check-circle text-green-500',
                                                    'warning' => 'fas fa-exclamation-triangle text-yellow-500',
                                                    'error' => 'fas fa-times-circle text-red-500'
                                                ][$notification['type']] ?? 'fas fa-bell text-gray-500';
                                                ?>
                                                <i class="<?= $iconClass ?>"></i>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <p class="text-sm text-gray-800"><?= htmlspecialchars($notification['message']) ?></p>
                                                <p class="text-xs text-gray-500 mt-1">
                                                    <?= date('M j, g:i A', strtotime($notification['created_at'])) ?>
                                                </p>
                                            </div>
                                            <?php if ($notification['status'] === 'unread'): ?>
                                                <button onclick="event.stopPropagation(); markAsRead(<?= $notification['id'] ?>)"
                                                    class="flex-shrink-0 text-blue-600 hover:text-blue-800 transition-colors"
                                                    title="Mark as read">
                                                    <i class="fas fa-check text-xs"></i>
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>

                        <!-- Footer -->
                        <div class="px-4 py-3 border-t border-gray-200 bg-gray-50">
                            <a href="<?= BASE_URL ?>profile/profile.php"
                                class="block text-center text-sm font-medium text-blue-600 hover:text-blue-800 transition-colors">
                                View all notifications
                            </a>
                        </div>
                    </div>
                </div>

                <!-- User Menu -->
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" class="flex items-center space-x-2 bg-white/10 hover:bg-white/20 px-3 py-2 rounded-lg transition-colors">
                        <div class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center">
                            <i class="fas fa-user text-sm"></i>
                        </div>
                        <div class="text-left hidden md:block">
                            <div class="text-sm font-medium"><?= htmlspecialchars($user['username']) ?></div>
                            <div class="text-xs text-primary-100"><?= ucfirst($user['role']) ?></div>
                        </div>
                        <i class="fas fa-chevron-down text-xs transition-transform" :class="{ 'rotate-180': open }"></i>
                    </button>

                    <div x-show="open"
                        @click.away="open = false"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 transform scale-95"
                        x-transition:enter-end="opacity-100 transform scale-100"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 transform scale-100"
                        x-transition:leave-end="opacity-0 transform scale-95"
                        class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-xl border border-gray-200 z-50"
                        style="display: none;">
                        <div class="p-2">
                            <a href="../profile/profile.php" class="flex items-center space-x-2 px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-md">
                                <i class="fas fa-user text-gray-400"></i>
                                <span>Profile</span>
                            </a>
                            <a href="../profile/profile.php" class="flex items-center space-x-2 px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-md">
                                <i class="fas fa-cog text-gray-400"></i>
                                <span>Settings</span>
                            </a>
                            <div class="border-t border-gray-100 my-1"></div>
                            <a href="<?= BASE_URL ?>auth/logout.php" class="flex items-center space-x-2 px-3 py-2 text-sm text-red-600 hover:bg-red-50 rounded-md">
                                <i class="fas fa-sign-out-alt"></i>
                                <span>Logout</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <div class="content-wrapper">

            <!-- Notification Details Modal (Added to Header) -->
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
                        // Construct the correct path to NotificationController - works from any page
                        const basePath = window.location.pathname.includes('/view/') ? '../..' : '..';
                        const url = `${basePath}/app/controllers/NotificationController.php?get_notification=${notificationId}`;

                        console.log('Fetching from URL:', url);

                        const response = await fetch(url, {
                            method: 'GET',
                            headers: {
                                'Content-Type': 'application/json',
                            },
                            credentials: 'same-origin'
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
                        const basePath = window.location.pathname.includes('/view/') ? '../..' : '..';
                        const url = `${basePath}/app/controllers/NotificationController.php?mark_read=${notificationId}`;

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
                                notificationElement.classList.remove('notification-unread');
                                const newBadge = notificationElement.querySelector('.bg-blue-100');
                                if (newBadge) {
                                    newBadge.remove();
                                }

                                // Remove the mark as read button
                                const markReadButton = notificationElement.querySelector('button[onclick*="markAsRead"]');
                                if (markReadButton) {
                                    markReadButton.remove();
                                }
                            }
                        }
                    } catch (error) {
                        console.error('Error marking as read:', error);
                    }
                }

                // Function to mark all notifications as read
                function markAllAsRead() {
                    const basePath = window.location.pathname.includes('/view/') ? '../..' : '..';
                    const url = `${basePath}/app/controllers/NotificationController.php?mark_all_read=1`;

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