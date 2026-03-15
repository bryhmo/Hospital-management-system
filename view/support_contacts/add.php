<?php
require_once '../../app/config/config.php';
require_once '../../app/config/database.php';
require_once '../../app/models/SupportContact.php';
require_once '../../app/helpers/auth.php';
requireLogin();

$model = new SupportContact($pdo);
$patients = $model->getPatients();

include '../layouts/header.php';
include '../layouts/sidebar.php';
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <!-- Header Section -->
    <div class="mb-8">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
            <div class="mb-4 lg:mb-0">
                <div class="flex items-center space-x-3">
                    <div class="p-2 bg-green-600 rounded-xl shadow-lg">
                        <i class="fas fa-hands-helping text-white text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-gray-800">Add Support Contact</h1>
                        <p class="text-gray-500 mt-1">Register emergency and support contacts for patients</p>
                    </div>
                </div>
            </div>
            <div class="flex flex-col sm:flex-row gap-3">
                <a href="list.php"
                    class="inline-flex items-center justify-center space-x-3 bg-gradient-to-r from-gray-600 to-gray-700 hover:from-gray-700 hover:to-gray-800 text-white font-semibold py-3 px-6 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300 group">
                    <i class="fas fa-arrow-left group-hover:-translate-x-0.5 transition-transform"></i>
                    <span>Back to Contacts</span>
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
        <div class="px-6 py-5 border-b border-gray-200 bg-gradient-to-r from-green-600 to-green-700">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-white bg-opacity-20 rounded-xl flex items-center justify-center">
                        <i class="fas fa-user-friends text-white"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-white">Support Contact Information</h2>
                        <p class="text-green-100 text-sm">Fill in the support contact details below</p>
                    </div>
                </div>
                <div class="hidden sm:block">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-white bg-opacity-20 text-white">
                        <i class="fas fa-plus-circle mr-1"></i>
                        New Contact
                    </span>
                </div>
            </div>
        </div>

        <!-- Form Content -->
        <form action="../../app/controllers/SupportContactController.php?action=store" method="POST" class="p-6 space-y-8">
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

                <!-- Contact Information -->
                <div class="space-y-6">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-teal-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-user text-teal-600 text-sm"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800">Contact Information</h3>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-3">
                            Name <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="text" name="name" required
                                placeholder="Enter contact person's full name"
                                class="w-full bg-white border border-gray-300 rounded-xl pl-4 pr-10 py-3.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <i class="fas fa-user text-gray-400"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Relationship Details -->
                <div class="space-y-6">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-heart text-purple-600 text-sm"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800">Relationship Details</h3>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-3">Relation</label>
                        <div class="relative">
                            <input type="text" name="relation"
                                placeholder="e.g., Spouse, Parent, Child, Friend"
                                class="w-full bg-white border border-gray-300 rounded-xl pl-4 pr-10 py-3.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <i class="fas fa-users text-gray-400"></i>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-3">Involvement Level</label>
                        <div class="relative">
                            <select name="involvement_level"
                                class="w-full bg-white border border-gray-300 rounded-xl pl-4 pr-10 py-3.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm appearance-none cursor-pointer">
                                <option value="primary">Primary</option>
                                <option value="secondary">Secondary</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <i class="fas fa-chevron-down text-gray-400"></i>
                            </div>
                        </div>
                        <p class="text-xs text-gray-500 mt-2">Primary contacts are main emergency contacts</p>
                    </div>
                </div>

                <!-- Contact Details -->
                <div class="space-y-6">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-orange-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-phone-alt text-orange-600 text-sm"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800">Contact Details</h3>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-3">Contact Number</label>
                        <div class="relative">
                            <input type="text" name="contact"
                                placeholder="Enter phone number or contact information"
                                class="w-full bg-white border border-gray-300 rounded-xl pl-4 pr-10 py-3.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <i class="fas fa-mobile-alt text-gray-400"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Additional Information -->
                <div class="space-y-6 lg:col-span-2">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-indigo-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-sticky-note text-indigo-600 text-sm"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800">Additional Information</h3>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-3">Notes</label>
                        <div class="relative">
                            <textarea name="notes" rows="4"
                                placeholder="Enter any additional information, special instructions, or notes about this contact..."
                                class="w-full bg-white border border-gray-300 rounded-xl pl-4 pr-10 py-3.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm resize-none"></textarea>
                            <div class="absolute top-3 right-3">
                                <i class="fas fa-edit text-gray-400"></i>
                            </div>
                        </div>
                        <p class="text-xs text-gray-500 mt-2">Optional: Include availability, preferences, or special considerations</p>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 pt-8 border-t border-gray-200">
                <button type="submit"
                    class="inline-flex items-center justify-center space-x-3 bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white font-semibold py-3.5 px-8 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300 group flex-1">
                    <i class="fas fa-save group-hover:scale-110 transition-transform"></i>
                    <span>Save Contact</span>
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
            <h3 class="text-lg font-semibold text-blue-800">Support Contact Guidelines</h3>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 text-sm">
            <div class="bg-white rounded-lg p-3 border border-blue-100">
                <span class="font-medium text-blue-700">Primary Contacts</span>
                <p class="text-blue-600 text-xs">Main emergency contacts for critical situations</p>
            </div>
            <div class="bg-white rounded-lg p-3 border border-blue-100">
                <span class="font-medium text-blue-700">Secondary Contacts</span>
                <p class="text-blue-600 text-xs">Backup contacts for non-emergency support</p>
            </div>
            <div class="bg-white rounded-lg p-3 border border-blue-100">
                <span class="font-medium text-blue-700">Required Information</span>
                <p class="text-blue-600 text-xs">Patient and Contact Name are mandatory</p>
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
    });
</script>

<?php include '../layouts/footer.php'; ?>