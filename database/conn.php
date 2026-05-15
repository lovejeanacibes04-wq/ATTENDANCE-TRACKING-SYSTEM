<?php
// Set Philippine Timezone (UTC+8)
date_default_timezone_set('Asia/Manila');

// Database Connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "attendance_system";

// Create connection
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database if not exists
$sql = "CREATE DATABASE IF NOT EXISTS " . $database;
if ($conn->query($sql) === TRUE) {
    // Database created or already exists
}

// Select the database
$conn->select_db($database);

// Set database timezone to Philippine Time
$conn->query("SET time_zone = '+08:00'");

// Create employees table
$employees_table = "CREATE TABLE IF NOT EXISTS employees (
    employee_id INT AUTO_INCREMENT PRIMARY KEY,
    id_number VARCHAR(50) UNIQUE NOT NULL,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    position VARCHAR(100) NOT NULL,
    department VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    phone VARCHAR(20),
    profile_picture VARCHAR(255) DEFAULT 'default-avatar.svg',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($employees_table) === TRUE) {
    // Table created or already exists
    // Add profile_picture column if it doesn't exist
    $alter_table = "ALTER TABLE employees ADD COLUMN IF NOT EXISTS profile_picture VARCHAR(255) DEFAULT 'default-avatar.svg'";
    $conn->query($alter_table);
}

// Create attendance table
$attendance_table = "CREATE TABLE IF NOT EXISTS attendance (
    attendance_id INT AUTO_INCREMENT PRIMARY KEY,
    employee_id INT NOT NULL,
    id_number VARCHAR(50) NOT NULL,
    date_attendance DATE NOT NULL,
    time_in TIME,
    time_out TIME,
    status VARCHAR(20) DEFAULT 'ABSENT',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (employee_id) REFERENCES employees(employee_id),
    UNIQUE KEY unique_daily_attendance (employee_id, date_attendance)
)";

if ($conn->query($attendance_table) === TRUE) {
    // Table created or already exists
}

?>
