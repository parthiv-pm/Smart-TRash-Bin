<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Start session
session_start();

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
if (!isset($input['username']) || !isset($input['password'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing username or password']);
    error_log('Missing username or password: ' . json_encode($input));
    exit;
}

$username = $input['username'];
$password = $input['password'];

// Check if user exists
$stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE username = ?");
if (!$stmt) {
    http_response_code(500);
    echo json_encode(['error' => 'Prepare failed: ' . $conn->error]);
    error_log('Prepare failed: ' . $conn->error);
    exit;
}

$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    http_response_code(401);
    echo json_encode(['error' => 'Invalid username or password']);
    error_log('User not found: ' . $username);
    $stmt->close();
    $conn->close();
    exit;
}

$user = $result->fetch_assoc();

// Verify password
if (!password_verify($password, $user['password'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Invalid username or password']);
    error_log('Password verification failed for: ' . $username);
    $stmt->close();
    $conn->close();
    exit;
}

// Store user data in session
$_SESSION['user_id'] = $user['id'];
$_SESSION['username'] = $user['username'];
$_SESSION['role'] = $user['role'];

// Return success response with role
echo json_encode([
    'message' => 'Login successful',
    'role' => $user['role']
]);

$stmt->close();
$conn->close();
?>