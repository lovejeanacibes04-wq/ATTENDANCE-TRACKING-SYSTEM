<?php
// Helper functions for attendance system
// All times follow Philippine Time (PHT - UTC+8)

// Function to determine attendance status based on time in
function getAttendanceStatus($time_in) {
    if (empty($time_in)) {
        return "ABSENT";
    }
    
    $time = strtotime($time_in);
    $hour = date('H', $time);
    $minute = date('i', $time);
    
    // If logged in before 8:00 AM = PRESENT
    if ($hour < 8) {
        return "PRESENT";
    }
    // If logged in at 8:00 AM exactly = PRESENT
    elseif ($hour == 8 && $minute == 0) {
        return "PRESENT";
    }
    // If logged in 8:01 AM to 11:59 AM = LATE (but still present/worked)
    elseif (($hour == 8 && $minute > 0) || ($hour > 8 && $hour < 12)) {
        return "LATE";
    }
    // Otherwise = ABSENT (logged in after 12:00 PM)
    else {
        return "ABSENT";
    }
}



// Function to check if employee has timed in today
function hasTimedInToday($conn, $id_number) {
    $today = date('Y-m-d');
    $sql = "SELECT * FROM attendance WHERE id_number = '$id_number' AND date_attendance = '$today'";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        return $row;
    }
    return false;
}



// Function to record time in
function recordTimeIn($conn, $id_number) {
    $today = date('Y-m-d');
    $current_time = date('H:i:s');
    
    // Get employee info
    $sql = "SELECT employee_id FROM employees WHERE id_number = '$id_number'";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $employee_id = $row['employee_id'];
        
        // Check for existing record today
        $check_sql = "SELECT * FROM attendance WHERE id_number = '$id_number' AND date_attendance = '$today'";
        $check_result = $conn->query($check_sql);
        
        if ($check_result->num_rows == 0) {
            // New record - determine status based on time_in
            $time = strtotime($current_time);
            $hour = date('H', $time);
            $minute = date('i', $time);
            
            // If logged in after 8:00 AM = LATE, otherwise PRESENT
            if ($hour > 8 || ($hour == 8 && $minute > 0)) {
                $status = 'LATE';
            } else {
                $status = 'PRESENT';
            }
            
            $insert_sql = "INSERT INTO attendance (employee_id, id_number, date_attendance, time_in, status) 
                          VALUES ('$employee_id', '$id_number', '$today', '$current_time', '$status')";
            
            if ($conn->query($insert_sql) === TRUE) {
                return array('success' => true, 'message' => 'Time in recorded successfully. Status: ' . $status, 'time' => $current_time, 'status' => $status);
            } else {
                return array('success' => false, 'message' => 'Error recording time in: ' . $conn->error);
            }
        } else {
            return array('success' => false, 'message' => 'You have already timed in today');
        }
    } else {
        return array('success' => false, 'message' => 'Employee ID not found');
    }
}



// Function to record time out
function recordTimeOut($conn, $id_number) {
    $today = date('Y-m-d');
    $current_time = date('H:i:s');
    
    // Just record time out without changing status
    $sql = "UPDATE attendance SET time_out = '$current_time' WHERE id_number = '$id_number' AND date_attendance = '$today'";
    
    if ($conn->query($sql) === TRUE) {
        if ($conn->affected_rows > 0) {
            // Get current status
            $check_sql = "SELECT status FROM attendance WHERE id_number = '$id_number' AND date_attendance = '$today'";
            $result = $conn->query($check_sql);
            $row = $result->fetch_assoc();
            $status = $row['status'];
            
            if ($status === 'LATE') {
                $message = '⏰ Time out recorded successfully. Status: LATE (you arrived late but completed your shift)';
            } else {
                $message = '✅ Time out recorded successfully. Status: ' . $status;
            }
            
            return array('success' => true, 'message' => $message, 'time' => $current_time, 'status' => $status);
        } else {
            return array('success' => false, 'message' => 'No valid time-in record found for today');
        }
    } else {
        return array('success' => false, 'message' => 'Error recording time out: ' . $conn->error);
    }
}



