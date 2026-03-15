<?php
require_once '../../app/config/config.php';
require_once '../../app/config/database.php';
require_once '../../app/models/Prescription.php';
require_once '../../app/helpers/auth.php';
requireLogin();

$prescriptionModel = new Prescription($pdo);

$user = $_SESSION['user'];
$role = $user['role'];
$userId = $user['id'];

$patients = $prescriptionModel->getPatients();
$staff = $prescriptionModel->getStaff();

// Determine doctor's staff_id (if logged in as doctor)
$doctorStaffId = null;
if ($role === 'doctor') {
    $stmt = $pdo->prepare("SELECT id FROM staff WHERE user_id = :uid LIMIT 1");
    $stmt->execute([':uid' => $userId]);
    $doctorStaffId = $stmt->fetchColumn();
}

// Appointments: filter by doctor if logged in as one
$appointments = ($role === 'doctor' && $doctorStaffId)
    ? $prescriptionModel->getAppointmentsByStaff($doctorStaffId)
    : $prescriptionModel->getAppointments();

include '../layouts/header.php';
include '../layouts/sidebar.php';
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <!-- Header Section -->
    <div class="mb-8">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
            <div class="mb-4 lg:mb-0">
                <div class="flex items-center space-x-3">
                    <div class="p-2 bg-indigo-600 rounded-xl shadow-lg">
                        <i class="fas fa-prescription text-white text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-gray-800">New Prescription</h1>
                        <p class="text-gray-500 mt-1">Create medication orders and treatment plans</p>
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
        <div class="px-6 py-5 border-b border-gray-200 bg-gradient-to-r from-indigo-600 to-indigo-700">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-white bg-opacity-20 rounded-xl flex items-center justify-center">
                        <i class="fas fa-file-medical text-white"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-white">Prescription Details</h2>
                        <p class="text-indigo-100 text-sm">Fill in the prescription information below</p>
                    </div>
                </div>
                <div class="hidden sm:block">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-white bg-opacity-20 text-white">
                        <i class="fas fa-plus-circle mr-1"></i>
                        New Prescription
                    </span>
                </div>
            </div>
        </div>

        <!-- Form Content -->
        <form action="../../app/controllers/PrescriptionController.php?action=store" method="POST" class="p-6 space-y-8">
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
                            <select id="patient-select" name="patient_id" required
                                class="custom-select2 w-full bg-white border border-gray-300 rounded-xl py-3.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm">
                                <option value="">-- Select Patient --</option>
                                <?php foreach ($patients as $p): ?>
                                    <option value="<?= $p['id'] ?>">
                                        <?= htmlspecialchars($p['full_name']) ?>
                                        <?php if (!empty($p['patient_status'])): ?>
                                            - <?= ucfirst($p['patient_status']) ?>
                                        <?php endif; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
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

                    <?php if ($role === 'doctor' && $doctorStaffId): ?>
                        <input type="hidden" name="staff_id" value="<?= $doctorStaffId ?>">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-3">Prescribing Doctor</label>
                            <div class="relative">
                                <input type="text" disabled value="<?= htmlspecialchars($user['username']) ?>"
                                    class="w-full bg-gray-50 border border-gray-300 rounded-xl pl-4 pr-10 py-3.5 text-gray-600 shadow-sm">
                                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                    <i class="fas fa-user-md text-gray-400"></i>
                                </div>
                            </div>
                            <p class="text-xs text-gray-500 mt-2">Automatically assigned as current doctor</p>
                        </div>
                    <?php else: ?>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-3">Prescribing Staff</label>
                            <div class="relative">
                                <select id="staff-select" name="staff_id"
                                    class="custom-select2 w-full bg-white border border-gray-300 rounded-xl py-3.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm">
                                    <option value="">-- Select Staff --</option>
                                    <?php foreach ($staff as $s): ?>
                                        <option value="<?= $s['id'] ?>">
                                            <?= htmlspecialchars($s['full_name']) ?>
                                            <?php if (!empty($s['department'])): ?>
                                                (<?= htmlspecialchars($s['department']) ?>)
                                            <?php endif; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    <?php endif; ?>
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
                            <select id="appointment-select" name="appointment_id"
                                class="custom-select2 w-full bg-white border border-gray-300 rounded-xl py-3.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm">
                                <option value="">-- None --</option>
                                <?php foreach ($appointments as $a): ?>
                                    <option value="<?= $a['id'] ?>"><?= htmlspecialchars($a['label']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <p class="text-xs text-gray-500 mt-2">Optional: Link this prescription to an appointment</p>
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
                                placeholder="Write prescription details, medication names, dosage, frequency, duration, and special instructions..."
                                class="w-full bg-white border border-gray-300 rounded-xl pl-4 pr-10 py-3.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm resize-none"></textarea>
                            <div class="absolute top-3 right-3">
                                <i class="fas fa-edit text-gray-400"></i>
                            </div>
                        </div>
                        <p class="text-xs text-gray-500 mt-2">Include medication names, dosage, frequency, duration, and special instructions</p>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 pt-8 border-t border-gray-200">
                <button type="submit"
                    class="inline-flex items-center justify-center space-x-3 bg-gradient-to-r from-indigo-600 to-indigo-700 hover:from-indigo-700 hover:to-indigo-800 text-white font-semibold py-3.5 px-8 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300 group flex-1">
                    <i class="fas fa-save group-hover:scale-110 transition-transform"></i>
                    <span>Save Prescription</span>
                </button>
                <a href="list.php"
                    class="inline-flex items-center justify-center space-x-3 bg-gradient-to-r from-gray-600 to-gray-700 hover:from-gray-700 hover:to-gray-800 text-white font-semibold py-3.5 px-8 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300 group flex-1">
                    <i class="fas fa-times group-hover:scale-110 transition-transform"></i>
                    <span>Cancel</span>
                </a>
            </div>
        </form>
    </div>

    <!-- Prescription Guidelines -->
    <div class="mt-8 bg-blue-50 rounded-2xl p-6 border border-blue-200">
        <div class="flex items-center space-x-3 mb-4">
            <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-lightbulb text-blue-600"></i>
            </div>
            <h3 class="text-lg font-semibold text-blue-800">Prescription Guidelines</h3>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 text-sm">
            <div class="bg-white rounded-lg p-3 border border-blue-100">
                <span class="font-medium text-blue-700">Required Information</span>
                <p class="text-blue-600 text-xs">Patient and prescription notes are mandatory</p>
            </div>
            <div class="bg-white rounded-lg p-3 border border-blue-100">
                <span class="font-medium text-blue-700">Medication Details</span>
                <p class="text-blue-600 text-xs">Include dosage, frequency, and duration</p>
            </div>
            <div class="bg-white rounded-lg p-3 border border-blue-100">
                <span class="font-medium text-blue-700">Special Instructions</span>
                <p class="text-blue-600 text-xs">Note any warnings or special conditions</p>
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

    /* Custom Select2 Styling */
    .custom-select2+.select2-container .select2-selection--single {
        height: 56px !important;
        border: 1px solid #d1d5db !important;
        border-radius: 12px !important;
        background-color: white !important;
        padding: 12px 16px !important;
        font-size: 14px !important;
        line-height: 1.5 !important;
        transition: all 0.2s ease-in-out !important;
    }

    .custom-select2+.select2-container .select2-selection--single:focus {
        outline: none !important;
        border-color: #3b82f6 !important;
        box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.2) !important;
    }

    .custom-select2+.select2-container .select2-selection--single .select2-selection__rendered {
        padding-left: 0 !important;
        padding-right: 24px !important;
        line-height: 32px !important;
    }

    .custom-select2+.select2-container .select2-selection--single .select2-selection__arrow {
        height: 56px !important;
        right: 12px !important;
    }

    .custom-select2+.select2-container .select2-selection--single .select2-selection__arrow b {
        border-color: #9ca3af transparent transparent transparent !important;
        border-width: 6px 6px 0 6px !important;
    }

    .custom-select2+.select2-container.select2-container--open .select2-selection--single .select2-selection__arrow b {
        border-color: transparent transparent #9ca3af transparent !important;
        border-width: 0 6px 6px 6px !important;
    }

    .custom-select2+.select2-container .select2-dropdown {
        border: 1px solid #d1d5db !important;
        border-radius: 12px !important;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05) !important;
        overflow: hidden !important;
    }

    .custom-select2+.select2-container .select2-results__option {
        padding: 12px 16px !important;
        font-size: 14px !important;
        transition: background-color 0.2s ease-in-out !important;
    }

    .custom-select2+.select2-container .select2-results__option--highlighted {
        background-color: #3b82f6 !important;
        color: white !important;
    }

    .custom-select2+.select2-container .select2-results__option[aria-selected=true] {
        background-color: #eff6ff !important;
        color: #1e40af !important;
    }

    .custom-select2+.select2-container .select2-search--dropdown .select2-search__field {
        border: 1px solid #d1d5db !important;
        border-radius: 8px !important;
        padding: 8px 12px !important;
        margin: 8px !important;
        font-size: 14px !important;
    }

    .custom-select2+.select2-container .select2-search--dropdown .select2-search__field:focus {
        outline: none !important;
        border-color: #3b82f6 !important;
        box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.2) !important;
    }

    /* Mobile optimizations */
    @media (max-width: 768px) {
        .max-w-7xl {
            padding-left: 1rem;
            padding-right: 1rem;
        }

        .custom-select2+.select2-container .select2-selection--single {
            height: 52px !important;
            padding: 10px 14px !important;
        }

        .custom-select2+.select2-container .select2-selection--single .select2-selection__arrow {
            height: 52px !important;
        }
    }
</style>

<!-- Include jQuery and Select2 -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        // Initialize Select2 for patient select
        $('#patient-select').select2({
            placeholder: "-- Select Patient --",
            allowClear: true,
            width: '100%',
            dropdownParent: $('#patient-select').parent()
        });

        // Initialize Select2 for staff select (only if it exists)
        if ($('#staff-select').length) {
            $('#staff-select').select2({
                placeholder: "-- Select Staff --",
                allowClear: true,
                width: '100%',
                dropdownParent: $('#staff-select').parent()
            });
        }

        // Initialize Select2 for appointment select
        $('#appointment-select').select2({
            placeholder: "-- None --",
            allowClear: true,
            width: '100%',
            dropdownParent: $('#appointment-select').parent()
        });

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