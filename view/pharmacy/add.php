<?php
require_once '../../app/config/config.php';
require_once '../../app/config/database.php';
require_once '../../app/helpers/auth.php';
requireLogin();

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
                        <i class="fas fa-pills text-white text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-gray-800">Add New Drug</h1>
                        <p class="text-gray-500 mt-1">Register new medication in pharmacy inventory</p>
                    </div>
                </div>
            </div>
            <div class="flex flex-col sm:flex-row gap-3">
                <a href="list.php"
                    class="inline-flex items-center justify-center space-x-3 bg-gradient-to-r from-gray-600 to-gray-700 hover:from-gray-700 hover:to-gray-800 text-white font-semibold py-3 px-6 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300 group">
                    <i class="fas fa-arrow-left group-hover:-translate-x-0.5 transition-transform"></i>
                    <span>Back to Inventory</span>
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
    <?php endif; ?>

    <?php if (isset($_GET['success'])): ?>
        <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-lg mb-6 flex items-start shadow-sm transition-all duration-500 animate-fade-in">
            <i class="fas fa-check-circle mt-0.5 mr-3 text-lg text-green-500"></i>
            <div class="flex-1">
                <p class="font-medium">Drug added successfully!</p>
            </div>
            <button onclick="this.parentElement.remove()" class="ml-4 text-green-400 hover:text-green-600 transition-colors">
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
                        <i class="fas fa-capsules text-white"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-white">Drug Information</h2>
                        <p class="text-green-100 text-sm">Fill in the drug details below</p>
                    </div>
                </div>
                <div class="hidden sm:block">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-white bg-opacity-20 text-white">
                        <i class="fas fa-plus-circle mr-1"></i>
                        New Drug
                    </span>
                </div>
            </div>
        </div>

        <!-- Form Content -->
        <form action="../../app/controllers/PharmacyController.php?action=store" method="POST" class="p-6 space-y-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Basic Information -->
                <div class="space-y-6">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-pills text-blue-600 text-sm"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800">Basic Information</h3>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-3">
                            Drug Name <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="text" name="drug_name" required
                                placeholder="Enter drug name"
                                class="w-full bg-white border border-gray-300 rounded-xl pl-4 pr-10 py-3.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <i class="fas fa-medkit text-gray-400"></i>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-3">Description</label>
                        <div class="relative">
                            <textarea name="description" rows="4"
                                placeholder="Enter drug description, usage, and instructions"
                                class="w-full bg-white border border-gray-300 rounded-xl pl-4 pr-10 py-3.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm resize-none"></textarea>
                            <div class="absolute top-3 right-3">
                                <i class="fas fa-file-alt text-gray-400"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Inventory Details -->
                <div class="space-y-6">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-boxes text-purple-600 text-sm"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800">Inventory Details</h3>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-3">Quantity</label>
                        <div class="relative">
                            <input type="number" name="quantity" value="0"
                                class="w-full bg-white border border-gray-300 rounded-xl pl-4 pr-10 py-3.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <i class="fas fa-calculator text-gray-400"></i>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-3">Unit Price (₦)</label>
                        <div class="relative">
                            <input type="number" step="0.01" name="unit_price" value="0.00"
                                class="w-full bg-white border border-gray-300 rounded-xl pl-4 pr-10 py-3.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <i class="fas fa-money-bill-wave text-gray-400"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Supplier Information -->
                <div class="space-y-6">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-orange-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-truck text-orange-600 text-sm"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800">Supplier Information</h3>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-3">Supplier</label>
                        <div class="relative">
                            <input type="text" name="supplier"
                                placeholder="Enter supplier name"
                                class="w-full bg-white border border-gray-300 rounded-xl pl-4 pr-10 py-3.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <i class="fas fa-building text-gray-400"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Expiry Information -->
                <div class="space-y-6">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-red-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-calendar-times text-red-600 text-sm"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800">Expiry Information</h3>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-3">Expiry Date</label>
                        <div class="relative">
                            <input type="date" name="expiry_date"
                                class="w-full bg-white border border-gray-300 rounded-xl pl-4 pr-10 py-3.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <i class="fas fa-calendar-alt text-gray-400"></i>
                            </div>
                        </div>
                        <p class="text-xs text-gray-500 mt-2">Set expiry date for proper inventory management</p>
                    </div>
                </div>
            </div>

            <!-- Additional Drug Details -->
            <div class="space-y-6">
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 bg-yellow-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-tags text-yellow-600 text-sm"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-800">Additional Drug Details</h3>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-3">Category</label>
                    <div class="relative">
                        <input type="text" name="category" placeholder="e.g., Antibiotic, Painkiller"
                            class="w-full bg-white border border-gray-300 rounded-xl pl-4 pr-10 py-3.5 
                focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm">
                        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                            <i class="fas fa-layer-group text-gray-400"></i>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-3">Manufacturer</label>
                    <div class="relative">
                        <input type="text" name="manufacturer" placeholder="Enter manufacturer name"
                            class="w-full bg-white border border-gray-300 rounded-xl pl-4 pr-10 py-3.5 
                focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm">
                        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                            <i class="fas fa-industry text-gray-400"></i>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-3">Batch Number</label>
                    <div class="relative">
                        <input type="text" name="batch_number" placeholder="Enter batch number"
                            class="w-full bg-white border border-gray-300 rounded-xl pl-4 pr-10 py-3.5 
                focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm">
                        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                            <i class="fas fa-barcode text-gray-400"></i>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-3">Storage Condition</label>
                    <div class="relative">
                        <input type="text" name="storage_condition" placeholder="e.g., Room Temperature, Refrigerated"
                            class="w-full bg-white border border-gray-300 rounded-xl pl-4 pr-10 py-3.5 
                focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm">
                        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                            <i class="fas fa-thermometer-half text-gray-400"></i>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-3">Reorder Level</label>
                    <div class="relative">
                        <input type="number" name="reorder_level" value="10" min="1"
                            class="w-full bg-white border border-gray-300 rounded-xl pl-4 pr-10 py-3.5 
                focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm">
                        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                            <i class="fas fa-exclamation-triangle text-gray-400"></i>
                        </div>
                    </div>
                    <p class="text-xs text-gray-500 mt-2">Set minimum quantity before restock alert.</p>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 pt-8 border-t border-gray-200">
                <button type="submit"
                    class="inline-flex items-center justify-center space-x-3 bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white font-semibold py-3.5 px-8 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300 group flex-1">
                    <i class="fas fa-save group-hover:scale-110 transition-transform"></i>
                    <span>Save Drug</span>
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
            <h3 class="text-lg font-semibold text-blue-800">Drug Registration Guidelines</h3>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 text-sm">
            <div class="bg-white rounded-lg p-3 border border-blue-100">
                <span class="font-medium text-blue-700">Required Fields</span>
                <p class="text-blue-600 text-xs">Drug Name is mandatory</p>
            </div>
            <div class="bg-white rounded-lg p-3 border border-blue-100">
                <span class="font-medium text-blue-700">Pricing</span>
                <p class="text-blue-600 text-xs">Set accurate unit prices</p>
            </div>
            <div class="bg-white rounded-lg p-3 border border-blue-100">
                <span class="font-medium text-blue-700">Expiry Tracking</span>
                <p class="text-blue-600 text-xs">Monitor expiry dates regularly</p>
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

        // Add expiry date validation
        const expiryDateInput = document.querySelector('input[name="expiry_date"]');
        if (expiryDateInput) {
            expiryDateInput.addEventListener('change', function() {
                const selectedDate = new Date(this.value);
                const today = new Date();
                today.setHours(0, 0, 0, 0);

                if (selectedDate < today) {
                    alert('Warning: Selected expiry date is in the past. Please check the date.');
                }
            });
        }
    });
</script>

<?php include '../layouts/footer.php'; ?>