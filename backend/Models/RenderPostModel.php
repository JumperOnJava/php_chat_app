<?php

namespace backend\Models;

use backend\Controllers\MemberController;
use backend\Controllers\UserController;
use Illuminate\Database\Eloquent\Model;

class RenderPostModel extends PostModel
{

    /**
     * @throws \Exception
     */
    public static function fromPost(PostModel $post): RenderPostModel
    {
        $newPost = new RenderPostModel();
        $newPost->id = $post->id;
        $newPost->community_id = $post->community_id;
        $newPost->comments_chat_id = $post->comments_chat_id;
        $newPost->preview_image = $post->preview_image;
        $newPost->preview_name = $post->preview_name;
        $newPost->preview_description = $post->preview_description;
        $newPost->author_member_id = $post->author_member_id;
        $newPost->author_user_id = $post->author_user_id;
        $newPost->type = $post->type;
        $newPost->visible = $post->visible;
        $newPost->date = $post->date;

        $newPost->author_user = UserController::getUserByID($post->author_user_id);
        $newPost->author_member = MemberController::getMemberById($post->author_member_id);
        return $newPost;
    }
    public MemberModel $author_member;
    public UserModel $author_user;
}