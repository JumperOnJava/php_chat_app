<?php


use backend\Controllers\ChatController;
use backend\Views\ChatView;
use backend\Views\MessageView;

$ch_id = $_GET["ch_id"];

require_once __DIR__ . '/../../../vendor/autoload.php';

try {
    $chat = ChatController::getChatById($ch_id);
    $chatView = new ChatView($chat);
} catch (Exception $e) {
    http_response_code(404);
    echo "<h1>404 Not Found {$e->getMessage()}</h1>";
    exit;
}

echo $chatView->render_default();

?>

