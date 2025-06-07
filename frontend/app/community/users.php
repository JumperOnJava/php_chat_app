<?php

use backend\Controllers\CommunityController;
use backend\Controllers\MemberController;
use backend\Controllers\UserController;
use backend\Views\CommunityView;

require_once __DIR__ . '/../../../vendor/autoload.php';

$token = $_COOKIE['auth_token'];
$cm_id = $_GET['cm_id'];

$user = UserController::getUserByToken($token);
$community = CommunityController::getCommunityByAnyId($cm_id);
$member = MemberController::getMemberByCommunityAndUser($community,$user);

if(!$member->isAdmin()){
    http_response_code(403);
    echo "unauthorized";
    exit;
}

$view = new CommunityView($community);
echo $view->render_users_page();
