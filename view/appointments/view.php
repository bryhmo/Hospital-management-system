<?php
require_once '../../app/config/config.php';
require_once '../../app/config/database.php';
require_once '../../app/models/Appointment.php';
require_once '../../app/models/Patient.php';
require_once '../../app/models/Staff.php';
require_once '../../app/helpers/auth.php';

requireLogin();

$appointmentModel = new Appointment($pdo);
$patientModel = new Patient($pdo);
$staffModel = new Staff($pdo);
$userRole = $_SESSION['user']['role'];

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: manage.php');
    exit;
}

$appointment = $appointmentModel->findWithRelations($id);
if (!$appointment) {
    header('Location: manage.php?error=notfound');
    exit;
}

include '../layouts/header.php';
include '../layouts/sidebar.php';
?>

<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-8">
        <div class="mb-4 md:mb-0">
            <h1 class="text-3xl font-bold text-gray-900">Appointment Details</h1>
            <p class="text-gray-600 mt-2">Complete overview of this medical appointment</p>
        </div>
        <div class="flex space-x-3">
            <!-- <button onclick="exportAppointmentData()"
                class="inline-flex items-center space-x-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors duration-200 shadow-sm no-print">
                <i class="fas fa-file-export"></i>
                <span>Export Data</span>
            </button>
            <button onclick="refreshPage()"
                class="inline-flex items-center space-x-2 bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors duration-200 shadow-sm no-print">
                <i class="fas fa-sync-alt"></i>
                <span>Refresh</span>
            </button>
            <button onclick="printAppointmentDetails()"
                class="inline-flex items-center space-x-2 bg-purple-600 hover:bg-purple-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors duration-200 shadow-sm no-print">
                <i class="fas fa-print"></i>
                <span>Print</span>
            </button> -->
            <?php if ($userRole !== 'patient'): ?>
                <a href="edit.php?id=<?= $appointment['id'] ?>"
                    class="inline-flex items-center space-x-2 bg-teal-600 hover:bg-teal-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors duration-200 shadow-sm no-print">
                    <i class="fas fa-edit"></i>
                    <span>Edit</span>
                </a>
            <?php endif; ?>
            <a href="manage.php"
                class="inline-flex items-center space-x-2 bg-gray-600 hover:bg-gray-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors duration-200 shadow-sm no-print">
                <i class="fas fa-arrow-left"></i>
                <span>Back</span>
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content Column -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Appointment Overview Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-5">
                    <div class="flex items-center space-x-4">
                        <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center">
                            <i class="fas fa-calendar-check text-white text-2xl"></i>
                        </div>
                        <div class="flex-1">
                            <h2 class="text-2xl font-bold text-white">Appointment #<?= htmlspecialchars($appointment['id']) ?></h2>
                            <p class="text-blue-100 mt-1">Medical Consultation</p>
                        </div>
                        <div class="text-right">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-white text-blue-700">
                                <?= ucfirst($appointment['status']) ?>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="p-6 space-y-6">
                    <!-- Appointment Timeline -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-1">
                            <label class="block text-sm font-medium text-gray-500 mb-2">Appointment Date</label>
                            <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg border border-gray-200">
                                <i class="fas fa-calendar-day text-blue-500"></i>
                                <span class="text-gray-900 font-medium"><?= date('F j, Y', strtotime($appointment['appointment_date'])) ?></span>
                            </div>
                        </div>
                        <div class="space-y-1">
                            <label class="block text-sm font-medium text-gray-500 mb-2">Appointment Time</label>
                            <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg border border-gray-200">
                                <i class="fas fa-clock text-blue-500"></i>
                                <span class="text-gray-900 font-medium"><?= date('h:i A', strtotime($appointment['appointment_date'])) ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- Status Indicator -->
                    <div>
                        <label class="block text-sm font-medium text-gray-500 mb-2">Appointment Status</label>
                        <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-medium 
                            <?= match ($appointment['status']) {
                                'scheduled' => 'bg-blue-100 text-blue-800 border border-blue-200',
                                'completed' => 'bg-green-100 text-green-800 border border-green-200',
                                'cancelled' => 'bg-red-100 text-red-800 border border-red-200',
                                'confirmed' => 'bg-teal-100 text-teal-800 border border-teal-200',
                                default => 'bg-gray-100 text-gray-800 border border-gray-200'
                            } ?>">
                            <i class="fas fa-circle mr-2 text-xs"></i>
                            <?= ucfirst($appointment['status']) ?>
                        </span>
                    </div>

                    <!-- Purpose Section -->
                    <div>
                        <label class="block text-sm font-medium text-gray-500 mb-3 flex items-center">
                            <i class="fas fa-bullseye mr-2 text-purple-600"></i>
                            Appointment Purpose
                        </label>
                        <div class="bg-purple-50 rounded-lg p-4 border border-purple-200">
                            <p class="text-gray-700 leading-relaxed"><?= nl2br(htmlspecialchars($appointment['purpose'] ?: 'No purpose provided.')) ?></p>
                        </div>
                    </div>

                    <!-- Notes Section -->
                    <?php if (!empty($appointment['notes'])): ?>
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-3 flex items-center">
                                <i class="fas fa-sticky-note mr-2 text-yellow-600"></i>
                                Additional Notes
                            </label>
                            <div class="bg-yellow-50 rounded-lg p-4 border border-yellow-200">
                                <p class="text-gray-700 leading-relaxed"><?= nl2br(htmlspecialchars($appointment['notes'])) ?></p>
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
                            <h4 class="text-xl font-bold text-gray-900"><?= htmlspecialchars($appointment['patient_name']) ?></h4>
                            <p class="text-gray-600">Patient</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="space-y-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Gender</label>
                                <p class="text-gray-900"><?= ucfirst($appointment['patient_gender'] ?? 'N/A') ?></p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Age</label>
                                <p class="text-gray-900"><?= htmlspecialchars($appointment['patient_age'] ?? 'N/A') ?></p>
                            </div>
                        </div>
                        <div class="space-y-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Contact</label>
                                <p class="text-gray-900 flex items-center">
                                    <i class="fas fa-phone text-gray-400 mr-2"></i>
                                    <?= htmlspecialchars($appointment['patient_phone'] ?? 'N/A') ?>
                                </p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Email</label>
                                <p class="text-gray-900 flex items-center">
                                    <i class="fas fa-envelope text-gray-400 mr-2"></i>
                                    <?= htmlspecialchars($appointment['patient_email'] ?? 'N/A') ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Staff Information Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="border-b border-gray-200 px-6 py-4 bg-gray-50">
                    <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                        <i class="fas fa-user-md mr-2 text-blue-600"></i>
                        Healthcare Provider
                    </h3>
                </div>
                <div class="p-6">
                    <div class="flex items-center space-x-4 mb-4">
                        <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-user-md text-blue-600 text-xl"></i>
                        </div>
                        <div>
                            <h4 class="text-xl font-bold text-gray-900"><?= htmlspecialchars($appointment['staff_name']) ?></h4>
                            <p class="text-gray-600">Medical Professional</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="space-y-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Role</label>
                                <p class="text-gray-900"><?= htmlspecialchars($appointment['staff_role'] ?? 'N/A') ?></p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Department</label>
                                <p class="text-gray-900"><?= htmlspecialchars($appointment['department'] ?? 'N/A') ?></p>
                            </div>
                        </div>
                        <div class="space-y-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Specialization</label>
                                <p class="text-gray-900"><?= htmlspecialchars($appointment['specialization'] ?? 'N/A') ?></p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Qualification</label>
                                <p class="text-gray-900"><?= htmlspecialchars($appointment['qualification'] ?? 'N/A') ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar Column -->
        <div class="space-y-6">
            <!-- Quick Actions Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 no-print">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-bolt mr-2 text-teal-600"></i>
                    Quick Actions
                </h3>
                <div class="space-y-3">
                    <!-- Export Button -->
                    <button onclick="exportAppointmentData()" class="w-full flex items-center space-x-3 p-3 bg-blue-50 hover:bg-blue-100 rounded-lg transition-colors duration-200 border border-blue-100 cursor-pointer">
                        <i class="fas fa-file-export text-blue-600"></i>
                        <span class="text-blue-700 font-medium">Export Data</span>
                    </button>

                    <!-- Refresh Button -->
                    <button onclick="refreshPage()" class="w-full flex items-center space-x-3 p-3 bg-green-50 hover:bg-green-100 rounded-lg transition-colors duration-200 border border-green-100 cursor-pointer">
                        <i class="fas fa-sync-alt text-green-600"></i>
                        <span class="text-green-700 font-medium">Refresh Page</span>
                    </button>

                    <!-- Print Button -->
                    <button onclick="printAppointmentDetails()" class="w-full flex items-center space-x-3 p-3 bg-purple-50 hover:bg-purple-100 rounded-lg transition-colors duration-200 border border-purple-100 cursor-pointer">
                        <i class="fas fa-print text-purple-600"></i>
                        <span class="text-purple-700 font-medium">Print Details</span>
                    </button>
                </div>
            </div>

            <!-- Appointment Metadata Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-info-circle mr-2 text-gray-600"></i>
                    Appointment Details
                </h3>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Appointment ID:</span>
                        <span class="font-medium text-gray-900">#<?= $appointment['id'] ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Duration:</span>
                        <span class="font-medium text-gray-900">30 minutes</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Created:</span>
                        <span class="font-medium text-gray-900"><?= date('M j, Y', strtotime($appointment['created_at'] ?? 'now')) ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Last Updated:</span>
                        <span class="font-medium text-gray-900"><?= date('M j, Y', strtotime($appointment['updated_at'] ?? 'now')) ?></span>
                    </div>
                </div>
            </div>

            <!-- Danger Zone Card -->
            <div class="bg-white rounded-xl shadow-sm border border-red-200 p-6 no-print">
                <h3 class="text-lg font-semibold text-red-800 mb-4 flex items-center">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    Danger Zone
                </h3>
                <p class="text-sm text-gray-600 mb-4">This action cannot be undone. Please be certain.</p>
                <a href="../../app/controllers/AppointmentController.php?delete=<?= $appointment['id'] ?>"
                    onclick="return confirm('Are you sure you want to delete this appointment? This action cannot be undone.')"
                    class="w-full flex items-center justify-center space-x-2 bg-red-600 hover:bg-red-700 text-white font-medium py-2.5 px-4 rounded-lg transition-colors duration-200">
                    <i class="fas fa-trash"></i>
                    <span>Delete Appointment</span>
                </a>
            </div>
        </div>
    </div>
