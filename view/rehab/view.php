<?php
require_once '../../app/config/config.php';
require_once '../../app/config/database.php';
require_once '../../app/models/Rehabilitation.php';
require_once '../../app/helpers/auth.php';

requireLogin();

$id = $_GET['id'] ?? null;
$rehabModel = new Rehabilitation($pdo);
$session = $rehabModel->find($id);

include '../layouts/header.php';
include '../layouts/sidebar.php';
?>

<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-8">
        <div class="mb-4 md:mb-0">
            <h1 class="text-3xl font-bold text-gray-900">Rehabilitation Session</h1>
            <p class="text-gray-600 mt-2">Comprehensive details and progress tracking</p>
        </div>
        <div class="flex space-x-3">
            <?php if ($role === 'admin'): ?>
                <a href="edit.php?id=<?= htmlspecialchars($id) ?>"
                    class="inline-flex items-center space-x-2 bg-teal-600 hover:bg-teal-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors duration-200 shadow-sm">
                    <i class="fas fa-edit"></i>
                    <span>Edit Session</span>
                </a>
            <?php endif; ?>
            <a href="list.php"
                class="inline-flex items-center space-x-2 bg-gray-600 hover:bg-gray-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors duration-200 shadow-sm">
                <i class="fas fa-arrow-left"></i>
                <span>Back to Sessions</span>
            </a>
        </div>
    </div>

    <?php if ($session): ?>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Content Column -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Session Overview Card -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-5">
                        <div class="flex items-center space-x-4">
                            <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center">
                                <i class="fas fa-heartbeat text-white text-2xl"></i>
                            </div>
                            <div class="flex-1">
                                <h2 class="text-2xl font-bold text-white">Rehabilitation Session</h2>
                                <p class="text-blue-100 mt-1">Session ID: #<?= htmlspecialchars($session['id']) ?></p>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 space-y-6">
                        <!-- Basic Information Grid -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Session Date</label>
                                    <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg border border-gray-200">
                                        <i class="fas fa-calendar-day text-blue-500"></i>
                                        <span class="text-gray-900 font-medium"><?= htmlspecialchars($session['session_date'] ?? 'N/A') ?></span>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Duration</label>
                                    <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg border border-gray-200">
                                        <i class="fas fa-clock text-blue-500"></i>
                                        <span class="text-gray-900 font-medium"><?= htmlspecialchars($session['duration'] ?? '-') ?> minutes</span>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Session Type</label>
                                    <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg border border-gray-200">
                                        <i class="fas fa-tag text-blue-500"></i>
                                        <span class="text-gray-900 capitalize"><?= htmlspecialchars($session['session_type'] ?? 'N/A') ?></span>
                                    </div>
                                </div>
                            </div>

                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Therapy Type</label>
                                    <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg border border-gray-200">
                                        <i class="fas fa-hand-holding-medical text-blue-500"></i>
                                        <span class="text-gray-900"><?= htmlspecialchars($session['therapy_type'] ?? 'N/A') ?></span>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Attendance</label>
                                    <div class="flex items-center space-x-3 p-3 rounded-lg border 
                                        <?= ($session['attendance'] ?? '') === 'present' ? 'bg-green-50 border-green-200' : (($session['attendance'] ?? '') === 'absent' ? 'bg-red-50 border-red-200' : 'bg-gray-50 border-gray-200') ?>">
                                        <i class="fas 
                                            <?= ($session['attendance'] ?? '') === 'present' ? 'fa-check-circle text-green-500' : (($session['attendance'] ?? '') === 'absent' ? 'fa-times-circle text-red-500' : 'fa-question-circle text-gray-400') ?>">
                                        </i>
                                        <span class="font-medium 
                                            <?= ($session['attendance'] ?? '') === 'present' ? 'text-green-700' : (($session['attendance'] ?? '') === 'absent' ? 'text-red-700' : 'text-gray-700') ?> capitalize">
                                            <?= htmlspecialchars($session['attendance'] ?? 'Not recorded') ?>
                                        </span>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Treatment Plan</label>
                                    <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg border border-gray-200">
                                        <i class="fas fa-clipboard-list text-blue-500"></i>
                                        <span class="text-gray-900">Plan #<?= htmlspecialchars($session['treatment_plan_id'] ?? 'N/A') ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Progress Score -->
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-3 flex items-center">
                                <i class="fas fa-chart-line mr-2 text-green-600"></i>
                                Progress Assessment
                            </label>
                            <div class="bg-green-50 rounded-lg p-4 border border-green-200">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-sm font-medium text-gray-700">Progress Score</span>
                                    <span class="text-lg font-bold text-green-700">
                                        <?= htmlspecialchars($session['progress_score'] ?? '0') ?>/10
                                    </span>
                                </div>
                                <?php if ($session['progress_score']): ?>
                                    <div class="w-full bg-gray-200 rounded-full h-3">
                                        <div class="bg-green-600 h-3 rounded-full transition-all duration-500"
                                            style="width: <?= min(100, ($session['progress_score'] / 10) * 100) ?>%"></div>
                                    </div>
                                <?php else: ?>
                                    <div class="w-full bg-gray-200 rounded-full h-3">
                                        <div class="bg-gray-400 h-3 rounded-full" style="width: 0%"></div>
                                    </div>
                                    <p class="text-sm text-gray-500 mt-2">No progress score recorded</p>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Notes Section -->
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-3 flex items-center">
                                <i class="fas fa-sticky-note mr-2 text-yellow-600"></i>
                                Session Notes & Observations
                            </label>
                            <div class="bg-yellow-50 rounded-lg p-4 border border-yellow-200">
                                <p class="text-gray-700 leading-relaxed whitespace-pre-line">
                                    <?= nl2br(htmlspecialchars($session['notes'] ?? 'No notes recorded for this session.')) ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Patient Information Card -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="border-b border-gray-200 px-6 py-4 bg-gray-50">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-user-injured mr-2 text-green-600"></i>
                            Patient Information
                        </h3>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center space-x-4 mb-4">
                            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-user text-green-600 text-xl"></i>
                            </div>
                            <div>
                                <h4 class="text-xl font-bold text-gray-900"><?= htmlspecialchars($session['patient_name'] ?? 'N/A') ?></h4>
                                <p class="text-gray-600">Patient</p>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                            <div class="space-y-2">
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Patient ID:</span>
                                    <span class="font-medium text-gray-900">#<?= htmlspecialchars($session['patient_id'] ?? 'N/A') ?></span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Treatment Plan:</span>
                                    <span class="font-medium text-gray-900">#<?= htmlspecialchars($session['treatment_plan_id'] ?? 'N/A') ?></span>
                                </div>
                            </div>
                            <div class="space-y-2">
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Last Session:</span>
                                    <span class="font-medium text-gray-900"><?= htmlspecialchars($session['session_date'] ?? 'N/A') ?></span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Status:</span>
                                    <span class="font-medium text-green-600">Active</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Staff Information Section -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Therapist Information Card -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                        <div class="border-b border-gray-200 px-6 py-4 bg-gray-50">
                            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                                <i class="fas fa-user-md mr-2 text-blue-600"></i>
                                Therapist Information
                            </h3>
                        </div>
                        <div class="p-6">
                            <div class="flex items-center space-x-4 mb-4">
                                <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-user-md text-blue-600 text-xl"></i>
                                </div>
                                <div>
                                    <h4 class="text-xl font-bold text-gray-900"><?= htmlspecialchars($session['therapist_name'] ?? 'N/A') ?></h4>
                                    <p class="text-gray-600">Primary Therapist</p>
                                </div>
                            </div>
                            <div class="space-y-3 text-sm">
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Staff ID:</span>
                                    <span class="font-medium text-gray-900">#<?= htmlspecialchars($session['therapist_id'] ?? 'N/A') ?></span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Department:</span>
                                    <span class="font-medium text-gray-900">Rehabilitation</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Specialization:</span>
                                    <span class="font-medium text-gray-900"><?= htmlspecialchars($session['therapy_type'] ?? 'Physical Therapy') ?></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Assistant Therapist Information Card -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                        <div class="border-b border-gray-200 px-6 py-4 bg-gray-50">
                            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                                <i class="fas fa-user-nurse mr-2 text-purple-600"></i>
                                Assistant Therapist
                            </h3>
                        </div>
                        <div class="p-6">
                            <?php if (!empty($session['assistant_therapist_name'])): ?>
                                <div class="flex items-center space-x-4 mb-4">
                                    <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center">
                                        <i class="fas fa-user-nurse text-purple-600 text-xl"></i>
                                    </div>
                                    <div>
                                        <h4 class="text-xl font-bold text-gray-900"><?= htmlspecialchars($session['assistant_therapist_name']) ?></h4>
                                        <p class="text-gray-600">Assistant Therapist</p>
                                    </div>
                                </div>
                                <div class="space-y-3 text-sm">
                                    <div class="flex justify-between">
                                        <span class="text-gray-500">Staff ID:</span>
                                        <span class="font-medium text-gray-900">#<?= htmlspecialchars($session['assistant_therapist_id'] ?? 'N/A') ?></span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-500">Department:</span>
                                        <span class="font-medium text-gray-900">Nursing</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-500">Role:</span>
                                        <span class="font-medium text-gray-900">Assistant</span>
                                    </div>
                                </div>
                            <?php else: ?>
                                <div class="text-center py-8">
                                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                        <i class="fas fa-user-slash text-gray-400 text-xl"></i>
                                    </div>
                                    <h4 class="text-lg font-medium text-gray-500 mb-2">No Assistant Assigned</h4>
                                    <p class="text-gray-400 text-sm">This session was conducted without an assistant therapist.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar Column -->
            <div class="space-y-6">
                <!-- Session Quick Stats -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-chart-pie mr-2 text-purple-600"></i>
                        Session Summary
                    </h3>
                    <div class="space-y-4">
                        <div class="flex justify-between items-center p-3 bg-blue-50 rounded-lg">
                            <div class="flex items-center">
                                <i class="fas fa-clock text-blue-600 mr-3"></i>
                                <span class="text-sm font-medium text-gray-700">Duration</span>
                            </div>
                            <span class="bg-blue-600 text-white text-sm font-bold px-2 py-1 rounded-full">
                                <?= htmlspecialchars($session['duration'] ?? '0') ?>m
                            </span>
                        </div>
                        <div class="flex justify-between items-center p-3 bg-green-50 rounded-lg">
                            <div class="flex items-center">
                                <i class="fas fa-chart-line text-green-600 mr-3"></i>
                                <span class="text-sm font-medium text-gray-700">Progress</span>
                            </div>
                            <span class="bg-green-600 text-white text-sm font-bold px-2 py-1 rounded-full">
                                <?= htmlspecialchars($session['progress_score'] ?? '0') ?>/10
                            </span>
                        </div>
                        <div class="flex justify-between items-center p-3 bg-orange-50 rounded-lg">
                            <div class="flex items-center">
                                <i class="fas fa-calendar-check text-orange-600 mr-3"></i>
                                <span class="text-sm font-medium text-gray-700">Attendance</span>
                            </div>
                            <span class="bg-orange-600 text-white text-sm font-bold px-2 py-1 rounded-full capitalize">
                                <?= htmlspecialchars($session['attendance'] ?? 'unknown') ?>
                            </span>
                        </div>
                        <div class="flex justify-between items-center p-3 bg-purple-50 rounded-lg">
                            <div class="flex items-center">
                                <i class="fas fa-users text-purple-600 mr-3"></i>
                                <span class="text-sm font-medium text-gray-700">Staff Count</span>
                            </div>
                            <span class="bg-purple-600 text-white text-sm font-bold px-2 py-1 rounded-full">
                                <?= !empty($session['assistant_therapist_name']) ? '2' : '1' ?>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-bolt mr-2 text-teal-600"></i>
                        Quick Actions
                    </h3>
                    <div class="space-y-3">
                        <!-- Export Button -->
                        <button onclick="exportRehabData()" class="w-full flex items-center space-x-3 p-3 bg-blue-50 hover:bg-blue-100 rounded-lg transition-colors duration-200 border border-blue-100 cursor-pointer">
                            <i class="fas fa-file-export text-blue-600"></i>
                            <span class="text-blue-700 font-medium">Export Data</span>
                        </button>

                        <!-- Refresh Button -->
                        <button onclick="refreshPage()" class="w-full flex items-center space-x-3 p-3 bg-green-50 hover:bg-green-100 rounded-lg transition-colors duration-200 border border-green-100 cursor-pointer">
                            <i class="fas fa-sync-alt text-green-600"></i>
                            <span class="text-green-700 font-medium">Refresh Page</span>
                        </button>

                        <!-- Print Button -->
                        <button onclick="printRehabDetails()" class="w-full flex items-center space-x-3 p-3 bg-purple-50 hover:bg-purple-100 rounded-lg transition-colors duration-200 border border-purple-100 cursor-pointer">
                            <i class="fas fa-print text-purple-600"></i>
                            <span class="text-purple-700 font-medium">Print Details</span>
                        </button>
                    </div>
                </div>

                <!-- Session Metadata -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-info-circle mr-2 text-gray-600"></i>
                        Session Details
                    </h3>
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-500">Session ID:</span>
                            <span class="font-medium text-gray-900">#<?= htmlspecialchars($session['id']) ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Created:</span>
                            <span class="font-medium text-gray-900"><?= date('M j, Y', strtotime($session['created_at'] ?? 'now')) ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Last Updated:</span>
                            <span class="font-medium text-gray-900"><?= date('M j, Y', strtotime($session['updated_at'] ?? 'now')) ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Therapy Type:</span>
                            <span class="font-medium text-gray-900"><?= htmlspecialchars($session['therapy_type'] ?? 'N/A') ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Session Type:</span>
                            <span class="font-medium text-gray-900 capitalize"><?= htmlspecialchars($session['session_type'] ?? 'N/A') ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <!-- Session Not Found -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8 text-center">
            <i class="fas fa-exclamation-triangle text-yellow-500 text-6xl mb-4"></i>
            <h3 class="text-xl font-semibold text-gray-900 mb-2">Session Not Found</h3>
            <p class="text-gray-600 mb-6">The rehabilitation session you're trying to view does not exist or has been removed.</p>
            <a href="list.php"
                class="inline-flex items-center space-x-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors duration-200 shadow-sm">
                <i class="fas fa-arrow-left"></i>
                <span>Back to Sessions</span>
            </a>
        </div>
    <?php endif; ?>
