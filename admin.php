<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>
    <link rel="stylesheet" href="Admin.css">
</head>
<body>
    <div class="login-container">
        <div class="login-form">
            <h1>Admin</h1>
            <form action="admin.php" method="post">
                <div class="input-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required>
                </div>
                <div class="input-group">
                    <label for="password">Password</label>
                    <div class="password-wrapper">
                        <input type="password" id="password" name="password" required>
                        <button type="button" class="toggle-password" onclick="togglePasswordVisibility()">
                            <span class="icon-eye">&#128065;</span>
                        </button>
                    </div>
                </div>
                <button type="submit" class="login-button">Login</button>
            </form>
            <?php if (isset($_GET['error'])): ?>
                <p class="error-message"><?= htmlspecialchars($_GET['error']) ?></p>
            <?php endif; ?>
        </div>
    </div>
    <script>
        function togglePasswordVisibility() {
            const passwordInput = document.getElementById('password');
            const toggleButton = document.querySelector('.toggle-password .icon-eye');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleButton.textContent = '🙈'; // Change icon to "hidden"
            } else {
                passwordInput.type = 'password';
                toggleButton.textContent = '👁'; // Change icon to "eye"
            }
        }
    </script>
</body>
</html>

<?php
// Hardcoded credentials
$correct_username = "admin";
$correct_password = "password123"; // Change this to the actual password

// Handle login form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = htmlspecialchars(trim($_POST["username"]));
    $password = htmlspecialchars(trim($_POST["password"]));

    // Check if the username and password match the hardcoded values
    if ($username === $correct_username && $password === $correct_password) {
        // Redirect to homepage on successful login
        header("Location: index_ad.html");
        exit;
    } else {
        $error_message = "Invalid username or password";
    }

    // Redirect back to login page with error message
    header("Location: admin.php?error=" . urlencode($error_message));
    exit;
}
?>

