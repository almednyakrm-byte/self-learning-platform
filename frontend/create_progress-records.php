**create_progress-records.php**

<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Include database connection
require_once '../config/db.php';

// Get module slug
$mod_slug = 'progress-records';

// Get form data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = $_POST;

    // Validate form data
    $errors = [];

    if (empty($data['title'])) {
        $errors[] = 'Title is required';
    }

    if (empty($data['description'])) {
        $errors[] = 'Description is required';
    }

    if (empty($data['progress'])) {
        $errors[] = 'Progress is required';
    }

    if (empty($errors)) {
        // Insert data into database
        $sql = "INSERT INTO progress_records (title, description, progress) VALUES (?, ?, ?)";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param('sss', $data['title'], $data['description'], $data['progress']);
        $stmt->execute();

        // Redirect back to list page
        header('Location: list_' . $mod_slug . '.php');
        exit;
    }
}

// Include header
require_once '../includes/header.php';

// Include form
?>

<div class="container mx-auto p-4">
    <h1 class="text-3xl font-bold mb-4">Create Progress Record</h1>

    <form id="create-form" class="bg-white rounded shadow-md p-4">
        <div class="mb-4">
            <label for="title" class="block text-gray-700 text-sm font-bold mb-2">Title:</label>
            <input type="text" id="title" name="title" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="Enter title">
        </div>

        <div class="mb-4">
            <label for="description" class="block text-gray-700 text-sm font-bold mb-2">Description:</label>
            <textarea id="description" name="description" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="Enter description"></textarea>
        </div>

        <div class="mb-4">
            <label for="progress" class="block text-gray-700 text-sm font-bold mb-2">Progress:</label>
            <input type="text" id="progress" name="progress" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="Enter progress">
        </div>

        <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded">Create</button>
    </form>
</div>

<?php
// Include footer
require_once '../includes/footer.php';
?>


**create_progress-records.js**
javascript
$(document).ready(function() {
    $('#create-form').submit(function(e) {
        e.preventDefault();

        var formData = $(this).serialize();

        $.ajax({
            type: 'POST',
            url: '../backend/progress-records.php',
            data: formData,
            success: function(response) {
                if (response === 'success') {
                    window.location.href = 'list_' + 'progress-records' + '.php';
                } else {
                    alert('Error creating progress record');
                }
            },
            error: function(xhr, status, error) {
                alert('Error creating progress record');
            }
        });
    });
});


**progress-records.php (backend)**

<?php
// Include database connection
require_once '../config/db.php';

// Get form data
$data = $_POST;

// Insert data into database
$sql = "INSERT INTO progress_records (title, description, progress) VALUES (?, ?, ?)";
$stmt = $mysqli->prepare($sql);
$stmt->bind_param('sss', $data['title'], $data['description'], $data['progress']);
$stmt->execute();

// Redirect back to list page
header('Location: list_progress-records.php');
exit;
?>