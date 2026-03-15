<?php
require_once '../../app/config/config.php';
require_once '../../app/config/database.php';
require_once '../../app/models/Rehabilitation.php';
require_once '../../app/helpers/auth.php';
requireLogin();

$rehabModel = new Rehabilitation($pdo);

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: list.php");
    exit;
}

// Fetch the existing session
$session = $rehabModel->find($id);
if (!$session) {
    header("Location: list.php?msg=Session not found");
    exit;
}

// Fetch patients, therapists, and treatment plans
$patients = $rehabModel->getPatients();
$therapists = $rehabModel->getTherapists();
$treatmentPlans = $rehabModel->getTreatmentPlansByPatient($session['patient_id']);

include '../layouts/header.php';
include '../layouts/sidebar.php';
?>

<!-- Include Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    /* Custom Select2 Styling to Match Our Design */
    .select2-container--default .select2-selection--single {
        background-color: white;
        border: 1px solid #d1d5db;
        border-radius: 12px;
        height: 52px;
        padding: 12px 16px;
        font-size: 14px;
        transition: all 0.2s ease-in-out;
    }

    .select2-container--default .select2-selection--single:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.1);
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #374151;
        line-height: 1.5;
        padding: 0;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 52px;
        right: 12px;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow b {
        border-color: #9ca3af transparent transparent transparent;
    }

    .select2-container--default.select2-container--open .select2-selection--single .select2-selection__arrow b {
        border-color: transparent transparent #9ca3af transparent;
    }

    /* Dropdown Styling */
    .select2-container--default .select2-results__option {
        padding: 12px 16px;
        font-size: 14px;
    }

    .select2-container--default .select2-results__option--highlighted[aria-selected] {
        background-color: #3b82f6;
        color: white;
    }

    .select2-container--default .select2-results__option[aria-selected=true] {
        background-color: #eff6ff;
        color: #1e40af;
    }

    .select2-dropdown {
        border: 1px solid #d1d5db;
        border-radius: 12px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }

    /* Search Box Styling */
    .select2-container--default .select2-search--dropdown .select2-search__field {
        border: 1px solid #d1d5db;
        border-radius: 8px;
        padding: 8px 12px;
        margin: 8px;
    }

    /* Hover States */
    .select2-container--default .select2-selection--single:hover {
        border-color: #9ca3af;
    }

    /* Error State */
    .select2-container--default .select2-selection--single.error {
        border-color: #ef4444;
        box-shadow: 0 0 0 2px rgba(239, 68, 68, 0.1);
    }

    /* Success State */
    .select2-container--default .select2-selection--single.success {
        border-color: #10b981;
        box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.1);
    }

    /* Custom animations */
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
        
        .select2-container--default .select2-selection--single {
            height: 48px;
            padding: 10px 14px;
        }
        
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 48px;
        }
    }

    /* Ensure proper spacing */
    .form-group {
        margin-bottom: 1.5rem;
    }
