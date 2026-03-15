<?php
require_once '../../app/config/config.php';
require_once '../../app/config/database.php';
require_once '../../app/models/SupportContact.php';
require_once '../../app/helpers/auth.php';
requireLogin();

$model = new SupportContact($pdo);

$userRole = $_SESSION['user']['role'];
$userId   = $_SESSION['user']['id'];

// ✅ Get staff/patient ID based on role
$staffId = null;
$patientId = null;

if (in_array($userRole, ['doctor', 'nurse', 'therapist'])) {
    $staffId = $model->getStaffIdByUserId($userId);
} elseif ($userRole === 'patient') {
    $patientId = $model->getPatientIdByUserId($userId);
}

// 🔹 Pagination setup
$limit = 10; // records per page
$page = isset($_GET['page']) && $_GET['page'] > 0 ? (int) $_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Fetch role-based paginated contacts
$totalContacts = $model->countByRole($userRole, $staffId, $patientId);
$totalPages = ceil($totalContacts / $limit);
$contacts = $model->getPaginatedByRole($limit, $offset, $userRole, $staffId, $patientId);

include '../layouts/header.php';
include '../layouts/sidebar.php';
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <!-- Header Section -->
    <div class="mb-8">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
            <div class="mb-4 lg:mb-0">
                <div class="flex items-center space-x-3">
                    <div class="p-2 bg-teal-600 rounded-xl shadow-lg">
                        <i class="fas fa-address-book text-white text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-gray-800">Support Contacts</h1>
                        <p class="text-gray-500 mt-1">
                            <?php if ($userRole === 'doctor'): ?>
                                Manage support contacts for patients under your care
                            <?php elseif ($userRole === 'therapist'): ?>
                                Manage support contacts for your therapy patients
                            <?php elseif ($userRole === 'nurse'): ?>
                                Manage support contacts for patients you're assigned to
                            <?php elseif ($userRole === 'patient'): ?>
                                View your emergency contacts and support network
                            <?php else: ?>
                                Manage patient emergency contacts and support networks
                            <?php endif; ?>
                        </p>
                    </div>
                </div>
            </div>
            <div class="flex flex-col sm:flex-row gap-3">
                <?php if (in_array($userRole, ['admin', 'doctor'])): ?>
                    <a href="add.php"
                        class="inline-flex items-center justify-center space-x-3 bg-gradient-to-r from-teal-600 to-teal-700 hover:from-teal-700 hover:to-teal-800 text-white font-semibold py-3 px-6 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300 group">
                        <i class="fas fa-plus-circle group-hover:scale-110 transition-transform"></i>
                        <span>New Contact</span>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Flash Messages -->
    <?php if (isset($_GET['success']) || isset($_GET['updated']) || isset($_GET['deleted']) || isset($_GET['error'])): ?>
        <?php
        if (isset($_GET['success'])) {
            $message = "Support contact added successfully!";
            $isError = false;
        } elseif (isset($_GET['updated'])) {
            $message = "Support contact updated successfully!";
            $isError = false;
        } elseif (isset($_GET['deleted'])) {
            $message = "Support contact deleted successfully!";
            $isError = false;
        } else {
            $message = htmlspecialchars($_GET['error']);
            $isError = true;
        }

        $bgColor = $isError ? 'bg-red-50 border-red-200' : 'bg-green-50 border-green-200';
        $textColor = $isError ? 'text-red-800' : 'text-green-800';
        $icon = $isError ? 'fa-exclamation-circle text-red-500' : 'fa-check-circle text-green-500';
        $borderColor = $isError ? 'border-l-4 border-red-500' : 'border-l-4 border-green-500';
        ?>
        <div id="flash-message" class="<?= $bgColor ?> <?= $borderColor ?> <?= $textColor ?> p-4 rounded-lg mb-6 flex items-start shadow-sm transition-all duration-500 animate-fade-in">
            <i class="fas <?= $icon ?> mt-0.5 mr-3 text-lg"></i>
            <div class="flex-1">
                <p class="font-medium"><?= $message ?></p>
            </div>
            <button onclick="this.parentElement.remove()" class="ml-4 text-gray-400 hover:text-gray-600 transition-colors">
                <i class="fas fa-times"></i>
            </button>
        </div>
    <?php endif; ?>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100 hover:shadow-xl transition-shadow duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Total Contacts</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1"><?= $totalContacts ?></p>
                </div>
                <div class="p-3 bg-teal-100 rounded-xl">
                    <i class="fas fa-users text-teal-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100 hover:shadow-xl transition-shadow duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Primary Contacts</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">
                        <?= count(array_filter($contacts, fn($c) => $c['involvement_level'] === 'primary')) ?>
                    </p>
                </div>
                <div class="p-3 bg-blue-100 rounded-xl">
                    <i class="fas fa-star text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100 hover:shadow-xl transition-shadow duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Secondary Contacts</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">
                        <?= count(array_filter($contacts, fn($c) => $c['involvement_level'] === 'secondary')) ?>
                    </p>
                </div>
                <div class="p-3 bg-purple-100 rounded-xl">
                    <i class="fas fa-user-friends text-purple-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100 hover:shadow-xl transition-shadow duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">This Page</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1"><?= count($contacts) ?></p>
                </div>
                <div class="p-3 bg-orange-100 rounded-xl">
                    <i class="fas fa-list text-orange-600 text-xl"></i>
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
                    <h2 class="text-xl font-bold text-gray-800">
                        <?php if ($userRole === 'doctor'): ?>
                            Patient Support Contacts
                        <?php elseif ($userRole === 'therapist'): ?>
                            Therapy Patient Contacts
                        <?php elseif ($userRole === 'nurse'): ?>
                            Assigned Patient Contacts
                        <?php elseif ($userRole === 'patient'): ?>
                            My Support Contacts
                        <?php else: ?>
                            Patient Support Contacts
                        <?php endif; ?>
                    </h2>
                    <p class="text-gray-500 text-sm mt-1">
                        <?php if ($userRole === 'doctor'): ?>
                            Emergency contacts for patients under your medical care
                        <?php elseif ($userRole === 'therapist'): ?>
                            Support network for patients in your therapy sessions
                        <?php elseif ($userRole === 'nurse'): ?>
                            Emergency contacts for patients assigned to your care
                        <?php elseif ($userRole === 'patient'): ?>
                            Your emergency contacts and support network
                        <?php else: ?>
                            Emergency contacts and support network management
                        <?php endif; ?>
                    </p>
                </div>
                <!-- ... rest of search/filter section remains the same ... -->
                <div class="mt-4 sm:mt-0 flex flex-col sm:flex-row gap-3">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                        <input type="text"
                            placeholder="Search contacts..."
                            class="search-input pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-all duration-200 w-full sm:w-64 bg-white shadow-sm">
                    </div>
                    <button class="px-4 py-3 border border-gray-300 rounded-xl text-gray-700 hover:bg-gray-50 transition-colors duration-200 flex items-center space-x-2">
                        <i class="fas fa-filter text-gray-400"></i>
                        <span>Filter</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Desktop Table -->
        <div class="hidden lg:block overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="py-4 px-6 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Contact Information</th>
                        <th class="py-4 px-6 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Patient Details</th>
                        <th class="py-4 px-6 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Involvement Level</th>
                        <th class="py-4 px-6 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php foreach ($contacts as $c): ?>
                        <tr class="hover:bg-gray-50 transition-colors duration-150 group">
                            <!-- Contact Information -->
                            <td class="py-4 px-6">
                                <div class="flex items-center space-x-4">
                                    <div class="w-12 h-12 bg-gradient-to-r from-teal-500 to-teal-600 rounded-xl flex items-center justify-center text-white font-bold text-lg shadow-lg">
                                        <i class="fas fa-user-circle"></i>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <h3 class="font-semibold text-gray-900"><?= htmlspecialchars($c['name']) ?></h3>
                                        <div class="text-sm text-gray-500 mt-1 flex items-center space-x-4">
                                            <span class="flex items-center">
                                                <i class="fas fa-phone-alt mr-2 text-gray-400"></i>
                                                <?= htmlspecialchars($c['contact']) ?>
                                            </span>
                                            <span class="flex items-center">
                                                <i class="fas fa-hashtag mr-2 text-gray-400"></i>
                                                Contact #<?= $c['id'] ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <!-- Patient Details -->
                            <td class="py-4 px-6">
                                <div class="space-y-2">
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm text-gray-600">Patient</span>
                                        <span class="font-semibold text-gray-900"><?= htmlspecialchars($c['patient_name']) ?></span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm text-gray-600">Relation</span>
                                        <span class="font-medium text-teal-600"><?= htmlspecialchars($c['relation']) ?></span>
                                    </div>
                                </div>
                            </td>

                            <!-- Involvement Level -->
                            <td class="py-4 px-6">
                                <?php
                                $levelConfig = [
                                    'primary' => ['color' => 'bg-blue-100 text-blue-800 border-blue-200', 'icon' => 'star'],
                                    'secondary' => ['color' => 'bg-purple-100 text-purple-800 border-purple-200', 'icon' => 'user-friends'],
                                    'tertiary' => ['color' => 'bg-gray-100 text-gray-800 border-gray-200', 'icon' => 'user']
                                ];
                                $level = $c['involvement_level'] ?? 'secondary';
                                $config = $levelConfig[$level] ?? $levelConfig['secondary'];
                                ?>
                                <span class="inline-flex items-center px-3 py-2 rounded-full text-sm font-medium border <?= $config['color'] ?>">
                                    <i class="fas fa-<?= $config['icon'] ?> mr-2"></i>
                                    <?= ucfirst($level) ?>
                                </span>
                            </td>

                            <!-- Actions -->
                            <td class="py-4 px-6 text-right">
                                <div class="flex justify-end space-x-2 opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                                    <a href="view.php?id=<?= $c['id'] ?>"
                                        class="inline-flex items-center justify-center w-10 h-10 bg-blue-50 hover:bg-blue-100 text-blue-600 rounded-xl transition-colors duration-200 tooltip"
                                        data-tooltip="View Contact Details">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <?php if ($userRole === 'admin'): ?>
                                        <a href="edit.php?id=<?= $c['id'] ?>"
                                            class="inline-flex items-center justify-center w-10 h-10 bg-teal-50 hover:bg-teal-100 text-teal-600 rounded-xl transition-colors duration-200 tooltip"
                                            data-tooltip="Edit Contact">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="../../app/controllers/SupportContactController.php?action=delete&id=<?= $c['id'] ?>"
                                            class="inline-flex items-center justify-center w-10 h-10 bg-red-50 hover:bg-red-100 text-red-600 rounded-xl transition-colors duration-200 tooltip delete-contact"
                                            data-tooltip="Delete Contact"
                                            onclick="return confirm('Are you sure you want to delete this support contact? This action cannot be undone.')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    <?php else: ?>
                                        <button class="inline-flex items-center justify-center w-10 h-10 bg-gray-100 text-gray-400 rounded-xl cursor-not-allowed tooltip"
                                            data-tooltip="Admin Only">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="inline-flex items-center justify-center w-10 h-10 bg-gray-100 text-gray-400 rounded-xl cursor-not-allowed tooltip"
                                            data-tooltip="Admin Only">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    <?php endif; ?>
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
                <?php foreach ($contacts as $c): ?>
                    <?php
                    $levelConfig = [
                        'primary' => ['color' => 'bg-blue-100 text-blue-800 border-blue-200', 'icon' => 'star'],
                        'secondary' => ['color' => 'bg-purple-100 text-purple-800 border-purple-200', 'icon' => 'user-friends'],
                        'tertiary' => ['color' => 'bg-gray-100 text-gray-800 border-gray-200', 'icon' => 'user']
                    ];
                    $level = $c['involvement_level'] ?? 'secondary';
                    $config = $levelConfig[$level] ?? $levelConfig['secondary'];
                    ?>
                    <div class="p-6 hover:bg-gray-50 transition-colors duration-150">
                        <!-- Contact Header -->
                        <div class="flex items-start justify-between mb-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-12 h-12 bg-gradient-to-r from-teal-500 to-teal-600 rounded-xl flex items-center justify-center text-white font-bold text-lg shadow-lg">
                                    <i class="fas fa-user-circle"></i>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-gray-900 text-lg"><?= htmlspecialchars($c['name']) ?></h3>
                                    <div class="flex items-center space-x-2 mt-1">
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium border <?= $config['color'] ?>">
                                            <i class="fas fa-<?= $config['icon'] ?> mr-1"></i>
                                            <?= ucfirst($level) ?>
                                        </span>
                                        <span class="text-sm text-gray-500">
                                            #<?= $c['id'] ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Contact Details -->
                        <div class="grid grid-cols-1 gap-3 mb-4">
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">Patient</span>
                                <span class="font-semibold text-gray-900"><?= htmlspecialchars($c['patient_name']) ?></span>
                            </div>

                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">Relation</span>
                                <span class="font-medium text-teal-600"><?= htmlspecialchars($c['relation']) ?></span>
                            </div>

                            <div class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-phone-alt mr-2 text-gray-400"></i>
                                <span><?= htmlspecialchars($c['contact']) ?></span>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="flex justify-between items-center pt-4 border-t border-gray-200">
                            <div class="text-xs text-gray-500">
                                Contact ID: <?= $c['id'] ?>
                            </div>
                            <div class="flex space-x-2">
                                <a href="view.php?id=<?= $c['id'] ?>"
                                    class="inline-flex items-center justify-center w-12 h-12 bg-blue-50 hover:bg-blue-100 text-blue-600 rounded-xl transition-colors duration-200">
                                    <i class="fas fa-eye"></i>
                                </a>

                                <?php if ($userRole === 'admin'): ?>
                                    <a href="edit.php?id=<?= $c['id'] ?>"
                                        class="inline-flex items-center justify-center w-12 h-12 bg-teal-50 hover:bg-teal-100 text-teal-600 rounded-xl transition-colors duration-200">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="../../app/controllers/SupportContactController.php?action=delete&id=<?= $c['id'] ?>"
                                        class="inline-flex items-center justify-center w-12 h-12 bg-red-50 hover:bg-red-100 text-red-600 rounded-xl transition-colors duration-200 delete-contact"
                                        onclick="return confirm('Are you sure you want to delete this support contact? This action cannot be undone.')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                <?php else: ?>
                                    <button class="inline-flex items-center justify-center w-12 h-12 bg-gray-100 text-gray-400 rounded-xl cursor-not-allowed">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="inline-flex items-center justify-center w-12 h-12 bg-gray-100 text-gray-400 rounded-xl cursor-not-allowed">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Empty State -->
        <?php if (empty($contacts)): ?>
            <div class="text-center py-16">
                <div class="max-w-md mx-auto">
                    <div class="w-24 h-24 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-address-book text-gray-300 text-4xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-2">
                        <?php if ($userRole === 'doctor'): ?>
                            No patient contacts found
                        <?php elseif ($userRole === 'therapist'): ?>
                            No therapy patient contacts
                        <?php elseif ($userRole === 'nurse'): ?>
                            No assigned patient contacts
                        <?php elseif ($userRole === 'patient'): ?>
                            No support contacts found
                        <?php else: ?>
                            No support contacts found
                        <?php endif; ?>
                    </h3>
                    <p class="text-gray-500 mb-8">
                        <?php if ($userRole === 'doctor'): ?>
                            You don't have any patients with support contacts yet.
                        <?php elseif ($userRole === 'therapist'): ?>
                            Your therapy patients don't have support contacts yet.
                        <?php elseif ($userRole === 'nurse'): ?>
                            Your assigned patients don't have support contacts yet.
                        <?php elseif ($userRole === 'patient'): ?>
                            You don't have any emergency contacts set up yet.
                        <?php else: ?>
                            Get started by adding emergency contacts for your patients.
                        <?php endif; ?>
                    </p>
                    <?php if (in_array($userRole, ['admin', 'doctor'])): ?>
                        <a href="add.php"
                            class="inline-flex items-center space-x-3 bg-gradient-to-r from-teal-600 to-teal-700 hover:from-teal-700 hover:to-teal-800 text-white font-semibold py-3 px-8 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300">
                            <i class="fas fa-plus-circle"></i>
                            <span>Add First Contact</span>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        <?php else: ?>
           <!-- Pagination -->
