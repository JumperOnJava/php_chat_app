<?php

use backend\Controllers\CommunityController;
use backend\Controllers\MemberController;
use backend\Controllers\UserController;
use backend\Views\CommunityView;

$cm_id = $_GET["cm_id"];
$token = $_COOKIE["auth_token"];
$edit = isset($_GET["edit"]);

require_once __DIR__ . '/../../../vendor/autoload.php';

try {
    $community = CommunityController::getCommunityByAnyId($cm_id);
    $user = UserController::getUserByToken($token);;
    $member = MemberController::getMemberByCommunityAndUser($community, $user);
} catch (Exception $e) {
    http_response_code(404);
    echo "<h1>404 Chats Not Found {$e->getMessage()}</h1>";
    exit;
}

$view = new CommunityView($community);
$isAdminView = str_contains($member->role, "admin");
echo $view->render_chat_page($isAdminView, $edit);