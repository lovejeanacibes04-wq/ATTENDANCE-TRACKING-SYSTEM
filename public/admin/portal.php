<?php
session_start();
include '../../database/conn.php';
include '../../model/AttendanceHelper.php';

// All times use Philippine Time (PHT - UTC+8) - set in database/conn.php
// Check if admin is logged in
// Load portal data
$portal = initializePortal($conn);

$mark_result      = $portal['mark_result'];
$employees_count  = $portal['employees_count'];
$attendance_count = $portal['attendance_count'];
$present_count    = $portal['present_count'];
$late_count       = $portal['late_count'];
$absent_count     = $portal['absent_count'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Portal - Attendance System</title>
    <link rel="stylesheet" href="../../assets/css/portal.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <div class="admin-portal">

        <main class="main-content">
            <div class="header">
                <div class="header-left">
                    <h1>Admin Portal</h1>
                    <p>Metro Bais Department - Attendance System</p>
                </div>
                <div class="header-right">
                    <div class="time-box">
                        <div class="pht-label">PHILIPPINE TIME (PHT)</div>
                        <div id="current-time" class="time-text"></div>
                        <div id="current-date" class="date-text"></div>
                    </div>
                    <div class="user-info">
                        <span class="username">👤 <?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
                        <a href="logout.php" class="logout-btn">Logout</a>
                    </div>
                </div>
            </div>

                    <nav class="sidebar">
 
            <ul class="nav-menu">
                <li><a href="portal.php" class="active">Dashboard</a></li>
                <li><a href="index.php">Manage Employees</a></li>
                <li><a href="attendance.php">Attendance Records</a></li>
                <li><a href="history.php">Attendance History</a></li>
                <li><a href="register.php">Register Employee</a></li>
                <li><a href="../../src/employee.php">Employee Time In/Out</a></li>
                
            </ul>
        </nav>

        <!-- Main Content -->
        <div class="portal-main">
            <!-- Quick Stats -->
            <section class="quick-stats">
                <h2>Today's Overview</h2>
                <div class="stats-grid">
                    <div class="stat-box">
                        <div class="stat-icon">👥</div>
                        <div class="stat-info">
                            <p class="stat-label">Total Employees</p>
                            <p class="stat-value"><?php echo $employees_count; ?></p>
                        </div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-icon">📊</div>
                        <div class="stat-info">
                            <p class="stat-label">Logged In Today</p>
                            <p class="stat-value"><?php echo $attendance_count; ?></p>
                        </div>
                    </div>
                    <div class="stat-box present">
                        <div class="stat-icon">✅</div>
                        <div class="stat-info">
                            <p class="stat-label">Present</p>
                            <p class="stat-value"><?php echo $present_count; ?></p>
                        </div>
                    </div>
                    <div class="stat-box late">
                        <div class="stat-icon">⏰</div>
                        <div class="stat-info">
                            <p class="stat-label">Late</p>
                            <p class="stat-value"><?php echo $late_count; ?></p>
                        </div>
                    </div>
                    <div class="stat-box absent">
                        <div class="stat-icon">❌</div>
                        <div class="stat-info">
                            <p class="stat-label">Absent</p>
                            <p class="stat-value"><?php echo $absent_count; ?></p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Mark Absent Section -->
            <section class="mark-absent-section">
                <h2>End of Day Actions</h2>
                <div id="mark-absent-message">
                    <?php if ($mark_result): ?>
                        <div class="message success">
                            ✅ <?php echo htmlspecialchars($mark_result); ?>
                        </div>
                    <?php endif; ?>
                </div>
                <form id="mark-absent-form" method="POST" class="mark-absent-form">
                    <p>Mark all employees who didn't log in as ABSENT</p>
                    <button type="submit" name="mark_absent" value="1" class="action-btn danger">
                        <span class="action-icon">❌</span> Mark Absent Now
                    </button>
                </form>
            </section>

            <!-- Access Cards -->
            <section class="access-cards">
                <h2>Management Section</h2>
                
                <div class="cards-container">
                    <!-- Dashboard Card -->
                    <a href="index.php" class="access-card dashboard-card">
                        <div class="card-icon">📈</div>
                        <div class="card-content">
                            <h3>Dashboard</h3>
                            <p>View all employees and manage employee records</p>
                        </div>
                        <div class="card-arrow">→</div>
                    </a>

                    <!-- Reports Card -->
                    <a href="attendance.php" class="access-card reports-card">
                        <div class="card-icon">📋</div>
                        <div class="card-content">
                            <h3>Attendance Reports</h3>
                            <p>View daily attendance records and statistics</p>
                        </div>
                        <div class="card-arrow">→</div>
                    </a>

                    <!-- History Card -->
                    <a href="history.php" class="access-card history-card">
                        <div class="card-icon">📊</div>
                        <div class="card-content">
                            <h3>Attendance History</h3>
                            <p>View weekly, monthly, and yearly attendance statistics</p>
                        </div>
                        <div class="card-arrow">→</div>
                    </a>

                    <!-- Register Employee Card -->
                    <a href="register.php" class="access-card register-card">
                        <div class="card-icon">➕</div>
                        <div class="card-content">
                            <h3>Register Employee</h3>
                            <p>Add new employees to the system</p>
                        </div>
                        <div class="card-arrow">→</div>
                    </a>

                    <!-- System Settings Card -->
                    <a href="../../src/employee.php" class="access-card employee-card">
                        <div class="card-icon">🕐</div>
                        <div class="card-content">
                            <h3>Employee Time In/Out</h3>
                            <p>Go to employee attendance interface</p>
                        </div>
                        <div class="card-arrow">→</div>
                    </a>
                </div>
            </section>

            <!-- Quick Actions -->
            <section class="quick-actions">
                <h2>Quick Actions</h2>
                <div class="actions-grid">
                    <a href="register.php" class="action-btn primary">
                        <span class="action-icon">➕</span> Add New Employee
                    </a>
                    <a href="attendance.php" class="action-btn secondary">
                        <span class="action-icon">📋</span> View Today's Attendance
                    </a>
                    <a href="index.php" class="action-btn tertiary">
                        <span class="action-icon">👥</span> Manage Employees
                    </a>
                    <!-- <a href="logout.php" class="action-btn danger" onclick="return confirm('Are you sure you want to logout?');">
                        <span class="action-icon">🚪</span> Logout
                    </a> -->
                </div>
            </section>
        </div>

        <footer class="portal-footer">
            <p>&copy; 2026 Metro Bais Department - Attendance Tracking System v1.0</p>
        </footer> 
        </main>
    </div>

    <script>
        $(document).ready(function() {
            $('#mark-absent-form').on('submit', function(e) {
                e.preventDefault();
                
                if (!confirm('Mark all non-logged in employees as ABSENT for today?')) {
                    return;
                }
                
                $.ajax({
                    type: 'POST',
                    url: '',
                    data: { mark_absent: 1 },
                    dataType: 'json',
                    success: function(response) {
                        $('#mark-absent-message').html('<div class="message ' + (response.success ? 'success' : 'error') + '">' + (response.success ? '✅ ' : '❌ ') + response.message + '</div>');
                        // Optionally refresh stats, but for now just show message
                    },
                    error: function() {
                        $('#mark-absent-message').html('<div class="message error">❌ An error occurred. Please try again.</div>');
                    }
                });
            });
        });
    </script>

    <script>
        // Server Philippine Time for synchronization
        const serverTimeString = '<?php echo date('Y-m-d H:i:s'); ?>';
        const serverTime = new Date(serverTimeString.replace(' ', 'T') + '+08:00');
        const clientTime = new Date();
        const timeOffset = serverTime.getTime() - clientTime.getTime();
        
        // Update time every second
        function updateTime() {
        const elTime = document.getElementById('current-time');
        const elDate = document.getElementById('current-date');
        if (!elTime || !elDate) return;

        const phtTime = new Date(new Date().getTime() + timeOffset);

        let hours = phtTime.getHours();
        const minutes = String(phtTime.getMinutes()).padStart(2, '0');
        const seconds = String(phtTime.getSeconds()).padStart(2, '0');
        const ampm = hours >= 12 ? 'PM' : 'AM';

        hours = hours % 12 || 12;
        hours = String(hours).padStart(2, '0');

        elTime.textContent = `${hours}:${minutes}:${seconds} ${ampm}`;

        elDate.textContent = phtTime.toLocaleDateString('en-PH', {
            weekday: 'short',
            year: 'numeric',
            month: 'short',
            day: 'numeric'
        });
    }
        
        updateTime();
        setInterval(updateTime, 1000);
    </script>
</body>
</html>
