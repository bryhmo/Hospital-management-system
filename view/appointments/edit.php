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
$userId   = $_SESSION['user']['id'];

// Get doctor's staff ID if doctor is logged in
$staffId = null;
$currentDoctor = null;
if ($userRole === 'doctor') {
    $stmt = $pdo->prepare("SELECT id, full_name FROM staff WHERE user_id = :uid LIMIT 1");
    $stmt->execute([':uid' => $userId]);
    $currentDoctor = $stmt->fetch(PDO::FETCH_ASSOC);
    $staffId = $currentDoctor['id'] ?? null;
}

$id = $_GET['id'] ?? null;
$appointment = $appointmentModel->find($id);

if (!$appointment) {
    header("Location: manage.php?error=" . urlencode("Appointment not found."));
    exit;
}

$patients = $patientModel->all();
$staffMembers = $staffModel->all();

include '../layouts/header.php';
include '../layouts/sidebar.php';
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <!-- Header Section -->
    <div class="mb-8">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
            <div class="mb-4 lg:mb-0">
                <div class="flex items-center space-x-3">
                    <div class="p-2 bg-blue-600 rounded-xl shadow-lg">
                        <i class="fas fa-edit text-white text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-gray-800">Edit Appointment</h1>
                        <p class="text-gray-500 mt-1">Update appointment details and status</p>
                    </div>
                </div>
            </div>
            <div class="flex flex-col sm:flex-row gap-3">
                <a href="manage.php"
                    class="inline-flex items-center justify-center space-x-3 bg-gradient-to-r from-gray-600 to-gray-700 hover:from-gray-700 hover:to-gray-800 text-white font-semibold py-3 px-6 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300 group">
                    <i class="fas fa-arrow-left group-hover:-translate-x-0.5 transition-transform"></i>
                    <span>Back to Appointments</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Flash Messages -->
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
    <?php elseif (isset($_GET['success'])): ?>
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

    <!-- Main Form Card -->
    <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden hover:shadow-2xl transition-all duration-300">
        <!-- Card Header -->
        <div class="px-6 py-5 border-b border-gray-200 bg-gradient-to-r from-blue-600 to-blue-700">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-white bg-opacity-20 rounded-xl flex items-center justify-center">
                        <i class="fas fa-calendar-check text-white"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-white">Update Appointment Details</h2>
                        <p class="text-blue-100 text-sm">Modify the appointment information below</p>
                    </div>
                </div>
                <div class="hidden sm:block">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-white bg-opacity-20 text-white">
                        <i class="fas fa-user-shield mr-1"></i>
                        <?= ucfirst($userRole) ?> Access
                    </span>
                </div>
            </div>
        </div>

        <!-- Current Appointment Info -->
        <div class="px-6 py-4 bg-blue-50 border-b border-blue-200">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center space-x-4">
                    <div class="flex items-center space-x-2">
                        <span class="text-sm font-medium text-blue-800">Appointment ID:</span>
                        <span class="font-semibold text-blue-900">#<?= $appointment['id'] ?></span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span class="text-sm font-medium text-blue-800">Created:</span>
                        <span class="text-sm text-blue-700"><?= date('M d, Y', strtotime($appointment['created_at'])) ?></span>
                    </div>
                </div>
                <div class="mt-2 sm:mt-0">
                    <?php
                    $statusColors = [
                        'scheduled' => 'bg-blue-100 text-blue-800 border-blue-200',
                        'completed' => 'bg-green-100 text-green-800 border-green-200',
                        'cancelled' => 'bg-red-100 text-red-800 border-red-200'
                    ];
                    $statusColor = $statusColors[$appointment['status']] ?? 'bg-gray-100 text-gray-800 border-gray-200';
                    ?>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium border <?= $statusColor ?>">
                        <i class="fas fa-circle text-xs mr-2"></i>
                        <?= ucfirst($appointment['status']) ?>
                    </span>
                </div>
            </div>
        </div>

        <!-- Form Content -->
        <form action="../../app/controllers/AppointmentController.php" method="POST" class="p-6 space-y-8">
            <input type="hidden" name="id" value="<?= $appointment['id'] ?>">

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Patient Information -->
                <div class="space-y-6">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-user-injured text-blue-600 text-sm"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800">Patient Information</h3>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-3">Patient</label>
                        <div class="relative">
                            <select name="patient_id"
                                class="w-full bg-white border border-gray-300 rounded-xl pl-4 pr-10 py-3.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm appearance-none cursor-pointer">
                                <?php foreach ($patients as $patient): ?>
                                    <option value="<?= $patient['id'] ?>" <?= $appointment['patient_id'] == $patient['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($patient['full_name']) ?>
                                        <?php if (!empty($patient['patient_status'])): ?>
                                            (<?= ucfirst($patient['patient_status']) ?>)
                                        <?php endif; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <i class="fas fa-chevron-down text-gray-400"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Staff Information -->
                <div class="space-y-6">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-teal-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-user-md text-teal-600 text-sm"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800">Staff Information</h3>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-3">Staff Member</label>
                        <?php if ($userRole === 'doctor' && $staffId && $currentDoctor): ?>
                            <!-- For doctors: show only their name and make it read-only -->
                            <input type="hidden" name="staff_id" value="<?= $staffId ?>">
                            <div class="relative">
                                <input type="text" disabled
                                    value="<?= htmlspecialchars($currentDoctor['full_name']) ?>"
                                    class="w-full bg-gray-50 border border-gray-300 rounded-xl pl-4 pr-10 py-3.5 text-gray-600 shadow-sm">
                                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                    <i class="fas fa-user-md text-gray-400"></i>
                                </div>
                            </div>
                            <p class="text-xs text-gray-500 mt-2">You are the assigned staff member for this appointment</p>
                        <?php else: ?>
                            <!-- For non-doctors: show staff dropdown -->
                            <div class="relative">
                                <select name="staff_id"
                                    class="w-full bg-white border border-gray-300 rounded-xl pl-4 pr-10 py-3.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm appearance-none cursor-pointer">
                                    <?php foreach ($staffMembers as $staff): ?>
                                        <option value="<?= $staff['id'] ?>" <?= $appointment['staff_id'] == $staff['id'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($staff['full_name']) ?>
                                            (<?= htmlspecialchars($staff['department']) ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                    <i class="fas fa-chevron-down text-gray-400"></i>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Appointment Details -->
                <div class="space-y-6">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-clock text-purple-600 text-sm"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800">Appointment Details</h3>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-3">Date & Time</label>
                        <div class="relative">
                            <input type="datetime-local" name="appointment_date"
                                value="<?= date('Y-m-d\TH:i', strtotime($appointment['appointment_date'])) ?>"
                                class="w-full bg-white border border-gray-300 rounded-xl pl-4 pr-10 py-3.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <i class="fas fa-calendar text-gray-400"></i>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-3">Purpose</label>
                        <div class="relative">
                            <input type="text" name="purpose"
                                value="<?= htmlspecialchars($appointment['purpose']) ?>"
                                class="w-full bg-white border border-gray-300 rounded-xl pl-4 pr-10 py-3.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <i class="fas fa-bullseye text-gray-400"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Status & Notes -->
                <div class="space-y-6">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-tasks text-green-600 text-sm"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800">Status & Notes</h3>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-3">Status</label>
                        <div class="relative">
                            <select name="status"
                                class="w-full bg-white border border-gray-300 rounded-xl pl-4 pr-10 py-3.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm appearance-none cursor-pointer">
                                <option value="scheduled" <?= $appointment['status'] == 'scheduled' ? 'selected' : '' ?>>Scheduled</option>
                                <option value="completed" <?= $appointment['status'] == 'completed' ? 'selected' : '' ?>>Completed</option>
                                <option value="cancelled" <?= $appointment['status'] == 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <i class="fas fa-chevron-down text-gray-400"></i>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-3">Notes</label>
                        <div class="relative">
                            <textarea name="notes" rows="4"
                                class="w-full bg-white border border-gray-300 rounded-xl pl-4 pr-10 py-3.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm resize-none"><?= htmlspecialchars($appointment['notes']) ?></textarea>
                            <div class="absolute top-3 right-3">
                                <i class="fas fa-edit text-gray-400"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 pt-8 border-t border-gray-200">
                <button type="submit" name="update_appointment"
                    class="inline-flex items-center justify-center space-x-3 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold py-3.5 px-8 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300 group flex-1">
                    <i class="fas fa-save group-hover:scale-110 transition-transform"></i>
                    <span>Update Appointment</span>
                </button>
                <a href="manage.php"
                    class="inline-flex items-center justify-center space-x-3 bg-gradient-to-r from-gray-600 to-gray-700 hover:from-gray-700 hover:to-gray-800 text-white font-semibold py-3.5 px-8 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300 group flex-1">
                    <i class="fas fa-times group-hover:scale-110 transition-transform"></i>
                    <span>Cancel</span>
                </a>
            </div>
        </form>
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

<?php include '../layouts/footer.php'; ?>