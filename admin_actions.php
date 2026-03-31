<?php
// admin_actions.php

require 'database.php';

if (isset($_POST['action']) && isset($_POST['reservation_id'])) {
    $reservation_id = $_POST['reservation_id'];
    $action = $_POST['action'];

    // Set new status based on action (accept or decline)
    $status = ($action == 'accept') ? 'accepted' : 'declined';

    try {
        // Update the reservation status
        $stmt = $conn->prepare("UPDATE reservations SET status = :status WHERE id = :id");
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':id', $reservation_id);
        $stmt->execute();

        // Redirect back to the index.html page after action is performed
        header("Location: index_ad.html");  // Ensure this is the correct path to your index page
        exit();
    } catch (PDOException $e) {
        echo "<p class='error-message'>Error: " . $e->getMessage() . "</p>";
    }
} else {
    echo "<p class='error-message'>Invalid action or reservation ID.</p>";
}
?>
