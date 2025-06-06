<?php

use backend\Controllers\CommunityController;
use backend\Views\CommunityView;

$cm_id = $_GET['cm_id'];

require_once __DIR__ . '/../../../vendor/autoload.php';

$community = CommunityController::getCommunityByAnyId($cm_id);
$communityView = new CommunityView($community);
echo $communityView->render_init_page();

?>

