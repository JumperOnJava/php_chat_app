<?php


namespace backend\Controllers;

use backend\Models\ChatModel;
use backend\Models\CommunityModel;
use backend\Models\MemberModel;
use backend\Models\MemberUserModel;
use backend\Models\PostModel;
use backend\Models\RenderPostModel;
use backend\Models\UserModel;
use Exception;
use function backend\pdo;

class CommunityController
{

    /**
     * @var CommunityModel
     */
    private $model;

    public function __construct(CommunityModel $model)
    {
        $this->model = $model;
    }

    /**
     * @throws Exception
     */
    public static function createCommunity(UserModel $owner, $string_id, $display_name): CommunityModel
    {
        if (!preg_match("/[a-z]/i", $string_id)) {
            throw new Exception("Community id should have at least one letter");
        }

        $community = new CommunityModel();
        $community->owner_id = $owner->id;
        $community->string_id = $string_id;
        $community->display_name = $display_name;

        $pdo = pdo();

        $query = $pdo->prepare("SELECT * FROM community WHERE string_id = :string_id");
        $query->execute([
            'string_id' => $string_id
        ]);

        if ($query->rowCount() > 0) {
            throw new Exception("Community with same string_id already exists");
        }
        $pdo->prepare("
                INSERT INTO community (string_id, display_name, owner_id) 
                              VALUES (:string_id,:display_name,:owner_id)
            ")->execute([
            'string_id' => $string_id,
            'display_name' => $display_name,
            'owner_id' => $owner->id
        ]);

        $lastId = $pdo->lastInsertId();
        $community->id = $lastId;

        $query_member = $pdo->prepare("
            INSERT INTO member (community_id, user_id, role) VALUES(:community_id, :user_id, :role)
        ");
        $query_member->execute([
            'community_id' => $community->id,
            'user_id' => $owner->id,
            'role' => 'admin'
        ]);

        return $community;
    }

    /**
     * @throws Exception
     */
    public static function getCommunityByAnyId($id): CommunityModel
    {
        $query = pdo()->prepare("SELECT * FROM community WHERE id = :id OR string_id = :str_id");
        $query->execute([
            'id' => $id,
            'str_id' => $id
        ]);

        if ($query->rowCount() == 0) {
            throw new Exception("Invalid community id");
        }

        $community_query = $query->fetch();
        return CommunityModel::fromQuery($community_query);
    }

    public function getPublicChats(): array
    {
        $query = pdo()->prepare("SELECT * FROM chat WHERE community_id = :community_id AND type = 'public'");
        $query->execute(['community_id' => $this->model->id]);
        $chats_q = $query->fetchAll();

        $chats = [];

        foreach ($chats_q as $chat_q) {
            $chats[] = ChatModel::fromQuery($chat_q);
        }

        return $chats;
    }

    /**
     * @param UserModel $userReader
     * @throws Exception
     */
    public function getPosts(string $type, MemberModel $memberReader, UserModel $userReader): array
    {
        if ($type == "official") {
            $viewerIsAdmin = str_contains($memberReader->role, "admin");
            $query = pdo()->prepare("SELECT * FROM post WHERE type = 'official' AND community_id = :community_id" . ($viewerIsAdmin ? "" : " AND visible = 1") . " ORDER BY date DESC");
            $query->execute([
                'community_id' => $this->model->id,
            ]);
        }
        if ($type == "community") {
            $query = pdo()->prepare("SELECT * FROM post WHERE type = 'community' AND community_id = :community_id AND (visible = 1 OR author_user_id = :author) ORDER BY date DESC");
            $query->execute([
                'community_id' => $this->model->id,
                'author' => $userReader->id
            ]);
        }

        $posts_q = $query->fetchAll();

        $chats = [];

        foreach ($posts_q as $post_q) {
            $chats[] = (PostModel::fromQuery($post_q));
        }

        return $chats;
    }

    public function delete()
    {
        $pdo = pdo();

        $query = $pdo->prepare("
            DELETE FROM message
            WHERE chat_id IN (
                SELECT id FROM chat WHERE community_id = :id
            )
        ");
        $query->execute(['id' => $this->model->id]);

        $query = $pdo->prepare("
            DELETE FROM chat
            WHERE community_id = :id
        ");
        $query->execute(['id' => $this->model->id]);

        $query = $pdo->prepare("
            DELETE FROM post_element
            WHERE post_id IN (
                SELECT id FROM post WHERE community_id = :id
            )
        ");
        $query->execute(['id' => $this->model->id]);

        $query = $pdo->prepare("
            DELETE FROM post
            WHERE community_id = :id
        ");
        $query->execute(['id' => $this->model->id]);

        $query = $pdo->prepare("
            DELETE FROM member
            WHERE community_id = :id
        ");
        $query->execute(['id' => $this->model->id]);

        $query = $pdo->prepare("
            DELETE FROM community
            WHERE id = :id
        ");
        $query->execute(['id' => $this->model->id]);

    }

    public function update($display_name, $description, $string_id, $background): CommunityModel
    {
        $query = pdo()->prepare("UPDATE community SET display_name = :display_name, description = :description, string_id = :string_id, background = :background WHERE id = :id");
        $query->execute([
            'display_name' => $display_name,
            'description' => $description,
            'string_id' => $string_id,
            'background' => $background,
            'id' => $this->model->id
        ]);
        $this->model->display_name = $display_name;
        $this->model->description = $description;
        $this->model->string_id = $string_id;
        $this->model->background = $background;
        return $this->model;
    }

    public function getMemberUsers(): array
    {
        $sql = "
        SELECT
            member.id AS member_id,
            member.user_id AS member_user_id,
            member.community_id AS member_community_id,
            member.role AS member_role,
            users.id AS user_id,
            users.username AS user_username,
            users.display_name AS user_display_name,
            users.email AS user_email,
            users.password_hash AS user_password_hash
        FROM member
        JOIN users ON users.id = member.user_id
        WHERE member.community_id = :community_id
          AND (member.role NOT LIKE '%ooc%' OR member.role LIKE '%banned%')
    ";

        $query = pdo()->prepare($sql);
        $query->execute(['community_id' => $this->model->id]);

        $results = $query->fetchAll();

        $members = [];
        foreach ($results as $row) {
            $members[] = MemberUserModel::fromQuery($row);
        }

        return $members;
    }
}