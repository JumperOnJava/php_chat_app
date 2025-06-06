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

    public function render_default(): string
    {
        $content = "";

        $now = date('Y-m-d H:i:s');

        $before = $this->render_before($now, 10);
        $since = $this->render_since($now);
        $content = "
<div class='flex flex-1 flex-col h-full w-full'>
    <div class='flex flex-1 flex-col-reverse overflow-y-auto' id='messages' >
        $since
        $before
    </div>

    <div class='flex flex-0 border p-2 m-2' id='message_input'>
        <form
                hx-post='../../api/sendmessage'
                hx-on::after-request='this.reset()'
                hx-target='#messages'
                hx-swap='none'
                class='w-full flex flex-row align-items-center justify-center'
        >
                <textarea
                        id='message'
                        name='message'
                        rows='2'
                        maxlength='4096'
                        class='block w-full flex flex-1 border-2-black p-2'
                        placeholder='Type your message here...'
                ></textarea>

            <input type='hidden' name='ch_id' value='{$this->model->id}'>
            <input type='submit' value='Send' class='w-20 align-self-stretch bg-neutral-200 m-2 rounded-xl'>
        </form>
    </div>
</div>";

        return $content;
    }

    public function render_before($before_time, $amount = 10): string
    {
        $chat_controller = new ChatController($this->model);
        $messages = $chat_controller->getMessagesBefore($amount, $before_time);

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

    public function render_since($since_time): string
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

        $messages = $chat_controller->getMessagesSince($since_time);
        $content = "";



        if (count($messages) !== 0) {
            $now = date('Y-m-d H:i:s', time()+3600*3);
        }
        else{
            $now = $since_time;
        }

       $content .= "<div hx-target='this' hx-swap='outerHTML' hx-trigger='load delay:1s' hx-get='chat/since?ch_id={$this->model->id}&since=$now' id='new-messages-loader'>  </div>";

        foreach ($messages as $message) {
            $messageView = new MessageView($message);
            $content .= $messageView->render_default();
        }


        return $content;
    }
}