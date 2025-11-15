<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *'); // Allow CORS (adjust in production)
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Database configuration
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "smart_trashbin";

try {
    // Connect to MySQL database using PDO
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Read the incoming JSON input
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);

    // Validate required fields
    if (!isset($data['location']) || !isset($data['lat']) || !isset($data['lng']) || !isset($data['status'])) {
        throw new Exception('Missing required fields: location, lat, lng, or status');
    }

    $location = $data['location'];
    $lat = $data['lat'];
    $lng = $data['lng'];
    $status = $data['status'];

    // Ensure latitude and longitude are numeric
    if (!is_numeric($lat) || !is_numeric($lng)) {
        throw new Exception('Latitude and Longitude must be valid numeric values');
    }

    // Convert to float for safety
    $lat = floatval($lat);
    $lng = floatval($lng);

    // Validate status
    $validStatuses = ['Empty', 'Half Full', 'Full'];
    if (!in_array($status, $validStatuses)) {
        throw new Exception('Invalid status. Must be Empty, Half Full, or Full');
    }

    // Validate coordinates range
    if ($lat < -90 || $lat > 90 || $lng < -180 || $lng > 180) {
        throw new Exception('Invalid coordinates: Latitude must be between -90 and 90, Longitude between -180 and 180');
    }

    // Insert data into the database
    $stmt = $pdo->prepare('INSERT INTO smart_trashbin (location, lat, lng, status) VALUES (:location, :lat, :lng, :status)');
    $stmt->execute([
        ':location' => $location,
        ':lat' => $lat,
        ':lng' => $lng,
        ':status' => $status
    ]);

    // Get the inserted bin's ID
    $binId = $pdo->lastInsertId();

    // Return success response
    echo json_encode([
        'success' => true,
        'id' => $binId,
        'message' => 'Bin added successfully'
    ]);

} catch (PDOException $e) {
    // Handle database error
    http_response_code(500);
    echo json_encode([
        'error' => 'Database error: ' . $e->getMessage()
    ]);
} catch (Exception $e) {
    // Handle validation or general errors
    http_response_code(400);
    echo json_encode([
        'error' => $e->getMessage()
    ]);
}
?>
