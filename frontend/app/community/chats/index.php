<?php

use backend\Controllers\CommunityController;

$cm_id = $_GET["cm_id"];

require_once __DIR__ . '/../../../../vendor/autoload.php';

try {
    $community = CommunityController::getCommunityByAnyId($cm_id);
} catch (Exception $e) {
    http_response_code(404);
    echo "<h1>404 Chats Not Found {$e->getMessage()}</h1>";
    exit;
}
$controller = new CommunityController($community);
$chats = $controller->getChats()

?>

<div class="flex flex-1 h-full flex-col">
    <div class="flex flex-row bg-gray-200 p-4 gap-4">
        <?php
            foreach ($chats as $chat) {
                echo "<button class='' hx-get='chat?ch_id={$chat->id}' hx-swap='innerHTML' hx-target='#chat_page'>{$chat->display_name}</button>";
            }
        ?>
    </div>
    <div class="h-px bg-black"></div>
    <div id="chat_page" class="flex flex-col flex-1 w-full overflow-auto"></div>
</div>
