<?php
require_once '../../app/config/config.php';
require_once '../../app/config/database.php';
require_once '../../app/helpers/auth.php';
require_once '../../app/models/User.php';

requireLogin();

if (!hasRole('admin')) {
    header("Location: " . BASE_URL . "auth/login.php");
    exit;
}

// Get user ID from URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['error'] = 'Invalid user ID';
    header("Location: " . BASE_URL . "user/users.php");
    exit;
}

$user_id = (int)$_GET['id'];

// Initialize User model
$userModel = new User($pdo);

// Fetch user data using model - CORRECTED METHOD NAME
$editUser = $userModel->getUserWithProfile($user_id); // Changed from findByIdWithProfile()

if (!$editUser) {
    $_SESSION['error'] = 'User not found';
    header("Location: " . BASE_URL . "user/users.php");
    exit;
}

// Determine profile type and set default values
$isStaff = in_array($editUser['role'], ['admin', 'doctor', 'nurse', 'therapist', 'pharmacist', 'lab_technician', 'accountant']);
$isPatient = $editUser['role'] === 'patient';

// Set profile data using the editUser variable
$full_name = $editUser['staff_name'] ?? $editUser['patient_name'] ?? '';
$department = $editUser['staff_department'] ?? ''; // Fixed field name
$specialization = $editUser['staff_specialization'] ?? '';
$qualification = $editUser['staff_qualification'] ?? '';
$staff_contact = $editUser['staff_contact'] ?? '';
$gender = $editUser['patient_gender'] ?? ''; // Fixed field name
$dob = $editUser['patient_dob'] ?? ''; // Fixed field name
$address = $editUser['patient_address'] ?? ''; // Fixed field name
$emergency_contact = $editUser['emergency_contact'] ?? '';
$diagnosis = $editUser['diagnosis'] ?? '';
$admission_date = $editUser['admission_date'] ?? '';
$discharge_date = $editUser['discharge_date'] ?? '';
$patient_status = $editUser['patient_status'] ?? 'active';
$user_status = $editUser['status'] ?? 'active';

