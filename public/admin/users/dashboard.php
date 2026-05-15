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

// Initialize dashboard with deletion handling and employee data
$dashboard_data = initializeDashboard($conn);
$message = $dashboard_data['message'];
$message_type = $dashboard_data['message_type'];
$employees = $dashboard_data['employees'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Dashboard</title>
    <link rel="stylesheet" href="../../src/assets/css/admin.css">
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
                <li><a href="index.php" class="active">Dashboard</a></li>
                <li><a href="register.php">Register Employee</a></li>
                <li><a href="attendance.php">Attendance Records</a></li>
                <li><a href="../../src/employee.php" class="logout">Employee Time In/Out</a></li>
                <li><a href="logout.php" class="logout">Logout</a></li>
            </ul>
        </nav>

        <main class="main-content">
            <div class="header">
                <h1>Dashboard</h1>
                <p>Employee Management</p>
            </div>

            <?php if ($message): ?>
                <div id="message-container" class="message <?php echo $message_type; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <div class="dashboard-stats">
                <div class="stat-card">
                    <h3>Total Employees</h3>
                    <p class="number"><?php echo $employees->num_rows; ?></p>
                </div>
                <div class="stat-card">
                    <h3>Today's Date</h3>
                    <p class="text"><?php echo date('M d, Y'); ?></p>
                </div>
            </div>

            <div class="section">
                <div class="section-header">
                    <h2>Registered Employees</h2>
                    <a href="register.php" class="btn btn-primary">Add New Employee</a>
                </div>

                <div class="table-responsive">
                    <table class="employees-table">
                        <thead>
                            <tr>
                                <th>ID Number</th>
                                <th>Name</th>
                                <th>Position</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($employees->num_rows > 0): ?>
                                <?php while ($row = $employees->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($row['id_number']); ?></td>
                                        <td><?php echo htmlspecialchars($row['first_name'] . ' ' . $row['last_name']); ?></td>
                                        <td><?php echo htmlspecialchars($row['position']); ?></td>
                                        <td><?php echo htmlspecialchars($row['email'] ?? '-'); ?></td>
                                        <td><?php echo htmlspecialchars($row['phone'] ?? '-'); ?></td>
                                        <td class="actions">
                                            <a href="employee_details.php?id=<?php echo $row['employee_id']; ?>" class="btn-view">View</a>
                                            <a href="edit.php?id=<?php echo $row['employee_id']; ?>" class="btn-edit">Edit</a>
                                            <button class="btn-delete delete-btn" data-employee-id="<?php echo $row['employee_id']; ?>" data-employee-name="<?php echo htmlspecialchars($row['first_name'] . ' ' . $row['last_name']); ?>">Delete</button>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center">No employees registered yet</td>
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
            $('.delete-btn').on('click', function() {
                var employeeId = $(this).data('employee-id');
                var employeeName = $(this).data('employee-name');
                
                if (confirm('Are you sure you want to delete ' + employeeName + '?')) {
                    $.ajax({
                        type: 'POST',
                        url: '',
                        data: { delete_employee: employeeId },
                        dataType: 'json',
                        success: function(response) {
                            $('#message-container').removeClass('success error').addClass(response.success ? 'success' : 'error').html(response.message).show();
                            if (response.success) {
                                // Remove the row
                                $('button[data-employee-id="' + employeeId + '"]').closest('tr').fadeOut();
                                // Update stats if needed
                                location.reload(); // Simple way to update stats
                            }
                        },
                        error: function() {
                            $('#message-container').removeClass('success').addClass('error').html('An error occurred. Please try again.').show();
                        }
                    });
                }
            });
        });
    </script>
</body>
</html>
