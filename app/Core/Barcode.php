<?php
declare(strict_types=1);

namespace App\Core;

class Barcode
{
    private static $patterns = [
        '0' => '101001101101',
        '1' => '110100101011',
        '2' => '101100101011',
        '3' => '110110010101',
        '4' => '101001101011',
        '5' => '110100110101',
        '6' => '101100110101',
        '7' => '101001011011',
        '8' => '110100101101',
        '9' => '101100101101',
        'A' => '110101001011',
        'B' => '101101001011',
        'C' => '110110100101',
        'D' => '101011001011',
        'E' => '110101100101',
        'F' => '101101100101',
        'G' => '101010011011',
        'H' => '110101001101',
        'I' => '101101001101',
        'J' => '101011001101',
        'K' => '110101010011',
        'L' => '101101010011',
        'M' => '110110101001',
        'N' => '101011010011',
        'O' => '110101101001',
        'P' => '101101101001',
        'Q' => '101010110011',
        'R' => '110101011001',
        'S' => '101101011001',
        'T' => '101011011001',
        'U' => '110010101011',
        'V' => '100110101011',
        'W' => '110011010101',
        'X' => '100101101011',
        'Y' => '110010110101',
        'Z' => '100110110101',
        '-' => '100101011011',
        '.' => '110010101101',
        ' ' => '100110101101',
        '$' => '100100100101',
        '/' => '100100101001',
        '+' => '100101001001',
        '%' => '101001001001',
        '*' => '100101101101',
    ];

    public static function patterns(): array
    {
        return self::$patterns;
    }

    public static function png(string $code, int $height = 72): void
    {
        header('Content-Type: image/png');
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        echo self::pngData($code, $height);
    }

    public static function pngData(string $code, int $height = 72): string
    {
        $code = strtoupper($code);
        $clean = '';
        for ($i = 0, $len = strlen($code); $i < $len; $i++) {
            if (isset(self::$patterns[$code[$i]])) {
                $clean .= $code[$i];
            }
        }
        if ($clean === '') {
            $clean = 'TICKET';
        }
        $payload = '*' . $clean . '*';
        $modules = 0;
        for ($i = 0, $len = strlen($payload); $i < $len; $i++) {
            $modules += strlen(self::$patterns[$payload[$i]]);
        }
        $quiet = 12;
        $width = $modules + strlen($payload) - 1 + $quiet * 2;
        $totalHeight = $height + 26;
        $image = imagecreatetruecolor($width, $totalHeight);
        $white = imagecolorallocate($image, 255, 255, 255);
        $black = imagecolorallocate($image, 17, 24, 39);
        imagefilledrectangle($image, 0, 0, $width, $totalHeight, $white);
        $x = $quiet;
        for ($i = 0, $len = strlen($payload); $i < $len; $i++) {
            $pattern = self::$patterns[$payload[$i]];
            for ($j = 0, $plen = strlen($pattern); $j < $plen; $j++) {
                if ($pattern[$j] === '1') {
                    imagefilledrectangle($image, $x, 8, $x, 8 + $height, $black);
                }
                $x++;
            }
            $x += 1;
        }
        imagestring($image, 3, max(0, (int) (($width - strlen($clean) * 7) / 2)), $height + 12, $clean, $black);
        $scaled = imagescale($image, $width * 3, $totalHeight * 3, IMG_NEAREST_NEIGHBOUR);
        ob_start();
        imagepng($scaled);
        $data = (string) ob_get_clean();
        imagedestroy($scaled);
        imagedestroy($image);
        return $data;
    }

    public static function dataUri(string $code, int $height = 72): string
    {
        return 'data:image/png;base64,' . base64_encode(self::pngData($code, $height));
    }
}
