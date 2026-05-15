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
$employee = null;
$attendance_records = null;

if ($employee_id) {
    // Get employee details
    $sql = "SELECT * FROM employees WHERE employee_id = '$employee_id'";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $employee = $result->fetch_assoc();
        
        // Get attendance records for this employee
        $attendance_sql = "SELECT * FROM attendance WHERE employee_id = '$employee_id' ORDER BY date_attendance DESC LIMIT 30";
        $attendance_records = $conn->query($attendance_sql);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Details</title>
    <link rel="stylesheet" href="../../src/assets/css/admin.css">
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
                <li><a href="../../src/employee.php" class="logout">Employee Time In/Out</a></li>
                <li><a href="logout.php" class="logout">Logout</a></li>
            </ul>
        </nav>

        <main class="main-content">
            <div class="header">
                <h1>Employee Details</h1>
                <p>View employee information and attendance history</p>
            </div>

            <?php if ($employee): ?>
                <div class="section">
                    <h2 style="margin-bottom: 20px;">Employee Information</h2>
                    
                    <div class="employee-details">
                        <div class="detail-row">
                            <div class="detail-item">
                                <span class="detail-label">ID Number</span>
                                <span class="detail-value"><?php echo htmlspecialchars($employee['id_number']); ?></span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Full Name</span>
                                <span class="detail-value"><?php echo htmlspecialchars($employee['first_name'] . ' ' . $employee['last_name']); ?></span>
                            </div>
                        </div>
                        
                        <div class="detail-row">
                            <div class="detail-item">
                                <span class="detail-label">Position</span>
                                <span class="detail-value"><?php echo htmlspecialchars($employee['position']); ?></span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Department</span>
                                <span class="detail-value"><?php echo htmlspecialchars($employee['department']); ?></span>
                            </div>
                        </div>
                        
                        <div class="detail-row">
                            <div class="detail-item">
                                <span class="detail-label">Email</span>
                                <span class="detail-value"><?php echo htmlspecialchars($employee['email'] ?? 'Not provided'); ?></span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Phone</span>
                                <span class="detail-value"><?php echo htmlspecialchars($employee['phone'] ?? 'Not provided'); ?></span>
                            </div>
                        </div>
                        
                        <div class="detail-row">
                            <div class="detail-item">
                                <span class="detail-label">Registered Date</span>
                                <span class="detail-value"><?php echo date('M d, Y h:i A', strtotime($employee['created_at'])); ?></span>
                            </div>
                        </div>
                    </div>

                    <div style="margin-top: 20px; padding-top: 20px; border-top: 1px solid #f0f0f0;">
                        <a href="index.php" class="btn btn-secondary">Back to Dashboard</a>
                        <a href="edit.php?id=<?php echo $employee['employee_id']; ?>" class="btn btn-primary" style="margin-left: 10px;">Edit Employee</a>
                    </div>
                </div>

                <div class="section" style="margin-top: 30px;">
                    <h2 style="margin-bottom: 20px;">Attendance History (Last 30 Days)</h2>
                    
                    <?php if ($attendance_records->num_rows > 0): ?>
                        <div class="table-responsive">
                            <table class="attendance-table">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Time In</th>
                                        <th>Time Out</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = $attendance_records->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo date('M d, Y', strtotime($row['date_attendance'])); ?></td>
                                            <td><?php echo $row['time_in'] ? date('h:i A', strtotime($row['time_in'])) : '-'; ?></td>
                                            <td><?php echo $row['time_out'] ? date('h:i A', strtotime($row['time_out'])) : '-'; ?></td>
                                            <td>
                                                <span class="status-badge status-<?php echo strtolower($row['status']); ?>">
                                                    <?php echo htmlspecialchars($row['status']); ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p style="text-align: center; color: #666;">No attendance records found for this employee.</p>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="section">
                    <p style="text-align: center; color: #666;">Please select an employee from the dashboard to view details.</p>
                    <div style="margin-top: 20px; text-align: center;">
                        <a href="index.php" class="btn btn-primary">Go to Dashboard</a>
                    </div>
                </div>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>
