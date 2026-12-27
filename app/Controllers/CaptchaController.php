<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Captcha;
use App\Core\Controller;

class CaptchaController extends Controller
{
    public function image(): void
    {
        Captcha::generate((string) $this->query('id', ''), (string) $this->query('t', '0'));
    }
}
