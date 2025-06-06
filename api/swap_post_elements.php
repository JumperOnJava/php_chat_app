<?php

use backend\Controllers\PostElementController;

require_once __DIR__ . '/../vendor/autoload.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo '<div class="text-red-600">Method Not Allowed</div>';
    exit;
}

$token = $_COOKIE["auth_token"];
$data = json_decode(file_get_contents("php://input"), true);
$init_id = $data['init_id'] ?? null;
$other_id = $data['other_id'] ?? null;


PostElementController::swap($init_id, $other_id);

echo "ok";