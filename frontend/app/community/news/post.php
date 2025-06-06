<?php

use backend\Controllers\CommunityController;
use backend\Controllers\MemberController;
use backend\Controllers\PostController;
use backend\Controllers\UserController;
use backend\Views\PostElementView;
use backend\Views\PostView;

require_once __DIR__ . '/../../../../vendor/autoload.php';

$post_id = $_GET['post_id'];
$token = $_COOKIE['auth_token'];
//dest = display edit suggetion text
$dest = isset($_GET['dest']);

$user = UserController::getUserByToken($token);
$post = PostController::getPostById($post_id);
$community = communityController::getCommunityByAnyId($post->community_id);
$member = MemberController::getMemberByCommunityAndUser($community, $user);

$post_controller = new PostController($post);
$post_elements = $post_controller->getPostElements();

$post_view = new PostView($post);
echo $post_view->render_post($dest);

?>

