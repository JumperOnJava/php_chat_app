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

class MessageController
{
    /**
     * @throws Exception
     */
    public static function createMessage(string $message, MemberModel $member, UserModel $user, ChatModel $chat): RenderMessageModel
    {

        $pdo = pdo();
        $msg_insert = $pdo->prepare("
        INSERT INTO message (author_member_id, author_user_id, message, chat_id)
        VALUES (:author_member_id, :author_user_id, :message, :chat_id)
    ");
        $msg_insert->execute([
            "author_member_id" => $member->id,
            "author_user_id" => $member->user_id,
            "message" => $message,
            "chat_id" => $chat->id
        ]);

        $lastInsertId = $pdo->lastInsertId();

        $stmt = $pdo->prepare("SELECT id, author_member_id, author_user_id, message, chat_id, date FROM message WHERE id = :id");
        $stmt->execute(["id" => $lastInsertId]);
        $row = $stmt->fetch();


        $msg = new RenderMessageModel();
        $msg->id = $row['id'];
        $msg->author_member_id = $row['author_member_id'];
        $msg->author_user_id = $row['author_user_id'];
        $msg->message = $row['message'];
        $msg->chat_id = $row['chat_id'];
        $msg->date = $row['date'];
        $msg->author_user = $user;
        $msg->author_member = $member;

        return $msg;
    }


    public static function getMessageById(int $chatId): ChatModel
    {

    }
}