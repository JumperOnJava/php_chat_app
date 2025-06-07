<?php

namespace backend\Models;

class MemberModel
{
    public int $id;
    public int $community_id;
    public int $user_id;
    public string $role;

    public function hasRole($role): bool
    {
        return str_contains($this->role, $role);
    }
    public function isAdmin(): bool
    {
        return $this->hasRole('admin');
    }

    //out of community
    public function isOOC(): bool
    {
        return $this->hasRole('ooc');
    }

    public function isBanned(): bool
    {
        return $this->hasRole('banned');
    }
}