<?php if ($totalPages > 1): ?>
    <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div class="text-sm text-gray-700 mb-4 sm:mb-0">
                Showing <span class="font-semibold"><?= $offset + 1 ?></span> to
                <span class="font-semibold"><?= min($offset + $limit, $totalContacts) ?></span> of
                <span class="font-semibold"><?= $totalContacts ?></span> contacts
            </div>

            <div class="flex items-center space-x-2">
                <!-- Previous Button -->
                <?php if ($page > 1): ?>
                    <a href="?page=<?= $page - 1 ?>"
                        class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-xl text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors duration-200">
                        <i class="fas fa-chevron-left mr-2"></i>
                        Previous
                    </a>
                <?php endif; ?>

                <!-- Page Numbers -->
                <div class="flex space-x-1">
                    <?php
                    // Always show first page
                    if ($page > 3): ?>
                        <a href="?page=1"
                            class="inline-flex items-center justify-center w-10 h-10 rounded-xl text-sm font-medium text-gray-700 bg-white border border-gray-300 hover:bg-gray-50 transition-colors duration-200">
                            1
                        </a>
                        <?php if ($page > 4): ?>
                            <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl text-sm font-medium text-gray-500">
                                ...
                            </span>
                        <?php endif; ?>
                    <?php endif; ?>

                    <?php
                    // Show pages around current page
                    $startPage = max(1, $page - 1);
                    $endPage = min($totalPages, $page + 1);

                    for ($i = $startPage; $i <= $endPage; $i++): ?>
                        <a href="?page=<?= $i ?>"
                            class="inline-flex items-center justify-center w-10 h-10 rounded-xl text-sm font-medium transition-colors duration-200 <?= $i === $page ? 'bg-teal-600 text-white shadow-lg' : 'text-gray-700 bg-white border border-gray-300 hover:bg-gray-50' ?>">
                            <?= $i ?>
                        </a>
                    <?php endfor; ?>

                    <?php
                    // Always show last page
                    if ($page < $totalPages - 2): ?>
                        <?php if ($page < $totalPages - 3): ?>
                            <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl text-sm font-medium text-gray-500">
                                ...
                            </span>
                        <?php endif; ?>
                        <a href="?page=<?= $totalPages ?>"
                            class="inline-flex items-center justify-center w-10 h-10 rounded-xl text-sm font-medium text-gray-700 bg-white border border-gray-300 hover:bg-gray-50 transition-colors duration-200">
                            <?= $totalPages ?>
                        </a>
                    <?php endif; ?>
                </div>

                <!-- Next Button -->
                <?php if ($page < $totalPages): ?>
                    <a href="?page=<?= $page + 1 ?>"
                        class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-xl text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors duration-200">
                        Next
                        <i class="fas fa-chevron-right ml-2"></i>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Search functionality
        const searchInput = document.querySelector('.search-input');

        searchInput.addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase().trim();

            // Desktop table rows
            const desktopRows = document.querySelectorAll('tbody tr');
            desktopRows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });

            // Mobile cards
            const mobileCards = document.querySelectorAll('.lg\\:hidden > div > div');
            mobileCards.forEach(card => {
                const text = card.textContent.toLowerCase();
                card.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });

        // Tooltip functionality
        const tooltips = document.querySelectorAll('.tooltip');
        tooltips.forEach(tooltip => {
            tooltip.addEventListener('mouseenter', function(e) {
                const tooltipText = this.getAttribute('data-tooltip');
                if (tooltipText) {
                    const tooltipEl = document.createElement('div');
                    tooltipEl.className = 'fixed z-50 px-3 py-2 text-sm font-medium text-white bg-gray-900 rounded-lg shadow-lg';
                    tooltipEl.textContent = tooltipText;
                    document.body.appendChild(tooltipEl);

                    const rect = this.getBoundingClientRect();
                    tooltipEl.style.left = rect.left + 'px';
                    tooltipEl.style.top = (rect.top - tooltipEl.offsetHeight - 8) + 'px';

                    this._tooltipEl = tooltipEl;
                }
            });

            tooltip.addEventListener('mouseleave', function() {
                if (this._tooltipEl) {
                    this._tooltipEl.remove();
                    this._tooltipEl = null;
                }
            });
        });

        // Flash message auto-dismiss
        const flashMessage = document.getElementById('flash-message');
        if (flashMessage) {
            setTimeout(() => {
                flashMessage.style.opacity = '0';
                flashMessage.style.transform = 'translateY(-10px)';
                setTimeout(() => flashMessage.remove(), 500);
            }, 5000);
        }

        // Enhanced delete confirmation
        const deleteButtons = document.querySelectorAll('.delete-contact');
        deleteButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                if (!confirm('Are you sure you want to delete this support contact? This action cannot be undone and will remove this contact from the patient\'s emergency network.')) {
                    e.preventDefault();
                    return;
                }

                // Add loading state
                const originalHTML = this.innerHTML;
                this.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                this.style.pointerEvents = 'none';
                this.classList.add('opacity-50');
            });
        });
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

    /* Mobile optimizations */
    @media (max-width: 1023px) {
        .max-w-7xl {
            padding-left: 1rem;
            padding-right: 1rem;
        }

        /* Improve touch targets */
        .lg\\:hidden a,
        .lg\\:hidden button {
            min-width: 44px;
            min-height: 44px;
        }
    }

    /* Hover effects */
    .hover-lift:hover {
        transform: translateY(-2px);
        transition: transform 0.2s ease-in-out;
    }

    /* Status colors */
    .bg-blue-100 {
        background-color: #dbeafe;
    }

    .bg-purple-100 {
        background-color: #f3e8ff;
    }

    .bg-teal-100 {
        background-color: #ccfbf1;
    }
</style>

<?php include '../layouts/footer.php'; ?>