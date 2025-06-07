<?php

use backend\Controllers\CommunityController;
use backend\Controllers\PostController;
use backend\Controllers\UserController;
use backend\Views\CommunityView;
use backend\Views\PostView;

require_once __DIR__ . '/../vendor/autoload.php';

require_once 'handle_image_upload.php';

$token = $_COOKIE["auth_token"] ?? null;
$user = UserController::getUserByToken($token);
if (!$user) {
    throw new Exception('Unauthorized');
}

$cm_id = $_POST['cm_id'] ?? null;
if (!$cm_id) {
    throw new Exception('Missing community ID');
}
$community = CommunityController::getCommunityByAnyId($cm_id);

$display_name = $_POST['display_name'] ?? '';
$description = $_POST['description'] ?? '';
$background = $_POST['background'] ?? '';
$string_id = $_POST['string_id'] ?? '';

if (isset($_FILES['background_file']) && $_FILES['background_file']['error'] === UPLOAD_ERR_OK) {
    $background = handleImageUpload($_FILES['background_file']);
}
$controller = new CommunityController($community);
$updatedCommunity = $controller->update(
    $display_name,
    $description,
    $string_id,
    $background
);

$view = new CommunityView($updatedCommunity);
echo $view->render_init_page(true, false);