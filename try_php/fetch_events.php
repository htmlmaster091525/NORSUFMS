<?php
// Database connection
$conn = new mysqli('localhost', 'root', '', 'calendar_app');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch events
$sql = "SELECT title, start, className FROM events";
$result = $conn->query($sql);

$events = [];
while ($row = $result->fetch_assoc()) {
    $events[] = $row;
}

$conn->close();

// Output JSON
header('Content-Type: application/json');
echo json_encode($events);
?>
