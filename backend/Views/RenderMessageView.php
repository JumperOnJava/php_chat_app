<?php

namespace backend\Views;

use backend\Models\RenderMessageModel;

class RenderMessageView {
    private RenderMessageModel $message;

    public function __construct(RenderMessageModel $message) {
        $this->message = $message;
    }

    public function render_default(): string { return "
<div class='bg-neutral-100 border-radius-4 p-2 mt-1 mb-1'>
    <div class='flex flex-row gap-4'>
        <div class='text-sm text-neutral-600'>{$this->message->author_user->display_name}</div>
        <div class='text-sm text-neutral-300'>{$this->message->date}</div>
    </div>
    <div>{$this->message->message}</div>
</div>"
        ;}
}