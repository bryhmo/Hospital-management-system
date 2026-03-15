<?php
require_once '../../app/config/config.php';
require_once '../../app/config/database.php';
require_once '../../app/models/LabTest.php';
require_once '../../app/helpers/auth.php';
requireLogin();

$id = $_GET['id'] ?? null;
$labModel = new LabTest($pdo);
$test = $labModel->find($id);
$userRole = $_SESSION['user']['role'];

include '../layouts/header.php';
include '../layouts/sidebar.php';
?>

<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-8">
        <div class="mb-4 md:mb-0">
            <h1 class="text-3xl font-bold text-gray-900">Lab Test Results</h1>
            <p class="text-gray-600 mt-2">Comprehensive laboratory test analysis and findings</p>
        </div>
        <div class="flex space-x-3">
            <!-- <button onclick="exportLabTestData()"
                class="inline-flex items-center space-x-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors duration-200 shadow-sm">
                <i class="fas fa-file-export"></i>
                <span>Export Data</span>
            </button>
            <button onclick="refreshPage()"
                class="inline-flex items-center space-x-2 bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors duration-200 shadow-sm">
                <i class="fas fa-sync-alt"></i>
                <span>Refresh</span>
            </button>
            <button onclick="printLabTestDetails()"
                class="inline-flex items-center space-x-2 bg-purple-600 hover:bg-purple-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors duration-200 shadow-sm">
                <i class="fas fa-print"></i>
                <span>Print</span>
            </button> -->
            <?php if ($userRole !== 'patient'): ?>
                <a href="edit.php?id=<?= htmlspecialchars($test['id']) ?>"
                    class="inline-flex items-center space-x-2 bg-teal-600 hover:bg-teal-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors duration-200 shadow-sm">
                    <i class="fas fa-edit"></i>
                    <span>Update Results</span>
                </a>
            <?php endif; ?>
            <a href="list.php"
                class="inline-flex items-center space-x-2 bg-gray-600 hover:bg-gray-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors duration-200 shadow-sm">
                <i class="fas fa-arrow-left"></i>
                <span>Back to Tests</span>
            </a>
        </div>
    </div>

    <?php if ($test): ?>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Content Column -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Test Overview Card -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="bg-gradient-to-r from-indigo-600 to-indigo-700 px-6 py-5">
                        <div class="flex items-center space-x-4">
                            <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center">
                                <i class="fas fa-flask text-white text-2xl"></i>
                            </div>
                            <div class="flex-1">
                                <h2 class="text-2xl font-bold text-white"><?= htmlspecialchars($test['test_name']) ?></h2>
                                <p class="text-indigo-100 mt-1">Laboratory Test Analysis</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 space-y-6">
                        <!-- Test Information Grid -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Patient</label>
                                    <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg border border-gray-200">
                                        <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                                            <i class="fas fa-user text-green-600"></i>
                                        </div>
                                        <span class="text-gray-900 font-medium"><?= htmlspecialchars($test['patient_name']) ?></span>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Requested By</label>
                                    <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg border border-gray-200">
                                        <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                                            <i class="fas fa-user-md text-blue-600"></i>
                                        </div>
                                        <span class="text-gray-900"><?= htmlspecialchars($test['staff_name']) ?></span>
                                    </div>
                                </div>
                            </div>

                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Test Status</label>
                                    <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-medium 
                                        <?= $test['status'] === 'completed' ? 'bg-green-100 text-green-800 border border-green-200' : ($test['status'] === 'pending' ? 'bg-yellow-100 text-yellow-800 border border-yellow-200' : ($test['status'] === 'cancelled' ? 'bg-red-100 text-red-800 border border-red-200' :
                                            'bg-blue-100 text-blue-800 border border-blue-200')) ?>">
                                        <i class="fas fa-circle mr-2 text-xs"></i>
                                        <?= ucfirst($test['status']) ?>
                                    </span>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Request Date</label>
                                    <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg border border-gray-200">
                                        <i class="fas fa-calendar-plus text-indigo-500"></i>
                                        <span class="text-gray-900"><?= date('M d, Y h:i A', strtotime($test['created_at'])) ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Test Results Section -->
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-3 flex items-center">
                                <i class="fas fa-chart-line mr-2 text-green-600"></i>
                                Laboratory Results
                            </label>
                            <div class="bg-gray-50 rounded-lg p-4 border border-gray-200 min-h-[150px]">
                                <?php if ($test['result']): ?>
                                    <div class="prose max-w-none">
                                        <pre class="text-gray-700 whitespace-pre-wrap font-sans"><?= htmlspecialchars($test['result']) ?></pre>
                                    </div>
                                <?php else: ?>
                                    <div class="text-center py-8">
                                        <i class="fas fa-clock text-gray-300 text-4xl mb-3"></i>
                                        <p class="text-gray-500">Test results are pending analysis.</p>
                                        <p class="text-gray-400 text-sm mt-1">Results will be available once the lab completes the analysis.</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Reference Ranges (if available) -->
                        <?php if ($test['result'] && $test['status'] === 'completed'): ?>
                            <div>
                                <label class="block text-sm font-medium text-gray-500 mb-3 flex items-center">
                                    <i class="fas fa-clipboard-check mr-2 text-blue-600"></i>
                                    Interpretation Notes
                                </label>
                                <div class="bg-blue-50 rounded-lg p-4 border border-blue-200">
                                    <div class="flex items-start space-x-3">
                                        <i class="fas fa-info-circle text-blue-500 mt-1"></i>
                                        <div>
                                            <p class="text-blue-700 text-sm">
                                                Results have been verified by laboratory staff. Please consult with the requesting physician
                                                for clinical interpretation and treatment recommendations.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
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
                                <h4 class="text-xl font-bold text-gray-900"><?= htmlspecialchars($test['patient_name']) ?></h4>
                                <p class="text-gray-600">Test Subject</p>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                            <div class="space-y-2">
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Patient ID:</span>
                                    <span class="font-medium text-gray-900">#<?= htmlspecialchars($test['patient_id'] ?? 'N/A') ?></span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Age:</span>
                                    <span class="font-medium text-gray-900"><?= htmlspecialchars($test['patient_age'] ?? 'N/A') ?></span>
                                </div>
                            </div>
                            <div class="space-y-2">
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Gender:</span>
                                    <span class="font-medium text-gray-900 capitalize"><?= htmlspecialchars($test['patient_gender'] ?? 'N/A') ?></span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Last Test:</span>
                                    <span class="font-medium text-gray-900"><?= date('M j, Y', strtotime($test['created_at'])) ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar Column -->
            <div class="space-y-6">
                <!-- Test Quick Stats -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-chart-pie mr-2 text-indigo-600"></i>
                        Test Summary
                    </h3>
                    <div class="space-y-4">
                        <div class="flex justify-between items-center p-3 bg-indigo-50 rounded-lg">
                            <div class="flex items-center">
                                <i class="fas fa-flask text-indigo-600 mr-3"></i>
                                <span class="text-sm font-medium text-gray-700">Test Type</span>
                            </div>
                            <span class="bg-indigo-600 text-white text-sm font-bold px-2 py-1 rounded-full">
                                <?= htmlspecialchars($test['test_type'] ?? 'Lab') ?>
                            </span>
                        </div>
                        <div class="flex justify-between items-center p-3 bg-green-50 rounded-lg">
                            <div class="flex items-center">
                                <i class="fas fa-check-circle text-green-600 mr-3"></i>
                                <span class="text-sm font-medium text-gray-700">Status</span>
                            </div>
                            <span class="bg-green-600 text-white text-sm font-bold px-2 py-1 rounded-full capitalize">
                                <?= htmlspecialchars($test['status']) ?>
                            </span>
                        </div>
                        <div class="flex justify-between items-center p-3 bg-blue-50 rounded-lg">
                            <div class="flex items-center">
                                <i class="fas fa-calendar-day text-blue-600 mr-3"></i>
                                <span class="text-sm font-medium text-gray-700">Requested</span>
                            </div>
                            <span class="bg-blue-600 text-white text-sm font-bold px-2 py-1 rounded-full">
                                <?= date('M j', strtotime($test['created_at'])) ?>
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
                        <button onclick="exportLabTestData()" class="w-full flex items-center space-x-3 p-3 bg-blue-50 hover:bg-blue-100 rounded-lg transition-colors duration-200 border border-blue-100 cursor-pointer">
                            <i class="fas fa-file-export text-blue-600"></i>
                            <span class="text-blue-700 font-medium">Export Data</span>
                        </button>

                        <!-- Refresh Button -->
                        <button onclick="refreshPage()" class="w-full flex items-center space-x-3 p-3 bg-green-50 hover:bg-green-100 rounded-lg transition-colors duration-200 border border-green-100 cursor-pointer">
                            <i class="fas fa-sync-alt text-green-600"></i>
                            <span class="text-green-700 font-medium">Refresh Page</span>
                        </button>

                        <!-- Print Button -->
                        <button onclick="printLabTestDetails()" class="w-full flex items-center space-x-3 p-3 bg-purple-50 hover:bg-purple-100 rounded-lg transition-colors duration-200 border border-purple-100 cursor-pointer">
                            <i class="fas fa-print text-purple-600"></i>
                            <span class="text-purple-700 font-medium">Print Report</span>
                        </button>
                    </div>
                </div>

                <!-- Test Metadata -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-info-circle mr-2 text-gray-600"></i>
                        Test Details
                    </h3>
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-500">Test ID:</span>
                            <span class="font-medium text-gray-900">#<?= htmlspecialchars($test['id']) ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Created:</span>
                            <span class="font-medium text-gray-900"><?= date('M j, Y', strtotime($test['created_at'])) ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Last Updated:</span>
                            <span class="font-medium text-gray-900"><?= date('M j, Y', strtotime($test['updated_at'] ?? $test['created_at'])) ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Test Category:</span>
                            <span class="font-medium text-gray-900"><?= htmlspecialchars($test['test_category'] ?? 'General') ?></span>
                        </div>
                    </div>
                </div>

                <!-- Status Information -->
                <div class="bg-white rounded-xl shadow-sm border 
                    <?= $test['status'] === 'completed' ? 'border-green-200' : ($test['status'] === 'pending' ? 'border-yellow-200' : 'border-blue-200') ?> p-6">
                    <h3 class="text-lg font-semibold 
                        <?= $test['status'] === 'completed' ? 'text-green-800' : ($test['status'] === 'pending' ? 'text-yellow-800' : 'text-blue-800') ?> mb-4 flex items-center">
                        <i class="fas fa-info-circle mr-2"></i>
                        Status Information
                    </h3>
                    <div class="space-y-2 text-sm">
                        <?php if ($test['status'] === 'completed'): ?>
                            <p class="text-green-700">✓ Test analysis completed and verified</p>
                            <p class="text-green-700">✓ Results available for review</p>
                            <p class="text-green-700">✓ Ready for physician consultation</p>
                        <?php elseif ($test['status'] === 'pending'): ?>
                            <p class="text-yellow-700">⏳ Test is being processed</p>
                            <p class="text-yellow-700">⏳ Awaiting laboratory analysis</p>
                            <p class="text-yellow-700">⏳ Results will be available soon</p>
                        <?php else: ?>
                            <p class="text-blue-700">ℹ️ Test is in progress</p>
                            <p class="text-blue-700">ℹ️ Laboratory processing underway</p>
                            <p class="text-blue-700">ℹ️ Check back later for results</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <!-- Test Not Found -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8 text-center">
            <i class="fas fa-exclamation-triangle text-yellow-500 text-6xl mb-4"></i>
            <h3 class="text-xl font-semibold text-gray-900 mb-2">Lab Test Not Found</h3>
            <p class="text-gray-600 mb-6">The lab test you're trying to view does not exist or has been removed.</p>
            <a href="list.php"
                class="inline-flex items-center space-x-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors duration-200 shadow-sm">
                <i class="fas fa-arrow-left"></i>
                <span>Back to Lab Tests</span>
            </a>
        </div>
    <?php endif; ?>
