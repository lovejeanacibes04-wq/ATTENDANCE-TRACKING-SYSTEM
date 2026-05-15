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

$employees = getAllEmployees($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Dashboard</title>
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
                <li><a href="portal.php" class="block px-4 py-3 rounded hover:bg-green-600 transition font-medium">Back to Portal</a></li>
                <li><a href="index.php" class="block px-4 py-3 rounded bg-green-600 font-medium">Dashboard</a></li>
                <li><a href="register.php" class="block px-4 py-3 rounded hover:bg-green-600 transition">Register Employee</a></li>
                <li><a href="attendance.php" class="block px-4 py-3 rounded hover:bg-green-600 transition">Attendance Records</a></li>
                <li><a href="../../src/employee.php" class="block px-4 py-3 rounded hover:bg-green-600 transition">Employee Time In/Out</a></li>
                <li><a href="logout.php" class="block px-4 py-3 rounded hover:bg-red-600 transition">Logout</a></li>
            </ul>
        </nav>

        <!-- Main Content -->
        <main class="flex-1 ml-80 p-8">
            <div class="mb-8">
                <h1 class="text-4xl font-bold text-gray-800">Dashboard</h1>
                <p class="text-gray-600 mt-2">Employee Management</p>
            </div>

            <!-- Notification Container -->
            <div id="notification-container"></div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div class="bg-white rounded-lg shadow-lg p-6 border-l-4 border-green-500">
                    <h3 class="text-gray-600 text-sm font-semibold">Total Employees</h3>
                    <p class="text-4xl font-bold text-green-600 mt-2" id="totalEmployees"><?php echo $employees->num_rows; ?></p>
                </div>
                <div class="bg-white rounded-lg shadow-lg p-6 border-l-4 border-blue-500">
                    <h3 class="text-gray-600 text-sm font-semibold">Today's Date</h3>
                    <p class="text-2xl font-bold text-blue-600 mt-2"><?php echo date('M d, Y'); ?></p>
                </div>
            </div>

            <!-- Employees Section -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <div class="bg-gradient-to-r from-green-600 to-green-700 p-6 flex justify-between items-center">
                    <h2 class="text-2xl font-bold text-white">Registered Employees</h2>
                    <a href="register.php" class="px-6 py-2 bg-white text-green-600 font-semibold rounded-lg hover:bg-green-50 transition shadow">
                        + Add New Employee
                    </a>
                </div>

                <!-- Portfolio Grid -->
                <div class="p-6">
                    <?php if ($employees->num_rows > 0): ?>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6" id="employeesGrid">
                            <?php while ($row = $employees->fetch_assoc()): ?>
                                <div class="bg-white border border-gray-200 rounded-lg shadow-md hover:shadow-xl hover:scale-105 transition-all duration-300 overflow-hidden cursor-pointer" data-employee-id="<?php echo $row['employee_id']; ?>">
                                    <div class="p-6">
                                        <!-- Employee Picture -->
                                        <div class="flex justify-center mb-4">
                                            <img src="../../src/assets/images/<?php echo htmlspecialchars($row['profile_picture'] ?? 'default-avatar.svg'); ?>" 
                                                 alt="Profile Picture" 
                                                 class="w-24 h-24 rounded-full object-cover border-4 border-gray-100"
                                                 onerror="this.src='https://via.placeholder.com/96x96/cccccc/666666?text=No+Image'">
                                        </div>
                                        
                                        <!-- Employee Info -->
                                        <div class="text-center">
                                            <h3 class="text-lg font-semibold text-gray-800 mb-1">
                                                <?php echo htmlspecialchars($row['first_name'] . ' ' . $row['last_name']); ?>
                                            </h3>
                                            <p class="text-sm text-gray-600 mb-2"><?php echo htmlspecialchars($row['position']); ?></p>
                                            <p class="text-xs text-gray-500 mb-4">ID: <?php echo htmlspecialchars($row['id_number']); ?></p>
                                            
                                            <!-- Contact Info -->
                                            <?php if (!empty($row['email'])): ?>
                                                <p class="text-xs text-gray-500 mb-1">📧 <?php echo htmlspecialchars($row['email']); ?></p>
                                            <?php endif; ?>
                                            <?php if (!empty($row['phone'])): ?>
                                                <p class="text-xs text-gray-500 mb-4">📱 <?php echo htmlspecialchars($row['phone']); ?></p>
                                            <?php endif; ?>
                                            
                                            <!-- Actions -->
                                            <div class="flex justify-center gap-2">
                                                <a href="employee-details.php?id=<?php echo $row['employee_id']; ?>" 
                                                   class="px-3 py-1 bg-blue-500 text-white text-sm rounded hover:bg-blue-600 transition text-center">
                                                    View
                                                </a>
                                                <a href="edit.php?id=<?php echo $row['employee_id']; ?>" 
                                                   class="px-3 py-1 bg-yellow-500 text-white text-sm rounded hover:bg-yellow-600 transition text-center">
                                                    Edit
                                                </a>
                                                <button onclick="deleteEmployee('<?php echo htmlspecialchars($row['employee_id']); ?>')" 
                                                        class="px-3 py-1 bg-red-500 text-white text-sm rounded hover:bg-red-600 transition">
                                                    Delete
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-12">
                            <div class="text-gray-400 text-6xl mb-4">👥</div>
                            <p class="text-gray-500 text-lg">No employees registered yet</p>
                            <p class="text-gray-400 text-sm mt-2">Start by adding your first employee</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>

    <!-- Scripts -->
    <script src="../../src/assets/js/ajax-handler.js"></script>
    <script>
        function deleteEmployee(employeeId) {
            if (!confirm('Are you sure you want to delete this employee? This action cannot be undone.')) {
                return;
            }

            showSpinner(true);
            AjaxHandler.post('api-handler.php', {
                action: 'delete_employee',
                employee_id: employeeId
            }, function(response) {
                showSpinner(false);
                if (response.success) {
                    showNotification('✅ ' + response.message, 'success', 2000);
                    // Remove card from grid
                    const card = document.querySelector(`div[data-employee-id="${employeeId}"]`);
                    if (card) {
                        card.remove();
                    }
                    // Update total count
                    const totalEl = document.getElementById('totalEmployees');
                    if (totalEl) {
                        totalEl.textContent = parseInt(totalEl.textContent) - 1;
                    }
                } else {
                    showNotification('❌ ' + response.message, 'error', 5000);
                }
            });
        }

        // Refresh employee list every 30 seconds
        setInterval(function() {
            AjaxHandler.post('api-handler.php', {
                action: 'get_employees'
            }, function(response) {
                if (response.success && response.employees) {
                    const totalEl = document.getElementById('totalEmployees');
                    if (totalEl && response.count !== parseInt(totalEl.textContent)) {
                        totalEl.textContent = response.count;
                    }
                }
            });
        }, 30000);
    </script>
</body>
</html>
