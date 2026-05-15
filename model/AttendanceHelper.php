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
    $stmt = $conn->prepare("SELECT employee_id FROM employees WHERE id_number = ?");
    $stmt->bind_param('s', $id_number);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $employee_id = $row['employee_id'];

        // Check for existing record today
        $check_stmt = $conn->prepare("SELECT * FROM attendance WHERE id_number = ? AND date_attendance = ?");
        $check_stmt->bind_param('ss', $id_number, $today);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();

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

            $insert_stmt = $conn->prepare(
                "INSERT INTO attendance (employee_id, id_number, date_attendance, time_in, status) VALUES (?, ?, ?, ?, ?)"
            );
            $insert_stmt->bind_param('issss', $employee_id, $id_number, $today, $current_time, $status);

            if ($insert_stmt->execute()) {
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

    $check_sql = "SELECT time_in, time_out, status FROM attendance WHERE id_number = ? AND date_attendance = ?";
    $stmt = $conn->prepare($check_sql);
    $stmt->bind_param('ss', $id_number, $today);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        return array('success' => false, 'message' => 'No attendance record found for today. Please Time In first.');
    }

    $row = $result->fetch_assoc();

    if (empty($row['time_in'])) {
        return array('success' => false, 'message' => 'You have not timed in yet today. Please Time In first.');
    }

    if (!empty($row['time_out'])) {
        return array('success' => false, 'message' => 'You have already timed out today at ' . $row['time_out'] . '.');
    }

    $update_sql = "UPDATE attendance SET time_out = ? WHERE id_number = ? AND date_attendance = ?";
    $update_stmt = $conn->prepare($update_sql);
    $update_stmt->bind_param('sss', $current_time, $id_number, $today);

    if ($update_stmt->execute()) {
        $status = $row['status'];

        if ($status === 'LATE') {
            $message = '⏰ Time out recorded successfully. Status: LATE (you arrived late but completed your shift)';
        } else {
            $message = '✅ Time out recorded successfully. Status: ' . $status;
        }

        return array('success' => true, 'message' => $message, 'time' => $current_time, 'status' => $status);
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

// Function to get all employees
function getAllEmployees($conn) {
    $sql = "SELECT * FROM employees ORDER BY first_name ASC";
    $result = $conn->query($sql);
    return $result;
}

// Function to add employee
function addEmployee($conn, $id_number, $first_name, $last_name, $position, $department, $email, $phone, $profile_picture = 'default-avatar.svg') {
    $sql = "INSERT INTO employees (id_number, first_name, last_name, position, department, email, phone, profile_picture) 
            VALUES ('$id_number', '$first_name', '$last_name', '$position', '$department', '$email', '$phone', '$profile_picture')";
    
    if ($conn->query($sql) === TRUE) {
        return array('success' => true, 'message' => 'Employee added successfully');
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

?>
