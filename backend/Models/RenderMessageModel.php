<?php

namespace backend\Models;


use backend\Controllers\MemberController;
use backend\Controllers\UserController;
use Exception;

class RenderMessageModel extends MessageModel
{
    /**
     * @throws Exception
     */
    public function __construct()
    {
    }

    /**
     * @throws Exception
     */
    public static function fromMessage(MessageModel $message): RenderMessageModel
    {
        $model = new RenderMessageModel();
        $model->id = $message->id;
        $model->chat_id = $message->chat_id;
        $model->message = $message->message;
        $model->author_member_id = $message->author_member_id;
        $model->author_user_id = $message->author_user_id;
        $model->date = $message->date;

        $model->author_member = MemberController::getMemberById($message->author_member_id);
        $model->author_user = UserController::getUserById($message->author_user_id);

        return $model;
    }
    public UserModel $author_user;
    public MemberModel $author_member;
}
