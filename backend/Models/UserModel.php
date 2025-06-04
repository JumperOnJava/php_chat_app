<?php

namespace backend\Models;

class UserModel
{
    public int $id;
    public string $username;
    public string $display_name;
    public string $password_hash;
    public string $email;
    public string $token;

}