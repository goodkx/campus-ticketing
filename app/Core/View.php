<?php
declare(strict_types=1);

namespace App\Core;

use RuntimeException;

class View
{
    public static function render(string $view, array $data = [], string $layout = 'layouts/main'): void
    {
        $viewFile = VIEW_PATH . '/' . $view . '.php';
        if (!is_file($viewFile)) {
            throw new RuntimeException('View not found: ' . $view);
        }
        extract($data, EXTR_SKIP);
        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        if ($layout !== '') {
            $layoutFile = VIEW_PATH . '/' . $layout . '.php';
            if (!is_file($layoutFile)) {
                throw new RuntimeException('Layout not found: ' . $layout);
            }
            require $layoutFile;
        } else {
            echo $content;
        }
        Flash::clearInput();
    }

    public static function partial(string $view, array $data = []): void
    {
        $file = VIEW_PATH . '/' . $view . '.php';
        if (!is_file($file)) {
            throw new RuntimeException('Partial not found: ' . $view);
        }
        extract($data, EXTR_SKIP);
        require $file;
    }

    public static function renderToString(string $view, array $data = [], string $layout = ''): string
    {
        ob_start();
        self::render($view, $data, $layout);
        return (string) ob_get_clean();
    }
}
