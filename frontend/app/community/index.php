<?php

use backend\Controllers\CommunityController;
use backend\Controllers\MemberController;
use backend\Controllers\UserController;
use backend\Views\CommunityView;

$cm_id = $_GET['cm_id'];
$edit = isset($_GET['edit']);

require_once __DIR__ . '/../../../vendor/autoload.php';

$community = CommunityController::getCommunityByAnyId($cm_id);
$communityView = new CommunityView($community);
$token = $_COOKIE['auth_token'];
$user = UserController::getUserByToken($token);
$member = MemberController::getMemberByCommunityAndUser($community, $user);

$isAdmin = $member->isAdmin();

echo $communityView->render_init_page($isAdmin, $edit);

?>

