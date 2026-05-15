<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Attendance Tracking System - Metro Bais Department</title>
  <!-- Tailwind CSS with DaisyUI -->
  <script src="https://cdn.tailwindcss.com"></script>
 
  
</head>
<body class="bg-[url('assets/css/pic2.jpg')] bg-cover bg-center min-h-screen flex items-center justify-center p-4">  
 <div class="w-full max-w-3xl bg-white bg-opacity-80 backdrop-blur-md rounded-3xl shadow-xl p-12 md:p-16">
    <div class="text-center mb-8">
      <h1 class="text-4xl font-bold mb-2">📊 Attendance Tracking System</h1>
      <p class="text-xl font-semibold text-white-600"><strong>Metro Bais Department</strong></p>
    </div>

    <div class="divider my-8"></div>

    <p class="text-gray-600 mb-8 text-center text-lg">Select your role to proceed:</p>

    <div class="flex flex-col md:flex-row gap-6 justify-center">
      <a href="src/employee.php" class="btn btn-primary flex-1 min-w-[200px] p-8 rounded-xl shadow-lg hover:scale-105 transform transition duration-300 bg-gradient-to-tr from-purple-500 to-pink-500 text-white font-semibold text-center">
        <div class="text-5xl mb-4">👤</div>
        <div>Employee Time In/Out</div>
      </a>
      <a href="public/admin/login.php" class="btn btn-accent flex-1 min-w-[200px] p-8 rounded-xl shadow-lg hover:scale-105 transform transition duration-300 bg-gradient-to-tr from-purple-500 to-pink-500 text-white font-semibold text-center">
        <div class="text-5xl mb-4">👨‍💼</div>
        <div>Admin Panel</div>
      </a>
    </div>
  </div>
</body>
</html>