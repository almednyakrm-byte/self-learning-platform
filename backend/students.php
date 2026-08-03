<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Define routes
$routes = [
    '/students' => [
        'GET' => function () {
            // Validate user role
            if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
                http_response_code(403);
                echo json_encode(['error' => 'Forbidden']);
                exit;
            }

            // Prepare SQL query
            $stmt = $pdo->prepare('SELECT * FROM students');
            $stmt->execute();
            $students = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Output students
            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode($students);
        },
        'POST' => function () {
            // Validate input data
            if (!isset($input['name']) || !isset($input['email']) || !isset($input['grade'])) {
                http_response_code(400);
                echo json_encode(['error' => 'Invalid request']);
                exit;
            }

            // Sanitize input data
            $name = filter_var($input['name'], FILTER_SANITIZE_STRING);
            $email = filter_var($input['email'], FILTER_SANITIZE_EMAIL);
            $grade = filter_var($input['grade'], FILTER_SANITIZE_NUMBER_INT);

            // Prepare SQL query
            $stmt = $pdo->prepare('INSERT INTO students (name, email, grade) VALUES (:name, :email, :grade)');
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':grade', $grade);
            $stmt->execute();

            // Output success message
            http_response_code(201);
            header('Content-Type: application/json');
            echo json_encode(['message' => 'Student created successfully']);
        }
    ],
    '/students/:id' => [
        'GET' => function ($id) {
            // Validate user role
            if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
                http_response_code(403);
                echo json_encode(['error' => 'Forbidden']);
                exit;
            }

            // Validate input ID
            if (!is_numeric($id) || $id <= 0) {
                http_response_code(400);
                echo json_encode(['error' => 'Invalid request']);
                exit;
            }

            // Prepare SQL query
            $stmt = $pdo->prepare('SELECT * FROM students WHERE id = :id');
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            $student = $stmt->fetch(PDO::FETCH_ASSOC);

            // Output student
            if ($student) {
                http_response_code(200);
                header('Content-Type: application/json');
                echo json_encode($student);
            } else {
                http_response_code(404);
                echo json_encode(['error' => 'Student not found']);
            }
        },
        'PUT' => function ($id) {
            // Validate user role
            if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
                http_response_code(403);
                echo json_encode(['error' => 'Forbidden']);
                exit;
            }

            // Validate input ID
            if (!is_numeric($id) || $id <= 0) {
                http_response_code(400);
                echo json_encode(['error' => 'Invalid request']);
                exit;
            }

            // Validate input data
            if (!isset($input['name']) || !isset($input['email']) || !isset($input['grade'])) {
                http_response_code(400);
                echo json_encode(['error' => 'Invalid request']);
                exit;
            }

            // Sanitize input data
            $name = filter_var($input['name'], FILTER_SANITIZE_STRING);
            $email = filter_var($input['email'], FILTER_SANITIZE_EMAIL);
            $grade = filter_var($input['grade'], FILTER_SANITIZE_NUMBER_INT);

            // Prepare SQL query
            $stmt = $pdo->prepare('UPDATE students SET name = :name, email = :email, grade = :grade WHERE id = :id');
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':grade', $grade);
            $stmt->bindParam(':id', $id);
            $stmt->execute();

            // Output success message
            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode(['message' => 'Student updated successfully']);
        },
        'DELETE' => function ($id) {
            // Validate user role
            if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
                http_response_code(403);
                echo json_encode(['error' => 'Forbidden']);
                exit;
            }

            // Validate input ID
            if (!is_numeric($id) || $id <= 0) {
                http_response_code(400);
                echo json_encode(['error' => 'Invalid request']);
                exit;
            }

            // Prepare SQL query
            $stmt = $pdo->prepare('DELETE FROM students WHERE id = :id');
            $stmt->bindParam(':id', $id);
            $stmt->execute();

            // Output success message
            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode(['message' => 'Student deleted successfully']);
        }
    ]
];

// Get route
$route = explode('/', $_SERVER['REQUEST_URI']);
$route = array_filter($route);
$route = array_map('trim', $route);

// Get HTTP method
$method = $_SERVER['REQUEST_METHOD'];

// Get route parameters
$parameters = [];
foreach ($route as $key => $value) {
    if (strpos($value, ':') === 0) {
        $parameters[$value] = $route[$key + 1];
    }
}

// Get route
$fullRoute = implode('/', $route);

// Check if route exists
if (isset($routes[$fullRoute])) {
    // Check if method exists
    if (isset($routes[$fullRoute][$method])) {
        // Call route handler
        $routes[$fullRoute][$method]($parameters['id'] ?? null);
    } else {
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
    }
} else {
    http_response_code(404);
    echo json_encode(['error' => 'Route not found']);
}