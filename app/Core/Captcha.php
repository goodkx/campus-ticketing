<?php
declare(strict_types=1);

namespace App\Core;

class Captcha
{
    public static function generate(string $id, string $revision): void
    {
        if (!preg_match('/^[a-f0-9]{32}$/D', $id) || !preg_match('/^[0-9]{1,16}$/D', $revision)) {
            http_response_code(400);
            return;
        }
        $now = time();
        $pending = $_SESSION['_captcha_forms'] ?? [];
        foreach ($pending as $key => $entry) {
            if ($entry['expires'] <= $now) {
                unset($pending[$key]);
            }
        }
        if (!isset($pending[$id]) || $pending[$id]['revision'] !== $revision) {
            $chars = 'ACDEFHJKMNPQRTUVWXY34679';
            $code = '';
            for ($i = 0; $i < 4; $i++) {
                $code .= $chars[random_int(0, strlen($chars) - 1)];
            }
            unset($pending[$id]);
            $pending[$id] = ['code' => $code, 'expires' => $now + 300, 'revision' => $revision];
        }
        $_SESSION['_captcha_forms'] = array_slice($pending, -12, null, true);
        $code = $pending[$id]['code'];

        $width = 132;
        $height = 44;
        $image = imagecreatetruecolor($width, $height);
        $bg = imagecolorallocate($image, 244, 247, 252);
        imagefilledrectangle($image, 0, 0, $width, $height, $bg);

        for ($i = 0; $i < 3; $i++) {
            $color = imagecolorallocate($image, random_int(150, 210), random_int(150, 210), random_int(150, 210));
            imageline($image, random_int(0, $width), random_int(0, $height), random_int(0, $width), random_int(0, $height), $color);
        }
        for ($i = 0; $i < 40; $i++) {
            $color = imagecolorallocate($image, random_int(100, 220), random_int(100, 220), random_int(100, 220));
            imagesetpixel($image, random_int(0, $width - 1), random_int(0, $height - 1), $color);
        }

        $font = PHP_OS_FAMILY === 'Windows' ? 'C:/Windows/Fonts/arialbd.ttf'
            : '/usr/share/fonts/truetype/dejavu/DejaVuSansMono-Bold.ttf';
        for ($i = 0; $i < 4; $i++) {
            $color = imagecolorallocate($image, random_int(20, 90), random_int(20, 90), random_int(20, 90));
            $x = 16 + $i * 28;
            $y = 31;
            if (is_file($font) && function_exists('imagettftext')) {
                imagettftext($image, 21, random_int(-6, 6), $x, $y, $color, $font, $code[$i]);
            } else {
                imagestring($image, 5, $x, 12, $code[$i], $color);
            }
        }

        header('Content-Type: image/png');
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('Pragma: no-cache');
        imagepng($image);
        imagedestroy($image);
    }

    public static function verify(?string $input, string $id): bool
    {
        $data = $_SESSION['_captcha_forms'][$id] ?? null;
        unset($_SESSION['_captcha_forms'][$id]);
        if (!$data || $data['expires'] <= time()) {
            return false;
        }
        return is_string($input) && strtoupper(trim($input)) === $data['code'];
    }
}
