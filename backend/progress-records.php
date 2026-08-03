<?php
require_once 'db.php';

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'You must be logged in to access this resource.']);
    exit;
}

// Get the request method
$method = $_SERVER['REQUEST_METHOD'];

// Initialize the database connection
$pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASSWORD);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Handle GET requests
if ($method == 'GET') {
    // Validate and sanitize the input
    $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
    
    // Check if the user is an admin for edit/deletion operations
    if ($id && $_SESSION['user_role'] != 'admin') {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'You do not have permission to access this resource.']);
        exit;
    }

    // SQL query structure: Select all progress records or a single record by ID
    if ($id) {
        $stmt = $pdo->prepare('SELECT * FROM progress_records WHERE id = :id');
        $stmt->bindParam(':id', $id);
    } else {
        $stmt = $pdo->prepare('SELECT * FROM progress_records');
    }

    // Execute the query
    $stmt->execute();

    // Output processing: Return the progress records in JSON format
    $records = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($records);
}

// Handle POST requests
elseif ($method == 'POST') {
    // Check if the user is an admin for creation operations
    if ($_SESSION['user_role'] != 'admin') {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'You do not have permission to access this resource.']);
        exit;
    }

    // Read the input data
    $data = json_decode(file_get_contents('php://input'), true);

    // Validate and sanitize the input
    $name = filter_var($data['name'] ?? null, FILTER_SANITIZE_STRING);
    $description = filter_var($data['description'] ?? null, FILTER_SANITIZE_STRING);
    $progress = filter_var($data['progress'] ?? null, FILTER_VALIDATE_INT);

    // Check if the input data is valid
    if (!$name || !$description || !$progress) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Invalid input data.']);
        exit;
    }

    // SQL query structure: Insert a new progress record
    $stmt = $pdo->prepare('INSERT INTO progress_records (name, description, progress) VALUES (:name, :description, :progress)');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':progress', $progress);

    // Execute the query
    $stmt->execute();

    // Output processing: Return the created progress record in JSON format
    $record = $pdo->lastInsertId();
    $stmt = $pdo->prepare('SELECT * FROM progress_records WHERE id = :id');
    $stmt->bindParam(':id', $record);
    $stmt->execute();
    $record = $stmt->fetch(PDO::FETCH_ASSOC);
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode($record);
}

// Handle PUT requests
elseif ($method == 'PUT') {
    // Check if the user is an admin for edit operations
    if ($_SESSION['user_role'] != 'admin') {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'You do not have permission to access this resource.']);
        exit;
    }

    // Read the input data
    $data = json_decode(file_get_contents('php://input'), true);

    // Validate and sanitize the input
    $id = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT);
    $name = filter_var($data['name'] ?? null, FILTER_SANITIZE_STRING);
    $description = filter_var($data['description'] ?? null, FILTER_SANITIZE_STRING);
    $progress = filter_var($data['progress'] ?? null, FILTER_VALIDATE_INT);

    // Check if the input data is valid
    if (!$id || !$name || !$description || !$progress) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Invalid input data.']);
        exit;
    }

    // SQL query structure: Update a progress record
    $stmt = $pdo->prepare('UPDATE progress_records SET name = :name, description = :description, progress = :progress WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':progress', $progress);

    // Execute the query
    $stmt->execute();

    // Output processing: Return the updated progress record in JSON format
    $stmt = $pdo->prepare('SELECT * FROM progress_records WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $record = $stmt->fetch(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($record);
}

// Handle DELETE requests
elseif ($method == 'DELETE') {
    // Check if the user is an admin for deletion operations
    if ($_SESSION['user_role'] != 'admin') {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'You do not have permission to access this resource.']);
        exit;
    }

    // Read the input data
    $data = json_decode(file_get_contents('php://input'), true);

    // Validate and sanitize the input
    $id = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT);

    // Check if the input data is valid
    if (!$id) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Invalid input data.']);
        exit;
    }

    // SQL query structure: Delete a progress record
    $stmt = $pdo->prepare('DELETE FROM progress_records WHERE id = :id');
    $stmt->bindParam(':id', $id);

    // Execute the query
    $stmt->execute();

    // Output processing: Return a success message in JSON format
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Progress record deleted successfully.']);
}

// Handle invalid request methods
else {
    http_response_code(405);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Method not allowed.']);
}