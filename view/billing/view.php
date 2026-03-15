<?php
require_once '../../app/config/config.php';
require_once '../../app/config/database.php';
require_once '../../app/models/Billing.php';
require_once '../../app/helpers/auth.php';
requireLogin();

$id = $_GET['id'] ?? null;
$model = new Billing($pdo);
$bill = $model->findBill($id);
$userRole = $_SESSION['user']['role'];

// Calculate totals
$totalPaid = array_sum(array_column($bill['payments'], 'amount_paid'));
$balance = $bill['total_amount'] - $totalPaid;
$paymentProgress = $bill['total_amount'] > 0 ? ($totalPaid / $bill['total_amount']) * 100 : 0;

include '../layouts/header.php';
include '../layouts/sidebar.php';
?>

<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-8">
        <div class="mb-4 md:mb-0">
            <h1 class="text-3xl font-bold text-gray-900">Billing Details</h1>
            <p class="text-gray-600 mt-2">Complete financial overview and payment tracking</p>
        </div>
        <div class="flex space-x-3">
            <!-- <button onclick="exportBillingData()"
                class="inline-flex items-center space-x-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors duration-200 shadow-sm">
                <i class="fas fa-file-export"></i>
                <span>Export Data</span>
            </button>
            <button onclick="refreshPage()"
                class="inline-flex items-center space-x-2 bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors duration-200 shadow-sm">
                <i class="fas fa-sync-alt"></i>
                <span>Refresh</span>
            </button>
            <button onclick="printBillingDetails()"
                class="inline-flex items-center space-x-2 bg-purple-600 hover:bg-purple-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors duration-200 shadow-sm">
                <i class="fas fa-print"></i>
                <span>Print</span>
            </button> -->
            <a href="../../app/controllers/InvoiceController.php?id=<?= $bill['id'] ?>"
                target="_blank"
                class="inline-flex items-center space-x-2 bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors duration-200 shadow-sm">
                <i class="fas fa-file-pdf"></i>
                <span>Download Invoice</span>
            </a>
            <a href="list.php"
                class="inline-flex items-center space-x-2 bg-gray-600 hover:bg-gray-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors duration-200 shadow-sm">
                <i class="fas fa-arrow-left"></i>
                <span>Back to Bills</span>
            </a>
        </div>
    </div>

    <?php if ($bill): ?>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Content Column -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Bill Overview Card -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-5">
                        <div class="flex items-center space-x-4">
                            <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center">
                                <i class="fas fa-file-invoice-dollar text-white text-2xl"></i>
                            </div>
                            <div class="flex-1">
                                <h2 class="text-2xl font-bold text-white">Invoice #<?= $bill['id'] ?></h2>
                                <p class="text-blue-100 mt-1">Medical Services Billing</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 space-y-6">
                        <!-- Bill Information Grid -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Patient</label>
                                    <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg border border-gray-200">
                                        <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                                            <i class="fas fa-user text-green-600"></i>
                                        </div>
                                        <span class="text-gray-900 font-medium"><?= htmlspecialchars($bill['patient_name']) ?></span>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Bill Date</label>
                                    <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg border border-gray-200">
                                        <i class="fas fa-calendar-day text-blue-500"></i>
                                        <span class="text-gray-900"><?= date('M d, Y', strtotime($bill['created_at'])) ?></span>
                                    </div>
                                </div>
                            </div>

                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Bill Status</label>
                                    <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-medium 
                                        <?= $bill['status'] === 'paid' ? 'bg-green-100 text-green-800 border border-green-200' : ($bill['status'] === 'partial' ? 'bg-yellow-100 text-yellow-800 border border-yellow-200' : ($bill['status'] === 'overdue' ? 'bg-red-100 text-red-800 border border-red-200' :
                                            'bg-blue-100 text-blue-800 border border-blue-200')) ?>">
                                        <i class="fas fa-circle mr-2 text-xs"></i>
                                        <?= ucfirst($bill['status']) ?>
                                    </span>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Due Date</label>
                                    <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg border border-gray-200">
                                        <i class="fas fa-clock text-blue-500"></i>
                                        <span class="text-gray-900"><?= date('M d, Y', strtotime($bill['due_date'] ?? '+30 days')) ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Payment Progress -->
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-3 flex items-center">
                                <i class="fas fa-chart-line mr-2 text-green-600"></i>
                                Payment Progress
                            </label>
                            <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                                <div class="flex justify-between items-center mb-2">
                                    <span class="text-sm font-medium text-gray-700">Payment Completion</span>
                                    <span class="text-lg font-bold 
                                        <?= $paymentProgress >= 100 ? 'text-green-600' : ($paymentProgress >= 50 ? 'text-yellow-600' : 'text-red-600') ?>">
                                        <?= number_format($paymentProgress, 1) ?>%
                                    </span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-3 mb-3">
                                    <div class="h-3 rounded-full transition-all duration-500 
                                        <?= $paymentProgress >= 100 ? 'bg-green-600' : ($paymentProgress >= 50 ? 'bg-yellow-600' : 'bg-red-600') ?>"
                                        style="width: <?= $paymentProgress ?>%"></div>
                                </div>
                                <div class="grid grid-cols-3 gap-4 text-sm text-center">
                                    <div>
                                        <div class="font-semibold text-gray-900">₦<?= number_format($bill['total_amount'], 2) ?></div>
                                        <div class="text-gray-500">Total Amount</div>
                                    </div>
                                    <div>
                                        <div class="font-semibold text-green-600">₦<?= number_format($totalPaid, 2) ?></div>
                                        <div class="text-gray-500">Paid</div>
                                    </div>
                                    <div>
                                        <div class="font-semibold 
                                            <?= $balance > 0 ? 'text-red-600' : 'text-green-600' ?>">
                                            ₦<?= number_format(abs($balance), 2) ?>
                                        </div>
                                        <div class="text-gray-500"><?= $balance >= 0 ? 'Balance' : 'Overpaid' ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Bill Items Section -->
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-3 flex items-center">
                                <i class="fas fa-receipt mr-2 text-purple-600"></i>
                                Bill Items & Services
                            </label>
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead>
                                        <tr>
                                            <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                                            <th class="px-4 py-3 bg-gray-50 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Amount (₦)</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        <?php foreach ($bill['items'] as $item): ?>
                                            <tr class="hover:bg-gray-50 transition-colors">
                                                <td class="px-4 py-3 text-sm text-gray-900"><?= htmlspecialchars($item['description']) ?></td>
                                                <td class="px-4 py-3 text-sm text-gray-900 text-right"><?= number_format($item['amount'], 2) ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                        <tr class="bg-gray-50 font-semibold">
                                            <td class="px-4 py-3 text-sm text-gray-900">Total Amount</td>
                                            <td class="px-4 py-3 text-sm text-gray-900 text-right">₦<?= number_format($bill['total_amount'], 2) ?></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payments History Card -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="border-b border-gray-200 px-6 py-4 bg-gray-50">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-credit-card mr-2 text-green-600"></i>
                            Payment History
                            <span class="ml-2 bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full">
                                <?= count($bill['payments']) ?> payments
                            </span>
                        </h3>
                    </div>
                    <div class="p-6">
                        <?php if ($bill['payments']): ?>
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead>
                                        <tr>
                                            <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                            <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Method</th>
                                            <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Reference</th>
                                            <th class="px-4 py-3 bg-gray-50 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Amount (₦)</th>
                                            <th class="px-4 py-3 bg-gray-50 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        <?php foreach ($bill['payments'] as $p): ?>
                                            <tr class="hover:bg-gray-50 transition-colors" id="payment-row-<?= $p['id'] ?>">
                                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">
                                                    <?= date('M d, Y H:i', strtotime($p['payment_date'])) ?>
                                                </td>
                                                <td class="px-4 py-3 text-sm text-gray-900 capitalize">
                                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs 
                                        <?= $p['payment_method'] === 'cash' ? 'bg-green-100 text-green-800' : ($p['payment_method'] === 'card' ? 'bg-blue-100 text-blue-800' : ($p['payment_method'] === 'transfer' ? 'bg-purple-100 text-purple-800' : ($p['payment_method'] === 'insurance' ? 'bg-yellow-100 text-yellow-800' :
                                                'bg-gray-100 text-gray-800'))) ?>">
                                                        <i class="fas 
                                            <?= $p['payment_method'] === 'cash' ? 'fa-money-bill' : ($p['payment_method'] === 'card' ? 'fa-credit-card' : ($p['payment_method'] === 'transfer' ? 'fa-exchange-alt' : ($p['payment_method'] === 'insurance' ? 'fa-shield-alt' :
                                                'fa-money-check'))) ?> mr-1 text-xs"></i>
                                                        <?= $p['payment_method'] ?>
                                                    </span>
                                                </td>
                                                <td class="px-4 py-3 text-sm text-gray-500">
                                                    <?= htmlspecialchars($p['reference_number'] ?? 'N/A') ?>
                                                </td>
                                                <td class="px-4 py-3 text-sm text-green-600 font-semibold text-right">
                                                    ₦<?= number_format($p['amount_paid'], 2) ?>
                                                </td>
                                                <td class="px-4 py-3 text-sm text-center">
                                                    <button onclick="confirmDeletePayment(<?= $p['id'] ?>, <?= $bill['id'] ?>, <?= $p['amount_paid'] ?>)"
                                                        class="inline-flex items-center space-x-1 text-red-600 hover:text-red-800 transition-colors duration-200"
                                                        title="Delete Payment">
                                                        <i class="fas fa-trash-alt text-xs"></i>
                                                        <span class="text-xs">Delete</span>
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-8">
                                <i class="fas fa-credit-card text-gray-300 text-4xl mb-3"></i>
                                <p class="text-gray-500">No payments recorded yet.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

            <?php if ($userRole !== 'patient'): ?>
                <!-- Add Payment Form -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="border-b border-gray-200 px-6 py-4 bg-gray-50">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-plus-circle mr-2 text-blue-600"></i>
                            Record New Payment
                        </h3>
                    </div>
                    <div class="p-6">
                        <form action="../../app/controllers/BillingController.php?action=add_payment" method="POST" class="space-y-4">
                            <input type="hidden" name="bill_id" value="<?= $bill['id'] ?>">

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Payment Method</label>
                                    <select name="payment_method" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                                        <option value="cash">Cash</option>
                                        <option value="card">Credit/Debit Card</option>
                                        <option value="transfer">Bank Transfer</option>
                                        <option value="insurance">Insurance</option>
                                        <option value="check">Check</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Amount (₦)</label>
                                    <input type="number" step="0.01" name="amount_paid"
                                        placeholder="0.00"
                                        max="<?= $balance ?>"
                                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                        required>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Reference Number</label>
                                    <input type="text" name="reference_number"
                                        placeholder="Optional"
                                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                </div>
                            </div>

                            <div class="flex justify-between items-center pt-4">
                                <div class="text-sm text-gray-500">
                                    Current Balance: <span class="font-semibold <?= $balance > 0 ? 'text-red-600' : 'text-green-600' ?>">
                                        ₦<?= number_format($balance, 2) ?>
                                    </span>
                                </div>
                                <button type="submit"
                                    class="inline-flex items-center space-x-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded-lg transition-colors duration-200 shadow-sm">
                                    <i class="fas fa-check"></i>
                                    <span>Record Payment</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            <?php endif; ?>
            </div>

            <!-- Sidebar Column -->
            <div class="space-y-6">
                <!-- Financial Summary -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-chart-pie mr-2 text-blue-600"></i>
                        Financial Summary
                    </h3>
                    <div class="space-y-4">
                        <div class="flex justify-between items-center p-3 bg-blue-50 rounded-lg">
                            <div class="flex items-center">
                                <i class="fas fa-file-invoice text-blue-600 mr-3"></i>
                                <span class="text-sm font-medium text-gray-700">Total Bill</span>
                            </div>
                            <span class="bg-blue-600 text-white text-sm font-bold px-2 py-1 rounded-full">
                                ₦<?= number_format($bill['total_amount'], 0) ?>
                            </span>
                        </div>
                        <div class="flex justify-between items-center p-3 bg-green-50 rounded-lg">
                            <div class="flex items-center">
                                <i class="fas fa-check-circle text-green-600 mr-3"></i>
                                <span class="text-sm font-medium text-gray-700">Total Paid</span>
                            </div>
                            <span class="bg-green-600 text-white text-sm font-bold px-2 py-1 rounded-full">
                                ₦<?= number_format($totalPaid, 0) ?>
                            </span>
                        </div>
                        <div class="flex justify-between items-center p-3 
                            <?= $balance > 0 ? 'bg-red-50' : 'bg-green-50' ?> rounded-lg">
                            <div class="flex items-center">
                                <i class="fas fa-scale-balanced 
                                    <?= $balance > 0 ? 'text-red-600' : 'text-green-600' ?> mr-3"></i>
                                <span class="text-sm font-medium text-gray-700">Balance</span>
                            </div>
                            <span class="<?= $balance > 0 ? 'bg-red-600' : 'bg-green-600' ?> text-white text-sm font-bold px-2 py-1 rounded-full">
                                ₦<?= number_format(abs($balance), 0) ?>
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
                        <a href="../../app/controllers/InvoiceController.php?id=<?= $bill['id'] ?>"
                            target="_blank"
                            class="flex items-center space-x-3 p-3 bg-green-50 hover:bg-green-100 rounded-lg transition-colors duration-200 border border-green-100">
                            <i class="fas fa-file-pdf text-green-600"></i>
                            <span class="text-green-700 font-medium">Download Invoice</span>
                        </a>
                        <!-- Export Button -->
                        <button onclick="exportBillingData()" class="w-full flex items-center space-x-3 p-3 bg-blue-50 hover:bg-blue-100 rounded-lg transition-colors duration-200 border border-blue-100 cursor-pointer">
                            <i class="fas fa-file-export text-blue-600"></i>
                            <span class="text-blue-700 font-medium">Export Data</span>
                        </button>

                        <!-- Refresh Button -->
                        <button onclick="refreshPage()" class="w-full flex items-center space-x-3 p-3 bg-green-50 hover:bg-green-100 rounded-lg transition-colors duration-200 border border-green-100 cursor-pointer">
                            <i class="fas fa-sync-alt text-green-600"></i>
                            <span class="text-green-700 font-medium">Refresh Page</span>
                        </button>

                        <!-- Print Button -->
                        <button onclick="printBillingDetails()" class="w-full flex items-center space-x-3 p-3 bg-purple-50 hover:bg-purple-100 rounded-lg transition-colors duration-200 border border-purple-100 cursor-pointer">
                            <i class="fas fa-print text-purple-600"></i>
                            <span class="text-purple-700 font-medium">Print Bill</span>
                        </button>
                    </div>
                </div>

                <!-- Bill Metadata -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-info-circle mr-2 text-gray-600"></i>
                        Bill Details
                    </h3>
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-500">Bill ID:</span>
                            <span class="font-medium text-gray-900">#<?= $bill['id'] ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Created:</span>
                            <span class="font-medium text-gray-900"><?= date('M j, Y', strtotime($bill['created_at'])) ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Last Updated:</span>
                            <span class="font-medium text-gray-900"><?= date('M j, Y', strtotime($bill['updated_at'] ?? $bill['created_at'])) ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Items Count:</span>
                            <span class="font-medium text-gray-900"><?= count($bill['items']) ?></span>
                        </div>
                    </div>
                </div>

                <!-- Payment Status -->
                <div class="bg-white rounded-xl shadow-sm border 
                    <?= $balance <= 0 ? 'border-green-200' : ($paymentProgress >= 50 ? 'border-yellow-200' : 'border-red-200') ?> p-6">
                    <h3 class="text-lg font-semibold 
                        <?= $balance <= 0 ? 'text-green-800' : ($paymentProgress >= 50 ? 'text-yellow-800' : 'text-red-800') ?> mb-4 flex items-center">
                        <i class="fas fa-flag mr-2"></i>
                        Payment Status
                    </h3>
                    <div class="space-y-2 text-sm">
                        <?php if ($balance <= 0): ?>
                            <p class="text-green-700">✓ Bill fully paid</p>
                            <p class="text-green-700">✓ No outstanding balance</p>
                            <p class="text-green-700">✓ Payment complete</p>
                        <?php elseif ($paymentProgress >= 50): ?>
                            <p class="text-yellow-700">⏳ Partial payment received</p>
                            <p class="text-yellow-700">⏳ <?= number_format($paymentProgress, 1) ?>% paid</p>
                            <p class="text-yellow-700">⏳ ₦<?= number_format($balance, 2) ?> remaining</p>
                        <?php else: ?>
                            <p class="text-red-700">● Payment pending</p>
                            <p class="text-red-700">● <?= number_format($paymentProgress, 1) ?>% paid</p>
                            <p class="text-red-700">● ₦<?= number_format($balance, 2) ?> due</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <!-- Bill Not Found -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8 text-center">
            <i class="fas fa-exclamation-triangle text-yellow-500 text-6xl mb-4"></i>
            <h3 class="text-xl font-semibold text-gray-900 mb-2">Bill Not Found</h3>
            <p class="text-gray-600 mb-6">The bill you're trying to view does not exist or has been removed.</p>
            <a href="list.php"
                class="inline-flex items-center space-x-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors duration-200 shadow-sm">
                <i class="fas fa-arrow-left"></i>
                <span>Back to Bills</span>
            </a>
        </div>
    <?php endif; ?>
