<?php
include_once __DIR__ . '/../../classes/logout_admin.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout - Admin</title>
    <link rel="stylesheet" href="../../assets/css/login.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <div class="logo-icon">🚪</div>
                <h1>Logout</h1>
                <p>Are you sure you want to logout?</p>
            </div>

            <div id="message-container"></div>

            <div class="logout-actions">
                <button id="logout-btn" class="login-btn danger">Yes, Logout</button>
                <a href="portal.php" class="btn btn-secondary">Cancel</a>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            $('#logout-btn').on('click', function() {
                $(this).prop('disabled', true).text('Logging out...');
                
                $.ajax({
                    type: 'POST',
                    url: '',
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            window.location.href = response.redirect;
                        }
                    },
                    error: function() {
                        $('#message-container').html('<div class="message error">An error occurred. Please try again.</div>');
                        $('#logout-btn').prop('disabled', false).text('Yes, Logout');
                    }
                });
            });
        });
    </script>
</body>
</html>
