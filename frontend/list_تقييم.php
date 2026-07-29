**list_تقييم.php**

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
    <title>تقييم</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f7f7f7;
        }
        .header {
            background-color: #fff;
            padding: 1rem;
            border-bottom: 1px solid #ddd;
        }
        .header .logo {
            font-size: 1.5rem;
            font-weight: bold;
            color: #666;
        }
        .header .nav-links {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            align-items: center;
        }
        .header .nav-links li {
            margin-right: 20px;
        }
        .header .nav-links a {
            color: #666;
            text-decoration: none;
        }
        .header .nav-links a:hover {
            color: #333;
        }
        .table {
            border-collapse: collapse;
            width: 100%;
        }
        .table th, .table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        .table th {
            background-color: #f0f0f0;
        }
        .actions {
            display: flex;
            justify-content: space-between;
        }
        .actions .edit {
            background-color: #fff;
            border: none;
            padding: 10px 20px;
            font-size: 1rem;
            cursor: pointer;
        }
        .actions .edit:hover {
            background-color: #f0f0f0;
        }
        .actions .delete {
            background-color: #fff;
            border: none;
            padding: 10px 20px;
            font-size: 1rem;
            cursor: pointer;
            color: #666;
        }
        .actions .delete:hover {
            background-color: #f0f0f0;
            color: #333;
        }
        .search {
            width: 30%;
            padding: 10px;
            font-size: 1rem;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="logo">تقييم</div>
        <ul class="nav-links">
            <li><a href="index.php">الصفحة الرئيسية</a></li>
            <li><a href="#">حسناً <?= $_SESSION['username'] ?></a></li>
            <li><a href="logout.php">تسجيل خروج</a></li>
        </ul>
    </header>
    <main>
        <div class="container mx-auto p-4">
            <h1 class="text-3xl font-bold mb-4">قائمة تقييم</h1>
            <button class="bg-rose-500 hover:bg-rose-700 text-white font-bold py-2 px-4 rounded mb-4" onclick="location.href='create_تقييم.php'">إضافة جديد</button>
            <div class="search">
                <input type="search" id="search" placeholder="بحث...">
                <button class="bg-pink-600 hover:bg-pink-800 text-white font-bold py-2 px-4 rounded" onclick="searchRecords()">بحث</button>
            </div>
            <table class="table">
                <thead>
                    <tr>
                        <th>اسم</th>
                        <th>وصف</th>
                        <th>تاريخ</th>
                        <th>إجراءات</th>
                    </tr>
                </thead>
                <tbody id="records">
                    <?php
                    // Fetch records from backend
                    $records = json_decode(file_get_contents('../backend/تقييم.php'), true);
                    foreach ($records as $record) {
                        echo '<tr>';
                        echo '<td>' . $record['name'] . '</td>';
                        echo '<td>' . $record['description'] . '</td>';
                        echo '<td>' . $record['date'] . '</td>';
                        echo '<td class="actions">';
                        echo '<button class="edit" onclick="location.href=\'edit_تقييم.php?id=' . $record['id'] . '\'">تعديل</button>';
                        echo '<button class="delete" onclick="deleteRecord(' . $record['id'] . ')">حذف</button>';
                        echo '</td>';
                        echo '</tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </main>
    <script>
        function searchRecords() {
            const search = document.getElementById('search').value;
            fetch('../backend/تقييم.php?search=' + search)
                .then(response => response.json())
                .then(data => {
                    const records = document.getElementById('records');
                    records.innerHTML = '';
                    data.forEach(record => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td>${record.name}</td>
                            <td>${record.description}</td>
                            <td>${record.date}</td>
                            <td class="actions">
                                <button class="edit" onclick="location.href='edit_تقييم.php?id=${record.id}'">تعديل</button>
                                <button class="delete" onclick="deleteRecord(${record.id})">حذف</button>
                            </td>
                        `;
                        records.appendChild(row);
                    });
                });
        }

        function deleteRecord(id) {
            if (confirm('هل تريد حذف هذا السجل؟')) {
                fetch('../backend/تقييم.php', {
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
                        window.location.reload();
                    } else {
                        alert('حدث خطأ أثناء الحذف');
                    }
                });
            }
        }
    </script>
</body>
</html>

**backend/تقييم.php**

<?php
// Fetch records from database
$records = array();
// Replace with your database connection and query
$records = array(
    array('id' => 1, 'name' => 'سجل 1', 'description' => 'وصف سجل 1', 'date' => '2022-01-01'),
    array('id' => 2, 'name' => 'سجل 2', 'description' => 'وصف سجل 2', 'date' => '2022-01-15'),
    array('id' => 3, 'name' => 'سجل 3', 'description' => 'وصف سجل 3', 'date' => '2022-02-01')
);
// Return records as JSON
header('Content-Type: application/json');
echo json_encode($records);

Note: This is a basic example and you should replace the backend code with your actual database connection and query. Also, this code does not handle errors and security issues, you should add proper error handling and security measures in your production code.