<?php
include_once __DIR__ . '/../../classes/login_admin.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Attendance System</title>
    <link rel="stylesheet" href="../../assets/css/login.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <div class="logo-icon">🔐</div>
                <h1>Admin Login</h1>
                <p>Metro Bais Department</p>
            </div>

            <div id="message-container">
                <?php if ($message): ?>
                    <div class="message <?php echo $message_type; ?>">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php endif; ?>
            </div>

            <form id="login-form" method="POST" class="login-form">
                <input type="hidden" name="signin" value="1">

                <div class="form-group">
                    <label for="email">Email</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        placeholder="Enter email"
                        autofocus
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="password-wrapper">
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            placeholder="Enter password"
                            required
                        >
                        <button type="button" id="toggle-password" class="toggle-password" onclick="togglePasswordVisibility()">👁️</button>
                    </div>
                </div>

                <button type="submit" class="login-btn">Login</button>
            </form>

            <div class="back-link">
                <a href="../../index.php">← Back to Home</a>
            </div>
        </div>
    </div>

    <script>
        function togglePasswordVisibility() {
            var passwordInput = document.getElementById('password');
            var toggle = document.getElementById('toggle-password');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggle.textContent = '🙈';
            } else {
                passwordInput.type = 'password';
                toggle.textContent = '👁️';
            }
        }

        $(document).ready(function() {
            $('#login-form').on('submit', function(e) {
                e.preventDefault();
                
                var email = $('#email').val();
                var password = $('#password').val();
                
                $.ajax({
                    type: 'POST',
                    url: '',
                    data: { email: email, password: password, signin: 1 },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            window.location.href = response.redirect;
                        } else {
                            $('#message-container').html('<div class="message error">' + response.message + '</div>');
                        }
                    },
                    error: function() {
                        $('#message-container').html('<div class="message error">An error occurred. Please try again.</div>');
                    }
                });
            });
        });
    </script>
</body>
</html>
