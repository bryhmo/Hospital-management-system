<?php
require_once '../../app/config/config.php';
require_once '../../app/config/database.php';
require_once '../../app/models/Rehabilitation.php';
require_once '../../app/helpers/auth.php';
requireLogin();

$rehabModel = new Rehabilitation($pdo);

$userRole = $_SESSION['user']['role'];
$userId   = $_SESSION['user']['id'];

// ✅ Get staff/patient ID based on role
$staffId = null;
$patientId = null;

if (in_array($userRole, ['therapist', 'nurse'])) {
    $staffId = $rehabModel->getStaffIdByUserId($userId);
} elseif ($userRole === 'patient') {
    $patientId = $rehabModel->getPatientIdByUserId($userId);
}

// Pagination parameters
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$perPage = 10; // sessions per page
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Fetch role-based paginated sessions
$pagination = $rehabModel->paginateByRole($page, $perPage, $search, $userRole, $staffId, $patientId);
$sessions = $pagination['data'];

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
                        <i class="fas fa-dumbbell text-white text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-gray-800">Rehabilitation Sessions</h1>
                        <p class="text-gray-500 mt-1">
                            <?php if ($userRole === 'therapist'): ?>
                                Manage your therapy sessions and patient progress
                            <?php elseif ($userRole === 'nurse'): ?>
                                Assist with therapy sessions and monitor patient recovery
                            <?php elseif ($userRole === 'patient'): ?>
                                View your therapy sessions and progress
                            <?php else: ?>
                                Monitor and manage patient therapy and recovery progress
                            <?php endif; ?>
                        </p>
                    </div>
                </div>
            </div>
            <div class="flex flex-col sm:flex-row gap-3">
                <?php if (in_array($userRole, ['admin', 'doctor', 'therapist'])): ?>
                    <a href="create.php"
                        class="inline-flex items-center justify-center space-x-3 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold py-3 px-6 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300 group">
                        <i class="fas fa-plus-circle group-hover:scale-110 transition-transform"></i>
                        <span>New Session</span>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Role-based Info Banner -->
    <!-- <?php if (in_array($userRole, ['therapist', 'nurse', 'patient'])): ?>
        <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 mb-6">
            <div class="flex items-center">
                <i class="fas fa-info-circle text-blue-500 text-xl mr-3"></i>
                <div>
                    <h3 class="font-semibold text-blue-800">
                        <?php if ($userRole === 'therapist'): ?>
                            Therapist View
                        <?php elseif ($userRole === 'nurse'): ?>
                            Nurse Assistant View
                        <?php else: ?>
                            Patient View
                        <?php endif; ?>
                    </h3>
                    <p class="text-blue-600 text-sm mt-1">
                        <?php if ($userRole === 'therapist'): ?>
                            You are viewing only sessions where you are the primary or assistant therapist.
                        <?php elseif ($userRole === 'nurse'): ?>
                            You are viewing only sessions where you are assigned as an assistant nurse.
                        <?php else: ?>
                            You are viewing only your personal therapy sessions.
                        <?php endif; ?>
                    </p>
                </div>
            </div>
        </div>
    <?php endif; ?> -->

    <!-- Flash Messages -->
    <?php if (isset($_GET['success']) || isset($_GET['updated']) || isset($_GET['deleted']) || isset($_GET['error'])): ?>
        <?php
        if (isset($_GET['success'])) {
            $message = "Rehabilitation session added successfully.";
            $isError = false;
        } elseif (isset($_GET['updated'])) {
            $message = "Rehabilitation session updated successfully.";
            $isError = false;
        } elseif (isset($_GET['deleted'])) {
            $message = "Rehabilitation session deleted successfully.";
            $isError = false;
        } else {
            $message = "An error occurred while processing your request.";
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
                    <p class="text-gray-500 text-sm font-medium">
                        <?php if ($userRole === 'therapist'): ?>
                            My Sessions
                        <?php elseif ($userRole === 'nurse'): ?>
                            Assisted Sessions
                        <?php elseif ($userRole === 'patient'): ?>
                            My Sessions
                        <?php else: ?>
                            Total Sessions
                        <?php endif; ?>
                    </p>
                    <p class="text-3xl font-bold text-gray-800 mt-1"><?= $pagination['total'] ?></p>
                </div>
                <div class="p-3 bg-blue-100 rounded-xl">
                    <i class="fas fa-dumbbell text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100 hover:shadow-xl transition-shadow duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">This Page</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1"><?= count($sessions) ?></p>
                </div>
                <div class="p-3 bg-green-100 rounded-xl">
                    <i class="fas fa-list text-green-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100 hover:shadow-xl transition-shadow duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Avg Progress</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">
                        <?php
                        $scores = array_filter(array_column($sessions, 'progress_score'));
                        $avgScore = count($scores) > 0 ? array_sum($scores) / count($scores) : 0;
                        echo number_format($avgScore, 1);
                        ?>
                    </p>
                </div>
                <div class="p-3 bg-teal-100 rounded-xl">
                    <i class="fas fa-chart-line text-teal-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100 hover:shadow-xl transition-shadow duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">
                        <?php if ($userRole === 'patient'): ?>
                            My Therapists
                        <?php else: ?>
                            Active Team
                        <?php endif; ?>
                    </p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">
                        <?php
                        $therapists = array_unique(array_filter(array_column($sessions, 'therapist_name')));
                        $assistants = array_unique(array_filter(array_column($sessions, 'assistant_therapist_name')));
                        $teamMembers = array_merge($therapists, $assistants);
                        echo count(array_filter($teamMembers));
                        ?>
                    </p>
                </div>
                <div class="p-3 bg-purple-100 rounded-xl">
                    <i class="fas fa-user-md text-purple-600 text-xl"></i>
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
                        <?php if ($userRole === 'therapist'): ?>
                            My Therapy Sessions
                        <?php elseif ($userRole === 'nurse'): ?>
                            My Assisted Sessions
                        <?php elseif ($userRole === 'patient'): ?>
                            My Therapy Sessions
                        <?php else: ?>
                            Therapy Sessions
                        <?php endif; ?>
                    </h2>
                    <p class="text-gray-500 text-sm mt-1">
                        <?php if ($userRole === 'therapist'): ?>
                            Manage sessions where you lead or assist therapy
                        <?php elseif ($userRole === 'nurse'): ?>
                            Sessions where you assist with patient therapy
                        <?php elseif ($userRole === 'patient'): ?>
                            Your personal therapy and recovery sessions
                        <?php else: ?>
                            Comprehensive rehabilitation session management
                        <?php endif; ?>
                    </p>
                </div>
                <div class="mt-4 sm:mt-0 flex flex-col sm:flex-row gap-3">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                        <input type="text"
                            placeholder="Search sessions..."
                            value="<?= htmlspecialchars($search) ?>"
                            class="search-input pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 w-full sm:w-64 bg-white shadow-sm">
                    </div>
                    <?php if (!in_array($userRole, ['patient'])): ?>
                        <button class="px-4 py-3 border border-gray-300 rounded-xl text-gray-700 hover:bg-gray-50 transition-colors duration-200 flex items-center space-x-2">
                            <i class="fas fa-filter text-gray-400"></i>
                            <span>Filter</span>
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Desktop Table -->
        <div class="hidden lg:block overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <?php if (!in_array($userRole, ['patient'])): ?>
                            <th class="py-4 px-6 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Therapy Team</th>
                        <?php endif; ?>
                        <th class="py-4 px-6 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Session Details</th>
                        <th class="py-4 px-6 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Progress</th>
                        <th class="py-4 px-6 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php foreach ($sessions as $session): ?>
                        <tr class="hover:bg-gray-50 transition-colors duration-150 group">
                            <!-- Therapy Team - Hidden for patients -->
                            <?php if (!in_array($userRole, ['patient'])): ?>
                                <td class="py-4 px-6">
                                    <div class="space-y-3">
                                        <!-- Primary Therapist -->
                                        <div class="flex items-start space-x-2">
                                            <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                                <i class="fas fa-user-md text-blue-600 text-xs"></i>
                                            </div>
                                            <div class="min-w-0 flex-1">
                                                <p class="text-sm font-medium text-gray-900"><?= htmlspecialchars($session['therapist_name'] ?? '—') ?></p>
                                                <p class="text-xs text-gray-500">Primary Therapist</p>
                                            </div>
                                        </div>

                                        <!-- Assistant Therapist -->
                                        <?php if (!empty($session['assistant_therapist_name'])): ?>
                                            <div class="flex items-start space-x-2">
                                                <div class="w-8 h-8 bg-pink-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                                    <i class="fas fa-user-nurse text-pink-600 text-xs"></i>
                                                </div>
                                                <div class="min-w-0 flex-1">
                                                    <p class="text-sm font-medium text-gray-700"><?= htmlspecialchars($session['assistant_therapist_name']) ?></p>
                                                    <p class="text-xs text-gray-500">Assistant Nurse</p>
                                                </div>
                                            </div>
                                        <?php else: ?>
                                            <div class="flex items-center space-x-2 text-gray-400">
                                                <i class="fas fa-user-nurse text-xs"></i>
                                                <span class="text-xs">No assistant assigned</span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            <?php endif; ?>

                            <!-- Session Details -->
                            <td class="py-4 px-6">
                                <div class="flex items-center space-x-4">
                                    <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl flex items-center justify-center text-white font-bold text-lg shadow-lg">
                                        <i class="fas fa-dumbbell"></i>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <h3 class="font-semibold text-gray-900">
                                            <?php if ($userRole === 'patient'): ?>
                                                Therapy Session
                                            <?php else: ?>
                                                <?= htmlspecialchars($session['patient_name']) ?>
                                            <?php endif; ?>
                                        </h3>
                                        <div class="text-sm text-gray-500 mt-1 flex items-center space-x-4">
                                            <span class="flex items-center">
                                                <i class="fas fa-calendar-alt mr-2 text-gray-400"></i>
                                                <?= date('M d, Y', strtotime($session['session_date'])) ?>
                                            </span>
                                            <span class="flex items-center">
                                                <i class="fas fa-tag mr-2 text-gray-400"></i>
                                                <?= ucfirst(htmlspecialchars($session['session_type'])) ?>
                                            </span>
                                            <?php if (!empty($session['therapy_type'])): ?>
                                                <span class="flex items-center">
                                                    <i class="fas fa-stethoscope mr-2 text-gray-400"></i>
                                                    <?= htmlspecialchars($session['therapy_type']) ?>
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                        <?php if (!empty($session['notes']) && $userRole !== 'patient'): ?>
                                            <div class="text-sm text-gray-600 mt-2 truncate max-w-xs">
                                                <i class="fas fa-sticky-note mr-1 text-gray-400"></i>
                                                <?= htmlspecialchars($session['notes']) ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>

                            <!-- Progress -->
                            <td class="py-4 px-6">
                                <div class="flex items-center space-x-3">
                                    <div class="flex-1">
                                        <div class="flex justify-between text-sm text-gray-600 mb-1">
                                            <span>Progress Score</span>
                                            <span class="font-semibold <?= $session['progress_score'] >= 7 ? 'text-green-600' : ($session['progress_score'] >= 5 ? 'text-yellow-600' : 'text-red-600') ?>">
                                                <?= htmlspecialchars($session['progress_score']) ?>/10
                                            </span>
                                        </div>
                                        <div class="w-full bg-gray-200 rounded-full h-2">
                                            <div class="h-2 rounded-full <?= $session['progress_score'] >= 7 ? 'bg-green-600' : ($session['progress_score'] >= 5 ? 'bg-yellow-500' : 'bg-red-500') ?>"
                                                style="width: <?= min(100, ($session['progress_score'] / 10) * 100) ?>%"></div>
                                        </div>
                                        <div class="flex justify-between text-xs text-gray-500 mt-1">
                                            <span>Duration: <?= htmlspecialchars($session['duration']) ?>min</span>
                                            <span class="<?= $session['attendance'] === 'present' ? 'text-green-600' : 'text-red-600' ?>">
                                                <?= ucfirst(htmlspecialchars($session['attendance'])) ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <!-- Actions -->
                            <td class="py-4 px-6 text-right">
                                <div class="flex justify-end space-x-2 opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                                    <a href="view.php?id=<?= $session['id'] ?>"
                                        class="inline-flex items-center justify-center w-10 h-10 bg-blue-50 hover:bg-blue-100 text-blue-600 rounded-xl transition-colors duration-200 tooltip"
                                        data-tooltip="View Session Details">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <?php if (in_array($userRole, ['admin', 'doctor', 'therapist'])): ?>
                                        <a href="edit.php?id=<?= $session['id'] ?>"
                                            class="inline-flex items-center justify-center w-10 h-10 bg-teal-50 hover:bg-teal-100 text-teal-600 rounded-xl transition-colors duration-200 tooltip"
                                            data-tooltip="Edit Session">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    <?php else: ?>
                                        <button class="inline-flex items-center justify-center w-10 h-10 bg-gray-100 text-gray-400 rounded-xl cursor-not-allowed tooltip"
                                            data-tooltip="Admin/Therapist Only">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                    <?php endif; ?>

                                    <?php if (in_array($userRole, ['admin', 'doctor'])): ?>
                                        <a href="../../app/controllers/RehabController.php?action=delete&id=<?= $session['id'] ?>"
                                            class="inline-flex items-center justify-center w-10 h-10 bg-red-50 hover:bg-red-100 text-red-600 rounded-xl transition-colors duration-200 tooltip delete-session"
                                            data-tooltip="Delete Session"
                                            onclick="return confirm('Are you sure you want to delete this rehabilitation session? This action cannot be undone.')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    <?php else: ?>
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
                <?php foreach ($sessions as $session): ?>
                    <div class="p-6 hover:bg-gray-50 transition-colors duration-150">
                        <!-- Session Header -->
                        <div class="flex items-start justify-between mb-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl flex items-center justify-center text-white font-bold text-lg shadow-lg">
                                    <i class="fas fa-dumbbell"></i>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-gray-900 text-lg">
                                        <?php if ($userRole === 'patient'): ?>
                                            Therapy Session
                                        <?php else: ?>
                                            <?= htmlspecialchars($session['patient_name']) ?>
                                        <?php endif; ?>
                                    </h3>
                                    <div class="flex items-center space-x-2 mt-1">
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800 border border-blue-200">
                                            <i class="fas fa-tag mr-1"></i>
                                            <?= ucfirst(htmlspecialchars($session['session_type'])) ?>
                                        </span>
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-sm font-medium <?= $session['attendance'] === 'present' ? 'bg-green-100 text-green-800 border-green-200' : 'bg-red-100 text-red-800 border-red-200' ?>">
                                            <i class="fas fa-<?= $session['attendance'] === 'present' ? 'check-circle' : 'times-circle' ?> mr-1"></i>
                                            <?= ucfirst(htmlspecialchars($session['attendance'])) ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Session Details -->
                        <div class="grid grid-cols-1 gap-3 mb-4">
                            <!-- Date and Duration -->
                            <div class="flex items-center justify-between text-sm text-gray-600">
                                <div class="flex items-center">
                                    <i class="fas fa-calendar-alt mr-2 text-gray-400"></i>
                                    <span><?= date('M d, Y', strtotime($session['session_date'])) ?></span>
                                </div>
                                <div class="flex items-center">
                                    <i class="fas fa-clock mr-2 text-gray-400"></i>
                                    <span><?= htmlspecialchars($session['duration']) ?> min</span>
                                </div>
                            </div>

                            <!-- Therapy Type -->
                            <?php if (!empty($session['therapy_type'])): ?>
                                <div class="flex items-center text-sm text-gray-600">
                                    <i class="fas fa-stethoscope mr-2 text-gray-400"></i>
                                    <span><?= htmlspecialchars($session['therapy_type']) ?></span>
                                </div>
                            <?php endif; ?>

                            <!-- Therapy Team (Hidden for patients) -->
                            <?php if (!in_array($userRole, ['patient'])): ?>
                                <div class="bg-gray-50 rounded-lg p-3 space-y-2">
                                    <!-- Primary Therapist -->
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center">
                                            <div class="w-6 h-6 bg-blue-100 rounded-md flex items-center justify-center mr-2">
                                                <i class="fas fa-user-md text-blue-600 text-xs"></i>
                                            </div>
                                            <span class="text-sm font-medium text-gray-700">Primary:</span>
                                        </div>
                                        <span class="text-sm text-gray-600"><?= htmlspecialchars($session['therapist_name'] ?? '—') ?></span>
                                    </div>

                                    <!-- Assistant Therapist -->
                                    <?php if (!empty($session['assistant_therapist_name'])): ?>
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center">
                                                <div class="w-6 h-6 bg-pink-100 rounded-md flex items-center justify-center mr-2">
                                                    <i class="fas fa-user-nurse text-pink-600 text-xs"></i>
                                                </div>
                                                <span class="text-sm font-medium text-gray-700">Assistant:</span>
                                            </div>
                                            <span class="text-sm text-gray-600"><?= htmlspecialchars($session['assistant_therapist_name']) ?></span>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>

                            <!-- Progress Bar -->
                            <div class="bg-white rounded-lg p-3 border border-gray-200">
                                <div class="flex justify-between items-center mb-2">
                                    <span class="text-sm font-medium text-gray-700">Progress Score</span>
                                    <span class="text-sm font-semibold <?= $session['progress_score'] >= 7 ? 'text-green-600' : ($session['progress_score'] >= 5 ? 'text-yellow-600' : 'text-red-600') ?>">
                                        <?= htmlspecialchars($session['progress_score']) ?>/10
                                    </span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div class="h-2 rounded-full <?= $session['progress_score'] >= 7 ? 'bg-green-600' : ($session['progress_score'] >= 5 ? 'bg-yellow-500' : 'bg-red-500') ?>"
                                        style="width: <?= min(100, ($session['progress_score'] / 10) * 100) ?>%"></div>
                                </div>
                            </div>

                            <!-- Notes (Hidden for patients) -->
                            <?php if (!empty($session['notes']) && $userRole !== 'patient'): ?>
                                <div class="bg-blue-50 rounded-lg p-3">
                                    <div class="flex items-start">
                                        <i class="fas fa-sticky-note mr-2 text-blue-500 mt-0.5"></i>
                                        <div>
                                            <div class="text-sm font-medium text-blue-800 mb-1">Session Notes</div>
                                            <div class="text-sm text-blue-700"><?= htmlspecialchars($session['notes']) ?></div>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Actions -->
                        <div class="flex justify-between items-center pt-4 border-t border-gray-200">
                            <div class="text-xs text-gray-500">
                                <?= date('M j, Y g:i A', strtotime($session['session_date'])) ?>
                            </div>
                            <div class="flex space-x-2">
                                <a href="view.php?id=<?= $session['id'] ?>"
                                    class="inline-flex items-center justify-center w-12 h-12 bg-blue-50 hover:bg-blue-100 text-blue-600 rounded-xl transition-colors duration-200">
                                    <i class="fas fa-eye"></i>
                                </a>

                                <?php if (in_array($userRole, ['admin', 'doctor', 'therapist'])): ?>
                                    <a href="edit.php?id=<?= $session['id'] ?>"
                                        class="inline-flex items-center justify-center w-12 h-12 bg-teal-50 hover:bg-teal-100 text-teal-600 rounded-xl transition-colors duration-200">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                <?php else: ?>
                                    <button class="inline-flex items-center justify-center w-12 h-12 bg-gray-100 text-gray-400 rounded-xl cursor-not-allowed">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                <?php endif; ?>

                                <?php if (in_array($userRole, ['admin', 'doctor'])): ?>
                                    <a href="../../app/controllers/RehabController.php?action=delete&id=<?= $session['id'] ?>"
                                        class="inline-flex items-center justify-center w-12 h-12 bg-red-50 hover:bg-red-100 text-red-600 rounded-xl transition-colors duration-200 delete-session"
                                        onclick="return confirm('Are you sure you want to delete this rehabilitation session? This action cannot be undone.')">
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
        <?php if (empty($sessions)): ?>
            <div class="text-center py-16">
                <div class="max-w-md mx-auto">
                    <div class="w-24 h-24 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-dumbbell text-gray-300 text-4xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-2">
                        <?php if ($userRole === 'therapist'): ?>
                            No therapy sessions found
                        <?php elseif ($userRole === 'nurse'): ?>
                            No assisted sessions found
                        <?php elseif ($userRole === 'patient'): ?>
                            No therapy sessions scheduled
                        <?php else: ?>
                            No rehabilitation sessions found
                        <?php endif; ?>
                    </h3>
                    <p class="text-gray-500 mb-8">
                        <?php if ($userRole === 'therapist'): ?>
                            You don't have any therapy sessions scheduled yet.
                        <?php elseif ($userRole === 'nurse'): ?>
                            You are not assigned to any therapy sessions yet.
                        <?php elseif ($userRole === 'patient'): ?>
                            You don't have any therapy sessions scheduled yet.
                        <?php else: ?>
                            Get started by scheduling your first therapy session for patient recovery.
                        <?php endif; ?>
                    </p>
                    <?php if (in_array($userRole, ['admin', 'doctor', 'therapist'])): ?>
                        <a href="create.php"
                            class="inline-flex items-center space-x-3 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold py-3 px-8 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300">
                            <i class="fas fa-plus-circle"></i>
                            <span>Schedule First Session</span>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        <?php else: ?>
            <!-- Pagination -->
<?php if ($pagination['lastPage'] > 1): ?>
    <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div class="text-sm text-gray-700 mb-4 sm:mb-0">
                Showing <span class="font-semibold"><?= (($page - 1) * $perPage) + 1 ?></span> to
                <span class="font-semibold"><?= min($page * $perPage, $pagination['total']) ?></span> of
                <span class="font-semibold"><?= $pagination['total'] ?></span> sessions
            </div>

            <div class="flex items-center space-x-2">
                <!-- Previous Button -->
                <?php if ($page > 1): ?>
                    <a href="?page=<?= $page - 1 ?>&search=<?= urlencode($search) ?>"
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
                        <a href="?page=1&search=<?= urlencode($search) ?>"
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
                    $endPage = min($pagination['lastPage'], $page + 1);

                    for ($i = $startPage; $i <= $endPage; $i++): ?>
                        <a href="?page=<?= $i ?>&search=<?= urlencode($search) ?>"
                            class="inline-flex items-center justify-center w-10 h-10 rounded-xl text-sm font-medium transition-colors duration-200 <?= $i === $page ? 'bg-blue-600 text-white shadow-lg' : 'text-gray-700 bg-white border border-gray-300 hover:bg-gray-50' ?>">
                            <?= $i ?>
                        </a>
                    <?php endfor; ?>

                    <?php
                    // Always show last page
                    if ($page < $pagination['lastPage'] - 2): ?>
                        <?php if ($page < $pagination['lastPage'] - 3): ?>
                            <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl text-sm font-medium text-gray-500">
                                ...
                            </span>
                        <?php endif; ?>
                        <a href="?page=<?= $pagination['lastPage'] ?>&search=<?= urlencode($search) ?>"
                            class="inline-flex items-center justify-center w-10 h-10 rounded-xl text-sm font-medium text-gray-700 bg-white border border-gray-300 hover:bg-gray-50 transition-colors duration-200">
                            <?= $pagination['lastPage'] ?>
                        </a>
                    <?php endif; ?>
                </div>

                <!-- Next Button -->
                <?php if ($page < $pagination['lastPage']): ?>
                    <a href="?page=<?= $page + 1 ?>&search=<?= urlencode($search) ?>"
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

<!-- Rest of your JavaScript code remains the same -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Search functionality with debounce
        const searchInput = document.querySelector('.search-input');
        let searchTimeout;

        searchInput.addEventListener('input', function(e) {
            clearTimeout(searchTimeout);
            const searchTerm = e.target.value.trim();

            searchTimeout = setTimeout(() => {
                if (searchTerm.length >= 2 || searchTerm.length === 0) {
                    window.location.href = `?search=${encodeURIComponent(searchTerm)}`;
                }
            }, 500);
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
        const deleteButtons = document.querySelectorAll('.delete-session');
        deleteButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                if (!confirm('Are you sure you want to delete this rehabilitation session? This action cannot be undone and will remove all associated therapy records.')) {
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

<?php include '../layouts/footer.php'; ?>