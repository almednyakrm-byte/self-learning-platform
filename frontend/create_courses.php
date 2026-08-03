**create_courses.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Include header and navigation
require_once 'header.php';
?>

<div class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-12 2xl:p-12">
    <div class="flex flex-col items-center justify-center">
        <h1 class="text-3xl font-bold text-emerald-600 mb-4">Create New Course</h1>
        <form id="create-course-form" class="w-full max-w-md bg-white rounded-lg shadow-md p-8">
            <div class="mb-4">
                <label for="course_name" class="block text-sm font-medium text-gray-700">Course Name</label>
                <input type="text" id="course_name" name="course_name" class="block w-full p-2 text-sm text-gray-700 border-gray-300 rounded-lg focus:ring-teal-500 focus:border-teal-500" required>
            </div>
            <div class="mb-4">
                <label for="course_description" class="block text-sm font-medium text-gray-700">Course Description</label>
                <textarea id="course_description" name="course_description" class="block w-full p-2 text-sm text-gray-700 border-gray-300 rounded-lg focus:ring-teal-500 focus:border-teal-500" required></textarea>
            </div>
            <div class="mb-4">
                <label for="course_price" class="block text-sm font-medium text-gray-700">Course Price</label>
                <input type="number" id="course_price" name="course_price" class="block w-full p-2 text-sm text-gray-700 border-gray-300 rounded-lg focus:ring-teal-500 focus:border-teal-500" required>
            </div>
            <div class="mb-4">
                <label for="course_duration" class="block text-sm font-medium text-gray-700">Course Duration</label>
                <input type="text" id="course_duration" name="course_duration" class="block w-full p-2 text-sm text-gray-700 border-gray-300 rounded-lg focus:ring-teal-500 focus:border-teal-500" required>
            </div>
            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded-lg">Create Course</button>
        </form>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#create-course-form').submit(function(e) {
            e.preventDefault();
            var formData = $(this).serialize();
            $.ajax({
                type: 'POST',
                url: '../backend/courses.php',
                data: formData,
                success: function(response) {
                    if (response === 'success') {
                        window.location.href = 'list_courses.php';
                    } else {
                        alert('Error creating course');
                    }
                }
            });
        });
    });
</script>

<?php
// Include footer
require_once 'footer.php';
?>


**courses.php (backend)**

<?php
// Include database connection
require_once 'db.php';

// Check if form data is submitted
if (isset($_POST['course_name']) && isset($_POST['course_description']) && isset($_POST['course_price']) && isset($_POST['course_duration'])) {
    $course_name = $_POST['course_name'];
    $course_description = $_POST['course_description'];
    $course_price = $_POST['course_price'];
    $course_duration = $_POST['course_duration'];

    // Insert data into database
    $query = "INSERT INTO courses (course_name, course_description, course_price, course_duration) VALUES ('$course_name', '$course_description', '$course_price', '$course_duration')";
    $result = mysqli_query($conn, $query);

    if ($result) {
        echo 'success';
    } else {
        echo 'Error creating course';
    }
}
?>


Note: This code assumes that you have a `db.php` file that connects to your database and a `header.php` and `footer.php` file that includes the HTML header and footer respectively. Also, make sure to replace `../backend/courses.php` with the actual path to your backend script.