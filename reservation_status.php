<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Check Reservation Status</title>
    <link rel="stylesheet" href="reservation_user_styles.css">
</head>
<body>
    <div class="container">
        <h1>Check Reservation Status</h1>
        <form method="POST" action="" class="status-form">
            <label for="reservation_id">Reservation ID:</label>
            <input type="text" id="reservation_id" name="reservation_id" placeholder="Enter Reservation ID" required>
            <button type="submit">Check Status</button>
        </form>

        <?php
        require 'database.php'; // Ensure this file contains your database connection setup

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $reservation_id = $_POST['reservation_id'];

            try {
                // Prepare and execute the query
                $stmt = $conn->prepare("SELECT name, facility, event, date, time, status FROM reservations WHERE id = :id");
                $stmt->bindParam(':id', $reservation_id);
                $stmt->execute();

                // Check if a reservation is found
                if ($stmt->rowCount() > 0) {
                    $row = $stmt->fetch(PDO::FETCH_ASSOC);
                    echo "<div class='status-info'>
                            <p><strong>Name:</strong> {$row['name']}</p>
                            <p><strong>Facility:</strong> {$row['facility']}</p>
                            <p><strong>Event:</strong> {$row['event']}</p>
                            <p><strong>Date:</strong> {$row['date']}</p>
                            <p><strong>Time:</strong> {$row['time']}</p>
                            <p><strong>Status:</strong> <span class='status {$row['status']}'>{$row['status']}</span></p>
                          </div>";
                } else {
                    echo "<p class='error-message'>No reservation found with ID: " . htmlspecialchars($reservation_id) . "</p>";
                }
            } catch (PDOException $e) {
                echo "<p class='error-message'>Error: " . $e->getMessage() . "</p>";
            }
        }
        ?>
    </div>
    <a href="index.html" class="go-back-button">X</a>    
</body>
</html>
