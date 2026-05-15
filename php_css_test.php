<?php
header("Content-Type: text/html");
?>
<!DOCTYPE html>
<html>
<head>
    <title>PHP CSS Test</title>
    <style>
        body {
            background-color: red !important;
            color: white;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        .attendance-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <h1>PHP CSS Test</h1>
    <p>If you see a red background, PHP can serve CSS!</p>
    <div class="container">
        <div class="attendance-card">
            <h2>Card Test</h2>
        </div>
    </div>
</body>
</html>