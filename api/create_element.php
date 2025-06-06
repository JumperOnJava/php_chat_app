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

$post_id = $_POST['post_id'];

$user = UserController::getUserByToken($token);
$post = PostController::getPostById($post_id);


$newElement = PostElementController::createPostElement($post, "text", "Example text");
$controller = new PostElementController($newElement);


$view = new PostElementView($newElement);

echo $view->render_edit('text');
