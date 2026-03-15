<?php
require_once '../../app/config/config.php';
require_once '../../app/config/database.php';
require_once '../../app/models/PrescriptionItem.php';
require_once '../../app/helpers/auth.php';
requireLogin();

$id = $_GET['id'] ?? null;
$prescription_id = $_GET['prescription_id'] ?? null;

$itemModel = new PrescriptionItem($pdo);
$item = $itemModel->find($id);
$drugs = $itemModel->getDrugs();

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
                        <h1 class="text-3xl font-bold text-gray-800">Edit Prescription Item</h1>
                        <p class="text-gray-500 mt-1">Update medication details in prescription</p>
                    </div>
                </div>
            </div>
            <div class="flex flex-col sm:flex-row gap-3">
                <a href="view.php?id=<?= $prescription_id ?>"
                    class="inline-flex items-center justify-center space-x-3 bg-gradient-to-r from-gray-600 to-gray-700 hover:from-gray-700 hover:to-gray-800 text-white font-semibold py-3 px-6 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300 group">
                    <i class="fas fa-arrow-left group-hover:-translate-x-0.5 transition-transform"></i>
                    <span>Back to Prescription</span>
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
                        <i class="fas fa-capsules text-white"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-white">Update Prescription Item</h2>
                        <p class="text-teal-100 text-sm">Modify medication information in prescription</p>
                    </div>
                </div>
                <div class="hidden sm:block">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-white bg-opacity-20 text-white">
                        <i class="fas fa-edit mr-1"></i>
                        Update Item
                    </span>
                </div>
            </div>
        </div>

        <!-- Form Content -->
        <form action="../../app/controllers/PrescriptionItemController.php?action=update" method="POST" class="p-6 space-y-8">
            <input type="hidden" name="id" value="<?= $item['id'] ?>">
            <input type="hidden" name="prescription_id" value="<?= $prescription_id ?>">

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Drug Selection -->
                <div class="space-y-6">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-medkit text-blue-600 text-sm"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800">Drug Selection</h3>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-3">
                            Drug <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <select name="drug_id" required
                                class="w-full bg-white border border-gray-300 rounded-xl pl-4 pr-10 py-3.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm appearance-none cursor-pointer">
                                <?php foreach ($drugs as $d): ?>
                                    <option value="<?= $d['id'] ?>" <?= $d['id'] == $item['drug_id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($d['drug_name']) ?>
                                        <?php if (!empty($d['description'])): ?>
                                            - <?= htmlspecialchars(substr($d['description'], 0, 50)) ?>...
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

                <!-- Dosage Information -->
                <div class="space-y-6">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-syringe text-green-600 text-sm"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800">Dosage Information</h3>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-3">Dosage</label>
                        <div class="relative">
                            <input type="text" name="dosage" value="<?= htmlspecialchars($item['dosage']) ?>"
                                class="w-full bg-white border border-gray-300 rounded-xl pl-4 pr-10 py-3.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <i class="fas fa-prescription-bottle text-gray-400"></i>
                            </div>
                        </div>
                        <p class="text-xs text-gray-500 mt-2">Update strength and frequency</p>
                    </div>
                </div>

                <!-- Treatment Duration -->
                <div class="space-y-6 lg:col-span-2">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-clock text-purple-600 text-sm"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800">Treatment Duration</h3>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-3">Duration</label>
                        <div class="relative">
                            <input type="text" name="duration" value="<?= htmlspecialchars($item['duration']) ?>"
                                class="w-full bg-white border border-gray-300 rounded-xl pl-4 pr-10 py-3.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <i class="fas fa-calendar-alt text-gray-400"></i>
                            </div>
                        </div>
                        <p class="text-xs text-gray-500 mt-2">Update treatment duration or course length</p>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 pt-8 border-t border-gray-200">
                <button type="submit"
                    class="inline-flex items-center justify-center space-x-3 bg-gradient-to-r from-teal-600 to-teal-700 hover:from-teal-700 hover:to-teal-800 text-white font-semibold py-3.5 px-8 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300 group flex-1">
                    <i class="fas fa-save group-hover:scale-110 transition-transform"></i>
                    <span>Update Prescription Item</span>
                </button>
                <a href="view.php?id=<?= $prescription_id ?>"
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
            <h3 class="text-lg font-semibold text-blue-800">Current Item Information</h3>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
            <div class="bg-white rounded-lg p-3 border border-blue-100">
                <span class="font-medium text-blue-700">Item ID</span>
                <p class="text-blue-600 text-xs">#<?= htmlspecialchars($item['id']) ?></p>
            </div>
            <div class="bg-white rounded-lg p-3 border border-blue-100">
                <span class="font-medium text-blue-700">Prescription ID</span>
                <p class="text-blue-600 text-xs">#<?= htmlspecialchars($prescription_id) ?></p>
            </div>
            <div class="bg-white rounded-lg p-3 border border-blue-100">
                <span class="font-medium text-blue-700">Last Updated</span>
                <p class="text-blue-600 text-xs">
                    <?= $item['updated_at'] ? date('M j, Y g:i A', strtotime($item['updated_at'])) : 'Not updated' ?>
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

        // Add drug information display
        const drugSelect = document.querySelector('select[name="drug_id"]');
        const drugInfo = document.createElement('div');
        drugInfo.className = 'mt-2 p-3 bg-gray-50 rounded-lg';
        drugSelect.parentNode.appendChild(drugInfo);

        // Sample drug data (in real implementation, this would come from AJAX)
        <?php
        $drug_map = [];
        foreach ($drugs as $d) {
            $drug_map[$d['id']] = [
                'description' => $d['description'],
                'quantity' => $d['quantity'],
                'unit_price' => $d['unit_price'],
            ];
        }
        ?>
        const drugData = <?= json_encode($drug_map, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;

        function updateDrugInfo() {
            const selectedDrug = drugData[drugSelect.value];
            if (selectedDrug) {
                drugInfo.innerHTML = `
                <div class="text-sm text-gray-700">
                    <p class="font-medium">Drug Information:</p>
                    <p class="mt-1">${selectedDrug.description || 'No description available'}</p>
                    <p class="mt-1 text-green-600">Stock: ${selectedDrug.quantity} units</p>
                    <p class="text-blue-600">Price: ₦${parseFloat(selectedDrug.unit_price).toFixed(2)}</p>
                </div>
            `;
            }
        }

        drugSelect.addEventListener('change', updateDrugInfo);
        updateDrugInfo(); // Initial display
    });
</script>

<?php include '../layouts/footer.php'; ?>