</div>

<style>
    @media print {
        .no-print {
            display: none !important;
        }

        body * {
            visibility: hidden;
        }

        .max-w-6xl,
        .max-w-6xl * {
            visibility: visible;
        }

        .max-w-6xl {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            max-width: none;
            padding: 0;
        }

        .bg-gradient-to-r {
            background: #2563eb !important;
        }

        .shadow-sm,
        .shadow {
            box-shadow: none !important;
            border: 1px solid #e5e7eb !important;
        }
    }
</style>

<script>
    // Function to export appointment data
    function exportAppointmentData() {
        // Show loading state
        const exportBtn = event.target.closest('button');
        const originalHtml = exportBtn.innerHTML;
        exportBtn.innerHTML = '<i class="fas fa-spinner fa-spin text-blue-600"></i><span class="text-blue-700 font-medium">Exporting...</span>';
        exportBtn.disabled = true;

        // Simulate export process (replace with actual export logic)
        setTimeout(() => {
            // Create a comprehensive CSV export
            const appointmentId = "<?= $appointment['id'] ?>";
            const patientName = "<?= addslashes($appointment['patient_name']) ?>";
            const staffName = "<?= addslashes($appointment['staff_name']) ?>";

            // Create CSV content
            const csvContent = [
                ['Appointment ID', 'Patient Name', 'Staff Name', 'Date', 'Time', 'Status', 'Purpose'],
                [
                    appointmentId,
                    patientName,
                    staffName,
                    "<?= date('Y-m-d', strtotime($appointment['appointment_date'])) ?>",
                    "<?= date('H:i', strtotime($appointment['appointment_date'])) ?>",
                    "<?= $appointment['status'] ?>",
                    "<?= addslashes($appointment['purpose']) ?>"
                ],
                [],
                ['Patient Information', ''],
                ['Gender', "<?= $appointment['patient_gender'] ?? 'N/A' ?>"],
                ['Age', "<?= $appointment['patient_age'] ?? 'N/A' ?>"],
                ['Phone', "<?= $appointment['patient_phone'] ?? 'N/A' ?>"],
                ['Email', "<?= $appointment['patient_email'] ?? 'N/A' ?>"],
                [],
                ['Staff Information', ''],
                ['Role', "<?= $appointment['staff_role'] ?? 'N/A' ?>"],
                ['Department', "<?= $appointment['department'] ?? 'N/A' ?>"],
                ['Specialization', "<?= $appointment['specialization'] ?? 'N/A' ?>"],
                ['Qualification', "<?= $appointment['qualification'] ?? 'N/A' ?>"],
                [],
                ['Additional Information', ''],
                ['Notes', "<?= addslashes($appointment['notes'] ?? 'No notes') ?>"],
                ['Created', "<?= date('Y-m-d H:i', strtotime($appointment['created_at'] ?? 'now')) ?>"],
                ['Updated', "<?= date('Y-m-d H:i', strtotime($appointment['updated_at'] ?? 'now')) ?>"]
            ].map(row => row.join(',')).join('\n');

            // Create and download file
            const blob = new Blob([csvContent], {
                type: 'text/csv'
            });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `appointment_${appointmentId}_${patientName.replace(/\s+/g, '_')}.csv`;
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            window.URL.revokeObjectURL(url);

            // Reset button
            exportBtn.innerHTML = originalHtml;
            exportBtn.disabled = false;

            // Show success message
            showNotification('Appointment data exported successfully!', 'success');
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

    // Function to print appointment details
    function printAppointmentDetails() {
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
                    Appointment Details - #<?= $appointment['id'] ?>
                </h1>
                
                <div style="margin-top: 20px;">
                    <h2 style="color: #374151; background: #f3f4f6; padding: 10px; border-left: 4px solid #2563eb;">
                        Appointment Information
                    </h2>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-top: 15px;">
                        <div>
                            <p><strong>Date:</strong> <?= date('F j, Y', strtotime($appointment['appointment_date'])) ?></p>
                            <p><strong>Time:</strong> <?= date('h:i A', strtotime($appointment['appointment_date'])) ?></p>
                            <p><strong>Status:</strong> <?= ucfirst($appointment['status']) ?></p>
                        </div>
                        <div>
                            <p><strong>Purpose:</strong> <?= addslashes($appointment['purpose']) ?></p>
                            <p><strong>Duration:</strong> 30 minutes</p>
                        </div>
                    </div>
                </div>

                <div style="margin-top: 25px;">
                    <h2 style="color: #374151; background: #f3f4f6; padding: 10px; border-left: 4px solid #10b981;">
                        Patient Information
                    </h2>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-top: 15px;">
                        <div>
                            <p><strong>Name:</strong> <?= addslashes($appointment['patient_name']) ?></p>
                            <p><strong>Gender:</strong> <?= ucfirst($appointment['patient_gender'] ?? 'N/A') ?></p>
                            <p><strong>Age:</strong> <?= $appointment['patient_age'] ?? 'N/A' ?></p>
                        </div>
                        <div>
                            <p><strong>Phone:</strong> <?= $appointment['patient_phone'] ?? 'N/A' ?></p>
                            <p><strong>Email:</strong> <?= $appointment['patient_email'] ?? 'N/A' ?></p>
                        </div>
                    </div>
                </div>

                <div style="margin-top: 25px;">
                    <h2 style="color: #374151; background: #f3f4f6; padding: 10px; border-left: 4px solid #3b82f6;">
                        Healthcare Provider
                    </h2>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-top: 15px;">
                        <div>
                            <p><strong>Name:</strong> <?= addslashes($appointment['staff_name']) ?></p>
                            <p><strong>Role:</strong> <?= $appointment['staff_role'] ?? 'N/A' ?></p>
                            <p><strong>Department:</strong> <?= $appointment['department'] ?? 'N/A' ?></p>
                        </div>
                        <div>
                            <p><strong>Specialization:</strong> <?= $appointment['specialization'] ?? 'N/A' ?></p>
                            <p><strong>Qualification:</strong> <?= $appointment['qualification'] ?? 'N/A' ?></p>
                        </div>
                    </div>
                </div>

                <?php if (!empty($appointment['notes'])): ?>
                <div style="margin-top: 25px;">
                    <h2 style="color: #374151; background: #f3f4f6; padding: 10px; border-left: 4px solid #f59e0b;">
                        Additional Notes
                    </h2>
                    <div style="margin-top: 10px; padding: 15px; background: #fffbeb; border: 1px solid #fcd34d;">
                        <p><?= nl2br(addslashes($appointment['notes'])) ?></p>
                    </div>
                </div>
                <?php endif; ?>

                <div style="margin-top: 30px; font-size: 12px; color: #6b7280; border-top: 1px solid #e5e7eb; padding-top: 15px;">
                    <p>Printed on: ${new Date().toLocaleString()}</p>
                    <p>Appointment ID: #<?= $appointment['id'] ?></p>
                </div>
            </div>
        `;

            const printWindow = window.open('', '_blank');
            printWindow.document.write(`
            <html>
                <head>
                    <title>Appointment Details - #<?= $appointment['id'] ?></title>
                    <style>
                        @media print {
                            body { margin: 1cm; font-family: Arial, sans-serif; }
                            @page { margin: 1cm; }
                            h1 { color: #1f2937; }
                            h2 { color: #374151; }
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