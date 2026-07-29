**list_دفع.php**

<?php
// Session validation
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
    <title>دفع</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            direction: rtl;
        }
        .rose-500 {
            color: #e83e8c;
        }
        .pink-600 {
            color: #ff69b4;
        }
    </style>
</head>
<body>
    <div class="container mx-auto p-4">
        <div class="flex justify-between items-center mb-4">
            <a href="index.php" class="text-lg font-bold">الرئيسية</a>
            <div class="flex items-center">
                <span class="text-lg font-bold">مرحباً</span>
                <span class="text-lg font-bold"><?= $_SESSION['username'] ?></span>
                <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل الخروج</button>
            </div>
        </div>
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-3xl font-bold">قائمة دفع</h1>
            <button class="bg-rose-500 hover:bg-rose-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='create_دفع.php'">إضافة جديد</button>
        </div>
        <div class="flex justify-between items-center mb-4">
            <input type="search" id="search" class="w-full p-2 pl-10 text-sm text-gray-700 focus:outline-none focus:ring-rose-500 focus:border-rose-500" placeholder="بحث...">
            <button class="bg-pink-600 hover:bg-pink-800 text-white font-bold py-2 px-4 rounded" onclick="searchRecords()">بحث</button>
        </div>
        <table class="w-full border-collapse border border-gray-200">
            <thead>
                <tr>
                    <th class="border border-gray-200 px-4 py-2">رقم</th>
                    <th class="border border-gray-200 px-4 py-2">اسم</th>
                    <th class="border border-gray-200 px-4 py-2">فعل</th>
                </tr>
            </thead>
            <tbody id="records">
                <?php
                // Fetch records from backend
                $records = json_decode(file_get_contents('../backend/دفع.php'), true);
                foreach ($records as $record) {
                    ?>
                    <tr>
                        <td class="border border-gray-200 px-4 py-2"><?= $record['id'] ?></td>
                        <td class="border border-gray-200 px-4 py-2"><?= $record['name'] ?></td>
                        <td class="border border-gray-200 px-4 py-2">
                            <a href="edit_دفع.php?id=<?= $record['id'] ?>" class="text-blue-500 hover:text-blue-700">تعديل</a>
                            <button class="text-red-500 hover:text-red-700" onclick="deleteRecord(<?= $record['id'] ?>)">حذف</button>
                        </td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>
    </div>

    <script>
        function searchRecords() {
            const search = document.getElementById('search').value;
            fetch('../backend/دفع.php?search=' + search)
                .then(response => response.json())
                .then(data => {
                    const records = document.getElementById('records');
                    records.innerHTML = '';
                    data.forEach(record => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td class="border border-gray-200 px-4 py-2">${record.id}</td>
                            <td class="border border-gray-200 px-4 py-2">${record.name}</td>
                            <td class="border border-gray-200 px-4 py-2">
                                <a href="edit_دفع.php?id=${record.id}" class="text-blue-500 hover:text-blue-700">تعديل</a>
                                <button class="text-red-500 hover:text-red-700" onclick="deleteRecord(${record.id})">حذف</button>
                            </td>
                        `;
                        records.appendChild(row);
                    });
                });
        }

        function deleteRecord(id) {
            if (confirm('هل تريد حذف هذا السجل؟')) {
                fetch('../backend/دفع.php', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ id: id })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('تم حذف السجل بنجاح');
                        location.reload();
                    } else {
                        alert('حدث خطأ');
                    }
                });
            }
        }
    </script>
</body>
</html>

**backend/دفع.php**

<?php
// Fetch records from database
$records = array();
// Simulating data for demonstration purposes
$records[] = array('id' => 1, 'name' => 'سجل 1');
$records[] = array('id' => 2, 'name' => 'سجل 2');
$records[] = array('id' => 3, 'name' => 'سجل 3');

// Search functionality
if (isset($_GET['search'])) {
    $search = $_GET['search'];
    $records = array_filter($records, function($record) use ($search) {
        return strpos($record['name'], $search) !== false;
    });
}

// Output records in JSON format
header('Content-Type: application/json');
echo json_encode($records);

// DELETE request handler
if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'DELETE') {
    $id = json_decode(file_get_contents('php://input'), true)['id'];
    // Simulating deletion for demonstration purposes
    $records = array_filter($records, function($record) use ($id) {
        return $record['id'] !== $id;
    });
    echo json_encode(array('success' => true));
}