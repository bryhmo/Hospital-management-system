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

<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-8">
        <div class="mb-4 md:mb-0">
            <h1 class="text-3xl font-bold text-gray-900">Drug Inventory Details</h1>
            <p class="text-gray-600 mt-2">Complete pharmaceutical information and stock management</p>
        </div>
        <div class="flex space-x-3">
            <!-- <button onclick="exportDrugData()"
                class="inline-flex items-center space-x-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors duration-200 shadow-sm">
                <i class="fas fa-file-export"></i>
                <span>Export Data</span>
            </button>
            <button onclick="refreshPage()"
                class="inline-flex items-center space-x-2 bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors duration-200 shadow-sm">
                <i class="fas fa-sync-alt"></i>
                <span>Refresh</span>
            </button>
            <button onclick="printDrugDetails()"
                class="inline-flex items-center space-x-2 bg-purple-600 hover:bg-purple-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors duration-200 shadow-sm">
                <i class="fas fa-print"></i>
                <span>Print</span>
            </button> -->
            <a href="edit.php?id=<?= htmlspecialchars($drug['id']) ?>"
                class="inline-flex items-center space-x-2 bg-teal-600 hover:bg-teal-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors duration-200 shadow-sm">
                <i class="fas fa-edit"></i>
                <span>Edit Drug</span>
            </a>
            <a href="list.php"
                class="inline-flex items-center space-x-2 bg-gray-600 hover:bg-gray-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors duration-200 shadow-sm">
                <i class="fas fa-arrow-left"></i>
                <span>Back to Inventory</span>
            </a>
        </div>
    </div>

    <?php if ($drug): ?>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Content Column -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Drug Overview Card -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="bg-gradient-to-r from-purple-600 to-purple-700 px-6 py-5">
                        <div class="flex items-center space-x-4">
                            <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center">
                                <i class="fas fa-pills text-white text-2xl"></i>
                            </div>
                            <div class="flex-1">
                                <h2 class="text-2xl font-bold text-white"><?= htmlspecialchars($drug['drug_name']) ?></h2>
                                <p class="text-purple-100 mt-1">Pharmaceutical Inventory Item</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 space-y-6">
                        <!-- Drug Information Grid -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Drug Name</label>
                                    <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg border border-gray-200">
                                        <i class="fas fa-tag text-purple-500"></i>
                                        <span class="text-gray-900 font-medium"><?= htmlspecialchars($drug['drug_name']) ?></span>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Current Stock</label>
                                    <div class="flex items-center space-x-3 p-3 
                                        <?= $drug['quantity'] > 20 ? 'bg-green-50 border-green-200' : ($drug['quantity'] > 5 ? 'bg-yellow-50 border-yellow-200' : 'bg-red-50 border-red-200') ?> rounded-lg border">
                                        <i class="fas fa-boxes 
                                            <?= $drug['quantity'] > 20 ? 'text-green-500' : ($drug['quantity'] > 5 ? 'text-yellow-500' : 'text-red-500') ?>"></i>
                                        <span class="text-gray-900 font-bold text-lg"><?= $drug['quantity'] ?></span>
                                        <span class="text-sm text-gray-500">units</span>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Unit Price</label>
                                    <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg border border-gray-200">
                                        <i class="fas fa-money-bill-wave text-green-500"></i>
                                        <span class="text-gray-900 font-medium">₦<?= number_format($drug['unit_price'], 2) ?></span>
                                    </div>
                                </div>
                            </div>

                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Supplier</label>
                                    <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg border border-gray-200">
                                        <i class="fas fa-truck text-blue-500"></i>
                                        <span class="text-gray-900"><?= htmlspecialchars($drug['supplier']) ?></span>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Expiry Date</label>
                                    <div class="flex items-center space-x-3 p-3 
                                        <?= strtotime($drug['expiry_date']) > strtotime('+30 days') ? 'bg-green-50 border-green-200' : (strtotime($drug['expiry_date']) > strtotime('+7 days') ? 'bg-yellow-50 border-yellow-200' : 'bg-red-50 border-red-200') ?> rounded-lg border">
                                        <i class="fas fa-calendar-exclamation 
                                            <?= strtotime($drug['expiry_date']) > strtotime('+30 days') ? 'text-green-500' : (strtotime($drug['expiry_date']) > strtotime('+7 days') ? 'text-yellow-500' : 'text-red-500') ?>"></i>
                                        <span class="text-gray-900"><?= $drug['expiry_date'] ?></span>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Added On</label>
                                    <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg border border-gray-200">
                                        <i class="fas fa-calendar-plus text-gray-500"></i>
                                        <span class="text-gray-900"><?= date('M d, Y', strtotime($drug['created_at'])) ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Description Section -->
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-3 flex items-center">
                                <i class="fas fa-file-alt mr-2 text-blue-600"></i>
                                Drug Description
                            </label>
                            <div class="bg-blue-50 rounded-lg p-4 border border-blue-200">
                                <p class="text-gray-700 leading-relaxed">
                                    <?= nl2br(htmlspecialchars($drug['description'] ?: 'No description available for this drug.')) ?>
                                </p>
                            </div>
                        </div>

                        <!-- Stock Alert Section -->
                        <?php if ($drug['quantity'] <= 5): ?>
                            <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                                <div class="flex items-center">
                                    <i class="fas fa-exclamation-triangle text-red-500 text-xl mr-3"></i>
                                    <div>
                                        <h4 class="text-red-800 font-semibold">Low Stock Alert</h4>
                                        <p class="text-red-700 text-sm mt-1">
                                            This drug is running low. Consider reordering soon to avoid stockout.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        <?php elseif ($drug['quantity'] <= 20): ?>
                            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                                <div class="flex items-center">
                                    <i class="fas fa-exclamation-circle text-yellow-500 text-xl mr-3"></i>
                                    <div>
                                        <h4 class="text-yellow-800 font-semibold">Moderate Stock Level</h4>
                                        <p class="text-yellow-700 text-sm mt-1">
                                            Stock levels are moderate. Monitor closely and plan for reordering.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- Expiry Alert Section -->
                        <?php
                        $expiryDate = strtotime($drug['expiry_date']);
                        $thirtyDaysFromNow = strtotime('+30 days');
                        $sevenDaysFromNow = strtotime('+7 days');
                        ?>
                        <?php if ($expiryDate <= $sevenDaysFromNow): ?>
                            <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                                <div class="flex items-center">
                                    <i class="fas fa-skull-crossbones text-red-500 text-xl mr-3"></i>
                                    <div>
                                        <h4 class="text-red-800 font-semibold">Critical Expiry Alert</h4>
                                        <p class="text-red-700 text-sm mt-1">
                                            This drug expires soon! Remove from inventory and dispose properly.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        <?php elseif ($expiryDate <= $thirtyDaysFromNow): ?>
                            <div class="bg-orange-50 border border-orange-200 rounded-lg p-4">
                                <div class="flex items-center">
                                    <i class="fas fa-exclamation-triangle text-orange-500 text-xl mr-3"></i>
                                    <div>
                                        <h4 class="text-orange-800 font-semibold">Expiry Warning</h4>
                                        <p class="text-orange-700 text-sm mt-1">
                                            This drug will expire within 30 days. Prioritize usage and monitor closely.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Additional Drug Information Card -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="border-b border-gray-200 px-6 py-4 bg-gray-50">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-info-circle mr-2 text-gray-600"></i>
                            Additional Information
                        </h3>
                    </div>
                    <div class="p-6 bg-gray-50 border-t border-gray-200">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">
                            <!-- Left Column -->
                            <div class="space-y-3">
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Drug Category:</span>
                                    <span class="font-medium text-gray-900">
                                        <?= htmlspecialchars($drug['category'] ?? 'General') ?>
                                    </span>
                                </div>

                                <div class="flex justify-between">
                                    <span class="text-gray-500">Manufacturer:</span>
                                    <span class="font-medium text-gray-900">
                                        <?= htmlspecialchars($drug['manufacturer'] ?? 'Not specified') ?>
                                    </span>
                                </div>

                                <div class="flex justify-between">
                                    <span class="text-gray-500">Batch Number:</span>
                                    <span class="font-medium text-gray-900">
                                        <?= htmlspecialchars($drug['batch_number'] ?? 'N/A') ?>
                                    </span>
                                </div>

                                <div class="flex justify-between">
                                    <span class="text-gray-500">Supplier:</span>
                                    <span class="font-medium text-gray-900">
                                        <?= htmlspecialchars($drug['supplier'] ?? 'Unknown') ?>
                                    </span>
                                </div>

                                <div class="flex justify-between">
                                    <span class="text-gray-500">Expiry Date:</span>
                                    <span class="font-medium <?= (isset($drug['expiry_date']) && strtotime($drug['expiry_date']) < time()) ? 'text-red-600' : 'text-gray-900' ?>">
                                        <?= $drug['expiry_date'] ? date('M j, Y', strtotime($drug['expiry_date'])) : 'Not set' ?>
                                    </span>
                                </div>
                            </div>

                            <!-- Right Column -->
                            <div class="space-y-3">
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Storage Condition:</span>
                                    <span class="font-medium text-gray-900">
                                        <?= htmlspecialchars($drug['storage_condition'] ?? 'Room Temperature') ?>
                                    </span>
                                </div>

                                <div class="flex justify-between">
                                    <span class="text-gray-500">Quantity:</span>
                                    <span class="font-medium text-gray-900">
                                        <?= htmlspecialchars($drug['quantity'] ?? 0) ?> units
                                    </span>
                                </div>

                                <div class="flex justify-between">
                                    <span class="text-gray-500">Reorder Level:</span>
                                    <span class="font-medium <?= ($drug['quantity'] <= ($drug['reorder_level'] ?? 10)) ? 'text-orange-600' : 'text-gray-900' ?>">
                                        <?= htmlspecialchars($drug['reorder_level'] ?? 10) ?> units
                                    </span>
                                </div>

                                <div class="flex justify-between">
                                    <span class="text-gray-500">Unit Price:</span>
                                    <span class="font-medium text-gray-900">
                                        ₦<?= number_format($drug['unit_price'] ?? 0, 2) ?>
                                    </span>
                                </div>

                                <div class="flex justify-between">
                                    <span class="text-gray-500">Last Updated:</span>
                                    <span class="font-medium text-gray-900">
                                        <?= date('M j, Y g:i A', strtotime($drug['updated_at'] ?? $drug['created_at'])) ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar Column -->
            <div class="space-y-6">
                <!-- Inventory Quick Stats -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-chart-pie mr-2 text-purple-600"></i>
                        Inventory Summary
                    </h3>
                    <div class="space-y-4">
                        <div class="flex justify-between items-center p-3 
                            <?= $drug['quantity'] > 20 ? 'bg-green-50' : ($drug['quantity'] > 5 ? 'bg-yellow-50' : 'bg-red-50') ?> rounded-lg">
                            <div class="flex items-center">
                                <i class="fas fa-boxes 
                                    <?= $drug['quantity'] > 20 ? 'text-green-600' : ($drug['quantity'] > 5 ? 'text-yellow-600' : 'text-red-600') ?> mr-3"></i>
                                <span class="text-sm font-medium text-gray-700">Current Stock</span>
                            </div>
                            <span class="bg-gray-600 text-white text-sm font-bold px-2 py-1 rounded-full">
                                <?= $drug['quantity'] ?> units
                            </span>
                        </div>
                        <div class="flex justify-between items-center p-3 bg-blue-50 rounded-lg">
                            <div class="flex items-center">
                                <i class="fas fa-money-bill-wave text-blue-600 mr-3"></i>
                                <span class="text-sm font-medium text-gray-700">Unit Price</span>
                            </div>
                            <span class="bg-blue-600 text-white text-sm font-bold px-2 py-1 rounded-full">
                                ₦<?= number_format($drug['unit_price'], 0) ?>
                            </span>
                        </div>
                        <div class="flex justify-between items-center p-3 
                            <?= strtotime($drug['expiry_date']) > strtotime('+30 days') ? 'bg-green-50' : (strtotime($drug['expiry_date']) > strtotime('+7 days') ? 'bg-yellow-50' : 'bg-red-50') ?> rounded-lg">
                            <div class="flex items-center">
                                <i class="fas fa-calendar 
                                    <?= strtotime($drug['expiry_date']) > strtotime('+30 days') ? 'text-green-600' : (strtotime($drug['expiry_date']) > strtotime('+7 days') ? 'text-yellow-600' : 'text-red-600') ?> mr-3"></i>
                                <span class="text-sm font-medium text-gray-700">Expires In</span>
                            </div>
                            <span class="bg-gray-600 text-white text-sm font-bold px-2 py-1 rounded-full">
                                <?= floor((strtotime($drug['expiry_date']) - time()) / (60 * 60 * 24)) ?> days
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-bolt mr-2 text-teal-600"></i>
                        Quick Actions
                    </h3>
                    <div class="space-y-3">
                        <a href="edit.php?id=<?= htmlspecialchars($drug['id']) ?>"
                            class="flex items-center space-x-3 p-3 bg-teal-50 hover:bg-teal-100 rounded-lg transition-colors duration-200 border border-teal-100">
                            <i class="fas fa-edit text-teal-600"></i>
                            <span class="text-teal-700 font-medium">Edit Drug</span>
                        </a>
                        <!-- Export Button -->
                        <button onclick="exportDrugData()" class="w-full flex items-center space-x-3 p-3 bg-blue-50 hover:bg-blue-100 rounded-lg transition-colors duration-200 border border-blue-100 cursor-pointer">
                            <i class="fas fa-file-export text-blue-600"></i>
                            <span class="text-blue-700 font-medium">Export Data</span>
                        </button>

                        <!-- Refresh Button -->
                        <button onclick="refreshPage()" class="w-full flex items-center space-x-3 p-3 bg-green-50 hover:bg-green-100 rounded-lg transition-colors duration-200 border border-green-100 cursor-pointer">
                            <i class="fas fa-sync-alt text-green-600"></i>
                            <span class="text-green-700 font-medium">Refresh Page</span>
                        </button>

                        <!-- Print Button -->
                        <button onclick="printDrugDetails()" class="w-full flex items-center space-x-3 p-3 bg-purple-50 hover:bg-purple-100 rounded-lg transition-colors duration-200 border border-purple-100 cursor-pointer">
                            <i class="fas fa-print text-purple-600"></i>
                            <span class="text-purple-700 font-medium">Print Details</span>
                        </button>
                    </div>
                </div>

                <!-- Drug Metadata -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-database mr-2 text-gray-600"></i>
                        Drug Details
                    </h3>
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-500">Inventory ID:</span>
                            <span class="font-medium text-gray-900">#<?= htmlspecialchars($drug['id']) ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Added:</span>
                            <span class="font-medium text-gray-900"><?= date('M j, Y', strtotime($drug['created_at'])) ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Last Updated:</span>
                            <span class="font-medium text-gray-900"><?= date('M j, Y', strtotime($drug['updated_at'] ?? $drug['created_at'])) ?></span>
                        </div>
                        <!-- <div class="flex justify-between">
                            <span class="text-gray-500">Supplier Contact:</span>
                            <span class="font-medium text-gray-900"><?= htmlspecialchars($drug['supplier_contact'] ?? 'N/A') ?></span>
                        </div> -->
                    </div>
                </div>

                <!-- Stock Value -->
                <div class="bg-white rounded-xl shadow-sm border border-green-200 p-6">
                    <h3 class="text-lg font-semibold text-green-800 mb-4 flex items-center">
                        <i class="fas fa-chart-line mr-2"></i>
                        Stock Value
                    </h3>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-green-600 mb-2">
                            ₦<?= number_format($drug['quantity'] * $drug['unit_price'], 2) ?>
                        </div>
                        <p class="text-green-700 text-sm">Total inventory value</p>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <!-- Drug Not Found -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8 text-center">
            <i class="fas fa-exclamation-triangle text-yellow-500 text-6xl mb-4"></i>
            <h3 class="text-xl font-semibold text-gray-900 mb-2">Drug Not Found</h3>
            <p class="text-gray-600 mb-6">The drug you're trying to view does not exist in the inventory.</p>
            <a href="list.php"
                class="inline-flex items-center space-x-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors duration-200 shadow-sm">
                <i class="fas fa-arrow-left"></i>
                <span>Back to Inventory</span>
            </a>
        </div>
    <?php endif; ?>
