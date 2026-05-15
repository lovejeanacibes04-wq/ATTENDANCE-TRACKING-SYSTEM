<?php
session_start();
include '../../database/conn.php';
include '../../model/AttendanceHelper.php';

// Initialize employee attendance page
$attendance_data = initializeEmployeeAttendance($conn);

$message = $attendance_data['message'];
$message_type = $attendance_data['message_type'];
$current_time = $attendance_data['current_time'];
$current_date = $attendance_data['current_date'];
$is_department_closed = $attendance_data['is_department_closed'];
$employee_info = $attendance_data['employee_info'];
$employee_status = $attendance_data['employee_status'];
$client_time = $attendance_data['client_time'];
$client_date = $attendance_data['client_date'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance System - Time In/Out</title>
    <link rel="stylesheet" href="../../assets/css/employee.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


</head>
<body>
    <div class="container">
        <!-- Department Closed Banner -->
        <?php if ($is_department_closed): ?>
            <div class="closing-banner">
                <p>🏢 Department is closed (Operating hours: 8:00 AM - 8:00 PM)</p>
            </div>
        <?php endif; ?>

        <div class="attendance-card">
            <div class="header">
                <h1>Metro Bais Department</h1>
                <p class="subtitle">Attendance Tracking System</p>
            </div>

            <div class="datetime-display">
                <div class="date-box">
                    <p class="label">Date</p>
                    <p id="currentDate" class="value"><?php echo $client_date; ?></p>
                </div>
                <div class="time-box">
                    <p class="label">Time</p>
                    <p id="currentTime" class="value"><?php echo $client_time; ?></p>
                </div>
            </div>

            <?php if ($message): ?>
                <div id="message-container" class="message <?php echo $message_type; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <form id="attendance-form" method="POST" class="attendance-form">
                <div class="form-group">
                    <label for="id_number">Employee ID</label>
                    <input 
                        type="text" 
                        id="id_number" 
                        name="id_number" 
                        placeholder="Enter your ID number" 
                        autofocus
                        required
                    >
                </div>

                <div class="button-group">
                    <button 
                        type="submit" 
                        name="action" 
                        value="time_in" 
                        class="btn btn-in"
                        <?php echo $is_department_closed ? 'disabled' : ''; ?>
                    >
                        TIME IN
                    </button>
                    <button 
                        type="submit" 
                        name="action" 
                        value="time_out" 
                        class="btn btn-out"
                        <?php echo $is_department_closed ? 'disabled' : ''; ?>
                    >
                        TIME OUT
                    </button>
                </div>
            </form>

            <div class="home-link">
                <a href="../../index.php">← Back to Home</a>
            </div>
        </div>
    </div>

    <script>
        // Server Philippine Time for synchronization
        const serverTimeString = '<?php echo date('Y-m-d H:i:s'); ?>';
        const serverTime = new Date(serverTimeString.replace(' ', 'T') + '+08:00');
        const clientTime = new Date();
        const timeOffset = serverTime.getTime() - clientTime.getTime();
        
        function updateTime() {
            // Calculate Philippine Time based on server offset
            const phtTime = new Date(new Date().getTime() + timeOffset);
            
            // Format time
            const hours = String(phtTime.getHours()).padStart(2, '0');
            const minutes = String(phtTime.getMinutes()).padStart(2, '0');
            const seconds = String(phtTime.getSeconds()).padStart(2, '0');
            const ampm = phtTime.getHours() >= 12 ? 'PM' : 'AM';
            const displayHours = phtTime.getHours() % 12 || 12;
            
            document.getElementById('currentTime').textContent = 
                String(displayHours).padStart(2, '0') + ':' + minutes + ':' + seconds + ' ' + ampm;
            
            // Format date
            const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric', timeZone: 'Asia/Manila' };
            const dateFormatter = new Intl.DateTimeFormat('en-US', options);
            document.getElementById('currentDate').textContent = 
                dateFormatter.format(phtTime);
        }
        
        // Update time immediately and then every second
        updateTime();
        setInterval(updateTime, 1000);
        
        // Auto-focus on ID input
        document.getElementById('id_number').focus();
        document.getElementById('id_number').addEventListener('blur', function(){
            this.focus();
        });
    </script>
</body>
</html>