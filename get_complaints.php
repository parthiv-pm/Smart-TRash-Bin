<?php
include 'db.php';

$sql = "SELECT * FROM complaints ORDER BY date_created DESC";
$result = $conn->query($sql);

$complaints = [];
while ($row = $result->fetch_assoc()) {
    $complaints[] = $row;
}

header('Content-Type: application/json');
echo json_encode($complaints);
?>
