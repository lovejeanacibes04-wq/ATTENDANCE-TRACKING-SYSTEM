<?php
session_start();

// All times use Philippine Time (PHT - UTC+8) - set in database/conn.php
// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

include '../../database/conn.php';
include '../../model/AttendanceHelper.php';

$employee_id = isset($_GET['id']) ? $_GET['id'] : '';

if (empty($employee_id)) {
    header('Location: index.php');
    exit;
}

// Get employee details
$sql = "SELECT * FROM employees WHERE employee_id = '$employee_id'";
$result = $conn->query($sql);

if ($result->num_rows === 0) {
    header('Location: index.php');
    exit;
}

$employee = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Edit Employee</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-emerald-50 to-green-100">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <nav class="w-80 bg-gradient-to-b from-green-700 to-green-800 text-white p-8 shadow-lg fixed h-screen overflow-y-auto">
            <div class="mb-12 pb-8 border-b border-green-600">
                <h2 class="text-2xl font-bold text-white">Admin Panel</h2>
                <p class="text-green-100 text-sm mt-4 pt-4 border-t border-green-600">👤 <?php echo htmlspecialchars($_SESSION['admin_username']); ?></p>
            </div>
            <ul class="space-y-3">
                <li><a href="portal.php" class="block px-4 py-3 rounded hover:bg-green-600 transition">Back to Portal</a></li>
                <li><a href="index.php" class="block px-4 py-3 rounded hover:bg-green-600 transition">Dashboard</a></li>
                <li><a href="register.php" class="block px-4 py-3 rounded hover:bg-green-600 transition">Register Employee</a></li>
                <li><a href="attendance.php" class="block px-4 py-3 rounded hover:bg-green-600 transition">Attendance Records</a></li>
                <li><a href="../../src/employee.php" class="block px-4 py-3 rounded hover:bg-green-600 transition">Employee Time In/Out</a></li>
                <li><a href="logout.php" class="block px-4 py-3 rounded hover:bg-red-600 transition">Logout</a></li>
            </ul>
        </nav>

        <!-- Main Content -->
        <main class="flex-1 ml-80 p-8">
            <div class="mb-8">
                <h1 class="text-4xl font-bold text-gray-800">Edit Employee</h1>
                <p class="text-gray-600 mt-2">Modify employee details</p>
            </div>

            <!-- Message Container -->
            <div id="notification-container"></div>

            <!-- Form Section -->
            <div class="bg-white rounded-lg shadow-lg p-8 max-w-2xl">
                <form id="editEmployeeForm" enctype="multipart/form-data" class="space-y-6">
                    <input type="hidden" name="action" value="update_employee">
                    <input type="hidden" name="employee_id" value="<?php echo htmlspecialchars($employee['employee_id']); ?>">

                    <!-- ID Number -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">ID Number (Read-only)</label>
                        <input 
                            type="text" 
                            value="<?php echo htmlspecialchars($employee['id_number']); ?>"
                            disabled
                            class="w-full px-4 py-3 bg-gray-100 border border-gray-300 rounded-lg text-gray-600 cursor-not-allowed"
                        >
                    </div>

                    <!-- First Name & Last Name -->
                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <label for="first_name" class="block text-sm font-semibold text-gray-700 mb-2">First Name *</label>
                            <input 
                                type="text" 
                                id="first_name" 
                                name="first_name" 
                                placeholder="Enter first name"
                                value="<?php echo htmlspecialchars($employee['first_name']); ?>"
                                required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                            >
                        </div>
                        <div>
                            <label for="last_name" class="block text-sm font-semibold text-gray-700 mb-2">Last Name *</label>
                            <input 
                                type="text" 
                                id="last_name" 
                                name="last_name" 
                                placeholder="Enter last name"
                                value="<?php echo htmlspecialchars($employee['last_name']); ?>"
                                required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                            >
                        </div>
                    </div>

                    <!-- Current Profile Picture -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Current Profile Picture</label>
                        <div class="flex items-center gap-4">
                            <img src="../../src/assets/images/<?php echo htmlspecialchars($employee['profile_picture'] ?? 'default-avatar.svg'); ?>" 
                                 alt="Current Profile Picture" 
                                 class="w-16 h-16 rounded-full object-cover border-2 border-gray-200"
                                 onerror="this.src='https://via.placeholder.com/64x64/cccccc/666666?text=No+Image'">
                            <span class="text-sm text-gray-600"><?php echo htmlspecialchars($employee['profile_picture'] ?? 'default-avatar.svg'); ?></span>
                        </div>
                    </div>

                    <!-- Profile Picture Upload -->
                    <div>
                        <label for="profile_picture" class="block text-sm font-semibold text-gray-700 mb-2">
                            Change Profile Picture <span class="text-gray-500 text-xs">(optional)</span>
                        </label>
                        <input 
                            type="file" 
                            id="profile_picture" 
                            name="profile_picture" 
                            accept="image/*"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-green-50 file:text-green-700 hover:file:bg-green-100"
                        >
                        <p class="text-xs text-gray-500 mt-1">Accepted formats: JPG, PNG, GIF. Max size: 2MB. Leave empty to keep current picture.</p>
                    </div>

                    <!-- Position -->
                    <div>
                        <label for="position" class="block text-sm font-semibold text-gray-700 mb-2">Position *</label>
                        <select 
                            id="position" 
                            name="position" 
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                        >
                            <option value="">-- Select Position --</option>
                            <option value="Cashier" <?php echo $employee['position'] === 'Cashier' ? 'selected' : ''; ?>>Cashier</option>
                            <option value="Sales Lady" <?php echo $employee['position'] === 'Sales Lady' ? 'selected' : ''; ?>>Sales Lady</option>
                            <option value="Ticket Inspector" <?php echo $employee['position'] === 'Ticket Inspector' ? 'selected' : ''; ?>>Ticket Inspector</option>
                            <option value="Station Manager" <?php echo $employee['position'] === 'Station Manager' ? 'selected' : ''; ?>>Station Manager</option>
                            <option value="Customer Service Officer" <?php echo $employee['position'] === 'Customer Service Officer' ? 'selected' : ''; ?>>Customer Service Officer</option>
                            <option value="Security Officer" <?php echo $employee['position'] === 'Security Officer' ? 'selected' : ''; ?>>Security Officer</option>
                            <option value="Maintenance Officer" <?php echo $employee['position'] === 'Maintenance Officer' ? 'selected' : ''; ?>>Maintenance Officer</option>
                            <option value="Administrative Staff" <?php echo $employee['position'] === 'Administrative Staff' ? 'selected' : ''; ?>>Administrative Staff</option>
                            <option value="Supervisor" <?php echo $employee['position'] === 'Supervisor' ? 'selected' : ''; ?>>Supervisor</option>
                            <option value="Attendant" <?php echo $employee['position'] === 'Attendant' ? 'selected' : ''; ?>>Attendant</option>
                        </select>
                    </div>

                    <!-- Email & Phone -->
                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                            <input 
                                type="email" 
                                id="email" 
                                name="email" 
                                placeholder="Enter email"
                                value="<?php echo htmlspecialchars($employee['email'] ?? ''); ?>"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                            >
                        </div>
                        <div>
                            <label for="phone" class="block text-sm font-semibold text-gray-700 mb-2">Phone</label>
                            <input 
                                type="tel" 
                                id="phone" 
                                name="phone" 
                                placeholder="Enter phone"
                                value="<?php echo htmlspecialchars($employee['phone'] ?? ''); ?>"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                            >
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="flex gap-4 pt-6">
                        <button type="submit" class="px-8 py-3 bg-green-600 text-white font-semibold rounded-lg hover:bg-green-700 transition shadow-md">
                            Update Employee
                        </button>
                        <a href="index.php" class="px-8 py-3 bg-gray-500 text-white font-semibold rounded-lg hover:bg-gray-600 transition shadow-md">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <!-- Scripts -->
    <script src="../../src/assets/js/ajax-handler.js"></script>
    <script>
        document.getElementById('editEmployeeForm').addEventListener('submit', function(e) {
            e.preventDefault();
            showSpinner(true);

            AjaxHandler.submitForm(this, 'api-handler.php', function(response) {
                showSpinner(false);
                const container = document.getElementById('notification-container');
                
                if (response.success) {
                    const notification = showNotification('✅ ' + response.message, 'success', 3000);
                    notification.className = 'border px-4 py-3 rounded relative mb-4 bg-green-100 border-green-400 text-green-700';
                    setTimeout(() => {
                        window.location.href = 'index.php';
                    }, 2000);
                } else {
                    const notification = showNotification('❌ ' + response.message, 'error', 5000);
                    notification.className = 'border px-4 py-3 rounded relative mb-4 bg-red-100 border-red-400 text-red-700';
                }
            }, function(error) {
                showSpinner(false);
                showNotification('❌ Error: ' + error.message, 'error', 5000);
            });
        });
    </script>
</body>
</html>
