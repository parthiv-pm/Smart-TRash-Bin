<?php
include 'db.php';

$sql = "SELECT * FROM smart_trashbin ORDER BY id DESC";
$result = $conn->query($sql);

$bins = [];
while ($row = $result->fetch_assoc()) {
    $bins[] = $row;
}

header('Content-Type: application/json');
echo json_encode($bins);
?>