</style>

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
                        <h1 class="text-3xl font-bold text-gray-800">Edit Rehabilitation Session</h1>
                        <p class="text-gray-500 mt-1">Update the session details below</p>
                    </div>
                </div>
            </div>
            <div class="flex flex-col sm:flex-row gap-3">
                <a href="list.php"
                    class="inline-flex items-center justify-center space-x-3 bg-gradient-to-r from-gray-600 to-gray-700 hover:from-gray-700 hover:to-gray-800 text-white font-semibold py-3 px-6 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300 group">
                    <i class="fas fa-arrow-left group-hover:-translate-x-0.5 transition-transform"></i>
                    <span>Back to Sessions</span>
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
                        <i class="fas fa-dumbbell text-white"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-white">Update Session Information</h2>
                        <p class="text-teal-100 text-sm">Modify the rehabilitation session details below</p>
                    </div>
                </div>
                <div class="hidden sm:block">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-white bg-opacity-20 text-white">
                        <i class="fas fa-edit mr-1"></i>
                        Update Session
                    </span>
                </div>
            </div>
        </div>

        <!-- Form Content -->
        <form action="../../app/controllers/RehabController.php?action=update" method="POST" class="p-6 space-y-8">
            <input type="hidden" name="id" value="<?= $session['id'] ?>">

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Patient Information -->
                <div class="space-y-6">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-user-injured text-blue-600 text-sm"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800">Patient Information</h3>
                    </div>

                    <div class="form-group">
                        <label class="block text-sm font-medium text-gray-700 mb-3">
                            Patient <span class="text-red-500">*</span>
                        </label>
                        <select id="patient-select" name="patient_id" required class="custom-select">
                            <?php foreach ($patients as $p): ?>
                                <option value="<?= $p['id'] ?>" <?= $session['patient_id'] == $p['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($p['full_name']) ?>
                                    <?php if (!empty($p['patient_status'])): ?>
                                        - <?= ucfirst($p['patient_status']) ?>
                                    <?php endif; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- Therapist Information -->
                <div class="space-y-6">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-teal-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-user-md text-teal-600 text-sm"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800">Therapist Information</h3>
                    </div>

                    <div class="form-group">
                        <label class="block text-sm font-medium text-gray-700 mb-3">Therapist</label>
                        <select id="therapist-select" name="therapist_id" class="custom-select">
                            <option value="">-- Select Therapist --</option>
                            <?php foreach ($therapists as $t): ?>
                                <option value="<?= $t['id'] ?>" <?= $session['therapist_id'] == $t['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($t['name']) ?>
                                    <?php if (!empty($t['specialization'])): ?>
                                        (<?= htmlspecialchars($t['specialization']) ?>)
                                    <?php endif; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- Assistant Therapist Information -->
                <div class="space-y-6">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-pink-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-user-nurse text-pink-600 text-sm"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800">Assistant Therapist (Nurse)</h3>
                    </div>

                    <div class="form-group">
                        <label class="block text-sm font-medium text-gray-700 mb-3">Assistant Nurse</label>
                        <select id="assistant-therapist-select" name="assistant_therapist_id" class="custom-select">
                            <option value="">-- Select Assistant Nurse --</option>
                            <?php
                            $nurses = $rehabModel->getNurses();
                            foreach ($nurses as $nurse): ?>
                                <option value="<?= $nurse['id'] ?>" <?= $session['assistant_therapist_id'] == $nurse['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($nurse['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <p class="text-xs text-gray-500 mt-2">Optional: Select a nurse to assist with the session</p>
                    </div>
                </div>

                <!-- Session Details -->
                <div class="space-y-6">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-calendar-alt text-purple-600 text-sm"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800">Session Details</h3>
                    </div>

                    <div class="form-group">
                        <label class="block text-sm font-medium text-gray-700 mb-3">
                            Session Date <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="date" name="session_date" required
                                value="<?= htmlspecialchars($session['session_date']) ?>"
                                class="w-full bg-white border border-gray-300 rounded-xl pl-4 pr-10 py-3.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <i class="fas fa-calendar text-gray-400"></i>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="block text-sm font-medium text-gray-700 mb-3">Session Type</label>
                        <select name="session_type" class="custom-select">
                            <option value="">-- Select Session Type --</option>
                            <option value="individual" <?= ($session['session_type'] == 'individual') ? 'selected' : '' ?>>Individual</option>
                            <option value="group" <?= ($session['session_type'] == 'group') ? 'selected' : '' ?>>Group</option>
                        </select>
                    </div>
                </div>

                <!-- Therapy Information -->
                <div class="space-y-6">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-stethoscope text-green-600 text-sm"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800">Therapy Information</h3>
                    </div>

                    <div class="form-group">
                        <label class="block text-sm font-medium text-gray-700 mb-3">Therapy Type</label>
                        <div class="relative">
                            <input type="text" name="therapy_type"
                                value="<?= htmlspecialchars($session['therapy_type']) ?>"
                                class="w-full bg-white border border-gray-300 rounded-xl pl-4 pr-10 py-3.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <i class="fas fa-heartbeat text-gray-400"></i>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="block text-sm font-medium text-gray-700 mb-3">Duration (minutes)</label>
                        <div class="relative">
                            <input type="number" name="duration" min="10" max="240"
                                value="<?= htmlspecialchars($session['duration']) ?>"
                                class="w-full bg-white border border-gray-300 rounded-xl pl-4 pr-10 py-3.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <i class="fas fa-clock text-gray-400"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Treatment Plan -->
                <div class="space-y-6">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-orange-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-file-medical text-orange-600 text-sm"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800">Treatment Plan</h3>
                    </div>

                    <div class="form-group">
                        <label class="block text-sm font-medium text-gray-700 mb-3">Treatment Plan</label>
                        <select id="treatment-plan-select" name="treatment_plan_id" class="custom-select">
                            <option value="">-- Select Treatment Plan --</option>
                            <?php foreach ($treatmentPlans as $plan): ?>
                                <option value="<?= $plan['id'] ?>" <?= $session['treatment_plan_id'] == $plan['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($plan['plan_name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <p class="text-xs text-gray-500 mt-2">Plans are loaded automatically based on selected patient</p>
                    </div>
                </div>

                <!-- Progress & Attendance -->
                <div class="space-y-6">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-red-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-chart-line text-red-600 text-sm"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800">Progress & Attendance</h3>
                    </div>

                    <div class="form-group">
                        <label class="block text-sm font-medium text-gray-700 mb-3">
                            Progress Score (1-10) <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="number" name="progress_score" min="1" max="10" required
                                value="<?= htmlspecialchars($session['progress_score']) ?>"
                                class="w-full bg-white border border-gray-300 rounded-xl pl-4 pr-10 py-3.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <i class="fas fa-chart-bar text-gray-400"></i>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="block text-sm font-medium text-gray-700 mb-3">
                            Attendance <span class="text-red-500">*</span>
                        </label>
                        <select name="attendance" required class="custom-select">
                            <option value="">-- Select Attendance Status --</option>
                            <option value="present" <?= isset($session['attendance']) && $session['attendance'] === 'present' ? 'selected' : '' ?>>Present</option>
                            <option value="absent" <?= isset($session['attendance']) && $session['attendance'] === 'absent' ? 'selected' : '' ?>>Absent</option>
                        </select>
                    </div>
                </div>

                <!-- Session Notes -->
                <div class="space-y-6 lg:col-span-2">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-indigo-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-notes-medical text-indigo-600 text-sm"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800">Session Notes</h3>
                    </div>

                    <div class="form-group">
                        <label class="block text-sm font-medium text-gray-700 mb-3">Notes & Observations</label>
                        <div class="relative">
                            <textarea name="notes" rows="4"
                                class="w-full bg-white border border-gray-300 rounded-xl pl-4 pr-10 py-3.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm resize-none"><?= htmlspecialchars($session['notes']) ?></textarea>
                            <div class="absolute top-3 right-3">
                                <i class="fas fa-edit text-gray-400"></i>
                            </div>
                        </div>
                        <p class="text-xs text-gray-500 mt-2">Update exercises performed, patient response, and recommendations</p>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 pt-8 border-t border-gray-200">
                <button type="submit" name="update_session"
                    class="inline-flex items-center justify-center space-x-3 bg-gradient-to-r from-teal-600 to-teal-700 hover:from-teal-700 hover:to-teal-800 text-white font-semibold py-3.5 px-8 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300 group flex-1">
                    <i class="fas fa-save group-hover:scale-110 transition-transform"></i>
                    <span>Update Session</span>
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
            <h3 class="text-lg font-semibold text-blue-800">Current Session Information</h3>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
            <div class="bg-white rounded-lg p-3 border border-blue-100">
                <span class="font-medium text-blue-700">Session ID</span>
                <p class="text-blue-600 text-xs">#<?= htmlspecialchars($session['id']) ?></p>
            </div>
            <div class="bg-white rounded-lg p-3 border border-blue-100">
                <span class="font-medium text-blue-700">Created Date</span>
                <p class="text-blue-600 text-xs">
                    <?= $session['created_at'] ? date('M j, Y g:i A', strtotime($session['created_at'])) : 'Not available' ?>
                </p>
            </div>
            <div class="bg-white rounded-lg p-3 border border-blue-100">
                <span class="font-medium text-blue-700">Last Updated</span>
                <p class="text-blue-600 text-xs">
                    <?= $session['updated_at'] ? date('M j, Y g:i A', strtotime($session['updated_at'])) : 'Not updated' ?>
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Include jQuery and Select2 -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        // Initialize all Select2 dropdowns with custom styling
        $('.custom-select').select2({
            theme: 'default',
            width: '100%',
            placeholder: function() {
                return $(this).data('placeholder') || 'Select an option';
            },
            allowClear: true,
            dropdownParent: $(this).parent()
        });

        // Add custom classes to Select2 elements for styling
        $('.select2-container').addClass('w-full');
        
        // Dynamic treatment plan loading
        $('#patient-select').on('change', function() {
            const patientId = this.value;
            const planSelect = $('#treatment-plan-select');
            
            // Reset dropdown
            planSelect.empty().append('<option value="">-- Loading... --</option>');
            planSelect.trigger('change');

            if (!patientId) {
                planSelect.empty().append('<option value="">-- Select Treatment Plan --</option>');
                planSelect.trigger('change');
                return;
            }

            // AJAX call to fetch treatment plans
            fetch(`../../app/controllers/get_treatment_plans.php?patient_id=${patientId}`)
                .then(response => response.json())
                .then(data => {
                    planSelect.empty();
                    if (data.success && data.plans.length > 0) {
                        planSelect.append('<option value="">-- Select Treatment Plan --</option>');
                        data.plans.forEach(plan => {
                            planSelect.append(new Option(plan.plan_name, plan.id));
                        });
                    } else {
                        planSelect.append('<option value="">No treatment plans found</option>');
                    }
                    planSelect.trigger('change');
                })
                .catch(error => {
                    console.error('Error loading treatment plans:', error);
                    planSelect.empty().append('<option value="">Error loading treatment plans</option>');
                    planSelect.trigger('change');
                });
        });

        // Add focus styles
        $('.custom-select').on('select2:open', function() {
            $(this).siblings('.select2-container').find('.select2-selection').addClass('focus-ring');
        });

        $('.custom-select').on('select2:close', function() {
            $(this).siblings('.select2-container').find('.select2-selection').removeClass('focus-ring');
        });
    });

    // Add focus ring class for styling
    document.addEventListener('DOMContentLoaded', function() {
        const style = document.createElement('style');
        style.textContent = `
            .focus-ring {
                border-color: #3b82f6 !important;
                box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.1) !important;
            }
        `;
        document.head.appendChild(style);
    });
</script>

<?php include '../layouts/footer.php'; ?>