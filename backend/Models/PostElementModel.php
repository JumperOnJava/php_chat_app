<?php

namespace backend\Models;

class PostElementModel
{
    public int $id;
    public int $post_id;
    public string $element_type;
    public string $element_pos;
    public string $content;
    public static function fromQuery($query) : PostElementModel
    {
        $postModel = new PostElementModel();
        $postModel->id = $query['id'];
        $postModel->post_id = $query['post_id'];
        $postModel->element_type = $query['element_type'];
        $postModel->element_pos = $query['element_pos'];
        $postModel->content = $query['content'];
        return $postModel;
    }
}