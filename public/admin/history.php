<?php
session_start();
include '../../database/conn.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

include '../../model/AttendanceHelper.php';

// Initialize attendance history page
$history_data = initializeAttendanceHistory($conn);

$period = $history_data['period'];
$period_label = $history_data['period_label'];
$start_date = $history_data['start_date'];
$end_date = $history_data['end_date'];
$result = $history_data['result'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Attendance History & Reports</title>
    <link rel="stylesheet" href="../../assets/css/history.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
                    <a href="#" data-period="week" class="period-link <?php echo $period === 'week' ? 'active' : ''; ?>">📅 This Week</a>
                    <a href="#" data-period="month" class="period-link <?php echo $period === 'month' ? 'active' : ''; ?>">📆 This Month</a>
                    <a href="#" data-period="year" class="period-link <?php echo $period === 'year' ? 'active' : ''; ?>">📊 This Year</a>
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

    <script>
        $(document).ready(function() {
            $('.period-link').on('click', function(e) {
                e.preventDefault();
                var period = $(this).data('period');
                
                // Update active class
                $('.period-link').removeClass('active');
                $(this).addClass('active');
                
                // Load data via Ajax
                $.ajax({
                    type: 'GET',
                    url: '',
                    data: { period: period, ajax: 1 },
                    dataType: 'json',
                    success: function(response) {
                        // Update stats
                        $('.stat-item .stat-value').eq(0).text(response.period_label);
                        $('.stat-item .stat-value').eq(1).text(response.start_date + ' - ' + response.end_date);
                        
                        // Rebuild table
                        var tbody = '';
                        if (response.employees.length > 0) {
                            response.employees.forEach(function(emp) {
                                tbody += '<tr>' +
                                    '<td>' + emp.id_number + '</td>' +
                                    '<td>' + emp.name + '</td>' +
                                    '<td>' + emp.position + '</td>' +
                                    '<td style="text-align: center;"><span class="badge badge-present">' + emp.present + '</span></td>' +
                                    '<td style="text-align: center;"><span class="badge badge-late">' + emp.late + '</span></td>' +
                                    '<td style="text-align: center;"><span class="badge badge-absent">' + emp.absent + '</span></td>' +
                                    '<td>' +
                                        '<div class="attendance-rate">';
                                if (emp.present_pct > 0) {
                                    tbody += '<div class="rate-present" style="width: ' + emp.present_pct + '%;">' + (emp.present_pct > 10 ? emp.present_pct + '%' : '') + '</div>';
                                }
                                if (emp.late_pct > 0) {
                                    tbody += '<div class="rate-late" style="width: ' + emp.late_pct + '%;">' + (emp.late_pct > 10 ? emp.late_pct + '%' : '') + '</div>';
                                }
                                if (emp.absent_pct > 0) {
                                    tbody += '<div class="rate-absent" style="width: ' + emp.absent_pct + '%;">' + (emp.absent_pct > 10 ? emp.absent_pct + '%' : '') + '</div>';
                                }
                                tbody += '</div></td></tr>';
                            });
                        } else {
                            tbody = '<tr><td colspan="7" style="text-align: center; padding: 20px;">No attendance records for this period</td></tr>';
                        }
                        $('.history-table tbody').html(tbody);
                    },
                    error: function() {
                        alert('Error loading data. Please try again.');
                    }
                });
            });
        });
    </script>
</body>
</html>
