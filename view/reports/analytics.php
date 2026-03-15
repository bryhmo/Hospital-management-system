<?php
// /views/reports/analytics.php

require_once '../../app/config/config.php';
require_once '../../app/config/database.php';
require_once '../../app/controllers/AnalyticsController.php';
require_once '../../app/helpers/auth.php';
requireLogin();

$analyticsController = new AnalyticsController($pdo);
$period = $_GET['period'] ?? 'month';

$stats = $analyticsController->getDashboardStats($period);
$patientTrends = $analyticsController->getTrendData('patient_registrations', $period);
$revenueTrends = $analyticsController->getTrendData('revenue', $period);
$departmentStats = $analyticsController->getDepartmentStats();

// Add Chart.js to the header
$extraHead = '
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
';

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
                        <i class="fas fa-chart-line text-white text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-gray-800">Hospital Analytics Dashboard</h1>
                        <p class="text-gray-500 mt-1">Comprehensive insights and performance metrics</p>
                    </div>
                </div>
            </div>
            <div class="flex flex-col sm:flex-row gap-3">
                <div class="relative">
                    <select id="periodSelect" class="appearance-none bg-white border border-gray-300 rounded-xl pl-4 pr-10 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm cursor-pointer">
                        <option value="today" <?= $period == 'today' ? 'selected' : '' ?>>Today</option>
                        <option value="week" <?= $period == 'week' ? 'selected' : '' ?>>This Week</option>
                        <option value="month" <?= $period == 'month' ? 'selected' : '' ?>>This Month</option>
                        <option value="year" <?= $period == 'year' ? 'selected' : '' ?>>This Year</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                        <i class="fas fa-chevron-down"></i>
                    </div>
                </div>
                <a href="reports.php"
                    class="inline-flex items-center justify-center space-x-3 bg-gradient-to-r from-teal-500 to-teal-600 hover:from-teal-600 hover:to-teal-700 text-white font-semibold py-3 px-6 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300 group">
                    <i class="fas fa-file-alt group-hover:scale-110 transition-transform"></i>
                    <span>Generate Reports</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Patients Card -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 hover:shadow-xl transition-shadow duration-300">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Total Patients</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1"><?= $stats['patients']['total_patients'] ?? 0 ?></p>
                </div>
                <div class="p-3 bg-blue-100 rounded-xl">
                    <i class="fas fa-users text-blue-600 text-xl"></i>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3 text-sm">
                <div class="flex items-center space-x-2">
                    <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                    <span class="text-gray-600">Active: <?= $stats['patients']['active_patients'] ?? 0 ?></span>
                </div>
                <div class="flex items-center space-x-2">
                    <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                    <span class="text-gray-600">Male: <?= $stats['patients']['male_patients'] ?? 0 ?></span>
                </div>
                <div class="flex items-center space-x-2">
                    <div class="w-2 h-2 bg-orange-500 rounded-full"></div>
                    <span class="text-gray-600">Discharged: <?= $stats['patients']['discharged_patients'] ?? 0 ?></span>
                </div>
                <div class="flex items-center space-x-2">
                    <div class="w-2 h-2 bg-pink-500 rounded-full"></div>
                    <span class="text-gray-600">Female: <?= $stats['patients']['female_patients'] ?? 0 ?></span>
                </div>
            </div>
        </div>

        <!-- Appointments Card -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 hover:shadow-xl transition-shadow duration-300">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Appointments</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1"><?= $stats['appointments']['total_appointments'] ?? 0 ?></p>
                </div>
                <div class="p-3 bg-green-100 rounded-xl">
                    <i class="fas fa-calendar-check text-green-600 text-xl"></i>
                </div>
            </div>
            <div class="grid grid-cols-3 gap-3 text-sm">
                <div class="text-center">
                    <div class="text-blue-600 font-semibold text-lg"><?= $stats['appointments']['scheduled'] ?? 0 ?></div>
                    <div class="text-gray-500 text-xs">Scheduled</div>
                </div>
                <div class="text-center">
                    <div class="text-green-600 font-semibold text-lg"><?= $stats['appointments']['completed'] ?? 0 ?></div>
                    <div class="text-gray-500 text-xs">Completed</div>
                </div>
                <div class="text-center">
                    <div class="text-red-600 font-semibold text-lg"><?= $stats['appointments']['cancelled'] ?? 0 ?></div>
                    <div class="text-gray-500 text-xs">Cancelled</div>
                </div>
            </div>
        </div>

        <!-- Revenue Card -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 hover:shadow-xl transition-shadow duration-300">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Revenue</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">₦<?= number_format($stats['revenue']['collected_revenue'] ?? 0, 2) ?></p>
                </div>
                <div class="p-3 bg-purple-100 rounded-xl">
                    <i class="fas fa-dollar-sign text-purple-600 text-xl"></i>
                </div>
            </div>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Total Billed</span>
                    <span class="font-semibold">₦<?= number_format($stats['revenue']['total_revenue'] ?? 0, 2) ?></span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Average Bill</span>
                    <span class="font-semibold">₦<?= number_format($stats['revenue']['avg_bill_amount'] ?? 0, 2) ?></span>
                </div>
            </div>
        </div>

        <!-- Treatments Card -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 hover:shadow-xl transition-shadow duration-300">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Active Treatments</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1"><?= $stats['treatments']['active_treatments'] ?? 0 ?></p>
                </div>
                <div class="p-3 bg-orange-100 rounded-xl">
                    <i class="fas fa-stethoscope text-orange-600 text-xl"></i>
                </div>
            </div>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Completed</span>
                    <span class="font-semibold text-green-600"><?= $stats['treatments']['completed_treatments'] ?? 0 ?></span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Avg Duration</span>
                    <span class="font-semibold"><?= round($stats['treatments']['avg_treatment_duration'] ?? 0) ?> days</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        <!-- Patient Trends Chart -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 hover:shadow-xl transition-shadow duration-300">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-800">Patient Registration Trends</h3>
                <div class="flex items-center space-x-2 text-sm text-gray-500">
                    <i class="fas fa-users text-blue-500"></i>
                    <span>Registrations</span>
                </div>
            </div>
            <div class="chart-container">
                <canvas id="patientTrendsChart" height="250"></canvas>
            </div>
        </div>

        <!-- Revenue Trends Chart -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 hover:shadow-xl transition-shadow duration-300">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-800">Revenue Trends</h3>
                <div class="flex items-center space-x-2 text-sm text-gray-500">
                    <i class="text-teal-500">₦</i>
                    <span>Revenue</span>
                </div>
            </div>
            <div class="chart-container">
                <canvas id="revenueTrendsChart" height="250"></canvas>
            </div>
        </div>
    </div>

    <!-- Department Performance -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 mb-8 hover:shadow-xl transition-shadow duration-300">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-semibold text-gray-800">Department Performance</h3>
            <div class="flex items-center space-x-2 text-sm text-gray-500">
                <i class="fas fa-building text-purple-500"></i>
                <span>Performance Metrics</span>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50">
                        <th class="py-4 px-6 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Department</th>
                        <th class="py-4 px-6 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Staff</th>
                        <th class="py-4 px-6 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Appointments</th>
                        <th class="py-4 px-6 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Treatments</th>
                        <th class="py-4 px-6 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Performance</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php foreach ($departmentStats as $dept): ?>
                        <?php
                        $performance = ($dept['appointments'] + $dept['treatments']) / ($dept['staff_count'] ?: 1);
                        $performanceColor = $performance > 50 ? 'text-green-600' : ($performance > 25 ? 'text-yellow-600' : 'text-red-600');
                        $performanceIcon = $performance > 50 ? 'fa-arrow-up' : ($performance > 25 ? 'fa-minus' : 'fa-arrow-down');
                        ?>
                        <tr class="hover:bg-gray-50 transition-colors duration-150">
                            <td class="py-4 px-6">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl flex items-center justify-center text-white font-bold">
                                        <i class="fas fa-hospital"></i>
                                    </div>
                                    <span class="font-medium text-gray-900"><?= htmlspecialchars($dept['department'] ?? 'Unknown') ?></span>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                                    <?= $dept['staff_count'] ?? 0 ?> staff
                                </span>
                            </td>
                            <td class="py-4 px-6 text-sm text-gray-900 font-medium"><?= $dept['appointments'] ?? 0 ?></td>
                            <td class="py-4 px-6 text-sm text-gray-900 font-medium"><?= $dept['treatments'] ?? 0 ?></td>
                            <td class="py-4 px-6">
                                <div class="flex items-center space-x-2 <?= $performanceColor ?>">
                                    <i class="fas <?= $performanceIcon ?>"></i>
                                    <span class="font-semibold"><?= round($performance) ?>%</span>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Additional Metrics -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Staff Summary -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 hover:shadow-xl transition-shadow duration-300">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-800">Staff Summary</h3>
                <div class="p-2 bg-blue-100 rounded-lg">
                    <i class="fas fa-user-md text-blue-600"></i>
                </div>
            </div>
            <div class="space-y-4">
                <div class="flex justify-between items-center pb-3 border-b border-gray-100">
                    <span class="text-gray-600">Total Staff</span>
                    <span class="font-semibold text-gray-900"><?= $stats['staff']['total_staff'] ?? 0 ?></span>
                </div>
                <div class="flex justify-between items-center pb-3 border-b border-gray-100">
                    <span class="text-gray-600">Doctors</span>
                    <span class="font-semibold text-blue-600"><?= $stats['staff']['total_doctors'] ?? 0 ?></span>
                </div>
                <div class="flex justify-between items-center pb-3 border-b border-gray-100">
                    <span class="text-gray-600">Nurses</span>
                    <span class="font-semibold text-green-600"><?= $stats['staff']['total_nurses'] ?? 0 ?></span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Departments</span>
                    <span class="font-semibold text-purple-600"><?= $stats['staff']['total_departments'] ?? 0 ?></span>
                </div>
            </div>
        </div>

        <!-- Inventory Summary -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 hover:shadow-xl transition-shadow duration-300">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-800">Inventory Summary</h3>
                <div class="p-2 bg-green-100 rounded-lg">
                    <i class="fas fa-pills text-green-600"></i>
                </div>
            </div>
            <div class="space-y-4">
                <div class="flex justify-between items-center pb-3 border-b border-gray-100">
                    <span class="text-gray-600">Total Drugs</span>
                    <span class="font-semibold text-gray-900"><?= $stats['inventory']['total_drugs'] ?? 0 ?></span>
                </div>
                <div class="flex justify-between items-center pb-3 border-b border-gray-100">
                    <span class="text-gray-600">Total Quantity</span>
                    <span class="font-semibold text-blue-600"><?= $stats['inventory']['total_quantity'] ?? 0 ?></span>
                </div>
                <div class="flex justify-between items-center pb-3 border-b border-gray-100">
                    <span class="text-gray-600">Inventory Value</span>
                    <span class="font-semibold text-purple-600">₦<?= number_format($stats['inventory']['total_value'] ?? 0, 2) ?></span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Low Stock Items</span>
                    <span class="font-semibold text-red-600"><?= $stats['inventory']['low_stock_items'] ?? 0 ?></span>
                </div>
            </div>
        </div>

        <!-- System Health -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 hover:shadow-xl transition-shadow duration-300">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-800">System Health</h3>
                <div class="p-2 bg-teal-100 rounded-lg">
                    <i class="fas fa-heartbeat text-teal-600"></i>
                </div>
            </div>
            <div class="space-y-4">
                <?php
                $appointmentRate = ($stats['appointments']['total_appointments'] ?? 0) > 0 ?
                    round((($stats['appointments']['completed'] ?? 0) / ($stats['appointments']['total_appointments'] ?? 1)) * 100, 1) : 0;
                $paymentRate = ($stats['revenue']['total_revenue'] ?? 0) > 0 ?
                    round((($stats['revenue']['collected_revenue'] ?? 0) / ($stats['revenue']['total_revenue'] ?? 1)) * 100, 1) : 0;
                ?>
                <div class="flex justify-between items-center pb-3 border-b border-gray-100">
                    <span class="text-gray-600">Appointment Completion</span>
                    <span class="font-semibold <?= $appointmentRate > 80 ? 'text-green-600' : 'text-yellow-600' ?>">
                        <?= $appointmentRate ?>%
                    </span>
                </div>
                <div class="flex justify-between items-center pb-3 border-b border-gray-100">
                    <span class="text-gray-600">Payment Collection</span>
                    <span class="font-semibold <?= $paymentRate > 90 ? 'text-green-600' : 'text-yellow-600' ?>">
                        <?= $paymentRate ?>%
                    </span>
                </div>
                <div class="flex justify-between items-center pb-3 border-b border-gray-100">
                    <span class="text-gray-600">Treatment Success Rate</span>
                    <span class="font-semibold text-green-600">85%</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">System Uptime</span>
                    <span class="font-semibold text-green-600">99.9%</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Load Chart.js with multiple fallback options -->
