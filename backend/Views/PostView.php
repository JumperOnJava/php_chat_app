<?php

namespace backend\Views;

use backend\Controllers\ChatController;
use backend\Controllers\PostController;
use backend\Models\PostModel;
use backend\Models\RenderMessageModel;
use backend\Models\RenderPostModel;

class PostView
{
    private RenderPostModel $post;

    /**
     * @throws \Exception
     */
    public function __construct(PostModel $post)
    {
        if ($post instanceof RenderPostModel) {
            $this->post = $post;
        } else {
            $this->post = RenderPostModel::fromPost($post);
        }
    }

    private function wrap($content)
    {
        return "
        <div class='max-w-4xl m-auto bg-black/70 rounded-2xl text-white mt-4 mb-4 pb-1'>
        $content
        </div wrapdiv>
        ";
    }

    public function render_preview(): string
    {
        $content = $this->render_preview_inner();
        $content = "
        
        <button class='flex flex-1 flex-row w-full mt-1 mb-1' hx-get='community/news/post?post_id={$this->post->id}' hx-target='#post_body' hx-swap='innerHTML'>$content</button>
        
        ";
        $content = $this->wrap($content);
        return $content;
    }

    private function render_preview_inner(): string
    {
        return "
<div class='flex flex-1 flex-row w-full p-4 gap-2 items-start text-left '>
    <div class=''>
        <img src='{$this->post->preview_image}' class='w-32 h-24 object-contain rounded-md'>
    </div>
    <div class='flex flex-col'>
        <div class='text-lg font-medium'>
            {$this->post->preview_name}
        </div>
        <div>
            {$this->post->preview_description}
        </div>
        <div class='flex-1'></div>
    </div>
    <div class='flex-1'></div>
    <div class='flex flex-col text-sm text-neutral-400 items-right text-right'>
        <div>Author: {$this->post->author_user->display_name}</div>
        <div>{$this->post->date}</div>
    </div>
</div>
    
    ";
    }

    public function render_preview_edit(): string
    {
        return "
<form 
  class='flex flex-1 flex-row mt-1 mb-1 p-2 gap-2 items-start text-left p-4'
  hx-post='../../api/update_post'
  hx-target='#post_body'
  hx-swap='innerHTML'
  enctype='multipart/form-data'
>
    <input type='hidden' name='post_id' value='{$this->post->id}'>

    <div class='flex flex-col items-start text-black'>
        <img src='{$this->post->preview_image}' class='w-32 h-24 object-contain rounded-md mb-1'>
        
        <input 
          type='text' 
          name='preview_image' 
          value='{$this->post->preview_image}' 
          class='w-32 text-xs mb-1 text-white border border-white pl-1 pr-1 rounded' 
          placeholder='Image URL'
        >
        
        <input 
          type='file' 
          name='preview_image_file' 
          accept='image/*' 
          class='w-32 text-xs text-white border border-white pl-1 pr-1 rounded'
        >
    </div>

    <div class='flex flex-col flex-1 gap-1 '>
        <input 
          type='text' 
          name='preview_name' 
          value='{$this->post->preview_name}' 
          class='text-lg font-medium text-white border border-white pl-1 pr-1 rounded bg-transparent focus:outline-none' 
          placeholder='Title'
        >

        <textarea 
          name='preview_description' 
          class='text-black bg-transparent resize-none focus:outline-none text-white border border-white pl-1 pr-1 rounded' 
          placeholder='Description'
        >{$this->post->preview_description}</textarea>

        <div class='flex-1'></div>

        <div class='flex gap-2 mt-2'>
            <button 
              type='submit' 
              class='px-3 py-1 bg-blue-500 text-white text-sm rounded'
            >
              Save preview
            </button>

            <button 
              type='button' 
              class='px-3 py-1 bg-neutral-400 text-white text-sm rounded'
              hx-get='community/news/post?post_id={$this->post->id}&dest=1'
              hx-target='#post_body'
              hx-swap='innerHTML'
            >
              Cancel changes
            </button>
            <div class='flex-1'></div>
            <button 
              type='button' 
              class='px-3 py-1 bg-red-400 text-white text-sm rounded'
              hx-post='../../api/delete_post'
              hx-vals='{\"post_id\":\"{$this->post->id}\"}'
              hx-target='#post_body'
              hx-confirm='Do you really want to delete this post?'
              hx-swap='innerHTML'
            >
              Delete post
            </button>
        </div>
    </div>
</form>

";
    }

