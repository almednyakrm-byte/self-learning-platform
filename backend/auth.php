<?php
// Start the session to handle user authentication
session_start();

// Import the database connection script
require_once 'db.php';

// Check if the user is already logged in
if (isset($_SESSION['user_id'])) {
    // If the user is logged in, return a JSON response indicating their status
    echo json_encode(['status' => 'logged_in', 'user_id' => $_SESSION['user_id']]);
    exit;
}

// Handle the login request
if (isset($_POST['action']) && $_POST['action'] == 'login') {
    // Check if the required fields are present in the request
    if (!isset($_POST['username']) || !isset($_POST['password'])) {
        echo json_encode(['error' => 'Missing required fields']);
        exit;
    }

    // Prepare the SQL query to select the user
    $stmt = $db->prepare('SELECT * FROM users WHERE username = :username');
    $stmt->bindParam(':username', $_POST['username']);
    $stmt->execute();

    // Fetch the user data
    $user = $stmt->fetch();

    // Check if the user exists and the password is correct
    if ($user && password_verify($_POST['password'], $user['password'])) {
        // If the password is correct, log the user in and return a JSON response
        $_SESSION['user_id'] = $user['id'];
        echo json_encode(['status' => 'logged_in', 'user_id' => $_SESSION['user_id']]);
    } else {
        // If the password is incorrect, return an error response
        echo json_encode(['error' => 'Invalid username or password']);
    }
    exit;
}

// Handle the registration request
if (isset($_POST['action']) && $_POST['action'] == 'register') {
    // Check if the required fields are present in the request
    if (!isset($_POST['username']) || !isset($_POST['email']) || !isset($_POST['password']) || !isset($_POST['confirm_password'])) {
        echo json_encode(['error' => 'Missing required fields']);
        exit;
    }

    // Check if the password and confirm password match
    if ($_POST['password'] != $_POST['confirm_password']) {
        echo json_encode(['error' => 'Passwords do not match']);
        exit;
    }

    // Prepare the SQL query to insert the new user
    $stmt = $db->prepare('INSERT INTO users (username, email, password) VALUES (:username, :email, :password)');
    $stmt->bindParam(':username', $_POST['username']);
    $stmt->bindParam(':email', $_POST['email']);
    $stmt->bindParam(':password', password_hash($_POST['password'], PASSWORD_DEFAULT));
    $stmt->execute();

    // Get the ID of the newly inserted user
    $new_user_id = $db->lastInsertId();

    // Log the user in and return a JSON response
    $_SESSION['user_id'] = $new_user_id;
    echo json_encode(['status' => 'logged_in', 'user_id' => $_SESSION['user_id']]);
    exit;
}

// Handle the logout request
if (isset($_POST['action']) && $_POST['action'] == 'logout') {
    // Destroy the session and return a JSON response
    session_destroy();
    echo json_encode(['status' => 'logged_out']);
    exit;
}

// If no action is specified, return a JSON response indicating the user is not logged in
echo json_encode(['status' => 'logged_out']);
exit;