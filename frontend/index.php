<!-- index.php -->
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
    <title>نظام إدارة متجر خدمات تجميل</title>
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
            <h1 class="text-3xl font-bold text-rose-500">نظام إدارة متجر خدمات تجميل</h1>
            <button class="bg-pink-600 hover:bg-pink-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل خروج</button>
        </div>
        <div class="glassmorphism bg-white p-4 mb-4">
            <h2 class="text-2xl font-bold text-gray-800">مرحباً بكم في نظام إدارة متجر خدمات تجميل</h2>
        </div>
        <div class="glassmorphism bg-white p-4 mb-4">
            <h2 class="text-2xl font-bold text-gray-800">إحصائيات</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div class="bg-white p-4 rounded shadow">
                    <h3 class="text-lg font-bold text-gray-800">خدمات</h3>
                    <p id="services-count" class="text-gray-600"></p>
                </div>
                <div class="bg-white p-4 rounded shadow">
                    <h3 class="text-lg font-bold text-gray-800">مواعيد</h3>
                    <p id="appointments-count" class="text-gray-600"></p>
                </div>
                <div class="bg-white p-4 rounded shadow">
                    <h3 class="text-lg font-bold text-gray-800">دفع</h3>
                    <p id="payments-count" class="text-gray-600"></p>
                </div>
            </div>
        </div>
        <div class="glassmorphism bg-white p-4 mb-4">
            <h2 class="text-2xl font-bold text-gray-800">روابط سريعة</h2>
            <ul class="list-none">
                <li class="mb-2">
                    <a href="services.php" class="text-gray-600 hover:text-gray-800">خدمات</a>
                </li>
                <li class="mb-2">
                    <a href="appointments.php" class="text-gray-600 hover:text-gray-800">مواعيد</a>
                </li>
                <li class="mb-2">
                    <a href="payments.php" class="text-gray-600 hover:text-gray-800">دفع</a>
                </li>
                <li class="mb-2">
                    <a href="reviews.php" class="text-gray-600 hover:text-gray-800">تقييم</a>
                </li>
            </ul>
        </div>
    </div>

    <script>
        // Fetch stats dynamically via Javascript API calls from the backend files
        fetch('api/stats.php')
            .then(response => response.json())
            .then(data => {
                document.getElementById('services-count').textContent = data.services_count;
                document.getElementById('appointments-count').textContent = data.appointments_count;
                document.getElementById('payments-count').textContent = data.payments_count;
            })
            .catch(error => console.error(error));
    </script>
</body>
</html>



// api/stats.php
<?php
session_start();

// Check if user is authenticated
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Fetch stats from database
$services_count = 10; // Replace with actual database query
$appointments_count = 20; // Replace with actual database query
$payments_count = 30; // Replace with actual database query

// Return stats as JSON
header('Content-Type: application/json');
echo json_encode([
    'services_count' => $services_count,
    'appointments_count' => $appointments_count,
    'payments_count' => $payments_count,
]);
?>


This code uses PHP to check if the user is authenticated and redirects them to the login page if not. It then uses Tailwind CSS to style the dashboard with a glassmorphism effect. The stats are fetched dynamically via a JavaScript API call to the `api/stats.php` file, which returns the stats as JSON. The stats are then displayed on the dashboard using HTML and JavaScript.