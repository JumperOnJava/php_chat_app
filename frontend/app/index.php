<?php

use backend\Controllers\CommunityController;
use backend\Controllers\UserController;
use backend\Views\CommunityView;

require_once __DIR__ . '/../../vendor/autoload.php';

$authToken = $_COOKIE['auth_token'] ?? null;

function fail_logout()
{
    setcookie("auth_token", "", time() - 10000);
    header("Location: ../index");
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
    <script src="htmx.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

    <style>

        * {
            font-family: "Montserrat", sans-serif;
            font-optical-sizing: auto;
            font-weight: <weight>;
            font-style: normal;
        }
    </style>
</head>
<body class="m-0 p-0 h-screen">
<div id="app-container" class="h-full">
    <div id="main" class="flex h-full">
        <div id="left" class="flex flex-col items-center py-2.5 gap-4 border-r border-black pl-4 pr-4 bg-gray-950 max-w-[400px]">
            <div class="max-16 border cursor-pointer pt-2 pb-2 pr-4 pl-4 rounded-md bg-orange-700 w-full text-center wrap-break-word"
                 hx-get='user_page'
                 hx-target='#community_body'
                 hx-swap='innerHTML'
                 title='User'>
                You
            </div>
            <?php
            foreach ($communities as $community) {
                $communityView = new CommunityView($community);
                echo $communityView->render_select_button();
            }
            ?>
            <div class="max-16 border cursor-pointer  pt-2 pb-2 pr-4 pl-4 rounded-md bg-orange-400 w-full text-center wrap-break-word"
                    hx-get='community_add'
                    hx-target='#community_body'
                    hx-swap='innerHTML'
                    title='Join Community'>
                Add Community
            </div>
        </div>
        <div id="community_body" class="flex h-full w-full bg-gray-900"></div>
    </div>
</div>

<script src="../js/common.js"></script>
<script>

    function logout() {
        deleteCookie('auth_token');
        window.location.href = 'index';
    }

    const placeholder = "placeholder.webp";

    function handleImageError(img) {
        if (!img.dataset.fallback) {
            img.dataset.fallback = "true";
            img.src = placeholder;
        }
    }

    function processImage(img) {
        if (!img.src || img.src.trim() === "" || img.src === window.location.href) {
            handleImageError(img);
        } else {
            img.addEventListener("error", () => handleImageError(img));
        }
    }

    function scanAndProcessImages(root = document) {
        const images = root.querySelectorAll("img");
        images.forEach(processImage);
    }

    document.addEventListener("DOMContentLoaded", () => {
        scanAndProcessImages();
    });

    document.body.addEventListener("htmx:afterSwap", (event) => {
        scanAndProcessImages(event.target);
    });

</script>
</body>
</html>
