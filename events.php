<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'norsufsms';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT event, facility, date, time FROM request WHERE status = 'accepted'";
$result = $conn->query($sql);

$events = array();

while ($row = $result->fetch_assoc()) {
  $formattedTime = date("g:i A", strtotime($row['time']));

  $events[] = array(
    'title' => "<div>" . htmlspecialchars($row['event']) . "<br>" . 
                        htmlspecialchars($row['facility']) . "<br>" . 
                        $formattedTime . "</div>",
    'start' => $row['date'],
    'display' => 'html'
  );
}

header('Content-Type: application/json');
echo json_encode($events);

$conn->close();
?>
