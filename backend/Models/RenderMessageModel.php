<?php

namespace backend\Models;


class RenderMessageModel extends MessageModel
{
    public UserModel $author_user;
    public MemberModel $author_member;
}
