<?php
// Auto logout when visiting home page
session_start();
session_destroy();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Tracking System - Metro Bais Department</title>
    <link rel="stylesheet" href="src/assets/css/index.css">
</head>
<body>
    <?php include 'includes/home.php'; ?>
</body>
</html>
