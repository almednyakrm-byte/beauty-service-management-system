**create_تقييم.php**

<?php
// Session validation
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Include header and navigation
include 'header.php';
include 'navigation.php';
?>

<div class="container mx-auto p-4 pt-6">
    <div class="bg-white rounded-lg shadow-md p-4">
        <h2 class="text-lg font-bold text-rose-500 mb-4">إضافة تقييم جديد</h2>
        <form id="create-form" class="space-y-4">
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">اسم التقييم</label>
                <input type="text" id="name" name="name" class="block w-full p-2 pl-10 text-sm text-gray-700 bg-gray-50 rounded-lg border border-gray-300 focus:ring-rose-500 focus:border-rose-500" required>
            </div>
            <div>
                <label for="description" class="block text-sm font-medium text-gray-700">وصف التقييم</label>
                <textarea id="description" name="description" class="block w-full p-2 pl-10 text-sm text-gray-700 bg-gray-50 rounded-lg border border-gray-300 focus:ring-rose-500 focus:border-rose-500" required></textarea>
            </div>
            <div>
                <label for="rating" class="block text-sm font-medium text-gray-700">درجة التقييم</label>
                <input type="number" id="rating" name="rating" class="block w-full p-2 pl-10 text-sm text-gray-700 bg-gray-50 rounded-lg border border-gray-300 focus:ring-rose-500 focus:border-rose-500" required>
            </div>
            <button type="submit" class="bg-rose-500 hover:bg-rose-600 text-white font-bold py-2 px-4 rounded-lg">حفظ</button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script>
    $(document).ready(function() {
        $('#create-form').submit(function(e) {
            e.preventDefault();
            var formData = $(this).serialize();
            $.ajax({
                type: 'POST',
                url: '../backend/تقييم.php',
                data: formData,
                success: function(response) {
                    if (response == 'success') {
                        window.location.href = 'list_تقييم.php';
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


**تقييم.php (backend)**

<?php
// Include database connection
include 'db.php';

// Check if form data is submitted
if (isset($_POST['name']) && isset($_POST['description']) && isset($_POST['rating'])) {
    // Insert data into database
    $name = $_POST['name'];
    $description = $_POST['description'];
    $rating = $_POST['rating'];
    $sql = "INSERT INTO تقييم (name, description, rating) VALUES ('$name', '$description', '$rating')";
    if (mysqli_query($conn, $sql)) {
        echo 'success';
    } else {
        echo 'Error: ' . mysqli_error($conn);
    }
    mysqli_close($conn);
} else {
    echo 'Error: No data submitted';
}
?>