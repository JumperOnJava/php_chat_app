<?php

namespace backend\Views;

use backend\Controllers\CommunityController;
use backend\Models\CommunityModel;

class CommunityView
{
    public CommunityModel $model;

    public function __construct(CommunityModel $model)
    {
        $this->model = $model;
    }

    public function render_chats()
    {
        $controller = new CommunityController($this->model);
        $chats = $controller->getPublicChats();

        $content = "";

        foreach ($chats as $chat) {
            $content .= "<button class='' hx-get='chat?ch_id={$chat->id}' hx-swap='innerHTML' hx-target='#chat_page'>{$chat->display_name}</button>";
        }

        $content =  "
        <div class='flex flex-1 h-full flex-col'>
            <div class='flex flex-row bg-gray-200 p-4 gap-4'>
                $content                
            </div>
            <div class='h-px bg-black'></div>
            <div id='chat_page' class='flex flex-col flex-1 w-full overflow-auto'></div>
        </div>
        ";

        return $content;
    }
}

?>
