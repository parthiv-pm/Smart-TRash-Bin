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
if (!isset($input['complaintType']) || !isset($input['description']) || !isset($input['location'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing required fields']);
    error_log('Missing required fields: ' . json_encode($input));
    exit;
}

$complaintType = $input['complaintType'];
$description = $input['description'];
$location = $input['location'];

// Validate complaint type
if (!in_array($complaintType, ['bin', 'truck'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid complaint type: ' . $complaintType]);
    error_log('Invalid complaint type: ' . $complaintType);
    exit;
}

// Validate non-empty fields
if (empty($description) || empty($location)) {
    http_response_code(400);
    echo json_encode(['error' => 'Description and location cannot be empty']);
    error_log('Empty fields - Description: ' . $description . ', Location: ' . $location);
    exit;
}

// Check if complaints table exists
if (!$conn->query("SHOW TABLES LIKE 'complaints'")->num_rows) {
    http_response_code(500);
    echo json_encode(['error' => 'Complaints table does not exist']);
    error_log('Complaints table does not exist');
    exit;
}

// Insert into database using prepared statement
$stmt = $conn->prepare("INSERT INTO complaints (complaint_type, description, location) VALUES (?, ?, ?)");
if (!$stmt) {
    http_response_code(500);
    echo json_encode(['error' => 'Prepare failed: ' . $conn->error]);
    error_log('Prepare failed: ' . $conn->error);
    exit;
}

$stmt->bind_param("sss", $complaintType, $description, $location);

if ($stmt->execute()) {
    echo json_encode(['message' => 'Complaint submitted successfully']);
} else {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to submit complaint: ' . $stmt->error]);
    error_log('Execute failed: ' . $stmt->error);
}

$stmt->close();
$conn->close();
?>