    //dest = display edit suggetion text
    public function render_post($dest): string
    {
        $content = "";

        $content .= "<div>";

        if ($dest) {
            $content .= $this->render_preview_edit();
            $content .= "<button class='border-0 bg-transparent text-neutral-400 hover:underline ml-8' hx-trigger='click' hx-target='#post_body' hx-swap='innerHTML' hx-get='community/news/post?post_id={$this->post->id}'>Finish edit</button>";
        } else {
            $content .= $this->render_preview_inner();
            $content .= "<button class='border-0 bg-transparent text-neutral-400 hover:underline ml-8' hx-trigger='click' hx-target='#post_body' hx-swap='innerHTML' hx-get='community/news/post?post_id={$this->post->id}&dest=1'>Edit</button>";
        }

        $content .= "</div>";
        $content .= "<div class='gap-8 p-8 pt-8 pb-8' id='post_elements'>";

        $post_controller = new PostController($this->post);
        $post_elements = $post_controller->getPostElements();
        $dest_text = $dest ? "dest=1&" : "";
        foreach ($post_elements as $post_element) {
            $content .= "<div hx-trigger='intersect' hx-swap='outerHTML' class='h-30' hx-get='community/news/element?{$dest_text}el_id=$post_element->id'></div>";
        }
        $content .= "</div>";
        if ($dest) {
            $content .= "<div class='self-stretch text-center hover:color-neutral-500 border rounded-md p-2 m-4' hx-target='#post_elements' hx-swap='beforeend' hx-post='../../api/create_element' hx-vals='{\"post_id\":\"{$this->post->id}\"}'>Add element</div>";
        }

        if ($this->post->visible == 0) {
            $content .= "<div class='self-stretch text-center hover:color-neutral-500 border rounded-md p-2 m-4' hx-target='this' hx-swap='outerHTML' hx-post='../../api/publish_post' hx-vals='{\"post_id\":\"{$this->post->id}\"}'>Publish</div>";
        } else {
            $chat = ChatController::getChatById($this->post->comments_chat_id);
            $chatView = (new ChatView($chat))->render_default();
            $content .= "
            <div class='pt-4 pl-4 pr-4 flex flex-col gap-4 items-center'>
                <h1 class='font-medium text-xl'>Comments: </h1>
                $chatView
            </div>
            ";
        }

        $content .= " 
<script>
async function posts_move(pos, elementId) {
    console.log('pos:', pos, ', elementid', elementId);
    const container = document.getElementById('post_elements');
    const children = Array.from(container.children);
    
    const index = children.findIndex(el => el.id === 'element' + elementId);
    if (index === -1) return; 

    const targetIndex = index + pos;
    
    if (targetIndex < 0 || targetIndex >= children.length) return;

    const element = children[index];
    const other = children[targetIndex];

    // Move the element in the DOM
    if (pos === 1) {
        container.insertBefore(other, element);
    } else if (pos === -1) {
        container.insertBefore(element, other);
    }

    // Update the entire order based on current DOM state
    await updateElementOrder();
}

async function updateElementOrder() {
    const container = document.getElementById('post_elements');
    const children = Array.from(container.children);
    
    const order = children.map(el => +el.id.replace('element', ''));
    
    //0+ is to shut up intellij error 
    const postId = 0+{$this->post->id};
    
    try {
        await axios.post('../../api/post_update_order', {
            post_id: postId,
            order: order
        });
        console.log('Order updated successfully');
    } catch (error) {
        console.error('Order update failed:', error);
    }
}

</script>

";

        $content = $this->wrap($content);
        return $content;
    }
}