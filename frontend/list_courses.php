**list_courses.php**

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
    <title>Courses</title>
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
    <div class="max-w-7xl mx-auto p-4">
        <nav class="bg-white py-2">
            <div class="container mx-auto flex justify-between items-center">
                <a href="index.php" class="text-lg font-bold">Home</a>
                <div class="flex items-center">
                    <span class="text-lg font-bold"><?= $_SESSION['username']; ?></span>
                    <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded ml-4" onclick="location.href='logout.php'">Logout</button>
                </div>
            </div>
        </nav>
        <div class="container mx-auto p-4 mt-4">
            <div class="flex justify-between items-center">
                <h2 class="text-lg font-bold">Courses</h2>
                <button class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='create_courses.php'">Add New Item</button>
            </div>
            <div class="flex justify-between items-center mt-4">
                <input type="search" class="w-full p-2 text-lg font-bold border border-gray-400 rounded" placeholder="Search courses" id="search" onkeyup="filterTable()">
                <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="searchTable()">Search</button>
            </div>
            <table class="w-full mt-4">
                <thead>
                    <tr>
                        <th class="px-4 py-2">ID</th>
                        <th class="px-4 py-2">Name</th>
                        <th class="px-4 py-2">Actions</th>
                    </tr>
                </thead>
                <tbody id="table-body">
                    <?php
                    // Fetch data from backend
                    $response = file_get_contents('../backend/courses.php');
                    $data = json_decode($response, true);
                    foreach ($data as $course) {
                        ?>
                        <tr>
                            <td class="px-4 py-2"><?= $course['id']; ?></td>
                            <td class="px-4 py-2"><?= $course['name']; ?></td>
                            <td class="px-4 py-2">
                                <a href="edit_courses.php?id=<?= $course['id']; ?>" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded mr-2">Edit</a>
                                <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="deleteCourse(<?= $course['id']; ?>)">Delete</button>
                            </td>
                        </tr>
                        <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function filterTable() {
            var input, filter, table, tr, td, i, x;
            input = document.getElementById("search");
            filter = input.value.toUpperCase();
            table = document.getElementById("table-body");
            tr = table.getElementsByTagName("tr");
            for (i = 0; i < tr.length; i++) {
                td = tr[i].getElementsByTagName("td")[1];
                if (td) {
                    x = td.textContent || td.innerText;
                    if (x.toUpperCase().indexOf(filter) > -1) {
                        tr[i].style.display = "";
                    } else {
                        tr[i].style.display = "none";
                    }
                }
            }
        }

        function searchTable() {
            var input, filter, table, tr, td, i, x;
            input = document.getElementById("search");
            filter = input.value.toUpperCase();
            table = document.getElementById("table-body");
            tr = table.getElementsByTagName("tr");
            for (i = 0; i < tr.length; i++) {
                td = tr[i].getElementsByTagName("td")[1];
                if (td) {
                    x = td.textContent || td.innerText;
                    if (x.toUpperCase().indexOf(filter) > -1) {
                        tr[i].style.display = "";
                    } else {
                        tr[i].style.display = "none";
                    }
                }
            }
        }

        function deleteCourse(id) {
            if (confirm("Are you sure you want to delete this course?")) {
                fetch('../backend/courses.php', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ id: id })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert("Course deleted successfully!");
                        location.reload();
                    } else {
                        alert("Error deleting course!");
                    }
                })
                .catch(error => console.error(error));
            }
        }
    </script>
</body>
</html>

This code includes the following features:

* Session validation to ensure the user is logged in before accessing the page.
* A premium Tailwind UI layout with a custom color palette.
* A table displaying a list of courses with actions to edit and delete each course.
* A search bar that filters the courses in real-time.
* An "Add New Item" button that links to the `create_courses.php` page.
* AJAX requests to fetch data from the backend and delete courses.
* A delete confirmation dialog box to ensure the user wants to delete the course.

Note that this code assumes you have a backend PHP script (`courses.php`) that handles the data fetching and deletion. You will need to create this script separately.