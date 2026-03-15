<?php
// /app/views/patients/nurse-assignments.php

// ✅ INCLUDE THE CONTROLLER AT THE VERY TOP
require_once '../../app/controllers/NurseAssignmentController.php';

require_once '../../app/config/config.php';
require_once '../../app/config/database.php';
require_once '../../app/models/Patient.php';
require_once '../../app/models/NurseAssignment.php';
require_once '../../app/helpers/auth.php';
requireLogin();

$patientId = $_GET['patient_id'] ?? null;
if (!$patientId) {
    header("Location: list.php");
    exit;
}

$patientModel = new Patient($pdo);
$nurseAssignmentModel = new NurseAssignment($pdo);

$patient = $patientModel->find($patientId);
$assignments = $nurseAssignmentModel->getByPatient($patientId);
$nurses = $nurseAssignmentModel->getAllNurses();

$hasNurses = !empty($nurses);

include '../layouts/header.php';
include '../layouts/sidebar.php';
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-8">
        <div class="mb-4 md:mb-0">
            <h1 class="text-3xl font-bold text-gray-900">Nurse Assignments</h1>
            <p class="text-gray-600 mt-2">
                Manage nurse assignments for
                <span class="font-semibold text-blue-600"><?= htmlspecialchars($patient['full_name']) ?></span>
            </p>
        </div>
        <div class="flex space-x-3">
            <button onclick="openAssignmentModal()"
                class="inline-flex items-center space-x-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors duration-200 shadow-sm">
                <i class="fas fa-plus"></i>
                <span>Assign Nurse</span>
            </button>
            <a href="view.php?id=<?= $patientId ?>"
                class="inline-flex items-center space-x-2 bg-gray-600 hover:bg-gray-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors duration-200 shadow-sm">
                <i class="fas fa-arrow-left"></i>
                <span>Back to Patient</span>
            </a>
        </div>
    </div>

    <!-- ✅ FLASH MESSAGES -->
    <?php if (isset($_SESSION['success'])): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6">
            <div class="flex items-center">
                <i class="fas fa-check-circle mr-2"></i>
                <span><?= $_SESSION['success'] ?></span>
            </div>
            <?php unset($_SESSION['success']); ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6">
            <div class="flex items-center">
                <i class="fas fa-exclamation-circle mr-2"></i>
                <span><?= $_SESSION['error'] ?></span>
            </div>
            <?php unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>

    <!-- Debug Info (Optional - remove in production) -->
    <!-- <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
        <h3 class="text-lg font-semibold text-yellow-800 mb-2">Debug Info</h3>
        <p><strong>Patient ID:</strong> <?= $patientId ?></p>
        <p><strong>Available Nurses:</strong> <?= count($nurses) ?></p>
        <p><strong>Current Assignments:</strong> <?= count($assignments) ?></p>
    </div> -->

    <!-- Assignments List -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="border-b border-gray-200 px-6 py-4 bg-gray-50">
            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                <i class="fas fa-user-nurse mr-2 text-blue-600"></i>
                Current Nurse Assignments
            </h3>
        </div>

        <div class="p-6">
            <?php if ($assignments): ?>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr>
                                <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nurse</th>
                                <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Assignment Date</th>
                                <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Shift</th>
                                <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Assigned By</th>
                                <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach ($assignments as $assignment): ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-10 w-10 bg-blue-100 rounded-full flex items-center justify-center">
                                                <i class="fas fa-user-nurse text-blue-600"></i>
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900">
                                                    <?= htmlspecialchars($assignment['nurse_name']) ?>
                                                </div>
                                                <div class="text-sm text-gray-500">
                                                    <?= htmlspecialchars($assignment['department']) ?>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">
                                        <?= htmlspecialchars($assignment['assignment_date']) ?>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                            <?= $assignment['shift'] === 'morning' ? 'bg-yellow-100 text-yellow-800' : ($assignment['shift'] === 'evening' ? 'bg-orange-100 text-orange-800' :
                                                'bg-indigo-100 text-indigo-800') ?>">
                                            <i class="fas fa-<?= $assignment['shift'] === 'morning' ? 'sun' : ($assignment['shift'] === 'evening' ? 'moon' : 'star') ?> mr-1"></i>
                                            <?= ucfirst($assignment['shift']) ?>
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                            <?= $assignment['status'] === 'active' ? 'bg-green-100 text-green-800' : ($assignment['status'] === 'completed' ? 'bg-gray-100 text-gray-800' :
                                                'bg-red-100 text-red-800') ?>">
                                            <?= ucfirst($assignment['status']) ?>
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">
                                        <?= htmlspecialchars($assignment['assigned_by_name']) ?>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm font-medium">
                                        <div class="flex space-x-2">
                                            <button onclick="openEditModal(<?= htmlspecialchars(json_encode($assignment)) ?>)"
                                                class="text-blue-600 hover:text-blue-900 transition-colors duration-200"
                                                title="Edit Assignment">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <a href="?delete_assignment=<?= $assignment['id'] ?>&patient_id=<?= $patientId ?>"
                                                class="text-red-600 hover:text-red-900 transition-colors duration-200"
                                                onclick="return confirm('Are you sure you want to delete this assignment?')"
                                                title="Delete Assignment">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php if (!empty($assignment['notes'])): ?>
                                    <tr>
                                        <td colspan="6" class="px-4 py-2 bg-gray-50 text-sm text-gray-600">
                                            <strong>Notes:</strong> <?= htmlspecialchars($assignment['notes']) ?>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-8">
                    <i class="fas fa-user-nurse text-gray-300 text-4xl mb-3"></i>
                    <p class="text-gray-500">No nurse assignments found.</p>
                    <p class="text-gray-400 text-sm mt-1">Click "Assign Nurse" to add the first assignment.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Assignment Modal -->
