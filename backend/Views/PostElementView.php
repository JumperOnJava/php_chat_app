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
            <hr>
            <div class='flex flex-1 flex-row'>
                <div class='flex-0 flex-col pr-4 h-full w-16 select-none'>
                    <div onclick='posts_move(-1,{$this->element->id})'>🔼</div>
                    <div onclick='posts_move(+1,{$this->element->id})'>🔽</div>
                </div>
                <div class='flex-1 flex-col'>
                    {$content}
                </div>
            <div>
            
            ";
        }

        $content = "<div id='element{$this->element->id}' class='mt-4 mb-4'>$content</div>";

        return $content;
    }

    public function render_content(bool $displayEdit): string
    {
        $filteredContent = htmlspecialchars($this->element->content, ENT_QUOTES);
        $content = "";

        switch ($this->element->element_type) {
            case "image":
                $content .= "<img class='self-center max-h-[30vh] w-full object-contain' src='$filteredContent'>";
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

        $content .= "<div id='element{$this->element->id}'>";

        $content .=" <div class='bg-neutral-300 p-2'><div class='p-2 border'>";

        $content .= $this->render_edit_type_dropdown($type);

        switch ($type ?? $this->element->element_type) {
            case "text":
            case "header":
                $content .= $this->render_text_edit($this->element->element_type);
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
                    <select id='edit-type' hx-get='community/news/element?dest=1&&el_id={$this->element->id}' 
                            hx-include='this' 
                            hx-target='#element{$this->element->id}' 
                            hx-swap='innerHTML'
                            name='force_edit'>
                        <option value='text'" . ($type === 'text' ? ' selected' : '') . ">Text</option>
                        <option value='header'" . ($type === 'header' ? ' selected' : '') . ">Header</option>
                        <option value='image'" . ($type === 'image' ? ' selected' : '') . ">Image</option>
                    </select>
                </div>
                <br>";
    }

    private function render_text_edit(string $elementType): string
    {
        $currentContent = htmlspecialchars($this->element->content, ENT_QUOTES);

        $inputField = $elementType === "text"
            ? "<textarea name='content' rows='4' cols='50' required>$currentContent</textarea>"
            : "<input type='text' name='content' value='$currentContent' required>";

        return
            "<form hx-post='../../api/update_element' hx-swap='innerHTML' hx-target='#element{$this->element->id}'>
                    <input type='hidden' name='el_id' value='{$this->element->id}'>
                    <input type='hidden' name='type' value='$elementType'>
                    $inputField
                    <br>
                    <div class='button-group'>
                        <button type='submit' class='btn' hx-post='../../api/update_element' hx-trigger='click' hx-swap='innerHTML' hx-target='#element{$this->element->id}'>Save</button>
                        <button type='button' class='btn' hx-get='community/news/element?dest=1&el_id={$this->element->id}' hx-swap='innerHTML' hx-target='#element{$this->element->id}'>Cancel</button>
                        <button class='border-0 bg-transparent text-neutral-400 hover:underline' hx-post='../../api/delete_element' hx-swap='outerHTML' hx-vals='{\"el_id\":\"{$this->element->id}\"}'>Delete element</button>
                    </div>
                </form>";
    }

    private function render_image_edit(): string
    {
        $currentContent = htmlspecialchars($this->element->content, ENT_QUOTES);

        return "<div class='image-edit-container'>
                    <h3>Current Image:</h3>
                    <img src='$currentContent' style='max-width: 200px; max-height: 200px;'>
                    <br><br>
                    
                    <h4>Option 1: Change Image URL</h4>
                    <form hx-post='../../api/update_element' hx-swap='innerHTML' hx-target='#element{$this->element->id}'>
                        <input type='hidden' name='el_id' value='{$this->element->id}'>
                        <input type='hidden' name='type' value='image'>
                        <input type='url' name='content' value='$currentContent' placeholder='Enter new image URL' required>
                        <div class='button-group'>
                            <button class='' hx-post='../../api/update_element' hx-trigger='click' hx-swap='innerHTML' hx-target='#element{$this->element->id}'>Update URL</button>
                        </div>
                    </form>
                    
                    <br>
                    
                    <h4>Option 2: Upload New Image</h4>
                    <form hx-post='../../api/update_element' hx-swap='innerHTML' hx-target='#element{$this->element->id}' hx-encoding='multipart/form-data'>
                        <input type='hidden' name='el_id' value='{$this->element->id}'>
                        <input type='hidden' name='type' value='image'>
                            <input class='flex items-center justify-center p-4 mt-4 mb-4 border-2 border-dashed rounded-xl cursor-pointer hover:border-blue-500 transition-colors' type='file' name='image' accept='image/*' required>
                        <div class='button-group'>
                            <button type='submit' class='btn'>Upload Image</button>
                        </div>
                        
                    </form>
                    
                    <br>
                    <div class='button-group'>
                        <button type='button' class='btn' hx-get='community/news/element?dest=1&el_id={$this->element->id}' hx-swap='innerHTML' hx-target='#element{$this->element->id}'>Cancel</button>
                    </div>
                </div>";
    }
}