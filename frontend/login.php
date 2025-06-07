<?php

use backend\Controllers\UserController;
require_once __DIR__ . '/../vendor/autoload.php';

if (isset($_COOKIE['auth_token'])) {
    try{
        UserController::getUserByToken($_COOKIE['auth_token']);
        header("Location: app");
    }
    catch (Exception $e){
        setcookie("auth_token", "", time() - 3600);
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Chat App</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="axios.js"></script>
</head>
<body class="bg-gray-900 min-h-screen flex items-center justify-center text-white">
<div class="flex flex-col w-full max-w-md gap-6">
    <div class="text-center">
        <h1 class="text-3xl font-bold text-white mb-2">Login</h1>
        <p class="text-gray-300">Welcome back to Chat App</p>
    </div>

    <div class="overflow-hidden flex rounded-2xl flex-col bg-gray-950 p-6">
        <form id="loginForm" class="flex flex-col gap-4">
            <div class="flex items-center justify-between w-full">
                <label class="flex-1" for="username">Username:</label>
                <input class="flex-1 border border-white rounded px-3 py-2 bg-gray-800 text-white" type="text" id="username" name="username" required>
            </div>

            <div class="flex items-center justify-between w-full">
                <label class="flex-1" for="password">Password:</label>
                <input class="flex-1 border border-white rounded px-3 py-2 bg-gray-800 text-white" type="password" id="password" name="password" required>
            </div>

            <button class="bg-orange-500 hover:bg-orange-600 transition-colors p-3 rounded-xl font-medium text-white mt-2" type="submit">
                Login
            </button>

            <div id="error-message" class="flex flex-row w-full"></div>
        </form>
    </div>

    <div class="flex flex-col gap-3">
        <a href="index" class="text-center text-gray-400 hover:text-white transition-colors">
            Back to Home
        </a>

        <div class="text-center">
            <span class="text-gray-400">Don't have an account? </span>
            <a href="register" class="text-orange-400 hover:text-orange-300 transition-colors font-medium">
                Register
            </a>
        </div>
    </div>
</div>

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
            if (error.response && error.response.data) {
                errorDiv.innerHTML = '<p style="color: red;">Error: ' + error.response.data + '</p>';
            } else {
                errorDiv.innerHTML = '<p style="color: red;">An error occurred. Please try again.</p>';
            }
        }
    });
</script>
</body>
</html>