<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

include '../../database/conn.php';
include '../../model/AttendanceHelper.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'delete_employee') {
        $employee_id = $_POST['employee_id'] ?? '';
        if (empty($employee_id)) {
            echo json_encode(['success' => false, 'message' => 'Employee ID is required']);
            exit;
        }
        $result = deleteEmployee($conn, $employee_id);
        echo json_encode(['success' => $result['success'], 'message' => $result['message']]);
    } elseif ($action === 'get_employees') {
        $employees = getAllEmployees($conn);
        $count = $employees->num_rows;
        $employee_list = [];
        while ($row = $employees->fetch_assoc()) {
            $employee_list[] = $row;
        }
        echo json_encode(['success' => true, 'count' => $count, 'employees' => $employee_list]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
}
?>