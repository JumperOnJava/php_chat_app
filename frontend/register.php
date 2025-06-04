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
    <title>Register - Chat App</title>
    <script src="axios.js"></script>
</head>
<body>
<h1>Register</h1>
<form id="registerForm">
    <div>
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required>
    </div>
    <br>
    <div>
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" required>
    </div>
    <br>
    <div>
        <label for="display_name">Display Name:</label>
        <input type="text" id="display_name" name="display_name" required>
    </div>
    <br>
    <div>
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>
    </div>
    <br>
    <div>
        <label for="password_repeat">Repeat Password:</label>
        <input type="password" id="password_repeat" name="password_repeat" required>
    </div>
    <br>
    <button type="submit">Register</button>
</form>

<div id="error-message"></div>

<br>
<a href="index">Back to Home</a>
<br>
<a href="login">Already have an account? Login</a>

<script src="js/common.js"></script>
<script>
    document.getElementById('registerForm').addEventListener('submit', async function (e) {
        e.preventDefault();

        const email = document.getElementById('email').value;
        const username = document.getElementById('username').value;
        const displayName = document.getElementById('display_name').value;
        const password = document.getElementById('password').value;
        const passwordRepeat = document.getElementById('password_repeat').value;
        const errorDiv = document.getElementById('error-message');

        if (password !== passwordRepeat) {
            errorDiv.innerHTML = '<p style="color: red;">Passwords do not match!</p>';
            return;
        }

        try {
            const response = await axios.post('../api/register', {
                email: email,
                username: username,
                display_name: displayName,
                password: password
            });

            setCookie('auth_token', response.data.token, 7);
            window.location.href = 'app';

        } catch (error) {
            console.log("error: "+JSON.stringify(error));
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
