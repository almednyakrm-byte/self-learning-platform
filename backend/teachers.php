<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Define routes
$routes = array(
    '/teachers' => array('GET' => 'getTeachers', 'POST' => 'createTeacher'),
    '/teachers/:id' => array('GET' => 'getTeacher', 'PUT' => 'updateTeacher', 'DELETE' => 'deleteTeacher')
);

// Get route
$route = explode('/', $_SERVER['REQUEST_URI']);
array_shift($route); // Remove empty string
array_shift($route); // Remove 'teachers.php'

// Check if route exists
if (!isset($routes['/' . implode('/', $route)])) {
    http_response_code(404);
    echo json_encode(array('error' => 'Not Found'));
    exit;
}

// Get method
$method = $_SERVER['REQUEST_METHOD'];

// Check if method exists
if (!isset($routes['/' . implode('/', $route)][$method])) {
    http_response_code(405);
    echo json_encode(array('error' => 'Method Not Allowed'));
    exit;
}

// Call method
$method = $routes['/' . implode('/', $route)][$method];

// Call method
$method();

function getTeachers() {
    global $pdo;
    
    // Check if user is admin
    if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }
    
    // SQL query
    $stmt = $pdo->prepare('SELECT * FROM teachers');
    $stmt->execute();
    
    // Fetch data
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Output
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($data);
}

function createTeacher() {
    global $pdo;
    
    // Check if user is admin
    if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }
    
    // Validate input
    if (!isset($input['name']) || !isset($input['email']) || !isset($input['phone'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Bad Request'));
        exit;
    }
    
    // Sanitize input
    $name = htmlspecialchars($input['name']);
    $email = htmlspecialchars($input['email']);
    $phone = htmlspecialchars($input['phone']);
    
    // SQL query
    $stmt = $pdo->prepare('INSERT INTO teachers (name, email, phone) VALUES (:name, :email, :phone)');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':phone', $phone);
    $stmt->execute();
    
    // Output
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Teacher created successfully'));
}

function getTeacher() {
    global $pdo;
    
    // Get id
    $id = explode('/', $_SERVER['REQUEST_URI']);
    array_shift($id); // Remove empty string
    array_shift($id); // Remove 'teachers.php'
    array_shift($id); // Remove 'teachers'
    
    // Check if id exists
    if (!is_numeric($id[0])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Bad Request'));
        exit;
    }
    
    // SQL query
    $stmt = $pdo->prepare('SELECT * FROM teachers WHERE id = :id');
    $stmt->bindParam(':id', $id[0]);
    $stmt->execute();
    
    // Fetch data
    $data = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Check if data exists
    if (!$data) {
        http_response_code(404);
        echo json_encode(array('error' => 'Not Found'));
        exit;
    }
    
    // Output
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($data);
}

function updateTeacher() {
    global $pdo;
    
    // Get id
    $id = explode('/', $_SERVER['REQUEST_URI']);
    array_shift($id); // Remove empty string
    array_shift($id); // Remove 'teachers.php'
    array_shift($id); // Remove 'teachers'
    
    // Check if id exists
    if (!is_numeric($id[0])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Bad Request'));
        exit;
    }
    
    // Check if user is admin
    if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }
    
    // Validate input
    if (!isset($input['name']) || !isset($input['email']) || !isset($input['phone'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Bad Request'));
        exit;
    }
    
    // Sanitize input
    $name = htmlspecialchars($input['name']);
    $email = htmlspecialchars($input['email']);
    $phone = htmlspecialchars($input['phone']);
    
    // SQL query
    $stmt = $pdo->prepare('UPDATE teachers SET name = :name, email = :email, phone = :phone WHERE id = :id');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':phone', $phone);
    $stmt->bindParam(':id', $id[0]);
    $stmt->execute();
    
    // Output
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Teacher updated successfully'));
}

function deleteTeacher() {
    global $pdo;
    
    // Get id
    $id = explode('/', $_SERVER['REQUEST_URI']);
    array_shift($id); // Remove empty string
    array_shift($id); // Remove 'teachers.php'
    array_shift($id); // Remove 'teachers'
    
    // Check if id exists
    if (!is_numeric($id[0])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Bad Request'));
        exit;
    }
    
    // Check if user is admin
    if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }
    
    // SQL query
    $stmt = $pdo->prepare('DELETE FROM teachers WHERE id = :id');
    $stmt->bindParam(':id', $id[0]);
    $stmt->execute();
    
    // Output
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Teacher deleted successfully'));
}
?>