<?php
session_start();
include '../database/conn.php';
include '../model/AttendanceHelper.php';

// All times use Philippine Time (PHT - UTC+8) - set in database/conn.php
$message = '';
$message_type = '';
$current_time = date('H:i:s');
$current_date = date('Y-m-d');

// Department operating hours (8:00 AM - 8:00 PM)
$department_open_hour = 8;
$department_close_time = 20;
$current_hour = (int)date('H');
$is_department_closed = ($current_hour < $department_open_hour || $current_hour >= $department_close_time);

$employee_info = null;
$employee_status = null;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_number = isset($_POST['id_number']) ? trim($_POST['id_number']) : '';
    $action = isset($_POST['action']) ? $_POST['action'] : '';
    
    if (empty($id_number)) {
        $message = 'Please enter your ID number';
        $message_type = 'error';
    } else {
        // Check if employee exists (prepared statement)
        $stmt = $conn->prepare("SELECT * FROM employees WHERE id_number = ?");
        $stmt->bind_param("s", $id_number);
        $stmt->execute();
        $check_result = $stmt->get_result();

        if ($check_result->num_rows === 0) {
            $message = '❌ Employee ID "' . htmlspecialchars($id_number) . '" is not registered. Please visit the admin to register.';
            $message_type = 'error';
        } else {
            $employee_info = $check_result->fetch_assoc();
            
            // Check if department is closed
            if ($is_department_closed) {
                $message = '⏰ Department is closed. Operating hours ended at 8:00 PM.';
                $message_type = 'warning';
            } else {
                if ($action === 'time_in') {
                    $result = recordTimeIn($conn, $id_number);
                    $message = $result['message'];
                    $message_type = $result['success'] ? 'success' : 'error';
                } elseif ($action === 'time_out') {
                    $result = recordTimeOut($conn, $id_number);
                    $message = $result['message'];
                    $message_type = $result['success'] ? 'success' : 'error';
                } else {
                    $message = '⚠️ Invalid action. Please use TIME IN or TIME OUT.';
                    $message_type = 'error';
                }
            }
        }
    }
}

$client_time = date('h:i:s A');
$client_date = date('l, F d, Y');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance System - Time In/Out</title>
    <link rel="stylesheet" href="assets/css/employee.css">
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
                <div class="message <?php echo $message_type; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="attendance-form">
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
                <a href="../public/admin/portal.php" class="portal-btn">Back to Portal →</a>
            </form>

            <div class="home-link">
                <a href="../index.php">← Back to Home</a>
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
