<?php
require_once '../../app/config/config.php';
require_once '../../app/config/database.php';
require_once '../../app/models/Prescription.php';
require_once '../../app/models/PrescriptionItem.php';
require_once '../../app/helpers/auth.php';
requireLogin();

$prescriptionModel = new Prescription($pdo);
$id = $_GET['id'] ?? null;
$prescription = $prescriptionModel->find($id);
$userRole = $_SESSION['user']['role'];

$itemModel = new PrescriptionItem($pdo);
$items = $itemModel->getByPrescription($prescription['id']);

include '../layouts/header.php';
include '../layouts/sidebar.php';
?>

<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-8">
        <div class="mb-4 md:mb-0">
            <h1 class="text-3xl font-bold text-gray-900">Prescription Details</h1>
            <p class="text-gray-600 mt-2">Complete medication prescription and instructions</p>
        </div>
        <div class="flex space-x-3">
            <!-- <button onclick="exportPrescriptionData()"
                class="inline-flex items-center space-x-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors duration-200 shadow-sm">
                <i class="fas fa-file-export"></i>
                <span>Export Data</span>
            </button>
            <button onclick="refreshPage()"
                class="inline-flex items-center space-x-2 bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors duration-200 shadow-sm">
                <i class="fas fa-sync-alt"></i>
                <span>Refresh</span>
            </button>
            <button onclick="printPrescriptionDetails()"
                class="inline-flex items-center space-x-2 bg-purple-600 hover:bg-purple-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors duration-200 shadow-sm">
                <i class="fas fa-print"></i>
                <span>Print</span>
            </button> -->
            <?php if ($userRole !== 'patient'): ?>
                <a href="add-item.php?prescription_id=<?= $prescription['id'] ?>"
                    class="inline-flex items-center space-x-2 bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors duration-200 shadow-sm">
                    <i class="fas fa-plus"></i>
                    <span>Add Medication</span>
                </a>
            <?php endif; ?>
            <a href="list.php"
                class="inline-flex items-center space-x-2 bg-gray-600 hover:bg-gray-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors duration-200 shadow-sm">
                <i class="fas fa-arrow-left"></i>
                <span>Back to List</span>
            </a>
        </div>
    </div>

    <?php if ($prescription): ?>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Content Column -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Prescription Overview Card -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="bg-gradient-to-r from-green-600 to-green-700 px-6 py-5">
                        <div class="flex items-center space-x-4">
                            <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center">
                                <i class="fas fa-prescription text-white text-2xl"></i>
                            </div>
                            <div class="flex-1">
                                <h2 class="text-2xl font-bold text-white">Medical Prescription</h2>
                                <p class="text-green-100 mt-1">Prescription ID: #<?= htmlspecialchars($prescription['id']) ?></p>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 space-y-6">
                        <!-- Prescription Information Grid -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Patient</label>
                                    <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg border border-gray-200">
                                        <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                                            <i class="fas fa-user text-green-600"></i>
                                        </div>
                                        <span class="text-gray-900 font-medium"><?= htmlspecialchars($prescription['patient_name']) ?></span>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Prescribing Doctor</label>
                                    <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg border border-gray-200">
                                        <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                                            <i class="fas fa-user-md text-blue-600"></i>
                                        </div>
                                        <span class="text-gray-900"><?= htmlspecialchars($prescription['staff_name'] ?? 'Unassigned') ?></span>
                                    </div>
                                </div>
                            </div>

                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Appointment Date</label>
                                    <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg border border-gray-200">
                                        <i class="fas fa-calendar-day text-blue-500"></i>
                                        <span class="text-gray-900">
                                            <?= $prescription['appointment_date'] ? date('M d, Y h:i A', strtotime($prescription['appointment_date'])) : 'Not linked' ?>
                                        </span>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Prescription Date</label>
                                    <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg border border-gray-200">
                                        <i class="fas fa-calendar-plus text-green-500"></i>
                                        <span class="text-gray-900"><?= date('M d, Y h:i A', strtotime($prescription['created_at'])) ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Clinical Notes Section -->
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-3 flex items-center">
                                <i class="fas fa-sticky-note mr-2 text-yellow-600"></i>
                                Clinical Notes & Instructions
                            </label>
                            <div class="bg-yellow-50 rounded-lg p-4 border border-yellow-200">
                                <p class="text-gray-700 leading-relaxed whitespace-pre-line">
                                    <?= nl2br(htmlspecialchars($prescription['notes'] ?: 'No specific clinical notes provided.')) ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Medications Card -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="border-b border-gray-200 px-6 py-4 bg-gray-50">
                        <div class="flex justify-between items-center">
                            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                                <i class="fas fa-pills mr-2 text-purple-600"></i>
                                Prescribed Medications
                                <span class="ml-2 bg-purple-100 text-purple-800 text-xs px-2 py-1 rounded-full">
                                    <?= count($items) ?> items
                                </span>
                            </h3>
                            <?php if ($userRole !== 'patient'): ?>
                                <a href="add-item.php?prescription_id=<?= $prescription['id'] ?>"
                                    class="inline-flex items-center space-x-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium py-2 px-3 rounded-lg transition-colors duration-200">
                                    <i class="fas fa-plus"></i>
                                    <span>Add Drug</span>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="p-6">
                        <?php if ($items): ?>
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead>
                                        <tr>
                                            <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Medication</th>
                                            <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dosage</th>
                                            <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Frequency</th>
                                            <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Duration</th>
                                            <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Instructions</th>
                                            <th class="px-4 py-3 bg-gray-50 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        <?php foreach ($items as $i): ?>
                                            <tr class="hover:bg-gray-50 transition-colors">
                                                <td class="px-4 py-3 whitespace-nowrap">
                                                    <div class="flex items-center">
                                                        <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center mr-3">
                                                            <i class="fas fa-capsules text-purple-600 text-xs"></i>
                                                        </div>
                                                        <span class="text-sm font-medium text-gray-900"><?= htmlspecialchars($i['drug_name']) ?></span>
                                                    </div>
                                                </td>
                                                <td class="px-4 py-3 text-sm text-gray-900"><?= htmlspecialchars($i['dosage']) ?></td>
                                                <td class="px-4 py-3 text-sm text-gray-900"><?= htmlspecialchars($i['frequency'] ?? 'As directed') ?></td>
                                                <td class="px-4 py-3 text-sm text-gray-900"><?= htmlspecialchars($i['duration']) ?></td>
                                                <td class="px-4 py-3 text-sm text-gray-900"><?= htmlspecialchars($i['instructions'] ?? 'Take as prescribed') ?></td>
                                                <td class="px-4 py-3 whitespace-nowrap text-right text-sm font-medium">
                                                    <div class="flex justify-end space-x-2">
                                                        <a href="edit-item.php?id=<?= $i['id'] ?>&prescription_id=<?= $prescription['id'] ?>"
                                                            class="text-blue-600 hover:text-blue-900 transition-colors"
                                                            title="Edit medication">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                        <a href="../../app/controllers/PrescriptionItemController.php?action=delete&id=<?= $i['id'] ?>&prescription_id=<?= $prescription['id'] ?>"
                                                            onclick="return confirm('Are you sure you want to delete this medication from the prescription?')"
                                                            class="text-red-600 hover:text-red-900 transition-colors"
                                                            title="Delete medication">
                                                            <i class="fas fa-trash"></i>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-8">
                                <i class="fas fa-pills text-gray-300 text-4xl mb-3"></i>
                                <p class="text-gray-500 mb-4">No medications prescribed yet.</p>
                                <a href="add-item.php?prescription_id=<?= $prescription['id'] ?>"
                                    class="inline-flex items-center space-x-2 bg-green-600 hover:bg-green-700 text-white font-medium py-2 px-4 rounded-lg transition-colors duration-200">
                                    <i class="fas fa-plus"></i>
                                    <span>Add First Medication</span>
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Sidebar Column -->
            <div class="space-y-6">
                <!-- Prescription Quick Stats -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-chart-pie mr-2 text-green-600"></i>
                        Prescription Summary
                    </h3>
                    <div class="space-y-4">
                        <div class="flex justify-between items-center p-3 bg-green-50 rounded-lg">
                            <div class="flex items-center">
                                <i class="fas fa-pills text-green-600 mr-3"></i>
                                <span class="text-sm font-medium text-gray-700">Medications</span>
                            </div>
                            <span class="bg-green-600 text-white text-sm font-bold px-2 py-1 rounded-full">
                                <?= count($items) ?>
                            </span>
                        </div>
                        <div class="flex justify-between items-center p-3 bg-blue-50 rounded-lg">
                            <div class="flex items-center">
                                <i class="fas fa-user-injured text-blue-600 mr-3"></i>
                                <span class="text-sm font-medium text-gray-700">Patient</span>
                            </div>
                            <span class="bg-blue-600 text-white text-sm font-bold px-2 py-1 rounded-full">
                                <?= htmlspecialchars(explode(' ', $prescription['patient_name'])[0]) ?>
                            </span>
                        </div>
                        <div class="flex justify-between items-center p-3 bg-purple-50 rounded-lg">
                            <div class="flex items-center">
                                <i class="fas fa-calendar-check text-purple-600 mr-3"></i>
                                <span class="text-sm font-medium text-gray-700">Status</span>
                            </div>
                            <span class="bg-purple-600 text-white text-sm font-bold px-2 py-1 rounded-full">
                                Active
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
                        <button onclick="exportPrescriptionData()" class="w-full flex items-center space-x-3 p-3 bg-blue-50 hover:bg-blue-100 rounded-lg transition-colors duration-200 border border-blue-100 cursor-pointer">
                            <i class="fas fa-file-export text-blue-600"></i>
                            <span class="text-blue-700 font-medium">Export Data</span>
                        </button>

                        <!-- Refresh Button -->
                        <button onclick="refreshPage()" class="w-full flex items-center space-x-3 p-3 bg-green-50 hover:bg-green-100 rounded-lg transition-colors duration-200 border border-green-100 cursor-pointer">
                            <i class="fas fa-sync-alt text-green-600"></i>
                            <span class="text-green-700 font-medium">Refresh Page</span>
                        </button>

                        <!-- Print Button -->
                        <button onclick="printPrescriptionDetails()" class="w-full flex items-center space-x-3 p-3 bg-purple-50 hover:bg-purple-100 rounded-lg transition-colors duration-200 border border-purple-100 cursor-pointer">
                            <i class="fas fa-print text-purple-600"></i>
                            <span class="text-purple-700 font-medium">Print Prescription</span>
                        </button>
                    </div>
                </div>

                <!-- Prescription Metadata -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-info-circle mr-2 text-gray-600"></i>
                        Prescription Details
                    </h3>
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-500">Prescription ID:</span>
                            <span class="font-medium text-gray-900">#<?= htmlspecialchars($prescription['id']) ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Created:</span>
                            <span class="font-medium text-gray-900"><?= date('M j, Y', strtotime($prescription['created_at'])) ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Last Updated:</span>
                            <span class="font-medium text-gray-900"><?= date('M j, Y', strtotime($prescription['updated_at'] ?? $prescription['created_at'])) ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Prescribing Doctor:</span>
                            <span class="font-medium text-gray-900"><?= htmlspecialchars($prescription['staff_name'] ?? 'Unassigned') ?></span>
                        </div>
                    </div>
                </div>

                <!-- Important Notes -->
                <div class="bg-white rounded-xl shadow-sm border border-yellow-200 p-6">
                    <h3 class="text-lg font-semibold text-yellow-800 mb-4 flex items-center">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        Important Notes
                    </h3>
                    <div class="space-y-2 text-sm text-yellow-700">
                        <p>• Verify patient allergies before dispensing</p>
                        <p>• Check for drug interactions</p>
                        <p>• Provide clear usage instructions</p>
                        <p>• Schedule follow-up if needed</p>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <!-- Prescription Not Found -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8 text-center">
            <i class="fas fa-exclamation-triangle text-yellow-500 text-6xl mb-4"></i>
            <h3 class="text-xl font-semibold text-gray-900 mb-2">Prescription Not Found</h3>
            <p class="text-gray-600 mb-6">The prescription you're trying to view does not exist or has been removed.</p>
            <a href="list.php"
                class="inline-flex items-center space-x-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors duration-200 shadow-sm">
                <i class="fas fa-arrow-left"></i>
                <span>Back to Prescriptions</span>
            </a>
        </div>
    <?php endif; ?>