</div>

<script>
    // Function to export drug inventory data
    function exportDrugData() {
        // Show loading state
        const exportBtn = event.target.closest('button');
        const originalHtml = exportBtn.innerHTML;
        exportBtn.innerHTML = '<i class="fas fa-spinner fa-spin text-blue-600"></i><span class="text-blue-700 font-medium">Exporting...</span>';
        exportBtn.disabled = true;

        // Simulate export process (replace with actual export logic)
        setTimeout(() => {
            // Create a comprehensive CSV export
            const drugId = "<?= $drug['id'] ?>";
            const drugName = "<?= addslashes($drug['drug_name']) ?>";
            const supplier = "<?= addslashes($drug['supplier']) ?>";
            const manufacturer = "<?= addslashes($drug['manufacturer'] ?? 'Not specified') ?>";

            // Calculate days until expiry
            const expiryDate = new Date("<?= $drug['expiry_date'] ?>");
            const today = new Date();
            const daysUntilExpiry = Math.floor((expiryDate - today) / (1000 * 60 * 60 * 24));

            // Stock status
            let stockStatus = '';
            let stockColor = '';
            if (<?= $drug['quantity'] ?> > 20) {
                stockStatus = 'High Stock';
                stockColor = 'Green';
            } else if (<?= $drug['quantity'] ?> > 5) {
                stockStatus = 'Moderate Stock';
                stockColor = 'Yellow';
            } else {
                stockStatus = 'Low Stock';
                stockColor = 'Red';
            }

            // Expiry status
            let expiryStatus = '';
            let expiryColor = '';
            if (daysUntilExpiry > 30) {
                expiryStatus = 'Good';
                expiryColor = 'Green';
            } else if (daysUntilExpiry > 7) {
                expiryStatus = 'Warning';
                expiryColor = 'Yellow';
            } else {
                expiryStatus = 'Critical';
                expiryColor = 'Red';
            }

            // Create CSV content
            const csvContent = [
                ['Drug ID', 'Drug Name', 'Current Stock', 'Unit Price', 'Total Value', 'Supplier', 'Manufacturer', 'Batch Number', 'Expiry Date', 'Days Until Expiry', 'Stock Status', 'Expiry Status'],
                [
                    drugId,
                    drugName,
                    "<?= $drug['quantity'] ?>",
                    "₦<?= number_format($drug['unit_price'], 2) ?>",
                    "₦<?= number_format($drug['quantity'] * $drug['unit_price'], 2) ?>",
                    supplier,
                    manufacturer,
                    "<?= addslashes($drug['batch_number'] ?? 'N/A') ?>",
                    "<?= $drug['expiry_date'] ?>",
                    daysUntilExpiry,
                    stockStatus,
                    expiryStatus
                ],
                [],
                ['Additional Information', ''],
                ['Category', "<?= addslashes($drug['category'] ?? 'General') ?>"],
                ['Storage Condition', "<?= addslashes($drug['storage_condition'] ?? 'Room Temperature') ?>"],
                ['Reorder Level', "<?= $drug['reorder_level'] ?? '10' ?> units"],
                ['Description', "<?= addslashes($drug['description'] ?? 'No description available') ?>"],
                [],
                ['Supplier Information', ''],
                ['Supplier Contact', "<?= addslashes($drug['supplier_contact'] ?? 'N/A') ?>"],
                [],
                ['Alerts & Warnings', ''],
                ['Stock Alert Level', stockStatus + ' (' + stockColor + ')'],
                ['Expiry Alert Level', expiryStatus + ' (' + expiryColor + ')'],
                ['Low Stock Threshold', '5 units'],
                ['Expiry Warning Threshold', '30 days'],
                [],
                ['Metadata', ''],
                ['Created', "<?= date('Y-m-d H:i', strtotime($drug['created_at'])) ?>"],
                ['Updated', "<?= date('Y-m-d H:i', strtotime($drug['updated_at'] ?? $drug['created_at'])) ?>"]
            ];

            // Convert to CSV string
            const csvString = csvContent.map(row => row.join(',')).join('\n');

            // Create and download file
            const blob = new Blob([csvString], {
                type: 'text/csv'
            });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `drug_inventory_${drugId}_${drugName.replace(/\s+/g, '_')}.csv`;
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            window.URL.revokeObjectURL(url);

            // Reset button
            exportBtn.innerHTML = originalHtml;
            exportBtn.disabled = false;

            // Show success message
            showNotification('Drug inventory data exported successfully!', 'success');
        }, 1500);
    }

    // Function to refresh the page
    function refreshPage() {
        const refreshBtn = event.target.closest('button');
        const originalHtml = refreshBtn.innerHTML;
        refreshBtn.innerHTML = '<i class="fas fa-spinner fa-spin text-green-600"></i><span class="text-green-700 font-medium">Refreshing...</span>';
        refreshBtn.disabled = true;

        // Reload the page after a short delay
        setTimeout(() => {
            window.location.reload();
        }, 1000);
    }

    // Function to print drug details
    function printDrugDetails() {
        const printBtn = event.target.closest('button');
        const originalHtml = printBtn.innerHTML;
        printBtn.innerHTML = '<i class="fas fa-spinner fa-spin text-purple-600"></i><span class="text-purple-700 font-medium">Preparing...</span>';
        printBtn.disabled = true;

        setTimeout(() => {
            // Calculate days until expiry and stock status for print
            const expiryDate = new Date("<?= $drug['expiry_date'] ?>");
            const today = new Date();
            const daysUntilExpiry = Math.floor((expiryDate - today) / (1000 * 60 * 60 * 24));

            let stockStatus = '';
            let stockColor = '';
            if (<?= $drug['quantity'] ?> > 20) {
                stockStatus = 'High Stock';
                stockColor = '#10b981';
            } else if (<?= $drug['quantity'] ?> > 5) {
                stockStatus = 'Moderate Stock';
                stockColor = '#f59e0b';
            } else {
                stockStatus = 'Low Stock';
                stockColor = '#ef4444';
            }

            let expiryStatus = '';
            let expiryColor = '';
            if (daysUntilExpiry > 30) {
                expiryStatus = 'Good';
                expiryColor = '#10b981';
            } else if (daysUntilExpiry > 7) {
                expiryStatus = 'Warning';
                expiryColor = '#f59e0b';
            } else {
                expiryStatus = 'Critical';
                expiryColor = '#ef4444';
            }

            // Create print-friendly version
            const printContent = document.createElement('div');
            printContent.innerHTML = `
            <div style="font-family: Arial, sans-serif; padding: 20px;">
                <div style="text-align: center; border-bottom: 2px solid #8b5cf6; padding-bottom: 15px; margin-bottom: 20px;">
                    <h1 style="color: #1f2937; font-size: 28px; margin: 0;">PHARMACY INVENTORY REPORT</h1>
                    <p style="color: #6b7280; margin: 5px 0;">Drug ID: #<?= $drug['id'] ?></p>
                    <p style="color: #6b7280; margin: 0;">Generated: <?= date('F j, Y', strtotime($drug['created_at'])) ?></p>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 25px;">
                    <div>
                        <h2 style="color: #374151; background: #f3f4f6; padding: 8px; border-left: 4px solid #8b5cf6; font-size: 16px;">
                            DRUG INFORMATION
                        </h2>
                        <div style="margin-top: 10px;">
                            <p><strong>Drug Name:</strong> <?= addslashes($drug['drug_name']) ?></p>
                            <p><strong>Category:</strong> <?= addslashes($drug['category'] ?? 'General') ?></p>
                            <p><strong>Manufacturer:</strong> <?= addslashes($drug['manufacturer'] ?? 'Not specified') ?></p>
                            <p><strong>Batch Number:</strong> <?= addslashes($drug['batch_number'] ?? 'N/A') ?></p>
                        </div>
                    </div>
                    <div>
                        <h2 style="color: #374151; background: #f3f4f6; padding: 8px; border-left: 4px solid #10b981; font-size: 16px;">
                            INVENTORY STATUS
                        </h2>
                        <div style="margin-top: 10px;">
                            <p><strong>Current Stock:</strong> <span style="color: ${stockColor}; font-weight: bold;"><?= $drug['quantity'] ?> units</span></p>
                            <p><strong>Unit Price:</strong> ₦<?= number_format($drug['unit_price'], 2) ?></p>
                            <p><strong>Total Value:</strong> ₦<?= number_format($drug['quantity'] * $drug['unit_price'], 2) ?></p>
                            <p><strong>Reorder Level:</strong> <?= $drug['reorder_level'] ?? '10' ?> units</p>
                        </div>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 25px;">
                    <div>
                        <h2 style="color: #374151; background: #f3f4f6; padding: 8px; border-left: 4px solid #3b82f6; font-size: 16px;">
                            SUPPLIER INFORMATION
                        </h2>
                        <div style="margin-top: 10px;">
                            <p><strong>Supplier:</strong> <?= addslashes($drug['supplier']) ?></p>
                            <p><strong>Contact:</strong> <?= addslashes($drug['supplier_contact'] ?? 'N/A') ?></p>
                        </div>
                    </div>
                    <div>
                        <h2 style="color: #374151; background: #f3f4f6; padding: 8px; border-left: 4px solid #f59e0b; font-size: 16px;">
                            EXPIRY INFORMATION
                        </h2>
                        <div style="margin-top: 10px;">
                            <p><strong>Expiry Date:</strong> <?= $drug['expiry_date'] ?></p>
                            <p><strong>Days Until Expiry:</strong> <span style="color: ${expiryColor}; font-weight: bold;">${daysUntilExpiry} days</span></p>
                            <p><strong>Storage Condition:</strong> <?= addslashes($drug['storage_condition'] ?? 'Room Temperature') ?></p>
                        </div>
                    </div>
                </div>

                <div style="margin-bottom: 25px;">
                    <h2 style="color: #374151; background: #f3f4f6; padding: 8px; border-left: 4px solid #6366f1; font-size: 16px;">
                        DRUG DESCRIPTION
                    </h2>
                    <div style="margin-top: 10px; padding: 15px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px;">
                        <p style="line-height: 1.5; margin: 0;"><?= nl2br(addslashes($drug['description'] ?? 'No description available for this drug.')) ?></p>
                    </div>
                </div>

                <div style="margin-bottom: 20px;">
                    <h2 style="color: #374151; background: #f3f4f6; padding: 8px; border-left: 4px solid #ef4444; font-size: 16px;">
                        ALERTS & WARNINGS
                    </h2>
                    <div style="margin-top: 10px;">
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                            <div style="padding: 12px; background: ${stockColor}15; border: 1px solid ${stockColor}50; border-radius: 6px;">
                                <p style="margin: 0; font-weight: bold; color: ${stockColor};">Stock Status: ${stockStatus}</p>
                                <p style="margin: 5px 0 0 0; font-size: 12px; color: #6b7280;">Current: <?= $drug['quantity'] ?> units</p>
                            </div>
                            <div style="padding: 12px; background: ${expiryColor}15; border: 1px solid ${expiryColor}50; border-radius: 6px;">
                                <p style="margin: 0; font-weight: bold; color: ${expiryColor};">Expiry Status: ${expiryStatus}</p>
                                <p style="margin: 5px 0 0 0; font-size: 12px; color: #6b7280;">Expires in: ${daysUntilExpiry} days</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div style="border-top: 1px solid #e5e7eb; padding-top: 15px; font-size: 11px; color: #6b7280;">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                        <div>
                            <p><strong>Inventory Manager:</strong> _________________________</p>
                            <p style="margin-top: 20px;">Date Verified: _________________________</p>
                        </div>
                        <div>
                            <p><strong>Pharmacy Supervisor:</strong> _________________________</p>
                            <p style="margin-top: 20px;">Date Reviewed: _________________________</p>
                        </div>
                    </div>
                    <p style="text-align: center; margin-top: 20px; font-style: italic;">
                        This is an official pharmacy inventory report. Keep this document for audit purposes.
                    </p>
                    <p style="text-align: center; margin-top: 10px;">
                        Printed on: ${new Date().toLocaleString()}
                    </p>
                </div>
            </div>
        `;

            const printWindow = window.open('', '_blank');
            printWindow.document.write(`
            <html>
                <head>
                    <title>Drug Inventory - #<?= $drug['id'] ?></title>
                    <style>
                        @media print {
                            body { margin: 0.5cm; font-family: Arial, sans-serif; }
                            @page { margin: 0.5cm; }
                            h1 { color: #1f2937; }
                            h2 { color: #374151; }
                            p { margin: 4px 0; }
                        }
                        @media screen {
                            body { margin: 1cm; }
                        }
                    </style>
                </head>
                <body>
                    ${printContent.innerHTML}
                </body>
            </html>
        `);
            printWindow.document.close();
            printWindow.focus();
            printWindow.print();
            printWindow.close();

            // Reset button
            printBtn.innerHTML = originalHtml;
            printBtn.disabled = false;

            showNotification('Print dialog opened successfully!', 'success');
        }, 1000);
    }

    // Helper function to show notifications
    function showNotification(message, type = 'info') {
        // Remove existing notification if any
        const existingNotification = document.querySelector('.custom-notification');
        if (existingNotification) {
            existingNotification.remove();
        }

        const notification = document.createElement('div');
        notification.className = `custom-notification fixed top-4 right-4 z-50 p-4 rounded-lg shadow-lg border-l-4 ${
        type === 'success' ? 'bg-green-50 border-green-500 text-green-700' : 
        type === 'error' ? 'bg-red-50 border-red-500 text-red-700' : 
        'bg-blue-50 border-blue-500 text-blue-700'
    }`;
        notification.innerHTML = `
        <div class="flex items-center">
            <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle'} mr-2"></i>
            <span>${message}</span>
        </div>
    `;

        document.body.appendChild(notification);

        // Auto remove after 3 seconds
        setTimeout(() => {
            notification.remove();
        }, 3000);
    }
</script>

<?php include '../layouts/footer.php'; ?>