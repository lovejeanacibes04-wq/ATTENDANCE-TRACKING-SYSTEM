<?php
// Script to mark absent employees for today. Run daily at 20:00 (8:00 PM) via scheduler.
require_once __DIR__ . '/../database/conn.php';
require_once __DIR__ . '/../model/AttendanceHelper.php';

$result = markAbsentForToday($conn);

if (php_sapi_name() === 'cli') {
    // CLI output
    if ($result['success']) {
        echo $result['message'] . PHP_EOL;
        exit(0);
    } else {
        fwrite(STDERR, $result['message'] . PHP_EOL);
        exit(1);
    }
} else {
    // Web output
    header('Content-Type: application/json');
    echo json_encode($result);
}

?>