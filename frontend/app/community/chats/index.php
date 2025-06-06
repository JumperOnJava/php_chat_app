<?php

use backend\Controllers\CommunityController;
use backend\Views\CommunityView;

$cm_id = $_GET["cm_id"];

require_once __DIR__ . '/../../../../vendor/autoload.php';

try {
    $community = CommunityController::getCommunityByAnyId($cm_id);
} catch (Exception $e) {
    http_response_code(404);
    echo "<h1>404 Chats Not Found {$e->getMessage()}</h1>";
    exit;
}

$view = new CommunityView($community);
echo $view->render_chats();