<script>
    // Function to load Chart.js with fallbacks
    function loadChartJS() {
        return new Promise((resolve, reject) => {
            if (typeof Chart !== 'undefined') {
                resolve();
                return;
            }

            const sources = [
                'https://cdn.jsdelivr.net/npm/chart.js',
                'https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js',
                'https://unpkg.com/chart.js@3.9.1/dist/chart.min.js'
            ];

            function tryLoad(index) {
                if (index >= sources.length) {
                    reject(new Error('All Chart.js CDNs failed to load'));
                    return;
                }

                const script = document.createElement('script');
                script.src = sources[index];
                script.onload = () => {
                    console.log('Chart.js loaded from:', sources[index]);
                    resolve();
                };
                script.onerror = () => {
                    console.warn('Failed to load Chart.js from:', sources[index]);
                    tryLoad(index + 1);
                };
                document.head.appendChild(script);
            }

            tryLoad(0);
        });
    }

    // Initialize charts after Chart.js is loaded
    function initializeCharts() {
        // Patient Trends Chart
        const patientCtx = document.getElementById('patientTrendsChart');
        if (patientCtx) {
            const patientData = <?= json_encode($patientTrends) ?>;

            if (patientData && patientData.length > 0) {
                try {
                    new Chart(patientCtx, {
                        type: 'line',
                        data: {
                            labels: patientData.map(item => item.date || ''),
                            datasets: [{
                                label: 'Patient Registrations',
                                data: patientData.map(item => item.count || 0),
                                borderColor: '#2563EB',
                                backgroundColor: 'rgba(37, 99, 235, 0.1)',
                                borderWidth: 3,
                                tension: 0.4,
                                fill: true,
                                pointBackgroundColor: '#2563EB',
                                pointBorderColor: '#ffffff',
                                pointBorderWidth: 2,
                                pointRadius: 4,
                                pointHoverRadius: 6
                            }]
                        },
                        options: getChartOptions('Patients')
                    });
                } catch (error) {
                    console.error('Error creating patient chart:', error);
                    showEmptyChart(patientCtx, 'Error loading patient data');
                }
            } else {
                showEmptyChart(patientCtx, 'No patient registration data available');
            }
        }

        // Revenue Trends Chart
        const revenueCtx = document.getElementById('revenueTrendsChart');
        if (revenueCtx) {
            const revenueData = <?= json_encode($revenueTrends) ?>;

            if (revenueData && revenueData.length > 0) {
                try {
                    new Chart(revenueCtx, {
                        type: 'bar',
                        data: {
                            labels: revenueData.map(item => item.date || ''),
                            datasets: [{
                                label: 'Revenue (₦)',
                                data: revenueData.map(item => item.amount || 0),
                                backgroundColor: '#14B8A6',
                                borderColor: '#0D9488',
                                borderWidth: 1,
                                borderRadius: 6,
                                borderSkipped: false,
                            }]
                        },
                        options: getChartOptions('Revenue', true)
                    });
                } catch (error) {
                    console.error('Error creating revenue chart:', error);
                    showEmptyChart(revenueCtx, 'Error loading revenue data');
                }
            } else {
                showEmptyChart(revenueCtx, 'No revenue data available');
            }
        }
    }

    function getChartOptions(title, isCurrency = false) {
        return {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: '#1F2937',
                    titleColor: '#F9FAFB',
                    bodyColor: '#F9FAFB',
                    borderColor: '#374151',
                    borderWidth: 1,
                    cornerRadius: 8,
                    callbacks: {
                        label: function(context) {
                            let label = context.dataset.label || '';
                            if (label) {
                                label += ': ';
                            }
                            if (isCurrency) {
                                label += '$' + context.parsed.y.toLocaleString();
                            } else {
                                label += context.parsed.y;
                            }
                            return label;
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(107, 114, 128, 0.1)'
                    },
                    ticks: {
                        color: '#6B7280',
                        callback: function(value) {
                            if (isCurrency) {
                                return '₦' + value.toLocaleString();
                            }
                            return value;
                        }
                    }
                },
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        color: '#6B7280'
                    }
                }
            }
        };
    }

    function showEmptyChart(canvas, message) {
        const ctx = canvas.getContext('2d');
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        ctx.font = '16px system-ui, -apple-system, sans-serif';
        ctx.fillStyle = '#6B7280';
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.fillText(message, canvas.width / 2, canvas.height / 2);
    }

    // Main initialization
    document.addEventListener('DOMContentLoaded', function() {
        // Period selector
        const periodSelect = document.getElementById('periodSelect');
        if (periodSelect) {
            periodSelect.addEventListener('change', function() {
                window.location.href = `?period=${this.value}`;
            });
        }

        // Load Chart.js and initialize charts
        loadChartJS()
            .then(() => {
                console.log('Chart.js loaded successfully');
                initializeCharts();
            })
            .catch(error => {
                console.error('Failed to load Chart.js:', error);
                // Show error messages in chart containers
                const patientCtx = document.getElementById('patientTrendsChart');
                const revenueCtx = document.getElementById('revenueTrendsChart');
                if (patientCtx) showEmptyChart(patientCtx, 'Charts unavailable - please check internet connection');
                if (revenueCtx) showEmptyChart(revenueCtx, 'Charts unavailable - please check internet connection');
            });

    });
</script>

<style>
    .chart-container {
        position: relative;
        height: 250px;
        width: 100%;
    }

    /* Custom animations */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Smooth scrolling */
    html {
        scroll-behavior: smooth;
    }

    /* Custom scrollbar for tables */
    .overflow-x-auto::-webkit-scrollbar {
        height: 6px;
    }

    .overflow-x-auto::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 3px;
    }

    .overflow-x-auto::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 3px;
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

    /* Hover effects enhancement */
    .hover-lift:hover {
        transform: translateY(-4px);
        transition: transform 0.2s ease-in-out;
    }

    /* Gradient text for highlights */
    .gradient-text {
        background: linear-gradient(135deg, #2563EB, #14B8A6);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
</style>

<?php include '../layouts/footer.php'; ?>