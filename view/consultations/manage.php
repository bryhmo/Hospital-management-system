<?php
require_once '../../app/config/config.php';
require_once '../../app/config/database.php';
require_once '../../app/helpers/auth.php';
require_once '../../app/models/Consultation.php';
requireLogin();

if (!hasRole('admin')) {
    header("Location: " . BASE_URL . "auth/login.php");
    exit;
}

$consultation = new Consultation($pdo);

// 🔹 Pagination setup
$limit = 20; // records per page
$page = isset($_GET['page']) && $_GET['page'] > 0 ? (int) $_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Fetch paginated data
$result = $consultation->paginate($page, $limit);
$consultations = $result['data'];
$totalConsultations = $result['total'] ?? 0;
$totalPages = $result['lastPage'] ?? 1;

// Get staff members for assignment
$staffMembers = $consultation->getStaffMembers();

include '../layouts/header.php';
include '../layouts/sidebar.php';
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <!-- Header Section -->
    <div class="mb-8">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
            <div class="mb-4 lg:mb-0">
                <div class="flex items-center space-x-3">
                    <div class="p-2 bg-indigo-600 rounded-xl shadow-lg">
                        <i class="fas fa-calendar-check text-white text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-gray-800">Consultations</h1>
                        <p class="text-gray-500 mt-1">Manage and track patient consultation requests</p>
                    </div>
                </div>
            </div>
            <div class="flex flex-col sm:flex-row gap-3">
                <button onclick="window.location.reload()"
                    class="inline-flex items-center justify-center space-x-3 bg-gradient-to-r from-indigo-600 to-indigo-700 hover:from-indigo-700 hover:to-indigo-800 text-white font-semibold py-3 px-6 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300 group">
                    <i class="fas fa-sync-alt group-hover:rotate-180 transition-transform"></i>
                    <span>Refresh</span>
                </button>
                <button onclick="exportConsultations()"
                    class="inline-flex items-center justify-center space-x-3 bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white font-semibold py-3 px-6 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300">
                    <i class="fas fa-file-export"></i>
                    <span>Export</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100 hover:shadow-xl transition-shadow duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Total Consultations</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1"><?= $totalConsultations ?></p>
                </div>
                <div class="p-3 bg-indigo-100 rounded-xl">
                    <i class="fas fa-calendar-check text-indigo-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100 hover:shadow-xl transition-shadow duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Today's Requests</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">
                        <?= count(array_filter($consultations, function ($consultation) {
                            return date('Y-m-d') === date('Y-m-d', strtotime($consultation['submitted_at']));
                        })) ?>
                    </p>
                </div>
                <div class="p-3 bg-green-100 rounded-xl">
                    <i class="fas fa-calendar-day text-green-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100 hover:shadow-xl transition-shadow duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Pending Review</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">
                        <?= count(array_filter($consultations, function ($consultation) {
                            return $consultation['status'] === 'pending';
                        })) ?>
                    </p>
                </div>
                <div class="p-3 bg-yellow-100 rounded-xl">
                    <i class="fas fa-clock text-yellow-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100 hover:shadow-xl transition-shadow duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Assigned</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">
                        <?= count(array_filter($consultations, function ($consultation) {
                            return !empty($consultation['assigned_to']);
                        })) ?>
                    </p>
                </div>
                <div class="p-3 bg-orange-100 rounded-xl">
                    <i class="fas fa-user-md text-orange-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Card -->
    <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
        <!-- Card Header -->
        <div class="px-6 py-5 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-white">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-xl font-bold text-gray-800">Consultation Requests</h2>
                    <p class="text-gray-500 text-sm mt-1">Manage all patient consultation requests</p>
                </div>
                <div class="mt-4 sm:mt-0 flex flex-col sm:flex-row gap-3">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                        <input type="text"
                            placeholder="Search consultations..."
                            class="search-input pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 w-full sm:w-64 bg-white shadow-sm">
                    </div>
                    <select class="status-filter px-4 py-3 border border-gray-300 rounded-xl text-gray-700 hover:bg-gray-50 transition-colors duration-200 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">All Status</option>
                        <option value="pending">Pending</option>
                        <option value="contacted">Contacted</option>
                        <option value="scheduled">Scheduled</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Desktop Table -->
        <div class="hidden lg:block overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="py-4 px-6 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Patient Information</th>
                        <th class="py-4 px-6 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Contact Details</th>
                        <th class="py-4 px-6 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Service & Status</th>
                        <th class="py-4 px-6 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php foreach ($consultations as $consultation): ?>
                        <tr class="hover:bg-gray-50 transition-colors duration-150 group consultation-item" data-id="<?= $consultation['id'] ?>">
                            <!-- Patient Information -->
                            <td class="py-4 px-6">
                                <div class="flex items-center space-x-4">
                                    <div class="w-12 h-12 bg-gradient-to-r from-indigo-500 to-indigo-600 rounded-xl flex items-center justify-center text-white font-bold text-lg shadow-lg">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <h3 class="font-semibold text-gray-900"><?= htmlspecialchars($consultation['first_name'] . ' ' . $consultation['last_name']) ?></h3>
                                        <div class="text-sm text-gray-500 mt-1 flex items-center space-x-4">
                                            <span class="flex items-center">
                                                <i class="fas fa-hashtag mr-2 text-gray-400"></i>
                                                ID #<?= $consultation['id'] ?>
                                            </span>
                                            <span class="flex items-center">
                                                <i class="fas fa-clock mr-2 text-gray-400"></i>
                                                <?= date('M d, Y', strtotime($consultation['submitted_at'])) ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <!-- Contact Details -->
                            <td class="py-4 px-6">
                                <div class="space-y-2">
                                    <div class="flex items-center space-x-2">
                                        <i class="fas fa-envelope text-gray-400 text-sm"></i>
                                        <a href="mailto:<?= htmlspecialchars($consultation['email']) ?>"
                                            class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">
                                            <?= htmlspecialchars($consultation['email']) ?>
                                        </a>
                                    </div>
                                    <?php if ($consultation['phone']): ?>
                                        <div class="flex items-center space-x-2">
                                            <i class="fas fa-phone text-gray-400 text-sm"></i>
                                            <a href="tel:<?= htmlspecialchars($consultation['phone']) ?>"
                                                class="text-gray-700 hover:text-gray-900 text-sm">
                                                <?= htmlspecialchars($consultation['phone']) ?>
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </td>

                            <!-- Service & Status -->
                            <td class="py-4 px-6">
                                <div class="space-y-3">
                                    <?php
                                    $serviceNames = [
                                        'psychological_assessments' => 'Psychological Assessments',
                                        'therapeutic_programs' => 'Therapeutic Programs',
                                        'rehabilitation' => 'Rehabilitation & Reintegration',
                                        'other' => 'Other Services'
                                    ];
                                    $serviceName = $serviceNames[$consultation['service']] ?? ucfirst(str_replace('_', ' ', $consultation['service']));
                                    ?>
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm text-gray-600">Service</span>
                                        <span class="font-semibold text-gray-900"><?= $serviceName ?></span>
                                    </div>

                                    <?php
                                    $statusConfig = [
                                        'pending' => ['color' => 'bg-yellow-100 text-yellow-800 border-yellow-200', 'icon' => 'clock'],
                                        'contacted' => ['color' => 'bg-blue-100 text-blue-800 border-blue-200', 'icon' => 'phone'],
                                        'scheduled' => ['color' => 'bg-green-100 text-green-800 border-green-200', 'icon' => 'calendar-check'],
                                        'completed' => ['color' => 'bg-gray-100 text-gray-800 border-gray-200', 'icon' => 'check-circle'],
                                        'cancelled' => ['color' => 'bg-red-100 text-red-800 border-red-200', 'icon' => 'times-circle']
                                    ];
                                    $status = $consultation['status'] ?? 'pending';
                                    $statusInfo = $statusConfig[$status] ?? $statusConfig['pending'];
                                    ?>
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm text-gray-600">Status</span>
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium border <?= $statusInfo['color'] ?>">
                                            <i class="fas fa-<?= $statusInfo['icon'] ?> mr-2"></i>
                                            <?= ucfirst($status) ?>
                                        </span>
                                    </div>
                                    <?php if ($consultation['assigned_to']): ?>
                                        <div class="flex items-center justify-between">
                                            <span class="text-sm text-gray-600">Assigned To</span>
                                            <span class="font-medium text-purple-600"><?= htmlspecialchars($consultation['staff_full_name'] ?? $consultation['assigned_staff_name'] ?? 'Staff') ?></span>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </td>

                            <!-- Actions -->
                            <td class="py-4 px-6">
                                <div class="flex items-center space-x-2">
                                    <button onclick="viewConsultation(<?= $consultation['id'] ?>)"
                                        class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition-colors duration-200 group">
                                        <i class="fas fa-eye group-hover:scale-110 transition-transform mr-2"></i>
                                        View
                                    </button>

                                    <div class="relative">
                                        <button onclick="toggleDropdown(<?= $consultation['id'] ?>)"
                                            class="inline-flex items-center px-3 py-2 border border-gray-300 bg-white hover:bg-gray-50 text-gray-700 text-sm font-medium rounded-lg transition-colors duration-200">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </button>

                                        <!-- Dropdown Menu -->
                                        <div id="dropdown-<?= $consultation['id'] ?>"
                                            class="hidden absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-xl border border-gray-200 z-10 py-1">
                                            <button onclick="assignConsultation(<?= $consultation['id'] ?>)"
                                                class="w-full text-left px-4 py-2 text-sm text-purple-600 hover:bg-purple-50 flex items-center">
                                                <i class="fas fa-user-md mr-3"></i>
                                                Assign Staff
                                            </button>
                                            <div class="border-t border-gray-200 my-1"></div>
                                            <button onclick="updateStatus(<?= $consultation['id'] ?>, 'contacted')"
                                                class="w-full text-left px-4 py-2 text-sm text-blue-600 hover:bg-blue-50 flex items-center">
                                                <i class="fas fa-phone mr-3"></i>
                                                Mark Contacted
                                            </button>
                                            <button onclick="updateStatus(<?= $consultation['id'] ?>, 'scheduled')"
                                                class="w-full text-left px-4 py-2 text-sm text-green-600 hover:bg-green-50 flex items-center">
                                                <i class="fas fa-calendar-check mr-3"></i>
                                                Mark Scheduled
                                            </button>
                                            <button onclick="updateStatus(<?= $consultation['id'] ?>, 'completed')"
                                                class="w-full text-left px-4 py-2 text-sm text-gray-600 hover:bg-gray-50 flex items-center">
                                                <i class="fas fa-check-circle mr-3"></i>
                                                Mark Completed
                                            </button>
                                            <div class="border-t border-gray-200 my-1"></div>
                                            <button onclick="deleteConsultation(<?= $consultation['id'] ?>)"
                                                class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 flex items-center">
                                                <i class="fas fa-trash mr-3"></i>
                                                Delete
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Mobile Cards -->
        <div class="lg:hidden">
            <div class="divide-y divide-gray-200">
                <?php foreach ($consultations as $consultation): ?>
                    <?php
                    $serviceNames = [
                        'psychological_assessments' => 'Psychological Assessments',
                        'therapeutic_programs' => 'Therapeutic Programs',
                        'rehabilitation' => 'Rehabilitation & Reintegration',
                        'other' => 'Other Services'
                    ];
                    $serviceName = $serviceNames[$consultation['service']] ?? ucfirst(str_replace('_', ' ', $consultation['service']));

                    $statusConfig = [
                        'pending' => ['color' => 'bg-yellow-100 text-yellow-800 border-yellow-200', 'icon' => 'clock'],
                        'contacted' => ['color' => 'bg-blue-100 text-blue-800 border-blue-200', 'icon' => 'phone'],
                        'scheduled' => ['color' => 'bg-green-100 text-green-800 border-green-200', 'icon' => 'calendar-check'],
                        'completed' => ['color' => 'bg-gray-100 text-gray-800 border-gray-200', 'icon' => 'check-circle'],
                        'cancelled' => ['color' => 'bg-red-100 text-red-800 border-red-200', 'icon' => 'times-circle']
                    ];
                    $status = $consultation['status'] ?? 'pending';
                    $statusInfo = $statusConfig[$status] ?? $statusConfig['pending'];
                    ?>
                    <div class="p-6 hover:bg-gray-50 transition-colors duration-150 consultation-item" data-id="<?= $consultation['id'] ?>">
                        <!-- Consultation Header -->
                        <div class="flex items-start justify-between mb-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-12 h-12 bg-gradient-to-r from-indigo-500 to-indigo-600 rounded-xl flex items-center justify-center text-white font-bold text-lg shadow-lg">
                                    <i class="fas fa-user"></i>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-gray-900 text-lg"><?= htmlspecialchars($consultation['first_name'] . ' ' . $consultation['last_name']) ?></h3>
                                    <div class="flex items-center space-x-2 mt-1">
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium border <?= $statusInfo['color'] ?>">
                                            <i class="fas fa-<?= $statusInfo['icon'] ?> mr-1"></i>
                                            <?= ucfirst($status) ?>
                                        </span>
                                        <span class="text-sm text-gray-500">
                                            #<?= $consultation['id'] ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <button class="mobile-action-trigger p-2 text-gray-400 hover:text-gray-600 rounded-lg hover:bg-gray-100 transition-colors"
                                onclick="showMobileActions(<?= $consultation['id'] ?>, this)">
                                <i class="fas fa-ellipsis-v"></i>
                            </button>
                        </div>

                        <!-- Consultation Details -->
                        <div class="grid grid-cols-1 gap-3 mb-4">
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">Service</span>
                                <span class="font-semibold text-gray-900"><?= $serviceName ?></span>
                            </div>

                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">Email</span>
                                <a href="mailto:<?= htmlspecialchars($consultation['email']) ?>"
                                    class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">
                                    <?= htmlspecialchars($consultation['email']) ?>
                                </a>
                            </div>

                            <?php if ($consultation['phone']): ?>
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-600">Phone</span>
                                    <a href="tel:<?= htmlspecialchars($consultation['phone']) ?>"
                                        class="text-gray-700 hover:text-gray-900 text-sm">
                                        <?= htmlspecialchars($consultation['phone']) ?>
                                    </a>
                                </div>
                            <?php endif; ?>

                            <?php if ($consultation['assigned_to']): ?>
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-600">Assigned To</span>
                                    <span class="font-medium text-purple-600"><?= htmlspecialchars($consultation['staff_full_name'] ?? $consultation['assigned_staff_name'] ?? 'Staff') ?></span>
                                </div>
                            <?php endif; ?>

                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">Date Submitted</span>
                                <span class="font-semibold text-gray-900"><?= date('M d, Y', strtotime($consultation['submitted_at'])) ?></span>
                            </div>

                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">Time</span>
                                <span class="text-sm text-gray-500"><?= date('h:i A', strtotime($consultation['submitted_at'])) ?></span>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex space-x-2 pt-4 border-t border-gray-200">
                            <button onclick="viewConsultation(<?= $consultation['id'] ?>)"
                                class="flex-1 inline-flex items-center justify-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition-colors duration-200">
                                <i class="fas fa-eye mr-2"></i>
                                View Details
                            </button>
                            <button onclick="assignConsultation(<?= $consultation['id'] ?>)"
                                class="inline-flex items-center justify-center px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white text-sm font-medium rounded-lg transition-colors duration-200">
                                <i class="fas fa-user-md"></i>
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Empty State -->
        <?php if (empty($consultations)): ?>
            <div class="text-center py-16">
                <div class="max-w-md mx-auto">
                    <div class="w-24 h-24 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-calendar-check text-gray-300 text-4xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-2">No consultation requests</h3>
                    <p class="text-gray-500 mb-8">Patient consultation requests will appear here as they are submitted.</p>
                    <button onclick="window.location.reload()"
                        class="inline-flex items-center space-x-3 bg-gradient-to-r from-indigo-600 to-indigo-700 hover:from-indigo-700 hover:to-indigo-800 text-white font-semibold py-3 px-8 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300">
                        <i class="fas fa-sync-alt"></i>
                        <span>Refresh</span>
                    </button>
                </div>
            </div>
        <?php else: ?>
            <!-- Pagination -->
            <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                    <div class="text-sm text-gray-700 mb-4 sm:mb-0">
                        Showing <span class="font-semibold"><?= $offset + 1 ?></span> to
                        <span class="font-semibold"><?= min($offset + $limit, $totalConsultations) ?></span> of
                        <span class="font-semibold"><?= $totalConsultations ?></span> consultations
                    </div>

                    <?php if ($totalPages > 1): ?>
                        <div class="flex items-center space-x-2">
                            <?php if ($page > 1): ?>
                                <a href="?page=<?= $page - 1 ?>"
                                    class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-xl text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors duration-200">
                                    <i class="fas fa-chevron-left mr-2"></i>
                                    Previous
                                </a>
                            <?php endif; ?>

                            <div class="flex space-x-1">
                                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                    <a href="?page=<?= $i ?>"
                                        class="inline-flex items-center justify-center w-10 h-10 rounded-xl text-sm font-medium transition-colors duration-200 <?= $i === $page ? 'bg-indigo-600 text-white shadow-lg' : 'text-gray-700 bg-white border border-gray-300 hover:bg-gray-50' ?>">
                                        <?= $i ?>
                                    </a>
                                <?php endfor; ?>
                            </div>

                            <?php if ($page < $totalPages): ?>
                                <a href="?page=<?= $page + 1 ?>"
                                    class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-xl text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors duration-200">
                                    Next
                                    <i class="fas fa-chevron-right ml-2"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- View Consultation Modal -->
