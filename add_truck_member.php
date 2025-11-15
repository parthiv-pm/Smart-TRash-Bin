<?php
// Enable error reporting for debugging
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', 'C:/php/php_errors.log');
error_reporting(E_ALL);

// Start session to check admin role (optional)
session_start();

// Enable CORS
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

// Log request
error_log('add_truck_member.php: Request started at ' . date('Y-m-d H:i:s'));

// Check if db.php exists
if (!file_exists('db.php')) {
    http_response_code(500);
    echo json_encode(['error' => 'db.php not found']);
    error_log('add_truck_member.php: db.php not found');
    exit;
}

// Include database connection
require_once 'db.php';

// Check database connection
if (!isset($conn) || $conn->connect_error) {
    http_response_code(500);
    $error = 'Database connection failed: ' . ($conn ? $conn->connect_error : 'Connection not established');
    echo json_encode(['error' => $error]);
    error_log('add_truck_member.php: ' . $error);
    exit;
}

// Get POST data
$input = json_decode(file_get_contents('php://input'), true);
if (!$input || !isset($input['name']) || !isset($input['email'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid input: name and email required']);
    error_log('add_truck_member.php: Invalid input');
    exit;
}

$name = $input['name'];
$email = $input['email'];

// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid email format']);
    error_log('add_truck_member.php: Invalid email format');
    exit;
}

// Check if email already exists
$stmt = $conn->prepare("SELECT id FROM truck_members WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
if ($stmt->get_result()->num_rows > 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Email already exists']);
    error_log('add_truck_member.php: Email already exists');
    $stmt->close();
    exit;
}
$stmt->close();

// Insert new truck member
$stmt = $conn->prepare("INSERT INTO truck_members (name, email) VALUES (?, ?)");
$stmt->bind_param("ss", $name, $email);
if (!$stmt->execute()) {
    http_response_code(500);
    $error = 'Insert failed: ' . $stmt->error;
    echo json_encode(['error' => $error]);
    error_log('add_truck_member.php: ' . $error);
    $stmt->close();
    exit;
}

$stmt->close();
$conn->close();

echo json_encode(['success' => 'Truck member added']);
error_log('add_truck_member.php: Truck member added');
?>