</div>

<script>
    // Function to export rehabilitation session data
    function exportRehabData() {
        // Show loading state
        const exportBtn = event.target.closest('button');
        const originalHtml = exportBtn.innerHTML;
        exportBtn.innerHTML = '<i class="fas fa-spinner fa-spin text-blue-600"></i><span class="text-blue-700 font-medium">Exporting...</span>';
        exportBtn.disabled = true;

        // Simulate export process (replace with actual export logic)
        setTimeout(() => {
            // Create a comprehensive CSV export
            const sessionId = "<?= $session['id'] ?>";
            const patientName = "<?= addslashes($session['patient_name'] ?? 'Unknown Patient') ?>";
            const therapistName = "<?= addslashes($session['therapist_name'] ?? 'Unknown Therapist') ?>";
            const assistantName = "<?= addslashes($session['assistant_therapist_name'] ?? 'No Assistant') ?>";

            // Create CSV content
            const csvContent = [
                ['Session ID', 'Patient Name', 'Therapist Name', 'Assistant Therapist', 'Session Date', 'Duration', 'Therapy Type', 'Session Type', 'Attendance', 'Progress Score', 'Treatment Plan ID'],
                [
                    sessionId,
                    patientName,
                    therapistName,
                    assistantName,
                    "<?= $session['session_date'] ?? 'N/A' ?>",
                    "<?= $session['duration'] ?? '0' ?>",
                    "<?= $session['therapy_type'] ?? 'N/A' ?>",
                    "<?= $session['session_type'] ?? 'N/A' ?>",
                    "<?= $session['attendance'] ?? 'unknown' ?>",
                    "<?= $session['progress_score'] ?? '0' ?>",
                    "<?= $session['treatment_plan_id'] ?? 'N/A' ?>"
                ],
                [],
                ['Patient Information', ''],
                ['Patient ID', "<?= $session['patient_id'] ?? 'N/A' ?>"],
                ['Patient Name', patientName],
                [],
                ['Staff Information', ''],
                ['Therapist ID', "<?= $session['therapist_id'] ?? 'N/A' ?>"],
                ['Therapist Name', therapistName],
                ['Assistant Therapist ID', "<?= $session['assistant_therapist_id'] ?? 'N/A' ?>"],
                ['Assistant Therapist Name', assistantName],
                ['Specialization', "<?= $session['therapy_type'] ?? 'Physical Therapy' ?>"],
                [],
                ['Session Notes', ''],
                ['Notes', "<?= addslashes($session['notes'] ?? 'No notes recorded') ?>"],
                [],
                ['Metadata', ''],
                ['Created', "<?= date('Y-m-d H:i', strtotime($session['created_at'] ?? 'now')) ?>"],
                ['Updated', "<?= date('Y-m-d H:i', strtotime($session['updated_at'] ?? 'now')) ?>"]
            ].map(row => row.join(',')).join('\n');

            // Create and download file
            const blob = new Blob([csvContent], {
                type: 'text/csv'
            });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `rehab_session_${sessionId}_${patientName.replace(/\s+/g, '_')}.csv`;
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            window.URL.revokeObjectURL(url);

            // Reset button
            exportBtn.innerHTML = originalHtml;
            exportBtn.disabled = false;

            // Show success message
            showNotification('Rehabilitation session data exported successfully!', 'success');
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

    // Function to print rehabilitation session details
    function printRehabDetails() {
        const printBtn = event.target.closest('button');
        const originalHtml = printBtn.innerHTML;
        printBtn.innerHTML = '<i class="fas fa-spinner fa-spin text-purple-600"></i><span class="text-purple-700 font-medium">Preparing...</span>';
        printBtn.disabled = true;

        setTimeout(() => {
            // Create print-friendly version
            const printContent = document.createElement('div');
            printContent.innerHTML = `
            <div style="font-family: Arial, sans-serif; padding: 20px;">
                <h1 style="color: #1f2937; border-bottom: 2px solid #2563eb; padding-bottom: 10px; text-align: center;">
                    Rehabilitation Session Details - #<?= $session['id'] ?>
                </h1>
                
                <div style="margin-top: 20px;">
                    <h2 style="color: #374151; background: #f3f4f6; padding: 10px; border-left: 4px solid #2563eb;">
                        Session Information
                    </h2>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-top: 15px;">
                        <div>
                            <p><strong>Session Date:</strong> <?= $session['session_date'] ?? 'N/A' ?></p>
                            <p><strong>Duration:</strong> <?= $session['duration'] ?? '0' ?> minutes</p>
                            <p><strong>Therapy Type:</strong> <?= $session['therapy_type'] ?? 'N/A' ?></p>
                            <p><strong>Session Type:</strong> <?= ucfirst($session['session_type'] ?? 'N/A') ?></p>
                        </div>
                        <div>
                            <p><strong>Attendance:</strong> <?= ucfirst($session['attendance'] ?? 'unknown') ?></p>
                            <p><strong>Progress Score:</strong> <?= $session['progress_score'] ?? '0' ?>/10</p>
                            <p><strong>Treatment Plan:</strong> #<?= $session['treatment_plan_id'] ?? 'N/A' ?></p>
                        </div>
                    </div>
                </div>

                <div style="margin-top: 25px;">
                    <h2 style="color: #374151; background: #f3f4f6; padding: 10px; border-left: 4px solid #10b981;">
                        Patient Information
                    </h2>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-top: 15px;">
                        <div>
                            <p><strong>Patient Name:</strong> <?= addslashes($session['patient_name'] ?? 'N/A') ?></p>
                            <p><strong>Patient ID:</strong> #<?= $session['patient_id'] ?? 'N/A' ?></p>
                        </div>
                        <div>
                            <p><strong>Status:</strong> Active</p>
                            <p><strong>Last Session:</strong> <?= $session['session_date'] ?? 'N/A' ?></p>
                        </div>
                    </div>
                </div>

                <div style="margin-top: 25px;">
                    <h2 style="color: #374151; background: #f3f4f6; padding: 10px; border-left: 4px solid #3b82f6;">
                        Staff Information
                    </h2>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-top: 15px;">
                        <div>
                            <h3 style="color: #1e40af; margin-bottom: 10px;">Primary Therapist</h3>
                            <p><strong>Name:</strong> <?= addslashes($session['therapist_name'] ?? 'N/A') ?></p>
                            <p><strong>Therapist ID:</strong> #<?= $session['therapist_id'] ?? 'N/A' ?></p>
                            <p><strong>Specialization:</strong> <?= $session['therapy_type'] ?? 'Physical Therapy' ?></p>
                        </div>
                        <div>
                            <h3 style="color: #7e22ce; margin-bottom: 10px;">Assistant Therapist</h3>
                            <?php if (!empty($session['assistant_therapist_name'])): ?>
                                <p><strong>Name:</strong> <?= addslashes($session['assistant_therapist_name']) ?></p>
                                <p><strong>Staff ID:</strong> #<?= $session['assistant_therapist_id'] ?? 'N/A' ?></p>
                                <p><strong>Department:</strong> Nursing</p>
                            <?php else: ?>
                                <p><em>No assistant therapist assigned</em></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <?php if (!empty($session['notes'])): ?>
                <div style="margin-top: 25px;">
                    <h2 style="color: #374151; background: #f3f4f6; padding: 10px; border-left: 4px solid #f59e0b;">
                        Session Notes & Observations
                    </h2>
                    <div style="margin-top: 10px; padding: 15px; background: #fffbeb; border: 1px solid #fcd34d; border-radius: 8px;">
                        <p style="white-space: pre-line; line-height: 1.6;"><?= nl2br(addslashes($session['notes'])) ?></p>
                    </div>
                </div>
                <?php endif; ?>

                <div style="margin-top: 30px; font-size: 12px; color: #6b7280; border-top: 1px solid #e5e7eb; padding-top: 15px;">
                    <p>Printed on: ${new Date().toLocaleString()}</p>
                    <p>Session ID: #<?= $session['id'] ?></p>
                    <p>Generated by: <?= addslashes($session['therapist_name'] ?? 'System') ?></p>
                </div>
            </div>
        `;

            const printWindow = window.open('', '_blank');
            printWindow.document.write(`
            <html>
                <head>
                    <title>Rehabilitation Session - #<?= $session['id'] ?></title>
                    <style>
                        @media print {
                            body { margin: 1cm; font-family: Arial, sans-serif; }
                            @page { margin: 1cm; }
                            h1 { color: #1f2937; font-size: 24px; }
                            h2 { color: #374151; font-size: 18px; margin-top: 20px; }
                            h3 { color: #374151; font-size: 16px; margin-top: 15px; }
                            p { margin: 8px 0; }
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