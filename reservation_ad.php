<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Reservations</title>
    <link rel="stylesheet" href="reservation_ad_style.css">
</head>
<body>
    <div class="container">
        <h1>Reservation Requests</h1>
        <?php
        require 'database.php';

        try {
            // Fetch only pending reservations
            $stmt = $conn->query("SELECT id, name, email, facility, event, date, time, message FROM reservations WHERE status = 'pending' ORDER BY date, time");

            echo "<table>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Facility</th>
                        <th>Event</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Message</th>
                        <th>Actions</th>
                    </tr>";

            // Display pending reservations with Accept and Decline options
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<tr>
                        <td>{$row['name']}</td>
                        <td>{$row['email']}</td>
                        <td>{$row['facility']}</td>
                        <td>{$row['event']}</td>
                        <td>{$row['date']}</td>
                        <td>{$row['time']}</td>
                        <td>{$row['message']}</td>
                        <td>
                            <form method='POST' action='admin_actions.php' style='display:inline;'>
                                <input type='hidden' name='reservation_id' value='{$row['id']}'>
                                <button type='submit' name='action' value='accept'>Accept</button>
                            </form>
                            <form method='POST' action='admin_actions.php' style='display:inline;'>
                                <input type='hidden' name='reservation_id' value='{$row['id']}'>
                                <button type='submit' name='action' value='decline'>Decline</button>
                            </form>
                        </td>
                    </tr>";
            }
            echo "</table>";
        } catch (PDOException $e) {
            echo "<p class='error-message'>Error: " . $e->getMessage() . "</p>";
        }
        ?>
    </div>
    <a href="index_ad.html" class="go-back-button">X</a>
</body>
</html>
