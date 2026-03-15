<?php
require_once '../../app/config/config.php';
require_once '../../app/config/database.php';
require_once '../../app/models/PharmacyInventory.php';
require_once '../../app/helpers/auth.php';
requireLogin();

$id = $_GET['id'] ?? null;
$pharmacy = new PharmacyInventory($pdo);
$drug = $pharmacy->find($id);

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
                        <h1 class="text-3xl font-bold text-gray-800">Edit Drug</h1>
                        <p class="text-gray-500 mt-1">Update medication information in pharmacy inventory</p>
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

    <?php if (isset($_GET['success']) || isset($_GET['updated'])): ?>
        <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-lg mb-6 flex items-start shadow-sm transition-all duration-500 animate-fade-in">
            <i class="fas fa-check-circle mt-0.5 mr-3 text-lg text-green-500"></i>
            <div class="flex-1">
                <p class="font-medium">Drug updated successfully!</p>
            </div>
            <button onclick="this.parentElement.remove()" class="ml-4 text-green-400 hover:text-green-600 transition-colors">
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
                        <i class="fas fa-capsules text-white"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-white">Update Drug Information</h2>
                        <p class="text-teal-100 text-sm">Modify the drug details below</p>
                    </div>
                </div>
                <div class="hidden sm:block">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-white bg-opacity-20 text-white">
                        <i class="fas fa-edit mr-1"></i>
                        Update Drug
                    </span>
                </div>
            </div>
        </div>

        <!-- Form Content -->
        <form action="../../app/controllers/PharmacyController.php?action=update" method="POST" class="p-6 space-y-8">
            <input type="hidden" name="id" value="<?= $drug['id'] ?>">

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
                                value="<?= htmlspecialchars($drug['drug_name']) ?>"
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
                                class="w-full bg-white border border-gray-300 rounded-xl pl-4 pr-10 py-3.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm resize-none"><?= htmlspecialchars($drug['description']) ?></textarea>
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
                            <input type="number" name="quantity" value="<?= $drug['quantity'] ?>"
                                class="w-full bg-white border border-gray-300 rounded-xl pl-4 pr-10 py-3.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <i class="fas fa-calculator text-gray-400"></i>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-3">Unit Price (₦)</label>
                        <div class="relative">
                            <input type="number" step="0.01" name="unit_price" value="<?= $drug['unit_price'] ?>"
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
                            <input type="text" name="supplier" value="<?= htmlspecialchars($drug['supplier']) ?>"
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
                            <input type="date" name="expiry_date" value="<?= $drug['expiry_date'] ?>"
                                class="w-full bg-white border border-gray-300 rounded-xl pl-4 pr-10 py-3.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <i class="fas fa-calendar-alt text-gray-400"></i>
                            </div>
                        </div>
                        <p class="text-xs text-gray-500 mt-2">Update expiry date for proper inventory management</p>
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
            <input type="text" name="category" 
                value="<?= htmlspecialchars($drug['category'] ?? '') ?>"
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
            <input type="text" name="manufacturer" 
                value="<?= htmlspecialchars($drug['manufacturer'] ?? '') ?>"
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
            <input type="text" name="batch_number" 
                value="<?= htmlspecialchars($drug['batch_number'] ?? '') ?>"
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
            <input type="text" name="storage_condition" 
                value="<?= htmlspecialchars($drug['storage_condition'] ?? '') ?>"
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
            <input type="number" name="reorder_level" 
                value="<?= htmlspecialchars($drug['reorder_level'] ?? 10) ?>"
                class="w-full bg-white border border-gray-300 rounded-xl pl-4 pr-10 py-3.5 
                focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm">
            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                <i class="fas fa-exclamation-triangle text-gray-400"></i>
            </div>
        </div>
    </div>
</div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 pt-8 border-t border-gray-200">
                <button type="submit"
                    class="inline-flex items-center justify-center space-x-3 bg-gradient-to-r from-teal-600 to-teal-700 hover:from-teal-700 hover:to-teal-800 text-white font-semibold py-3.5 px-8 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300 group flex-1">
                    <i class="fas fa-save group-hover:scale-110 transition-transform"></i>
                    <span>Update Drug</span>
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
            <h3 class="text-lg font-semibold text-blue-800">Current Drug Information</h3>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
            <div class="bg-white rounded-lg p-3 border border-blue-100">
                <span class="font-medium text-blue-700">Drug ID</span>
                <p class="text-blue-600 text-xs">#<?= htmlspecialchars($drug['id']) ?></p>
            </div>
            <div class="bg-white rounded-lg p-3 border border-blue-100">
                <span class="font-medium text-blue-700">Current Stock</span>
                <p class="text-blue-600 text-xs"><?= $drug['quantity'] ?> units</p>
            </div>
            <div class="bg-white rounded-lg p-3 border border-blue-100">
                <span class="font-medium text-blue-700">Last Updated</span>
                <p class="text-blue-600 text-xs">
                    <?= $drug['updated_at'] ? date('M j, Y g:i A', strtotime($drug['updated_at'])) : 'Not updated' ?>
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

        // Add expiry date validation
        const expiryDateInput = document.querySelector('input[name="expiry_date"]');
        if (expiryDateInput && expiryDateInput.value) {
            const selectedDate = new Date(expiryDateInput.value);
            const today = new Date();
            today.setHours(0, 0, 0, 0);

            if (selectedDate < today) {
                // Create warning badge
                const warningBadge = document.createElement('div');
                warningBadge.className = 'bg-red-100 border border-red-300 text-red-700 px-3 py-2 rounded-lg mt-2 flex items-center space-x-2';
                warningBadge.innerHTML = `
                <i class="fas fa-exclamation-triangle"></i>
                <span class="text-sm font-medium">Warning: This drug has expired</span>
            `;
                expiryDateInput.parentNode.appendChild(warningBadge);
            }
        }
    });
</script>

<?php include '../layouts/footer.php'; ?>