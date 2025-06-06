<?php

$cm_id = $_GET['cm_id'];

require_once __DIR__ . '/../../../vendor/autoload.php';


?>

<div class="flex flex-col w-full">
    <div class="flex flex-row bg-gray-100 p-4 gap-4">
        <button hx-get="community/news?type=official&cm_id=<?= $cm_id ?>" hx-target="#community_page" hx-swap="innerHTML">News</button>
        <button hx-get="community/news?type=community&cm_id=<?= $cm_id ?>" hx-target="#community_page" hx-swap="innerHTML">Community news</button>
        <button hx-get="community/chats?cm_id=<?= $cm_id ?>" hx-target="#community_page" hx-swap="innerHTML">Chats</button>
        <button hx-get="community/users?cm_id=<?= $cm_id ?>" hx-target="#community_page" hx-swap="innerHTML">Users</button>
    </div>
    <div class="h-px bg-black"></div>
    <div class="flex-1 overflow-auto h-full" id="community_page"></div>
</div>
