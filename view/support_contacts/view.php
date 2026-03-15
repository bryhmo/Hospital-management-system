<?php
require_once '../../app/config/config.php';
require_once '../../app/config/database.php';
require_once '../../app/models/SupportContact.php';
require_once '../../app/helpers/auth.php';
requireLogin();

$model = new SupportContact($pdo);
$id = $_GET['id'] ?? null;
$contact = $model->find($id);
$userRole = $_SESSION['user']['role'];

include '../layouts/header.php';
include '../layouts/sidebar.php';
?>

<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-8">
        <div class="mb-4 md:mb-0">
            <h1 class="text-3xl font-bold text-gray-900">Support Contact Details</h1>
            <p class="text-gray-600 mt-2">Emergency contact and support person information</p>
        </div>
        <div class="flex space-x-3">
            <!-- <button onclick="exportContactData()"
                class="inline-flex items-center space-x-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors duration-200 shadow-sm">
                <i class="fas fa-file-export"></i>
                <span>Export Data</span>
            </button>
            <button onclick="refreshPage()"
                class="inline-flex items-center space-x-2 bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors duration-200 shadow-sm">
                <i class="fas fa-sync-alt"></i>
                <span>Refresh</span>
            </button>
            <button onclick="printContactDetails()"
                class="inline-flex items-center space-x-2 bg-purple-600 hover:bg-purple-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors duration-200 shadow-sm">
                <i class="fas fa-print"></i>
                <span>Print</span>
            </button> -->
            <?php if (in_array($userRole, ['admin'])): ?>
                <a href="edit.php?id=<?= htmlspecialchars($contact['id']) ?>"
                    class="inline-flex items-center space-x-2 bg-teal-600 hover:bg-teal-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors duration-200 shadow-sm">
                    <i class="fas fa-edit"></i>
                    <span>Edit Contact</span>
                </a>
            <?php endif; ?>
            <a href="list.php"
                class="inline-flex items-center space-x-2 bg-gray-600 hover:bg-gray-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors duration-200 shadow-sm">
                <i class="fas fa-arrow-left"></i>
                <span>Back to Contacts</span>
            </a>
        </div>
    </div>

    <?php if ($contact): ?>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Content Column -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Contact Overview Card -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="bg-gradient-to-r from-indigo-600 to-indigo-700 px-6 py-5">
                        <div class="flex items-center space-x-4">
                            <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center">
                                <i class="fas fa-user-friends text-white text-2xl"></i>
                            </div>
                            <div class="flex-1">
                                <h2 class="text-2xl font-bold text-white"><?= htmlspecialchars($contact['name']) ?></h2>
                                <p class="text-indigo-100 mt-1">Support Contact for Patient</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 space-y-6">
                        <!-- Contact Information Grid -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Patient</label>
                                    <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg border border-gray-200">
                                        <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                                            <i class="fas fa-user text-green-600"></i>
                                        </div>
                                        <span class="text-gray-900 font-medium"><?= htmlspecialchars($contact['patient_name']) ?></span>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Contact Name</label>
                                    <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg border border-gray-200">
                                        <i class="fas fa-user-circle text-indigo-500"></i>
                                        <span class="text-gray-900 font-medium"><?= htmlspecialchars($contact['name']) ?></span>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Relationship</label>
                                    <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg border border-gray-200">
                                        <i class="fas fa-heart text-red-500"></i>
                                        <span class="text-gray-900"><?= htmlspecialchars($contact['relation']) ?></span>
                                    </div>
                                </div>
                            </div>

                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Involvement Level</label>
                                    <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-medium 
                                        <?= $contact['involvement_level'] === 'high' ? 'bg-green-100 text-green-800 border border-green-200' : ($contact['involvement_level'] === 'medium' ? 'bg-yellow-100 text-yellow-800 border border-yellow-200' :
                                            'bg-blue-100 text-blue-800 border border-blue-200') ?>">
                                        <i class="fas 
                                            <?= $contact['involvement_level'] === 'high' ? 'fa-star' : ($contact['involvement_level'] === 'medium' ? 'fa-star-half-alt' : 'fa-circle') ?> mr-2 text-xs"></i>
                                        <?= ucfirst($contact['involvement_level']) ?> Involvement
                                    </span>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Contact Information</label>
                                    <div class="space-y-2">
                                        <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg border border-gray-200">
                                            <i class="fas fa-phone text-blue-500"></i>
                                            <span class="text-gray-900"><?= htmlspecialchars($contact['contact']) ?></span>
                                        </div>
                                        <?php if (!empty($contact['email'])): ?>
                                            <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg border border-gray-200">
                                                <i class="fas fa-envelope text-blue-500"></i>
                                                <span class="text-gray-900"><?= htmlspecialchars($contact['email']) ?></span>
                                            </div>
                                        <?php endif; ?>
                                        <?php if (!empty($contact['address'])): ?>
                                            <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg border border-gray-200">
                                                <i class="fas fa-map-marker-alt text-blue-500"></i>
                                                <span class="text-gray-900"><?= htmlspecialchars($contact['address']) ?></span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Notes Section -->
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-3 flex items-center">
                                <i class="fas fa-sticky-note mr-2 text-yellow-600"></i>
                                Additional Notes & Instructions
                            </label>
                            <div class="bg-yellow-50 rounded-lg p-4 border border-yellow-200">
                                <p class="text-gray-700 leading-relaxed whitespace-pre-line">
                                    <?= nl2br(htmlspecialchars($contact['notes'] ?: 'No additional notes provided for this contact.')) ?>
                                </p>
                            </div>
                        </div>

                        <!-- Support Contact Badge -->
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                            <div class="flex items-center">
                                <i class="fas fa-hands-helping text-blue-500 text-xl mr-3"></i>
                                <div>
                                    <h4 class="text-blue-800 font-semibold">Support Contact</h4>
                                    <p class="text-blue-700 text-sm mt-1">
                                        This person is designated as a support contact for the patient.
                                    </p>
                                </div>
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
                                <h4 class="text-xl font-bold text-gray-900"><?= htmlspecialchars($contact['patient_name']) ?></h4>
                                <p class="text-gray-600">Primary Patient</p>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                            <div class="space-y-2">
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Patient ID:</span>
                                    <span class="font-medium text-gray-900">#<?= htmlspecialchars($contact['patient_id'] ?? 'N/A') ?></span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Support Contacts:</span>
                                    <span class="font-medium text-gray-900"><?= htmlspecialchars($contact['total_contacts'] ?? '1') ?></span>
                                </div>
                            </div>
                            <div class="space-y-2">
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Status:</span>
                                    <span class="font-medium text-green-600">Active</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Last Updated:</span>
                                    <span class="font-medium text-gray-900"><?= date('M j, Y', strtotime($contact['updated_at'] ?? 'now')) ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar Column -->
            <div class="space-y-6">
                <!-- Contact Quick Stats -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-chart-pie mr-2 text-indigo-600"></i>
                        Contact Summary
                    </h3>
                    <div class="space-y-4">
                        <div class="flex justify-between items-center p-3 bg-indigo-50 rounded-lg">
                            <div class="flex items-center">
                                <i class="fas fa-user-friends text-indigo-600 mr-3"></i>
                                <span class="text-sm font-medium text-gray-700">Relationship</span>
                            </div>
                            <span class="bg-indigo-600 text-white text-sm font-bold px-2 py-1 rounded-full capitalize">
                                <?= htmlspecialchars($contact['relation']) ?>
                            </span>
                        </div>
                        <div class="flex justify-between items-center p-3 bg-green-50 rounded-lg">
                            <div class="flex items-center">
                                <i class="fas fa-signal text-green-600 mr-3"></i>
                                <span class="text-sm font-medium text-gray-700">Involvement</span>
                            </div>
                            <span class="bg-green-600 text-white text-sm font-bold px-2 py-1 rounded-full capitalize">
                                <?= htmlspecialchars($contact['involvement_level']) ?>
                            </span>
                        </div>
                        <div class="flex justify-between items-center p-3 bg-blue-50 rounded-lg">
                            <div class="flex items-center">
                                <i class="fas fa-phone-volume text-blue-600 mr-3"></i>
                                <span class="text-sm font-medium text-gray-700">Contact Type</span>
                            </div>
                            <span class="bg-blue-600 text-white text-sm font-bold px-2 py-1 rounded-full">
                                Support Contact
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
                        <a href="edit.php?id=<?= htmlspecialchars($contact['id']) ?>"
                            class="flex items-center space-x-3 p-3 bg-teal-50 hover:bg-teal-100 rounded-lg transition-colors duration-200 border border-teal-100">
                            <i class="fas fa-edit text-teal-600"></i>
                            <span class="text-teal-700 font-medium">Edit Contact</span>
                        </a>
                        <!-- Export Button -->
                        <button onclick="exportContactData()" class="w-full flex items-center space-x-3 p-3 bg-blue-50 hover:bg-blue-100 rounded-lg transition-colors duration-200 border border-blue-100 cursor-pointer">
                            <i class="fas fa-file-export text-blue-600"></i>
                            <span class="text-blue-700 font-medium">Export Data</span>
                        </button>

                        <!-- Refresh Button -->
                        <button onclick="refreshPage()" class="w-full flex items-center space-x-3 p-3 bg-green-50 hover:bg-green-100 rounded-lg transition-colors duration-200 border border-green-100 cursor-pointer">
                            <i class="fas fa-sync-alt text-green-600"></i>
                            <span class="text-green-700 font-medium">Refresh Page</span>
                        </button>

                        <!-- Print Button -->
                        <button onclick="printContactDetails()" class="w-full flex items-center space-x-3 p-3 bg-purple-50 hover:bg-purple-100 rounded-lg transition-colors duration-200 border border-purple-100 cursor-pointer">
                            <i class="fas fa-print text-purple-600"></i>
                            <span class="text-purple-700 font-medium">Print Details</span>
                        </button>
                    </div>
                </div>

                <!-- Contact Metadata -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-info-circle mr-2 text-gray-600"></i>
                        Contact Details
                    </h3>
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-500">Contact ID:</span>
                            <span class="font-medium text-gray-900">#<?= htmlspecialchars($contact['id']) ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Created:</span>
                            <span class="font-medium text-gray-900"><?= date('M j, Y', strtotime($contact['created_at'] ?? 'now')) ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Last Updated:</span>
                            <span class="font-medium text-gray-900"><?= date('M j, Y', strtotime($contact['updated_at'] ?? $contact['created_at'] ?? 'now')) ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Patient ID:</span>
                            <span class="font-medium text-gray-900">#<?= htmlspecialchars($contact['patient_id'] ?? 'N/A') ?></span>
                        </div>
                    </div>
                </div>

                <!-- Involvement Level Info -->
                <div class="bg-white rounded-xl shadow-sm border border-indigo-200 p-6">
                    <h3 class="text-lg font-semibold text-indigo-800 mb-4 flex items-center">
                        <i class="fas fa-info-circle mr-2"></i>
                        Involvement Level
                    </h3>
                    <div class="space-y-2 text-sm">
                        <?php if ($contact['involvement_level'] === 'high'): ?>
                            <p class="text-indigo-700">• Primary decision-maker</p>
                            <p class="text-indigo-700">• Daily involvement in care</p>
                            <p class="text-indigo-700">• Emergency contact person</p>
                            <p class="text-indigo-700">• Medical consent authority</p>
                        <?php elseif ($contact['involvement_level'] === 'medium'): ?>
                            <p class="text-indigo-700">• Regular check-ins</p>
                            <p class="text-indigo-700">• Weekly involvement</p>
                            <p class="text-indigo-700">• Support for major decisions</p>
                            <p class="text-indigo-700">• Secondary contact</p>
                        <?php else: ?>
                            <p class="text-indigo-700">• Occasional support</p>
                            <p class="text-indigo-700">• Monthly check-ins</p>
                            <p class="text-indigo-700">• Emotional support role</p>
                            <p class="text-indigo-700">• Limited medical input</p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Contact Protocols -->
                <div class="bg-white rounded-xl shadow-sm border border-blue-200 p-6">
                    <h3 class="text-lg font-semibold text-blue-800 mb-4 flex items-center">
                        <i class="fas fa-hands-helping mr-2"></i>
                        Contact Protocols
                    </h3>
                    <div class="space-y-2 text-sm text-blue-700">
                        <p>• Contact for patient updates</p>
                        <p>• Support for care decisions</p>
                        <p>• Emotional support provider</p>
                        <p>• Patient advocate role</p>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <!-- Contact Not Found -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8 text-center">
            <i class="fas fa-exclamation-triangle text-yellow-500 text-6xl mb-4"></i>
            <h3 class="text-xl font-semibold text-gray-900 mb-2">Contact Not Found</h3>
            <p class="text-gray-600 mb-6">The support contact you're trying to view does not exist.</p>
            <a href="list.php"
                class="inline-flex items-center space-x-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors duration-200 shadow-sm">
                <i class="fas fa-arrow-left"></i>
                <span>Back to Contacts</span>
            </a>
        </div>
    <?php endif; ?>
