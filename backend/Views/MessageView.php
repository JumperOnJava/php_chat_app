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
<div class='bg-black/50 border-radius-4 p-2 mt-1 mb-1 rounded-md flex flex-0 flex-col'>
    <div class='flex flex-row gap-4'>
        <div class='text-sm text-neutral-300'>{$this->message->author_user->display_name}</div>
        <div class='text-sm text-neutral-400'>{$this->message->date}</div>
        <div class='text-sm text-neutral-400'>{$this->message->id}</div>
    </div>
    <div class='text-sm text-neutral-50 flex-0 text-wrap wrap-anywhere'>{$this->message->message}</div>
</div>"
        ;}
}