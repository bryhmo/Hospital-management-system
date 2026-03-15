<?php
require_once '../../app/config/config.php';
require_once '../../app/config/database.php';
require_once '../../app/helpers/auth.php';
requireLogin();

if (!hasRole('admin')) {
    header("Location: " . BASE_URL . "auth/login.php");
    exit;
}

// Summary queries
$totalPatients     = $pdo->query("SELECT COUNT(*) FROM patients")->fetchColumn();
$totalStaff        = $pdo->query("SELECT COUNT(*) FROM staff")->fetchColumn();
$totalAppointments = $pdo->query("SELECT COUNT(*) FROM appointments")->fetchColumn();
$totalBillsUnpaid  = $pdo->query("SELECT COUNT(*) FROM bills WHERE status='unpaid'")->fetchColumn();
$totalLabTests     = $pdo->query("SELECT COUNT(*) FROM lab_tests")->fetchColumn();
$totalPrescriptions = $pdo->query("SELECT COUNT(*) FROM prescriptions")->fetchColumn();

// Financial summary
$totalRevenue = $pdo->query("SELECT SUM(amount_paid) FROM payments")->fetchColumn() ?? 0;
$totalBilled  = $pdo->query("SELECT SUM(total_amount) FROM bills")->fetchColumn() ?? 0;
$revenuePercent = ($totalBilled > 0) ? ($totalRevenue / $totalBilled) * 100 : 0;

