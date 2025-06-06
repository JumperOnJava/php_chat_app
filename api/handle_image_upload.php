<?php
function handleImageUpload($file): string
{
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('File upload failed');
    }

    $maxSize = 25 * 1024 * 1024;
    if ($file['size'] > $maxSize) {
        throw new Exception('File size exceeds 25MB limit');
    }

    $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png'];
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (!in_array($mimeType, $allowedTypes)) {
        throw new Exception('Only JPG and PNG images are allowed');
    }

    $extension = $mimeType === 'image/png' ? 'png' : 'jpg';
    $filename = uniqid('img_', true) . '.' . $extension;
    $uploadPath = 'images/' . $filename;

    if (!is_dir('images')) {
        mkdir('images', 0755, true);
    }

    if (!move_uploaded_file($file['tmp_name'], $uploadPath)) {
        throw new Exception('Failed to save uploaded file');
    }

    return "http://localhost/myapp/api/".$uploadPath;
}