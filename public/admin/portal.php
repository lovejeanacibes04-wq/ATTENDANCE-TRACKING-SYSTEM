<?php
session_start();
include '../../database/conn.php';
include '../../model/AttendanceHelper.php';

// All times use Philippine Time (PHT - UTC+8) - set in database/conn.php
// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Handle Mark Absent button
$mark_result = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['mark_absent'])) {
    $result = markAbsentForToday($conn);
    $mark_result = $result['message'];
}

// Get summary statistics
$employees_result = $conn->query("SELECT COUNT(*) as count FROM employees");
$employees_count = $employees_result->fetch_assoc()['count'];

$today = date('Y-m-d');
$attendance_today = $conn->query("SELECT COUNT(*) as count FROM attendance WHERE date_attendance = '$today'");
$attendance_count = $attendance_today->fetch_assoc()['count'];

$present_today = $conn->query("SELECT COUNT(*) as count FROM attendance WHERE date_attendance = '$today' AND status = 'PRESENT'");
$present_count = $present_today->fetch_assoc()['count'];

$late_today = $conn->query("SELECT COUNT(*) as count FROM attendance WHERE date_attendance = '$today' AND status = 'LATE'");
$late_count = $late_today->fetch_assoc()['count'];

$absent_today = $conn->query("SELECT COUNT(*) as count FROM attendance WHERE date_attendance = '$today' AND status = 'ABSENT'");
$absent_count = $absent_today->fetch_assoc()['count'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Portal - Attendance System</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-emerald-50 to-green-100">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <nav class="w-80 bg-gradient-to-b from-green-700 to-green-800 text-white p-8 shadow-lg fixed h-screen overflow-y-auto">
            <div class="mb-12 pb-8 border-b border-green-600">
                <h2 class="text-2xl font-bold text-white">Admin Portal</h2>
                <p class="text-green-100 text-sm mt-4 pt-4 border-t border-green-600">👤 <?php echo htmlspecialchars($_SESSION['admin_username']); ?></p>
            </div>
            <ul class="space-y-3">
                <li><a href="portal.php" class="block px-4 py-3 rounded bg-green-600 font-medium">Portal Home</a></li>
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
                <h1 class="text-4xl font-bold text-gray-800">Admin Portal</h1>
                <p class="text-gray-600 mt-2">Metro Bais Department - Attendance System Overview</p>
            </div>

            <!-- Notification Container -->
            <div id="notification-container"></div>

            <!-- Today's Overview Stats -->
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-800 mb-6">Today's Overview</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6">
                    <div class="bg-white rounded-lg shadow-lg p-6 border-l-4 border-blue-500">
                        <div class="flex items-center">
                            <div class="text-3xl mr-4">👥</div>
                            <div>
                                <p class="text-gray-600 text-sm font-semibold">Total Employees</p>
                                <p class="text-3xl font-bold text-blue-600"><?php echo $employees_count; ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white rounded-lg shadow-lg p-6 border-l-4 border-purple-500">
                        <div class="flex items-center">
                            <div class="text-3xl mr-4">📊</div>
                            <div>
                                <p class="text-gray-600 text-sm font-semibold">Logged In Today</p>
                                <p class="text-3xl font-bold text-purple-600"><?php echo $attendance_count; ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white rounded-lg shadow-lg p-6 border-l-4 border-green-500">
                        <div class="flex items-center">
                            <div class="text-3xl mr-4">✅</div>
                            <div>
                                <p class="text-gray-600 text-sm font-semibold">Present</p>
                                <p class="text-3xl font-bold text-green-600"><?php echo $present_count; ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white rounded-lg shadow-lg p-6 border-l-4 border-yellow-500">
                        <div class="flex items-center">
                            <div class="text-3xl mr-4">⏰</div>
                            <div>
                                <p class="text-gray-600 text-sm font-semibold">Late</p>
                                <p class="text-3xl font-bold text-yellow-600"><?php echo $late_count; ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white rounded-lg shadow-lg p-6 border-l-4 border-red-500">
                        <div class="flex items-center">
                            <div class="text-3xl mr-4">❌</div>
                            <div>
                                <p class="text-gray-600 text-sm font-semibold">Absent</p>
                                <p class="text-3xl font-bold text-red-600"><?php echo $absent_count; ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- End of Day Actions -->
            <div class="bg-white rounded-lg shadow-lg p-6 mb-8">
                <h2 class="text-2xl font-bold text-gray-800 mb-4">End of Day Actions</h2>
                <?php if ($mark_result): ?>
                    <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                        ✅ <?php echo htmlspecialchars($mark_result); ?>
                    </div>
                <?php endif; ?>
                <form method="POST" id="markAbsentForm" class="flex items-center gap-4">
                    <p class="text-gray-700">Mark all employees who didn't log in as ABSENT</p>
                    <button type="submit" name="mark_absent" value="1"
                            class="px-6 py-2 bg-red-600 text-white font-semibold rounded-lg hover:bg-red-700 transition shadow-md"
                            onclick="return confirm('Mark all non-logged in employees as ABSENT for today?');">
                        ❌ Mark Absent Now
                    </button>
                </form>
            </div>

            <!-- Management Section -->
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-800 mb-6">Management Section</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Dashboard Card -->
                    <a href="index.php" class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition border-l-4 border-blue-500 block">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="text-4xl mr-4">📈</div>
                                <div>
                                    <h3 class="text-xl font-bold text-gray-800">Dashboard</h3>
                                    <p class="text-gray-600 mt-1">View all employees and manage employee records</p>
                                </div>
                            </div>
                            <div class="text-2xl text-gray-400">→</div>
                        </div>
                    </a>

                    <!-- Reports Card -->
                    <a href="attendance.php" class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition border-l-4 border-green-500 block">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="text-4xl mr-4">📋</div>
                                <div>
                                    <h3 class="text-xl font-bold text-gray-800">Attendance Reports</h3>
                                    <p class="text-gray-600 mt-1">View daily attendance records and statistics</p>
                                </div>
                            </div>
                            <div class="text-2xl text-gray-400">→</div>
                        </div>
                    </a>

                    <!-- History Card -->
                    <a href="history.php" class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition border-l-4 border-purple-500 block">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="text-4xl mr-4">📊</div>
                                <div>
                                    <h3 class="text-xl font-bold text-gray-800">Attendance History</h3>
                                    <p class="text-gray-600 mt-1">View weekly, monthly, and yearly attendance statistics</p>
                                </div>
                            </div>
                            <div class="text-2xl text-gray-400">→</div>
                        </div>
                    </a>

                    <!-- Register Employee Card -->
                    <a href="register.php" class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition border-l-4 border-yellow-500 block">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="text-4xl mr-4">➕</div>
                                <div>
                                    <h3 class="text-xl font-bold text-gray-800">Register Employee</h3>
                                    <p class="text-gray-600 mt-1">Add new employees to the system</p>
                                </div>
                            </div>
                            <div class="text-2xl text-gray-400">→</div>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h2 class="text-2xl font-bold text-gray-800 mb-6">Quick Actions</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <a href="register.php" class="px-4 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition text-center">
                        ➕ Add New Employee
                    </a>
                    <a href="attendance.php" class="px-4 py-3 bg-green-600 text-white font-semibold rounded-lg hover:bg-green-700 transition text-center">
                        📋 View Today's Attendance
                    </a>
                    <a href="index.php" class="px-4 py-3 bg-purple-600 text-white font-semibold rounded-lg hover:bg-purple-700 transition text-center">
                        👥 Manage Employees
                    </a>
                    <a href="logout.php" class="px-4 py-3 bg-red-600 text-white font-semibold rounded-lg hover:bg-red-700 transition text-center"
                       onclick="return confirm('Are you sure you want to logout?');">
                        🚪 Logout
                    </a>
                </div>
            </div>
        </main>
    </div>

    <!-- Scripts -->
    <script src="../../src/assets/js/ajax-handler.js"></script>
    <script>
        // Server Philippine Time for synchronization
        const serverTimeString = '<?php echo date('Y-m-d H:i:s'); ?>';
        const serverTime = new Date(serverTimeString.replace(' ', 'T') + '+08:00');
        const clientTime = new Date();
        const timeOffset = serverTime.getTime() - clientTime.getTime();
        
        // Update time every second
        function updateTime() {
            // Calculate Philippine Time based on server offset
            const phtTime = new Date(new Date().getTime() + timeOffset);
            const hours = String(phtTime.getHours()).padStart(2, '0');
            const minutes = String(phtTime.getMinutes()).padStart(2, '0');
            const seconds = String(phtTime.getSeconds()).padStart(2, '0');
            const ampm = phtTime.getHours() >= 12 ? 'PM' : 'AM';
            const displayHours = phtTime.getHours() % 12 || 12;
            
            document.getElementById('current-time').textContent = 
                String(displayHours).padStart(2, '0') + ':' + minutes + ':' + seconds + ' ' + ampm;
        }
        
        updateTime();
        setInterval(updateTime, 1000);
    </script>
</body>
</html>
