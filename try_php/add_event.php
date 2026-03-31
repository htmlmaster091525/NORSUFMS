<?php
// Database connection
$conn = new mysqli('localhost', 'root', '', 'calendar_app');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $start = $_POST['start'];
    $className = $_POST['className'] ?? null;

    $stmt = $conn->prepare("INSERT INTO events (title, start, className) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $title, $start, $className);
    if ($stmt->execute()) {
        echo "Event added successfully.";
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
}

$conn->close();
?>
