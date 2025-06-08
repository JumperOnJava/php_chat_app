<?php

namespace backend\Views;

use backend\Models\PostElementModel;
use backend\Models\PostModel;
use backend\Models\RenderMessageModel;
use backend\Models\RenderPostModel;

class PostElementView
{
    private PostElementModel $element;

    /**
     * @throws \Exception
     */
    public function __construct(PostElementModel $post)
    {
        $this->element = $post;
    }

    public function wrap(string $orig_content, bool $addMoveButtons)
    {
        $content = $orig_content;

        if($addMoveButtons){
            $content = "
            <div class='flex flex-1 flex-row'>
                <div class='flex-0 flex-col pr-4 h-full w-16 select-none '>
                    <div class='font-size-9xl' onclick='posts_move(-1,{$this->element->id})'>▲</div>
                    <div class='font-size-9xl' onclick='posts_move(+1,{$this->element->id})'>▼</div>
                </div>
                <div class='flex-1 flex-col'>
                    {$content}
                </div>
            <div>
            
            ";
        }

        $content = "<div id='element{$this->element->id}' class='mt-4 mb-4'>$content<hr class='bg-gray-300 border-0 h-px mt-4 mb-4'></div>";

        return $content;
    }

    public function render_content(bool $displayEdit): string
    {
        $filteredContent = htmlspecialchars($this->element->content, ENT_QUOTES);
        $content = "";

        switch ($this->element->element_type) {
            case "image":
                $content .= "<img class='self-center max-h-[40rem] w-full object-contain' src='$filteredContent'>";
                break;
            case "text":
                $content .= "<div>$filteredContent</div>";
                break;
            case "header":
                $content .= "<h1 class='font-medium text-xl'>$filteredContent</h1>";
                break;
        }
        if ($displayEdit) {
            $content .= "<button class='border-0 bg-transparent text-neutral-400 hover:underline' hx-swap='outerHTML' hx-target='#element{$this->element->id}' hx-get='community/news/element?force_edit={$this->element->element_type}&el_id={$this->element->id}'>Edit</button>";
        }

        return $this->wrap($content, $displayEdit);
    }

    public function render_edit(string $type): string
    {
        $content = "";

        $content .= "<div id='element{$this->element->id}'><div class='bg-black/80 p-2 rounded-[1.5rem]'><div class='p-3 border rounded-[1.25rem] '>";

        $content .= $this->render_edit_type_dropdown($type);

        switch ($type ?? $this->element->element_type) {
            case "text":
            case "header":
                $content .= $this->render_text_edit($type ?? $this->element->element_type);
                break;
            case "image":
                $content .= $this->render_image_edit();
                break;
            default:
                $content .= "error: invalid element type for editing";
        }

        $content .= "</div></div></div>";

        return $this->wrap($content, true);
    }

    private function render_edit_type_dropdown(string $type): string
    {

        return "<div class='edit-type-selector'>
                    <label for='edit-type'>Edit as:</label>
                    <select class='text-white'  id='edit-type' hx-get='community/news/element?dest=1&&el_id={$this->element->id}' 
                            hx-include='this' 
                            hx-target='#element{$this->element->id}' 
                            hx-swap='outerHTML'
                            name='force_edit'>
                        <option class='text-black' value='text'" . ($type === 'text' ? ' selected' : '') . ">Text</option>
                        <option class='text-black' value='header'" . ($type === 'header' ? ' selected' : '') . ">Header</option>
                        <option class='text-black' value='image'" . ($type === 'image' ? ' selected' : '') . ">Image</option>
                    </select>
                </div>
                <br>";
    }

    private function render_text_edit(string $elementType): string
    {
        $currentContent = htmlspecialchars($this->element->content, ENT_QUOTES);

        $inputField = $elementType === "text"
            ? "<textarea class='text-white border border-white pl-2 pr-2 rounded' name='content' rows='4' cols='50' required>$currentContent</textarea>"
            : "<input    class='text-white border border-white pl-2 pr-2 rounded' type='text' name='content' value='$currentContent' required>";

        return
            "<form class='flex gap-2 flex-col' hx-post='../../api/update_element' hx-swap='outerHTML' hx-target='#element{$this->element->id}'>
                    <input type='hidden' name='el_id' value='{$this->element->id}'>
                    <input type='hidden' name='type' value='$elementType'>
                    $inputField
                    <br>
                    <div class='flex flex-row w-full gap-4'>
                        <button type='submit' class='px-3 py-1 bg-blue-500 text-white text-sm rounded'>Save</button>
                        <button type='button' class='px-3 py-1 bg-neutral-400 text-white text-sm rounded' hx-get='community/news/element?dest=1&el_id={$this->element->id}' hx-swap='innerHTML' hx-target='#element{$this->element->id}'>Cancel</button>
                        <div class='flex-1'></div>
                        <button class='px-3 py-1 bg-red-400 text-white text-sm rounded' hx-post='../../api/delete_element' hx-swap='outerHTML' hx-vals='{\"el_id\":\"{$this->element->id}\"}'>Delete element</button>
                    </div>
                </form>";
    }

    private function render_image_edit(): string
    {
        $currentContent = htmlspecialchars($this->element->content, ENT_QUOTES);

        return "<div class=''>
                    <h3>Current Image:</h3>
                    <img class='rounded-md max-w-50 max-h-50' src='$currentContent' >
                    
                    <div>Option 1: Change Image URL</div>
                    <form hx-post='../../api/update_element' hx-swap='outerHTML' hx-target='#element{$this->element->id}'>
                        <input type='hidden' name='el_id' value='{$this->element->id}'>
                        <input type='hidden' name='type' value='image'>
                        <input class='text-white  border border-white pl-2 pr-2 rounded' type='url' name='content' value='$currentContent' placeholder='Enter new image URL' required>
                        <div class='button-group'>
                            <button class='bg-blue-500 pl-2 pr-2 rounded mt-2' hx-post='../../api/update_element' hx-trigger='click' hx-swap='innerHTML' hx-target='#element{$this->element->id}'>Update URL</button>
                        </div>
                    </form>
                    
                    <br>
                    
                    <div>Option 2: Upload New Image</div>
                    <form hx-post='../../api/update_element' hx-swap='outerHTML' hx-target='#element{$this->element->id}' hx-encoding='multipart/form-data'>
                        <input type='hidden' name='el_id' value='{$this->element->id}'>
                        <input type='hidden' name='type' value='image'>
                        <input  class='text-black bg-white rounded pl-2 pr-2 w-60' class='flex items-center justify-center p-4 mt-4 mb-4 border-2 border-dashed rounded-xl cursor-pointer hover:border-blue-500 transition-colors' type='file' name='image' accept='image/*' required>
                        <div class='button-group'>
                            <button class='bg-blue-500 pl-2 pr-2 rounded mt-2' type='submit' class='btn'>Upload Image</button>
                        </div>
                        
                    </form>
                    
                    <br>
                    <div class='button-group'>
                        <button type='button' class='btn' hx-get='community/news/element?dest=1&el_id={$this->element->id}' hx-swap='innerHTML' hx-target='#element{$this->element->id}'>Cancel</button>
                    </div>
                </div>";
    }
}