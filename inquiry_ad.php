<?php
// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "program";

// Create a connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch inquiries from the database
$sql = "SELECT name, email, phone, message, submitted_at FROM inquiry ORDER BY submitted_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - View Inquiries</title>
    <link rel="stylesheet" href="inquiry_ad_styles.css">
</head>
<body>
    <div class="admin-container">
        <h1>User Inquiries</h1>
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Message</th>
                    <th>Submitted At</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): 
                        // Color coding logic
                        $css_class = "row-regular"; // Default class
                        if (strpos(strtolower($row['message']), "urgent") !== false) {
                            $css_class = "row-priority"; // Priority inquiries (contains "urgent")
                        } elseif (strtotime($row['submitted_at']) > strtotime('-1 day')) {
                            $css_class = "row-new"; // New inquiries (submitted within the last 24 hours)
                        }
                    ?>
                    <tr class="<?= $css_class; ?>">
                        <td><?= htmlspecialchars($row['name']); ?></td>
                        <td><?= htmlspecialchars($row['email']); ?></td>
                        <td><?= htmlspecialchars($row['phone']); ?></td>
                        <td><?= htmlspecialchars($row['message']); ?></td>
                        <td><?= htmlspecialchars($row['submitted_at']); ?></td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5">No inquiries found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
        <a href="index_ad.html" class="go-back-button">X</a>
</body>
</html>
<?php
// Close connection
$conn->close();
?>

