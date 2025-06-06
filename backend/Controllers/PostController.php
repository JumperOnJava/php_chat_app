<?php


namespace backend\Controllers;

use backend\Models\ChatModel;
use backend\Models\CommunityModel;
use backend\Models\MemberModel;
use backend\Models\MessageModel;
use backend\Models\PostElementModel;
use backend\Models\PostModel;
use backend\Models\RenderMessageModel;
use backend\Models\RenderPostModel;
use backend\Models\UserModel;
use Exception;
use function backend\pdo;

class PostController
{
    public PostModel $post;

    public function __construct(PostModel $post)
    {
        $this->post = $post;
    }

    /**
     * @throws Exception
     */
    public static function createPost(string $type, CommunityModel $community, MemberModel $member, UserModel $user): RenderPostModel
    {
        $pdo = pdo();

        $chat = ChatController::createChat($community, "_post_chat", "post_comments");
        $post_insert = $pdo->prepare("
        INSERT INTO post (type, comments_chat_id, community_id, author_member_id, author_user_id) VALUES (:type, :comments_chat_id, :community_id, :author_member_id, :author_user_id)
    ");
        $post_insert->execute([
            'type' => $type,
            'community_id' => $community->id,
            'comments_chat_id' => $chat->id,
            'author_member_id' => $member->id,
            'author_user_id' => $user->id,
        ]);

        $post_model = new RenderPostModel();
        $post_model->id = $pdo->lastInsertId();
        $post_model->comments_chat_id = $chat->id;
        $post_model->author_member = $member;
        $post_model->author_member_id = $member->id;
        $post_model->author_user = $user;
        $post_model->author_user_id = $user->id;
        $post_model->community_id = $community->id;
        $post_model->visible = 0;

        return $post_model;
    }


    public static function getPostById(int $postId): PostModel
    {
        $pdo = pdo();
        $stmt = $pdo->prepare("SELECT * FROM post WHERE id = :id");
        $stmt->execute([
            "id" => $postId
        ]);

        $post_q = $stmt->fetch();

        return PostModel::fromQuery($post_q);
    }

    public function getPostElements()
    {
        $pdo = pdo();

        $stmt = $pdo->prepare("SELECT * FROM post_element WHERE post_id = :id ORDER BY element_pos");
        $stmt->execute([
            "id" => $this->post->id
        ]);
        $post_q = $stmt->fetchAll();
        $post_elements = [];
        foreach ($post_q as $post_element) {
            $post_elements[] = PostElementModel::fromQuery($post_element);
        }

        return $post_elements;

    }

    public function update($previewName, $previewDescription, $imageUrl): RenderPostModel
    {
        $pdo = pdo();
        $query = $pdo->prepare("UPDATE post SET 
        preview_name = :preview_name,
        preview_description = :preview_description,
        preview_image = :preview_image
    WHERE id = :post_id");
        $query->execute([
            "preview_name" => $previewName,
            "preview_description" => $previewDescription,
            "preview_image" => $imageUrl,
            "post_id" => $this->post->id,
        ]);

        $newPost = RenderPostModel::fromPost($this->post);
        $newPost->preview_name = $previewName;
        $newPost->preview_description = $previewDescription;
        $newPost->preview_image = $imageUrl;
        return $newPost;
    }

    public function publish()
    {
        pdo()->prepare("UPDATE post SET visible = 1 WHERE id = :id")->execute([
            "id" => $this->post->id,
        ]);
    }

    public function delete()
    {
        pdo()->prepare("DELETE FROM post WHERE id = :id")->execute([
            "id" => $this->post->id
        ]);
        pdo()->prepare("DELETE FROM chat WHERE id = :id")->execute([
            "id" => $this->post->comments_chat_id
        ]);
    }

}