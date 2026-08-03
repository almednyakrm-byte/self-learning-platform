**list_students.php**

<?php
// Session validation
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students List</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .emerald-600 {
            color: #008E77;
        }
        .teal-500 {
            color: #0097A7;
        }
    </style>
</head>
<body class="bg-gray-100">
    <header class="bg-white shadow-md p-4">
        <nav class="flex justify-between items-center">
            <a href="index.php" class="text-lg font-bold">Home</a>
            <div class="flex items-center">
                <p class="mr-2">Welcome, <?= $_SESSION['username'] ?></p>
                <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="document.location='logout.php'">Logout</button>
            </div>
        </nav>
    </header>
    <main class="container mx-auto p-4">
        <h1 class="text-3xl font-bold mb-4">Students List</h1>
        <button class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded" onclick="document.location='create_students.php'">Add New Item</button>
        <div class="flex justify-between items-center mb-4">
            <input type="search" id="search" class="w-full p-2 pl-10 text-sm text-gray-700 bg-gray-100 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600" placeholder="Search...">
            <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="searchStudents()">Search</button>
        </div>
        <table class="w-full table-auto border-collapse border border-gray-300">
            <thead>
                <tr>
                    <th class="px-4 py-2">Name</th>
                    <th class="px-4 py-2">Email</th>
                    <th class="px-4 py-2">Actions</th>
                </tr>
            </thead>
            <tbody id="students-list">
                <!-- Students list will be populated here -->
            </tbody>
        </table>
    </main>

    <script>
        // Fetch students list on page load
        fetch('../backend/students.php')
            .then(response => response.json())
            .then(data => {
                const studentsList = document.getElementById('students-list');
                data.forEach(student => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td class="px-4 py-2">${student.name}</td>
                        <td class="px-4 py-2">${student.email}</td>
                        <td class="px-4 py-2">
                            <a href="edit_students.php?id=${student.id}" class="text-blue-500 hover:text-blue-700">Edit</a>
                            <button class="ml-2 bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="deleteStudent(${student.id})">Delete</button>
                        </td>
                    `;
                    studentsList.appendChild(row);
                });
            })
            .catch(error => console.error(error));

        // Search students
        function searchStudents() {
            const searchInput = document.getElementById('search');
            const searchQuery = searchInput.value.trim();
            if (searchQuery) {
                fetch('../backend/students.php?search=' + searchQuery)
                    .then(response => response.json())
                    .then(data => {
                        const studentsList = document.getElementById('students-list');
                        studentsList.innerHTML = '';
                        data.forEach(student => {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                                <td class="px-4 py-2">${student.name}</td>
                                <td class="px-4 py-2">${student.email}</td>
                                <td class="px-4 py-2">
                                    <a href="edit_students.php?id=${student.id}" class="text-blue-500 hover:text-blue-700">Edit</a>
                                    <button class="ml-2 bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="deleteStudent(${student.id})">Delete</button>
                                </td>
                            `;
                            studentsList.appendChild(row);
                        });
                    })
                    .catch(error => console.error(error));
            } else {
                fetch('../backend/students.php')
                    .then(response => response.json())
                    .then(data => {
                        const studentsList = document.getElementById('students-list');
                        studentsList.innerHTML = '';
                        data.forEach(student => {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                                <td class="px-4 py-2">${student.name}</td>
                                <td class="px-4 py-2">${student.email}</td>
                                <td class="px-4 py-2">
                                    <a href="edit_students.php?id=${student.id}" class="text-blue-500 hover:text-blue-700">Edit</a>
                                    <button class="ml-2 bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="deleteStudent(${student.id})">Delete</button>
                                </td>
                            `;
                            studentsList.appendChild(row);
                        });
                    })
                    .catch(error => console.error(error));
            }
        }

        // Delete student
        function deleteStudent(id) {
            if (confirm('Are you sure you want to delete this student?')) {
                fetch('../backend/students.php', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ id: id })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Student deleted successfully!');
                        window.location.reload();
                    } else {
                        alert('Error deleting student!');
                    }
                })
                .catch(error => console.error(error));
            }
        }
    </script>
</body>
</html>

**students.php (backend)**

<?php
// Database connection
$conn = new mysqli('localhost', 'username', 'password', 'database');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Search query
if (isset($_GET['search'])) {
    $searchQuery = $_GET['search'];
    $sql = "SELECT * FROM students WHERE name LIKE '%$searchQuery%' OR email LIKE '%$searchQuery%'";
} else {
    $sql = "SELECT * FROM students";
}

// Execute query
$result = $conn->query($sql);

// Fetch data
$data = array();
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

// Close connection
$conn->close();

// Output data
echo json_encode($data);
?>

Note: This is a basic implementation and you should adjust the code to fit your specific needs. Also, make sure to replace the database connection credentials with your actual credentials.