include '../layouts/header.php';
include '../layouts/sidebar.php';
?>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <!-- Header Section -->
    <div class="mb-8">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
            <div class="mb-4 lg:mb-0">
                <div class="flex items-center space-x-3">
                    <a href="users.php" class="p-2 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-xl transition-colors duration-200">
                        <i class="fas fa-arrow-left"></i>
                    </a>
                    <div class="p-2 bg-indigo-600 rounded-xl shadow-lg">
                        <i class="fas fa-user-edit text-white text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-gray-800">Edit User</h1>
                        <p class="text-gray-500 mt-1">Update user information and profile details</p>
                    </div>
                </div>
            </div>
            <div class="text-sm text-gray-500 bg-gray-100 px-3 py-2 rounded-lg">
                Editing: <span class="font-semibold"><?= htmlspecialchars($editUser['username']) ?> (ID: <?= $editUser['id'] ?>)</span>
            </div>
        </div>
    </div>

    <!-- Edit Form -->
    <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
        <form action="../../app/controllers/UserController.php" method="POST" class="p-6">
            <input type="hidden" name="user_id" value="<?= $editUser['id'] ?>">
            <input type="hidden" name="update_user" value="1">

            <!-- User Account Information -->
            <div class="mb-8">
                <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-user-circle mr-3 text-indigo-600"></i>
                    Account Information
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="username" class="block text-sm font-medium text-gray-700 mb-2">Username *</label>
                        <input type="text" id="username" name="username" value="<?= htmlspecialchars($editUser['username']) ?>"
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 bg-white shadow-sm" required>
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                        <input type="email" id="email" name="email" value="<?= htmlspecialchars($editUser['email'] ?? '') ?>"
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 bg-white shadow-sm">
                    </div>

                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                        <input type="tel" id="phone" name="phone" value="<?= htmlspecialchars($editUser['phone'] ?? '') ?>"
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 bg-white shadow-sm">
                    </div>

                    <div>
                        <label for="role" class="block text-sm font-medium text-gray-700 mb-2">Role *</label>
                        <select id="role" name="role"
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors duration-200 bg-white shadow-sm" required>
                            <option value="admin" <?= $editUser['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                            <option value="doctor" <?= $editUser['role'] === 'doctor' ? 'selected' : '' ?>>Doctor</option>
                            <option value="nurse" <?= $editUser['role'] === 'nurse' ? 'selected' : '' ?>>Nurse</option>
                            <option value="therapist" <?= $editUser['role'] === 'therapist' ? 'selected' : '' ?>>Therapist</option>
                            <option value="pharmacist" <?= $editUser['role'] === 'pharmacist' ? 'selected' : '' ?>>Pharmacist</option>
                            <option value="lab_technician" <?= $editUser['role'] === 'lab_technician' ? 'selected' : '' ?>>Lab Technician</option>
                            <option value="accountant" <?= $editUser['role'] === 'accountant' ? 'selected' : '' ?>>Accountant</option>
                            <option value="patient" <?= $editUser['role'] === 'patient' ? 'selected' : '' ?>>Patient</option>
                        </select>
                    </div>

                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status *</label>
                        <select id="status" name="status"
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors duration-200 bg-white shadow-sm" required>
                            <option value="active" <?= $user_status === 'active' ? 'selected' : '' ?>>Active</option>
                            <option value="inactive" <?= $user_status === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Profile Information -->
            <div id="profile-section">
                <!-- Staff Profile -->
                <div id="staff-profile" class="profile-type <?= $isStaff ? '' : 'hidden' ?>">
                    <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                        <i class="fas fa-user-md mr-3 text-blue-600"></i>
                        Staff Profile
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="full_name" class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                            <input type="text" id="full_name" name="full_name" value="<?= htmlspecialchars($full_name) ?>"
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 bg-white shadow-sm">
                        </div>

                        <div>
                            <label for="department" class="block text-sm font-medium text-gray-700 mb-2">Department</label>
                            <input type="text" id="department" name="department" value="<?= htmlspecialchars($department) ?>"
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 bg-white shadow-sm">
                        </div>

                        <div>
                            <label for="specialization" class="block text-sm font-medium text-gray-700 mb-2">Specialization</label>
                            <input type="text" id="specialization" name="specialization" value="<?= htmlspecialchars($specialization) ?>"
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 bg-white shadow-sm">
                        </div>

                        <div>
                            <label for="qualification" class="block text-sm font-medium text-gray-700 mb-2">Qualification</label>
                            <input type="text" id="qualification" name="qualification" value="<?= htmlspecialchars($qualification) ?>"
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 bg-white shadow-sm">
                        </div>

                        <div class="md:col-span-2">
                            <label for="contact" class="block text-sm font-medium text-gray-700 mb-2">Contact Information</label>
                            <textarea id="contact" name="contact" rows="3"
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 bg-white shadow-sm"><?= htmlspecialchars($staff_contact) ?></textarea>
                        </div>
                    </div>
                </div>

                <!-- Patient Profile -->
                <div id="patient-profile" class="profile-type <?= $isPatient ? '' : 'hidden' ?>">
                    <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                        <i class="fas fa-user-injured mr-3 text-green-600"></i>
                        Patient Profile
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="patient_full_name" class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                            <input type="text" id="patient_full_name" name="full_name" value="<?= htmlspecialchars($full_name) ?>"
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 bg-white shadow-sm">
                        </div>

                        <div>
                            <label for="gender" class="block text-sm font-medium text-gray-700 mb-2">Gender</label>
                            <select id="gender" name="gender"
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors duration-200 bg-white shadow-sm">
                                <option value="">Select Gender</option>
                                <option value="male" <?= $gender === 'male' ? 'selected' : '' ?>>Male</option>
                                <option value="female" <?= $gender === 'female' ? 'selected' : '' ?>>Female</option>
                                <option value="other" <?= $gender === 'other' ? 'selected' : '' ?>>Other</option>
                            </select>
                        </div>

                        <div>
                            <label for="dob" class="block text-sm font-medium text-gray-700 mb-2">Date of Birth</label>
                            <input type="date" id="dob" name="dob" value="<?= htmlspecialchars($dob) ?>"
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 bg-white shadow-sm">
                        </div>

                        <div>
                            <label for="patient_status" class="block text-sm font-medium text-gray-700 mb-2">Patient Status</label>
                            <select id="patient_status" name="patient_status"
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors duration-200 bg-white shadow-sm">
                                <option value="active" <?= $patient_status === 'active' ? 'selected' : '' ?>>Active</option>
                                <option value="inactive" <?= $patient_status === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                                <option value="discharged" <?= $patient_status === 'discharged' ? 'selected' : '' ?>>Discharged</option>
                                <option value="transferred" <?= $patient_status === 'transferred' ? 'selected' : '' ?>>Transferred</option>
                            </select>
                        </div>

                        <div class="md:col-span-2">
                            <label for="address" class="block text-sm font-medium text-gray-700 mb-2">Address</label>
                            <textarea id="address" name="address" rows="3"
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 bg-white shadow-sm"><?= htmlspecialchars($address) ?></textarea>
                        </div>

                        <div>
                            <label for="emergency_contact" class="block text-sm font-medium text-gray-700 mb-2">Emergency Contact</label>
                            <input type="text" id="emergency_contact" name="emergency_contact" value="<?= htmlspecialchars($emergency_contact) ?>"
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 bg-white shadow-sm">
                        </div>

                        <div>
                            <label for="diagnosis" class="block text-sm font-medium text-gray-700 mb-2">Diagnosis</label>
                            <input type="text" id="diagnosis" name="diagnosis" value="<?= htmlspecialchars($diagnosis) ?>"
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 bg-white shadow-sm">
                        </div>

                        <div>
                            <label for="admission_date" class="block text-sm font-medium text-gray-700 mb-2">Admission Date</label>
                            <input type="date" id="admission_date" name="admission_date" value="<?= htmlspecialchars($admission_date) ?>"
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 bg-white shadow-sm">
                        </div>

                        <div>
                            <label for="discharge_date" class="block text-sm font-medium text-gray-700 mb-2">Discharge Date</label>
                            <input type="date" id="discharge_date" name="discharge_date" value="<?= htmlspecialchars($discharge_date) ?>"
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 bg-white shadow-sm">
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row justify-end space-y-3 sm:space-y-0 sm:space-x-4 pt-6 border-t border-gray-200">
                <a href="users.php"
                    class="inline-flex items-center justify-center space-x-3 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-3 px-8 rounded-xl shadow-sm hover:shadow transition-all duration-300">
                    <i class="fas fa-times"></i>
                    <span>Cancel</span>
                </a>
                <button type="submit"
                    class="inline-flex items-center justify-center space-x-3 bg-gradient-to-r from-indigo-600 to-indigo-700 hover:from-indigo-700 hover:to-indigo-800 text-white font-semibold py-3 px-8 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300">
                    <i class="fas fa-save"></i>
                    <span>Update User</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const roleSelect = document.getElementById('role');
        const profileTypes = document.querySelectorAll('.profile-type');

        function toggleProfile() {
            const selectedRole = roleSelect.value;
            const isStaff = ['admin', 'doctor', 'nurse', 'therapist', 'pharmacist', 'lab_technician', 'accountant'].includes(selectedRole);
            const isPatient = selectedRole === 'patient';

            profileTypes.forEach(profile => profile.classList.add('hidden'));

            if (isStaff) document.getElementById('staff-profile').classList.remove('hidden');
            else if (isPatient) document.getElementById('patient-profile').classList.remove('hidden');
        }

        roleSelect.addEventListener('change', toggleProfile);
    });
</script>

<style>
    .hidden {
        display: none;
    }

    input,
    select,
    textarea {
        transition: all 0.2s ease-in-out;
    }

    input:focus,
    select:focus,
    textarea:focus {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(99, 102, 241, 0.1);
    }
</style>

<?php include '../layouts/footer.php'; ?>