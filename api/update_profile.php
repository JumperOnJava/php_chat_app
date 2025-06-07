<?php

use backend\Controllers\UserController;

require_once __DIR__ . '/../vendor/autoload.php';

$token = $_COOKIE['auth_token'];
$user = UserController::getUserByToken($token);

$body = json_decode(file_get_contents('php://input'));

$username = $body->username;
$display_name = $body->display_name;
$email = $body->email;

$userController = new UserController($user);

try {
    $userController->update($username, $display_name, $email);
} catch (Exception $e) {
    http_response_code(409);
    throw new Exception($e->getMessage());
}