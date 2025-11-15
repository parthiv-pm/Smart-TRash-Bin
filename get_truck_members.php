<?php
// Enable error reporting for debugging
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', 'C:/php/php_errors.log');
error_reporting(E_ALL);

// Enable CORS
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

// Log request
error_log('get_truck_members.php: Request started at ' . date('Y-m-d H:i:s'));

// Check if db.php exists
if (!file_exists('db.php')) {
    http_response_code(500);
    echo json_encode(['error' => 'db.php not found']);
    error_log('get_truck_members.php: db.php not found');
    exit;
}

// Include database connection
require_once 'db.php';

// Check database connection
if (!isset($conn) || $conn->connect_error) {
    http_response_code(500);
    $error = 'Database connection failed: ' . ($conn ? $conn->connect_error : 'Connection not established');
    echo json_encode(['error' => $error]);
    error_log('get_truck_members.php: ' . $error);
    exit;
}

// Fetch truck members
$stmt = $conn->prepare("SELECT id, name, email FROM truck_members ORDER BY name");
if (!$stmt) {
    http_response_code(500);
    $error = 'Prepare failed: ' . $conn->error;
    echo json_encode(['error' => $error]);
    error_log('get_truck_members.php: ' . $error);
    exit;
}

if (!$stmt->execute()) {
    http_response_code(500);
    $error = 'Execute failed: ' . $stmt->error;
    echo json_encode(['error' => $error]);
    error_log('get_truck_members.php: ' . $error);
    exit;
}

$result = $stmt->get_result();
$members = [];
while ($row = $result->fetch_assoc()) {
    $members[] = [
        'id' => $row['id'],
        'name' => $row['name'],
        'email' => $row['email']
    ];
}

echo json_encode($members);
error_log('get_truck_members.php: Returning ' . count($members) . ' members');

$stmt->close();
$conn->close();
?>