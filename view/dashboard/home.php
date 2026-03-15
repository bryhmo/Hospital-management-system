<?php
$title = "Dashboard";
include __DIR__ . '/../layouts/header.php';
?>
<h2 class="text-2xl font-bold text-blue-700 mb-6">Hospital Dashboard</h2>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
    <div class="bg-white p-4 rounded shadow hover:shadow-lg transition">
        <h3 class="text-gray-500">Total Patients</h3>
        <p class="text-3xl font-bold text-blue-600"><?= count($patients); ?></p>
    </div>
    <div class="bg-white p-4 rounded shadow hover:shadow-lg transition">
        <h3 class="text-gray-500">Appointments</h3>
        <p class="text-3xl font-bold text-teal-600">12</p>
    </div>
    <div class="bg-white p-4 rounded shadow hover:shadow-lg transition">
        <h3 class="text-gray-500">Bills Issued</h3>
        <p class="text-3xl font-bold text-green-600">8</p>
    </div>
</div>

<div class="bg-white p-4 rounded shadow">
    <h3 class="text-xl font-semibold text-blue-700 mb-3">Recent Patients</h3>
    <table class="min-w-full border text-sm">
        <thead class="bg-blue-600 text-white">
            <tr>
                <th class="py-2 px-3 text-left">ID</th>
                <th class="py-2 px-3 text-left">Name</th>
                <th class="py-2 px-3 text-left">Diagnosis</th>
                <th class="py-2 px-3 text-left">Admission</th>
            </tr>
        </thead>
        <tbody>
        <?php if(!empty($patients)): ?>
            <?php foreach($patients as $p): ?>
            <tr class="border-b hover:bg-gray-50">
                <td class="py-2 px-3"><?= htmlspecialchars($p['id']); ?></td>
                <td class="py-2 px-3"><?= htmlspecialchars($p['full_name']); ?></td>
                <td class="py-2 px-3"><?= htmlspecialchars($p['diagnosis']); ?></td>
                <td class="py-2 px-3"><?= htmlspecialchars($p['admission_date']); ?></td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="4" class="text-center text-gray-500 py-3">No patients found</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
