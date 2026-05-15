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

// Handle AJAX requests for updating status and removing records
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_status']) && isset($_POST['attendance_id']) && isset($_POST['new_status'])) {
        // Update attendance status
        $result = updateAttendanceStatus($conn, $_POST['attendance_id'], $_POST['new_status']);
        echo json_encode($result);
    } elseif (isset($_POST['remove_record'])) {
        // Remove attendance record
        $result = removeAttendanceRecord($conn, $_POST['remove_record']);
        echo json_encode($result);
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid request']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
}
?>