// Function to mark absent at 8 PM (run daily at department close)
function markAbsentForToday($conn) {
    $today = date('Y-m-d');

    // Step 1: Insert ABSENT records for employees with no attendance record today
    $insert_sql = "INSERT INTO attendance (employee_id, id_number, date_attendance, status)
                   SELECT e.employee_id, e.id_number, '$today', 'ABSENT'
                   FROM employees e
                   LEFT JOIN attendance a ON a.employee_id = e.employee_id AND a.date_attendance = '$today'
                   WHERE a.employee_id IS NULL";
    $conn->query($insert_sql);
    $insert_count = $conn->affected_rows;

    // Step 2: Mark ABSENT for existing records with no time_in
    $update_sql = "UPDATE attendance SET status = 'ABSENT' 
                   WHERE date_attendance = '$today' AND time_in IS NULL";
    $conn->query($update_sql);
    $update_count = $conn->affected_rows;

    // Return success
    $total = $insert_count + $update_count;
    return array('success' => true, 'message' => "Marked $total employee(s) as ABSENT for $today", 'count' => $total);
}



// Function to initialize mark absent page / process request
function initializeMarkAbsent($conn) {
    $result = null;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $result = markAbsentForToday($conn);

        // CLI output
        if (php_sapi_name() === 'cli') {
            if ($result['success']) {
                echo $result['message'] . PHP_EOL;
                exit(0);
            } else {
                fwrite(STDERR, $result['message'] . PHP_EOL);
                exit(1);
            }
        } else {
            // Web / AJAX output
            header('Content-Type: application/json');
            echo json_encode($result);
            exit;
        }
    }

    // For GET request, check admin session
    session_start();

    if (
        !isset($_SESSION['admin_logged_in']) ||
        $_SESSION['admin_logged_in'] !== true
    ) {
        header('Location: login.php');
        exit;
    }

    return array(
        'result' => $result
    );
}



// Function to get all employees
function getAllEmployees($conn) {
    $sql = "SELECT * FROM employees ORDER BY first_name ASC";
    $result = $conn->query($sql);
    return $result;
}



// Function to add employee
function addEmployee($conn, $id_number, $first_name, $last_name, $position, $department, $email, $phone) {
    $sql = "INSERT INTO employees (id_number, first_name, last_name, position, department, email, phone) 
            VALUES ('$id_number', '$first_name', '$last_name', '$position', '$department', '$email', '$phone')";
    
    if ($conn->query($sql) === TRUE) {
        return array('success' => true, 'message' => 'Employee added successfully');
    } else {
        return array('success' => false, 'message' => 'Error: ' . $conn->error);
    }
}


