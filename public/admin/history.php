<?php
session_start();
include '../../database/conn.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

$period = isset($_GET['period']) ? $_GET['period'] : 'week'; // week, month, year
$today = date('Y-m-d');

// Calculate date ranges
if ($period === 'week') {
    $start_date = date('Y-m-d', strtotime('monday this week'));
    $end_date = date('Y-m-d', strtotime('sunday this week'));
    $period_label = 'This Week';
} elseif ($period === 'month') {
    $start_date = date('Y-m-01');
    $end_date = date('Y-m-t');
    $period_label = date('F Y'); // e.g., "February 2026"
} else { // year
    $start_date = date('Y-01-01');
    $end_date = date('Y-12-31');
    $period_label = date('Y');
}

// Get all employees with their attendance stats
$sql = "SELECT 
            e.employee_id,
            e.id_number,
            e.first_name,
            e.last_name,
            e.position,
            COUNT(DISTINCT CASE WHEN a.status = 'PRESENT' THEN a.date_attendance END) as present_count,
            COUNT(DISTINCT CASE WHEN a.status = 'LATE' THEN a.date_attendance END) as late_count,
            COUNT(DISTINCT CASE WHEN a.status = 'ABSENT' THEN a.date_attendance END) as absent_count,
            COUNT(DISTINCT a.date_attendance) as total_days
        FROM employees e
        LEFT JOIN attendance a ON e.employee_id = a.employee_id 
            AND a.date_attendance BETWEEN '$start_date' AND '$end_date'
        GROUP BY e.employee_id, e.id_number, e.first_name, e.last_name, e.position
        ORDER BY present_count DESC, e.first_name ASC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Attendance History & Reports</title>
    <link rel="stylesheet" href="../../src/assets/css/admin.css">
    <style>
        .report-container {
            padding: 20px;
        }
        .period-filter {
            margin-bottom: 20px;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        .period-filter a {
            padding: 10px 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
            text-decoration: none;
            background: #f5f5f5;
            cursor: pointer;
            transition: all 0.3s;
        }
        .period-filter a.active {
            background: #007bff;
            color: white;
            border-color: #007bff;
        }
        .period-filter a:hover {
            background: #e9ecef;
        }
        .period-filter a.active:hover {
            background: #0056b3;
        }
        .stats-summary {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
        }
        .stat-item {
            text-align: center;
            padding: 15px;
            background: white;
            border-radius: 5px;
            border-left: 4px solid #007bff;
        }
        .stat-label {
            font-size: 12px;
            color: #666;
            margin-bottom: 5px;
        }
        .stat-value {
            font-size: 28px;
            font-weight: bold;
            color: #007bff;
        }
        .history-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }
        .history-table thead {
            background: #f5f5f5;
        }
        .history-table th, .history-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        .history-table th {
            font-weight: 600;
            color: #333;
        }
        .history-table tr:hover {
            background: #f9f9f9;
        }
        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 3px;
            font-size: 12px;
            font-weight: bold;
        }
        .badge-present {
            background: #d4edda;
            color: #155724;
        }
        .badge-late {
            background: #fff3cd;
            color: #856404;
        }
        .badge-absent {
            background: #f8d7da;
            color: #721c24;
        }
        .attendance-rate {
            width: 100%;
            height: 30px;
            background: #e9ecef;
            border-radius: 3px;
            overflow: hidden;
            display: flex;
        }
        .rate-present {
            background: #28a745;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 11px;
        }
        .rate-late {
            background: #ffc107;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: dark;
            font-size: 11px;
        }
        .rate-absent {
            background: #dc3545;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 11px;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <nav class="sidebar">
            <div class="logo">
                <h2>Admin Panel</h2>
                <p class="admin-user">👤 <?php echo htmlspecialchars($_SESSION['admin_username']); ?></p>
            </div>
            <ul class="nav-menu">
                <li><a href="portal.php">Back to Portal</a></li>
                <li><a href="index.php">Dashboard</a></li>
                <li><a href="register.php">Register Employee</a></li>
                <li><a href="attendance.php">Attendance Records</a></li>
                <li><a href="history.php" class="active">Attendance History</a></li>
                <li><a href="../../src/employee.php" class="logout">Employee Time In/Out</a></li>
                <li><a href="logout.php" class="logout">Logout</a></li>
            </ul>
        </nav>

        <main class="main-content">
            <div class="header">
                <h1>Attendance History & Reports</h1>
                <p>Employee attendance statistics and analysis</p>
            </div>

            <div class="report-container">
                <!-- Period Filter -->
                <div class="period-filter">
                    <a href="?period=week" class="<?php echo $period === 'week' ? 'active' : ''; ?>">📅 This Week</a>
                    <a href="?period=month" class="<?php echo $period === 'month' ? 'active' : ''; ?>">📆 This Month</a>
                    <a href="?period=year" class="<?php echo $period === 'year' ? 'active' : ''; ?>">📊 This Year</a>
                </div>

                <!-- Summary Stats -->
                <div class="stats-summary">
                    <div class="stat-item">
                        <div class="stat-label">Period</div>
                        <div class="stat-value"><?php echo $period_label; ?></div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-label">From - To</div>
                        <div class="stat-value" style="font-size: 14px;">
                            <?php echo date('M d', strtotime($start_date)); ?> - <?php echo date('M d', strtotime($end_date)); ?>
                        </div>
                    </div>
                </div>

                <!-- Attendance Table -->
                <div class="section">
                    <table class="history-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Position</th>
                                <th style="text-align: center;">Present</th>
                                <th style="text-align: center;">Late</th>
                                <th style="text-align: center;">Absent</th>
                                <th>Attendance Rate</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result->num_rows > 0): ?>
                                <?php while ($row = $result->fetch_assoc()): ?>
                                    <?php
                                        $total = $row['total_days'];
                                        $present = $row['present_count'];
                                        $late = $row['late_count'];
                                        $absent = $row['absent_count'];
                                        
                                        $present_pct = $total > 0 ? round(($present / $total) * 100) : 0;
                                        $late_pct = $total > 0 ? round(($late / $total) * 100) : 0;
                                        $absent_pct = $total > 0 ? round(($absent / $total) * 100) : 0;
                                    ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($row['id_number']); ?></td>
                                        <td><?php echo htmlspecialchars($row['first_name'] . ' ' . $row['last_name']); ?></td>
                                        <td><?php echo htmlspecialchars($row['position']); ?></td>
                                        <td style="text-align: center;">
                                            <span class="badge badge-present"><?php echo $present; ?></span>
                                        </td>
                                        <td style="text-align: center;">
                                            <span class="badge badge-late"><?php echo $late; ?></span>
                                        </td>
                                        <td style="text-align: center;">
                                            <span class="badge badge-absent"><?php echo $absent; ?></span>
                                        </td>
                                        <td>
                                            <div class="attendance-rate">
                                                <?php if ($present_pct > 0): ?>
                                                    <div class="rate-present" style="width: <?php echo $present_pct; ?>%;">
                                                        <?php if ($present_pct > 10) echo $present_pct . '%'; ?>
                                                    </div>
                                                <?php endif; ?>
                                                <?php if ($late_pct > 0): ?>
                                                    <div class="rate-late" style="width: <?php echo $late_pct; ?>%;">
                                                        <?php if ($late_pct > 10) echo $late_pct . '%'; ?>
                                                    </div>
                                                <?php endif; ?>
                                                <?php if ($absent_pct > 0): ?>
                                                    <div class="rate-absent" style="width: <?php echo $absent_pct; ?>%;">
                                                        <?php if ($absent_pct > 10) echo $absent_pct . '%'; ?>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" style="text-align: center; padding: 20px;">No attendance records for this period</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
