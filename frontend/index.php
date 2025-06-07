<?php

use backend\Controllers\UserController;
require_once __DIR__ . '/../vendor/autoload.php';

$authToken = $_COOKIE["auth_token"] ?? null;
if (isset($_COOKIE['auth_token'])) {
    try{
        UserController::getUserByToken($_COOKIE['auth_token']);
        header("Location: app");
    }
    catch (Exception $e){
        $authToken = null;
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
    <title>Chat App</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="axios.js"></script>
</head>
<body class="bg-gray-900 min-h-screen flex items-center justify-center text-white">
<div class="flex flex-col w-full max-w-md gap-6">
    <div class="text-center">
        <h1 class="text-3xl font-bold text-white mb-2">Welcome to Chat App</h1>
        <p class="text-gray-300">Connect with your community</p>
    </div>

    <div class="overflow-hidden flex rounded-2xl flex-col bg-gray-950 p-6">
        <div id="content">
            <?php if ($authToken): ?>
                <div class="flex flex-col gap-4 text-center">
                    <div class="text-green-400 font-medium text-lg">
                        You are logged in!
                    </div>

                    <div class="flex flex-col gap-3">
                        <a href="app" class="bg-orange-500 hover:bg-orange-600 transition-colors p-3 rounded-xl font-medium text-white text-center">
                            Go to Chat App
                        </a>

                        <button onclick="logout()" class="bg-red-500 hover:bg-red-600 transition-colors p-3 rounded-xl font-medium text-white">
                            Logout
                        </button>
                    </div>
                </div>
            <?php else: ?>
                <div class="flex flex-col gap-4 text-center">
                    <div class="text-gray-300 mb-2">
                        Please log in or register to continue.
                    </div>

                    <div class="flex flex-col gap-3">
                        <a href="login" class="bg-orange-500 hover:bg-orange-600 transition-colors p-3 rounded-xl font-medium text-white text-center">
                            Login
                        </a>

                        <a href="register" class="bg-gray-700 hover:bg-gray-600 transition-colors p-3 rounded-xl font-medium text-white text-center">
                            Register
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="text-center text-gray-500 text-sm">
        <p>Join communities, share conversations</p>
    </div>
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