// Function to initialize employee registration page
function initializeRegister($conn) {
    $message = '';
    $message_type = '';

    // Default form values
    $id_number = '';
    $first_name = '';
    $last_name = '';
    $position = '';
    $email = '';
    $phone = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id_number  = isset($_POST['id_number']) ? $_POST['id_number'] : '';
        $first_name = isset($_POST['first_name']) ? $_POST['first_name'] : '';
        $last_name  = isset($_POST['last_name']) ? $_POST['last_name'] : '';
        $position   = isset($_POST['position']) ? $_POST['position'] : '';
        $email      = isset($_POST['email']) ? $_POST['email'] : '';
        $phone      = isset($_POST['phone']) ? $_POST['phone'] : '';

        // Validate required fields
        if (
            empty($id_number) ||
            empty($first_name) ||
            empty($last_name) ||
            empty($position)
        ) {
            $message = 'Please fill in all required fields';
            $message_type = 'error';
        } else {
            // Check duplicate ID
            $check_sql = "SELECT * FROM employees WHERE id_number = '$id_number'";
            $check_result = $conn->query($check_sql);

            if ($check_result->num_rows > 0) {
                $existing_employee = $check_result->fetch_assoc();

                $message = '⚠️ Employee ID "' .
                    htmlspecialchars($id_number) .
                    '" is already registered for ' .
                    htmlspecialchars(
                        $existing_employee['first_name'] . ' ' .
                        $existing_employee['last_name']
                    ) .
                    '. Please use a different ID number.';

                $message_type = 'error';
            } else {
                $result = addEmployee(
                    $conn,
                    $id_number,
                    $first_name,
                    $last_name,
                    $position,
                    'Metro Bais',
                    $email,
                    $phone
                );

                $message = $result['message'];
                $message_type = $result['success'] ? 'success' : 'error';

                if ($result['success']) {
                    // Clear form for non-AJAX
                    if (
                        !isset($_SERVER['HTTP_X_REQUESTED_WITH']) ||
                        strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) !== 'xmlhttprequest'
                    ) {
                        $id_number = '';
                        $first_name = '';
                        $last_name = '';
                        $position = '';
                        $email = '';
                        $phone = '';
                    }
                }
            }
        }

        // AJAX response
        if (
            isset($_SERVER['HTTP_X_REQUESTED_WITH']) &&
            strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest'
        ) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => $message_type === 'success',
                'message' => $message,
                'clear_form' => $message_type === 'success'
            ]);
            exit;
        }
    }

    return array(
        'message' => $message,
        'message_type' => $message_type,
        'id_number' => $id_number,
        'first_name' => $first_name,
        'last_name' => $last_name,
        'position' => $position,
        'email' => $email,
        'phone' => $phone
    );
}



// Function to update employee
function updateEmployee($conn, $employee_id, $first_name, $last_name, $position, $department, $email, $phone) {
    $sql = "UPDATE employees SET first_name = '$first_name', last_name = '$last_name', position = '$position', department = '$department', email = '$email', phone = '$phone' WHERE employee_id = '$employee_id'";
    
    if ($conn->query($sql) === TRUE) {
        return array('success' => true, 'message' => '✅ Employee updated successfully');
    } else {
        return array('success' => false, 'message' => 'Error: ' . $conn->error);
    }
}



// Function to delete employee
function deleteEmployee($conn, $employee_id) {
    // First delete all attendance records
    $delete_attendance = "DELETE FROM attendance WHERE employee_id = '$employee_id'";
    $conn->query($delete_attendance);
    
    // Then delete employee
    $sql = "DELETE FROM employees WHERE employee_id = '$employee_id'";
    
    if ($conn->query($sql) === TRUE) {
        return array('success' => true, 'message' => 'Employee deleted successfully');
    } else {
        return array('success' => false, 'message' => 'Error: ' . $conn->error);
    }
}



// Function to initialize dashboard with employee deletion handling
function initializeDeleteEmployee($conn) {
    $message = '';
    $message_type = '';

    // Handle employee deletion
    if (isset($_GET['delete'])) {
        $employee_id = $_GET['delete'];
        $result = deleteEmployee($conn, $employee_id);
        $message = $result['message'];
        $message_type = $result['success'] ? 'success' : 'error';
    }

    // Handle AJAX delete
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_employee'])) {
        $employee_id = $_POST['delete_employee'];
        $result = deleteEmployee($conn, $employee_id);

        if (
            isset($_SERVER['HTTP_X_REQUESTED_WITH']) &&
            strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest'
        ) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => $result['success'],
                'message' => $result['message']
            ]);
            exit;
        }
    }

    // Get all employees
    $employees = getAllEmployees($conn);

    return array(
        'message' => $message,
        'message_type' => $message_type,
        'employees' => $employees
    );
}



