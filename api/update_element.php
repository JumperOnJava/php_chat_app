<?php

use backend\Controllers\CommunityController;
use backend\Controllers\MemberController;
use backend\Controllers\PostElementController;
use backend\Controllers\UserController;
use backend\Views\PostElementView;

require_once __DIR__ . '/../vendor/autoload.php';
require_once 'handle_image_upload.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo '<div class="text-red-600">Method Not Allowed</div>';
    exit;
}


$elementId = $_POST['el_id'] ?? null;
$elementType = $_POST['type'] ?? null;
$token = $_COOKIE["auth_token"];
$user = UserController::getUserByToken($token);

if (!$elementId || !$elementType) {
    throw new Exception('Missing element ID or type');
}

$content = '';

if ($elementType === 'image' && isset($_FILES['image'])) {
    $content = handleImageUpload($_FILES['image']);
} elseif (isset($_POST['content'])) {
    $content = $_POST['content'];

} else {
    throw new Exception('No content provided for update');
}

$element = PostElementController::getPostElementById($elementId);
$controller = new PostElementController($element);


$updatedElement = $controller->update($elementType, $content);
$view = new PostElementView($updatedElement);

echo $view->render_content(true);