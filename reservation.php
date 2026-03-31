<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservation Request</title>
    <link rel="stylesheet" href="reserve_styles.css">
</head>
<body>

    <?php
    require 'database.php';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = htmlspecialchars($_POST['name']);
        $email = htmlspecialchars($_POST['email']);
        $facility = htmlspecialchars($_POST['facility']);
        $event = htmlspecialchars($_POST['event']);
        $date = htmlspecialchars($_POST['date']);
        $time = htmlspecialchars($_POST['time']);
        $message = htmlspecialchars($_POST['message']);

        try {
            // Insert the reservation into the database
            $stmt = $conn->prepare("INSERT INTO reservations (name, email, facility, event, date, time, message, status) VALUES (:name, :email, :facility, :event, :date, :time, :message, 'pending')");
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':facility', $facility);
            $stmt->bindParam(':event', $event);
            $stmt->bindParam(':date', $date);
            $stmt->bindParam(':time', $time);
            $stmt->bindParam(':message', $message);
            $stmt->execute();

            // Get the last inserted ID
            $reservationId = $conn->lastInsertId();

            echo "<script>alert('Request submitted successfully! Your reservation ID is: $reservationId');</script>";
        } catch (PDOException $e) {
            echo "<script>alert('Request failed! Please try again.');</script>";
        }
    }
    ?>

    <form class="reservation-form" action="" method="POST">
        <h2>Reservation Request</h2>
        <div class="form-group">
            <label for="name">Full Name</label>
            <input type="text" id="name" name="name" placeholder="Your Full Name" required>
        </div>
        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" placeholder="Your Email" required>
        </div>
        <div class="form-group">
            <label for="facility">Facility</label>
            <input type="text" id="facility" name="facility" placeholder="Your Facility" required>
        </div>
        <div class="form-group">
            <label for="event">Event</label>
            <input type="text" id="event" name="event" placeholder="Your Event" required>
        </div>
        <div class="form-group">
            <label for="date">Reservation Date</label>
            <input type="date" id="date" name="date" required>
        </div>
        <div class="form-group">
            <label for="time">Reservation Time</label>
            <input type="time" id="time" name="time" required>
        </div>
        <div class="form-group">
            <label for="message">Message (Optional)</label>
            <textarea id="message" name="message" placeholder="Any special requests..."></textarea>
        </div>
        <div class="form-group">
            <button type="submit">Send Request</button>
        </div>
    </form>
    <a href="index.html" class="go-back-button">X</a>
</body>
</html>