<?php
use backend\Controllers\ChatController;
use backend\Views\RenderMessageView;

$ch_id = $_GET["ch_id"];
$start = $_GET["start"];
$amount = $_GET["amount"];

require_once __DIR__ . '/../../../vendor/autoload.php';

try {
    $chat = ChatController::getChatById($ch_id);
    $chat_controller = new ChatController($chat);
    $messages = $chat_controller->getMessagesAndAuthors($amount, $start, );
} catch (Exception $e) {
    http_response_code(404);
    echo "<h1>404 Not Found {$e->getMessage()}</h1>";
    exit;
}


?>



    <?php foreach ($messages as $message) {
        $messageView = new RenderMessageView($message);
        echo $messageView->render_default();
    } ?>

    <?php
    if(count($messages) !== 0){
        $newStart = $start+$amount;
        echo "
                <div hx-target='this' hx-swap='outerHTML' hx-trigger='intersect' hx-get='chat/messages?ch_id=$ch_id&start=$newStart&amount=$amount'></div>
            ";
    }
    ?>
