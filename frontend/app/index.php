<?php

use backend\Controllers\CommunityController;
use backend\Controllers\UserController;

require_once __DIR__ . '/../../vendor/autoload.php';

$authToken = $_COOKIE['auth_token'] ?? null;

function fail_logout()
{
    setcookie("auth_token", "", time() - 10000);
    header("Location: index");
    exit;
}

if (!$authToken) {
    fail_logout();
}
try {
    $user = UserController::getUserByToken($authToken);
} catch (Exception $e) {
    echo $e->getMessage();
    $user = null;
}

if (!$user) {
    fail_logout();
}

$user_controller = new UserController($user);
$communities = $user_controller->getCommunities();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat App</title>
    <script src="../axios.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://unpkg.com/htmx.org@2.0.4"></script>
    <style>
        input, textarea, select {
            margin: 0;
            padding: 0px 4px;
            border: 1px solid #767676;
            background-color: white;
            border-radius: 4px;
        }
    </style>
</head>
<body class="m-0 p-0 h-screen">
<div id="app-container" class="h-full">
    <div id="main" class="flex h-full">
        <div id="left" class="w-[60px] flex flex-col items-center py-2.5 gap-[15px] border-r border-black">
            <?php
            foreach ($communities as $community) {
                echo "<button class='w-10 h-10 rounded-full bg-gray-500 border-none cursor-pointer' 
                    hx-get='community?cm_id={$community->id}' 
                    hx-target='#community_body' 
                    hx-swap='innerHTML' 
                    title='button{$community->id}'>
                    {$community->display_name}
                </button>";
            }
            ?>
            <button class="w-10 h-10 rounded-full bg-gray-500 border-none cursor-pointer"
                    hx-get='community_add'
                    hx-target='#community_body'
                    hx-swap='innerHTML'
                    title='Join Community'>
                +
            </button>
        </div>
        <div id="community_body" class="flex h-full w-full"></div>
    </div>
</div>

<script src="../js/common.js"></script>
<script>
    function logout() {
        deleteCookie('auth_token');
        window.location.href = 'index';
    }
</script>
</body>
</html>
