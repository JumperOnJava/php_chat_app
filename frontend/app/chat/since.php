<?php
use backend\Controllers\ChatController;
use backend\Controllers\UserController;
use backend\Models\ChatModel;
use backend\Views\ChatView;
use backend\Views\MessageView;

require_once __DIR__ . '/../../../vendor/autoload.php';

$ch_id = $_GET['ch_id'] ?? null;
$since = $_GET['since'] ?? null;
$auth_token = $_COOKIE['auth_token'] ?? null;

$user = UserController::getUserByToken($auth_token);

if (!$ch_id) {
    http_response_code(400);
    return "Missing chat ID";
}

$chat_model = new ChatModel();
$chat_model->id = $ch_id;

$chat_view = new ChatView($chat_model);
echo $chat_view->render_since($since, $user->id);