<?php

namespace backend\Models;

class PostModel
{
    public int $id;

    /**
     * @var string Either "official|community"
     */
    public string $type;
    public int $comments_chat_id;
    public int $community_id;
    public string $preview_image = "";
    public string $preview_name = "";
    public string $preview_description = "";
    public int $author_member_id;
    public int $author_user_id;
    public int $visible;
    public string $date;

    public static function fromQuery($post_q): PostModel
    {
        $postModel = new PostModel();
        $postModel->id = $post_q['id'];
        $postModel->community_id = $post_q['community_id'];
        $postModel->comments_chat_id = $post_q['comments_chat_id'];
        $postModel->preview_image = $post_q['preview_image'] ?? "";
        $postModel->preview_name = $post_q['preview_name'] ?? "";
        $postModel->preview_description = $post_q['preview_description'] ?? "";
        $postModel->author_member_id = $post_q['author_member_id'];
        $postModel->author_user_id = $post_q['author_user_id'];
        $postModel->type = $post_q['type'];
        $postModel->visible = $post_q['visible'];
        $postModel->date = $post_q['date'];

        return $postModel;
    }
}