<?php


namespace backend\Controllers;

use backend\Models\CommunityModel;
use backend\Models\MemberModel;
use backend\Models\MemberUserModel;
use backend\Models\UserModel;
use Exception;
use function backend\pdo;

class MemberController
{
    private $model;

    public function __construct(MemberModel $model){
        $this->model = $model;
    }


    /**
     * @throws Exception
     */
    public static function createMember(CommunityModel $community, UserModel $user): MemberModel
    {
        $member = new MemberModel();
        $member->community_id = $community->id;
        $member->user_id = $user->id;


        pdo()->prepare("
                INSERT INTO member (user_id, community_id) VALUES (:user_id, :community_id)
            ")->execute([
            'user_id' => $user->id,
            'community_id' => $community->id,
        ]);

        $lastId = pdo()->lastInsertId();
        $member->id = $lastId;

        return $member;
    }

    public static function getMemberById(int $memberId): MemberModel
    {
        $member_q = pdo()->prepare("SELECT * FROM member WHERE id = :memberId");
        $member_q->execute(['memberId' => $memberId]);

        $member_f = $member_q->fetch();

        $member = new MemberModel();
        $member->id = $member_f['id'];
        $member->user_id = $member_f['user_id'];
        $member->community_id = $member_f['community_id'];
        $member->role = $member_f['role'];

        return $member;

    }

    /**
     * @throws Exception
     */
    public static function getMemberByCommunityAndUser(CommunityModel $community, UserModel $user): MemberModel
    {
        $member_q = pdo()->prepare("SELECT * FROM member WHERE community_id = :community_id AND user_id = :user");
        $member_q->execute(['community_id' => $community->id, 'user' => $user->id]);

        $member_f = $member_q->fetch();

        if($member_f){

        $member = new MemberModel();
        $member->id = $member_f['id'];
        $member->user_id = $member_f['user_id'];
        $member->community_id = $member_f['community_id'];
        $member->role = $member_f['role'];

        return $member;
        }
        else{
            throw new Exception("Member not found");
        }
    }

    public static function getMemberUser(CommunityModel $community, UserModel $user): MemberUserModel{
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
        WHERE member.community_id = :community_id AND member.user_id = :user_id
        LIMIT 1
    ";

        $query = pdo()->prepare($sql);
        $query->execute([
            'community_id' => $community->id,
            'user_id' => $user->id
        ]);

        $result = $query->fetch();

        if (!$result) {
            throw new Exception("MemberUser not found.");
        }

        return MemberUserModel::fromQuery($result);
    }

    public function updateRole($role): MemberModel
    {
        $pdo = pdo();
        $pdo->prepare("UPDATE member SET role = :role WHERE id = :id")->execute([
            'role' => $role,
            'id' => $this->model->id
        ]);
        $this->model->role = $role;
        return $this->model;

    }

}