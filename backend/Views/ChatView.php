<?php

namespace backend\Views;

use backend\Controllers\ChatController;
use backend\Controllers\CommunityController;
use backend\Models\ChatModel;
use backend\Models\CommunityModel;

class ChatView
{
    public ChatModel $model;

    public function __construct(ChatModel $model)
    {
        $this->model = $model;
    }

    public function render_default($direction = "up"): string
    {
        $content = "";

        $now = date('Y-m-d H:i:s',time()+3600*3);

        $before = $this->render_before($now, 20);
        $since = $this->render_since($now, 0);

        if($direction == "up"){
            $forward = 'flex-col';
            $backward = 'flex-col-reverse';
        }
        if($direction == "down"){
            $forward = 'flex-col-reverse';
            $backward = 'flex-col';
        }

        $content = "
<div class='flex flex-1 $forward h-full w-full'>
    <div class='flex flex-1 $backward overflow-y-auto p-2' id='messages' >
        $since
        $before
    </div>

    <div class='flex flex-0 bg-black/60 p-3 pb-2 rounded-t-xl' id='message_input'>
        <form
                hx-post='../../api/sendmessage'
                hx-on::after-request='this.reset()'
                hx-target='#new-messages-loader'
                hx-swap='afterend'
                class='w-full flex flex-row align-items-center justify-center gap-3 '
        >
                <textarea
                        id='message'
                        name='message'
                        rows='2'
                        maxlength='4096'
                        class='block w-full flex flex-1 p-2 border rounded-md text-white border-white'
                        placeholder='Type your message here...'
                ></textarea>

            <input type='submit' value='Send' class='w-20 align-self-stretch bg-neutral-200 m-2 rounded-xl'>
            <input type='hidden' name='ch_id' value='{$this->model->id}'>
        </form>
    </div>
</div>";

        return $content;
    }

    public function render_before($before_time, $amount): string
    {
        $chat_controller = new ChatController($this->model);
        file_put_contents("test","req b amount: ".$amount."\n", FILE_APPEND);
        $messages = $chat_controller->getMessagesBefore($amount, $before_time);
        file_put_contents("test","rsp b amount: ".count($messages)."\n", FILE_APPEND);

        $content = "";

        foreach ($messages as $message) {
            $messageView = new MessageView($message);
            $content .= $messageView->render_default();
        }

        if (count($messages) !== 0) {
            $oldest_message_time = end($messages)->date;
            $content .= "<div hx-target='this' hx-swap='outerHTML' hx-trigger='intersect' hx-get='chat/before?ch_id={$this->model->id}&before=$oldest_message_time&amount=$amount'></div>";
        }

        return $content;
    }

    public function render_since($since_time, $viewer_id): string
    {
        $chat_controller = new ChatController($this->model);

        // If no since_time provided, get the latest message time from the current view
        if ($since_time === null) {
            $latest_message = $chat_controller->getLatestMessage();
            if ($latest_message) {
                $since_time = $latest_message->date;
            } else {
                return ""; // No messages exist yet
            }
        }

        file_put_contents("test","req s $since_time "."\n", FILE_APPEND);
        $messages = $chat_controller->getMessagesSince($since_time, $viewer_id);
        file_put_contents("test","rsp s $since_time amount: ".count($messages)."\n", FILE_APPEND);
        $content = "";


        if (count($messages) !== 0) {
            $now = date('Y-m-d H:i:s', time() + 3600 * 3);
        } else {
            $now = $since_time;
        }

        $content .= "<div hx-target='this' hx-swap='outerHTML' hx-trigger='load delay:1s' hx-get='chat/since?ch_id={$this->model->id}&since=$now' id='new-messages-loader'>  </div>";

        foreach ($messages as $message) {
            $messageView = new MessageView($message);
            $content .= $messageView->render_default();
        }


        return $content;
    }

    public function render_list_edit(): string
    {
        $chat = $this->model;
        return "
                <div class='flex flex-col border p-2 mb-2' id='chat_list_$chat->id' hx-vals='{\"ch_id\":\"$chat->id\"}' hx-swap='outerHTML' hx-target='this' >
                    <div class='mb-2 font-semibold'>{$chat->display_name}</div>
                    <form class='flex gap-2 mb-2' hx-post='../../api/update_chat'>
                        <input type='hidden' name='ch_id' value='{$chat->id}'>
                        <input type='text' name='display_name' value='{$chat->display_name}' class='border p-1 flex-1'>
                        <button type='submit' class='border p-1 bg-blue-200'>Rename</button>
                    </form>
                    <button class='border p-1 bg-red-200' hx-post='../../api/delete_chat' hx-confirm='Do you really want to delete chat?'>Delete</button>
                </div>
            ";
    }

    public function render_list_default(): string
    {
        $chat = $this->model;
        return "<button class='hover:bg-gray-100 p-2 border border-gray-50' hx-get='chat?ch_id={$chat->id}' hx-swap='innerHTML' hx-target='#chat_page'>{$chat->display_name}</button>";
    }
}