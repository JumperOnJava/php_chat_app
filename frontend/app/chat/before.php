<?php
use backend\Models\ChatModel;
use backend\Views\ChatView;

require_once __DIR__ . '/../../../vendor/autoload.php';

$ch_id = $_GET['ch_id'] ?? null;
$before = $_GET['before'] ?? null;
$amount = $_GET['amount'] ?? 10;

if (!$ch_id) {
    http_response_code(400);
    return "Missing chat ID";
}

$chat_model = new ChatModel();
$chat_model->id = $ch_id;

$chat_view = new ChatView($chat_model);
echo $chat_view->render_before($before, $amount);



