<?php


use backend\Controllers\CommunityController;
use backend\Controllers\MemberController;
use backend\Controllers\PostController;
use backend\Controllers\PostElementController;
use backend\Controllers\UserController;
use backend\Views\PostElementView;

require_once __DIR__ . '/../../../../vendor/autoload.php';

$el_id = $_GET['el_id'];
//display edit suggetion text
$dest = isset($_GET['dest']);
$force_edit = $_GET['force_edit'] ?? null;
$token = $_COOKIE['auth_token'];

$post_element = PostElementController::getPostElementById($el_id);

$user = UserController::getUserByToken($token);
$post = PostController::getPostById($post_element->post_id);
$community = communityController::getCommunityByAnyId($post->community_id);
$member = MemberController::getMemberByCommunityAndUser($community, $user);


$element_view = new PostElementView($post_element);
$userIsAuthor = $member->id === $post->author_member_id;
$userIsCommunityAdmin = str_contains($member->role, "admin");
$postIsOfficial = $post->type == 'official';

$canEdit = $userIsAuthor || ($postIsOfficial && $userIsCommunityAdmin);

if($canEdit && isset($force_edit)){
    echo $element_view->render_edit($force_edit);
}
else{
    echo $element_view->render_content($canEdit && $dest);
}
?>