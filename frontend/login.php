<?php
if (isset($_COOKIE['auth_token'])) {
    header("Location: app");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Chat App</title>
    <script src="axios.js"></script>
</head>
<body>
<h1>Login</h1>
<form id="loginForm">
    <div>
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" required>
    </div>
    <br>
    <div>
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>
    </div>
    <br>
    <button type="submit">Login</button>
</form>

<div id="error-message"></div>

<br>
<a href="index">Back to Home</a>
<br>
<a href="register">Don't have an account? Register</a>

<script src="js/common.js"></script>
<script>
    document.getElementById('loginForm').addEventListener('submit', async function (e) {
        e.preventDefault();

        const username = document.getElementById('username').value;
        const password = document.getElementById('password').value;
        const errorDiv = document.getElementById('error-message');

        try {
            const response = await axios.post('../api/login', {
                username: username,
                password: password
            });

            setCookie('auth_token', response.data.token, 7);
            console.log("response data: "+JSON.stringify(response.data));
            window.location.href = 'app';


        } catch (error) {
            if (error.response.data) {
                errorDiv.innerHTML = '<p style="color: red;">Error: ' + error.response.data + '</p>';
            } else {
                errorDiv.innerHTML = '<p style="color: red;">An error occurred. Please try again.</p>';
            }
        }
    });
</script>
</body>
</html>