// Function to initialize dashboard with employee deletion handling and data
function initializeDashboard($conn) {
    $message = '';
    $message_type = '';

    // Handle employee deletion
    if (isset($_GET['delete'])) {
        $employee_id = $_GET['delete'];
        $result = deleteEmployee($conn, $employee_id);
        $message = $result['message'];
        $message_type = $result['success'] ? 'success' : 'error';
    }

    // Handle AJAX delete
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_employee'])) {
        $employee_id = $_POST['delete_employee'];
        $result = deleteEmployee($conn, $employee_id);
        
        if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
            header('Content-Type: application/json');
            echo json_encode(['success' => $result['success'], 'message' => $result['message']]);
            exit;
        }
    }

    // Get all employees
    $employees = getAllEmployees($conn);

    return array(
        'message' => $message,
        'message_type' => $message_type,
        'employees' => $employees
    );
}



// Function to get attendance records and summary for a specific date
function getAttendanceRecordsAndSummary($conn, $selected_date, $filter_status = '') {
    // Get attendance records
    $sql = "SELECT a.*, e.first_name, e.last_name, e.id_number, e.position 
            FROM attendance a
            JOIN employees e ON a.employee_id = e.employee_id
            WHERE a.date_attendance = '$selected_date'";

    if (!empty($filter_status)) {
        $sql .= " AND a.status = '$filter_status'";
    }

    $sql .= " ORDER BY a.time_in ASC";
    $attendance_result = $conn->query($sql);

    // Get summary for the day
    $summary_sql = "SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN status = 'PRESENT' THEN 1 ELSE 0 END) as present,
                    SUM(CASE WHEN status = 'LATE' THEN 1 ELSE 0 END) as late,
                    SUM(CASE WHEN status = 'ABSENT' THEN 1 ELSE 0 END) as absent
                    FROM attendance 
                    WHERE date_attendance = '$selected_date'";
    $summary_result = $conn->query($summary_sql);
    $summary = $summary_result->fetch_assoc();

    return array(
        'attendance_result' => $attendance_result,
        'summary' => $summary
    );
}



// Function to update attendance status
function updateAttendanceStatus($conn, $attendance_id, $new_status) {
    $update_sql = "UPDATE attendance SET status = '$new_status' WHERE attendance_id = '$attendance_id'";
    if ($conn->query($update_sql) === TRUE) {
        return array('success' => true, 'message' => '✅ Status updated successfully');
    } else {
        return array('success' => false, 'message' => '❌ Error updating status');
    }
}



// Function to remove attendance record
function removeAttendanceRecord($conn, $attendance_id) {
    $delete_sql = "DELETE FROM attendance WHERE attendance_id = '$attendance_id'";
    if ($conn->query($delete_sql) === TRUE) {
        return array('success' => true, 'message' => '✅ Record removed successfully');
    } else {
        return array('success' => false, 'message' => '❌ Error removing record');
    }
}



// Function to initialize attendance view with date, filter, and records
function initializeAttendanceView($conn) {
    $selected_date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');
    $filter_status = isset($_GET['status']) ? $_GET['status'] : '';

    // Get attendance records and summary using helper function
    $attendance_data = getAttendanceRecordsAndSummary($conn, $selected_date, $filter_status);
    
    return array(
        'selected_date' => $selected_date,
        'filter_status' => $filter_status,
        'attendance_result' => $attendance_data['attendance_result'],
        'summary' => $attendance_data['summary']
    );
}