<div id="assignmentModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-full max-w-md shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex justify-between items-center pb-3 border-b">
                <h3 class="text-lg font-semibold text-gray-900" id="modalTitle">Assign Nurse</h3>
                <button onclick="closeAssignmentModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form id="assignmentForm" method="POST" class="mt-4 space-y-4">
                <input type="hidden" name="patient_id" value="<?= $patientId ?>">
                <input type="hidden" name="id" id="assignmentId">

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nurse *</label>
                    <select name="nurse_id" id="nurse_id" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Select a Nurse</option>
                        <?php foreach ($nurses as $nurse): ?>
                            <option value="<?= $nurse['id'] ?>">
                                <?= htmlspecialchars($nurse['full_name']) ?> - <?= htmlspecialchars($nurse['department']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Assignment Date *</label>
                    <input type="date" name="assignment_date" id="assignment_date" required
                        value="<?= date('Y-m-d') ?>"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Shift *</label>
                    <select name="shift" id="shift" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="morning">Morning Shift</option>
                        <option value="evening">Evening Shift</option>
                        <option value="night">Night Shift</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status" id="status"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="active">Active</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
                    <textarea name="notes" id="notes" rows="3"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Any additional notes..."></textarea>
                </div>

                <div class="flex justify-end space-x-3 pt-4">
                    <button type="button" onclick="closeAssignmentModal()"
                        class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors duration-200">
                        Cancel
                    </button>
                    <button type="submit" name="create_nurse_assignment" id="submitButton"
                        class="px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-lg transition-colors duration-200">
                        Assign Nurse
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function openAssignmentModal() {
        document.getElementById('assignmentModal').classList.remove('hidden');
        document.getElementById('modalTitle').textContent = 'Assign Nurse';
        document.getElementById('assignmentForm').reset();
        document.getElementById('assignmentId').value = '';
        document.getElementById('submitButton').name = 'create_nurse_assignment';
        document.getElementById('submitButton').textContent = 'Assign Nurse';
    }

    function openEditModal(assignment) {
        document.getElementById('assignmentModal').classList.remove('hidden');
        document.getElementById('modalTitle').textContent = 'Edit Assignment';
        document.getElementById('assignmentId').value = assignment.id;
        document.getElementById('nurse_id').value = assignment.nurse_id;
        document.getElementById('assignment_date').value = assignment.assignment_date;
        document.getElementById('shift').value = assignment.shift;
        document.getElementById('status').value = assignment.status;
        document.getElementById('notes').value = assignment.notes || '';
        document.getElementById('submitButton').name = 'update_nurse_assignment';
        document.getElementById('submitButton').textContent = 'Update Assignment';
    }

    function closeAssignmentModal() {
        document.getElementById('assignmentModal').classList.add('hidden');
    }

    // Close modal when clicking outside
    window.onclick = function(event) {
        const modal = document.getElementById('assignmentModal');
        if (event.target === modal) {
            closeAssignmentModal();
        }
    }
</script>

<?php include '../layouts/footer.php'; ?>