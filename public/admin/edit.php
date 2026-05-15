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

// Initialize employee edit view
$edit_data = initializeEmployeeEdit($conn);
$message = $edit_data['message'];
$message_type = $edit_data['message_type'];
$employee = $edit_data['employee'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Update Employee</title>
    <link rel="stylesheet" href="../../assets/css/edit.css">
    <style>
        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
        }
        
        .modal-content {
            background-color: #fff;
            margin: 15% auto;
            padding: 0;
            border-radius: 8px;
            width: 90%;
            max-width: 400px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            animation: modalFadeIn 0.3s ease-out;
        }
        
        @keyframes modalFadeIn {
            from { opacity: 0; transform: translateY(-50px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .modal-header {
            background-color: #28a745;
            color: white;
            padding: 20px;
            border-radius: 8px 8px 0 0;
            text-align: center;
        }
        
        .modal-header h3 {
            margin: 0;
            font-size: 1.2em;
        }
        
        .modal-body {
            padding: 20px;
            text-align: center;
        }
        
        .modal-body p {
            margin: 0;
            color: #333;
            font-size: 1em;
        }
        
        .modal-footer {
            padding: 15px 20px;
            text-align: center;
            border-top: 1px solid #eee;
        }
        
        .modal-footer .btn {
            min-width: 80px;
        }
    </style>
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
                <li><a href="../../src/employee.php" class="logout">Employee Time In/Out</a></li>
                <li><a href="logout.php" class="logout">Logout</a></li>
            </ul>
        </nav>

        <main class="main-content">
            <div class="header">
                <h1>Update Employee</h1>
                <p>Modify employee details</p>
            </div>

            <?php if ($message): ?>
                <div id="message-container" class="message <?php echo $message_type; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <div class="section form-section">
                <form id="update-form" method="POST" class="employee-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="id_number">ID Number (Read-only)</label>
                            <input 
                                type="text" 
                                id="id_number" 
                                value="<?php echo htmlspecialchars($employee['id_number']); ?>"
                                disabled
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
                                value="<?php echo htmlspecialchars($employee['first_name']); ?>"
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
                                value="<?php echo htmlspecialchars($employee['last_name']); ?>"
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
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input 
                                type="email" 
                                id="email" 
                                name="email" 
                                placeholder="Enter email"
                                value="<?php echo htmlspecialchars($employee['email'] ?? ''); ?>"
                            >
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone</label>
                            <input 
                                type="tel" 
                                id="phone" 
                                name="phone" 
                                placeholder="Enter phone"
                                value="<?php echo htmlspecialchars($employee['phone'] ?? ''); ?>"
                            >
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Update Employee</button>
                        <a href="index.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>

            <!-- Success Modal -->
            <div id="success-modal" class="modal">
                <div class="modal-content">
                    <div class="modal-header">
                        <h3>✅ Update Successful</h3>
                    </div>
                    <div class="modal-body">
                        <p>Employee information has been updated successfully!</p>
                    </div>
                    <div class="modal-footer">
                        <button id="close-modal" class="btn btn-primary">OK</button>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        $(document).ready(function() {
            $('#update-form').on('submit', function(e) {
                e.preventDefault();
                
                var $submitBtn = $(this).find('button[type="submit"]');
                var originalText = $submitBtn.text();
                
                // Show loading state
                $submitBtn.text('Updating...').prop('disabled', true);
                
                var formData = $(this).serialize();
                
                $.ajax({
                    type: 'POST',
                    url: '',
                    data: formData,
                    dataType: 'json',
                    success: function(response) {
                        $('#message-container').removeClass('success error').addClass(response.success ? 'success' : 'error').html(response.message).show();
                        
                        // Reset button
                        $submitBtn.text(originalText).prop('disabled', false);
                        
                        // Show success modal
                        if (response.success) {
                            $('#success-modal').fadeIn();
                        }
                    },
                    error: function() {
                        $('#message-container').removeClass('success').addClass('error').html('An error occurred. Please try again.').show();
                        $submitBtn.text(originalText).prop('disabled', false);
                    }
                });
            });
            
            // Close modal when OK button is clicked
            $('#close-modal').on('click', function() {
                $('#success-modal').fadeOut();
            });
            
            // Close modal when clicking outside
            $('#success-modal').on('click', function(e) {
                if (e.target === this) {
                    $(this).fadeOut();
                }
            });
        });
    </script>
</body>
</html>
