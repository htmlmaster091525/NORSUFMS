<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="loginstyle.css"> <!-- Add styles here -->
</head>
<body>
    <div class="form-container">
        <h1>Login</h1>
        <form method="POST" action="login.php">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
            <center>
            <button type="submit">Login</button>
            </center>
        </form>
        <p>Don't have an account? <a href="register.php">Register here</a>.</p>
    </div>
</body>
</html>

<?php
require 'database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (!empty($username) && !empty($password)) {
        try {
            // Fetch user data
            $stmt = $conn->prepare("SELECT * FROM register WHERE username = :username");
            $stmt->execute(['username' => $username]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

                if (password_verify($password, $user['password'])) {
                    // Password verified, start session
                    session_start();
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['Fname'] = $user['Fname'];
                    $_SESSION['Lname'] = $user['Lname'];

                    header("Location: index.html");
                    exit;
                } else {
                 echo "<script>alert('Invalid username or password');</script>";
                }
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    } else {
        echo "<script>alert('All fields are required');</script>";
    }
}
?>


