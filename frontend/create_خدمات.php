**create_خدمات.php**

<?php
// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Include header and navigation
include 'header.php';
include 'navigation.php';
?>

<div class="container mx-auto p-4 pt-6 md:p-6 lg:px-12 xl:px-24">
    <div class="bg-white rounded-lg shadow-md p-4">
        <h2 class="text-lg font-bold text-rose-500 mb-4">إضافة خدمة جديدة</h2>
        <form id="create-service-form">
            <div class="mb-4">
                <label for="service_name" class="block text-gray-700 text-sm font-bold mb-2">اسم الخدمة</label>
                <input type="text" id="service_name" name="service_name" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="اسم الخدمة">
            </div>
            <div class="mb-4">
                <label for="service_description" class="block text-gray-700 text-sm font-bold mb-2">وصف الخدمة</label>
                <textarea id="service_description" name="service_description" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="وصف الخدمة"></textarea>
            </div>
            <div class="mb-4">
                <label for="service_price" class="block text-gray-700 text-sm font-bold mb-2">سعر الخدمة</label>
                <input type="number" id="service_price" name="service_price" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="سعر الخدمة">
            </div>
            <button type="submit" class="bg-pink-600 hover:bg-pink-700 text-white font-bold py-2 px-4 rounded">إضافة الخدمة</button>
        </form>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#create-service-form').submit(function(e) {
            e.preventDefault();
            var formData = $(this).serialize();
            $.ajax({
                type: 'POST',
                url: '../backend/خدمات.php',
                data: formData,
                success: function(response) {
                    if (response == 'success') {
                        window.location.href = 'list_خدمات.php';
                    } else {
                        alert('Error: ' + response);
                    }
                }
            });
        });
    });
</script>

<?php
// Include footer
include 'footer.php';
?>


**خدمات.php (backend)**

<?php
// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Include database connection
include 'db.php';

// Check if form data is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize input data
    $service_name = filter_var($_POST['service_name'], FILTER_SANITIZE_STRING);
    $service_description = filter_var($_POST['service_description'], FILTER_SANITIZE_STRING);
    $service_price = filter_var($_POST['service_price'], FILTER_SANITIZE_NUMBER_INT);

    // Insert data into database
    $query = "INSERT INTO services (name, description, price) VALUES ('$service_name', '$service_description', '$service_price')";
    $result = mysqli_query($conn, $query);

    // Check if data is inserted successfully
    if ($result) {
        echo 'success';
    } else {
        echo 'Error: ' . mysqli_error($conn);
    }
}
?>