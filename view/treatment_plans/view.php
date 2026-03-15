<?php
require_once '../../app/config/config.php';
require_once '../../app/config/database.php';
require_once '../../app/models/TreatmentPlan.php';
require_once '../../app/helpers/auth.php';

requireLogin();

$tpModel = new TreatmentPlan($pdo);
$plan = $tpModel->find(intval($_GET['id']));

include '../layouts/header.php';
include '../layouts/sidebar.php';
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-8">
        <div class="mb-4 md:mb-0">
            <h1 class="text-3xl font-bold text-gray-900">Treatment Plan Details</h1>
            <p class="text-gray-600 mt-2">Complete overview of the treatment plan and its objectives</p>
        </div>
        <div class="flex space-x-3">
            <?php if ($role === 'admin' || $role === 'doctor'): ?>
            <a href="edit.php?id=<?= $plan['id'] ?>"
                class="inline-flex items-center space-x-2 bg-teal-600 hover:bg-teal-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors duration-200 shadow-sm">
                <i class="fas fa-edit"></i>
                <span>Edit Plan</span>
            </a>
            <?php endif; ?>
            <a href="list.php"
                class="inline-flex items-center space-x-2 bg-gray-600 hover:bg-gray-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors duration-200 shadow-sm">
                <i class="fas fa-arrow-left"></i>
                <span>Back to List</span>
            </a>
        </div>
    </div>

    <!-- Main Plan Card -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-green-600 to-green-700 px-6 py-5">
            <div class="flex items-center space-x-4">
                <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center">
                    <i class="fas fa-clipboard-list text-white text-2xl"></i>
                </div>
                <div class="flex-1">
                    <h2 class="text-2xl font-bold text-white"><?= htmlspecialchars($plan['plan_name']) ?></h2>
                    <p class="text-green-100 mt-1">Treatment Plan Overview</p>
                </div>
                <div class="text-right">
                    <div class="text-white text-sm">Plan ID</div>
                    <div class="text-white font-mono font-bold">#<?= $plan['id'] ?></div>
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="p-6 space-y-6">
            <!-- Basic Information Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-500 mb-1">Patient</label>
                        <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg border border-gray-200">
                            <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-user text-green-600"></i>
                            </div>
                            <span class="text-gray-900 font-medium"><?= htmlspecialchars($plan['patient_name']) ?></span>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-500 mb-1">Assigned By</label>
                        <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg border border-gray-200">
                            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-user-md text-blue-600"></i>
                            </div>
                            <span class="text-gray-900"><?= htmlspecialchars($plan['assigned_by_name'] ?? 'Not assigned') ?></span>
                        </div>
                    </div>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-500 mb-1">Status</label>
                        <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg border border-gray-200">
                            <span class="inline-flex items-center px-3 py-2 rounded-full text-sm font-medium 
                            <?= $plan['status'] === 'active' ? 'bg-green-100 text-green-800' : ($plan['status'] === 'completed' ? 'bg-blue-100 text-blue-800' : ($plan['status'] === 'cancelled' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800')) ?>">
                                <i class="fas fa-circle mr-2 text-xs"></i>
                                <?= ucfirst($plan['status']) ?>
                            </span>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-500 mb-1">Created On</label>
                        <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg border border-gray-200">
                            <div class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-calendar-plus text-gray-400"></i>
                            </div>
                            <span class="text-gray-900"><?= htmlspecialchars($plan['created_at']) ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Timeline -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-1">Start Date</label>
                    <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg border border-gray-200">
                        <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-play-circle text-green-500"></i>
                        </div>
                        <span class="text-gray-900 font-medium"><?= $plan['start_date'] ? htmlspecialchars($plan['start_date']) : 'Not started' ?></span>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-1">End Date</label>
                    <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg border border-gray-200">
                        <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-flag-checkered text-blue-500"></i>
                        </div>
                        <span class="text-gray-900 font-medium"><?= $plan['end_date'] ? htmlspecialchars($plan['end_date']) : 'Not specified' ?></span>
                    </div>
                </div>
            </div>

            <!-- Progress Bar (if applicable) -->
            <?php if ($plan['start_date'] && $plan['end_date']): ?>
                <?php
                $start = new DateTime($plan['start_date']);
                $end = new DateTime($plan['end_date']);
                $today = new DateTime();
                $totalDays = $start->diff($end)->days;
                $daysPassed = $start->diff($today)->days;
                $progress = min(100, max(0, ($daysPassed / $totalDays) * 100));
                ?>
                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-2">Plan Progress</label>
                    <div class="bg-gray-200 rounded-full h-3">
                        <div class="bg-green-600 h-3 rounded-full transition-all duration-500"
                            style="width: <?= $progress ?>%"></div>
                    </div>
                    <div class="flex justify-between text-xs text-gray-500 mt-1">
                        <span>Start: <?= htmlspecialchars($plan['start_date']) ?></span>
                        <span><?= round($progress) ?>%</span>
                        <span>End: <?= htmlspecialchars($plan['end_date']) ?></span>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Goals Section -->
            <div>
                <label class="block text-sm font-medium text-gray-500 mb-3 flex items-center">
                    <i class="fas fa-bullseye mr-2 text-purple-600"></i>
                    Treatment Goals & Objectives
                </label>
                <div class="bg-purple-50 rounded-lg p-4 border border-purple-200">
                    <p class="text-gray-700 leading-relaxed whitespace-pre-line"><?= htmlspecialchars($plan['goals']) ?></p>
                </div>
            </div>

            <!-- Additional Information (if available) -->
            <?php if (!empty($plan['description']) || !empty($plan['notes'])): ?>
                <div class="space-y-4">
                    <?php if (!empty($plan['description'])): ?>
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-2">Description</label>
                            <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                                <p class="text-gray-700"><?= nl2br(htmlspecialchars($plan['description'])) ?></p>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($plan['notes'])): ?>
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-2">Additional Notes</label>
                            <div class="bg-yellow-50 rounded-lg p-4 border border-yellow-200">
                                <p class="text-gray-700"><?= nl2br(htmlspecialchars($plan['notes'])) ?></p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Actions Footer -->
        <div class="border-t border-gray-200 px-6 py-4 bg-gray-50">
            <div class="flex flex-col sm:flex-row gap-3">
            <?php if ($role === 'admin' || $role === 'doctor'): ?>
                <a href="edit.php?id=<?= $plan['id'] ?>"
                    class="flex-1 inline-flex items-center justify-center space-x-2 bg-teal-600 hover:bg-teal-700 text-white font-semibold py-3 px-4 rounded-lg transition-colors duration-200 shadow-sm">
                    <i class="fas fa-edit"></i>
                    <span>Edit Treatment Plan</span>
                </a>
            <?php endif; ?>
                <a href="list.php"
                    class="flex-1 inline-flex items-center justify-center space-x-2 bg-gray-600 hover:bg-gray-700 text-white font-semibold py-3 px-4 rounded-lg transition-colors duration-200 shadow-sm">
                    <i class="fas fa-arrow-left"></i>
                    <span>Back to Plans</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Quick Stats (if additional data is available) -->
    <?php
    // You can add additional stats here if your model provides them
    // For example: sessions completed, milestones achieved, etc.
    ?>
    <!--
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 text-center">
            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3">
                <i class="fas fa-calendar-check text-blue-600 text-xl"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-900">12</h3>
            <p class="text-gray-600">Sessions Completed</p>
        </div>
        
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 text-center">
            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                <i class="fas fa-flag text-green-600 text-xl"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-900">8</h3>
            <p class="text-gray-600">Milestones Achieved</p>
        </div>
        
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 text-center">
            <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-3">
                <i class="fas fa-chart-line text-purple-600 text-xl"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-900">85%</h3>
            <p class="text-gray-600">Overall Progress</p>
        </div>
    </div>
    -->
</div>

<script>
    // Add any interactive functionality here if needed
    document.addEventListener('DOMContentLoaded', function() {
        // Example: Add smooth transitions for any interactive elements
        const interactiveElements = document.querySelectorAll('a, button');
        interactiveElements.forEach(el => {
            el.style.transition = 'all 0.2s ease-in-out';
        });
    });
</script>

<?php include '../layouts/footer.php'; ?>