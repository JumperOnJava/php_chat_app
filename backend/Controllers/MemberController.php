<?php


namespace backend\Controllers;

use backend\Models\CommunityModel;
use backend\Models\MemberModel;
use backend\Models\UserModel;
use Exception;
use function backend\pdo;

class MemberController
{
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

    public static function getMemberByCommunityAndUser(CommunityModel $community,UserModel $user): MemberModel
    {
        $member_q = pdo()->prepare("SELECT * FROM member WHERE community_id = :community_id AND user_id = :user");
        $member_q->execute(['community_id' => $community->id, 'user' => $user->id]);

        $member_f = $member_q->fetch();

        $member = new MemberModel();
        $member->id = $member_f['id'];
        $member->user_id = $member_f['user_id'];
        $member->community_id = $member_f['community_id'];
        $member->role = $member_f['role'];

        return $member;
    }
}