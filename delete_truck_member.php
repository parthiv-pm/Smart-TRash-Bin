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
error_log('delete_truck_member.php: Request started at ' . date('Y-m-d H:i:s'));

// Check if db.php exists
if (!file_exists('db.php')) {
    http_response_code(500);
    echo json_encode(['error' => 'db.php not found']);
    error_log('delete_truck_member.php: db.php not found');
    exit;
}

// Include database connection
require_once 'db.php';

// Check database connection
if (!isset($conn) || $conn->connect_error) {
    http_response_code(500);
    $error = 'Database connection failed: ' . ($conn ? $conn->connect_error : 'Connection not established');
    echo json_encode(['error' => $error]);
    error_log('delete_truck_member.php: ' . $error);
    exit;
}

// Get POST data
$input = json_decode(file_get_contents('php://input'), true);
if (!$input || !isset($input['id'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid input: id required']);
    error_log('delete_truck_member.php: Invalid input');
    exit;
}

$id = $input['id'];

// Delete truck member
$stmt = $conn->prepare("DELETE FROM truck_members WHERE id = ?");
$stmt->bind_param("i", $id);
if (!$stmt->execute()) {
    http_response_code(500);
    $error = 'Delete failed: ' . $stmt->error;
    echo json_encode(['error' => $error]);
    error_log('delete_truck_member.php: ' . $error);
    $stmt->close();
    exit;
}

if ($stmt->affected_rows === 0) {
    http_response_code(404);
    echo json_encode(['error' => 'Truck member not found']);
    error_log('delete_truck_member.php: Truck member not found');
    $stmt->close();
    exit;
}

$stmt->close();
$conn->close();

echo json_encode(['success' => 'Truck member deleted']);
error_log('delete_truck_member.php: Truck member deleted');
?>