</div>

<script>
    // Function to export billing data
    function exportBillingData() {
        // Show loading state
        const exportBtn = event.target.closest('button');
        const originalHtml = exportBtn.innerHTML;
        exportBtn.innerHTML = '<i class="fas fa-spinner fa-spin text-blue-600"></i><span class="text-blue-700 font-medium">Exporting...</span>';
        exportBtn.disabled = true;

        // Simulate export process (replace with actual export logic)
        setTimeout(() => {
            // Create a comprehensive CSV export
            const billId = "<?= $bill['id'] ?>";
            const patientName = "<?= addslashes($bill['patient_name']) ?>";
            const billStatus = "<?= ucfirst($bill['status']) ?>";

            // Create CSV content
            const csvContent = [
                ['Bill ID', 'Patient Name', 'Total Amount', 'Total Paid', 'Balance', 'Payment Progress', 'Bill Status', 'Bill Date', 'Due Date'],
                [
                    billId,
                    patientName,
                    "₦<?= number_format($bill['total_amount'], 2) ?>",
                    "₦<?= number_format($totalPaid, 2) ?>",
                    "₦<?= number_format($balance, 2) ?>",
                    "<?= number_format($paymentProgress, 1) ?>%",
                    billStatus,
                    "<?= date('Y-m-d', strtotime($bill['created_at'])) ?>",
                    "<?= date('Y-m-d', strtotime($bill['due_date'] ?? '+30 days')) ?>"
                ],
                [],
                ['Bill Items', 'Description', 'Amount (₦)']
            ];

            // Add bill items
            <?php foreach ($bill['items'] as $item): ?>
                csvContent.push([
                    '',
                    "<?= addslashes($item['description']) ?>",
                    "₦<?= number_format($item['amount'], 2) ?>"
                ]);
            <?php endforeach; ?>

            csvContent.push(
                ['', 'Total Amount', "₦<?= number_format($bill['total_amount'], 2) ?>"],
                [],
                ['Payment History', 'Date', 'Payment Method', 'Reference Number', 'Amount Paid (₦)']
            );

            // Add payment history
            <?php foreach ($bill['payments'] as $payment): ?>
                csvContent.push([
                    '',
                    "<?= date('Y-m-d H:i', strtotime($payment['payment_date'])) ?>",
                    "<?= ucfirst($payment['payment_method']) ?>",
                    "<?= addslashes($payment['reference_number'] ?? 'N/A') ?>",
                    "₦<?= number_format($payment['amount_paid'], 2) ?>"
                ]);
            <?php endforeach; ?>

            csvContent.push(
                ['', '', '', 'Total Paid', "₦<?= number_format($totalPaid, 2) ?>"],
                [],
                ['Financial Summary', ''],
                ['Total Bill Amount', "₦<?= number_format($bill['total_amount'], 2) ?>"],
                ['Total Amount Paid', "₦<?= number_format($totalPaid, 2) ?>"],
                ['Outstanding Balance', "₦<?= number_format($balance, 2) ?>"],
                ['Payment Progress', "<?= number_format($paymentProgress, 1) ?>%"],
                [],
                ['Metadata', ''],
                ['Created', "<?= date('Y-m-d H:i', strtotime($bill['created_at'])) ?>"],
                ['Updated', "<?= date('Y-m-d H:i', strtotime($bill['updated_at'] ?? $bill['created_at'])) ?>"],
                ['Total Items', "<?= count($bill['items']) ?>"],
                ['Total Payments', "<?= count($bill['payments']) ?>"]
            );

            // Convert to CSV string
            const csvString = csvContent.map(row => row.join(',')).join('\n');

            // Create and download file
            const blob = new Blob([csvString], {
                type: 'text/csv'
            });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `billing_${billId}_${patientName.replace(/\s+/g, '_')}.csv`;
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            window.URL.revokeObjectURL(url);

            // Reset button
            exportBtn.innerHTML = originalHtml;
            exportBtn.disabled = false;

            // Show success message
            showNotification('Billing data exported successfully!', 'success');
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

    // Function to print billing details
    function printBillingDetails() {
        const printBtn = event.target.closest('button');
        const originalHtml = printBtn.innerHTML;
        printBtn.innerHTML = '<i class="fas fa-spinner fa-spin text-purple-600"></i><span class="text-purple-700 font-medium">Preparing...</span>';
        printBtn.disabled = true;

        setTimeout(() => {
            // Status colors for print
            let statusColor = '#6b7280';
            let statusIcon = '●';
            if ("<?= $bill['status'] ?>" === 'paid') {
                statusColor = '#10b981';
                statusIcon = '✓';
            } else if ("<?= $bill['status'] ?>" === 'partial') {
                statusColor = '#f59e0b';
                statusIcon = '⏳';
            } else if ("<?= $bill['status'] ?>" === 'overdue') {
                statusColor = '#ef4444';
                statusIcon = '⚠️';
            }

            // Create print-friendly version
            const printContent = document.createElement('div');
            printContent.innerHTML = `
            <div style="font-family: Arial, sans-serif; padding: 20px;">
                <div style="text-align: center; border-bottom: 2px solid #2563eb; padding-bottom: 15px; margin-bottom: 20px;">
                    <h1 style="color: #1f2937; font-size: 28px; margin: 0;">MEDICAL BILLING STATEMENT</h1>
                    <p style="color: #6b7280; margin: 5px 0;">Invoice #<?= $bill['id'] ?></p>
                    <p style="color: #6b7280; margin: 0;">Issued: <?= date('F j, Y', strtotime($bill['created_at'])) ?></p>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 25px;">
                    <div>
                        <h2 style="color: #374151; background: #f3f4f6; padding: 8px; border-left: 4px solid #10b981; font-size: 16px;">
                            PATIENT INFORMATION
                        </h2>
                        <div style="margin-top: 10px;">
                            <p><strong>Patient Name:</strong> <?= addslashes($bill['patient_name']) ?></p>
                            <p><strong>Invoice ID:</strong> #<?= $bill['id'] ?></p>
                            <p><strong>Bill Date:</strong> <?= date('F j, Y', strtotime($bill['created_at'])) ?></p>
                            <p><strong>Due Date:</strong> <?= date('F j, Y', strtotime($bill['due_date'] ?? '+30 days')) ?></p>
                        </div>
                    </div>
                    <div>
                        <h2 style="color: #374151; background: #f3f4f6; padding: 8px; border-left: 4px solid #2563eb; font-size: 16px;">
                            BILLING STATUS
                        </h2>
                        <div style="margin-top: 10px;">
                            <p><strong>Status:</strong> <span style="color: ${statusColor}; font-weight: bold;">${statusIcon} <?= ucfirst($bill['status']) ?></span></p>
                            <p><strong>Payment Progress:</strong> <?= number_format($paymentProgress, 1) ?>%</p>
                            <p><strong>Total Amount:</strong> ₦<?= number_format($bill['total_amount'], 2) ?></p>
                            <p><strong>Balance Due:</strong> ₦<?= number_format($balance, 2) ?></p>
                        </div>
                    </div>
                </div>

                <div style="margin-bottom: 25px;">
                    <h2 style="color: #374151; background: #f3f4f6; padding: 8px; border-left: 4px solid #8b5cf6; font-size: 16px;">
                        BILL ITEMS & SERVICES
                    </h2>
                    <div style="margin-top: 10px;">
                        <table style="width: 100%; border-collapse: collapse;">
                            <thead>
                                <tr style="background-color: #f9fafb;">
                                    <th style="border: 1px solid #e5e7eb; padding: 8px; text-align: left; font-size: 12px;">Description</th>
                                    <th style="border: 1px solid #e5e7eb; padding: 8px; text-align: right; font-size: 12px;">Amount (₦)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($bill['items'] as $item): ?>
                                <tr>
                                    <td style="border: 1px solid #e5e7eb; padding: 8px; font-size: 12px;"><?= addslashes($item['description']) ?></td>
                                    <td style="border: 1px solid #e5e7eb; padding: 8px; font-size: 12px; text-align: right;"><?= number_format($item['amount'], 2) ?></td>
                                </tr>
                                <?php endforeach; ?>
                                <tr style="background-color: #f3f4f6; font-weight: bold;">
                                    <td style="border: 1px solid #e5e7eb; padding: 8px; font-size: 12px;">Total Amount</td>
                                    <td style="border: 1px solid #e5e7eb; padding: 8px; font-size: 12px; text-align: right;">₦<?= number_format($bill['total_amount'], 2) ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <?php if ($bill['payments']): ?>
                <div style="margin-bottom: 25px;">
                    <h2 style="color: #374151; background: #f3f4f6; padding: 8px; border-left: 4px solid #10b981; font-size: 16px;">
                        PAYMENT HISTORY (<?= count($bill['payments']) ?>)
                    </h2>
                    <div style="margin-top: 10px;">
                        <table style="width: 100%; border-collapse: collapse;">
                            <thead>
                                <tr style="background-color: #f9fafb;">
                                    <th style="border: 1px solid #e5e7eb; padding: 8px; text-align: left; font-size: 12px;">Date</th>
                                    <th style="border: 1px solid #e5e7eb; padding: 8px; text-align: left; font-size: 12px;">Method</th>
                                    <th style="border: 1px solid #e5e7eb; padding: 8px; text-align: left; font-size: 12px;">Reference</th>
                                    <th style="border: 1px solid #e5e7eb; padding: 8px; text-align: right; font-size: 12px;">Amount (₦)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($bill['payments'] as $payment): ?>
                                <tr>
                                    <td style="border: 1px solid #e5e7eb; padding: 8px; font-size: 12px;"><?= date('M d, Y H:i', strtotime($payment['payment_date'])) ?></td>
                                    <td style="border: 1px solid #e5e7eb; padding: 8px; font-size: 12px; text-transform: capitalize;"><?= $payment['payment_method'] ?></td>
                                    <td style="border: 1px solid #e5e7eb; padding: 8px; font-size: 12px;"><?= addslashes($payment['reference_number'] ?? 'N/A') ?></td>
                                    <td style="border: 1px solid #e5e7eb; padding: 8px; font-size: 12px; text-align: right; color: #10b981;">₦<?= number_format($payment['amount_paid'], 2) ?></td>
                                </tr>
                                <?php endforeach; ?>
                                <tr style="background-color: #f0fdf4; font-weight: bold;">
                                    <td style="border: 1px solid #e5e7eb; padding: 8px; font-size: 12px;" colspan="3">Total Paid</td>
                                    <td style="border: 1px solid #e5e7eb; padding: 8px; font-size: 12px; text-align: right; color: #10b981;">₦<?= number_format($totalPaid, 2) ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <?php endif; ?>

                <div style="margin-bottom: 20px;">
                    <h2 style="color: #374151; background: #f3f4f6; padding: 8px; border-left: 4px solid #ef4444; font-size: 16px;">
                        FINANCIAL SUMMARY
                    </h2>
                    <div style="margin-top: 10px;">
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                            <div style="padding: 12px; background: #dbeafe; border: 1px solid #93c5fd; border-radius: 6px;">
                                <p style="margin: 0; font-weight: bold; color: #1e40af;">Total Bill Amount</p>
                                <p style="margin: 5px 0 0 0; font-size: 16px; color: #1e40af;">₦<?= number_format($bill['total_amount'], 2) ?></p>
                            </div>
                            <div style="padding: 12px; background: #dcfce7; border: 1px solid #86efac; border-radius: 6px;">
                                <p style="margin: 0; font-weight: bold; color: #15803d;">Total Amount Paid</p>
                                <p style="margin: 5px 0 0 0; font-size: 16px; color: #15803d;">₦<?= number_format($totalPaid, 2) ?></p>
                            </div>
                            <div style="padding: 12px; background: <?= $balance > 0 ? '#fecaca' : '#dcfce7' ?>; border: 1px solid <?= $balance > 0 ? '#f87171' : '#86efac' ?>; border-radius: 6px;">
                                <p style="margin: 0; font-weight: bold; color: <?= $balance > 0 ? '#dc2626' : '#15803d' ?>;">Outstanding Balance</p>
                                <p style="margin: 5px 0 0 0; font-size: 16px; color: <?= $balance > 0 ? '#dc2626' : '#15803d' ?>;">₦<?= number_format($balance, 2) ?></p>
                            </div>
                            <div style="padding: 12px; background: #fef3c7; border: 1px solid #fcd34d; border-radius: 6px;">
                                <p style="margin: 0; font-weight: bold; color: #d97706;">Payment Progress</p>
                                <p style="margin: 5px 0 0 0; font-size: 16px; color: #d97706;"><?= number_format($paymentProgress, 1) ?>%</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div style="border-top: 1px solid #e5e7eb; padding-top: 15px; font-size: 11px; color: #6b7280;">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                        <div>
                            <p><strong>Billing Manager:</strong> _________________________</p>
                            <p style="margin-top: 20px;">Date Issued: _________________________</p>
                        </div>
                        <div>
                            <p><strong>Patient Signature:</strong> _________________________</p>
                            <p style="margin-top: 20px;">Date Received: _________________________</p>
                        </div>
                    </div>
                    <p style="text-align: center; margin-top: 20px; font-style: italic;">
                        This is an official medical billing statement. Please contact our billing department with any questions.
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
                    <title>Billing Statement - #<?= $bill['id'] ?></title>
                    <style>
                        @media print {
                            body { margin: 0.5cm; font-family: Arial, sans-serif; }
                            @page { margin: 0.5cm; }
                            h1 { color: #1f2937; }
                            h2 { color: #374151; }
                            table { font-size: 11px; }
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

    // Function to confirm and delete payment
    function confirmDeletePayment(paymentId, billId, amountPaid) {
        if (confirm(`Are you sure you want to delete this payment of ₦${amountPaid.toLocaleString()}? This action cannot be undone.`)) {
            deletePayment(paymentId, billId);
        }
    }

    // Function to delete payment via AJAX
    function deletePayment(paymentId, billId) {
        // Show loading state
        const paymentRow = document.getElementById(`payment-row-${paymentId}`);
        const originalHtml = paymentRow.innerHTML;
        paymentRow.innerHTML = `
        <td colspan="5" class="px-4 py-3 text-center">
            <div class="flex items-center justify-center space-x-2 text-blue-600">
                <i class="fas fa-spinner fa-spin"></i>
                <span>Deleting payment...</span>
            </div>
        </td>
    `;

        // Create AJAX request
        const xhr = new XMLHttpRequest();
        xhr.open('GET', `../../app/controllers/BillingController.php?action=delete_payment&payment_id=${paymentId}&bill_id=${billId}`, true);

        xhr.onload = function() {
            if (xhr.status === 200) {
                try {
                    const response = JSON.parse(xhr.responseText);
                    if (response.success) {
                        // Remove the row with animation
                        paymentRow.style.transition = 'all 0.3s ease';
                        paymentRow.style.opacity = '0';
                        paymentRow.style.transform = 'translateX(-100%)';

                        setTimeout(() => {
                            paymentRow.remove();
                            showNotification('Payment deleted successfully!', 'success');

                            // Refresh the page to update totals
                            setTimeout(() => {
                                window.location.reload();
                            }, 1000);
                        }, 300);
                    } else {
                        throw new Error(response.error || 'Failed to delete payment');
                    }
                } catch (e) {
                    // If not JSON, assume redirect happened
                    window.location.href = `view.php?id=${billId}&success=Payment deleted successfully`;
                }
            } else {
                paymentRow.innerHTML = originalHtml;
                showNotification('Failed to delete payment. Please try again.', 'error');
            }
        };

        xhr.onerror = function() {
            paymentRow.innerHTML = originalHtml;
            showNotification('Network error. Please try again.', 'error');
        };

        xhr.send();
    }

    // Alternative non-AJAX version (simpler)
    function deletePaymentDirect(paymentId, billId) {
        if (confirm('Are you sure you want to delete this payment? This action cannot be undone.')) {
            window.location.href = `../../app/controllers/BillingController.php?action=delete_payment&payment_id=${paymentId}&bill_id=${billId}`;
        }
    }

    // Update the confirmDeletePayment to use direct method (simpler approach)
    function confirmDeletePayment(paymentId, billId, amountPaid) {
        if (confirm(`Are you sure you want to delete this payment of ₦${amountPaid.toLocaleString()}? This action cannot be undone.`)) {
            // Show loading notification
            showNotification('Deleting payment...', 'info');

            // Redirect to delete action
            window.location.href = `../../app/controllers/BillingController.php?action=delete_payment&payment_id=${paymentId}&bill_id=${billId}`;
        }
    }
</script>

<?php include '../layouts/footer.php'; ?>