<?php
require_once '../../app/config/config.php';
require_once '../../app/config/database.php';
require_once '../../app/models/Patient.php';
require_once '../../app/helpers/auth.php';
requireLogin();

$id = $_GET['id'] ?? null;
$patientModel = new Patient($pdo);
$patient = $patientModel->find($id);

$totalSpent = $patientModel->getTotalSpent($id);
$appointments = $patientModel->getAppointments($id);
$prescriptions = $patientModel->getPrescriptions($id);
$careTeams = $patientModel->getCareTeams($id);
$treatmentPlans = $patientModel->getTreatmentPlans($id);
$rehabSessions = $patientModel->getRehabSessions($id);
$assessments = $patientModel->getAssessments($id);
$nurseAssignments = $patientModel->getAllNurseAssignments($id);
$labTests = $patientModel->getLabTests($id);

include '../layouts/header.php';
include '../layouts/sidebar.php';
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-8">
        <div class="mb-4 md:mb-0">
            <h1 class="text-3xl font-bold text-gray-900">Patient Details</h1>
            <p class="text-gray-600 mt-2">Complete patient information and records</p>
        </div>
        <div class="flex space-x-3">
            <?php if ($role === 'admin'): ?>
                <a href="edit.php?id=<?= $id ?>"
                    class="inline-flex items-center space-x-2 bg-teal-600 hover:bg-teal-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors duration-200 shadow-sm">
                    <i class="fas fa-edit"></i>
                    <span>Edit Patient</span>
                </a>
            <?php endif; ?>
            <a href="list.php"
                class="inline-flex items-center space-x-2 bg-gray-600 hover:bg-gray-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors duration-200 shadow-sm">
                <i class="fas fa-arrow-left"></i>
                <span>Back to List</span>
            </a>
        </div>
    </div>

    <?php if ($patient): ?>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Column - Patient Information -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Basic Information Card -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4">
                        <h2 class="text-xl font-semibold text-white flex items-center">
                            <i class="fas fa-user-circle mr-2"></i>
                            Basic Information
                        </h2>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="space-y-1">
                                <label class="block text-sm font-medium text-gray-500">Full Name</label>
                                <p class="text-lg font-semibold text-gray-900"><?= htmlspecialchars($patient['full_name']) ?></p>
                            </div>
                            <div class="space-y-1">
                                <label class="block text-sm font-medium text-gray-500">Gender</label>
                                <p class="mt-1">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium 
                                        <?= $patient['gender'] === 'male' ? 'bg-blue-100 text-blue-800' : ($patient['gender'] === 'female' ? 'bg-pink-100 text-pink-800' : 'bg-gray-100 text-gray-800') ?>">
                                        <i class="fas fa-<?= $patient['gender'] === 'male' ? 'mars' : ($patient['gender'] === 'female' ? 'venus' : 'genderless') ?> mr-1"></i>
                                        <?= ucfirst($patient['gender']) ?>
                                    </span>
                                </p>
                            </div>
                            <div class="space-y-1">
                                <label class="block text-sm font-medium text-gray-500">Date of Birth</label>
                                <p class="text-gray-900 flex items-center">
                                    <i class="fas fa-birthday-cake text-gray-400 mr-2"></i>
                                    <?= htmlspecialchars($patient['dob']) ?>
                                </p>
                            </div>
                            <div class="space-y-1">
                                <label class="block text-sm font-medium text-gray-500">Emergency Contact</label>
                                <p class="text-gray-900 flex items-center">
                                    <i class="fas fa-phone text-gray-400 mr-2"></i>
                                    <?= htmlspecialchars($patient['emergency_contact']) ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Medical Information Card -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="bg-gradient-to-r from-green-600 to-green-700 px-6 py-4">
                        <h2 class="text-xl font-semibold text-white flex items-center">
                            <i class="fas fa-heartbeat mr-2"></i>
                            Medical Information
                        </h2>
                    </div>
                    <div class="p-6 space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-2">Diagnosis</label>
                            <div class="p-4 bg-gray-50 rounded-lg border border-gray-200">
                                <p class="text-gray-700"><?= htmlspecialchars($patient['diagnosis']) ?></p>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="space-y-1">
                                <label class="block text-sm font-medium text-gray-500">Admission Date</label>
                                <p class="text-gray-900 flex items-center">
                                    <i class="fas fa-sign-in-alt text-gray-400 mr-2"></i>
                                    <?= htmlspecialchars($patient['admission_date']) ?>
                                </p>
                            </div>
                            <div class="space-y-1">
                                <label class="block text-sm font-medium text-gray-500">Discharge Date</label>
                                <p class="text-gray-900 flex items-center">
                                    <i class="fas fa-sign-out-alt text-gray-400 mr-2"></i>
                                    <?= htmlspecialchars($patient['discharge_date'] ?? 'Not discharged') ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact Information Card -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="bg-gradient-to-r from-purple-600 to-purple-700 px-6 py-4">
                        <h2 class="text-xl font-semibold text-white flex items-center">
                            <i class="fas fa-address-book mr-2"></i>
                            Contact Information
                        </h2>
                    </div>
                    <div class="p-6">
                        <div class="space-y-1">
                            <label class="block text-sm font-medium text-gray-500">Address</label>
                            <div class="p-4 bg-gray-50 rounded-lg border border-gray-200 flex items-start">
                                <i class="fas fa-map-marker-alt text-gray-400 mr-3 mt-1"></i>
                                <p class="text-gray-700"><?= htmlspecialchars($patient['address']) ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Admin Only Sections -->
                <?php if ($role === 'admin'): ?>
                    <!-- Patient Summary Analytics -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-chart-bar mr-2 text-blue-600"></i>
                            Patient Summary
                        </h3>
                        <?php
                        $financial = $patientModel->getFinancialSummary($id);
                        $activity = $patientModel->getActivitySummary($id);
                        $avgScore = $patientModel->getAverageAssessmentScore($id);
                        $attendance = $patientModel->getSessionAttendance($id);
                        ?>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-4">
                                <div>
                                    <h4 class="font-semibold text-gray-900 mb-3 text-sm uppercase tracking-wide text-gray-500">Financial Overview</h4>
                                    <div class="space-y-2">
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Total Billed:</span>
                                            <span class="font-medium">₦<?= number_format($financial['totalBilled'], 2) ?></span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Total Paid:</span>
                                            <span class="font-medium text-green-600">₦<?= number_format($financial['totalPaid'], 2) ?></span>
                                        </div>
                                        <div class="flex justify-between border-t pt-2">
                                            <span class="text-gray-600">Outstanding Balance:</span>
                                            <span class="font-medium text-red-600">₦<?= number_format($financial['balance'], 2) ?></span>
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <h4 class="font-semibold text-gray-900 mb-3 text-sm uppercase tracking-wide text-gray-500">Treatment & Rehab</h4>
                                    <div class="space-y-2">
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Treatment Plans:</span>
                                            <span class="font-medium"><?= $activity['treatment_plans'] ?></span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Sessions Attended:</span>
                                            <span class="font-medium"><?= $attendance['present'] ?> / <?= $attendance['present'] + $attendance['absent'] ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="space-y-4">
                                <div>
                                    <h4 class="font-semibold text-gray-900 mb-3 text-sm uppercase tracking-wide text-gray-500">Hospital Activity</h4>
                                    <div class="space-y-2">
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Appointments:</span>
                                            <span class="font-medium"><?= $activity['appointments'] ?></span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Prescriptions:</span>
                                            <span class="font-medium"><?= $activity['prescriptions'] ?></span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Lab Tests:</span>
                                            <span class="font-medium"><?= $activity['lab_tests'] ?></span>
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <h4 class="font-semibold text-gray-900 mb-3 text-sm uppercase tracking-wide text-gray-500">Psychological Assessments</h4>
                                    <div class="space-y-2">
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Assessments Done:</span>
                                            <span class="font-medium"><?= $activity['assessments'] ?></span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Average Score:</span>
                                            <span class="font-medium"><?= $avgScore ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                <?php endif; ?>

                <!-- Appointments Section -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="border-b border-gray-200 px-6 py-4 bg-gray-50">
                        <div class="flex justify-between items-center">
                            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                                <i class="fas fa-calendar-alt mr-2 text-blue-600"></i>
                                Appointments
                            </h3>
                            <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded-full">
                                <?= count($appointments) ?> records
                            </span>
                        </div>
                    </div>
                    <div class="p-6">
                        <?php if ($appointments): ?>
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead>
                                        <tr>
                                            <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date & Time</th>
                                            <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Purpose</th>
                                            <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Staff</th>
                                            <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        <?php foreach ($appointments as $appt): ?>
                                            <tr class="hover:bg-gray-50">
                                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">
                                                    <div class="font-medium"><?= htmlspecialchars($appt['appointment_date']) ?></div>
                                                    <div class="text-gray-500 text-xs"><?= htmlspecialchars($appt['appointment_time'] ?? '') ?></div>
                                                </td>
                                                <td class="px-4 py-3 text-sm text-gray-900"><?= htmlspecialchars($appt['purpose']) ?></td>
                                                <td class="px-4 py-3 text-sm text-gray-900">
                                                    <div class="font-medium"><?= htmlspecialchars($appt['staff_name'] ?? 'N/A') ?></div>
                                                    <div class="text-gray-500 text-xs"><?= htmlspecialchars($appt['department'] ?? '') ?></div>
                                                </td>
                                                <td class="px-4 py-3 whitespace-nowrap">
                                                    <?php
                                                    $statusConfig = [
                                                        'scheduled' => ['color' => 'bg-blue-100 text-blue-800', 'label' => 'Scheduled'],
                                                        'completed' => ['color' => 'bg-green-100 text-green-800', 'label' => 'Completed'],
                                                        'cancelled' => ['color' => 'bg-red-100 text-red-800', 'label' => 'Cancelled'],
                                                        'no_show' => ['color' => 'bg-yellow-100 text-yellow-800', 'label' => 'No Show']
                                                    ];
                                                    $status = $appt['status'] ?? 'scheduled';
                                                    $config = $statusConfig[$status] ?? $statusConfig['scheduled'];
                                                    ?>
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?= $config['color'] ?>">
                                                        <?= $config['label'] ?>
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

                <!-- Prescriptions Section -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="border-b border-gray-200 px-6 py-4 bg-gray-50">
                        <div class="flex justify-between items-center">
                            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                                <i class="fas fa-prescription mr-2 text-green-600"></i>
                                Prescriptions
                            </h3>
                            <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded-full">
                                <?= count($prescriptions) ?> records
                            </span>
                        </div>
                    </div>
                    <div class="p-6">
                        <?php if (!empty($prescriptions)): ?>
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead>
                                        <tr>
                                            <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Medication</th>
                                            <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dosage</th>
                                            <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Frequency</th>
                                            <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Prescribed By</th>
                                            <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        <?php foreach ($prescriptions as $prescription): ?>
                                            <tr class="hover:bg-gray-50">
                                                <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900"><?= $prescription['medication_name'] ?? 'N/A'; ?></td>
                                                <td class="px-4 py-3 text-sm text-gray-900"><?= $prescription['dosage'] ?? 'N/A'; ?></td>
                                                <td class="px-4 py-3 text-sm text-gray-900"><?= $prescription['frequency'] ?? 'N/A'; ?></td>
                                                <td class="px-4 py-3 text-sm text-gray-900"><?= $prescription['staff_name'] ?? 'Unknown'; ?></td>
                                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900"><?= $prescription['appointment_date'] ?? 'N/A'; ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-8">
                                <i class="fas fa-pills text-gray-300 text-4xl mb-3"></i>
                                <p class="text-gray-500">No prescriptions found.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Treatment Plans Section -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="border-b border-gray-200 px-6 py-4 bg-gray-50">
                        <div class="flex justify-between items-center">
                            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                                <i class="fas fa-clipboard-list mr-2 text-indigo-600"></i>
                                Treatment Plans
                            </h3>
                            <span class="bg-indigo-100 text-indigo-800 text-xs font-medium px-2.5 py-0.5 rounded-full">
                                <?= count($treatmentPlans) ?> plans
                            </span>
                        </div>
                    </div>
                    <div class="p-6">
                        <?php if (!empty($treatmentPlans)): ?>
                            <div class="space-y-4">
                                <?php foreach ($treatmentPlans as $plan): ?>
                                    <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition-colors">
                                        <div class="flex justify-between items-start mb-3">
                                            <h4 class="font-semibold text-gray-900 text-lg"><?= htmlspecialchars($plan['plan_name']) ?></h4>
                                            <?php
                                            $statusConfig = [
                                                'active' => ['color' => 'bg-green-100 text-green-800', 'label' => 'Active'],
                                                'completed' => ['color' => 'bg-blue-100 text-blue-800', 'label' => 'Completed'],
                                                'discontinued' => ['color' => 'bg-red-100 text-red-800', 'label' => 'Discontinued']
                                            ];
                                            $status = $plan['status'] ?? 'active';
                                            $config = $statusConfig[$status] ?? $statusConfig['active'];
                                            ?>
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?= $config['color'] ?>">
                                                <?= $config['label'] ?>
                                            </span>
                                        </div>
                                        <p class="text-gray-600 mb-3 text-sm"><?= htmlspecialchars($plan['description']) ?></p>
                                        <div class="grid grid-cols-2 gap-4 text-sm text-gray-500">
                                            <div class="flex items-center">
                                                <i class="fas fa-play-circle mr-2 text-gray-400"></i>
                                                <span>Start: <?= htmlspecialchars($plan['start_date']) ?></span>
                                            </div>
                                            <div class="flex items-center">
                                                <i class="fas fa-flag-checkered mr-2 text-gray-400"></i>
                                                <span>End: <?= htmlspecialchars($plan['end_date'] ?? 'Ongoing') ?></span>
                                            </div>
                                        </div>
                                        <?php if (!empty($plan['assigned_by'])): ?>
                                            <div class="mt-3 pt-3 border-t border-gray-200">
                                                <span class="text-xs text-gray-500">Assigned by: <?= htmlspecialchars($plan['assigned_by']) ?></span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-8">
                                <i class="fas fa-clipboard-list text-gray-300 text-4xl mb-3"></i>
                                <p class="text-gray-500">No treatment plans found.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Rehabilitation Sessions Section -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="border-b border-gray-200 px-6 py-4 bg-gray-50">
                        <div class="flex justify-between items-center">
                            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                                <i class="fas fa-dumbbell mr-2 text-orange-600"></i>
                                Rehabilitation Sessions
                            </h3>
                            <span class="bg-orange-100 text-orange-800 text-xs font-medium px-2.5 py-0.5 rounded-full">
                                <?= count($rehabSessions) ?> sessions
                            </span>
                        </div>
                    </div>
                    <div class="p-6">
                        <?php if (!empty($rehabSessions)): ?>
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead>
                                        <tr>
                                            <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                            <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Therapist</th>
                                            <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Attendance</th>
                                            <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Notes</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        <?php foreach ($rehabSessions as $session): ?>
                                            <tr class="hover:bg-gray-50">
                                                <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900">
                                                    <?= htmlspecialchars($session['session_date']) ?>
                                                </td>
                                                <td class="px-4 py-3 text-sm text-gray-900">
                                                    <?= htmlspecialchars($session['therapist_name'] ?? 'N/A') ?>
                                                </td>
                                                <td class="px-4 py-3 whitespace-nowrap">
                                                    <?php
                                                    $attendanceConfig = [
                                                        'present' => ['color' => 'bg-green-100 text-green-800', 'label' => 'Present'],
                                                        'absent' => ['color' => 'bg-red-100 text-red-800', 'label' => 'Absent'],
                                                        'late' => ['color' => 'bg-yellow-100 text-yellow-800', 'label' => 'Late']
                                                    ];
                                                    $attendance = $session['attendance'] ?? 'present';
                                                    $config = $attendanceConfig[$attendance] ?? $attendanceConfig['present'];
                                                    ?>
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?= $config['color'] ?>">
                                                        <?= $config['label'] ?>
                                                    </span>
                                                </td>
                                                <td class="px-4 py-3 text-sm text-gray-600 max-w-xs truncate">
                                                    <?= htmlspecialchars($session['notes'] ?? 'No notes') ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-8">
                                <i class="fas fa-dumbbell text-gray-300 text-4xl mb-3"></i>
                                <p class="text-gray-500">No rehabilitation sessions found.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Lab Tests Section -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="border-b border-gray-200 px-6 py-4 bg-gray-50">
                        <div class="flex justify-between items-center">
                            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                                <i class="fas fa-flask mr-2 text-red-600"></i>
                                Laboratory Tests
                            </h3>
                            <span class="bg-red-100 text-red-800 text-xs font-medium px-2.5 py-0.5 rounded-full">
                                <?= count($labTests) ?> tests
                            </span>
                        </div>
                    </div>
                    <div class="p-6">
                        <?php if (!empty($labTests)): ?>
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead>
                                        <tr>
                                            <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Test Name</th>
                                            <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Requested Date</th>
                                            <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                            <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Results</th>
                                            <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Requested By</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        <?php foreach ($labTests as $test): ?>
                                            <tr class="hover:bg-gray-50">
                                                <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900">
                                                    <?= htmlspecialchars($test['test_name'] ?? 'N/A') ?>
                                                </td>
                                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">
                                                    <?= htmlspecialchars($test['created_at'] ?? 'N/A') ?>
                                                </td>
                                                <td class="px-4 py-3 whitespace-nowrap">
                                                    <?php
                                                    $statusConfig = [
                                                        'pending' => ['color' => 'bg-yellow-100 text-yellow-800', 'label' => 'Pending'],
                                                        'completed' => ['color' => 'bg-green-100 text-green-800', 'label' => 'Completed'],
                                                        'cancelled' => ['color' => 'bg-red-100 text-red-800', 'label' => 'Cancelled']
                                                    ];
                                                    $status = $test['status'] ?? 'pending';
                                                    $config = $statusConfig[$status] ?? $statusConfig['pending'];
                                                    ?>
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?= $config['color'] ?>">
                                                        <?= $config['label'] ?>
                                                    </span>
                                                </td>
                                                <td class="px-4 py-3 text-sm text-gray-600">
                                                    <?= !empty($test['result']) ? htmlspecialchars($test['result']) : 'Not available' ?>
                                                </td>
                                                <td class="px-4 py-3 text-sm text-gray-900">
                                                    <?= htmlspecialchars($test['ordered_by'] ?? 'N/A') ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-8">
                                <i class="fas fa-flask text-gray-300 text-4xl mb-3"></i>
                                <p class="text-gray-500">No laboratory tests found.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

            </div>

            <!-- Right Column - Sidebar -->
            <div class="space-y-6">
                <!-- Patient Status Card -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-clipboard-check mr-2 text-blue-600"></i>
                        Patient Status
                    </h3>
                    <?php
                    $today = new DateTime();
                    $dischargeDate = !empty($patient['discharge_date']) ? new DateTime($patient['discharge_date']) : null;

                    if (!$dischargeDate) {
                        // No discharge date → still admitted
                        $status = 'Currently Admitted';
                        $color = 'blue';
                        $icon = 'hospital';
                        $extra = "Admitted on " . htmlspecialchars($patient['admission_date']);
                    } elseif ($dischargeDate > $today) {
                        // Discharge date is in the future → pending
                        $interval = $today->diff($dischargeDate);
                        $daysLeft = $interval->days;
                        $status = "Pending Discharge (" . $daysLeft . " day" . ($daysLeft > 1 ? "s" : "") . " left)";
                        $color = 'yellow';
                        $icon = 'hourglass-half';
                        $extra = "Scheduled for " . htmlspecialchars($patient['discharge_date']);
                    } elseif ($dischargeDate->format('Y-m-d') === $today->format('Y-m-d')) {
                        // Discharge date is today → show as "today"
                        $status = "Discharging Today";
                        $color = 'orange';
                        $icon = 'clock';
                        $extra = "Expected discharge: today (" . htmlspecialchars($patient['discharge_date']) . ")";
                    } else {
                        // Discharge date passed → discharged
                        $status = 'Discharged';
                        $color = 'green';
                        $icon = 'check-circle';
                        $extra = htmlspecialchars($patient['discharge_date']);
                    }
                    ?>

                    <div class="text-center py-4">
                        <div class="w-16 h-16 bg-<?= $color ?>-100 rounded-full flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-<?= $icon ?> text-<?= $color ?>-600 text-2xl"></i>
                        </div>
                        <p class="text-<?= $color ?>-700 font-semibold text-lg"><?= $status ?></p>
                        <p class="text-sm text-gray-500 mt-2"><?= $extra ?></p>
                    </div>
                </div>

                <!-- Quick Actions Card -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-bolt mr-2 text-teal-600"></i>
                        Quick Actions
                    </h3>
                    <div class="space-y-3">
                        <!-- Export Button -->
                        <button onclick="exportPatientData()" class="w-full flex items-center space-x-3 p-3 bg-blue-50 hover:bg-blue-100 rounded-lg transition-colors duration-200 border border-blue-100 cursor-pointer">
                            <i class="fas fa-file-export text-blue-600"></i>
                            <span class="text-blue-700 font-medium">Export Data</span>
                        </button>

                        <!-- Refresh Button -->
                        <button onclick="refreshPage()" class="w-full flex items-center space-x-3 p-3 bg-green-50 hover:bg-green-100 rounded-lg transition-colors duration-200 border border-green-100 cursor-pointer">
                            <i class="fas fa-sync-alt text-green-600"></i>
                            <span class="text-green-700 font-medium">Refresh Page</span>
                        </button>

                        <!-- Print Button -->
                        <button onclick="printPatientDetails()" class="w-full flex items-center space-x-3 p-3 bg-purple-50 hover:bg-purple-100 rounded-lg transition-colors duration-200 border border-purple-100 cursor-pointer">
                            <i class="fas fa-print text-purple-600"></i>
                            <span class="text-purple-700 font-medium">Print Details</span>
                        </button>
                    </div>
                </div>

                <!-- Nurse Assignments Section - SHOW UPCOMING ACTIVE IN CHRONOLOGICAL ORDER -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="border-b border-gray-200 px-6 py-4 bg-gray-50">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center justify-between">
                            <span class="flex items-center">
                                <i class="fas fa-user-nurse mr-2 text-purple-600"></i>
                                Upcoming Nurses
                            </span>
                            <a href="nurse-assignments.php?patient_id=<?= $id ?>"
                                class="inline-flex items-center space-x-1 bg-purple-600 hover:bg-purple-700 text-white text-xs font-semibold py-1 px-2 rounded-lg transition-colors duration-200">
                                <i class="fas fa-plus text-xs"></i>
                                <span>Manage</span>
                            </a>
                        </h3>
                    </div>
                    <div class="p-4">
                        <?php
                        // Get upcoming active assignments in chronological order
                        $upcomingAssignments = $patientModel->getUpcomingNurseAssignments($id, 3);
                        if ($upcomingAssignments):
                        ?>
                            <div class="space-y-3">
                                <?php foreach ($upcomingAssignments as $assignment):
                                    $assignmentDate = new DateTime($assignment['assignment_date']);
                                    $today = new DateTime();
                                    $isToday = $assignmentDate->format('Y-m-d') === $today->format('Y-m-d');
                                    $isTomorrow = $assignmentDate->format('Y-m-d') === $today->modify('+1 day')->format('Y-m-d');

                                    // Reset today for next iteration
                                    $today = new DateTime();
                                ?>
                                    <div class="bg-gray-50 rounded-lg border border-gray-200 p-3">
                                        <div class="flex items-center justify-between mb-2">
                                            <h4 class="font-semibold text-gray-900 text-sm flex items-center truncate">
                                                <i class="fas fa-user-nurse text-purple-600 mr-2 text-xs"></i>
                                                <span class="truncate"><?= htmlspecialchars($assignment['nurse_name']) ?></span>
                                            </h4>
                                            <div class="flex flex-col items-end space-y-1">
                                                <!-- Date badge with relative time -->
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium 
                                    <?php if ($isToday): ?>
                                        bg-blue-100 text-blue-800
                                    <?php elseif ($isTomorrow): ?>
                                        bg-green-100 text-green-800
                                    <?php else: ?>
                                        bg-gray-100 text-gray-800
                                    <?php endif; ?>">
                                                    <?php if ($isToday): ?>
                                                        Today
                                                    <?php elseif ($isTomorrow): ?>
                                                        Tomorrow
                                                    <?php else: ?>
                                                        <?= date('M j', strtotime($assignment['assignment_date'])) ?>
                                                    <?php endif; ?>
                                                </span>

                                                <!-- Shift badge -->
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium 
                                    <?= $assignment['shift'] === 'morning' ? 'bg-yellow-100 text-yellow-800' : ($assignment['shift'] === 'evening' ? 'bg-orange-100 text-orange-800' :
                                        'bg-indigo-100 text-indigo-800') ?>">
                                                    <i class="fas fa-<?= $assignment['shift'] === 'morning' ? 'sun' : ($assignment['shift'] === 'evening' ? 'moon' : 'star') ?> mr-1 text-xs"></i>
                                                    <?= ucfirst($assignment['shift']) ?>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="space-y-1 text-xs text-gray-600">
                                            <div class="flex justify-between">
                                                <span class="text-gray-500">Nurse:</span>
                                                <span class="font-medium text-right truncate ml-2" title="<?= htmlspecialchars($assignment['nurse_name']) ?>">
                                                    <?= htmlspecialchars($assignment['nurse_name']) ?>
                                                </span>
                                            </div>
                                            <div class="flex justify-between">
                                                <span class="text-gray-500">Department:</span>
                                                <span class="font-medium truncate ml-2" title="<?= htmlspecialchars($assignment['department']) ?>">
                                                    <?= htmlspecialchars($assignment['department']) ?>
                                                </span>
                                            </div>
                                            <?php if (!empty($assignment['notes'])): ?>
                                                <div class="mt-2 pt-2 border-t border-gray-200">
                                                    <p class="text-xs text-gray-500 truncate" title="<?= htmlspecialchars($assignment['notes']) ?>">
                                                        <strong>Note:</strong> <?= htmlspecialchars(substr($assignment['notes'], 0, 40)) ?><?= strlen($assignment['notes']) > 40 ? '...' : '' ?>
                                                    </p>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>

                                <!-- Show "View All" if there are more than 3 assignments -->
                                <?php
                                $allActiveAssignments = $patientModel->getNurseAssignments($id);
                                $activeCount = count(array_filter($allActiveAssignments, function ($assignment) {
                                    return $assignment['status'] === 'active';
                                }));

                                if ($activeCount > 3):
                                ?>
                                    <div class="text-center pt-2 border-t border-gray-200">
                                        <a href="nurse-assignments.php?patient_id=<?= $id ?>"
                                            class="text-purple-600 hover:text-purple-700 text-sm font-medium">
                                            View all <?= $activeCount ?> active assignments
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-6">
                                <i class="fas fa-user-nurse text-gray-300 text-3xl mb-2"></i>
                                <p class="text-gray-500 text-sm">No upcoming nurse assignments.</p>
                                <a href="nurse-assignments.php?patient_id=<?= $id ?>"
                                    class="inline-block mt-2 text-purple-600 hover:text-purple-700 text-sm font-medium">
                                    Assign a nurse
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Psychological Assessments Section -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="border-b border-gray-200 px-6 py-4 bg-gray-50">
                        <div class="flex justify-between items-center">
                            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                                <i class="fas fa-brain mr-2 text-teal-600"></i>
                                Psychological Assessments
                            </h3>
                            <span class="bg-teal-100 text-teal-800 text-xs font-medium px-2.5 py-0.5 rounded-full">
                                <?= count($assessments) ?> assessments
                            </span>
                        </div>
                    </div>
                    <div class="p-6">
                        <?php if (!empty($assessments)): ?>
                            <div class="space-y-4">
                                <?php foreach ($assessments as $assessment): ?>
                                    <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition-colors">
                                        <div class="flex justify-between items-start mb-3">
                                            <h4 class="font-semibold text-gray-900"><?= htmlspecialchars($assessment['assessment_type']) ?></h4>
                                            <div class="text-right">
                                                <div class="text-2xl font-bold <?= $assessment['score'] >= 7 ? 'text-green-600' : ($assessment['score'] >= 5 ? 'text-yellow-600' : 'text-red-600') ?>">
                                                    <?= htmlspecialchars($assessment['score']) ?>/10
                                                </div>
                                                <div class="text-xs text-gray-500 mt-1">
                                                    <?= $assessment['score'] >= 7 ? 'Excellent' : ($assessment['score'] >= 5 ? 'Good' : 'Needs Improvement') ?>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="grid grid-cols-1 gap-4 text-sm text-gray-600 mb-3">
                                            <div class="flex items-center">
                                                <i class="fas fa-calendar mr-2 text-gray-400"></i>
                                                <span>Assessed: <?= htmlspecialchars($assessment['assessed_on']) ?></span>
                                            </div>
                                            <?php if (!empty($assessment['assessed_by'])): ?>
                                                <div class="flex items-center">
                                                    <i class="fas fa-user-md mr-2 text-gray-400"></i>
                                                    <span>By: <?= htmlspecialchars($assessment['assessed_by']) ?></span>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        <?php if (!empty($assessment['remarks'])): ?>
                                            <div class="bg-gray-50 rounded p-3 mt-2">
                                                <p class="text-sm text-gray-600"><?= htmlspecialchars($assessment['remarks']) ?></p>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-8">
                                <i class="fas fa-brain text-gray-300 text-4xl mb-3"></i>
                                <p class="text-gray-500">No psychological assessments found.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Care Teams Section -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="border-b border-gray-200 px-6 py-4 bg-gray-50">
                        <div class="flex justify-between items-center">
                            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                                <i class="fas fa-users mr-2 text-purple-600"></i>
                                Care Teams
                            </h3>
                            <span class="bg-purple-100 text-purple-800 text-xs font-medium px-2.5 py-0.5 rounded-full">
                                <?= count($careTeams) ?> teams
                            </span>
                        </div>
                    </div>
                    <div class="p-6">
                        <?php if (!empty($careTeams)): ?>
                            <div class="grid grid-cols-1 md:grid-cols-1 lg:grid-cols-1 gap-4">
                                <?php foreach ($careTeams as $team): ?>
                                    <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                                        <h4 class="font-semibold text-gray-900 mb-2"><?= htmlspecialchars($team['team_name']) ?></h4>
                                        <p class="text-sm text-gray-600 mb-3"><?= htmlspecialchars($team['description'] ?? 'No description available') ?></p>
                                        <div class="flex items-center text-xs text-gray-500">
                                            <i class="fas fa-calendar mr-1"></i>
                                            <span>Active</span>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-8">
                                <i class="fas fa-users text-gray-300 text-4xl mb-3"></i>
                                <p class="text-gray-500">No care teams assigned.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Additional Info Card -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-info-circle mr-2 text-gray-600"></i>
                        Additional Information
                    </h3>
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-500">Patient ID:</span>
                            <span class="font-medium text-gray-900">#<?= $id ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Last Updated:</span>
                            <span class="font-medium text-gray-900"><?= date('M j, Y') ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Record Created:</span>
                            <span class="font-medium text-gray-900"><?= date('M j, Y', strtotime($patient['created_at'] ?? 'now')) ?></span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    <?php else: ?>
        <!-- Patient Not Found -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8 text-center max-w-md mx-auto">
            <i class="fas fa-exclamation-triangle text-yellow-500 text-6xl mb-4"></i>
            <h3 class="text-xl font-semibold text-gray-900 mb-2">Patient Not Found</h3>
            <p class="text-gray-600 mb-6">The patient you're looking for doesn't exist or has been removed.</p>
            <a href="list.php" class="inline-flex items-center space-x-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors duration-200 shadow-sm">
                <i class="fas fa-arrow-left"></i>
                <span>Back to Patients</span>
            </a>
        </div>
    <?php endif; ?>
