**edit_progress-records.php**

<?php
session_start();

// Validate session
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get ID from URL
$id = filter_var($_GET['id'], FILTER_SANITIZE_NUMBER_INT);

// Fetch existing record details via GET
$existingRecord = json_decode(file_get_contents('../backend/progress-records.php?id=' . $id), true);

// Check if record exists
if (empty($existingRecord)) {
    echo 'Record not found.';
    exit;
}

// Set page title and mod slug
$pageTitle = 'Edit Progress Record';
$modSlug = 'progress-records';

// Include header
include '../includes/header.php';

?>

<div class="container mx-auto p-4 pt-6 md:p-6 lg:p-8 xl:p-10 2xl:p-12">
    <div class="bg-white rounded-lg shadow-md p-4 md:p-6 lg:p-8 xl:p-10 2xl:p-12">
        <h2 class="text-lg font-bold text-emerald-600 mb-4"><?= $pageTitle ?></h2>
        <form id="edit-progress-record-form">
            <div class="mb-4">
                <label for="title" class="block text-sm font-bold text-gray-700 mb-2">Title</label>
                <input type="text" id="title" name="title" class="block w-full px-4 py-2 text-sm text-gray-700 bg-white border border-gray-300 rounded-lg focus:border-teal-500 focus:ring-teal-500" value="<?= $existingRecord['title'] ?>">
            </div>
            <div class="mb-4">
                <label for="description" class="block text-sm font-bold text-gray-700 mb-2">Description</label>
                <textarea id="description" name="description" class="block w-full px-4 py-2 text-sm text-gray-700 bg-white border border-gray-300 rounded-lg focus:border-teal-500 focus:ring-teal-500" rows="5"><?= $existingRecord['description'] ?></textarea>
            </div>
            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded-lg">Update Record</button>
        </form>
    </div>
</div>

<script>
    // Fetch existing record details via GET
    fetch('../backend/progress-records.php?id=' + <?= $id ?>)
        .then(response => response.json())
        .then(data => {
            const form = document.getElementById('edit-progress-record-form');
            form.title.value = data.title;
            form.description.value = data.description;
        })
        .catch(error => console.error(error));

    // Handle form submission
    document.getElementById('edit-progress-record-form').addEventListener('submit', event => {
        event.preventDefault();
        const formData = new FormData(event.target);
        fetch('../backend/progress-records.php', {
            method: 'PUT',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.href = 'list_' + '<?= $modSlug ?>' + '.php';
                } else {
                    console.error(data.error);
                }
            })
            .catch(error => console.error(error));
    });
</script>

<?php
// Include footer
include '../includes/footer.php';
?>


**progress-records.php (backend)**

<?php
// Validate session
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    exit;
}

// Get ID from URL
$id = filter_var($_GET['id'], FILTER_SANITIZE_NUMBER_INT);

// Fetch existing record details from database
$record = getRecord($id);

// Output record details as JSON
echo json_encode($record);

function getRecord($id) {
    // Connect to database
    $db = new PDO('dsn', 'username', 'password');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Prepare and execute query
    $stmt = $db->prepare('SELECT * FROM progress_records WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    // Fetch and return record details
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
?>


**list_progress-records.php (example)**

<?php
// Include header
include '../includes/header.php';

// Fetch records from database
$records = getRecords();

// Output records as table
echo '<table class="table-auto w-full">';
echo '<thead>';
echo '<tr>';
echo '<th class="px-4 py-2">Title</th>';
echo '<th class="px-4 py-2">Description</th>';
echo '<th class="px-4 py-2">Actions</th>';
echo '</tr>';
echo '</thead>';
echo '<tbody>';
foreach ($records as $record) {
    echo '<tr>';
    echo '<td class="px-4 py-2">' . $record['title'] . '</td>';
    echo '<td class="px-4 py-2">' . $record['description'] . '</td>';
    echo '<td class="px-4 py-2">';
    echo '<a href="edit_progress-records.php?id=' . $record['id'] . '" class="text-emerald-600 hover:text-emerald-700">Edit</a>';
    echo '</td>';
    echo '</tr>';
}
echo '</tbody>';
echo '</table>';

function getRecords() {
    // Connect to database
    $db = new PDO('dsn', 'username', 'password');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Prepare and execute query
    $stmt = $db->prepare('SELECT * FROM progress_records');
    $stmt->execute();

    // Fetch and return records
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<?php
// Include footer
include '../includes/footer.php';
?>