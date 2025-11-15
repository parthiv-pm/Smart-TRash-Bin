<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *'); // Allow CORS (adjust for production)
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Database configuration
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "smart_trashbin";

try {
    // Database connection
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Get JSON input
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);

    // Validate ID
    if (!isset($data['id']) || !is_numeric($data['id'])) {
        throw new Exception('Invalid or missing bin ID');
    }

    $id = intval($data['id']);

    // Delete from correct table: 'bins'
    $stmt = $pdo->prepare('DELETE FROM smart_trashbin WHERE id = :id');
    $stmt->execute([':id' => $id]);

    if ($stmt->rowCount() === 0) {
        throw new Exception('Bin not found');
    }

    // Success response
    echo json_encode(['success' => true, 'message' => 'Bin deleted successfully']);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['error' => $e->getMessage()]);
}
?>
