<?php

use backend\Controllers\ChatController;
use backend\Controllers\CommunityController;
use backend\Controllers\MemberController;
use backend\Controllers\PostController;
use backend\Controllers\UserController;
use backend\Models\MemberUserModel;
use backend\Models\UserModel;
use backend\Views\ChatView;
use backend\Views\CommunityView;
use backend\Views\MemberView;
use backend\Views\PostView;

require_once __DIR__ . '/../vendor/autoload.php';

require_once 'handle_image_upload.php';

$token = $_COOKIE["auth_token"] ?? null;
$user = UserController::getUserByToken($token);

$mb_id = $_POST['mb_id'] ?? null;
$cm_id = $_POST['cm_id'] ?? null;
$role = $_POST['role'] ?? null;

$community = CommunityController::getCommunityByAnyId($cm_id);
$admin_member = MemberController::getMemberByCommunityAndUser($community, $user);
$target_member = MemberController::getMemberById($mb_id);
$targetMemberController = new MemberController($target_member);

if(!$admin_member->isAdmin() || $target_member->community_id != $community->id)
{
    http_response_code(403);
    echo 403;
    return;
}
$updatedTarget = $targetMemberController->updateRole($role);

$view = new CommunityView($community);

$updatedTargetMemberUser = new MemberUserModel();
$updatedTargetMemberUser->memberModel = $updatedTarget;
$updatedTargetMemberUser->userModel = UserController::getUserByID($updatedTarget->user_id);

if($updatedTargetMemberUser->memberModel->isOOC()){
    return;
}

echo $view->renderMemberUser($updatedTargetMemberUser);