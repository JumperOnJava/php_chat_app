<?php

use backend\Controllers\CommunityController;
use backend\Controllers\MemberController;
use backend\Controllers\UserController;
use backend\Views\PostView;

require_once __DIR__ . '/../../../../vendor/autoload.php';

$cm_id = $_GET["cm_id"];
$type = $_GET["type"];

try {
    $user = UserController::getUserByToken($_COOKIE["auth_token"]);
    $community = CommunityController::getCommunityByAnyId($cm_id);
    $member = MemberController::getMemberByCommunityAndUser($community, $user);

    $community_controller = new CommunityController($community);

    $posts = $community_controller->getPosts($type, $member, $user);


} catch (Exception $e) {
    echo $e->getMessage();
    exit;
}

?>

<div class='flex-1 min-w-4xl w-full flex-col items-stretch' id='post_body'>
    <?php
    if($type == 'community' || str_contains($member->role, 'admin')){
        echo "
        <div hx-post='../../api/create_post' hx-vals='{\"cm_id\":\"$cm_id\",\"type\":\"$type\"}' hx-swap='innerHTML' hx-target='#post_body' class='max-w-4xl m-auto p-4'>
            <div class='bg-black/70 text-white p-4 text-center text-middle hover:bg-black/40 rounded-2xl'>New post</div>
        </div>
        ";
    }
    ?>
    <?php
    foreach ($posts as $post) {
        $view = new PostView($post);
        echo $view->render_preview();
    }
    ?>
</div>