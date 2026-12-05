<?php
declare(strict_types=1);

final class Upload {
    private const MIME = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

    /** Validates and stores an uploaded image. Re-encodes through GD (strips metadata / embedded payloads). Returns relative path. */
    public static function image(array $file, int $maxWidth = 2000): string {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) Response::error('Upload failed (error code ' . ($file['error'] ?? '?') . ').', 422);
        $cfg = require ROOT_PATH . '/config/app.php';
        if ($file['size'] > $cfg['upload_max_bytes']) Response::error('Image must be smaller than ' . ($cfg['upload_max_bytes'] / 1048576) . ' MB.', 422);
        if (!is_uploaded_file($file['tmp_name'])) Response::error('Invalid upload.', 422);
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        if (!isset(self::MIME[$mime]) || !@getimagesize($file['tmp_name'])) Response::error('Only JPG, PNG or WebP images are allowed.', 422);

        $img = match ($mime) {
            'image/jpeg' => @imagecreatefromjpeg($file['tmp_name']),
            'image/png' => @imagecreatefrompng($file['tmp_name']),
            'image/webp' => @imagecreatefromwebp($file['tmp_name']),
        };
        if (!$img) Response::error('Could not process the image.', 422);
        $w = imagesx($img);
        if ($w > $maxWidth) { $img = imagescale($img, $maxWidth, -1, IMG_BICUBIC); }
        $dir = $cfg['upload_dir'] . '/' . date('Y/m');
        if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) Response::error('Upload directory is not writable.', 500);
        $ext = self::MIME[$mime];
        $name = bin2hex(random_bytes(16)) . '.' . $ext;
        $dest = "$dir/$name";
        match ($ext) {
            'jpg' => imagejpeg($img, $dest, 85),
            'png' => imagepng($img, $dest, 6),
            'webp' => imagewebp($img, $dest, 82),
        };
        return 'uploads/' . date('Y/m') . '/' . $name;
    }
}
