<?php

namespace backend\Views;

use backend\Controllers\MemberController;
use backend\Controllers\UserController;
use backend\Models\MemberModel;
use backend\Models\MessageModel;
use backend\Models\RenderMessageModel;

class MessageView {
    private RenderMessageModel $message;

    /**
     * @throws \Exception
     */
    public function __construct(MessageModel $message) {
        if($message instanceof RenderMessageModel) {
            $this->message = $message;
        }
        else{
            $this->message = RenderMessageModel::fromMessage($message);
        }
    }

    public function render_default(): string { return "
<div class='bg-neutral-100 border-radius-4 p-2 mt-1 mb-1'>
    <div class='flex flex-row gap-4'>
        <div class='text-sm text-neutral-600'>{$this->message->author_user->display_name}</div>
        <div class='text-sm text-neutral-300'>{$this->message->date}</div>
        <div class='text-sm text-neutral-300'>{$this->message->id}</div>
    </div>
    <div>{$this->message->message}</div>
</div>"
        ;}
}