<?php
// Session check
session_start();
if (!isset($_SESSION['authenticated'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام إدارة محاضرات الجامعات</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-slate-900 text-indigo-500">
    <div class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-24">
        <div class="flex justify-between">
            <h1 class="text-3xl font-bold">مرحباً!</h1>
            <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="logout()">تسجيل الخروج</button>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mt-6">
            <div class="bg-white rounded-lg shadow-md p-4 glassmorphism-card">
                <h2 class="text-lg font-bold">إجمالي المحاضرات</h2>
                <p id="total-lectures" class="text-3xl font-bold">0</p>
            </div>
            <div class="bg-white rounded-lg shadow-md p-4 glassmorphism-card">
                <h2 class="text-lg font-bold">إجمالي الطلاب</h2>
                <p id="total-students" class="text-3xl font-bold">0</p>
            </div>
            <div class="bg-white rounded-lg shadow-md p-4 glassmorphism-card">
                <h2 class="text-lg font-bold">إجمالي الأساتذة</h2>
                <p id="total-teachers" class="text-3xl font-bold">0</p>
            </div>
            <div class="bg-white rounded-lg shadow-md p-4 glassmorphism-card">
                <h2 class="text-lg font-bold">إجمالي الملاحظات</h2>
                <p id="total-notes" class="text-3xl font-bold">0</p>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mt-6">
            <a href="lectures.php" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">إدارة المحاضرات</a>
            <a href="students.php" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">إدارة الطلاب</a>
            <a href="teachers.php" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">إدارة الأساتذة</a>
            <a href="notes.php" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">إدارة الملاحظات</a>
        </div>
    </div>

    <script>
        // Fetch stats dynamically via Javascript API calls from the backend files
        fetch('api/stats.php')
            .then(response => response.json())
            .then(data => {
                document.getElementById('total-lectures').innerText = data.totalLectures;
                document.getElementById('total-students').innerText = data.totalStudents;
                document.getElementById('total-teachers').innerText = data.totalTeachers;
                document.getElementById('total-notes').innerText = data.totalNotes;
            });

        // Logout function
        function logout() {
            fetch('api/logout.php')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        window.location.href = 'login.php';
                    }
                });
        }
    </script>
</body>
</html>