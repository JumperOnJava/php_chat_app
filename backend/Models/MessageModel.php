<?php

namespace backend\Models;

class MessageModel
{
    public int $id;
    public string $message;
    public int $chat_id;
    public string $date;
    public int $author_user_id;
    public int $author_member_id;
}
