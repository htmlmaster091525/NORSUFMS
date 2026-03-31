<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Add Event</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        form {
            max-width: 500px;
            margin: 0 auto;
        }
        input, button {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
        }
    </style>
</head>
<body>
    <h2>Admin - Add Event</h2>
    <form method="POST" action="add_event.php">
        <label for="title">Event Title:</label>
        <input type="text" id="title" name="title" required>
        
        <label for="start">Start Date and Time:</label>
        <input type="datetime-local" id="start" name="start" required>
        
        <label for="className">Color (Optional):</label>
        <input type="text" id="className" name="className" placeholder="e.g., event-red">
        
        <button type="submit">Add Event</button>
    </form>
</body>
</html>