// Function to initialize employee edit view and handle form submission
function initializeEmployeeEdit($conn) {
    $message = '';
    $message_type = '';
    $employee_id = isset($_GET['id']) ? $_GET['id'] : '';

    if (empty($employee_id)) {
        header('Location: index.php');
        exit;
    }

    // Get employee details
    $sql = "SELECT * FROM employees WHERE employee_id = '$employee_id'";
    $result = $conn->query($sql);

    if ($result->num_rows === 0) {
        header('Location: index.php');
        exit;
    }

    $employee = $result->fetch_assoc();

    // Handle form submission
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $first_name = isset($_POST['first_name']) ? $_POST['first_name'] : '';
        $last_name = isset($_POST['last_name']) ? $_POST['last_name'] : '';
        $position = isset($_POST['position']) ? $_POST['position'] : '';
        $email = isset($_POST['email']) ? $_POST['email'] : '';
        $phone = isset($_POST['phone']) ? $_POST['phone'] : '';

        if (empty($first_name) || empty($last_name) || empty($position)) {
            $message = 'Please fill in all required fields';
            $message_type = 'error';
        } else {
            $update_result = updateEmployee($conn, $employee_id, $first_name, $last_name, $position, 'Metro Bais', $email, $phone);
            $message = $update_result['message'];
            $message_type = $update_result['success'] ? 'success' : 'error';
            
            if ($update_result['success']) {
                // Refresh employee data
                $employee['first_name'] = $first_name;
                $employee['last_name'] = $last_name;
                $employee['position'] = $position;
                $employee['email'] = $email;
                $employee['phone'] = $phone;
            }
        }
        
        // Handle AJAX response
        if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
            header('Content-Type: application/json');
            echo json_encode(['success' => $message_type === 'success', 'message' => $message]);
            exit;
        }
    }

    return array(
        'message' => $message,
        'message_type' => $message_type,
        'employee' => $employee
    );
}

// Function to get employee details and attendance records
function getEmployeeDetailsAndAttendance($conn) {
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

    return array(
        'employee' => $employee,
        'attendance_records' => $attendance_records
    );
}



// Function to initialize employee attendance page and handle form submission
function initializeEmployeeAttendance($conn) {
    $message = '';
    $message_type = '';
    $current_time = date('H:i:s');
    $current_date = date('Y-m-d');

    // Department closing time (8:00 PM = 20:00)
    $department_close_time = 20;
    $current_hour = (int)date('H');
    $is_department_closed = $current_hour >= $department_close_time;

    $employee_info = null;
    $employee_status = null;

    // Handle form submission
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id_number = isset($_POST['id_number']) ? $_POST['id_number'] : '';
        $action = isset($_POST['action']) ? $_POST['action'] : '';
        
        if (empty($id_number)) {
            $message = 'Please enter your ID number';
            $message_type = 'error';
        } else {
            // Check if employee exists
            $check_sql = "SELECT * FROM employees WHERE id_number = '$id_number'";
            $check_result = $conn->query($check_sql);
            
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
                    }
                }
            }
        }
        
        // Handle AJAX response
        if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
            header('Content-Type: application/json');
            echo json_encode(['success' => $message_type === 'success' || $message_type === 'warning', 'message' => $message]);
            exit;
        }
    }

    $client_time = date('h:i:s A');
    $client_date = date('l, F d, Y');

    return array(
        'message' => $message,
        'message_type' => $message_type,
        'current_time' => $current_time,
        'current_date' => $current_date,
        'is_department_closed' => $is_department_closed,
        'employee_info' => $employee_info,
        'employee_status' => $employee_status,
        'client_time' => $client_time,
        'client_date' => $client_date
    );
}



