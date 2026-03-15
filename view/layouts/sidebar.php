<?php
$role = $user['role'];
$currentPath = $_SERVER['REQUEST_URI'];

/**
 * Check if a sidebar link is active based on its folder or path.
 * Prevents conflicts (e.g., /patients/list.php vs /staffs/list.php).
 */
function isActive($targetPath, $allowSubpages = true)
{
    $currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $targetPath = parse_url($targetPath, PHP_URL_PATH);

    // Normalize relative paths
    $currentPath = preg_replace('#^.*?/view/#', '', $currentPath);
    $targetPath = preg_replace('#^.*?/view/#', '', $targetPath);

    // Check if current path matches target folder or file
    if ($allowSubpages) {
        return str_starts_with($currentPath, dirname($targetPath));
    }

    return $currentPath === $targetPath;
}

/**
 * Return CSS classes for active or inactive menu links.
 */
function activeClass($targetPath, $allowSubpages = true)
{
    return isActive($targetPath, $allowSubpages)
        ? 'bg-primary-50 text-primary-600 font-semibold border-r-2 border-primary-600'
        : 'text-gray-700 hover:bg-primary-50 hover:text-primary-600';
}
?>

<!-- Mobile Overlay -->
<div id="mobileOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-30 md:hidden hidden"></div>

<!-- Sidebar -->
<aside id="sidebar" class="sidebar-transition mobile-menu-closed fixed md:relative inset-y-0 left-0 z-40 w-64 bg-white shadow-xl border-r border-gray-200 flex-shrink-0">
    <div class="flex flex-col h-full">
        <!-- Sidebar Header -->
        <div class="p-6 border-b border-gray-100 flex-shrink-0">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-gradient-to-r from-primary-600 to-primary-700 rounded-lg flex items-center justify-center">
                    <i class="fas fa-user-circle text-white"></i>
                </div>
                <div>
                    <h2 class="text-lg font-semibold text-gray-800"><?= htmlspecialchars($user['username']) ?></h2>
                    <p class="text-sm text-gray-500 capitalize"><?= htmlspecialchars($role) ?></p>
                </div>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 p-4 overflow-y-auto">
            <ul class="space-y-1">

                <!-- ===================== ADMIN ===================== -->
                <?php if ($role === 'admin'): ?>
                    <li><a href="<?= BASE_URL ?>dashboard/dashboard.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors <?= activeClass('dashboard/dashboard.php', false) ?>"><i class="fas fa-tachometer-alt w-5"></i><span>Dashboard</span></a></li>
                    <li><a href="<?= BASE_URL ?>user/users.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors <?= activeClass('user/users.php') ?>"><i class="fas fa-users w-5"></i><span>Users</span></a></li>
                    <li><a href="<?= BASE_URL ?>patients/list.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors <?= activeClass('patients/list.php') ?>"><i class="fas fa-procedures w-5"></i><span>Patients</span></a></li>
                    <li><a href="<?= BASE_URL ?>staffs/list.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors <?= activeClass('staffs/list.php') ?>"><i class="fas fa-users-cog w-5"></i><span>Staffs</span></a></li>
                    <li><a href="<?= BASE_URL ?>care_teams/manage.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors <?= activeClass('care_teams/manage.php') ?>"><i class="fas fa-users w-5"></i><span>Care Teams</span></a></li>
                    <li><a href="<?= BASE_URL ?>treatment_plans/list.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors <?= activeClass('treatment_plans/list.php') ?>"><i class="fas fa-notes-medical w-5"></i><span>Treatment Plans</span></a></li>
                    <li><a href="<?= BASE_URL ?>appointments/manage.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors <?= activeClass('appointments/manage.php') ?>"><i class="fas fa-calendar-check w-5"></i><span>Appointments</span></a></li>
                    <li><a href="<?= BASE_URL ?>rehab/list.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors <?= activeClass('rehab/list.php') ?>"><i class="fas fa-dumbbell w-5"></i><span>Rehab Sessions</span></a></li>
                    <li><a href="<?= BASE_URL ?>assessments/list.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors <?= activeClass('assessments/list.php') ?>"><i class="fas fa-clipboard-check w-5"></i><span>Assessments</span></a></li>
                    <li><a href="<?= BASE_URL ?>prescriptions/list.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors <?= activeClass('prescriptions/list.php') ?>"><i class="fas fa-prescription w-5"></i><span>Prescriptions</span></a></li>
                    <li><a href="<?= BASE_URL ?>lab_tests/list.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors <?= activeClass('lab_tests/list.php') ?>"><i class="fas fa-vials w-5"></i><span>Lab Tests</span></a></li>
                    <li><a href="<?= BASE_URL ?>pharmacy/list.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors <?= activeClass('pharmacy/list.php') ?>"><i class="fas fa-pills w-5"></i><span>Pharmacy</span></a></li>
                    <li><a href="<?= BASE_URL ?>billing/list.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors <?= activeClass('billing/list.php') ?>"><i class="fas fa-file-invoice-dollar w-5"></i><span>Billing</span></a></li>
                    <li><a href="<?= BASE_URL ?>support_contacts/list.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors <?= activeClass('support_contacts/list.php') ?>"><i class="fas fa-headset w-5"></i><span>Support Contacts</span></a></li>
                    <li><a href="<?= BASE_URL ?>dashboard/audit_logs.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors <?= activeClass('dashboard/audit_logs.php', false) ?>"><i class="fas fa-clipboard-list w-5"></i><span>Audit Logs</span></a></li>
                    <li><a href="<?= BASE_URL ?>reports/analytics.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors <?= activeClass('reports/analytics.php', false) ?>"><i class="fas fa-chart-line w-5"></i><span>Reports</span></a></li>
                    <!-- Add this to your sidebar navigation -->
