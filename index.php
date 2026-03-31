<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.1">
    <title>Admin Login</title>

    <!-- Link to CSS file -->
    <link rel="stylesheet" href="admin-login.css">
</head>
<body>

    <div class="mainLoader" id="mainLoader">
        <div class="loader"></div>
    </div>

    <div class="login-container">
        <h2>Welcome Admin</h2>
        <form id="login" method="POST">
            <div class="input-wrapper">
                <input type="text" name="username" placeholder="Username" required>
            </div>
            <div class="input-wrapper">
                <input type="password" name="password" id="password" placeholder="Password" required>
                <span class="toggle-password" onclick="togglePasswordVisibility()">Show</span>
            </div>
            <button type="submit">Login</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" crossorigin="anonymous"></script>

    <script>
        
        function togglePasswordVisibility() {
            const passwordInput = document.getElementById('password');
            const toggleText = document.querySelector('.toggle-password');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleText.textContent = 'Hide';
            } else {
                passwordInput.type = 'password';
                toggleText.textContent = 'Show';
            }
        }

        document.getElementById('login').addEventListener('submit', async e => {
            e.preventDefault();  // Prevent default form submission

            
            const loader = document.getElementById('mainLoader');
            loader.style.display = 'flex';
           
            try {
               
                const response = await fetch('login.php', {
                    method: "POST",
                    headers: { "Content-Type" : "application/json" },
                    body: JSON.stringify({ 'username': e.target.username.value, 'password': e.target.password.value })
                });

                if (response.ok && response.headers.get('Content-Type').includes('application/json')) {
                    const result = await response.json();
                    loader.style.display = 'none'; // Hide loader

                    if (result.success) {
                        window.location.href = 'dashboard.php'; // Redirect to dashboard on success
                        Swal.fire({
                            title: "Authentication Successful",
                            text: result.message,
                            icon: "success"
                        });
                    } else {
                        Swal.fire({
                            title: "Authentication Failed",
                            text: result.message,
                            icon: "error"
                        });
                    }
                } else {
                    const errorText = await response.text();  
                    console.error("Error response:", errorText);
                    loader.style.display = 'none'; 
                    Swal.fire({
                        title: "Error",
                        text: "Something went wrong with the login request.",
                        icon: "error"
                    });
                }
            } catch (error) {
                console.error("Fetch error:", error);
                loader.style.display = 'none'; 
                Swal.fire({
                    title: "Error",
                    text: "An error occurred while making the request.",
                    icon: "error"
                });
            }
        });
    </script>

</body>
</html>
