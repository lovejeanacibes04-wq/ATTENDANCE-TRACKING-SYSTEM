<?php
/**
 * AJAX API Handler
 * Processes all AJAX requests from frontend
 * Returns JSON responses
 */

session_start();
header('Content-Type: application/json');

// Check admin session
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

include '../../database/conn.php';
include '../../model/AttendanceHelper.php';

$action = isset($_POST['action']) ? $_POST['action'] : '';
$response = ['success' => false, 'message' => 'No action specified'];

switch ($action) {
    // ========== EMPLOYEE OPERATIONS ==========
    
    case 'get_employees':
        $employees = getAllEmployees($conn);
        $emp_array = [];
        while ($row = $employees->fetch_assoc()) {
            $emp_array[] = $row;
        }
        $response = [
            'success' => true,
            'employees' => $emp_array,
            'count' => count($emp_array)
        ];
        break;

    case 'get_employee':
        $employee_id = isset($_POST['employee_id']) ? $_POST['employee_id'] : '';
        if (empty($employee_id)) {
            $response = ['success' => false, 'message' => 'Employee ID required'];
            break;
        }
        
        $sql = "SELECT * FROM employees WHERE employee_id = '$employee_id'";
        $result = $conn->query($sql);
        
        if ($result->num_rows === 0) {
            $response = ['success' => false, 'message' => 'Employee not found'];
        } else {
            $response = ['success' => true, 'employee' => $result->fetch_assoc()];
        }
        break;

    case 'add_employee':
        $id_number = isset($_POST['id_number']) ? trim($_POST['id_number']) : '';
        $first_name = isset($_POST['first_name']) ? trim($_POST['first_name']) : '';
        $last_name = isset($_POST['last_name']) ? trim($_POST['last_name']) : '';
        $position = isset($_POST['position']) ? trim($_POST['position']) : '';
        $email = isset($_POST['email']) ? trim($_POST['email']) : '';
        $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';

        // Handle profile picture upload
        $profile_picture = 'default-avatar.svg';
        if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = '../../src/assets/images/';
            $file_name = basename($_FILES['profile_picture']['name']);
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            $allowed_exts = ['jpg', 'jpeg', 'png', 'gif'];
            
            if (in_array($file_ext, $allowed_exts) && $_FILES['profile_picture']['size'] <= 2097152) { // 2MB
                $new_file_name = $id_number . '_' . time() . '.' . $file_ext;
                $upload_path = $upload_dir . $new_file_name;
                
                if (move_uploaded_file($_FILES['profile_picture']['tmp_name'], $upload_path)) {
                    $profile_picture = $new_file_name;
                }
            }
        }

        // Validate
        if (empty($id_number) || empty($first_name) || empty($last_name) || empty($position)) {
            $response = ['success' => false, 'message' => 'Please fill in all required fields'];
            break;
        }

        // Check if exists
        $check_sql = "SELECT * FROM employees WHERE id_number = '$id_number'";
        $check_result = $conn->query($check_sql);
        
        if ($check_result->num_rows > 0) {
            $existing = $check_result->fetch_assoc();
            $response = [
                'success' => false,
                'message' => 'Employee ID "' . htmlspecialchars($id_number) . '" already exists for ' . htmlspecialchars($existing['first_name'] . ' ' . $existing['last_name'])
            ];
        } else {
            $result = addEmployee($conn, $id_number, $first_name, $last_name, $position, 'Metro Bais', $email, $phone, $profile_picture);
            $response = [
                'success' => $result['success'],
                'message' => $result['message'],
                'id_number' => $id_number
            ];
        }
        break;

    case 'update_employee':
        $employee_id = isset($_POST['employee_id']) ? $_POST['employee_id'] : '';
        $first_name = isset($_POST['first_name']) ? trim($_POST['first_name']) : '';
        $last_name = isset($_POST['last_name']) ? trim($_POST['last_name']) : '';
        $position = isset($_POST['position']) ? trim($_POST['position']) : '';
        $email = isset($_POST['email']) ? trim($_POST['email']) : '';
        $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';

        // Handle profile picture upload
        $profile_picture_update = '';
        if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = '../../src/assets/images/';
            $file_name = basename($_FILES['profile_picture']['name']);
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            $allowed_exts = ['jpg', 'jpeg', 'png', 'gif'];
            
            if (in_array($file_ext, $allowed_exts) && $_FILES['profile_picture']['size'] <= 2097152) { // 2MB
                // Get current employee data to delete old picture if not default
                $current_sql = "SELECT profile_picture FROM employees WHERE employee_id = '$employee_id'";
                $current_result = $conn->query($current_sql);
                if ($current_result->num_rows > 0) {
                    $current = $current_result->fetch_assoc();
                    if ($current['profile_picture'] !== 'default-avatar.svg' && file_exists($upload_dir . $current['profile_picture'])) {
                        unlink($upload_dir . $current['profile_picture']);
                    }
                }
                
                $new_file_name = 'EMP' . $employee_id . '_' . time() . '.' . $file_ext;
                $upload_path = $upload_dir . $new_file_name;
                
                if (move_uploaded_file($_FILES['profile_picture']['tmp_name'], $upload_path)) {
                    $profile_picture_update = ", profile_picture = '$new_file_name'";
                }
            }
        }

        if (empty($employee_id) || empty($first_name) || empty($last_name) || empty($position)) {
            $response = ['success' => false, 'message' => 'Required fields missing'];
            break;
        }

        $update_sql = "UPDATE employees SET 
                      first_name = '$first_name',
                      last_name = '$last_name',
                      position = '$position',
                      department = 'Metro Bais',
                      email = '$email',
                      phone = '$phone'
                      $profile_picture_update
                      WHERE employee_id = '$employee_id'";

        if ($conn->query($update_sql) === TRUE) {
            $response = [
                'success' => true,
                'message' => 'Employee updated successfully'
            ];
        } else {
            $response = [
                'success' => false,
                'message' => 'Error updating employee: ' . $conn->error
            ];
        }
        break;

    case 'delete_employee':
        $employee_id = isset($_POST['employee_id']) ? $_POST['employee_id'] : '';
        if (empty($employee_id)) {
            $response = ['success' => false, 'message' => 'Employee ID required'];
            break;
        }

        $result = deleteEmployee($conn, $employee_id);
        $response = [
            'success' => $result['success'],
            'message' => $result['message']
        ];
        break;

    // ========== ATTENDANCE OPERATIONS ==========

    case 'get_attendance':
        $date_filter = isset($_POST['date']) ? $_POST['date'] : '';
        
        if (!empty($date_filter)) {
            $sql = "SELECT a.*, e.first_name, e.last_name, e.position FROM attendance a 
                    LEFT JOIN employees e ON a.id_number = e.id_number 
                    WHERE DATE(a.date_attendance) = '$date_filter'
                    ORDER BY a.date_attendance DESC";
        } else {
            $sql = "SELECT a.*, e.first_name, e.last_name, e.position FROM attendance a 
                    LEFT JOIN employees e ON a.id_number = e.id_number 
                    ORDER BY a.date_attendance DESC 
                    LIMIT 100";
        }
        
        $result = $conn->query($sql);
        $attendance = [];
        while ($row = $result->fetch_assoc()) {
            $attendance[] = $row;
        }
        
        $response = [
            'success' => true,
            'attendance' => $attendance,
            'count' => count($attendance)
        ];
        break;

    case 'mark_absent':
        $employee_id = isset($_POST['employee_id']) ? $_POST['employee_id'] : '';
        $date_absent = isset($_POST['date']) ? $_POST['date'] : date('Y-m-d');

        if (empty($employee_id)) {
            $response = ['success' => false, 'message' => 'Employee ID required'];
            break;
        }

        $sql = "SELECT id_number FROM employees WHERE employee_id = '$employee_id'";
        $emp_result = $conn->query($sql);
        
        if ($emp_result->num_rows === 0) {
            $response = ['success' => false, 'message' => 'Employee not found'];
            break;
        }

        $emp_row = $emp_result->fetch_assoc();
        $id_number = $emp_row['id_number'];

        // Check if record exists for today
        $check_sql = "SELECT * FROM attendance WHERE id_number = '$id_number' AND date_attendance = '$date_absent'";
        $check_result = $conn->query($check_sql);

        if ($check_result->num_rows > 0) {
            // Update existing record
            $update_sql = "UPDATE attendance SET status = 'ABSENT', time_in = NULL WHERE id_number = '$id_number' AND date_attendance = '$date_absent'";
            $success = $conn->query($update_sql) === TRUE;
        } else {
            // Create new absent record
            $insert_sql = "INSERT INTO attendance (id_number, date_attendance, status) VALUES ('$id_number', '$date_absent', 'ABSENT')";
            $success = $conn->query($insert_sql) === TRUE;
        }

        if ($success) {
            $response = ['success' => true, 'message' => 'Employee marked as absent'];
        } else {
            $response = ['success' => false, 'message' => 'Error: ' . $conn->error];
        }
        break;

    case 'delete_attendance':
        $attendance_id = isset($_POST['attendance_id']) ? $_POST['attendance_id'] : '';
        
        if (empty($attendance_id)) {
            $response = ['success' => false, 'message' => 'Attendance ID required'];
            break;
        }

        $delete_sql = "DELETE FROM attendance WHERE attendance_id = '$attendance_id'";
        if ($conn->query($delete_sql) === TRUE) {
            $response = ['success' => true, 'message' => 'Attendance record deleted'];
        } else {
            $response = ['success' => false, 'message' => 'Error deleting record: ' . $conn->error];
        }
        break;

    default:
        $response = ['success' => false, 'message' => 'Unknown action: ' . htmlspecialchars($action)];
}

echo json_encode($response);
exit;
