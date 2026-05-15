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

$selected_date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');
$filter_status = isset($_GET['status']) ? $_GET['status'] : '';

// Get attendance records
$sql = "SELECT a.*, e.first_name, e.last_name, e.id_number, e.position, e.employee_id
        FROM attendance a
        LEFT JOIN employees e ON a.id_number = e.id_number
        WHERE DATE(a.date_attendance) = '$selected_date'";

if (!empty($filter_status)) {
    $sql .= " AND a.status = '$filter_status'";
}

$sql .= " ORDER BY a.time_in ASC";
$attendance_result = $conn->query($sql);

// Get summary for the day
$summary_sql = "SELECT 
                COUNT(*) as total,
                SUM(CASE WHEN status = 'PRESENT' THEN 1 ELSE 0 END) as present,
                SUM(CASE WHEN status = 'LATE' THEN 1 ELSE 0 END) as late,
                SUM(CASE WHEN status = 'ABSENT' THEN 1 ELSE 0 END) as absent
                FROM attendance 
                WHERE DATE(date_attendance) = '$selected_date'";
$summary_result = $conn->query($summary_sql);
$summary = $summary_result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Attendance Records</title>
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
                <li><a href="attendance.php" class="block px-4 py-3 rounded bg-green-600 font-medium">Attendance Records</a></li>
                <li><a href="../../src/employee.php" class="block px-4 py-3 rounded hover:bg-green-600 transition">Employee Time In/Out</a></li>
                <li><a href="logout.php" class="block px-4 py-3 rounded hover:bg-red-600 transition">Logout</a></li>
            </ul>
        </nav>

        <!-- Main Content -->
        <main class="flex-1 ml-80 p-8">
            <div class="mb-8">
                <h1 class="text-4xl font-bold text-gray-800">Attendance Records</h1>
                <p class="text-gray-600 mt-2">Daily attendance view</p>
            </div>

            <!-- Notification Container -->
            <div id="notification-container"></div>

            <!-- Filter Section -->
            <div class="bg-white rounded-lg shadow-lg p-6 mb-8">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Select Date</label>
                        <input 
                            type="date" 
                            id="filterDate"
                            value="<?php echo $selected_date; ?>"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
                            onchange="applyFilters()"
                        >
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Filter by Status</label>
                        <select id="filterStatus" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" onchange="applyFilters()">
                            <option value="">All Status</option>
                            <option value="PRESENT" <?php echo $filter_status === 'PRESENT' ? 'selected' : ''; ?>>Present</option>
                            <option value="LATE" <?php echo $filter_status === 'LATE' ? 'selected' : ''; ?>>Late</option>
                            <option value="ABSENT" <?php echo $filter_status === 'ABSENT' ? 'selected' : ''; ?>>Absent</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">&nbsp;</label>
                        <button onclick="applyFilters()" class="w-full px-4 py-2 bg-green-600 text-white font-semibold rounded-lg hover:bg-green-700 transition">
                            Apply Filters
                        </button>
                    </div>
                </div>
            </div>

            <!-- Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-green-50 rounded-lg shadow-lg p-6 border-l-4 border-green-500">
                    <h3 class="text-gray-600 text-sm font-semibold">Present</h3>
                    <p class="text-3xl font-bold text-green-600 mt-2"><?php echo $summary['present'] ?? 0; ?></p>
                </div>
                <div class="bg-yellow-50 rounded-lg shadow-lg p-6 border-l-4 border-yellow-500">
                    <h3 class="text-gray-600 text-sm font-semibold">Late</h3>
                    <p class="text-3xl font-bold text-yellow-600 mt-2"><?php echo $summary['late'] ?? 0; ?></p>
                </div>
                <div class="bg-red-50 rounded-lg shadow-lg p-6 border-l-4 border-red-500">
                    <h3 class="text-gray-600 text-sm font-semibold">Absent</h3>
                    <p class="text-3xl font-bold text-red-600 mt-2"><?php echo $summary['absent'] ?? 0; ?></p>
                </div>
                <div class="bg-blue-50 rounded-lg shadow-lg p-6 border-l-4 border-blue-500">
                    <h3 class="text-gray-600 text-sm font-semibold">Total Recorded</h3>
                    <p class="text-3xl font-bold text-blue-600 mt-2"><?php echo $summary['total'] ?? 0; ?></p>
                </div>
            </div>

            <!-- Attendance Table -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <div class="bg-gradient-to-r from-green-600 to-green-700 p-4">
                    <h2 class="text-xl font-bold text-white">Attendance for <?php echo date('M d, Y', strtotime($selected_date)); ?></h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-100 border-b-2 border-gray-300">
                            <tr>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">ID Number</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Name</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Position</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Time In</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Time Out</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Status</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="attendanceTableBody">
                            <?php if ($attendance_result->num_rows > 0): ?>
                                <?php while ($row = $attendance_result->fetch_assoc()): 
                                    $statusColor = $row['status'] === 'PRESENT' ? 'bg-green-100 text-green-800 border-green-400' : 
                                                   ($row['status'] === 'LATE' ? 'bg-yellow-100 text-yellow-800 border-yellow-400' : 
                                                   'bg-red-100 text-red-800 border-red-400');
                                ?>
                                    <tr class="border-b hover:bg-gray-50 transition" data-attendance-id="<?php echo $row['attendance_id']; ?>">
                                        <td class="px-6 py-4 text-gray-800 font-medium"><?php echo htmlspecialchars($row['id_number']); ?></td>
                                        <td class="px-6 py-4 text-gray-800"><?php echo htmlspecialchars($row['first_name'] . ' ' . $row['last_name']); ?></td>
                                        <td class="px-6 py-4 text-gray-700"><?php echo htmlspecialchars($row['position']); ?></td>
                                        <td class="px-6 py-4 text-gray-700"><?php echo $row['time_in'] ? date('h:i A', strtotime($row['time_in'])) : '-'; ?></td>
                                        <td class="px-6 py-4 text-gray-700"><?php echo $row['time_out'] ? date('h:i A', strtotime($row['time_out'])) : '-'; ?></td>
                                        <td class="px-6 py-4">
                                            <span class="px-3 py-1 border rounded-full text-sm font-semibold <?php echo $statusColor; ?>">
                                                <?php echo htmlspecialchars($row['status']); ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex gap-2">
                                                <button onclick="markAbsent('<?php echo $row['attendance_id']; ?>', '<?php echo htmlspecialchars($row['id_number']); ?>')" class="px-3 py-1 bg-orange-500 text-white text-sm rounded hover:bg-orange-600 transition">
                                                    Mark Absent
                                                </button>
                                                <button onclick="deleteRecord('<?php echo $row['attendance_id']; ?>')" class="px-3 py-1 bg-red-500 text-white text-sm rounded hover:bg-red-600 transition">
                                                    Delete
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="px-6 py-8 text-center text-gray-500">No attendance records for this date</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <!-- Scripts -->
    <script src="../../src/assets/js/ajax-handler.js"></script>
    <script>
        function applyFilters() {
            const date = document.getElementById('filterDate').value;
            const status = document.getElementById('filterStatus').value;
            window.location.href = `?date=${date}${status ? '&status=' + status : ''}`;
        }

        function markAbsent(attendanceId, idNumber) {
            if (!confirm('Mark this employee as absent?')) return;
            
            showSpinner(true);
            AjaxHandler.post('api-handler.php', {
                action: 'mark_absent',
                employee_id: idNumber,
                date: document.getElementById('filterDate').value
            }, function(response) {
                showSpinner(false);
                if (response.success) {
                    showNotification('✅ ' + response.message, 'success', 2000);
                    setTimeout(() => {
                        location.reload();
                    }, 1500);
                } else {
                    showNotification('❌ ' + response.message, 'error', 5000);
                }
            });
        }

        function deleteRecord(attendanceId) {
            if (!confirm('Delete this attendance record? This action cannot be undone.')) return;
            
            showSpinner(true);
            // Add delete action to API handler
            AjaxHandler.post('api-handler.php', {
                action: 'delete_attendance',
                attendance_id: attendanceId
            }, function(response) {
                showSpinner(false);
                if (response.success) {
                    showNotification('✅ Record deleted', 'success', 2000);
                    const row = document.querySelector(`tr[data-attendance-id="${attendanceId}"]`);
                    if (row) row.remove();
                } else {
                    showNotification('❌ Error deleting record', 'error', 5000);
                }
            });
        }
    </script>
</body>
</html>
