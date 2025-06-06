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

class PostElementController
{

    public PostElementModel $postElementModel;

    public function __construct(PostElementModel $postElementModel)
    {
        $this->postElementModel = $postElementModel;
    }

    /**
     * @throws Exception
     */
    public static function createPostElement(PostModel $post, string $type, string $content): PostElementModel
    {
        $pdo = pdo();
        $query = $pdo->prepare("INSERT INTO post_element (post_id, element_type, content) values(:post_id, :type, :content)");
        $query->execute([
            'post_id' => $post->id,
            'type' => $type,
            'content' => $content,
        ]);

        $postElementModel = new PostElementModel();
        $postElementModel->id = $pdo->lastInsertId();
        $postElementModel->element_type = $type;
        $postElementModel->content = $content;
        $postElementModel->post_id = $post->id;

        return $postElementModel;
    }


    public static function getPostElementById(int $elementId): PostElementModel
    {
        $query = pdo()->prepare('SELECT * FROM post_element WHERE id = :id');
        $query->execute(['id' => $elementId]);
        $fetched = $query->fetch();
        return PostElementModel::fromQuery($fetched);
    }

    public static function setPositions($targetElementId, $newPosition, $post_id)
    {
        $pdo = pdo();
        $query = $pdo->prepare("UPDATE post_element SET element_pos = :position WHERE id = :id && post_id = :post_id");
        $query->execute([
            'position' => $newPosition,
            'id' => $targetElementId,
            'post_id' => $post_id,
        ]);

    }



    public function update($elementType, $content): PostElementModel
    {
        $pdo = pdo();
        $query = $pdo->prepare("UPDATE post_element SET content = :content, element_type = :element_type WHERE id = :id");
        $query->execute([
            'content' => $content,
            'element_type' => $elementType,
            'id' => $this->postElementModel->id
        ]);
        $newElement = new PostElementModel();
        $newElement->id = $this->postElementModel->id;
        $newElement->element_type = $elementType;
        $newElement->content = $content;
        return $newElement;
    }

    public function deleteElement()
    {
        $query = pdo()->prepare("DELETE FROM post_element WHERE id = :id");
        $query->execute(['id' => $this->postElementModel->id]);
    }
}