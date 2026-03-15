<?php
require_once '../../app/config/config.php';
require_once '../../app/config/database.php';
require_once '../../app/models/Billing.php';
require_once '../../app/helpers/auth.php';
requireLogin();

$model = new Billing($pdo);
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
                    <div class="p-2 bg-blue-600 rounded-xl shadow-lg">
                        <i class="fas fa-file-invoice-dollar text-white text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-gray-800">Create New Bill</h1>
                        <p class="text-gray-500 mt-1">Generate a new billing invoice for patient services</p>
                    </div>
                </div>
            </div>
            <div class="flex flex-col sm:flex-row gap-3">
                <a href="list.php"
                    class="inline-flex items-center justify-center space-x-3 bg-gradient-to-r from-gray-600 to-gray-700 hover:from-gray-700 hover:to-gray-800 text-white font-semibold py-3 px-6 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300 group">
                    <i class="fas fa-arrow-left group-hover:-translate-x-0.5 transition-transform"></i>
                    <span>Back to Bills</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Flash Messages -->
    <?php if (isset($_GET['success'])): ?>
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
        <div class="px-6 py-5 border-b border-gray-200 bg-gradient-to-r from-blue-600 to-blue-700">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-white bg-opacity-20 rounded-xl flex items-center justify-center">
                        <i class="fas fa-receipt text-white"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-white">Bill Information</h2>
                        <p class="text-blue-100 text-sm">Fill in the billing details below</p>
                    </div>
                </div>
                <div class="hidden sm:block">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-white bg-opacity-20 text-white">
                        <i class="fas fa-plus-circle mr-1"></i>
                        New Bill
                    </span>
                </div>
            </div>
        </div>

        <!-- Form Content -->
        <form action="../../app/controllers/BillingController.php?action=store" method="POST" class="p-6 space-y-8" id="billForm">
            <!-- Patient Selection -->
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
                            <option value="">Select a patient</option>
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

            <!-- Bill Items Section -->
            <div class="space-y-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-list text-green-600 text-sm"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800">Bill Items</h3>
                    </div>
                    <button type="button" onclick="addItem()"
                        class="inline-flex items-center space-x-2 bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white font-semibold py-2 px-4 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300 group">
                        <i class="fas fa-plus group-hover:scale-110 transition-transform"></i>
                        <span>Add Item</span>
                    </button>
                </div>

                <div id="itemsSection" class="space-y-4">
                    <div class="item-row grid grid-cols-1 md:grid-cols-12 gap-4 p-4 bg-gray-50 rounded-xl border border-gray-200">
                        <div class="md:col-span-8">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                            <input type="text" name="items[0][description]" required
                                placeholder="e.g., Consultation fee, Medication, Laboratory test"
                                class="w-full bg-white border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm">
                        </div>
                        <div class="md:col-span-3">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Amount ($)</label>
                            <div class="relative">
                                <input type="number" step="0.01" min="0" name="items[0][amount]" required
                                    placeholder="0.00"
                                    class="w-full bg-white border border-gray-300 rounded-xl pl-8 pr-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm item-amount">
                                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                    <span class="text-gray-500">$</span>
                                </div>
                            </div>
                        </div>
                        <div class="md:col-span-1 flex items-end">
                            <button type="button" onclick="removeItem(this)"
                                class="w-full bg-red-100 hover:bg-red-200 text-red-600 rounded-xl py-3 transition-colors duration-200">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Total Amount -->
                <div class="flex justify-end pt-4 border-t border-gray-200">
                    <div class="text-right">
                        <p class="text-sm text-gray-600">Total Amount</p>
                        <p class="text-2xl font-bold text-blue-600" id="totalAmount">$0.00</p>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 pt-8 border-t border-gray-200">
                <button type="submit"
                    class="inline-flex items-center justify-center space-x-3 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold py-3.5 px-8 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300 group flex-1">
                    <i class="fas fa-save group-hover:scale-110 transition-transform"></i>
                    <span>Create Bill</span>
                </button>
                <a href="list.php"
                    class="inline-flex items-center justify-center space-x-3 bg-gradient-to-r from-gray-600 to-gray-700 hover:from-gray-700 hover:to-gray-800 text-white font-semibold py-3.5 px-8 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300 group flex-1">
                    <i class="fas fa-times group-hover:scale-110 transition-transform"></i>
                    <span>Cancel</span>
                </a>
            </div>
        </form>
    </div>

    <!-- Help Section -->
    <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-blue-50 rounded-xl p-6 border border-blue-200">
            <div class="flex items-center space-x-3 mb-3">
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-info-circle text-blue-600"></i>
                </div>
                <h3 class="font-semibold text-blue-800">Bill Items</h3>
            </div>
            <p class="text-sm text-blue-700">Add individual services, medications, or procedures as separate line items for detailed billing.</p>
        </div>

        <div class="bg-green-50 rounded-xl p-6 border border-green-200">
            <div class="flex items-center space-x-3 mb-3">
                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-calculator text-green-600"></i>
                </div>
                <h3 class="font-semibold text-green-800">Automatic Total</h3>
            </div>
            <p class="text-sm text-green-700">The total amount is automatically calculated as you add or modify bill items.</p>
        </div>

        <div class="bg-purple-50 rounded-xl p-6 border border-purple-200">
            <div class="flex items-center space-x-3 mb-3">
                <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-receipt text-purple-600"></i>
                </div>
                <h3 class="font-semibold text-purple-800">Invoice Generation</h3>
            </div>
            <p class="text-sm text-purple-700">After creation, you can view, print, or export the bill as a professional invoice.</p>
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
    let itemCount = 1;

    function addItem() {
        const container = document.getElementById('itemsSection');
        const row = document.createElement('div');
        row.className = 'item-row grid grid-cols-1 md:grid-cols-12 gap-4 p-4 bg-gray-50 rounded-xl border border-gray-200';
        row.innerHTML = `
        <div class="md:col-span-8">
            <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
            <input type="text" name="items[${itemCount}][description]" required 
                   placeholder="e.g., Consultation fee, Medication, Laboratory test"
                   class="w-full bg-white border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm">
        </div>
        <div class="md:col-span-3">
            <label class="block text-sm font-medium text-gray-700 mb-2">Amount ($)</label>
            <div class="relative">
                <input type="number" step="0.01" min="0" name="items[${itemCount}][amount]" required 
                       placeholder="0.00"
                       class="w-full bg-white border border-gray-300 rounded-xl pl-8 pr-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm item-amount">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                    <span class="text-gray-500">$</span>
                </div>
            </div>
        </div>
        <div class="md:col-span-1 flex items-end">
            <button type="button" onclick="removeItem(this)" 
                    class="w-full bg-red-100 hover:bg-red-200 text-red-600 rounded-xl py-3 transition-colors duration-200">
                <i class="fas fa-trash"></i>
            </button>
        </div>
    `;
        container.appendChild(row);

        // Add event listener to new amount input
        const amountInput = row.querySelector('.item-amount');
        amountInput.addEventListener('input', calculateTotal);

        itemCount++;
    }

    function removeItem(button) {
        const row = button.closest('.item-row');
        if (document.querySelectorAll('.item-row').length > 1) {
            row.remove();
            calculateTotal();
        } else {
            alert('At least one bill item is required.');
        }
    }

    function calculateTotal() {
        const amountInputs = document.querySelectorAll('.item-amount');
        let total = 0;

        amountInputs.forEach(input => {
            const value = parseFloat(input.value) || 0;
            total += value;
        });

        document.getElementById('totalAmount').textContent = '$' + total.toFixed(2);
    }

    // Initialize event listeners
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize Select2 for patient select
        $('#patient-select').select2({
            placeholder: "Select a patient",
            allowClear: true,
            width: '100%',
            dropdownParent: $('#patient-select').parent()
        });

        // Add event listeners to existing amount inputs
        document.querySelectorAll('.item-amount').forEach(input => {
            input.addEventListener('input', calculateTotal);
        });

        // Initial calculation
        calculateTotal();
    });
</script>

<?php include '../layouts/footer.php'; ?>