<?php
define('MENU_IMG_DIR', __DIR__ . '/../assets/img/menu/');

function menu_upload_image($file): ?string {
    if (!isset($_FILES[$file]) || $_FILES[$file]['error'] !== UPLOAD_ERR_OK) {
        return null;
    }

    $ext = strtolower(pathinfo($_FILES[$file]['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
        return null;
    }

    $filename = time() . '_' . basename($_FILES[$file]['name']);
    $target = MENU_IMG_DIR . $filename;

    if (move_uploaded_file($_FILES[$file]['tmp_name'], $target)) {
        return 'assets/img/menu/' . $filename;
    }

    return null;
}

function menu_delete_image(string $path): void {
    $full = __DIR__ . '/' . $path;
    if (file_exists($full) && is_file($full)) {
        unlink($full);
    }
}