<li class="mb-2">
    <a href="<?= BASE_URL ?>consultations/manage.php" 
       class="flex items-center space-x-3 px-4 py-3 text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 rounded-xl transition-colors duration-200 <?= basename($_SERVER['PHP_SELF']) == 'manage.php' && basename(dirname($_SERVER['PHP_SELF'])) == 'consultations' ? 'bg-indigo-50 text-indigo-600' : '' ?>">
        <i class="fas fa-comments w-5"></i>
        <span>Consultations</span>
    </a>
</li>
                    <li><a href="<?= BASE_URL ?>profile/profile.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors <?= activeClass('profile/profile.php', false) ?>"><i class="fas fa-user w-5"></i><span>Profile</span></a></li>
                <?php endif; ?>

                <!-- ===================== DOCTOR ===================== -->
                <?php if ($role === 'doctor'): ?>
                    <li><a href="<?= BASE_URL ?>appointments/manage.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors <?= activeClass('appointments/manage.php') ?>"><i class="fas fa-calendar-check w-5"></i><span>My Appointments</span></a></li>
                    <li><a href="<?= BASE_URL ?>treatment_plans/list.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors <?= activeClass('treatment_plans/list.php') ?>"><i class="fas fa-notes-medical w-5"></i><span>Treatment Plans</span></a></li>
                    <li><a href="<?= BASE_URL ?>care_teams/manage.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors <?= activeClass('care_teams/manage.php') ?>"><i class="fas fa-users w-5"></i><span>Care Teams</span></a></li>
                    <li><a href="<?= BASE_URL ?>prescriptions/list.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors <?= activeClass('prescriptions/list.php') ?>"><i class="fas fa-prescription w-5"></i><span>Prescriptions</span></a></li>
                    <li><a href="<?= BASE_URL ?>support_contacts/list.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors <?= activeClass('support_contacts/list.php') ?>"><i class="fas fa-headset w-5"></i><span>Support Contacts</span></a></li>
                    <li><a href="<?= BASE_URL ?>profile/profile.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors <?= activeClass('profile/profile.php', false) ?>"><i class="fas fa-user w-5"></i><span>Profile</span></a></li>
                <?php endif; ?>

                <!-- ===================== NURSE ===================== -->
                <?php if ($role === 'nurse'): ?>
                    <li><a href="<?= BASE_URL ?>patients/list.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors <?= activeClass('patients/list.php') ?>"><i class="fas fa-procedures w-5"></i><span>Patient Records</span></a></li>
                    <li><a href="<?= BASE_URL ?>rehab/list.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors <?= activeClass('rehab/assist.php') ?>"><i class="fas fa-hand-holding-medical w-5"></i><span>Assist Rehab</span></a></li>
                    <li><a href="<?= BASE_URL ?>care_teams/manage.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors <?= activeClass('care_teams/manage.php') ?>"><i class="fas fa-users w-5"></i><span>Care Teams</span></a></li>
                    <li><a href="<?= BASE_URL ?>treatment_plans/list.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors <?= activeClass('treatment_plans/list.php') ?>"><i class="fas fa-notes-medical w-5"></i><span>Treatment Plans</span></a></li>
                    <!-- <li><a href="<?= BASE_URL ?>assessments/list.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors <?= activeClass('assessments/list.php') ?>"><i class="fas fa-clipboard-check w-5"></i><span>Assessments</span></a></li> -->
                    <li><a href="<?= BASE_URL ?>support_contacts/list.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors <?= activeClass('support_contacts/list.php') ?>"><i class="fas fa-headset w-5"></i><span>Support Contacts</span></a></li>
                    <li><a href="<?= BASE_URL ?>profile/profile.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors <?= activeClass('profile/profile.php', false) ?>"><i class="fas fa-user w-5"></i><span>Profile</span></a></li>
                <?php endif; ?>

                <!-- ===================== THERAPIST ===================== -->
                <?php if ($role === 'therapist'): ?>
                    <li><a href="<?= BASE_URL ?>rehab/list.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors <?= activeClass('rehab/sessions.php') ?>"><i class="fas fa-dumbbell w-5"></i><span>Therapy Sessions</span></a></li>
                    <li><a href="<?= BASE_URL ?>care_teams/manage.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors <?= activeClass('care_teams/manage.php') ?>"><i class="fas fa-users w-5"></i><span>Care Teams</span></a></li>
                    <li><a href="<?= BASE_URL ?>treatment_plans/list.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors <?= activeClass('treatment_plans/list.php') ?>"><i class="fas fa-notes-medical w-5"></i><span>Treatment Plans</span></a></li>
                    <li><a href="<?= BASE_URL ?>patients/list.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors <?= activeClass('patients/progress.php') ?>"><i class="fas fa-chart-line w-5"></i><span>Patient Progress</span></a></li>
                    <li><a href="<?= BASE_URL ?>assessments/list.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors <?= activeClass('assessments/list.php') ?>"><i class="fas fa-clipboard-check w-5"></i><span>Assessments</span></a></li>
                    <li><a href="<?= BASE_URL ?>support_contacts/list.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors <?= activeClass('support_contacts/list.php') ?>"><i class="fas fa-headset w-5"></i><span>Support Contacts</span></a></li>
                    <li><a href="<?= BASE_URL ?>profile/profile.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors <?= activeClass('profile/profile.php', false) ?>"><i class="fas fa-user w-5"></i><span>Profile</span></a></li>
                <?php endif; ?>

                <!-- ===================== LAB TECHNICIAN ===================== -->
                <?php if ($role === 'lab_technician'): ?>
                    <li><a href="<?= BASE_URL ?>lab_tests/list.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors <?= activeClass('lab_tests/list.php') ?>"><i class="fas fa-vials w-5"></i><span>Lab Tests</span></a></li>
                    <li><a href="<?= BASE_URL ?>profile/profile.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors <?= activeClass('profile/profile.php', false) ?>"><i class="fas fa-user w-5"></i><span>Profile</span></a></li>
                <?php endif; ?>

                <!-- ===================== PHARMACIST ===================== -->
                <?php if ($role === 'pharmacist'): ?>
                    <li><a href="<?= BASE_URL ?>pharmacy/list.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors <?= activeClass('pharmacy/inventory.php') ?>"><i class="fas fa-warehouse w-5"></i><span>Inventory</span></a></li>
                    <li><a href="<?= BASE_URL ?>prescriptions/list.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors <?= activeClass('prescriptions/list.php') ?>"><i class="fas fa-prescription w-5"></i><span>Prescriptions</span></a></li>
                    <li><a href="<?= BASE_URL ?>profile/profile.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors <?= activeClass('profile/profile.php', false) ?>"><i class="fas fa-user w-5"></i><span>Profile</span></a></li>
                <?php endif; ?>

                <!-- ===================== ACCOUNTANT ===================== -->
                <?php if ($role === 'accountant'): ?>
                    <li><a href="<?= BASE_URL ?>billing/list.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors <?= activeClass('billing/list.php') ?>"><i class="fas fa-file-invoice-dollar w-5"></i><span>Manage Bills</span></a></li>
                    <li><a href="<?= BASE_URL ?>profile/profile.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors <?= activeClass('profile/profile.php', false) ?>"><i class="fas fa-user w-5"></i><span>Profile</span></a></li>
                <?php endif; ?>

                <!-- ===================== PATIENT ===================== -->
                <?php if ($role === 'patient'): ?>
                    <li><a href="<?= BASE_URL ?>appointments/manage.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors <?= activeClass('appointments/manage.php') ?>"><i class="fas fa-calendar-plus w-5"></i><span>Book Appointment</span></a></li>
                    <li><a href="<?= BASE_URL ?>rehab/list.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors <?= activeClass('rehab/list.php') ?>"><i class="fas fa-chart-line w-5"></i><span>My Rehab Progress</span></a></li>
                    <li><a href="<?= BASE_URL ?>treatment_plans/list.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors <?= activeClass('treatment_plans/list.php') ?>"><i class="fas fa-notes-medical w-5"></i><span>Treatment Plans</span></a></li>
                    <li><a href="<?= BASE_URL ?>billing/list.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors <?= activeClass('billing/list.php') ?>"><i class="fas fa-file-invoice-dollar w-5"></i><span>Billing</span></a></li>
                    <li><a href="<?= BASE_URL ?>assessments/list.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors <?= activeClass('assessments/list.php') ?>"><i class="fas fa-clipboard-check w-5"></i><span>Assessments</span></a></li>
                    <li><a href="<?= BASE_URL ?>prescriptions/list.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors <?= activeClass('prescriptions/list.php') ?>"><i class="fas fa-prescription w-5"></i><span>Prescriptions</span></a></li>
                    <li><a href="<?= BASE_URL ?>lab_tests/list.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors <?= activeClass('lab_tests/list.php') ?>"><i class="fas fa-vials w-5"></i><span>Lab Tests</span></a></li>
                    <li><a href="<?= BASE_URL ?>profile/profile.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors <?= activeClass('profile/profile.php', false) ?>"><i class="fas fa-user w-5"></i><span>Profile</span></a></li>
                <?php endif; ?>

            </ul>
        </nav>

        <!-- Sidebar Footer -->
        <div class="p-4 border-t border-gray-100 flex-shrink-0">
            <div class="bg-primary-50 rounded-lg p-3">
                <p class="text-xs text-primary-700 font-medium">Need help?</p>
                <p class="text-xs text-primary-600">Contact Admin</p>
            </div>
        </div>
    </div>
</aside>

<!-- Main Content -->
<div class="main-content-scrollable">
    <div class="p-4 md:p-6 bg-gray-50 min-h-full">
        <div class="max-w-7xl mx-auto w-full">
