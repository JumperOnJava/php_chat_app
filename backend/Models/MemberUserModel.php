<?php

namespace backend\Models;

class MemberUserModel
{
    public UserModel $userModel;
    public MemberModel $memberModel;
    public static function fromQuery($query): MemberUserModel
    {
        $model = new MemberUserModel();
        $model->memberModel = new MemberModel();
        $model->memberModel->id = $query['member_id'];
        $model->memberModel->role = $query['member_role'];
        $model->memberModel->community_id = $query['member_community_id'];
        $model->memberModel->user_id = $query['member_user_id'];

        $model->userModel = new UserModel();
        $model->userModel->id = $query['user_id'];
        $model->userModel->username = $query['user_username'];
        $model->userModel->display_name = $query['user_display_name'];
        $model->userModel->email = $query['user_email'];
        $model->userModel->password_hash = $query['user_password_hash'];
        return $model;
    }
}