<?php


use backend\Controllers\ChatController;
use backend\Views\RenderMessageView;

$ch_id = $_GET["ch_id"];

require_once __DIR__ . '/../../../vendor/autoload.php';

try {
    $chat = ChatController::getChatById($ch_id);
    $chat_controller = new ChatController($chat);
} catch (Exception $e) {
    http_response_code(404);
    echo "<h1>404 Not Found {$e->getMessage()}</h1>";
    exit;
}


?>

<div class="flex flex-1 flex-col h-full w-full">

    <div class="flex flex-1 flex-col-reverse overflow-y-auto" id="messages" >
        <div hx-target="this" hx-swap="outerHTML" hx-trigger="load" hx-get="chat/messages?ch_id=<?= $ch_id ?>&start=0&amount=10"></div>
    </div>

    <div class="flex flex-0 border p-2 m-2" id="message_input">
        <form
                hx-post="../../api/sendmessage"
                hx-on::after-request="this.reset()"
                hx-target="#messages"
                hx-swap="afterbegin"
                class="w-full flex flex-row align-items-center justify-center"
        >
                <textarea
                        id="message"
                        name="message"
                        rows="2"
                        maxlength="4096"
                        class="block w-full flex flex-1 border-2-black p-2"
                        placeholder="Type your message here..."
                ></textarea>

            <input type="hidden" name="ch_id" value="<?= $ch_id ?>">
            <input type="submit" value="Send" class="w-20 align-self-stretch bg-neutral-200 m-2 rounded-xl">
        </form>
    </div>

</div>