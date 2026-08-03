<?php
session_start();

// Check if user is authenticated
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>منصة التعلم الذاتي لتعليم اللغات</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .glassmorphism {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 10px;
            padding: 20px;
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto p-4">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-3xl font-bold text-emerald-600">منصة التعلم الذاتي لتعليم اللغات</h1>
            <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل الخروج</button>
        </div>
        <div class="glassmorphism bg-white p-4 rounded-lg shadow-md">
            <h2 class="text-2xl font-bold text-emerald-600 mb-4">معلومات عامة</h2>
            <div class="flex flex-wrap justify-center mb-4">
                <div class="w-full md:w-1/3 xl:w-1/3 p-6">
                    <div class="bg-white rounded-lg shadow-md p-4">
                        <h3 class="text-lg font-bold text-emerald-600 mb-2">عدد الطلاب</h3>
                        <p id="students-count" class="text-lg text-gray-600"></p>
                    </div>
                </div>
                <div class="w-full md:w-1/3 xl:w-1/3 p-6">
                    <div class="bg-white rounded-lg shadow-md p-4">
                        <h3 class="text-lg font-bold text-emerald-600 mb-2">عدد المعلمين</h3>
                        <p id="teachers-count" class="text-lg text-gray-600"></p>
                    </div>
                </div>
                <div class="w-full md:w-1/3 xl:w-1/3 p-6">
                    <div class="bg-white rounded-lg shadow-md p-4">
                        <h3 class="text-lg font-bold text-emerald-600 mb-2">عدد الدورات</h3>
                        <p id="courses-count" class="text-lg text-gray-600"></p>
                    </div>
                </div>
            </div>
            <div class="flex justify-between items-center mb-4">
                <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='students.php'">إدارة الطلاب</button>
                <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='teachers.php'">إدارة المعلمين</button>
                <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='courses.php'">إدارة الدورات</button>
                <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='progress_records.php'">إدارة سجلات التقدم</button>
            </div>
        </div>
    </div>

    <script>
        fetch('/api/stats')
            .then(response => response.json())
            .then(data => {
                document.getElementById('students-count').textContent = data.students_count;
                document.getElementById('teachers-count').textContent = data.teachers_count;
                document.getElementById('courses-count').textContent = data.courses_count;
            })
            .catch(error => console.error(error));
    </script>
</body>
</html>


This code uses Tailwind CSS for styling and includes a session check to redirect to the login page if the user is not authenticated. The dashboard layout includes a welcome message, logout button, overview stats grid, and quick links to manage modules. The stats are fetched dynamically via a JavaScript API call from the backend files.

Note: You'll need to replace `/api/stats` with the actual API endpoint that returns the stats data. Also, make sure to create the necessary backend files to handle the API requests and return the stats data in JSON format.