</div>

<script>
    // Function to export lab test data
    function exportLabTestData() {
        // Show loading state
        const exportBtn = event.target.closest('button');
        const originalHtml = exportBtn.innerHTML;
        exportBtn.innerHTML = '<i class="fas fa-spinner fa-spin text-blue-600"></i><span class="text-blue-700 font-medium">Exporting...</span>';
        exportBtn.disabled = true;

        // Simulate export process (replace with actual export logic)
        setTimeout(() => {
            // Create a comprehensive CSV export
            const testId = "<?= $test['id'] ?>";
            const patientName = "<?= addslashes($test['patient_name']) ?>";
            const doctorName = "<?= addslashes($test['staff_name']) ?>";
            const testName = "<?= addslashes($test['test_name']) ?>";

            // Create CSV content
            const csvContent = [
                ['Test ID', 'Test Name', 'Patient Name', 'Requesting Doctor', 'Test Status', 'Test Type', 'Request Date', 'Test Category'],
                [
                    testId,
                    testName,
                    patientName,
                    doctorName,
                    "<?= ucfirst($test['status']) ?>",
                    "<?= $test['test_type'] ?? 'Lab' ?>",
                    "<?= date('Y-m-d H:i', strtotime($test['created_at'])) ?>",
                    "<?= $test['test_category'] ?? 'General' ?>"
                ],
                [],
                ['Patient Information', ''],
                ['Patient ID', "<?= $test['patient_id'] ?? 'N/A' ?>"],
                ['Patient Name', patientName],
                ['Age', "<?= $test['patient_age'] ?? 'N/A' ?>"],
                ['Gender', "<?= $test['patient_gender'] ?? 'N/A' ?>"],
                [],
                ['Laboratory Results', ''],
                ['Results', "<?= addslashes($test['result'] ?? 'Results pending') ?>"]
            ];

            // Add interpretation notes if results are available
            <?php if ($test['result'] && $test['status'] === 'completed'): ?>
                csvContent.push(
                    [],
                    ['Interpretation Notes', ''],
                    ['Notes', 'Results have been verified by laboratory staff. Please consult with the requesting physician for clinical interpretation and treatment recommendations.']
                );
            <?php endif; ?>

            csvContent.push(
                [],
                ['Metadata', ''],
                ['Created', "<?= date('Y-m-d H:i', strtotime($test['created_at'])) ?>"],
                ['Updated', "<?= date('Y-m-d H:i', strtotime($test['updated_at'] ?? $test['created_at'])) ?>"]
            );

            // Convert to CSV string
            const csvString = csvContent.map(row => row.join(',')).join('\n');

            // Create and download file
            const blob = new Blob([csvString], {
                type: 'text/csv'
            });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `lab_test_${testId}_${patientName.replace(/\s+/g, '_')}.csv`;
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            window.URL.revokeObjectURL(url);

            // Reset button
            exportBtn.innerHTML = originalHtml;
            exportBtn.disabled = false;

            // Show success message
            showNotification('Lab test data exported successfully!', 'success');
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

    // Function to print lab test details
    function printLabTestDetails() {
        const printBtn = event.target.closest('button');
        const originalHtml = printBtn.innerHTML;
        printBtn.innerHTML = '<i class="fas fa-spinner fa-spin text-purple-600"></i><span class="text-purple-700 font-medium">Preparing...</span>';
        printBtn.disabled = true;

        setTimeout(() => {
            // Status color for print
            let statusColor = '#6b7280';
            let statusIcon = '⏳';
            if ("<?= $test['status'] ?>" === 'completed') {
                statusColor = '#10b981';
                statusIcon = '✓';
            } else if ("<?= $test['status'] ?>" === 'pending') {
                statusColor = '#f59e0b';
                statusIcon = '⏳';
            }

            // Create print-friendly version
            const printContent = document.createElement('div');
            printContent.innerHTML = `
            <div style="font-family: Arial, sans-serif; padding: 20px;">
                <div style="text-align: center; border-bottom: 2px solid #4f46e5; padding-bottom: 15px; margin-bottom: 20px;">
                    <h1 style="color: #1f2937; font-size: 28px; margin: 0;">LABORATORY TEST REPORT</h1>
                    <p style="color: #6b7280; margin: 5px 0;">Test ID: #<?= $test['id'] ?></p>
                    <p style="color: #6b7280; margin: 0;">Issued: <?= date('F j, Y', strtotime($test['created_at'])) ?></p>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 25px;">
                    <div>
                        <h2 style="color: #374151; background: #f3f4f6; padding: 8px; border-left: 4px solid #10b981; font-size: 16px;">
                            PATIENT INFORMATION
                        </h2>
                        <div style="margin-top: 10px;">
                            <p><strong>Name:</strong> <?= addslashes($test['patient_name']) ?></p>
                            <p><strong>Patient ID:</strong> #<?= $test['patient_id'] ?? 'N/A' ?></p>
                            <p><strong>Age:</strong> <?= $test['patient_age'] ?? 'N/A' ?></p>
                            <p><strong>Gender:</strong> <?= ucfirst($test['patient_gender'] ?? 'N/A') ?></p>
                        </div>
                    </div>
                    <div>
                        <h2 style="color: #374151; background: #f3f4f6; padding: 8px; border-left: 4px solid #3b82f6; font-size: 16px;">
                            TEST INFORMATION
                        </h2>
                        <div style="margin-top: 10px;">
                            <p><strong>Test Name:</strong> <?= addslashes($test['test_name']) ?></p>
                            <p><strong>Requested By:</strong> <?= addslashes($test['staff_name']) ?></p>
                            <p><strong>Status:</strong> <span style="color: ${statusColor}; font-weight: bold;">${statusIcon} <?= ucfirst($test['status']) ?></span></p>
                            <p><strong>Request Date:</strong> <?= date('F j, Y h:i A', strtotime($test['created_at'])) ?></p>
                        </div>
                    </div>
                </div>

                <div style="margin-bottom: 25px;">
                    <h2 style="color: #374151; background: #f3f4f6; padding: 8px; border-left: 4px solid #8b5cf6; font-size: 16px;">
                        LABORATORY RESULTS
                    </h2>
                    <div style="margin-top: 10px; padding: 15px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; min-height: 200px;">
                        <?php if ($test['result']): ?>
                            <pre style="white-space: pre-wrap; font-family: Arial, sans-serif; line-height: 1.5; margin: 0; font-size: 14px;"><?= addslashes($test['result']) ?></pre>
                        <?php else: ?>
                            <div style="text-align: center; padding: 40px 20px;">
                                <p style="color: #6b7280; font-size: 16px; margin-bottom: 10px;">Test results are pending analysis.</p>
                                <p style="color: #9ca3af; font-size: 14px;">Results will be available once the lab completes the analysis.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if ($test['result'] && $test['status'] === 'completed'): ?>
                <div style="margin-bottom: 20px;">
                    <h2 style="color: #374151; background: #f3f4f6; padding: 8px; border-left: 4px solid #3b82f6; font-size: 16px;">
                        INTERPRETATION NOTES
                    </h2>
                    <div style="margin-top: 10px; padding: 12px; background: #dbeafe; border: 1px solid #93c5fd; border-radius: 6px;">
                        <p style="color: #1e40af; font-size: 14px; line-height: 1.5; margin: 0;">
                            Results have been verified by laboratory staff. Please consult with the requesting physician 
                            for clinical interpretation and treatment recommendations.
                        </p>
                    </div>
                </div>
                <?php endif; ?>

                <div style="margin-bottom: 20px;">
                    <h2 style="color: #374151; background: #f3f4f6; padding: 8px; border-left: 4px solid #ef4444; font-size: 16px;">
                        IMPORTANT NOTES
                    </h2>
                    <div style="margin-top: 10px; padding: 12px; background: #fef2f2; border: 1px solid #fecaca; border-radius: 6px;">
                        <ul style="margin: 0; padding-left: 20px; font-size: 12px; color: #dc2626;">
                            <li>This report is for medical professional use only</li>
                            <li>Results should be interpreted by qualified healthcare providers</li>
                            <li>Reference ranges may vary by laboratory and testing methodology</li>
                            <li>Contact the laboratory for any questions regarding test results</li>
                        </ul>
                    </div>
                </div>

                <div style="border-top: 1px solid #e5e7eb; padding-top: 15px; font-size: 11px; color: #6b7280;">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                        <div>
                            <p><strong>Laboratory Technician:</strong> _________________________</p>
                            <p style="margin-top: 20px;">Date Verified: _________________________</p>
                        </div>
                        <div>
                            <p><strong>Reviewing Pathologist:</strong> _________________________</p>
                            <p style="margin-top: 20px;">Date Reviewed: _________________________</p>
                        </div>
                    </div>
                    <p style="text-align: center; margin-top: 20px; font-style: italic;">
                        This is an official laboratory test report. Keep this document for medical records.
                    </p>
                    <p style="text-align: center; margin-top: 10px;">
                        Printed on: ${new Date().toLocaleString()}
                    </p>
                </div>
            </div>
        `;

            const printWindow = window.open('', '_blank');
            printWindow.document.write(`
            <html>
                <head>
                    <title>Lab Test Report - #<?= $test['id'] ?></title>
                    <style>
                        @media print {
                            body { margin: 0.5cm; font-family: Arial, sans-serif; }
                            @page { margin: 0.5cm; }
                            h1 { color: #1f2937; }
                            h2 { color: #374151; }
                            pre { font-size: 12px; }
                            p { margin: 4px 0; }
                        }
                        @media screen {
                            body { margin: 1cm; }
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