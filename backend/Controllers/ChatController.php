<?php


namespace backend\Controllers;

use backend\Models\ChatModel;
use backend\Models\CommunityModel;
use backend\Models\MemberModel;
use backend\Models\MessageModel;
use backend\Models\RenderMessageModel;
use backend\Models\UserModel;
use Exception;
use function backend\pdo;

class ChatController
{

    public $model;

    public function __construct(ChatModel $model)
    {
        $this->model = $model;
    }


    /**
     * @throws Exception
     */

    public static function createChat(CommunityModel $community, $display_name, $type = "public"): ChatModel
    {

        $chat = new ChatModel();
        $chat->community_id = $community->id;
        $chat->display_name = $display_name;

        $pdo = pdo();
        $pdo->prepare("
                INSERT INTO chat (display_name, community_id, type) VALUES (:display_name, :community_id, :type)
            ")->execute([
            'display_name' => $display_name,
            'community_id' => $community->id,
            'type' => $type
        ]);

        $lastId = $pdo->lastInsertId();
        $chat->id = $lastId;

        return $chat;
    }

    /**
     * @throws Exception
     */
    public static function getChatById(int $chatId): ChatModel
    {
        $chat_q = pdo()->prepare("SELECT * FROM chat WHERE id = :chatId");
        $chat_q->execute(['chatId' => $chatId]);

        $chat = $chat_q->fetch();

        if ($chat_q->rowCount() !== 1) {
            throw new Exception("Chat not found");
        }

        $chat_model = ChatModel::fromQuery($chat);
        return $chat_model;
    }


    public function getMessagesBefore($amount, $before_time): array
    {
        $amount = intval($amount);



        $messages_q = pdo()->prepare("
    SELECT 
        m.*,
        u.id AS author_user_id, 
        u.username AS author_user_username,
        u.display_name AS author_user_display_name,
        u.email AS author_user_email,
        u.password_hash AS author_user_password_hash,
        u.token AS author_user_token,
        mem.id AS author_member_id,
        mem.community_id AS author_member_community_id,
        mem.user_id AS author_member_user_id,
        mem.role AS author_member_role
    FROM message m
    LEFT JOIN users u ON m.author_user_id = u.id
    LEFT JOIN member mem ON m.author_member_id = mem.id
    WHERE m.chat_id = :chat_id AND m.date < :before_time
    ORDER BY m.date DESC 
    LIMIT $amount
");

        $messages_q->execute([
            'chat_id' => $this->model->id,
            'before_time' => $before_time,
        ]);

        return $this->buildMessageModels($messages_q->fetchAll());
    }

    public function getMessagesSince($since_time, $viewer_id): array
    {
        $messages_q = pdo()->prepare("
    SELECT 
        m.*,
        u.id AS author_user_id, 
        u.username AS author_user_username,
        u.display_name AS author_user_display_name,
        u.email AS author_user_email,
        u.password_hash AS author_user_password_hash,
        u.token AS author_user_token,
        mem.id AS author_member_id,
        mem.community_id AS author_member_community_id,
        mem.user_id AS author_member_user_id,
        mem.role AS author_member_role
    FROM message m
    LEFT JOIN users u ON m.author_user_id = u.id
    LEFT JOIN member mem ON m.author_member_id = mem.id
    WHERE m.chat_id = :chat_id AND m.date > :since_time AND m.author_user_id != :viewer_id
    ORDER BY m.date DESC 
");

        $messages_q->execute([
            'chat_id' => $this->model->id,
            'since_time' => $since_time,
            'viewer_id' => $viewer_id,
        ]);

        return $this->buildMessageModels($messages_q->fetchAll());
    }

    public function getLatestMessage()
    {
        $message_q = pdo()->prepare("
    SELECT 
        m.*,
        u.id AS author_user_id, 
        u.username AS author_user_username,
        u.display_name AS author_user_display_name,
        u.email AS author_user_email,
        u.password_hash AS author_user_password_hash,
        u.token AS author_user_token,
        mem.id AS author_member_id,
        mem.community_id AS author_member_community_id,
        mem.user_id AS author_member_user_id,
        mem.role AS author_member_role
    FROM message m
    LEFT JOIN users u ON m.author_user_id = u.id
    LEFT JOIN member mem ON m.author_member_id = mem.id
    WHERE m.chat_id = :chat_id
    ORDER BY m.date DESC
    LIMIT 1
");

        $message_q->execute(['chat_id' => $this->model->id]);
        $row = $message_q->fetch();

        if (!$row) {
            return null;
        }

        $messages = $this->buildMessageModels([$row]);
        return $messages[0] ?? null;
    }

    private function buildMessageModels(array $rows): array
    {
        $result = [];
        foreach ($rows as $row) {
            $message = new RenderMessageModel();
            $message->id = $row['id'];
            $message->chat_id = $row['chat_id'];
            $message->message = $row['message'];
            $message->date = $row['date'];
            $message->author_user_id = $row['author_user_id'];
            $message->author_member_id = $row['author_member_id'];

            $user = new UserModel();
            $user->id = $row['author_user_id'];
            $user->username = $row['author_user_username'];
            $user->display_name = $row['author_user_display_name'];
            $user->email = $row['author_user_email'];
            $user->password_hash = $row['author_user_password_hash'];
            $user->token = $row['author_user_token'];

            $message->author_user = $user;

            $member = new MemberModel();
            $member->id = $row['author_member_id'];
            $member->community_id = $row['author_member_community_id'];
            $member->user_id = $row['author_member_user_id'];
            $member->role = $row['author_member_role'];

            $message->author_member = $member;

            $result[] = $message;
        }

        return $result;
    }

    public function updateName($display_name)
    {
        $pdo = pdo();
        $pdo->prepare("UPDATE chat SET display_name = :display_name WHERE id = :id")->execute([
            'display_name' => $display_name,
            'id' => $this->model->id,
        ]);
        $this->model->display_name = $display_name;
        return $this->model;

    }

    public function delete()
    {
        pdo()->prepare("DELETE FROM chat WHERE id = :id")->execute(["id" => $this->model->id]);
    }

}