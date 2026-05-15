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

// Initialize attendance view with date, filter, and records
$page_data = initializeAttendanceView($conn);
$selected_date = $page_data['selected_date'];
$filter_status = $page_data['filter_status'];
$attendance_result = $page_data['attendance_result'];
$summary = $page_data['summary'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Attendance Records</title>
    <link rel="stylesheet" href="../../assets/css/attendance.css">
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
                <li><a href="attendance.php" class="active">Attendance Records</a></li>
                <li><a href="../../src/employee.php" class="logout">Employee Time In/Out</a></li>
                <li><a href="logout.php" class="logout">Logout</a></li>
            </ul>
        </nav>

        <main class="main-content">
            <div class="header">
                <h1>Attendance Records</h1>
                <p>Daily attendance view</p>
            </div>

            <div id="message-container" class="message" style="display: none;"></div>

            <div class="section">
                <div class="filter-section">
                    <form method="GET" class="filter-form">
                        <div class="form-group">
                            <label for="date">Select Date:</label>
                            <input 
                                type="date" 
                                id="date" 
                                name="date" 
                                value="<?php echo $selected_date; ?>"
                            >
                        </div>
                        <div class="form-group">
                            <label for="status">Filter by Status:</label>
                            <select id="status" name="status">
                                <option value="">All Status</option>
                                <option value="PRESENT" <?php echo $filter_status === 'PRESENT' ? 'selected' : ''; ?>>Present</option>
                                <option value="LATE" <?php echo $filter_status === 'LATE' ? 'selected' : ''; ?>>Late</option>
                                <option value="ABSENT" <?php echo $filter_status === 'ABSENT' ? 'selected' : ''; ?>>Absent</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">Filter</button>
                    </form>
                </div>

                <div class="summary-cards">
                    <div class="summary-card present">
                        <h3>Present</h3>
                        <p class="count"><?php echo $summary['present'] ?? 0; ?></p>
                    </div>
                    <div class="summary-card late">
                        <h3>Late</h3>
                        <p class="count"><?php echo $summary['late'] ?? 0; ?></p>
                    </div>
                    <div class="summary-card absent">
                        <h3>Absent</h3>
                        <p class="count"><?php echo $summary['absent'] ?? 0; ?></p>
                    </div>
                    <div class="summary-card total">
                        <h3>Total Recorded</h3>
                        <p class="count"><?php echo $summary['total'] ?? 0; ?></p>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="attendance-table">
                        <thead>
                            <tr>
                                <th>ID Number</th>
                                <th>Name</th>
                                <th>Position</th>
                                <th>Time In</th>
                                <th>Time Out</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($attendance_result->num_rows > 0): ?>
                                <?php while ($row = $attendance_result->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($row['id_number']); ?></td>
                                        <td><?php echo htmlspecialchars($row['first_name'] . ' ' . $row['last_name']); ?></td>
                                        <td><?php echo htmlspecialchars($row['position']); ?></td>
                                        <td><?php echo $row['time_in'] ? date('h:i A', strtotime($row['time_in'])) : '-'; ?></td>
                                        <td><?php echo $row['time_out'] ? date('h:i A', strtotime($row['time_out'])) : '-'; ?></td>
                                        <td>
                                            <span class="status-badge status-<?php echo strtolower($row['status']); ?>">
                                                <?php echo htmlspecialchars($row['status']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('M d, Y', strtotime($row['date_attendance'])); ?></td>
                                        <td>
                                            <div style="display: flex; gap: 5px; align-items: center;">
                                                <select class="status-select" data-attendance-id="<?php echo $row['attendance_id']; ?>">
                                                    <option value="PRESENT" <?php echo $row['status'] === 'PRESENT' ? 'selected' : ''; ?>>Present</option>
                                                    <option value="LATE" <?php echo $row['status'] === 'LATE' ? 'selected' : ''; ?>>Late</option>
                                                    <option value="ABSENT" <?php echo $row['status'] === 'ABSENT' ? 'selected' : ''; ?>>Absent</option>
                                                </select>
                                                <button class="update-status-btn btn-small" data-attendance-id="<?php echo $row['attendance_id']; ?>">Update</button>
                                                <button class="remove-record-btn btn-small danger" data-attendance-id="<?php echo $row['attendance_id']; ?>" onclick="return confirm('Remove this record? Employee can time in again.');">🗑️</button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="text-center">No attendance records for this date</td>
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
            $('.update-status-btn').on('click', function() {
                var attendanceId = $(this).data('attendance-id');
                var newStatus = $('select[data-attendance-id="' + attendanceId + '"]').val();
                
                $.ajax({
                    type: 'POST',
                    url: 'api-handlers.php',
                    data: { attendance_id: attendanceId, new_status: newStatus, update_status: 1 },
                    dataType: 'json',
                    success: function(response) {
                        $('#message-container').removeClass('success error').addClass(response.success ? 'success' : 'error').html(response.message).show();
                        if (response.success) {
                            // Update the status badge
                            var badge = $('select[data-attendance-id="' + attendanceId + '"]').closest('tr').find('.status-badge');
                            badge.removeClass('status-present status-late status-absent').addClass('status-' + newStatus.toLowerCase()).text(newStatus);
                        }
                    },
                    error: function() {
                        $('#message-container').removeClass('success').addClass('error').html('An error occurred. Please try again.').show();
                    }
                });
            });
            
            $('.remove-record-btn').on('click', function() {
                var attendanceId = $(this).data('attendance-id');
                
                $.ajax({
                    type: 'POST',
                    url: 'api-handlers.php',
                    data: { remove_record: attendanceId },
                    dataType: 'json',
                    success: function(response) {
                        $('#message-container').removeClass('success error').addClass(response.success ? 'success' : 'error').html(response.message).show();
                        if (response.success) {
                            // Remove the row
                            $('button[data-attendance-id="' + attendanceId + '"]').closest('tr').fadeOut();
                        }
                    },
                    error: function() {
                        $('#message-container').removeClass('success').addClass('error').html('An error occurred. Please try again.').show();
                    }
                });
            });
        });
    </script>
</body>
</html>
