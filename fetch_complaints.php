<?php
// Enable error reporting for debugging
ini_set('display_errors', 0); // Disable display to avoid HTML output
ini_set('display_startup_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', 'C:/php/php_errors.log');
error_reporting(E_ALL);

// Start session (optional, for future use)
session_start();

// Enable CORS
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

// Log request start
error_log('fetch_complaints.php: Request started at ' . date('Y-m-d H:i:s'));

// Check if db.php exists
if (!file_exists('db.php')) {
    http_response_code(500);
    echo json_encode(['error' => 'db.php not found']);
    error_log('fetch_complaints.php: db.php not found');
    exit;
}

// Include database connection
require_once 'db.php';

// Check database connection
if (!isset($conn) || $conn->connect_error) {
    http_response_code(500);
    $error = 'Database connection failed: ' . ($conn ? $conn->connect_error : 'Connection not established');
    echo json_encode(['error' => $error]);
    error_log('fetch_complaints.php: ' . $error);
    exit;
}

// Verify complaints table exists
$result = $conn->query("SHOW TABLES LIKE 'complaints'");
if ($result->num_rows === 0) {
    http_response_code(500);
    echo json_encode(['error' => 'Complaints table does not exist']);
    error_log('fetch_complaints.php: Complaints table does not exist');
    exit;
}

// Fetch all complaints
error_log('fetch_complaints.php: Fetching all complaints');
$stmt = $conn->prepare("SELECT complaint_type, description, location, created_at FROM complaints ORDER BY created_at DESC");
if (!$stmt) {
    http_response_code(500);
    $error = 'Prepare failed: ' . $conn->error;
    echo json_encode(['error' => $error]);
    error_log('fetch_complaints.php: ' . $error);
    exit;
}

if (!$stmt->execute()) {
    http_response_code(500);
    $error = 'Execute failed: ' . $stmt->error;
    echo json_encode(['error' => $error]);
    error_log('fetch_complaints.php: ' . $error);
    exit;
}

$result = $stmt->get_result();
$complaints = [];
while ($row = $result->fetch_assoc()) {
    $complaints[] = [
        'complaint_type' => $row['complaint_type'],
        'description' => $row['description'],
        'location' => $row['location'],
        'created_at' => $row['created_at']
    ];
}

error_log('fetch_complaints.php: Returning ' . count($complaints) . ' complaints');
echo json_encode($complaints);

$stmt->close();
$conn->close();
?>