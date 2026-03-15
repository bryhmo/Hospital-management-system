<?php
require_once '../../app/config/config.php';
require_once '../../app/config/database.php';
require_once '../../app/models/Prescription.php';
require_once '../../app/helpers/auth.php';
requireLogin();

// Get user info from session
$user = $_SESSION['user'];
$role = $user['role'];
$userId = $user['id'];

// If doctor, get their corresponding staff_id
$doctorStaffId = null;
if ($role === 'doctor') {
    $stmt = $pdo->prepare("SELECT id FROM staff WHERE user_id = :uid LIMIT 1");
    $stmt->execute([':uid' => $userId]);
    $doctorStaffId = $stmt->fetchColumn();
}

$prescriptionModel = new Prescription($pdo);
$id = $_GET['id'] ?? null;
$prescription = $prescriptionModel->find($id);
$patients = $prescriptionModel->getPatients();
$staff = $prescriptionModel->getStaff();
$appointments = $prescriptionModel->getAppointments();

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
                        <h1 class="text-3xl font-bold text-gray-800">Edit Prescription</h1>
                        <p class="text-gray-500 mt-1">Update medication orders and treatment plans</p>
                    </div>
                </div>
            </div>
            <div class="flex flex-col sm:flex-row gap-3">
                <a href="list.php"
                    class="inline-flex items-center justify-center space-x-3 bg-gradient-to-r from-gray-600 to-gray-700 hover:from-gray-700 hover:to-gray-800 text-white font-semibold py-3 px-6 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300 group">
                    <i class="fas fa-arrow-left group-hover:-translate-x-0.5 transition-transform"></i>
                    <span>Back to Prescriptions</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Flash Messages -->
    <?php if (isset($_GET['success']) || isset($_GET['msg'])): ?>
        <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-lg mb-6 flex items-start shadow-sm transition-all duration-500 animate-fade-in">
            <i class="fas fa-check-circle mt-0.5 mr-3 text-lg text-green-500"></i>
            <div class="flex-1">
                <p class="font-medium"><?= htmlspecialchars($_GET['success'] ?? $_GET['msg']) ?></p>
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
                        <i class="fas fa-file-medical text-white"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-white">Update Prescription</h2>
                        <p class="text-teal-100 text-sm">Modify the prescription information below</p>
                    </div>
                </div>
                <div class="hidden sm:block">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-white bg-opacity-20 text-white">
                        <i class="fas fa-edit mr-1"></i>
                        Update Record
                    </span>
                </div>
            </div>
        </div>

        <!-- Form Content -->
        <form action="../../app/controllers/PrescriptionController.php?action=update" method="POST" class="p-6 space-y-8">
            <input type="hidden" name="id" value="<?= $prescription['id'] ?>">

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
                        <label class="block text-sm font-medium text-gray-700 mb-3">
                            Patient <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <select name="patient_id" required
                                class="w-full bg-white border border-gray-300 rounded-xl pl-4 pr-10 py-3.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm appearance-none cursor-pointer">
                                <?php foreach ($patients as $p): ?>
                                    <option value="<?= $p['id'] ?>" <?= $p['id'] == $prescription['patient_id'] ? 'selected' : '' ?>>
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
                    </div>
                </div>

                <!-- Prescriber Information -->
                <div class="space-y-6">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-teal-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-user-md text-teal-600 text-sm"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800">Prescriber Information</h3>
                    </div>

                    <div>

                        <?php if ($role === 'doctor' && $doctorStaffId): ?>
                            <!-- Doctor: Static display, cannot edit -->
                            <input type="hidden" name="staff_id" value="<?= htmlspecialchars($doctorStaffId) ?>">
                            <label class="block text-sm font-medium text-gray-700 mb-3">Prescribing Doctor</label>
                            <div class="relative">
                                <?php
                                // Find doctor info in staff list
                                $doctor = array_filter($staff, fn($s) => $s['id'] == $doctorStaffId);
                                $doctor = reset($doctor);
                                ?>
                                <input type="text" disabled
                                    value="<?= htmlspecialchars($doctor['full_name'] ?? $user['username']) ?><?= !empty($doctor['department']) ? ' (' . htmlspecialchars($doctor['department']) . ')' : '' ?>"
                                    class="w-full bg-gray-50 border border-gray-300 rounded-xl pl-4 pr-10 py-3.5 text-gray-600 shadow-sm cursor-not-allowed">
                                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                    <i class="fas fa-user-md text-gray-400"></i>
                                </div>
                            </div>
                            <p class="text-xs text-gray-500 mt-2">Automatically assigned as the current doctor</p>

                        <?php else: ?>
                            <!-- Admin (or other roles): Can select any staff -->
                            <label class="block text-sm font-medium text-gray-700 mb-3">Prescribing Staff</label>
                            <div class="relative">
                                <select name="staff_id"
                                    class="w-full bg-white border border-gray-300 rounded-xl pl-4 pr-10 py-3.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm appearance-none cursor-pointer">
                                    <option value="">-- None --</option>
                                    <?php foreach ($staff as $s): ?>
                                        <option value="<?= $s['id'] ?>" <?= $s['id'] == $prescription['staff_id'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($s['full_name']) ?>
                                            <?php if (!empty($s['department'])): ?>
                                                (<?= htmlspecialchars($s['department']) ?>)
                                            <?php endif; ?>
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

                <!-- Appointment Link -->
                <div class="space-y-6 lg:col-span-2">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-calendar-check text-purple-600 text-sm"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800">Appointment Link</h3>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-3">Linked Appointment</label>
                        <div class="relative">
                            <select name="appointment_id"
                                class="w-full bg-white border border-gray-300 rounded-xl pl-4 pr-10 py-3.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm appearance-none cursor-pointer">
                                <option value="">-- None --</option>
                                <?php foreach ($appointments as $a): ?>
                                    <option value="<?= $a['id'] ?>" <?= $a['id'] == $prescription['appointment_id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($a['label']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <i class="fas fa-chevron-down text-gray-400"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Prescription Details -->
                <div class="space-y-6 lg:col-span-2">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-file-medical-alt text-green-600 text-sm"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800">Prescription Details</h3>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-3">
                            Prescription Notes <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <textarea name="notes" rows="6" required
                                class="w-full bg-white border border-gray-300 rounded-xl pl-4 pr-10 py-3.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm resize-none"><?= htmlspecialchars($prescription['notes']) ?></textarea>
                            <div class="absolute top-3 right-3">
                                <i class="fas fa-edit text-gray-400"></i>
                            </div>
                        </div>
                        <p class="text-xs text-gray-500 mt-2">Update medication details, dosage, frequency, duration, and special instructions</p>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 pt-8 border-t border-gray-200">
                <button type="submit"
                    class="inline-flex items-center justify-center space-x-3 bg-gradient-to-r from-teal-600 to-teal-700 hover:from-teal-700 hover:to-teal-800 text-white font-semibold py-3.5 px-8 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300 group flex-1">
                    <i class="fas fa-save group-hover:scale-110 transition-transform"></i>
                    <span>Update Prescription</span>
                </button>
                <a href="list.php"
                    class="inline-flex items-center justify-center space-x-3 bg-gradient-to-r from-gray-600 to-gray-700 hover:from-gray-700 hover:to-gray-800 text-white font-semibold py-3.5 px-8 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300 group flex-1">
                    <i class="fas fa-times group-hover:scale-110 transition-transform"></i>
                    <span>Cancel</span>
                </a>
            </div>
        </form>
    </div>

    <!-- Current Information Reference -->
    <div class="mt-8 bg-blue-50 rounded-2xl p-6 border border-blue-200">
        <div class="flex items-center space-x-3 mb-4">
            <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-info-circle text-blue-600"></i>
            </div>
            <h3 class="text-lg font-semibold text-blue-800">Current Prescription Information</h3>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
            <div class="bg-white rounded-lg p-3 border border-blue-100">
                <span class="font-medium text-blue-700">Prescription ID</span>
                <p class="text-blue-600 text-xs">#<?= htmlspecialchars($prescription['id']) ?></p>
            </div>
            <div class="bg-white rounded-lg p-3 border border-blue-100">
                <span class="font-medium text-blue-700">Created Date</span>
                <p class="text-blue-600 text-xs">
                    <?= $prescription['created_at'] ? date('M j, Y g:i A', strtotime($prescription['created_at'])) : 'Not available' ?>
                </p>
            </div>
            <div class="bg-white rounded-lg p-3 border border-blue-100">
                <span class="font-medium text-blue-700">Last Updated</span>
                <p class="text-blue-600 text-xs">
                    <?= $prescription['updated_at'] ? date('M j, Y g:i A', strtotime($prescription['updated_at'])) : 'Not updated' ?>
                </p>
            </div>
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

        // Add character count for notes textarea
        const notesTextarea = document.querySelector('textarea[name="notes"]');
        const charCount = document.createElement('div');
        charCount.className = 'text-xs text-gray-500 mt-1 text-right';
        notesTextarea.parentNode.appendChild(charCount);

        function updateCharCount() {
            const length = notesTextarea.value.length;
            charCount.textContent = `${length} characters`;

            if (length < 10) {
                charCount.className = 'text-xs text-red-500 mt-1 text-right';
            } else if (length < 50) {
                charCount.className = 'text-xs text-yellow-500 mt-1 text-right';
            } else {
                charCount.className = 'text-xs text-green-500 mt-1 text-right';
            }
        }

        notesTextarea.addEventListener('input', updateCharCount);
        updateCharCount(); // Initial count
    });
</script>

<?php include '../layouts/footer.php'; ?>