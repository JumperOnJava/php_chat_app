<?php

use backend\Controllers\CommunityController;
use backend\Controllers\MemberController;
use backend\Controllers\PostController;
use backend\Controllers\UserController;
use backend\Views\PostView;

require_once __DIR__ . '/../vendor/autoload.php';

require_once 'handle_image_upload.php';

$token = $_COOKIE["auth_token"] ?? null;
$cm_id = $_POST['cm_id'] ?? null;

$user = UserController::getUserByToken($token);
$community = CommunityController::getCommunityByAnyId($cm_id);
$controller = new CommunityController($community);


if ($user->id == $community->owner_id) {
    $controller->delete();
}
else{
    http_response_code(403);
    echo "";
}

echo "";