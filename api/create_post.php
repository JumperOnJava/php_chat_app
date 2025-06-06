<?php

use backend\Controllers\CommunityController;
use backend\Controllers\MemberController;
use backend\Controllers\PostController;
use backend\Controllers\PostElementController;
use backend\Controllers\UserController;
use backend\Models\PostElementModel;
use backend\Views\PostElementView;
use backend\Views\PostView;

require_once __DIR__ . '/../vendor/autoload.php';

$token = $_COOKIE["auth_token"];
$body = json_decode(file_get_contents('php://input'));
$cm_id = $_POST['cm_id'];
$type = $_POST['type'];

$user = UserController::getUserByToken($token);
$community = CommunityController::getCommunityByAnyId($cm_id);
$member = MemberController::getMemberByCommunityAndUser($community, $user);

if($type=='official' && !str_contains($member->role,"admin"))
{
    http_response_code(403);
    echo 403;
    return;
}

$newPost = PostController::createPost($type, $community, $member, $user);

$view = new PostView($newPost);

echo $view->render_post(true);
