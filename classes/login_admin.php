<?php
session_start();

// Check if already logged in
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: index.php');
    exit;
}

$message = '';
$message_type = '';

// Default admin credentials (you can change these)
$ADMIN_EMAIL = 'admin@metro.com';
$ADMIN_PASSWORD = 'Admin123!'; // Change this in production!

if (isset($_POST['signin'])) {
    $email = isset($_POST['email']) ? $_POST['email'] : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    if ($email === '' && $password === '') {
        $message = 'Email and Password is empty!';
        $message_type = 'error';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Email is not valid!';
        $message_type = 'error';
    } elseif ($email === '') {
        $message = 'Email is empty!';
        $message_type = 'error';
    } elseif ($password === '') {
        $message = 'Password is empty!';
        $message_type = 'error';
    } elseif (strlen($password) < 8 || !preg_match('/[A-Z]/', $password) || !preg_match('/[0-9]/', $password)) {
        $message = 'Password must be at least 8 characters long, include at least one uppercase letter and one number.';
        $message_type = 'error';
    } elseif ($email === $ADMIN_EMAIL && $password === $ADMIN_PASSWORD) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = $email;
        $_SESSION['login_time'] = date('Y-m-d H:i:s');

        if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'redirect' => 'portal.php']);
            exit;
        } else {
            header('Location: portal.php');
            exit;
        }
    } else {
        $message = 'Invalid email or password';
        $message_type = 'error';
    }

    if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => $message]);
        exit;
    }
}
?>