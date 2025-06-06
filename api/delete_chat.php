<?php

use backend\Controllers\ChatController;
use backend\Controllers\CommunityController;
use backend\Controllers\MemberController;
use backend\Controllers\PostController;
use backend\Controllers\UserController;
use backend\Views\ChatView;
use backend\Views\PostView;

require_once __DIR__ . '/../vendor/autoload.php';

require_once 'handle_image_upload.php';

$token = $_COOKIE["auth_token"] ?? null;
$user = UserController::getUserByToken($token);

$ch_id = $_POST['ch_id'] ?? null;

$chat = ChatController::getChatById($ch_id);
$community = CommunityController::getCommunityByAnyId($chat->community_id);
$user = UserController::getUserByToken($token);
$member = MemberController::getMemberByCommunityAndUser($community, $user);
$chatController = new ChatController($chat);

if(!str_contains($member->role,"admin"))
{
    http_response_code(403);
    echo 403;
    return;
}
$chatController->delete();

echo "";