<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $lat = $_POST['lat'];
    $lon = $_POST['lon'];
    $wet = $_POST['wet'];
    $dry = $_POST['dry'];
    $location = $_POST['location'];

    $sql = "INSERT INTO smart_trashbin (lat, lon, wet, dry, location)
            VALUES ('$lat', '$lon', '$wet', '$dry', '$location')";

    if ($conn->query($sql) === TRUE) {
        echo "Bin data stored successfully";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>