<?php

namespace backend\Models;

class PostModel
{
   public int $id;

   public string $type;
   public int $comments_chat_id;
   public int $community_id;
   public string $preview_image;
   public string $preview_name;
   public string $preview_description;
}