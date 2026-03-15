<?php
require_once '../../app/config/config.php';
require_once '../../app/config/database.php';
require_once '../../app/helpers/auth.php';
requireLogin();

if (!hasRole('admin')) {
    header("Location: " . BASE_URL . "auth/login.php");
    exit;
}

// ✅ Pagination setup
$limit = 10; // users per page
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int) $_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Fetch paginated users with their associated staff/patient info
$query = "
    SELECT 
        u.*,
        s.full_name AS staff_name,
        s.department,
        s.specialization,
        p.full_name AS patient_name,
        p.patient_status
    FROM users u
    LEFT JOIN staff s ON u.id = s.user_id
    LEFT JOIN patients p ON u.id = p.user_id
    GROUP BY u.id
    ORDER BY u.created_at DESC
    LIMIT ? OFFSET ?
";

$stmt = $pdo->prepare($query);
$stmt->execute([$limit, $offset]);
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Total users count
$totalUsers = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalPages = ceil($totalUsers / $limit);

// Role counts for stats
$roleCounts = $pdo->query("
    SELECT role, COUNT(*) as count 
    FROM users 
    GROUP BY role
")->fetchAll(PDO::FETCH_ASSOC);

$roleStats = [];
foreach ($roleCounts as $stat) {
    $roleStats[$stat['role']] = $stat['count'];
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
                    <div class="p-2 bg-indigo-600 rounded-xl shadow-lg">
                        <i class="fas fa-users-cog text-white text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-gray-800">User Management</h1>
                        <p class="text-gray-500 mt-1">Manage system users, roles, and access permissions</p>
                    </div>
                </div>
            </div>
            <div class="flex flex-col sm:flex-row gap-3">
                <a href="../auth/register.php"
                    class="inline-flex items-center justify-center space-x-3 bg-gradient-to-r from-indigo-600 to-indigo-700 hover:from-indigo-700 hover:to-indigo-800 text-white font-semibold py-3 px-6 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300 group">
                    <i class="fas fa-user-plus group-hover:scale-110 transition-transform"></i>
                    <span>Add New User</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Flash Messages -->
    <?php if (isset($_GET['msg']) || isset($_GET['error'])): ?>
        <?php
        $isError = isset($_GET['error']);
        $message = htmlspecialchars($_GET['msg'] ?? $_GET['error']);
        $bgColor = $isError ? 'bg-red-50 border-red-200' : 'bg-green-50 border-green-200';
        $textColor = $isError ? 'text-red-800' : 'text-green-800';
        $icon = $isError ? 'fa-exclamation-circle text-red-500' : 'fa-check-circle text-green-500';
        $borderColor = $isError ? 'border-l-4 border-red-500' : 'border-l-4 border-green-500';
        ?>
        <div id="flash-message" class="<?= $bgColor ?> <?= $borderColor ?> <?= $textColor ?> p-4 rounded-lg mb-6 flex items-start shadow-sm transition-all duration-500 animate-fade-in">
            <i class="fas <?= $icon ?> mt-0.5 mr-3 text-lg"></i>
            <div class="flex-1">
                <p class="font-medium"><?= $message ?></p>
            </div>
            <button onclick="this.parentElement.remove()" class="ml-4 text-gray-400 hover:text-gray-600 transition-colors">
                <i class="fas fa-times"></i>
            </button>
        </div>
    <?php endif; ?>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100 hover:shadow-xl transition-shadow duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Total Users</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1"><?= $totalUsers ?></p>
                </div>
                <div class="p-3 bg-indigo-100 rounded-xl">
                    <i class="fas fa-users text-indigo-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100 hover:shadow-xl transition-shadow duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Staff Members</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">
                        <?= ($roleStats['doctor'] ?? 0) + ($roleStats['nurse'] ?? 0) + ($roleStats['therapist'] ?? 0) + ($roleStats['pharmacist'] ?? 0) + ($roleStats['lab_technician'] ?? 0) + ($roleStats['accountant'] ?? 0) ?>
                    </p>
                </div>
                <div class="p-3 bg-blue-100 rounded-xl">
                    <i class="fas fa-user-md text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100 hover:shadow-xl transition-shadow duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Patients</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1"><?= $roleStats['patient'] ?? 0 ?></p>
                </div>
                <div class="p-3 bg-green-100 rounded-xl">
                    <i class="fas fa-user-injured text-green-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100 hover:shadow-xl transition-shadow duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Admins</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1"><?= $roleStats['admin'] ?? 0 ?></p>
                </div>
                <div class="p-3 bg-purple-100 rounded-xl">
                    <i class="fas fa-shield-alt text-purple-600 text-xl"></i>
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
                    <h2 class="text-xl font-bold text-gray-800">System Users</h2>
                    <p class="text-gray-500 text-sm mt-1">Manage user accounts and access permissions</p>
                </div>
                <div class="mt-4 sm:mt-0 flex flex-col sm:flex-row gap-3">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                        <input type="text"
                            placeholder="Search users..."
                            class="search-input pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 w-full sm:w-64 bg-white shadow-sm">
                    </div>
                    <select class="role-filter px-4 py-3 border border-gray-300 rounded-xl text-gray-700 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors duration-200 bg-white shadow-sm">
                        <option value="">All Roles</option>
                        <option value="admin">Admin</option>
                        <option value="doctor">Doctor</option>
                        <option value="nurse">Nurse</option>
                        <option value="therapist">Therapist</option>
                        <option value="pharmacist">Pharmacist</option>
                        <option value="lab_technician">Lab Technician</option>
                        <option value="accountant">Accountant</option>
                        <option value="patient">Patient</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Desktop Table -->
        <div class="hidden lg:block overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="py-4 px-6 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">User Account</th>
                        <th class="py-4 px-6 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Role & Profile</th>
                        <th class="py-4 px-6 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                        <th class="py-4 px-6 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Created</th>
                        <th class="py-4 px-6 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php foreach ($users as $user):
                        $profileName = $user['staff_name'] ?? $user['patient_name'] ?? 'Not Set';
                        $isStaff = in_array($user['role'], ['admin', 'doctor', 'nurse', 'therapist', 'pharmacist', 'lab_technician', 'accountant']);
                        $isPatient = $user['role'] === 'patient';

                        // Role colors and icons
                        $roleConfig = [
                            'admin' => ['color' => 'bg-purple-100 text-purple-800 border-purple-200', 'icon' => 'shield-alt'],
                            'doctor' => ['color' => 'bg-blue-100 text-blue-800 border-blue-200', 'icon' => 'user-md'],
                            'nurse' => ['color' => 'bg-teal-100 text-teal-800 border-teal-200', 'icon' => 'user-nurse'],
                            'therapist' => ['color' => 'bg-green-100 text-green-800 border-green-200', 'icon' => 'hands-helping'],
                            'pharmacist' => ['color' => 'bg-orange-100 text-orange-800 border-orange-200', 'icon' => 'pills'],
                            'lab_technician' => ['color' => 'bg-indigo-100 text-indigo-800 border-indigo-200', 'icon' => 'flask'],
                            'accountant' => ['color' => 'bg-yellow-100 text-yellow-800 border-yellow-200', 'icon' => 'calculator'],
                            'patient' => ['color' => 'bg-gray-100 text-gray-800 border-gray-200', 'icon' => 'user-injured']
                        ];

                        $roleInfo = $roleConfig[$user['role']] ?? $roleConfig['patient'];
                    ?>
                        <tr class="hover:bg-gray-50 transition-colors duration-150 group" data-role="<?= $user['role'] ?>">
                            <!-- User Account -->
                            <td class="py-4 px-6">
                                <div class="flex items-center space-x-4">
                                    <div class="w-12 h-12 bg-gradient-to-r from-indigo-500 to-indigo-600 rounded-xl flex items-center justify-center text-white font-bold text-lg shadow-lg">
                                        <?= strtoupper(substr($user['username'], 0, 1)) ?>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-center space-x-2">
                                            <h3 class="font-semibold text-gray-900 truncate"><?= htmlspecialchars($user['username']) ?></h3>
                                        </div>
                                        <div class="text-sm text-gray-500 mt-1">
                                            <div class="flex items-center space-x-2">
                                                <span><i class="fas fa-envelope mr-1"></i><?= htmlspecialchars($user['email'] ?? 'No email') ?></span>
                                                <?php if ($user['phone']): ?>
                                                    <span>•</span>
                                                    <span><i class="fas fa-phone mr-1"></i><?= htmlspecialchars($user['phone']) ?></span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <!-- Role & Profile -->
                            <td class="py-4 px-6">
                                <div class="space-y-2">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium border <?= $roleInfo['color'] ?>">
                                        <i class="fas fa-<?= $roleInfo['icon'] ?> mr-2"></i>
                                        <?= ucfirst(str_replace('_', ' ', $user['role'])) ?>
                                    </span>
                                    <div class="text-sm text-gray-600">
                                        <?php if ($isStaff && $user['staff_name']): ?>
                                            <div class="flex items-center">
                                                <i class="fas fa-id-card mr-2 text-gray-400"></i>
                                                <span><?= htmlspecialchars($user['staff_name']) ?></span>
                                            </div>
                                            <?php if ($user['department']): ?>
                                                <div class="text-xs text-gray-500 mt-1">
                                                    <?= htmlspecialchars($user['department']) ?>
                                                    <?php if ($user['specialization']): ?>
                                                        • <?= htmlspecialchars($user['specialization']) ?>
                                                    <?php endif; ?>
                                                </div>
                                            <?php endif; ?>
                                        <?php elseif ($isPatient && $user['patient_name']): ?>
                                            <div class="flex items-center">
                                                <i class="fas fa-hospital-user mr-2 text-gray-400"></i>
                                                <span><?= htmlspecialchars($user['patient_name']) ?></span>
                                            </div>
                                            <?php if ($user['patient_status']): ?>
                                                <div class="text-xs text-gray-500 mt-1 capitalize">
                                                    Status: <?= str_replace('_', ' ', $user['patient_status']) ?>
                                                </div>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span class="text-gray-400 italic">Profile not completed</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>

                            <!-- Status -->
                            <td class="py-4 px-6">
                                <span class="inline-flex items-center px-3 py-2 rounded-full text-sm font-medium border <?= $user['status'] === 'active' ? 'bg-green-100 text-green-800 border-green-200' : 'bg-red-100 text-red-800 border-red-200' ?>">
                                    <i class="fas fa-circle mr-2 text-xs"></i>
                                    <?= ucfirst($user['status']) ?>
                                </span>
                            </td>

                            <!-- Created Date -->
                            <td class="py-4 px-6">
                                <div class="text-sm text-gray-600">
                                    <?= date('M j, Y', strtotime($user['created_at'])) ?>
                                </div>
                                <div class="text-xs text-gray-400">
                                    <?= date('g:i A', strtotime($user['created_at'])) ?>
                                </div>
                            </td>

                            <!-- Actions -->
                            <td class="py-4 px-6 text-right">
                                <div class="flex justify-end space-x-2 opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                                    <!-- <a href="view.php?id=<?= $user['id'] ?>"
                                        class="inline-flex items-center justify-center w-10 h-10 bg-blue-50 hover:bg-blue-100 text-blue-600 rounded-xl transition-colors duration-200 tooltip"
                                        data-tooltip="View Details">
                                        <i class="fas fa-eye"></i>
                                    </a> -->

                                    <a href="edit.php?id=<?= $user['id'] ?>"
                                        class="inline-flex items-center justify-center w-10 h-10 bg-teal-50 hover:bg-teal-100 text-teal-600 rounded-xl transition-colors duration-200 tooltip"
                                        data-tooltip="Edit User">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <?php if ($user['id'] != $_SESSION['user']['id']): ?>
                                        <a href="../../app/controllers/UserController.php?delete=<?= $user['id'] ?>"
                                            class="inline-flex items-center justify-center w-10 h-10 bg-red-50 hover:bg-red-100 text-red-600 rounded-xl transition-colors duration-200 tooltip delete-user"
                                            data-tooltip="Delete User"
                                            onclick="return confirm('Are you sure you want to delete this user? This action cannot be undone.')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    <?php else: ?>
                                        <button class="inline-flex items-center justify-center w-10 h-10 bg-gray-100 text-gray-400 rounded-xl cursor-not-allowed tooltip"
                                            data-tooltip="Cannot delete yourself">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    <?php endif; ?>

                                    <?php if ($user['status'] === 'active' && $user['id'] != $_SESSION['user']['id']): ?>
                                        <a href="../../app/controllers/UserController.php?deactivate=<?= $user['id'] ?>"
                                            class="inline-flex items-center justify-center w-10 h-10 bg-orange-50 hover:bg-orange-100 text-orange-600 rounded-xl transition-colors duration-200 tooltip"
                                            data-tooltip="Deactivate User">
                                            <i class="fas fa-user-slash"></i>
                                        </a>
                                    <?php elseif ($user['status'] === 'inactive'): ?>
                                        <a href="../../app/controllers/UserController.php?activate=<?= $user['id'] ?>"
                                            class="inline-flex items-center justify-center w-10 h-10 bg-green-50 hover:bg-green-100 text-green-600 rounded-xl transition-colors duration-200 tooltip"
                                            data-tooltip="Activate User">
                                            <i class="fas fa-user-check"></i>
                                        </a>
                                    <?php endif; ?>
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
                <?php foreach ($users as $user):
                    $profileName = $user['staff_name'] ?? $user['patient_name'] ?? 'Not Set';
                    $isStaff = in_array($user['role'], ['admin', 'doctor', 'nurse', 'therapist', 'pharmacist', 'lab_technician', 'accountant']);

                    $roleConfig = [
                        'admin' => ['color' => 'bg-purple-100 text-purple-800 border-purple-200', 'icon' => 'shield-alt'],
                        'doctor' => ['color' => 'bg-blue-100 text-blue-800 border-blue-200', 'icon' => 'user-md'],
                        'nurse' => ['color' => 'bg-teal-100 text-teal-800 border-teal-200', 'icon' => 'user-nurse'],
                        'therapist' => ['color' => 'bg-green-100 text-green-800 border-green-200', 'icon' => 'hands-helping'],
                        'pharmacist' => ['color' => 'bg-orange-100 text-orange-800 border-orange-200', 'icon' => 'pills'],
                        'lab_technician' => ['color' => 'bg-indigo-100 text-indigo-800 border-indigo-200', 'icon' => 'flask'],
                        'accountant' => ['color' => 'bg-yellow-100 text-yellow-800 border-yellow-200', 'icon' => 'calculator'],
                        'patient' => ['color' => 'bg-gray-100 text-gray-800 border-gray-200', 'icon' => 'user-injured']
                    ];

                    $roleInfo = $roleConfig[$user['role']] ?? $roleConfig['patient'];
                ?>
                    <div class="p-6 hover:bg-gray-50 transition-colors duration-150" data-role="<?= $user['role'] ?>">
                        <!-- User Header -->
                        <div class="flex items-start justify-between mb-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-12 h-12 bg-gradient-to-r from-indigo-500 to-indigo-600 rounded-xl flex items-center justify-center text-white font-bold text-lg shadow-lg">
                                    <?= strtoupper(substr($user['username'], 0, 1)) ?>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-gray-900 text-lg"><?= htmlspecialchars($user['username']) ?></h3>
                                    <div class="flex items-center space-x-2 mt-1">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium border <?= $roleInfo['color'] ?>">
                                            <i class="fas fa-<?= $roleInfo['icon'] ?> mr-1"></i>
                                            <?= ucfirst(str_replace('_', ' ', $user['role'])) ?>
                                        </span>
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium border <?= $user['status'] === 'active' ? 'bg-green-100 text-green-800 border-green-200' : 'bg-red-100 text-red-800 border-red-200' ?>">
                                            <i class="fas fa-circle mr-1 text-xs"></i>
                                            <?= ucfirst($user['status']) ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- User Details -->
                        <div class="grid grid-cols-1 gap-3 mb-4">
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-envelope mr-2 text-gray-400"></i>
                                <span><?= htmlspecialchars($user['email'] ?? 'No email') ?></span>
                            </div>
                            <?php if ($user['phone']): ?>
                                <div class="flex items-center text-sm text-gray-600">
                                    <i class="fas fa-phone mr-2 text-gray-400"></i>
                                    <span><?= htmlspecialchars($user['phone']) ?></span>
                                </div>
                            <?php endif; ?>
                            <div class="bg-gray-50 rounded-lg p-3">
                                <div class="text-sm font-medium text-gray-800">Profile</div>
                                <div class="text-sm text-gray-600 mt-1">
                                    <?php if ($isStaff && $user['staff_name']): ?>
                                        <?= htmlspecialchars($user['staff_name']) ?>
                                        <?php if ($user['department']): ?>
                                            <div class="text-xs text-gray-500 mt-1">
                                                <?= htmlspecialchars($user['department']) ?>
                                                <?php if ($user['specialization']): ?>
                                                    • <?= htmlspecialchars($user['specialization']) ?>
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>
                                    <?php elseif ($user['role'] === 'patient' && $user['patient_name']): ?>
                                        <?= htmlspecialchars($user['patient_name']) ?>
                                        <?php if ($user['patient_status']): ?>
                                            <div class="text-xs text-gray-500 mt-1 capitalize">
                                                Status: <?= str_replace('_', ' ', $user['patient_status']) ?>
                                            </div>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="text-gray-400 italic">Profile not completed</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="flex justify-between items-center pt-4 border-t border-gray-200">
                            <div class="text-xs text-gray-500">
                                Created: <?= date('M j, Y', strtotime($user['created_at'])) ?>
                            </div>
                            <div class="flex space-x-2">
                                <!-- <a href="view.php?id=<?= $user['id'] ?>"
                                    class="inline-flex items-center justify-center w-12 h-12 bg-blue-50 hover:bg-blue-100 text-blue-600 rounded-xl transition-colors duration-200">
                                    <i class="fas fa-eye"></i>
                                </a> -->

                                <a href="edit.php?id=<?= $user['id'] ?>"
                                    class="inline-flex items-center justify-center w-12 h-12 bg-teal-50 hover:bg-teal-100 text-teal-600 rounded-xl transition-colors duration-200">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <?php if ($user['id'] != $_SESSION['user']['id']): ?>
                                    <a href="../../app/controllers/UserController.php?delete=<?= $user['id'] ?>"
                                        class="inline-flex items-center justify-center w-12 h-12 bg-red-50 hover:bg-red-100 text-red-600 rounded-xl transition-colors duration-200 delete-user"
                                        onclick="return confirm('Are you sure you want to delete this user? This action cannot be undone.')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                <?php else: ?>
                                    <button class="inline-flex items-center justify-center w-12 h-12 bg-gray-100 text-gray-400 rounded-xl cursor-not-allowed">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Empty State -->
        <?php if (empty($users)): ?>
            <div class="text-center py-16">
                <div class="max-w-md mx-auto">
                    <div class="w-24 h-24 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-users text-gray-300 text-4xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-2">No users found</h3>
                    <p class="text-gray-500 mb-8">Get started by creating the first user account in the system.</p>
                    <a href="../auth/register.php"
                        class="inline-flex items-center space-x-3 bg-gradient-to-r from-indigo-600 to-indigo-700 hover:from-indigo-700 hover:to-indigo-800 text-white font-semibold py-3 px-8 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300">
                        <i class="fas fa-user-plus"></i>
                        <span>Add First User</span>
                    </a>
                </div>
            </div>
        <?php else: ?>
<!-- Pagination -->
<?php if ($totalPages > 1): ?>
    <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div class="text-sm text-gray-700 mb-4 sm:mb-0">
                Showing <span class="font-semibold"><?= ($offset + 1) ?></span> to
                <span class="font-semibold"><?= min($offset + $limit, $totalUsers) ?></span> of
                <span class="font-semibold"><?= $totalUsers ?></span> users
            </div>

            <div class="flex items-center space-x-2">
                <!-- Previous Button -->
                <?php if ($page > 1): ?>
                    <a href="?page=<?= $page - 1 ?>"
                        class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-xl text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors duration-200">
                        <i class="fas fa-chevron-left mr-2"></i>
                        Previous
                    </a>
                <?php endif; ?>

                <!-- Page Numbers -->
                <div class="flex space-x-1">
                    <?php
                    // Always show first page
                    if ($page > 3): ?>
                        <a href="?page=1"
                            class="inline-flex items-center justify-center w-10 h-10 rounded-xl text-sm font-medium text-gray-700 bg-white border border-gray-300 hover:bg-gray-50 transition-colors duration-200">
                            1
                        </a>
                        <?php if ($page > 4): ?>
                            <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl text-sm font-medium text-gray-500">
                                ...
                            </span>
                        <?php endif; ?>
                    <?php endif; ?>

                    <?php
                    // Show pages around current page
                    $startPage = max(1, $page - 1);
                    $endPage = min($totalPages, $page + 1);

                    for ($i = $startPage; $i <= $endPage; $i++): ?>
                        <a href="?page=<?= $i ?>"
                            class="inline-flex items-center justify-center w-10 h-10 rounded-xl text-sm font-medium transition-colors duration-200 <?= $i === $page ? 'bg-indigo-600 text-white shadow-lg' : 'text-gray-700 bg-white border border-gray-300 hover:bg-gray-50' ?>">
                            <?= $i ?>
                        </a>
                    <?php endfor; ?>

                    <?php
                    // Always show last page
                    if ($page < $totalPages - 2): ?>
                        <?php if ($page < $totalPages - 3): ?>
                            <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl text-sm font-medium text-gray-500">
                                ...
                            </span>
                        <?php endif; ?>
                        <a href="?page=<?= $totalPages ?>"
                            class="inline-flex items-center justify-center w-10 h-10 rounded-xl text-sm font-medium text-gray-700 bg-white border border-gray-300 hover:bg-gray-50 transition-colors duration-200">
                            <?= $totalPages ?>
                        </a>
                    <?php endif; ?>
                </div>

                <!-- Next Button -->
                <?php if ($page < $totalPages): ?>
                    <a href="?page=<?= $page + 1 ?>"
                        class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-xl text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors duration-200">
                        Next
                        <i class="fas fa-chevron-right ml-2"></i>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Search functionality
        const searchInput = document.querySelector('.search-input');
        const roleFilter = document.querySelector('.role-filter');

        function filterUsers() {
            const searchTerm = searchInput.value.toLowerCase().trim();
            const selectedRole = roleFilter.value;

            // Desktop table rows
            const desktopRows = document.querySelectorAll('tbody tr');
            desktopRows.forEach(row => {
                const text = row.textContent.toLowerCase();
                const rowRole = row.getAttribute('data-role');

                const matchesSearch = text.includes(searchTerm);
                const matchesRole = !selectedRole || rowRole === selectedRole;

                row.style.display = (matchesSearch && matchesRole) ? '' : 'none';
            });

            // Mobile cards
            const mobileCards = document.querySelectorAll('.lg\\:hidden > div > div');
            mobileCards.forEach(card => {
                const text = card.textContent.toLowerCase();
                const cardRole = card.getAttribute('data-role');

                const matchesSearch = text.includes(searchTerm);
                const matchesRole = !selectedRole || cardRole === selectedRole;

                card.style.display = (matchesSearch && matchesRole) ? '' : 'none';
            });
        }

        searchInput.addEventListener('input', filterUsers);
        roleFilter.addEventListener('change', filterUsers);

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

        // Flash message auto-dismiss
        const flashMessage = document.getElementById('flash-message');
        if (flashMessage) {
            setTimeout(() => {
                flashMessage.style.opacity = '0';
                flashMessage.style.transform = 'translateY(-10px)';
                setTimeout(() => flashMessage.remove(), 500);
            }, 5000);
        }

        // Enhanced delete confirmation
        const deleteButtons = document.querySelectorAll('.delete-user');
        deleteButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                if (!confirm('Are you sure you want to delete this user? This action cannot be undone and will remove all associated records.')) {
                    e.preventDefault();
                    return;
                }

                // Add loading state
                const originalHTML = this.innerHTML;
                this.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                this.style.pointerEvents = 'none';
                this.classList.add('opacity-50');
            });
        });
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
</style>

<?php include '../layouts/footer.php'; ?>