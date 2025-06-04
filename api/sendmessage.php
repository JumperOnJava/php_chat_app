<?php

use backend\Controllers\ChatController;
use backend\Controllers\CommunityController;
use backend\Controllers\MemberController;
use backend\Controllers\MessageController;
use backend\Controllers\UserController;
use backend\Views\RenderMessageView;

require_once __DIR__ . '/../vendor/autoload.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo '<div class="text-red-600">Method Not Allowed</div>';
    exit;
}

try {
    $user = UserController::getUserByToken($_COOKIE["auth_token"]);

    $message = htmlspecialchars(trim($_POST['message']));
    $ch_id = htmlspecialchars(trim($_POST['ch_id']));

    if(empty($message)) {
        echo '';
        return;
    }

    $chat = ChatController::getChatById($ch_id);
    $community = CommunityController::getCommunityByAnyId($chat->community_id);

    $member = MemberController::getMemberByCommunityAndUser($community,$user);
    $renderMessage = MessageController::createMessage($message, $member, $user, $chat);

} catch (Exception $e) {
    echo $e->getMessage();
    exit;
}



$responseView = new RenderMessageView($renderMessage);

echo $responseView->render_default();