</div>

<script>
    // Function to export patient data
    function exportPatientData() {
        // Show loading state
        const exportBtn = event.target.closest('button');
        const originalHtml = exportBtn.innerHTML;
        exportBtn.innerHTML = '<i class="fas fa-spinner fa-spin text-blue-600"></i><span class="text-blue-700 font-medium">Exporting...</span>';
        exportBtn.disabled = true;

        // Simulate export process (replace with actual export logic)
        setTimeout(() => {
            // Create a simple CSV export (you can enhance this with actual data)
            const patientName = "<?= addslashes($patient['full_name'] ?? 'Patient') ?>";
            const patientId = "<?= $id ?>";

            // Create CSV content
            const csvContent = [
                ['Patient ID', 'Name', 'Gender', 'DOB', 'Diagnosis', 'Admission Date', 'Discharge Date'],
                [patientId, patientName, "<?= $patient['gender'] ?>", "<?= $patient['dob'] ?>", "<?= addslashes($patient['diagnosis']) ?>", "<?= $patient['admission_date'] ?>", "<?= $patient['discharge_date'] ?? 'N/A' ?>"]
            ].map(row => row.join(',')).join('\n');

            // Create and download file
            const blob = new Blob([csvContent], {
                type: 'text/csv'
            });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `patient_${patientId}_${patientName.replace(/\s+/g, '_')}.csv`;
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            window.URL.revokeObjectURL(url);

            // Reset button
            exportBtn.innerHTML = originalHtml;
            exportBtn.disabled = false;

            // Show success message
            showNotification('Patient data exported successfully!', 'success');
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

    // Function to print patient details
    function printPatientDetails() {
        const printBtn = event.target.closest('button');
        const originalHtml = printBtn.innerHTML;
        printBtn.innerHTML = '<i class="fas fa-spinner fa-spin text-purple-600"></i><span class="text-purple-700 font-medium">Preparing...</span>';
        printBtn.disabled = true;

        setTimeout(() => {
            // Create print-friendly version
            const printContent = document.createElement('div');
            printContent.innerHTML = `
            <div style="font-family: Arial, sans-serif; padding: 20px;">
                <h1 style="color: #1f2937; border-bottom: 2px solid #3b82f6; padding-bottom: 10px;">Patient Details - <?= addslashes($patient['full_name']) ?></h1>
                <div style="margin-top: 20px;">
                    <h2 style="color: #374151;">Basic Information</h2>
                    <p><strong>Name:</strong> <?= addslashes($patient['full_name']) ?></p>
                    <p><strong>Gender:</strong> <?= ucfirst($patient['gender']) ?></p>
                    <p><strong>Date of Birth:</strong> <?= $patient['dob'] ?></p>
                    <p><strong>Emergency Contact:</strong> <?= $patient['emergency_contact'] ?></p>
                </div>
                <div style="margin-top: 20px;">
                    <h2 style="color: #374151;">Medical Information</h2>
                    <p><strong>Diagnosis:</strong> <?= addslashes($patient['diagnosis']) ?></p>
                    <p><strong>Admission Date:</strong> <?= $patient['admission_date'] ?></p>
                    <p><strong>Discharge Date:</strong> <?= $patient['discharge_date'] ?? 'Not discharged' ?></p>
                </div>
                <div style="margin-top: 20px;">
                    <h2 style="color: #374151;">Contact Information</h2>
                    <p><strong>Address:</strong> <?= addslashes($patient['address']) ?></p>
                </div>
                <div style="margin-top: 20px; font-size: 12px; color: #6b7280;">
                    <p>Printed on: ${new Date().toLocaleString()}</p>
                    <p>Patient ID: #<?= $id ?></p>
                </div>
            </div>
        `;

            const printWindow = window.open('', '_blank');
            printWindow.document.write(`
            <html>
                <head>
                    <title>Patient Details - <?= addslashes($patient['full_name']) ?></title>
                    <style>
                        @media print {
                            body { margin: 0; }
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