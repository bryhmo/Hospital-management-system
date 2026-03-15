<?php
require_once '../../app/config/config.php';
require_once '../../app/config/database.php';
require_once '../../app/models/CareTeam.php';
require_once '../../app/models/CareTeamStaff.php';
require_once '../../app/models/CareTeamPatients.php';
require_once '../../app/models/Patient.php';
require_once '../../app/models/Staff.php';
require_once '../../app/helpers/auth.php';

requireLogin();

// Only admins can access
if (!hasRole('admin')) {
    header("Location: manage.php?error=" . urlencode("You do not have permission to edit appointments. Please contact the administrator."));
    exit;
}

$team_id = intval($_GET['id']);
$teamModel = new CareTeam($pdo);
$staffLink = new CareTeamStaff($pdo);
$patientLink = new CareTeamPatients($pdo);

$team = $teamModel->find($team_id);
$allPatients = (new Patient($pdo))->all();
$allStaff = (new Staff($pdo))->all();

$teamPatients = $patientLink->getPatientsByTeam($team_id);
$teamStaff = $staffLink->getStaffByTeam($team_id);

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
                        <i class="fas fa-edit text-white text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-gray-800">Edit Care Team</h1>
                        <p class="text-gray-500 mt-1">Update team details, members, and assignments</p>
                    </div>
                </div>
            </div>
            <div class="flex flex-col sm:flex-row gap-3">
                <a href="manage.php"
                    class="inline-flex items-center justify-center space-x-3 bg-gradient-to-r from-gray-600 to-gray-700 hover:from-gray-700 hover:to-gray-800 text-white font-semibold py-3 px-6 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300 group">
                    <i class="fas fa-arrow-left group-hover:-translate-x-0.5 transition-transform"></i>
                    <span>Back to Care Teams</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Flash Messages -->
    <?php if (isset($_GET['success'])): ?>
        <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-lg mb-6 flex items-start shadow-sm transition-all duration-500 animate-fade-in">
            <i class="fas fa-check-circle mt-0.5 mr-3 text-lg text-green-500"></i>
            <div class="flex-1">
                <p class="font-medium"><?= htmlspecialchars($_GET['success']) ?></p>
            </div>
            <button onclick="this.parentElement.remove()" class="ml-4 text-green-400 hover:text-green-600 transition-colors">
                <i class="fas fa-times"></i>
            </button>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
        <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-6 flex items-start shadow-sm transition-all duration-500 animate-fade-in">
            <i class="fas fa-exclamation-circle mt-0.5 mr-3 text-lg text-red-500"></i>
            <div class="flex-1">
                <p class="font-medium"><?= htmlspecialchars($_GET['error']) ?></p>
            </div>
            <button onclick="this.parentElement.remove()" class="ml-4 text-red-400 hover:text-red-600 transition-colors">
                <i class="fas fa-times"></i>
            </button>
        </div>
    <?php endif; ?>

    <!-- Main Form Card -->
    <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden hover:shadow-2xl transition-all duration-300">
        <!-- Card Header -->
        <div class="px-6 py-5 border-b border-gray-200 bg-gradient-to-r from-teal-600 to-teal-700">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-white bg-opacity-20 rounded-xl flex items-center justify-center">
                        <i class="fas fa-user-friends text-white"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-white">Update Care Team</h2>
                        <p class="text-teal-100 text-sm">Modify team information and member assignments</p>
                    </div>
                </div>
                <div class="hidden sm:block">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-white bg-opacity-20 text-white">
                        <i class="fas fa-edit mr-1"></i>
                        Editing Team
                    </span>
                </div>
            </div>
        </div>

        <!-- Current Team Info -->
        <div class="px-6 py-4 bg-teal-50 border-b border-teal-200">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center space-x-4">
                    <div class="flex items-center space-x-2">
                        <span class="text-sm font-medium text-teal-800">Team ID:</span>
                        <span class="font-semibold text-teal-900">#<?= $team['id'] ?></span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span class="text-sm font-medium text-teal-800">Created:</span>
                        <span class="text-sm text-teal-700"><?= date('M d, Y', strtotime($team['created_at'])) ?></span>
                    </div>
                </div>
                <div class="mt-2 sm:mt-0">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-teal-100 text-teal-800 border border-teal-200">
                        <i class="fas fa-users text-xs mr-2"></i>
                        Care Team
                    </span>
                </div>
            </div>
        </div>

        <!-- Form Content -->
        <form action="../../app/controllers/CareTeamController.php" method="POST" class="p-6 space-y-8">
            <input type="hidden" name="update_care_team" value="1">
            <input type="hidden" name="id" value="<?= $team['id'] ?>">

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Team Information -->
                <div class="space-y-6">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-teal-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-users text-teal-600 text-sm"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800">Team Information</h3>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-3">
                            Team Name <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="text" name="team_name" value="<?= htmlspecialchars($team['team_name']) ?>" required
                                placeholder="Enter team name"
                                class="w-full bg-white border border-gray-300 rounded-xl pl-4 pr-10 py-3.5 focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-all duration-200 shadow-sm">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <i class="fas fa-tag text-gray-400"></i>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-3">Description</label>
                        <div class="relative">
                            <textarea name="description" rows="3"
                                placeholder="Describe the purpose and focus of this care team"
                                class="w-full bg-white border border-gray-300 rounded-xl pl-4 pr-10 py-3.5 focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-all duration-200 shadow-sm resize-none"><?= htmlspecialchars($team['description']) ?></textarea>
                            <div class="absolute top-3 right-3">
                                <i class="fas fa-edit text-gray-400"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Patient Selection -->
                <div class="space-y-6">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-user-injured text-blue-600 text-sm"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800">Patient Selection</h3>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-3">
                            Patients <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <select name="patient_ids[]" multiple required
                                class="w-full bg-white border border-gray-300 rounded-xl pl-4 pr-10 py-3.5 focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-all duration-200 shadow-sm h-32">
                                <?php foreach ($allPatients as $p): ?>
                                    <option value="<?= $p['id'] ?>" <?= in_array($p['id'], array_column($teamPatients, 'id')) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($p['full_name']) ?>
                                        <?php if (!empty($p['patient_status'])): ?>
                                            - <?= ucfirst($p['patient_status']) ?>
                                        <?php endif; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <i class="fas fa-chevron-down text-gray-400"></i>
                            </div>
                        </div>
                        <p class="text-xs text-gray-500 mt-2">Hold Ctrl/Cmd to select multiple patients</p>
                    </div>
                </div>
            </div>

            <!-- Staff Members Section -->
            <div class="space-y-6 pt-6 border-t border-gray-200">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-user-md text-purple-600 text-sm"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800">Staff Members & Roles</h3>
                    </div>
                    <span class="text-sm text-gray-500">Select and assign roles to staff members</span>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-3">
                        Staff Members <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <select id="staffSelect" name="staff_ids[]" multiple required
                            class="w-full bg-white border border-gray-300 rounded-xl pl-4 pr-10 py-3.5 focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-all duration-200 shadow-sm h-32">
                            <?php foreach ($allStaff as $s): ?>
                                <option value="<?= $s['id'] ?>" <?= in_array($s['id'], array_column($teamStaff, 'id')) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($s['full_name']) ?>
                                    (<?= htmlspecialchars($s['department']) ?> - <?= htmlspecialchars($s['specialization']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                            <i class="fas fa-chevron-down text-gray-400"></i>
                        </div>
                    </div>
                </div>

                <!-- Dynamic Role Assignment -->
                <div id="staffRoles" class="space-y-4 p-4 bg-gray-50 rounded-xl border border-gray-200">
                    <?php if (empty($teamStaff)): ?>
                        <p class="text-sm text-gray-500 text-center">Select staff members to assign roles</p>
                    <?php else: ?>
                        <?php foreach ($teamStaff as $s): ?>
                            <div class="flex items-center gap-4 staff-role-row" data-id="<?= $s['id'] ?>">
                                <div class="flex-1">
                                    <label class="block text-sm font-medium text-gray-700 mb-1"><?= htmlspecialchars($s['full_name']) ?></label>
                                    <input type="text" name="staff_roles[<?= $s['id'] ?>]" value="<?= htmlspecialchars($s['role_in_team']) ?>"
                                        placeholder="e.g., Lead Physician, Primary Nurse, Therapist"
                                        class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-all duration-200">
                                </div>
                                <button type="button" onclick="removeStaff('<?= $s['id'] ?>')"
                                    class="text-red-500 hover:text-red-700 transition-colors duration-200">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 pt-8 border-t border-gray-200">
                <button type="submit"
                    class="inline-flex items-center justify-center space-x-3 bg-gradient-to-r from-teal-600 to-teal-700 hover:from-teal-700 hover:to-teal-800 text-white font-semibold py-3.5 px-8 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300 group flex-1">
                    <i class="fas fa-save group-hover:scale-110 transition-transform"></i>
                    <span>Update Care Team</span>
                </button>
                <a href="manage.php"
                    class="inline-flex items-center justify-center space-x-3 bg-gradient-to-r from-gray-600 to-gray-700 hover:from-gray-700 hover:to-gray-800 text-white font-semibold py-3.5 px-8 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300 group flex-1">
                    <i class="fas fa-times group-hover:scale-110 transition-transform"></i>
                    <span>Cancel</span>
                </a>
            </div>
        </form>
    </div>

    <!-- Team Summary -->
    <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-teal-50 rounded-xl p-6 border border-teal-200">
            <div class="flex items-center space-x-3 mb-3">
                <div class="w-10 h-10 bg-teal-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-users text-teal-600"></i>
                </div>
                <h3 class="font-semibold text-teal-800">Team Members</h3>
            </div>
            <p class="text-2xl font-bold text-teal-900"><?= count($teamStaff) ?></p>
            <p class="text-sm text-teal-700 mt-1">Staff members assigned</p>
        </div>

        <div class="bg-blue-50 rounded-xl p-6 border border-blue-200">
            <div class="flex items-center space-x-3 mb-3">
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-user-injured text-blue-600"></i>
                </div>
                <h3 class="font-semibold text-blue-800">Patients</h3>
            </div>
            <p class="text-2xl font-bold text-blue-900"><?= count($teamPatients) ?></p>
            <p class="text-sm text-blue-700 mt-1">Patients under care</p>
        </div>

        <div class="bg-purple-50 rounded-xl p-6 border border-purple-200">
            <div class="flex items-center space-x-3 mb-3">
                <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-calendar text-purple-600"></i>
                </div>
                <h3 class="font-semibold text-purple-800">Team Created</h3>
            </div>
            <p class="text-lg font-bold text-purple-900"><?= date('M d, Y', strtotime($team['created_at'])) ?></p>
            <p class="text-sm text-purple-700 mt-1">Active team</p>
        </div>
    </div>
</div>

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
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const staffSelect = document.getElementById('staffSelect');
        const staffRoles = document.getElementById('staffRoles');

        function updateStaffRoles() {
            const selectedOptions = Array.from(staffSelect.selectedOptions);
            staffRoles.innerHTML = '';

            if (selectedOptions.length === 0) {
                staffRoles.innerHTML = '<p class="text-sm text-gray-500 text-center">Select staff members to assign roles</p>';
                return;
            }

            // Get existing role values
            const existingRoles = {};
            document.querySelectorAll('#staffRoles input[name^="staff_roles"]').forEach(input => {
                const id = input.name.match(/\d+/)[0];
                existingRoles[id] = input.value;
            });

            selectedOptions.forEach(option => {
                const staffId = option.value;
                const staffName = option.text.split(' (')[0]; // Get name without department
                const currentRole = existingRoles[staffId] || '';

                const roleRow = document.createElement('div');
                roleRow.className = 'flex items-center gap-4 staff-role-row';
                roleRow.setAttribute('data-id', staffId);
                roleRow.innerHTML = `
                <div class="flex-1">
                    <label class="block text-sm font-medium text-gray-700 mb-1">${staffName}</label>
                    <input type="text" name="staff_roles[${staffId}]" 
                           value="${currentRole}"
                           placeholder="e.g., Lead Physician, Primary Nurse, Therapist"
                           class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-all duration-200">
                </div>
                <button type="button" onclick="removeStaff('${staffId}')" 
                        class="text-red-500 hover:text-red-700 transition-colors duration-200">
                    <i class="fas fa-times"></i>
                </button>
            `;
                staffRoles.appendChild(roleRow);
            });
        }

        window.removeStaff = function(staffId) {
            const option = staffSelect.querySelector(`option[value="${staffId}"]`);
            if (option) {
                option.selected = false;
                updateStaffRoles();
            }
        };

        staffSelect.addEventListener('change', updateStaffRoles);

    });
</script>

<?php include '../layouts/footer.php'; ?>