<?php
declare(strict_types=1);

namespace App\Core;

use RuntimeException;

class Upload
{
    public static function image(array $file, string $subdir, bool $thumbnail = true): array
    {
        if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
            throw new RuntimeException(self::errorMessage((int) ($file['error'] ?? UPLOAD_ERR_NO_FILE)));
        }
        $max = (int) config('upload.max_size', 2097152);
        if ((int) $file['size'] > $max) {
            throw new RuntimeException('图片不能超过 ' . round($max / 1024 / 1024, 1) . 'MB。');
        }
        $ext = strtolower(pathinfo((string) $file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, (array) config('upload.image_ext', []), true)) {
            throw new RuntimeException('仅支持 jpg、png、gif、webp 图片。');
        }
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file((string) $file['tmp_name']);
        if (!in_array($mime, (array) config('upload.image_mime', []), true)) {
            throw new RuntimeException('图片 MIME 类型不合法。');
        }
        $size = @getimagesize((string) $file['tmp_name']);
        if (!$size) {
            throw new RuntimeException('文件不是有效图片。');
        }

        $subdir = trim($subdir, '/');
        $dir = rtrim((string) config('upload.dir'), '/\\') . '/' . $subdir;
        if (!is_dir($dir) && !mkdir($dir, 0775, true) && !is_dir($dir)) {
            throw new RuntimeException('上传目录创建失败。');
        }
        $name = bin2hex(random_bytes(10)) . '.' . $ext;
        $target = $dir . '/' . $name;
        if (!move_uploaded_file((string) $file['tmp_name'], $target)) {
            throw new RuntimeException('图片保存失败，请检查目录权限。');
        }

        $relative = 'uploads/' . $subdir . '/' . $name;
        $thumbRelative = '';
        if ($thumbnail) {
            $thumbName = 'thumb_' . pathinfo($name, PATHINFO_FILENAME) . '.jpg';
            $thumbTarget = $dir . '/' . $thumbName;
            if (self::makeThumbnail($target, $thumbTarget, 640)) {
                $thumbRelative = 'uploads/' . $subdir . '/' . $thumbName;
            }
        }
        return ['path' => $relative, 'thumb' => $thumbRelative !== '' ? $thumbRelative : $relative];
    }

    public static function normalizeFiles(array $files): array
    {
        if (!isset($files['name']) || !is_array($files['name'])) {
            return [$files];
        }
        $normalized = [];
        foreach ($files['name'] as $i => $name) {
            $normalized[] = [
                'name' => $name,
                'type' => $files['type'][$i] ?? '',
                'tmp_name' => $files['tmp_name'][$i] ?? '',
                'error' => $files['error'][$i] ?? UPLOAD_ERR_NO_FILE,
                'size' => $files['size'][$i] ?? 0,
            ];
        }
        return $normalized;
    }

    public static function delete(string $relative): void
    {
        $relative = ltrim(str_replace('\\', '/', $relative), '/');
        if (strpos($relative, 'uploads/') !== 0 || strpos($relative, '..') !== false) {
            return;
        }
        $file = PUBLIC_PATH . '/' . $relative;
        if (is_file($file)) {
            @unlink($file);
        }
    }

    private static function makeThumbnail(string $source, string $target, int $maxWidth): bool
    {
        $info = @getimagesize($source);
        if (!$info) {
            return false;
        }
        $width = (int) $info[0];
        $height = (int) $info[1];
        $ratio = $width > $maxWidth ? $maxWidth / $width : 1;
        $newWidth = max(1, (int) round($width * $ratio));
        $newHeight = max(1, (int) round($height * $ratio));
        $src = self::createImage($source, (string) $info['mime']);
        if (!$src) {
            return false;
        }
        $dst = imagecreatetruecolor($newWidth, $newHeight);
        $white = imagecolorallocate($dst, 255, 255, 255);
        imagefill($dst, 0, 0, $white);
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
        $ok = imagejpeg($dst, $target, 82);
        imagedestroy($src);
        imagedestroy($dst);
        return $ok;
    }

    private static function createImage(string $file, string $mime)
    {
        switch ($mime) {
            case 'image/jpeg':
                return imagecreatefromjpeg($file);
            case 'image/png':
                return imagecreatefrompng($file);
            case 'image/gif':
                return imagecreatefromgif($file);
            case 'image/webp':
                return function_exists('imagecreatefromwebp') ? imagecreatefromwebp($file) : false;
        }
        return false;
    }

    private static function errorMessage(int $code): string
    {
        $map = [
            UPLOAD_ERR_INI_SIZE => '图片超过服务器上传限制。',
            UPLOAD_ERR_FORM_SIZE => '图片超过表单限制。',
            UPLOAD_ERR_PARTIAL => '图片只上传了一部分。',
            UPLOAD_ERR_NO_FILE => '请选择要上传的图片。',
            UPLOAD_ERR_NO_TMP_DIR => '服务器缺少临时目录。',
            UPLOAD_ERR_CANT_WRITE => '服务器写入失败。',
            UPLOAD_ERR_EXTENSION => '上传被服务器扩展拦截。',
        ];
        return $map[$code] ?? '图片上传失败。';
    }
}
