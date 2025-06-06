<?php

use backend\Controllers\CommunityController;
use backend\Controllers\MemberController;
use backend\Controllers\PostController;
use backend\Controllers\PostElementController;
use backend\Controllers\UserController;
use backend\Models\PostElementModel;
use backend\Views\PostElementView;

require_once __DIR__ . '/../vendor/autoload.php';

$token = $_COOKIE["auth_token"];

$el_id = $_POST['el_id'];

$user = UserController::getUserByToken($token);
$element = PostElementController::getPostElementById($el_id);
$post = PostController::getPostById($element->post_id);

$controller = new PostElementController($element);

if($post->id == $element->post_id and $post->author_user_id == $user->id) {
    $controller->deleteElement();
}
else{
    http_response_code(403);
    echo "";
}

echo "";
