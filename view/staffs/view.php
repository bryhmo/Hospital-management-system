<?php
require_once '../../app/config/config.php';
require_once '../../app/config/database.php';
require_once '../../app/models/Staff.php';
require_once '../../app/helpers/auth.php';
requireLogin();

$staffModel = new Staff($pdo);

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: list.php");
    exit;
}

$staff = $staffModel->find($id);
if (!$staff) {
    header("Location: list.php?msg=Staff not found");
    exit;
}

$appointments = $staffModel->getAppointments($staff['id']);
$treatmentPlans = $staffModel->getTreatmentPlans($staff['id']);
$rehabSessions = $staffModel->getRehabSessions($staff['id']);
$assessments = $staffModel->getAssessments($staff['id']);
$prescriptions = $staffModel->getPrescriptions($staff['id']);
$labTests = $staffModel->getLabTests($staff['id']);
$careTeams = $staffModel->getCareTeams($staff['id']);

include '../layouts/header.php';
include '../layouts/sidebar.php';
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-8">
        <div class="mb-4 md:mb-0">
            <h1 class="text-3xl font-bold text-gray-900">Staff Profile</h1>
            <p class="text-gray-600 mt-2">Detailed information about this staff member</p>
        </div>
        <div class="flex space-x-3">
            <a href="edit.php?id=<?= $staff['id'] ?>"
                class="inline-flex items-center space-x-2 bg-teal-600 hover:bg-teal-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors duration-200 shadow-sm">
                <i class="fas fa-edit"></i>
                <span>Edit Staff</span>
            </a>
            <a href="list.php"
                class="inline-flex items-center space-x-2 bg-gray-600 hover:bg-gray-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors duration-200 shadow-sm">
                <i class="fas fa-arrow-left"></i>
                <span>Back to List</span>
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content Column -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Staff Profile Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="bg-gradient-to-r from-indigo-600 to-indigo-700 px-6 py-5">
                    <div class="flex items-center space-x-4">
                        <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center">
                            <i class="fas fa-user-md text-white text-2xl"></i>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-white"><?= htmlspecialchars($staff['full_name']) ?></h2>
                            <p class="text-indigo-100"><?= htmlspecialchars($staff['department'] ?: 'No department specified') ?></p>
                        </div>
                    </div>
                </div>

                <div class="p-6">
                    <!-- Staff Information Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-500 mb-1">Full Name</label>
                                <p class="text-gray-900 font-medium"><?= htmlspecialchars($staff['full_name']) ?></p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500 mb-1">Department</label>
                                <p class="text-gray-900"><?= htmlspecialchars($staff['department']) ?></p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500 mb-1">Specialization</label>
                                <p class="text-gray-900"><?= htmlspecialchars($staff['specialization']) ?></p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500 mb-1">Qualification</label>
                                <p class="text-gray-900"><?= htmlspecialchars($staff['qualification']) ?></p>
                            </div>
                        </div>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-500 mb-1">Role</label>
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800 capitalize">
                                    <?= htmlspecialchars($staff['role']) ?>
                                </span>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500 mb-1">Email</label>
                                <p class="text-gray-900 flex items-center">
                                    <i class="fas fa-envelope text-gray-400 mr-2"></i>
                                    <?= htmlspecialchars($staff['email']) ?>
                                </p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500 mb-1">Phone</label>
                                <p class="text-gray-900 flex items-center">
                                    <i class="fas fa-phone text-gray-400 mr-2"></i>
                                    <?= htmlspecialchars($staff['phone']) ?>
                                </p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500 mb-1">Status</label>
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium <?= $staff['status'] === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' ?>">
                                    <i class="fas fa-circle mr-1 text-xs"></i>
                                    <?= ucfirst(htmlspecialchars($staff['status'])) ?>
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Social Media Links Section -->
                    <?php if (!empty($staff['linkedin_url']) || !empty($staff['twitter_url']) || !empty($staff['facebook_url']) || !empty($staff['instagram_url'])): ?>
                    <div class="border-t border-gray-200 pt-6 mt-6">
                        <h4 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-share-alt text-indigo-600 mr-2"></i>
                            Social Media Links
                        </h4>
                        <div class="flex flex-wrap gap-4">
                            <?php if (!empty($staff['linkedin_url'])): ?>
                                <a href="<?= htmlspecialchars($staff['linkedin_url']) ?>" 
                                   target="_blank" 
                                   rel="noopener noreferrer"
                                   class="inline-flex items-center space-x-2 bg-blue-50 hover:bg-blue-100 text-blue-700 px-4 py-2 rounded-lg transition-colors duration-200 border border-blue-200">
                                    <i class="fab fa-linkedin text-blue-600"></i>
                                    <span class="font-medium">LinkedIn</span>
                                    <i class="fas fa-external-link-alt text-blue-400 text-xs"></i>
                                </a>
                            <?php endif; ?>

                            <?php if (!empty($staff['twitter_url'])): ?>
                                <a href="<?= htmlspecialchars($staff['twitter_url']) ?>" 
                                   target="_blank" 
                                   rel="noopener noreferrer"
                                   class="inline-flex items-center space-x-2 bg-sky-50 hover:bg-sky-100 text-sky-700 px-4 py-2 rounded-lg transition-colors duration-200 border border-sky-200">
                                    <i class="fab fa-twitter text-sky-500"></i>
                                    <span class="font-medium">Twitter</span>
                                    <i class="fas fa-external-link-alt text-sky-400 text-xs"></i>
                                </a>
                            <?php endif; ?>

                            <?php if (!empty($staff['facebook_url'])): ?>
                                <a href="<?= htmlspecialchars($staff['facebook_url']) ?>" 
                                   target="_blank" 
                                   rel="noopener noreferrer"
                                   class="inline-flex items-center space-x-2 bg-blue-50 hover:bg-blue-100 text-blue-800 px-4 py-2 rounded-lg transition-colors duration-200 border border-blue-200">
                                    <i class="fab fa-facebook text-blue-600"></i>
                                    <span class="font-medium">Facebook</span>
                                    <i class="fas fa-external-link-alt text-blue-400 text-xs"></i>
                                </a>
                            <?php endif; ?>

                            <?php if (!empty($staff['instagram_url'])): ?>
                                <a href="<?= htmlspecialchars($staff['instagram_url']) ?>" 
                                   target="_blank" 
                                   rel="noopener noreferrer"
                                   class="inline-flex items-center space-x-2 bg-pink-50 hover:bg-pink-100 text-pink-700 px-4 py-2 rounded-lg transition-colors duration-200 border border-pink-200">
                                    <i class="fab fa-instagram text-pink-500"></i>
                                    <span class="font-medium">Instagram</span>
                                    <i class="fas fa-external-link-alt text-pink-400 text-xs"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Staff Activity Sections -->
            <div class="space-y-6">
                <!-- Appointments Section -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="border-b border-gray-200 px-6 py-4 bg-gray-50">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-calendar-alt mr-2 text-blue-600"></i>
                            Appointments
                            <span class="ml-2 bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full">
                                <?= count($appointments) ?>
                            </span>
                        </h3>
                    </div>
                    <div class="p-6">
                        <?php if ($appointments): ?>
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead>
                                        <tr>
                                            <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Patient</th>
                                            <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                            <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Purpose</th>
                                            <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        <?php foreach ($appointments as $a): ?>
                                            <tr class="hover:bg-gray-50 transition-colors">
                                                <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900">
                                                    <?= htmlspecialchars($a['patient_name']) ?>
                                                </td>
                                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">
                                                    <?= htmlspecialchars($a['appointment_date']) ?>
                                                </td>
                                                <td class="px-4 py-3 text-sm text-gray-900">
                                                    <?= htmlspecialchars($a['purpose']) ?>
                                                </td>
                                                <td class="px-4 py-3 whitespace-nowrap">
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                                        <?= $a['status'] == 'completed' ? 'bg-green-100 text-green-800' : ($a['status'] == 'cancelled' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') ?>">
                                                        <?= htmlspecialchars($a['status']) ?>
                                                    </span>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-8">
                                <i class="fas fa-calendar-times text-gray-300 text-4xl mb-3"></i>
                                <p class="text-gray-500">No appointments found.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Treatment Plans Section -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="border-b border-gray-200 px-6 py-4 bg-gray-50">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-clipboard-list mr-2 text-green-600"></i>
                            Treatment Plans
                            <span class="ml-2 bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full">
                                <?= count($treatmentPlans) ?>
                            </span>
                        </h3>
                    </div>
                    <div class="p-6">
                        <?php if ($treatmentPlans): ?>
                            <div class="grid gap-4">
                                <?php foreach ($treatmentPlans as $tp): ?>
                                    <div class="bg-gray-50 rounded-lg p-4 border border-gray-200 hover:border-green-300 transition-colors">
                                        <div class="flex justify-between items-start">
                                            <div class="flex-1">
                                                <h4 class="font-semibold text-gray-900"><?= htmlspecialchars($tp['plan_name']) ?></h4>
                                                <p class="text-sm text-gray-600 mt-1">Patient: <?= htmlspecialchars($tp['patient_name']) ?></p>
                                                <?php if (!empty($tp['description'])): ?>
                                                    <p class="text-sm text-gray-700 mt-2"><?= htmlspecialchars($tp['description']) ?></p>
                                                <?php endif; ?>
                                            </div>
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                                <?= $tp['status'] == 'completed' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' ?>">
                                                <?= htmlspecialchars($tp['status']) ?>
                                            </span>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-8">
                                <i class="fas fa-clipboard text-gray-300 text-4xl mb-3"></i>
                                <p class="text-gray-500">No treatment plans assigned.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Rehabilitation Sessions Section -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="border-b border-gray-200 px-6 py-4 bg-gray-50">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-heartbeat mr-2 text-purple-600"></i>
                            Rehabilitation Sessions
                            <span class="ml-2 bg-purple-100 text-purple-800 text-xs px-2 py-1 rounded-full">
                                <?= count($rehabSessions) ?>
                            </span>
                        </h3>
                    </div>
                    <div class="p-6">
                        <?php if ($rehabSessions): ?>
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead>
                                        <tr>
                                            <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Patient</th>
                                            <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                            <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Therapy Type</th>
                                            <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Session Type</th>
                                            <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Progress</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        <?php foreach ($rehabSessions as $r): ?>
                                            <tr class="hover:bg-gray-50 transition-colors">
                                                <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900">
                                                    <?= htmlspecialchars($r['patient_name']) ?>
                                                </td>
                                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">
                                                    <?= htmlspecialchars($r['session_date']) ?>
                                                </td>
                                                <td class="px-4 py-3 text-sm text-gray-900">
                                                    <?= htmlspecialchars($r['therapy_type']) ?>
                                                </td>
                                                <td class="px-4 py-3 text-sm text-gray-900 capitalize">
                                                    <?= htmlspecialchars($r['session_type']) ?>
                                                </td>
                                                <td class="px-4 py-3 whitespace-nowrap">
                                                    <div class="flex items-center">
                                                        <div class="w-16 bg-gray-200 rounded-full h-2 mr-2">
                                                            <div class="bg-blue-600 h-2 rounded-full"
                                                                style="width: <?= min(100, ($r['progress_score'] / 10) * 100) ?>%"></div>
                                                        </div>
                                                        <span class="text-sm font-semibold text-blue-600">
                                                            <?= htmlspecialchars($r['progress_score']) ?>/10
                                                        </span>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-8">
                                <i class="fas fa-running text-gray-300 text-4xl mb-3"></i>
                                <p class="text-gray-500">No rehabilitation sessions conducted.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Additional sections for Assessments, Prescriptions, Lab Tests, and Care Teams would follow the same pattern -->

            </div>
        </div>

        <!-- Sidebar Column -->
        <div class="space-y-6">
            <!-- Quick Stats Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-chart-pie mr-2 text-indigo-600"></i>
                    Activity Summary
                </h3>
                <div class="space-y-4">
                    <div class="flex justify-between items-center p-3 bg-blue-50 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-calendar-check text-blue-600 mr-3"></i>
                            <span class="text-sm font-medium text-gray-700">Appointments</span>
                        </div>
                        <span class="bg-blue-600 text-white text-sm font-bold px-2 py-1 rounded-full">
                            <?= count($appointments) ?>
                        </span>
                    </div>
                    <div class="flex justify-between items-center p-3 bg-green-50 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-clipboard-list text-green-600 mr-3"></i>
                            <span class="text-sm font-medium text-gray-700">Treatment Plans</span>
                        </div>
                        <span class="bg-green-600 text-white text-sm font-bold px-2 py-1 rounded-full">
                            <?= count($treatmentPlans) ?>
                        </span>
                    </div>
                    <div class="flex justify-between items-center p-3 bg-purple-50 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-heartbeat text-purple-600 mr-3"></i>
                            <span class="text-sm font-medium text-gray-700">Rehab Sessions</span>
                        </div>
                        <span class="bg-purple-600 text-white text-sm font-bold px-2 py-1 rounded-full">
                            <?= count($rehabSessions) ?>
                        </span>
                    </div>
                    <div class="flex justify-between items-center p-3 bg-orange-50 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-file-medical text-orange-600 mr-3"></i>
                            <span class="text-sm font-medium text-gray-700">Assessments</span>
                        </div>
                        <span class="bg-orange-600 text-white text-sm font-bold px-2 py-1 rounded-full">
                            <?= count($assessments) ?>
                        </span>
                    </div>
                    <div class="flex justify-between items-center p-3 bg-red-50 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-prescription text-red-600 mr-3"></i>
                            <span class="text-sm font-medium text-gray-700">Prescriptions</span>
                        </div>
                        <span class="bg-red-600 text-white text-sm font-bold px-2 py-1 rounded-full">
                            <?= count($prescriptions) ?>
                        </span>
                    </div>
                    <div class="flex justify-between items-center p-3 bg-indigo-50 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-flask text-indigo-600 mr-3"></i>
                            <span class="text-sm font-medium text-gray-700">Lab Tests</span>
                        </div>
                        <span class="bg-indigo-600 text-white text-sm font-bold px-2 py-1 rounded-full">
                            <?= count($labTests) ?>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Social Media Card -->
            <?php if (!empty($staff['linkedin_url']) || !empty($staff['twitter_url']) || !empty($staff['facebook_url']) || !empty($staff['instagram_url'])): ?>
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-share-alt mr-2 text-indigo-600"></i>
                    Connect Online
                </h3>
                <div class="space-y-3">
                    <?php if (!empty($staff['linkedin_url'])): ?>
                        <a href="<?= htmlspecialchars($staff['linkedin_url']) ?>" 
                           target="_blank" 
                           rel="noopener noreferrer"
                           class="w-full flex items-center justify-between p-3 bg-blue-50 hover:bg-blue-100 rounded-lg transition-colors duration-200 border border-blue-100 group">
                            <div class="flex items-center space-x-3">
                                <i class="fab fa-linkedin text-blue-600 text-lg"></i>
                                <span class="text-blue-700 font-medium">LinkedIn</span>
                            </div>
                            <i class="fas fa-external-link-alt text-blue-400 group-hover:translate-x-0.5 transition-transform"></i>
                        </a>
                    <?php endif; ?>

                    <?php if (!empty($staff['twitter_url'])): ?>
                        <a href="<?= htmlspecialchars($staff['twitter_url']) ?>" 
                           target="_blank" 
                           rel="noopener noreferrer"
                           class="w-full flex items-center justify-between p-3 bg-sky-50 hover:bg-sky-100 rounded-lg transition-colors duration-200 border border-sky-100 group">
                            <div class="flex items-center space-x-3">
                                <i class="fab fa-twitter text-sky-500 text-lg"></i>
                                <span class="text-sky-700 font-medium">Twitter</span>
                            </div>
                            <i class="fas fa-external-link-alt text-sky-400 group-hover:translate-x-0.5 transition-transform"></i>
                        </a>
                    <?php endif; ?>

                    <?php if (!empty($staff['facebook_url'])): ?>
                        <a href="<?= htmlspecialchars($staff['facebook_url']) ?>" 
                           target="_blank" 
                           rel="noopener noreferrer"
                           class="w-full flex items-center justify-between p-3 bg-blue-50 hover:bg-blue-100 rounded-lg transition-colors duration-200 border border-blue-100 group">
                            <div class="flex items-center space-x-3">
                                <i class="fab fa-facebook text-blue-600 text-lg"></i>
                                <span class="text-blue-700 font-medium">Facebook</span>
                            </div>
                            <i class="fas fa-external-link-alt text-blue-400 group-hover:translate-x-0.5 transition-transform"></i>
                        </a>
                    <?php endif; ?>

                    <?php if (!empty($staff['instagram_url'])): ?>
                        <a href="<?= htmlspecialchars($staff['instagram_url']) ?>" 
                           target="_blank" 
                           rel="noopener noreferrer"
                           class="w-full flex items-center justify-between p-3 bg-pink-50 hover:bg-pink-100 rounded-lg transition-colors duration-200 border border-pink-100 group">
                            <div class="flex items-center space-x-3">
                                <i class="fab fa-instagram text-pink-500 text-lg"></i>
                                <span class="text-pink-700 font-medium">Instagram</span>
                            </div>
                            <i class="fas fa-external-link-alt text-pink-400 group-hover:translate-x-0.5 transition-transform"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Quick Actions Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-bolt mr-2 text-teal-600"></i>
                    Quick Actions
                </h3>
                <div class="space-y-3">
                    <!-- Export Button -->
                    <button onclick="exportStaffData()" class="w-full flex items-center space-x-3 p-3 bg-blue-50 hover:bg-blue-100 rounded-lg transition-colors duration-200 border border-blue-100 cursor-pointer">
                        <i class="fas fa-file-export text-blue-600"></i>
                        <span class="text-blue-700 font-medium">Export Data</span>
                    </button>

                    <!-- Refresh Button -->
                    <button onclick="refreshPage()" class="w-full flex items-center space-x-3 p-3 bg-green-50 hover:bg-green-100 rounded-lg transition-colors duration-200 border border-green-100 cursor-pointer">
                        <i class="fas fa-sync-alt text-green-600"></i>
                        <span class="text-green-700 font-medium">Refresh Page</span>
                    </button>

                    <!-- Print Button -->
                    <button onclick="printStaffDetails()" class="w-full flex items-center space-x-3 p-3 bg-purple-50 hover:bg-purple-100 rounded-lg transition-colors duration-200 border border-purple-100 cursor-pointer">
                        <i class="fas fa-print text-purple-600"></i>
                        <span class="text-purple-700 font-medium">Print Details</span>
                    </button>
                </div>
            </div>

            <!-- Contact Information Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-address-card mr-2 text-gray-600"></i>
                    Contact Information
                </h3>
                <div class="space-y-3">
                    <div class="flex items-center space-x-3 p-2">
                        <i class="fas fa-envelope text-gray-400"></i>
                        <span class="text-sm text-gray-700"><?= htmlspecialchars($staff['email']) ?></span>
                    </div>
                    <div class="flex items-center space-x-3 p-2">
                        <i class="fas fa-phone text-gray-400"></i>
                        <span class="text-sm text-gray-700"><?= htmlspecialchars($staff['phone']) ?></span>
                    </div>
                    <?php if (!empty($staff['contact'])): ?>
                        <div class="flex items-center space-x-3 p-2">
                            <i class="fas fa-id-card text-gray-400"></i>
                            <span class="text-sm text-gray-700"><?= htmlspecialchars($staff['contact']) ?></span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Danger Zone Card -->
            <div class="bg-white rounded-xl shadow-sm border border-red-200 p-6">
                <h3 class="text-lg font-semibold text-red-800 mb-4 flex items-center">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    Danger Zone
                </h3>
                <p class="text-sm text-gray-600 mb-4">Once you delete a staff member, there is no going back. Please be certain.</p>
                <a href="../../app/controllers/StaffController.php?delete=<?= $staff['id'] ?>"
                    onclick="return confirm('Are you sure you want to delete this staff member? This action cannot be undone.')"
                    class="w-full flex items-center justify-center space-x-2 bg-red-600 hover:bg-red-700 text-white font-medium py-2.5 px-4 rounded-lg transition-colors duration-200">
                    <i class="fas fa-trash"></i>
                    <span>Delete Staff Member</span>
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    // Function to export staff data
    function exportStaffData() {
        // Show loading state
        const exportBtn = event.target.closest('button');
        const originalHtml = exportBtn.innerHTML;
        exportBtn.innerHTML = '<i class="fas fa-spinner fa-spin text-blue-600"></i><span class="text-blue-700 font-medium">Exporting...</span>';
        exportBtn.disabled = true;

        // Simulate export process (replace with actual export logic)
        setTimeout(() => {
            // Create a simple CSV export (you can enhance this with actual data)
            const staffName = "<?= addslashes($staff['full_name'] ?? 'Staff') ?>";
            const staffId = "<?= $staff['id'] ?>";

            // Create CSV content with staff details and activity summary
            const csvContent = [
                ['Staff ID', 'Name', 'Department', 'Role', 'Email', 'Phone', 'Status'],
                [staffId, staffName, "<?= $staff['department'] ?>", "<?= $staff['role'] ?>", "<?= $staff['email'] ?>", "<?= $staff['phone'] ?>", "<?= $staff['status'] ?>"],
                [],
                ['Activity Summary', 'Count'],
                ['Appointments', '<?= count($appointments) ?>'],
                ['Treatment Plans', '<?= count($treatmentPlans) ?>'],
                ['Rehab Sessions', '<?= count($rehabSessions) ?>'],
                ['Assessments', '<?= count($assessments) ?>'],
                ['Prescriptions', '<?= count($prescriptions) ?>'],
                ['Lab Tests', '<?= count($labTests) ?>']
            ].map(row => row.join(',')).join('\n');

            // Create and download file
            const blob = new Blob([csvContent], {
                type: 'text/csv'
            });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `staff_${staffId}_${staffName.replace(/\s+/g, '_')}_export.csv`;
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            window.URL.revokeObjectURL(url);

            // Reset button
            exportBtn.innerHTML = originalHtml;
            exportBtn.disabled = false;

            // Show success message
            showNotification('Staff data exported successfully!', 'success');
        }, 1500);
    }

    // Function to refresh the page
    function refreshPage() {
        const refreshBtn = event.target.closest('button');
        const originalHtml = refreshBtn.innerHTML;
        refreshBtn.innerHTML = '<i class="fas fa-spinner fa-spin text-green-600"></i><span class="text-green-700 font-medium">Refreshing...</span>';
        refreshBtn.disabled = true;

        // Reload the page after a short delay
        setTimeout(() => {
            window.location.reload();
        }, 1000);
    }

    // Function to print staff details
    function printStaffDetails() {
        const printBtn = event.target.closest('button');
        const originalHtml = printBtn.innerHTML;
        printBtn.innerHTML = '<i class="fas fa-spinner fa-spin text-purple-600"></i><span class="text-purple-700 font-medium">Preparing...</span>';
        printBtn.disabled = true;

        setTimeout(() => {
            // Create print-friendly version
            const printContent = document.createElement('div');
            printContent.innerHTML = `
            <div style="font-family: Arial, sans-serif; padding: 20px;">
                <h1 style="color: #1f2937; border-bottom: 2px solid #4f46e5; padding-bottom: 10px;">Staff Profile - <?= addslashes($staff['full_name']) ?></h1>
                <div style="margin-top: 20px;">
                    <h2 style="color: #374151;">Basic Information</h2>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-top: 10px;">
                        <div>
                            <p><strong>Name:</strong> <?= addslashes($staff['full_name']) ?></p>
                            <p><strong>Department:</strong> <?= $staff['department'] ?></p>
                            <p><strong>Specialization:</strong> <?= $staff['specialization'] ?></p>
                            <p><strong>Qualification:</strong> <?= $staff['qualification'] ?></p>
                        </div>
                        <div>
                            <p><strong>Role:</strong> <?= ucfirst($staff['role']) ?></p>
                            <p><strong>Email:</strong> <?= $staff['email'] ?></p>
                            <p><strong>Phone:</strong> <?= $staff['phone'] ?></p>
                            <p><strong>Status:</strong> <?= ucfirst($staff['status']) ?></p>
                        </div>
                    </div>
                </div>
                <div style="margin-top: 20px;">
                    <h2 style="color: #374151;">Activity Summary</h2>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 10px;">
                        <p><strong>Appointments:</strong> <?= count($appointments) ?></p>
                        <p><strong>Treatment Plans:</strong> <?= count($treatmentPlans) ?></p>
                        <p><strong>Rehab Sessions:</strong> <?= count($rehabSessions) ?></p>
                        <p><strong>Assessments:</strong> <?= count($assessments) ?></p>
                        <p><strong>Prescriptions:</strong> <?= count($prescriptions) ?></p>
                        <p><strong>Lab Tests:</strong> <?= count($labTests) ?></p>
                    </div>
                </div>
                <div style="margin-top: 20px; font-size: 12px; color: #6b7280;">
                    <p>Printed on: ${new Date().toLocaleString()}</p>
                    <p>Staff ID: #<?= $staff['id'] ?></p>
                </div>
            </div>
        `;

            const printWindow = window.open('', '_blank');
            printWindow.document.write(`
            <html>
                <head>
                    <title>Staff Profile - <?= addslashes($staff['full_name']) ?></title>
                    <style>
                        @media print {
                            body { margin: 0; }
                            @page { margin: 1cm; }
                        }
                    </style>
                </head>
                <body>
                    ${printContent.innerHTML}
                </body>
            </html>
        `);
            printWindow.document.close();
            printWindow.focus();
            printWindow.print();
            printWindow.close();

            // Reset button
            printBtn.innerHTML = originalHtml;
            printBtn.disabled = false;

            showNotification('Print dialog opened successfully!', 'success');
        }, 1000);
    }

    // Helper function to show notifications
    function showNotification(message, type = 'info') {
        // Remove existing notification if any
        const existingNotification = document.querySelector('.custom-notification');
        if (existingNotification) {
            existingNotification.remove();
        }

        const notification = document.createElement('div');
        notification.className = `custom-notification fixed top-4 right-4 z-50 p-4 rounded-lg shadow-lg border-l-4 ${
        type === 'success' ? 'bg-green-50 border-green-500 text-green-700' : 
        type === 'error' ? 'bg-red-50 border-red-500 text-red-700' : 
        'bg-blue-50 border-blue-500 text-blue-700'
    }`;
        notification.innerHTML = `
        <div class="flex items-center">
            <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle'} mr-2"></i>
            <span>${message}</span>
        </div>
    `;

        document.body.appendChild(notification);

        // Auto remove after 3 seconds
        setTimeout(() => {
            notification.remove();
        }, 3000);
    }
</script>

<?php include '../layouts/footer.php'; ?>