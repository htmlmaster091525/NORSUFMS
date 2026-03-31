<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User - View Schedule</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        h1 {
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid #ccc;
        }
        th, td {
            text-align: left;
            padding: 10px;
        }
        th {
            background-color: #f4f4f4;
        }
    </style>
</head>
<body>
    <h1>View Schedule</h1>
    <table>
        <thead>
            <tr>
                <th>Facility</th>
                <th>Date</th>
                <th>Event</th>
                <th>Time</th>
            </tr>
        </thead>
        <tbody>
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

            // Fetch schedules from database
            $sql = "SELECT facility, date, event, time FROM schedules";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                        <td>{$row['facility']}</td>
                        <td>{$row['date']}</td>
                        <td>{$row['event']}</td>
                        <td>{$row['time']}</td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='4'>No schedules available</td></tr>";
            }

            $conn->close();
            ?>
        </tbody>
    </table>
</body>
</html>
