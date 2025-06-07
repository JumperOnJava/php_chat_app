<?php

use backend\Controllers\CommunityController;
use backend\Controllers\MemberController;
use backend\Controllers\UserController;
use backend\Models\MemberUserModel;

require_once __DIR__ . '/../vendor/autoload.php';

if($_SERVER["REQUEST_METHOD"] != "POST") {
    http_response_code(405);
    return;
}

$body = json_decode(file_get_contents('php://input'));
try {
    $user = UserController::getUserByToken($_COOKIE["auth_token"]);
    $community = CommunityController::getCommunityByAnyId($body->string_id);
    try{
        $member = MemberController::getMemberByCommunityAndUser($community, $user);
        if($member->isBanned()){
            http_response_code(403);
            echo "You are banned from this community.";
            exit();
        }
        if(!$member->isOOC()){
            http_response_code(409);
            echo "You are already in this community.";
            exit();
        }
        else{
            $controller = new MemberController($member);
            $controller->updateRole("member");
            exit();
        }
    }
    catch(Exception $e){

    }
    MemberController::createMember($community, $user);

} catch (Exception $e) {
    http_response_code(400);
    echo $e->getMessage();
}