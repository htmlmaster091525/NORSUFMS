<?php
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'program';

// Create connection
$conn = new mysqli($host, $user, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form data exists in $_POST
if (isset($_POST['facility'], $_POST['date'], $_POST['event'], $_POST['time'])) {
    // Prepare and bind
    $stmt = $conn->prepare("INSERT INTO schedules (facility, date, event, time) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $facility, $date, $event, $time);

    // Set parameters and execute
    $facility = $_POST['facility'];
    $date = $_POST['date'];
    $event = $_POST['event'];
    $time = $_POST['time'];

    if ($stmt->execute()) {
        echo "New schedule added successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "Error: Missing form data.";
}

$conn->close();
?>
