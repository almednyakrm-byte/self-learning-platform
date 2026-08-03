**edit_teachers.php**

<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Get teacher ID from URL
$id = $_GET['id'];

// Fetch existing teacher record
$teachers = file_get_contents('../backend/teachers.php?id=' . $id);
$teacher = json_decode($teachers, true);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Teacher</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="max-w-md mx-auto p-4 bg-white rounded-md shadow-md">
        <h2 class="text-lg font-bold text-emerald-600 mb-4">Edit Teacher</h2>
        <form id="edit-teacher-form">
            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-gray-700">Name:</label>
                <input type="text" id="name" name="name" class="block w-full p-2 mt-1 border-gray-300 rounded-md shadow-sm" value="<?= $teacher['name'] ?>">
            </div>
            <div class="mb-4">
                <label for="email" class="block text-sm font-medium text-gray-700">Email:</label>
                <input type="email" id="email" name="email" class="block w-full p-2 mt-1 border-gray-300 rounded-md shadow-sm" value="<?= $teacher['email'] ?>">
            </div>
            <div class="mb-4">
                <label for="phone" class="block text-sm font-medium text-gray-700">Phone:</label>
                <input type="tel" id="phone" name="phone" class="block w-full p-2 mt-1 border-gray-300 rounded-md shadow-sm" value="<?= $teacher['phone'] ?>">
            </div>
            <button type="submit" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">Save Changes</button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#edit-teacher-form').submit(function(e) {
                e.preventDefault();
                var formData = $(this).serialize();
                $.ajax({
                    type: 'PUT',
                    url: '../backend/teachers.php',
                    data: formData,
                    success: function(response) {
                        if (response.success) {
                            window.location.href = 'list_teachers.php';
                        } else {
                            alert('Error updating teacher record');
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>


**teachers.php (backend)**

<?php
// Check if teacher ID is provided
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    // Fetch teacher record from database
    $teacher = get_teacher($id);
    echo json_encode($teacher);
} else {
    // Return error if teacher ID is not provided
    echo json_encode(['error' => 'Teacher ID not provided']);
}

function get_teacher($id) {
    // Replace with your database connection and query
    $db = new PDO('mysql:host=localhost;dbname=your_database', 'your_username', 'your_password');
    $stmt = $db->prepare('SELECT * FROM teachers WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $teacher = $stmt->fetch();
    return $teacher;
}


**Note:** Replace `your_database`, `your_username`, and `your_password` with your actual database credentials. Also, make sure to update the `get_teacher` function to match your database schema and query.