<!DOCTYPE html>
<html>
<head>
  <title>Accepted Events Calendar</title>
  <style>
    body {
      margin: 40px;
      font-family: Arial, sans-serif;
    }
    #calendar {
      max-width: 900px;
      margin: auto;
    }
  </style>
</head>
<body>
  <h2 style="text-align:center;">Accepted Requests Calendar</h2>
  <div id='calendar'></div>

  <!-- Include FullCalendar JS (offline version) -->
  <script src="index.global.min.js"></script>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const calendarEl = document.getElementById('calendar');
      const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        events: '/your-folder/events.php' // Update this path to your PHP
      });
      calendar.render();
    });
  </script>
</body>
</html>
<?php
header('Content-Type: application/json');

$conn = new mysqli("localhost", "root", "", "norsufsms");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT event, facility, date, time FROM request WHERE status = 'Accepted'";
$result = $conn->query($sql);

$events = [];

while ($row = $result->fetch_assoc()) {
    $start = $row['date']; // Use date only

    // Format time to 12-hour format with AM/PM
    $formattedTime = date("h:i A", strtotime($row['time']));

    // Title: Event - Facility - Time
    $title = "{$row['event']} - " . ucfirst($row['facility']) . " - $formattedTime";

    $events[] = [
        'title' => $title,
        'start' => $start
    ];
}

echo json_encode($events);
$conn->close();
?>