<?php
// /views/reports/reports.php

require_once '../../app/helpers/auth.php';
require_once '../../app/config/database.php';
require_once '../../app/controllers/ReportController.php';
require_once '../../app/helpers/auth.php';
requireLogin();

$reportController = new ReportController($pdo);

// Handle report generation
$reportData = [];
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $reportType = $_POST['report_type'];
        $startDate = $_POST['start_date'] ?? null;
        $endDate = $_POST['end_date'] ?? null;
        $filters = $_POST['filters'] ?? [];

        $reportData = $reportController->generateReport($reportType, $startDate, $endDate, $filters);
        $success = "Report generated successfully with " . count($reportData) . " records.";

        // Handle export - FIXED: Check if export was clicked and get format safely
        if (isset($_POST['export_csv']) || isset($_POST['export_json'])) {
            $format = isset($_POST['export_csv']) ? 'csv' : 'json';
            $filename = $reportType . '_report_' . date('Y-m-d');
            $reportController->exportReport($reportData, $format, $filename);
            exit;
        }
    } catch (Exception $e) {
        $error = $e->getMessage();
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
                    <div class="p-2 bg-blue-600 rounded-xl shadow-lg">
                        <i class="fas fa-chart-bar text-white text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-gray-800">Report Generation</h1>
                        <p class="text-gray-500 mt-1">Generate comprehensive reports and analytics</p>
                    </div>
                </div>
            </div>
            <div class="flex flex-col sm:flex-row gap-3">
                <a href="analytics.php"
                    class="inline-flex items-center justify-center space-x-3 bg-gradient-to-r from-teal-500 to-teal-600 hover:from-teal-600 hover:to-teal-700 text-white font-semibold py-3 px-6 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300 group">
                    <i class="fas fa-chart-line group-hover:scale-110 transition-transform"></i>
                    <span>View Analytics</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Flash Messages -->
    <?php if ($error): ?>
        <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-6 flex items-start shadow-sm transition-all duration-500 animate-fade-in">
            <i class="fas fa-exclamation-circle mt-0.5 mr-3 text-lg text-red-500"></i>
            <div class="flex-1">
                <p class="font-medium"><?= htmlspecialchars($error) ?></p>
            </div>
            <button onclick="this.parentElement.remove()" class="ml-4 text-red-400 hover:text-red-600 transition-colors">
                <i class="fas fa-times"></i>
            </button>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-lg mb-6 flex items-start shadow-sm transition-all duration-500 animate-fade-in">
            <i class="fas fa-check-circle mt-0.5 mr-3 text-lg text-green-500"></i>
            <div class="flex-1">
                <p class="font-medium"><?= htmlspecialchars($success) ?></p>
            </div>
            <button onclick="this.parentElement.remove()" class="ml-4 text-green-400 hover:text-green-600 transition-colors">
                <i class="fas fa-times"></i>
            </button>
        </div>
    <?php endif; ?>

    <!-- Report Form Card -->
    <div class="bg-white rounded-2xl shadow-xl border border-gray-200 p-6 mb-8 hover:shadow-2xl transition-all duration-300">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-bold text-gray-800">Report Configuration</h2>
            <div class="p-2 bg-blue-100 rounded-lg">
                <i class="fas fa-cog text-blue-600"></i>
            </div>
        </div>

        <form method="POST" class="space-y-6">
            <!-- Report Type Selection -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-3">Report Type</label>
                <select name="report_type" class="w-full bg-white border border-gray-300 rounded-xl pl-4 pr-10 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm cursor-pointer appearance-none" required>
                    <option value="">Select Report Type</option>
                    <option value="patient_demographics" <?= ($_POST['report_type'] ?? '') == 'patient_demographics' ? 'selected' : '' ?>>Patient Demographics</option>
                    <option value="financial_summary" <?= ($_POST['report_type'] ?? '') == 'financial_summary' ? 'selected' : '' ?>>Financial Summary</option>
                    <option value="treatment_effectiveness" <?= ($_POST['report_type'] ?? '') == 'treatment_effectiveness' ? 'selected' : '' ?>>Treatment Effectiveness</option>
                    <option value="staff_performance" <?= ($_POST['report_type'] ?? '') == 'staff_performance' ? 'selected' : '' ?>>Staff Performance</option>
                    <option value="inventory_management" <?= ($_POST['report_type'] ?? '') == 'inventory_management' ? 'selected' : '' ?>>Inventory Management</option>
                    <option value="appointment_analysis" <?= ($_POST['report_type'] ?? '') == 'appointment_analysis' ? 'selected' : '' ?>>Appointment Analysis</option>
                </select>
            </div>

            <!-- Date Range -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-3">Start Date</label>
                    <div class="relative">
                        <input type="date" name="start_date" value="<?= $_POST['start_date'] ?? '' ?>"
                            class="w-full bg-white border border-gray-300 rounded-xl pl-4 pr-10 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm">
                        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                            <i class="fas fa-calendar text-gray-400"></i>
                        </div>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-3">End Date</label>
                    <div class="relative">
                        <input type="date" name="end_date" value="<?= $_POST['end_date'] ?? '' ?>"
                            class="w-full bg-white border border-gray-300 rounded-xl pl-4 pr-10 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm">
                        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                            <i class="fas fa-calendar text-gray-400"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Dynamic Filters -->
            <div id="filtersSection" class="hidden transition-all duration-300">
                <label class="block text-sm font-medium text-gray-700 mb-3">Additional Filters</label>
                <div id="dynamicFilters" class="space-y-4 p-4 bg-gray-50 rounded-xl border border-gray-200">
                    <!-- Filters will be populated dynamically based on report type -->
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 pt-4">
                <button type="submit" name="generate"
                    class="inline-flex items-center justify-center space-x-3 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold py-3 px-8 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300 group flex-1 sm:flex-none">
                    <i class="fas fa-play-circle group-hover:scale-110 transition-transform"></i>
                    <span>Generate Report</span>
                </button>

                <?php if (!empty($reportData)): ?>
                    <div class="flex gap-3 flex-1 sm:flex-none">
                        <!-- FIXED: Separate buttons for each export format -->
                        <button type="submit" name="export_csv" value="1"
                            class="inline-flex items-center justify-center space-x-3 bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white font-semibold py-3 px-6 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300 group flex-1">
                            <i class="fas fa-file-csv group-hover:scale-110 transition-transform"></i>
                            <span>Export CSV</span>
                        </button>
                        <button type="submit" name="export_json" value="1"
                            class="inline-flex items-center justify-center space-x-3 bg-gradient-to-r from-purple-600 to-purple-700 hover:from-purple-700 hover:to-purple-800 text-white font-semibold py-3 px-6 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300 group flex-1">
                            <i class="fas fa-file-code group-hover:scale-110 transition-transform"></i>
                            <span>Export JSON</span>
                        </button>
                    </div>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- Report Results -->
    <?php if (!empty($reportData)): ?>
        <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden hover:shadow-2xl transition-all duration-300">
            <!-- Results Header -->
            <div class="px-6 py-5 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-white">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="text-xl font-bold text-gray-800">Report Results</h2>
                        <p class="text-gray-500 text-sm mt-1">Detailed analysis and insights</p>
                    </div>
                    <div class="mt-4 sm:mt-0 flex items-center space-x-4 text-sm text-gray-500">
                        <span class="flex items-center space-x-1">
                            <i class="fas fa-calendar text-blue-500"></i>
                            <span>Generated: <?= date('M d, Y H:i') ?></span>
                        </span>
                        <span class="flex items-center space-x-1">
                            <i class="fas fa-database text-green-500"></i>
                            <span>Records: <?= count($reportData) ?></span>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Summary Statistics -->
            <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="bg-white rounded-xl p-4 shadow-sm border border-gray-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm font-medium">Total Records</p>
                                <p class="text-2xl font-bold text-gray-800 mt-1"><?= count($reportData) ?></p>
                            </div>
                            <div class="p-2 bg-blue-100 rounded-lg">
                                <i class="fas fa-list text-blue-600"></i>
                            </div>
                        </div>
                    </div>

                    <?php if (isset($reportData[0]['total_amount'])): ?>
                        <div class="bg-white rounded-xl p-4 shadow-sm border border-gray-200">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-gray-500 text-sm font-medium">Total Revenue</p>
                                    <p class="text-2xl font-bold text-green-600 mt-1">
                                        $<?= number_format(array_sum(array_column($reportData, 'total_amount')), 2) ?>
                                    </p>
                                </div>
                                <div class="p-2 bg-green-100 rounded-lg">
                                    <i class="fas fa-dollar-sign text-green-600"></i>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if (isset($reportData[0]['amount_paid'])): ?>
                        <div class="bg-white rounded-xl p-4 shadow-sm border border-gray-200">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-gray-500 text-sm font-medium">Total Collected</p>
                                    <p class="text-2xl font-bold text-purple-600 mt-1">
                                        $<?= number_format(array_sum(array_column($reportData, 'amount_paid')), 2) ?>
                                    </p>
                                </div>
                                <div class="p-2 bg-purple-100 rounded-lg">
                                    <i class="fas fa-credit-card text-purple-600"></i>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Data Table -->
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <?php foreach (array_keys($reportData[0]) as $column): ?>
                                <th class="py-4 px-6 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider border-b border-gray-200">
                                    <div class="flex items-center space-x-2">
                                        <span><?= htmlspecialchars(ucwords(str_replace('_', ' ', $column))) ?></span>
                                        <i class="fas fa-sort text-gray-400 text-xs"></i>
                                    </div>
                                </th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php foreach ($reportData as $index => $row): ?>
                            <tr class="hover:bg-gray-50 transition-colors duration-150 <?= $index % 2 === 0 ? 'bg-white' : 'bg-gray-50' ?>">
                                <?php foreach ($row as $value): ?>
                                    <td class="py-4 px-6 text-sm text-gray-700 whitespace-nowrap">
                                        <?= htmlspecialchars($value) ?>
                                    </td>
                                <?php endforeach; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Results Footer -->
            <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between text-sm text-gray-500">
                    <div class="mb-2 sm:mb-0">
                        Showing <span class="font-semibold text-gray-700"><?= count($reportData) ?></span> records
                    </div>
                    <div class="flex items-center space-x-4">
                        <span class="flex items-center space-x-1">
                            <i class="fas fa-info-circle text-blue-500"></i>
                            <span>Report ID: <?= uniqid('RPT_') ?></span>
                        </span>
                        <span class="flex items-center space-x-1">
                            <i class="fas fa-clock text-green-500"></i>
                            <span>Generated in <?= round(microtime(true) - $_SERVER['REQUEST_TIME_FLOAT'], 2) ?>s</span>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Dynamic filter handling
        const reportTypeSelect = document.querySelector('select[name="report_type"]');
        const filtersSection = document.getElementById('filtersSection');
        const dynamicFilters = document.getElementById('dynamicFilters');

        reportTypeSelect.addEventListener('change', function() {
            const reportType = this.value;

            if (reportType) {
                filtersSection.classList.remove('hidden');
                filtersSection.style.opacity = '0';
                filtersSection.style.transform = 'translateY(-10px)';

                setTimeout(() => {
                    dynamicFilters.innerHTML = getFiltersForReportType(reportType);
                    filtersSection.style.opacity = '1';
                    filtersSection.style.transform = 'translateY(0)';
                    filtersSection.style.transition = 'all 0.3s ease-in-out';
                }, 150);
            } else {
                filtersSection.style.opacity = '0';
                filtersSection.style.transform = 'translateY(-10px)';
                setTimeout(() => {
                    filtersSection.classList.add('hidden');
                }, 300);
            }
        });

        function getFiltersForReportType(reportType) {
            const filters = {
                'patient_demographics': `
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Patient Status</label>
                        <select name="filters[status]" class="w-full bg-white border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm">
                            <option value="">All Statuses</option>
                            <option value="active">Active</option>
                            <option value="discharged">Discharged</option>
                            <option value="under_observation">Under Observation</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Gender</label>
                        <select name="filters[gender]" class="w-full bg-white border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm">
                            <option value="">All Genders</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                </div>
            `,
                'financial_summary': `
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Payment Status</label>
                        <select name="filters[payment_status]" class="w-full bg-white border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm">
                            <option value="">All Statuses</option>
                            <option value="paid">Paid</option>
                            <option value="unpaid">Unpaid</option>
                            <option value="partial">Partial</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Minimum Amount</label>
                        <input type="number" name="filters[min_amount]" placeholder="0.00" 
                               class="w-full bg-white border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm">
                    </div>
                </div>
            `,
                'treatment_effectiveness': `
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Therapy Type</label>
                        <input type="text" name="filters[therapy_type]" placeholder="Enter therapy type" 
                               class="w-full bg-white border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Progress Score</label>
                        <select name="filters[progress_score]" class="w-full bg-white border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm">
                            <option value="">All Scores</option>
                            <option value="high">High (8-10)</option>
                            <option value="medium">Medium (5-7)</option>
                            <option value="low">Low (0-4)</option>
                        </select>
                    </div>
                </div>
            `,
                'staff_performance': `
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Department</label>
                        <input type="text" name="filters[department]" placeholder="Enter department" 
                               class="w-full bg-white border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Role</label>
                        <select name="filters[role]" class="w-full bg-white border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm">
                            <option value="">All Roles</option>
                            <option value="doctor">Doctor</option>
                            <option value="nurse">Nurse</option>
                            <option value="therapist">Therapist</option>
                        </select>
                    </div>
                </div>
            `,
                'inventory_management': `
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Stock Level</label>
                        <select name="filters[stock_level]" class="w-full bg-white border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm">
                            <option value="">All Stock Levels</option>
                            <option value="low">Low Stock (< 10)</option>
                            <option value="out">Out of Stock</option>
                            <option value="normal">Normal Stock</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Expiry Status</label>
                        <select name="filters[expiry_status]" class="w-full bg-white border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm">
                            <option value="">All Items</option>
                            <option value="expiring_soon">Expiring Soon (30 days)</option>
                            <option value="expired">Expired</option>
                            <option value="safe">Safe</option>
                        </select>
                    </div>
                </div>
            `,
                'appointment_analysis': `
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Appointment Status</label>
                        <select name="filters[status]" class="w-full bg-white border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm">
                            <option value="">All Statuses</option>
                            <option value="scheduled">Scheduled</option>
                            <option value="completed">Completed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Appointment Type</label>
                        <input type="text" name="filters[appointment_type]" placeholder="Enter appointment type" 
                               class="w-full bg-white border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm">
                    </div>
                </div>
            `
            };

            return filters[reportType] || '<p class="text-gray-500 text-sm">No additional filters available for this report type.</p>';
        }

        // Initialize filters if returning to form
        <?php if (isset($_POST['report_type'])): ?>
            setTimeout(() => {
                const event = new Event('change');
                reportTypeSelect.dispatchEvent(event);
            }, 100);
        <?php endif; ?>

    });
</script>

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

    /* Custom scrollbar for tables */
    .overflow-x-auto::-webkit-scrollbar {
        height: 8px;
    }

    .overflow-x-auto::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 4px;
    }

    .overflow-x-auto::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 4px;
    }

    .overflow-x-auto::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }

    /* Mobile optimizations */
    @media (max-width: 768px) {
        .max-w-7xl {
            padding-left: 1rem;
            padding-right: 1rem;
        }

        /* Improve touch targets */
        select,
        button,
        a {
            min-height: 44px;
        }
    }

    /* Hover effects */
    .hover-lift:hover {
        transform: translateY(-2px);
        transition: transform 0.2s ease-in-out;
    }

    /* Focus states */
    input:focus,
    select:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
    }
</style>

<?php include '../layouts/footer.php'; ?>