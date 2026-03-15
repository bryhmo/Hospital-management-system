<?php
require_once '../../app/config/config.php';
require_once '../../app/config/database.php';
require_once '../../app/helpers/auth.php';
require_once '../../app/models/AuditLog.php';
requireLogin();

if (!hasRole('admin')) {
    header("Location: " . BASE_URL . "auth/login.php");
    exit;
}

$logger = new AuditLog($pdo);

// 🔹 Pagination setup
$limit = 20; // records per page
$page = isset($_GET['page']) && $_GET['page'] > 0 ? (int) $_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Fetch paginated data
$result = $logger->paginate($page, $limit);
$logs = $result['data'];
$totalLogs = $result['total'] ?? 0;
$totalPages = $result['lastPage'] ?? 1;

include '../layouts/header.php';
include '../layouts/sidebar.php';
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <!-- Header Section -->
    <div class="mb-8">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
            <div class="mb-4 lg:mb-0">
                <div class="flex items-center space-x-3">
                    <div class="p-2 bg-indigo-600 rounded-xl shadow-lg">
                        <i class="fas fa-clipboard-list text-white text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-gray-800">Audit Logs</h1>
                        <p class="text-gray-500 mt-1">Monitor system activities and user actions</p>
                    </div>
                </div>
            </div>
            <div class="flex flex-col sm:flex-row gap-3">
                <button onclick="window.location.reload()"
                    class="inline-flex items-center justify-center space-x-3 bg-gradient-to-r from-indigo-600 to-indigo-700 hover:from-indigo-700 hover:to-indigo-800 text-white font-semibold py-3 px-6 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300 group">
                    <i class="fas fa-sync-alt group-hover:rotate-180 transition-transform"></i>
                    <span>Refresh Logs</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100 hover:shadow-xl transition-shadow duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Total Logs</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1"><?= $totalLogs ?></p>
                </div>
                <div class="p-3 bg-indigo-100 rounded-xl">
                    <i class="fas fa-database text-indigo-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100 hover:shadow-xl transition-shadow duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Today's Activities</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">
                        <?= count(array_filter($logs, function ($log) {
                            return date('Y-m-d') === date('Y-m-d', strtotime($log['timestamp']));
                        })) ?>
                    </p>
                </div>
                <div class="p-3 bg-green-100 rounded-xl">
                    <i class="fas fa-calendar-day text-green-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100 hover:shadow-xl transition-shadow duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Unique Users</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">
                        <?= count(array_unique(array_column($logs, 'username'))) ?>
                    </p>
                </div>
                <div class="p-3 bg-purple-100 rounded-xl">
                    <i class="fas fa-users text-purple-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100 hover:shadow-xl transition-shadow duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">This Page</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1"><?= count($logs) ?></p>
                </div>
                <div class="p-3 bg-orange-100 rounded-xl">
                    <i class="fas fa-list text-orange-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Card -->
    <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
        <!-- Card Header -->
        <div class="px-6 py-5 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-white">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-xl font-bold text-gray-800">System Activity Log</h2>
                    <p class="text-gray-500 text-sm mt-1">Comprehensive audit trail of all system activities</p>
                </div>
                <div class="mt-4 sm:mt-0 flex flex-col sm:flex-row gap-3">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                        <input type="text"
                            placeholder="Search logs..."
                            class="search-input pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 w-full sm:w-64 bg-white shadow-sm">
                    </div>
                    <button class="px-4 py-3 border border-gray-300 rounded-xl text-gray-700 hover:bg-gray-50 transition-colors duration-200 flex items-center space-x-2">
                        <i class="fas fa-filter text-gray-400"></i>
                        <span>Filter</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Desktop Table -->
        <div class="hidden lg:block overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="py-4 px-6 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Log Information</th>
                        <th class="py-4 px-6 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Action Details</th>
                        <th class="py-4 px-6 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Entity</th>
                        <th class="py-4 px-6 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Timestamp</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php foreach ($logs as $log): ?>
                        <tr class="hover:bg-gray-50 transition-colors duration-150 group">
                            <!-- Log Information -->
                            <td class="py-4 px-6">
                                <div class="flex items-center space-x-4">
                                    <div class="w-12 h-12 bg-gradient-to-r from-indigo-500 to-indigo-600 rounded-xl flex items-center justify-center text-white font-bold text-lg shadow-lg">
                                        <i class="fas fa-history"></i>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <h3 class="font-semibold text-gray-900"><?= htmlspecialchars($log['username'] ?? 'System') ?></h3>
                                        <div class="text-sm text-gray-500 mt-1 flex items-center space-x-4">
                                            <span class="flex items-center">
                                                <i class="fas fa-hashtag mr-2 text-gray-400"></i>
                                                Log #<?= $log['id'] ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <!-- Action Details -->
                            <td class="py-4 px-6">
                                <div class="space-y-2">
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm text-gray-600">Action Type</span>
                                        <span class="font-semibold text-gray-900"><?= htmlspecialchars($log['action']) ?></span>
                                    </div>
                                    <?php if ($log['entity_id']): ?>
                                        <div class="flex items-center justify-between">
                                            <span class="text-sm text-gray-600">Entity ID</span>
                                            <span class="font-medium text-indigo-600"><?= htmlspecialchars($log['entity_id']) ?></span>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </td>

                            <!-- Entity -->
                            <td class="py-4 px-6">
                                <?php
                                $entityConfig = [
                                    'user' => ['color' => 'bg-blue-100 text-blue-800 border-blue-200', 'icon' => 'user'],
                                    'patient' => ['color' => 'bg-green-100 text-green-800 border-green-200', 'icon' => 'user-injured'],
                                    'billing' => ['color' => 'bg-purple-100 text-purple-800 border-purple-200', 'icon' => 'file-invoice-dollar'],
                                    'support' => ['color' => 'bg-teal-100 text-teal-800 border-teal-200', 'icon' => 'address-book'],
                                    'system' => ['color' => 'bg-gray-100 text-gray-800 border-gray-200', 'icon' => 'cog']
                                ];
                                $entity = strtolower($log['entity'] ?? 'system');
                                $config = $entityConfig[$entity] ?? $entityConfig['system'];
                                ?>
                                <span class="inline-flex items-center px-3 py-2 rounded-full text-sm font-medium border <?= $config['color'] ?>">
                                    <i class="fas fa-<?= $config['icon'] ?> mr-2"></i>
                                    <?= ucfirst($log['entity']) ?>
                                </span>
                            </td>

                            <!-- Timestamp -->
                            <td class="py-4 px-6">
                                <div class="space-y-1">
                                    <div class="text-sm font-semibold text-gray-900">
                                        <?= date('M d, Y', strtotime($log['timestamp'])) ?>
                                    </div>
                                    <div class="text-sm text-gray-500">
                                        <?= date('h:i A', strtotime($log['timestamp'])) ?>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Mobile Cards -->
        <div class="lg:hidden">
            <div class="divide-y divide-gray-200">
                <?php foreach ($logs as $log): ?>
                    <?php
                    $entityConfig = [
                        'user' => ['color' => 'bg-blue-100 text-blue-800 border-blue-200', 'icon' => 'user'],
                        'patient' => ['color' => 'bg-green-100 text-green-800 border-green-200', 'icon' => 'user-injured'],
                        'billing' => ['color' => 'bg-purple-100 text-purple-800 border-purple-200', 'icon' => 'file-invoice-dollar'],
                        'support' => ['color' => 'bg-teal-100 text-teal-800 border-teal-200', 'icon' => 'address-book'],
                        'system' => ['color' => 'bg-gray-100 text-gray-800 border-gray-200', 'icon' => 'cog']
                    ];
                    $entity = strtolower($log['entity'] ?? 'system');
                    $config = $entityConfig[$entity] ?? $entityConfig['system'];
                    ?>
                    <div class="p-6 hover:bg-gray-50 transition-colors duration-150">
                        <!-- Log Header -->
                        <div class="flex items-start justify-between mb-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-12 h-12 bg-gradient-to-r from-indigo-500 to-indigo-600 rounded-xl flex items-center justify-center text-white font-bold text-lg shadow-lg">
                                    <i class="fas fa-history"></i>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-gray-900 text-lg"><?= htmlspecialchars($log['username'] ?? 'System') ?></h3>
                                    <div class="flex items-center space-x-2 mt-1">
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium border <?= $config['color'] ?>">
                                            <i class="fas fa-<?= $config['icon'] ?> mr-1"></i>
                                            <?= ucfirst($log['entity']) ?>
                                        </span>
                                        <span class="text-sm text-gray-500">
                                            #<?= $log['id'] ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Log Details -->
                        <div class="grid grid-cols-1 gap-3 mb-4">
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">Action</span>
                                <span class="font-semibold text-gray-900"><?= htmlspecialchars($log['action']) ?></span>
                            </div>

                            <?php if ($log['entity_id']): ?>
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-600">Entity ID</span>
                                    <span class="font-medium text-indigo-600"><?= htmlspecialchars($log['entity_id']) ?></span>
                                </div>
                            <?php endif; ?>

                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">Date</span>
                                <span class="font-semibold text-gray-900"><?= date('M d, Y', strtotime($log['timestamp'])) ?></span>
                            </div>

                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">Time</span>
                                <span class="text-sm text-gray-500"><?= date('h:i A', strtotime($log['timestamp'])) ?></span>
                            </div>
                        </div>

                        <!-- Footer -->
                        <div class="flex justify-between items-center pt-4 border-t border-gray-200">
                            <div class="text-xs text-gray-500">
                                Log ID: <?= $log['id'] ?>
                            </div>
                            <div class="text-xs text-gray-500">
                                <?= date('Y-m-d H:i:s', strtotime($log['timestamp'])) ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Empty State -->
        <?php if (empty($logs)): ?>
            <div class="text-center py-16">
                <div class="max-w-md mx-auto">
                    <div class="w-24 h-24 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-clipboard-list text-gray-300 text-4xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-2">No audit logs found</h3>
                    <p class="text-gray-500 mb-8">System activities will appear here as they occur.</p>
                    <button onclick="window.location.reload()"
                        class="inline-flex items-center space-x-3 bg-gradient-to-r from-indigo-600 to-indigo-700 hover:from-indigo-700 hover:to-indigo-800 text-white font-semibold py-3 px-8 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300">
                        <i class="fas fa-sync-alt"></i>
                        <span>Refresh Logs</span>
                    </button>
                </div>
            </div>
        <?php else: ?>
            <!-- Pagination -->
            <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                    <div class="text-sm text-gray-700 mb-4 sm:mb-0">
                        Showing <span class="font-semibold"><?= $offset + 1 ?></span> to
                        <span class="font-semibold"><?= min($offset + $limit, $totalLogs) ?></span> of
                        <span class="font-semibold"><?= $totalLogs ?></span> logs
                    </div>

                    <?php if ($totalPages > 1): ?>
                        <div class="flex items-center space-x-2">
                            <?php if ($page > 1): ?>
                                <a href="?page=<?= $page - 1 ?>"
                                    class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-xl text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors duration-200">
                                    <i class="fas fa-chevron-left mr-2"></i>
                                    Previous
                                </a>
                            <?php endif; ?>

                            <div class="flex space-x-1">
                                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                    <a href="?page=<?= $i ?>"
                                        class="inline-flex items-center justify-center w-10 h-10 rounded-xl text-sm font-medium transition-colors duration-200 <?= $i === $page ? 'bg-indigo-600 text-white shadow-lg' : 'text-gray-700 bg-white border border-gray-300 hover:bg-gray-50' ?>">
                                        <?= $i ?>
                                    </a>
                                <?php endfor; ?>
                            </div>

                            <?php if ($page < $totalPages): ?>
                                <a href="?page=<?= $page + 1 ?>"
                                    class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-xl text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors duration-200">
                                    Next
                                    <i class="fas fa-chevron-right ml-2"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Search functionality
        const searchInput = document.querySelector('.search-input');

        searchInput.addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase().trim();

            // Desktop table rows
            const desktopRows = document.querySelectorAll('tbody tr');
            desktopRows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });

            // Mobile cards
            const mobileCards = document.querySelectorAll('.lg\\:hidden > div > div');
            mobileCards.forEach(card => {
                const text = card.textContent.toLowerCase();
                card.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });

        // Tooltip functionality
        const tooltips = document.querySelectorAll('.tooltip');
        tooltips.forEach(tooltip => {
            tooltip.addEventListener('mouseenter', function(e) {
                const tooltipText = this.getAttribute('data-tooltip');
                if (tooltipText) {
                    const tooltipEl = document.createElement('div');
                    tooltipEl.className = 'fixed z-50 px-3 py-2 text-sm font-medium text-white bg-gray-900 rounded-lg shadow-lg';
                    tooltipEl.textContent = tooltipText;
                    document.body.appendChild(tooltipEl);

                    const rect = this.getBoundingClientRect();
                    tooltipEl.style.left = rect.left + 'px';
                    tooltipEl.style.top = (rect.top - tooltipEl.offsetHeight - 8) + 'px';

                    this._tooltipEl = tooltipEl;
                }
            });

            tooltip.addEventListener('mouseleave', function() {
                if (this._tooltipEl) {
                    this._tooltipEl.remove();
                    this._tooltipEl = null;
                }
            });
        });

        // Auto-refresh every 30 seconds
        setInterval(() => {
            window.location.reload();
        }, 30000);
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

    /* Smooth transitions for search filtering */
    tbody tr,
    .lg\\:hidden>div>div {
        transition: all 0.3s ease-in-out;
    }

    /* Custom scrollbar for table */
    .hidden.lg\\:block::-webkit-scrollbar {
        height: 8px;
    }

    .hidden.lg\\:block::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 4px;
    }

    .hidden.lg\\:block::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 4px;
    }

    .hidden.lg\\:block::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }

    /* Mobile optimizations */
    @media (max-width: 1023px) {
        .max-w-7xl {
            padding-left: 1rem;
            padding-right: 1rem;
        }

        /* Improve touch targets */
        .lg\\:hidden a,
        .lg\\:hidden button {
            min-width: 44px;
            min-height: 44px;
        }
    }

    /* Hover effects */
    .hover-lift:hover {
        transform: translateY(-2px);
        transition: transform 0.2s ease-in-out;
    }

    /* Entity colors */
    .bg-blue-100 {
        background-color: #dbeafe;
    }

    .bg-green-100 {
        background-color: #dcfce7;
    }

    .bg-purple-100 {
        background-color: #f3e8ff;
    }

    .bg-teal-100 {
        background-color: #ccfbf1;
    }

    .bg-indigo-100 {
        background-color: #e0e7ff;
    }
</style>

<?php include '../layouts/footer.php'; ?>