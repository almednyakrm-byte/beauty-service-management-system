**create_مواعيد.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Include database connection
require_once '../backend/config.php';

// Check if form is submitted
if (isset($_POST['submit'])) {
    // Validate form data
    $name = trim($_POST['name']);
    $date = trim($_POST['date']);
    $time = trim($_POST['time']);
    $description = trim($_POST['description']);

    if (!empty($name) && !empty($date) && !empty($time) && !empty($description)) {
        // Insert data into database
        $query = "INSERT INTO مواعيد (name, date, time, description) VALUES ('$name', '$date', '$time', '$description')";
        $result = mysqli_query($conn, $query);

        if ($result) {
            // Redirect back to list_{mod_slug}.php
            header('Location: list_مواعيد.php');
            exit;
        } else {
            echo 'Error inserting data';
        }
    } else {
        echo 'Please fill in all fields';
    }
}

// Include header
require_once '../backend/header.php';

?>

<!-- Create new مواعيد form -->
<div class="max-w-md mx-auto p-4 bg-white rounded-lg shadow-md">
    <h2 class="text-lg font-bold text-pink-600 mb-4">Create New مواعيد</h2>
    <form id="create-mua'id-form" class="space-y-4" method="POST">
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
            <input type="text" id="name" name="name" class="block w-full px-4 py-2 text-gray-700 border border-gray-300 rounded-md focus:ring-pink-600 focus:border-pink-600">
        </div>
        <div>
            <label for="date" class="block text-sm font-medium text-gray-700">Date</label>
            <input type="date" id="date" name="date" class="block w-full px-4 py-2 text-gray-700 border border-gray-300 rounded-md focus:ring-pink-600 focus:border-pink-600">
        </div>
        <div>
            <label for="time" class="block text-sm font-medium text-gray-700">Time</label>
            <input type="time" id="time" name="time" class="block w-full px-4 py-2 text-gray-700 border border-gray-300 rounded-md focus:ring-pink-600 focus:border-pink-600">
        </div>
        <div>
            <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
            <textarea id="description" name="description" class="block w-full px-4 py-2 text-gray-700 border border-gray-300 rounded-md focus:ring-pink-600 focus:border-pink-600"></textarea>
        </div>
        <button type="submit" name="submit" class="w-full px-4 py-2 text-white bg-rose-500 rounded-md hover:bg-rose-600">Create</button>
    </form>
</div>

<!-- Include footer -->
<?php require_once '../backend/footer.php'; ?>

<script>
    // AJAX form submission
    document.getElementById('create-mua'id-form').addEventListener('submit', function(event) {
        event.preventDefault();
        var formData = new FormData(this);
        fetch('../backend/مواعيد.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.location.href = 'list_مواعيد.php';
            } else {
                console.error(data.error);
            }
        })
        .catch(error => console.error(error));
    });
</script>


**backend/مواعيد.php**

<?php
// Include database connection
require_once '../config.php';

// Check if form data is submitted
if (isset($_POST['name']) && isset($_POST['date']) && isset($_POST['time']) && isset($_POST['description'])) {
    // Insert data into database
    $name = trim($_POST['name']);
    $date = trim($_POST['date']);
    $time = trim($_POST['time']);
    $description = trim($_POST['description']);

    $query = "INSERT INTO مواعيد (name, date, time, description) VALUES ('$name', '$date', '$time', '$description')";
    $result = mysqli_query($conn, $query);

    if ($result) {
        echo json_encode(array('success' => true));
    } else {
        echo json_encode(array('error' => 'Error inserting data'));
    }
} else {
    echo json_encode(array('error' => 'Invalid form data'));
}