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

// Load register page data
$register = initializeRegister($conn);

$message      = $register['message'];
$message_type = $register['message_type'];

$id_number  = $register['id_number'];
$first_name = $register['first_name'];
$last_name  = $register['last_name'];
$position   = $register['position'];
$email      = $register['email'];
$phone      = $register['phone'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Register Employee</title>
    <link rel="stylesheet" href="../../assets/css/register.css">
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
                <li><a href="register.php" class="active">Register Employee</a></li>
                <li><a href="attendance.php">Attendance Records</a></li>
                <li><a href="../../src/employee.php" class="logout">Employee Time In/Out</a></li>
                <li><a href="logout.php" class="logout">Logout</a></li>
            </ul>
        </nav>

        <main class="main-content">
            <div class="header">
                <h1>Register New Employee</h1>
                <p>Add a new employee to the system</p>
            </div>

            <div id="message-container">
                <?php if ($message): ?>
                    <div class="message <?php echo $message_type; ?>">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="section form-section">
                <form id="register-form" method="POST" class="employee-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="id_number">ID Number * <span class="required">(required)</span></label>
                            <input 
                                type="text" 
                                id="id_number" 
                                name="id_number" 
                                placeholder="e.g., EMP001"
                                value="<?php echo isset($id_number) ? htmlspecialchars($id_number) : ''; ?>"
                                required
                            >
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="first_name">First Name *</label>
                            <input 
                                type="text" 
                                id="first_name" 
                                name="first_name" 
                                placeholder="Enter first name"
                                value="<?php echo isset($first_name) ? htmlspecialchars($first_name) : ''; ?>"
                                required
                            >
                        </div>
                        <div class="form-group">
                            <label for="last_name">Last Name *</label>
                            <input 
                                type="text" 
                                id="last_name" 
                                name="last_name" 
                                placeholder="Enter last name"
                                value="<?php echo isset($last_name) ? htmlspecialchars($last_name) : ''; ?>"
                                required
                            >
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="position">Position *</label>
                            <select 
                                id="position" 
                                name="position" 
                                required
                            >
                                <option value="">-- Select Position --</option>
                                <option value="Cashier" <?php echo isset($position) && $position === 'Cashier' ? 'selected' : ''; ?>>Cashier</option>
                                <option value="Sales Lady" <?php echo isset($position) && $position === 'Sales Lady' ? 'selected' : ''; ?>>Sales Lady</option>
                                <option value="Ticket Inspector" <?php echo isset($position) && $position === 'Ticket Inspector' ? 'selected' : ''; ?>>Ticket Inspector</option>
                                <option value="Station Manager" <?php echo isset($position) && $position === 'Station Manager' ? 'selected' : ''; ?>>Station Manager</option>
                                <option value="Customer Service Officer" <?php echo isset($position) && $position === 'Customer Service Officer' ? 'selected' : ''; ?>>Customer Service Officer</option>
                                <option value="Security Officer" <?php echo isset($position) && $position === 'Security Officer' ? 'selected' : ''; ?>>Security Officer</option>
                                <option value="Maintenance Officer" <?php echo isset($position) && $position === 'Maintenance Officer' ? 'selected' : ''; ?>>Maintenance Officer</option>
                                <option value="Administrative Staff" <?php echo isset($position) && $position === 'Administrative Staff' ? 'selected' : ''; ?>>Administrative Staff</option>
                                <option value="Supervisor" <?php echo isset($position) && $position === 'Supervisor' ? 'selected' : ''; ?>>Supervisor</option>
                                <option value="Attendant" <?php echo isset($position) && $position === 'Attendant' ? 'selected' : ''; ?>>Attendant</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input 
                                type="email" 
                                id="email" 
                                name="email" 
                                placeholder="Enter email (optional)"
                                value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>"
                            >
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone</label>
                            <input 
                                type="tel" 
                                id="phone" 
                                name="phone" 
                                placeholder="Enter phone (optional)"
                                value="<?php echo isset($phone) ? htmlspecialchars($phone) : ''; ?>"
                            >
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Register Employee</button>
                        <a href="index.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <script>
        $(document).ready(function() {
            $('#register-form').on('submit', function(e) {
                e.preventDefault();
                
                var formData = {
                    id_number: document.getElementById('id_number').value,
                    first_name: document.getElementById('first_name').value,
                    last_name: document.getElementById('last_name').value,
                    position: document.getElementById('position').value,
                    email: document.getElementById('email').value,
                    phone: document.getElementById('phone').value
                };
                
                $.ajax({
                    type: 'POST',
                    url: '',
                    data: formData,
                    dataType: 'json',
                    success: function(response) {
                        $('#message-container').html('<div class="message ' + (response.success ? 'success' : 'error') + '">' + response.message + '</div>');
                        if (response.clear_form) {
                            $('#register-form')[0].reset();
                        }
                    },
                    error: function() {
                        $('#message-container').html('<div class="message error">An error occurred. Please try again.</div>');
                    }
                });
            });
        });
    </script>
</body>
</html>
