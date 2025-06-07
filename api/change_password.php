<?php

use backend\Controllers\UserController;

require_once __DIR__ . '/../vendor/autoload.php';

$token = $_COOKIE['auth_token'];
$user = UserController::getUserByToken($token);

$body = json_decode(file_get_contents('php://input'));

$old_password = $body->old_password;
$new_password = $body->new_password;

$userController = new UserController($user);

try {
    $userController->setPassword($old_password, $new_password);
} catch (Exception $e) {
    http_response_code(409);
    echo ($e->getMessage());
}