</div>

<script>
    // Function to export support contact data
    function exportContactData() {
        // Show loading state
        const exportBtn = event.target.closest('button');
        const originalHtml = exportBtn.innerHTML;
        exportBtn.innerHTML = '<i class="fas fa-spinner fa-spin text-blue-600"></i><span class="text-blue-700 font-medium">Exporting...</span>';
        exportBtn.disabled = true;

        // Simulate export process (replace with actual export logic)
        setTimeout(() => {
            // Create a comprehensive CSV export
            const contactId = "<?= $contact['id'] ?>";
            const contactName = "<?= addslashes($contact['name']) ?>";
            const patientName = "<?= addslashes($contact['patient_name']) ?>";
            const relationship = "<?= addslashes($contact['relation']) ?>";

            // Create CSV content
            const csvContent = [
                ['Contact ID', 'Contact Name', 'Patient Name', 'Relationship', 'Involvement Level', 'Phone', 'Email', 'Address'],
                [
                    contactId,
                    contactName,
                    patientName,
                    relationship,
                    "<?= ucfirst($contact['involvement_level']) ?>",
                    "<?= addslashes($contact['contact']) ?>",
                    "<?= addslashes($contact['email'] ?? 'N/A') ?>",
                    "<?= addslashes($contact['address'] ?? 'N/A') ?>"
                ],
                [],
                ['Patient Information', ''],
                ['Patient ID', "<?= $contact['patient_id'] ?? 'N/A' ?>"],
                ['Patient Name', patientName],
                [],
                ['Additional Notes', ''],
                ['Notes', "<?= addslashes($contact['notes'] ?? 'No additional notes provided') ?>"],
                [],
                ['Involvement Level Details', ''],
                <?php if ($contact['involvement_level'] === 'high'): ?>['High Involvement', 'Primary decision-maker, daily involvement in care, emergency contact person, medical consent authority'],
                <?php elseif ($contact['involvement_level'] === 'medium'): ?>['Medium Involvement', 'Regular check-ins, weekly involvement, support for major decisions, secondary contact'],
                <?php else: ?>['Low Involvement', 'Occasional support, monthly check-ins, emotional support role, limited medical input'],
                <?php endif; ?>[],
                ['Metadata', ''],
                ['Created', "<?= date('Y-m-d H:i', strtotime($contact['created_at'] ?? 'now')) ?>"],
                ['Updated', "<?= date('Y-m-d H:i', strtotime($contact['updated_at'] ?? $contact['created_at'] ?? 'now')) ?>"]
            ];

            // Convert to CSV string
            const csvString = csvContent.map(row => row.join(',')).join('\n');

            // Create and download file
            const blob = new Blob([csvString], {
                type: 'text/csv'
            });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `support_contact_${contactId}_${contactName.replace(/\s+/g, '_')}.csv`;
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            window.URL.revokeObjectURL(url);

            // Reset button
            exportBtn.innerHTML = originalHtml;
            exportBtn.disabled = false;

            // Show success message
            showNotification('Support contact data exported successfully!', 'success');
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

    // Function to print contact details
    function printContactDetails() {
        const printBtn = event.target.closest('button');
        const originalHtml = printBtn.innerHTML;
        printBtn.innerHTML = '<i class="fas fa-spinner fa-spin text-purple-600"></i><span class="text-purple-700 font-medium">Preparing...</span>';
        printBtn.disabled = true;

        setTimeout(() => {
            // Involvement level colors for print
            let involvementColor = '#6b7280';
            let involvementIcon = '●';
            if ("<?= $contact['involvement_level'] ?>" === 'high') {
                involvementColor = '#10b981';
                involvementIcon = '★';
            } else if ("<?= $contact['involvement_level'] ?>" === 'medium') {
                involvementColor = '#f59e0b';
                involvementIcon = '½';
            }

            // Create print-friendly version
            const printContent = document.createElement('div');
            printContent.innerHTML = `
            <div style="font-family: Arial, sans-serif; padding: 20px;">
                <div style="text-align: center; border-bottom: 2px solid #4f46e5; padding-bottom: 15px; margin-bottom: 20px;">
                    <h1 style="color: #1f2937; font-size: 28px; margin: 0;">SUPPORT CONTACT INFORMATION</h1>
                    <p style="color: #6b7280; margin: 5px 0;">Contact ID: #<?= $contact['id'] ?></p>
                    <p style="color: #6b7280; margin: 0;">Generated: <?= date('F j, Y', strtotime($contact['created_at'] ?? 'now')) ?></p>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 25px;">
                    <div>
                        <h2 style="color: #374151; background: #f3f4f6; padding: 8px; border-left: 4px solid #10b981; font-size: 16px;">
                            PATIENT INFORMATION
                        </h2>
                        <div style="margin-top: 10px;">
                            <p><strong>Patient Name:</strong> <?= addslashes($contact['patient_name']) ?></p>
                            <p><strong>Patient ID:</strong> #<?= $contact['patient_id'] ?? 'N/A' ?></p>
                        </div>
                    </div>
                    <div>
                        <h2 style="color: #374151; background: #f3f4f6; padding: 8px; border-left: 4px solid #4f46e5; font-size: 16px;">
                            CONTACT INFORMATION
                        </h2>
                        <div style="margin-top: 10px;">
                            <p><strong>Contact Name:</strong> <?= addslashes($contact['name']) ?></p>
                            <p><strong>Relationship:</strong> <?= addslashes($contact['relation']) ?></p>
                            <p><strong>Involvement:</strong> <span style="color: ${involvementColor}; font-weight: bold;">${involvementIcon} <?= ucfirst($contact['involvement_level']) ?></span></p>
                        </div>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 25px;">
                    <div>
                        <h2 style="color: #374151; background: #f3f4f6; padding: 8px; border-left: 4px solid #3b82f6; font-size: 16px;">
                            CONTACT DETAILS
                        </h2>
                        <div style="margin-top: 10px;">
                            <p><strong>Phone:</strong> <?= addslashes($contact['contact']) ?></p>
                            <?php if (!empty($contact['email'])): ?>
                            <p><strong>Email:</strong> <?= addslashes($contact['email']) ?></p>
                            <?php endif; ?>
                            <?php if (!empty($contact['address'])): ?>
                            <p><strong>Address:</strong> <?= addslashes($contact['address']) ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div>
                        <h2 style="color: #374151; background: #f3f4f6; padding: 8px; border-left: 4px solid #f59e0b; font-size: 16px;">
                            INVOLVEMENT LEVEL
                        </h2>
                        <div style="margin-top: 10px; padding: 12px; background: ${involvementColor}15; border: 1px solid ${involvementColor}50; border-radius: 6px;">
                            <?php if ($contact['involvement_level'] === 'high'): ?>
                            <p style="margin: 0; font-weight: bold; color: ${involvementColor};">High Involvement</p>
                            <p style="margin: 5px 0 0 0; font-size: 12px; color: #6b7280;">Primary decision-maker, daily involvement, emergency contact</p>
                            <?php elseif ($contact['involvement_level'] === 'medium'): ?>
                            <p style="margin: 0; font-weight: bold; color: ${involvementColor};">Medium Involvement</p>
                            <p style="margin: 5px 0 0 0; font-size: 12px; color: #6b7280;">Regular check-ins, weekly involvement, support for decisions</p>
                            <?php else: ?>
                            <p style="margin: 0; font-weight: bold; color: ${involvementColor};">Low Involvement</p>
                            <p style="margin: 5px 0 0 0; font-size: 12px; color: #6b7280;">Occasional support, monthly check-ins, emotional support</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div style="margin-bottom: 25px;">
                    <h2 style="color: #374151; background: #f3f4f6; padding: 8px; border-left: 4px solid #f59e0b; font-size: 16px;">
                        ADDITIONAL NOTES & INSTRUCTIONS
                    </h2>
                    <div style="margin-top: 10px; padding: 15px; background: #fffbeb; border: 1px solid #fcd34d; border-radius: 6px;">
                        <p style="line-height: 1.5; margin: 0;"><?= nl2br(addslashes($contact['notes'] ?? 'No additional notes provided for this contact.')) ?></p>
                    </div>
                </div>

                <div style="margin-bottom: 20px;">
                    <h2 style="color: #374151; background: #f3f4f6; padding: 8px; border-left: 4px solid #ef4444; font-size: 16px;">
                        CONTACT PROTOCOLS
                    </h2>
                    <div style="margin-top: 10px; padding: 12px; background: #fef2f2; border: 1px solid #fecaca; border-radius: 6px;">
                        <ul style="margin: 0; padding-left: 20px; font-size: 12px; color: #dc2626;">
                            <li>Contact for patient updates and care coordination</li>
                            <li>Support for medical and care decisions</li>
                            <li>Emotional support and patient advocacy</li>
                            <li>Coordinate with healthcare team as needed</li>
                        </ul>
                    </div>
                </div>

                <div style="border-top: 1px solid #e5e7eb; padding-top: 15px; font-size: 11px; color: #6b7280;">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                        <div>
                            <p><strong>Healthcare Provider:</strong> _________________________</p>
                            <p style="margin-top: 20px;">Date Verified: _________________________</p>
                        </div>
                        <div>
                            <p><strong>Contact Acknowledgment:</strong> _________________________</p>
                            <p style="margin-top: 20px;">Date: _________________________</p>
                        </div>
                    </div>
                    <p style="text-align: center; margin-top: 20px; font-style: italic;">
                        This document contains confidential support contact information for healthcare purposes.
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
                    <title>Support Contact - #<?= $contact['id'] ?></title>
                    <style>
                        @media print {
                            body { margin: 0.5cm; font-family: Arial, sans-serif; }
                            @page { margin: 0.5cm; }
                            h1 { color: #1f2937; }
                            h2 { color: #374151; }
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
