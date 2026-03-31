
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="regstyles.css">
</head>
<body>
    <div class="form-container">
        <h1>Register</h1>
        <form method="POST" action="register.php">
            <label for="Fname">First Name:</label>
            <input type="text" id="Fname" name="Fname" required>

            <label for="Lname">Last Name:</label>
            <input type="text" id="Lname" name="Lname" required>

            <label for="ID">ID:</label>
            <input type="text" id="ID" name="ID" required>

            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
            <center>
            <button type="submit">Register</button>
            </center>
        </form>
        <p>Already have an account? <a href="login.php">Login here</a>.</p>
    </div>
</body>
</html>


<?php
require 'database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $Fname = $_POST['Fname'];
    $Lname = $_POST['Lname'];
    $ID = $_POST['ID'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    
        // Check if all fields are filled
        if (!empty($Fname) && !empty($Lname) && !empty($ID) && !empty($username) && !empty($password)) {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
            $stmt = $conn->prepare("INSERT INTO register (Fname, Lname, ID, username, password) VALUES (:Fname, :Lname,:ID, :username, :password)");
            
            try {
                $stmt->execute(['Fname' => $Fname, 'Lname' => $Lname,'ID' => $ID, 'username' => $username, 'password' => $hashedPassword]);
                header("Location: login.php");
            } catch (PDOException $e) {
                echo "Error: " . $e->getMessage();
            }
        } else {
            echo "All fields are required!";
        }
    }
    ?>
    
   
