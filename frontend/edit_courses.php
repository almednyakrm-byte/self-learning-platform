**edit_courses.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Get course ID from URL
$id = $_GET['id'];

// Fetch course details via AJAX
$course = json_decode(file_get_contents('../backend/courses.php?id=' . $id), true);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Course</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="max-w-md mx-auto p-4 bg-white rounded-md shadow-md">
        <h2 class="text-lg font-bold text-emerald-600 mb-4">Edit Course</h2>
        <form id="edit-course-form">
            <div class="mb-4">
                <label for="title" class="block text-sm font-bold text-gray-700 mb-2">Title</label>
                <input type="text" id="title" name="title" class="block w-full p-2 border border-gray-300 rounded-md" value="<?= $course['title'] ?>">
            </div>
            <div class="mb-4">
                <label for="description" class="block text-sm font-bold text-gray-700 mb-2">Description</label>
                <textarea id="description" name="description" class="block w-full p-2 border border-gray-300 rounded-md"><?= $course['description'] ?></textarea>
            </div>
            <div class="mb-4">
                <label for="price" class="block text-sm font-bold text-gray-700 mb-2">Price</label>
                <input type="number" id="price" name="price" class="block w-full p-2 border border-gray-300 rounded-md" value="<?= $course['price'] ?>">
            </div>
            <button type="submit" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">Update Course</button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            // Populate form fields with course details
            $('#title').val('<?= $course['title'] ?>');
            $('#description').val('<?= $course['description'] ?>');
            $('#price').val('<?= $course['price'] ?>');

            // Submit form via AJAX
            $('#edit-course-form').submit(function(e) {
                e.preventDefault();
                var formData = $(this).serialize();
                $.ajax({
                    type: 'PUT',
                    url: '../backend/courses.php',
                    data: formData,
                    success: function(response) {
                        window.location.href = 'list_courses.php';
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr, status, error);
                    }
                });
            });
        });
    </script>
</body>
</html>


**courses.php (backend)**

<?php
// Check if course ID is set
if (isset($_GET['id'])) {
    // Connect to database
    $db = new PDO('mysql:host=localhost;dbname=your_database', 'your_username', 'your_password');

    // Fetch course details
    $stmt = $db->prepare('SELECT * FROM courses WHERE id = :id');
    $stmt->bindParam(':id', $_GET['id']);
    $stmt->execute();
    $course = $stmt->fetch();

    // Return course details as JSON
    echo json_encode($course);
} else {
    // Return error message
    echo json_encode(array('error' => 'Invalid course ID'));
}
?>


**courses.php (backend, update course)**

<?php
// Check if course ID and form data are set
if (isset($_GET['id']) && $_SERVER['REQUEST_METHOD'] === 'PUT') {
    // Connect to database
    $db = new PDO('mysql:host=localhost;dbname=your_database', 'your_username', 'your_password');

    // Get form data
    $title = $_POST['title'];
    $description = $_POST['description'];
    $price = $_POST['price'];

    // Update course details
    $stmt = $db->prepare('UPDATE courses SET title = :title, description = :description, price = :price WHERE id = :id');
    $stmt->bindParam(':id', $_GET['id']);
    $stmt->bindParam(':title', $title);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':price', $price);
    $stmt->execute();

    // Return success message
    echo json_encode(array('success' => 'Course updated successfully'));
} else {
    // Return error message
    echo json_encode(array('error' => 'Invalid request'));
}
?>