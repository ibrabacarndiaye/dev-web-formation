<?php

define('MENU_IMG_DIR', __DIR__ . '/../assets/img/menu/');
define('MENU_IMG_MAX_BYTES', 2 * 1024 * 1024);

function menu_upload_image($file): ?string
{
    if (!isset($_FILES[$file]) || $_FILES[$file]['error'] !== UPLOAD_ERR_OK) {
        return null;
    }

    $tmp = $_FILES[$file]['tmp_name'];
    if (!is_uploaded_file($tmp) || $_FILES[$file]['size'] > MENU_IMG_MAX_BYTES) {
        return null;
    }

    $allowed = [
        IMAGETYPE_JPEG => 'jpg',
        IMAGETYPE_PNG  => 'png',
        IMAGETYPE_GIF  => 'gif',
        IMAGETYPE_WEBP => 'webp',
    ];

    $info = @getimagesize($tmp);
    if ($info === false || !isset($allowed[$info[2]])) {
        return null;
    }
    $ext = $allowed[$info[2]];

    if (!is_dir(MENU_IMG_DIR) && !mkdir(MENU_IMG_DIR, 0755, true) && !is_dir(MENU_IMG_DIR)) {
        return null;
    }

    $filename = bin2hex(random_bytes(16)) . '.' . $ext;
    $target   = MENU_IMG_DIR . $filename;

    if (!move_uploaded_file($tmp, $target)) {
        return null;
    }
    @chmod($target, 0644);

    return 'assets/img/menu/' . $filename;
}

function menu_delete_image(string $path): void
{
    $base = realpath(__DIR__ . '/../assets/img/menu');
    $full = realpath(__DIR__ . '/../' . ltrim($path, '/\\'));

    if ($base === false || $full === false) {
        return;
    }
    if (strpos($full, $base . DIRECTORY_SEPARATOR) !== 0) {
        return;
    }
    if (is_file($full)) {
        @unlink($full);
    }
}
