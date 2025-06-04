<?php
$authToken = $_COOKIE['auth_token'] ?? null;
if(empty($authToken)) {
    $authToken = null;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat App</title>
    <script src="axios.js"></script>
</head>
<body>
<h1>Welcome to Chat App</h1>
<div id="content">
    <?php if ($authToken): ?>
    <p>You are logged in!</p>
    <a href="app">Go to Chat App</a>
    <br><br>
    <button onclick="logout()">Logout</button>
    <?php else: ?>
    <p>Please log in or register to continue.</p>
    <a href="login">Login</a>
    <br><br>
    <a href="register">Register</a>
    <?php endif; ?>
</div>

<script src="js/common.js"></script>
<script>
    function logout() {
        deleteCookie('auth_token');
        location.reload();
    }
</script>
</body>
</html>
