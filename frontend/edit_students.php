**edit_students.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Get student ID from URL
$id = $_GET['id'];

// Fetch existing record details via GET
$student = json_decode(file_get_contents('../backend/students.php?id=' . $id), true);

// Check if record exists
if (empty($student)) {
    echo 'Record not found!';
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mx-auto p-4">
        <h1 class="text-3xl font-bold mb-4">Edit Student</h1>
        <form id="edit-student-form" class="bg-white p-4 rounded shadow-md">
            <div class="mb-4">
                <label for="name" class="block text-gray-700 text-sm font-bold mb-2">Name:</label>
                <input type="text" id="name" name="name" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" value="<?php echo $student['name']; ?>">
            </div>
            <div class="mb-4">
                <label for="email" class="block text-gray-700 text-sm font-bold mb-2">Email:</label>
                <input type="email" id="email" name="email" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" value="<?php echo $student['email']; ?>">
            </div>
            <div class="mb-4">
                <label for="phone" class="block text-gray-700 text-sm font-bold mb-2">Phone:</label>
                <input type="tel" id="phone" name="phone" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" value="<?php echo $student['phone']; ?>">
            </div>
            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded">Update Student</button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#edit-student-form').submit(function(e) {
                e.preventDefault();
                $.ajax({
                    type: 'PUT',
                    url: '../backend/students.php',
                    data: $(this).serialize() + '&id=' + <?php echo $id; ?>,
                    success: function(response) {
                        window.location.href = 'list_<?php echo $_SESSION['mod_slug']; ?>.php';
                    }
                });
            });
        });
    </script>
</body>
</html>


**students.php (backend)**

<?php
// Check if ID is set
if (!isset($_GET['id'])) {
    echo json_encode(array());
    exit;
}

// Connect to database
$conn = new mysqli('localhost', 'username', 'password', 'database');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get student ID
$id = $_GET['id'];

// SQL query to fetch student record
$sql = "SELECT * FROM students WHERE id = '$id'";

// Execute query
$result = $conn->query($sql);

// Check if record exists
if ($result->num_rows > 0) {
    // Fetch record
    $student = $result->fetch_assoc();
    echo json_encode($student);
} else {
    echo json_encode(array());
}

// Close connection
$conn->close();
?>


**students.php (backend) - Update student record**

<?php
// Check if ID is set
if (!isset($_GET['id'])) {
    echo json_encode(array());
    exit;
}

// Check if data is set
if (!isset($_POST['name']) || !isset($_POST['email']) || !isset($_POST['phone'])) {
    echo json_encode(array());
    exit;
}

// Connect to database
$conn = new mysqli('localhost', 'username', 'password', 'database');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get student ID
$id = $_GET['id'];

// SQL query to update student record
$sql = "UPDATE students SET name = '".$_POST['name']."', email = '".$_POST['email']."', phone = '".$_POST['phone']."' WHERE id = '$id'";

// Execute query
if ($conn->query($sql) === TRUE) {
    echo json_encode(array('success' => true));
} else {
    echo json_encode(array('success' => false));
}

// Close connection
$conn->close();
?>