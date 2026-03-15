<?php
require_once '../../app/config/config.php';
require_once '../../app/config/database.php';
require_once '../../app/models/Assessment.php';
require_once '../../app/helpers/auth.php';
requireLogin();

$assessmentModel = new Assessment($pdo);
$id = $_GET['id'] ?? null;
$assessment = $assessmentModel->find($id);

include '../layouts/header.php';
include '../layouts/sidebar.php';
?>

<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-8">
        <div class="mb-4 md:mb-0">
            <h1 class="text-3xl font-bold text-gray-900">Assessment Details</h1>
            <p class="text-gray-600 mt-2">Comprehensive psychological assessment results and analysis</p>
        </div>
        <div class="flex space-x-3">
            <!-- <button onclick="exportAssessmentData()"
                class="inline-flex items-center space-x-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors duration-200 shadow-sm">
                <i class="fas fa-file-export"></i>
                <span>Export Data</span>
            </button>
            <button onclick="refreshPage()"
                class="inline-flex items-center space-x-2 bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors duration-200 shadow-sm">
                <i class="fas fa-sync-alt"></i>
                <span>Refresh</span>
            </button>
            <button onclick="printAssessmentDetails()"
                class="inline-flex items-center space-x-2 bg-purple-600 hover:bg-purple-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors duration-200 shadow-sm">
                <i class="fas fa-print"></i>
                <span>Print</span>
            </button> -->
            <?php if ($role === 'admin'): ?>
                <a href="edit.php?id=<?= htmlspecialchars($id) ?>"
                    class="inline-flex items-center space-x-2 bg-teal-600 hover:bg-teal-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors duration-200 shadow-sm">
                    <i class="fas fa-edit"></i>
                    <span>Edit Assessment</span>
                </a>
            <?php endif; ?>
            <a href="list.php"
                class="inline-flex items-center space-x-2 bg-gray-600 hover:bg-gray-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors duration-200 shadow-sm">
                <i class="fas fa-arrow-left"></i>
                <span>Back to List</span>
            </a>
        </div>
    </div>

    <?php if ($assessment): ?>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Content Column -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Assessment Overview Card -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="bg-gradient-to-r from-purple-600 to-purple-700 px-6 py-5">
                        <div class="flex items-center space-x-4">
                            <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center">
                                <i class="fas fa-clipboard-check text-white text-2xl"></i>
                            </div>
                            <div class="flex-1">
                                <h2 class="text-2xl font-bold text-white"><?= htmlspecialchars($assessment['assessment_type']) ?> Assessment</h2>
                                <p class="text-purple-100 mt-1">Comprehensive Psychological Evaluation</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 space-y-6">
                        <!-- Score and Rating Section -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-500 mb-3 flex items-center">
                                    <i class="fas fa-chart-bar mr-2 text-blue-600"></i>
                                    Assessment Score
                                </label>
                                <div class="bg-blue-50 rounded-lg p-4 border border-blue-200">
                                    <div class="text-center">
                                        <div class="text-4xl font-bold text-blue-700 mb-2">
                                            <?= htmlspecialchars($assessment['score']) ?>
                                        </div>
                                        <div class="text-sm text-blue-600 font-medium">
                                            Raw Score
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-500 mb-3 flex items-center">
                                    <i class="fas fa-tachometer-alt mr-2 text-green-600"></i>
                                    Performance Rating
                                </label>
                                <div class="bg-green-50 rounded-lg p-4 border border-green-200">
                                    <div class="text-center">
                                        <div class="text-2xl font-bold text-green-700 mb-2 capitalize">
                                            <?php
                                            $score = intval($assessment['score']);
                                            if ($score >= 90) echo 'Excellent';
                                            elseif ($score >= 75) echo 'Good';
                                            elseif ($score >= 60) echo 'Average';
                                            elseif ($score >= 40) echo 'Below Average';
                                            else echo 'Poor';
                                            ?>
                                        </div>
                                        <div class="text-sm text-green-600">
                                            Performance Level
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Assessment Details Grid -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Assessment Type</label>
                                    <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg border border-gray-200">
                                        <i class="fas fa-clipboard-list text-purple-500"></i>
                                        <span class="text-gray-900 font-medium"><?= htmlspecialchars($assessment['assessment_type']) ?></span>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Assessment Date</label>
                                    <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg border border-gray-200">
                                        <i class="fas fa-calendar-day text-purple-500"></i>
                                        <span class="text-gray-900"><?= htmlspecialchars($assessment['assessed_on']) ?></span>
                                    </div>
                                </div>
                            </div>

                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Assessment ID</label>
                                    <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg border border-gray-200">
                                        <i class="fas fa-hashtag text-purple-500"></i>
                                        <span class="text-gray-900 font-mono">#<?= htmlspecialchars($assessment['id']) ?></span>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Status</label>
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                        <i class="fas fa-check-circle mr-1 text-xs"></i>
                                        Completed
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Remarks Section -->
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-3 flex items-center">
                                <i class="fas fa-sticky-note mr-2 text-yellow-600"></i>
                                Clinical Remarks & Observations
                            </label>
                            <div class="bg-yellow-50 rounded-lg p-4 border border-yellow-200">
                                <p class="text-gray-700 leading-relaxed whitespace-pre-line">
                                    <?= nl2br(htmlspecialchars($assessment['remarks'] ?: 'No specific remarks provided for this assessment.')) ?>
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
                                <h4 class="text-xl font-bold text-gray-900"><?= htmlspecialchars($assessment['patient_name']) ?></h4>
                                <p class="text-gray-600">Assessment Participant</p>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                            <div class="space-y-2">
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Patient ID:</span>
                                    <span class="font-medium text-gray-900">#<?= htmlspecialchars($assessment['patient_id'] ?? 'N/A') ?></span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Age:</span>
                                    <span class="font-medium text-gray-900"><?= htmlspecialchars($assessment['patient_age'] ?? 'N/A') ?></span>
                                </div>
                            </div>
                            <div class="space-y-2">
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Gender:</span>
                                    <span class="font-medium text-gray-900 capitalize"><?= htmlspecialchars($assessment['patient_gender'] ?? 'N/A') ?></span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Last Assessment:</span>
                                    <span class="font-medium text-gray-900"><?= htmlspecialchars($assessment['assessed_on']) ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Assessor Information Card -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="border-b border-gray-200 px-6 py-4 bg-gray-50">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-user-md mr-2 text-blue-600"></i>
                            Assessor Information
                        </h3>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center space-x-4 mb-4">
                            <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-user-md text-blue-600 text-xl"></i>
                            </div>
                            <div>
                                <h4 class="text-xl font-bold text-gray-900"><?= htmlspecialchars($assessment['staff_name'] ?? 'Unassigned') ?></h4>
                                <p class="text-gray-600">Qualified Assessor</p>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                            <div class="space-y-2">
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Staff ID:</span>
                                    <span class="font-medium text-gray-900">#<?= htmlspecialchars($assessment['staff_id'] ?? 'N/A') ?></span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Department:</span>
                                    <span class="font-medium text-gray-900">Psychology</span>
                                </div>
                            </div>
                            <div class="space-y-2">
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Role:</span>
                                    <span class="font-medium text-gray-900">Clinical Psychologist</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Assessments Today:</span>
                                    <span class="font-medium text-gray-900">2</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar Column -->
            <div class="space-y-6">
                <!-- Assessment Quick Stats -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-chart-pie mr-2 text-purple-600"></i>
                        Assessment Summary
                    </h3>
                    <div class="space-y-4">
                        <div class="flex justify-between items-center p-3 bg-purple-50 rounded-lg">
                            <div class="flex items-center">
                                <i class="fas fa-chart-bar text-purple-600 mr-3"></i>
                                <span class="text-sm font-medium text-gray-700">Raw Score</span>
                            </div>
                            <span class="bg-purple-600 text-white text-sm font-bold px-2 py-1 rounded-full">
                                <?= htmlspecialchars($assessment['score']) ?>
                            </span>
                        </div>
                        <div class="flex justify-between items-center p-3 bg-blue-50 rounded-lg">
                            <div class="flex items-center">
                                <i class="fas fa-tachometer-alt text-blue-600 mr-3"></i>
                                <span class="text-sm font-medium text-gray-700">Performance</span>
                            </div>
                            <span class="bg-blue-600 text-white text-sm font-bold px-2 py-1 rounded-full capitalize">
                                <?php
                                $score = intval($assessment['score']);
                                if ($score >= 90) echo 'Excellent';
                                elseif ($score >= 75) echo 'Good';
                                elseif ($score >= 60) echo 'Average';
                                elseif ($score >= 40) echo 'Below Avg';
                                else echo 'Poor';
                                ?>
                            </span>
                        </div>
                        <div class="flex justify-between items-center p-3 bg-green-50 rounded-lg">
                            <div class="flex items-center">
                                <i class="fas fa-calendar-check text-green-600 mr-3"></i>
                                <span class="text-sm font-medium text-gray-700">Status</span>
                            </div>
                            <span class="bg-green-600 text-white text-sm font-bold px-2 py-1 rounded-full">
                                Completed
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
                        <button onclick="exportAssessmentData()" class="w-full flex items-center space-x-3 p-3 bg-blue-50 hover:bg-blue-100 rounded-lg transition-colors duration-200 border border-blue-100 cursor-pointer">
                            <i class="fas fa-file-export text-blue-600"></i>
                            <span class="text-blue-700 font-medium">Export Data</span>
                        </button>

                        <!-- Refresh Button -->
                        <button onclick="refreshPage()" class="w-full flex items-center space-x-3 p-3 bg-green-50 hover:bg-green-100 rounded-lg transition-colors duration-200 border border-green-100 cursor-pointer">
                            <i class="fas fa-sync-alt text-green-600"></i>
                            <span class="text-green-700 font-medium">Refresh Page</span>
                        </button>

                        <!-- Print Button -->
                        <button onclick="printAssessmentDetails()" class="w-full flex items-center space-x-3 p-3 bg-purple-50 hover:bg-purple-100 rounded-lg transition-colors duration-200 border border-purple-100 cursor-pointer">
                            <i class="fas fa-print text-purple-600"></i>
                            <span class="text-purple-700 font-medium">Print Details</span>
                        </button>
                    </div>
                </div>

                <!-- Assessment Metadata -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-info-circle mr-2 text-gray-600"></i>
                        Assessment Details
                    </h3>
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-500">Assessment ID:</span>
                            <span class="font-medium text-gray-900">#<?= htmlspecialchars($assessment['id']) ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Created:</span>
                            <span class="font-medium text-gray-900"><?= date('M j, Y', strtotime($assessment['created_at'] ?? 'now')) ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Last Updated:</span>
                            <span class="font-medium text-gray-900"><?= date('M j, Y', strtotime($assessment['updated_at'] ?? 'now')) ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Assessment Type:</span>
                            <span class="font-medium text-gray-900"><?= htmlspecialchars($assessment['assessment_type']) ?></span>
                        </div>
                    </div>
                </div>

                <!-- Score Interpretation -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-lightbulb mr-2 text-yellow-600"></i>
                        Score Interpretation
                    </h3>
                    <div class="space-y-2 text-sm">
                        <?php
                        $score = intval($assessment['score']);
                        $interpretation = '';
                        $color = '';

                        if ($score >= 90) {
                            $interpretation = 'Excellent performance indicating strong psychological well-being and coping mechanisms.';
                            $color = 'text-green-600';
                        } elseif ($score >= 75) {
                            $interpretation = 'Good performance with minor areas for improvement in psychological resilience.';
                            $color = 'text-blue-600';
                        } elseif ($score >= 60) {
                            $interpretation = 'Average performance suggesting moderate psychological functioning with some concerns.';
                            $color = 'text-yellow-600';
                        } elseif ($score >= 40) {
                            $interpretation = 'Below average performance indicating significant psychological concerns requiring attention.';
                            $color = 'text-orange-600';
                        } else {
                            $interpretation = 'Poor performance suggesting severe psychological distress requiring immediate intervention.';
                            $color = 'text-red-600';
                        }
                        ?>
                        <p class="text-gray-700 <?= $color ?> font-medium"><?= $interpretation ?></p>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <!-- Assessment Not Found -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8 text-center">
            <i class="fas fa-exclamation-triangle text-yellow-500 text-6xl mb-4"></i>
            <h3 class="text-xl font-semibold text-gray-900 mb-2">Assessment Not Found</h3>
            <p class="text-gray-600 mb-6">The assessment you're trying to view does not exist or has been removed.</p>
            <a href="list.php"
                class="inline-flex items-center space-x-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors duration-200 shadow-sm">
                <i class="fas fa-arrow-left"></i>
                <span>Back to Assessments</span>
            </a>
        </div>
    <?php endif; ?>
