<?php

use backend\Controllers\MemberController;
use backend\Controllers\PostController;
use backend\Controllers\UserController;

require_once __DIR__ . '/../vendor/autoload.php';

require_once 'handle_image_upload.php';

$token = $_COOKIE["auth_token"] ?? null;
$postId = $_POST['post_id'] ?? null;

$user = UserController::getUserByToken($token);
$post = PostController::getPostById($postId);
$member = MemberController::getMemberById($post->author_member_id);

$controller = new PostController($post);
if($post->author_user_id == $user->id || ($post->type = 'official' && str_contains($member->role, "admin") ) ) {
    $updatedPost = $controller->publish();
}

echo "";