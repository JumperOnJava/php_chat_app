<?php

namespace backend\Models;

class ChatModel
{
    public static function fromQuery($query): ChatModel
    {
        $tmpChat = new ChatModel();
        $tmpChat->id = $query['id'];
        $tmpChat->display_name = $query['display_name'];
        $tmpChat->community_id = $query['community_id'];
        $tmpChat->type = $query['type'];
        return $tmpChat;
    }

    public int $id;
    public string $display_name;
    public int $community_id;
    public string $type;

}