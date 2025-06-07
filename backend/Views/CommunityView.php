<?php

namespace backend\Views;

use backend\Controllers\CommunityController;
use backend\Models\CommunityModel;
use backend\Models\MemberUserModel;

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
            $content .= "
            <div class='flex flex-col gap-4 pt-2 pb-2'>
                <button hx-target='#chat_list' hx-swap='outerHTML' hx-get='community/chats?cm_id=$cm_id' class='rounded-md p-2 flex-1 bg-emerald-200'>Exit edit mode</button>
                <button hx-target='#chat_list_list' hx-swap='beforeend' hx-post='../../api/create_chat' hx-vals='{\"cm_id\":\"$cm_id\"}'  class='rounded-md p-2 flex-1 bg-sky-200'>New chat</button>
            </div>";
            foreach ($chats as $chat) {
                $chatView = new ChatView($chat);
                $content .= $chatView->render_list_edit();
            }
        } else {
            if ($viewerIsAdmin) {
                $content .= "<button hx-target='#chat_list' hx-swap='outerHTML' hx-get='community/chats?cm_id=$cm_id&edit=1' class='rounded-md p-2 bg-emerald-200'>Edit</button>";
            }
            foreach ($chats as $chat) {
                $chatView = new ChatView($chat);
                $content .= $chatView->render_list_default();
            }
        }


        $content = "
        <div class='flex flex-1 h-full flex-col overflow-auto' id='chat_list'>
            <div class='flex flex-row bg-black/60 p-2 gap-2 flex-wrap' id='chat_list_list'>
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
        $content = "<button class='max-16 bg-gray-100 cursor-pointer text-center p-3 pt-2 pb-2 rounded-md bg-orange-500 text-white w-full wrap-break-word' 
                    hx-get='community?cm_id={$this->model->id}' 
                    hx-target='#community_body' 
                    hx-swap='innerHTML' 
                    title='button{$this->model->id}'>
                    {$this->model->display_name}
                </button>";
        return $content;
    }

    public function render_init_page($adminView, $edit): string
    {

        $content = $this->render_hello_page($adminView);
        if ($adminView && $edit) {
            $content = $this->render_community_edit_page();
        }
        $userspage = "";
        if ($adminView) {
            $userspage = "
        <button hx-get='community/users?cm_id={$this->model->id} ' hx-target='#community_page' hx-swap='innerHTML'>Users</button>
            ";
        }

        $content = "
<div class='flex flex-col w-full object-contain h-screen'  style='
background-image: url(\"{$this->model->background}\");
  background-size: cover;      /* covers the div, crops if needed */
  background-position: center; /* centers the image */
  background-repeat: no-repeat;


'>
    <div class='flex flex-row bg-black/80 text-white p-4 gap-4 '>
        <button hx-get='community/index?cm_id={$this->model->id} ' hx-target='#community_body' hx-swap='innerHTML' class='font-medium'>{$this->model->display_name}</button>
        <div class='h-full border-l border-orange-500'></div>
        <button hx-get='community/news?type=official&cm_id={$this->model->id} ' hx-target='#community_page' hx-swap='innerHTML'>News</button>
        <button hx-get='community/news?type=community&cm_id={$this->model->id} ' hx-target='#community_page' hx-swap='innerHTML'>Community news</button>
        <button hx-get='community/chats?cm_id={$this->model->id} ' hx-target='#community_page' hx-swap='innerHTML'>Chats</button>
        $userspage
    </div>
    <div class='h-px bg-black'></div>
    <div class='flex-1 overflow-auto h-full' id='community_page'>
        $content
    </div>
</div>
";
        return $content;
    }

    public function render_hello_page($dest): string
    {
        $edit_button = "";
        if ($dest) {
            $edit_button = "
                <button class='pl-6 text-black/30 hover:text-black/60 hover:underline hover:select-pointer text-left' hx-get='community?cm_id={$this->model->id}&edit=1' hx-target='#community_body'>Edit</button>
";
        }
        return "
        <div class='flex-1 flex h-full w-full pl-20 pr-20 max-w-6xl m-auto'>
            <div class='flex flex-1 flex-col m-auto'>
            $edit_button
                <div class='flex flex-1 w-full flex-col bg-black/60 rounded-2xl p-8 min-h-80 text-white m-auto self-center'>
                    <div class='text-4xl font-bold'>{$this->model->display_name}</div>
                    <div class='text-xl' >{$this->model->description}</div>
                </div>
            </div>
        </div>";
    }

    public function render_community_edit_page(): string
    {
        return "
<div class='flex flex-1 flex-col bg-black/60 rounded-2xl p-4 min-h-80 max-w-3xl mt-16 m-auto text-white m-auto self-center m-16'>
    <form 
      class='flex flex-1 flex-row mt-1 mb-1 p-2 gap-2 items-start text-left p-4'
      hx-post='../../api/update_community'
      hx-target='#community_body'
      hx-swap='innerHTML'
      enctype='multipart/form-data'
    >
        <input type='hidden' name='cm_id' value='{$this->model->id}'>
    
        <div class='flex flex-col items-start text-black'>
            <img src='{$this->model->background}' class='w-32 h-24 object-contain rounded-md mb-1'>
            <label for='background' class='text-white'>Background url</label>
            <input 
              type='text' 
              name='background' 
              value='{$this->model->background}' 
              class='w-32 text-xs mb-1 text-white border border-white pl-1 pr-1 rounded' 
              placeholder='Image URL'
            >
            <label for='background' class='text-white'>Background file</label>            
            <input 
              type='file' 
              name='background_file' 
              accept='image/*' 
              class='w-32 text-xs text-white border border-white pl-1 pr-1 rounded'
            >
        </div>
    
        <div class='flex flex-col flex-1 gap-1 '>
            <label class='text-white' for='display_name'>Display Name</label>
            <input 
              type='text' 
              name='display_name' 
              value='{$this->model->display_name}' 
              class='text-lg font-medium text-white border border-white pl-1 pr-1 rounded bg-transparent focus:outline-none' 
              placeholder='Display Name'
            >
            <label class='text-white' for='string_id'>String_id</label>
            <input 
              type='text' 
              name='string_id' 
              value='{$this->model->string_id}' 
              class='text-lg font-medium text-white border border-white pl-1 pr-1 rounded bg-transparent focus:outline-none' 
              placeholder='Unique string ID'
            >
            <label class='text-white' for='description'>Description</label>
            <textarea 
              name='description' 
              rows='20'
              class='text-black bg-transparent resize-none focus:outline-none text-white border border-white pl-1 pr-1 rounded' 
              placeholder='Description'
            >{$this->model->description}</textarea>
    
            <div class='flex-1'></div>
    
            <div class='flex gap-2 mt-2'>
                <button 
                  type='submit' 
                  class='px-3 py-1 bg-blue-500 text-white text-sm rounded'
                >
                  Save
                </button>
    
                <button 
                  type='button' 
                  class='px-3 py-1 bg-neutral-400 text-white text-sm rounded'
                  hx-get='community?cm_id={$this->model->id}'
                  hx-target='#community_body'
                  hx-swap='innerHTML'
                >
                  Cancel changes
                </button>
                <div class='flex-1'></div>
                <button 
                  type='button' 
                  class='px-3 py-1 bg-red-400 text-white text-sm rounded'
                  hx-post='../../api/delete_community'
                  hx-vals='{\"cm_id\":\"{$this->model->id}\"}'
                  hx-target='#community_page'
                  hx-confirm='Do you really want to delete this community?'
                  hx-swap='innerHTML'
                >
                  Delete community
                </button>
            </div>
        </div>
    </form>
</div>
";
    }

    public function render_users_page(): string
    {

        $controller = new CommunityController($this->model);

        $list = $controller->getMemberUsers();

        $content = "<div class='flex flex-col items-stretch max-w-3xl m-auto'>";
        foreach ($list as $memberUser) {
            $content .= $this->renderMemberUser($memberUser);
        }
        $content .= "</div>";

        return $content;
    }

    public function renderMemberUser(MemberUserModel $memberUser): string
    {

        $buttons = [];
        if($memberUser->userModel->id == $this->model->owner_id){
            $buttons[] = "
                    <div
                      class='px-3 py-1 bg-white text-black text-sm rounded'
                     >
                      Owner
                    </div>";
        }
        else if ($memberUser->memberModel->isBanned()) {
            $buttons[] = "
                    <button 
                      type='submit' 
                      class='px-3 py-1 bg-red-500 text-white text-sm rounded'
                      hx-swap='outerHTML' 
                      hx-post='../../api/update_role' 
                      hx-vals='{\"mb_id\":\"{$memberUser->memberModel->id}\",\"cm_id\":\"{$this->model->id}\", \"role\":\"ooc\"}'
                      hx-confirm='Do you want unban this user?'
                    >
                      Unban user
                    </button>";
        }
        else {
            if($memberUser->memberModel->isAdmin()) {
                $buttons[] = "
                    <button 
                      type='submit' 
                      class='px-3 py-1 bg-blue-500 text-white text-sm rounded'
                      hx-swap='outerHTML' 
                      hx-post='../../api/update_role' 
                      hx-vals='{\"mb_id\":\"{$memberUser->memberModel->id}\",\"cm_id\":\"{$this->model->id}\", \"role\":\"member\"}'
                      hx-confirm='Do you want demote this user to member?'
                     >
                      Demote to member
                    </button>";
            }
            else {
                $buttons[] = "
                    <button 
                      type='submit' 
                      class='px-3 py-1 bg-blue-500 text-white text-sm rounded'
                      hx-swap='outerHTML' 
                      hx-post='../../api/update_role' 
                      hx-vals='{\"mb_id\":\"{$memberUser->memberModel->id}\",\"cm_id\":\"{$this->model->id}\", \"role\":\"admin\"}'
                      hx-confirm='Do you want promote this user to admin?'
                    >
                      Promote to admin
                    </button>";
            }
            $buttons[] = "
                    <button 
                      type='submit' 
                      class='px-3 py-1 bg-red-500 text-white text-sm rounded'
                      hx-swap='outerHTML' 
                      hx-post='../../api/update_role' 
                      hx-vals='{\"mb_id\":\"{$memberUser->memberModel->id}\",\"cm_id\":\"{$this->model->id}\", \"role\":\"ooc|banned\"}'
                      hx-confirm='Do you want to ban user from this community?'
                    >
                      Ban user
                    </button>
                    ";
            $buttons[] = "
                    <button 
                      type='submit' 
                      class='px-3 py-1 bg-red-500 text-white text-sm rounded'
                      hx-swap='outerHTML' 
                      hx-post='../../api/update_role' 
                      hx-vals='{\"mb_id\":\"{$memberUser->memberModel->id}\",\"cm_id\":\"{$this->model->id}\", \"role\":\"ooc\"}'
                      hx-confirm='Do you want to kick user from this community?'
                    >
                      Kick user
                    </button>";
        }

        $button_elements = implode("\n", $buttons);

        return "
            <div class='p-2 bg-black/60 pl-4 pr-4 rounded-xl flex flex-row m-4 gap-4 text-white' hx-target='this'>
                <div class='flex-0 flex flex-col'>
                    <div class='text-nowrap'>
                        {$memberUser->userModel->display_name}
                    </div>
                    <div class='text-nowrap'>
                        {$memberUser->userModel->username}                  
                    </div>
                </div>
                
                <div class='flex-1 flex flex-row gap-4 items-center justify-end'>
                    $button_elements
                </div>
            </div>
        ";
    }
}