// Function to initialize attendance history page with period filtering and statistics
function initializeAttendanceHistory($conn) {
    $period = isset($_GET['period']) ? $_GET['period'] : 'week'; // week, month, year
    $today = date('Y-m-d');

    // Calculate date ranges
    if ($period === 'week') {
        $start_date = date('Y-m-d', strtotime('monday this week'));
        $end_date = date('Y-m-d', strtotime('sunday this week'));
        $period_label = 'This Week';
    } elseif ($period === 'month') {
        $start_date = date('Y-m-01');
        $end_date = date('Y-m-t');
        $period_label = date('F Y'); // e.g., "February 2026"
    } else { // year
        $start_date = date('Y-01-01');
        $end_date = date('Y-12-31');
        $period_label = date('Y');
    }

    // Get all employees with their attendance stats
    $sql = "SELECT 
                e.employee_id,
                e.id_number,
                e.first_name,
                e.last_name,
                e.position,
                COUNT(DISTINCT CASE WHEN a.status = 'PRESENT' THEN a.date_attendance END) as present_count,
                COUNT(DISTINCT CASE WHEN a.status = 'LATE' THEN a.date_attendance END) as late_count,
                COUNT(DISTINCT CASE WHEN a.status = 'ABSENT' THEN a.date_attendance END) as absent_count,
                COUNT(DISTINCT a.date_attendance) as total_days
            FROM employees e
            LEFT JOIN attendance a ON e.employee_id = a.employee_id 
                AND a.date_attendance BETWEEN '$start_date' AND '$end_date'
            GROUP BY e.employee_id, e.id_number, e.first_name, e.last_name, e.position
            ORDER BY present_count DESC, e.first_name ASC";

    $result = $conn->query($sql);

    // Handle AJAX request
    if (isset($_GET['ajax'])) {
        $employees = [];
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $total = $row['total_days'];
                $present = $row['present_count'];
                $late = $row['late_count'];
                $absent = $row['absent_count'];
                
                $employees[] = [
                    'id_number' => $row['id_number'],
                    'name' => $row['first_name'] . ' ' . $row['last_name'],
                    'position' => $row['position'],
                    'present' => $present,
                    'late' => $late,
                    'absent' => $absent,
                    'present_pct' => $total > 0 ? round(($present / $total) * 100) : 0,
                    'late_pct' => $total > 0 ? round(($late / $total) * 100) : 0,
                    'absent_pct' => $total > 0 ? round(($absent / $total) * 100) : 0
                ];
            }
        }
        
        header('Content-Type: application/json');
        echo json_encode([
            'period_label' => $period_label,
            'start_date' => date('M d', strtotime($start_date)),
            'end_date' => date('M d', strtotime($end_date)),
            'employees' => $employees
        ]);
        exit;
    }

    return array(
        'period' => $period,
        'period_label' => $period_label,
        'start_date' => $start_date,
        'end_date' => $end_date,
        'result' => $result
    );
}



// Function to initialize portal dashboard
function initializePortal($conn) {
    

    // Check admin login
    if (
        !isset($_SESSION['admin_logged_in']) ||
        $_SESSION['admin_logged_in'] !== true
    ) {
        header('Location: login.php');
        exit;
    }

    // Handle Mark Absent button
    $mark_result = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['mark_absent'])) {
        $result = markAbsentForToday($conn);
        $mark_result = $result['message'];

        // AJAX response
        if (
            isset($_SERVER['HTTP_X_REQUESTED_WITH']) &&
            strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest'
        ) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => $result['success'],
                'message' => $result['message']
            ]);
            exit;
        }
    }

    // Get statistics
    $today = date('Y-m-d');

    $employees_result = $conn->query("SELECT COUNT(*) as count FROM employees");
    $employees_count = $employees_result->fetch_assoc()['count'];

    $attendance_today = $conn->query("SELECT COUNT(*) as count FROM attendance WHERE date_attendance = '$today'");
    $attendance_count = $attendance_today->fetch_assoc()['count'];

    $present_today = $conn->query("SELECT COUNT(*) as count FROM attendance WHERE date_attendance = '$today' AND status = 'PRESENT'");
    $present_count = $present_today->fetch_assoc()['count'];

    $late_today = $conn->query("SELECT COUNT(*) as count FROM attendance WHERE date_attendance = '$today' AND status = 'LATE'");
    $late_count = $late_today->fetch_assoc()['count'];

    $absent_today = $conn->query("SELECT COUNT(*) as count FROM attendance WHERE date_attendance = '$today' AND status = 'ABSENT'");
    $absent_count = $absent_today->fetch_assoc()['count'];

    return array(
        'mark_result' => $mark_result,
        'employees_count' => $employees_count,
        'attendance_count' => $attendance_count,
        'present_count' => $present_count,
        'late_count' => $late_count,
        'absent_count' => $absent_count
    );
}


?>