</div>

<script>
    // Function to export assessment data
    function exportAssessmentData() {
        // Show loading state
        const exportBtn = event.target.closest('button');
        const originalHtml = exportBtn.innerHTML;
        exportBtn.innerHTML = '<i class="fas fa-spinner fa-spin text-blue-600"></i><span class="text-blue-700 font-medium">Exporting...</span>';
        exportBtn.disabled = true;

        // Simulate export process (replace with actual export logic)
        setTimeout(() => {
            // Create a comprehensive CSV export
            const assessmentId = "<?= $assessment['id'] ?>";
            const patientName = "<?= addslashes($assessment['patient_name']) ?>";
            const assessorName = "<?= addslashes($assessment['staff_name'] ?? 'Unassigned') ?>";
            const assessmentType = "<?= addslashes($assessment['assessment_type']) ?>";

            // Performance rating calculation
            const score = <?= intval($assessment['score']) ?>;
            let performance = '';
            if (score >= 90) performance = 'Excellent';
            else if (score >= 75) performance = 'Good';
            else if (score >= 60) performance = 'Average';
            else if (score >= 40) performance = 'Below Average';
            else performance = 'Poor';

            // Create CSV content
            const csvContent = [
                ['Assessment ID', 'Patient Name', 'Assessor Name', 'Assessment Type', 'Score', 'Performance Rating', 'Assessment Date', 'Status'],
                [
                    assessmentId,
                    patientName,
                    assessorName,
                    assessmentType,
                    "<?= $assessment['score'] ?>",
                    performance,
                    "<?= $assessment['assessed_on'] ?>",
                    'Completed'
                ],
                [],
                ['Patient Information', ''],
                ['Patient ID', "<?= $assessment['patient_id'] ?? 'N/A' ?>"],
                ['Patient Name', patientName],
                ['Age', "<?= $assessment['patient_age'] ?? 'N/A' ?>"],
                ['Gender', "<?= $assessment['patient_gender'] ?? 'N/A' ?>"],
                [],
                ['Assessor Information', ''],
                ['Assessor ID', "<?= $assessment['staff_id'] ?? 'N/A' ?>"],
                ['Assessor Name', assessorName],
                ['Department', 'Psychology'],
                ['Role', 'Clinical Psychologist'],
                [],
                ['Clinical Remarks', ''],
                ['Remarks', "<?= addslashes($assessment['remarks'] ?? 'No remarks provided') ?>"],
                [],
                ['Score Interpretation', ''],
                ['Interpretation', "<?= addslashes($interpretation) ?>"],
                [],
                ['Metadata', ''],
                ['Created', "<?= date('Y-m-d H:i', strtotime($assessment['created_at'] ?? 'now')) ?>"],
                ['Updated', "<?= date('Y-m-d H:i', strtotime($assessment['updated_at'] ?? 'now')) ?>"]
            ].map(row => row.join(',')).join('\n');

            // Create and download file
            const blob = new Blob([csvContent], {
                type: 'text/csv'
            });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `assessment_${assessmentId}_${patientName.replace(/\s+/g, '_')}.csv`;
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            window.URL.revokeObjectURL(url);

            // Reset button
            exportBtn.innerHTML = originalHtml;
            exportBtn.disabled = false;

            // Show success message
            showNotification('Assessment data exported successfully!', 'success');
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

    // Function to print assessment details
    function printAssessmentDetails() {
        const printBtn = event.target.closest('button');
        const originalHtml = printBtn.innerHTML;
        printBtn.innerHTML = '<i class="fas fa-spinner fa-spin text-purple-600"></i><span class="text-purple-700 font-medium">Preparing...</span>';
        printBtn.disabled = true;

        setTimeout(() => {
            // Performance rating for print
            const score = <?= intval($assessment['score']) ?>;
            let performance = '';
            let performanceColor = '';
            if (score >= 90) {
                performance = 'Excellent';
                performanceColor = '#10b981';
            } else if (score >= 75) {
                performance = 'Good';
                performanceColor = '#3b82f6';
            } else if (score >= 60) {
                performance = 'Average';
                performanceColor = '#f59e0b';
            } else if (score >= 40) {
                performance = 'Below Average';
                performanceColor = '#f97316';
            } else {
                performance = 'Poor';
                performanceColor = '#ef4444';
            }

            // Create print-friendly version
            const printContent = document.createElement('div');
            printContent.innerHTML = `
            <div style="font-family: Arial, sans-serif; padding: 20px;">
                <h1 style="color: #1f2937; border-bottom: 2px solid #8b5cf6; padding-bottom: 10px; text-align: center;">
                    Psychological Assessment Report - #<?= $assessment['id'] ?>
                </h1>
                
                <div style="margin-top: 20px;">
                    <h2 style="color: #374151; background: #f3f4f6; padding: 10px; border-left: 4px solid #8b5cf6;">
                        Assessment Summary
                    </h2>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 15px;">
                        <div>
                            <p><strong>Assessment Type:</strong> <?= addslashes($assessment['assessment_type']) ?></p>
                            <p><strong>Assessment Date:</strong> <?= $assessment['assessed_on'] ?></p>
                            <p><strong>Status:</strong> <span style="color: #10b981; font-weight: bold;">Completed</span></p>
                        </div>
                        <div>
                            <p><strong>Raw Score:</strong> <span style="font-size: 18px; font-weight: bold; color: #3b82f6;"><?= $assessment['score'] ?></span></p>
                            <p><strong>Performance:</strong> <span style="color: ${performanceColor}; font-weight: bold;">${performance}</span></p>
                            <p><strong>Assessment ID:</strong> #<?= $assessment['id'] ?></p>
                        </div>
                    </div>
                </div>

                <div style="margin-top: 25px;">
                    <h2 style="color: #374151; background: #f3f4f6; padding: 10px; border-left: 4px solid #10b981;">
                        Patient Information
                    </h2>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-top: 15px;">
                        <div>
                            <p><strong>Patient Name:</strong> <?= addslashes($assessment['patient_name']) ?></p>
                            <p><strong>Patient ID:</strong> #<?= $assessment['patient_id'] ?? 'N/A' ?></p>
                            <p><strong>Age:</strong> <?= $assessment['patient_age'] ?? 'N/A' ?></p>
                        </div>
                        <div>
                            <p><strong>Gender:</strong> <?= ucfirst($assessment['patient_gender'] ?? 'N/A') ?></p>
                            <p><strong>Last Assessment:</strong> <?= $assessment['assessed_on'] ?></p>
                        </div>
                    </div>
                </div>

                <div style="margin-top: 25px;">
                    <h2 style="color: #374151; background: #f3f4f6; padding: 10px; border-left: 4px solid #3b82f6;">
                        Assessor Information
                    </h2>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-top: 15px;">
                        <div>
                            <p><strong>Assessor Name:</strong> <?= addslashes($assessment['staff_name'] ?? 'Unassigned') ?></p>
                            <p><strong>Assessor ID:</strong> #<?= $assessment['staff_id'] ?? 'N/A' ?></p>
                        </div>
                        <div>
                            <p><strong>Department:</strong> Psychology</p>
                            <p><strong>Role:</strong> Clinical Psychologist</p>
                        </div>
                    </div>
                </div>

                <?php if (!empty($assessment['remarks'])): ?>
                <div style="margin-top: 25px;">
                    <h2 style="color: #374151; background: #f3f4f6; padding: 10px; border-left: 4px solid #f59e0b;">
                        Clinical Remarks & Observations
                    </h2>
                    <div style="margin-top: 10px; padding: 15px; background: #fffbeb; border: 1px solid #fcd34d; border-radius: 8px;">
                        <p style="white-space: pre-line; line-height: 1.6;"><?= nl2br(addslashes($assessment['remarks'])) ?></p>
                    </div>
                </div>
                <?php endif; ?>

                <div style="margin-top: 25px;">
                    <h2 style="color: #374151; background: #f3f4f6; padding: 10px; border-left: 4px solid #f59e0b;">
                        Score Interpretation
                    </h2>
                    <div style="margin-top: 10px; padding: 15px; background: #fefce8; border: 1px solid #fef08a; border-radius: 8px;">
                        <p style="color: <?= $color ?>; font-weight: bold; line-height: 1.6;"><?= addslashes($interpretation) ?></p>
                    </div>
                </div>

                <div style="margin-top: 30px; font-size: 12px; color: #6b7280; border-top: 1px solid #e5e7eb; padding-top: 15px;">
                    <p>Printed on: ${new Date().toLocaleString()}</p>
                    <p>Assessment ID: #<?= $assessment['id'] ?></p>
                    <p>Assessed by: <?= addslashes($assessment['staff_name'] ?? 'System') ?></p>
                    <p style="margin-top: 10px; font-style: italic;">This is a confidential psychological assessment report.</p>
                </div>
            </div>
        `;

            const printWindow = window.open('', '_blank');
            printWindow.document.write(`
            <html>
                <head>
                    <title>Assessment Report - #<?= $assessment['id'] ?></title>
                    <style>
                        @media print {
                            body { margin: 1cm; font-family: Arial, sans-serif; }
                            @page { margin: 1cm; }
                            h1 { color: #1f2937; font-size: 24px; }
                            h2 { color: #374151; font-size: 18px; margin-top: 20px; }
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