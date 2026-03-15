<div class="space-y-8">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <h2 class="text-2xl font-bold text-gray-800">Staff Dashboard</h2>
        <div class="flex items-center space-x-2 text-sm text-gray-500">
            <i class="fas fa-user-md text-teal-500"></i>
            <span>Professional Overview</span>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-blue-50 rounded-xl p-4 border border-blue-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-600 text-sm font-medium">Appointments</p>
                    <p class="text-2xl font-bold text-blue-800 mt-1"><?= count($profileData['appointments'] ?? []) ?></p>
                </div>
                <div class="p-2 bg-blue-100 rounded-lg">
                    <i class="fas fa-calendar-check text-blue-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-green-50 rounded-xl p-4 border border-green-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-600 text-sm font-medium">Treatment Plans</p>
                    <p class="text-2xl font-bold text-green-800 mt-1"><?= count($profileData['treatment_plans'] ?? []) ?></p>
                </div>
                <div class="p-2 bg-green-100 rounded-lg">
                    <i class="fas fa-stethoscope text-green-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-purple-50 rounded-xl p-4 border border-purple-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-purple-600 text-sm font-medium">Care Teams</p>
                    <p class="text-2xl font-bold text-purple-800 mt-1"><?= count($profileData['care_teams'] ?? []) ?></p>
                </div>
                <div class="p-2 bg-purple-100 rounded-lg">
                    <i class="fas fa-users text-purple-600"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Appointments Section -->
    <section>
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-semibold text-gray-800">My Appointments</h3>
            <a href="../appointments/manage.php" class="inline-flex items-center space-x-2 text-blue-600 hover:text-blue-700 font-medium text-sm">
                <span>View All</span>
                <i class="fas fa-chevron-right"></i>
            </a>
        </div>

        <?php if ($profileData['appointments']): ?>
            <div class="space-y-4">
                <?php foreach ($profileData['appointments'] as $a): ?>
                    <div class="flex items-center justify-between p-4 rounded-xl border border-gray-200 hover:border-blue-300 transition-colors duration-200">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl flex items-center justify-center text-white">
                                <i class="fas fa-calendar-alt"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-800"><?= htmlspecialchars($a['purpose']) ?></h4>
                                <p class="text-sm text-gray-600">With <?= htmlspecialchars($a['patient_name']) ?></p>
                                <p class="text-xs text-gray-500"><?= date('M d, Y H:i', strtotime($a['appointment_date'])) ?></p>
                            </div>
                        </div>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium <?= $a['status'] === 'completed' ? 'bg-green-100 text-green-800' : ($a['status'] === 'scheduled' ? 'bg-blue-100 text-blue-800' : 'bg-red-100 text-red-800') ?>">
                            <?= ucfirst($a['status']) ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-8">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-calendar-times text-gray-400 text-xl"></i>
                </div>
                <p class="text-gray-500">No appointments scheduled</p>
            </div>
        <?php endif; ?>
    </section>

    <!-- Treatment Plans Section -->
    <section>
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-semibold text-gray-800">Treatment Plans</h3>
            <a href="../treatment_plans/list.php" class="inline-flex items-center space-x-2 text-green-600 hover:text-green-700 font-medium text-sm">
                <span>View All</span>
                <i class="fas fa-chevron-right"></i>
            </a>
        </div>

        <?php if ($profileData['treatment_plans']): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <?php foreach ($profileData['treatment_plans'] as $tp): ?>
                    <div class="p-4 rounded-xl border border-gray-200 hover:border-green-300 transition-colors duration-200">
                        <div class="flex items-center justify-between mb-3">
                            <h4 class="font-semibold text-gray-800"><?= htmlspecialchars($tp['plan_name']) ?></h4>
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium <?= $tp['status'] === 'active' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' ?>">
                                <?= ucfirst($tp['status']) ?>
                            </span>
                        </div>
                        <p class="text-sm text-gray-600 mb-2">Patient: <?= htmlspecialchars($tp['patient_name']) ?></p>
                        <?php if (!empty($tp['goals'])): ?>
                            <p class="text-sm text-gray-600 mb-3"><?= htmlspecialchars(substr($tp['goals'], 0, 100)) ?>...</p>
                        <?php endif; ?>
                        <div class="flex items-center justify-between text-xs text-gray-500">
                            <span>Start: <?= date('M d, Y', strtotime($tp['start_date'])) ?></span>
                            <?php if (!empty($tp['end_date'])): ?>
                                <span>End: <?= date('M d, Y', strtotime($tp['end_date'])) ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-8">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-stethoscope text-gray-400 text-xl"></i>
                </div>
                <p class="text-gray-500">No treatment plans assigned</p>
            </div>
        <?php endif; ?>
    </section>

    <!-- Care Teams Section -->
    <?php if (!empty($profileData['care_teams'])): ?>
        <section>
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-semibold text-gray-800">Care Teams</h3>
                <a href="../care_teams/manage.php" class="inline-flex items-center space-x-2 text-purple-600 hover:text-purple-700 font-medium text-sm">
                    <span>View All</span>
                    <i class="fas fa-chevron-right"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <?php foreach ($profileData['care_teams'] as $ct): ?>
                    <div class="p-4 rounded-xl border border-gray-200 hover:border-purple-300 transition-colors duration-200">
                        <div class="flex items-center space-x-3 mb-3">
                            <div class="w-10 h-10 bg-gradient-to-r from-purple-500 to-purple-600 rounded-xl flex items-center justify-center text-white">
                                <i class="fas fa-users"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-800"><?= htmlspecialchars($ct['team_name']) ?></h4>
                                <p class="text-sm text-gray-600">Role: <?= htmlspecialchars($ct['role_in_team']) ?></p>
                            </div>
                        </div>
                        <?php if (!empty($ct['description'])): ?>
                            <p class="text-sm text-gray-600"><?= htmlspecialchars(substr($ct['description'], 0, 100)) ?>...</p>
                        <?php endif; ?>
                        <div class="flex items-center justify-between text-xs text-gray-500 mt-3">
                            <span>
                                Joined:
                                <?php if (!empty($ct['joined_on'])): ?>
                                    <?= date('M d, Y', strtotime($ct['joined_on'])) ?>
                                <?php else: ?>
                                    <em>Not specified</em>
                                <?php endif; ?>
                            </span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
</div>