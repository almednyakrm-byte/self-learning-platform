**list_teachers.php**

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
    <title>Teachers</title>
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
    <div class="container mx-auto p-4">
        <header class="bg-white shadow-md p-4 mb-4">
            <nav class="flex justify-between">
                <a href="index.php" class="text-emerald-600 hover:text-teal-500">Back to Index</a>
                <div class="flex items-center">
                    <span class="text-teal-500"><?= $_SESSION['username']; ?></span>
                    <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded ml-4" onclick="location.href='logout.php'">Logout</button>
                </div>
            </nav>
        </header>
        <div class="bg-white shadow-md p-4 mb-4">
            <h2 class="text-emerald-600 font-bold mb-2">Teachers</h2>
            <button class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded mb-4" onclick="location.href='create_teachers.php'">Add New Item</button>
            <input type="search" id="search" class="w-full p-2 mb-4" placeholder="Search...">
            <table class="w-full">
                <thead>
                    <tr>
                        <th class="px-4 py-2">Name</th>
                        <th class="px-4 py-2">Email</th>
                        <th class="px-4 py-2">Actions</th>
                    </tr>
                </thead>
                <tbody id="table-body">
                    <?php
                    // Fetch data from backend
                    $response = file_get_contents('../backend/teachers.php');
                    $data = json_decode($response, true);
                    foreach ($data as $teacher) {
                        ?>
                        <tr>
                            <td class="px-4 py-2"><?= $teacher['name']; ?></td>
                            <td class="px-4 py-2"><?= $teacher['email']; ?></td>
                            <td class="px-4 py-2">
                                <a href="edit_teachers.php?id=<?= $teacher['id']; ?>" class="text-emerald-600 hover:text-teal-500">Edit</a>
                                <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded ml-2" onclick="deleteTeacher(<?= $teacher['id']; ?>)">Delete</button>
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
        const searchInput = document.getElementById('search');
        const tableBody = document.getElementById('table-body');

        searchInput.addEventListener('input', () => {
            const searchValue = searchInput.value.toLowerCase();
            const tableRows = tableBody.children;
            for (let i = 0; i < tableRows.length; i++) {
                const row = tableRows[i];
                const nameCell = row.children[0];
                const emailCell = row.children[1];
                if (nameCell.textContent.toLowerCase().includes(searchValue) || emailCell.textContent.toLowerCase().includes(searchValue)) {
                    row.style.display = 'table-row';
                } else {
                    row.style.display = 'none';
                }
            }
        });

        async function deleteTeacher(id) {
            const response = await fetch('../backend/teachers.php', {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ id })
            });
            if (response.ok) {
                const tableRows = tableBody.children;
                for (let i = 0; i < tableRows.length; i++) {
                    const row = tableRows[i];
                    const teacherIdCell = row.children[2].children[1];
                    if (teacherIdCell.textContent === id.toString()) {
                        row.style.display = 'none';
                    }
                }
            } else {
                alert('Error deleting teacher');
            }
        }
    </script>
</body>
</html>

**backend/teachers.php**

<?php
// Fetch data from database
$data = array(
    array('id' => 1, 'name' => 'John Doe', 'email' => 'john@example.com'),
    array('id' => 2, 'name' => 'Jane Doe', 'email' => 'jane@example.com'),
    // Add more data here...
);
header('Content-Type: application/json');
echo json_encode($data);