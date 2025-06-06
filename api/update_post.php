<?php

use backend\Controllers\PostController;
use backend\Controllers\UserController;
use backend\Views\PostView;

require_once __DIR__ . '/../vendor/autoload.php';

require_once 'handle_image_upload.php';

$token = $_COOKIE["auth_token"] ?? null;
$user = UserController::getUserByToken($token);
if (!$user) {
    throw new Exception('Unauthorized');
}

$postId = $_POST['post_id'] ?? null;
if (!$postId) {
    throw new Exception('Missing post ID');
}

$previewName = $_POST['preview_name'] ?? '';
$previewDescription = $_POST['preview_description'] ?? '';
$imageUrl = $_POST['preview_image'] ?? '';

// Prefer uploaded image if available
if (isset($_FILES['preview_image_file']) && $_FILES['preview_image_file']['error'] === UPLOAD_ERR_OK) {
    $imageUrl = handleImageUpload($_FILES['preview_image_file']);
}

$post = PostController::getPostById($postId);
if (!$post) {
    throw new Exception('Post not found');
}

$controller = new PostController($post);
$updatedPost = $controller->update(
    $previewName,
    $previewDescription,
    $imageUrl
);

$view = new PostView($updatedPost);
echo $view->render_post(true);