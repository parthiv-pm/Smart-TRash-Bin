<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Enable CORS
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

// Include database connection
include 'db.php';

// Check database connection
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(['error' => 'Database connection failed: ' . $conn->connect_error]);
    error_log('Database connection failed: ' . $conn->connect_error);
    exit;
}

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

// Validate input
if (!isset($input['username']) || !isset($input['email']) || !isset($input['password'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing username, email, or password']);
    error_log('Missing fields: ' . json_encode($input));
    exit;
}

$username = $input['username'];
$email = $input['email'];
$password = $input['password'];

// Validate inputs
if (empty($username) || empty($email) || empty($password)) {
    http_response_code(400);
    echo json_encode(['error' => 'Username, email, and password cannot be empty']);
    error_log('Empty fields - Username: ' . $username . ', Email: ' . $email);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid email format']);
    error_log('Invalid email: ' . $email);
    exit;
}

if (strlen($password) < 6) {
    http_response_code(400);
    echo json_encode(['error' => 'Password must be at least 6 characters']);
    error_log('Password too short for: ' . $username);
    exit;
}

// Check if username or email already exists
$stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
if (!$stmt) {
    http_response_code(500);
    echo json_encode(['error' => 'Prepare failed: ' . $conn->error]);
    error_log('Prepare failed: ' . $conn->error);
    exit;
}

$stmt->bind_param("ss", $username, $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Username or email already taken']);
    error_log('Duplicate username or email: ' . $username . ', ' . $email);
    $stmt->close();
    $conn->close();
    exit;
}
$stmt->close();

// Hash password
$hashed_password = password_hash($password, PASSWORD_BCRYPT);

// Insert new user
$stmt = $conn->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, 'user')");
if (!$stmt) {
    http_response_code(500);
    echo json_encode(['error' => 'Prepare failed: ' . $conn->error]);
    error_log('Prepare failed: ' . $conn->error);
    exit;
}

$stmt->bind_param("sss", $username, $email, $hashed_password);

if ($stmt->execute()) {
    echo json_encode(['message' => 'Sign-up successful']);
} else {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to create user: ' . $stmt->error]);
    error_log('Execute failed: ' . $stmt->error);
}

$stmt->close();
$conn->close();
?>