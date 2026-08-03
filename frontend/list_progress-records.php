**list_progress-records.php**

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
    <title>Progress Records</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f7f7f7;
        }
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
                <p class="text-lg font-bold mr-4">Welcome, <?php echo $_SESSION['username']; ?></p>
                <a href="logout.php" class="text-lg font-bold text-red-600 hover:text-red-800">Logout</a>
            </div>
        </nav>
    </header>
    <main class="max-w-7xl mx-auto p-4">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-3xl font-bold">Progress Records</h1>
            <a href="create_progress-records.php" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded">Add New Item</a>
        </div>
        <div class="flex justify-between items-center mb-4">
            <input type="search" id="search" class="w-full p-2 pl-10 text-sm text-gray-700 bg-gray-100 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600" placeholder="Search...">
            <button id="search-btn" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">Search</button>
        </div>
        <table class="w-full border-collapse border border-gray-300">
            <thead>
                <tr>
                    <th class="border border-gray-300 px-4 py-2">ID</th>
                    <th class="border border-gray-300 px-4 py-2">Name</th>
                    <th class="border border-gray-300 px-4 py-2">Actions</th>
                </tr>
            </thead>
            <tbody id="records-table">
                <!-- Records will be loaded here -->
            </tbody>
        </table>
    </main>

    <script>
        const searchInput = document.getElementById('search');
        const searchBtn = document.getElementById('search-btn');
        const recordsTable = document.getElementById('records-table');

        searchBtn.addEventListener('click', () => {
            const searchQuery = searchInput.value.trim();
            fetch('../backend/progress-records.php?search=' + searchQuery)
                .then(response => response.json())
                .then(data => {
                    recordsTable.innerHTML = '';
                    data.forEach(record => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td class="border border-gray-300 px-4 py-2">${record.id}</td>
                            <td class="border border-gray-300 px-4 py-2">${record.name}</td>
                            <td class="border border-gray-300 px-4 py-2">
                                <a href="edit_progress-records.php?id=${record.id}" class="text-emerald-600 hover:text-emerald-800">Edit</a>
                                <button class="text-red-600 hover:text-red-800" onclick="deleteRecord(${record.id})">Delete</button>
                            </td>
                        `;
                        recordsTable.appendChild(row);
                    });
                })
                .catch(error => console.error(error));
        });

        function deleteRecord(id) {
            if (confirm('Are you sure you want to delete this record?')) {
                fetch('../backend/progress-records.php', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ id: id })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Record deleted successfully!');
                        location.reload();
                    } else {
                        alert('Error deleting record!');
                    }
                })
                .catch(error => console.error(error));
            }
        }

        fetch('../backend/progress-records.php')
            .then(response => response.json())
            .then(data => {
                data.forEach(record => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td class="border border-gray-300 px-4 py-2">${record.id}</td>
                        <td class="border border-gray-300 px-4 py-2">${record.name}</td>
                        <td class="border border-gray-300 px-4 py-2">
                            <a href="edit_progress-records.php?id=${record.id}" class="text-emerald-600 hover:text-emerald-800">Edit</a>
                            <button class="text-red-600 hover:text-red-800" onclick="deleteRecord(${record.id})">Delete</button>
                        </td>
                    `;
                    recordsTable.appendChild(row);
                });
            })
            .catch(error => console.error(error));
    </script>
</body>
</html>

**backend/progress-records.php**

<?php
// Assuming you have a database connection established
require_once 'db.php';

if (isset($_GET['search'])) {
    $searchQuery = $_GET['search'];
    $records = $db->query("SELECT * FROM progress_records WHERE name LIKE '%$searchQuery%'");
} else {
    $records = $db->query("SELECT * FROM progress_records");
}

$data = array();
while ($record = $records->fetch_assoc()) {
    $data[] = $record;
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $db->query("DELETE FROM progress_records WHERE id = '$id'");
    echo json_encode(array('success' => true));
} else {
    echo json_encode($data);
}
?>