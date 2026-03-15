<?php
require_once '../../app/config/config.php';
require_once '../../app/config/database.php';
require_once '../../app/models/Rehabilitation.php';
require_once '../../app/helpers/auth.php';
requireLogin();

$user = $_SESSION['user'];
$role = $user['role'];

$rehabModel = new Rehabilitation($pdo);
$patients = $rehabModel->getPatients();
$therapists = $rehabModel->getTherapists();

// If logged-in user is a therapist, fetch their staff ID
$staffId = null;
if ($role === 'therapist') {
    $stmt = $pdo->prepare("SELECT id, full_name FROM staff WHERE user_id = :uid LIMIT 1");
    $stmt->execute([':uid' => $user['id']]);
    $therapistData = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($therapistData) {
        $staffId = $therapistData['id'];
        $therapistName = $therapistData['full_name'];
    }
}

include '../layouts/header.php';
include '../layouts/sidebar.php';
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <!-- Header Section -->
    <div class="mb-8">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
            <div class="mb-4 lg:mb-0">
                <div class="flex items-center space-x-3">
                    <div class="p-2 bg-purple-600 rounded-xl shadow-lg">
                        <i class="fas fa-heartbeat text-white text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-gray-800">New Rehabilitation Session</h1>
                        <p class="text-gray-500 mt-1">Record a new rehabilitation session for a patient</p>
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
        <div class="px-6 py-5 border-b border-gray-200 bg-gradient-to-r from-purple-600 to-purple-700">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-white bg-opacity-20 rounded-xl flex items-center justify-center">
                        <i class="fas fa-dumbbell text-white"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-white">Session Information</h2>
                        <p class="text-purple-100 text-sm">Fill in the rehabilitation session details below</p>
                    </div>
                </div>
                <div class="hidden sm:block">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-white bg-opacity-20 text-white">
                        <i class="fas fa-plus-circle mr-1"></i>
                        New Session
                    </span>
                </div>
            </div>
        </div>

        <!-- Form Content -->
        <form action="../../app/controllers/RehabController.php?action=store" method="POST" class="p-6 space-y-8">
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

                <!-- Therapist Information -->
                <div class="space-y-6">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-teal-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-user-md text-teal-600 text-sm"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800">Therapist Information</h3>
                    </div>

                    <?php if ($role === 'therapist' && !empty($staffId)): ?>
                        <input type="hidden" name="therapist_id" value="<?= $staffId ?>">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-3">Therapist</label>
                            <div class="relative">
                                <input type="text" value="<?= htmlspecialchars($therapistName) ?>"
                                    class="w-full bg-gray-50 border border-gray-300 rounded-xl pl-4 pr-10 py-3.5 text-gray-600 shadow-sm"
                                    readonly>
                                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                    <i class="fas fa-user-md text-gray-400"></i>
                                </div>
                            </div>
                            <p class="text-xs text-gray-500 mt-2">Automatically assigned as current therapist</p>
                        </div>
                    <?php else: ?>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-3">
                                Therapist <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <select id="therapist-select" name="therapist_id" required
                                    class="custom-select2 w-full bg-white border border-gray-300 rounded-xl py-3.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm">
                                    <option value="">-- Select Therapist --</option>
                                    <?php foreach ($therapists as $t): ?>
                                        <option value="<?= $t['id'] ?>">
                                            <?= htmlspecialchars($t['name']) ?>
                                            <?php if (!empty($t['specialization'])): ?>
                                                (<?= htmlspecialchars($t['specialization']) ?>)
                                            <?php endif; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Assistant Therapist Information -->
                <div class="space-y-6">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-pink-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-user-nurse text-pink-600 text-sm"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800">Assistant Therapist (Nurse)</h3>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-3">Assistant Nurse</label>
                        <div class="relative">
                            <select id="assistant-therapist-select" name="assistant_therapist_id"
                                class="custom-select2 w-full bg-white border border-gray-300 rounded-xl py-3.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm">
                                <option value="">-- Select Assistant Nurse --</option>
                                <?php
                                $nurses = $rehabModel->getNurses();
                                foreach ($nurses as $nurse): ?>
                                    <option value="<?= $nurse['id'] ?>">
                                        <?= htmlspecialchars($nurse['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <p class="text-xs text-gray-500 mt-2">Optional: Select a nurse to assist with the session</p>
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

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-3">Treatment Plan</label>
                        <div class="relative">
                            <select id="treatment-plan-select" name="treatment_plan_id"
                                class="custom-select2 w-full bg-white border border-gray-300 rounded-xl py-3.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm">
                                <option value="">-- Select Treatment Plan --</option>
                            </select>
                        </div>
                        <p class="text-xs text-gray-500 mt-2">Plans will load automatically after selecting a patient</p>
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

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-3">
                            Session Date <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="date" name="session_date" required
                                class="w-full bg-white border border-gray-300 rounded-xl pl-4 pr-10 py-3.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <i class="fas fa-calendar text-gray-400"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-3">Session Type</label>
                        <div class="relative">
                            <select name="session_type"
                                class="w-full bg-white border border-gray-300 rounded-xl pl-4 pr-10 py-3.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm appearance-none cursor-pointer">
                                <option value="">-- Select Session Type --</option>
                                <option value="individual">Individual</option>
                                <option value="group">Group</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <i class="fas fa-chevron-down text-gray-400"></i>
                            </div>
                        </div>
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

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-3">Therapy Type</label>
                        <div class="relative">
                            <input type="text" name="therapy_type"
                                placeholder="e.g., Physiotherapy, Speech Therapy, Occupational Therapy"
                                class="w-full bg-white border border-gray-300 rounded-xl pl-4 pr-10 py-3.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <i class="fas fa-heartbeat text-gray-400"></i>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-3">Duration (minutes)</label>
                        <div class="relative">
                            <input type="number" name="duration" min="10" max="240"
                                placeholder="e.g., 60"
                                class="w-full bg-white border border-gray-300 rounded-xl pl-4 pr-10 py-3.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <i class="fas fa-clock text-gray-400"></i>
                            </div>
                        </div>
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

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-3">
                            Progress Score (1-10) <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="number" name="progress_score" min="1" max="10" required
                                placeholder="Enter progress score"
                                class="w-full bg-white border border-gray-300 rounded-xl pl-4 pr-10 py-3.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <i class="fas fa-chart-bar text-gray-400"></i>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-3">
                            Attendance <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <select name="attendance" required
                                class="w-full bg-white border border-gray-300 rounded-xl pl-4 pr-10 py-3.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm appearance-none cursor-pointer">
                                <option value="">-- Select Attendance Status --</option>
                                <option value="present">Present</option>
                                <option value="absent">Absent</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <i class="fas fa-user-check text-gray-400"></i>
                            </div>
                        </div>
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

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-3">Notes & Observations</label>
                        <div class="relative">
                            <textarea name="notes" rows="4"
                                placeholder="Enter session notes, observations, exercises performed, patient response, and any recommendations..."
                                class="w-full bg-white border border-gray-300 rounded-xl pl-4 pr-10 py-3.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm resize-none"></textarea>
                            <div class="absolute top-3 right-3">
                                <i class="fas fa-edit text-gray-400"></i>
                            </div>
                        </div>
                        <p class="text-xs text-gray-500 mt-2">Document exercises performed, patient response, and recommendations</p>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 pt-8 border-t border-gray-200">
                <button type="submit" name="create_session"
                    class="inline-flex items-center justify-center space-x-3 bg-gradient-to-r from-purple-600 to-purple-700 hover:from-purple-700 hover:to-purple-800 text-white font-semibold py-3.5 px-8 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300 group flex-1">
                    <i class="fas fa-save group-hover:scale-110 transition-transform"></i>
                    <span>Save Session</span>
                </button>
                <a href="list.php"
                    class="inline-flex items-center justify-center space-x-3 bg-gradient-to-r from-gray-600 to-gray-700 hover:from-gray-700 hover:to-gray-800 text-white font-semibold py-3.5 px-8 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300 group flex-1">
                    <i class="fas fa-times group-hover:scale-110 transition-transform"></i>
                    <span>Cancel</span>
                </a>
            </div>
        </form>
    </div>

    <!-- Quick Reference -->
    <div class="mt-8 bg-blue-50 rounded-2xl p-6 border border-blue-200">
        <div class="flex items-center space-x-3 mb-4">
            <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-lightbulb text-blue-600"></i>
            </div>
            <h3 class="text-lg font-semibold text-blue-800">Rehabilitation Guidelines</h3>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 text-sm">
            <div class="bg-white rounded-lg p-3 border border-blue-100">
                <span class="font-medium text-blue-700">Session Duration</span>
                <p class="text-blue-600 text-xs">Typically 30-120 minutes</p>
            </div>
            <div class="bg-white rounded-lg p-3 border border-blue-100">
                <span class="font-medium text-blue-700">Progress Scoring</span>
                <p class="text-blue-600 text-xs">Rate 1-10 based on improvement</p>
            </div>
            <div class="bg-white rounded-lg p-3 border border-blue-100">
                <span class="font-medium text-blue-700">Documentation</span>
                <p class="text-blue-600 text-xs">Record exercises and responses</p>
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

    #treatment-plan-select.loading {
        background-color: #f3f4f6;
        color: #9ca3af;
    }
</style>

<!-- Include jQuery and Select2 -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        // Initialize Select2 for all custom selects
        $('.custom-select2').select2({
            placeholder: function() {
                return $(this).data('placeholder') || 'Select an option';
            },
            allowClear: true,
            width: '100%',
            dropdownParent: $(this).parent()
        });

        // Set specific placeholders
        $('#patient-select').select2('destroy').select2({
            placeholder: "Select a patient",
            allowClear: true,
            width: '100%',
            dropdownParent: $('#patient-select').parent()
        });

        $('#therapist-select').select2('destroy').select2({
            placeholder: "Select a therapist",
            allowClear: true,
            width: '100%',
            dropdownParent: $('#therapist-select').parent()
        });

        $('#treatment-plan-select').select2('destroy').select2({
            placeholder: "Select treatment plan",
            allowClear: true,
            width: '100%',
            dropdownParent: $('#treatment-plan-select').parent()
        });

        // In both add.php and edit.php
        $('#assistant-therapist-select').select2({
            placeholder: "Select assistant nurse",
            allowClear: true,
            width: '100%',
            dropdownParent: $('#assistant-therapist-select').parent()
        });

        // Dynamic treatment plan loading
        $('#patient-select').on('change', function() {
            const patientId = $(this).val();
            const $planSelect = $('#treatment-plan-select');

            // Reset dropdown
            $planSelect.html('<option value="">-- Loading... --</option>').addClass('loading');
            $planSelect.select2('destroy').select2({
                placeholder: "Loading...",
                allowClear: true,
                width: '100%',
                dropdownParent: $planSelect.parent()
            });

            if (!patientId) {
                $planSelect.html('<option value="">-- Select Treatment Plan --</option>').removeClass('loading');
                $planSelect.select2('destroy').select2({
                    placeholder: "Select treatment plan",
                    allowClear: true,
                    width: '100%',
                    dropdownParent: $planSelect.parent()
                });
                return;
            }

            $.ajax({
                url: '../../app/controllers/get_treatment_plans.php',
                type: 'GET',
                data: {
                    patient_id: patientId
                },
                dataType: 'json',
                success: function(response) {
                    $planSelect.empty();
                    if (response.success && response.plans.length > 0) {
                        $planSelect.append('<option value="">-- Select Treatment Plan --</option>');
                        response.plans.forEach(plan => {
                            $planSelect.append(`<option value="${plan.id}">${plan.plan_name}</option>`);
                        });
                    } else {
                        $planSelect.append('<option value="">No treatment plans found</option>');
                    }
                    $planSelect.removeClass('loading');
                    $planSelect.select2('destroy').select2({
                        placeholder: "Select treatment plan",
                        allowClear: true,
                        width: '100%',
                        dropdownParent: $planSelect.parent()
                    });
                },
                error: function(xhr, status, error) {
                    console.error("AJAX Error:", status, error);
                    $planSelect.html('<option value="">Error loading treatment plans</option>');
                    $planSelect.removeClass('loading');
                    $planSelect.select2('destroy').select2({
                        placeholder: "Select treatment plan",
                        allowClear: true,
                        width: '100%',
                        dropdownParent: $planSelect.parent()
                    });
                }
            });
        });
    });
</script>

<?php include '../layouts/footer.php'; ?>