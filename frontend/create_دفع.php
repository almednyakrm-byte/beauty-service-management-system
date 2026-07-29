**create_دفع.php**

<?php
// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Include header and navigation
require_once 'header.php';

// Include form validation library
require_once 'form_validation.php';

// Define form validation rules
$validation_rules = array(
    'name' => 'required',
    'amount' => 'required|numeric',
    'date' => 'required|date',
    'description' => 'required'
);

// Validate form data
if (validate_form($validation_rules)) {
    // Process form data
    $name = $_POST['name'];
    $amount = $_POST['amount'];
    $date = $_POST['date'];
    $description = $_POST['description'];

    // Insert new record into database
    $query = "INSERT INTO دفع (name, amount, date, description) VALUES ('$name', '$amount', '$date', '$description')";
    $result = mysqli_query($conn, $query);

    if ($result) {
        // Redirect back to list page
        header('Location: list_دفع.php');
        exit;
    } else {
        // Display error message
        echo '<div class="bg-red-500 text-white p-4 mb-4 rounded-lg text-center">Error: Unable to create new record.</div>';
    }
}

// Include form view
require_once 'create_دفع_form.php';
?>

<script>
    $(document).ready(function() {
        // Submit form via AJAX
        $('#create_دفع_form').submit(function(event) {
            event.preventDefault();
            $.ajax({
                type: 'POST',
                url: '../backend/دفع.php',
                data: $(this).serialize(),
                success: function(response) {
                    if (response === 'success') {
                        window.location.href = 'list_دفع.php';
                    } else {
                        alert('Error: Unable to create new record.');
                    }
                }
            });
        });
    });
</script>


**create_دفع_form.php**

<div class="bg-white p-4 rounded-lg shadow-md">
    <h2 class="text-lg font-bold mb-4">Create New دفع</h2>
    <form id="create_دفع_form" method="POST">
        <div class="mb-4">
            <label for="name" class="block text-gray-700 text-sm font-bold mb-2">Name:</label>
            <input type="text" id="name" name="name" class="bg-gray-100 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-rose-500 focus:border-rose-500 block w-full p-2.5" required>
        </div>
        <div class="mb-4">
            <label for="amount" class="block text-gray-700 text-sm font-bold mb-2">Amount:</label>
            <input type="number" id="amount" name="amount" class="bg-gray-100 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-rose-500 focus:border-rose-500 block w-full p-2.5" required>
        </div>
        <div class="mb-4">
            <label for="date" class="block text-gray-700 text-sm font-bold mb-2">Date:</label>
            <input type="date" id="date" name="date" class="bg-gray-100 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-rose-500 focus:border-rose-500 block w-full p-2.5" required>
        </div>
        <div class="mb-4">
            <label for="description" class="block text-gray-700 text-sm font-bold mb-2">Description:</label>
            <textarea id="description" name="description" class="bg-gray-100 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-rose-500 focus:border-rose-500 block w-full p-2.5" required></textarea>
        </div>
        <button type="submit" class="bg-rose-500 hover:bg-rose-700 text-white font-bold py-2 px-4 rounded">Create دفع</button>
    </form>
</div>


**backend/دفع.php**

<?php
// Check if form data is submitted
if (isset($_POST['name']) && isset($_POST['amount']) && isset($_POST['date']) && isset($_POST['description'])) {
    // Insert new record into database
    $name = $_POST['name'];
    $amount = $_POST['amount'];
    $date = $_POST['date'];
    $description = $_POST['description'];

    $query = "INSERT INTO دفع (name, amount, date, description) VALUES ('$name', '$amount', '$date', '$description')";
    $result = mysqli_query($conn, $query);

    if ($result) {
        echo 'success';
    } else {
        echo 'error';
    }
}
?>