</div>

<script>
    // Function to export prescription data
    function exportPrescriptionData() {
        // Show loading state
        const exportBtn = event.target.closest('button');
        const originalHtml = exportBtn.innerHTML;
        exportBtn.innerHTML = '<i class="fas fa-spinner fa-spin text-blue-600"></i><span class="text-blue-700 font-medium">Exporting...</span>';
        exportBtn.disabled = true;

        // Simulate export process (replace with actual export logic)
        setTimeout(() => {
            // Create a comprehensive CSV export
            const prescriptionId = "<?= $prescription['id'] ?>";
            const patientName = "<?= addslashes($prescription['patient_name']) ?>";
            const doctorName = "<?= addslashes($prescription['staff_name'] ?? 'Unassigned') ?>";

            // Create CSV content
            const csvContent = [
                ['Prescription ID', 'Patient Name', 'Prescribing Doctor', 'Prescription Date', 'Appointment Date', 'Status'],
                [
                    prescriptionId,
                    patientName,
                    doctorName,
                    "<?= date('Y-m-d H:i', strtotime($prescription['created_at'])) ?>",
                    "<?= $prescription['appointment_date'] ? date('Y-m-d H:i', strtotime($prescription['appointment_date'])) : 'Not linked' ?>",
                    'Active'
                ],
                [],
                ['Clinical Notes', ''],
                ['Notes', "<?= addslashes($prescription['notes'] ?? 'No clinical notes provided') ?>"],
                [],
                ['Prescribed Medications', 'Drug Name', 'Dosage', 'Frequency', 'Duration', 'Instructions']
            ];

            // Add medication items
            <?php foreach ($items as $item): ?>
                csvContent.push([
                    '',
                    "<?= addslashes($item['drug_name']) ?>",
                    "<?= addslashes($item['dosage']) ?>",
                    "<?= addslashes($item['frequency'] ?? 'As directed') ?>",
                    "<?= addslashes($item['duration']) ?>",
                    "<?= addslashes($item['instructions'] ?? 'Take as prescribed') ?>"
                ]);
            <?php endforeach; ?>

            csvContent.push(
                [],
                ['Metadata', ''],
                ['Created', "<?= date('Y-m-d H:i', strtotime($prescription['created_at'])) ?>"],
                ['Updated', "<?= date('Y-m-d H:i', strtotime($prescription['updated_at'] ?? $prescription['created_at'])) ?>"],
                ['Total Medications', "<?= count($items) ?>"]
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
            a.download = `prescription_${prescriptionId}_${patientName.replace(/\s+/g, '_')}.csv`;
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            window.URL.revokeObjectURL(url);

            // Reset button
            exportBtn.innerHTML = originalHtml;
            exportBtn.disabled = false;

            // Show success message
            showNotification('Prescription data exported successfully!', 'success');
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

    // Function to print prescription details
    function printPrescriptionDetails() {
        const printBtn = event.target.closest('button');
        const originalHtml = printBtn.innerHTML;
        printBtn.innerHTML = '<i class="fas fa-spinner fa-spin text-purple-600"></i><span class="text-purple-700 font-medium">Preparing...</span>';
        printBtn.disabled = true;

        setTimeout(() => {
            // Create print-friendly version
            const printContent = document.createElement('div');
            printContent.innerHTML = `
            <div style="font-family: Arial, sans-serif; padding: 20px;">
                <div style="text-align: center; border-bottom: 2px solid #10b981; padding-bottom: 15px; margin-bottom: 20px;">
                    <h1 style="color: #1f2937; font-size: 28px; margin: 0;">MEDICAL PRESCRIPTION</h1>
                    <p style="color: #6b7280; margin: 5px 0;">Prescription ID: #<?= $prescription['id'] ?></p>
                    <p style="color: #6b7280; margin: 0;">Issued: <?= date('F j, Y', strtotime($prescription['created_at'])) ?></p>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 25px;">
                    <div>
                        <h2 style="color: #374151; background: #f3f4f6; padding: 8px; border-left: 4px solid #10b981; font-size: 16px;">
                            PATIENT INFORMATION
                        </h2>
                        <div style="margin-top: 10px;">
                            <p><strong>Name:</strong> <?= addslashes($prescription['patient_name']) ?></p>
                            <p><strong>Prescription ID:</strong> #<?= $prescription['id'] ?></p>
                        </div>
                    </div>
                    <div>
                        <h2 style="color: #374151; background: #f3f4f6; padding: 8px; border-left: 4px solid #3b82f6; font-size: 16px;">
                            PRESCRIBING DOCTOR
                        </h2>
                        <div style="margin-top: 10px;">
                            <p><strong>Name:</strong> <?= addslashes($prescription['staff_name'] ?? 'Unassigned') ?></p>
                            <p><strong>Date:</strong> <?= date('F j, Y', strtotime($prescription['created_at'])) ?></p>
                        </div>
                    </div>
                </div>

                <?php if (!empty($prescription['notes'])): ?>
                <div style="margin-bottom: 25px;">
                    <h2 style="color: #374151; background: #f3f4f6; padding: 8px; border-left: 4px solid #f59e0b; font-size: 16px;">
                        CLINICAL NOTES & INSTRUCTIONS
                    </h2>
                    <div style="margin-top: 10px; padding: 12px; background: #fffbeb; border: 1px solid #fcd34d; border-radius: 6px;">
                        <p style="white-space: pre-line; line-height: 1.5; margin: 0;"><?= nl2br(addslashes($prescription['notes'])) ?></p>
                    </div>
                </div>
                <?php endif; ?>

                <div style="margin-bottom: 25px;">
                    <h2 style="color: #374151; background: #f3f4f6; padding: 8px; border-left: 4px solid #8b5cf6; font-size: 16px;">
                        PRESCRIBED MEDICATIONS (<?= count($items) ?>)
                    </h2>
                    <div style="margin-top: 10px;">
                        <table style="width: 100%; border-collapse: collapse;">
                            <thead>
                                <tr style="background-color: #f9fafb;">
                                    <th style="border: 1px solid #e5e7eb; padding: 8px; text-align: left; font-size: 12px;">Medication</th>
                                    <th style="border: 1px solid #e5e7eb; padding: 8px; text-align: left; font-size: 12px;">Dosage</th>
                                    <th style="border: 1px solid #e5e7eb; padding: 8px; text-align: left; font-size: 12px;">Frequency</th>
                                    <th style="border: 1px solid #e5e7eb; padding: 8px; text-align: left; font-size: 12px;">Duration</th>
                                    <th style="border: 1px solid #e5e7eb; padding: 8px; text-align: left; font-size: 12px;">Instructions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($items as $item): ?>
                                <tr>
                                    <td style="border: 1px solid #e5e7eb; padding: 8px; font-size: 12px;">
                                        <strong><?= addslashes($item['drug_name']) ?></strong>
                                    </td>
                                    <td style="border: 1px solid #e5e7eb; padding: 8px; font-size: 12px;"><?= addslashes($item['dosage']) ?></td>
                                    <td style="border: 1px solid #e5e7eb; padding: 8px; font-size: 12px;"><?= addslashes($item['frequency'] ?? 'As directed') ?></td>
                                    <td style="border: 1px solid #e5e7eb; padding: 8px; font-size: 12px;"><?= addslashes($item['duration']) ?></td>
                                    <td style="border: 1px solid #e5e7eb; padding: 8px; font-size: 12px;"><?= addslashes($item['instructions'] ?? 'Take as prescribed') ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div style="margin-bottom: 20px;">
                    <h2 style="color: #374151; background: #f3f4f6; padding: 8px; border-left: 4px solid #ef4444; font-size: 16px;">
                        IMPORTANT MEDICAL NOTES
                    </h2>
                    <div style="margin-top: 10px; padding: 12px; background: #fef2f2; border: 1px solid #fecaca; border-radius: 6px;">
                        <ul style="margin: 0; padding-left: 20px; font-size: 12px; color: #dc2626;">
                            <li>Verify patient allergies before dispensing medications</li>
                            <li>Check for potential drug interactions with current medications</li>
                            <li>Provide clear usage instructions to the patient</li>
                            <li>Schedule follow-up appointment if necessary</li>
                            <li>This prescription is valid for 30 days from issue date</li>
                        </ul>
                    </div>
                </div>

                <div style="border-top: 1px solid #e5e7eb; padding-top: 15px; font-size: 11px; color: #6b7280;">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                        <div>
                            <p><strong>Doctor's Signature:</strong> _________________________</p>
                            <p style="margin-top: 20px;">Date: _________________________</p>
                        </div>
                        <div>
                            <p><strong>Patient's Signature:</strong> _________________________</p>
                            <p style="margin-top: 20px;">Date: _________________________</p>
                        </div>
                    </div>
                    <p style="text-align: center; margin-top: 20px; font-style: italic;">
                        This is an official medical prescription. Keep this document for your records.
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
                    <title>Prescription - #<?= $prescription['id'] ?></title>
                    <style>
                        @media print {
                            body { margin: 0.5cm; font-family: Arial, sans-serif; }
                            @page { margin: 0.5cm; }
                            h1 { color: #1f2937; }
                            h2 { color: #374151; }
                            table { font-size: 11px; }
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