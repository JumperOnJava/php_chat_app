<?php

namespace backend\Views;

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
        <div class='max-w-4xl m-auto bg-neutral-200'>
        $content
        </div>
        ";
    }

    public function render_preview(): string
    {
        $content = "
    
<button class='flex flex-1 flex-row w-full bg-neutral-200 mt-1 mb-1 p-2 gap-2 items-start text-left' hx-get='community/news/post?post_id={$this->post->id}' hx-target='#post_body' hx-swap='innerHTML' '>
    <div class=''>
        <img src='{$this->post->preview_image}' class='w-32 h-24'>
    </div>
    <div class='flex flex-col'>
        <div class='text-lg font-medium'>
            {$this->post->preview_name}
        </div>
        <div>
            {$this->post->preview_description}
        </div>
        <div class='flex-1'></div>
        <div class='text-sm text-neutral-400'>{$this->post->date}</div>
    </div>
</button>
    
    ";
        $content = $this->wrap($content);
        return $content;
    }

    public function render_preview_edit(): string {
        return "
<form 
  class='flex flex-1 flex-row bg-neutral-200 mt-1 mb-1 p-2 gap-2 items-start text-left'
  hx-post='../../api/update_post'
  hx-target='#post_body'
  hx-swap='innerHTML'
  enctype='multipart/form-data'
>
    <input type='hidden' name='post_id' value='{$this->post->id}'>

    <div class='flex flex-col items-start'>
        <img src='{$this->post->preview_image}' class='w-32 h-24 mb-1'>
        
        <input 
          type='text' 
          name='preview_image' 
          value='{$this->post->preview_image}' 
          class='w-32 text-xs mb-1' 
          placeholder='Image URL'
        >
        
        <input 
          type='file' 
          name='preview_image_file' 
          accept='image/*' 
          class='w-32 text-xs'
        >
    </div>

    <div class='flex flex-col flex-1 gap-1'>
        <input 
          type='text' 
          name='preview_name' 
          value='{$this->post->preview_name}' 
          class='text-lg font-medium bg-transparent focus:outline-none' 
          placeholder='Title'
        >

        <textarea 
          name='preview_description' 
          class='bg-transparent resize-none focus:outline-none' 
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
              class='px-3 py-1 bg-neutral-400 text-white text-sm rounded'
              hx-post='../../api/delete_post'
              hx-vals='{\"post_id\":\"{$this->post->id}\"}'
              hx-target='#post_body'
              hx-swap='innerHTML'
            >
              Cancel changes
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
            $content .= "<button class='border-0 bg-transparent text-neutral-400 hover:underline' hx-trigger='click' hx-target='#post_body' hx-swap='innerHTML' hx-get='community/news/post?post_id={$this->post->id}'>Finish edit</button>";
        } else {
            $content .= $this->render_preview();
            $content .= "<button class='border-0 bg-transparent text-neutral-400 hover:underline' hx-trigger='click' hx-target='#post_body' hx-swap='innerHTML' hx-get='community/news/post?post_id={$this->post->id}&dest=1'>Edit</button>";
        }

        $content .= "</div><div class='gap-8 p-8 pt-8 pb-8' id='post_elements'>";

        $post_controller = new PostController($this->post);
        $post_elements = $post_controller->getPostElements();
        $dest_text = $dest ? "dest=1&" : "";
        foreach ($post_elements as $post_element) {
            $content .= "<div hx-trigger='intersect' hx-swap='outerHTML' class='h-30' hx-get='community/news/element?{$dest_text}el_id=$post_element->id'></div>";
        }
        $content .= "</div>";
        if($dest){
            $content .= "<div class='self-stretch text-center hover:color-neutral-500 border p-2 m-4' hx-target='#post_elements' hx-swap='beforeend' hx-post='../../api/create_element' hx-vals='{\"post_id\":\"{$this->post->id}\"}'>Add element</div>";
        }

        if($this->post->visible == 0){
            $content .= "<div class='self-stretch text-center hover:color-neutral-500 border p-2 m-4' hx-target='this' hx-swap='outerHTML' hx-post='../../api/publish_post' hx-vals='{\"post_id\":\"{$this->post->id}\"}'>Publish</div>";
        }

        $content .= " <hr></div></div>
<script>
async function posts_move(pos, elementId){
    console.log('pos:',pos,', elementid',elementId);
    const container = document.getElementById('post_elements');
    console.log('pos:',pos,', elementid',elementId);
    const children = Array.from(container.children);
    console.count();
    const index = children.findIndex(el => el.id === 'element'+elementId);
    if (index === -1) return; 

    const targetIndex = index + pos;

    
    if (targetIndex < 0 || targetIndex >= children.length) return;

    const element = children[index];
    const other = children[targetIndex];

    if (pos === 1) {
        container.insertBefore(other, element);
    } else if (pos === -1) {
        container.insertBefore(element, other);
    }

    try {
        await axios.post('../../api/swap_post_elements', {
            init_id: +element.id.replace('element',''),
            other_id: +other.id.replace('element',''),
        });
    } catch (error) {
        console.error(\"Swap failed:\", error);
    }
}   
</script>

";

        $content = $this->wrap($content);
        return $content;
    }
}