<div id="viewConsultationModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-2xl p-6 w-full max-w-4xl mx-4 max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-2xl font-bold text-gray-800">Consultation Details</h3>
            <button onclick="closeModal('viewConsultationModal')" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-2xl"></i>
            </button>
        </div>
        <div id="consultationDetails" class="space-y-6">
            <!-- Content will be loaded via AJAX -->
        </div>
    </div>
</div>

<!-- Assign Staff Modal -->
<div id="assignStaffModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-2xl p-6 w-full max-w-md mx-4">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-2xl font-bold text-gray-800">Assign Staff</h3>
            <button onclick="closeModal('assignStaffModal')" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-2xl"></i>
            </button>
        </div>
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Select Staff Member</label>
                <select id="staffSelect" class="w-full p-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">Select Staff Member</option>
                    <?php foreach ($staffMembers as $staff): ?>
                        <option value="<?= $staff['id'] ?>"><?= htmlspecialchars($staff['full_name'] ?? $staff['username']) ?> - <?= htmlspecialchars($staff['department'] ?? $staff['role']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Appointment Date & Time</label>
                <input type="datetime-local" id="appointmentDate" class="w-full p-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Instructions for Patient</label>
                <textarea id="instructions" rows="4" class="w-full p-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" placeholder="Enter instructions for the patient..."></textarea>
            </div>
            <div class="flex space-x-3 mt-6">
                <button onclick="closeModal('assignStaffModal')" class="flex-1 px-4 py-2 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 transition-colors">Cancel</button>
                <button onclick="confirmAssignment()" class="flex-1 px-4 py-2 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 transition-colors">Assign</button>
            </div>
        </div>
    </div>
</div>

<!-- Status Update Modal for Mobile -->
<div id="statusUpdateModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-2xl p-6 w-full max-w-sm mx-4">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-bold text-gray-800">Update Status</h3>
            <button onclick="closeModal('statusUpdateModal')" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <div class="space-y-3">
            <button onclick="updateStatusFromModal('contacted')"
                class="w-full flex items-center space-x-3 p-4 bg-blue-50 hover:bg-blue-100 text-blue-700 rounded-xl transition-colors">
                <i class="fas fa-phone text-lg"></i>
                <span class="font-medium">Mark as Contacted</span>
            </button>
            <button onclick="updateStatusFromModal('scheduled')"
                class="w-full flex items-center space-x-3 p-4 bg-green-50 hover:bg-green-100 text-green-700 rounded-xl transition-colors">
                <i class="fas fa-calendar-check text-lg"></i>
                <span class="font-medium">Mark as Scheduled</span>
            </button>
            <button onclick="updateStatusFromModal('completed')"
                class="w-full flex items-center space-x-3 p-4 bg-gray-50 hover:bg-gray-100 text-gray-700 rounded-xl transition-colors">
                <i class="fas fa-check-circle text-lg"></i>
                <span class="font-medium">Mark as Completed</span>
            </button>
            <button onclick="updateStatusFromModal('cancelled')"
                class="w-full flex items-center space-x-3 p-4 bg-red-50 hover:bg-red-100 text-red-700 rounded-xl transition-colors">
                <i class="fas fa-times-circle text-lg"></i>
                <span class="font-medium">Mark as Cancelled</span>
            </button>
        </div>
        <div class="mt-6 pt-4 border-t border-gray-200">
            <button onclick="closeModal('statusUpdateModal')"
                class="w-full px-4 py-2 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 transition-colors">
                Cancel
            </button>
        </div>
    </div>
</div>

<!-- Mobile Actions Panel -->
<div id="mobileActionsPanel" class="fixed inset-0 bg-black bg-opacity-50 flex items-end justify-center z-50 hidden lg:hidden">
    <div class="bg-white rounded-t-2xl w-full max-w-md mx-auto transform transition-transform duration-300 translate-y-full">
        <div class="p-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-800">Actions</h3>
                <button onclick="hideMobileActionsPanel()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
        </div>
        <div class="p-4 space-y-3">
            <button onclick="showStatusUpdateModal()"
                class="w-full flex items-center space-x-3 p-4 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 rounded-xl transition-colors">
                <i class="fas fa-sync-alt text-lg"></i>
                <span class="font-medium">Update Status</span>
            </button>
            <button onclick="assignConsultationFromMobile()"
                class="w-full flex items-center space-x-3 p-4 bg-purple-50 hover:bg-purple-100 text-purple-700 rounded-xl transition-colors">
                <i class="fas fa-user-md text-lg"></i>
                <span class="font-medium">Assign Staff</span>
            </button>
            <button onclick="viewConsultationFromMobile()"
                class="w-full flex items-center space-x-3 p-4 bg-blue-50 hover:bg-blue-100 text-blue-700 rounded-xl transition-colors">
                <i class="fas fa-eye text-lg"></i>
                <span class="font-medium">View Details</span>
            </button>
            <button onclick="deleteConsultationFromMobile()"
                class="w-full flex items-center space-x-3 p-4 bg-red-50 hover:bg-red-100 text-red-700 rounded-xl transition-colors">
                <i class="fas fa-trash text-lg"></i>
                <span class="font-medium">Delete Consultation</span>
            </button>
        </div>
        <div class="p-4 border-t border-gray-200">
            <button onclick="hideMobileActionsPanel()"
                class="w-full px-4 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl transition-colors font-medium">
                Cancel
            </button>
        </div>
    </div>
</div>

<script>
    let currentConsultationId = null;

    // Loader functions
    function showLoader(message = 'Please wait...') {
        let loader = document.getElementById('loaderOverlay');
        if (!loader) {
            loader = document.createElement('div');
            loader.id = 'loaderOverlay';
            loader.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-[9999]';
            loader.innerHTML = `
                <div class="bg-white rounded-2xl p-6 w-full max-w-sm mx-4 text-center">
                    <div class="loader-spinner border-4 border-gray-200 border-t-indigo-600 rounded-full w-12 h-12 animate-spin mx-auto mb-4"></div>
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Processing</h3>
                    <p class="text-gray-600 text-sm" id="loaderMessage">${message}</p>
                </div>
            `;
            document.body.appendChild(loader);
        } else {
            document.getElementById('loaderMessage').textContent = message;
            loader.classList.remove('hidden');
        }

        // Disable all action buttons
        document.querySelectorAll('button').forEach(btn => {
            if (btn.textContent.includes('Mark') || btn.textContent.includes('Delete') || btn.textContent.includes('Assign') || btn.textContent.includes('Update')) {
                btn.disabled = true;
                btn.style.opacity = '0.6';
                btn.style.cursor = 'not-allowed';
            }
        });
    }

    function hideLoader() {
        const loader = document.getElementById('loaderOverlay');
        if (loader) {
            loader.classList.add('hidden');
        }

        // Re-enable all action buttons
        document.querySelectorAll('button').forEach(btn => {
            if (btn.textContent.includes('Mark') || btn.textContent.includes('Delete') || btn.textContent.includes('Assign') || btn.textContent.includes('Update')) {
                btn.disabled = false;
                btn.style.opacity = '1';
                btn.style.cursor = 'pointer';
            }
        });
    }

    // Mobile actions panel
    function showMobileActions(consultationId, element) {
        currentConsultationId = consultationId;
        const panel = document.getElementById('mobileActionsPanel');
        panel.classList.remove('hidden');
        setTimeout(() => {
            panel.querySelector('.transform').classList.remove('translate-y-full');
        }, 50);
    }

    function hideMobileActionsPanel() {
        const panel = document.getElementById('mobileActionsPanel');
        panel.querySelector('.transform').classList.add('translate-y-full');
        setTimeout(() => {
            panel.classList.add('hidden');
        }, 300);
    }

    function showStatusUpdateModal() {
        hideMobileActionsPanel();
        document.getElementById('statusUpdateModal').classList.remove('hidden');
    }

    function updateStatusFromModal(status) {
        closeModal('statusUpdateModal');
        updateStatus(currentConsultationId, status);
    }

    function assignConsultationFromMobile() {
        hideMobileActionsPanel();
        assignConsultation(currentConsultationId);
    }

    function viewConsultationFromMobile() {
        hideMobileActionsPanel();
        viewConsultation(currentConsultationId);
    }

    function deleteConsultationFromMobile() {
        hideMobileActionsPanel();
        deleteConsultation(currentConsultationId);
    }

    // Consultation Management Functions
    function viewConsultation(id) {
        currentConsultationId = id;

        // Show loading state
        document.getElementById('consultationDetails').innerHTML = `
            <div class="flex justify-center items-center py-8">
                <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-600"></div>
            </div>
        `;

        // Fetch consultation details
        fetch(`get_consultation_details.php?id=${id}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const consultation = data.consultation;
                    const serviceNames = {
                        'psychological_assessments': 'Psychological Assessments',
                        'therapeutic_programs': 'Therapeutic Programs',
                        'rehabilitation': 'Rehabilitation & Reintegration',
                        'other': 'Other Services'
                    };
                    const serviceName = serviceNames[consultation.service] || consultation.service.replace('_', ' ');

                    document.getElementById('consultationDetails').innerHTML = `
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                            <!-- Patient Information -->
                            <div class="bg-gray-50 p-6 rounded-xl">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">Patient Information</h4>
                                <div class="space-y-3">
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Full Name:</span>
                                        <span class="font-semibold">${consultation.first_name} ${consultation.last_name}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Email:</span>
                                        <a href="mailto:${consultation.email}" class="text-indigo-600 hover:text-indigo-800">${consultation.email}</a>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Phone:</span>
                                        <span>${consultation.phone || 'Not provided'}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Submitted:</span>
                                        <span>${new Date(consultation.submitted_at).toLocaleString()}</span>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Service Information -->
                            <div class="bg-gray-50 p-6 rounded-xl">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">Service Information</h4>
                                <div class="space-y-3">
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Service:</span>
                                        <span class="font-semibold">${serviceName}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Status:</span>
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium ${getStatusClass(consultation.status)}">
                                            <i class="fas fa-${getStatusIcon(consultation.status)} mr-2"></i>
                                            ${consultation.status.charAt(0).toUpperCase() + consultation.status.slice(1)}
                                        </span>
                                    </div>
                                    ${consultation.assigned_to ? `
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Assigned To:</span>
                                        <span class="font-semibold text-purple-600">${consultation.staff_full_name || consultation.assigned_staff_name || 'Staff'}</span>
                                    </div>
                                    ` : ''}
                                    ${consultation.appointment_date ? `
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Appointment:</span>
                                        <span>${new Date(consultation.appointment_date).toLocaleString()}</span>
                                    </div>
                                    ` : ''}
                                </div>
                            </div>
                            
                            <!-- Patient Message -->
                            <div class="lg:col-span-2 bg-gray-50 p-6 rounded-xl">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">Patient Message</h4>
                                <div class="bg-white p-4 rounded-lg border border-gray-200">
                                    <p class="text-gray-700 whitespace-pre-wrap">${consultation.message}</p>
                                </div>
                            </div>
                            
                            ${consultation.instructions ? `
                            <!-- Instructions -->
                            <div class="lg:col-span-2 bg-blue-50 p-6 rounded-xl border border-blue-200">
                                <h4 class="text-lg font-semibold text-blue-800 mb-4">Instructions for Patient</h4>
                                <div class="bg-white p-4 rounded-lg border border-blue-200">
                                    <p class="text-gray-700 whitespace-pre-wrap">${consultation.instructions}</p>
                                </div>
                            </div>
                            ` : ''}
                            
                            ${consultation.admin_notes ? `
                            <!-- Admin Notes -->
                            <div class="lg:col-span-2 bg-yellow-50 p-6 rounded-xl border border-yellow-200">
                                <h4 class="text-lg font-semibold text-yellow-800 mb-4">Admin Notes</h4>
                                <div class="bg-white p-4 rounded-lg border border-yellow-200">
                                    <p class="text-gray-700 whitespace-pre-wrap">${consultation.admin_notes}</p>
                                </div>
                            </div>
                            ` : ''}
                        </div>
                    `;
                } else {
                    document.getElementById('consultationDetails').innerHTML = `
                        <div class="text-center py-8 text-red-600">
                            <i class="fas fa-exclamation-triangle text-4xl mb-4"></i>
                            <p>Error loading consultation details.</p>
                        </div>
                    `;
                }
            })
            .catch(error => {
                document.getElementById('consultationDetails').innerHTML = `
                    <div class="text-center py-8 text-red-600">
                        <i class="fas fa-exclamation-triangle text-4xl mb-4"></i>
                        <p>Error: ${error}</p>
                    </div>
                `;
            });

        document.getElementById('viewConsultationModal').classList.remove('hidden');
    }

    function assignConsultation(id) {
        currentConsultationId = id;
        document.getElementById('assignStaffModal').classList.remove('hidden');
    }

    function confirmAssignment() {
        const staffId = document.getElementById('staffSelect').value;
        const appointmentDate = document.getElementById('appointmentDate').value;
        const instructions = document.getElementById('instructions').value;

        if (!staffId) {
            alert('Please select a staff member');
            return;
        }

        showLoader('Assigning staff member...');

        const formData = new FormData();
        formData.append('action', 'assign_staff');
        formData.append('id', currentConsultationId);
        formData.append('staff_id', staffId);
        formData.append('appointment_date', appointmentDate);
        formData.append('instructions', instructions);

        fetch('../../app/controllers/ConsultationController.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                hideLoader();
                if (data.success) {
                    alert('Consultation assigned successfully');
                    closeModal('assignStaffModal');
                    window.location.reload();
                } else {
                    alert('Error assigning consultation: ' + data.message);
                }
            })
            .catch(error => {
                hideLoader();
                alert('Error assigning consultation: ' + error);
            });
    }

    function updateStatus(id, status) {
        const statusMessages = {
            'contacted': 'Marking as contacted...',
            'scheduled': 'Marking as scheduled...',
            'completed': 'Marking as completed...',
            'cancelled': 'Marking as cancelled...'
        };

        if (confirm('Are you sure you want to update the status of this consultation?')) {
            showLoader(statusMessages[status] || 'Updating status...');

            const formData = new FormData();
            formData.append('action', 'update_status');
            formData.append('id', id);
            formData.append('status', status);

            fetch('../../app/controllers/ConsultationController.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    hideLoader();
                    if (data.success) {
                        alert('Status updated successfully');
                        window.location.reload();
                    } else {
                        alert('Error updating status: ' + data.message);
                    }
                })
                .catch(error => {
                    hideLoader();
                    alert('Error updating status: ' + error);
                });
        }
    }

    function deleteConsultation(id) {
        if (confirm('Are you sure you want to delete this consultation? This action cannot be undone.')) {
            showLoader('Deleting consultation...');

            const formData = new FormData();
            formData.append('action', 'delete');
            formData.append('id', id);

            fetch('../../app/controllers/ConsultationController.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    hideLoader();
                    if (data.success) {
                        alert('Consultation deleted successfully');
                        window.location.reload();
                    } else {
                        alert('Error deleting consultation: ' + data.message);
                    }
                })
                .catch(error => {
                    hideLoader();
                    alert('Error deleting consultation: ' + error);
                });
        }
    }

    function closeModal(modalId) {
        document.getElementById(modalId).classList.add('hidden');
    }

    function exportConsultations() {
        window.location.href = 'export_consultations.php';
    }

    function getStatusClass(status) {
        const statusConfig = {
            'pending': 'bg-yellow-100 text-yellow-800 border-yellow-200',
            'contacted': 'bg-blue-100 text-blue-800 border-blue-200',
            'scheduled': 'bg-green-100 text-green-800 border-green-200',
            'completed': 'bg-gray-100 text-gray-800 border-gray-200',
            'cancelled': 'bg-red-100 text-red-800 border-red-200'
        };
        return statusConfig[status] || statusConfig.pending;
    }

    function getStatusIcon(status) {
        const statusConfig = {
            'pending': 'clock',
            'contacted': 'phone',
            'scheduled': 'calendar-check',
            'completed': 'check-circle',
            'cancelled': 'times-circle'
        };
        return statusConfig[status] || statusConfig.pending;
    }

    // Add this function to handle the dropdown toggle properly
    function toggleDropdown(id) {
        const dropdown = document.getElementById('dropdown-' + id);
        const isHidden = dropdown.classList.contains('hidden');

        // Close all other dropdowns
        document.querySelectorAll('[id^="dropdown-"]').forEach(otherDropdown => {
            otherDropdown.classList.add('hidden');
        });

        // Toggle the current dropdown
        if (isHidden) {
            dropdown.classList.remove('hidden');
        } else {
            dropdown.classList.add('hidden');
        }
    }

    // Event delegation for mobile consultation items
    document.addEventListener('click', function(e) {
        // Handle clicks on consultation items for mobile
        if (window.innerWidth < 1024) {
            const consultationItem = e.target.closest('.consultation-item');
            if (consultationItem && !e.target.closest('button')) {
                const consultationId = consultationItem.dataset.id;
                currentConsultationId = consultationId;
                showMobileActions(consultationId, consultationItem);
            }
        }
    });

    document.addEventListener('DOMContentLoaded', function() {
        // Search functionality
        const searchInput = document.querySelector('.search-input');
        const statusFilter = document.querySelector('.status-filter');

        function filterConsultations() {
            const searchTerm = searchInput.value.toLowerCase().trim();
            const statusTerm = statusFilter.value.toLowerCase();

            // Desktop table rows
            const desktopRows = document.querySelectorAll('tbody tr');
            desktopRows.forEach(row => {
                const text = row.textContent.toLowerCase();
                const status = row.querySelector('.inline-flex.items-center')?.textContent.toLowerCase() || '';

                const matchesSearch = text.includes(searchTerm);
                const matchesStatus = !statusTerm || status.includes(statusTerm);

                row.style.display = (matchesSearch && matchesStatus) ? '' : 'none';
            });

            // Mobile cards
            const mobileCards = document.querySelectorAll('.lg\\:hidden > div > div');
            mobileCards.forEach(card => {
                const text = card.textContent.toLowerCase();
                const status = card.querySelector('.inline-flex.items-center')?.textContent.toLowerCase() || '';

                const matchesSearch = text.includes(searchTerm);
                const matchesStatus = !statusTerm || status.includes(statusTerm);

                card.style.display = (matchesSearch && matchesStatus) ? '' : 'none';
            });
        }

        searchInput.addEventListener('input', filterConsultations);
        statusFilter.addEventListener('change', filterConsultations);

        // Dropdown functionality
        function toggleDropdown(id) {
            const dropdown = document.getElementById('dropdown-' + id);
            dropdown.classList.toggle('hidden');

            // Close other dropdowns
            document.querySelectorAll('[id^="dropdown-"]').forEach(otherDropdown => {
                if (otherDropdown.id !== 'dropdown-' + id) {
                    otherDropdown.classList.add('hidden');
                }
            });
        }

        // Close dropdowns when clicking outside
        document.addEventListener('click', function(e) {
            if (!e.target.closest('[id^="dropdown-"]') && !e.target.closest('[onclick*="toggleDropdown"]')) {
                document.querySelectorAll('[id^="dropdown-"]').forEach(dropdown => {
                    dropdown.classList.add('hidden');
                });
            }

            // Hide mobile actions when clicking outside
            if (!e.target.closest('#mobileActionsPanel') && !e.target.closest('.mobile-action-trigger') && !e.target.closest('.consultation-item')) {
                hideMobileActionsPanel();
            }

            // Close modals when clicking on backdrop
            if (e.target.id === 'viewConsultationModal' || e.target.id === 'assignStaffModal' || e.target.id === 'statusUpdateModal') {
                closeModal(e.target.id);
            }
        });

        // Close mobile actions panel with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                hideMobileActionsPanel();
                closeModal('viewConsultationModal');
                closeModal('assignStaffModal');
                closeModal('statusUpdateModal');
            }
        });

        // Auto-refresh every 30 seconds
        setInterval(() => {
            window.location.reload();
        }, 30000);
    });

    // Utility function to handle API errors consistently
    function handleApiError(error, operation = 'operation') {
        console.error(`Error during ${operation}:`, error);
        hideLoader();
        alert(`Error during ${operation}. Please try again.`);
    }

    // Debounce function for search optimization
    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

    // Enhanced search with debouncing
    const debouncedSearch = debounce(function() {
        const searchInput = document.querySelector('.search-input');
        const statusFilter = document.querySelector('.status-filter');
        const searchTerm = searchInput.value.toLowerCase().trim();
        const statusTerm = statusFilter.value.toLowerCase();

        // Desktop table rows
        const desktopRows = document.querySelectorAll('tbody tr');
        desktopRows.forEach(row => {
            const text = row.textContent.toLowerCase();
            const status = row.querySelector('.inline-flex.items-center')?.textContent.toLowerCase() || '';

            const matchesSearch = text.includes(searchTerm);
            const matchesStatus = !statusTerm || status.includes(statusTerm);

            row.style.display = (matchesSearch && matchesStatus) ? '' : 'none';
        });

        // Mobile cards
        const mobileCards = document.querySelectorAll('.lg\\:hidden > div > div');
        mobileCards.forEach(card => {
            const text = card.textContent.toLowerCase();
            const status = card.querySelector('.inline-flex.items-center')?.textContent.toLowerCase() || '';

            const matchesSearch = text.includes(searchTerm);
            const matchesStatus = !statusTerm || status.includes(statusTerm);

            card.style.display = (matchesSearch && matchesStatus) ? '' : 'none';
        });
    }, 300);

    // Initialize enhanced search
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.querySelector('.search-input');
        const statusFilter = document.querySelector('.status-filter');

        if (searchInput) {
            searchInput.addEventListener('input', debouncedSearch);
        }
        if (statusFilter) {
            statusFilter.addEventListener('change', debouncedSearch);
        }
    });
</script>

<style>
    .loader-spinner {
        border: 4px solid #f3f4f6;
        border-top: 4px solid #4f46e5;
        border-radius: 50%;
        width: 50px;
        height: 50px;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }

    /* Smooth transitions for mobile panel */
    #mobileActionsPanel .transform {
        transition: transform 0.3s ease-in-out;
    }

    /* Mobile action trigger styles */
    .mobile-action-trigger {
        transition: all 0.3s ease;
    }

    .mobile-action-trigger:hover {
        background-color: #f3f4f6;
    }

    /* Consultation item hover effects */
    .consultation-item {
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .consultation-item:active {
        background-color: #f9fafb;
        transform: scale(0.98);
    }

    /* Status colors */
    .bg-yellow-100 {
        background-color: #fef3c7;
    }

    .bg-blue-100 {
        background-color: #dbeafe;
    }

    .bg-green-100 {
        background-color: #dcfce7;
    }

    .bg-gray-100 {
        background-color: #f3f4f6;
    }

    .bg-red-100 {
        background-color: #fee2e2;
    }

    .bg-purple-100 {
        background-color: #f3e8ff;
    }

    .bg-indigo-100 {
        background-color: #e0e7ff;
    }

    .bg-orange-100 {
        background-color: #ffedd5;
    }

    /* Smooth transitions for search filtering */
    tbody tr,
    .lg\\:hidden>div>div {
        transition: all 0.3s ease-in-out;
    }

    /* Custom scrollbar for table */
    .hidden.lg\\:block::-webkit-scrollbar {
        height: 8px;
    }

    .hidden.lg\\:block::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 4px;
    }

    .hidden.lg\\:block::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 4px;
    }

    .hidden.lg\\:block::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }
</style>

<?php include '../layouts/footer.php'; ?>