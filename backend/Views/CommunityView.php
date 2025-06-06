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

    public function render_chat_page(bool $viewerIsAdmin, bool $edit): string
    {
        $controller = new CommunityController($this->model);
        $chats = $controller->getPublicChats();

        $content = "";

        $cm_id = $this->model->id;


        if ($edit) {
            $content .= "<button hx-target='#chat_list' hx-swap='outerHTML' hx-get='community/chats?cm_id=$cm_id' class='border p-2 bg-emerald-200'>Exit edit mode</button>";
            foreach ($chats as $chat) {
                $chatView = new ChatView($chat);
                $content .= $chatView->render_list_edit();
            }
            $content .= "<button hx-target='this' hx-swap='beforebegin' hx-post='../../api/create_chat' hx-vals='{\"cm_id\":\"$cm_id\"}' class='border p-2 bg-sky-200'>New chat</button>";
        } else {
            if ($viewerIsAdmin) {
                $content .= "<button hx-target='#chat_list' hx-swap='outerHTML' hx-get='community/chats?cm_id=$cm_id&edit=1' class='border p-2 bg-emerald-200'>Edit</button>";
            }
            foreach ($chats as $chat) {
                $chatView = new ChatView($chat);
                $content .= $chatView->render_list_default();
            }
        }


        $content = "
        <div class='flex flex-1 h-full flex-col overflow-auto' id='chat_list'>
            <div class='flex flex-row bg-gray-200 p-2 gap-2 flex-wrap'>
                $content                
            </div>
            <div class='h-px bg-black'></div>
            <div id='chat_page' class='flex flex-col flex-1 w-full overflow-auto'></div>
        </div>
        ";

        return $content;
    }

    public function render_select_button(): string
    {
        $content = "<button class='max-16 bg-gray-100 border cursor-pointer text-left p-1 pt-0 pb-0' 
                    hx-get='community?cm_id={$this->model->id}' 
                    hx-target='#community_body' 
                    hx-swap='innerHTML' 
                    title='button{$this->model->id}'>
                    {$this->model->display_name}
                </button>";
        return $content;
    }

    public function render_init_page(): string
    {
        $content = "<div class='flex flex-col w-full'>
    <div class='flex flex-row bg-gray-100 p-4 gap-4'>
        <button hx-get='community/news?type=official&cm_id={$this->model->id} ' hx-target='#community_page' hx-swap='innerHTML'>News</button>
        <button hx-get='community/news?type=community&cm_id={$this->model->id} ' hx-target='#community_page' hx-swap='innerHTML'>Community news</button>
        <button hx-get='community/chats?cm_id={$this->model->id} ' hx-target='#community_page' hx-swap='innerHTML'>Chats</button>
        <button hx-get='community/users?cm_id={$this->model->id} ' hx-target='#community_page' hx-swap='innerHTML'>Users</button>
        <button hx-get='community/index?cm_id={$this->model->id} ' hx-target='#community_page' hx-swap='innerHTML'></button>
    </div>
    <div class='h-px bg-black'></div>
    <div class='flex-1 overflow-auto h-full' style='background-image: url(defaultbackground.jpg); object-fit: cover' id='community_page'>
        
    </div>
</div>
";
        return $content;
    }
}


