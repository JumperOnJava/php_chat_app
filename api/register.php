<?php

use backend\Controllers\UserController;

require_once __DIR__ . '/../vendor/autoload.php';

if($_SERVER["REQUEST_METHOD"] != "POST") {
    http_response_code(405);
    return;
}

$body = json_decode(file_get_contents('php://input'));
try {
    $user = UserController::register(htmlspecialchars($body->username), htmlspecialchars($body->display_name), htmlspecialchars($body->email), $body->password);
    echo json_encode([
        'token' => $user->token,
    ]);
} catch (Exception $e) {
    http_response_code(400);
    echo $e->getMessage();
}