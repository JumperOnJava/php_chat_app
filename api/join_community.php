<?php

use backend\Controllers\CommunityController;
use backend\Controllers\MemberController;
use backend\Controllers\UserController;

require_once __DIR__ . '/../vendor/autoload.php';

if($_SERVER["REQUEST_METHOD"] != "POST") {
    http_response_code(405);
    return;
}

$body = json_decode(file_get_contents('php://input'));
try {
    $user = UserController::getUserByToken($_COOKIE["auth_token"]);
    echo json_encode([
        'token' => $user->token,
    ]);
    $community = CommunityController::getCommunityByAnyId($body->string_id);
    MemberController::createMember($community, $user);
} catch (Exception $e) {
    http_response_code(400);
    echo $e->getMessage();
}