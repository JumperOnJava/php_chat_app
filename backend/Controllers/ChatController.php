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

    public function __construct(ChatModel $model){
        $this->model = $model;
    }


    /**
     * @throws Exception
     */

    public static function createChat(CommunityModel $community, $display_name): ChatModel
    {

        $chat = new ChatModel();
        $chat->community_id = $community->id;
        $chat->display_name = $display_name;

        pdo()->prepare("
                INSERT INTO chat (display_name, community_id) VALUES (:display_name, :community_id)
            ")->execute([
                'display_name' => $display_name,
                'community_id' => $community->id,
            ]);

        $lastId = pdo()->lastInsertId();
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

        if($chat_q->rowCount() !== 1){
            throw new Exception("Chat not found");
        }

        $chat_model = new ChatModel();
        $chat_model->display_name = $chat['display_name'];
        $chat_model->community_id = $chat['community_id'];
        $chat_model->id = $chat['id'];
        return $chat_model;
    }

    public function getMessagesAndAuthors($amount, $offset): array
    {
        $offset = intval($offset);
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
        WHERE m.chat_id = :chat_id
        ORDER BY m.date DESC
        LIMIT $offset, $amount
    ");

        $messages_q->execute(['chat_id' => $this->model->id]);

        $result = [];
        foreach ($messages_q->fetchAll() as $row) {
            $message = new RenderMessageModel();
            $message->id =                  $row['id'];
            $message->chat_id =             $row['chat_id'];
            $message->message =             $row['message'];
            $message->date =                $row['date'];
            $message->author_user_id =      $row['author_user_id'];
            $message->author_member_id =    $row['author_member_id'];

            $user = new UserModel();
            $user->id =                     $row['author_user_id'];
            $user->username =               $row['author_user_username'];
            $user->display_name =           $row['author_user_display_name'];
            $user->email =                  $row['author_user_email'];
            $user->password_hash =          $row['author_user_password_hash'];
            $user->token =                  $row['author_user_token'];

            $message->author_user = $user;

            $member = new MemberModel();
            $member->id =                   $row['author_member_id'];
            $member->community_id =         $row['author_member_community_id'];
            $member->user_id =              $row['author_member_user_id'];
            $member->role =                 $row['author_member_role'];

            $message->author_member = $member;

            $result[] = $message;
        }

        return $result;
    }


}