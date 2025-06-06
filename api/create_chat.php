<?php

use backend\Controllers\ChatController;
use backend\Controllers\CommunityController;
use backend\Controllers\MemberController;
use backend\Controllers\PostController;
use backend\Controllers\PostElementController;
use backend\Controllers\UserController;
use backend\Models\PostElementModel;
use backend\Views\ChatView;
use backend\Views\PostElementView;
use backend\Views\PostView;

require_once __DIR__ . '/../vendor/autoload.php';

$token = $_COOKIE["auth_token"];
$body = json_decode(file_get_contents('php://input'));
$cm_id = $_POST['cm_id'];

$user = UserController::getUserByToken($token);
$community = CommunityController::getCommunityByAnyId($cm_id);
$member = MemberController::getMemberByCommunityAndUser($community, $user);

if(!str_contains($member->role,"admin"))
{
    http_response_code(403);
    echo 403;
    return;
}

$newPost = ChatController::createChat($community, "New chat", "public");

$view = new ChatView($newPost);

echo $view->render_list_edit();
