<?php

use backend\Controllers\CommunityController;
use backend\Controllers\MemberController;
use backend\Controllers\PostController;
use backend\Controllers\PostElementController;
use backend\Controllers\UserController;

require_once __DIR__ . '/../vendor/autoload.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo '<div class="text-red-600">Method Not Allowed</div>';
    exit;
}

$token = $_COOKIE["auth_token"];
$data = json_decode(file_get_contents("php://input"), true);
$post_id = $data["post_id"];
$post_element_order = $data["order"];

$post = PostController::getPostById($post_id);
$community = CommunityController::getCommunityByAnyId($post->community_id);
$user = UserController::getUserByToken($token);
$member = MemberController::getMemberByCommunityAndUser($community, $user);
if($post->type=='official' && !str_contains($member->role, "admin")){
    http_response_code(403);
    echo '<div class="text-red-600">Permission Denied</div>';
    exit;
}
if($post->type=='community' && $post->author_user_id != $user->id){
    http_response_code(403);
    echo '<div class="text-red-600">Permission Denied</div>';
    exit;
}
for($i = 0; $i < count($post_element_order); $i++){
    PostElementController::setPositions($post_element_order[$i], $i, $post_id);
}

echo "ok";