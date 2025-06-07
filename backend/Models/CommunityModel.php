<?php

namespace backend\Models;
class CommunityModel
{
    public int $id;
    public string $string_id;
    public string $display_name;
    public int $owner_id;
    public string $description;
    public string $background;

    public static function fromQuery($community_query): CommunityModel
    {
        $community = new CommunityModel();
        $community->id = $community_query['id'];
        $community->string_id = $community_query['string_id'];
        $community->display_name = $community_query['display_name'];
        $community->description = $community_query['description'];
        $community->background = $community_query['background'];
        $community->owner_id = $community_query['owner_id'];
        return $community;
    }
}