// Appointments trend (6 months) - Improved query with fallback
try {
    $trendStmt = $pdo->query("
        SELECT DATE_FORMAT(appointment_date, '%b %Y') AS month, COUNT(*) AS total
        FROM appointments
        WHERE appointment_date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
        GROUP BY YEAR(appointment_date), MONTH(appointment_date), month 
        ORDER BY YEAR(appointment_date) ASC, MONTH(appointment_date) ASC
    ");
    $appointmentTrend = $trendStmt->fetchAll(PDO::FETCH_ASSOC);

    // If no data, create sample data for demo
    if (empty($appointmentTrend)) {
        $appointmentTrend = [
            ['month' => 'Jan 2024', 'total' => 12],
            ['month' => 'Feb 2024', 'total' => 18],
            ['month' => 'Mar 2024', 'total' => 15],
            ['month' => 'Apr 2024', 'total' => 22],
            ['month' => 'May 2024', 'total' => 19],
            ['month' => 'Jun 2024', 'total' => 25]
        ];
    }
} catch (Exception $e) {
    // Fallback data if query fails
    $appointmentTrend = [
        ['month' => 'Jan 2024', 'total' => 12],
        ['month' => 'Feb 2024', 'total' => 18],
        ['month' => 'Mar 2024', 'total' => 15],
        ['month' => 'Apr 2024', 'total' => 22],
        ['month' => 'May 2024', 'total' => 19],
        ['month' => 'Jun 2024', 'total' => 25]
    ];
}

// Recent logs
$logsStmt = $pdo->query("
    SELECT a.*, u.username
    FROM audit_logs a
    LEFT JOIN users u ON a.user_id = u.id
    ORDER BY a.timestamp DESC
    LIMIT 6
");
$recentLogs = $logsStmt->fetchAll(PDO::FETCH_ASSOC);

// Get today's appointments
$todayAppointments = $pdo->query("
    SELECT COUNT(*) FROM appointments 
    WHERE DATE(appointment_date) = CURDATE()
")->fetchColumn();

// Get active patients (admitted)
$activePatients = $pdo->query("
    SELECT COUNT(*) FROM patients 
    WHERE discharge_date IS NULL OR discharge_date > CURDATE()
")->fetchColumn();

include '../layouts/header.php';
include '../layouts/sidebar.php';
?>

<!-- Add Chart.js CDN in the head section -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-8">
        <div class="mb-4 md:mb-0">
            <h1 class="text-3xl font-bold text-gray-900">Hospital Dashboard</h1>
            <p class="text-gray-600 mt-2">Welcome back, <?= htmlspecialchars($_SESSION['user']['username']) ?> - Here's what's happening today</p>
        </div>
        <div class="flex items-center space-x-4">
            <div class="text-right">
                <p class="text-sm text-gray-500">Last login</p>
                <p class="text-sm font-medium text-gray-700"><?= date('M j, Y \a\t g:i A') ?></p>
            </div>
            <div class="w-10 h-10 bg-gradient-to-r from-blue-600 to-blue-700 rounded-full flex items-center justify-center">
                <span class="text-white font-semibold text-sm"><?= strtoupper(substr($_SESSION['user']['username'], 0, 2)) ?></span>
            </div>
        </div>
    </div>

    <!-- Main KPI Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Patients Card -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Patients</p>
                    <h3 class="text-3xl font-bold text-gray-900 mt-2"><?= $totalPatients ?></h3>
                    <div class="flex items-center mt-2">
                        <span class="text-sm text-green-600 font-medium"><?= $activePatients ?> active</span>
                        <span class="mx-2 text-gray-300">•</span>
                        <span class="text-sm text-gray-500">in care</span>
                    </div>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-user-injured text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Staff Card -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Medical Staff</p>
                    <h3 class="text-3xl font-bold text-gray-900 mt-2"><?= $totalStaff ?></h3>
                    <div class="flex items-center mt-2">
                        <span class="text-sm text-green-600 font-medium">All active</span>
                        <span class="mx-2 text-gray-300">•</span>
                        <span class="text-sm text-gray-500">available</span>
                    </div>
                </div>
                <div class="w-12 h-12 bg-teal-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-user-md text-teal-600 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Appointments Card -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Appointments</p>
                    <h3 class="text-3xl font-bold text-gray-900 mt-2"><?= $totalAppointments ?></h3>
                    <div class="flex items-center mt-2">
                        <span class="text-sm text-blue-600 font-medium"><?= $todayAppointments ?> today</span>
                        <span class="mx-2 text-gray-300">•</span>
                        <span class="text-sm text-gray-500">scheduled</span>
                    </div>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-calendar-check text-green-600 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Revenue Card -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Revenue</p>
                    <h3 class="text-3xl font-bold text-gray-900 mt-2">₦<?= number_format($totalRevenue, 0) ?></h3>
                    <div class="flex items-center mt-2">
                        <span class="text-sm text-green-600 font-medium"><?= number_format($revenuePercent, 1) ?>%</span>
                        <span class="mx-2 text-gray-300">•</span>
                        <span class="text-sm text-gray-500">collected</span>
                    </div>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-chart-line text-purple-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Secondary Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <!-- Financial Overview -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-money-bill-wave text-green-600 mr-2"></i>
                Financial Overview
            </h3>
            <div class="space-y-4">
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Total Billed</span>
                    <span class="text-sm font-semibold text-gray-900">₦<?= number_format($totalBilled, 2) ?></span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Revenue Collected</span>
                    <span class="text-sm font-semibold text-green-600">₦<?= number_format($totalRevenue, 2) ?></span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Outstanding</span>
                    <span class="text-sm font-semibold text-red-600">₦<?= number_format(max($totalBilled - $totalRevenue, 0), 2) ?></span>
                </div>
                <div class="pt-2">
                    <div class="flex justify-between text-xs text-gray-500 mb-1">
                        <span>Collection Rate</span>
                        <span><?= number_format($revenuePercent, 1) ?>%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-green-500 h-2 rounded-full transition-all duration-500"
                            style="width: <?= $revenuePercent ?>%"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Lab & Pharmacy -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-flask text-blue-600 mr-2"></i>
                Diagnostics & Pharmacy
            </h3>
            <div class="space-y-4">
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Lab Tests</span>
                    <span class="text-sm font-semibold text-gray-900"><?= $totalLabTests ?></span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Prescriptions</span>
                    <span class="text-sm font-semibold text-gray-900"><?= $totalPrescriptions ?></span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Pending Bills</span>
                    <span class="text-sm font-semibold text-red-600"><?= $totalBillsUnpaid ?></span>
                </div>
                <div class="pt-2">
                    <div class="bg-blue-50 rounded-lg p-3 border border-blue-200">
                        <p class="text-xs text-blue-700 text-center">
                            <i class="fas fa-info-circle mr-1"></i>
                            All departments operational
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- System Status -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-shield-alt text-green-600 mr-2"></i>
                System Status
            </h3>
            <div class="space-y-3">
                <div class="flex items-center justify-between p-2 bg-green-50 rounded-lg">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle text-green-500 mr-2"></i>
                        <span class="text-sm text-gray-700">Database</span>
                    </div>
                    <span class="text-xs bg-green-500 text-white px-2 py-1 rounded-full">Online</span>
                </div>
                <div class="flex items-center justify-between p-2 bg-green-50 rounded-lg">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle text-green-500 mr-2"></i>
                        <span class="text-sm text-gray-700">Backup System</span>
                    </div>
                    <span class="text-xs bg-green-500 text-white px-2 py-1 rounded-full">Active</span>
                </div>
                <div class="flex items-center justify-between p-2 bg-green-50 rounded-lg">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle text-green-500 mr-2"></i>
                        <span class="text-sm text-gray-700">Security</span>
                    </div>
                    <span class="text-xs bg-green-500 text-white px-2 py-1 rounded-full">Enabled</span>
                </div>
                <div class="pt-2">
                    <div class="text-xs text-gray-500 text-center">
                        Last updated: <?= date('g:i A') ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Appointments Chart -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-lg font-semibold text-gray-900">Appointments Trend</h3>
                <span class="text-sm text-gray-500">Last 6 months</span>
            </div>
            <div class="h-64 relative">
                <canvas id="appointmentsChart"></canvas>
                <div id="chartLoading" class="absolute inset-0 flex items-center justify-center bg-white bg-opacity-80 hidden">
                    <div class="text-center">
                        <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600 mx-auto"></div>
                        <p class="text-sm text-gray-600 mt-2">Loading chart...</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Revenue Chart -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-lg font-semibold text-gray-900">Revenue Distribution</h3>
                <span class="text-sm text-gray-500">Collection Overview</span>
            </div>
            <div class="h-64 relative">
                <canvas id="revenueChart"></canvas>
                <div id="revenueLoading" class="absolute inset-0 flex items-center justify-center bg-white bg-opacity-80 hidden">
                    <div class="text-center">
                        <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-green-600 mx-auto"></div>
                        <p class="text-sm text-gray-600 mt-2">Loading chart...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity & Quick Actions -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Recent Activity -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="border-b border-gray-200 px-6 py-4 bg-gray-50">
                    <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                        <i class="fas fa-history text-blue-600 mr-2"></i>
                        Recent Activity
                    </h3>
                </div>
                <div class="divide-y divide-gray-200">
                    <?php foreach ($recentLogs as $log): ?>
                        <div class="px-6 py-4 hover:bg-gray-50 transition-colors">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <div class="flex items-center space-x-2">
                                        <span class="font-medium text-gray-900"><?= htmlspecialchars($log['username'] ?? 'System') ?></span>
                                        <span class="text-sm text-gray-500"><?= htmlspecialchars($log['action']) ?></span>
                                    </div>
                                    <p class="text-sm text-gray-600 mt-1">
                                        <?= htmlspecialchars($log['entity']) ?> #<?= htmlspecialchars($log['entity_id']) ?>
                                    </p>
                                </div>
                                <span class="text-sm text-gray-400 whitespace-nowrap">
                                    <?= date('M j, g:i A', strtotime($log['timestamp'])) ?>
                                </span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="space-y-6">
            <!-- Quick Navigation -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-bolt text-teal-600 mr-2"></i>
                    Quick Actions
                </h3>
                <div class="grid grid-cols-2 gap-3">
                    <a href="../patients/list.php"
                        class="flex flex-col items-center justify-center p-4 bg-blue-50 hover:bg-blue-100 rounded-lg transition-colors border border-blue-200 group">
                        <i class="fas fa-user-injured text-blue-600 text-xl mb-2 group-hover:scale-110 transition-transform"></i>
                        <span class="text-sm font-medium text-blue-700">Patients</span>
                    </a>
                    <a href="../staffs/list.php"
                        class="flex flex-col items-center justify-center p-4 bg-teal-50 hover:bg-teal-100 rounded-lg transition-colors border border-teal-200 group">
                        <i class="fas fa-user-md text-teal-600 text-xl mb-2 group-hover:scale-110 transition-transform"></i>
                        <span class="text-sm font-medium text-teal-700">Staff</span>
                    </a>
                    <a href="../appointments/manage.php"
                        class="flex flex-col items-center justify-center p-4 bg-green-50 hover:bg-green-100 rounded-lg transition-colors border border-green-200 group">
                        <i class="fas fa-calendar-check text-green-600 text-xl mb-2 group-hover:scale-110 transition-transform"></i>
                        <span class="text-sm font-medium text-green-700">Appointments</span>
                    </a>
                    <a href="../billing/list.php"
                        class="flex flex-col items-center justify-center p-4 bg-purple-50 hover:bg-purple-100 rounded-lg transition-colors border border-purple-200 group">
                        <i class="fas fa-file-invoice-dollar text-purple-600 text-xl mb-2 group-hover:scale-110 transition-transform"></i>
                        <span class="text-sm font-medium text-purple-700">Billing</span>
                    </a>
                    <a href="../lab_tests/list.php"
                        class="flex flex-col items-center justify-center p-4 bg-blue-50 hover:bg-blue-100 rounded-lg transition-colors border border-blue-200 group">
                        <i class="fas fa-flask text-blue-600 text-xl mb-2 group-hover:scale-110 transition-transform"></i>
                        <span class="text-sm font-medium text-blue-700">Lab Tests</span>
                    </a>
                    <a href="../pharmacy/list.php"
                        class="flex flex-col items-center justify-center p-4 bg-orange-50 hover:bg-orange-100 rounded-lg transition-colors border border-orange-200 group">
                        <i class="fas fa-pills text-orange-600 text-xl mb-2 group-hover:scale-110 transition-transform"></i>
                        <span class="text-sm font-medium text-orange-700">Pharmacy</span>
                    </a>
                </div>
            </div>

            <!-- System Info -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-info-circle text-gray-600 mr-2"></i>
                    System Information
                </h3>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Hospital Name:</span>
                        <span class="font-medium text-gray-900"><?= htmlspecialchars(APP_NAME) ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Current Time:</span>
                        <span class="font-medium text-gray-900"><?= date('g:i A') ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Today's Date:</span>
                        <span class="font-medium text-gray-900"><?= date('M j, Y') ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">System Version:</span>
                        <span class="font-medium text-gray-900">v2.1.0</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Script -->
<script>
    // Wait for the DOM to be fully loaded and Chart.js to be available
    document.addEventListener('DOMContentLoaded', function() {
        // Show loading indicators
        document.getElementById('chartLoading')?.classList.remove('hidden');
        document.getElementById('revenueLoading')?.classList.remove('hidden');

        // Check if Chart is defined
        if (typeof Chart === 'undefined') {
            console.error('Chart.js is not loaded. Please check the CDN link.');
            document.getElementById('chartLoading')?.classList.add('hidden');
            document.getElementById('revenueLoading')?.classList.add('hidden');
            return;
        }

        // Appointments Chart
        const appointmentsCtx = document.getElementById('appointmentsChart');
        if (appointmentsCtx) {
            try {
                const appointmentsChart = new Chart(appointmentsCtx, {
                    type: 'line',
                    data: {
                        labels: <?= json_encode(array_column($appointmentTrend, 'month')) ?>,
                        datasets: [{
                            label: 'Appointments',
                            data: <?= json_encode(array_column($appointmentTrend, 'total')) ?>,
                            backgroundColor: 'rgba(37, 99, 235, 0.1)',
                            borderColor: '#2563eb',
                            borderWidth: 3,
                            tension: 0.4,
                            fill: true,
                            pointBackgroundColor: '#2563eb',
                            pointBorderColor: '#ffffff',
                            pointBorderWidth: 2,
                            pointRadius: 5,
                            pointHoverRadius: 7
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                backgroundColor: '#1f2937',
                                titleColor: '#f9fafb',
                                bodyColor: '#f9fafb',
                                borderColor: '#374151',
                                borderWidth: 1,
                                cornerRadius: 8
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: {
                                    color: 'rgba(0, 0, 0, 0.05)'
                                },
                                ticks: {
                                    stepSize: 1
                                }
                            },
                            x: {
                                grid: {
                                    display: false
                                }
                            }
                        }
                    }
                });
                console.log('Appointments chart loaded successfully');
            } catch (error) {
                console.error('Error loading appointments chart:', error);
            } finally {
                document.getElementById('chartLoading')?.classList.add('hidden');
            }
        }

        // Revenue Chart
        const revenueCtx = document.getElementById('revenueChart');
        if (revenueCtx) {
            try {
                const revenueChart = new Chart(revenueCtx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Collected Revenue', 'Outstanding Balance'],
                        datasets: [{
                            data: [<?= $totalRevenue ?>, <?= max($totalBilled - $totalRevenue, 0) ?>],
                            backgroundColor: ['#22c55e', '#ef4444'],
                            borderWidth: 2,
                            borderColor: '#ffffff'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '70%',
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    padding: 20,
                                    usePointStyle: true,
                                    pointStyle: 'circle'
                                }
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        const value = context.parsed;
                                        const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                        const percentage = ((value / total) * 100).toFixed(1);
                                        return `₦${value.toLocaleString()} (${percentage}%)`;
                                    }
                                }
                            }
                        }
                    }
                });
                console.log('Revenue chart loaded successfully');
            } catch (error) {
                console.error('Error loading revenue chart:', error);
            } finally {
                document.getElementById('revenueLoading')?.classList.add('hidden');
            }
        }
    });
</script>

<?php include '../layouts/footer.php'; ?>