<?php
// Script to mark absent employees for today. Run daily at 20:00 (8:00 PM) via scheduler.
include '../../database/conn.php';
include '../../model/AttendanceHelper.php';

// Run helper
$data = initializeMarkAbsent($conn);

$result = $data['result'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mark Absent - Admin</title>
    <link rel="stylesheet" href="../../assets/css/portal.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <div class="admin-portal">
        <header class="portal-header">
            <div class="header-content">
                <div class="header-left">
                    <h1>Mark Absent</h1>
                    <p>Mark employees as absent for today</p>
                </div>
                <div class="header-right">
                    <div class="user-info">
                        <span class="username">👤 <?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
                        <a href="logout.php" class="logout-btn">Logout</a>
                    </div>
                </div>
            </div>
        </header>

        <main class="portal-main">
            <section class="mark-absent-section">
                <h2>End of Day Action</h2>
                <div id="message-container"></div>
                <div class="mark-absent-form">
                    <p>Mark all employees who didn't log in as ABSENT for today.</p>
                    <button id="mark-absent-btn" class="action-btn danger">
                        <span class="action-icon">❌</span> Mark Absent Now
                    </button>
                </div>
            </section>
            <div class="back-link">
                <a href="portal.php">← Back to Portal</a>
            </div>
        </main>

        <footer class="portal-footer">
            <p>&copy; 2026 Metro Bais Department - Attendance Tracking System v1.0</p>
        </footer>
    </div>

    <script>
        $(document).ready(function() {
            $('#mark-absent-btn').on('click', function() {
                if (!confirm('Mark all non-logged in employees as ABSENT for today?')) {
                    return;
                }
                
                $(this).prop('disabled', true).text('Processing...');
                
                $.ajax({
                    type: 'POST',
                    url: '',
                    dataType: 'json',
                    success: function(response) {
                        $('#message-container').html('<div class="message ' + (response.success ? 'success' : 'error') + '">' + (response.success ? '✅ ' : '❌ ') + response.message + '</div>');
                        $('#mark-absent-btn').prop('disabled', false).html('<span class="action-icon">❌</span> Mark Absent Now');
                    },
                    error: function() {
                        $('#message-container').html('<div class="message error">❌ An error occurred. Please try again.</div>');
                        $('#mark-absent-btn').prop('disabled', false).html('<span class="action-icon">❌</span> Mark Absent Now');
                    }
                });
            });
        });
    </script>
</body>
</html>