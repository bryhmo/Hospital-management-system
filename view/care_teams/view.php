<?php
require_once '../../app/config/config.php';
require_once '../../app/config/database.php';
require_once '../../app/models/CareTeam.php';
require_once '../../app/models/CareTeamStaff.php';
require_once '../../app/models/CareTeamPatients.php';
require_once '../../app/helpers/auth.php';
requireLogin();

$team_id = intval($_GET['id']);
$teamModel = new CareTeam($pdo);
$team = $teamModel->find($team_id);

$staffModel = new CareTeamStaff($pdo);
$staff = $staffModel->getStaffByTeam($team_id);

$patientsModel = new CareTeamPatients($pdo);
$patients = $patientsModel->getPatientsByTeam($team_id);

include '../layouts/header.php';
include '../layouts/sidebar.php';
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-8">
        <div class="mb-4 md:mb-0">
            <h1 class="text-3xl font-bold text-gray-900">Care Team Details</h1>
            <p class="text-gray-600 mt-2">Full overview of this care team and its members</p>
        </div>
        <div class="flex space-x-3">
            <a href="edit.php?id=<?= $team_id ?>"
                class="inline-flex items-center space-x-2 bg-teal-600 hover:bg-teal-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors duration-200 shadow-sm">
                <i class="fas fa-edit"></i>
                <span>Edit Team</span>
            </a>
            <a href="manage.php"
                class="inline-flex items-center space-x-2 bg-gray-600 hover:bg-gray-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors duration-200 shadow-sm">
                <i class="fas fa-arrow-left"></i>
                <span>Back to Teams</span>
            </a>
        </div>
    </div>

    <!-- Team Overview Card -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden mb-6">
        <div class="bg-gradient-to-r from-indigo-600 to-indigo-700 px-6 py-5">
            <div class="flex items-center space-x-4">
                <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center">
                    <i class="fas fa-users text-white text-2xl"></i>
                </div>
                <div class="flex-1">
                    <h2 class="text-2xl font-bold text-white"><?= htmlspecialchars($team['team_name']) ?></h2>
                    <p class="text-indigo-100 mt-1">Care Team Overview</p>
                </div>
                <div class="text-right">
                    <div class="text-white text-sm">Team ID</div>
                    <div class="text-white font-mono font-bold">#<?= $team_id ?></div>
                </div>
            </div>
        </div>

        <div class="p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-3 flex items-center">
                <i class="fas fa-info-circle text-indigo-600 mr-2"></i>
                Team Description
            </h3>
            <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                <p class="text-gray-700 leading-relaxed"><?= nl2br(htmlspecialchars($team['description'] ?? 'No description available.')) ?></p>
            </div>
        </div>
    </div>

    <!-- Team Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 text-center">
            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                <i class="fas fa-user-injured text-green-600 text-xl"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-900"><?= count($patients) ?></h3>
            <p class="text-gray-600">Assigned Patients</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 text-center">
            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3">
                <i class="fas fa-user-md text-blue-600 text-xl"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-900"><?= count($staff) ?></h3>
            <p class="text-gray-600">Team Members</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 text-center">
            <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-3">
                <i class="fas fa-calendar-check text-purple-600 text-xl"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-900">Active</h3>
            <p class="text-gray-600">Team Status</p>
        </div>
    </div>

    <!-- Team Members Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Patients Section -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="border-b border-gray-200 px-6 py-4 bg-gray-50">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-user-injured mr-2 text-green-600"></i>
                    Assigned Patients
                    <span class="ml-2 bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full">
                        <?= count($patients) ?>
                    </span>
                </h3>
            </div>

            <div class="divide-y divide-gray-200">
                <?php if ($patients): ?>
                    <?php foreach ($patients as $index => $p): ?>
                        <div class="p-4 hover:bg-gray-50 transition-colors duration-200">
                            <div class="flex justify-between items-start mb-3">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                                        <i class="fas fa-user text-green-600"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold text-gray-900"><?= htmlspecialchars($p['full_name']) ?></h4>
                                        <div class="flex items-center space-x-2 text-sm text-gray-500 mt-1">
                                            <span class="capitalize"><?= htmlspecialchars($p['gender'] ?? '') ?></span>
                                            <span>•</span>
                                            <span><?= htmlspecialchars($p['dob'] ?? '') ?></span>
                                        </div>
                                    </div>
                                </div>
                                <button onclick="toggleDetails('patient-<?= $index ?>')"
                                    class="text-gray-400 hover:text-gray-600 transition-colors">
                                    <i class="fas fa-chevron-down" id="patient-<?= $index ?>-icon"></i>
                                </button>
                            </div>

                            <div id="patient-<?= $index ?>" class="hidden mt-3 bg-gray-50 p-4 rounded-lg space-y-2 text-sm text-gray-700">
                                <div class="flex justify-between">
                                    <span class="font-medium text-gray-600">Address:</span>
                                    <span><?= htmlspecialchars($p['address'] ?? 'N/A') ?></span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="font-medium text-gray-600">Diagnosis:</span>
                                    <span class="text-right"><?= htmlspecialchars($p['diagnosis'] ?? 'N/A') ?></span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="font-medium text-gray-600">Status:</span>
                                    <span class="capitalize"><?= htmlspecialchars($p['patient_status'] ?? 'N/A') ?></span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="font-medium text-gray-600">Admission Date:</span>
                                    <span><?= htmlspecialchars($p['admission_date'] ?? 'N/A') ?></span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center py-8">
                        <i class="fas fa-user-injured text-gray-300 text-4xl mb-3"></i>
                        <p class="text-gray-500">No patients assigned yet.</p>
                        <a href="#" class="inline-flex items-center space-x-2 text-green-600 hover:text-green-700 mt-2">
                            <i class="fas fa-plus"></i>
                            <span>Add Patient</span>
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Staff Section -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="border-b border-gray-200 px-6 py-4 bg-gray-50">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-user-md mr-2 text-blue-600"></i>
                    Team Members
                    <span class="ml-2 bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full">
                        <?= count($staff) ?>
                    </span>
                </h3>
            </div>

            <div class="divide-y divide-gray-200">
                <?php if ($staff): ?>
                    <?php foreach ($staff as $index => $s): ?>
                        <div class="p-4 hover:bg-gray-50 transition-colors duration-200">
                            <div class="flex justify-between items-start mb-3">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                                        <i class="fas fa-user-md text-blue-600"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold text-gray-900"><?= htmlspecialchars($s['full_name']) ?></h4>
                                        <div class="flex items-center space-x-2 text-sm text-gray-500 mt-1">
                                            <span><?= htmlspecialchars($s['department'] ?? '') ?></span>
                                            <span>•</span>
                                            <span class="capitalize"><?= htmlspecialchars($s['role_in_team'] ?? '') ?></span>
                                        </div>
                                    </div>
                                </div>
                                <button onclick="toggleDetails('staff-<?= $index ?>')"
                                    class="text-gray-400 hover:text-gray-600 transition-colors">
                                    <i class="fas fa-chevron-down" id="staff-<?= $index ?>-icon"></i>
                                </button>
                            </div>

                            <div id="staff-<?= $index ?>" class="hidden mt-3 bg-gray-50 p-4 rounded-lg space-y-2 text-sm text-gray-700">
                                <div class="flex justify-between">
                                    <span class="font-medium text-gray-600">Specialization:</span>
                                    <span><?= htmlspecialchars($s['specialization'] ?? 'N/A') ?></span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="font-medium text-gray-600">Qualification:</span>
                                    <span class="text-right"><?= htmlspecialchars($s['qualification'] ?? 'N/A') ?></span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="font-medium text-gray-600">Contact:</span>
                                    <span><?= htmlspecialchars($s['contact'] ?? 'N/A') ?></span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="font-medium text-gray-600">Role in Team:</span>
                                    <span class="capitalize"><?= htmlspecialchars($s['role_in_team'] ?? 'N/A') ?></span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center py-8">
                        <i class="fas fa-user-md text-gray-300 text-4xl mb-3"></i>
                        <p class="text-gray-500">No staff members assigned yet.</p>
                        <a href="#" class="inline-flex items-center space-x-2 text-blue-600 hover:text-blue-700 mt-2">
                            <i class="fas fa-plus"></i>
                            <span>Add Staff Member</span>
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mt-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
            <i class="fas fa-bolt mr-2 text-teal-600"></i>
            Quick Actions
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <a href="edit.php?id=<?= $team_id ?>"
                class="flex items-center space-x-3 p-4 bg-teal-50 hover:bg-teal-100 rounded-lg transition-colors duration-200 border border-teal-100">
                <i class="fas fa-edit text-teal-600 text-lg"></i>
                <div>
                    <span class="text-teal-700 font-medium block">Edit Team</span>
                    <span class="text-teal-600 text-sm">Update team details</span>
                </div>
            </a>
            <a href="edit.php?id=<?= $team_id ?>"
                class="flex items-center space-x-3 p-4 bg-green-50 hover:bg-green-100 rounded-lg transition-colors duration-200 border border-green-100">
                <i class="fas fa-user-injured text-green-600 text-lg"></i>
                <div>
                    <span class="text-green-700 font-medium block">Add Patient</span>
                    <span class="text-green-600 text-sm">Assign new patient</span>
                </div>
            </a>
            <a href="edit.php?id=<?= $team_id ?>"
                class="flex items-center space-x-3 p-4 bg-blue-50 hover:bg-blue-100 rounded-lg transition-colors duration-200 border border-blue-100">
                <i class="fas fa-user-md text-blue-600 text-lg"></i>
                <div>
                    <span class="text-blue-700 font-medium block">Add Staff</span>
                    <span class="text-blue-600 text-sm">Assign team member</span>
                </div>
            </a>
        </div>
    </div>
</div>

<script>
    function toggleDetails(id) {
        const section = document.getElementById(id);
        const icon = document.getElementById(id + '-icon');

        if (!section) return;

        section.classList.toggle('hidden');

        // Rotate chevron icon
        if (section.classList.contains('hidden')) {
            icon.classList.remove('fa-chevron-up');
            icon.classList.add('fa-chevron-down');
        } else {
            icon.classList.remove('fa-chevron-down');
            icon.classList.add('fa-chevron-up');
        }
    }

    // Add click handlers for better mobile experience
    document.addEventListener('DOMContentLoaded', function() {
        // Add smooth animations
        const detailsSections = document.querySelectorAll('[id^="patient-"], [id^="staff-"]');
        detailsSections.forEach(section => {
            section.style.transition = 'all 0.3s ease-in-out';
        });
    });
</script>

<?php include '../layouts/footer.php'; ?>