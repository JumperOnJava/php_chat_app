<?php


namespace backend\Controllers;

use backend\Models\ChatModel;
use backend\Models\CommunityModel;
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
        if(!preg_match("/[a-z]/i", $string_id)){
            throw new Exception("Community id should have at least one letter");
        }

        $community = new CommunityModel();
        $community->owner = $owner->id;
        $community->string_id = $string_id;
        $community->display_name = $display_name;

        $query = pdo()->prepare("SELECT * FROM community WHERE string_id = :string_id");
        $query->execute([
            'string_id' => $string_id
        ]);

        if ($query->rowCount() > 0) {
            throw new Exception("Community with same string_id already exists");
        }
        pdo()->prepare("
                INSERT INTO community (string_id, display_name, owner_id) 
                              VALUES (:string_id,:display_name,:owner_id)
            ")->execute([
                'string_id' => $string_id,
                'display_name' => $display_name,
                'owner_id' => $owner->id
            ]);

        $lastId = pdo()->lastInsertId();
        $community->id = $lastId;

        return $community;
    }

    /**
     * @throws Exception
     */
    public static function getCommunityByAnyId($id) : CommunityModel
    {
        $query = pdo()->prepare("SELECT * FROM community WHERE id = :id OR string_id = :str_id");
        $query->execute([
            'id' => $id,
            'str_id' => $id
        ]);

        if($query->rowCount() == 0){
            throw new Exception("Invalid community id");
        }

        $community_query = $query->fetch();
        $community = new CommunityModel();
        $community->id = $community_query['id'];
        $community->string_id = $community_query['string_id'];
        $community->display_name = $community_query['display_name'];
        $community->owner_id = $community_query['owner_id'];
        return $community;
    }

    public function getChats(): array
    {
        $query = pdo()->prepare("SELECT * FROM chat WHERE community_id = :community_id");
        $query->execute(['community_id' => $this->model->id]);
        $chats_q = $query->fetchAll();

        $chats = [];

        foreach ($chats_q as $chat_q) {
            $tmpChat = new ChatModel();
            $tmpChat->id = $chat_q['id'];
            $tmpChat->display_name = $chat_q['display_name'];
            $tmpChat->community_id = $chat_q['community_id'];
            $chats[] = $tmpChat;
        }

        return $chats;
    }
}