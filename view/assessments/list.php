<?php
require_once '../../app/config/config.php';
require_once '../../app/config/database.php';
require_once '../../app/models/Assessment.php';
require_once '../../app/helpers/auth.php';
requireLogin();

$assessmentModel = new Assessment($pdo);

$userRole = $_SESSION['user']['role'];
$userId   = $_SESSION['user']['id'];

// Get staff ID or patient ID based on role
$staffId = null;
$patientId = null;

if (in_array($userRole, ['doctor', 'therapist', 'nurse'])) {
    $staffId = $assessmentModel->getStaffIdByUserId($userId);
} elseif ($userRole === 'patient') {
    $patientId = $assessmentModel->getPatientIdByUserId($userId);
}

// 🔹 Pagination setup
$limit = 10; // records per page
$page = isset($_GET['page']) && $_GET['page'] > 0 ? (int) $_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Get role-based paginated data
$totalAssessments = $assessmentModel->countByRole($userRole, $staffId, $patientId);
$totalPages = ceil($totalAssessments / $limit);
$assessments = $assessmentModel->getPaginatedByRole($limit, $offset, $userRole, $staffId, $patientId);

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
                        <i class="fas fa-clipboard-check text-white text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-gray-800">Patient Assessments</h1>
                        <p class="text-gray-500 mt-1">
                            <?php 
                            if ($userRole === 'doctor') echo "Your patient assessments";
                            elseif ($userRole === 'therapist') echo "Assessments for your therapy patients";
                            elseif ($userRole === 'nurse') echo "Assessments for your assigned patients";
                            elseif ($userRole === 'patient') echo "Your assessment results";
                            else echo "Comprehensive patient evaluation and progress tracking";
                            ?>
                        </p>
                    </div>
                </div>
            </div>
            <div class="flex flex-col sm:flex-row gap-3">
                <?php if (in_array($userRole, ['admin', 'doctor', 'therapist', 'nurse'])): ?>
                    <a href="add.php"
                        class="inline-flex items-center justify-center space-x-3 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold py-3 px-6 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300 group">
                        <i class="fas fa-plus-circle group-hover:scale-110 transition-transform"></i>
                        <span>New Assessment</span>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Flash Messages -->
    <?php if (isset($_GET['success']) || isset($_GET['updated']) || isset($_GET['deleted']) || isset($_GET['error'])): ?>
        <?php
        if (isset($_GET['success'])) {
            $message = "Assessment created successfully!";
            $isError = false;
        } elseif (isset($_GET['updated'])) {
            $message = "Assessment updated successfully!";
            $isError = false;
        } elseif (isset($_GET['deleted'])) {
            $message = "Assessment deleted successfully!";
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
                    <p class="text-gray-500 text-sm font-medium">Total Assessments</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1"><?= $totalAssessments ?></p>
                </div>
                <div class="p-3 bg-blue-100 rounded-xl">
                    <i class="fas fa-clipboard-list text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100 hover:shadow-xl transition-shadow duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Avg Score</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">
                        <?php
                        $scores = array_filter(array_column($assessments, 'score'), 'is_numeric');
                        $avgScore = count($scores) > 0 ? array_sum($scores) / count($scores) : 0;
                        echo number_format($avgScore, 1);
                        ?>
                    </p>
                </div>
                <div class="p-3 bg-green-100 rounded-xl">
                    <i class="fas fa-chart-line text-green-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100 hover:shadow-xl transition-shadow duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">This Page</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1"><?= count($assessments) ?></p>
                </div>
                <div class="p-3 bg-teal-100 rounded-xl">
                    <i class="fas fa-list text-teal-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100 hover:shadow-xl transition-shadow duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Unique Patients</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">
                        <?= count(array_unique(array_column($assessments, 'patient_name'))) ?>
                    </p>
                </div>
                <div class="p-3 bg-purple-100 rounded-xl">
                    <i class="fas fa-users text-purple-600 text-xl"></i>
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
                    <h2 class="text-xl font-bold text-gray-800">Assessment Records</h2>
                    <p class="text-gray-500 text-sm mt-1">
                        <?php 
                        if ($userRole === 'doctor') echo "Assessments you have conducted";
                        elseif ($userRole === 'therapist') echo "Assessments for patients in your therapy sessions (last 90 days)";
                        elseif ($userRole === 'nurse') echo "Assessments for your actively assigned patients (last 30 days)";
                        elseif ($userRole === 'patient') echo "Your assessment history and results";
                        else echo "Comprehensive patient evaluation management";
                        ?>
                    </p>
                </div>
                <div class="mt-4 sm:mt-0 flex flex-col sm:flex-row gap-3">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                        <input type="text"
                            placeholder="Search assessments..."
                            class="search-input pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 w-full sm:w-64 bg-white shadow-sm">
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
                        <th class="py-4 px-6 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Assessment Details</th>
                        <th class="py-4 px-6 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Patient & Staff</th>
                        <th class="py-4 px-6 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Score Analysis</th>
                        <th class="py-4 px-6 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php foreach ($assessments as $a): ?>
                        <tr class="hover:bg-gray-50 transition-colors duration-150 group">
                            <!-- Assessment Details -->
                            <td class="py-4 px-6">
                                <div class="flex items-center space-x-4">
                                    <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl flex items-center justify-center text-white font-bold text-lg shadow-lg">
                                        <i class="fas fa-clipboard-check"></i>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <h3 class="font-semibold text-gray-900"><?= htmlspecialchars($a['assessment_type']) ?></h3>
                                        <div class="text-sm text-gray-500 mt-1 flex items-center space-x-4">
                                            <span class="flex items-center">
                                                <i class="fas fa-calendar-alt mr-2 text-gray-400"></i>
                                                <?= htmlspecialchars($a['assessed_on']) ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <!-- Patient & Staff -->
                            <td class="py-4 px-6">
                                <div class="space-y-2">
                                    <div class="flex items-center text-sm text-gray-700">
                                        <i class="fas fa-user-injured mr-2 text-gray-400"></i>
                                        <span class="font-medium"><?= htmlspecialchars($a['patient_name']) ?></span>
                                    </div>
                                    <?php if (!empty($a['staff_name'])): ?>
                                        <div class="text-sm text-gray-600 flex items-center">
                                            <i class="fas fa-user-md mr-2 text-gray-400"></i>
                                            <span><?= htmlspecialchars($a['staff_name']) ?></span>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </td>

                            <!-- Score Analysis -->
                            <td class="py-4 px-6">
                                <div class="flex items-center space-x-3">
                                    <div class="text-center">
                                        <div class="text-2xl font-bold <?= $a['score'] >= 7 ? 'text-green-600' : ($a['score'] >= 5 ? 'text-yellow-600' : 'text-red-600') ?>">
                                            <?= htmlspecialchars($a['score']) ?>
                                        </div>
                                        <div class="text-xs text-gray-500 uppercase tracking-wide mt-1">Score</div>
                                    </div>
                                    <div class="flex-1">
                                        <div class="flex justify-between text-sm text-gray-600 mb-1">
                                            <span>Performance</span>
                                            <span class="font-semibold <?= $a['score'] >= 7 ? 'text-green-600' : ($a['score'] >= 5 ? 'text-yellow-600' : 'text-red-600') ?>">
                                                <?= $a['score'] >= 7 ? 'Excellent' : ($a['score'] >= 5 ? 'Good' : 'Needs Improvement') ?>
                                            </span>
                                        </div>
                                        <div class="w-full bg-gray-200 rounded-full h-2">
                                            <div class="h-2 rounded-full <?= $a['score'] >= 7 ? 'bg-green-600' : ($a['score'] >= 5 ? 'bg-yellow-600' : 'bg-red-600') ?>"
                                                style="width: <?= min(100, ($a['score'] / 10) * 100) ?>%"></div>
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <!-- Actions -->
                            <td class="py-4 px-6 text-right">
                                <div class="flex justify-end space-x-2 opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                                    <a href="view.php?id=<?= $a['id'] ?>"
                                        class="inline-flex items-center justify-center w-10 h-10 bg-blue-50 hover:bg-blue-100 text-blue-600 rounded-xl transition-colors duration-200 tooltip"
                                        data-tooltip="View Assessment">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <?php if ($userRole === 'admin' || ($userRole === 'doctor' && $a['staff_id'] == $staffId)): ?>
                                        <a href="edit.php?id=<?= $a['id'] ?>"
                                            class="inline-flex items-center justify-center w-10 h-10 bg-teal-50 hover:bg-teal-100 text-teal-600 rounded-xl transition-colors duration-200 tooltip"
                                            data-tooltip="Edit Assessment">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    <?php else: ?>
                                        <button class="inline-flex items-center justify-center w-10 h-10 bg-gray-100 text-gray-400 rounded-xl cursor-not-allowed tooltip"
                                            data-tooltip="Edit (Restricted)">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                    <?php endif; ?>

                                    <?php if ($userRole === 'admin' || ($userRole === 'doctor' && $a['staff_id'] == $staffId)): ?>
                                        <a href="../../app/controllers/AssessmentController.php?action=delete&id=<?= $a['id'] ?>"
                                            class="inline-flex items-center justify-center w-10 h-10 bg-red-50 hover:bg-red-100 text-red-600 rounded-xl transition-colors duration-200 tooltip delete-assessment"
                                            data-tooltip="Delete Assessment"
                                            onclick="return confirm('Are you sure you want to delete this assessment? This action cannot be undone.')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    <?php else: ?>
                                        <button class="inline-flex items-center justify-center w-10 h-10 bg-gray-100 text-gray-400 rounded-xl cursor-not-allowed tooltip"
                                            data-tooltip="Delete (Restricted)">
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
                <?php foreach ($assessments as $a): ?>
                    <div class="p-6 hover:bg-gray-50 transition-colors duration-150">
                        <!-- Assessment Header -->
                        <div class="flex items-start justify-between mb-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl flex items-center justify-center text-white font-bold text-lg shadow-lg">
                                    <i class="fas fa-clipboard-check"></i>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-gray-900 text-lg"><?= htmlspecialchars($a['assessment_type']) ?></h3>
                                    <div class="text-sm text-gray-500 mt-1">
                                        <i class="fas fa-calendar-alt mr-1"></i>
                                        <?= htmlspecialchars($a['assessed_on']) ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Assessment Details -->
                        <div class="grid grid-cols-1 gap-3 mb-4">
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-user-injured mr-2 text-gray-400"></i>
                                <span class="font-medium"><?= htmlspecialchars($a['patient_name']) ?></span>
                            </div>
                            <?php if (!empty($a['staff_name'])): ?>
                                <div class="flex items-center text-sm text-gray-600">
                                    <i class="fas fa-user-md mr-2 text-gray-400"></i>
                                    <span><?= htmlspecialchars($a['staff_name']) ?></span>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Score Analysis -->
                        <div class="bg-gray-50 rounded-xl p-4 mb-4">
                            <div class="flex items-center justify-between mb-2">
                                <div class="text-2xl font-bold <?= $a['score'] >= 7 ? 'text-green-600' : ($a['score'] >= 5 ? 'text-yellow-600' : 'text-red-600') ?>">
                                    <?= htmlspecialchars($a['score']) ?>
                                </div>
                                <div class="text-sm font-semibold <?= $a['score'] >= 7 ? 'text-green-600' : ($a['score'] >= 5 ? 'text-yellow-600' : 'text-red-600') ?>">
                                    <?= $a['score'] >= 7 ? 'Excellent' : ($a['score'] >= 5 ? 'Good' : 'Needs Improvement') ?>
                                </div>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="h-2 rounded-full <?= $a['score'] >= 7 ? 'bg-green-600' : ($a['score'] >= 5 ? 'bg-yellow-600' : 'bg-red-600') ?>"
                                    style="width: <?= min(100, ($a['score'] / 10) * 100) ?>%"></div>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="flex justify-between items-center pt-4 border-t border-gray-200">
                            <div class="text-xs text-gray-500">
                                Assessment ID: <?= $a['id'] ?>
                            </div>
                            <div class="flex space-x-2">
                                <a href="view.php?id=<?= $a['id'] ?>"
                                    class="inline-flex items-center justify-center w-12 h-12 bg-blue-50 hover:bg-blue-100 text-blue-600 rounded-xl transition-colors duration-200">
                                    <i class="fas fa-eye"></i>
                                </a>

                                <?php if ($userRole === 'admin' || ($userRole === 'doctor' && $a['staff_id'] == $staffId)): ?>
                                    <a href="edit.php?id=<?= $a['id'] ?>"
                                        class="inline-flex items-center justify-center w-12 h-12 bg-teal-50 hover:bg-teal-100 text-teal-600 rounded-xl transition-colors duration-200">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                <?php else: ?>
                                    <button class="inline-flex items-center justify-center w-12 h-12 bg-gray-100 text-gray-400 rounded-xl cursor-not-allowed">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                <?php endif; ?>

                                <?php if ($userRole === 'admin' || ($userRole === 'doctor' && $a['staff_id'] == $staffId)): ?>
                                    <a href="../../app/controllers/AssessmentController.php?action=delete&id=<?= $a['id'] ?>"
                                        class="inline-flex items-center justify-center w-12 h-12 bg-red-50 hover:bg-red-100 text-red-600 rounded-xl transition-colors duration-200 delete-assessment"
                                        onclick="return confirm('Are you sure you want to delete this assessment? This action cannot be undone.')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                <?php else: ?>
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
        <?php if (empty($assessments)): ?>
            <div class="text-center py-16">
                <div class="max-w-md mx-auto">
                    <div class="w-24 h-24 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-clipboard-list text-gray-300 text-4xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-2">No assessments found</h3>
                    <p class="text-gray-500 mb-8">
                        <?php 
                        if ($userRole === 'doctor') echo "You haven't conducted any assessments yet.";
                        elseif ($userRole === 'therapist') echo "No assessments found for your therapy patients.";
                        elseif ($userRole === 'nurse') echo "No assessments found for your assigned patients.";
                        elseif ($userRole === 'patient') echo "You don't have any assessment records yet.";
                        else echo "Get started by creating your first patient assessment for evaluation.";
                        ?>
                    </p>
                    <?php if (in_array($userRole, ['admin', 'doctor', 'therapist', 'nurse'])): ?>
                        <a href="add.php"
                            class="inline-flex items-center space-x-3 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold py-3 px-8 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300">
                            <i class="fas fa-plus-circle"></i>
                            <span>Create First Assessment</span>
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
                <span class="font-semibold"><?= min($offset + $limit, $totalAssessments) ?></span> of
                <span class="font-semibold"><?= $totalAssessments ?></span> assessments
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
                            class="inline-flex items-center justify-center w-10 h-10 rounded-xl text-sm font-medium transition-colors duration-200 <?= $i === $page ? 'bg-blue-600 text-white shadow-lg' : 'text-gray-700 bg-white border border-gray-300 hover:bg-gray-50' ?>">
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
        const deleteButtons = document.querySelectorAll('.delete-assessment');
        deleteButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                if (!confirm('Are you sure you want to delete this assessment? This action cannot be undone and will remove all associated evaluation records.')) {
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

    /* Score colors */
    .text-green-600 {
        color: #16a34a;
    }

    .bg-green-600 {
        background-color: #16a34a;
    }

    .text-yellow-600 {
        color: #ca8a04;
    }

    .bg-yellow-600 {
        background-color: #ca8a04;
    }

    .text-red-600 {
        color: #dc2626;
    }

    .bg-red-600 {
        background-color: #dc2626;
    }
</style>

<?php include '../layouts/footer.php'; ?>